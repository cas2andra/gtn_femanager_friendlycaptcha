<?php

declare(strict_types=1);

namespace Gtn\GtnFriendlyCaptcha\EventListeners;

use In2code\Powermail\Events\CustomValidatorEvent;
use In2code\Powermail\Utility\HashUtility;
use TYPO3\CMS\Core\Http\RequestFactory;
use TYPO3\CMS\Core\TypoScript\TypoScriptService;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;
use TYPO3\CMS\Extbase\Mvc\RequestInterface;

/** Friendly Captcha v1 integration for Powermail 13. */
final class GtnFriendlyCaptchaValidator
{
    public function __construct(
        private readonly ConfigurationManagerInterface $configurationManager,
        private readonly TypoScriptService $typoScriptService,
        private readonly RequestFactory $requestFactory,
    ) {
    }

    public function __invoke(CustomValidatorEvent $event): void
    {
        $mail = $event->getMail();
        $fields = [];
        foreach ($mail->getForm()->getPages() as $page) {
            foreach ($page->getFields() as $field) {
                if ($field->getType() === 'gtnFriendlyCaptcha') {
                    $fields[] = $field;
                }
            }
        }
        // A global Powermail event also runs for forms without this field type.
        if ($fields === []) {
            return;
        }

        $validator = $event->getCustomValidator();
        $request = $validator->getRequest();
        if (!$request instanceof RequestInterface) {
            foreach ($fields as $field) {
                $validator->setErrorAndMessage($field, 'Die Captcha-Prüfung konnte nicht gestartet werden.');
            }
            return;
        }

        // Powermail forwards a verified double-opt-in link to createAction.
        // Only an authentic hash for an already persisted mail permits this bypass.
        if ($mail->getUid() !== null && $request->hasArgument('hash')) {
            $hash = $request->getArgument('hash');
            if (is_string($hash) && HashUtility::isHashValid($hash, $mail)) {
                return;
            }
        }

        $action = $request->getControllerActionName();
        $configuration = $this->configurationManager->getConfiguration(
            ConfigurationManagerInterface::CONFIGURATION_TYPE_FULL_TYPOSCRIPT
        );
        $plugin = $this->typoScriptService->convertTypoScriptArrayToPlainArray(
            $configuration['plugin.']['gtn_friendlycaptcha.'] ?? []
        );
        $settings = $plugin['settings'] ?? [];

        foreach ($fields as $field) {
            $solution = null;
            foreach ($mail->getAnswers() as $answer) {
                if ($answer->getField()->getUid() === $field->getUid()) {
                    $solution = $answer->getValue();
                    break;
                }
            }
            // Check configured fields, not only submitted answers: omission must fail.
            $hasSolution = is_string($solution) && trim($solution) !== '' && $solution !== 'wrongstring';
            if ($action === 'confirmation' && $hasSolution) {
                // The standard confirmation template carries the solution forward.
                // Verify only on final create, so one-use tokens are not consumed twice.
                continue;
            }
            if ($action !== 'create' || !$hasSolution || !$this->verify(trim($solution), $settings)) {
                $validator->setErrorAndMessage(
                    $field,
                    'Bitte lösen Sie das Friendly Captcha erneut und senden Sie das Formular nochmals ab.'
                );
            }
        }
    }

    private function verify(string $solution, array $settings): bool
    {
        $secret = $settings['apiKey'] ?? '';
        $siteKey = $settings['siteKey'] ?? '';
        if (!is_string($secret) || $secret === '' || !is_string($siteKey) || $siteKey === '') {
            return false;
        }
        try {
            $response = $this->requestFactory->request(
                'https://api.friendlycaptcha.com/api/v1/siteverify',
                'POST',
                [
                    'json' => ['solution' => $solution, 'secret' => $secret, 'sitekey' => $siteKey],
                    'connect_timeout' => 5,
                    'timeout' => 15,
                    'http_errors' => false,
                    'allow_redirects' => false,
                ]
            );
            if ($response->getStatusCode() !== 200) {
                return false;
            }
            $result = json_decode((string)$response->getBody(), true, 512, JSON_THROW_ON_ERROR);
            return is_array($result) && ($result['success'] ?? false) === true;
        } catch (\GuzzleHttp\Exception\GuzzleException | \JsonException $exception) {
            // Do not expose request bodies, API secrets or submitted tokens in errors.
            return false;
        }
    }
}
