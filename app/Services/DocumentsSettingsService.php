<?php

namespace App\Services;

use Config\DocumentsSettings;

class DocumentsSettingsService
{
    /** @var \CodeIgniter\Settings\Settings */
    protected $settings;

    /** @var DocumentsSettings */
    protected $defaults;

    public function __construct()
    {
        $this->settings = setting();
        $this->defaults = new DocumentsSettings();
    }

    /**
     * Returns all documents-related settings with defaults applied.
     */
    public function getSettings(): array
    {
        return [
            'is_used_on_proforma' => $this->get('is_used_on_proforma'),
        ];
    }

    /**
     * Returns a single documents setting with default applied.
     */
    public function get(string $key)
    {
        switch ($key) {
            case 'is_used_on_proforma':
                $value = $this->settings->get('Documents.is_used_on_proforma');

                if ($value === null || $value === '') {
                    $value = $this->defaults->is_used_on_proforma;
                }

                if (is_string($value) && $value !== '') {
                    return [$value];
                }

                return is_array($value) ? $value : [];

            default:
                return null;
        }
    }

    /**
     * Saves one or more documents settings into Bonfire's settings table.
     */
    public function saveSettings(array $data): bool
    {
        if (array_key_exists('is_used_on_proforma', $data)) {
            $selected = $data['is_used_on_proforma'];

            if (! is_array($selected)) {
                $selected = $selected ? [$selected] : [];
            }

            $this->settings->set('Documents.is_used_on_proforma', $selected);
        }

        return true;
    }
}
