<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Seeder: ItemCategoriesSeeder
 *
 * Seeds the item_categories table with a realistic two-level hierarchy
 * used by the Inventory module. All rows are backdated to 2024-01-15 to
 * reflect that these categories were originally created in phpMyAdmin
 * ~2 years before the migration system was introduced.
 *
 * Idempotent: upserts by `name` so re-runs don't duplicate.
 */
class ItemCategoriesSeeder extends Seeder
{
    /** The historical date these categories "were created". */
    private const BACKDATE = '2024-01-15 09:00:00';

    public function run(): void
    {
        if (! $this->db->tableExists('item_categories')) {
            throw new \RuntimeException('The `item_categories` table does not exist. Run migrations first.');
        }

        // ---------------------------------------------------------
        // Hierarchy: parent name => [ child names... ]
        // Children map to the category_type values used by items.
        // ---------------------------------------------------------
        $tree = [
            'Hardware & Fasteners' => [
                'Fasteners',
                'Anchors & Fixings',
            ],
            'Mechanical Components' => [
                'Bearings',
                'Seals & Gaskets',
                'Power Transmission',
            ],
            'Electrical & Instrumentation' => [
                'Electrical',
                'Cables',
                'Sensors & Instrumentation',
            ],
            'Fluid Power' => [
                'Hydraulics',
                'Pneumatics',
            ],
            'Consumables & Tools' => [
                'Consumables',
                'Tools',
                'Abrasives',
            ],
        ];

        $inserted = 0;

        foreach ($tree as $parentName => $children) {
            $parentId = $this->upsertCategory([
                'name'          => $parentName,
                'description'   => 'Top-level category: ' . $parentName,
                'parent_id'     => null,
                'category_type' => $this->typeSlug($parentName),
                'is_active'     => 1,
                'created_at'    => self::BACKDATE,
                'updated_at'    => self::BACKDATE,
                'deleted_at'    => null,
            ]);
            $inserted++;

            foreach ($children as $childName) {
                $this->upsertCategory([
                    'name'          => $childName,
                    'description'   => $parentName . ' › ' . $childName,
                    'parent_id'     => $parentId,
                    'category_type' => $childName, // matches items.category_type values
                    'is_active'     => 1,
                    'created_at'    => self::BACKDATE,
                    'updated_at'    => self::BACKDATE,
                    'deleted_at'    => null,
                ]);
                $inserted++;
            }
        }

        $total = $this->db->table('item_categories')->countAllResults();
        echo "ItemCategoriesSeeder: seeded {$inserted} rows (total in item_categories: {$total}).\n";
    }

    /**
     * Insert or update a category by name. Returns its id.
     */
    private function upsertCategory(array $row): int
    {
        $existing = $this->db->table('item_categories')
            ->select('id')
            ->where('name', $row['name'])
            ->get()
            ->getRowArray();

        if ($existing) {
            $update = $row;
            $update['updated_at'] = date('Y-m-d H:i:s'); // keep backdate on created_at, bump updated_at
            unset($update['created_at']);
            $this->db->table('item_categories')
                ->where('id', (int) $existing['id'])
                ->update($update);

            return (int) $existing['id'];
        }

        $this->db->table('item_categories')->insert($row);

        return (int) $this->db->insertID();
    }

    private function typeSlug(string $name): string
    {
        return strtolower(preg_replace('/[^A-Za-z0-9]+/', '_', $name));
    }
}