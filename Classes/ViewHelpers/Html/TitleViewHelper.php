<?php
namespace Dagou\DagouFluid\ViewHelpers\Html;

use Dagou\DagouFluid\Traits\PageRendererTrait;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

final class TitleViewHelper extends AbstractViewHelper {
    use PageRendererTrait;

    /**
     * @return void
     */
    public function render(): void {
        $this->getPageRenderer()->setTitle(
            $this->renderChildren()
        );
    }
}