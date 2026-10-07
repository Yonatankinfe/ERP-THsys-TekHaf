<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUploadedAndUpdatedByToDocuments extends Migration
{
    public function up()
    {
        // Check if the table and columns already exist before trying to add them
        if ($this->db->tableExists('documents')) {
            if (! $this->db->fieldExists('uploaded_by', 'documents') || ! $this->db->fieldExists('updated_by', 'documents')) {
                $fields = [
                    'uploaded_by' => [
                        'type'       => 'INT',
                        'constraint' => 11,
                        'unsigned'   => true,
                        'null'       => true,
                    ],
                    'updated_by' => [
                        'type'       => 'INT',
                        'constraint' => 11,
                        'unsigned'   => true,
                        'null'       => true,
                    ],
                ];

                // Only include the columns that are actually missing
                foreach ($fields as $name => $definition) {
                    if (! $this->db->fieldExists($name, 'documents')) {
                        $this->forge->addColumn('documents', [$name => $definition]);
                    }
                }
            }
        }
    }

    public function down()
    {
        // Check if the table and columns exist before trying to drop them
        if ($this->db->tableExists('documents')) {
            if ($this->db->fieldExists('updated_by', 'documents')) {
                $this->forge->dropColumn('documents', 'updated_by');
            }
            if ($this->db->fieldExists('uploaded_by', 'documents')) {
                $this->forge->dropColumn('documents', 'uploaded_by');
            }
        }
    }
}
