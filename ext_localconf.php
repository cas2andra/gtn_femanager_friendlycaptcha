<?php

defined('TYPO3') or die();

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addService(
	'gtn_femanager_friendlycaptcha',
	'auth',
	'gtn_felogin_friendlycaptcha',
	[
		'title' => 'GTN felogin FriendlyCaptcha',
		'description' => 'Checks FriendlyCaptcha before frontend login',
		'subtype' => 'authUserFE',
		'available' => true,
		'priority' => 90,
		'quality' => 90,
		'os' => '',
		'exec' => '',
		'className' => \GTN\FemanagerFriendlycaptcha\Service\FeloginFriendlyCaptchaAuthService::class,
	]
);