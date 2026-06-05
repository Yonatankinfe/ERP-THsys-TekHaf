<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFileMetaToDocuments extends Migration
{
    public function up()
    {
        $fields = [
            'file_extension' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
                'after'      => 'path',
            ],
            'mime_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'file_extension',
            ],
        ];

        $this->forge->addColumn('documents', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('documents', ['file_extension', 'mime_type']);
    }
}
