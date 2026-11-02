<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Links each tire specification to an inventory item. */
final class AddItemIdToTireSpecifications extends Migration
{
    private const TABLE      = 'tire_specifications';
    private const ITEMS      = 'items';
    private const INDEX      = 'idx_tire_specifications_item';
    private const FOREIGNKEY = 'fk_tire_specifications_item';

    public function up(): void
    {
        if (! $this->db->tableExists(self::TABLE)) {
            return;
        }

        if (! $this->db->fieldExists('item_id', self::TABLE)) {
            $this->db->query(
                'ALTER TABLE `' . self::TABLE . '` ADD COLUMN `item_id` INT(11) NULL DEFAULT NULL AFTER `brand_id`'
            );
        }

        if (! in_array(self::INDEX, $this->indexNames(), true)) {
            $this->db->query(
                'ALTER TABLE `' . self::TABLE . '` ADD INDEX `' . self::INDEX . '` (`item_id`)'
            );
        }

        $this->addItemForeignKey();
    }

    public function down(): void
    {
        if (! $this->db->tableExists(self::TABLE)) {
            return;
        }

        if ($this->foreignKeyExists()) {
            $this->db->query(
                'ALTER TABLE `' . self::TABLE . '` DROP FOREIGN KEY `' . self::FOREIGNKEY . '`'
            );
        }

        if (in_array(self::INDEX, $this->indexNames(), true)) {
            $this->db->query(
                'ALTER TABLE `' . self::TABLE . '` DROP INDEX `' . self::INDEX . '`'
            );
        }

        if ($this->db->fieldExists('item_id', self::TABLE)) {
            $this->db->query('ALTER TABLE `' . self::TABLE . '` DROP COLUMN `item_id`');
        }
    }

    private function addItemForeignKey(): void
    {
        if (! $this->db->tableExists(self::ITEMS) || $this->foreignKeyExists()) {
            return;
        }

        $this->db->query(
            'ALTER TABLE `' . self::TABLE . '` ADD CONSTRAINT `' . self::FOREIGNKEY . '`'
            . ' FOREIGN KEY (`item_id`) REFERENCES `' . self::ITEMS . '` (`id`)'
            . ' ON DELETE SET NULL ON UPDATE CASCADE'
        );
    }

    /** @return list<string> */
    private function indexNames(): array
    {
        $rows = $this->db->query(
            'SELECT DISTINCT INDEX_NAME FROM information_schema.STATISTICS'
            . ' WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?',
            [self::TABLE]
        )->getResultArray();

        return array_column($rows, 'INDEX_NAME');
    }

    private function foreignKeyExists(): bool
    {
        $row = $this->db->query(
            'SELECT COUNT(*) AS total FROM information_schema.TABLE_CONSTRAINTS'
            . ' WHERE CONSTRAINT_SCHEMA = DATABASE() AND TABLE_NAME = ? AND CONSTRAINT_NAME = ?'
            . ' AND CONSTRAINT_TYPE = \'FOREIGN KEY\'',
            [self::TABLE, self::FOREIGNKEY]
        )->getRow();

        return $row !== null && (int) $row->total > 0;
    }
}
