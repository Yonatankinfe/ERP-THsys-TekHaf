<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddWorkEntryBatchIdToWorkEntries extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        // Check if the table already exists before trying to modify it
        if (! $db->tableExists('work_entries')) {
            return;
        }

        // Check if the column already exists before trying to add it
        if ($db->fieldExists('work_entry_batch_id', 'work_entries')) {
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

        // Check if the table already exists before trying to modify it
        if (! $db->tableExists('work_entries')) {
            return;
        }

        // Check if the column exists before trying to drop it
        if (! $db->fieldExists('work_entry_batch_id', 'work_entries')) {
            return;
        }

        $db->query("ALTER TABLE `work_entries` DROP FOREIGN KEY `fk_work_entries_batch_id`");
        $db->query("ALTER TABLE `work_entries` DROP KEY `idx_work_entries_batch_id`");
        $db->query("ALTER TABLE `work_entries` DROP COLUMN `work_entry_batch_id`");
    }
}