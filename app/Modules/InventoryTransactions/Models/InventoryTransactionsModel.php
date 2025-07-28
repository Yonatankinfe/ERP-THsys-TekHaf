<?php

namespace App\Modules\InventoryTransactions\Models;

use CodeIgniter\Model;

class InventoryTransactionsModel extends Model
{
    protected $table = 'inventory_transactions';
    protected $primaryKey = 'id';
    protected $returnType     = 'object';
    protected $allowedFields = [
        'transaction_type',
        'reference_id',
        'transaction_date',
        'reference',
        'item_id',
        'quantity',
        'remarks',
    ];

    // Relationships with the Items model
    public function getItemTransactions($itemId)
    {
        return $this->where('item_id', $itemId)->findAll();
    }

    // Calculate current stock for an item
    public function getCurrentStock($itemId)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('inventory_transactions');
        $builder->selectSum('quantity');
        $builder->where('item_id', $itemId);
        $result = $builder->get()->getRow();

        return $result->quantity ?? 0; // Return the calculated stock or 0 if no transactions
    }
}
