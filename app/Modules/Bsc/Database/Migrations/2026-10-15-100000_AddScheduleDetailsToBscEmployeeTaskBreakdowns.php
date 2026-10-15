<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Stores the selected cadence and its week/month/quarter constraints per plan version. */
final class AddScheduleDetailsToBscEmployeeTaskBreakdowns extends Migration
{
    public function up(): void
    {
        if (! $this->db->fieldExists('task_type', 'bsc_employee_task_breakdowns')) {
            $this->forge->addColumn('bsc_employee_task_breakdowns', [
                'task_type' => ['type' => 'VARCHAR', 'constraint' => 16, 'default' => 'daily', 'after' => 'planned_end'],
            ]);
        }
        if (! $this->db->fieldExists('schedule_details', 'bsc_employee_task_breakdowns')) {
            $this->forge->addColumn('bsc_employee_task_breakdowns', [
                'schedule_details' => ['type' => 'TEXT', 'null' => true, 'after' => 'task_type'],
            ]);
        }
    }

    public function down(): void
    {
        if ($this->db->fieldExists('schedule_details', 'bsc_employee_task_breakdowns')) {
            $this->forge->dropColumn('bsc_employee_task_breakdowns', 'schedule_details');
        }
        if ($this->db->fieldExists('task_type', 'bsc_employee_task_breakdowns')) {
            $this->forge->dropColumn('bsc_employee_task_breakdowns', 'task_type');
        }
    }
}
