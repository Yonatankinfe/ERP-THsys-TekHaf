<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Adds the public identifier used in scorecard URLs.
 *
 * Auto-increment ids are enumerable and leak record volume, so every BSC
 * scorecard is addressed externally by an opaque hash_id (20 hex chars).
 * The numeric id stays as the internal primary key and foreign key target,
 * which keeps existing references (bsc_kpi_targets, bsc_kpi_links,
 * bsc_version_attachments) intact and avoids an expensive re-key.
 *
 * Standards: 11.1 migrations only, 11.4 verify referenced column types,
 * 11.5 index the unique business number.
 */
final class AddHashIdToBscVersions extends Migration
{
    public function up(): void
    {
        $forge = $this->forge;

        if (! in_array('hash_id', $this->db->getFieldNames('bsc_versions'), true)) {
            $forge->addColumn('bsc_versions', [
                'hash_id' => [
                    'type'       => 'CHAR',
                    'constraint' => 20,
                    'null'       => true,
                    'after'      => 'id',
                ],
            ]);
        }

        // Backfill existing rows before the unique index is enforced.
        $rows = $this->db->table('bsc_versions')
            ->select('id')
            ->where('hash_id', null)
            ->get()
            ->getResultArray();

        foreach ($rows as $row) {
            $this->db->table('bsc_versions')
                ->where('id', (int) $row['id'])
                ->update(['hash_id' => $this->generateHashId()]);
        }

        if (! $this->indexExists('bsc_versions', 'hash_id')) {
            // MySQLi's Forge cannot add a key to an existing table, so the
            // statement is issued through the Query Builder (quoted safely).
            $this->db->query(
                'ALTER TABLE ' . $this->db->escapeIdentifiers('bsc_versions')
                . ' ADD UNIQUE ' . $this->db->escapeIdentifiers('hash_id')
                . ' (' . $this->db->escapeIdentifiers('hash_id') . ')'
            );
        }
    }

    public function down(): void
    {
        $this->forge->dropColumn('bsc_versions', 'hash_id');
    }

    /**
     * Checks the real index list. Reading column metadata cannot detect an
     * index, which previously let the unique constraint be skipped.
     */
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

    /**
     * Opaque, URL-safe, collision-resistant public identifier.
     */
    private function generateHashId(): string
    {
        do {
            $hashId = bin2hex(random_bytes(10));
        } while ($this->hashIdExists($hashId));

        return $hashId;
    }

    private function hashIdExists(string $hashId): bool
    {
        return $this->db->table('bsc_versions')
            ->where('hash_id', $hashId)
            ->countAllResults() > 0;
    }
}
