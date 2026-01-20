<?php
namespace Dagou\DagouFluid\ViewHelpers\Seo;

use Dagou\DagouFluid\ViewHelpers\Seo\Canonical\CanonicalGenerator;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

final class CanonicalViewHelper extends AbstractViewHelper {
    /**
     * @return string
     */
    public function render(): string {
        return $this->renderingContext->hasAttribute(ServerRequestInterface::class) ?
            $this->getCanonicalGenerator()
                ->generate([
                    'request' => $this->renderingContext->getAttribute(ServerRequestInterface::class),
                ]) : '';
    }

    /**
     * @return \TYPO3\CMS\Seo\Canonical\CanonicalGenerator
     */
    protected function getCanonicalGenerator(): object {
        return GeneralUtility::makeInstance(CanonicalGenerator::class);
    }
}