<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Entities;

use CodeIgniter\Entity\Entity;

/**
 * Class StockTransferItemEntity
 *
 * Domain Entity representing an individual line item in a Stock Transfer.
 *
 * @property int|null    $id
 * @property int         $stock_transfer_id
 * @property int         $item_id
 * @property float       $requested_qty
 * @property float       $dispatched_qty
 * @property float       $received_qty
 * @property int|null    $bin_id
 * @property string|null $created_at
 * @property string|null $updated_at
 *
 * // Virtual / Joined properties:
 * @property string|null $item_code
 * @property string|null $item_title
 * @property string|null $bin_code
 * @property string|null $uom
 */
class StockTransferItemEntity extends Entity
{
    protected $casts = [
        'id'                => 'integer',
        'stock_transfer_id' => 'integer',
        'item_id'           => 'integer',
        'requested_qty'     => 'float',
        'dispatched_qty'    => 'float',
        'received_qty'      => 'float',
        'bin_id'            => '?integer',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    /**
     * Calculate variance between dispatched and received quantity.
     */
    public function getVariance(): float
    {
        return round((float) $this->dispatched_qty - (float) $this->received_qty, 2);
    }

    /**
     * Check if receiving had a variance (shortage or excess).
     */
    public function hasVariance(): bool
    {
        return abs($this->getVariance()) > 0.0001;
    }

    /**
     * Check if line item was fully received according to dispatched quantity.
     */
    public function isFullyReceived(): bool
    {
        return (float) $this->received_qty >= (float) $this->dispatched_qty && (float) $this->dispatched_qty > 0;
    }
}
