<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Seeds;

use CodeIgniter\Database\Seeder;
use RuntimeException;

/** Seeds standard truck, trailer, and spare tire positions without duplicating data. */
final class TirePositionSeeder extends Seeder
{
    /** @var list<array{asset: string, code: string, axle: string, side: ?string}> */
    private const POSITIONS = [
        ['asset' => 'truck', 'code' => '1-1L', 'axle' => 'steering', 'side' => 'left'],
        ['asset' => 'truck', 'code' => '1-2R', 'axle' => 'steering', 'side' => 'right'],
        ['asset' => 'truck', 'code' => '2-1L', 'axle' => 'drive', 'side' => 'left'],
        ['asset' => 'truck', 'code' => '2-2L', 'axle' => 'drive', 'side' => 'left'],
        ['asset' => 'truck', 'code' => '3-1R', 'axle' => 'drive', 'side' => 'right'],
        ['asset' => 'truck', 'code' => '3-2R', 'axle' => 'drive', 'side' => 'right'],
        ['asset' => 'truck', 'code' => '4-1L', 'axle' => 'drive', 'side' => 'left'],
        ['asset' => 'truck', 'code' => '4-2L', 'axle' => 'drive', 'side' => 'left'],
        ['asset' => 'truck', 'code' => '5-1R', 'axle' => 'drive', 'side' => 'right'],
        ['asset' => 'truck', 'code' => '5-2R', 'axle' => 'drive', 'side' => 'right'],
        ['asset' => 'trailer', 'code' => '6-1L', 'axle' => 'trailer', 'side' => 'left'],
        ['asset' => 'trailer', 'code' => '6-2L', 'axle' => 'trailer', 'side' => 'left'],
        ['asset' => 'trailer', 'code' => '7-1R', 'axle' => 'trailer', 'side' => 'right'],
        ['asset' => 'trailer', 'code' => '7-2R', 'axle' => 'trailer', 'side' => 'right'],
        ['asset' => 'trailer', 'code' => '8-1L', 'axle' => 'trailer', 'side' => 'left'],
        ['asset' => 'trailer', 'code' => '8-2L', 'axle' => 'trailer', 'side' => 'left'],
        ['asset' => 'trailer', 'code' => '9-1R', 'axle' => 'trailer', 'side' => 'right'],
        ['asset' => 'trailer', 'code' => '9-2R', 'axle' => 'trailer', 'side' => 'right'],
        ['asset' => 'trailer', 'code' => '10-1L', 'axle' => 'trailer', 'side' => 'left'],
        ['asset' => 'trailer', 'code' => '10-2L', 'axle' => 'trailer', 'side' => 'left'],
        ['asset' => 'trailer', 'code' => '11-1R', 'axle' => 'trailer', 'side' => 'right'],
        ['asset' => 'trailer', 'code' => '11-2R', 'axle' => 'trailer', 'side' => 'right'],
        ['asset' => 'spare', 'code' => 'SPARE-TRUCK', 'axle' => 'spare', 'side' => null],
        ['asset' => 'spare', 'code' => 'SPARE-TRAILER', 'axle' => 'spare', 'side' => null],
    ];

    public function run(): void
    {
        if (! $this->db->tableExists('tire_positions')) {
            throw new RuntimeException('The tire_positions table is missing. Run "php spark migrate --all" before this seeder.');
        }

        foreach (self::POSITIONS as $position) {
            $existing = $this->db->table('tire_positions')
                ->where('asset_type', $position['asset'])
                ->where('position_code', $position['code'])
                ->get()->getRowArray();

            if ($existing !== null) {
                if (! empty($existing['deleted_at'])) {
                    $this->db->table('tire_positions')->where('id', $existing['id'])->update([
                        'is_active' => 1,
                        'deleted_at' => null,
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);
                }
                continue;
            }

            $sideName = $position['side'] === null ? 'spare' : ucfirst($position['side']);

            $this->db->table('tire_positions')->insert([
                'hash_id'       => bin2hex(random_bytes(10)),
                'asset_type'    => $position['asset'],
                'position_code' => $position['code'],
                'axle_type'     => $position['axle'],
                'side'          => $position['side'],
                'description'   => sprintf('%s %s-axle, %s-side tire position.', ucfirst($position['asset']), $position['axle'], $sideName),
                'is_active'     => 1,
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ]);
        }
    }
}
