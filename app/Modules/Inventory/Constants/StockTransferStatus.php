<?php

declare(strict_types=1);

namespace App\Modules\Inventory\Constants;

/**
 * Class StockTransferStatus
 *
 * Defines stock transfer workflow lifecycle states, presentation badges,
 * and valid business state transitions per TEKHAF Standards v3.0.
 */
final class StockTransferStatus
{
    public const DRAFT = 'draft';
    public const REQUESTED = 'requested';
    public const APPROVED = 'approved';
    public const DISPATCHED = 'dispatched';
    public const RECEIVED = 'received';
    public const REJECTED = 'rejected';

    /**
     * Retrieve all possible stock transfer statuses.
     *
     * @return list<string>
     */
    public static function getAll(): array
    {
        return [
            self::DRAFT,
            self::REQUESTED,
            self::APPROVED,
            self::DISPATCHED,
            self::RECEIVED,
            self::REJECTED,
        ];
    }

    /**
     * Retrieve the human-readable label for a given status.
     */
    public static function getLabel(string $status): string
    {
        return match ($status) {
            self::DRAFT      => 'Draft',
            self::REQUESTED  => 'Requested',
            self::APPROVED   => 'Approved',
            self::DISPATCHED => 'Dispatched',
            self::RECEIVED   => 'Received',
            self::REJECTED   => 'Rejected',
            default          => ucfirst(str_replace('_', ' ', $status)),
        };
    }

    /**
     * Retrieve THSys UI/UX standard badge class for a given status.
     * - Draft = bg-secondary
     * - Pending / Requested = bg-warning
     * - Approved = bg-info
     * - Dispatched = bg-primary
     * - Completed / Received = bg-success
     * - Rejected = bg-danger
     */
    public static function getBadgeClass(string $status): string
    {
        return match ($status) {
            self::DRAFT      => 'badge bg-secondary rounded-pill px-3',
            self::REQUESTED  => 'badge bg-warning text-dark rounded-pill px-3',
            self::APPROVED   => 'badge bg-info text-dark rounded-pill px-3',
            self::DISPATCHED => 'badge bg-primary rounded-pill px-3',
            self::RECEIVED   => 'badge bg-success rounded-pill px-3',
            self::REJECTED   => 'badge bg-danger rounded-pill px-3',
            default          => 'badge bg-secondary rounded-pill px-3',
        };
    }

    /**
     * Check if a given status string is valid.
     */
    public static function isValid(string $status): bool
    {
        return in_array($status, self::getAll(), true);
    }

    /**
     * Retrieve allowed target state transitions for a given status.
     * State Flow:
     * Draft -> Requested
     * Requested -> Draft | Approved | Rejected
     * Approved -> Dispatched
     * Dispatched -> Received
     *
     * @return list<string>
     */
    public static function getAllowedTransitions(string $currentStatus): array
    {
        return match ($currentStatus) {
            self::DRAFT      => [self::REQUESTED],
            self::REQUESTED  => [self::DRAFT, self::APPROVED, self::REJECTED],
            self::APPROVED   => [self::DISPATCHED],
            self::DISPATCHED => [self::RECEIVED],
            self::RECEIVED, self::REJECTED => [],
            default          => [],
        };
    }

    /**
     * Validate whether a state transition from $from to $to is permissible.
     */
    public static function canTransition(string $from, string $to): bool
    {
        return in_array($to, self::getAllowedTransitions($from), true);
    }
}
