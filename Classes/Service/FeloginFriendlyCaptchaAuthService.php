<?php

declare(strict_types=1);

namespace GTN\FemanagerFriendlycaptcha\Service;

use TYPO3\CMS\Core\Authentication\AbstractAuthenticationService;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class FeloginFriendlyCaptchaAuthService extends AbstractAuthenticationService
{
	public function authUser(array $user): int
	{
		$response = (string)($GLOBALS['TYPO3_REQUEST']->getParsedBody()['frc-captcha-response'] ?? '');
	
		$verifier = GeneralUtility::makeInstance(FriendlyCaptchaVerifier::class);
	
		if (!$verifier->verify($response)) {
			return 0;
		}
	
		return 100;
	}
}