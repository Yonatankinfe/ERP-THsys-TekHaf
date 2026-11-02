<?php

declare(strict_types=1);

namespace App\Modules\Tire\Constants;

/** Policy bases available to tire brand categories. */
final class TirePolicyBases
{
    public const PREMIUM = 'premium';
    public const CHINA   = 'china';
    public const CUSTOM  = 'custom';

    public const BASES = [self::PREMIUM, self::CHINA, self::CUSTOM];

    public const DEFAULT_BASIS = self::PREMIUM;

    /** Translation key for each policy basis. */
    public const LABELS = [
        self::PREMIUM => 'Tire.premiumPolicy',
        self::CHINA   => 'Tire.chinaPolicy',
        self::CUSTOM  => 'Tire.customLimits',
    ];
}
