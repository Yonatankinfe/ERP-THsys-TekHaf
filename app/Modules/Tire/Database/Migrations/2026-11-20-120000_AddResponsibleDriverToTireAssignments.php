<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use App\Modules\Tire\Services\TireAssignmentService;
use CodeIgniter\Database\Migration;

/** Adds the accountable driver snapshot to each tire assignment without altering existing data. */
final class AddResponsibleDriverToTireAssignments extends Migration
{
    public function up(): void
    {
        if (! $this->db->tableExists('employees') || ! $this->db->tableExists('tire_assignments')) {
            throw new \RuntimeException('employees and tire_assignments tables must exist before adding tire drivers.');
        }

        $employeeType = $this->columnType('employees', 'id');
        if ($employeeType === null || ! preg_match('/^int(?:\(\d+\))?(?: unsigned)?$/i', $employeeType)) {
            throw new \RuntimeException('employees.id must be an INT before applying the tire driver migration.');
        }

        if (! $this->db->fieldExists('employee_id', 'tire_assignments')) {
            $this->db->query('ALTER TABLE `tire_assignments` ADD COLUMN `employee_id` ' . strtoupper($employeeType) . ' NULL');
        }
        $this->ensureVarchar('employee_code', 50);
        $this->ensureVarchar('employee_name', 191);
        $this->ensureVarchar('employee_source', 20);
        $this->ensureVarchar('employee_override_reason', 255);

        // The request-side field uses the same semantic and integer type. It is
        // conditionally added for databases whose request portal migration has
        // not yet been applied; existing request rows and columns are untouched.
        if ($this->db->tableExists('tire_requests') && ! $this->db->fieldExists('driver_employee_id', 'tire_requests')) {
            $this->db->query('ALTER TABLE `tire_requests` ADD COLUMN `driver_employee_id` ' . strtoupper($employeeType) . ' NULL');
        }

        $this->ensureIndex('idx_tire_assignments_employee_status', '`employee_id`, `status`');
        $this->ensureIndex('idx_tire_assignments_employee_installed', '`employee_id`, `installed_date`');
        $this->ensureDriverForeignKey($employeeType);

        $report = (new TireAssignmentService($this->db))->backfillAssignmentDrivers();
        log_message('notice', 'Tire responsible-driver backfill: total={total}, backfilled={backfilled}, left_null={left_null}, ambiguous={ambiguous}', $report);
    }

    public function down(): void
    {
        // Driver identity and snapshots are operational history; retain them on rollback.
    }

    private function ensureVarchar(string $column, int $length): void
    {
        if ($this->db->fieldExists($column, 'tire_assignments')) return;
        $this->db->query(sprintf(
            'ALTER TABLE `tire_assignments` ADD COLUMN `%s` VARCHAR(%d) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL',
            $column,
            $length
        ));
    }

    private function ensureIndex(string $name, string $columns): void
    {
        $exists = $this->db->query(
            'SELECT 1 FROM INFORMATION_SCHEMA.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ? LIMIT 1',
            ['tire_assignments', $name]
        )->getRow();
        if ($exists === null) $this->db->query('CREATE INDEX `' . $name . '` ON `tire_assignments` (' . $columns . ')');
    }

    private function ensureDriverForeignKey(string $employeeType): void
    {
        $assignmentType = $this->columnType('tire_assignments', 'employee_id');
        if ($assignmentType === null || strcasecmp($assignmentType, $employeeType) !== 0) {
            log_message('warning', 'Skipped tire_assignments.employee_id foreign key: its type does not exactly match employees.id.');
            return;
        }

        $engines = $this->db->query(
            'SELECT TABLE_NAME, ENGINE FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME IN (?, ?)',
            ['employees', 'tire_assignments']
        )->getResultArray();
        foreach ($engines as $table) if (strtoupper((string) $table['ENGINE']) !== 'INNODB') return;

        $alreadyLinked = $this->db->query(
            "SELECT 1 FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'tire_assignments' AND COLUMN_NAME = 'employee_id' AND REFERENCED_TABLE_NAME = 'employees' LIMIT 1"
        )->getRow();
        if ($alreadyLinked !== null) return;

        $orphans = (int) ($this->db->query(
            'SELECT COUNT(*) AS total FROM `tire_assignments` ta LEFT JOIN `employees` e ON e.id = ta.employee_id WHERE ta.employee_id IS NOT NULL AND e.id IS NULL'
        )->getRow()->total ?? 0);
        if ($orphans > 0) {
            log_message('warning', 'Skipped tire driver foreign key because {count} existing employee ids have no matching employee.', ['count' => $orphans]);
            return;
        }

        $this->db->query('ALTER TABLE `tire_assignments` ADD CONSTRAINT `fk_tire_assignments_employee` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE SET NULL ON UPDATE CASCADE');
    }

    private function columnType(string $table, string $column): ?string
    {
        $row = $this->db->query(
            'SELECT COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? LIMIT 1',
            [$table, $column]
        )->getRow();
        return $row === null ? null : strtolower((string) $row->COLUMN_TYPE);
    }
}
