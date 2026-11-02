<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Stores reusable tire model specifications, separate from serialized tire records. */
final class CreateTireTypes extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'                       => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'hash_id'                  => ['type' => 'VARCHAR', 'constraint' => 20],
            'brand_id'                 => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'description'              => ['type' => 'TEXT', 'null' => true],
            'tire_size'                => ['type' => 'VARCHAR', 'constraint' => 50],
            'ply_rating'               => ['type' => 'SMALLINT', 'unsigned' => true],
            'pattern'                  => ['type' => 'VARCHAR', 'constraint' => 100],
            'suitable_axle_types'      => ['type' => 'VARCHAR', 'constraint' => 80],
            'tube_type'                => ['type' => 'VARCHAR', 'constraint' => 16],
            'standard_pressure'        => ['type' => 'DECIMAL', 'constraint' => '10,2', 'unsigned' => true, 'null' => true],
            'expected_distance_km'     => ['type' => 'DECIMAL', 'constraint' => '12,2', 'unsigned' => true],
            'minimum_truck_tread_mm'   => ['type' => 'DECIMAL', 'constraint' => '6,2', 'unsigned' => true, 'null' => true],
            'minimum_trailer_tread_mm' => ['type' => 'DECIMAL', 'constraint' => '6,2', 'unsigned' => true, 'null' => true],
            'is_active'                => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_by'               => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'updated_by'               => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'created_at'               => ['type' => 'DATETIME', 'null' => true],
            'updated_at'               => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'               => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('hash_id', 'uq_tire_types_hash_id');
        $this->forge->addUniqueKey(['brand_id', 'tire_size', 'ply_rating', 'pattern'], 'uq_tire_types_specification');
        $this->forge->addKey(['brand_id', 'is_active'], false, false, 'idx_tire_types_brand_active');
        $this->forge->addForeignKey('brand_id', 'tire_brands', 'id', 'RESTRICT', 'CASCADE', 'fk_tire_types_brand');
        $this->forge->createTable('tire_types', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('tire_types', true);
    }
}
