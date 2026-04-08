<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBaseAndCeilingSalaryToGrades extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        $baseExists = $db->query("SELECT COLUMN_NAME
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'grades'
              AND COLUMN_NAME = 'base_salary'")->getRowArray();

        if (! $baseExists) {
            $db->query("ALTER TABLE `grades` ADD `base_salary` DECIMAL(15,2) NULL DEFAULT NULL AFTER `description`");
        }

        $ceilingExists = $db->query("SELECT COLUMN_NAME
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'grades'
              AND COLUMN_NAME = 'ceiling_salary'")->getRowArray();

        if (! $ceilingExists) {
            $db->query("ALTER TABLE `grades` ADD `ceiling_salary` DECIMAL(15,2) NULL DEFAULT NULL AFTER `base_salary`");
        }
    }

    public function down()
    {
        $db = \Config\Database::connect();

        $baseExists = $db->query("SELECT COLUMN_NAME
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'grades'
              AND COLUMN_NAME = 'base_salary'")->getRowArray();

        if ($baseExists) {
            $db->query("ALTER TABLE `grades` DROP COLUMN `base_salary`");
        }

        $ceilingExists = $db->query("SELECT COLUMN_NAME
            FROM INFORMATION_SCHEMA.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = 'grades'
              AND COLUMN_NAME = 'ceiling_salary'")->getRowArray();

        if ($ceilingExists) {
            $db->query("ALTER TABLE `grades` DROP COLUMN `ceiling_salary`");
        }
    }
}
