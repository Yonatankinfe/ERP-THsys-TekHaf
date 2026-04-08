<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAbsentTypeToWorkEntries extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        $row = $db->query("SELECT COLUMN_NAME
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'work_entries'
              AND COLUMN_NAME = 'absent_type'")->getRowArray();

        if ($row) {
            return;
        }

        $db->query("ALTER TABLE `work_entries` ADD `absent_type` VARCHAR(20) NULL DEFAULT NULL AFTER `absent`");
    }

    public function down()
    {
        $db = \Config\Database::connect();

        $row = $db->query("SELECT COLUMN_NAME
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'work_entries'
              AND COLUMN_NAME = 'absent_type'")->getRowArray();

        if (! $row) {
            return;
        }

        $db->query("ALTER TABLE `work_entries` DROP COLUMN `absent_type`");
    }
}
