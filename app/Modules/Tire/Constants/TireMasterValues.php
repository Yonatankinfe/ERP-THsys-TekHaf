<?php

declare(strict_types=1);

namespace App\Modules\Tire\Constants;

/** Fixed tire lifecycle, condition, and source values. */
final class TireMasterValues
{
    public const LIFECYCLE_STATUSES = ['DRAFT', 'AVAILABLE', 'IN_USE', 'UNDER_REPAIR', 'SCRAP', 'LOST'];

    /** Legacy statuses kept readable on old records during safe migration. */
    public const LEGACY_LIFECYCLE_STATUSES = ['IN_STOCK', 'ISSUED', 'INSTALLED', 'USABLE_STORE'];

    /**
     * The single "tire is mounted on a vehicle" status. The tires table stores
     * lifecycle_status as varchar and the existing UI/rows already use IN_USE
     * (legacy INSTALLED / ISSUED are normalised to it), so this maps the
     * assignment module onto the existing value without renaming anything.
     */
    public const MOUNTED_STATUS = 'IN_USE';

    /** Legacy spellings that still mean "mounted" on older rows. */
    public const MOUNTED_STATUSES = ['IN_USE', 'INSTALLED', 'ISSUED'];

    /** Statuses from which a tire may be assigned (rule R3). */
    public const ASSIGNABLE_STATUSES = ['AVAILABLE', 'DRAFT', 'IN_STOCK', 'USABLE_STORE'];

    /** Status a removed tire returns to, keyed by condition_after_removal. */
    public const STATUS_AFTER_REMOVAL = [
        'NEW' => 'AVAILABLE',
        'USED_USABLE' => 'AVAILABLE',
        'REPAIRABLE' => 'UNDER_REPAIR',
        'SCRAP' => 'SCRAP',
    ];

    /** vehicles.vehicle_type => tire_positions.asset_type (anything else is blocked). */
    public const VEHICLE_ASSET_TYPES = [
        'power' => 'truck',
        'longbase_truck' => 'truck',
        'trailer' => 'trailer',
    ];

    public const CONDITION_STATUSES = ['NEW', 'USED_USABLE', 'REPAIRABLE', 'SCRAP'];

    /** Tire.Language keys used to translate condition values consistently. */
    public const CONDITION_LABEL_KEYS = [
        'NEW' => 'conditionNew',
        'USED_USABLE' => 'conditionUsed',
        'REPAIRABLE' => 'conditionRepairable',
        'SCRAP' => 'conditionScrap',
    ];

    /** Tire.Language keys used to translate lifecycle values consistently. */
    public const LIFECYCLE_STATUS_LABEL_KEYS = [
        'DRAFT' => 'statusDraft',
        'AVAILABLE' => 'statusAvailable',
        'IN_USE' => 'statusInUse',
        'IN_STOCK' => 'statusInStock',
        'ISSUED' => 'statusIssued',
        'INSTALLED' => 'statusInstalled',
        'UNDER_REPAIR' => 'statusUnderRepair',
        'USABLE_STORE' => 'statusUsableStore',
        'SCRAP' => 'statusScrap',
        'LOST' => 'statusLost',
    ];

    public const SOURCE_TYPES = ['OPENING', 'PURCHASE', 'RETURN', 'TRANSFER', 'CANNIBALIZATION', 'EXISTING_VEHICLE', 'OTHER'];

    /** Activity action keys mapped to their Tire Master feed filter categories. */
    public const ACTIVITY_CATEGORY_BY_ACTION = [
        'STATUS_CHANGED' => 'status',
        'TIRE_DEACTIVATED' => 'status',
        'CONDITION_CHANGED' => 'condition',
        'STORE_LOCATION_CHANGED' => 'location',
        'TIRE_ASSIGNED' => 'vehicle',
        'TIRE_REMOVED' => 'vehicle',
        'ASSIGNMENT_UPDATED' => 'vehicle',
        'TIRE_ASSIGNED_TO_VEHICLE' => 'vehicle',
        'TIRE_REMOVED_FROM_VEHICLE' => 'vehicle',
        'TIRE_VEHICLE_CHANGED' => 'vehicle',
        'COMMENT_ADDED' => 'comment',
        'COMMENT_UPDATED' => 'comment',
        'COMMENT_REMOVED' => 'comment',
    ];

    public const DEFAULT_ACTIVITY_CATEGORY = 'update';

    /** Tire.Language keys used to translate source values consistently. */
    public const SOURCE_LABEL_KEYS = [
        'OPENING' => 'sourceOpening',
        'PURCHASE' => 'sourcePurchase',
        'RETURN' => 'sourceReturn',
        'TRANSFER' => 'sourceTransfer',
        'CANNIBALIZATION' => 'sourceCannibalization',
        'EXISTING_VEHICLE' => 'sourceExistingVehicle',
        'OTHER' => 'sourceOther',
    ];

    public const TIRE_CATEGORY_NAMES = ['Tire', 'Tyre', 'Tires', 'Tyres', 'tire', 'tyre', 'tires', 'tyres', 'TIRE', 'TYRE', 'TIRES', 'TYRES'];

    public const TIRE_CATEGORY_TYPES = ['tire', 'tyre'];

    public const DEFAULT_LONG_STORAGE_DAYS = 730;
}
