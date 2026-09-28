<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Core BSC tables (doc Phases 1–5) that the current list/builder pages use.
 * bsc_perspectives / bsc_objectives / bsc_kpis / bsc_thresholds / bsc_periods
 * already exist via the settings module and are intentionally untouched.
 */
final class Migration_CreateBscCoreTables extends Migration
{
    public function up(): void
    {
        // -- bsc_settings (Phase 1.1 — module configuration, one row) --
        $this->forge->addField([
            'id'                      => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'entry_deadline_days'     => ['type' => 'INT', 'constraint' => 3, 'default' => 14],
            'require_commentary_below' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 60.00],
            'auto_lock_after_approval' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'is_locked'               => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at'              => ['type' => 'DATETIME', 'null' => true],
            'updated_at'              => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('bsc_settings', true);

        // -- bsc_objective_links (Phase 1.5 — strategy map cause/effect) --
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'from_objective_id' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'to_objective_id'   => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'relationship'      => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'supports'],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['from_objective_id', 'to_objective_id']);
        $this->forge->createTable('bsc_objective_links', true);

        // -- bsc_versions (Phase 3 — scorecard baseline: v1.0, v2.0...) --
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'title'             => ['type' => 'VARCHAR', 'constraint' => 120],
            'description'       => ['type' => 'TEXT', 'null' => true],
            'department_id'     => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'scope_year'        => ['type' => 'SMALLINT', 'constraint' => 4, 'unsigned' => true],
            'label'             => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'parent_version_id' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'status'            => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'draft'],
            'change_reason'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'strategic_map'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_by'        => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'updated_by'        => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('status');
        $this->forge->addKey('scope_year');
        $this->forge->addKey('department_id');
        $this->forge->addKey('parent_version_id');
        $this->forge->createTable('bsc_versions', true);

        // -- bsc_version_attachments (uploads belonging to a baseline) --
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'version_id' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'file_name'  => ['type' => 'VARCHAR', 'constraint' => 255],
            'file_path'  => ['type' => 'VARCHAR', 'constraint' => 255],
            'file_size'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'file_type'  => ['type' => 'VARCHAR', 'constraint' => 100],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('version_id');
        $this->forge->addForeignKey('version_id', 'bsc_versions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('bsc_version_attachments', true);

        // -- bsc_kpi_links (Phase 2 — cascade assignments) --
        // version_id NULL = doc's global structure-level cascade; set when the
        // allocation was captured while building a specific scorecard baseline.
        // kpi_id NULL = share-only allocation (full Phase 2 creates child KPI rows).
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'version_id'      => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'parent_kpi_id'   => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'kpi_id'          => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'level'           => ['type' => 'VARCHAR', 'constraint' => 20],
            'department_id'   => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'employee_id'     => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'cascaded_weight' => ['type' => 'DECIMAL', 'constraint' => '8,3', 'default' => 0.000],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('parent_kpi_id');
        $this->forge->addKey('version_id');
        $this->forge->addKey('department_id');
        $this->forge->addKey('level');
        $this->forge->createTable('bsc_kpi_links', true);

        // -- bsc_kpi_targets (Phase 4 — the promise, per KPI per quarter) --
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'version_id'    => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'kpi_id'        => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'period_id'     => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'target'        => ['type' => 'DECIMAL', 'constraint' => '15,4', 'null' => true],
            'is_revised'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'revised_reason' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'approved_by'   => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['version_id', 'kpi_id', 'period_id']);
        $this->forge->addKey('kpi_id');
        $this->forge->addKey('period_id');
        $this->forge->addForeignKey('version_id', 'bsc_versions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('bsc_kpi_targets', true);

        // -- bsc_kpi_actuals (Phase 5 — the official result, per KPI per quarter) --
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'kpi_id'        => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'period_id'     => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'actual'        => ['type' => 'DECIMAL', 'constraint' => '15,4', 'null' => true],
            'source'        => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'manual'],
            'evidence_file' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status'        => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'draft'],
            'entered_by'    => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['kpi_id', 'period_id']);
        $this->forge->createTable('bsc_kpi_actuals', true);

        // FKs to bsc_kpis / bsc_periods are indexed but unconstrained until
        // their primary-key column types are verified (standards §11.4).
    }

    public function down(): void
    {
        $this->forge->dropTable('bsc_kpi_actuals', true);
        $this->forge->dropTable('bsc_kpi_targets', true);
        $this->forge->dropTable('bsc_kpi_links', true);
        $this->forge->dropTable('bsc_version_attachments', true);
        $this->forge->dropTable('bsc_versions', true);
        $this->forge->dropTable('bsc_objective_links', true);
        $this->forge->dropTable('bsc_settings', true);
    }
}