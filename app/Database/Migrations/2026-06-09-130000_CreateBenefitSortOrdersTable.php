<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBenefitSortOrdersTable extends Migration
{
    public function up()
    {
        // Check if the table already exists before trying to create it
        if ($this->db->tableExists('benefit_sort_orders')) {
            return;
        }

        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'benefit_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'report_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => false,
                'comment'    => 'Matches include_in values: payroll-sheet, income-tax, bank-summary, pension, provident-fund',
            ],
            'sort_order' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
                'default'    => null,
            ],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey(['benefit_id', 'report_type'], false, true); // unique per benefit+report
        $this->forge->addForeignKey('benefit_id', 'benefits', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('benefit_sort_orders', true);
    }

    public function down()
    {
        // Check if the table exists before trying to drop it
        if ($this->db->tableExists('benefit_sort_orders')) {
            $this->forge->dropTable('benefit_sort_orders', true);
        }
    }
}
