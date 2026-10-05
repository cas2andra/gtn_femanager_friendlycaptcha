<?php
namespace Gtn\GtnFriendlyCaptcha;

use TYPO3\CMS\Core\Context\Context;
use TYPO3\CMS\Core\Utility\GeneralUtility;

class LanguageCode
{

    public function get() {

        $context = GeneralUtility::makeInstance(Context::class);

        /** @var TYPO3\CMS\Core\Site\Entity\Site $site */
        $site = $GLOBALS['TYPO3_REQUEST']->getAttribute('site');
        $langId = $context->getPropertyFromAspect('language', 'id');

        /** @var TYPO3\CMS\Core\Site\Entity\SiteLanguage $language */
        $language = $site->getLanguageById($langId);

        $locale = $language->getLocale();
        $langCode = $locale ? $locale->getLanguageCode() : 'de';

        return $langCode;
    }

}