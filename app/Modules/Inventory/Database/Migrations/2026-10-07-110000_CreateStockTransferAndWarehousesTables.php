<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Migration: CreateStockTransferAndWarehousesTables
 *
 * Implements schemas for Warehouses, Warehouse Bins, Stock Transfers,
 * and Stock Transfer Items following TEKHAF Engineering Standards v3.0.
 */
class CreateStockTransferAndWarehousesTables extends Migration
{
    public function up(): void
    {
        // -------------------------------------------------------------
        // 1. Table: warehouses
        // -------------------------------------------------------------
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'code' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => false,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 190,
                'null'       => false,
            ],
            'location_address' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'is_active' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
                'null'       => false,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code', 'uq_warehouses_code');
        $this->forge->addKey('is_active', false, false, 'idx_warehouses_is_active');
        $this->forge->addKey('deleted_at', false, false, 'idx_warehouses_deleted_at');
        $this->forge->createTable('warehouses', true);

        // -------------------------------------------------------------
        // 2. Table: warehouse_bins
        // -------------------------------------------------------------
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'warehouse_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'code' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => false,
            ],
            'description' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'is_active' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
                'null'       => false,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('warehouse_id', false, false, 'idx_warehouse_bins_warehouse_id');
        $this->forge->addKey('is_active', false, false, 'idx_warehouse_bins_is_active');
        $this->forge->addKey('deleted_at', false, false, 'idx_warehouse_bins_deleted_at');
        $this->forge->addUniqueKey(['warehouse_id', 'code'], 'uq_warehouse_bins_code');
        $this->forge->addForeignKey('warehouse_id', 'warehouses', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('warehouse_bins', true);

        // -------------------------------------------------------------
        // 3. Table: stock_transfers
        // -------------------------------------------------------------
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'transfer_number' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => false,
            ],
            'source_warehouse_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'target_warehouse_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'default'    => 'draft',
                'null'       => false,
            ],
            'requested_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'approved_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'transfer_date' => [
                'type' => 'DATETIME',
                'null' => false,
            ],
            'notes' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('transfer_number', 'uq_stock_transfers_number');
        $this->forge->addKey('source_warehouse_id', false, false, 'idx_stock_transfers_source');
        $this->forge->addKey('target_warehouse_id', false, false, 'idx_stock_transfers_target');
        $this->forge->addKey('status', false, false, 'idx_stock_transfers_status');
        $this->forge->addKey('requested_by', false, false, 'idx_stock_transfers_requested_by');
        $this->forge->addKey('approved_by', false, false, 'idx_stock_transfers_approved_by');
        $this->forge->addKey('transfer_date', false, false, 'idx_stock_transfers_date');
        $this->forge->addKey('deleted_at', false, false, 'idx_stock_transfers_deleted');

        $this->forge->addForeignKey('source_warehouse_id', 'warehouses', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('target_warehouse_id', 'warehouses', 'id', 'RESTRICT', 'CASCADE');
        if ($this->db->tableExists('users')) {
            $this->forge->addForeignKey('requested_by', 'users', 'id', 'RESTRICT', 'CASCADE');
            $this->forge->addForeignKey('approved_by', 'users', 'id', 'SET NULL', 'CASCADE');
        }
        $this->forge->createTable('stock_transfers', true);

        // -------------------------------------------------------------
        // 4. Table: stock_transfer_items
        // -------------------------------------------------------------
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'stock_transfer_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'item_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'requested_qty' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'default'    => 0.00,
                'null'       => false,
            ],
            'dispatched_qty' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'default'    => 0.00,
                'null'       => false,
            ],
            'received_qty' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'default'    => 0.00,
                'null'       => false,
            ],
            'bin_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('stock_transfer_id', false, false, 'idx_transfer_items_transfer');
        $this->forge->addKey('item_id', false, false, 'idx_transfer_items_item');
        $this->forge->addKey('bin_id', false, false, 'idx_transfer_items_bin');

        $this->forge->addForeignKey('stock_transfer_id', 'stock_transfers', 'id', 'CASCADE', 'CASCADE');
        if ($this->db->tableExists('items')) {
            $this->forge->addForeignKey('item_id', 'items', 'id', 'RESTRICT', 'CASCADE');
        }
        $this->forge->addForeignKey('bin_id', 'warehouse_bins', 'id', 'SET NULL', 'CASCADE');

        $this->forge->createTable('stock_transfer_items', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('stock_transfer_items', true);
        $this->forge->dropTable('stock_transfers', true);
        $this->forge->dropTable('warehouse_bins', true);
        $this->forge->dropTable('warehouses', true);
    }
}
