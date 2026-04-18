<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddChangedByAndChangedAtToEmployeePositions extends Migration
{
    public function up()
    {
        $this->forge->addColumn('employee_positions', [
            'changed_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'reason',
            ],
            'changed_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'changed_by',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('employee_positions', 'changed_at');
        $this->forge->dropColumn('employee_positions', 'changed_by');
    }
}
