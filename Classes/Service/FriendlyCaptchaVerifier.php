<?php

declare(strict_types=1);

namespace GTN\FemanagerFriendlycaptcha\Service;

use TYPO3\CMS\Core\Configuration\ExtensionConfiguration;
use TYPO3\CMS\Core\Http\RequestFactory;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class FriendlyCaptchaVerifier
{
	public function verify(string $response): bool
	{
		if ($response === '' || $response === '.UNACTIVATED') {
			return false;
		}

		$extensionConfiguration = GeneralUtility::makeInstance(
			ExtensionConfiguration::class
		)->get('gtn_femanager_friendlycaptcha');

		$verifyUrl = (string)($extensionConfiguration['verifyUrl'] ?? '');
		if ($verifyUrl === '') {
			$verifyUrl = 'https://global.frcapi.com/api/v2/captcha/siteverify';
		}

		$secret = (string)($extensionConfiguration['siteSecretKey'] ?? '');
		if ($secret === '') {
			return false;
		}

		/** @var RequestFactory $requestFactory */
		$requestFactory = GeneralUtility::makeInstance(RequestFactory::class);

		try {
			$result = $requestFactory->request(
				$verifyUrl,
				'POST',
				[
					'headers' => [
						'Cache-Control' => 'no-cache',
						'X-API-Key' => $secret,
					],
					'form_params' => [
						'response' => $response,
					],
				]
			);
		} catch (\Throwable) {
			return false;
		}

		$contents = $result->getBody()->getContents();
		$data = json_decode($contents, true);

		return (bool)($data['success'] ?? false);
	}
}