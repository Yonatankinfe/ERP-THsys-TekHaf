<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddRequiresApprovalToDocumentType extends Migration
{
    public function up()
    {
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

    public function down()
    {
        $this->forge->dropColumn('document_type', ['requires_approval']);
    }
}
