<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Seeds;

use App\Modules\Items\Models\ItemModel;
use CodeIgniter\Database\Seeder;
use RuntimeException;
use Throwable;

/** Adds sample tire masters, linked inventory items, specifications, and approved service locations. */
final class TireMasterDataSeeder extends Seeder
{
    private const CATEGORIES = [
        [
            'name' => 'Premium',
            'basis' => 'premium',
            'remarks' => 'Premium brands such as Bridgestone, Michelin, and Pirelli. Limits follow the active Tire Policy.',
        ],
        [
            'name' => 'China',
            'basis' => 'china',
            'remarks' => 'China brands such as Westlake, Horizon, and Triangle. Limits follow the active Tire Policy.',
        ],
        [
            'name' => 'Custom',
            'basis' => 'custom',
            'remarks' => 'Other or custom brands. Define life limits for each brand as needed.',
        ],
    ];

    private const BRANDS = [
        ['name' => 'Bridgestone', 'category' => 'Premium', 'description' => 'Premium truck tire brand. Uses Premium category limits.'],
        ['name' => 'Michelin', 'category' => 'Premium', 'description' => 'Premium truck tire brand. Uses Premium category limits.'],
        ['name' => 'Pirelli', 'category' => 'Premium', 'description' => 'Premium truck tire brand. Uses Premium category limits.'],
        ['name' => 'Westlake', 'category' => 'China', 'description' => 'China truck tire brand. Uses China category limits.'],
        ['name' => 'Horizon', 'category' => 'China', 'description' => 'China truck tire brand. Uses China category limits.'],
        ['name' => 'Triangle', 'category' => 'China', 'description' => 'China truck tire brand. Uses China category limits.'],
        ['name' => 'Other', 'category' => 'Custom', 'description' => 'Other or custom tire brand. Set life limits for this brand as needed.'],
    ];

    private const SERVICE_LOCATIONS = [
        [
            'code' => 'TSL-AA-01',
            'name' => 'Addis Ababa Central Garage',
            'location' => 'Addis Ababa',
            'remarks' => 'Reference TSL-AA-01. Main tire replacement, inspection, and rotation service location.',
        ],
        [
            'code' => 'TSL-DD-01',
            'name' => 'Dire Dawa Garage',
            'location' => 'Dire Dawa',
            'remarks' => 'Reference TSL-DD-01. Tire replacement, inspection, and rotation service location.',
        ],
        [
            'code' => 'TSL-DC-01',
            'name' => 'Decheto Garage',
            'location' => 'Decheto',
            'remarks' => 'Reference TSL-DC-01. Tire replacement, inspection, and rotation service location.',
        ],
    ];

    /** @var list<array{code: string, brand: string, ply: int, pattern: string, axles: list<string>, distance: int, details: string}> */
    private const SPECIFICATIONS = [
        ['code' => 'BST-1200R20-20PR-RIB', 'brand' => 'Bridgestone', 'ply' => 20, 'pattern' => 'Rib', 'axles' => ['steering'], 'distance' => 100000, 'details' => 'Rib tire for steering axle.'],
        ['code' => 'BST-1200R20-22PR-LUG', 'brand' => 'Bridgestone', 'ply' => 22, 'pattern' => 'Lug', 'axles' => ['drive'], 'distance' => 110000, 'details' => 'Lug tire for drive axle.'],
        ['code' => 'BST-1200R20-24PR-CPLX', 'brand' => 'Bridgestone', 'ply' => 24, 'pattern' => 'Complex', 'axles' => ['drive', 'trailer'], 'distance' => 110000, 'details' => 'Complex pattern tire for drive and trailer axles.'],
        ['code' => 'MCH-1200R20-20PR-RIB', 'brand' => 'Michelin', 'ply' => 20, 'pattern' => 'Rib', 'axles' => ['steering'], 'distance' => 100000, 'details' => 'Rib tire for steering axle.'],
        ['code' => 'MCH-1200R20-22PR-LUG', 'brand' => 'Michelin', 'ply' => 22, 'pattern' => 'Lug', 'axles' => ['drive'], 'distance' => 110000, 'details' => 'Lug tire for drive axle.'],
        ['code' => 'PRL-1200R20-18PR-RIB', 'brand' => 'Pirelli', 'ply' => 18, 'pattern' => 'Rib', 'axles' => ['steering'], 'distance' => 90000, 'details' => 'Rib tire for steering axle.'],
        ['code' => 'PRL-1200R20-20PR-LUG', 'brand' => 'Pirelli', 'ply' => 20, 'pattern' => 'Lug', 'axles' => ['drive'], 'distance' => 100000, 'details' => 'Lug tire for drive axle.'],
        ['code' => 'WST-1200R20-18PR-RIB', 'brand' => 'Westlake', 'ply' => 18, 'pattern' => 'Rib', 'axles' => ['steering'], 'distance' => 75000, 'details' => 'Rib tire for steering axle.'],
        ['code' => 'WST-1200R20-20PR-LUG', 'brand' => 'Westlake', 'ply' => 20, 'pattern' => 'Lug', 'axles' => ['drive'], 'distance' => 80000, 'details' => 'Lug tire for drive axle.'],
        ['code' => 'HRZ-1200R20-20PR-CPLX', 'brand' => 'Horizon', 'ply' => 20, 'pattern' => 'Complex', 'axles' => ['drive', 'trailer'], 'distance' => 80000, 'details' => 'Complex pattern tire for drive and trailer axles.'],
        ['code' => 'HRZ-1200R20-22PR-LUG', 'brand' => 'Horizon', 'ply' => 22, 'pattern' => 'Lug', 'axles' => ['drive'], 'distance' => 80000, 'details' => 'Lug tire for drive axle.'],
        ['code' => 'TRG-1200R20-18PR-RIB', 'brand' => 'Triangle', 'ply' => 18, 'pattern' => 'Rib', 'axles' => ['steering'], 'distance' => 75000, 'details' => 'Rib tire for steering axle.'],
        ['code' => 'TRG-1200R20-20PR-LUG', 'brand' => 'Triangle', 'ply' => 20, 'pattern' => 'Lug', 'axles' => ['drive'], 'distance' => 80000, 'details' => 'Lug tire for drive axle.'],
        ['code' => 'OTH-1200R20-20PR-CPLX', 'brand' => 'Other', 'ply' => 20, 'pattern' => 'Complex', 'axles' => ['trailer'], 'distance' => 75000, 'details' => 'Complex pattern tire for trailer use.'],
    ];

