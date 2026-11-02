<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Creates the configurable tire position and axle position table. */
final class CreateTirePositions extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'hash_id'       => ['type' => 'VARCHAR', 'constraint' => 20],
            'asset_type'    => ['type' => 'VARCHAR', 'constraint' => 20],
            'position_code' => ['type' => 'VARCHAR', 'constraint' => 30],
            'axle_type'     => ['type' => 'VARCHAR', 'constraint' => 24],
            'side'          => ['type' => 'VARCHAR', 'constraint' => 16, 'null' => true],
            'description'   => ['type' => 'TEXT', 'null' => true],
            'is_active'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_by'    => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'updated_by'    => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('hash_id');
        $this->forge->addUniqueKey(['asset_type', 'position_code']);
        $this->forge->addKey(['asset_type', 'is_active']);
        $this->forge->addKey('axle_type');
        $this->forge->createTable('tire_positions', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('tire_positions', true);
    }
}
