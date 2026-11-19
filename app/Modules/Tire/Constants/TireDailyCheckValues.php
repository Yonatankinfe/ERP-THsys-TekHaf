<?php

declare(strict_types=1);

namespace App\Modules\Tire\Constants;

/** Fixed values shared by the daily check service, controller and views. */
final class TireDailyCheckValues
{
    public const STATUS_DRAFT     = 'DRAFT';
    public const STATUS_SUBMITTED = 'SUBMITTED';

    public const STATUSES = [self::STATUS_DRAFT, self::STATUS_SUBMITTED];

    public const OVERALL_OK          = 'OK';
    public const OVERALL_WARNING     = 'WARNING';
    public const OVERALL_SAFETY_FAIL = 'SAFETY_FAIL';

    public const OVERALL_STATUSES = [self::OVERALL_OK, self::OVERALL_WARNING, self::OVERALL_SAFETY_FAIL];

    /** vehicle_type => tire_positions.asset_type (reuses the Tire Card mapping). */
    public const ASSET_TYPE_BY_VEHICLE = TireMasterValues::VEHICLE_ASSET_TYPES;

    /** Policy codes read once per request. */
    public const POLICY_STANDARD_PRESSURE = 'standard_tire_pressure';
    public const POLICY_LOW_PRESSURE      = 'low_pressure_value';
    public const POLICY_MIN_TRUCK_TREAD   = 'minimum_truck_tread_depth';
    public const POLICY_MIN_TRAILER_TREAD = 'minimum_trailer_tread_depth';

    /** Fallbacks only used when a policy row is missing from the database. */
    public const POLICY_DEFAULTS = [
        self::POLICY_STANDARD_PRESSURE => 8.50,
        self::POLICY_LOW_PRESSURE      => 7.65,
        self::POLICY_MIN_TRUCK_TREAD   => 3.00,
        self::POLICY_MIN_TRAILER_TREAD => 1.60,
    ];

    /** Damage checkbox field => human label. */
    public const DAMAGE_FLAGS = [
        'crack_flag'       => 'Crack',
        'wire_exposed_flag'=> 'Wire exposed',
        'puncture_flag'    => 'Puncture',
        'bulge_flag'       => 'Bulge',
        'uneven_wear_flag' => 'Uneven wear',
    ];

    public const REQUEST_TYPE_REPLACE    = 'REPLACE';
    public const REQUEST_TYPE_INSPECTION = 'INSPECTION';

    public const PRIORITY_HIGH   = 'HIGH';
    public const PRIORITY_MEDIUM = 'MEDIUM';

    public const REQUEST_STATUS_REQUESTED = 'REQUESTED';

    public const NUMBER_PREFIX_CHECK   = 'TDC';
    public const NUMBER_PREFIX_REQUEST = 'TRQ';
    public const NUMBER_TYPE_CHECK     = 'tire_daily_checks';
    public const NUMBER_TYPE_REQUEST   = 'tire_requests';
}
