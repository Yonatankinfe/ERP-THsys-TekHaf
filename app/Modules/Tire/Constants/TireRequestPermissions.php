<?php

declare(strict_types=1);

namespace App\Modules\Tire\Constants;

/** Shield permissions for the driver tire request portal. */
final class TireRequestPermissions
{
    public const VIEW = 'tire.request.view';
    public const CREATE = 'tire.request.create';
    public const CANCEL = 'tire.request.cancel';
    public const COMMENT = 'tire.request.comment';
    public const VIEW_ALL = 'tire.request.viewall';
    public const INSPECT = 'tire.request.inspect';
    public const VEHICLE_CARD_VIEW = 'tire.vehicle.card.view';

    public const SELF_SERVICE = [self::VIEW, self::CREATE, self::CANCEL, self::COMMENT, self::VEHICLE_CARD_VIEW];
    public const STAFF = [self::VIEW, self::CREATE, self::CANCEL, self::COMMENT, self::VIEW_ALL, self::INSPECT, self::VEHICLE_CARD_VIEW];
}
