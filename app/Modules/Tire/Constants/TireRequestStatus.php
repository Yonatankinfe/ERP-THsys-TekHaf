<?php

declare(strict_types=1);

namespace App\Modules\Tire\Constants;

final class TireRequestStatus
{
    public const DRAFT = 'DRAFT';
    public const PENDING = 'PENDING';
    /** Legacy status retained for requests created before the pending workflow. */
    public const SUBMITTED = 'SUBMITTED';
    public const INSPECTED = 'INSPECTED';
    public const VERIFIED = 'VERIFIED';
    public const PENDING_APPROVAL = 'PENDING_APPROVAL';
    public const PENDING_FINAL_APPROVAL = 'PENDING_FINAL_APPROVAL';
    public const AWAITING_PROCUREMENT = 'AWAITING_PROCUREMENT';
    public const APPROVED = 'APPROVED';
    public const IN_PROGRESS = 'IN_PROGRESS';
    public const COMPLETED = 'COMPLETED';
    public const REJECTED = 'REJECTED';
    public const CANCELLED = 'CANCELLED';

    public const OPEN = [self::DRAFT, self::PENDING, self::SUBMITTED, self::INSPECTED, self::VERIFIED, self::PENDING_APPROVAL, self::PENDING_FINAL_APPROVAL, self::APPROVED, self::IN_PROGRESS, self::AWAITING_PROCUREMENT, 'REQUESTED'];
    public const SUMMARY_OPEN = [self::PENDING, self::SUBMITTED, self::INSPECTED, self::VERIFIED, self::PENDING_APPROVAL, self::PENDING_FINAL_APPROVAL, self::IN_PROGRESS, self::AWAITING_PROCUREMENT, 'REQUESTED'];
    public const TERMINAL = [self::COMPLETED, self::REJECTED, self::CANCELLED];
    public const DRIVER_EDITABLE = [self::DRAFT];
    public const DRIVER_CANCELLABLE = [self::DRAFT, self::PENDING, self::SUBMITTED];

    public static function badgeClass(string $status): string
    {
        return match (strtoupper($status)) {
            self::PENDING, self::SUBMITTED, 'REQUESTED' => 'tr-badge tr-badge--blue',
            self::INSPECTED, self::VERIFIED, self::PENDING_APPROVAL, self::PENDING_FINAL_APPROVAL, self::AWAITING_PROCUREMENT => 'tr-badge tr-badge--amber',
            self::APPROVED, self::COMPLETED => 'tr-badge tr-badge--green',
            self::IN_PROGRESS => 'tr-badge tr-badge--purple',
            self::REJECTED => 'tr-badge tr-badge--red',
            default => 'tr-badge tr-badge--grey',
        };
    }

    public static function label(string $status): string
    {
        if (in_array(strtoupper($status), [self::PENDING, self::SUBMITTED, 'REQUESTED'], true)) {
            return 'Pending';
        }

        return strtoupper(str_replace('_', ' ', $status));
    }
}
