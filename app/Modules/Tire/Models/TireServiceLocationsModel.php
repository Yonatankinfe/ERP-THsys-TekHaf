<?php

declare(strict_types=1);

namespace App\Modules\Tire\Models;

use App\Modules\Tire\Entities\TireServiceLocation;
use CodeIgniter\Model;

/** Data access for tire-only branch and service location master data. */
class TireServiceLocationsModel extends Model
{
    protected $table          = 'tire_service_locations';
    protected $primaryKey     = 'id';
    protected $returnType     = TireServiceLocation::class;
    protected $useSoftDeletes = true;
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';
    protected $allowedFields  = [
        'hash_id',
        'branch_name',
        'location',
        'is_tire_service_point',
        'is_active',
        'remarks',
        'created_by',
        'updated_by',
    ];

    public function findByHashId(string $hashId): ?TireServiceLocation
    {
        if ($hashId === '') {
            return null;
        }

        return $this->where('hash_id', $hashId)->first();
    }

    public function findSelectableServicePoint(string $hashId): ?TireServiceLocation
    {
        if ($hashId === '') {
            return null;
        }

        return $this->where('hash_id', $hashId)
            ->where('is_active', 1)
            ->where('is_tire_service_point', 1)
            ->first();
    }

    public function generateUniqueHashId(): string
    {
        do {
            $hashId = bin2hex(random_bytes(10));
        } while ($this->db->table($this->table)->where('hash_id', $hashId)->countAllResults() > 0);

        return $hashId;
    }

    /** @return list<TireServiceLocation> */
    public function getAllOrdered(): array
    {
        return $this->orderBy('branch_name', 'ASC')->findAll();
    }

    /** Only active branches approved for tire service can be used in transactions. */
    public function getSelectableServicePoints(): array
    {
        return $this->where('is_active', 1)
            ->where('is_tire_service_point', 1)
            ->orderBy('branch_name', 'ASC')
            ->findAll();
    }

    /** Includes soft-deleted rows so a branch name remains unique in historical records. */
    public function branchNameExists(string $branchName, ?int $exceptId = null): bool
    {
        $builder = $this->db->table($this->table)
            ->select('id')
            ->where('branch_name', trim($branchName));

        if ($exceptId !== null) {
            $builder->where('id !=', $exceptId);
        }

        return $builder->get()->getRow() !== null;
    }
}
