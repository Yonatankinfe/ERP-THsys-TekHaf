<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddReceivingDetailsToGoodsReceiving extends Migration
{
    public function up()
    {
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

    public function down()
    {
        $this->forge->dropColumn('goods_receiving', [
            'delivery_note_number',
            'carrier_name',
            'vehicle_number',
            'received_at',
            'inspected_by',
            'inspected_at',
            'posted_by',
            'posted_at',
            'notes',
            'inspection_notes',
            'rejection_reason',
            'updated_by'
        ]);
    }
}