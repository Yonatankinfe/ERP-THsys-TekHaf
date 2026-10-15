<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Stores stable task identities and meaningful per-task activity history. */
final class AddTaskActivityTracking extends Migration
{
    public function up(): void
    {
        if (! $this->db->fieldExists('task_key', 'bsc_employee_task_breakdowns')) {
            $this->forge->addColumn('bsc_employee_task_breakdowns', [
                'task_key' => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true, 'after' => 'parent_id'],
            ]);
        }

        if (! $this->db->tableExists('bsc_employee_task_activity')) {
            $this->forge->addField([
                'id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
                'employee_kpi_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
                'employee_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
                'plan_version_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
                'task_key' => ['type' => 'VARCHAR', 'constraint' => 80],
                'task_title' => ['type' => 'VARCHAR', 'constraint' => 191],
                'event_type' => ['type' => 'VARCHAR', 'constraint' => 32],
                'old_value' => ['type' => 'TEXT', 'null' => true],
                'new_value' => ['type' => 'TEXT', 'null' => true],
                'created_at' => ['type' => 'DATETIME'],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['employee_kpi_id', 'task_key', 'created_at'], false, false, 'idx_bsc_task_activity_task_date');
            $this->forge->addKey(['employee_id', 'created_at'], false, false, 'idx_bsc_task_activity_employee_date');
            $this->forge->createTable('bsc_employee_task_activity', true);
        }
    }

    public function down(): void
    {
        if ($this->db->tableExists('bsc_employee_task_activity')) {
            $this->forge->dropTable('bsc_employee_task_activity', true);
        }
        if ($this->db->fieldExists('task_key', 'bsc_employee_task_breakdowns')) {
            $this->forge->dropColumn('bsc_employee_task_breakdowns', 'task_key');
        }
    }
}
