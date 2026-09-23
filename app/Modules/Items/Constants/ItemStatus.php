<?php
namespace App\Modules\Items\Constants;

class ItemStatus
{
    public const ACTIVE = 'active';
    public const INACTIVE = 'inactive';
    public const DISCONTINUED = 'discontinued';
    public const OUT_OF_STOCK = 'out_of_stock';
    public const LOW_STOCK = 'low_stock';
    
    /**
     * Get all statuses
     */
    public static function getAll(): array
    {
        return [
            self::ACTIVE,
            self::INACTIVE,
            self::DISCONTINUED,
            self::OUT_OF_STOCK,
            self::LOW_STOCK,
        ];
    }
    
    /**
     * Get status badge class
     */
    public static function getBadgeClass(string $status): string
    {
        $badges = [
            self::ACTIVE => 'badge bg-success',
            self::INACTIVE => 'badge bg-secondary',
            self::DISCONTINUED => 'badge bg-danger',
            self::OUT_OF_STOCK => 'badge bg-danger',
            self::LOW_STOCK => 'badge bg-warning',
        ];
        
        return $badges[$status] ?? 'badge bg-secondary';
    }
    
    /**
     * Get status label
     */
    public static function getLabel(string $status): string
    {
        $labels = [
            self::ACTIVE => 'Active',
            self::INACTIVE => 'Inactive',
            self::DISCONTINUED => 'Discontinued',
            self::OUT_OF_STOCK => 'Out of Stock',
            self::LOW_STOCK => 'Low Stock',
        ];
        
        return $labels[$status] ?? ucfirst($status);
    }
}