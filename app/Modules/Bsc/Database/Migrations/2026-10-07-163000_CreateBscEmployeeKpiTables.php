<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Migration: CreateBscEmployeeKpiTables
 *
 * Stores employee KPI assignments cascaded from locked department KPIs.
 * Records the employee, department KPI measurement, assigned weight, targets,
 * and maintains full traceability to the corporate scorecard and strategic objective.
 *
 * Standards:
 * - 11.1 Migrations only
 * - 11.2 Timestamps: created_at, updated_at, deleted_at (soft delete)
 * - 11.5 Index keys
 * - 11.6 Transactions where appropriate
 * - Idempotent guards for safe re-runs
 */
final class CreateBscEmployeeKpiTables extends Migration
{
    public function up(): void
    {
        // 1. bsc_employee_kpis
        if (! $this->db->tableExists('bsc_employee_kpis')) {
            $this->forge->addField([
                'id'                => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
                'version_id'        => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
                'dept_version_id'   => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
                'department_id'     => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
                'parent_kpi_id'     => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
                'department_kpi_id' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
                'employee_id'       => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
                'weight'            => ['type' => 'DECIMAL', 'constraint' => '6,2', 'default' => 0.00],
                'notes'             => ['type' => 'TEXT', 'null' => true],
                'status'            => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'assigned'],
                'assigned_by'       => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
                'created_at'        => ['type' => 'DATETIME', 'null' => true],
                'updated_at'        => ['type' => 'DATETIME', 'null' => true],
                'deleted_at'        => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('version_id');
            $this->forge->addKey('dept_version_id');
            $this->forge->addKey('department_id');
            $this->forge->addKey('parent_kpi_id');
            $this->forge->addKey('department_kpi_id');
            $this->forge->addKey('employee_id');
            $this->forge->addUniqueKey(['dept_version_id', 'department_kpi_id', 'employee_id']);

            $this->forge->createTable('bsc_employee_kpis', true);
        }

        // 2. bsc_employee_kpi_targets
        if (! $this->db->tableExists('bsc_employee_kpi_targets')) {
            $this->forge->addField([
                'id'              => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
                'employee_kpi_id' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
                'period_id'       => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
                'target'          => ['type' => 'DECIMAL', 'constraint' => '15,4', 'null' => true],
                'created_at'      => ['type' => 'DATETIME', 'null' => true],
                'updated_at'      => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('employee_kpi_id');
            $this->forge->addKey('period_id');
            $this->forge->addUniqueKey(['employee_kpi_id', 'period_id']);

            $this->forge->createTable('bsc_employee_kpi_targets', true);
        }
    }

    public function down(): void
    {
        if ($this->db->tableExists('bsc_employee_kpi_targets')) {
            $this->forge->dropTable('bsc_employee_kpi_targets', true);
        }

        if ($this->db->tableExists('bsc_employee_kpis')) {
            $this->forge->dropTable('bsc_employee_kpis', true);
        }
    }
}
