<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RemoveEmployeeIdFromDocuments extends Migration
{
    public function up()
    {
        if ($this->db->fieldExists('employee_id', 'documents')) {
            $this->forge->dropColumn('documents', 'employee_id');
        }
    }

    public function down()
    {
        if (! $this->db->fieldExists('employee_id', 'documents')) {
            $fields = [
                'employee_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'null'       => true,
                ],
            ];

            $this->forge->addColumn('documents', $fields);
        }
    }
}
