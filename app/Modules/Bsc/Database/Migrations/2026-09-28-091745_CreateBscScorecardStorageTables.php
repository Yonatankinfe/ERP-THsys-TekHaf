<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Storage for the "New scorecard" builder form (TEKHAF BSC doc Phases 2–4):
 *   bsc_versions             — the scorecard header (title, description, map)
 *   bsc_kpi_targets          — quarterly target per KPI
 *   bsc_kpi_links            — department allocation per KPI (cascade shares)
 *   bsc_version_attachments  — uploaded reference files
 */
final class CreateBscScorecardStorage extends Migration
{
    public function up(): void
    {
        // -- bsc_versions (the scorecard itself) --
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

        // -- bsc_kpi_targets (promise per KPI per quarter) --
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'version_id'     => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'kpi_id'         => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'period_id'      => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'target'         => ['type' => 'DECIMAL', 'constraint' => '15,4', 'null' => true],
            'is_revised'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'revised_reason' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'approved_by'    => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['version_id', 'kpi_id', 'period_id']);
        $this->forge->addKey('kpi_id');
        $this->forge->addKey('period_id');
        $this->forge->addForeignKey('version_id', 'bsc_versions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('bsc_kpi_targets', true);

        // -- bsc_kpi_links (department shares per KPI) --
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'version_id'      => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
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

        // -- bsc_version_attachments (uploaded files) --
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
    }

    public function down(): void
    {
        $this->forge->dropTable('bsc_version_attachments', true);
        $this->forge->dropTable('bsc_kpi_links', true);
        $this->forge->dropTable('bsc_kpi_targets', true);
        $this->forge->dropTable('bsc_versions', true);
    }
}