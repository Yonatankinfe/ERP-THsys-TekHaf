<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Adds immutable employee task plan snapshots and parent/child breakdowns.
 */
final class CreateBscEmployeeTaskPlanVersions extends Migration
{
    public function up(): void
    {
        if (! $this->db->tableExists('bsc_employee_task_plan_versions')) {
            $this->forge->addField([
                'id'             => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
                'employee_kpi_id'=> ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
                'employee_id'    => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
                'version_major'  => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'default' => 1],
                'version_minor'  => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'default' => 0],
                'status'         => ['type' => 'VARCHAR', 'constraint' => 16, 'default' => 'draft'],
                'created_by'     => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
                'submitted_by'   => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
                'submitted_at'   => ['type' => 'DATETIME', 'null' => true],
                'created_at'     => ['type' => 'DATETIME', 'null' => true],
                'updated_at'     => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey(['employee_kpi_id', 'version_major', 'version_minor'], 'uniq_task_plan_version');
            $this->forge->addKey(['employee_id', 'status'], false, false, 'idx_task_plan_employee_status');
            $this->forge->addForeignKey('employee_kpi_id', 'bsc_employee_kpis', 'id', 'CASCADE', 'RESTRICT', 'fk_task_plan_assignment');
            $this->forge->createTable('bsc_employee_task_plan_versions', true);
        }

        if (! $this->db->fieldExists('plan_version_id', 'bsc_employee_task_breakdowns')) {
            $this->forge->addColumn('bsc_employee_task_breakdowns', [
                'plan_version_id' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true, 'after' => 'employee_id'],
            ]);
        }
        if (! $this->db->fieldExists('parent_id', 'bsc_employee_task_breakdowns')) {
            $this->forge->addColumn('bsc_employee_task_breakdowns', [
                'parent_id' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true, 'after' => 'plan_version_id'],
            ]);
        }
        if (! $this->db->fieldExists('sort_order', 'bsc_employee_task_breakdowns')) {
            $this->forge->addColumn('bsc_employee_task_breakdowns', [
                'sort_order' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'default' => 0, 'after' => 'parent_id'],
            ]);
        }

        $this->backfillExistingBreakdowns();
        $this->ensureBreakdownIndexesAndKeys();
    }

    public function down(): void
    {
        if ($this->db->tableExists('bsc_employee_task_breakdowns')) {
            foreach (['fk_task_breakdown_version', 'fk_task_breakdown_parent'] as $keyName) {
                try {
                    $this->db->query('ALTER TABLE `bsc_employee_task_breakdowns` DROP FOREIGN KEY `' . $keyName . '`');
                } catch (\Throwable) {
                }
            }
            foreach (['idx_task_breakdown_version_order', 'idx_task_breakdown_parent'] as $keyName) {
                try {
                    $this->db->query('ALTER TABLE `bsc_employee_task_breakdowns` DROP INDEX `' . $keyName . '`');
                } catch (\Throwable) {
                }
            }
            $columns = array_values(array_filter(
                ['plan_version_id', 'parent_id', 'sort_order'],
                fn (string $column): bool => $this->db->fieldExists($column, 'bsc_employee_task_breakdowns')
            ));
            if ($columns !== []) {
                $this->forge->dropColumn('bsc_employee_task_breakdowns', $columns);
            }
        }

        $this->forge->dropTable('bsc_employee_task_plan_versions', true);
    }

    private function backfillExistingBreakdowns(): void
    {
        $rows = $this->db->table('bsc_employee_task_breakdowns')
            ->select('employee_kpi_id, employee_id')
            ->where('plan_version_id', null)
            ->groupBy(['employee_kpi_id', 'employee_id'])
            ->get()
            ->getResultArray();

        foreach ($rows as $row) {
            $assignmentId = (int) $row['employee_kpi_id'];
            $employeeId   = (int) $row['employee_id'];
            $version      = $this->db->table('bsc_employee_task_plan_versions')
                ->where('employee_kpi_id', $assignmentId)
                ->where('version_major', 1)
                ->where('version_minor', 0)
                ->get()
                ->getRowArray();

            if ($version === null) {
                $this->db->table('bsc_employee_task_plan_versions')->insert([
                    'employee_kpi_id' => $assignmentId,
                    'employee_id'     => $employeeId,
                    'version_major'   => 1,
                    'version_minor'   => 0,
                    'status'          => 'draft',
                    'created_by'      => null,
                    'created_at'      => date('Y-m-d H:i:s'),
                    'updated_at'      => date('Y-m-d H:i:s'),
                ]);
                $versionId = (int) $this->db->insertID();
            } else {
                $versionId = (int) $version['id'];
            }

            $this->db->table('bsc_employee_task_breakdowns')
                ->where('employee_kpi_id', $assignmentId)
                ->where('employee_id', $employeeId)
                ->where('plan_version_id', null)
                ->update(['plan_version_id' => $versionId]);
        }
    }

    private function ensureBreakdownIndexesAndKeys(): void
    {
        $indexes = $this->db->getIndexData('bsc_employee_task_breakdowns');
        $indexNames = array_map(static fn (object $index): string => (string) ($index->name ?? ''), $indexes);
        $foreignKeys = $this->db->getForeignKeyData('bsc_employee_task_breakdowns');
        $foreignNames = array_map(static fn (object $key): string => (string) ($key->name ?? $key->constraint_name ?? ''), $foreignKeys);

        if (! in_array('idx_task_breakdown_version_order', $indexNames, true)) {
            $this->forge->addKey(['plan_version_id', 'sort_order'], false, false, 'idx_task_breakdown_version_order');
        }
        if (! in_array('idx_task_breakdown_parent', $indexNames, true)) {
            $this->forge->addKey('parent_id', false, false, 'idx_task_breakdown_parent');
        }
        if (! in_array('fk_task_breakdown_version', $foreignNames, true)) {
            $this->forge->addForeignKey('plan_version_id', 'bsc_employee_task_plan_versions', 'id', 'CASCADE', 'RESTRICT', 'fk_task_breakdown_version');
        }
        if (! in_array('fk_task_breakdown_parent', $foreignNames, true)) {
            $this->forge->addForeignKey('parent_id', 'bsc_employee_task_breakdowns', 'id', 'CASCADE', 'RESTRICT', 'fk_task_breakdown_parent');
        }

        if (! in_array('idx_task_breakdown_version_order', $indexNames, true)
            || ! in_array('idx_task_breakdown_parent', $indexNames, true)
            || ! in_array('fk_task_breakdown_version', $foreignNames, true)
            || ! in_array('fk_task_breakdown_parent', $foreignNames, true)) {
            $this->forge->processIndexes('bsc_employee_task_breakdowns');
        }
    }
}
