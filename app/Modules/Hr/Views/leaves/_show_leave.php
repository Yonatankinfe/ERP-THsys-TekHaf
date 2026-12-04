<?php
/**
 * Leave request — quick view modal.
 *
 * Injected into #leave-quickview-modal-content by the leave list page.
 * Styled with the shared ERP design system (see themes/Admin/css/erp.css):
 * .erp-modal__*, .erp-deflist, .erp-notes, .erp-chip, plus the Odoo chevron
 * stepper shared with the full leave page (themes/Admin/css/admin.css).
 */

use App\Modules\Hr\Constants\LeaveConstants;
use App\Modules\Hr\Constants\LeaveViewConstants;

$statusPresentation = LeaveViewConstants::statusPresentation();
$status = strtolower((string) ($leave->status ?? LeaveConstants::STATUS_DRAFT));
$statusMeta = $statusPresentation[$status] ?? [
    'label' => ucfirst($status),
    'icon'  => 'file-text',
    'tone'  => 'gray',
];
$statusLabel = $statusMeta['label'];
$statusBadge = isset($statusPresentation[$status]) ? $status : LeaveConstants::STATUS_DRAFT;

$iconTone = [
    'gray'  => 'primary',
    'amber' => 'warning',
    'green' => 'success',
    'red'   => 'danger',
][$statusMeta['tone']] ?? 'primary';

$isDraft    = $status === LeaveConstants::STATUS_DRAFT;
$isPending  = $status === LeaveConstants::STATUS_PENDING;
$isApproved = $status === LeaveConstants::STATUS_APPROVED;
$isRejected = $status === LeaveConstants::STATUS_REJECTED;

$fmtDate = static function ($value, bool $withTime = false): string {
    if (empty($value) || ($time = strtotime((string) $value)) === false) {
        return '—';
    }

    return date($withTime ? 'd M Y, H:i' : 'd M Y', $time);
};

$relativeTime = static function ($value): string {
    if (empty($value) || ($time = strtotime((string) $value)) === false) {
        return '—';
    }

    $difference = max(0, time() - $time);
    if ($difference < 90) {
        return lang('Hr.justNow');
    }
    if ($difference < 3600) {
        return (int) floor($difference / 60) . ' min';
    }
    if ($difference < 86400) {
        return (int) floor($difference / 3600) . ' hr';
    }
    if ($difference < 604800) {
        $days = (int) floor($difference / 86400);
        return $days . ' ' . ($days === 1 ? 'day' : 'days');
    }

    return date('d M', $time);
};

$reference = 'LV-' . strtoupper(substr((string) ($leave->hash_id ?? ''), 0, 8));
$reason    = trim((string) ($leave->reason ?? ''));
$comment   = trim((string) ($leave->comment ?? ''));

$daysValue = $leave->days_needed ?? null;
$daysText  = ($daysValue === null || $daysValue === '')
    ? '—'
    : rtrim(rtrim(number_format((float) $daysValue, 2, '.', ''), '0'), '.');
$daysUnit  = ($daysValue !== null && (float) $daysValue === 1.0) ? lang('Hr.labelDay') : lang('Hr.days');

$headerName = trim((string) $employeeName);
$hasHeaderName = $headerName !== '';
$headerTitle = $hasHeaderName ? $headerName : ($leaveType->name ?? lang('Hr.leaveRequest'));

$activities       = $activities ?? [];
$activityMeta     = LeaveViewConstants::activityActionPresentation();
$recentActivities = array_slice($activities, 0, 4);

$fullPageUrl = url_to('leave-show', $leave->hash_id);
?>

