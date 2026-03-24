<?php

namespace App\Modules\Purchasing\Models;

use CodeIgniter\Model;
use CodeIgniter\I18n\Time;
use App\Modules\Purchasing\Models\PurchaseRequisitionModel;
use App\Modules\Purchasing\Models\PurchaseOrderItemModel;
use App\Modules\Purchasing\Models\PurchaseRequisitionItemModel;

class PurchaseOrderModel extends Model
{
    protected $table = 'purchase_orders';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = \App\Modules\Purchasing\Entities\PurchaseOrder::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;
   protected $allowedFields = [
        'hash_id',
        'user_id',
        'reference_number',
        'supplier_id',
        'purchase_requisition_id',
        'item_type',
        'order_date',
        'delivery_date',
        'expected_delivery_date',
        'sub_total_amount',
        'tax_amount',
        'discount_amount',
        'total_amount',
        'grand_total_amount',
        'payment_terms',
        'delivery_terms',
        'warranty_terms',
        'approval_status',
        'terms',
        'ship_to_address_id',
        'bill_to_address_id',
        'memos',
        'notes',
        'created_by',
        'approved_by',
        'approved_at',
        'issued_by',
        'issued_date',
        'rejected_by',
        'rejected_at',
    ];

    protected $useTimestamps = true;
    protected $dates = ['delivery_date'];
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Add before update/insert handling
    protected $beforeInsert = ['handleNullDate'];
    protected $beforeUpdate = ['handleNullDate'];
    public $now;
    public $today;    

    // Callback to generate the PO number
    //protected $beforeInsert = ['generateRequisitionNumber'];
    
    protected function handleNullDate(array $data)
    {
        if (
            isset($data['data']['delivery_date']) &&
            empty($data['data']['delivery_date'])
        ) {
            $data['data']['delivery_date'] = null;
        }
        return $data;
    }

    /**
     * Constructor
     */
    public function __construct()
    {
        parent::__construct();

        $this->now = date('Y-m-d H:i:s');
        $this->today = date('Y-m-d');
    }


