<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Gives every scorecard version a directly addressable lineage root.
 *
 * Versions were already chained through `parent_version_id`, but the chain had
 * to be walked to answer "which versions belong to this scorecard?", and the
 * next version label was derived by counting rows with the same TITLE — which
 * produced nonsense labels (a first version titled "test 2" was numbered
 * v2.0 simply because a different scorecard was called "test").
 *
 * `lineage_root_id` makes a lineage a single indexed column: every version of
 * one scorecard shares the same root id, so history is one query and version
 * numbering is unambiguous.
 *
 * Standards: 11.1 migrations only, 11.5 index the column, 11.6 transactional.
 */
final class AddLineageRootToBscVersions extends Migration
{
    public function up(): void
    {
        if (! in_array('lineage_root_id', $this->db->getFieldNames('bsc_versions'), true)) {
            $this->forge->addColumn('bsc_versions', [
                'lineage_root_id' => [
                    'type'  => 'INT',
                    'constraint' => 9,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'parent_version_id',
                ],
            ]);
        }

        // Backfill from the existing chains: a row without a parent is its own
        // root, everything else inherits the root of its parent.
        $this->backfillLineageRoots();

        if (! $this->indexExists('bsc_versions', 'lineage_root_id')) {
            // MySQLi's Forge cannot add a key to an existing table, so the
            // statement is issued through the Query Builder (quoted safely).
            $this->db->query(
                'ALTER TABLE ' . $this->db->escapeIdentifiers('bsc_versions')
                . ' ADD KEY ' . $this->db->escapeIdentifiers('lineage_root_id')
                . ' (' . $this->db->escapeIdentifiers('lineage_root_id') . ')'
            );
        }
    }

    public function down(): void
    {
        if ($this->indexExists('bsc_versions', 'lineage_root_id')) {
            $this->forge->dropKey('lineage_root_id');
        }

        if (in_array('lineage_root_id', $this->db->getFieldNames('bsc_versions'), true)) {
            $this->forge->dropColumn('bsc_versions', 'lineage_root_id');
        }
    }

    /**
     * Points every version at the first version of its own chain.
     *
     * The walk is iterative and depth-guarded so a corrupt or circular
     * parent reference can never spin forever.
     */
    private function backfillLineageRoots(): void
    {
        $rows = $this->db->table('bsc_versions')
            ->select('id, parent_version_id')
            ->get()
            ->getResultArray();

        $parents = [];
        foreach ($rows as $row) {
            $parents[(int) $row['id']] = $row['parent_version_id'] === null
                ? null
                : (int) $row['parent_version_id'];
        }

        foreach (array_keys($parents) as $id) {
            $root     = $id;
            $seen     = [];
            $attempts = 0;

            while ($parents[$root] !== null && $attempts < 100) {
                if (isset($seen[$root])) {
                    break; // circular reference — stop at the last safe node
                }

                $seen[$root] = true;
                $root        = $parents[$root];
                $attempts++;
            }

            $this->db->table('bsc_versions')
                ->where('id', $id)
                ->update(['lineage_root_id' => $root]);
        }
    }

    /** Checks the real index list, not the column metadata. */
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
}
