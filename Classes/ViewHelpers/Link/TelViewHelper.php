<?php
namespace Dagou\DagouFluid\ViewHelpers\Link;

use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractTagBasedViewHelper;

final class TelViewHelper extends AbstractTagBasedViewHelper {
    /**
     * @var string
     */
    protected $tagName = 'a';

    /**
     * @return void
     */
    public function initializeArguments(): void {
        parent::initializeArguments();

        $this->registerArgument('tel', 'string', 'The phone number to be turned into a link', TRUE);
        $this->registerArgument('transform', 'array', 'Transform the phone number format in the link text');
        $this->registerArgument('escape', 'bool', 'Escape special characters', FALSE, TRUE);
    }

    /**
     * @return string
     */
    public function render(): string {
        $linkHref = 'tel:'.$this->arguments['tel'];
        $linkText = $this->arguments['transform'] ? preg_replace($this->arguments['transform']['from'], $this->arguments['transform']['to'], $this->arguments['tel']) : $this->arguments['tel'];

        $tagContent = $this->renderChildren();
        if ($tagContent !== NULL) {
            $linkText = $tagContent;
        }

        $this->tag->setContent($linkText);
        $this->tag->addAttribute('href', $linkHref, $this->arguments['escape']);
        $this->tag->forceClosingTag(TRUE);

        return $this->tag->render();
    }
}