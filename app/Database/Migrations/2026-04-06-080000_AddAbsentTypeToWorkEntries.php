<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAbsentTypeToWorkEntries extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        // Check if the table already exists before trying to modify it
        if (! $db->tableExists('work_entries')) {
            return;
        }

        // Check if the column already exists before trying to add it
        if ($db->fieldExists('absent_type', 'work_entries')) {
            return;
        }

        $db->query("ALTER TABLE `work_entries` ADD `absent_type` VARCHAR(20) NULL DEFAULT NULL AFTER `absent`");
    }

    public function down()
    {
        $db = \Config\Database::connect();

        // Check if the table already exists before trying to modify it
        if (! $db->tableExists('work_entries')) {
            return;
        }

        // Check if the column exists before trying to drop it
        if (! $db->fieldExists('absent_type', 'work_entries')) {
            return;
        }

        $db->query("ALTER TABLE `work_entries` DROP COLUMN `absent_type`");
    }
}
