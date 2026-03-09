<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddWorkingDaysToPayrollSheets extends Migration
{
    public function up()
    {
        $fields = [
            'expected_working_days' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => false,
                'default'    => 0,
                'after'      => 'basic_salary',
            ],
            'actual_working_days' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => false,
                'default'    => 0,
                'after'      => 'absence_days',
            ],
        ];

        $this->forge->addColumn('payroll_sheets', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('payroll_sheets', ['expected_working_days', 'actual_working_days']);
    }
}
