<?php

declare(strict_types=1);

namespace App\Modules\Tire\Constants;

/** Axle types shared by tire positions and tire specifications. */
final class TireAxleTypes
{
    public const AXLE_TYPES = ['steering', 'drive', 'trailer', 'spare'];

    /** Translation key for each axle type. */
    public const LABELS = [
        'steering' => 'Tire.axleSteering',
        'drive'    => 'Tire.axleDrive',
        'trailer'  => 'Tire.axleTrailer',
        'spare'    => 'Tire.axleSpare',
    ];
}
