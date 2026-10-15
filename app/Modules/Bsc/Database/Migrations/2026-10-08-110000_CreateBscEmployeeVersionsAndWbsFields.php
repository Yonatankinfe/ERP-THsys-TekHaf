<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Migration: CreateBscEmployeeVersionsAndWbsFields
 *
 * Adds employee KPI versioning and Work Breakdown Structure (WBS)
 * performance tracking fields cascaded from Department KPIs.
 *
 * Supports:
 * - bsc_employee_versions (lineage tracking v1.0, v2.0...)
 * - WBS fields on bsc_employee_kpis:
 *   wbs_code, level, role, system_module, task_description,
 *   month, week, working_days, baseline_pct, target_pct,
 *   actual_pct, progress_pct, variance_pct, source_minutes,
 *   reported_baseline_notes, emp_version_id
 */
final class CreateBscEmployeeVersionsAndWbsFields extends Migration
{
    public function up(): void
    {
        // 1. Create bsc_employee_versions table
        if (! $this->db->tableExists('bsc_employee_versions')) {
            $this->forge->addField([
                'id'                    => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
                'hash_id'               => ['type' => 'VARCHAR', 'constraint' => 20],
                'bsc_version_id'        => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
                'dept_version_id'       => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
                'department_id'         => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
                'label'                 => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'v1.0'],
                'status'                => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'draft'],
                'change_reason'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'parent_emp_version_id' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
                'lineage_root_id'       => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
                'created_by'            => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
                'published_at'          => ['type' => 'DATETIME', 'null' => true],
                'created_at'            => ['type' => 'DATETIME', 'null' => true],
                'updated_at'            => ['type' => 'DATETIME', 'null' => true],
                'deleted_at'            => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('hash_id');
            $this->forge->addKey('bsc_version_id');
            $this->forge->addKey('dept_version_id');
            $this->forge->addKey('department_id');
            $this->forge->addKey('lineage_root_id');
            $this->forge->createTable('bsc_employee_versions', true);
        }

        // 2. Add WBS and version tracking columns to bsc_employee_kpis
        $fieldsToAdd = [];

        if (! $this->db->fieldExists('emp_version_id', 'bsc_employee_kpis')) {
            $fieldsToAdd['emp_version_id'] = [
                'type'       => 'INT',
                'constraint' => 9,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'dept_version_id',
            ];
        }

        if (! $this->db->fieldExists('wbs_code', 'bsc_employee_kpis')) {
            $fieldsToAdd['wbs_code'] = [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'after'      => 'employee_id',
            ];
        }

        if (! $this->db->fieldExists('level', 'bsc_employee_kpis')) {
            $fieldsToAdd['level'] = [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => 'Activity',
                'after'      => 'wbs_code',
            ];
        }

        if (! $this->db->fieldExists('role', 'bsc_employee_kpis')) {
            $fieldsToAdd['role'] = [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
                'after'      => 'level',
            ];
        }

        if (! $this->db->fieldExists('system_module', 'bsc_employee_kpis')) {
            $fieldsToAdd['system_module'] = [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'default'    => 'TEKHAF',
                'after'      => 'role',
            ];
        }

        if (! $this->db->fieldExists('task_description', 'bsc_employee_kpis')) {
            $fieldsToAdd['task_description'] = [
                'type'  => 'TEXT',
                'null'  => true,
                'after' => 'system_module',
            ];
        }

        if (! $this->db->fieldExists('month', 'bsc_employee_kpis')) {
            $fieldsToAdd['month'] = [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
                'after'      => 'task_description',
            ];
        }

        if (! $this->db->fieldExists('week', 'bsc_employee_kpis')) {
            $fieldsToAdd['week'] = [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
                'after'      => 'month',
            ];
        }

        if (! $this->db->fieldExists('working_days', 'bsc_employee_kpis')) {
            $fieldsToAdd['working_days'] = [
                'type'       => 'INT',
                'constraint' => 9,
                'null'       => true,
                'default'    => 0,
                'after'      => 'week',
            ];
        }

        if (! $this->db->fieldExists('baseline_pct', 'bsc_employee_kpis')) {
            $fieldsToAdd['baseline_pct'] = [
                'type'       => 'DECIMAL',
                'constraint' => '6,2',
                'default'    => 0.00,
                'after'      => 'weight',
            ];
        }

        if (! $this->db->fieldExists('target_pct', 'bsc_employee_kpis')) {
            $fieldsToAdd['target_pct'] = [
                'type'       => 'DECIMAL',
                'constraint' => '6,2',
                'default'    => 100.00,
                'after'      => 'baseline_pct',
            ];
        }

        if (! $this->db->fieldExists('actual_pct', 'bsc_employee_kpis')) {
            $fieldsToAdd['actual_pct'] = [
                'type'       => 'DECIMAL',
                'constraint' => '6,2',
                'default'    => 0.00,
                'after'      => 'target_pct',
            ];
        }

        if (! $this->db->fieldExists('progress_pct', 'bsc_employee_kpis')) {
            $fieldsToAdd['progress_pct'] = [
                'type'       => 'DECIMAL',
                'constraint' => '6,2',
                'default'    => 0.00,
                'after'      => 'actual_pct',
            ];
        }

        if (! $this->db->fieldExists('variance_pct', 'bsc_employee_kpis')) {
            $fieldsToAdd['variance_pct'] = [
                'type'       => 'DECIMAL',
                'constraint' => '6,2',
                'default'    => 0.00,
                'after'      => 'progress_pct',
            ];
        }

        if (! $this->db->fieldExists('source_minutes', 'bsc_employee_kpis')) {
            $fieldsToAdd['source_minutes'] = [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'status',
            ];
        }

        if (! $this->db->fieldExists('reported_baseline_notes', 'bsc_employee_kpis')) {
            $fieldsToAdd['reported_baseline_notes'] = [
                'type'  => 'TEXT',
                'null'  => true,
                'after' => 'source_minutes',
            ];
        }

        if ($fieldsToAdd !== []) {
            $this->forge->addColumn('bsc_employee_kpis', $fieldsToAdd);
        }

        // Drop the old strict unique key that blocked multiple WBS tasks per employee/measurement
        try {
            $this->db->query('ALTER TABLE `bsc_employee_kpis` DROP INDEX `dept_version_id_department_kpi_id_employee_id`');
        } catch (\Throwable) {}

        try {
            $this->db->query('ALTER TABLE `bsc_employee_kpis` DROP INDEX `bsc_employee_kpis_dept_version_id_department_kpi_id_employee_id_unique`');
        } catch (\Throwable) {}

        // Add index on emp_version_id
        try {
            $this->db->query('ALTER TABLE `bsc_employee_kpis` ADD INDEX `idx_emp_version_id` (`emp_version_id`)');
        } catch (\Throwable) {}
    }

    public function down(): void
    {
        if ($this->db->tableExists('bsc_employee_kpis')) {
            try {
                $this->db->query('ALTER TABLE `bsc_employee_kpis` DROP INDEX `idx_emp_version_id`');
            } catch (\Throwable) {}

            $colsToDrop = [
                'emp_version_id', 'wbs_code', 'level', 'role', 'system_module',
                'task_description', 'month', 'week', 'working_days',
                'baseline_pct', 'target_pct', 'actual_pct', 'progress_pct',
                'variance_pct', 'source_minutes', 'reported_baseline_notes',
            ];

            $existing = [];
            foreach ($colsToDrop as $c) {
                if ($this->db->fieldExists($c, 'bsc_employee_kpis')) {
                    $existing[] = $c;
                }
            }

            if ($existing !== []) {
                $this->forge->dropColumn('bsc_employee_kpis', $existing);
            }
        }

        if ($this->db->tableExists('bsc_employee_versions')) {
            $this->forge->dropTable('bsc_employee_versions', true);
        }
    }
}
