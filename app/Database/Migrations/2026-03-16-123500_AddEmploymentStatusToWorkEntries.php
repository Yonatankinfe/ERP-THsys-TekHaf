<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddEmploymentStatusToWorkEntries extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        $row = $db->query("SELECT COLUMN_NAME
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'work_entries'
              AND COLUMN_NAME = 'employment_status'")
            ->getRowArray();

        if ($row) {
            return;
        }

        $db->query("ALTER TABLE `work_entries` ADD `employment_status` ENUM('Active','Unhired','Terminated') NOT NULL DEFAULT 'Active' AFTER `status`");
    }

    public function down()
    {
        $db = \Config\Database::connect();

        $row = $db->query("SELECT COLUMN_NAME
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'work_entries'
              AND COLUMN_NAME = 'employment_status'")
            ->getRowArray();

        if (! $row) {
            return;
        }

        $db->query("ALTER TABLE `work_entries` DROP COLUMN `employment_status`");
    }
}
