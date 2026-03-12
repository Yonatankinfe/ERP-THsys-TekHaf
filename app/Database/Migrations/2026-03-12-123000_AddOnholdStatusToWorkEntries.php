<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddOnholdStatusToWorkEntries extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        $row = $db->query("SELECT DATA_TYPE, COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'work_entries'
              AND COLUMN_NAME = 'status'")->getRowArray();

        if (! $row) {
            return;
        }

        $dataType = strtolower((string) ($row['DATA_TYPE'] ?? ''));
        $columnType = (string) ($row['COLUMN_TYPE'] ?? '');

        if ($dataType !== 'enum') {
            return;
        }

        if (stripos($columnType, "'Onhold'") !== false) {
            return;
        }

        $db->query("ALTER TABLE `work_entries` MODIFY `status` ENUM('Logged','Approved','Rejected','Onhold') NOT NULL DEFAULT 'Logged'");
    }

    public function down()
    {
        $db = \Config\Database::connect();

        $row = $db->query("SELECT DATA_TYPE, COLUMN_TYPE
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'work_entries'
              AND COLUMN_NAME = 'status'")->getRowArray();

        if (! $row) {
            return;
        }

        $dataType = strtolower((string) ($row['DATA_TYPE'] ?? ''));
        $columnType = (string) ($row['COLUMN_TYPE'] ?? '');

        if ($dataType !== 'enum') {
            return;
        }

        if (stripos($columnType, "'Onhold'") === false) {
            return;
        }

        $db->query("UPDATE `work_entries` SET `status` = 'Logged' WHERE `status` = 'Onhold'");
        $db->query("ALTER TABLE `work_entries` MODIFY `status` ENUM('Logged','Approved','Rejected') NOT NULL DEFAULT 'Logged'");
    }
}
