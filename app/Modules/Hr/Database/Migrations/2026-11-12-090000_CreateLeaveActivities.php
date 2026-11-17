<?php

namespace App\Modules\Hr\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Creates the leave_activities audit table.
 *
 * Every status transition of a leave request is recorded here so the
 * show page can display a full activity trail (who did what, when).
 * Existing leave records are backfilled from the timestamps already
 * stored on the `leaves` table.
 */
class CreateLeaveActivities extends Migration
{
    public function up()
    {
        $db = \Config\Database::connect();

        // Guard: don't recreate an existing table
        if ($db->tableExists('leave_activities')) {
            return;
        }

        $db->query("CREATE TABLE `leave_activities` (
            `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
            `hash_id` VARCHAR(32) NULL DEFAULT NULL,
            `leave_id` INT UNSIGNED NOT NULL,
            `action` VARCHAR(40) NOT NULL,
            `from_status` VARCHAR(20) NULL DEFAULT NULL,
            `to_status` VARCHAR(20) NULL DEFAULT NULL,
            `performed_by` INT UNSIGNED NULL DEFAULT NULL,
            `performed_by_name` VARCHAR(190) NULL DEFAULT NULL,
            `comment` TEXT NULL DEFAULT NULL,
            `created_at` DATETIME NULL DEFAULT NULL,
            PRIMARY KEY (`id`),
            UNIQUE KEY `uniq_leave_activities_hash_id` (`hash_id`),
            KEY `idx_leave_activities_leave_id` (`leave_id`),
            KEY `idx_leave_activities_created_at` (`created_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        // ── Backfill history for existing leave requests ──────────────────────
        // Draft created (attributed to the employee owning the request)
        $db->query("INSERT INTO leave_activities (leave_id, action, from_status, to_status, performed_by, performed_by_name, comment, created_at)
            SELECT l.id, 'created', NULL, 'draft', e.user_id, NULL, NULL, l.created_at
            FROM leaves l
            INNER JOIN employees e ON e.id = l.employee_id
            WHERE l.deleted_at IS NULL");

        // Submitted for approval (draft -> pending)
        $db->query("INSERT INTO leave_activities (leave_id, action, from_status, to_status, performed_by, performed_by_name, comment, created_at)
            SELECT l.id, 'submitted', 'draft', 'pending', e.user_id, NULL, NULL, l.submitted_at
            FROM leaves l
            INNER JOIN employees e ON e.id = l.employee_id
            WHERE l.deleted_at IS NULL AND l.submitted_at IS NOT NULL");

        // Approved
        $db->query("INSERT INTO leave_activities (leave_id, action, from_status, to_status, performed_by, performed_by_name, comment, created_at)
            SELECT id, 'approved', 'pending', 'approved', approver_id, NULL, NULL, approved_at
            FROM leaves
            WHERE deleted_at IS NULL AND approved_at IS NOT NULL");

        // Rejected (rejected_at was not historically written; fall back to updated_at)
        $db->query("INSERT INTO leave_activities (leave_id, action, from_status, to_status, performed_by, performed_by_name, comment, created_at)
            SELECT id, 'rejected', 'pending', 'rejected', approver_id, NULL, NULL, COALESCE(rejected_at, updated_at)
            FROM leaves
            WHERE deleted_at IS NULL AND status = 'rejected'");

        // Sent back to draft (pending -> draft with a revert comment)
        $db->query("INSERT INTO leave_activities (leave_id, action, from_status, to_status, performed_by, performed_by_name, comment, created_at)
            SELECT id, 'back_to_draft', 'pending', 'draft', NULL, NULL, comment, commented_at
            FROM leaves
            WHERE deleted_at IS NULL AND status = 'draft'
              AND commented_at IS NOT NULL AND submitted_at IS NOT NULL");
    }

    public function down()
    {
        $db = \Config\Database::connect();

        if (! $db->tableExists('leave_activities')) {
            return;
        }

        $db->query("DROP TABLE `leave_activities`");
    }
}
