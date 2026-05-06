<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddWorkEntryBatchIdToPayrollPeriods extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        $row = $db->query("SELECT COLUMN_NAME
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'payroll_periods'
              AND COLUMN_NAME = 'work_entry_batch_id'")
            ->getRowArray();

        if ($row) {
            return;
        }

        $db->query("ALTER TABLE `payroll_periods`
            ADD `work_entry_batch_id` BIGINT UNSIGNED NULL DEFAULT NULL AFTER `hash_id`");

        $db->query("ALTER TABLE `payroll_periods`
            ADD KEY `idx_payroll_periods_work_entry_batch_id` (`work_entry_batch_id`)");

        $db->query("ALTER TABLE `payroll_periods`
            ADD CONSTRAINT `fk_payroll_periods_work_entry_batch_id`
            FOREIGN KEY (`work_entry_batch_id`) REFERENCES `work_entry_batches`(`id`)
            ON DELETE SET NULL ON UPDATE CASCADE");
    }

    public function down()
    {
        $db = \Config\Database::connect();

        $row = $db->query("SELECT COLUMN_NAME
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'payroll_periods'
              AND COLUMN_NAME = 'work_entry_batch_id'")
            ->getRowArray();

        if (! $row) {
            return;
        }

        $db->query("ALTER TABLE `payroll_periods` DROP FOREIGN KEY `fk_payroll_periods_work_entry_batch_id`");
        $db->query("ALTER TABLE `payroll_periods` DROP KEY `idx_payroll_periods_work_entry_batch_id`");
        $db->query("ALTER TABLE `payroll_periods` DROP COLUMN `work_entry_batch_id`");
    }
}
