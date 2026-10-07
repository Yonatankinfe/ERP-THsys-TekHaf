<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDocumentPinsTable extends Migration
{
    public function up()
    {
        // Check if the table already exists before trying to create it
        if ($this->db->tableExists('document_pins')) {
            return;
        }

        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type'       => 'INT',
                'unsigned'   => true,
                'null'       => false,
            ],
            'document_id' => [
                'type'       => 'INT',
                'unsigned'   => true,
                'null'       => false,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey(['user_id', 'document_id'], false, true);

        $this->forge->createTable('document_pins', true);
    }

    public function down()
    {
        // Check if the table exists before trying to drop it
        if ($this->db->tableExists('document_pins')) {
            $this->forge->dropTable('document_pins', true);
        }
    }
}
