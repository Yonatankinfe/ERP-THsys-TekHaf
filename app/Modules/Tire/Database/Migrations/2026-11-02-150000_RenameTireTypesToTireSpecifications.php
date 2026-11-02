<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Renames the tire_types table to tire_specifications, including its indexes
 * and foreign key, so the schema matches the "Tire specification" naming.
 */
final class RenameTireTypesToTireSpecifications extends Migration
{
    private const OLD_TABLE = 'tire_types';
    private const NEW_TABLE = 'tire_specifications';

    private const INDEX_MAP = [
        'uq_tire_types_hash_id'       => 'uq_tire_specifications_hash_id',
        'uq_tire_types_specification' => 'uq_tire_specifications_specification',
        'idx_tire_types_brand_active' => 'idx_tire_specifications_brand_active',
    ];

    private const OLD_FOREIGN_KEY = 'fk_tire_types_brand';
    private const NEW_FOREIGN_KEY = 'fk_tire_specifications_brand';

    public function up(): void
    {
        if (! $this->db->tableExists(self::OLD_TABLE)) {
            return;
        }

        if (! $this->db->tableExists(self::NEW_TABLE)) {
            $this->db->query('RENAME TABLE `' . self::OLD_TABLE . '` TO `' . self::NEW_TABLE . '`');
        }

        $this->dropForeignKey(self::NEW_TABLE, self::OLD_FOREIGN_KEY);

        foreach (self::INDEX_MAP as $oldIndex => $newIndex) {
            $this->renameIndex(self::NEW_TABLE, $oldIndex, $newIndex);
        }

        $this->addBrandForeignKey(self::NEW_TABLE, self::NEW_FOREIGN_KEY);
    }

    public function down(): void
    {
        if (! $this->db->tableExists(self::NEW_TABLE)) {
            return;
        }

        $this->dropForeignKey(self::NEW_TABLE, self::NEW_FOREIGN_KEY);

        foreach (self::INDEX_MAP as $oldIndex => $newIndex) {
            $this->renameIndex(self::NEW_TABLE, $newIndex, $oldIndex);
        }

        $this->addBrandForeignKey(self::NEW_TABLE, self::OLD_FOREIGN_KEY);

        if (! $this->db->tableExists(self::OLD_TABLE)) {
            $this->db->query('RENAME TABLE `' . self::NEW_TABLE . '` TO `' . self::OLD_TABLE . '`');
        }
    }

    /** Renames an index, keeping its uniqueness and column order. */
    private function renameIndex(string $table, string $oldIndex, string $newIndex): void
    {
        $indexes = $this->indexNames($table);

        if (! in_array($oldIndex, $indexes, true) || in_array($newIndex, $indexes, true)) {
            return;
        }

        $columns = $this->db->query(
            'SELECT COLUMN_NAME, NON_UNIQUE FROM information_schema.STATISTICS'
            . ' WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND INDEX_NAME = ? ORDER BY SEQ_IN_INDEX',
            [$table, $oldIndex]
        )->getResultArray();

        if ($columns === []) {
            return;
        }

        $unique    = (int) $columns[0]['NON_UNIQUE'] === 0;
        $columnSql = implode(', ', array_map(
            static fn (array $column): string => '`' . $column['COLUMN_NAME'] . '`',
            $columns
        ));

        $this->db->query(sprintf('ALTER TABLE `%s` DROP INDEX `%s`', $table, $oldIndex));
        $this->db->query(sprintf(
            'ALTER TABLE `%s` ADD %sINDEX `%s` (%s)',
            $table,
            $unique ? 'UNIQUE ' : '',
            $newIndex,
            $columnSql
        ));
    }

    /** @return list<string> */
    private function indexNames(string $table): array
    {
        $rows = $this->db->query(
            'SELECT DISTINCT INDEX_NAME FROM information_schema.STATISTICS'
            . ' WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?',
            [$table]
        )->getResultArray();

        return array_column($rows, 'INDEX_NAME');
    }

    private function foreignKeyExists(string $table, string $constraint): bool
    {
        $row = $this->db->query(
            'SELECT COUNT(*) AS total FROM information_schema.TABLE_CONSTRAINTS'
            . ' WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = ? AND CONSTRAINT_NAME = ?'
            . ' AND CONSTRAINT_TYPE = \'FOREIGN KEY\'',
            [$table, $constraint]
        )->getRow();

        return $row !== null && (int) $row->total > 0;
    }

    private function dropForeignKey(string $table, string $constraint): void
    {
        if (! $this->foreignKeyExists($table, $constraint)) {
            return;
        }

        $this->db->query(sprintf('ALTER TABLE `%s` DROP FOREIGN KEY `%s`', $table, $constraint));
    }

    private function addBrandForeignKey(string $table, string $constraint): void
    {
        if ($this->foreignKeyExists($table, $constraint)) {
            return;
        }

        $this->db->query(sprintf(
            'ALTER TABLE `%s` ADD CONSTRAINT `%s` FOREIGN KEY (`brand_id`)'
            . ' REFERENCES `tire_brands` (`id`) ON DELETE CASCADE ON UPDATE RESTRICT',
            $table,
            $constraint
        ));
    }
}
