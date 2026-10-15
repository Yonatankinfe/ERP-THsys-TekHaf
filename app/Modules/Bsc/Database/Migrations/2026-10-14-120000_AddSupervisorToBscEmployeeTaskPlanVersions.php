<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Stores the supervisor who receives a submitted employee task plan. */
final class AddSupervisorToBscEmployeeTaskPlanVersions extends Migration
{
    public function up(): void
    {
        if (! $this->db->fieldExists('supervisor_id', 'bsc_employee_task_plan_versions')) {
            $this->forge->addColumn('bsc_employee_task_plan_versions', [
                'supervisor_id' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true, 'after' => 'employee_id'],
            ]);
        }

        $indexes = $this->db->getIndexData('bsc_employee_task_plan_versions');
        $indexNames = array_map(static fn (object $index): string => (string) ($index->name ?? ''), $indexes);
        if (! in_array('idx_task_plan_supervisor', $indexNames, true)) {
            $this->forge->addKey('supervisor_id', false, false, 'idx_task_plan_supervisor');
            $this->forge->processIndexes('bsc_employee_task_plan_versions');
        }
    }

    public function down(): void
    {
        if ($this->db->fieldExists('supervisor_id', 'bsc_employee_task_plan_versions')) {
            try {
                $this->db->query('ALTER TABLE `bsc_employee_task_plan_versions` DROP INDEX `idx_task_plan_supervisor`');
            } catch (\Throwable) {
            }
            $this->forge->dropColumn('bsc_employee_task_plan_versions', 'supervisor_id');
        }
    }
}
