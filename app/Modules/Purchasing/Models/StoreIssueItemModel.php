<?php

namespace App\Modules\Purchasing\Models;

use CodeIgniter\Model;
use CodeIgniter\I18n\Time;

use App\Modules\Purchasing\Models\StoreIssueVoucherModel;

class StoreIssueItemModel extends Model
{
    protected $table = 'store_issue_items';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'object';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'id',
        'siv_id',
        'item_id',
        'item_code',
        'item_description',
        'quantity_issued',
        'unit_of_measure',
        'unit_cost',
        'total_cost',
        'unit_price',
        'batch_id',
        'warehouse_location_id',
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    /**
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