<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUploadedAndUpdatedByToDocuments extends Migration
{
    public function up()
    {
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

    public function down()
    {
        $this->forge->dropColumn('documents', ['uploaded_by', 'updated_by']);
    }
}
