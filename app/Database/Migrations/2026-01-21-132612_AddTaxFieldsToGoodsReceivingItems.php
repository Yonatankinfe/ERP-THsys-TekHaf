<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTaxFieldsToGoodsReceivingItems extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('tax_rate', 'goods_receiving_items')) {
            $this->forge->addColumn('goods_receiving_items', [
                'tax_rate' => [
                    'type' => 'DECIMAL',
                    'constraint' => '5,2',
                    'default' => 0.00,
                    'after' => 'unit_price'
                ],
                'line_tax_amount' => [
                    'type' => 'DECIMAL',
                    'constraint' => '10,2',
                    'default' => 0.00,
                    'after' => 'tax_rate'
                ]
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('tax_rate', 'goods_receiving_items')) {
            $this->forge->dropColumn('goods_receiving_items', 'tax_rate');
        }
        if ($this->db->fieldExists('line_tax_amount', 'goods_receiving_items')) {
            $this->forge->dropColumn('goods_receiving_items', 'line_tax_amount');
        }
    }
}