<?php
namespace App\Modules\Maintenance\Constants;

class MaintenanceStatus
{
    public const DRAFT = "draft";
    public const REQUESTED = "requested";
    public const PENDING = "pending";
    public const IN_PROGRESS = "in_progress";
    public const READY_FOR_INSPECTION = "ready_for_inspection";
    public const REWORK_REQUIRED = "rework_required";
    public const COMPLETED = "completed";
    public const RECEIVED = "received";
    public const CANCELLED = "cancelled";

    /**
     * Get all statuses
     */
    public static function getAll(): array
    {
        return [
            self::DRAFT,
            self::REQUESTED,
            self::PENDING,
            self::IN_PROGRESS,
            self::READY_FOR_INSPECTION,
            self::REWORK_REQUIRED,
            self::COMPLETED,
            self::RECEIVED,
            self::CANCELLED
        ];
    }

    /**
     * Get statuses that are editable
     */
    public static function getEditableStatuses(): array
    {
        return [self::DRAFT];
    }

    /**
     * Get statuses that are printable
     */
    public static function getPrintableStatuses(): array
    {
        return [self::COMPLETED, self::RECEIVED];
    }

    /**
     * Check if status is editable
     */
    public static function isEditable(string $status): bool
    {
        return in_array($status, self::getEditableStatuses());
    }

    /**
     * Check if status is printable
     */
    public static function isPrintable(string $status): bool
    {
        return in_array($status, self::getPrintableStatuses());
    }

    /**
     * Check if status can be approved
     */
    public static function canApprove(string $status): bool
    {
        return in_array($status, [
            self::REQUESTED,
            self::PENDING,
            self::IN_PROGRESS,
            self::READY_FOR_INSPECTION,
            self::REWORK_REQUIRED
        ]);
    }
}
