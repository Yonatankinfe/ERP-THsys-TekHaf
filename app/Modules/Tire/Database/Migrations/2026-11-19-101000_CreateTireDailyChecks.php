<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Driver Daily Check header + position lines.
 *
 * Signed / unsigned columns deliberately mirror their parent tables:
 *   vehicles.id, employees.id                 -> INT SIGNED
 *   users.id, tire_positions.id, tires.id,
 *   tire_assignments.id                       -> INT UNSIGNED
 */
final class CreateTireDailyChecks extends Migration
{
    public function up(): void
    {
        if ($this->db->tableExists('tire_daily_checks')) {
            return;
        }

        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'hash_id'             => ['type' => 'VARCHAR', 'constraint' => 20],
            'check_number'        => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'check_date'          => ['type' => 'DATE'],
            'vehicle_id'          => ['type' => 'INT', 'constraint' => 11],
            'trailer_id'          => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'driver_employee_id'  => ['type' => 'INT', 'constraint' => 11, 'null' => true],
            'driver_user_id'      => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'odometer'            => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true],
            'location'            => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'checked_at'          => ['type' => 'DATETIME', 'null' => true],
            'overall_status'      => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'OK'],
            'positions_checked'   => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'default' => 0],
            'flagged_count'       => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'default' => 0],
            'safety_fail_count'   => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'default' => 0],
            'request_created'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'status'              => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'DRAFT'],
            'submitted_at'        => ['type' => 'DATETIME', 'null' => true],
            'override_duplicate'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'override_reason'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'remarks'             => ['type' => 'TEXT', 'null' => true],
            'created_by'          => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'updated_by'          => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('hash_id', 'uq_tire_daily_checks_hash');
        $this->forge->addUniqueKey('check_number', 'uq_tire_daily_checks_number');
        $this->forge->addKey(['vehicle_id', 'check_date'], false, false, 'idx_tdc_vehicle_date');
        $this->forge->addKey('driver_employee_id', false, false, 'idx_tdc_driver');
        $this->forge->addKey(['overall_status', 'status'], false, false, 'idx_tdc_status');
        $this->forge->addKey('check_date', false, false, 'idx_tdc_check_date');
        $this->forge->addKey('deleted_at', false, false, 'idx_tdc_deleted');
        $this->forge->addForeignKey('vehicle_id', 'vehicles', 'id', 'RESTRICT', 'RESTRICT', 'fk_tdc_vehicle');
        // addForeignKey(): (field, table, refField, $onUpdate, $onDelete)
        $this->forge->addForeignKey('trailer_id', 'vehicles', 'id', 'RESTRICT', 'SET NULL', 'fk_tdc_trailer');
        $this->forge->addForeignKey('driver_employee_id', 'employees', 'id', 'CASCADE', 'SET NULL', 'fk_tdc_driver_employee');
        $this->forge->addForeignKey('driver_user_id', 'users', 'id', 'CASCADE', 'SET NULL', 'fk_tdc_driver_user');
        $this->forge->createTable('tire_daily_checks', true, ['ENGINE' => 'InnoDB', 'CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_general_ci']);

        if ($this->db->tableExists('tire_daily_check_items')) {
            return;
        }

        $this->forge->addField([
            'id'                       => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'daily_check_id'           => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'asset_type'               => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'truck'],
            'position_id'              => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'tire_id'                  => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'assignment_id'            => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'serial_no'                => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'pressure_bar'             => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'tread_depth_mm'           => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'crack_flag'               => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'wire_exposed_flag'        => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'puncture_flag'            => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'bulge_flag'               => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'uneven_wear_flag'         => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'is_missing'               => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'flag_status'              => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'OK'],
            'flag_reason'              => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'policy_pressure_used'     => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'policy_low_pressure_used' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'policy_min_tread_used'    => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true],
            'request_needed'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'tire_request_id'          => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'remarks'                  => ['type' => 'TEXT', 'null' => true],
            'created_at'               => ['type' => 'DATETIME', 'null' => true],
            'updated_at'               => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['daily_check_id', 'position_id'], 'uq_tdc_item_position');
        $this->forge->addKey('tire_id', false, false, 'idx_tdc_item_tire');
        $this->forge->addKey('flag_status', false, false, 'idx_tdc_item_flag');
        $this->forge->addKey('daily_check_id', false, false, 'idx_tdc_item_check');
        // addForeignKey(): (field, table, refField, $onUpdate, $onDelete)
        $this->forge->addForeignKey('daily_check_id', 'tire_daily_checks', 'id', 'RESTRICT', 'CASCADE', 'fk_tdc_item_check');
        $this->forge->addForeignKey('position_id', 'tire_positions', 'id', 'RESTRICT', 'RESTRICT', 'fk_tdc_item_position');
        $this->forge->addForeignKey('tire_id', 'tires', 'id', 'RESTRICT', 'SET NULL', 'fk_tdc_item_tire');
        $this->forge->addForeignKey('assignment_id', 'tire_assignments', 'id', 'RESTRICT', 'SET NULL', 'fk_tdc_item_assignment');
        $this->forge->createTable('tire_daily_check_items', true, ['ENGINE' => 'InnoDB', 'CHARSET' => 'utf8mb4', 'COLLATE' => 'utf8mb4_general_ci']);
    }

    public function down(): void
    {
        $this->forge->dropTable('tire_daily_check_items', true);
        $this->forge->dropTable('tire_daily_checks', true);
    }
}
