<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Models;

use App\Modules\Inventory\Entities\StockTransferItemEntity;
use CodeIgniter\Model;

/**
 * Class StockTransferItemModel
 *
 * Query builder and data mapping for the `stock_transfer_items` table.
 * Adheres to TEKHAF v3.0: Query construction and entity mapping only.
 */
class StockTransferItemModel extends Model
{
    protected $table            = 'stock_transfer_items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = StockTransferItemEntity::class;
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

     protected $allowedFields = [
         'stock_transfer_id',
         'item_id',
         'requested_qty',
         'dispatched_qty',
         'received_qty',
         'bin_id',
         'mfg_part_no',
         'serial_number',
         'unit_cost',
         'total_cost',
         'remark',
     ];

    // Dates & Audit timestamps
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
     protected $validationRules = [
         'stock_transfer_id' => [
             'label' => 'Stock Transfer',
             'rules' => 'required|is_natural_no_zero',
         ],
         'item_id' => [
             'label' => 'Item',
             'rules' => 'required|is_natural_no_zero',
         ],
         'requested_qty' => [
             'label' => 'Requested Quantity',
             'rules' => 'required|numeric|greater_than[0]',
         ],
         'dispatched_qty' => [
             'label' => 'Dispatched Quantity',
             'rules' => 'permit_empty|numeric|greater_than_equal_to[0]',
         ],
         'received_qty' => [
             'label' => 'Received Quantity',
             'rules' => 'permit_empty|numeric|greater_than_equal_to[0]',
         ],
         'bin_id' => [
             'label' => 'Storage Bin',
             'rules' => 'permit_empty|is_natural_no_zero',
         ],
         'mfg_part_no' => [
             'label' => 'MFG Part No',
             'rules' => 'permit_empty|trim|max_length[100]',
         ],
         'serial_number' => [
             'label' => 'Serial Number',
             'rules' => 'permit_empty|trim|max_length[100]',
         ],
         'unit_cost' => [
             'label' => 'Unit Cost',
             'rules' => 'permit_empty|decimal',
         ],
         'total_cost' => [
             'label' => 'Total Cost',
             'rules' => 'permit_empty|decimal',
         ],
         'remark' => [
             'label' => 'Remark',
             'rules' => 'permit_empty|trim|max_length[255]',
         ],
     ];

    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    /**
     * Retrieve all items belonging to a stock transfer with joined item details.
     *
     * @return list<StockTransferItemEntity>
     */
    public function getItemsByTransfer(int $transferId): array
    {
        $builder = $this->builder();
        $builder->select('
            stock_transfer_items.*,
            i.code AS item_code,
            i.title AS item_title,
            i.stocking_unit_measurement AS uom,
            wb.code AS bin_code
        ');

        $builder->join('items AS i', 'i.id = stock_transfer_items.item_id', 'left');
        $builder->join('warehouse_bins AS wb', 'wb.id = stock_transfer_items.bin_id', 'left');

        $builder->where('stock_transfer_items.stock_transfer_id', $transferId)
            ->orderBy('stock_transfer_items.id', 'ASC');

        $rows = $builder->get()->getResult();

        return array_map(
            static fn (object $row): StockTransferItemEntity => new StockTransferItemEntity((array) $row),
            $rows
        );
    }

    /**
     * Delete all items belonging to a stock transfer.
     */
    public function deleteByTransfer(int $transferId): bool
    {
        return (bool) $this->where('stock_transfer_id', $transferId)->delete();
    }
}