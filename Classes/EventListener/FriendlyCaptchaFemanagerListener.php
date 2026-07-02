<?php

declare(strict_types=1);

namespace GTN\FemanagerFriendlycaptcha\EventListener;

use In2code\Femanager\Event\BeforeUserCreateEvent;
use StudioMitte\FriendlyCaptcha\Service\Api;
use TYPO3\CMS\Core\Type\ContextualFeedbackSeverity;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Mvc\Exception\StopActionException;

final class FriendlyCaptchaFemanagerListener
{
	public function __invoke(BeforeUserCreateEvent $event): void
	{
		$api = GeneralUtility::makeInstance(Api::class);

		if (!$api->verify()) {
			throw new \RuntimeException(
				'FriendlyCaptcha verification failed',
				1689236324
			);
		}
	}
}