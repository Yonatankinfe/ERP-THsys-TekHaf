<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFinancialFieldsToGoodsReceiving extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('sub_total_amount', 'goods_receiving')) {
            $this->forge->addColumn('goods_receiving', [
                'sub_total_amount' => [
                    'type' => 'DECIMAL',
                    'constraint' => '15,2',
                    'default' => 0.00,
                    'after' => 'receipt_date'
                ],
                'tax_amount' => [
                    'type' => 'DECIMAL',
                    'constraint' => '15,2',
                    'default' => 0.00,
                    'after' => 'sub_total_amount'
                ],
                'discount_amount' => [
                    'type' => 'DECIMAL',
                    'constraint' => '15,2',
                    'default' => 0.00,
                    'after' => 'tax_amount'
                ],
                'total_amount' => [
                    'type' => 'DECIMAL',
                    'constraint' => '15,2',
                    'default' => 0.00,
                    'after' => 'discount_amount'
                ],
                'grand_total_amount' => [
                    'type' => 'DECIMAL',
                    'constraint' => '15,2',
                    'default' => 0.00,
                    'after' => 'total_amount'
                ]
            ]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('sub_total_amount', 'goods_receiving')) {
            $this->forge->dropColumn('goods_receiving', 'sub_total_amount');
        }
        if ($this->db->fieldExists('tax_amount', 'goods_receiving')) {
            $this->forge->dropColumn('goods_receiving', 'tax_amount');
        }
        if ($this->db->fieldExists('discount_amount', 'goods_receiving')) {
            $this->forge->dropColumn('goods_receiving', 'discount_amount');
        }
        if ($this->db->fieldExists('total_amount', 'goods_receiving')) {
            $this->forge->dropColumn('goods_receiving', 'total_amount');
        }
        if ($this->db->fieldExists('grand_total_amount', 'goods_receiving')) {
            $this->forge->dropColumn('goods_receiving', 'grand_total_amount');
        }
    }
}