<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddQualityAttributesToGoodsReceivingItems extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('po_item_id', 'goods_receiving_items')) {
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
    }

    public function down()
    {
        if ($this->db->fieldExists('po_item_id', 'goods_receiving_items')) {
            $this->forge->dropColumn('goods_receiving_items', 'po_item_id');
        }
        if ($this->db->fieldExists('quantity_accepted', 'goods_receiving_items')) {
            $this->forge->dropColumn('goods_receiving_items', 'quantity_accepted');
        }
        if ($this->db->fieldExists('quantity_rejected', 'goods_receiving_items')) {
            $this->forge->dropColumn('goods_receiving_items', 'quantity_rejected');
        }
        if ($this->db->fieldExists('quality_status', 'goods_receiving_items')) {
            $this->forge->dropColumn('goods_receiving_items', 'quality_status');
        }
        if ($this->db->fieldExists('rejection_reason', 'goods_receiving_items')) {
            $this->forge->dropColumn('goods_receiving_items', 'rejection_reason');
        }
        if ($this->db->fieldExists('lot_number', 'goods_receiving_items')) {
            $this->forge->dropColumn('goods_receiving_items', 'lot_number');
        }
        if ($this->db->fieldExists('manufacturing_date', 'goods_receiving_items')) {
            $this->forge->dropColumn('goods_receiving_items', 'manufacturing_date');
        }
        if ($this->db->fieldExists('expiry_date', 'goods_receiving_items')) {
            $this->forge->dropColumn('goods_receiving_items', 'expiry_date');
        }
        if ($this->db->fieldExists('warehouse_location', 'goods_receiving_items')) {
            $this->forge->dropColumn('goods_receiving_items', 'warehouse_location');
        }
        if ($this->db->fieldExists('bin_location', 'goods_receiving_items')) {
            $this->forge->dropColumn('goods_receiving_items', 'bin_location');
        }
    }
}