    /**
     * Automatically generates a unique PO number before a new record is inserted.
     * Format: PO-YYYY-MM-0001
     */
    protected function generateRequisitionNumber(array $data)
    {
        //$yearMonth = date('Y-m');
        $year = date('Y');
        $prefix = 'PO-' . $year . '-';
        $lastPO = $this->select('reference_number')
            ->like('reference_number', $prefix, 'after')
            ->orderBy('id', 'DESC')
            ->first();
        $number = 1;
        if ($lastPO) {
            $lastNumber = explode('-', $lastPO->reference_number);
            $number = intval(end($lastNumber)) + 1;
        }
        $data['data']['reference_number'] = $prefix . sprintf('%04d', $number);
        $data['data']['status'] = 'pending';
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
    public function getOrdersByHashId(string $hashId)
    {
        return $this->where('hash_id', $hashId)->first();
    }

    // Add this method for optimized single order loading
    public function getOrderWithRelations($hashId)
    {
        return $this->select('purchase_orders.*, 
                              requestor.username as requestor_username,
                              requestor.first_name as requestor_first_name,
                              requestor.last_name as requestor_last_name,
                              approver.username as approver_username,
                              approver.first_name as approver_first_name,
                              approver.last_name as approver_last_name,
                              suppliers.name as supplier_name,
                              suppliers.tin as supplier_tin,
                              suppliers.phone as supplier_phone,
                              suppliers.primary_email as supplier_primary_email')
                    ->join('users as requestor', 'requestor.id = purchase_orders.created_by', 'left')
                    ->join('users as approver', 'approver.id = purchase_orders.approved_by', 'left')
                    ->join('suppliers', 'suppliers.id = purchase_orders.supplier_id', 'left')
                    ->where('purchase_orders.hash_id', $hashId)
                    ->first();
    }



    /**
     * Fetches inventory transaction history with optional filters.
     *
     * @param array $filters An associative array of filters (e.g., 'order_date', 'end_date', 'transaction_type', 'item_search').
     * @return array Of objects representing transaction records.
     */
    public function getOrdersByFilters(array $filters = [])
    {
        // Create subquery for converting created_by IDs to full names
        $userSubquery = $this->db
            ->table('users')
            ->select(
                'id, CONCAT(first_name, " ", last_name) as created_by_fullname',
            )
            ->getCompiledSelect();

        // Create subquery for aggregating item quantities per order
        $itemSubquery = $this->db
            ->table('purchase_order_items')
            ->select('purchase_order_id, SUM(quantity) as total_quantity')
            ->groupBy('purchase_order_id')
            ->getCompiledSelect();

        $builder = $this->db
            ->table('purchase_orders as po')
            ->select(
                '
                                po.*,
                                s.name as supp_name, 
                                SUM(poi.quantity * poi.unit_price) AS purchase_order_total,
                                u.created_by_fullname,
                                COALESCE(i.total_quantity, 0) as total_quantity
                                                            
                            ',
            )
            ->join(
                'purchase_order_items as poi',
                'poi.purchase_order_id = po.id',
                'left',
            )
            ->join(
                'purchase_requisitions as pr',
                'pr.id = po.purchase_requisition_id',
                'left',
            )
            ->join('suppliers as s', 's.id = po.supplier_id', 'left')
            // Join with the User Subquery
            ->join("($userSubquery) as u", 'u.id = po.created_by', 'left')
            // Join with Item Subquery
            ->join(
                "($itemSubquery) as i",
                'i.purchase_order_id = po.id',
                'left',
            );

        // Apply filters
        if (!empty($filters['start_date'])) {
            $builder->where('po.order_date >=', $filters['start_date']);
        }

        if (!empty($filters['end_date'])) {
            $builder->where('po.order_date <=', $filters['end_date']);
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
                $builder->whereIn(
                    'po.approval_status',
                    $filters['approval_status'],
                );
            } else {
                $builder->where(
                    'po.approval_status',
                    $filters['approval_status'],
                );
            }
        }

        if (!empty($filters['item_search'])) {
            $search = $filters['item_search'];

            $builder
                ->groupStart()
                ->like('s.name', $search)
                ->orLike('po.reference_number', $search)
                ->orLike('po.approval_status', $search)
                ->orLike('po.memos', $search)
                ->orLike('po.terms', $search)
                ->groupEnd();
        }

        $builder->groupBy('po.id'); // Group by purchase_order_id
        // Default order
        $builder->orderBy('po.order_date', 'DESC');

        return $builder->get()->getResult();
    }

    /**
     * Fetches inventory transaction history with optional filters.
     *
     * @param array $filters An associative array of filters (e.g., 'order_date', 'end_date', 'transaction_type', 'item_search').
     * @return array Of objects representing transaction records.
     */
    public function getOrdersBySupplierIdByFilters(
        array $filters = [],
        int $supplierId = 0,
    ) {
        $builder = $this->db
            ->table('purchase_orders as po')
            ->select(
                '
                                po.*,
                                s.name as supp_name, SUM(poi.quantity * poi.unit_price) AS purchase_order_total                                                           
                                                            
                            ',
            )
            ->join(
                'purchase_order_items as poi',
                'poi.purchase_order_id = po.id',
                'left',
            )
            ->join(
                'purchase_requisitions as pr',
                'pr.id = po.purchase_requisition_id',
                'left',
            )
            ->join('suppliers as s', 's.id = po.supplier_id', 'left');

        $builder->where('po.supplier_id =', $supplierId);
        $builder->where('po.approval_status =', 'approved');

        // Apply filters
        if (!empty($filters['start_date'])) {
            $builder->where('po.order_date >=', $filters['start_date']);
        }

        if (!empty($filters['end_date'])) {
            $builder->where('po.order_date <=', $filters['end_date']);
        }

        if (!empty($filters['item_search'])) {
            $builder
                ->groupStart()
                ->like('u.first_name', $filters['item_search'])
                ->orLike('u.last_name', $filters['item_search'])
                ->orLike('s.name', $filters['item_search'])
                ->groupEnd();
        }

        $builder->groupBy('po.id'); // Group by purchase_order_id
        // Default order
        $builder->orderBy('po.order_date', 'DESC');

        return $builder->get()->getResult();
    }

    /**
     * Calculates the total monetary value of all issued inventory within a date range.
     * Assumes you have a `inventory_transactions` table and an `items` table.
     * `transaction_type` should be 'sale',.
     *
     * @param string $startDate
     * @param string $endDate
     * @return float The total value.
     */
    public function getTotalOrdersQuantity(
        string $startDate,
        string $endDate,
    ): int {
        $builder = $this->db->table('purchase_orders as orders');

        $builder->select('COUNT(orders.id) as total_ordered_quantity', false);
        $builder->where('orders.request_date >=', $startDate);
        $builder->where('orders.request_date <=', $endDate);

        $query = $builder->get();
        $result = $query->getRow();

        return $result->total_ordered_quantity ?? 0;
    }

    /**
     * Gets the count of orders created today.
     */
    public function getOrdersToday(): int
    {
        $today = Time::today()->toDateString();

        return $this->where('DATE(order_date)', $today)
            ->where('approval_status', 'approved')
            ->countAllResults();
    }

    /**
     * Gets the count of orders created in the last 7 days.
     */
    public function getOrdersLast7Days(): int
    {
        $sevenDaysAgo = Time::now()->subDays(7)->toDateString();

        return $this->where('DATE(order_date) >=', $sevenDaysAgo)
            ->where('approval_status', 'approved')
            ->countAllResults();
    }

    /**
     * Gets the count of orders created in the last 30 days.
     */
    public function getOrdersLast30Days(): int
    {
        $thirtyDaysAgo = Time::now()->subDays(30)->toDateString();

        return $this->where('DATE(order_date) >=', $thirtyDaysAgo)
            ->where('approval_status', 'approved')
            ->countAllResults();
    }

    /**
     * Gets the count of purchase orders by approval status.
     *
     * @param string $status The approval status to filter by (e.g., 'pending', 'approved', 'rejected').
     * @return int The count of purchase orders with the specified status.
     */
    public function getPurchaseOrdersCountByApprovalStatus(string $status): int
    {
        return $this->where('approval_status', $status)->countAllResults();
    }

    /**
     * Gets a list of orders formatted for a select dropdown.
     *
     * @return array An associative array of order IDs and their reference numbers.
     */
    public function getOrdersForSelect()
    {
        // Fetch all orders and order them by the 'reference_number' column in ascending order.
        $orders = $this->orderBy('reference_number', 'DESC')->findAll();

        $ordersForSelect = [];
        foreach ($orders as $order) {
            $ordersForSelect[$order->id] = $order->reference_number;
        }

        return $ordersForSelect;
    }

    /**
     *
     *
     */
    public function getSuppliersForFilters()
    {
        return $this->db
            ->table('purchase_orders po')
            ->distinct()
            ->select('po.supplier_id, s.name as supp_name')
            ->join('suppliers s', 's.id = po.supplier_id', 'left')
            ->where('po.supplier_id IS NOT NULL')
            ->orderBy('s.name', 'ASC')
            ->get()
            ->getResult();
    }

    /**
     * Gets the count of purchase orders created in the last 365 days.
     */
    public function getOrdersLast365Days(): int
    {
        $oneYearAgo = Time::now()->subDays(365)->toDateString();

        return $this->where(
            'DATE(order_date) >=',
            $oneYearAgo,
        )->countAllResults();
    }

    /**
     * Gets the count of purchase orders created in the current month.
     */
    public function getOrdersCurrentMonth(): int
    {
        return $this->where(
            'DATE_FORMAT(created_at, "%Y-%m") =',
            date('Y-m'),
        )->countAllResults();
    }

    /**
     * Gets the count of purchase orders created in the current year.
     */
    public function getOrdersCurrentYear(): int
    {
        return $this->where('YEAR(created_at)', date('Y'))->countAllResults();
    }

    /**
     * Gets the count of purchase orders created in the last month.
     */
    public function getOrdersLastMonth(): int
    {
        $lastMonth = Time::now()->subMonths(1)->toDateString();

        return $this->where(
            'DATE_FORMAT(created_at, "%Y-%m") =',
            date('Y-m', strtotime($lastMonth)),
        )->countAllResults();
    }

    /**
     * Gets the count of purchase orders created in the last year.
     */
    public function getOrdersLastYear(): int
    {
        $lastYear = Time::now()->subYears(1)->toDateString();

        return $this->where(
            'YEAR(created_at)',
            date('Y', strtotime($lastYear)),
        )->countAllResults();
    }

    /**
     * Gets the count of all purchase orders.
     */
    public function getAllOrdersCount(): int
    {
        return $this->countAllResults();
    }

    /**
     * Gets the count of purchase orders by creation period.
     *
     * @param string $period The period to filter by ('today', 'last7days', 'last30days', 'last365days', 'currentmonth', 'currentyear', 'lastmonth', 'lastyear', 'all').
     * @return int The count of purchase orders created within the specified period.
     */
    public function getOrdersCountByPeriod(string $period): int
    {
        switch ($period) {
            case 'today':
                return $this->getOrdersToday();
            case 'last7days':
                return $this->getOrdersLast7Days();
            case 'last30days':
                return $this->getOrdersLast30Days();
            case 'last365days':
                return $this->getOrdersLast365Days();
            case 'currentmonth':
                return $this->getOrdersCurrentMonth();
            case 'currentyear':
                return $this->getOrdersCurrentYear();
            case 'lastmonth':
                return $this->getOrdersLastMonth();
            case 'lastyear':
                return $this->getOrdersLastYear();
            case 'all':
                return $this->getAllOrdersCount();
            default:
                return 0;
        }
    }

    /**
     * Gets the count of purchase orders by status.
     *
     * @param string $status The status to filter by ('active', 'inactive').
     * @return int The count of purchase orders with the specified status.
     */
    public function getPurchaseOrdersCountByStatus(string $status): int
    {
        if ($status === 'active') {
            return $this->where('deleted_at', null)->countAllResults();
        } elseif ($status === 'inactive') {
            return $this->onlyDeleted()->countAllResults();
        }
        return 0;
    }

    /**
     * Retrieves a purchase order along with its associated items.
     *
     * @param int $id The ID of the purchase order.
     * @return object|null The purchase order object with an 'items' property, or null if not found.
     */
    public function getPurchaseOrderWithItems(int $id)
    {
        $purchaseOrder = $this->find($id);

        if (!$purchaseOrder) {
            return null;
        }

        $itemModel = new PurchaseOrderItemModel();
        $purchaseOrder->items = $itemModel->getItemsForOrder($id);

        return $purchaseOrder;
    }

    /**
     * Retrieves a purchase order along with its associated items and supplier information.
     *
     * @param int $id The ID of the purchase order.
     * @return object|null The purchase order object with 'items' and 'supplier' properties, or null if not found.
     */
    public function getPurchaseOrderDetails(int $id)
    {
        $purchaseOrder = $this->select(
            'purchase_orders.*, suppliers.name as supplier_name, suppliers.phone as supplier_phone, suppliers.primary_email as supplier_email, suppliers.address as supplier_address',
        )
            ->join(
                'suppliers',
                'suppliers.id = purchase_orders.supplier_id',
                'left',
            )
            ->find($id);

        if (!$purchaseOrder) {
            return null;
        }

        $itemModel = new PurchaseOrderItemModel();
        $purchaseOrder->items = $itemModel->getItemsForOrder($id);

        return $purchaseOrder;
    }

    /**
     * Updates the approval status of a purchase order.
     *
     * @param int $id The ID of the purchase order to update.
     * @param string $status The new approval status (e.g., 'approved', 'rejected', 'pending').
     * @param int $userId The ID of the user performing the approval/rejection.
     * @return bool True if the update was successful, false otherwise.
     */
    public function updateApprovalStatus(
        int $id,
        string $status,
        int $userId,
    ): bool {
        $data = [
            'approval_status' => $status,
        ];

        if ($status === 'approved') {
            $data['approved_by'] = $userId;
            $data['approved_at'] = Time::now()->toDateTimeString();
            $data['rejected_by'] = null;
            $data['rejected_at'] = null;
        } elseif ($status === 'rejected') {
            $data['rejected_by'] = $userId;
            $data['rejected_at'] = Time::now()->toDateTimeString();
            $data['approved_by'] = null;
            $data['approved_at'] = null;
        } elseif ($status === 'pending') {
            $data['approved_by'] = null;
            $data['approved_at'] = null;
            $data['rejected_by'] = null;
            $data['rejected_at'] = null;
        }

        return $this->update($id, $data);
    }

    /**
     * Retrieves a purchase order by its reference number.
     *
     * @param string $referenceNumber The reference number of the purchase order to retrieve.
     * @return object|null The retrieved purchase order object or null if not found.
     */
    public function getPurchaseOrderByReferenceNumber(string $referenceNumber)
    {
        return $this->where('reference_number', $referenceNumber)->first();
    }

    /**
     * Checks if a reference number already exists, excluding the current record if an ID is provided.
     *
     * @param string $referenceNumber The reference number to check.
     * @param int|null $id The ID of the current record to exclude from the check (for updates).
     * @return bool True if the reference number exists, false otherwise.
     */
    public function isReferenceNumberExists(
        string $referenceNumber,
        ?int $id = null,
    ): bool {
        $builder = $this->builder();
        $builder->where('reference_number', $referenceNumber);
        if ($id !== null) {
            $builder->where('id !=', $id);
        }
        return $builder->countAllResults() > 0;
    }

    /**
     * Retrieves a purchase order along with its associated items and supplier information.
     *
     * @param int $id The ID of the purchase order.
     * @return object|null The purchase order object with 'items' and 'supplier' properties, or null if not found.
     */
    public function getPurchaseOrderWithAllDetails(int $id)
    {
        $purchaseOrder = $this->select(
            '
                                purchase_orders.*, 
                                suppliers.name as supplier_name, 
                                suppliers.phone as supplier_phone, 
                                suppliers.primary_email as supplier_email, 
                                suppliers.address as supplier_address,
                                users.first_name as created_by_first_name,
                                users.last_name as created_by_last_name,
                                approved_user.first_name as approved_by_first_name,
                                approved_user.last_name as approved_by_last_name,
                                rejected_user.first_name as rejected_by_first_name,
                                rejected_user.last_name as rejected_by_last_name
                            ',
        )
            ->join(
                'suppliers',
                'suppliers.id = purchase_orders.supplier_id',
                'left',
            )
            ->join('users', 'users.id = purchase_orders.created_by', 'left')
            ->join(
                'users as approved_user',
                'approved_user.id = purchase_orders.approved_by',
                'left',
            )
            ->join(
                'users as rejected_user',
                'rejected_user.id = purchase_orders.rejected_by',
                'left',
            )
            ->find($id);

        if (!$purchaseOrder) {
            return null;
        }

        $itemModel = new PurchaseOrderItemModel();
        $purchaseOrder->items = $itemModel->getItemsForOrder($id);

        return $purchaseOrder;
    }

    /**
     * Retrieves the latest purchase orders.
     *
     * @param int $limit The maximum number of latest purchase orders to retrieve.
     * @return array An array of the latest purchase order objects.
     */
    public function getLatestPurchaseOrders(int $limit = 5): array
    {
        return $this->orderBy('created_at', 'DESC')->limit($limit)->findAll();
    }

    /**
     * Retrieves the total amount of all purchase orders.
     *
     * @return float The total amount of all purchase orders.
     */
    public function getTotalPurchaseOrderAmount(): float
    {
        return $this->selectSum('grand_total_amount')->first()
            ->grand_total_amount ?? 0.0;
    }

    /**
     * Retrieves the total amount of purchase orders for a specific period.
     *
     * @param string $startDate The start date of the period (YYYY-MM-DD).
     * @param string $endDate The end date of the period (YYYY-MM-DD).
     * @return float The total amount of purchase orders within the specified period.
     */
    public function getTotalPurchaseOrderAmountByPeriod(
        string $startDate,
        string $endDate,
    ): float {
        return $this->selectSum('grand_total_amount')
            ->where('order_date >=', $startDate)
            ->where('order_date <=', $endDate)
            ->where('approval_status', 'approved')
            ->first()->grand_total_amount ?? 0.0;
    }

    /**
     * Retrieves the total amount of purchase orders by approval status.
     *
     * @param string $status The approval status to filter by (e.g., 'approved', 'pending', 'rejected').
     * @return float The total amount of purchase orders with the specified status.
     */
    public function getTotalPurchaseOrderAmountByStatus(string $status): float
    {
        return $this->selectSum('grand_total_amount')
            ->where('approval_status', $status)
            ->first()->grand_total_amount ?? 0.0;
    }

    /**
     * Retrieves the total amount of purchase orders for a specific supplier.
     *
     * @param int $supplierId The ID of the supplier.
     * @return float The total amount of purchase orders for the specified supplier.
     */
    public function getTotalPurchaseOrderAmountBySupplier(
        int $supplierId,
    ): float {
        return $this->selectSum('grand_total_amount')
            ->where('supplier_id', $supplierId)
            ->first()->grand_total_amount ?? 0.0;
    }

    /**
     * Retrieves the total amount of purchase orders for a specific raw material.
     *
     * @param int $rawMaterialId The ID of the raw material.
     * @return float The total amount of purchase orders containing the specified raw material.
     */
    public function getTotalPurchaseOrderAmountByRawMaterial(
        int $rawMaterialId,
    ): float {
        $result = $this->db
            ->table('purchase_orders as po')
            ->selectSum('poi.line_total_amount')
            ->join(
                'purchase_order_items as poi',
                'poi.purchase_order_id = po.id',
            )
            ->where('poi.raw_material_id', $rawMaterialId)
            ->get()
            ->getRow();

        return (float) ($result->line_total_amount ?? 0.0);
    }

    /**
     * Retrieves the total amount of purchase orders for a specific item type.
     *
     * @param string $itemType The type of item (e.g., 'raw_material', 'finished_goods', 'consumable', 'equipment').
     * @return float The total amount of purchase orders containing the specified item type.
     */
    public function getTotalPurchaseOrderAmountByItemType(
        string $itemType,
    ): float {
        $result = $this->db
            ->table('purchase_orders as po')
            ->selectSum('poi.line_total_amount')
            ->join(
                'purchase_order_items as poi',
                'poi.purchase_order_id = po.id',
            )
            ->where('poi.item_type', $itemType)
            ->get()
            ->getRow();

        return (float) ($result->line_total_amount ?? 0.0);
    }

    /**
     * Retrieves the total amount of purchase orders for a specific user (creator).
     *
     * @param int $userId The ID of the user who created the purchase orders.
     * @return float The total amount of purchase orders created by the specified user.
     */
    public function getTotalPurchaseOrderAmountByUser(int $userId): float
    {
        return $this->selectSum('grand_total_amount')
            ->where('created_by', $userId)
            ->first()->grand_total_amount ?? 0.0;
    }

    /**
     * Retrieves the total amount of purchase orders for a specific purchase requisition.
     *
     * @param int $requisitionId The ID of the purchase requisition.
     * @return float The total amount of purchase orders linked to the specified requisition.
     */
    public function getTotalPurchaseOrderAmountByRequisition(
        int $requisitionId,
    ): float {
        return $this->selectSum('grand_total_amount')
            ->where('purchase_requisition_id', $requisitionId)
            ->first()->grand_total_amount ?? 0.0;
    }

    /**
     * Retrieves the total amount of purchase orders for a specific department (based on the requisition's department).
     *
     * @param int $departmentId The ID of the department.
     * @return float The total amount of purchase orders linked to requisitions from the specified department.
     */
    public function getTotalPurchaseOrderAmountByDepartment(
        int $departmentId,
    ): float {
        $result = $this->db
            ->table('purchase_orders as po')
            ->selectSum('po.grand_total_amount')
            ->join(
                'purchase_requisitions as pr',
                'pr.id = po.purchase_requisition_id',
            )
            ->where('pr.department_id', $departmentId)
            ->get()
            ->getRow();

        return (float) ($result->grand_total_amount ?? 0.0);
    }

    /**
     * Retrieves the total amount of purchase orders for a specific priority (based on the requisition's priority).
     *
     * @param string $priority The priority level (e.g., 'low', 'medium', 'high', 'urgent').
     * @return float The total amount of purchase orders linked to requisitions with the specified priority.
     */
    public function getTotalPurchaseOrderAmountByPriority(
        string $priority,
    ): float {
        $result = $this->db
            ->table('purchase_orders as po')
            ->selectSum('po.grand_total_amount')
            ->join(
                'purchase_requisitions as pr',
                'pr.id = po.purchase_requisition_id',
            )
            ->where('pr.priority', $priority)
            ->get()
            ->getRow();

        return (float) ($result->grand_total_amount ?? 0.0);
    }

    /**
     * Retrieves the total amount of purchase orders for a specific approval status and period.
     *
     * @param string $status The approval status to filter by.
     * @param string $startDate The start date of the period (YYYY-MM-DD).
     * @param string $endDate The end date of the period (YYYY-MM-DD).
     * @return float The total amount of purchase orders with the specified status within the period.
     */
    public function getTotalPurchaseOrderAmountByStatusAndPeriod(
        string $status,
        string $startDate,
        string $endDate,
    ): float {
        return $this->selectSum('grand_total_amount')
            ->where('approval_status', $status)
            ->where('order_date >=', $startDate)
            ->where('order_date <=', $endDate)
            ->first()->grand_total_amount ?? 0.0;
    }

    /**
     * Retrieves the total amount of purchase orders for a specific supplier and period.
     *
     * @param int $supplierId The ID of the supplier.
     * @param string $startDate The start date of the period (YYYY-MM-DD).
     * @param string $endDate The end date of the period (YYYY-MM-DD).
     * @return float The total amount of purchase orders for the specified supplier within the period.
     */
    public function getTotalPurchaseOrderAmountBySupplierAndPeriod(
        int $supplierId,
        string $startDate,
        string $endDate,
    ): float {
        return $this->selectSum('grand_total_amount')
            ->where('supplier_id', $supplierId)
            ->where('order_date >=', $startDate)
            ->where('order_date <=', $endDate)
            ->first()->grand_total_amount ?? 0.0;
    }

    /**
     * Retrieves the total amount of purchase orders for a specific raw material and period.
     *
     * @param int $rawMaterialId The ID of the raw material.
     * @param string $startDate The start date of the period (YYYY-MM-DD).
     * @param string $endDate The end date of the period (YYYY-MM-DD).
     * @return float The total amount of purchase orders containing the specified raw material within the period.
     */
    public function getTotalPurchaseOrderAmountByRawMaterialAndPeriod(
        int $rawMaterialId,
        string $startDate,
        string $endDate,
    ): float {
        $result = $this->db
            ->table('purchase_orders as po')
            ->selectSum('poi.line_total_amount')
            ->join(
                'purchase_order_items as poi',
                'poi.purchase_order_id = po.id',
            )
            ->where('poi.raw_material_id', $rawMaterialId)
            ->where('po.order_date >=', $startDate)
            ->where('po.order_date <=', $endDate)
            ->get()
            ->getRow();

        return (float) ($result->line_total_amount ?? 0.0);
    }

    /**
     * Retrieves the total amount of purchase orders for a specific item type and period.
     *
     * @param string $itemType The type of item (e.g., 'raw_material', 'finished_goods', 'consumable', 'equipment').
     * @param string $startDate The start date of the period (YYYY-MM-DD).
     * @param string $endDate The end date of the period (YYYY-MM-DD).
     * @return float The total amount of purchase orders containing the specified item type within the period.
     */
    public function getTotalPurchaseOrderAmountByItemTypeAndPeriod(
        string $itemType,
        string $startDate,
        string $endDate,
    ): float {
        $result = $this->db
            ->table('purchase_orders as po')
            ->selectSum('poi.line_total_amount')
            ->join(
                'purchase_order_items as poi',
                'poi.purchase_order_id = po.id',
            )
            ->where('poi.item_type', $itemType)
            ->where('po.order_date >=', $startDate)
            ->where('po.order_date <=', $endDate)
            ->get()
            ->getRow();

        return (float) ($result->line_total_amount ?? 0.0);
    }

    /**
     * Retrieves the total amount of purchase orders for a specific user (creator) and period.
     *
     * @param int $userId The ID of the user who created the purchase orders.
     * @param string $startDate The start date of the period (YYYY-MM-DD).
     * @param string $endDate The end date of the period (YYYY-MM-DD).
     * @return float The total amount of purchase orders created by the specified user within the period.
     */
    public function getTotalPurchaseOrderAmountByUserAndPeriod(
        int $userId,
        string $startDate,
        string $endDate,
    ): float {
        return $this->selectSum('grand_total_amount')
            ->where('created_by', $userId)
            ->where('order_date >=', $startDate)
            ->where('order_date <=', $endDate)
            ->first()->grand_total_amount ?? 0.0;
    }

    /**
     * Retrieves the total amount of purchase orders for a specific purchase requisition and period.
     *
     * @param int $requisitionId The ID of the purchase requisition.
     * @param string $startDate The start date of the period (YYYY-MM-DD).
     * @param string $endDate The end date of the period (YYYY-MM-DD).
     * @return float The total amount of purchase orders linked to the specified requisition within the period.
     */
    public function getTotalPurchaseOrderAmountByRequisitionAndPeriod(
        int $requisitionId,
        string $startDate,
        string $endDate,
    ): float {
        return $this->selectSum('grand_total_amount')
            ->where('purchase_requisition_id', $requisitionId)
            ->where('order_date >=', $startDate)
            ->where('order_date <=', $endDate)
            ->first()->grand_total_amount ?? 0.0;
    }

    /**
     * Retrieves the total amount of purchase orders for a specific department and period.
     *
     * @param int $departmentId The ID of the department.
     * @param string $startDate The start date of the period (YYYY-MM-DD).
     * @param string $endDate The end date of the period (YYYY-MM-DD).
     * @return float The total amount of purchase orders linked to requisitions from the specified department within the period.
     */
    public function getTotalPurchaseOrderAmountByDepartmentAndPeriod(
        int $departmentId,
        string $startDate,
        string $endDate,
    ): float {
        $result = $this->db
            ->table('purchase_orders as po')
            ->selectSum('po.grand_total_amount')
            ->join(
                'purchase_requisitions as pr',
                'pr.id = po.purchase_requisition_id',
            )
            ->where('pr.department_id', $departmentId)
            ->where('po.order_date >=', $startDate)
            ->where('po.order_date <=', $endDate)
            ->get()
            ->getRow();

        return (float) ($result->grand_total_amount ?? 0.0);
    }

    /**
     * Retrieves the total amount of purchase orders for a specific priority and period.
     *
     * @param string $priority The priority level (e.g., 'low', 'medium', 'high', 'urgent').
     * @param string $startDate The start date of the period (YYYY-MM-DD).
     * @param string $endDate The end date of the period (YYYY-MM-DD).
     * @return float The total amount of purchase orders linked to requisitions with the specified priority within the period.
     */
    public function getTotalPurchaseOrderAmountByPriorityAndPeriod(
        string $priority,
        string $startDate,
        string $endDate,
    ): float {
        $result = $this->db
            ->table('purchase_orders as po')
            ->selectSum('po.grand_total_amount')
            ->join(
                'purchase_requisitions as pr',
                'pr.id = po.purchase_requisition_id',
            )
            ->where('pr.priority', $priority)
            ->where('po.order_date >=', $startDate)
            ->where('po.order_date <=', $endDate)
            ->get()
            ->getRow();

        return (float) ($result->grand_total_amount ?? 0.0);
    }

    /**
     * Retrieves the total amount of all purchase orders for a given year.
     *
     * @param int $year The year to filter by.
     * @return float The total amount of purchase orders for the specified year.
     */
    public function getTotalPurchaseOrderAmountByYear(int $year): float
    {
        return $this->selectSum('grand_total_amount')
            ->where('YEAR(order_date)', $year)
            ->first()->grand_total_amount ?? 0.0;
    }

    /**
     * Retrieves the total amount of all purchase orders for a given month and year.
     *
     * @param int $month The month to filter by (1-12).
     * @param int $year The year to filter by.
     * @return float The total amount of purchase orders for the specified month and year.
     */
    public function getTotalPurchaseOrderAmountByMonth(
        int $month,
        int $year,
    ): float {
        return $this->selectSum('grand_total_amount')
            ->where('MONTH(order_date)', $month)
            ->where('YEAR(order_date)', $year)
            ->first()->grand_total_amount ?? 0.0;
    }

    /**
     * Retrieves the total amount of all purchase orders for a given quarter and year.
     *
     * @param int $quarter The quarter to filter by (1-4).
     * @param int $year The year to filter by.
     * @return float The total amount of purchase orders for the specified quarter and year.
     */
    public function getTotalPurchaseOrderAmountByQuarter(
        int $quarter,
        int $year,
    ): float {
        return $this->selectSum('grand_total_amount')
            ->where('QUARTER(order_date)', $quarter)
            ->where('YEAR(order_date)', $year)
            ->first()->grand_total_amount ?? 0.0;
    }

    /**
     * Retrieves the total amount of all purchase orders for a given day, month, and year.
     *
     * @param int $day The day to filter by (1-31).
     * @param int $month The month to filter by (1-12).
     * @param int $year The year to filter by.
     * @return float The total amount of purchase orders for the specified day, month, and year.
     */
    public function getTotalPurchaseOrderAmountByDay(
        int $day,
        int $month,
        int $year,
    ): float {
        return $this->selectSum('grand_total_amount')
            ->where('DAY(order_date)', $day)
            ->where('MONTH(order_date)', $month)
            ->where('YEAR(order_date)', $year)
            ->first()->grand_total_amount ?? 0.0;
    }

    /**
     * Retrieves the total amount of purchase orders grouped by month for a given year.
     *
     * @param int $year The year to filter by.
     * @return array An associative array where keys are month numbers (1-12) and values are total amounts.
     */
    public function getMonthlyPurchaseOrderAmounts(int $year): array
    {
        $results = $this->select(
            'MONTH(order_date) as month, SUM(grand_total_amount) as total_amount',
        )
            ->where('YEAR(order_date)', $year)
            ->groupBy('month')
            ->orderBy('month', 'ASC')
            ->findAll();

        $monthlyAmounts = array_fill(1, 12, 0.0); // Initialize all months with 0.00
        foreach ($results as $row) {
            $monthlyAmounts[(int) $row->month] = (float) $row->total_amount;
        }
        return $monthlyAmounts;
    }

    /**
     * Retrieves the total amount of purchase orders grouped by supplier for a given period.
     *
     * @param string $startDate The start date of the period (YYYY-MM-DD).
     * @param string $endDate The end date of the period (YYYY-MM-DD).
     * @return array An array of objects, each containing supplier_id, supplier_name, and total_amount.
     */
    public function getPurchaseOrderAmountsBySupplier(
        string $startDate,
        string $endDate,
    ): array {
        return $this->select(
            'suppliers.id as supplier_id, suppliers.name as supplier_name, SUM(purchase_orders.grand_total_amount) as total_amount',
        )
            ->join('suppliers', 'suppliers.id = purchase_orders.supplier_id')
            ->where('purchase_orders.order_date >=', $startDate)
            ->where('purchase_orders.order_date <=', $endDate)
            ->groupBy('suppliers.id, suppliers.name')
            ->orderBy('total_amount', 'DESC')
            ->findAll();
    }

    /**
     * Retrieves the total amount of purchase orders grouped by approval status for a given period.
     *
     * @param string $startDate The start date of the period (YYYY-MM-DD).
     * @param string $endDate The end date of the period (YYYY-MM-DD).
     * @return array An array of objects, each containing approval_status and total_amount.
     */
    public function getPurchaseOrderAmountsByStatus(
        string $startDate,
        string $endDate,
    ): array {
        return $this->select(
            'approval_status, SUM(grand_total_amount) as total_amount',
        )
            ->where('order_date >=', $startDate)
            ->where('order_date <=', $endDate)
            ->groupBy('approval_status')
            ->findAll();
    }

    /**
     * Retrieves the total amount of purchase orders grouped by item type for a given period.
     *
     * @param string $startDate The start date of the period (YYYY-MM-DD).
     * @param string $endDate The end date of the period (YYYY-MM-DD).
     * @return array An array of objects, each containing item_type and total_amount.
     */
    public function getPurchaseOrderAmountsByItemType(
        string $startDate,
        string $endDate,
    ): array {
        return $this->db
            ->table('purchase_orders as po')
            ->select(
                'poi.item_type, SUM(poi.line_total_amount) as total_amount',
            )
            ->join(
                'purchase_order_items as poi',
                'poi.purchase_order_id = po.id',
            )
            ->where('po.order_date >=', $startDate)
            ->where('po.order_date <=', $endDate)
            ->groupBy('poi.item_type')
            ->findAll();
    }

    /**
     * Retrieves the total amount of purchase orders grouped by raw material for a given period.
     *
     * @param string $startDate The start date of the period (YYYY-MM-DD).
     * @param string $endDate The end date of the period (YYYY-MM-DD).
     * @return array An array of objects, each containing raw_material_id, raw_material_name, and total_amount.
     */
    public function getPurchaseOrderAmountsByRawMaterial(
        string $startDate,
        string $endDate,
    ): array {
        return $this->db
            ->table('purchase_orders as po')
            ->select(
                'rm.id as raw_material_id, rm.name as raw_material_name, SUM(poi.line_total_amount) as total_amount',
            )
            ->join(
                'purchase_order_items as poi',
                'poi.purchase_order_id = po.id',
            )
            ->join('raw_materials as rm', 'rm.id = poi.raw_material_id', 'left')
            ->where('po.order_date >=', $startDate)
            ->where('po.order_date <=', $endDate)
            ->groupBy('rm.id, rm.name')
            ->findAll();
    }

    /**
     * Retrieves the total amount of purchase orders grouped by user (creator) for a given period.
     *
     * @param string $startDate The start date of the period (YYYY-MM-DD).
     * @param string $endDate The end date of the period (YYYY-MM-DD).
     * @return array An array of objects, each containing user_id, user_name, and total_amount.
     */
    public function getPurchaseOrderAmountsByUser(
        string $startDate,
        string $endDate,
    ): array {
        return $this->select(
            'users.id as user_id, CONCAT(users.first_name, " ", users.last_name) as user_name, SUM(purchase_orders.grand_total_amount) as total_amount',
        )
            ->join('users', 'users.id = purchase_orders.created_by')
            ->where('purchase_orders.order_date >=', $startDate)
            ->where('purchase_orders.order_date <=', $endDate)
            ->groupBy('users.id, user_name')
            ->findAll();
    }

    /**
     * Generate unique hash id
     */
    public function generateUniqueHashId()
    {
        // Generate 16 random bytes of binary data
        $randomBytes = random_bytes(9);

        // Convert the binary data to a hexadecimal string
        $hashId = bin2hex($randomBytes);

        return $hashId;
    }



    /**
     * Get the approved reference number
     */
    public function getApprovedPOs()
    {
        return $this->select('id, reference_number')
                    ->where('approval_status', 'approved')
                    ->orderBy('reference_number', 'DESC')
                    ->findAll();
    }


    /**
     * Get the latest reference number from the database.
     *
     * @return string|null The latest reference number or null if none exists.
     */
    /**
     * Get the latest reference number
     */
    public function getLatestReferenceNumber()
    {
        return $this->select('reference_number')
            ->orderBy('id', 'DESC')
            ->first();
    }
    



    /**
     * Generate the next sequential reference number for a Purchase Requisition (SR) for the current year.
     *
     * The reference number follows the format: XXXXXXX
     * - PI: A fixed prefix indicating Purchase Requisition.
     * - YYYY: The current year.
     * - XXXXXXX: A 7-digit incrementing number starting from 0001 each year.
     *
     * If a last reference number exists and is from the current year, this method increments its numeric part.
     * If no reference exists or the last reference is from a different year, numbering starts from 0001.
     *
     * @param object|null $lastReference The last reference object containing `reference_number` (e.g., "PR-0005051").
     * @return string The next formatted reference number (e.g., "PR-0005051").
     */

      public function generateNextReferenceNumber($lastReference)
    {
        // If there is no last reference, start from 1
        if (!$lastReference || !$lastReference->reference_number) {
            return sprintf('%07d', 1);
        }

        $lastReferenceNumber = $lastReference->reference_number;

        // Check if the reference number is already in the 7-digit format
        if (preg_match('/^\d{7}$/', $lastReferenceNumber)) {
            // It's already a 7-digit number, just increment it
            $lastNumber = (int) $lastReferenceNumber;
            $newNumber = $lastNumber + 1;
            return sprintf('%07d', $newNumber);
        }

        // Try to extract number from hyphen-separated format
        $lastParts = explode('-', $lastReferenceNumber);

        // If we have multiple parts, try to find the numeric part
        if (count($lastParts) > 1) {
            // Look for the numeric part (could be in different positions)
            foreach ($lastParts as $part) {
                if (is_numeric($part)) {
                    $lastNumber = (int) $part;
                    $newNumber = $lastNumber + 1;
                    return sprintf('%07d', $newNumber);
                }
            }
        } else {
            // If it's not hyphen-separated, try to extract the number directly
            if (is_numeric($lastReferenceNumber)) {
                $lastNumber = (int) $lastReferenceNumber;
                $newNumber = $lastNumber + 1;
                return sprintf('%07d', $newNumber);
            }
        }

        // Fallback: if nothing works, start from 1
        return sprintf('%07d', 1);
    }

    

    /**
     * Generates a unique and sequential reference number for financial documents such as requisitions.
     *
     * The generated reference number follows the format: PREFIX-YYYY-XXXX
     * - PREFIX: "PR" for Purchase requisitions (Purchase Orders), "PO".
     * - YYYY: The current year.
     * - XXXX: A 4-digit incrementing number that resets every year per document type.
     *
     * The method:
     * - Checks if there is already a number tracker entry for the given type and year.
     * - If found, it increments the last used number and updates the tracker.
     * - If not found, it initializes a new entry starting with 0001.
     * - Uses a database transaction to ensure atomicity and consistency.
     *
     * @param string $type The document type, either 'purchase_requisition' or 'purchase_orders'. Defaults to 'purchase_requisition'.
     * @return string The generated reference number, e.g., "PR-2025-0003" or "PO-2025-0001".
     * @throws \RuntimeException If the database transaction fails.
     */
    public function generateReferenceNumber(
        string $type = 'purchase_orders',
    ): string {
        $db = \Config\Database::connect();
        $referenceNumber = '';

        // Start transaction to lock the tracker table row
        $db->transStart();

        // Check if an entry exists for the type and year
        $query = $db
            ->table('purchasing_number_tracker')
            ->where(['type' => $type])
            ->get();

        if ($query->getNumRows() > 0) {
            // Increment the last number
            $row = $query->getRow();
            $newNumber = $row->last_number + 1;

            // Update the last number
            $db->table('purchasing_number_tracker')
                ->where(['type' => $type])
                ->update(['last_number' => $newNumber]);
        } else {
            // Create an entry for the new type and year
            $newNumber = 1;
            $db->table('purchasing_number_tracker')->insert([
                'type' => $type,
                'last_number' => $newNumber,
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            // If the transaction failed, throw an exception
            throw new RuntimeException(
                'Failed to generate reference number for type: ' . $type,
            );
        }

        // Determine the prefix based on the type
        $prefix = match ($type) {
            'purchase_orders' => 'PO',
            default => 'PO', // Defaults to SR for 'store_requisitions'
        };

        // Format the reference number (e.g., "0005051")
        $referenceNumber = sprintf('%07d', $newNumber);

        return $referenceNumber;
    }



    /**
     * Creates a new Purchase Order from an improved Purchase Requisition.
     * Handles validation, ID generation, item copying, and status updates.
     *
     * @param int $prId
     * @param array $data Input data (supplier_id, expected_delivery_date, etc.)
     * @param int $userId ID of the user creating the PO
     * @return array Result ['success' => bool, 'hash_id' => string|null, 'message' => string]
     * @throws \Exception
     */
    public function createPOFromPR(int $prId, array $data, int $userId): array
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $prModel = new PurchaseRequisitionModel();
            $prItemsModel = new PurchaseRequisitionItemModel();
            $poItemsModel = new PurchaseOrderItemModel();

            // Validate PR
            $pr = $prModel->find($prId);
            if (!$pr) {
                throw new \Exception('PR not found');
            }
            if ($pr->approval_status !== 'approved') {
                throw new \Exception('PR must be approved');
            }
            if ($pr->converted_to_po_id) {
                throw new \Exception('PR already converted to PO');
            }

            // Generate IDs
            $hashId = $this->generateUniqueHashId();
            $lastReferenceNumber = $this->getLatestReferenceNumber();
            $referenceNumber = $this->generateNextReferenceNumber(
                $lastReferenceNumber,
            );

            // Prepare PO Data
            $poData = [
                'hash_id' => $hashId,
                'reference_number' => $referenceNumber,
                'purchase_requisition_id' => $prId,
                'supplier_id' => $data['supplier_id'],
                'order_date' => $data['expected_delivery_date'],
                'expected_delivery_date' => $data['expected_delivery_date'],
                'payment_terms' => $data['payment_terms'] ?? null,
                'notes' => $data['notes'] ?? null,
                'item_type' => 'consumable', // Default based on original code
                'approval_status' => 'draft',
                'user_id' => $userId,
                'created_by' => $userId,
            ];

            // Insert PO
            $poId = $this->protect(false)->insert($poData);
            if (!$poId) {
                throw new \Exception('Failed to create PO');
            }

            // Copy Items
            $prItems = $prItemsModel
                ->where('purchase_requisition_id', $prId)
                ->findAll();
            $subtotal = 0;

            foreach ($prItems as $prItem) {
                $poItemData = [
                    'item_type' => 'consumable',
                    'expected_delivery_date' => $data['expected_delivery_date'],
                    'purchase_order_id' => $poId,
                    'pr_item_id' => $prItem->id,
                    'item_id' => $prItem->item_id,
                    'item_code' => $prItem->code,
                    'item_description' => $prItem->description,
                    'ordered_qty' => $prItem->quantity,
                    'unit_of_measure' => $prItem->unit_of_measure,
                    // Initial values
                    'unit_price' => 0,
                    'line_total' => 0,
                    'line_total_amount' => 0,
                ];
                $poItemsModel->insert($poItemData);
                // $subtotal calculation effectively 0 here since unit_price is 0, but keeping logic structure
            }

            // Update PO Totals (if needed, currently 0)
            $this->protect(false)->update($poId, [
                'sub_total_amount' => 0,
                'total_amount' => 0,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);

            // Update PR Status
            $prModel->update($prId, [
                'approval_status' => 'converted_to_po',
                'converted_to_po_id' => $poId,
                'is_converted_to_po' => 1,
                'converted_at' => date('Y-m-d H:i:s'),
                'converted_by' => $userId,
            ]);

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception('Transaction failed');
            }

            return ['success' => true, 'hash_id' => $hashId];
        } catch (\Exception $e) {
            $db->transRollback();
            // Re-throw or return error
            throw $e;
        }
    }

    /**
     * Creates a Purchase Order from a Purchase Requisition
     *
     * This method performs the core conversion logic, transforming a Purchase Requisition
     * (internal inventory request) into a Purchase Requisition (external procurement document).
     * It operates within a database transaction to ensure data consistency and integrity.
     *
     * Process Flow:
     * 1. Retrieves the source Purchase Requisition and its items
     * 2. Generates a new reference number for the Purchase Order
     * 3. Creates the Purchase Order header with mapped data
     * 4. Copies and transforms items from PR to PO format
     * 5. Marks the source PR as converted to prevent duplicate conversions
     *
     * Database Transaction Benefits:
     * - Atomic operation: All steps succeed or fail together
     * - Data consistency: Prevents partial conversions
     * - Rollback capability: Automatically reverts on errors
     * - Integrity: Maintains referential relationships between documents
     *
     * @param int $prId The ID of the Purchase Requisition to convert
     * @return int|false Returns the new Purchase Order ID on success, false on failure
     *
     * @throws \Exception Propagates database exceptions if transaction fails
     *
     * Dependencies:
     * - Relies on sequential reference number generation (getLatestReferenceNumber, generateNextReferenceNumber)
     * - Assumes specific database schema with required fields
     * - Requires 'is_converted_to_po' field in purchase_requisitions table
     *
     * Data Mapping Notes:
     * - purchase_requisition_id: Creates audit trail linking PO back to PR
     * - approval_status: Set to 'draft' for Storekeeper review before submission
     * - item_type/sourcing_type/priority: Default values can be configured based on business rules
     */
    public function createFromPurchaseRequisition($prId)
    {
        // Initialize database connection for transaction management
        $db = \Config\Database::connect();

        // Initialize Store Requisition model (though not used in current implementation,
        // kept for potential future business logic validation)
        $prModel = model(PurchaseRequisitionModel::class);

        /**
         * STEP 1: Retrieve Source Data
         * Fetches the Store Requisition header and its line items.
         * Consider adding validation here to ensure:
         * - SR exists and is in a convertible state
         * - SR hasn't already been converted
         * - User has permission to convert this SR
         */

        $pr = $prModel->getPRsById($prId);

        $prItems = $db
            ->table('purchase_requisition_items')
            ->where('purchase_requisition_id', $prId)
            ->get()
            ->getResult();

        // Validate that PR exists before proceeding
        if (!$pr) {
            throw new \Exception("Purchase Requisition #{$prId} not found");
        }

        // Validate that PR hasn't already been converted
        if (!empty($pr->is_converted_to_po)) {
            throw new \Exception(
                "Purchase Requisition #{$prId} has already been converted to a Purchase Order",
            );
        }

        // Begin database transaction to ensure all operations succeed or fail together
        $db->transStart();

        /**
         * STEP 2: Generate Reference Number
         * Creates a sequential reference number for the new Purchase Requisition.
         * Business Rules:
         * - Typically follows company numbering scheme (e.g., PR-2024-00123)
         * - Sequential for easy tracking and auditing
         * - Should be unique and non-repeating
         */
        $lastReferenceNumber = $this->getLatestReferenceNumber();
        $referenceNumber = $this->generateNextReferenceNumber(
            $lastReferenceNumber,
        );

        $hashId = $this->generateUniqueHashId();
        $procurementOfficerId = auth()->id();

        /**
         * STEP 3: Create Purchase Requisition Header
         * Maps data from Store Requisition to Purchase Requisition with appropriate defaults.
         * Field Mapping Strategy:
         * - Direct copies: Data that transfers 1:1 (department_id, requested_by_user_id)
         * - System-generated: Reference numbers, timestamps
         * - Business logic defaults: Item type, sourcing, priority
         * - Audit trail: Link back to original SR, conversion notes
         */
        $poData = [
            // System-generated identifier
            'hash_id' => $hashId,
            'reference_number' => $referenceNumber,
            'order_date' => $this->today,
            'supplier_id' => null,

            // Direct mapping from PR
            'user_id' => $procurementOfficerId, // THE PROCUREMENTOFFICER
            'created_by' => $procurementOfficerId, // THE PROCUREMENTOFFICER

            // Timestamps and system data
            'created_at' => $this->now,
            'updated_at' => $this->now,

            // Audit trail - links PO back to source PR
            'purchase_requisition_id' => $prId,
            //'is_converted_from_sr' => 1,

            // Business logic defaults (consider making these configurable)
            'approval_status' => 'draft', // Requires Storekeeper review before submission
            'item_type' => 'finished_good', // Default, could be derived from item analysis
            
            // Informational notes for tracking
            'notes' =>
                'Converted from Purchase Requisition #' .
                $pr->reference_number .
                (isset($pr->purpose) ? ' - Purpose: ' . $pr->purpose : ''),
        ];

        // Insert PR header and capture the new ID for item linking
        $db->table('purchase_orders')->insert($poData);
        $newPoId = $db->insertID();

        /**
         * STEP 4: Create Purchase Requisition Items
         * Transforms SR items to PR items with necessary field mapping.
         * Key Considerations:
         * - Item quantities are copied directly (no adjustment)
         * - Descriptions are preserved for clarity
         * - Unit of measure maintains consistency
         * - Additional PR-specific fields (budget codes, cost centers) could be added here
         */

        foreach ($prItems as $item) {
            $poItemData = [
                // Link to parent PR
                'purchase_order_id' => $newPoId,

                // Default values (could be item-category specific)
                'item_type' => 'finished_good',

                // Item details from SR
                'item_id' => $item->item_id,
                'item_code' => $item->code,
                'item_description' => $item->description,
                'quantity' => $item->quantity,
                'ordered_qty' => $item->quantity,
                'unit_of_measure' => $item->unit_of_measure,

                // Optional fields to consider adding:
                'unit_price' => 0.0, // For budget tracking
                //'delivery_date' => $this->today, // Based on delivery needs
                //'expected_delivery_date' => $this->today,
            ];

            $db->table('purchase_order_items')->insert($poItemData);
        }

        /**
         * STEP 5: Update Source Purchase Requisition
         * Marks the original PR as converted to prevent duplicate conversions.
         * Business Rules:
         * - The 'is_converted_to_pr' flag controls UI visibility (hides convert button)
         * - Original PR remains as historical record
         * - Consider also updating status field if PR lifecycle includes "converted" state
         * 'draft','pending','pending_supervisor','pending_procurement','approved','rejected','issued','converted_to_pr','converted_to_po'
         */
        $db->table('purchase_requisitions')
            ->where('id', $prId)
            ->update([
                'is_converted_to_po' => 1,
                'converted_at' => $this->now,
                'converted_to_po_id' => $newPoId,
                'approval_status' => 'converted_to_po',
                'converted_by' => $procurementOfficerId, // TRACK WHO DID IT
            ]);

        // Complete transaction - automatically commits if all operations succeed
        $db->transComplete();

        /**
         * Return Results:
         * - Success: Returns new PR ID for redirection to edit page
         * - Failure: Returns false, transaction automatically rolls back
         *
         * Post-Conversion Considerations:
         * 1. The PR is in 'draft' status and requires Storekeeper review
         * 2. Storekeeper should add vendor details, pricing, and terms
         * 3. Approval workflow would begin after Storekeeper submits
         * 4. Consider triggering notifications to purchasing department
         */
        return $db->transStatus() ? $hashId : false;
    }



    /**
     * Retrieves all Purchase Orders that are ready to be received.
     *
     * @return array
     */
    public function getPendingArrivals()
    {
        // We only want POs that are fully approved
        // and not marked as 'completed' or 'closed'
        return $this->select('purchase_orders.id, purchase_orders.reference_number, purchase_orders.supplier_id')
                    ->where('purchase_orders.approval_status', 'approved')
                    ->whereIn('purchase_orders.status', ['open', 'partial'])
                    ->orderBy('purchase_orders.created_at', 'DESC')
                    ->findAll();
    }

}
