<?php

namespace App\Modules\Bsc\Libraries;

/**
 * Provides view cells for BscPerspectives
 */
class BscPerspectivesCells
{
    protected $viewPrefix = 'App\Modules\Bsc\bsc_perspectives\Views\\';

    /**
     * Displays the form fields for BscPerspectives meta fields.
     *
     * @param mixed $transfer
     */
    public function metaFormFields($transfer)
    {
        return view($this->viewPrefix . '_meta', [
            'fieldGroups' => $this->augmentMetafields(),
            'transfer'        => $transfer,
        ]);
    }

    private function augmentMetafields()
    {
        $metaFields    = setting('Transfers.metaFields');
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
