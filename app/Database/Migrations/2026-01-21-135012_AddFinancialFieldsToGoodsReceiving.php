<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFinancialFieldsToGoodsReceiving extends Migration
{
    public function up()
    {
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

    public function down()
    {
        $this->forge->dropColumn('goods_receiving', [
            'sub_total_amount',
            'tax_amount', 
            'discount_amount',
            'total_amount',
            'grand_total_amount'
        ]);
    }
}