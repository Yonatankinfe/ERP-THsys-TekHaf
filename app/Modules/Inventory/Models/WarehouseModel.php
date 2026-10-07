<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Models;

use App\Modules\Inventory\Entities\WarehouseEntity;
use CodeIgniter\Model;

/**
 * Class WarehouseModel
 *
 * Handles database queries and data mapping for the `warehouses` table.
 * Adheres to TEKHAF v3.0 principles: Query construction and entity mapping only.
 */
class WarehouseModel extends Model
{
    protected $table            = 'warehouses';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = WarehouseEntity::class;
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;

    protected $allowedFields = [
        'code',
        'name',
        'location_address',
        'is_active',
    ];

    // Dates & Audit timestamps
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation rules
    protected $validationRules = [
        'code' => [
            'label' => 'Warehouse Code',
            'rules' => 'required|trim|alpha_numeric_punct|min_length[2]|max_length[50]|is_unique[warehouses.code,id,{id}]',
            'errors' => [
                'is_unique' => 'The warehouse code "{value}" is already in use.',
            ],
        ],
        'name' => [
            'label' => 'Warehouse Name',
            'rules' => 'required|trim|min_length[3]|max_length[190]',
        ],
        'location_address' => [
            'label' => 'Location / Address',
            'rules' => 'permit_empty|string',
        ],
        'is_active' => [
            'label' => 'Status',
            'rules' => 'permit_empty|in_list[0,1]',
        ],
    ];

    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    /**
     * Search and filter warehouses with pagination.
     *
     * @return list<WarehouseEntity>
     */
    public function getFilteredWarehouses(
        string $search = '',
        ?int $status = null,
        int $limit = 20,
        int $offset = 0
    ): array {
        $builder = $this->builder();

        if ($search !== '') {
            $builder->groupStart()
                ->like('code', $search)
                ->orLike('name', $search)
                ->orLike('location_address', $search)
                ->groupEnd();
        }

        if ($status !== null) {
            $builder->where('is_active', $status);
        }

        $builder->where('deleted_at', null)
            ->orderBy('is_active', 'DESC')
            ->orderBy('name', 'ASC')
            ->limit($limit, $offset);

        $result = $builder->get()->getResult();

        return array_map(
            static fn (object $row): WarehouseEntity => new WarehouseEntity((array) $row),
            $result
        );
    }

    /**
     * Count total filtered warehouses for pagination.
     */
    public function countFilteredWarehouses(string $search = '', ?int $status = null): int
    {
        $builder = $this->builder();

        if ($search !== '') {
            $builder->groupStart()
                ->like('code', $search)
                ->orLike('name', $search)
                ->orLike('location_address', $search)
                ->groupEnd();
        }

        if ($status !== null) {
            $builder->where('is_active', $status);
        }

        return $builder->where('deleted_at', null)->countAllResults();
    }

    /**
     * Fetch all active warehouses ordered by name for dropdown selects.
     *
     * @return list<WarehouseEntity>
     */
    public function getActiveWarehouses(): array
    {
        return $this->where('is_active', 1)
            ->orderBy('name', 'ASC')
            ->findAll();
    }

    /**
     * Find warehouse by unique code.
     */
    public function findByCode(string $code): ?WarehouseEntity
    {
        return $this->where('code', strtoupper(trim($code)))->first();
    }
}
