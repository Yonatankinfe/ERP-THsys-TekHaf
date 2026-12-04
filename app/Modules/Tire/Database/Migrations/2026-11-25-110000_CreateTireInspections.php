<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;
use Throwable;

/** Adds inspection storage and repairs tire-policy prerequisites without replacing live rows. */
final class CreateTireInspections extends Migration
{
    private const PERMISSIONS = [
        'tire.inspection.view' => 'Can view tire inspection queue and findings',
        'tire.inspection.create' => 'Can record tire inspection measurements',
        'tire.inspection.edit' => 'Can edit own draft or returned tire inspections',
        'tire.inspection.submit' => 'Can submit tire inspection findings',
        'tire.inspection.verify' => 'Can verify submitted tire inspections',
        'tire.inspection.approve' => 'Can approve tire decisions and link work orders',
        'tire.inspection.override' => 'Can override a safety-fail tire finding',
    ];

    private const GROUP_GRANTS = [
        'superadmin' => ['view', 'create', 'edit', 'submit', 'verify', 'approve', 'override'],
        'transport_operation_manager' => ['view', 'create', 'edit', 'submit', 'verify', 'approve'],
        'transport_operation_officer' => ['view', 'create', 'edit', 'submit'],
        'maintenance_manager' => ['view', 'create', 'edit', 'submit'],
        'maintenance_team_manager' => ['view', 'create', 'edit', 'submit'],
        'maintenance_team_leader' => ['view', 'create', 'edit', 'submit'],
        'mechanic' => ['view', 'create', 'edit', 'submit'],
    ];

    public function up(): void
    {
        $this->restoreAndSeedPositions();
        $this->repairPolicyPrerequisites();
        $this->seedBrandCategoryLimits();
        $this->ensureInspectionNumberTrackerIndex();
        $this->createInspectionsTable();
        $this->createPhotosTable();
        $this->grantPermissionsAdditively();
    }

    public function down(): void
    {
        // Preserve inspection evidence and Shield grants if this migration is rolled back.
    }

