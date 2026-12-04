<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Prerequisite fixes for Tire Inspection Module:
 * 1. Correct policy parameter units and values (e.g. china_brand_total_life unit birr -> km).
 * 2. Log changes to tire_policy_parameter_history.
 * 3. Seed truck_limit_km and total_life_km on tire_brand_categories for Premium (70k/100k) and China (60k/80k).
 * 4. Ensure tire_positions 1-1L is active and allowed_tire_service_locations restored.
 */
final class FixTirePolicyAndBrandCategories extends Migration
{
    public function up(): void
    {
        $db = $this->db;

        // 1. Fix china_brand_total_life unit in tire_policy_parameters
        if ($db->tableExists('tire_policy_parameters')) {
            $row = $db->table('tire_policy_parameters')
                ->where('parameter_code', 'china_brand_total_life')
                ->get()
                ->getRowArray();

            if ($row !== null && ($row['unit_name'] !== 'kilometer' || $row['unit_symbol'] !== 'km')) {
                // Log old state to tire_policy_parameter_history if table exists
                if ($db->tableExists('tire_policy_parameter_history')) {
                    $db->table('tire_policy_parameter_history')->insert([
                        'source_parameter_id' => $row['id'],
                        'parameter_code'      => $row['parameter_code'],
                        'parameter_name'      => $row['parameter_name'] ?? 'China Brand Total Life',
                        'value_number'        => $row['value_number'],
                        'value_text'          => $row['value_text'] ?? null,
                        'effective_date'      => $row['effective_date'] ?? date('Y-m-d'),
                        'description'         => 'Correcting unit from birr/ETB to km/kilometer prior to inspection engine deployment',
                        'is_active'           => $row['is_active'] ?? 1,
                        'changed_by'          => 1,
                        'changed_at'          => date('Y-m-d H:i:s'),
                        'unit_id'             => $row['unit_id'] ?? null,
                        'unit_name'           => $row['unit_name'] ?? 'birr',
                        'unit_symbol'         => $row['unit_symbol'] ?? 'ETB',
                    ]);
                }

                $db->table('tire_policy_parameters')
                    ->where('id', $row['id'])
                    ->update([
                        'unit_name'   => 'kilometer',
                        'unit_symbol' => 'km',
                        'updated_at'  => date('Y-m-d H:i:s'),
                    ]);
            }

            // Restore allowed_tire_service_locations if soft-deleted
            $db->table('tire_policy_parameters')
                ->where('parameter_code', 'allowed_tire_service_locations')
                ->update([
                    'deleted_at' => null,
                    'is_active'  => 1,
                ]);

            // Ensure parameter '34' is inactive
            $db->table('tire_policy_parameters')
                ->where('parameter_code', '34')
                ->update([
                    'is_active' => 0,
                ]);
        }

        // 2. Update tire_brand_categories for Premium (70k / 100k) and China (60k / 80k)
        if ($db->tableExists('tire_brand_categories')) {
            // Premium category (id=1 or policy_basis='premium' or category_name='Premium')
            $db->table('tire_brand_categories')
                ->groupStart()
                    ->where('id', 1)
                    ->orWhere('policy_basis', 'premium')
                    ->orWhere('category_name', 'Premium')
                ->groupEnd()
                ->update([
                    'truck_limit_km' => 70000.00,
                    'total_life_km'  => 100000.00,
                    'updated_at'     => date('Y-m-d H:i:s'),
                ]);

            // China category (id=2 or policy_basis='china' or category_name='China')
            $db->table('tire_brand_categories')
                ->groupStart()
                    ->where('id', 2)
                    ->orWhere('policy_basis', 'china')
                    ->orWhere('category_name', 'China')
                ->groupEnd()
                ->update([
                    'truck_limit_km' => 60000.00,
                    'total_life_km'  => 80000.00,
                    'updated_at'     => date('Y-m-d H:i:s'),
                ]);
        }

        // 3. Ensure tire_positions 1-1L is active
        if ($db->tableExists('tire_positions')) {
            $db->table('tire_positions')
                ->where('position_code', '1-1L')
                ->where('asset_type', 'truck')
                ->update([
                    'is_active'  => 1,
                    'deleted_at' => null,
                ]);
        }
    }

    public function down(): void
    {
        // Safe idempotent down migration
    }
}
