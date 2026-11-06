<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Stores an append-only, field-level activity trail for serialized tires. */
final class CreateTireActivityLogs extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'tire_id'       => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'action_type'   => ['type' => 'VARCHAR', 'constraint' => 60],
            'field_changed' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'old_value'     => ['type' => 'TEXT', 'null' => true],
            'new_value'     => ['type' => 'TEXT', 'null' => true],
            'comment'       => ['type' => 'TEXT', 'null' => true],
            'changed_by'    => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'changed_at'    => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['tire_id', 'changed_at'], false, false, 'idx_tire_activity_tire_date');
        $this->forge->addKey('changed_by', false, false, 'idx_tire_activity_user');
        $this->forge->addForeignKey('tire_id', 'tires', 'id', 'RESTRICT', 'CASCADE', 'fk_tire_activity_tire');
        $this->forge->createTable('tire_activity_logs', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('tire_activity_logs', true);
    }
}
