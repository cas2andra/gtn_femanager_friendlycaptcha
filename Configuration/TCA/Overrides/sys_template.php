<?php

defined('TYPO3') || die();

/**
 * Include Static TypoScript
 */
\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addStaticFile(
    'gtn_friendlycaptcha',
    'Configuration/TypoScript',
    'GTN friendly capcha configuration (after Powermail Template)'
);
