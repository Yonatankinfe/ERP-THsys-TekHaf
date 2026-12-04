<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFinancialDocumentNumberTracker extends Migration
{
    public function up()
    {
        // Guard: don't recreate if the table already exists (safe on main DB)
        if ($this->db->tableExists('financial_document_number_tracker')) {
            return;
        }

        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'type' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'year' => [
                'type'       => 'INT',
                'constraint' => 4,
            ],
            'last_number' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['type', 'year']);
        $this->forge->createTable('financial_document_number_tracker');
    }

    public function down()
    {
        $this->forge->dropTable('financial_document_number_tracker', true);
    }
}