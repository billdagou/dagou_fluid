<?php
namespace Dagou\DagouFluid\ViewHelpers\Http\Download;

use Dagou\DagouFluid\ViewHelpers\Http\DownloadViewHelper;
use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

class CsvViewHelper extends AbstractViewHelper {
    public function initializeArguments() {
        $this->registerArgument('data', 'array', 'CSV data', TRUE);
    }

    public function render(): string {
        $this->viewHelperVariableContainer->add(
            DownloadViewHelper::class,
            'filename',
            ($this->viewHelperVariableContainer->get(DownloadViewHelper::class, 'filename') ?: 'Data')
                .'.csv'
        );

        return implode(
            LF,
            array_map(
                function(array $line): string {
                    return implode(
                        ',',
                        array_map(
                            function($column = NULL): string {
                                return '"'
                                    .($column === NULL ? 'NULL' : str_replace('"', '\\"', $column))
                                    .'"';
                            },
                            $line
                        )
                    );
                },
                $this->arguments['data'] ?? $this->renderChildren()
            )
        );
    }
}