<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Entities;

use App\Modules\Inventory\Constants\StockTransferStatus;
use CodeIgniter\Entity\Entity;

/**
 * Class StockTransferEntity
 *
 * Domain Entity representing a Stock Transfer Voucher in THSys ERP.
 *
 * @property int|null    $id
 * @property string      $transfer_number
 * @property int         $source_warehouse_id
 * @property int         $target_warehouse_id
 * @property string      $status
 * @property int         $requested_by
 * @property int|null    $approved_by
 * @property string      $transfer_date
 * @property string|null $notes
 * @property string|null $approval_remarks
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property string|null $deleted_at
 *
 * // Virtual / Joined properties:
 * @property string|null $source_warehouse_name
 * @property string|null $source_warehouse_code
 * @property string|null $target_warehouse_name
 * @property string|null $target_warehouse_code
 * @property string|null $requester_name
 * @property string|null $approver_name
 * @property list<StockTransferItemEntity> $items
 */
class StockTransferEntity extends Entity
{
    protected $casts = [
        'id'                  => 'integer',
        'source_warehouse_id' => 'integer',
        'target_warehouse_id' => 'integer',
        'requested_by'        => 'integer',
        'approved_by'         => '?integer',
    ];

    protected $dates = [
        'transfer_date',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /**
     * Check if status is Draft.
     */
    public function isDraft(): bool
    {
        return $this->attributes['status'] === StockTransferStatus::DRAFT;
    }

    /**
     * Check if status is Requested.
     */
    public function isRequested(): bool
    {
        return $this->attributes['status'] === StockTransferStatus::REQUESTED;
    }

    /**
     * Check if status is Approved.
     */
    public function isApproved(): bool
    {
        return $this->attributes['status'] === StockTransferStatus::APPROVED;
    }

    /**
     * Check if status is Dispatched.
     */
    public function isDispatched(): bool
    {
        return $this->attributes['status'] === StockTransferStatus::DISPATCHED;
    }

    /**
     * Check if status is Received (Completed).
     */
    public function isReceived(): bool
    {
        return $this->attributes['status'] === StockTransferStatus::RECEIVED;
    }

    /**
     * Check if status is Rejected.
     */
    public function isRejected(): bool
    {
        return $this->attributes['status'] === StockTransferStatus::REJECTED;
    }

    /**
     * Only draft vouchers are editable.
     */
    public function isEditable(): bool
    {
        return $this->isDraft();
    }

    /**
     * Can submit for approval if draft.
     */
    public function canSubmit(): bool
    {
        return $this->isDraft();
    }

    /**
     * Can be approved if requested.
     */
    public function canBeApproved(): bool
    {
        return $this->isRequested();
    }

    /**
     * Can be rejected if requested.
     */
    public function canBeRejected(): bool
    {
        return $this->isRequested();
    }

    /**
     * Can be dispatched if approved.
     */
    public function canBeDispatched(): bool
    {
        return $this->isApproved();
    }

    /**
     * Can be received if dispatched.
     */
    public function canBeReceived(): bool
    {
        return $this->isDispatched();
    }

    /**
     * Get THSys standard badge HTML.
     */
    public function getStatusBadge(): string
    {
        $status = (string) ($this->attributes['status'] ?? StockTransferStatus::DRAFT);
        $badgeClass = StockTransferStatus::getBadgeClass($status);
        $label = StockTransferStatus::getLabel($status);

        return sprintf('<span class="%s">%s</span>', esc($badgeClass), esc($label));
    }

    /**
     * Get badge class string.
     */
    public function getStatusBadgeClass(): string
    {
        return StockTransferStatus::getBadgeClass((string) ($this->attributes['status'] ?? StockTransferStatus::DRAFT));
    }

    /**
     * Get human label for current status.
     */
    public function getStatusLabel(): string
    {
        return StockTransferStatus::getLabel((string) ($this->attributes['status'] ?? StockTransferStatus::DRAFT));
    }

    /**
     * Sum total requested quantity across lines.
     */
    public function getTotalRequestedQty(): float
    {
        $items = $this->attributes['items'] ?? [];
        $total = 0.0;
        foreach ($items as $item) {
            $total += (float) ($item->requested_qty ?? 0);
        }

        return round($total, 2);
    }

    /**
     * Sum total dispatched quantity across lines.
     */
    public function getTotalDispatchedQty(): float
    {
        $items = $this->attributes['items'] ?? [];
        $total = 0.0;
        foreach ($items as $item) {
            $total += (float) ($item->dispatched_qty ?? 0);
        }

        return round($total, 2);
    }

    /**
     * Sum total received quantity across lines.
     */
    public function getTotalReceivedQty(): float
    {
        $items = $this->attributes['items'] ?? [];
        $total = 0.0;
        foreach ($items as $item) {
            $total += (float) ($item->received_qty ?? 0);
        }

        return round($total, 2);
    }

    /**
     * Determine if receiving resulted in variance.
     */
    public function hasVariance(): bool
    {
        if (! $this->isReceived()) {
            return false;
        }

        return abs($this->getTotalDispatchedQty() - $this->getTotalReceivedQty()) > 0.0001;
    }


    /**
     * Sum total requested quantity across lines.
     */
    public function getTotalCost(): float
    {
        $items = $this->attributes['items'] ?? [];
        $total = 0.0;
        foreach ($items as $item) {
            $total += (float) ($item->total_cost ?? 0);
        }

        return round($total, 2);
    }


}
