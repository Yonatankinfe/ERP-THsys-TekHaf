<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStatusToPayrollGenerationLogs extends Migration
{
    public function up()
    {
        $this->forge->addColumn('payroll_generation_logs', [
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['pending', 'solved'],
                'default' => 'pending',
                'after' => 'reason',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('payroll_generation_logs', 'status');
    }
}
