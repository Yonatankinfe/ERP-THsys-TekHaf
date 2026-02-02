<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStatusToDocuments extends Migration
{
    public function up()
    {
        $fields = [
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => false,
                'default'    => 'pending',
                'after'      => 'file_size',
            ],
        ];

        $this->forge->addColumn('documents', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('documents', ['status']);
    }
}
