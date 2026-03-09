<?php

namespace App\Modules\Purchasing\Models;

use CodeIgniter\Model;
use CodeIgniter\I18n\Time;

class POReceivingStatusModel extends Model
{
    protected $table            = 'purchase_order_receiving_status';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    
    protected $allowedFields    = [
        'purchase_order_id',
        'purchase_order_item_id',
        'ordered_quantity',
        'received_quantity',
        'last_received_at',
    ];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = '';
    protected $updatedField  = '';
    protected $deletedField  = '';

    // Validation
    protected $validationRules = [
        'purchase_order_id' => 'required|integer',
        'purchase_order_item_id' => 'required|integer',
        'ordered_quantity' => 'required|decimal|greater_than[0]',
        'received_quantity' => 'permit_empty|decimal|greater_than_equal_to[0]',
    ];

    protected $validationMessages = [
        'purchase_order_id' => [
            'required' => 'Purchase Order ID is required.',
            'integer' => 'Purchase Order ID must be a valid integer.',
        ],
        'purchase_order_item_id' => [
            'required' => 'Purchase Order Item ID is required.',
            'integer' => 'Purchase Order Item ID must be a valid integer.',
        ],
        'ordered_quantity' => [
            'required' => 'Ordered quantity is required.',
            'decimal' => 'Ordered quantity must be a valid number.',
            'greater_than' => 'Ordered quantity must be greater than 0.',
        ],
        'received_quantity' => [
            'decimal' => 'Received quantity must be a valid number.',
            'greater_than_equal_to' => 'Received quantity cannot be negative.',
        ],
    ];

    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    /**
     * Get receiving status for a specific Purchase Order
     *
     * @param int $purchaseOrderId
     * @return array
     */
    public function getStatusByPurchaseOrder(int $purchaseOrderId): array
    {
        return $this->select('
                purchase_order_receiving_status.*,
                purchase_order_items.item_code,
                purchase_order_items.item_description,
                purchase_order_items.unit_of_measure,
                (purchase_order_receiving_status.ordered_quantity - purchase_order_receiving_status.received_quantity) as remaining_quantity,
                CASE 
                    WHEN purchase_order_receiving_status.received_quantity >= purchase_order_receiving_status.ordered_quantity 
                    THEN TRUE 
                    ELSE FALSE 
                END as is_fully_received
            ')
            ->join('purchase_order_items', 'purchase_order_items.id = purchase_order_receiving_status.purchase_order_item_id')
            ->where('purchase_order_receiving_status.purchase_order_id', $purchaseOrderId)
            ->findAll();
    }

    /**
     * Get receiving status for a specific PO Item
     *
     * @param int $purchaseOrderItemId
     * @return object|null
     */
    public function getStatusByPOItem(int $purchaseOrderItemId): ?object
    {
        return $this->select('
                purchase_order_receiving_status.*,
                (purchase_order_receiving_status.ordered_quantity - purchase_order_receiving_status.received_quantity) as remaining_quantity,
                CASE 
                    WHEN purchase_order_receiving_status.received_quantity >= purchase_order_receiving_status.ordered_quantity 
                    THEN TRUE 
                    ELSE FALSE 
                END as is_fully_received
            ')
            ->where('purchase_order_item_id', $purchaseOrderItemId)
            ->first();
    }

    /**
     * Initialize receiving status for a Purchase Order
     * Call this when PO is approved/sent to vendor
     *
     * @param int $purchaseOrderId
     * @return bool
     */
    public function initializeForPurchaseOrder(int $purchaseOrderId): bool
    {
        $db = \Config\Database::connect();
        
        try {
            // Get all items from the PO
            $poItemModel = new PurchaseOrderItemModel();
            $poItems = $poItemModel->where('purchase_order_id', $purchaseOrderId)->findAll();

            if (empty($poItems)) {
                return false;
            }

            // Check if already initialized
            $existing = $this->where('purchase_order_id', $purchaseOrderId)->first();
            if ($existing) {
                return true; // Already initialized
            }

            // Insert status record for each item
            foreach ($poItems as $item) {
                $data = [
                    'purchase_order_id' => $purchaseOrderId,
                    'purchase_order_item_id' => $item->id,
                    'ordered_quantity' => $item->quantity,
                    'received_quantity' => 0,
                    'last_received_at' => null,
                ];

                $this->insert($data);
            }

            return true;

        } catch (\Exception $e) {
            log_message('error', 'Failed to initialize receiving status: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Update received quantity for a PO item
     *
     * @param int $purchaseOrderItemId
     * @param float $additionalQuantity
     * @return bool
     */
    public function updateReceivedQuantity(int $purchaseOrderItemId, float $additionalQuantity): bool
    {
        $status = $this->where('purchase_order_item_id', $purchaseOrderItemId)->first();

        if (!$status) {
            log_message('error', "Receiving status not found for PO Item ID: {$purchaseOrderItemId}");
            return false;
        }

        $newReceivedQty = $status->received_quantity + $additionalQuantity;

        return $this->update($status->id, [
            'received_quantity' => $newReceivedQty,
            'last_received_at' => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Check if a Purchase Order is fully received
     *
     * @param int $purchaseOrderId
     * @return bool
     */
    public function isPurchaseOrderFullyReceived(int $purchaseOrderId): bool
    {
        $status = $this->select('
                SUM(ordered_quantity) as total_ordered,
                SUM(received_quantity) as total_received
            ')
            ->where('purchase_order_id', $purchaseOrderId)
            ->first();

        if (!$status) {
            return false;
        }

        return floatval($status->total_received) >= floatval($status->total_ordered);
    }

    /**
     * Get PO completion percentage
     *
     * @param int $purchaseOrderId
     * @return float
     */
    public function getCompletionPercentage(int $purchaseOrderId): float
    {
        $status = $this->select('
                SUM(ordered_quantity) as total_ordered,
                SUM(received_quantity) as total_received
            ')
            ->where('purchase_order_id', $purchaseOrderId)
            ->first();

        if (!$status || floatval($status->total_ordered) == 0) {
            return 0.00;
        }

        $percentage = (floatval($status->total_received) / floatval($status->total_ordered)) * 100;
        
        return round($percentage, 2);
    }

    /**
     * Get items with remaining quantities for receiving
     *
     * @param int $purchaseOrderId
     * @return array
     */
    public function getItemsWithRemainingQuantities(int $purchaseOrderId): array
    {
        return $this->select('
                purchase_order_receiving_status.*,
                purchase_order_items.item_code,
                purchase_order_items.item_description,
                purchase_order_items.unit_of_measure,
                purchase_order_items.unit_price,
                purchase_order_items.raw_material_id,
                (purchase_order_receiving_status.ordered_quantity - purchase_order_receiving_status.received_quantity) as remaining_quantity
            ')
            ->join('purchase_order_items', 'purchase_order_items.id = purchase_order_receiving_status.purchase_order_item_id')
            ->where('purchase_order_receiving_status.purchase_order_id', $purchaseOrderId)
            ->having('remaining_quantity >', 0)
            ->findAll();
    }

    /**
     * Get receiving history summary
     *
     * @param int $purchaseOrderId
     * @return array
     */
    public function getReceivingSummary(int $purchaseOrderId): array
    {
        $statuses = $this->getStatusByPurchaseOrder($purchaseOrderId);

        $summary = [
            'total_items' => count($statuses),
            'fully_received_items' => 0,
            'partially_received_items' => 0,
            'not_received_items' => 0,
            'total_ordered_qty' => 0,
            'total_received_qty' => 0,
            'total_remaining_qty' => 0,
            'completion_percentage' => 0,
        ];

        foreach ($statuses as $status) {
            $summary['total_ordered_qty'] += floatval($status->ordered_quantity);
            $summary['total_received_qty'] += floatval($status->received_quantity);
            $summary['total_remaining_qty'] += floatval($status->remaining_quantity);

            if (floatval($status->received_quantity) >= floatval($status->ordered_quantity)) {
                $summary['fully_received_items']++;
            } elseif (floatval($status->received_quantity) > 0) {
                $summary['partially_received_items']++;
            } else {
                $summary['not_received_items']++;
            }
        }

        if ($summary['total_ordered_qty'] > 0) {
            $summary['completion_percentage'] = round(
                ($summary['total_received_qty'] / $summary['total_ordered_qty']) * 100, 
                2
            );
        }

        return $summary;
    }

    /**
     * Delete receiving status for a Purchase Order
     * Call this if PO is cancelled/deleted
     *
     * @param int $purchaseOrderId
     * @return bool
     */
    public function deleteByPurchaseOrder(int $purchaseOrderId): bool
    {
        return $this->where('purchase_order_id', $purchaseOrderId)->delete();
    }

    /**
     * Get PO items that are overdue for delivery
     *
     * @param int $daysOverdue
     * @return array
     */
    public function getOverdueItems(int $daysOverdue = 7): array
    {
        return $this->select('
                purchase_order_receiving_status.*,
                purchase_orders.reference_number as po_number,
                purchase_orders.delivery_date,
                purchase_order_items.item_code,
                purchase_order_items.item_description,
                (purchase_order_receiving_status.ordered_quantity - purchase_order_receiving_status.received_quantity) as remaining_quantity,
                DATEDIFF(CURDATE(), purchase_orders.delivery_date) as days_overdue
            ')
            ->join('purchase_orders', 'purchase_orders.id = purchase_order_receiving_status.purchase_order_id')
            ->join('purchase_order_items', 'purchase_order_items.id = purchase_order_receiving_status.purchase_order_item_id')
            ->where('purchase_orders.delivery_date <', date('Y-m-d'))
            ->having('remaining_quantity >', 0)
            ->having('days_overdue >=', $daysOverdue)
            ->findAll();
    }

    /**
     * Validate that receiving quantity doesn't exceed ordered quantity
     *
     * @param int $purchaseOrderItemId
     * @param float $receivingQuantity
     * @return bool
     */
    public function validateReceivingQuantity(int $purchaseOrderItemId, float $receivingQuantity): bool
    {
        $status = $this->getStatusByPOItem($purchaseOrderItemId);

        if (!$status) {
            return false;
        }

        $newTotal = floatval($status->received_quantity) + $receivingQuantity;
        
        // Allow some tolerance (e.g., 5% over)
        $tolerance = floatval($status->ordered_quantity) * 0.05;
        $maxAllowed = floatval($status->ordered_quantity) + $tolerance;

        return $newTotal <= $maxAllowed;
    }
}