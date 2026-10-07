<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddChangedByAndChangedAtToEmployeePositions extends Migration
{
    public function up()
    {
        // Check if the column already exists before trying to add it
        if (! $this->db->fieldExists('changed_by', 'employee_positions')) {
            $this->forge->addColumn('employee_positions', [
                'changed_by' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'reason',
                ],
                'changed_at' => [
                    'type'    => 'DATETIME',
                    'null'    => true,
                    'after'   => 'changed_by',
                ],
            ]);
        }
    }

    public function down()
    {
        // Check if columns exist before trying to drop them
        if ($this->db->fieldExists('changed_at', 'employee_positions')) {
            $this->forge->dropColumn('employee_positions', 'changed_at');
        }

        if ($this->db->fieldExists('changed_by', 'employee_positions')) {
            $this->forge->dropColumn('employee_positions', 'changed_by');
        }
    }
}