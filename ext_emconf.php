<?php

/***************************************************************
 * Extension Manager/Repository config file for ext: "gtn_friendlycaptcha"
 *
 * Manual updates:
 * Only the data in the array - anything else is removed by next write.
 * "version" and "dependencies" must not be touched!
 ***************************************************************/

$EM_CONF[$_EXTKEY] = array(
	'title' => 'Gtn friendly captcha',
	'description' => 'Friendly Captcha v1 for TYPO3 13.4 and Powermail 13.3',
	'category' => 'plugin',
	'author' => 'Sergey Zavarzin',
	'author_email' => 'szavarzin@gtn-solutions.com',
	'state' => 'alpha',
	'internal' => '',
	'uploadfolder' => '0',
	'createDirs' => '',
	'clearCacheOnLoad' => 0,
	'version' => '0.3.0',
	'autoload' => ['psr-4' => ['Gtn\\GtnFriendlyCaptcha\\' => 'Classes']],
	'constraints' => array(
		'depends' => array(
            'php' => '8.2.0-8.4.99',
			'typo3' => '13.4.0-13.4.99',
			'powermail' => '13.3.0-13.3.99',
		),
		'conflicts' => array(
		),
		'suggests' => array(
		),
	),
);