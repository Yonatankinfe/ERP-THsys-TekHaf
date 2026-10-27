<?php

declare(strict_types=1);

namespace App\Modules\Tire\Models;

use App\Modules\Tire\Entities\TirePosition;
use CodeIgniter\Model;

/** Data access for configured tire positions. */
class TirePositionsModel extends Model
{
    protected $table          = 'tire_positions';
    protected $primaryKey     = 'id';
    protected $returnType     = TirePosition::class;
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';
    protected $allowedFields  = [
        'hash_id',
        'asset_type',
        'position_code',
        'axle_type',
        'side',
        'description',
        'is_active',
        'created_by',
        'updated_by',
    ];

    public function findByHashId(string $hashId): ?TirePosition
    {
        if ($hashId === '') {
            return null;
        }

        return $this->where('hash_id', $hashId)->first();
    }

    public function generateUniqueHashId(): string
    {
        do {
            $hashId = bin2hex(random_bytes(10));
        } while ($this->db->table($this->table)->where('hash_id', $hashId)->countAllResults() > 0);

        return $hashId;
    }

    /** @return list<TirePosition> */
    public function getAllOrdered(): array
    {
        return $this->orderBy('asset_type', 'ASC')
            ->orderBy('position_code', 'ASC')
            ->findAll();
    }

    /** @return list<TirePosition> */
    public function getActiveForAsset(string $assetType): array
    {
        return $this->where('asset_type', $assetType)
            ->where('is_active', 1)
            ->orderBy('position_code', 'ASC')
            ->findAll();
    }

    public function positionCodeExists(string $assetType, string $positionCode, ?int $exceptId = null): bool
    {
        $builder = $this->db->table($this->table)
            ->select('id')
            ->where('asset_type', $assetType)
            ->where('position_code', $positionCode);

        if ($exceptId !== null) {
            $builder->where('id !=', $exceptId);
        }

        return $builder->get()->getRow() !== null;
    }
}
