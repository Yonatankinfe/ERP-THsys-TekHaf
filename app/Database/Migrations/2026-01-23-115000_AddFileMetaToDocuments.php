<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFileMetaToDocuments extends Migration
{
    public function up()
    {
            if (! $this->db->fieldExists('file_extension', 'documents')) {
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
        }

        public function down()
        {
            if ($this->db->fieldExists('file_extension', 'documents')) {
                $this->forge->dropColumn('documents', 'file_extension');
            }
            if ($this->db->fieldExists('mime_type', 'documents')) {
                $this->forge->dropColumn('documents', 'mime_type');
            }
        }
}
