<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddOnholdStatusToPayrollSheets extends Migration
{
    public function up()
    {
        // Check if the table already exists before trying to modify it
        if (! $this->db->tableExists('payroll_sheets')) {
            return;
        }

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

        //$db->query("ALTER TABLE `payroll_sheets` MODIFY `status` ENUM('Draft','Onhold','Verified','Approved','Paid') NOT NULL DEFAULT 'Draft'");
        // Check if the column exists before trying to modify it
        if ($this->db->fieldExists('status', 'payroll_sheets')) {
            $this->db->query("ALTER TABLE `payroll_sheets` MODIFY COLUMN `status` ENUM('draft','calculated','approved','paid','onhold') NOT NULL DEFAULT 'draft'");
        }

    }

    public function down()
    {
        // Check if the table already exists before trying to modify it
        if (! $this->db->tableExists('payroll_sheets')) {
            return;
        }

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

        //$db->query("UPDATE `payroll_sheets` SET `status` = 'Draft' WHERE `status` = 'Onhold'");
        //$db->query("ALTER TABLE `payroll_sheets` MODIFY `status` ENUM('Draft','Verified','Approved','Paid') NOT NULL DEFAULT 'Draft'");

        // Check if the column exists before trying to modify it
        if ($this->db->fieldExists('status', 'payroll_sheets')) {
            $this->db->query("ALTER TABLE `payroll_sheets` MODIFY COLUMN `status` ENUM('draft','calculated','approved','paid') NOT NULL DEFAULT 'draft'");
        }

    }
}
