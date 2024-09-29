<?php

namespace App\Modules\Qpmitems\Libraries;

/**
 * Provides view cells for Qpmitems
 */
class QpmitemCells
{
    protected $viewPrefix = 'App\Modules\Qpmitems\Views\\';

    /**
     * Displays the form fields for qpmitems meta fields.
     */
    public function metaFormFields($qpmitem)
    {
        return view($this->viewPrefix . '_meta', [
            'fieldGroups' => $this->augmentMetafields(),
            'qpmitem' => $qpmitem,
        ]);
    }

    private function augmentMetafields()
    {
        $metaFields = setting('Qpmitems.metaFields');
        $metaFieldsUpd = [];
        foreach ($metaFields as $fieldGroup => $groupValue) {
            foreach ($groupValue as $key => $value) {
                if (!isset($value['label'])) {
                    $metaFields[$fieldGroup][$key]['label'] = esc(ucwords(strtolower(str_replace(['-', '_'], ' ', $key))));
                } elseif (lang($value['label']) !== $value['label']) {
                    // if !==, there is a translation string, use it
                    $metaFields[$fieldGroup][$key]['label'] = lang($value['label']);
                }
            }
            //dd(lang($fieldGroup));
            if (lang($fieldGroup) !== $fieldGroup) {
                $metaFieldsUpd[lang($fieldGroup)] = $metaFields[$fieldGroup];
            }
            else {
                $metaFieldsUpd[$fieldGroup] = $metaFields[$fieldGroup];
            }
        }
        return $metaFieldsUpd;
    }
}
