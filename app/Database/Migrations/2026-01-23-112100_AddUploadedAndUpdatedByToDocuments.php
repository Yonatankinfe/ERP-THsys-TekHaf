<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUploadedAndUpdatedByToDocuments extends Migration
{
    public function up()
    {
            if (! $this->db->fieldExists('uploaded_by', 'documents')) {
                $fields = [
                    'uploaded_by' => [
                        'type'     => 'INT',
                        'unsigned' => true,
                        'null'     => true,
                        'after'    => 'employee_id',
                    ],
                    'updated_by' => [
                        'type'     => 'INT',
                        'unsigned' => true,
                        'null'     => true,
                        'after'    => 'uploaded_by',
                    ],
                ];

                $this->forge->addColumn('documents', $fields);
            }
        }

        public function down()
        {
            if ($this->db->fieldExists('uploaded_by', 'documents')) {
                $this->forge->dropColumn('documents', 'uploaded_by');
            }
            if ($this->db->fieldExists('updated_by', 'documents')) {
                $this->forge->dropColumn('documents', 'updated_by');
            }
        }
}
