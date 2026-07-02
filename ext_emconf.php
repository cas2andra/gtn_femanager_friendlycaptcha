<?php
$EM_CONF[$_EXTKEY] = [
	'title' => 'GTN Femanager FriendlyCaptcha',
	'description' => 'Adds FriendlyCaptcha validation to femanager registration',
	'category' => 'plugin',
	'author' => 'GTN Solutions',
	'author_email' => '',
	'state' => 'stable',
	'clearCacheOnLoad' => true,
	'version' => '1.0.0',
	'constraints' => [
		'depends' => [
			'typo3' => '13.4.0-13.4.99',
			'femanager' => '13.3.0-13.3.99',
			'friendlycaptcha_official' => '2.3.0-2.3.99',
		],
	],
];