<?php
namespace Dagou\DagouFluid\ViewHelpers;

use TYPO3\CMS\Fluid\ViewHelpers\FormViewHelper as FluidFormViewHelper;

final class FormViewHelper extends FluidFormViewHelper {
    /**
     * @return string
     */
    public function render(): string {
        $this->addFormObjectNameToViewHelperVariableContainer();
        $this->addFormObjectToViewHelperVariableContainer();
        $this->addFieldNamePrefixToViewHelperVariableContainer();
        $this->addFormFieldNamesToViewHelperVariableContainer();

        $formContent = $this->renderChildren();

        $this->removeFieldNamePrefixFromViewHelperVariableContainer();
        $this->removeFormObjectFromViewHelperVariableContainer();
        $this->removeFormObjectNameFromViewHelperVariableContainer();
        $this->removeFormFieldNamesFromViewHelperVariableContainer();
        $this->removeCheckboxFieldNamesFromViewHelperVariableContainer();

        return $formContent;
    }
}