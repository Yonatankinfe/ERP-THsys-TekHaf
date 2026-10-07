<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateWorkEntryBatches extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        // Check if the table already exists before trying to create it
        if ($db->tableExists('work_entry_batches')) {
            return;
        }

        $db->query("CREATE TABLE `work_entry_batches` (
            `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            `hash_id` VARCHAR(32) NULL DEFAULT NULL,
            `start_date` DATE NOT NULL,
            `end_date` DATE NOT NULL,
            `department_id` INT NULL DEFAULT NULL,
            `generated_by` INT NULL DEFAULT NULL,
            `generated_at` DATETIME NULL DEFAULT NULL,
            `created_at` DATETIME NULL DEFAULT NULL,
            `updated_at` DATETIME NULL DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uniq_work_entry_batches_hash_id` (`hash_id`),
            KEY `idx_work_entry_batches_dates` (`start_date`, `end_date`),
            KEY `idx_work_entry_batches_department_id` (`department_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    public function down()
    {
        $db = \Config\Database::connect();

        // Check if the table exists before trying to drop it
        if (! $db->tableExists('work_entry_batches')) {
            return;
        }

        $db->query("DROP TABLE `work_entry_batches`");
    }
}