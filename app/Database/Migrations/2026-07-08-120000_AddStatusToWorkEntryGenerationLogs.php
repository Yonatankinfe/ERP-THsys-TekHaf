<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStatusToWorkEntryGenerationLogs extends Migration
{
    public function up()
    {
        $this->forge->addColumn('work_entry_generation_logs', [
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['pending', 'solved'],
                'default' => 'pending',
                'after' => 'reason',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('work_entry_generation_logs', 'status');
    }
}
