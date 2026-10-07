<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStatusToPayrollGenerationLogs extends Migration
{
    public function up()
    {
        // Check if the column already exists before trying to add it
        if (! $this->db->fieldExists('status', 'payroll_generation_logs')) {
            $this->forge->addColumn('payroll_generation_logs', [
                'status' => [
                    'type' => 'ENUM',
                    'constraint' => ['pending', 'solved'],
                    'default' => 'pending',
                    'after' => 'reason',
                ],
            ]);
        }
    }

    public function down()
    {
        // Check if the column exists before trying to drop it
        if ($this->db->fieldExists('status', 'payroll_generation_logs')) {
            $this->forge->dropColumn('payroll_generation_logs', 'status');
        }
    }
}