<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFileSizeToDocuments extends Migration
{
    public function up()
    {
        $fields = [
            'file_size' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
                'null'     => true,
                'after'    => 'mime_type',
            ],
        ];

        $this->forge->addColumn('documents', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('documents', ['file_size']);
    }
}
