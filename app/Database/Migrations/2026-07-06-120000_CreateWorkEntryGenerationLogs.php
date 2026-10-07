<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateWorkEntryGenerationLogs extends Migration
{
    public function up()
    {
        // Check if the table already exists before trying to create it
        if ($this->db->tableExists('work_entry_generation_logs')) {
            return;
        }

        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'work_entry_batch_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'employee_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => false,
            ],
            'reason' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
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
        $this->forge->addKey('work_entry_batch_id');
        $this->forge->addKey('employee_id');
        $this->forge->createTable('work_entry_generation_logs');
    }

    public function down()
    {
        // Check if the table exists before trying to drop it
        if ($this->db->tableExists('work_entry_generation_logs')) {
            $this->forge->dropTable('work_entry_generation_logs');
        }
    }
}
