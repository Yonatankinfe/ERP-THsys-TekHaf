<?php

namespace App\Modules\FinancialDocuments\Constants;

class QuoteStatus
{
    public const DRAFT = 'draft';
    public const PENDING = 'pending';
    public const APPROVED = 'approved';
    public const CONVERTED = 'converted';
    public const DECLINED = 'declined';
    public const REJECTED = 'rejected';
    public const PARTIALLY_CONVERTED = 'partially_converted';
    public const FULLY_CONVERTED = 'fully_converted';
        
    public static function getEditableStatuses(): array
    {
        return [self::DRAFT, self::PENDING];
    }
    
    public static function getPrintableStatuses(): array
    {
        return [self::APPROVED, self::CONVERTED, self::PARTIALLY_CONVERTED, self::FULLY_CONVERTED];
    }
    
    public static function isEditable(string $status): bool
    {
        return in_array($status, self::getEditableStatuses());
    }
    
    public static function isPrintable(string $status): bool
    {
        return in_array($status, self::getPrintableStatuses());
    }
    
    public static function canConvertToSalesOrder(string $status): bool
    {
        return in_array($status, [self::APPROVED, self::PARTIALLY_CONVERTED]);
    }
    
    public static function getBadgeClass(string $status): string
    {
        $badges = [
            self::DRAFT => 'badge bg-secondary',
            self::PENDING => 'badge bg-warning',
            self::APPROVED => 'badge bg-success',
            self::CONVERTED => 'badge bg-primary',
            self::REJECTED => 'badge bg-danger',
            self::PARTIALLY_CONVERTED => 'badge bg-info',
            self::FULLY_CONVERTED => 'badge bg-primary',
        ];
        
        return $badges[$status] ?? 'badge bg-secondary';
    }
    
    public static function getLabel(string $status): string
    {
        $labels = [
            self::DRAFT => 'Draft',
            self::PENDING => 'Pending',
            self::APPROVED => 'Approved',
            self::CONVERTED => 'Converted',
            self::REJECTED => 'Rejected',
            self::PARTIALLY_CONVERTED => 'Partially Converted',
            self::FULLY_CONVERTED => 'Fully Converted',
        ];
        
        return $labels[$status] ?? ucfirst($status);
    }
}