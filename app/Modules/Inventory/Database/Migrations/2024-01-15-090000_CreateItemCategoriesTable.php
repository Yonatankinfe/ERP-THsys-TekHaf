<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Migration: CreateItemCategoriesTable
 *
 * Backdated to 2023-01-15 to reflect that this table originally existed
 * in production (created manually via phpMyAdmin) before formal migrations
 * were introduced. This lets `items.category_id` reference it correctly.
 */
class CreateItemCategoriesTable extends Migration
{
    public function up(): void
    {
        if ($this->db->tableExists('item_categories')) {
            return;
        }

        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => false,
            ],
            'description' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'parent_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'category_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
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
        $this->forge->addKey('parent_id', false, false, 'idx_item_categories_parent_id');
        $this->forge->addKey('category_type', false, false, 'idx_item_categories_category_type');
        $this->forge->addKey('is_active', false, false, 'idx_item_categories_is_active');
        $this->forge->addKey('deleted_at', false, false, 'idx_item_categories_deleted_at');
        $this->forge->addUniqueKey('name', 'uq_item_categories_name');

        // Self-referencing FK for hierarchy; ON DELETE SET NULL so removing
        // a parent does not cascade-delete children.
        $this->forge->addForeignKey('parent_id', 'item_categories', 'id', 'SET NULL', 'CASCADE');

        $this->forge->createTable('item_categories', true);
    }

    public function down(): void
    {
        if (! $this->db->tableExists('item_categories')) {
            return;
        }

        $this->forge->dropTable('item_categories', true);
    }
}
