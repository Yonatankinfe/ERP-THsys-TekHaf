<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateEmployeeExitsStatusEnumForApprovalAndTermination extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        // Check if the column already exists before trying to modify it
        if ($db->fieldExists('status', 'employee_exits')) {
            $db->query("UPDATE `employee_exits` SET `status` = 'terminated' WHERE `status` = 'approved'");

            $db->query("ALTER TABLE `employee_exits` MODIFY `status` ENUM(
                'draft','submitted','pending_approval','interview_pending','interview_completed',
                'terminated','rejected','clearing','settled','completed'
            ) NOT NULL DEFAULT 'draft'");
        }
    }

    public function down()
    {
        $db = \Config\Database::connect();

        // Check if the column exists before trying to modify it
        if ($db->fieldExists('status', 'employee_exits')) {
            $db->query("UPDATE `employee_exits` SET `status` = 'approved' WHERE `status` = 'terminated'");
            $db->query("UPDATE `employee_exits` SET `status` = 'submitted' WHERE `status` = 'pending_approval'");

            $db->query("ALTER TABLE `employee_exits` MODIFY `status` ENUM(
                'draft','submitted','interview_pending','interview_completed',
                'approved','rejected','clearing','settled','completed'
            ) NOT NULL DEFAULT 'draft'");
        }
    }
}
