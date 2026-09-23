<?php

namespace App\Modules\Aftersales\Libraries;

/**
 * Provides view cells for Aftersales
 */
class DepartmentCells
{
    protected $viewPrefix = 'App\Modules\Crm\Views\aftersales\\';

    /**
     * Displays the form fields for Aftersales meta fields.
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
        $metaFields    = setting('Aftersales.metaFields');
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