    private function createInspectionsTable(): void
    {
        if ($this->db->tableExists('tire_inspections')) return;

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'hash_id' => ['type' => 'VARCHAR', 'constraint' => 32],
            'inspection_number' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'request_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'tire_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'assignment_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'vehicle_id' => ['type' => 'INT', 'constraint' => 11],
            'trailer_id' => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'position_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'asset_type' => ['type' => 'VARCHAR', 'constraint' => 20],
            'inspector_employee_id' => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'inspector_user_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'inspection_date' => ['type' => 'DATE'],
            'inspected_at' => ['type' => 'DATETIME', 'null' => true],
            'odometer' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'unsigned' => true, 'null' => true],
            'pressure_bar' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'unsigned' => true, 'null' => true],
            'tread_depth_mm' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'unsigned' => true, 'null' => true],
            'tread_measured_at' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'crack_flag' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'wire_exposed_flag' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'bulge_flag' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'sidewall_damage_flag' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'puncture_flag' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'cut_flag' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'uneven_wear_flag' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'safety_fail' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'system_recommendation' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'recommendation_reason' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'severity' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'rotation_eligible' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'axle_mismatch' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'axle_mismatch_note' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'long_storage_restriction' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'inspector_finding' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'override_reason' => ['type' => 'TEXT', 'null' => true],
            'technical_notes' => ['type' => 'TEXT', 'null' => true],
            'driver_negligence_flag' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'negligence_note' => ['type' => 'TEXT', 'null' => true],
            'policy_pressure_standard' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'policy_pressure_low' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'policy_low_warning_percent' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'policy_min_tread' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'policy_min_trailer_tread' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'policy_truck_limit_km' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true],
            'policy_total_life_km' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true],
            'policy_long_storage_days' => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'policy_effective_date' => ['type' => 'DATE', 'null' => true],
            'policy_parameter_ids' => ['type' => 'TEXT', 'null' => true],
            'snapshot_serial_no' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'snapshot_brand' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'snapshot_brand_category' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'snapshot_specification' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'snapshot_installed_date' => ['type' => 'DATE', 'null' => true],
            'snapshot_installed_km' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true],
            'snapshot_segment_km' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true],
            'snapshot_total_km' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true],
            'snapshot_days_in_service' => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'snapshot_repair_cost' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'null' => true],
            'status' => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'DRAFT'],
            'verified_by' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'verified_at' => ['type' => 'DATETIME', 'null' => true],
            'verification_note' => ['type' => 'TEXT', 'null' => true],
            'approved_by' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'approved_at' => ['type' => 'DATETIME', 'null' => true],
            'physical_visit_confirmed' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'physical_visit_at' => ['type' => 'DATETIME', 'null' => true],
            'authorized_source' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'selected_tire_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'decision_reason' => ['type' => 'TEXT', 'null' => true],
            'work_order_id' => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'maintenance_request_id' => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'transport_head_approved_by' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'transport_head_approved_at' => ['type' => 'DATETIME', 'null' => true],
            'created_by' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'updated_by' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('hash_id', 'uq_tire_inspections_hash');
        $this->forge->addUniqueKey('inspection_number', 'uq_tire_inspections_number');
        $this->forge->addKey('request_id', false, false, 'idx_tire_inspections_request');
        $this->forge->addKey('tire_id', false, false, 'idx_tire_inspections_tire');
        $this->forge->addKey(['vehicle_id', 'inspection_date'], false, false, 'idx_tire_inspections_vehicle_date');
        $this->forge->addKey('status', false, false, 'idx_tire_inspections_status');
        $this->forge->addKey('inspector_user_id', false, false, 'idx_tire_inspections_inspector');
        $this->forge->addKey('safety_fail', false, false, 'idx_tire_inspections_safety_fail');
        $this->forge->addKey('deleted_at', false, false, 'idx_tire_inspections_deleted');

        $this->addForeignKeyWhenTypesMatch('request_id', 'tire_requests', 'id', 'CASCADE', 'fk_tire_inspections_request');
        $this->addForeignKeyWhenTypesMatch('tire_id', 'tires', 'id', 'SET NULL', 'fk_tire_inspections_tire');
        $this->addForeignKeyWhenTypesMatch('assignment_id', 'tire_assignments', 'id', 'SET NULL', 'fk_tire_inspections_assignment');
        $this->addForeignKeyWhenTypesMatch('vehicle_id', 'vehicles', 'id', 'RESTRICT', 'fk_tire_inspections_vehicle');
        $this->addForeignKeyWhenTypesMatch('trailer_id', 'vehicles', 'id', 'SET NULL', 'fk_tire_inspections_trailer');
        $this->addForeignKeyWhenTypesMatch('position_id', 'tire_positions', 'id', 'RESTRICT', 'fk_tire_inspections_position');
        $this->addForeignKeyWhenTypesMatch('inspector_employee_id', 'employees', 'id', 'SET NULL', 'fk_tire_inspections_employee');
        $this->addForeignKeyWhenTypesMatch('inspector_user_id', 'users', 'id', 'RESTRICT', 'fk_tire_inspections_inspector_user');
        $this->addForeignKeyWhenTypesMatch('verified_by', 'users', 'id', 'SET NULL', 'fk_tire_inspections_verifier');
        $this->addForeignKeyWhenTypesMatch('approved_by', 'users', 'id', 'SET NULL', 'fk_tire_inspections_approver');
        $this->addForeignKeyWhenTypesMatch('selected_tire_id', 'tires', 'id', 'SET NULL', 'fk_tire_inspections_selected_tire');
        $this->addForeignKeyWhenTypesMatch('work_order_id', 'work_orders', 'id', 'SET NULL', 'fk_tire_inspections_work_order');
        $this->addForeignKeyWhenTypesMatch('maintenance_request_id', 'maintenance_requests', 'id', 'SET NULL', 'fk_tire_inspections_maintenance_request');
        $this->addForeignKeyWhenTypesMatch('transport_head_approved_by', 'users', 'id', 'SET NULL', 'fk_tire_inspections_transport_head');
        $this->addForeignKeyWhenTypesMatch('created_by', 'users', 'id', 'SET NULL', 'fk_tire_inspections_created_by');
        $this->addForeignKeyWhenTypesMatch('updated_by', 'users', 'id', 'SET NULL', 'fk_tire_inspections_updated_by');
        $this->forge->createTable('tire_inspections', true, ['ENGINE' => 'InnoDB', 'CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_general_ci']);
    }

    private function createPhotosTable(): void
    {
        if ($this->db->tableExists('tire_inspection_photos')) return;

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'inspection_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'file_path' => ['type' => 'VARCHAR', 'constraint' => 255],
            'caption' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'uploaded_by' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('inspection_id', false, false, 'idx_tire_inspection_photos_inspection');
        $this->addForeignKeyWhenTypesMatch('inspection_id', 'tire_inspections', 'id', 'CASCADE', 'fk_tire_inspection_photos_inspection', 'tire_inspection_photos');
        $this->addForeignKeyWhenTypesMatch('uploaded_by', 'users', 'id', 'SET NULL', 'fk_tire_inspection_photos_uploaded_by', 'tire_inspection_photos');
        $this->forge->createTable('tire_inspection_photos', true, ['ENGINE' => 'InnoDB', 'CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_general_ci']);
    }

    private function addForeignKeyWhenTypesMatch(string $column, string $parentTable, string $parentColumn, string $onDelete, string $name, string $localTable = 'tire_inspections'): void
    {
        if (! $this->db->tableExists($parentTable)) return;
        $localType = $this->newIntegerColumnType($localTable, $column);
        $parentType = $this->columnType($parentColumn, $parentTable);
        if ($localType === null || $parentType === null || $this->normalizeIntegerType($localType) !== $this->normalizeIntegerType($parentType)) {
            log_message('warning', 'Skipped FK {name}: signedness/type mismatch ({local} -> {parent}).', [
                'name' => $name,
                'local' => $localType ?? 'missing',
                'parent' => $parentType ?? 'missing',
            ]);
            return;
        }
        $this->forge->addForeignKey($column, $parentTable, $parentColumn, 'RESTRICT', $onDelete, $name);
    }

    private function normalizeIntegerType(string $type): string
    {
        $type = strtolower(trim($type));
        $type = preg_replace('/\\(\\d+\\)/', '', $type) ?? $type;
        return str_contains($type, 'unsigned') ? 'int unsigned' : 'int';
    }

    private function restoreAndSeedPositions(): void
    {
        if (! $this->db->tableExists('tire_positions')) return;
        $now = date('Y-m-d H:i:s');
        $otherActive = $this->db->table('tire_positions')->where('asset_type', 'truck')->where('position_code', '1-1L')
            ->where('is_active', 1)->where('deleted_at', null)->where('id !=', 1)->countAllResults();
        if ($otherActive === 0) {
            $idOne = $this->db->table('tire_positions')->where('id', 1)->get(1)->getRow();
            if ($idOne !== null && (string) $idOne->asset_type === 'truck' && (string) $idOne->position_code === '1-1L') {
                $this->db->table('tire_positions')->where('id', 1)->update(['is_active' => 1, 'deleted_at' => null, 'updated_at' => $now]);
            } else {
                $sameCode = $this->db->table('tire_positions')->where('asset_type', 'truck')->where('position_code', '1-1L')->get(1)->getRow();
                if ($sameCode !== null) {
                    $this->db->table('tire_positions')->where('id', (int) $sameCode->id)->update(['is_active' => 1, 'deleted_at' => null, 'updated_at' => $now]);
                } else {
                    $this->db->table('tire_positions')->insert([
                        'id' => $idOne === null ? 1 : null, 'hash_id' => bin2hex(random_bytes(10)), 'asset_type' => 'truck', 'position_code' => '1-1L',
                        'axle_type' => 'steering', 'side' => 'left', 'description' => 'Truck steering axle, left-side tire position.',
                        'is_active' => 1, 'created_at' => $now, 'updated_at' => $now, 'deleted_at' => null,
                    ]);
                }
            }
        }

        $positions = [];
        foreach ([6, 8, 10] as $axle) {
            $positions[] = ['asset_type' => 'trailer', 'position_code' => $axle . '-1L', 'axle_type' => 'trailer', 'side' => 'left'];
            $positions[] = ['asset_type' => 'trailer', 'position_code' => $axle . '-2L', 'axle_type' => 'trailer', 'side' => 'left'];
        }
        foreach ([7, 9, 11] as $axle) {
            $positions[] = ['asset_type' => 'trailer', 'position_code' => $axle . '-1R', 'axle_type' => 'trailer', 'side' => 'right'];
            $positions[] = ['asset_type' => 'trailer', 'position_code' => $axle . '-2R', 'axle_type' => 'trailer', 'side' => 'right'];
        }
        $positions[] = ['asset_type' => 'spare', 'position_code' => 'SPARE-TRUCK', 'axle_type' => 'spare', 'side' => null];
        $positions[] = ['asset_type' => 'spare', 'position_code' => 'SPARE-TRAILER', 'axle_type' => 'spare', 'side' => null];
        foreach ($positions as $position) {
            $existing = $this->db->table('tire_positions')->where('asset_type', $position['asset_type'])->where('position_code', $position['position_code'])->get(1)->getRow();
            if ($existing !== null) continue;
            $fields = $position + ['description' => ucfirst($position['asset_type']) . ' ' . $position['axle_type'] . ' position.', 'is_active' => 1, 'deleted_at' => null, 'updated_at' => $now];
            $this->db->table('tire_positions')->insert($fields + ['hash_id' => bin2hex(random_bytes(10)), 'created_at' => $now]);
        }
    }

    private function newIntegerColumnType(string $table, string $column): ?string
    {
        $unsigned = match ($table) {
            'tire_inspections' => [
                'id', 'request_id', 'tire_id', 'assignment_id', 'position_id', 'inspector_user_id',
                'verified_by', 'approved_by', 'selected_tire_id', 'transport_head_approved_by', 'created_by', 'updated_by',
            ],
            'tire_inspection_photos' => ['id', 'inspection_id', 'uploaded_by'],
            default => [],
        };
        if (! in_array($column, $unsigned, true) && ! in_array($column, ['vehicle_id', 'trailer_id', 'inspector_employee_id', 'work_order_id', 'maintenance_request_id'], true)) return null;
        return in_array($column, $unsigned, true) ? 'int unsigned' : 'int';
    }

    private function columnType(string $column, string $table): ?string
    {
        $row = $this->db->query(
            'SELECT COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? LIMIT 1',
            [$table, $column]
        )->getRow();
        return $row === null ? null : (string) $row->COLUMN_TYPE;
    }

    private function repairPolicyPrerequisites(): void
    {
        if (! $this->db->tableExists('tire_policy_parameters') || ! $this->db->tableExists('tire_policy_parameter_history')) return;
        $codes = ['premium_brand_total_life', 'china_brand_truck_limit', 'china_brand_total_life', 'allowed_tire_service_locations', '34'];
        $rows = $this->db->table('tire_policy_parameters')->whereIn('parameter_code', $codes)->get()->getResult();
        $kmUnit = null;
        if ($this->db->tableExists('bsc_units') && $this->db->fieldExists('symbol', 'bsc_units') && $this->db->fieldExists('name', 'bsc_units')) {
            $kmUnit = $this->db->table('bsc_units')->groupStart()->where('symbol', 'km')->orWhere('name', 'kilometer')->groupEnd()->get(1)->getRow();
        }

        foreach ($rows as $row) {
            $changes = [];
            $description = [];
            $unitName = strtolower(trim((string) $row->unit_name));
            $unitSymbol = strtolower(trim((string) $row->unit_symbol));
            if ($row->parameter_code === 'premium_brand_total_life') {
                if ((float) $row->value_number === 900000.0) {
                    $changes['value_number'] = 100000;
                    $description[] = 'value_number corrected from 900000 to 100000';
                }
                if (in_array($unitName, ['birr', 'etb'], true) || in_array($unitSymbol, ['birr', 'etb'], true) || ! in_array($unitSymbol, ['km', 'kilometer', 'kilometre'], true)) {
                    $changes += ['unit_id' => $kmUnit->id ?? null, 'unit_name' => 'kilometer', 'unit_symbol' => 'km'];
                    $description[] = 'unit corrected to kilometer (km)';
                }
            } elseif ($row->parameter_code === 'china_brand_truck_limit') {
                if (in_array($unitName, ['hour', 'hours', 'hr', 'hrs'], true) || in_array($unitSymbol, ['hour', 'hours', 'hr', 'hrs'], true)) {
                    $changes += ['unit_id' => $kmUnit->id ?? null, 'unit_name' => 'kilometer', 'unit_symbol' => 'km'];
                    $description[] = 'unit corrected from hours to kilometer (km)';
                }
            } elseif ($row->parameter_code === 'china_brand_total_life') {
                if (in_array($unitName, ['birr', 'etb', 'hour', 'hours', 'hr', 'hrs'], true) || in_array($unitSymbol, ['birr', 'etb', 'hour', 'hours', 'hr', 'hrs'], true)) {
                    $changes += ['unit_id' => $kmUnit->id ?? null, 'unit_name' => 'kilometer', 'unit_symbol' => 'km'];
                    $description[] = 'unit corrected to kilometer (km)';
                }
            } elseif ($row->parameter_code === 'allowed_tire_service_locations' && $row->deleted_at !== null) {
                $changes['deleted_at'] = null;
                $description[] = 'soft-deleted service-location policy restored';
            } elseif ($row->parameter_code === '34' && (int) $row->is_active !== 0) {
                $changes['is_active'] = 0;
                $description[] = 'test parameter deactivated';
            }

            if ($changes === []) continue;
            $this->archivePolicyRow($row, implode('; ', $description));
            $changes['updated_at'] = date('Y-m-d H:i:s');
            $this->db->table('tire_policy_parameters')->where('id', (int) $row->id)->update($changes);
        }
    }

    private function archivePolicyRow(object $row, string $description): void
    {
        $this->db->table('tire_policy_parameter_history')->insert([
            'source_parameter_id' => (int) $row->id,
            'parameter_code' => (string) $row->parameter_code,
            'parameter_name' => (string) $row->parameter_name,
            'value_number' => $row->value_number,
            'value_text' => $row->value_text,
            'effective_date' => $row->effective_date ?: date('Y-m-d'),
            'description' => $description . '; previous values preserved in this history row.',
            'is_active' => (int) $row->is_active,
            'changed_by' => null,
            'changed_at' => date('Y-m-d H:i:s'),
            'unit_id' => $row->unit_id,
            'unit_name' => $row->unit_name,
            'unit_symbol' => $row->unit_symbol,
        ]);
    }

    private function seedBrandCategoryLimits(): void
    {
        if (! $this->db->tableExists('tire_brand_categories') || ! $this->db->tableExists('tire_policy_parameters')) return;
        $values = [];
        foreach (['premium_brand_truck_limit', 'premium_brand_total_life', 'china_brand_truck_limit', 'china_brand_total_life'] as $code) {
            $row = $this->db->table('tire_policy_parameters')->where('parameter_code', $code)->where('is_active', 1)->where('deleted_at', null)->get(1)->getRow();
            if ($row !== null && $row->value_number !== null) $values[$code] = (int) round((float) $row->value_number);
        }
        foreach ([
            'Premium' => ['policy_basis' => 'premium', 'truck' => 'premium_brand_truck_limit', 'life' => 'premium_brand_total_life'],
            'China' => ['policy_basis' => 'china', 'truck' => 'china_brand_truck_limit', 'life' => 'china_brand_total_life'],
        ] as $name => $mapping) {
            $category = $this->db->table('tire_brand_categories')->where('category_name', $name)->get(1)->getRow();
            if ($category === null) {
                $this->db->table('tire_brand_categories')->insert([
                    'hash_id' => bin2hex(random_bytes(10)),
                    'category_name' => $name,
                    'policy_basis' => $mapping['policy_basis'],
                    'truck_limit_km' => $values[$mapping['truck']] ?? null,
                    'total_life_km' => $values[$mapping['life']] ?? null,
                    'is_active' => 1,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
                continue;
            }
            $updates = [];
            if ($category->truck_limit_km === null && isset($values[$mapping['truck']])) $updates['truck_limit_km'] = $values[$mapping['truck']];
            if ($category->total_life_km === null && isset($values[$mapping['life']])) $updates['total_life_km'] = $values[$mapping['life']];
            if ($updates !== []) {
                $updates['updated_at'] = date('Y-m-d H:i:s');
                $this->db->table('tire_brand_categories')->where('id', (int) $category->id)->update($updates);
            }
        }
    }

    private function ensureInspectionNumberTrackerIndex(): void
    {
        if (! $this->db->tableExists('inventory_number_tracker')) return;
        $duplicates = $this->db->query('SELECT type, year, COUNT(*) AS total FROM inventory_number_tracker GROUP BY type, year HAVING total > 1')->getResult();
        if ($duplicates !== []) {
            log_message('warning', 'Inspection numbering will lock all matching tracker rows because duplicate (type, year) values prevented a unique index.');
            return;
        }
        $index = $this->db->query("SHOW INDEX FROM inventory_number_tracker WHERE Key_name = 'uq_number_tracker_type_year'")->getRow();
        if ($index === null) $this->db->query('ALTER TABLE inventory_number_tracker ADD UNIQUE KEY uq_number_tracker_type_year (type, year)');
    }

    private function grantPermissionsAdditively(): void
    {
        if (! $this->db->tableExists('settings')) return;
        try {
            $builder = $this->db->table('settings')->where('class', get_class(config('AuthGroups')))->where('key', 'permissions');
            if ($this->db->fieldExists('context', 'settings')) $builder->where('context', null);
            $permissionSetting = $builder->get()->getRow();
            if ($permissionSetting !== null && is_string($permissionSetting->value)) {
                $permissions = @unserialize($permissionSetting->value, ['allowed_classes' => false]);
                if (is_array($permissions)) {
                    $changed = false;
                    foreach (self::PERMISSIONS as $name => $description) {
                        if (! array_key_exists($name, $permissions)) {
                            $permissions[$name] = $description;
                            $changed = true;
                        }
                    }
                    if ($changed) $this->db->table('settings')->where('id', $permissionSetting->id)->update(['value' => serialize($permissions), 'type' => 'array', 'updated_at' => date('Y-m-d H:i:s')]);
                }
            }

            $builder = $this->db->table('settings')->where('class', get_class(config('AuthGroups')))->where('key', 'matrix');
            if ($this->db->fieldExists('context', 'settings')) $builder->where('context', null);
            $matrixSetting = $builder->get()->getRow();
            if ($matrixSetting === null || ! is_string($matrixSetting->value)) return;
            $matrix = @unserialize($matrixSetting->value, ['allowed_classes' => false]);
            if (! is_array($matrix)) return;

            $changed = false;
            foreach (self::GROUP_GRANTS as $group => $actions) {
                if (! isset($matrix[$group]) || ! is_array($matrix[$group])) continue;
                foreach ($actions as $action) {
                    $permission = 'tire.inspection.' . $action;
                    if (! in_array($permission, $matrix[$group], true)) {
                        $matrix[$group][] = $permission;
                        $changed = true;
                    }
                }
            }
            // Explicitly keep the employee self-service group out of these grants.
            if ($changed) $this->db->table('settings')->where('id', $matrixSetting->id)->update(['value' => serialize($matrix), 'type' => 'array', 'updated_at' => date('Y-m-d H:i:s')]);
        } catch (Throwable $exception) {
            log_message('error', 'Tire inspection permission grants were not synchronized: {message}', ['message' => $exception->getMessage()]);
        }
    }
}
