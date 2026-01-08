<?php
namespace Dagou\DagouFluid\ViewHelpers\Html;

use Dagou\DagouFluid\Traits\PageRendererTrait;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

final class BaseUrlViewHelper extends AbstractViewHelper {
    use PageRendererTrait;

    /**
     * @return void
     */
    public function render(): void {
        $pageRenderer = $this->getPageRenderer();

        $pageRenderer->setHeadTag(
            $pageRenderer->getHeadTag()
                .'<base href="'.GeneralUtility::getIndpEnv('TYPO3_SITE_URL').'"'
                    .($pageRenderer->getDocType()->isXmlCompliant() ? ' /' : '')
                .'>'
        );
    }
}