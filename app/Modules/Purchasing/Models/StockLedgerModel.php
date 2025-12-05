<?php

namespace App\Modules\Purchasing\Models;

use CodeIgniter\Model;
use CodeIgniter\I18n\Time;

class StockLedgerModel extends Model
{
    protected $table = 'stock_ledger';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'batch_id',
        'transaction_type',
        'transaction_reference_id',
        'transaction_reference_table',
        'quantity',
        'balance',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    /**
     * Adds a new entry to the stock ledger.
     */
    public function addEntry(array $data)
    {
        return $this->insert($data);
    }    
}
