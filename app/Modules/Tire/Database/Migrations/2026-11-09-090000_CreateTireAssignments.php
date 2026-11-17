<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Adds tire assignment history and non-destructive snapshot fields. */
final class CreateTireAssignments extends Migration
{
    public function up(): void
    {
        if ($this->db->tableExists('tires')) {
            $fields = [];
            foreach ([
                'tire_specification_id' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
                'latest_measurement_date' => ['type' => 'DATE', 'null' => true],
                'current_assignment_id' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
                'current_vehicle_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'current_position_id' => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
                'current_installed_date' => ['type' => 'DATE', 'null' => true],
                'current_installed_odometer' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'unsigned' => true, 'null' => true],
            ] as $field => $definition) {
                if (! $this->db->fieldExists($field, 'tires')) {
                    $fields[$field] = $definition;
                }
            }

            if ($fields !== []) {
                $this->forge->addColumn('tires', $fields);
            }

            if ($this->db->fieldExists('tire_type_id', 'tires') && $this->db->fieldExists('tire_specification_id', 'tires')) {
                $this->db->query('UPDATE tires SET tire_specification_id = tire_type_id WHERE tire_specification_id IS NULL');
            }
        }

        if ($this->db->tableExists('vehicles') && ! $this->db->fieldExists('current_odometer', 'vehicles')) {
            $this->forge->addColumn('vehicles', [
                'current_odometer' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'unsigned' => true, 'null' => true],
            ]);
        }

        if (! $this->db->tableExists('tire_assignments')) {
            $this->forge->addField([
                'id'                      => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
                'hash_id'                 => ['type' => 'VARCHAR', 'constraint' => 40],
                'assignment_number'       => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
                'tire_id'                 => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
                'vehicle_id'              => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'position_id'             => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
                'asset_type'              => ['type' => 'VARCHAR', 'constraint' => 20],
                'status'                  => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'ACTIVE'],
                'assignment_reason'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'installed_date'          => ['type' => 'DATE'],
                'installed_odometer'      => ['type' => 'DECIMAL', 'constraint' => '12,2', 'unsigned' => true, 'null' => true],
                'removed_date'            => ['type' => 'DATE', 'null' => true],
                'removed_odometer'        => ['type' => 'DECIMAL', 'constraint' => '12,2', 'unsigned' => true, 'null' => true],
                'removal_reason'          => ['type' => 'TEXT', 'null' => true],
                'condition_after_removal' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
                'pressure_at_install'     => ['type' => 'DECIMAL', 'constraint' => '6,2', 'unsigned' => true, 'null' => true],
                'tread_at_install'        => ['type' => 'DECIMAL', 'constraint' => '6,2', 'unsigned' => true, 'null' => true],
                'pressure_at_removal'     => ['type' => 'DECIMAL', 'constraint' => '6,2', 'unsigned' => true, 'null' => true],
                'tread_at_removal'        => ['type' => 'DECIMAL', 'constraint' => '6,2', 'unsigned' => true, 'null' => true],
                'segment_km'              => ['type' => 'DECIMAL', 'constraint' => '12,2', 'unsigned' => true, 'null' => true],
                'work_order_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'maintenance_request_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'assigned_by'             => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
                'removed_by'              => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
                'remarks'                 => ['type' => 'TEXT', 'null' => true],
                'created_at'              => ['type' => 'DATETIME', 'null' => true],
                'updated_at'              => ['type' => 'DATETIME', 'null' => true],
                'deleted_at'              => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('hash_id', 'uq_tire_assignments_hash');
            $this->forge->addUniqueKey('assignment_number', 'uq_tire_assignments_number');
            $this->forge->addKey(['tire_id', 'status', 'deleted_at'], false, false, 'idx_tire_assignments_tire_status');
            $this->forge->addKey(['vehicle_id', 'position_id', 'status', 'deleted_at'], false, false, 'idx_tire_assignments_position_status');
            $this->forge->addKey(['installed_date', 'status'], false, false, 'idx_tire_assignments_installed_date');
            $this->forge->createTable('tire_assignments');
        }

        if (! $this->db->tableExists('tire_activity_logs')) {
            $this->forge->addField([
                'id'           => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
                'tire_id'      => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
                'assignment_id'=> ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
                'action_type'  => ['type' => 'VARCHAR', 'constraint' => 40],
                'field_changed'=> ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
                'old_value'    => ['type' => 'TEXT', 'null' => true],
                'new_value'    => ['type' => 'TEXT', 'null' => true],
                'comment'      => ['type' => 'TEXT', 'null' => true],
                'created_by'   => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
                'changed_by'   => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
                'created_at'   => ['type' => 'DATETIME'],
                'changed_at'   => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['tire_id', 'created_at'], false, false, 'idx_tire_activity_tire_created');
            $this->forge->addKey('assignment_id', false, false, 'idx_tire_activity_assignment');
            $this->forge->createTable('tire_activity_logs');
        } else {
            $fields = [];
            if (! $this->db->fieldExists('assignment_id', 'tire_activity_logs')) {
                $fields['assignment_id'] = ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true];
            }
            if (! $this->db->fieldExists('created_by', 'tire_activity_logs')) {
                $fields['created_by'] = ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true];
            }
            if (! $this->db->fieldExists('created_at', 'tire_activity_logs')) {
                $fields['created_at'] = ['type' => 'DATETIME', 'null' => true];
            }
            if (! $this->db->fieldExists('changed_by', 'tire_activity_logs')) {
                $fields['changed_by'] = ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true];
            }
            if (! $this->db->fieldExists('changed_at', 'tire_activity_logs')) {
                $fields['changed_at'] = ['type' => 'DATETIME', 'null' => true];
            }
            if ($fields !== []) {
                $this->forge->addColumn('tire_activity_logs', $fields);
            }
            if ($this->db->fieldExists('changed_by', 'tire_activity_logs')) {
                $this->db->query('UPDATE tire_activity_logs SET created_by = changed_by WHERE created_by IS NULL');
            }
        }
    }

    public function down(): void
    {
        // Assignment history and snapshot fields are retained to avoid deleting operational records.
    }
}
