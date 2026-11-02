<?php

declare(strict_types=1);

namespace App\Modules\Tire\Constants;

/** Fixed tube types and policy parameter codes used by tire specifications. */
final class TireSpecificationTypes
{
    public const TUBE_TYPES = ['tube', 'tubeless'];

    public const DEFAULT_TUBE_TYPE = 'tubeless';

    /** Translation key for each tube type. */
    public const TUBE_LABELS = [
        'tube'     => 'Tire.tube',
        'tubeless' => 'Tire.tubeless',
    ];

    /** Policy parameters that act as specification defaults. */
    public const POLICY_CODES = [
        'standard_tire_pressure',
        'minimum_truck_tread_depth',
        'minimum_trailer_tread_depth',
    ];

    /** Default unit symbol for each policy parameter. */
    public const POLICY_UNITS = [
        'standard_tire_pressure'      => 'bar',
        'minimum_truck_tread_depth'   => 'mm',
        'minimum_trailer_tread_depth' => 'mm',
    ];

    /** Policy-default array key that stores each parameter's unit symbol. */
    public const POLICY_UNIT_KEYS = [
        'standard_tire_pressure'      => 'standard_tire_pressure_unit',
        'minimum_truck_tread_depth'   => 'minimum_truck_tread_unit',
        'minimum_trailer_tread_depth' => 'minimum_trailer_tread_unit',
    ];
}
