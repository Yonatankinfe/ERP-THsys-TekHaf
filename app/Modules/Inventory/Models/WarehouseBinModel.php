<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Models;

use App\Modules\Inventory\Entities\WarehouseBinEntity;
use CodeIgniter\Model;

/**
 * Class WarehouseBinModel
 *
 * Query construction and mapping for the `warehouse_bins` table.
 * Adheres to TEKHAF v3.0 principles.
 */
class WarehouseBinModel extends Model
{
    protected $table            = 'warehouse_bins';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = WarehouseBinEntity::class;
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;

    protected $allowedFields = [
        'warehouse_id',
        'code',
        'description',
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
        'warehouse_id' => [
            'label' => 'Warehouse',
            'rules' => 'required|is_natural_no_zero',
        ],
        'code' => [
            'label' => 'Bin Code',
            'rules' => 'required|trim|min_length[1]|max_length[50]',
        ],
        'description' => [
            'label' => 'Description',
            'rules' => 'permit_empty|string|max_length[255]',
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
     * Get all bins for a specific warehouse.
     *
     * @return list<WarehouseBinEntity>
     */
    public function getBinsByWarehouse(int $warehouseId, bool $activeOnly = false): array
    {
        $builder = $this->where('warehouse_id', $warehouseId)
            ->where('deleted_at', null);

        if ($activeOnly) {
            $builder->where('is_active', 1);
        }

        return $builder->orderBy('code', 'ASC')->findAll();
    }

    /**
     * Count active/total bins for a warehouse.
     */
    public function countBinsByWarehouse(int $warehouseId, bool $activeOnly = false): int
    {
        $builder = $this->where('warehouse_id', $warehouseId)
            ->where('deleted_at', null);

        if ($activeOnly) {
            $builder->where('is_active', 1);
        }

        return $builder->countAllResults();
    }

    /**
     * Check if a bin code already exists within a warehouse.
     */
    public function existsInWarehouse(int $warehouseId, string $code, ?int $excludeBinId = null): bool
    {
        $builder = $this->where('warehouse_id', $warehouseId)
            ->where('code', strtoupper(trim($code)))
            ->where('deleted_at', null);

        if ($excludeBinId !== null) {
            $builder->where('id !=', $excludeBinId);
        }

        return $builder->countAllResults() > 0;
    }
}
