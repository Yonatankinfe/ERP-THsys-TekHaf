<?php

declare(strict_types=1);

namespace App\Modules\Tire\Models;

use App\Modules\Tire\Entities\TireBrand;
use CodeIgniter\Model;

/** Data access for tire brands. */
class TireBrandsModel extends Model
{
    protected $table          = 'tire_brands';
    protected $primaryKey     = 'id';
    protected $returnType     = TireBrand::class;
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';
    protected $allowedFields  = [
        'hash_id',
        'brand_name',
        'description',
        'category_id',
        'truck_limit_km',
        'total_life_km',
        'is_active',
        'remarks',
        'created_by',
        'updated_by',
    ];

    public function findByHashId(string $hashId): ?TireBrand
    {
        return $hashId === '' ? null : $this->where('hash_id', $hashId)->first();
    }

    public function generateUniqueHashId(): string
    {
        do {
            $hashId = bin2hex(random_bytes(10));
        } while ($this->db->table($this->table)->where('hash_id', $hashId)->countAllResults() > 0);

        return $hashId;
    }

    /** @return list<TireBrand> */
    public function getAllOrdered(): array
    {
        return $this->builder()
            ->select('tire_brands.*, tire_brand_categories.category_name, tire_brand_categories.policy_basis')
            ->join('tire_brand_categories', 'tire_brand_categories.id = tire_brands.category_id', 'inner')
            ->where('tire_brands.deleted_at', null)
            ->orderBy('tire_brands.brand_name', 'ASC')
            ->get()
            ->getResult($this->returnType);
    }

    public function brandNameExists(string $name, ?int $exceptId = null): bool
    {
        $builder = $this->db->table($this->table)->select('id')->where('brand_name', $name);
        if ($exceptId !== null) {
            $builder->where('id !=', $exceptId);
        }

        return $builder->get()->getRow() !== null;
    }
}
