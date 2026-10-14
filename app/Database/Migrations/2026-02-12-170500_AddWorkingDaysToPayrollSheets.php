<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddWorkingDaysToPayrollSheets extends Migration
{
    public function up()
    {
        $fields = [];

        if (! $this->db->fieldExists('expected_working_days', 'payroll_sheets')) {
            $fields['expected_working_days'] = [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => false,
                'default'    => 0,
                'after'      => 'basic_salary',
            ];
        }

        if (! $this->db->fieldExists('actual_working_days', 'payroll_sheets')) {
            $fields['actual_working_days'] = [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => false,
                'default'    => 0,
                'after'      => 'absence_days',
            ];
        }

        if (! empty($fields)) {
            $this->forge->addColumn('payroll_sheets', $fields);
        }
    }

    public function down()
    {
        $fieldsToDrop = [];

        if ($this->db->fieldExists('expected_working_days', 'payroll_sheets')) {
            $fieldsToDrop[] = 'expected_working_days';
        }

        if ($this->db->fieldExists('actual_working_days', 'payroll_sheets')) {
            $fieldsToDrop[] = 'actual_working_days';
        }

        if (! empty($fieldsToDrop)) {
            $this->forge->dropColumn('payroll_sheets', $fieldsToDrop);
        }
    }
}