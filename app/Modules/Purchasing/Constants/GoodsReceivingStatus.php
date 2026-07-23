<?php

namespace App\Modules\Purchasing\Constants;

class GoodsReceivingStatus
{
    public const DRAFT = 'draft';
    public const RECEIVED = 'received';
    public const CHECKED = 'checked';
    public const APPROVED = 'approved';
    public const CANCELLED = 'cancelled';
    public const PARTIALLY_RECEIVED = 'partially_received';
    public const FULLY_RECEIVED = 'fully_received';
    
    /**
     * Get all statuses
     */
    public static function getAll(): array
    {
        return [
            self::DRAFT,
            self::RECEIVED,
            self::CHECKED,
            self::APPROVED,
            self::CANCELLED,
            self::PARTIALLY_RECEIVED,
            self::FULLY_RECEIVED,
        ];
    }
    
    /**
     * Get statuses that are editable
     */
    public static function getEditableStatuses(): array
    {
        return [self::DRAFT, self::RECEIVED];
    }
    
    /**
     * Get statuses that are printable
     */
    public static function getPrintableStatuses(): array
    {
        return [self::APPROVED, self::RECEIVED, self::CHECKED];
    }
    
    /**
     * Check if status is editable
     */
    public static function isEditable(string $status): bool
    {
        return in_array($status, self::getEditableStatuses());
    }
    
    /**
     * Check if status is printable
     */
    public static function isPrintable(string $status): bool
    {
        return in_array($status, self::getPrintableStatuses());
    }
    
    /**
     * Check if status can be approved
     */
    public static function canApprove(string $status): bool
    {
        return in_array($status, [self::DRAFT, self::CHECKED, self::RECEIVED]);
    }
    
    /**
     * Get status badge class
     */
    public static function getBadgeClass(string $status): string
    {
        $badges = [
            self::DRAFT => 'badge bg-secondary',
            self::RECEIVED => 'badge bg-primary',
            self::CHECKED => 'badge bg-info',
            self::APPROVED => 'badge bg-success',
            self::CANCELLED => 'badge bg-danger',
            self::PARTIALLY_RECEIVED => 'badge bg-warning',
            self::FULLY_RECEIVED => 'badge bg-success',
        ];
        
        return $badges[$status] ?? 'badge bg-secondary';
    }
    
    /**
     * Get status label
     */
    public static function getLabel(string $status): string
    {
        $labels = [
            self::DRAFT => 'Draft',
            self::RECEIVED => 'Received',
            self::CHECKED => 'Checked',
            self::APPROVED => 'Approved',
            self::CANCELLED => 'Cancelled',
            self::PARTIALLY_RECEIVED => 'Partially Received',
            self::FULLY_RECEIVED => 'Fully Received',
        ];
        
        return $labels[$status] ?? ucfirst($status);
    }
    
    /**
     * Get status color
     */
    public static function getColor(string $status): string
    {
        $colors = [
            self::DRAFT => '#6c757d',
            self::RECEIVED => '#0d6efd',
            self::CHECKED => '#0dcaf0',
            self::APPROVED => '#198754',
            self::CANCELLED => '#dc3545',
            self::PARTIALLY_RECEIVED => '#ffc107',
            self::FULLY_RECEIVED => '#198754',
        ];
        
        return $colors[$status] ?? '#6c757d';
    }
}