<?php
namespace Dagou\DagouFluid\ViewHelpers\Link;

use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractTagBasedViewHelper;

class TelViewHelper extends AbstractTagBasedViewHelper {
    /**
     * @var string
     */
    protected $tagName = 'a';

    public function initializeArguments() {
        parent::initializeArguments();
        $this->registerArgument('tel', 'string', 'The phone number to be turned into a link', TRUE);
        $this->registerArgument('transform', 'array', 'Transform the phone number format in the link text');
        $this->registerArgument('escape', 'bool', 'Escape special characters', FALSE, TRUE);
        $this->registerUniversalTagAttributes();
        $this->registerTagAttribute('name', 'string', 'Specifies the name of an anchor');
        $this->registerTagAttribute('rel', 'string', 'Specifies the relationship between the current document and the linked document');
        $this->registerTagAttribute('rev', 'string', 'Specifies the relationship between the linked document and the current document');
        $this->registerTagAttribute('target', 'string', 'Specifies where to open the linked document');
    }

    /**
     * @return string
     */
    public function render() {
/*        $tel = $this->arguments['tel'];

        $linkHref = 'tel:'.$tel;
        $linkText = preg_replace('/(\d{3})(\d{3})(\d{4})/', '($1) $2-$3', $tel);

        $tagContent = $this->renderChildren();
        if ($tagContent !== NULL) {
            $linkText = $tagContent;
        }

        $this->tag->setContent($linkText);
        $this->tag->addAttribute('href', $linkHref, TRUE);
        $this->tag->forceClosingTag(TRUE);

        return $this->tag->render();

*/
        $tel = $this->arguments['tel'];

        $linkHref = 'tel:'.$tel;
        $linkText = $this->arguments['transform'] ? preg_replace($this->arguments['transform']['from'], $this->arguments['transform']['to'], $tel) : $tel;
print_r($this->arguments['transform']['from'].' | '.$this->arguments['transform']['to']);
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