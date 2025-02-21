<?php

namespace App\Modules\VehiclesIdentification\Libraries;

/**
 * Provides view cells for VehiclesIdentification
 */
class VehiclesIdentificationCells
{
    protected $viewPrefix = 'App\Modules\VehiclesIdentification\Views\\';

    /**
     * Displays the form fields for items meta fields.
     */
    public function metaFormFields($item)
    {
        return view($this->viewPrefix . '_meta', [
            'fieldGroups' => $this->augmentMetafields(),
            'item' => $item,
        ]);
    }

    private function augmentMetafields()
    {
        $metaFields = setting('VehiclesIdentification.metaFields');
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
