<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddOnholdStatusToPayrollSheets extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        $row = $db->query("SELECT DATA_TYPE, COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'payroll_sheets'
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

        $db->query("ALTER TABLE `payroll_sheets` MODIFY `status` ENUM('Draft','Onhold','Verified','Approved','Paid') NOT NULL DEFAULT 'Draft'");
    }

    public function down()
    {
        $db = \Config\Database::connect();

        $row = $db->query("SELECT DATA_TYPE, COLUMN_TYPE
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'payroll_sheets'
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

        $db->query("UPDATE `payroll_sheets` SET `status` = 'Draft' WHERE `status` = 'Onhold'");
        $db->query("ALTER TABLE `payroll_sheets` MODIFY `status` ENUM('Draft','Verified','Approved','Paid') NOT NULL DEFAULT 'Draft'");
    }
}
