<?php

namespace App\Modules\Hr\Libraries;

/**
 * Provides view cells for Performances
 */
class PerformanceCells
{
    protected $viewPrefix = 'App\Modules\Hr\Views\\';

    /**
     * Displays the form fields for performances meta fields.
     *
     * @param mixed $performance
     */
    public function metaFormFields($performance)
    {
        return view($this->viewPrefix . '_meta', [
            'fieldGroups' => $this->augmentMetafields(),
            'performance'        => $performance,
        ]);
    }

    private function augmentMetafields()
    {
        $metaFields    = setting('Performances.metaFields');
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
