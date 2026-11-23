<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;
use Throwable;

/** Expands the legacy daily-check request table without replacing its rows. */
final class CreateDriverTireRequestWorkflow extends Migration
{
    public function up(): void
    {
        $this->extendRequestsTable();
        $this->createActivityTable();
        $this->ensureRequestNumberTrackerIndex();
    }

    public function down(): void
    {
        // Requests and their timeline become operational records once created.
        // Keep them intact on rollback rather than removing driver history.
    }

    private function ensureVehicleOdometer(): void
    {
        if (! $this->db->tableExists('vehicles') || $this->db->fieldExists('current_odometer', 'vehicles')) return;
        $this->forge->addColumn('vehicles', [
            'current_odometer' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'unsigned' => true, 'null' => true],
        ]);
    }

    private function restoreAndSeedPositions(): void
    {
        if (! $this->db->tableExists('tire_positions')) return;

        $this->restoreTruckPositionOne();
        $positions = [];
        foreach ([6, 8, 10] as $axle) {
            $positions[] = ['asset' => 'trailer', 'code' => $axle . '-1L', 'axle' => 'trailer', 'side' => 'left'];
            $positions[] = ['asset' => 'trailer', 'code' => $axle . '-2L', 'axle' => 'trailer', 'side' => 'left'];
        }
        foreach ([7, 9, 11] as $axle) {
            $positions[] = ['asset' => 'trailer', 'code' => $axle . '-1R', 'axle' => 'trailer', 'side' => 'right'];
            $positions[] = ['asset' => 'trailer', 'code' => $axle . '-2R', 'axle' => 'trailer', 'side' => 'right'];
        }
        $positions[] = ['asset' => 'spare', 'code' => 'SPARE-TRUCK', 'axle' => 'spare', 'side' => null];
        $positions[] = ['asset' => 'spare', 'code' => 'SPARE-TRAILER', 'axle' => 'spare', 'side' => null];

        foreach ($positions as $position) $this->firstOrRestorePosition($position);
    }

    private function restoreTruckPositionOne(): void
    {
        $activeOther = $this->db->table('tire_positions')
            ->where('asset_type', 'truck')->where('position_code', '1-1L')
            ->where('is_active', 1)->where('deleted_at', null)->where('id !=', 1)
            ->countAllResults();
        if ($activeOther > 0) return;

        $idOne = $this->db->table('tire_positions')->where('id', 1)->get(1)->getRow();
        if ($idOne !== null) {
            if ((string) $idOne->asset_type === 'truck' && (string) $idOne->position_code === '1-1L') {
                $this->db->table('tire_positions')->where('id', 1)->update(['is_active' => 1, 'deleted_at' => null, 'updated_at' => date('Y-m-d H:i:s')]);
            }
            return;
        }

        $sameCode = $this->db->table('tire_positions')->where('asset_type', 'truck')->where('position_code', '1-1L')->get(1)->getRow();
        if ($sameCode !== null) {
            // Do not change a historical primary key that may be referenced by assignments.
            $this->db->table('tire_positions')->where('id', (int) $sameCode->id)->update(['is_active' => 1, 'deleted_at' => null, 'updated_at' => date('Y-m-d H:i:s')]);
            return;
        }

        $this->db->table('tire_positions')->insert([
            'id' => 1,
            'hash_id' => bin2hex(random_bytes(10)),
            'asset_type' => 'truck',
            'position_code' => '1-1L',
            'axle_type' => 'steering',
            'side' => 'left',
            'description' => 'Truck steering axle, left-side tire position.',
            'is_active' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
            'deleted_at' => null,
        ]);
    }

    /** firstOrCreate semantics that also restore a previously soft-deleted position. */
    private function firstOrRestorePosition(array $position): void
    {
        $existing = $this->db->table('tire_positions')
            ->where('asset_type', $position['asset'])->where('position_code', $position['code'])
            ->get(1)->getRow();
        $sideName = $position['side'] === null ? 'spare' : $position['side'];
        $values = [
            'asset_type' => $position['asset'],
            'position_code' => $position['code'],
            'axle_type' => $position['axle'],
            'side' => $position['side'],
            'description' => ucfirst($position['asset']) . ' ' . $position['axle'] . ' position (' . $sideName . ').',
            'is_active' => 1,
            'deleted_at' => null,
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        if ($existing !== null) {
            $this->db->table('tire_positions')->where('id', (int) $existing->id)->update($values);
            return;
        }

        $this->db->table('tire_positions')->insert($values + [
            'hash_id' => bin2hex(random_bytes(10)),
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    private function correctPolicyParameters(): void
    {
        if (! $this->db->tableExists('tire_policy_parameters') || ! $this->db->tableExists('tire_policy_parameter_history')) return;

        $rows = $this->db->table('tire_policy_parameters')
            ->whereIn('parameter_code', ['premium_brand_total_life', 'china_brand_truck_limit', 'allowed_tire_service_locations', '34'])
            ->get()->getResult();
        $kilometerUnitId = null;
        foreach ($rows as $row) {
            if ($row->parameter_code === 'premium_brand_total_life' && strtolower((string) $row->unit_symbol) === 'km') {
                $kilometerUnitId = $row->unit_id === null ? null : (int) $row->unit_id;
            }
        }

        foreach ($rows as $row) {
            $changes = [];
            $description = [];
            if ($row->parameter_code === 'premium_brand_total_life') {
                if ((float) $row->value_number === 900000.0) {
                    $changes['value_number'] = 100000;
                    $description[] = 'value_number corrected from 900000 to 100000';
                }
                if (in_array(strtolower(trim((string) $row->unit_name)), ['birr', 'etb'], true)
                    || in_array(strtolower(trim((string) $row->unit_symbol)), ['birr', 'etb'], true)
                    || ! in_array(strtolower(trim((string) $row->unit_symbol)), ['km', 'kilometer', 'kilometre'], true)) {
                    $changes['unit_id'] = $kilometerUnitId ?? $row->unit_id;
                    $changes['unit_name'] = 'kilometer';
                    $changes['unit_symbol'] = 'km';
                    $description[] = 'unit corrected to kilometer (km)';
                }
            } elseif ($row->parameter_code === 'china_brand_truck_limit') {
                if (in_array(strtolower(trim((string) $row->unit_name)), ['hour', 'hours', 'hr', 'hrs'], true)
                    || in_array(strtolower(trim((string) $row->unit_symbol)), ['hour', 'hours', 'hr', 'hrs'], true)) {
                    $changes['unit_id'] = $kilometerUnitId ?? $row->unit_id;
                    $changes['unit_name'] = 'kilometer';
                    $changes['unit_symbol'] = 'km';
                    $description[] = 'unit corrected from hours to kilometer (km)';
                }
            } elseif ($row->parameter_code === 'allowed_tire_service_locations' && $row->deleted_at !== null) {
                $changes['deleted_at'] = null;
                $description[] = 'soft-deleted service-location policy restored';
            } elseif ($row->parameter_code === '34' && (int) $row->is_active !== 0) {
                $changes['is_active'] = 0;
                $description[] = 'test parameter deactivated';
            }

            if ($changes === []) continue;
            $this->recordPolicyHistory($row, implode('; ', $description));
            $this->db->table('tire_policy_parameters')->where('id', (int) $row->id)->update($changes);
        }
    }

    private function recordPolicyHistory(object $row, string $description): void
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

    private function extendRequestsTable(): void
    {
        if (! $this->db->tableExists('tire_requests')) return;

        $columns = [
            'requested_by_user_id' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'driver_employee_id' => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'department_id' => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'trailer_id' => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'assignment_id' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'location' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'service_location_id' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'reported_symptoms' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'problem_description' => ['type' => 'TEXT', 'null' => true],
            'photo_path' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'snapshot_installed_date' => ['type' => 'DATE', 'null' => true],
            'snapshot_installed_km' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true],
            'snapshot_segment_km' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true],
            'snapshot_total_km' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true],
            'snapshot_days_in_service' => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'snapshot_repair_cost' => ['type' => 'DECIMAL', 'constraint' => '15,2', 'null' => true],
            'snapshot_brand' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'snapshot_specification' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'snapshot_brand_category' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'snapshot_truck_limit' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true],
            'snapshot_total_life_limit' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true],
            'inspected_by' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'inspected_at' => ['type' => 'DATETIME', 'null' => true],
            'inspection_result' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'inspection_notes' => ['type' => 'TEXT', 'null' => true],
            'inspected_pressure' => ['type' => 'DECIMAL', 'constraint' => '6,2', 'unsigned' => true, 'null' => true],
            'inspected_tread' => ['type' => 'DECIMAL', 'constraint' => '6,2', 'unsigned' => true, 'null' => true],
            'verified_by' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'verified_at' => ['type' => 'DATETIME', 'null' => true],
            'approved_by' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'approved_at' => ['type' => 'DATETIME', 'null' => true],
            'decision_reason' => ['type' => 'TEXT', 'null' => true],
            'selected_source' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'work_order_id' => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'maintenance_request_id' => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'completed_at' => ['type' => 'DATETIME', 'null' => true],
            'cancelled_at' => ['type' => 'DATETIME', 'null' => true],
            'cancel_reason' => ['type' => 'TEXT', 'null' => true],
            'remarks' => ['type' => 'TEXT', 'null' => true],
            'created_by' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'updated_by' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
        ];
        foreach ($columns as $name => $definition) {
            if (! $this->db->fieldExists($name, 'tire_requests')) $this->forge->addColumn('tire_requests', [$name => $definition]);
        }

        $this->db->query('ALTER TABLE `tire_requests` MODIFY `request_number` VARCHAR(30) COLLATE utf8mb4_general_ci NULL');
        $this->db->query('UPDATE `tire_requests` SET `requested_by_user_id` = `requested_by` WHERE `requested_by_user_id` IS NULL AND `requested_by` IS NOT NULL');
        $this->db->query("UPDATE `tire_requests` SET `problem_description` = COALESCE(`problem_description`, `reason`, '') WHERE `problem_description` IS NULL");
        $this->addIndexIfMissing('tire_requests', 'idx_tire_requests_user_status', '`requested_by_user_id`, `status`');
        $this->addIndexIfMissing('tire_requests', 'idx_tire_requests_employee_status', '`driver_employee_id`, `status`');
        $this->addIndexIfMissing('tire_requests', 'idx_tire_requests_vehicle_position_status', '`vehicle_id`, `position_id`, `status`');
        $this->addIndexIfMissing('tire_requests', 'idx_tire_requests_request_date', '`request_date`');
        $this->addIndexIfMissing('tire_requests', 'idx_tire_requests_status', '`status`');
        $this->addIndexIfMissing('tire_requests', 'idx_tire_requests_deleted_at', '`deleted_at`');
    }

    private function createActivityTable(): void
    {
        if ($this->db->tableExists('tire_request_activity')) return;

        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'request_id' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'action_type' => ['type' => 'VARCHAR', 'constraint' => 50],
            'field_changed' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'old_value' => ['type' => 'TEXT', 'null' => true],
            'new_value' => ['type' => 'TEXT', 'null' => true],
            'comment' => ['type' => 'TEXT', 'null' => true],
            'created_by' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'created_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['request_id', 'created_at'], false, false, 'idx_tire_request_activity_request_date');
        $this->forge->addForeignKey('request_id', 'tire_requests', 'id', 'CASCADE', 'CASCADE', 'fk_tire_request_activity_request');
        if ($this->db->tableExists('users')) $this->forge->addForeignKey('created_by', 'users', 'id', 'RESTRICT', 'CASCADE', 'fk_tire_request_activity_user');
        $this->forge->createTable('tire_request_activity', true, ['ENGINE' => 'InnoDB', 'CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_general_ci']);
    }

    private function makePositionRequired(): void
    {
        $constraint = $this->db->query("SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tire_requests' AND COLUMN_NAME = 'position_id' AND REFERENCED_TABLE_NAME = 'tire_positions' LIMIT 1")->getRow();
        if ($constraint !== null) {
            $this->db->query('ALTER TABLE `tire_requests` DROP FOREIGN KEY ' . $this->db->escapeIdentifiers((string) $constraint->CONSTRAINT_NAME));
        }
        $this->db->query('ALTER TABLE `tire_requests` MODIFY `position_id` INT UNSIGNED NOT NULL');
        $hasConstraint = $this->db->query("SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tire_requests' AND COLUMN_NAME = 'position_id' AND REFERENCED_TABLE_NAME = 'tire_positions' LIMIT 1")->getRow();
        if ($hasConstraint === null) {
            $this->db->query('ALTER TABLE `tire_requests` ADD CONSTRAINT `fk_tire_requests_position` FOREIGN KEY (`position_id`) REFERENCES `tire_positions` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT');
        }
    }

    private function ensureRequestNumberTrackerIndex(): void
    {
        if (! $this->db->tableExists('inventory_number_tracker')) return;
        $index = $this->db->query("SHOW INDEX FROM `inventory_number_tracker` WHERE `Key_name` = 'uq_number_tracker_type_year'")->getRow();
        if ($index !== null) return;
        $duplicates = $this->db->query('SELECT `type`, `year`, COUNT(*) AS total FROM `inventory_number_tracker` GROUP BY `type`, `year` HAVING total > 1')->getResult();
        if ($duplicates !== []) {
            log_message('warning', 'Could not enforce tire request number tracker uniqueness because duplicate (type, year) rows exist.');
            return;
        }
        $this->db->query('ALTER TABLE `inventory_number_tracker` ADD UNIQUE KEY `uq_number_tracker_type_year` (`type`, `year`)');
    }

    private function addIndexIfMissing(string $table, string $name, string $columns): void
    {
        $exists = $this->db->query('SHOW INDEX FROM ' . $this->db->escapeIdentifiers($table) . ' WHERE `Key_name` = ?', [$name])->getRow();
        if ($exists === null) $this->db->query('ALTER TABLE ' . $this->db->escapeIdentifiers($table) . ' ADD INDEX ' . $this->db->escapeIdentifiers($name) . ' (' . $columns . ')');
    }
}
