<?php

namespace App\Modules\Departments\Libraries;

/**
 * Provides view cells for Departments
 */
class DepartmentCells
{
    protected $viewPrefix = 'App\Modules\Departments\Views\\';

    /**
     * Displays the form fields for departments meta fields.
     *
     * @param mixed $department
     */
    public function metaFormFields($department)
    {
        return view($this->viewPrefix . '_meta', [
            'fieldGroups' => $this->augmentMetafields(),
            'department'        => $department,
        ]);
    }

    private function augmentMetafields()
    {
        $metaFields    = setting('Departments.metaFields');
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
