<?php
namespace Dagou\DagouFluid\ViewHelpers\Html;

use Dagou\DagouFluid\PageTitle\CustomizedPageTitleProvider;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class TitleViewHelper extends AbstractViewHelper {
    public function render() {
        GeneralUtility::makeInstance(CustomizedPageTitleProvider::class)->setTitle(
            $this->renderChildren()
        );
    }
}