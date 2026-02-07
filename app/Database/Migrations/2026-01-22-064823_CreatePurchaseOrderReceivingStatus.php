<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePurchaseOrderReceivingStatus extends Migration
{
    public function up()
    {
        // Create table without foreign keys first
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true
            ],
            'purchase_order_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => false
            ],
            'purchase_order_item_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => false
            ],
            'ordered_quantity' => [
                'type' => 'DECIMAL',
                'constraint' => '15,3',
                'null' => false
            ],
            'received_quantity' => [
                'type' => 'DECIMAL',
                'constraint' => '15,3',
                'null' => false,
                'default' => 0
            ],
            'remaining_quantity' => [
                'type' => 'DECIMAL',
                'constraint' => '15,3',
                'null' => false,
                'default' => 0
            ],
            'is_fully_received' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0,
                'null' => false
            ],
            'last_received_at' => [
                'type' => 'DATETIME',
                'null' => true
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true
            ]
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('purchase_order_item_id', 'unique_po_item');
        $this->forge->addKey('purchase_order_id', false, false, 'idx_po_id');
        $this->forge->addKey('is_fully_received');
        
        $this->forge->createTable('purchase_order_receiving_status', true);
        
        // Add foreign keys separately
        $this->addForeignKeys();
    }
    
    /**
     * Add foreign keys after table creation
     */
    private function addForeignKeys()
    {
        // Check if parent tables exist
        if (!$this->db->tableExists('purchase_orders') || !$this->db->tableExists('purchase_order_items')) {
            return; // Skip if parent tables don't exist
        }
        
        // Add foreign key for purchase_order_id
        $this->db->query("
            ALTER TABLE purchase_order_receiving_status
            ADD CONSTRAINT fk_purchase_order_receiving_status_po
            FOREIGN KEY (purchase_order_id) 
            REFERENCES purchase_orders(id) 
            ON DELETE CASCADE 
            ON UPDATE CASCADE
        ");
        
        // Add foreign key for purchase_order_item_id
        $this->db->query("
            ALTER TABLE purchase_order_receiving_status
            ADD CONSTRAINT fk_purchase_order_receiving_status_po_item
            FOREIGN KEY (purchase_order_item_id) 
            REFERENCES purchase_order_items(id) 
            ON DELETE CASCADE 
            ON UPDATE CASCADE
        ");
    }

    public function down()
    {
        // Drop foreign keys first
        try {
            $this->db->query("ALTER TABLE purchase_order_receiving_status DROP FOREIGN KEY fk_purchase_order_receiving_status_po");
        } catch (\Exception $e) {}
        
        try {
            $this->db->query("ALTER TABLE purchase_order_receiving_status DROP FOREIGN KEY fk_purchase_order_receiving_status_po_item");
        } catch (\Exception $e) {}
        
        $this->forge->dropTable('purchase_order_receiving_status', true);
    }
}