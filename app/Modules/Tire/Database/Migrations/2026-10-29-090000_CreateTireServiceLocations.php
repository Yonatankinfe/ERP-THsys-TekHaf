<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Creates the tire-only branch and approved service location master. */
final class CreateTireServiceLocations extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'                     => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'hash_id'                => ['type' => 'VARCHAR', 'constraint' => 20],
            'branch_name'            => ['type' => 'VARCHAR', 'constraint' => 120],
            'location'               => ['type' => 'VARCHAR', 'constraint' => 255],
            'is_tire_service_point'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_active'              => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'remarks'                => ['type' => 'TEXT', 'null' => true],
            'created_by'             => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'updated_by'             => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'created_at'             => ['type' => 'DATETIME', 'null' => true],
            'updated_at'             => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'             => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('hash_id', 'uq_tire_service_locations_hash_id');
        $this->forge->addUniqueKey('branch_name', 'uq_tire_service_locations_branch_name');
        $this->forge->addKey(['is_active', 'is_tire_service_point'], false, false, 'idx_tire_service_locations_selectable');
        $this->forge->createTable('tire_service_locations', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('tire_service_locations', true);
    }
}
