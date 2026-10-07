<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCompanyBanks extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        // Check if the table already exists before trying to create it
        if ($db->tableExists('company_bank')) {
            return;
        }

        $db->query("CREATE TABLE `company_bank` (
            `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            `hash_id` VARCHAR(32) NULL DEFAULT NULL,
            `company_id` INT UNSIGNED NOT NULL,
            `bank_id` INT UNSIGNED NOT NULL,
            `account_number` VARCHAR(50) NOT NULL,
            `branch_name` VARCHAR(100) NULL DEFAULT NULL,
            `created_at` DATETIME NULL DEFAULT NULL,
            `updated_at` DATETIME NULL DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uniq_company_bank_hash_id` (`hash_id`),
            KEY `idx_company_bank_company_id` (`company_id`),
            KEY `idx_company_bank_bank_id` (`bank_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    public function down()
    {
        $db = \Config\Database::connect();

        // Check if the table exists before trying to drop it
        if (! $db->tableExists('company_bank')) {
            return;
        }

        $db->query("DROP TABLE `company_bank`");
    }
}
