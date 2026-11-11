<?php

declare(strict_types=1);

namespace App\Modules\Tire\Constants;

/** Allowed assignment and activity values shared by services and views. */
final class TireAssignmentValues
{
    public const STATUSES = ['ACTIVE', 'CLOSED'];

    public const ACTIVITY_ACTION_TYPES = [
        'TIRE_CREATED',
        'TIRE_UPDATED',
        'STATUS_CHANGED',
        'CONDITION_CHANGED',
        'TIRE_ASSIGNED',
        'TIRE_REMOVED',
        'TIRE_REASSIGNED',
        'ODOMETER_UPDATED',
        'ASSIGNMENT_UPDATED',
        'COMMENT_ADDED',
        'FIELD_EDITED',
        'LONG_STORAGE_FLAGGED',
    ];
}
