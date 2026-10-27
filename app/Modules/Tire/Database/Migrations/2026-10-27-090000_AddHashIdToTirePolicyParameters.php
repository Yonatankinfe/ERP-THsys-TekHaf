<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Adds opaque public identifiers for Tire Policy routes. */
final class AddHashIdToTirePolicyParameters extends Migration
{
    private const TABLE = 'tire_policy_parameters';
    private const INDEX = 'uq_tire_policy_parameters_hash_id';

    public function up(): void
    {
        if (! $this->db->tableExists(self::TABLE)) {
            return;
        }

        if (! $this->db->fieldExists('hash_id', self::TABLE)) {
            $this->forge->addColumn(self::TABLE, [
                'hash_id' => [
                    'type'       => 'CHAR',
                    'constraint' => 20,
                    'null'       => true,
                    'after'      => 'id',
                ],
            ]);
        }

        $rows = $this->db->table(self::TABLE)
            ->select('id')
            ->groupStart()
            ->where('hash_id', null)
            ->orWhere('hash_id', '')
            ->groupEnd()
            ->get()
            ->getResultArray();

        foreach ($rows as $row) {
            $this->db->table(self::TABLE)
                ->where('id', (int) $row['id'])
                ->update(['hash_id' => $this->generateHashId()]);
        }

        $this->forge->modifyColumn(self::TABLE, [
            'hash_id' => [
                'type'       => 'CHAR',
                'constraint' => 20,
                'null'       => false,
                'after'      => 'id',
            ],
        ]);

        if (! $this->indexExists(self::TABLE, 'hash_id')) {
            $this->db->query(
                'ALTER TABLE ' . $this->db->escapeIdentifiers(self::TABLE)
                . ' ADD UNIQUE ' . $this->db->escapeIdentifiers(self::INDEX)
                . ' (' . $this->db->escapeIdentifiers('hash_id') . ')'
            );
        }
    }

    public function down(): void
    {
        if (! $this->db->tableExists(self::TABLE)) {
            return;
        }

        if ($this->indexExists(self::TABLE, 'hash_id')) {
            $this->db->query(
                'ALTER TABLE ' . $this->db->escapeIdentifiers(self::TABLE)
                . ' DROP INDEX ' . $this->db->escapeIdentifiers(self::INDEX)
            );
        }

        if ($this->db->fieldExists('hash_id', self::TABLE)) {
            $this->forge->dropColumn(self::TABLE, 'hash_id');
        }
    }

    private function indexExists(string $table, string $column): bool
    {
        foreach ($this->db->getIndexData($table) as $index) {
            $fields = is_array($index) ? ($index['fields'] ?? []) : ($index->fields ?? []);

            if (in_array($column, (array) $fields, true)) {
                return true;
            }
        }

        return false;
    }

    private function generateHashId(): string
    {
        do {
            $hashId = bin2hex(random_bytes(10));
        } while ($this->db->table(self::TABLE)->where('hash_id', $hashId)->countAllResults() > 0);

        return $hashId;
    }
}
