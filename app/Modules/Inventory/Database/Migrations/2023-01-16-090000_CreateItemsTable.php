<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Migration: CreateItemsTable
 *
 * Implements the schema for the `items` table following TEKHAF Engineering
 * Standards v3.0, with tableExists / fieldExists guards for safe re-runs.
 */
class CreateItemsTable extends Migration
{
    public function up(): void
    {
        if ($this->db->tableExists('items')) {
            return;
        }

        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'hash_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'account_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'category_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'category_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'brand_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'vendor_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'alternate_vendor_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'country_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'code' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'title' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'description' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'opening_balance' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'current_quantity' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'quantity' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'weighted_average_cost' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => '0.00',
                'null'       => false,
            ],
            'selling_price' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'default'    => '0.00',
                'null'       => false,
            ],
            'price' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'null'       => true,
            ],
            'image' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'item_condition' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'is_in_active' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'default_tax_rate_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'expiry_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'minimum_stock' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'reorder_quantity' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'part_number' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'type' => [
                'type'       => 'ENUM',
                'constraint' => ['stock_item', 'non_stock_item', 'description_only'],
                'default'    => 'stock_item',
                'null'       => false,
            ],
            'location' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'stocking_unit_measurement' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'substitution' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'notes' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'slug' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'manufacturer_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'manufacturer_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'model_year' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'model_number' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'updated_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'usage_count' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'last_used_date' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => false,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => false,
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        // Primary key
        $this->forge->addKey('id', true);

        // Standard lookup indexes (matching the dump)
        $this->forge->addKey('code', false, false, 'idx_items_code');
        $this->forge->addKey('category_id', false, false, 'idx_items_category_id');
        $this->forge->addKey('category_type', false, false, 'idx_items_category_type');
        $this->forge->addKey('title', false, false, 'idx_items_title');
        $this->forge->addKey('is_in_active', false, false, 'idx_items_is_in_active');

        // Soft-delete index (project standard)
        $this->forge->addKey('deleted_at', false, false, 'idx_items_deleted_at');

        $this->forge->createTable('items', true);

        // FULLTEXT index (matching the dump's `ft_search`)
        try {
            $this->db->query(
                'ALTER TABLE `items` ADD FULLTEXT KEY `ft_search` (`title`, `code`, `description`, `category_type`)'
            );
        } catch (\Throwable $e) {
            // Index already exists or engine does not support FULLTEXT; ignore.
        }
    }

    public function down(): void
    {
        if (! $this->db->tableExists('items')) {
            return;
        }

        // Drop FULLTEXT index first (safe-guarded; InnoDB drops it with the table anyway).
        try {
            $this->db->query('ALTER TABLE `items` DROP INDEX `ft_search`');
        } catch (\Throwable $e) {
            // Ignore if the index does not exist.
        }

        $this->forge->dropTable('items', true);
    }
}