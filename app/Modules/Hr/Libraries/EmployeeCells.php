<?php

namespace App\Modules\Employees\Libraries;

/**
 * Provides view cells for Employees
 */
class EmployeeCells
{
    protected $viewPrefix = 'App\Modules\Hr\Views\employees\\';

    /**
     * Displays the form fields for employees meta fields.
     *
     * @param mixed $employee
     */
    public function metaFormFields($employee)
    {
        return view($this->viewPrefix . '_meta', [
            'fieldGroups' => $this->augmentMetafields(),
            'employee'        => $employee,
        ]);
    }

    private function augmentMetafields()
    {
        $metaFields    = setting('Employees.metaFields');
        $metaFieldsUpd = [];

        foreach ($metaFields as $fieldGroup => $groupValue) {
            foreach ($groupValue as $key => $value) {
                if (! isset($value['label'])) {
                    $metaFields[$fieldGroup][$key]['label'] = esc(ucwords(strtolower(str_replace(['-', '_'], ' ', $key))));
                } elseif (lang($value['label']) !== $value['label']) {
                    // if !==, there is a translation string, use it
                    $metaFields[$fieldGroup][$key]['label'] = lang($value['label']);
                }
            }
            // dd(lang($fieldGroup));
            if (lang($fieldGroup) !== $fieldGroup) {
                $metaFieldsUpd[lang($fieldGroup)] = $metaFields[$fieldGroup];
            } else {
                $metaFieldsUpd[$fieldGroup] = $metaFields[$fieldGroup];
            }
        }

        return $metaFieldsUpd;
    }
}
