<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;
use Throwable;

/** Adds the Garage Head decision fields to an already-live inspection table. */
final class AddGarageHeadInspectionWorkflow extends Migration
{
    public function up(): void
    {
        if (! $this->db->tableExists('tire_inspections')) {
            throw new \RuntimeException('The tire_inspections table must exist before the Garage Head workflow migration.');
        }

        $columns = [
            'submitted_at' => 'DATETIME NULL',
            'reviewed_by' => 'INT UNSIGNED NULL',
            'reviewed_at' => 'DATETIME NULL',
            'rejected_by' => 'INT UNSIGNED NULL',
            'rejected_at' => 'DATETIME NULL',
            'decision_note' => 'TEXT NULL',
            'rework_note' => 'TEXT NULL',
            'requires_transport_head' => 'TINYINT(1) NOT NULL DEFAULT 0',
        ];

        foreach ($columns as $column => $definition) {
            if (! $this->db->fieldExists($column, 'tire_inspections')) {
                $this->db->query("ALTER TABLE `tire_inspections` ADD COLUMN `{$column}` {$definition}");
            }
        }

        $indexes = [
            'idx_tire_inspections_submitted_at' => 'submitted_at',
        ];
        foreach ($indexes as $name => $column) {
            $exists = $this->db->query(
                'SELECT 1 FROM INFORMATION_SCHEMA.STATISTICS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ? LIMIT 1',
                ['tire_inspections', $name]
            )->getRow();
            if ($exists === null) $this->db->query("ALTER TABLE `tire_inspections` ADD INDEX `{$name}` (`{$column}`)");
        }

        $this->addUserForeignKey('reviewed_by', 'fk_tire_inspections_reviewed_by');
        $this->addUserForeignKey('rejected_by', 'fk_tire_inspections_rejected_by');
    }

    public function down(): void
    {
        // Review evidence is retained on rollback; this additive migration is intentionally non-destructive.
    }

    private function addUserForeignKey(string $column, string $name): void
    {
        if (! $this->db->tableExists('users')) return;
        $exists = $this->db->query(
            'SELECT 1 FROM INFORMATION_SCHEMA.REFERENTIAL_CONSTRAINTS WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = ? AND CONSTRAINT_NAME = ? LIMIT 1',
            ['tire_inspections', $name]
        )->getRow();
        if ($exists !== null) return;

        $local = $this->columnType('tire_inspections', $column);
        $parent = $this->columnType('users', 'id');
        if ($local === null || $parent === null || $this->normalizeIntegerType($local) !== $this->normalizeIntegerType($parent)) {
            log_message('warning', 'Skipped FK {name}: signedness/type mismatch ({local} -> {parent}).', [
                'name' => $name,
                'local' => $local ?? 'missing',
                'parent' => $parent ?? 'missing',
            ]);
            return;
        }

        try {
            $this->db->query("ALTER TABLE `tire_inspections` ADD CONSTRAINT `{$name}` FOREIGN KEY (`{$column}`) REFERENCES `users` (`id`) ON DELETE SET NULL");
        } catch (Throwable $exception) {
            log_message('warning', 'Could not add FK {name}: {message}', ['name' => $name, 'message' => $exception->getMessage()]);
        }
    }

    private function columnType(string $table, string $column): ?string
    {
        $row = $this->db->query(
            'SELECT COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ? LIMIT 1',
            [$table, $column]
        )->getRow();
        return $row === null ? null : (string) $row->COLUMN_TYPE;
    }

    private function normalizeIntegerType(string $type): string
    {
        $type = strtolower(preg_replace('/\\(\\d+\\)/', '', trim($type)) ?? $type);
        return str_contains($type, 'unsigned') ? 'int unsigned' : 'int';
    }
}
