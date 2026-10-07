<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MakeEmployeePositionsLevelIdNullable extends Migration
{
    public function up()
    {
        // Check if the table and column exist before trying to modify them
        if ($this->db->tableExists('employee_positions')) {
            if ($this->db->fieldExists('level_id', 'employee_positions')) {
                $this->forge->modifyColumn('employee_positions', [
                    'level_id' => [
                        'type'       => 'INT',
                        'constraint' => 11,
                        'unsigned'   => true,
                        'null'       => true,
                    ],
                ]);
            }
        }
    }

    public function down()
    {
        // Check if the table and column exist before trying to modify them
        if ($this->db->tableExists('employee_positions')) {
            if ($this->db->fieldExists('level_id', 'employee_positions')) {
                $this->forge->modifyColumn('employee_positions', [
                    'level_id' => [
                        'type'       => 'INT',
                        'constraint' => 11,
                        'unsigned'   => true,
                        'null'       => false,
                    ],
                ]);
            }
        }
    }
}
