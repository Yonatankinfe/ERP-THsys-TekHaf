<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBenefitsAndLinkBenefitTypes extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        // Check if the table already exists before trying to create it
        if (! $db->tableExists('benefits')) {
            $db->query("CREATE TABLE `benefits` (
                `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
                `hash_id` VARCHAR(32) NULL DEFAULT NULL,
                `name` VARCHAR(255) NOT NULL,
                `description` TEXT NULL DEFAULT NULL,
                `status` ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
                `created_at` DATETIME NULL DEFAULT NULL,
                `updated_at` DATETIME NULL DEFAULT NULL,
                `deleted_at` DATETIME NULL DEFAULT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uniq_benefits_hash_id` (`hash_id`),
                UNIQUE KEY `uniq_benefits_name` (`name`),
                KEY `idx_benefits_status` (`status`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }

        // Check if the table and column already exist before trying to add the column
        if ($db->tableExists('benefit_types') && ! $db->fieldExists('benefit_id', 'benefit_types')) {
            $db->query("ALTER TABLE `benefit_types`
                ADD COLUMN `benefit_id` INT UNSIGNED NULL DEFAULT NULL AFTER `id`");

            $db->query("ALTER TABLE `benefit_types`
                ADD KEY `idx_benefit_types_benefit_id` (`benefit_id`)");
        }

        $fk = $db->query("SELECT CONSTRAINT_NAME
            FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'benefit_types'
              AND COLUMN_NAME = 'benefit_id'
              AND REFERENCED_TABLE_NAME = 'benefits'")
            ->getRowArray();

        // Add the foreign key if it doesn't exist yet
        if (! $fk && $db->tableExists('benefit_types') && $db->tableExists('benefits')) {
            $db->query("ALTER TABLE `benefit_types`
                ADD CONSTRAINT `fk_benefit_types_benefits`
                FOREIGN KEY (`benefit_id`) REFERENCES `benefits` (`id`)
                ON UPDATE CASCADE
                ON DELETE SET NULL");
        }
    }

    public function down()
    {
        $db = \Config\Database::connect();

        // Check if the table and column exist before trying to drop them
        if ($db->tableExists('benefit_types') && $db->fieldExists('benefit_id', 'benefit_types')) {
            $fk = $db->query("SELECT CONSTRAINT_NAME
                FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = 'benefit_types'
                  AND COLUMN_NAME = 'benefit_id'
                  AND REFERENCED_TABLE_NAME = 'benefits'")
                ->getRowArray();

            if ($fk && ! empty($fk['CONSTRAINT_NAME'])) {
                $db->query("ALTER TABLE `benefit_types` DROP FOREIGN KEY `{$fk['CONSTRAINT_NAME']}`");
            }

            $db->query("ALTER TABLE `benefit_types` DROP COLUMN `benefit_id`");
        }

        // Check if the table exists before trying to drop it
        if ($db->tableExists('benefits')) {
            $db->query("DROP TABLE `benefits`");
        }
    }
}
