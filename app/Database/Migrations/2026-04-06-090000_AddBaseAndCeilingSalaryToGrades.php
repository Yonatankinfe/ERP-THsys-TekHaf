<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBaseAndCeilingSalaryToGrades extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        // Check if the table already exists before trying to modify it
        if (! $db->tableExists('grades')) {
            return;
        }

        // Check if the column already exists before trying to add it
        if (! $db->fieldExists('base_salary', 'grades')) {
            $db->query("ALTER TABLE `grades` ADD `base_salary` DECIMAL(15,2) NULL DEFAULT NULL AFTER `description`");
        }

        // Check if the column already exists before trying to add it
        if (! $db->fieldExists('ceiling_salary', 'grades')) {
            $db->query("ALTER TABLE `grades` ADD `ceiling_salary` DECIMAL(15,2) NULL DEFAULT NULL AFTER `base_salary`");
        }
    }

    public function down()
    {
        $db = \Config\Database::connect();

        // Check if the table already exists before trying to modify it
        if (! $db->tableExists('grades')) {
            return;
        }

        // Check if the column exists before trying to drop it
        if ($db->fieldExists('base_salary', 'grades')) {
            $db->query("ALTER TABLE `grades` DROP COLUMN `base_salary`");
        }

        // Check if the column exists before trying to drop it
        if ($db->fieldExists('ceiling_salary', 'grades')) {
            $db->query("ALTER TABLE `grades` DROP COLUMN `ceiling_salary`");
        }
    }
}
