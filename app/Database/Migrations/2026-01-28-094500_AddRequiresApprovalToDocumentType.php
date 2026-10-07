<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddRequiresApprovalToDocumentType extends Migration
{
    public function up()
    {
        // Check if the column already exists before trying to add it
        if (! $this->db->fieldExists('requires_approval', 'document_type')) {
            $fields = [
                'requires_approval' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'null'       => false,
                    'default'    => 0,
                    'after'      => 'description',
                ],
            ];

            $this->forge->addColumn('document_type', $fields);
        }
    }

    public function down()
    {
        // Check if the column exists before trying to drop it
        if ($this->db->fieldExists('requires_approval', 'document_type')) {
            $this->forge->dropColumn('document_type', ['requires_approval']);
        }
    }
}