<?php

declare(strict_types=1);

namespace App\Modules\Tire\Constants;

/** Authorization codes for tire assignment and vehicle card operations. */
final class TireAssignmentPermissions
{
    public const VIEW = 'tireassignment.view';
    public const CREATE = 'tireassignment.create';
    public const REMOVE = 'tireassignment.remove';
    public const REASSIGN = 'tireassignment.reassign';
    public const OVERRIDE_DRIVER = 'tire.assignment.override-driver';
    public const CHANGE_DRIVER = 'tire.assignment.change-driver';
    public const ACTIVITY_VIEW = 'tireactivity.view';
    public const ACTIVITY_COMMENT = 'tireactivity.comment';
    public const VEHICLE_CARD_VIEW = 'tirevehiclecard.view';
}
