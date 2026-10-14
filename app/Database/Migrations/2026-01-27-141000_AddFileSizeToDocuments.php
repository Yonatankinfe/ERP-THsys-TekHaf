<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFileSizeToDocuments extends Migration
{
    public function up()
    {
        if (! $this->db->fieldExists('file_size', 'documents')) {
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
    }

    public function down()
    {
        if ($this->db->fieldExists('file_size', 'documents')) {
            $this->forge->dropColumn('documents', 'file_size');
        }
    }
}
