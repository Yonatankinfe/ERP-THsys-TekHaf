<?php

namespace App\Modules\Leaves\Libraries;

/**
 * Provides view cells for Leaves
 */
class DepartmentCells
{
    protected $viewPrefix = 'App\Modules\Hr\Views\leaves\\';

    /**
     * Displays the form fields for leaves meta fields.
     *
     * @param mixed $leave
     */
    public function metaFormFields($leave)
    {
        return view($this->viewPrefix . '_meta', [
            'fieldGroups' => $this->augmentMetafields(),
            'leave'        => $leave,
        ]);
    }

    private function augmentMetafields()
    {
        $metaFields    = setting('Leaves.metaFields');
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
