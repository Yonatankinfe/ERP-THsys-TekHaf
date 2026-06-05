<?php

namespace App\Modules\Hr\Libraries;

/**
 * Provides view cells for Personnels
 */
class BranchCells
{
    protected $viewPrefix = 'App\Modules\Hr\Views\personnels\\';

    /**
     * Displays the form fields for personnels meta fields.
     *
     * @param mixed $branch
     */
    public function metaFormFields($branch)
    {
        return view($this->viewPrefix . '_meta', [
            'fieldGroups' => $this->augmentMetafields(),
            'branch'        => $branch,
        ]);
    }

    private function augmentMetafields()
    {
        $metaFields    = setting('Personnels.metaFields');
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
