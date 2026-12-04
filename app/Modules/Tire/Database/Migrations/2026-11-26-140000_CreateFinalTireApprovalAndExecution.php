<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;
use Throwable;

/** Adds the final approval, work-order, execution, and disposition records. */
final class CreateFinalTireApprovalAndExecution extends Migration
{
    public function up(): void
    {
        if (! $this->db->tableExists('tire_requests') || ! $this->db->tableExists('tire_assignments')) {
            throw new \RuntimeException('Tire requests and assignments must exist before the final tire workflow migration.');
        }

        $requestColumns = [
            'forwarded_by' => 'INT UNSIGNED NULL',
            'forwarded_at' => 'DATETIME NULL',
            'forwarded_to_role' => 'VARCHAR(40) NULL',
            'garage_visit_confirmed' => 'TINYINT(1) NOT NULL DEFAULT 0',
            'garage_visit_confirmed_by' => 'INT UNSIGNED NULL',
            'garage_visit_confirmed_at' => 'DATETIME NULL',
            'verification_note' => 'TEXT NULL',
            'final_physical_visit_confirmed' => 'TINYINT(1) NOT NULL DEFAULT 0',
            'final_physical_visit_at' => 'DATETIME NULL',
            'final_history_reviewed' => 'TINYINT(1) NOT NULL DEFAULT 0',
            'final_history_reviewed_at' => 'DATETIME NULL',
            'final_decision' => 'VARCHAR(20) NULL',
            'final_decision_by' => 'INT UNSIGNED NULL',
            'final_decision_at' => 'DATETIME NULL',
            'final_decision_reason' => 'TEXT NULL',
            'final_approval_number' => 'VARCHAR(32) NULL',
            'authorized_source' => 'VARCHAR(30) NULL',
            'selected_new_tire_id' => 'INT UNSIGNED NULL',
            'target_vehicle_id' => 'INT NULL',
            'target_position_id' => 'INT UNSIGNED NULL',
            'execution_started_by' => 'INT UNSIGNED NULL',
            'execution_started_at' => 'DATETIME NULL',
            'executed_by' => 'INT UNSIGNED NULL',
            'executed_at' => 'DATETIME NULL',
            'disposition_id' => 'INT UNSIGNED NULL',
        ];
        foreach ($requestColumns as $column => $definition) {
            if (! $this->db->fieldExists($column, 'tire_requests')) {
                $this->db->query("ALTER TABLE `tire_requests` ADD COLUMN `{$column}` {$definition}");
            }
        }

        if (! $this->db->fieldExists('request_id', 'tire_assignments')) {
            $this->db->query('ALTER TABLE `tire_assignments` ADD COLUMN `request_id` INT UNSIGNED NULL AFTER `maintenance_request_id`');
        }

        $this->createWorkOrderDetails();
        $this->createDispositionRecords();
        $this->createCannibalizationRecords();

        $this->addIndex('tire_requests', 'idx_tire_requests_final_queue', ['status', 'forwarded_at']);
        $this->addIndex('tire_requests', 'idx_tire_requests_selected_new_tire', ['selected_new_tire_id']);
        $this->addIndex('tire_assignments', 'idx_tire_assignments_request', ['request_id']);

        $this->addForeignKey('tire_assignments', 'request_id', 'tire_requests', 'id', 'fk_tire_assignments_request');
        $this->addForeignKey('tire_requests', 'selected_new_tire_id', 'tires', 'id', 'fk_tire_requests_selected_new_tire');
        $this->addForeignKey('tire_requests', 'target_vehicle_id', 'vehicles', 'id', 'fk_tire_requests_target_vehicle');
        $this->addForeignKey('tire_requests', 'target_position_id', 'tire_positions', 'id', 'fk_tire_requests_target_position');
        $this->addForeignKey('tire_requests', 'disposition_id', 'tire_dispositions', 'id', 'fk_tire_requests_disposition');
        $this->addForeignKey('tire_work_order_details', 'request_id', 'tire_requests', 'id', 'fk_tire_work_order_details_request');
        $this->addForeignKey('tire_work_order_details', 'work_order_id', 'work_orders', 'id', 'fk_tire_work_order_details_work_order');
        $this->addForeignKey('tire_work_order_details', 'maintenance_request_id', 'maintenance_requests', 'id', 'fk_tire_work_order_details_maintenance_request');
        $this->addForeignKey('tire_dispositions', 'request_id', 'tire_requests', 'id', 'fk_tire_dispositions_request');
        $this->addForeignKey('tire_dispositions', 'tire_id', 'tires', 'id', 'fk_tire_dispositions_tire');
        $this->addForeignKey('tire_dispositions', 'assignment_id', 'tire_assignments', 'id', 'fk_tire_dispositions_assignment');
        $this->addForeignKey('tire_dispositions', 'destination_location_id', 'warehouse_locations', 'id', 'fk_tire_dispositions_destination_location');
        $this->addForeignKey('tire_cannibalizations', 'request_id', 'tire_requests', 'id', 'fk_tire_cannibalizations_request');
        $this->addForeignKey('tire_cannibalizations', 'tire_id', 'tires', 'id', 'fk_tire_cannibalizations_tire');
        $this->addForeignKey('tire_cannibalizations', 'source_assignment_id', 'tire_assignments', 'id', 'fk_tire_cannibalizations_assignment');
        $this->addForeignKey('tire_cannibalizations', 'source_vehicle_id', 'vehicles', 'id', 'fk_tire_cannibalizations_source_vehicle');
        $this->addForeignKey('tire_cannibalizations', 'target_vehicle_id', 'vehicles', 'id', 'fk_tire_cannibalizations_target_vehicle');
        $this->addForeignKey('tire_cannibalizations', 'source_position_id', 'tire_positions', 'id', 'fk_tire_cannibalizations_source_position');
        $this->addForeignKey('tire_cannibalizations', 'target_position_id', 'tire_positions', 'id', 'fk_tire_cannibalizations_target_position');
        foreach (['forwarded_by', 'garage_visit_confirmed_by', 'final_decision_by', 'execution_started_by', 'executed_by'] as $column) {
            $this->addForeignKey('tire_requests', $column, 'users', 'id', 'fk_tire_requests_' . $column);
        }
        foreach ([
            ['tire_work_order_details', 'recorded_by', 'fk_tire_work_order_details_recorded_by'],
            ['tire_work_order_details', 'updated_by', 'fk_tire_work_order_details_updated_by'],
            ['tire_dispositions', 'created_by', 'fk_tire_dispositions_created_by'],
            ['tire_cannibalizations', 'approved_by', 'fk_tire_cannibalizations_approved_by'],
        ] as [$table, $column, $name]) {
            $this->addForeignKey($table, $column, 'users', 'id', $name);
        }
    }