    public function run(): void
    {
        foreach (['tire_brand_categories', 'tire_brands', 'tire_specifications', 'tire_service_locations'] as $table) {
            if (! $this->db->tableExists($table)) {
                throw new RuntimeException(sprintf('The %s table is missing. Run the Tire migrations before this seeder.', $table));
            }
        }
        if (! $this->db->tableExists('items')) {
            throw new RuntimeException('The inventory items table is missing. Initialize the Items module before seeding Tire Master data.');
        }
        if (! $this->db->fieldExists('item_id', 'tire_specifications')) {
            throw new RuntimeException('Tire specifications are missing the item link. Run the Tire specification item migration before this seeder.');
        }

        $now = date('Y-m-d H:i:s');
        $this->db->transBegin();

        try {
            $categoryIds = $this->seedCategories($now);
            $brandIds = $this->seedBrands($categoryIds, $now);
            $this->seedServiceLocations($now);
            $this->seedSpecifications($brandIds, $now);

            if (! $this->db->transStatus()) {
                throw new RuntimeException('Tire sample master data could not be seeded.');
            }

            $this->db->transCommit();
        } catch (Throwable $exception) {
            $this->db->transRollback();
            throw $exception;
        }
    }

    /** @return array<string, int> */
    private function seedCategories(string $now): array
    {
        $ids = [];
        foreach (self::CATEGORIES as $category) {
            $ids[$category['name']] = $this->insertNamedRow(
                'tire_brand_categories',
                'category_name',
                $category['name'],
                [
                    'category_name' => $category['name'],
                    'policy_basis' => $category['basis'],
                    'truck_limit_km' => null,
                    'total_life_km' => null,
                    'remarks' => $category['remarks'],
                    'is_active' => 1,
                ],
                $now
            );
        }

        return $ids;
    }

    /** @param array<string, int> $categoryIds
     *  @return array<string, int>
     */
    private function seedBrands(array $categoryIds, string $now): array
    {
        $ids = [];
        foreach (self::BRANDS as $brand) {
            if (! isset($categoryIds[$brand['category']])) {
                throw new RuntimeException(sprintf('Seed category %s is missing.', $brand['category']));
            }

            $ids[$brand['name']] = $this->insertNamedRow(
                'tire_brands',
                'brand_name',
                $brand['name'],
                [
                    'brand_name' => $brand['name'],
                    'category_id' => $categoryIds[$brand['category']],
                    'truck_limit_km' => null,
                    'total_life_km' => null,
                    'is_active' => 1,
                    'description' => $brand['description'],
                ],
                $now
            );
        }

        return $ids;
    }

    private function seedServiceLocations(string $now): void
    {
        foreach (self::SERVICE_LOCATIONS as $location) {
            $this->insertNamedRow(
                'tire_service_locations',
                'branch_name',
                $location['name'],
                [
                    'branch_name' => $location['name'],
                    'location' => $location['location'],
                    'is_tire_service_point' => 1,
                    'is_active' => 1,
                    'remarks' => $location['remarks'],
                ],
                $now
            );
        }
    }

