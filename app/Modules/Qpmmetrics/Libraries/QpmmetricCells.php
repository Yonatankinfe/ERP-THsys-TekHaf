<?php

namespace App\Modules\Qpmmetrics\Libraries;

/**
 * Provides view cells for Qpmmetrics
 */
class QpmmetricCells
{
    protected $viewPrefix = 'App\Modules\Qpmmetrics\Views\\';

    /**
     * Displays the form fields for qpmitems meta fields.
     */
    public function metaFormFields($qpmmetric)
    {
        return view($this->viewPrefix . '_meta', [
            'fieldGroups' => $this->augmentMetafields(),
            'qpmmetric' => $qpmmetric,
        ]);
    }

    private function augmentMetafields()
    {
        $metaFields = setting('Qpmmetrics.metaFields');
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
