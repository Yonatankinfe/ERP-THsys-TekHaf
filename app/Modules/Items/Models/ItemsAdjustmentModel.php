<?php

namespace App\Modules\Items\Models;

use CodeIgniter\Model;

class ItemsAdjustmentModel extends Model
{
    protected $table            = 'items_adjustments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'item_id',
        'adjustment_date',
        'adjustment_type',
        'quantity',
        'previous_stock',
        'new_stock',
        'reason',
        'notes',
        'reference_no',
        'created_by'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'item_id'         => 'required|integer',
        'adjustment_date' => 'required|valid_date',
        'adjustment_type' => 'required|in_list[add,subtract,set]',
        'quantity'        => 'required|decimal',
        'reason'          => 'permit_empty|max_length[255]',
    ];

    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = ['updateItemStock'];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    /**
     * Get adjustments with item details
     */
    public function getAdjustmentsWithItems($limit = null, $offset = null)
    {
        $builder = $this->db->table($this->table)
            ->select('items_adjustments.*, items.title as item_name, items.code as item_code, items.stocking_unit_measurement as unit_of_measure')
            ->join('items', 'items.id = items_adjustments.item_id', 'left')
            ->orderBy('items_adjustments.created_at', 'DESC');

        if ($limit !== null) {
            $builder->limit($limit, $offset);
        }

        return $builder->get()->getResultArray();
    }

    /**
     * Get adjustments by item
     */
    public function getAdjustmentsByItem($itemId)
    {
        return $this->where('item_id', $itemId)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    /**
     * Update item stock after adjustment
     */
    protected function updateItemStock(array $data)
    {
        if (!isset($data['id'])) {
            return $data;
        }

        $adjustment = $this->find($data['id']);
        if (!$adjustment) {
            return $data;
        }

        $itemModel = new \App\Modules\Items\Models\ItemModel();
        $itemModel->update($adjustment['item_id'], [
            'current_quantity' => $adjustment['new_stock']
        ]);

        return $data;
    }

    /**
     * Calculate new stock based on adjustment type
     */
    public function calculateNewStock($itemId, $adjustmentType, $quantity)
    {
        $itemModel = new \App\Modules\Items\Models\ItemModel();
        $item = $itemModel->find($itemId);

        if (!$item) {
            return null;
        }

        $currentStock = $item->current_quantity ?? 0;
        $newStock = 0;

        switch ($adjustmentType) {
            case 'add':
                $newStock = $currentStock + $quantity;
                break;
            case 'subtract':
                $newStock = $currentStock - $quantity;
                break;
            case 'set':
                $newStock = $quantity;
                break;
        }

        return [
            'previous_stock' => $currentStock,
            'new_stock' => $newStock
        ];
    }
}