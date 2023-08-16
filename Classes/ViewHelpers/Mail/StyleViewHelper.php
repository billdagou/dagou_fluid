<?php
namespace Dagou\DagouFluid\ViewHelpers\Mail;

use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class StyleViewHelper extends AbstractViewHelper {
    /**
     * @var bool
     */
    protected $escapeOutput = FALSE;

    public function initializeArguments() {
        $this->registerArgument('href', 'string', 'Define the URL of the resource (absolute or relative).');
    }

    /**
     * @return string
     */
    public function render(): string {
        $content = file_get_contents(
            GeneralUtility::getFileAbsFileName($this->arguments['href'])
        );

        return $content ? '<style>'.$content.'</style>' : '';
    }
}