<?php

declare(strict_types=1);

namespace App\Modules\Tire\Constants;

/** Fixed value types supported by tire policy parameters. */
final class TirePolicyValueTypes
{
    public const NUMBER = 'number';
    public const TEXT   = 'text';

    public const TYPES = [self::NUMBER, self::TEXT];
}
