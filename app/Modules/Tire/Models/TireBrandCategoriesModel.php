<?php

declare(strict_types=1);

namespace App\Modules\Tire\Models;

use App\Modules\Tire\Entities\TireBrandCategory;
use CodeIgniter\Model;

/** Data access for configurable tire brand categories. */
class TireBrandCategoriesModel extends Model
{
    protected $table          = 'tire_brand_categories';
    protected $primaryKey     = 'id';
    protected $returnType     = TireBrandCategory::class;
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';
    protected $allowedFields  = [
        'hash_id',
        'category_name',
        'policy_basis',
        'truck_limit_km',
        'total_life_km',
        'remarks',
        'is_active',
        'created_by',
        'updated_by',
    ];

    public function findByHashId(string $hashId): ?TireBrandCategory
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

    /** @return list<TireBrandCategory> */
    public function getAllOrdered(): array
    {
        return $this->orderBy('category_name', 'ASC')->findAll();
    }

    /** @return list<TireBrandCategory> */
    public function getActive(?string $includeHashId = null): array
    {
        $builder = $this->where('is_active', 1);
        if ($includeHashId !== null && $includeHashId !== '') {
            $builder->orWhere('hash_id', $includeHashId);
        }

        return $builder->orderBy('category_name', 'ASC')->findAll();
    }

    public function categoryNameExists(string $name, ?int $exceptId = null): bool
    {
        $builder = $this->db->table($this->table)->select('id')->where('category_name', $name);
        if ($exceptId !== null) {
            $builder->where('id !=', $exceptId);
        }

        return $builder->get()->getRow() !== null;
    }

    public function hasBrands(int $categoryId): bool
    {
        return $this->db->table('tire_brands')
            ->where('category_id', $categoryId)
            ->where('deleted_at', null)
            ->countAllResults() > 0;
    }
}
