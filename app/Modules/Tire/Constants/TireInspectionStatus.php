<?php

declare(strict_types=1);

namespace App\Modules\Tire\Constants;

final class TireInspectionStatus
{
    public const DRAFT = 'DRAFT';
    public const SUBMITTED = 'SUBMITTED';
    public const VERIFIED = 'VERIFIED';
    public const RETURNED = 'RETURNED_FOR_REWORK';
    public const APPROVED = 'APPROVED';
    public const REJECTED = 'REJECTED';

    public const OPEN = [self::DRAFT, self::SUBMITTED, self::VERIFIED, self::RETURNED];

    private function __construct()
    {
    }
}
