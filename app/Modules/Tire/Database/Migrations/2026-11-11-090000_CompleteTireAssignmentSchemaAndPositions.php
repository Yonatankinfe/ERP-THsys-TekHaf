<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use App\Modules\Tire\Database\Seeds\TirePositionSeeder;
use CodeIgniter\Database\Migration;
use Throwable;

/**
 * Completes the tire assignment schema (idempotent, non-destructive):
 *  - restores soft-deleted standard positions (1-1L, 5-2R) and seeds the
 *    trailer + spare positions through the existing TirePositionSeeder;
 *  - adds the indexes from the assignment spec that the first migration lacked;
 *  - widens tire_activity_logs.action_type to 50 chars and indexes it;
 *  - adds generated-column unique indexes so MySQL itself refuses a second
 *    ACTIVE assignment per tire or per vehicle+position (the service still
 *    validates first, under row locks, to return friendly messages).
 */
final class CompleteTireAssignmentSchemaAndPositions extends Migration
{
    public function up(): void
    {
        $this->seedPositions();
        $this->completeAssignmentIndexes();
        $this->completeActivityLogs();
        $this->addActiveUniquenessGuards();
    }

    public function down(): void
    {
        // Seeded positions, indexes and guards are kept so operational data is never lost.
    }

    private function seedPositions(): void
    {
        if (! $this->db->tableExists('tire_positions')) {
            return;
        }

        (new TirePositionSeeder(config('Database'), $this->db))->run();
    }

    private function completeAssignmentIndexes(): void
    {
        if (! $this->db->tableExists('tire_assignments')) {
            return;
        }

        $indexes = [
            'idx_tire_assignments_position' => '(`position_id`)',
            'idx_tire_assignments_status' => '(`status`)',
            'idx_tire_assignments_deleted' => '(`deleted_at`)',
        ];
        foreach ($indexes as $name => $columns) {
            if (! $this->indexExists('tire_assignments', $name)) {
                $this->db->query("ALTER TABLE `tire_assignments` ADD INDEX `{$name}` {$columns}");
            }
        }
    }

    private function completeActivityLogs(): void
    {
        if (! $this->db->tableExists('tire_activity_logs')) {
            return;
        }

        if ($this->db->fieldExists('action_type', 'tire_activity_logs')) {
            $this->db->query('ALTER TABLE `tire_activity_logs` MODIFY `action_type` VARCHAR(50) NOT NULL');
        }
        if (! $this->indexExists('tire_activity_logs', 'idx_tire_activity_action')) {
            $this->db->query('ALTER TABLE `tire_activity_logs` ADD INDEX `idx_tire_activity_action` (`action_type`)');
        }
    }

    private function addActiveUniquenessGuards(): void
    {
        if (! $this->db->tableExists('tire_assignments') || ! $this->supportsGeneratedColumns()) {
            return;
        }

        try {
            if (! $this->db->fieldExists('active_tire_key', 'tire_assignments')) {
                $this->db->query("ALTER TABLE `tire_assignments` ADD COLUMN `active_tire_key` INT UNSIGNED GENERATED ALWAYS AS (IF(`status` = 'ACTIVE' AND `deleted_at` IS NULL, `tire_id`, NULL)) VIRTUAL");
            }
            if (! $this->db->fieldExists('active_position_key', 'tire_assignments')) {
                $this->db->query("ALTER TABLE `tire_assignments` ADD COLUMN `active_position_key` VARCHAR(32) GENERATED ALWAYS AS (IF(`status` = 'ACTIVE' AND `deleted_at` IS NULL AND `vehicle_id` IS NOT NULL, CONCAT(`vehicle_id`, '-', `position_id`), NULL)) VIRTUAL");
            }
            if (! $this->indexExists('tire_assignments', 'uq_tire_assignments_active_tire')) {
                $this->db->query('ALTER TABLE `tire_assignments` ADD UNIQUE INDEX `uq_tire_assignments_active_tire` (`active_tire_key`)');
            }
            if (! $this->indexExists('tire_assignments', 'uq_tire_assignments_active_position')) {
                $this->db->query('ALTER TABLE `tire_assignments` ADD UNIQUE INDEX `uq_tire_assignments_active_position` (`active_position_key`)');
            }
        } catch (Throwable $exception) {
            // Existing duplicate ACTIVE rows (or an old server) must not block deployment;
            // the service layer enforces the same rules inside locked transactions.
            log_message('warning', 'Tire assignment uniqueness guards were not added: {message}', ['message' => $exception->getMessage()]);
        }
    }

    private function supportsGeneratedColumns(): bool
    {
        $version = (string) $this->db->getVersion();

        return stripos($version, 'maria') !== false
            ? version_compare((string) preg_replace('/[^0-9.].*/', '', $version), '10.2', '>=')
            : version_compare($version, '5.7.6', '>=');
    }

    private function indexExists(string $table, string $name): bool
    {
        return $this->db->query("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$name])->getNumRows() > 0;
    }
}