    /** @param array<string, int> $brandIds */
    private function seedSpecifications(array $brandIds, string $now): void
    {
        foreach (self::SPECIFICATIONS as $specification) {
            if (! isset($brandIds[$specification['brand']])) {
                throw new RuntimeException(sprintf('Seed brand %s is missing.', $specification['brand']));
            }

            $existing = $this->db->table('tire_specifications')
                ->select('id, item_id')
                ->where('brand_id', $brandIds[$specification['brand']])
                ->where('tire_size', '12.00 x R20')
                ->where('ply_rating', $specification['ply'])
                ->where('pattern', $specification['pattern'])
                ->get()
                ->getRowArray();

            if ($existing !== null) {
                if ((int) ($existing['item_id'] ?? 0) <= 0) {
                    $itemId = $this->ensureInventoryItem($specification, $now);
                    $this->db->table('tire_specifications')->where('id', $existing['id'])->update([
                        'item_id' => $itemId,
                        'updated_at' => $now,
                    ]);
                }

                continue;
            }

            $itemId = $this->ensureInventoryItem($specification, $now);

            $this->db->table('tire_specifications')->insert([
                'hash_id' => $this->uniqueHashId('tire_specifications'),
                'brand_id' => $brandIds[$specification['brand']],
                'item_id' => $itemId,
                'description' => $specification['code'] . ' — ' . $specification['details'],
                'tire_size' => '12.00 x R20',
                'ply_rating' => $specification['ply'],
                'pattern' => $specification['pattern'],
                'suitable_axle_types' => implode(',', $specification['axles']),
                'tube_type' => 'tube',
                'standard_pressure' => 8.5,
                'expected_distance_km' => $specification['distance'],
                'minimum_truck_tread_mm' => 3.0,
                'minimum_trailer_tread_mm' => 1.6,
                'is_active' => 1,
                'created_by' => null,
                'updated_by' => null,
                'created_at' => $now,
                'updated_at' => $now,
                'deleted_at' => null,
            ]);
        }
    }

    /** Creates a zero-stock tire catalog item for each seeded specification. */
    private function ensureInventoryItem(array $specification, string $now): int
    {
        $code = 'TIRE-' . strtoupper($specification['code']);
        $existing = $this->db->table('items')->where('code', $code)->get()->getRowArray();
        if ($existing !== null) {
            if (strtolower((string) ($existing['category_type'] ?? '')) !== 'tyre'
                || (int) ($existing['is_in_active'] ?? 0) !== 1
                || ! empty($existing['deleted_at'])) {
                throw new RuntimeException(sprintf('Inventory item %s exists but is not an active tire item.', $code));
            }

            return (int) $existing['id'];
        }

        $itemModel = model(ItemModel::class);
        $hashId = $itemModel->generateUniqueHashId();
        $title = sprintf('%s 12.00 x R20 %d PR %s', $specification['brand'], $specification['ply'], $specification['pattern']);
        $inserted = $itemModel->insert([
            'hash_id' => $hashId,
            'slug' => $hashId,
            'code' => $code,
            'title' => $title,
            'description' => 'Inventory catalog item for the linked tire specification.',
            'category_id' => 0,
            'category_type' => 'tyre',
            'type' => 'stock_item',
            'price' => 0,
            'selling_price' => 0,
            'opening_balance' => 0,
            'current_quantity' => 0,
            'quantity' => 0,
            'weighted_average_cost' => 0,
            'stocking_unit_measurement' => 'PCS',
            'default_tax_rate_id' => 2,
            'is_in_active' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $itemId = is_numeric($inserted) ? (int) $inserted : (int) $itemModel->getInsertID();
        if (! $inserted || $itemId <= 0) {
            throw new RuntimeException(sprintf(
                'Could not create the inventory item for %s: %s',
                $title,
                implode(' ', $itemModel->errors())
            ));
        }

        return $itemId;
    }

    /** Inserts a named master row only if it does not already exist. */
    private function insertNamedRow(string $table, string $uniqueField, string $name, array $data, string $now): int
    {
        $existing = $this->db->table($table)
            ->where($uniqueField, $name)
            ->get()
            ->getRowArray();

        if ($existing !== null) {
            if (! empty($existing['deleted_at'])) {
                throw new RuntimeException(sprintf('The sample %s "%s" is soft-deleted. Restore it before reseeding.', $table, $name));
            }

            return (int) $existing['id'];
        }

        $data += [
            'hash_id' => $this->uniqueHashId($table),
            'created_by' => null,
            'updated_by' => null,
            'created_at' => $now,
            'updated_at' => $now,
            'deleted_at' => null,
        ];

        $this->db->table($table)->insert($data);

        return (int) $this->db->insertID();
    }

    private function uniqueHashId(string $table): string
    {
        do {
            $hashId = bin2hex(random_bytes(10));
        } while ($this->db->table($table)->where('hash_id', $hashId)->countAllResults() > 0);

        return $hashId;
    }
}
