<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Database\Migrations;

use CodeIgniter\Database\Migration;

final class CreateBscEmployeeTaskBreakdowns extends Migration
{
    public function up(): void
    {
        if ($this->db->tableExists('bsc_employee_task_breakdowns')) {
            return;
        }

        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'employee_kpi_id'     => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'employee_id'         => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'title'               => ['type' => 'VARCHAR', 'constraint' => 191],
            'description'         => ['type' => 'TEXT', 'null' => true],
            'reason'              => ['type' => 'TEXT', 'null' => true],
            'planned_start'       => ['type' => 'DATE'],
            'planned_end'         => ['type' => 'DATE'],
            'estimated_hours'     => ['type' => 'DECIMAL', 'constraint' => '8,2', 'default' => 0],
            'actual_hours'        => ['type' => 'DECIMAL', 'constraint' => '8,2', 'default' => 0],
            'progress_pct'        => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0],
            'status'              => ['type' => 'VARCHAR', 'constraint' => 24, 'default' => 'Not Started'],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['employee_kpi_id', 'deleted_at']);
        $this->forge->addKey(['employee_id', 'planned_start']);
        $this->forge->createTable('bsc_employee_task_breakdowns', true);
    }

    public function down(): void
    {
        if ($this->db->tableExists('bsc_employee_task_breakdowns')) {
            $this->forge->dropTable('bsc_employee_task_breakdowns', true);
        }
    }
}
