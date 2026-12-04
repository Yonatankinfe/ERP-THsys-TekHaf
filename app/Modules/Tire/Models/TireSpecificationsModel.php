<?php

declare(strict_types=1);

namespace App\Modules\Tire\Models;

use App\Modules\Tire\Entities\TireSpecification;
use CodeIgniter\Model;

/** Data access for tire model specifications. */
class TireSpecificationsModel extends Model
{
    protected $table          = 'tire_specifications';
    protected $primaryKey     = 'id';
    protected $returnType     = TireSpecification::class;
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';
    protected $allowedFields  = [
        'hash_id',
        'brand_id',
        'item_id',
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

    public function findByHashId(string $hashId): ?TireSpecification
    {
        if ($hashId === '') {
            return null;
        }

        $row = $this->select('tire_specifications.*, tire_brands.brand_name, tire_brands.hash_id AS brand_hash_id, tire_brands.is_active AS brand_is_active, items.code AS item_code, items.title AS item_title')
            ->join('tire_brands', 'tire_brands.id = tire_specifications.brand_id', 'left')
            ->join('items', 'items.id = tire_specifications.item_id', 'left')
            ->where('tire_specifications.hash_id', $hashId)
            ->where('tire_specifications.deleted_at', null)
            ->first();

        return $row instanceof TireSpecification ? $row : null;
    }

    public function generateUniqueHashId(): string
    {
        do {
            $hashId = bin2hex(random_bytes(10));
        } while ($this->db->table($this->table)->where('hash_id', $hashId)->countAllResults() > 0);

        return $hashId;
    }

    /** @return list<object> */
    public function getTireInventoryItemOptions(array $categoryNames, array $categoryTypes): array
    {
        return $this->db->table('items')
            ->select('items.id, items.code, items.title, items.is_in_active')
            ->join('item_categories ic', 'ic.id = items.category_id', 'left')
            ->where('items.deleted_at', null)
            ->groupStart()
                ->whereIn('ic.name', $categoryNames)
                ->orWhereIn('items.category_type', $categoryTypes)
            ->groupEnd()
            ->orderBy('items.title', 'ASC')
            ->get()->getResult();
    }

    public function findActiveTireInventoryItem(int $itemId, array $categoryNames, array $categoryTypes): ?object
    {
        return $this->db->table('items')
            ->select('items.id')
            ->join('item_categories ic', 'ic.id = items.category_id', 'left')
            ->where('items.id', $itemId)
            ->where('items.is_in_active', 1)
            ->where('items.deleted_at', null)
            ->groupStart()
                ->whereIn('ic.name', $categoryNames)
                ->orWhereIn('items.category_type', $categoryTypes)
            ->groupEnd()
            ->get()->getRow();
    }

    /** @return list<TireSpecification> */
    public function getAllOrdered(): array
    {
        return $this->builder()
            ->select('tire_specifications.*, tire_brands.brand_name, tire_brands.hash_id AS brand_hash_id, tire_brands.is_active AS brand_is_active, items.code AS item_code, items.title AS item_title')
            ->join('tire_brands', 'tire_brands.id = tire_specifications.brand_id', 'left')
            ->join('items', 'items.id = tire_specifications.item_id', 'left')
            ->where('tire_specifications.deleted_at', null)
            ->orderBy('tire_specifications.item_id', 'DESC')
            ->orderBy('tire_brands.brand_name', 'ASC')
            ->orderBy('tire_specifications.tire_size', 'ASC')
            ->orderBy('tire_specifications.ply_rating', 'ASC')
            ->orderBy('tire_specifications.pattern', 'ASC')
            ->get()
            ->getResult($this->returnType);
    }

    /** @return list<TireSpecification> Active types on active brands only. */
    public function getActiveForSelect(): array
    {
        return $this->builder()
            ->select('tire_specifications.*, tire_brands.brand_name, tire_brands.hash_id AS brand_hash_id, tire_brands.is_active AS brand_is_active, items.code AS item_code, items.title AS item_title')
            ->join('tire_brands', 'tire_brands.id = tire_specifications.brand_id', 'inner')
            ->join('items', 'items.id = tire_specifications.item_id', 'left')
            ->where('tire_specifications.deleted_at', null)
            ->where('tire_specifications.is_active', 1)
            ->where('tire_brands.deleted_at', null)
            ->where('tire_brands.is_active', 1)
            ->orderBy('tire_brands.brand_name', 'ASC')
            ->orderBy('tire_specifications.tire_size', 'ASC')
            ->orderBy('tire_specifications.ply_rating', 'ASC')
            ->orderBy('tire_specifications.pattern', 'ASC')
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
