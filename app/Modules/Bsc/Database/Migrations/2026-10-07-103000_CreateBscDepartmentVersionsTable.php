<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Adds versioning and locking to Department KPIs.
 *
 * Just like a corporate scorecard, a department's KPI cascade maintains
 * its own auditable lineage of versions (v1.0, v2.0, ...). Once published,
 * a department version locks so its measurements and targets cannot be edited,
 * but can be viewed. Creating a new version forks the measurements forward as
 * a new editable draft.
 */
final class CreateBscDepartmentVersionsTable extends Migration
{
    public function up(): void
    {
        // 1. Create bsc_department_versions table
        $this->forge->addField([
            'id'                     => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'hash_id'                => ['type' => 'VARCHAR', 'constraint' => 20],
            'bsc_version_id'         => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'department_id'          => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'label'                  => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'v1.0'],
            'status'                 => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'draft'],
            'change_reason'          => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'parent_dept_version_id' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'lineage_root_id'        => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'created_by'             => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'published_at'           => ['type' => 'DATETIME', 'null' => true],
            'created_at'             => ['type' => 'DATETIME', 'null' => true],
            'updated_at'             => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'             => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('hash_id');
        $this->forge->addKey('bsc_version_id');
        $this->forge->addKey('department_id');
        $this->forge->addKey('lineage_root_id');
        $this->forge->addForeignKey('bsc_version_id', 'bsc_versions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('bsc_department_versions', true);

        // 2. Add dept_version_id and status to bsc_department_kpis
        if (! $this->db->fieldExists('dept_version_id', 'bsc_department_kpis')) {
            $this->forge->addColumn('bsc_department_kpis', [
                'dept_version_id' => [
                    'type'       => 'INT',
                    'constraint' => 9,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'version_id',
                ],
            ]);
        }

        if (! $this->db->fieldExists('status', 'bsc_department_kpis')) {
            $this->forge->addColumn('bsc_department_kpis', [
                'status' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'default'    => 'draft',
                    'after'      => 'is_active',
                ],
            ]);
        }

        // Drop the old unique key that only looked at (version_id, department_id, parent_kpi_id, name)
        // so multiple department versions can exist under the same scorecard without name collisions.
        try {
            $this->db->query('ALTER TABLE `bsc_department_kpis` DROP INDEX `bsc_department_kpis_version_id_department_id_parent_kpi_id_name_unique`');
        } catch (\Throwable) {}

        // Add new unique index on (dept_version_id, parent_kpi_id, name) and regular index on dept_version_id
        try {
            $this->db->query('ALTER TABLE `bsc_department_kpis` ADD INDEX `idx_dept_version_id` (`dept_version_id`)');
        } catch (\Throwable) {}

        try {
            $this->db->query('ALTER TABLE `bsc_department_kpis` ADD UNIQUE KEY `uniq_dept_ver_kpi_name` (`dept_version_id`, `parent_kpi_id`, `name`)');
        } catch (\Throwable) {}
    }

    public function down(): void
    {
        $this->db->query('ALTER TABLE `bsc_department_kpis` DROP INDEX `uniq_dept_ver_kpi_name`');
        $this->db->query('ALTER TABLE `bsc_department_kpis` DROP INDEX `idx_dept_version_id`');
        $this->forge->dropColumn('bsc_department_kpis', ['dept_version_id', 'status']);
        $this->db->query('ALTER TABLE `bsc_department_kpis` ADD UNIQUE KEY `bsc_department_kpis_version_id_department_id_parent_kpi_id_name_unique` (`version_id`, `department_id`, `parent_kpi_id`, `name`)');
        $this->forge->dropTable('bsc_department_versions', true);
    }
}
