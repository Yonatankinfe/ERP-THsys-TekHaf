<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddVoucherFieldsToStockTransfers extends Migration
{
    public function up()
    {
        // Add fields to stock_transfers
        $this->forge->addColumn('stock_transfers', [
            'truck_plate'  => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'delivered_by' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'sr_number'    => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'prepared_by'  => ['type' => 'INT', 'null' => true],
            'checked_by'   => ['type' => 'INT', 'null' => true],
            'issued_by'    => ['type' => 'INT', 'null' => true],
            'received_by'  => ['type' => 'INT', 'null' => true],
        ]);

        // Add fields to stock_transfer_items
        $this->forge->addColumn('stock_transfer_items', [
            'mfg_part_no'   => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'serial_number' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'unit_cost'     => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
            'total_cost'    => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
            'remark'        => ['type' => 'TEXT', 'null' => true],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('stock_transfers', ['truck_plate', 'delivered_by', 'sr_number', 'prepared_by', 'checked_by', 'issued_by', 'received_by']);
        $this->forge->dropColumn('stock_transfer_items', ['mfg_part_no', 'serial_number', 'unit_cost', 'total_cost', 'remark']);
    }
}