<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RemoveEmployeeIdFromDocuments extends Migration
{
    public function up()
    {
        $this->forge->dropColumn('documents', 'employee_id');
    }

    public function down()
    {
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