    public function down(): void
    {
        // Workflow evidence is retained intentionally; this additive migration is non-destructive.
    }

    private function createWorkOrderDetails(): void
    {
        $this->db->query("CREATE TABLE IF NOT EXISTS `tire_work_order_details` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `request_id` INT UNSIGNED NOT NULL,
            `work_order_id` INT NULL,
            `maintenance_request_id` INT NULL,
            `work_order_number` VARCHAR(64) NULL,
            `garage_section` VARCHAR(120) NULL,
            `assigned_mechanic_id` INT NULL,
            `tire_type` VARCHAR(150) NULL,
            `old_tire_serial` VARCHAR(100) NULL,
            `new_tire_serial` VARCHAR(100) NULL,
            `quantity` INT NOT NULL DEFAULT 1,
            `previous_km` DECIMAL(12,2) NULL,
            `current_km` DECIMAL(12,2) NULL,
            `status` VARCHAR(30) NOT NULL DEFAULT 'DRAFT',
            `notes` TEXT NULL,
            `recorded_by` INT UNSIGNED NULL,
            `updated_by` INT UNSIGNED NULL,
            `created_at` DATETIME NULL,
            `updated_at` DATETIME NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uq_tire_work_order_details_request` (`request_id`),
            KEY `idx_tire_work_order_details_work_order` (`work_order_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
    }

    private function createDispositionRecords(): void
    {
        $this->db->query("CREATE TABLE IF NOT EXISTS `tire_dispositions` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `hash_id` VARCHAR(32) NOT NULL,
            `disposition_number` VARCHAR(32) NOT NULL,
            `request_id` INT UNSIGNED NOT NULL,
            `tire_id` INT UNSIGNED NOT NULL,
            `assignment_id` INT UNSIGNED NULL,
            `condition_after_removal` VARCHAR(30) NOT NULL,
            `disposition_type` VARCHAR(30) NOT NULL,
            `destination_location_id` INT UNSIGNED NULL,
            `recovered_flap` TINYINT(1) NOT NULL DEFAULT 0,
            `recovered_inner_tube` TINYINT(1) NOT NULL DEFAULT 0,
            `accessory_condition` VARCHAR(30) NULL,
            `handed_over_to` VARCHAR(150) NULL,
            `received_by` VARCHAR(150) NULL,
            `disposition_note` TEXT NULL,
            `disposition_at` DATETIME NULL,
            `created_by` INT UNSIGNED NULL,
            `created_at` DATETIME NULL,
            `updated_at` DATETIME NULL,
            `deleted_at` DATETIME NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uq_tire_dispositions_hash` (`hash_id`),
            UNIQUE KEY `uq_tire_dispositions_request_tire` (`request_id`, `tire_id`),
            KEY `idx_tire_dispositions_tire` (`tire_id`),
            KEY `idx_tire_dispositions_assignment` (`assignment_id`),
            KEY `idx_tire_dispositions_destination` (`destination_location_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
    }

    private function createCannibalizationRecords(): void
    {
        $this->db->query("CREATE TABLE IF NOT EXISTS `tire_cannibalizations` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `hash_id` VARCHAR(32) NOT NULL,
            `request_id` INT UNSIGNED NOT NULL,
            `tire_id` INT UNSIGNED NOT NULL,
            `tyre_serial` VARCHAR(100) NULL,
            `source_vehicle_id` INT NULL,
            `source_plate` VARCHAR(50) NULL,
            `source_position_id` INT UNSIGNED NULL,
            `source_assignment_id` INT UNSIGNED NULL,
            `source_km` DECIMAL(12,2) NULL,
            `target_vehicle_id` INT NULL,
            `target_plate` VARCHAR(50) NULL,
            `target_position_id` INT UNSIGNED NULL,
            `target_km` DECIMAL(12,2) NULL,
            `condition_after_removal` VARCHAR(30) NULL,
            `reason_source_stopped` TEXT NULL,
            `expected_return_date` DATE NULL,
            `new_part_price` DECIMAL(15,2) NULL,
            `approved_by` INT UNSIGNED NULL,
            `approved_at` DATETIME NULL,
            `created_at` DATETIME NULL,
            `updated_at` DATETIME NULL,
            `deleted_at` DATETIME NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uq_tire_cannibalizations_hash` (`hash_id`),
            UNIQUE KEY `uq_tire_cannibalizations_request` (`request_id`),
            KEY `idx_tire_cannibalizations_tire` (`tire_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
    }

    private function addIndex(string $table, string $name, array $columns): void
    {
        $exists = $this->db->query(
            'SELECT 1 FROM INFORMATION_SCHEMA.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ? LIMIT 1',
            [$table, $name]
        )->getRow();
        if ($exists !== null) return;
        $columnSql = implode(', ', array_map(static fn (string $column): string => '`' . $column . '`', $columns));
        $this->db->query("ALTER TABLE `{$table}` ADD INDEX `{$name}` ({$columnSql})");
    }

    private function addForeignKey(string $table, string $column, string $parentTable, string $parentColumn, string $name): void
    {
        if (! $this->db->tableExists($table) || ! $this->db->tableExists($parentTable)) return;
        $exists = $this->db->query(
            'SELECT 1 FROM INFORMATION_SCHEMA.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = ? AND CONSTRAINT_NAME = ? LIMIT 1',
            [$table, $name]
        )->getRow();
        if ($exists !== null) return;

        $local = $this->columnType($table, $column);
        $parent = $this->columnType($parentTable, $parentColumn);
        if ($local === null || $parent === null || $this->normaliseType($local) !== $this->normaliseType($parent)) {
            log_message('warning', 'Skipped FK {name}: column type mismatch ({local} -> {parent}).', [
                'name' => $name,
                'local' => $local ?? 'missing',
                'parent' => $parent ?? 'missing',
            ]);
            return;
        }

        try {
            $nullable = $this->isNullable($table, $column);
            $onDelete = $nullable ? 'SET NULL' : 'RESTRICT';
            $this->db->query("ALTER TABLE `{$table}` ADD CONSTRAINT `{$name}` FOREIGN KEY (`{$column}`) REFERENCES `{$parentTable}` (`{$parentColumn}`) ON DELETE {$onDelete}");
        } catch (Throwable $exception) {
            log_message('warning', 'Could not add FK {name}: {message}', ['name' => $name, 'message' => $exception->getMessage()]);
        }
    }

    private function columnType(string $table, string $column): ?string
    {
        $row = $this->db->query(
            'SELECT COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? LIMIT 1',
            [$table, $column]
        )->getRow();
        return $row === null ? null : (string) $row->COLUMN_TYPE;
    }

    private function isNullable(string $table, string $column): bool
    {
        $row = $this->db->query(
            'SELECT IS_NULLABLE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? LIMIT 1',
            [$table, $column]
        )->getRow();
        return $row !== null && strtoupper((string) $row->IS_NULLABLE) === 'YES';
    }

    private function normaliseType(string $type): string
    {
        return strtolower(preg_replace('/\(\d+\)/', '', trim($type)) ?? $type);
    }
}
