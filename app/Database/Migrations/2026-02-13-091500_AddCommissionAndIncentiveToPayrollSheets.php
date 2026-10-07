<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCommissionAndIncentiveToPayrollSheets extends Migration
{
    public function up()
    {
        $fields = [];

        if (! $this->db->fieldExists('commission_amount', 'payroll_sheets')) {
            $fields['commission_amount'] = [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'null'       => false,
                'default'    => '0.00',
                'after'      => 'overtime_pay',
            ];
        }

        if (! $this->db->fieldExists('incentive_amount', 'payroll_sheets')) {
            $fields['incentive_amount'] = [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'null'       => false,
                'default'    => '0.00',
                'after'      => 'commission_amount',
            ];
        }

        if (! empty($fields)) {
            $this->forge->addColumn('payroll_sheets', $fields);
        }
    }

    public function down()
    {
        $fieldsToDrop = [];

        if ($this->db->fieldExists('commission_amount', 'payroll_sheets')) {
            $fieldsToDrop[] = 'commission_amount';
        }

        if ($this->db->fieldExists('incentive_amount', 'payroll_sheets')) {
            $fieldsToDrop[] = 'incentive_amount';
        }

        if (! empty($fieldsToDrop)) {
            $this->forge->dropColumn('payroll_sheets', $fieldsToDrop);
        }
    }
}