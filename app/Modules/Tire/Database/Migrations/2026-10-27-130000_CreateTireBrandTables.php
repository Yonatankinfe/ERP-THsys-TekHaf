<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Creates the tire brand categories and brand master-data tables. */
final class CreateTireBrandTables extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'hash_id'       => ['type' => 'VARCHAR', 'constraint' => 20],
            'category_name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'policy_basis'  => ['type' => 'VARCHAR', 'constraint' => 16, 'default' => 'custom'],
            'truck_limit_km' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'total_life_km' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'remarks'       => ['type' => 'TEXT', 'null' => true],
            'is_active'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_by'    => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'updated_by'    => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('hash_id', 'uq_tire_brand_categories_hash_id');
        $this->forge->addUniqueKey('category_name', 'uq_tire_brand_categories_name');
        $this->forge->addKey(['policy_basis', 'is_active'], false, false, 'idx_tire_brand_categories_policy_active');
        $this->forge->createTable('tire_brand_categories', true);

        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'hash_id'        => ['type' => 'VARCHAR', 'constraint' => 20],
            'brand_name'     => ['type' => 'VARCHAR', 'constraint' => 120],
            'category_id'    => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'truck_limit_km' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'total_life_km'  => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'is_active'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'remarks'        => ['type' => 'TEXT', 'null' => true],
            'created_by'     => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'updated_by'     => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('hash_id', 'uq_tire_brands_hash_id');
        $this->forge->addUniqueKey('brand_name', 'uq_tire_brands_name');
        $this->forge->addKey(['category_id', 'is_active'], false, false, 'idx_tire_brands_category_active');
        $this->forge->addForeignKey('category_id', 'tire_brand_categories', 'id', 'RESTRICT', 'CASCADE', 'fk_tire_brands_category');
        $this->forge->createTable('tire_brands', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('tire_brands', true);
        $this->forge->dropTable('tire_brand_categories', true);
    }
}
