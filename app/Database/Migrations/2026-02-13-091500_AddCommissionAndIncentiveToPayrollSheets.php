<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCommissionAndIncentiveToPayrollSheets extends Migration
{
    public function up()
    {
        $fields = [
            'commission_and_incentive' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'null'       => false,
                'default'    => 0,
                'after'      => 'overtime_pay',
            ]
        ];

        $this->forge->addColumn('payroll_sheets', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('payroll_sheets', ['commission_and_incentive']);
    }
}
