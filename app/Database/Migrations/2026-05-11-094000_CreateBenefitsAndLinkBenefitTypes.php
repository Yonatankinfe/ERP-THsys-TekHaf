<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBenefitsAndLinkBenefitTypes extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        $benefitsTable = $db->query("SELECT TABLE_NAME
            FROM INFORMATION_SCHEMA.TABLES
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'benefits'")
            ->getRowArray();

        if (! $benefitsTable) {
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

        $benefitIdColumn = $db->query("SELECT COLUMN_NAME
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'benefit_types'
              AND COLUMN_NAME = 'benefit_id'")
            ->getRowArray();

        if (! $benefitIdColumn) {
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

        if (! $fk) {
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

        $benefitIdColumn = $db->query("SELECT COLUMN_NAME
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'benefit_types'
              AND COLUMN_NAME = 'benefit_id'")
            ->getRowArray();

        if ($benefitIdColumn) {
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

        $benefitsTable = $db->query("SELECT TABLE_NAME
            FROM INFORMATION_SCHEMA.TABLES
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'benefits'")
            ->getRowArray();

        if ($benefitsTable) {
            $db->query("DROP TABLE `benefits`");
        }
    }
}
