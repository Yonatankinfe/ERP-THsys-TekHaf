<?php

namespace App\Modules\Purchasing\Models;

use CodeIgniter\Model;
use CodeIgniter\I18n\Time;

use App\Modules\Purchasing\Models\RawMaterialBatchModel;
use App\Modules\Purchasing\Models\StoreIssueVoucherModel;

class StoreIssueVoucherItemModel extends Model
{
    protected $table = 'store_issue_voucher_items';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'siv_id',
        'item_id',
        'item_type',
        'item_code',
        'item_description',
        'quantity_issued',
        'unit_of_measure',
        'batch_id',
        'warehouse_location_id',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    /*
    *

    */

    public function getItemsForSIV($sivId)
    {
        return $this->where('siv_id', $sivId)->findAll();
    }

    /**
     * Deletes all items associated with a given goods receiving voucher.
     *
     * @param int $grvId The ID of the goods receiving voucher.
     * @return bool True if the deletion was successful, false otherwise.
     */
    public function deleteItemsBySIVId(int $sivId): bool
    {
        return $this->where('siv_id', $sivId)->delete();
    }

    
}
