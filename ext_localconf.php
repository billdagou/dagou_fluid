<?php
defined('TYPO3_MODE') || die();

\TYPO3\CMS\Core\Utility\ExtensionManagementUtility::addTypoScriptSetup(trim('
    config.pageTitleProviders {
        customize {
            provider = Dagou\DagouFluid\PageTitle\CustomizedPageTitleProvider
            before = seo
        }
    }
'));

$GLOBALS['TYPO3_CONF_VARS']['SYS']['fluid']['namespaces']['df'] = [
    'Dagou\\DagouFluid\\ViewHelpers',
];