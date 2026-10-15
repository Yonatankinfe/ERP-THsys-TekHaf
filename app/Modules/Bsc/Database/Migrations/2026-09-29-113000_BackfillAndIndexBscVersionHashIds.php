<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Repairs bsc_versions.hash_id.
 *
 * Two problems are corrected:
 *
 * 1. The insert callback initially wrote the generated value into the
 *    CodeIgniter event envelope instead of the row, so every scorecard
 *    created after the first migration was saved with a NULL hash_id. Those
 *    rows made the View/Edit links resolve to an empty URL.
 * 2. The unique index on hash_id was never created, because the original
 *    migration tested field metadata instead of the index list.
 *
 * Standards: 11.1 migrations only, 11.5 index the unique business number.
 */
final class BackfillAndIndexBscVersionHashIds extends Migration
{
    public function up(): void
    {
        $rows = $this->db->table('bsc_versions')
            ->select('id')
            ->groupStart()
            ->where('hash_id', null)
            ->orWhere('hash_id', '')
            ->groupEnd()
            ->get()
            ->getResultArray();

        foreach ($rows as $row) {
            $this->db->table('bsc_versions')
                ->where('id', (int) $row['id'])
                ->update(['hash_id' => $this->generateHashId()]);
        }

        if (! $this->indexExists('bsc_versions', 'hash_id')) {
            $this->addUniqueIndex('bsc_versions', 'hash_id');
        }
    }

    public function down(): void
    {
        if ($this->indexExists('bsc_versions', 'hash_id')) {
            $this->forge->dropKey('hash_id');
        }
    }

    /**
     * Checks the real index list, not the column metadata.
     *
     * getIndexData() returns index objects keyed by constraint name, each
     * carrying the list of columns it covers.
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
     * Adds a UNIQUE index to an existing table.
     *
     * Forge::addKey() only queues a key for CREATE TABLE — MySQLi's
     * _alterTable() never emits _processIndexes(), so a queued key can never
     * reach an existing table. The identifier is quoted through the Query
     * Builder so the statement cannot be built from user input (standards
     * §11.1, §20.2).
     */
    private function addUniqueIndex(string $table, string $column): void
    {
        $this->db->query(
            'ALTER TABLE ' . $this->db->escapeIdentifiers($table)
            . ' ADD UNIQUE ' . $this->db->escapeIdentifiers($column)
            . ' (' . $this->db->escapeIdentifiers($column) . ')'
        );
    }

    private function generateHashId(): string
    {
        do {
            $hashId = bin2hex(random_bytes(10));
        } while ($this->db->table('bsc_versions')->where('hash_id', $hashId)->countAllResults() > 0);

        return $hashId;
    }
}
