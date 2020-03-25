<?php
namespace Dagou\DagouFluid\ViewHelpers\Typo3;

use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class ApplicationContextViewHelper extends AbstractViewHelper {
    /**
     * @return string
     */
    public function render(): string {
        return GeneralUtility::getApplicationContext();
    }
}