<div class="erp-modal__head">
    <span class="erp-modal__icon erp-modal__icon--<?= esc($iconTone) ?>" aria-hidden="true">
        <i data-lucide="calendar-days" style="width:18px;height:18px;"></i>
    </span>
    <div class="erp-modal__head-text">
        <h5 class="erp-modal__title" id="leaveQuickViewTitle">
            <?= esc($headerTitle) ?>
            <?php if (! empty($isOwn) && $hasHeaderName): ?>
                <span class="erp-chip erp-chip--primary ms-1"><?= lang('Hr.you') ?></span>
            <?php endif; ?>
        </h5>
        <p class="erp-modal__subtitle">
            <span class="status-badge <?= esc($statusBadge) ?> lv-qv-badge"><?= esc($statusLabel) ?></span>
            <?php if ($hasHeaderName): ?>
                <span class="lv-qv-sep" aria-hidden="true">·</span>
                <?= esc($leaveType->name ?? lang('Hr.leaveRequest')) ?>
            <?php endif; ?>
            <span class="lv-qv-sep" aria-hidden="true">·</span>
            <span class="lv-qv-ref"><?= esc($reference) ?></span>
        </p>
    </div>
    <button type="button" class="btn-close erp-modal__close" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>"></button>
</div>

<div class="erp-modal__body">

    <!-- Details -->
    <section class="lv-qv-section" aria-labelledby="lv-qv-details-title">
        <div class="lv-qv-section-head">
            <span class="lv-qv-section-title" id="lv-qv-details-title">
                <i data-lucide="circle-dot"></i><?= lang('Hr.leaveDetails') ?>
            </span>
        </div>

        <div class="lv-qv-grid">
            <dl class="erp-deflist">
                <div class="erp-deflist__row">
                    <dt><?= lang('Hr.employee') ?></dt>
                    <dd><?= esc($hasHeaderName ? $headerName : '—') ?></dd>
                </div>
                <div class="erp-deflist__row">
                    <dt><?= lang('Hr.leaveType') ?></dt>
                    <dd><?= esc($leaveType->name ?? '—') ?></dd>
                </div>
                <div class="erp-deflist__row">
                    <dt><?= lang('Hr.startDate') ?></dt>
                    <dd><?= esc($fmtDate($leave->start_date ?? null)) ?></dd>
                </div>
                <div class="erp-deflist__row">
                    <dt><?= lang('Hr.endDate') ?></dt>
                    <dd><?= esc($fmtDate($leave->end_date ?? null)) ?></dd>
                </div>
            </dl>

            <dl class="erp-deflist">
                <div class="erp-deflist__row">
                    <dt><?= lang('Hr.totalDays') ?></dt>
                    <dd><?= esc($daysText) ?> <?= esc($daysUnit) ?></dd>
                </div>
                <div class="erp-deflist__row">
                    <dt><?= lang('Hr.returningDay') ?></dt>
                    <dd><?= esc($fmtDate($leave->return_date ?? null)) ?></dd>
                </div>
                <?php if (! empty($departmentHeadName)): ?>
                    <div class="erp-deflist__row">
                        <dt><?= lang('Hr.departmentHead') ?></dt>
                        <dd><?= esc($departmentHeadName) ?></dd>
                    </div>
                <?php endif; ?>
                <?php if (! empty($supervisorName)): ?>
                    <div class="erp-deflist__row">
                        <dt><?= lang('Hr.Supervisor') ?></dt>
                        <dd><?= esc($supervisorName) ?></dd>
                    </div>
                <?php endif; ?>
                <?php if (! empty($approver) && $approver !== ($departmentHeadName ?? '') && $approver !== ($supervisorName ?? '')): ?>
                    <div class="erp-deflist__row">
                        <dt><?= lang('Hr.approver') ?></dt>
                        <dd><?= esc($approver) ?></dd>
                    </div>
                <?php elseif (empty($departmentHeadName) && empty($supervisorName)): ?>
                    <div class="erp-deflist__row">
                        <dt><?= lang('Hr.approver') ?></dt>
                        <dd><?= esc($approver ?: '—') ?></dd>
                    </div>
                <?php endif; ?>
                <div class="erp-deflist__row">
                    <dt><?= lang('Hr.requestedOn') ?></dt>
                    <dd><?= esc($fmtDate($leave->submitted_at ?? $leave->created_at ?? null)) ?></dd>
                </div>
            </dl>
        </div>
    </section>

    <!-- Reason -->
    <div class="erp-notes lv-qv-notes">
        <div class="erp-notes__title"><i data-lucide="message-square-text"></i><?= lang('Hr.reason') ?></div>
        <p class="erp-notes__body">
            <?= $reason !== '' ? nl2br(esc($reason)) : esc(lang('Hr.noLeaveReasonProvided')) ?>
        </p>
    </div>

    <!-- Decision comment -->
    <?php if ($comment !== ''): ?>
        <div class="erp-notes lv-qv-notes lv-qv-comment">
            <div class="erp-notes__title">
                <i data-lucide="quote"></i><?= lang('Hr.comment') ?>
                <?php if (! empty($leave->commented_at)): ?>
                    <span class="lv-qv-comment-time"><?= esc($fmtDate($leave->commented_at, true)) ?></span>
                <?php endif; ?>
            </div>
            <p class="erp-notes__body"><?= nl2br(esc($comment)) ?></p>
        </div>
    <?php endif; ?>

    <!-- Activity -->
    <section class="lv-qv-section" aria-labelledby="lv-qv-activity-title">
        <div class="lv-qv-section-head">
            <span class="lv-qv-section-title" id="lv-qv-activity-title">
                <i data-lucide="activity"></i><?= lang('Hr.activity') ?>
                <?php if ($activities !== []): ?>
                    <span class="lv-qv-count"><?= count($activities) ?></span>
                <?php endif; ?>
            </span>
            <a href="<?= $fullPageUrl ?>" class="lv-qv-link"><?= lang('Hr.show') ?></a>
        </div>

        <?php if ($recentActivities === []): ?>
            <p class="lv-qv-empty"><i data-lucide="history"></i><?= lang('Hr.noActivityYet') ?></p>
        <?php else: ?>
            <ul class="lv-qv-feed">
                <?php foreach ($recentActivities as $activity): ?>
                    <?php
                        $meta = $activityMeta[$activity->action] ?? [
                            'icon' => 'activity', 'tone' => 'secondary',
                            'label' => ucfirst(str_replace('_', ' ', (string) $activity->action)),
                        ];
                        $performer = trim((string) ($activity->performed_by_name ?? ''));
                        if ($performer === '') {
                            $performer = trim((string) ($activity->performer_first_name ?? '') . ' ' . (string) ($activity->performer_last_name ?? ''));
                        }
                        if ($performer === '') {
                            $performer = lang('Hr.leaveActivityUnknownActor');
                        }
                        $timestamp = $activity->created_at ?? null;
                    ?>
                    <li class="lv-qv-feed-item">
                        <span class="lv-qv-feed-icon is-<?= esc($meta['tone']) ?>" aria-hidden="true">
                            <i data-lucide="<?= esc($meta['icon']) ?>"></i>
                        </span>
                        <div class="lv-qv-feed-text">
                            <span class="lv-qv-feed-line">
                                <strong><?= esc($performer) ?></strong>
                                <span><?= esc($meta['label']) ?></span>
                            </span>
                            <small><?= esc($fmtDate($timestamp, true)) ?></small>
                        </div>
                        <time class="lv-qv-feed-time" datetime="<?= esc((string) $timestamp) ?>"><?= esc($relativeTime($timestamp)) ?></time>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</div>

