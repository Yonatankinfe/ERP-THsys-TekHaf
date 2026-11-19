<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Minimal tire request table used by the daily check "Create Request" action.
 * tire_requests did not exist in the live schema, so the module owns this table
 * instead of falling back to maintenance_requests (which has no position/tire).
 */
final class CreateTireRequests extends Migration
{
    public function up(): void
    {
        if ($this->db->tableExists('tire_requests')) {
            return;
        }

        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'hash_id'             => ['type' => 'VARCHAR', 'constraint' => 20],
            'request_number'      => ['type' => 'VARCHAR', 'constraint' => 30],
            'request_date'        => ['type' => 'DATE'],
            'requested_by'        => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'vehicle_id'          => ['type' => 'INT', 'constraint' => 11],
            'position_id'         => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'tire_id'             => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'request_type'        => ['type' => 'VARCHAR', 'constraint' => 20],
            'priority'            => ['type' => 'VARCHAR', 'constraint' => 20],
            'current_odometer'    => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true],
            'reason'              => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'flag_status'         => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'status'              => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'REQUESTED'],
            'daily_check_id'      => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'daily_check_item_id' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('hash_id', 'uq_tire_requests_hash');
        $this->forge->addUniqueKey('request_number', 'uq_tire_requests_number');
        $this->forge->addKey(['vehicle_id', 'request_date'], false, false, 'idx_tire_requests_vehicle_date');
        $this->forge->addKey('daily_check_id', false, false, 'idx_tire_requests_check');
        $this->forge->addKey('tire_id', false, false, 'idx_tire_requests_tire');
        $this->forge->addKey('status', false, false, 'idx_tire_requests_status');
        $this->forge->addKey('deleted_at', false, false, 'idx_tire_requests_deleted');
        // addForeignKey(): (field, table, refField, $onUpdate, $onDelete)
        $this->forge->addForeignKey('vehicle_id', 'vehicles', 'id', 'RESTRICT', 'RESTRICT', 'fk_tire_requests_vehicle');
        $this->forge->addForeignKey('position_id', 'tire_positions', 'id', 'RESTRICT', 'SET NULL', 'fk_tire_requests_position');
        $this->forge->addForeignKey('tire_id', 'tires', 'id', 'RESTRICT', 'SET NULL', 'fk_tire_requests_tire');
        $this->forge->addForeignKey('daily_check_id', 'tire_daily_checks', 'id', 'RESTRICT', 'SET NULL', 'fk_tire_requests_check');
        $this->forge->createTable('tire_requests', true, ['ENGINE' => 'InnoDB', 'CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_general_ci']);
    }

    public function down(): void
    {
        $this->forge->dropTable('tire_requests', true);
    }
}
