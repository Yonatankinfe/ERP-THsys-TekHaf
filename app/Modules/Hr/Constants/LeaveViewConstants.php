<?php

declare(strict_types=1);

namespace App\Modules\Hr\Constants;

/**
 * Central view metadata for the leave pages.
 *
 * Translation keys stay in the HR language files; these maps provide the
 * stable keys and presentation metadata consumed by PHP and JavaScript views.
 */
final class LeaveViewConstants
{
    public const DEFAULT_STATUS = LeaveConstants::STATUS_DRAFT;

    public const LIST_LABEL_KEYS = [
        'quickView' => 'Hr.quickView',
        'show' => 'Hr.show',
        'showRequest' => 'Hr.show',
        'submit' => 'Hr.submit',
        'request' => 'Hr.submit',
        'edit' => 'Hr.edit',
        'approve' => 'Hr.approve',
        'backToDraft' => 'Hr.backToDraft',
        'reject' => 'Hr.reject',
        'moreActions' => 'Hr.moreActions',
        LeaveConstants::STATUS_DRAFT => 'Hr.draft',
        LeaveConstants::STATUS_PENDING => 'Hr.pending',
        LeaveConstants::STATUS_APPROVED => 'Hr.approved',
        LeaveConstants::STATUS_REJECTED => 'Hr.rejected',
        'notAvailable' => 'Hr.notAvailable',
        'employee' => 'Hr.name',
        'type' => 'Hr.type',
        'requested' => 'Hr.requestedAt',
        'period' => 'Hr.leavePeriod',
        'returnDate' => 'Hr.returningDate',
        'days' => 'Hr.totalDaysNeeded',
        'status' => 'Hr.status',
        'actions' => 'Hr.actions',
        'loading' => 'Hr.loading',
    ];

    public const CALENDAR_LABEL_KEYS = [
        'noRequest' => 'Hr.heatmapNoLeaveDay',
        'period' => 'Hr.leavePeriod',
        'days' => 'Hr.totalDays',
        'returning' => 'Hr.returningDay',
        'show' => 'Hr.show',
    ];

    public const HEATMAP_DETAIL_LABEL_KEYS = [
        'noLeave' => 'Hr.heatmapNoLeaveDay',
        'period' => 'Hr.leavePeriod',
        'days' => 'Hr.totalDays',
        'show' => 'Hr.show',
    ];

    public const OVERVIEW_STATUS_LABEL_KEYS = [
        LeaveConstants::STATUS_DRAFT => 'Hr.statusDraft',
        LeaveConstants::STATUS_PENDING => 'Hr.pending',
        LeaveConstants::STATUS_APPROVED => 'Hr.approved',
        LeaveConstants::STATUS_REJECTED => 'Hr.statusRejected',
    ];

    public const STATUS_PRESENTATION = [
        LeaveConstants::STATUS_DRAFT => [
            'icon' => 'pencil',
            'tone' => 'gray',
            'labelKey' => 'Hr.statusDraft',
        ],
        LeaveConstants::STATUS_PENDING => [
            'icon' => 'clock-3',
            'tone' => 'amber',
            'labelKey' => 'Hr.pending',
        ],
        LeaveConstants::STATUS_APPROVED => [
            'icon' => 'check',
            'tone' => 'green',
            'labelKey' => 'Hr.approved',
        ],
        LeaveConstants::STATUS_REJECTED => [
            'icon' => 'x',
            'tone' => 'red',
            'labelKey' => 'Hr.rejected',
        ],
    ];

    public const ACTIVITY_ACTION_PRESENTATION = [
        LeaveConstants::ACTIVITY_CREATED => [
            'icon' => 'file-plus',
            'tone' => 'secondary',
            'category' => 'updates',
            'labelKey' => 'Hr.draftCreated',
        ],
        LeaveConstants::ACTIVITY_EDITED => [
            'icon' => 'pencil',
            'tone' => 'info',
            'category' => 'updates',
            'labelKey' => 'Hr.requestEdited',
        ],
        LeaveConstants::ACTIVITY_SUBMITTED => [
            'icon' => 'send',
            'tone' => 'primary',
            'category' => 'status',
            'labelKey' => 'Hr.submittedForApproval',
        ],
        LeaveConstants::ACTIVITY_APPROVED => [
            'icon' => 'check',
            'tone' => 'success',
            'category' => 'status',
            'labelKey' => 'Hr.approved',
        ],
        LeaveConstants::ACTIVITY_REJECTED => [
            'icon' => 'x',
            'tone' => 'danger',
            'category' => 'status',
            'labelKey' => 'Hr.rejected',
        ],
        LeaveConstants::ACTIVITY_BACK_TO_DRAFT => [
            'icon' => 'undo-2',
            'tone' => 'warning',
            'category' => 'status',
            'labelKey' => 'Hr.sentBackToDraft',
        ],
    ];

    public const ACTIVITY_STATUS_PRESENTATION = [
        LeaveConstants::STATUS_DRAFT => [
            'tone' => 'secondary',
            'labelKey' => 'Hr.statusDraft',
        ],
        LeaveConstants::STATUS_PENDING => [
            'tone' => 'warning',
            'labelKey' => 'Hr.pending',
        ],
        LeaveConstants::STATUS_APPROVED => [
            'tone' => 'success',
            'labelKey' => 'Hr.approved',
        ],
        LeaveConstants::STATUS_REJECTED => [
            'tone' => 'danger',
            'labelKey' => 'Hr.rejected',
        ],
    ];

    public static function listLabels(): array
    {
        return array_map(static fn (string $key): string => lang($key), self::LIST_LABEL_KEYS);
    }

    public static function statusPresentation(): array
    {
        return self::localizedPresentation(self::STATUS_PRESENTATION);
    }

    public static function statusCodes(): array
    {
        return array_keys(self::STATUS_PRESENTATION);
    }

    public static function statusLabels(): array
    {
        $presentation = self::statusPresentation();
        return array_map(static fn (array $item): string => $item['label'], $presentation);
    }

    public static function statusTones(): array
    {
        $presentation = self::statusPresentation();
        return array_map(static fn (array $item): string => $item['tone'], $presentation);
    }

    public static function overviewStatusLabels(): array
    {
        return self::localizedLabels(self::OVERVIEW_STATUS_LABEL_KEYS);
    }

    public static function calendarLabels(): array
    {
        return self::localizedLabels(self::CALENDAR_LABEL_KEYS);
    }

    public static function heatmapDetailLabels(): array
    {
        return self::localizedLabels(self::HEATMAP_DETAIL_LABEL_KEYS);
    }

    public static function activityActionPresentation(): array
    {
        return self::localizedPresentation(self::ACTIVITY_ACTION_PRESENTATION);
    }

    public static function activityStatusPresentation(): array
    {
        return self::localizedPresentation(self::ACTIVITY_STATUS_PRESENTATION);
    }

    private static function localizedPresentation(array $definitions): array
    {
        foreach ($definitions as $key => $definition) {
            $definition['label'] = lang($definition['labelKey']);
            unset($definition['labelKey']);
            $definitions[$key] = $definition;
        }

        return $definitions;
    }

    private static function localizedLabels(array $keys): array
    {
        return array_map(static fn (string $key): string => lang($key), $keys);
    }
}
