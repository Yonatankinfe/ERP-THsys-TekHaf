<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddQualityAttributesToGoodsReceivingItems extends Migration
{
    public function up()
    {
        $this->forge->addColumn('goods_receiving_items', [
            'po_item_id' => [
                'type' => 'INT',
                'constraint' => 10,
                'unsigned' => true,
                'null' => false,
                'default' => 0,
                'after' => 'notes'
            ],
            'quantity_accepted' => [
                'type' => 'DECIMAL',
                'constraint' => '15,3',
                'null' => false,
                'default' => 0,
                'after' => 'po_item_id'
            ],
            'quantity_rejected' => [
                'type' => 'DECIMAL',
                'constraint' => '15,3',
                'null' => false,
                'default' => 0,
                'after' => 'quantity_accepted'
            ],
            'quality_status' => [
                'type' => 'ENUM',
                'constraint' => ['pending', 'passed', 'failed', 'partial'],
                'default' => 'pending',
                'after' => 'quantity_rejected'
            ],
            'rejection_reason' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'quality_status'
            ],
            'lot_number' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
                'after' => 'rejection_reason'
            ],
            'manufacturing_date' => [
                'type' => 'DATE',
                'null' => true,
                'after' => 'lot_number'
            ],
            'expiry_date' => [
                'type' => 'DATE',
                'null' => true,
                'after' => 'manufacturing_date'
            ],
            'warehouse_location' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
                'after' => 'expiry_date'
            ],
            'bin_location' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
                'after' => 'warehouse_location'
            ]
        ]);
        
        // Add indexes for better performance
        $this->forge->addKey('po_item_id');
        $this->forge->addKey('lot_number');
        $this->forge->addKey('expiry_date');
    }

    public function down()
    {
        $this->forge->dropColumn('goods_receiving_items', [
            'po_item_id',
            'quantity_accepted',
            'quantity_rejected',
            'quality_status',
            'rejection_reason',
            'lot_number',
            'manufacturing_date',
            'expiry_date',
            'warehouse_location',
            'bin_location'
        ]);
    }
}