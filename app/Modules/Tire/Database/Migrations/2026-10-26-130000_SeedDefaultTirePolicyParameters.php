<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Adds the initial policy values from the Tire Management System requirements. */
final class SeedDefaultTirePolicyParameters extends Migration
{
    private const DEFAULTS = [
        [
            'parameter_code' => 'standard_tire_pressure',
            'parameter_name' => 'Standard tire pressure (bar)',
            'value_number'   => 8.5,
            'value_text'     => null,
            'description'    => 'Required tire pressure for normal operation.',
        ],
        [
            'parameter_code' => 'low_pressure_warning_percent',
            'parameter_name' => 'Low pressure warning (%)',
            'value_number'   => 10,
            'value_text'     => null,
            'description'    => 'Pressure below the standard by this percentage requires attention.',
        ],
        [
            'parameter_code' => 'low_pressure_value',
            'parameter_name' => 'Low pressure warning value (bar)',
            'value_number'   => 7.65,
            'value_text'     => null,
            'description'    => 'Warning threshold calculated from 8.5 bar standard pressure at 10% below standard.',
        ],
        [
            'parameter_code' => 'minimum_truck_tread_depth',
            'parameter_name' => 'Minimum tread depth for truck (mm)',
            'value_number'   => 3.0,
            'value_text'     => null,
            'description'    => 'Minimum safe tread depth for a tire installed on a truck.',
        ],
        [
            'parameter_code' => 'minimum_trailer_tread_depth',
            'parameter_name' => 'Minimum tread depth for trailer (mm)',
            'value_number'   => 1.6,
            'value_text'     => null,
            'description'    => 'Minimum operational tread depth for a tire installed on a trailer.',
        ],
        [
            'parameter_code' => 'premium_brand_truck_limit',
            'parameter_name' => 'Premium brand truck limit (km)',
            'value_number'   => 70000,
            'value_text'     => null,
            'description'    => 'Recommended distance before a premium tire rotates from truck to trailer.',
        ],
        [
            'parameter_code' => 'premium_brand_total_life',
            'parameter_name' => 'Premium brand total life (km)',
            'value_number'   => 100000,
            'value_text'     => null,
            'description'    => 'Expected total distance across truck and trailer service.',
        ],
        [
            'parameter_code' => 'china_brand_truck_limit',
            'parameter_name' => 'China brand truck limit (km)',
            'value_number'   => 60000,
            'value_text'     => null,
            'description'    => 'Recommended distance before a China brand tire rotates from truck to trailer.',
        ],
        [
            'parameter_code' => 'china_brand_total_life',
            'parameter_name' => 'China brand total life (km)',
            'value_number'   => 80000,
            'value_text'     => null,
            'description'    => 'Expected total distance across truck and trailer service.',
        ],
        [
            'parameter_code' => 'long_storage_days',
            'parameter_name' => 'Long storage limit (days)',
            'value_number'   => 730,
            'value_text'     => null,
            'description'    => 'Maximum days a new tire should remain in storage before a warning is raised.',
        ],
        [
            'parameter_code' => 'allowed_tire_service_locations',
            'parameter_name' => 'Allowed tire service locations',
            'value_number'   => null,
            'value_text'     => 'Addis Ababa, Dire Dawa, Decheto',
            'description'    => 'Official locations where tire replacement service is allowed.',
        ],
    ];

    public function up(): void
    {
        $effectiveDate = date('Y-m-d');
        $now           = date('Y-m-d H:i:s');

        foreach (self::DEFAULTS as $parameter) {
            $exists = $this->db->table('tire_policy_parameters')
                ->where('parameter_code', $parameter['parameter_code'])
                ->countAllResults() > 0;

            if ($exists) {
                continue;
            }

            $this->db->table('tire_policy_parameters')->insert([
                ...$parameter,
                'effective_date' => $effectiveDate,
                'is_active'      => 1,
                'created_by'     => null,
                'updated_by'     => null,
                'created_at'     => $now,
                'updated_at'     => $now,
            ]);
        }
    }

    public function down(): void
    {
        // These rows become user-managed policy as soon as the migration runs.
        // Retain them on rollback to avoid deleting values that may have been edited.
    }
}
