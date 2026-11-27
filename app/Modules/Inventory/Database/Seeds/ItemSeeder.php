<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Seeder: ItemSeeder
 *
 * Seeds 52 realistic engineering / industrial items into the `items` table.
 * Safe to re-run: uses upsert by `code` so existing rows are updated, not duplicated.
 */
class ItemSeeder extends Seeder
{
    public function run(): void
    {
        if (! $this->db->tableExists('items')) {
            throw new \RuntimeException('The `items` table does not exist. Run migrations first.');
        }

        $now = date('Y-m-d H:i:s');

        // ---------------------------------------------------------
        // Item catalogue: [code, title, category_type, price, cost, qty, min_stock, uom, part_number]
        // ---------------------------------------------------------
        $catalogue = [
            // --- Fasteners (10) ---
            ['FST-0001', 'Hex Bolt M8 x 40mm Grade 8.8 Zinc Plated',   'Fasteners', 1.20,  0.75,  5000, 500, 'pcs', 'HB-M8-40-88'],
            ['FST-0002', 'Hex Bolt M10 x 60mm Grade 8.8 Zinc Plated',  'Fasteners', 2.10,  1.30,  4200, 500, 'pcs', 'HB-M10-60-88'],
            ['FST-0003', 'Hex Nut M8 Zinc Plated DIN 934',             'Fasteners', 0.35,  0.18,  8000, 800, 'pcs', 'HN-M8-DIN934'],
            ['FST-0004', 'Hex Nut M10 Zinc Plated DIN 934',            'Fasteners', 0.55,  0.28,  6500, 800, 'pcs', 'HN-M10-DIN934'],
            ['FST-0005', 'Flat Washer M8 Stainless Steel 304',         'Fasteners', 0.25,  0.12, 12000, 1000, 'pcs', 'FW-M8-SS304'],
            ['FST-0006', 'Flat Washer M10 Stainless Steel 304',        'Fasteners', 0.40,  0.20,  9000, 1000, 'pcs', 'FW-M10-SS304'],
            ['FST-0007', 'Spring Washer M8 Zinc Plated DIN 127',       'Fasteners', 0.30,  0.15,  7000, 700, 'pcs', 'SW-M8-DIN127'],
            ['FST-0008', 'Socket Head Cap Screw M6 x 25mm Grade 12.9', 'Fasteners', 1.85,  1.10,  3000, 400, 'pcs', 'SHCS-M6-25'],
            ['FST-0009', 'Socket Head Cap Screw M8 x 30mm Grade 12.9', 'Fasteners', 2.60,  1.65,  2600, 400, 'pcs', 'SHCS-M8-30'],
            ['FST-0010', 'Anchor Bolt M12 x 150mm Galvanized',         'Fasteners', 8.50,  5.40,   800, 100, 'pcs', 'AB-M12-150'],

            // --- Bearings (6) ---
            ['BRG-0001', 'Deep Groove Ball Bearing 6205-2RS SKF',      'Bearings',  28.50, 18.00,  450,  50, 'pcs', '6205-2RS'],
            ['BRG-0002', 'Deep Groove Ball Bearing 6206-2RS SKF',      'Bearings',  34.00, 22.00,  380,  50, 'pcs', '6206-2RS'],
            ['BRG-0003', 'Tapered Roller Bearing 30206 NSK',           'Bearings',  62.00, 42.00,  210,  30, 'pcs', '30206'],
            ['BRG-0004', 'Pillow Block Bearing UCP205 FYH',            'Bearings',  55.00, 36.00,  180,  25, 'pcs', 'UCP205'],
            ['BRG-0005', 'Thrust Ball Bearing 51105 SKF',              'Bearings',  78.00, 52.00,   95,  15, 'pcs', '51105'],
            ['BRG-0006', 'Spherical Roller Bearing 22210 EK SKF',      'Bearings', 185.00,125.00,   42,  10, 'pcs', '22210-EK'],

            // --- Electrical (10) ---
            ['ELE-0001', 'MCB 1P 16A 6kA Schneider iC60N',             'Electrical', 42.00, 26.00,  300,  40, 'pcs', 'A9F03116'],
            ['ELE-0002', 'MCB 2P 32A 6kA Schneider iC60N',             'Electrical', 88.00, 56.00,  180,  25, 'pcs', 'A9F03232'],
            ['ELE-0003', 'Contactor 9A 3P 220V AC Schneider LC1D09',   'Electrical', 165.00,105.00,  95,  15, 'pcs', 'LC1D09M7'],
            ['ELE-0004', 'Contactor 25A 3P 220V AC Schneider LC1D25',  'Electrical', 320.00,205.00,  60,  10, 'pcs', 'LC1D25M7'],
            ['ELE-0005', 'Thermal Overload Relay 4-6A Schneider LRD',  'Electrical', 210.00,135.00,  75,  10, 'pcs', 'LRD10'],
            ['ELE-0006', 'Push Button Green 22mm Schneider XB4',       'Electrical', 48.00, 30.00,  220,  30, 'pcs', 'XB4BA31'],
            ['ELE-0007', 'Push Button Red 22mm Schneider XB4',         'Electrical', 48.00, 30.00,  220,  30, 'pcs', 'XB4BA42'],
            ['ELE-0008', 'Emergency Stop 22mm Schneider XB4',          'Electrical', 95.00, 60.00,  120,  20, 'pcs', 'XB4BS8442'],
            ['ELE-0009', 'Pilot Light Green 22mm Schneider XB4',       'Electrical', 55.00, 34.00,  140,  20, 'pcs', 'XB4BV31'],
            ['ELE-0010', 'Terminal Block 2.5mm² Grey Phoenix UK2.5',   'Electrical',  3.20,  1.90, 2000, 300, 'pcs', 'UK2.5'],

            // --- Cables (6) ---
            ['CBL-0001', 'Cable NYY 4x16mm² 0.6/1kV PVC',              'Cables',    28.50, 19.00, 1200, 200, 'm',  'NYY-4X16'],
            ['CBL-0002', 'Cable NYY 4x25mm² 0.6/1kV PVC',              'Cables',    44.00, 30.00,  850, 150, 'm',  'NYY-4X25'],
            ['CBL-0003', 'Cable NYM-J 3x1.5mm² 300/500V',              'Cables',     2.80,  1.70, 3500, 500, 'm',  'NYM-3X1.5'],
            ['CBL-0004', 'Cable NYM-J 3x2.5mm² 300/500V',              'Cables',     4.50,  2.80, 2800, 400, 'm',  'NYM-3X2.5'],
            ['CBL-0005', 'Cable Tray Perforated 100mm x 3m Galv',      'Cables',    62.00, 40.00,  280,  40, 'pcs', 'CT-100-3M'],
            ['CBL-0006', 'Cable Tray Perforated 200mm x 3m Galv',      'Cables',    98.00, 62.00,  160,  30, 'pcs', 'CT-200-3M'],

            // --- Hydraulics (6) ---
            ['HYD-0001', 'Hydraulic Hose SAE100R2 3/8" x 2m',          'Hydraulics', 185.00,120.00,  90,  15, 'pcs', 'H-100R2-38'],
            ['HYD-0002', 'Hydraulic Hose SAE100R2 1/2" x 2m',          'Hydraulics', 245.00,158.00,  70,  12, 'pcs', 'H-100R2-12'],
            ['HYD-0003', 'Hydraulic Quick Coupler 1/2" ISO B',         'Hydraulics', 132.00, 85.00,  130,  20, 'pcs', 'QC-12-ISO-B'],
            ['HYD-0004', 'Hydraulic Cylinder 50x30x300mm Double Acting','Hydraulics', 980.00,640.00,   18,   5, 'pcs', 'HC-50-30-300'],
            ['HYD-0005', 'Hydraulic Filter Element 10 micron Parker',  'Hydraulics',  78.00, 48.00,  220,  30, 'pcs', 'P-FE-10'],
            ['HYD-0006', 'Hydraulic Directional Valve 4/3 1/2" Cetop3','Hydraulics', 385.00,250.00,   45,   8, 'pcs', 'CETOP3-43'],

            // --- Pneumatics (5) ---
            ['PNE-0001', 'Pneumatic Cylinder 32x100mm SMC Double Acting','Pneumatics', 285.00,180.00,   80,  12, 'pcs', 'CQ2B32-100DZ'],
            ['PNE-0002', 'Pneumatic Solenoid Valve 5/2 1/4" 24VDC SMC', 'Pneumatics', 320.00,205.00,   65,  10, 'pcs', 'SY5120-5LZD-01'],
            ['PNE-0003', 'Pneumatic FRL Unit 1/2" SMC AW30',            'Pneumatics', 420.00,275.00,   40,   8, 'pcs', 'AW30-03BG'],
            ['PNE-0004', 'Pneumatic Quick Coupler 1/4" Brass',          'Pneumatics',  28.00, 16.00,  450,  60, 'pcs', 'QC-14-BR'],
            ['PNE-0005', 'Pneumatic PU Tube 8mm OD Blue 100m',          'Pneumatics', 185.00,118.00,  120,  20, 'roll','PU-8-BL-100'],

            // --- Consumables / Tools (9) ---
            ['CNS-0001', 'Cutting Disc 180x3x22mm Metal',               'Consumables', 4.50, 2.50, 1500, 200, 'pcs', 'CD-180-M'],
            ['CNS-0002', 'Grinding Disc 180x6x22mm Metal',              'Consumables', 6.20, 3.60, 1200, 200, 'pcs', 'GD-180-M'],
            ['CNS-0003', 'Welding Electrode E6013 2.5mm 5kg',           'Consumables', 42.00, 26.00,  280,  40, 'box', 'E6013-25'],
            ['CNS-0004', 'Welding Electrode E7018 3.2mm 5kg',           'Consumables', 58.00, 36.00,  210,  30, 'box', 'E7018-32'],
            ['CNS-0005', 'Safety Gloves Leather Heavy Duty',            'Consumables', 12.00,  6.50,  800, 100, 'pair','SG-LTH-HD'],
            ['CNS-0006', 'Safety Goggles Anti-Fog Clear',               'Consumables',  8.50,  4.50,  600,  80, 'pcs', 'SGN-CL-AF'],
            ['CNS-0007', 'Angle Grinder 230mm 2400W Bosch',             'Tools',      680.00,440.00,   25,   4, 'pcs', 'GWS24-230'],
            ['CNS-0008', 'Impact Drill 13mm 850W Bosch',                'Tools',      420.00,275.00,   35,   5, 'pcs', 'GSB13RE'],
            ['CNS-0009', 'Digital Multimeter Fluke 117',                'Tools',      780.00,510.00,   18,   3, 'pcs', 'FLUKE-117'],
        ];

        // Map category_type => category_id (stable pseudo-ids until a real categories table is linked)
        $categoryMap = [
            'Fasteners'   => 10,
            'Bearings'    => 20,
            'Electrical'  => 30,
            'Cables'      => 40,
            'Hydraulics'  => 50,
            'Pneumatics'  => 60,
            'Consumables' => 70,
            'Tools'       => 80,
        ];

        $rows = [];
        foreach ($catalogue as $i => [$code, $title, $type, $price, $cost, $qty, $minStock, $uom, $partNo]) {
            $rows[] = [
                'hash_id'                    => bin2hex(random_bytes(16)),
                'account_id'                 => 1,
                'user_id'                    => 1,
                'category_id'                => $categoryMap[$type] ?? 0,
                'category_type'              => $type,
                'brand_id'                   => null,
                'vendor_id'                  => 1,
                'alternate_vendor_id'        => null,
                'country_id'                 => 1,
                'code'                       => $code,
                'title'                      => $title,
                'description'                => $title,
                'opening_balance'            => $qty,
                'current_quantity'           => $qty,
                'quantity'                   => $qty,
                'weighted_average_cost'      => number_format((float) $cost, 2, '.', ''),
                'selling_price'              => number_format((float) $price, 2, '.', ''),
                'price'                      => number_format((float) $price, 2, '.', ''),
                'image'                      => null,
                'item_condition'             => 'new',
                'is_in_active'               => 1,
                'default_tax_rate_id'        => 1,
                'expiry_at'                  => null,
                'minimum_stock'              => $minStock,
                'reorder_quantity'           => $minStock * 2,
                'part_number'                => $partNo,
                'type'                       => 'stock_item',
                'location'                   => 'Aisle ' . chr(65 + ($i % 6)) . '-Rack ' . (($i % 8) + 1),
                'stocking_unit_measurement'  => $uom,
                'substitution'               => null,
                'notes'                      => null,
                'slug'                       => strtolower($code),
                'manufacturer_id'            => null,
                'manufacturer_name'          => $this->manufacturerFor($type),
                'model_year'                 => (string) (2023 + ($i % 3)),
                'model_number'               => $partNo,
                'updated_by'                 => 1,
                'usage_count'                => 0,
                'last_used_date'             => null,
                'created_at'                 => $now,
                'updated_at'                 => $now,
                'deleted_at'                 => null,
            ];
        }

        // Upsert by `code` so re-runs don't duplicate
        foreach ($rows as $row) {
            $existing = $this->db->table('items')
                ->select('id')
                ->where('code', $row['code'])
                ->get()
                ->getRowArray();

            if ($existing) {
                $row['updated_at'] = $now;
                $this->db->table('items')->where('id', (int) $existing['id'])->update($row);
            } else {
                $this->db->table('items')->insert($row);
            }
        }

        $count = $this->db->table('items')->countAllResults();
        echo "InventoryItemsSeeder: seeded " . count($rows) . " rows (total in items: {$count}).\n";
    }

    private function manufacturerFor(string $category): string
    {
        return match ($category) {
            'Fasteners'   => 'Würth',
            'Bearings'    => 'SKF',
            'Electrical'  => 'Schneider Electric',
            'Cables'      => 'Prysmian',
            'Hydraulics'  => 'Parker Hannifin',
            'Pneumatics'  => 'SMC',
            'Consumables' => 'Bosch',
            'Tools'       => 'Bosch',
            default       => 'Generic',
        };
    }
}