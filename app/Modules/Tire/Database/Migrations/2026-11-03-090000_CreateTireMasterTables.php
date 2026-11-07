<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Creates serialized tire records and append-only status history. */
final class CreateTireMasterTables extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id'                    => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'hash_id'               => ['type' => 'VARCHAR', 'constraint' => 20],
            'serial_no'             => ['type' => 'VARCHAR', 'constraint' => 100],
            'barcode'               => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'qr_code'               => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'item_id'               => ['type' => 'INT', 'constraint' => 11],
            'tire_type_id'          => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'tire_brand_id'         => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'condition_status'      => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'NEW'],
            'lifecycle_status'      => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'DRAFT'],
            'supplier_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'warehouse_location_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'source_type'           => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'source_reference'      => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'goods_receiving_item_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'manufacture_date'      => ['type' => 'DATE', 'null' => true],
            'purchase_date'         => ['type' => 'DATE', 'null' => true],
            'received_date'         => ['type' => 'DATE', 'null' => true],
            'purchase_cost'         => ['type' => 'DECIMAL', 'constraint' => '14,2', 'unsigned' => true, 'null' => true],
            'initial_tread_depth'   => ['type' => 'DECIMAL', 'constraint' => '6,2', 'unsigned' => true, 'null' => true],
            'latest_tread_depth'    => ['type' => 'DECIMAL', 'constraint' => '6,2', 'unsigned' => true, 'null' => true],
            'latest_pressure_bar'   => ['type' => 'DECIMAL', 'constraint' => '8,2', 'unsigned' => true, 'null' => true],
            'total_life_km'         => ['type' => 'DECIMAL', 'constraint' => '12,2', 'unsigned' => true, 'default' => 0],
            'long_storage_flag'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'storage_days'          => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true],
            'remarks'               => ['type' => 'TEXT', 'null' => true],
            'is_active'             => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_by'            => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'updated_by'            => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'created_at'            => ['type' => 'DATETIME', 'null' => true],
            'updated_at'            => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'            => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('hash_id', 'uq_tires_hash_id');
        $this->forge->addUniqueKey('serial_no', 'uq_tires_serial_no');
        $this->forge->addUniqueKey('barcode', 'uq_tires_barcode');
        $this->forge->addKey('item_id', false, false, 'idx_tires_item');
        $this->forge->addKey('tire_type_id', false, false, 'idx_tires_type');
        $this->forge->addKey('tire_brand_id', false, false, 'idx_tires_brand');
        $this->forge->addKey('lifecycle_status', false, false, 'idx_tires_lifecycle_status');
        $this->forge->addKey('condition_status', false, false, 'idx_tires_condition_status');
        $this->forge->addKey('supplier_id', false, false, 'idx_tires_supplier');
        $this->forge->addKey('warehouse_location_id', false, false, 'idx_tires_warehouse_location');
        $this->forge->addKey('long_storage_flag', false, false, 'idx_tires_long_storage');
        $this->forge->addKey('received_date', false, false, 'idx_tires_received_date');
        $this->forge->addKey('deleted_at', false, false, 'idx_tires_deleted_at');
        $this->forge->addForeignKey('tire_type_id', 'tire_specifications', 'id', 'RESTRICT', 'CASCADE', 'fk_tires_specification');
        $this->forge->addForeignKey('tire_brand_id', 'tire_brands', 'id', 'RESTRICT', 'CASCADE', 'fk_tires_brand');
        if ($this->db->tableExists('items')) {
            $this->forge->addForeignKey('item_id', 'items', 'id', 'RESTRICT', 'CASCADE', 'fk_tires_item');
        }
        $this->forge->createTable('tires', true);

        $this->forge->addField([
            'id'             => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'auto_increment' => true],
            'tire_id'        => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true],
            'old_status'     => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'new_status'     => ['type' => 'VARCHAR', 'constraint' => 20],
            'reason'         => ['type' => 'TEXT', 'null' => true],
            'reference_type' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'reference_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'changed_by'     => ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true],
            'changed_at'     => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['tire_id', 'changed_at'], false, false, 'idx_tire_status_history_tire_date');
        $this->forge->addKey('changed_by', false, false, 'idx_tire_status_history_user');
        $this->forge->addForeignKey('tire_id', 'tires', 'id', 'RESTRICT', 'CASCADE', 'fk_tire_status_history_tire');
        $this->forge->createTable('tire_status_history', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('tire_status_history', true);
        $this->forge->dropTable('tires', true);
    }
}