<?php
$actionItems = [];
if (! empty($canRequest)) {
    $actionItems[] = '<button type="button" class="dropdown-item d-flex align-items-center gap-2" onclick="openLeaveModalFromQuickView(\'' . esc($adminLink . 'request-approvalfrom/' . $leave->hash_id, 'js') . '\')"><i data-lucide="send" style="width:16px;height:16px;"></i>' . lang('Hr.submit') . '</button>';
}
if (! empty($canEdit)) {
    $actionItems[] = '<button type="button" class="dropdown-item d-flex align-items-center gap-2" onclick="openLeaveModalFromQuickView(\'' . esc($adminLink . 'editLeave/' . $leave->hash_id, 'js') . '\')"><i data-lucide="pencil" style="width:16px;height:16px;"></i>' . lang('Hr.edit') . '</button>';
}
if (! empty($canApproveReject)) {
    $actionItems[] = '<button type="button" class="dropdown-item text-success d-flex align-items-center gap-2" onclick="openLeaveModalFromQuickView(\'' . esc($adminLink . 'approvalform/' . $leave->hash_id, 'js') . '\')"><i data-lucide="check" style="width:16px;height:16px;"></i>' . lang('Hr.approve') . '</button>';
}
if (! empty($canBackToDraft)) {
    $actionItems[] = '<button type="button" class="dropdown-item text-warning d-flex align-items-center gap-2" onclick="openLeaveModalFromQuickView(\'' . esc($adminLink . 'backtodraftform/' . $leave->hash_id, 'js') . '\')"><i data-lucide="undo-2" style="width:16px;height:16px;"></i>' . lang('Hr.backToDraft') . '</button>';
}
if (! empty($canApproveReject)) {
    $actionItems[] = '<button type="button" class="dropdown-item text-danger d-flex align-items-center gap-2" onclick="openLeaveModalFromQuickView(\'' . esc(url_to('leave-rejectedform', $leave->hash_id), 'js') . '\')"><i data-lucide="x" style="width:16px;height:16px;"></i>' . lang('Hr.reject') . '</button>';
}
?>

