<?php

declare(strict_types=1);

namespace App\Modules\Tire\Constants;

/** Asset types and sides available on tire positions. */
final class TirePositionTypes
{
    public const ASSET_TYPES = ['truck', 'trailer', 'spare'];

    public const SIDES = ['left', 'right', 'center'];

    /** Translation key for each asset type. */
    public const ASSET_LABELS = [
        'truck'   => 'Tire.assetTruck',
        'trailer' => 'Tire.assetTrailer',
        'spare'   => 'Tire.assetSpare',
    ];

    /** Translation key for each side. */
    public const SIDE_LABELS = [
        'left'   => 'Tire.sideLeft',
        'right'  => 'Tire.sideRight',
        'center' => 'Tire.sideCenter',
    ];
}
