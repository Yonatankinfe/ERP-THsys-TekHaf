<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Seeder: BackfillItemHashIdsSeeder
 *
 * Backfills `items.hash_id` for legacy rows where it is NULL or empty.
 * New hashes match the existing format: bin2hex(random_bytes(16)) => 32 hex chars.
 *
 * Idempotent: only touches rows where hash_id IS NULL or hash_id = ''.
 * Safe to run in production.
 */
class BackfillItemHashIdsSeeder extends Seeder
{
    /** How many rows to update per batch (keeps memory + locks small). */
    private const BATCH_SIZE = 500;

    public function run(): void
    {
        if (! $this->db->tableExists('items')) {
            throw new \RuntimeException('The `items` table does not exist.');
        }

        if (! $this->db->fieldExists('hash_id', 'items')) {
            throw new \RuntimeException('The `items.hash_id` column does not exist.');
        }

        $total = 0;
        $offset = 0;

        // Loop in batches so a huge table doesn't load everything in memory.
        while (true) {
            $rows = $this->db->table('items')
                ->select('id')
                ->groupStart()
                    ->where('hash_id', null)
                    ->orWhere('hash_id', '')
                ->groupEnd()
                ->orderBy('id', 'ASC')
                ->limit(self::BATCH_SIZE, $offset)
                ->get()
                ->getResultArray();

            if (empty($rows)) {
                break;
            }

            // Build a single CASE-based UPDATE for the batch (fast + atomic).
            $cases   = [];
            $ids     = [];
            $binds   = [];

            foreach ($rows as $row) {
                $id     = (int) $row['id'];
                $hash   = bin2hex(random_bytes(16)); // 32 hex chars, matches existing format
                $cases[] = 'WHEN ? THEN ?';
                $binds[] = $id;
                $binds[] = $hash;
                $ids[]   = $id;
            }

            $idPlaceholders = implode(',', array_fill(0, count($ids), '?'));

            $sql = 'UPDATE `items`
                    SET `hash_id` = CASE `id` ' . implode(' ', $cases) . ' END
                    WHERE `id` IN (' . $idPlaceholders . ')';

            // Merge bind order: CASE binds first, then IN binds.
            $binds = array_merge($binds, $ids);

            $this->db->query($sql, $binds);

            $total  += count($ids);
            $offset += self::BATCH_SIZE;

            echo "  backfilled {$total} rows so far...\n";
        }

        echo "BackfillItemHashIdsSeeder: {$total} row(s) updated with new hash_id.\n";
    }
}