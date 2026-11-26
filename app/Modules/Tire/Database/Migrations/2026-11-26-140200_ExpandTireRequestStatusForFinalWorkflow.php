<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Makes room for the explicit multi-stage final approval status values. */
final class ExpandTireRequestStatusForFinalWorkflow extends Migration
{
    public function up(): void
    {
        if (! $this->db->tableExists('tire_requests') || ! $this->db->fieldExists('status', 'tire_requests')) return;
        $column = $this->db->query(
            'SELECT DATA_TYPE, CHARACTER_MAXIMUM_LENGTH FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? LIMIT 1',
            ['tire_requests', 'status']
        )->getRow();
        if ($column === null || strtolower((string) $column->DATA_TYPE) !== 'varchar' || (int) $column->CHARACTER_MAXIMUM_LENGTH >= 40) return;
        // Preserve the existing NOT NULL contract and default used by requests.
        $this->db->query("ALTER TABLE `tire_requests` MODIFY `status` VARCHAR(40) NOT NULL DEFAULT 'REQUESTED'");
    }

    public function down(): void
    {
        // Do not narrow the column: final workflow statuses may already be stored.
    }
}
