<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Seeds;

use CodeIgniter\Database\Seeder;
use RuntimeException;

/** Seeds the standard truck axle positions without overwriting configured data. */
final class TirePositionSeeder extends Seeder
{
    /** @var list<array{code: string, axle: int, side: string}> */
    private const POSITIONS = [
        ['code' => '1-1L', 'axle' => 1, 'side' => 'left'],
        ['code' => '1-2R', 'axle' => 1, 'side' => 'right'],
        ['code' => '2-1L', 'axle' => 2, 'side' => 'left'],
        ['code' => '2-2L', 'axle' => 2, 'side' => 'left'],
        ['code' => '3-1R', 'axle' => 3, 'side' => 'right'],
        ['code' => '3-2R', 'axle' => 3, 'side' => 'right'],
        ['code' => '4-1L', 'axle' => 4, 'side' => 'left'],
        ['code' => '4-2L', 'axle' => 4, 'side' => 'left'],
        ['code' => '5-1R', 'axle' => 5, 'side' => 'right'],
        ['code' => '5-2R', 'axle' => 5, 'side' => 'right'],
    ];

    public function run(): void
    {
        if (! $this->db->tableExists('tire_positions')) {
            throw new RuntimeException('The tire_positions table is missing. Run "php spark migrate --all" before this seeder.');
        }

        foreach (self::POSITIONS as $position) {
            $exists = $this->db->table('tire_positions')
                ->where('asset_type', 'truck')
                ->where('position_code', $position['code'])
                ->countAllResults() > 0;

            if ($exists) {
                continue;
            }

            $axleType = $position['axle'] === 1 ? 'steering' : 'drive';
            $sideName = ucfirst($position['side']);

            $this->db->table('tire_positions')->insert([
                'hash_id'       => bin2hex(random_bytes(10)),
                'asset_type'    => 'truck',
                'position_code' => $position['code'],
                'axle_type'     => $axleType,
                'side'          => $position['side'],
                'description'   => sprintf('Truck axle %d, %s-side tire position.', $position['axle'], $sideName),
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ]);
        }
    }
}
