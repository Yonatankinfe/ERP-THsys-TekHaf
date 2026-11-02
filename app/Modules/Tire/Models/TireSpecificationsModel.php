<?php

declare(strict_types=1);

namespace App\Modules\Tire\Models;

use App\Modules\Tire\Entities\TireType;
use CodeIgniter\Model;

/** Data access for tire model specifications. */
class TireTypesModel extends Model
{
    protected $table          = 'tire_types';
    protected $primaryKey     = 'id';
    protected $returnType     = TireType::class;
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';
    protected $allowedFields  = [
        'hash_id',
        'brand_id',
        'description',
        'tire_size',
        'ply_rating',
        'pattern',
        'suitable_axle_types',
        'tube_type',
        'standard_pressure',
        'expected_distance_km',
        'minimum_truck_tread_mm',
        'minimum_trailer_tread_mm',
        'is_active',
        'created_by',
        'updated_by',
    ];

    public function findByHashId(string $hashId): ?TireType
    {
        if ($hashId === '') {
            return null;
        }

        $row = $this->select('tire_types.*, tire_brands.brand_name, tire_brands.hash_id AS brand_hash_id, tire_brands.is_active AS brand_is_active')
            ->join('tire_brands', 'tire_brands.id = tire_types.brand_id', 'left')
            ->where('tire_types.hash_id', $hashId)
            ->where('tire_types.deleted_at', null)
            ->first();

        return $row instanceof TireType ? $row : null;
    }

    public function generateUniqueHashId(): string
    {
        do {
            $hashId = bin2hex(random_bytes(10));
        } while ($this->db->table($this->table)->where('hash_id', $hashId)->countAllResults() > 0);

        return $hashId;
    }

    /** @return list<TireType> */
    public function getAllOrdered(): array
    {
        return $this->builder()
            ->select('tire_types.*, tire_brands.brand_name, tire_brands.hash_id AS brand_hash_id, tire_brands.is_active AS brand_is_active')
            ->join('tire_brands', 'tire_brands.id = tire_types.brand_id', 'left')
            ->where('tire_types.deleted_at', null)
            ->orderBy('tire_brands.brand_name', 'ASC')
            ->orderBy('tire_types.tire_size', 'ASC')
            ->orderBy('tire_types.ply_rating', 'ASC')
            ->orderBy('tire_types.pattern', 'ASC')
            ->get()
            ->getResult($this->returnType);
    }

    /** @return list<TireType> Active types on active brands only. */
    public function getActiveForSelect(): array
    {
        return $this->builder()
            ->select('tire_types.*, tire_brands.brand_name, tire_brands.hash_id AS brand_hash_id, tire_brands.is_active AS brand_is_active')
            ->join('tire_brands', 'tire_brands.id = tire_types.brand_id', 'inner')
            ->where('tire_types.deleted_at', null)
            ->where('tire_types.is_active', 1)
            ->where('tire_brands.deleted_at', null)
            ->where('tire_brands.is_active', 1)
            ->orderBy('tire_brands.brand_name', 'ASC')
            ->orderBy('tire_types.tire_size', 'ASC')
            ->orderBy('tire_types.ply_rating', 'ASC')
            ->orderBy('tire_types.pattern', 'ASC')
            ->get()
            ->getResult($this->returnType);
    }

    public function specificationExists(
        int $brandId,
        string $tireSize,
        int $plyRating,
        string $pattern,
        ?int $exceptId = null
    ): bool {
        $builder = $this->db->table($this->table)
            ->select('id')
            ->where('brand_id', $brandId)
            ->where('tire_size', $tireSize)
            ->where('ply_rating', $plyRating)
            ->where('pattern', $pattern);

        if ($exceptId !== null) {
            $builder->where('id !=', $exceptId);
        }

        return $builder->get()->getRow() !== null;
    }
}
