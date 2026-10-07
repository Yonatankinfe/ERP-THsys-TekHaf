<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddReceivingDetailsToGoodsReceiving extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('delivery_note_number', 'goods_receiving')) {
            $this->forge->addColumn('goods_receiving', [
                'delivery_note_number' => [
                    'type' => 'VARCHAR',
                    'constraint' => 100,
                    'null' => true,
                    'after' => 'memos'
                ],
                'carrier_name' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                    'after' => 'delivery_note_number'
                ],
                'vehicle_number' => [
                    'type' => 'VARCHAR',
                    'constraint' => 50,
                    'null' => true,
                    'after' => 'carrier_name'
                ],
                'received_at' => [
                    'type' => 'DATETIME',
                    'null' => false,
                    // Remove CURRENT_TIMESTAMP default
                    'after' => 'vehicle_number'
                ],
                'inspected_by' => [
                    'type' => 'INT',
                    'constraint' => 10,
                    'unsigned' => true,
                    'null' => true,
                    'after' => 'received_at'
                ],
                'inspected_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                    'after' => 'inspected_by'
                ],
                'posted_by' => [
                    'type' => 'INT',
                    'constraint' => 10,
                    'unsigned' => true,
                    'null' => true,
                    'after' => 'inspected_at'
                ],
                'posted_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                    'after' => 'posted_by'
                ],
                'notes' => [
                    'type' => 'TEXT',
                    'null' => true,
                    'after' => 'posted_at'
                ],
                'inspection_notes' => [
                    'type' => 'TEXT',
                    'null' => true,
                    'after' => 'notes'
                ],
                'rejection_reason' => [
                    'type' => 'TEXT',
                    'null' => true,
                    'after' => 'inspection_notes'
                ],
                'updated_by' => [
                    'type' => 'INT',
                    'constraint' => 10,
                    'unsigned' => true,
                    'null' => true,
                    'after' => 'rejection_reason'
                ]
            ]);
            
            // Set default value for existing records
            $this->db->query("UPDATE goods_receiving SET received_at = NOW() WHERE received_at IS NULL");
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('delivery_note_number', 'goods_receiving')) {
            $this->forge->dropColumn('goods_receiving', 'delivery_note_number');
        }
        if ($this->db->fieldExists('carrier_name', 'goods_receiving')) {
            $this->forge->dropColumn('goods_receiving', 'carrier_name');
        }
        if ($this->db->fieldExists('vehicle_number', 'goods_receiving')) {
            $this->forge->dropColumn('goods_receiving', 'vehicle_number');
        }
        if ($this->db->fieldExists('received_at', 'goods_receiving')) {
            $this->forge->dropColumn('goods_receiving', 'received_at');
        }
        if ($this->db->fieldExists('inspected_by', 'goods_receiving')) {
            $this->forge->dropColumn('goods_receiving', 'inspected_by');
        }
        if ($this->db->fieldExists('inspected_at', 'goods_receiving')) {
            $this->forge->dropColumn('goods_receiving', 'inspected_at');
        }
        if ($this->db->fieldExists('posted_by', 'goods_receiving')) {
            $this->forge->dropColumn('goods_receiving', 'posted_by');
        }
        if ($this->db->fieldExists('posted_at', 'goods_receiving')) {
            $this->forge->dropColumn('goods_receiving', 'posted_at');
        }
        if ($this->db->fieldExists('notes', 'goods_receiving')) {
            $this->forge->dropColumn('goods_receiving', 'notes');
        }
        if ($this->db->fieldExists('inspection_notes', 'goods_receiving')) {
            $this->forge->dropColumn('goods_receiving', 'inspection_notes');
        }
        if ($this->db->fieldExists('rejection_reason', 'goods_receiving')) {
            $this->forge->dropColumn('goods_receiving', 'rejection_reason');
        }
        if ($this->db->fieldExists('updated_by', 'goods_receiving')) {
            $this->forge->dropColumn('goods_receiving', 'updated_by');
        }
    }
}