<div class="erp-modal__foot lv-qv-foot">
    <div class="lv-qv-foot-right d-flex align-items-center justify-content-end gap-2 w-100">
        <a href="<?= $fullPageUrl ?>" class="erp-modal__btn erp-modal__btn--ghost">
            <i data-lucide="external-link"></i><?= lang('Hr.show') ?>
        </a>

        <?php if (! empty($actionItems)): ?>
            <div class="dropup lv-qv-dropdown">
                <button type="button" class="erp-modal__btn erp-modal__btn--primary dropdown-toggle" data-bs-toggle="dropdown" data-bs-strategy="fixed" aria-expanded="false">
                    <i data-lucide="sliders-horizontal"></i>Action
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <?php foreach ($actionItems as $idx => $itemHtml): ?>
                        <?php if ($idx > 0): ?>
                            <li><hr class="dropdown-divider mx-2 my-1"></li>
                        <?php endif; ?>
                        <li><?= $itemHtml ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php else: ?>
            <div class="dropdown lv-qv-dropdown">
                <button type="button" class="erp-modal__btn erp-modal__btn--ghost opacity-50" disabled title="No actions available for this record">
                    <i data-lucide="sliders-horizontal"></i>Action
                </button>
            </div>
        <?php endif; ?>

        <button type="button" class="erp-modal__btn erp-modal__btn--ghost" data-bs-dismiss="modal">
            <?= lang('Hr.cancel') ?>
        </button>
    </div>
</div>

