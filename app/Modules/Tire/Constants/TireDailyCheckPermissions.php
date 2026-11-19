<?php

declare(strict_types=1);

namespace App\Modules\Tire\Constants;

/** Authorization codes for the Driver Daily Check module. */
final class TireDailyCheckPermissions
{
    public const VIEW    = 'tire.dailycheck.view';
    public const CREATE  = 'tire.dailycheck.create';
    public const EDIT    = 'tire.dailycheck.edit';
    public const SUBMIT  = 'tire.dailycheck.submit';
    public const REQUEST = 'tire.dailycheck.request';

    public const ALL = [
        self::VIEW,
        self::CREATE,
        self::EDIT,
        self::SUBMIT,
        self::REQUEST,
    ];
}
