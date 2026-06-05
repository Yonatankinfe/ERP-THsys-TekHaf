<?php

namespace App\Modules\Grievances\Libraries;

/**
 * Provides view cells for Grievances
 */
class GrievanceCells
{
    protected $viewPrefix = 'App\Modules\Grievances\Views\\';

    /**
     * Displays the form fields for grievances meta fields.
     *
     * @param mixed $grievance
     */
    public function metaFormFields($grievance)
    {
        return view($this->viewPrefix . '_meta', [
            'fieldGroups' => $this->augmentMetafields(),
            'grievance'        => $grievance,
        ]);
    }

    private function augmentMetafields()
    {
        $metaFields    = setting('Grievances.metaFields');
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
