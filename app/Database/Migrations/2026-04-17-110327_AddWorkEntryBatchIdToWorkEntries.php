<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddWorkEntryBatchIdToWorkEntries extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        $row = $db->query("SELECT COLUMN_NAME
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'work_entries'
              AND COLUMN_NAME = 'work_entry_batch_id'")
            ->getRowArray();

        if ($row) {
            return;
        }

        $db->query("ALTER TABLE `work_entries`
            ADD `work_entry_batch_id` BIGINT UNSIGNED NULL DEFAULT NULL AFTER `employee_id`");

        $db->query("ALTER TABLE `work_entries`
            ADD KEY `idx_work_entries_batch_id` (`work_entry_batch_id`)");

        $db->query("ALTER TABLE `work_entries`
            ADD CONSTRAINT `fk_work_entries_batch_id`
            FOREIGN KEY (`work_entry_batch_id`) REFERENCES `work_entry_batches`(`id`)
            ON DELETE SET NULL ON UPDATE CASCADE");
    }

    public function down()
    {
        $db = \Config\Database::connect();

        $row = $db->query("SELECT COLUMN_NAME
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'work_entries'
              AND COLUMN_NAME = 'work_entry_batch_id'")
            ->getRowArray();

        if (! $row) {
            return;
        }

        $db->query("ALTER TABLE `work_entries` DROP FOREIGN KEY `fk_work_entries_batch_id`");
        $db->query("ALTER TABLE `work_entries` DROP KEY `idx_work_entries_batch_id`");
        $db->query("ALTER TABLE `work_entries` DROP COLUMN `work_entry_batch_id`");
    }
}