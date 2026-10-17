<?php

namespace App\Modules\Inventory\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddApprovalRemarksToStockTransfers extends Migration
{
    public function up()
    {
        if (! $this->db->tableExists('stock_transfers')) {
            return;
        }

        if (! $this->db->fieldExists('approval_remarks', 'stock_transfers')) {
            $this->forge->addColumn('stock_transfers', [
                'approval_remarks' => [
                    'type'    => 'TEXT',
                    'null'    => true,
                    'after'   => 'notes',
                    'comment' => 'Logs review messages, rejections, and return reasons',
                ],
            ]);
        }
    }

    public function down()
    {
        if (! $this->db->tableExists('stock_transfers')) {
            return;
        }

        if ($this->db->fieldExists('approval_remarks', 'stock_transfers')) {
            $this->forge->dropColumn('stock_transfers', 'approval_remarks');
        }
    }
}