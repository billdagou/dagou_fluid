<?php
namespace Dagou\DagouFluid\PageTitle;

use TYPO3\CMS\Core\PageTitle\AbstractPageTitleProvider;

class CustomizedPageTitleProvider extends AbstractPageTitleProvider {
    /**
     * @param string $title
     */
    public function setTitle(string $title) {
        $this->title = $title;
    }
}