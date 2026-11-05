<?php

declare(strict_types=1);

namespace App\Modules\Tire\Constants;

/** Fixed tire lifecycle, condition, and source values. */
final class TireMasterValues
{
    public const LIFECYCLE_STATUSES = [
        'DRAFT', 'IN_STOCK', 'ISSUED', 'INSTALLED', 'UNDER_REPAIR', 'USABLE_STORE', 'SCRAP', 'LOST',
    ];

    public const CONDITION_STATUSES = ['NEW', 'USED_USABLE', 'REPAIRABLE', 'SCRAP'];

    public const SOURCE_TYPES = ['OPENING', 'PURCHASE', 'RETURN', 'TRANSFER', 'CANNIBALIZATION', 'EXISTING_VEHICLE', 'OTHER'];

    public const TIRE_CATEGORY_NAMES = ['Tire', 'Tyre', 'Tires', 'Tyres', 'tire', 'tyre', 'tires', 'tyres', 'TIRE', 'TYRE', 'TIRES', 'TYRES'];

    public const TIRE_CATEGORY_TYPES = ['tire', 'tyre'];

    public const DEFAULT_LONG_STORAGE_DAYS = 730;
}
