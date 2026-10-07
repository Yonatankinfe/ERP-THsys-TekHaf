<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEmploymentStatusToWorkEntries extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        // Check if the table already exists before trying to modify it
        if (! $db->tableExists('work_entries')) {
            return;
        }

        // Check if the column already exists before trying to add it
        if ($db->fieldExists('employment_status', 'work_entries')) {
            return;
        }

        $db->query("ALTER TABLE `work_entries` ADD `employment_status` ENUM('Active','Unhired','Terminated') NOT NULL DEFAULT 'Active' AFTER `status`");
    }

    public function down()
    {
        $db = \Config\Database::connect();

        // Check if the table already exists before trying to modify it
        if (! $db->tableExists('work_entries')) {
            return;
        }

        // Check if the column exists before trying to drop it
        if (! $db->fieldExists('employment_status', 'work_entries')) {
            return;
        }

        $db->query("ALTER TABLE `work_entries` DROP COLUMN `employment_status`");
    }
}