<style>
    .lv-qv-badge { font-size: .72rem; padding: 3px 10px; font-weight: 500; }
    .lv-qv-sep { color: var(--erp-text-disabled); margin: 0 .15rem; }
    .lv-qv-ref { font-variant-numeric: tabular-nums; }

    .lv-qv-section-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        margin-bottom: .5rem;
    }
    .lv-qv-section-title {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        font-size: .6875rem;
        font-weight: 500;
        letter-spacing: .06em;
        text-transform: uppercase;
        color: var(--erp-text-muted);
    }
    .lv-qv-section-title svg { width: 14px; height: 14px; }
    .lv-qv-count {
        display: inline-grid;
        place-items: center;
        min-width: 18px;
        height: 18px;
        padding: 0 5px;
        border-radius: var(--erp-radius-pill);
        background: var(--erp-surface-variant);
        color: var(--erp-text-muted);
        font-size: .6875rem;
        letter-spacing: 0;
    }
    .lv-qv-link {
        color: var(--erp-primary);
        font-size: .8125rem;
        font-weight: 500;
        text-decoration: none;
        white-space: nowrap;
    }
    .lv-qv-link:hover { text-decoration: underline; }

    .lv-qv-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0 2rem;
    }
    .lv-qv-grid .erp-deflist__row { padding: .5rem 0; }
    .lv-qv-grid .erp-deflist__row dt { flex-basis: 42%; max-width: 42%; }
    .lv-qv-grid .erp-deflist__row dd { flex-basis: 54%; max-width: 54%; text-align: right; }

    .lv-qv-notes { margin-bottom: 0; }
    .lv-qv-notes .erp-notes__title svg { width: 13px; height: 13px; }
    .lv-qv-comment { background: var(--erp-surface-variant); border-left-color: var(--erp-text-disabled); }
    .lv-qv-comment-time { margin-left: auto; font-size: .6875rem; letter-spacing: 0; text-transform: none; }

    .lv-qv-feed { list-style: none; margin: 0; padding: 0; }
    .lv-qv-feed-item {
        display: flex;
        align-items: center;
        gap: .625rem;
        padding: .5rem 0;
        border-bottom: 1px solid var(--erp-border);
    }
    .lv-qv-feed-item:last-child { border-bottom: 0; }
    .lv-qv-feed-icon {
        display: inline-grid;
        place-items: center;
        width: 28px;
        height: 28px;
        flex: 0 0 auto;
        border-radius: 50%;
    }
    .lv-qv-feed-icon svg { width: 13px; height: 13px; }
    .lv-qv-feed-icon.is-success { color: var(--erp-success); background: var(--erp-success-tint); }
    .lv-qv-feed-icon.is-primary, .lv-qv-feed-icon.is-info { color: var(--erp-primary); background: var(--erp-primary-tint-strong); }
    .lv-qv-feed-icon.is-warning { color: var(--erp-warning); background: var(--erp-warning-tint); }
    .lv-qv-feed-icon.is-danger { color: var(--erp-danger); background: var(--erp-danger-tint); }
    .lv-qv-feed-icon.is-secondary { color: var(--erp-text-muted); background: var(--erp-surface-variant); }
    .lv-qv-feed-text { min-width: 0; flex: 1 1 auto; }
    .lv-qv-feed-line { display: block; font-size: .8125rem; line-height: 1.4; overflow-wrap: anywhere; }
    .lv-qv-feed-line strong { font-weight: 500; color: var(--erp-text); }
    .lv-qv-feed-line span { color: var(--erp-text-muted); }
    .lv-qv-feed-text small { display: block; color: var(--erp-text-disabled); font-size: .72rem; }
    .lv-qv-feed-time { flex: 0 0 auto; color: var(--erp-text-muted); font-size: .72rem; white-space: nowrap; }

    .lv-qv-empty {
        display: flex;
        align-items: center;
        gap: .5rem;
        margin: 0;
        padding: .75rem 0;
        color: var(--erp-text-muted);
        font-size: .8125rem;
    }
    .lv-qv-empty svg { width: 15px; height: 15px; }

    .lv-qv-foot { flex-wrap: wrap; }
    .lv-qv-foot-right { display: flex; flex-wrap: wrap; align-items: center; justify-content: flex-end; gap: .625rem; width: 100%; }
    .lv-qv-foot .erp-modal__btn svg { width: 15px; height: 15px; }

    .lv-qv-dropdown {
        display: inline-flex;
        vertical-align: middle;
        position: relative;
    }
    .lv-qv-dropdown .erp-modal__btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.4375rem;
        min-height: 40px;
        width: 100%;
    }
    .lv-qv-dropdown .dropdown-menu {
        z-index: 1070 !important;
        margin-bottom: 0.5rem !important;
    }

    @media (max-width: 575.98px) {
        #leave-quickview-modal.erp-modal .modal-content { max-height: none; }
        .lv-qv-grid { grid-template-columns: minmax(0, 1fr); gap: 0; }
        .lv-qv-grid .erp-deflist__row dd { text-align: left; }
        .lv-qv-foot { flex-direction: column; align-items: stretch; }
        .lv-qv-foot-right { flex-direction: column; align-items: stretch; width: 100%; gap: .5rem; }
        .lv-qv-foot-right > a,
        .lv-qv-foot-right > button,
        .lv-qv-foot-right > .lv-qv-dropdown {
            width: 100%;
            display: flex;
        }
        .lv-qv-foot-right .lv-qv-dropdown .erp-modal__btn {
            width: 100%;
            justify-content: center;
        }
        .lv-qv-foot-right .lv-qv-dropdown .dropdown-menu {
            width: 100%;
        }
        .lv-qv-foot .erp-modal__btn {
            justify-content: center;
            width: 100%;
        }
    }
</style>

<script>
    (function () {
        // Give the Bootstrap modal shell the ERP modal chrome (radius, shadow, scroll).
        document.getElementById('leave-quickview-modal')?.classList.add('erp-modal');
        if (window.lucide && typeof window.lucide.createIcons === 'function') {
            window.lucide.createIcons();
        }
    })();
</script>
