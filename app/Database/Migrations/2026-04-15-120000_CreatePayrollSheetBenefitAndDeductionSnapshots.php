<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePayrollSheetBenefitAndDeductionSnapshots extends Migration
{
    public function up()
    {
        // Check if the tables already exist before trying to create them
        if ($this->db->tableExists('payroll_sheet_benefits') && $this->db->tableExists('payroll_sheet_deductions')) {
            return;
        }

        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'payroll_sheet_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'employee_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'benefit_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 190,
                'null'       => false,
            ],
            'amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'null'       => false,
                'default'    => 0,
            ],
            'is_taxable' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'null'       => false,
                'default'    => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('payroll_sheet_id');
        $this->forge->addKey('employee_id');
        $this->forge->createTable('payroll_sheet_benefits', true);

        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'payroll_sheet_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'employee_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'deduction_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 190,
                'null'       => false,
            ],
            'amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'null'       => false,
                'default'    => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('payroll_sheet_id');
        $this->forge->addKey('employee_id');
        $this->forge->createTable('payroll_sheet_deductions', true);
    }

    public function down()
    {
        // Check if the table exists before trying to drop it
        if ($this->db->tableExists('payroll_sheet_benefits')) {
            $this->forge->dropTable('payroll_sheet_benefits', true);
        }

        // Check if the table exists before trying to drop it
        if ($this->db->tableExists('payroll_sheet_deductions')) {
            $this->forge->dropTable('payroll_sheet_deductions', true);
        }
    }
}
