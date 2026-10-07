<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePayrollGenerationLogs extends Migration
{
    public function up()
    {
        // Check if table already exists to make migration safe to re-run
        if (! $this->db->tableExists('payroll_generation_logs')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'payroll_period_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'employee_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'reason' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);

            $this->forge->addKey('id', true);
            $this->forge->addKey('payroll_period_id');
            $this->forge->addKey('employee_id');
            $this->forge->createTable('payroll_generation_logs');
        }
    }

    public function down()
    {
        // Check if table exists before attempting to drop it
        if ($this->db->tableExists('payroll_generation_logs')) {
            $this->forge->dropTable('payroll_generation_logs');
        }
    }
}