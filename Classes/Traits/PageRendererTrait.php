<?php
namespace Dagou\DagouFluid\Traits;

use TYPO3\CMS\Core\Page\PageRenderer;
use TYPO3\CMS\Core\Utility\GeneralUtility;

trait PageRendererTrait {
    /**
     * @return \TYPO3\CMS\Core\Page\PageRenderer
     */
    protected function getPageRenderer(): PageRenderer {
        return GeneralUtility::makeInstance(PageRenderer::class);
    }
}