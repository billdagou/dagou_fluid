<?php
namespace Dagou\DagouFluid\ViewHelpers\Html;

use Dagou\DagouFluid\Traits\PageRendererTrait;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

final class MetaViewHelper extends AbstractViewHelper {
    use PageRendererTrait;

    /**
     * @return void
     */
    public function initializeArguments(): void {
        $this->registerArgument('type', 'string', 'The type of the meta tag. Allowed values are property, name or http-equiv', FALSE, 'name');
        $this->registerArgument('name', 'string', 'The name of the property to add', TRUE);
        $this->registerArgument('content', 'string', 'The content of the meta tag');
    }

    /**
     * @return void
     */
    public function render(): void {
        $this->getPageRenderer()->setMetaTag(
            $this->arguments['type'],
            $this->arguments['name'],
            $this->arguments['content'] ?? $this->renderChildren()
        );
    }
}