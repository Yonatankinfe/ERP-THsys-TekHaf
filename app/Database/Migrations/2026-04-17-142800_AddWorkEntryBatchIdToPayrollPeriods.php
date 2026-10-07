<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddWorkEntryBatchIdToPayrollPeriods extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        // Check if the table already exists before trying to modify it
        if (! $db->tableExists('payroll_periods')) {
            return;
        }

        // Check if the column already exists before trying to add it
        if ($db->fieldExists('work_entry_batch_id', 'payroll_periods')) {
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

        // Check if the table already exists before trying to modify it
        if (! $db->tableExists('payroll_periods')) {
            return;
        }

        // Check if the column exists before trying to drop it
        if (! $db->fieldExists('work_entry_batch_id', 'payroll_periods')) {
            return;
        }

        $db->query("ALTER TABLE `payroll_periods` DROP FOREIGN KEY `fk_payroll_periods_work_entry_batch_id`");
        $db->query("ALTER TABLE `payroll_periods` DROP KEY `idx_payroll_periods_work_entry_batch_id`");
        $db->query("ALTER TABLE `payroll_periods` DROP COLUMN `work_entry_batch_id`");
    }
}
