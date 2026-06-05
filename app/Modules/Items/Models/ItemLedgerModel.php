<?php

namespace App\Modules\Items\Models;

use CodeIgniter\Model;

class ItemLedgerModel extends Model
{
    protected $table            = 'item_ledger';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'object';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    
    protected $allowedFields = [
        'item_id',
        'warehouse_location_id',
        'movement_type',
        'quantity',
        'source_document',
        'reference_id',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';
}