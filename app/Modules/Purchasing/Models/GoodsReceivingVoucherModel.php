<?php

namespace App\Modules\Purchasing\Models;

use CodeIgniter\Model;
use CodeIgniter\I18n\Time;

class GoodsReceivingVoucherModel extends Model
{
    protected $table = 'goods_receiving_vouchers';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = \App\Modules\Purchasing\Entities\GoodsReceivingVoucher::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'hash_id',
        'reference_number',
        'purchase_order_id',
        'item_type',
        'supplier_id',
        'receipt_date',
        'status',
        'received_by',
        'supplier_delivery_note_number',
        'terms',
        'memos',
        'created_by',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Callback to generate the GRV number
    //protected $beforeInsert = ['generateGRVNumber'];

    protected function generateGRVNumber(array $data)
    {
        $year = date('Y');
        $prefix = 'GRV-' . $year . '-';

        $lastGRV = $this->select('reference_number')
            ->like('reference_number', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->first();

        $number = 1;
        if ($lastGRV) {
            $lastNumber = explode('-', $lastGRV->reference_number);
            $number = intval(end($lastNumber)) + 1;
        }

        $data['data']['reference_number'] = $prefix . sprintf('%04d', $number);
        $data['data']['received_by'] = auth()->id();

        return $data;
    }

    /**
     * Retrieve an requisition by its hash ID.
     *
     * This method queries the database to find a single record
     * that matches the provided hash ID. If found, it returns
     * the requisition; otherwise, it returns null.
     *
     * @param string $hashId The hash ID of the requisition to retrieve.
     * @return object|null The retrieved requisition object or null if not found.
     */
    public function getGRVByHashId(string $hashId)
    {
        return $this->where('hash_id', $hashId)->first();
    }

    

    /**
     * Fetches inventory transaction history with optional filters.
     *
     * @param array $filters An associative array of filters (e.g., 'order_date', 'end_date', 'transaction_type', 'item_search').
     * @return array Of objects representing transaction records.
     */
    public function getGRVsByFilters(array $filters = [])
    {
        $builder = $this->db->table('goods_receiving_vouchers as grv');

        // Explicitly list ALL columns from grv — this satisfies ONLY_FULL_GROUP_BY
        $builder->select('
            grv.*,
            u.first_name,
            u.last_name,
            po.reference_number AS po_number,
            s.name AS supp_name,
            COALESCE(SUM(grvi.quantity_received * grvi.unit_price), 0) AS grv_total
        ', false); 

        $builder->join('goods_receiving_voucher_items as grvi', 'grvi.grv_id = grv.id', 'left');
        $builder->join('purchase_orders as po', 'po.id = grv.purchase_order_id', 'left');
        $builder->join('users as u', 'u.id = grv.received_by', 'left');
        $builder->join('suppliers as s', 's.id = grv.supplier_id', 'left');

        // Filters
        if (!empty($filters['start_date'])) {
            $builder->where('grv.receipt_date >=', $filters['start_date']);
        }
        if (!empty($filters['end_date'])) {
            $builder->where('grv.receipt_date <=', $filters['end_date']);
        }

        if (!empty($filters['supplier_name'])) {
            if (is_array($filters['supplier_name'])) {
                $builder->whereIn('s.name', $filters['supplier_name']);
            } else {
                $builder->where('s.name', $filters['supplier_name']);
            }
        }

        if (!empty($filters['approval_status'])) {
            if (is_array($filters['approval_status'])) {
                $builder->whereIn('grv.status', $filters['approval_status']);
            } else {
                $builder->where('grv.status', $filters['approval_status']);
            }
        }

        if (!empty($filters['item_search'])) {
            $search = $filters['item_search'];
            $builder->groupStart()
                    ->like('u.first_name', $search)
                    ->orLike('u.last_name', $search)
                    ->orLike('s.name', $search)
                    ->orLike('grv.reference_number', $search)
                    ->orLike('grv.supplier_delivery_note_number', $search)
                    ->orLike('grv.terms', $search)
                    ->orLike('grv.memos', $search)
                    ->orLike('grv.status', $search)
                    ->groupEnd();
        }

        $builder->groupBy('grv.id');
        $builder->orderBy('grv.receipt_date', 'DESC');

        return $builder->get()->getResult();
    }

/**
     * Fetches inventory transaction history with optional filters.
     *
     * @param array $filters An associative array of filters (e.g., 'order_date', 'end_date', 'transaction_type', 'item_search').
     * @return array Of objects representing transaction records.
     */
    public function getGRVsBySupplierIdByFilters(array $filters = [], int $supplierId = 0)
    {
        $builder = $this->db->table('goods_receiving_vouchers as grv');

        $builder->select('
            grv.*,
            po.reference_number AS po_number,
            s.name AS supp_name,
            u.first_name,
            u.last_name,
            COALESCE(SUM(grvi.quantity_received * grvi.unit_price), 0) AS grv_total
        ', false); // false = don't escape this select (important!)

        $builder->join('goods_receiving_voucher_items as grvi', 'grvi.grv_id = grv.id', 'left');
        $builder->join('purchase_orders as po', 'po.id = grv.purchase_order_id', 'left');
        $builder->join('suppliers as s', 's.id = grv.supplier_id', 'left');
        $builder->join('users as u', 'u.id = grv.received_by', 'left');

        // Filters
        $builder->where('grv.supplier_id', $supplierId);

        if (!empty($filters['start_date'])) {
            $builder->where('grv.receipt_date >=', $filters['start_date']);
        }
        if (!empty($filters['end_date'])) {
            $builder->where('grv.receipt_date <=', $filters['end_date']);
        }
        if (!empty($filters['supplier_name'])) {
            if (is_array($filters['supplier_name'])) {
                $builder->whereIn('s.name', $filters['supplier_name']);
            } else {
                $builder->where('s.name', $filters['supplier_name']);
            }
        }
        if (!empty($filters['approval_status'])) {
            if (is_array($filters['approval_status'])) {
                $builder->whereIn('grv.status', $filters['approval_status']);
            } else {
                $builder->where('grv.status', $filters['approval_status']);
            }
        }
        if (!empty($filters['item_search'])) {
            $builder->groupStart();
            $search = $filters['item_search'];
            $builder->like('u.first_name', $search)
                    ->orLike('u.last_name', $search)
                    ->orLike('grv.reference_number', $search)
                    ->orLike('grv.supplier_delivery_note_number', $search)
                    ->orLike('grv.terms', $search)
                    ->orLike('grv.memos', $search)
                    ->orLike('s.name', $search);
            $builder->groupEnd();
        }

        // Critical fixes:
        $builder->groupBy('grv.id'); // Group by the main GRV record, not the items
        $builder->orderBy('grv.receipt_date', 'DESC');

        return $builder->get()->getResult();
    }   

     

    /**
     * Calculates the grand total amount for a specific GRV.
     *
     * @param int $grvId The ID of the goods receiving voucher.
     * @return float The calculated grand total amount.
     */
    public function getGrandTotalAmount(int $grvId): float
    {
        $builder = $this->db->table('goods_receiving_voucher_items');

        $builder->select('SUM(quantity_received * unit_price) AS grand_total');
        $builder->where('grv_id', $grvId);
        $query = $builder->get();
        $result = $query->getRow();

        // Return 0 if no results are found to avoid errors
        return (float) ($result->grand_total ?? 0);
    }

    /**
     * Gets the count of orders created today.
     */
    public function getGRVsToday(): int
    {
        $today = Time::today()->toDateString();

        return $this->where('DATE(receipt_date)', $today)->countAllResults();
    }

    /**
     * Gets the count of orders created in the last 7 days.
     */
    public function getGRVsLast7Days(): int
    {
        $sevenDaysAgo = Time::now()->subDays(7)->toDateString();

        return $this->where(
            'DATE(receipt_date) >=',
            $sevenDaysAgo,
        )->countAllResults();
    }

    /**
     * Gets the count of orders created in the last 30 days.
     */
    public function getGRVsLast30Days(): int
    {
        $thirtyDaysAgo = Time::now()->subDays(30)->toDateString();

        return $this->where(
            'DATE(receipt_date) >=',
            $thirtyDaysAgo,
        )->countAllResults();
    }

    /**
     * Retrieves the total amount of purchase orders for a specific period.
     *
     * @param string $startDate The start date of the period (YYYY-MM-DD).
     * @param string $endDate The end date of the period (YYYY-MM-DD).
     * @return float The total amount of purchase orders within the specified period.
     */
    public function getTotalGRVAmountByPeriod(
        string $startDate,
        string $endDate,
    ): float {
        $builder = $this->db->table('goods_receiving_voucher_items as grvi');
        $builder->select(
            'SUM(grvi.quantity_received * grvi.unit_price) as grand_total',
        );
        $builder->join(
            'goods_receiving_vouchers as grv',
            'grv.id = grvi.grv_id',
        );
        $builder->where('grv.receipt_date >=', $startDate);
        $builder->where('grv.receipt_date <=', $endDate);

        $query = $builder->get();
        $result = $query->getRow();

        // Return 0 if no results are found to avoid errors
        return (float) ($result->grand_total ?? 0.0);
    }


    /**
     * Retrieves the total amount of purchase orders for a specific period.
     *
     */
    public function getSuppliersForFilters()
    {
        return $this->db->table('goods_receiving_vouchers grv')
            ->distinct()
            ->select('grv.supplier_id, s.name as supp_name')
            ->join('suppliers s', 's.id = grv.supplier_id', 'left')
            ->where('grv.supplier_id IS NOT NULL')
            ->orderBy('s.name', 'ASC')
            ->get()
            ->getResult();
    }  



    /**
     * Sums the total amount of GRVs based on their type and the associated supplier ID.
     *
     * This method calculates the total sum of GRVs from the `goods_receiving_vouchers` table
     * that match the specified type(s) and supplier ID. 
     *
     * @param array $type An array of document types to filter by (e.g., ['quote', 'sales_invoice']).
     * @param int $supplierId The ID of the supplier whose financial document sum needs to be calculated.
     * @return float Returns the total sum of financial documents if found, or 0 if no matching records exist.
     */
    public function sumGRVsBySupplierId(int $supplierId = 0) {
        if (empty($supplierId)) {
            return 0; // Ensure a valid supplier ID is provided
        }


        $builder = $this->db->table('goods_receiving_voucher_items as grvi');

        $builder->select('SUM(grvi.quantity_received * grvi.unit_price) as grand_total');
        $builder->join(
            'goods_receiving_vouchers as grv',
            'grv.id = grvi.grv_id',
        );

        $builder->where('grv.supplier_id', $supplierId);
        $query = $builder->get();
        $result = $query->getRow();

        // Return 0 if no results are found to avoid errors
        return (float) ($result->grand_total ?? 0);

    }     


    /**
     * Retrieves all line items for a specific GRV.
     * This method is crucial for the approval process.
     * * IMPORTANT: This assumes 'goods_receiving_voucher_items' table exists.
     * It must include fields: id, grv_id, item_id, quantity_received, warehouse_location_id.
     *
     * @param int $grvId
     * @return array
     */
    public function getGRVItems(int $grvId)
    {
        return $this->db->table('goods_receiving_voucher_items')
                        ->select('item_id, quantity_received, warehouse_location_id')
                        ->where('grv_id', $grvId)
                        ->get()
                        ->getResult();
    }    



}
