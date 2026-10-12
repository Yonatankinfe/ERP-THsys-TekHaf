<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Storage for the "Set department KPI" cascade a department head maintains.
 *
 * A corporate scorecard allocates each KPI across departments
 * (bsc_kpi_links.cascaded_weight). Each accountable department then breaks its
 * own share down into the measurements it actually manages, with its own
 * weights, unit and quarterly targets.
 *
 * That second level deliberately does NOT reuse the existing tables:
 *
 *   bsc_kpi_links      has no unit, no weight and no targets, and one row per
 *                      (KPI, department) share — it answers "what share of the
 *                      corporate KPI does this department own?".
 *   bsc_kpi_targets    is keyed (version_id, kpi_id, period_id) with no
 *                      department, so two departments contributing to the same
 *                      corporate KPI could never each keep their own promise.
 *
 * So the department's own KPI definition and its promises get their own rows,
 * and `kpi_link_id` records exactly which allocation each one cascades from.
 *
 * Standards: 11.1 migrations only, 11.5 index the keys, 11.6 transactional.
 */
final class CreateBscDepartmentKpiTables extends Migration
{
    public function up(): void
    {
        // -- bsc_department_kpis (a department's own measurement under a
        //    corporate KPI it has been allocated) --
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'version_id'       => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'department_id'    => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'parent_kpi_id'    => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'kpi_link_id'      => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'name'             => ['type' => 'VARCHAR', 'constraint' => 200],
            'description'      => ['type' => 'TEXT', 'null' => true],
            'unit_id'          => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'unit_label'       => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'cascaded_weight'  => ['type' => 'DECIMAL', 'constraint' => '8,3', 'default' => 0.000],
            'weight'           => ['type' => 'DECIMAL', 'constraint' => '6,2', 'default' => 0.00],
            'polarity'         => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'higher_better'],
            'frequency'        => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'quarterly'],
            'sort_order'       => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'is_active'        => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_by'       => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'updated_by'       => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('version_id');
        $this->forge->addKey('department_id');
        $this->forge->addKey('parent_kpi_id');
        $this->forge->addKey('unit_id');
        // One definition per department per corporate KPI — the duplicate guard
        // the service relies on is a real constraint, not a SELECT-then-INSERT.
        $this->forge->addUniqueKey(['version_id', 'department_id', 'parent_kpi_id', 'name']);
        $this->forge->addForeignKey('version_id', 'bsc_versions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('bsc_department_kpis', true);

        // -- bsc_department_kpi_targets (the department's own quarterly promise) --
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'department_kpi_id' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'period_id'        => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'target'           => ['type' => 'DECIMAL', 'constraint' => '15,4', 'null' => true],
            'is_revised'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'revised_reason'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'approved_by'      => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('department_kpi_id');
        $this->forge->addKey('period_id');
        // Same uniqueness the scorecard targets use, so a quarter cannot hold
        // two competing promises for one department KPI.
        $this->forge->addUniqueKey(['department_kpi_id', 'period_id']);
        $this->forge->addForeignKey('department_kpi_id', 'bsc_department_kpis', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('bsc_department_kpi_targets', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('bsc_department_kpi_targets', true);
        $this->forge->dropTable('bsc_department_kpis', true);
    }
}