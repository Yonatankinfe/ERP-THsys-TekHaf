<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Models;

use App\Modules\Inventory\Entities\StockTransferEntity;
use CodeIgniter\Model;

/**
 * Class StockTransferModel
 *
 * Query builder and data mapping for the `stock_transfers` table.
 * Adheres to TEKHAF v3.0: Query construction and entity mapping only.
 */
class StockTransferModel extends Model
{
    protected $table            = 'stock_transfers';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = StockTransferEntity::class;
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;

     protected $allowedFields = [
         'hash_id',
         'transfer_number',
         'source_warehouse_id',
         'target_warehouse_id',
         'status',
         'requested_by',
         'approved_by',
         'transfer_date',
         'notes',
         'approval_remarks',
         'truck_plate',
         'delivered_by',
         'sr_number',
         'prepared_by',
         'checked_by',
         'issued_by',
         'received_by',
     ];

    // Dates & Audit timestamps
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
     protected $validationRules = [
         'transfer_number' => [
             'label' => 'Transfer Number',
             'rules' => 'required|trim|max_length[50]|is_unique[stock_transfers.transfer_number,id,{id}]',
         ],
         'source_warehouse_id' => [
             'label' => 'Source Warehouse',
             'rules' => 'required|is_natural_no_zero',
         ],
         'target_warehouse_id' => [
             'label' => 'Target Warehouse',
             'rules' => 'required|is_natural_no_zero|differs[source_warehouse_id]',
             'errors' => [
                 'differs' => 'Source and Target warehouses must be different.',
             ],
         ],
         'status' => [
             'label' => 'Status',
             'rules' => 'required|in_list[draft,requested,approved,dispatched,received,rejected]',
         ],
         'requested_by' => [
             'label' => 'Requested By',
             'rules' => 'required|is_natural_no_zero',
         ],
         'transfer_date' => [
             'label' => 'Transfer Date',
             'rules' => 'required|valid_date',
         ],
         'truck_plate' => [
             'label' => 'Truck Plate',
             'rules' => 'permit_empty|trim|max_length[50]',
         ],
         'delivered_by' => [
             'label' => 'Delivered By',
             'rules' => 'permit_empty|is_natural_no_zero',
         ],
         'sr_number' => [
             'label' => 'SR Number',
             'rules' => 'permit_empty|trim|max_length[100]',
         ],
         'prepared_by' => [
             'label' => 'Prepared By',
             'rules' => 'permit_empty|is_natural_no_zero',
         ],
         'checked_by' => [
             'label' => 'Checked By',
             'rules' => 'permit_empty|is_natural_no_zero',
         ],
         'issued_by' => [
             'label' => 'Issued By',
             'rules' => 'permit_empty|is_natural_no_zero',
         ],
         'received_by' => [
             'label' => 'Received By',
             'rules' => 'permit_empty|is_natural_no_zero',
         ],
     ];

    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    /**
     * Search and filter transfers with warehouse and user relation joins.
     *
     * @param array<string, mixed> $filters
     * @return list<StockTransferEntity>
     */
    public function getFilteredTransfers(array $filters = [], int $limit = 15, int $offset = 0): array
    {
        $builder = $this->builder();
        $builder->select('
            stock_transfers.*,
            sw.name AS source_warehouse_name,
            sw.code AS source_warehouse_code,
            tw.name AS target_warehouse_name,
            tw.code AS target_warehouse_code,
            COALESCE(NULLIF(TRIM(CONCAT(COALESCE(ru.first_name, ""), " ", COALESCE(ru.last_name, ""))), ""), ru.username, "System") AS requester_name,
            COALESCE(NULLIF(TRIM(CONCAT(COALESCE(au.first_name, ""), " ", COALESCE(au.last_name, ""))), ""), au.username) AS approver_name
        ');

        $builder->join('warehouses AS sw', 'sw.id = stock_transfers.source_warehouse_id', 'left');
        $builder->join('warehouses AS tw', 'tw.id = stock_transfers.target_warehouse_id', 'left');
        $builder->join('users AS ru', 'ru.id = stock_transfers.requested_by', 'left');
        $builder->join('users AS au', 'au.id = stock_transfers.approved_by', 'left');

        $this->applyFilterConditions($builder, $filters);

        $builder->where('stock_transfers.deleted_at', null)
            ->orderBy('stock_transfers.id', 'DESC')
            ->limit($limit, $offset);

        $results = $builder->get()->getResult();

        return array_map(
            static fn (object $row): StockTransferEntity => new StockTransferEntity((array) $row),
            $results
        );
    }

    /**
     * Count total filtered transfers for pagination.
     *
     * @param array<string, mixed> $filters
     */
    public function countFilteredTransfers(array $filters = []): int
    {
        $builder = $this->builder();
        $builder->join('warehouses AS sw', 'sw.id = stock_transfers.source_warehouse_id', 'left');
        $builder->join('warehouses AS tw', 'tw.id = stock_transfers.target_warehouse_id', 'left');

        $this->applyFilterConditions($builder, $filters);

        return $builder->where('stock_transfers.deleted_at', null)->countAllResults();
    }

    /**
     * Find a single transfer with joined relations.
     */
    public function findWithDetails(int $id): ?StockTransferEntity
    {
        $builder = $this->builder();
        $builder->select('
            stock_transfers.*,
            sw.name AS source_warehouse_name,
            sw.code AS source_warehouse_code,
            tw.name AS target_warehouse_name,
            tw.code AS target_warehouse_code,
            COALESCE(NULLIF(TRIM(CONCAT(COALESCE(ru.first_name, ""), " ", COALESCE(ru.last_name, ""))), ""), ru.username, "System") AS requester_name,
            COALESCE(NULLIF(TRIM(CONCAT(COALESCE(au.first_name, ""), " ", COALESCE(au.last_name, ""))), ""), au.username) AS approver_name
        ');

        $builder->join('warehouses AS sw', 'sw.id = stock_transfers.source_warehouse_id', 'left');
        $builder->join('warehouses AS tw', 'tw.id = stock_transfers.target_warehouse_id', 'left');
        $builder->join('users AS ru', 'ru.id = stock_transfers.requested_by', 'left');
        $builder->join('users AS au', 'au.id = stock_transfers.approved_by', 'left');

        $row = $builder->where('stock_transfers.id', $id)
            ->where('stock_transfers.deleted_at', null)
            ->get()
            ->getRow();

        if ($row === null) {
            return null;
        }

        return new StockTransferEntity((array) $row);
    }

    /**
     * Find a transfer by its public hash_id (soft-delete aware).
     */
    public function findByHashId(string $hashId): ?StockTransferEntity
    {
        $hashId = trim($hashId);

        if ($hashId === '') {
            return null;
        }

        $transfer = $this->where('hash_id', $hashId)->first();

        return $transfer instanceof StockTransferEntity ? $transfer : null;
    }

    /**
     * Generate unique sequential transfer reference number (e.g. ST-202610-0001).
     */
    public function generateTransferNumber(): string
    {
        $prefix = 'ST-';

        $last = $this->builder()
            ->select('transfer_number')
            ->like('transfer_number', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->limit(1)
            ->get()
            ->getRow();

        if ($last && ! empty($last->transfer_number)) {
            $numPart = (int) substr($last->transfer_number, strlen($prefix));
            $nextSeq = $numPart + 1;
        } else {
            $nextSeq = 1;
        }

        return $prefix . str_pad((string) $nextSeq, 7, '0', STR_PAD_LEFT);
    }

    /**
     * Apply common filter conditions to query builder.
     *
     * @param \CodeIgniter\Database\BaseBuilder $builder
     * @param array<string, mixed> $filters
     */
    private function applyFilterConditions($builder, array $filters): void
    {
        if (! empty($filters['search'])) {
            $search = trim((string) $filters['search']);
            $builder->groupStart()
                ->like('stock_transfers.transfer_number', $search)
                ->orLike('sw.name', $search)
                ->orLike('sw.code', $search)
                ->orLike('tw.name', $search)
                ->orLike('tw.code', $search)
                ->groupEnd();
        }

        if (! empty($filters['status'])) {
            $builder->where('stock_transfers.status', trim((string) $filters['status']));
        }

        if (! empty($filters['source_warehouse_id'])) {
            $builder->where('stock_transfers.source_warehouse_id', (int) $filters['source_warehouse_id']);
        }

        if (! empty($filters['target_warehouse_id'])) {
            $builder->where('stock_transfers.target_warehouse_id', (int) $filters['target_warehouse_id']);
        }

        if (! empty($filters['date_from'])) {
            $builder->where('DATE(stock_transfers.transfer_date) >=', $filters['date_from']);
        }

        if (! empty($filters['date_to'])) {
            $builder->where('DATE(stock_transfers.transfer_date) <=', $filters['date_to']);
        }
    }
}
