<?php
/**
 * Leave request — full show page
 *
 * Expects (from LeavesController::viewLeave):
 *   $leave, $leaveType, $employee, $employeeName, $department, $approver,
 *   $leaveBalance, $activities, $pastRequests, $status,
 *   $isOwn, $isApprover, $canApproveReject, $canBackToDraft, $canRequest, $canEdit,
 *   $adminLink
 */

$hashId = esc($leave->hash_id);

// ── Status visual language ────────────────────────────────────────────────
$statusIcon = ['draft' => 'pencil', 'pending' => 'clock-3', 'approved' => 'check', 'rejected' => 'x'][$status] ?? 'file-text';
$statusTone = ['draft' => 'gray', 'pending' => 'amber', 'approved' => 'green', 'rejected' => 'red'][$status] ?? 'gray';
$stLabel = [
    'draft'    => lang('Hr.statusDraft'),
    'pending'  => lang('Hr.pending'),
    'approved' => lang('Hr.approved'),
    'rejected' => lang('Hr.rejected'),
][$status] ?? ucfirst($status);

// ── Helpers ───────────────────────────────────────────────────────────────
$fmtDate = static function ($value, bool $withTime = false): string {
    if (empty($value)) {
        return '—';
    }
    $time = strtotime((string) $value);
    if ($time === false) {
        return '—';
    }
    return date($withTime ? 'd M Y, H:i' : 'd M Y', $time);
};

$initials = static function (string $name): string {
    $parts = preg_split('/\s+/', trim($name)) ?: [];
    $ini   = strtoupper(mb_substr($parts[0] ?? '', 0, 1) . mb_substr($parts[1] ?? '', 0, 1));
    return $ini !== '' ? $ini : 'LV';
};

$empInitials  = $initials($employeeName);
$employeeCode = trim((string) ($employee->employee_code ?? ''));
if ($employeeCode === '') {
    $employeeCode = trim((string) ($employee->employee_number ?? ''));
}
$employeePhone = trim((string) ($employee->cell_phone ?? ''));
if ($employeePhone === '') {
    $employeePhone = trim((string) ($employee->telephone_number ?? ''));
}

$leaveReason = trim((string) ($leave->reason ?? ''));
$hasComment = (isset($leave->comment) && $leave->comment !== null && $leave->comment !== '');

$pastRequests = $pastRequests ?? [];
$historyHeatmapCounts = [];
$historyHeatmapDetails = [];

foreach ($pastRequests as $pastRequest) {
    $startTimestamp = strtotime((string) ($pastRequest->start_date ?? ''));
    $endTimestamp = strtotime((string) ($pastRequest->end_date ?? ''));
    if ($startTimestamp === false || $endTimestamp === false || $endTimestamp < $startTimestamp) {
        continue;
    }

    $pastStatus = strtolower((string) ($pastRequest->status ?? 'draft'));
    $heatmapStatusTone = ['draft' => 'gray', 'pending' => 'amber', 'approved' => 'green', 'rejected' => 'red'][$pastStatus] ?? 'gray';
    $heatmapStatusLabel = [
        'draft' => lang('Hr.statusDraft'), 'pending' => lang('Hr.pending'),
        'approved' => lang('Hr.approved'), 'rejected' => lang('Hr.rejected'),
    ][$pastStatus] ?? ucfirst($pastStatus);
    $startDate = new \DateTimeImmutable(date('Y-m-d', $startTimestamp));
    $endDate = new \DateTimeImmutable(date('Y-m-d', $endTimestamp));
    $dateRange = new \DatePeriod($startDate, new \DateInterval('P1D'), $endDate->modify('+1 day'));

    foreach ($dateRange as $leaveDate) {
        $day = $leaveDate->format('Y-m-d');
        $historyHeatmapCounts[$day] = ($historyHeatmapCounts[$day] ?? 0) + 1;
        $historyHeatmapDetails[$day][] = [
            'leaveType' => (string) ($pastRequest->leave_type_name ?? lang('Hr.leaveRequest')),
            'statusLabel' => $heatmapStatusLabel,
            'statusTone' => $heatmapStatusTone,
            'startDate' => date('Y-m-d', $startTimestamp),
            'endDate' => date('Y-m-d', $endTimestamp),
            'daysNeeded' => (string) ($pastRequest->days_needed ?? ''),
            'reference' => 'LV-' . strtoupper(substr((string) ($pastRequest->hash_id ?? ''), 0, 8)),
            'url' => url_to('leave-show', $pastRequest->hash_id),
        ];
    }
}

$historyHeatmapData = [];
foreach ($historyHeatmapCounts as $day => $count) {
    $historyHeatmapData[] = ['date' => $day, 'count' => $count];
}

$leaveCalendarRequests = [];
foreach (array_merge([$leave], $pastRequests) as $calendarRequest) {
    $calendarStartTimestamp = strtotime((string) ($calendarRequest->start_date ?? ''));
    $calendarEndTimestamp = strtotime((string) ($calendarRequest->end_date ?? ''));
    if ($calendarStartTimestamp === false || $calendarEndTimestamp === false || $calendarEndTimestamp < $calendarStartTimestamp) {
        continue;
    }

    $calendarStatus = strtolower((string) ($calendarRequest->status ?? 'draft'));
    $leaveCalendarRequests[] = [
        'leaveType' => (string) ($calendarRequest->leave_type_name ?? (($calendarRequest->hash_id ?? '') === ($leave->hash_id ?? '') ? ($leaveType->name ?? lang('Hr.leaveRequest')) : lang('Hr.leaveRequest'))),
        'statusLabel' => [
            'draft' => lang('Hr.statusDraft'), 'pending' => lang('Hr.pending'),
            'approved' => lang('Hr.approved'), 'rejected' => lang('Hr.rejected'),
        ][$calendarStatus] ?? ucfirst($calendarStatus),
        'statusTone' => ['draft' => 'gray', 'pending' => 'amber', 'approved' => 'green', 'rejected' => 'red'][$calendarStatus] ?? 'gray',
        'startDate' => date('Y-m-d', $calendarStartTimestamp),
        'endDate' => date('Y-m-d', $calendarEndTimestamp),
        'returnDate' => ! empty($calendarRequest->return_date) && strtotime((string) $calendarRequest->return_date) !== false
            ? date('Y-m-d', strtotime((string) $calendarRequest->return_date))
            : '',
        'daysNeeded' => (string) ($calendarRequest->days_needed ?? ''),
        'reference' => 'LV-' . strtoupper(substr((string) ($calendarRequest->hash_id ?? ''), 0, 8)),
        'url' => url_to('leave-show', $calendarRequest->hash_id),
    ];
}
$currentLeaveStartTimestamp = strtotime((string) ($leave->start_date ?? ''));
$leaveCalendarStartMonth = date('Y-m-01', $currentLeaveStartTimestamp === false ? time() : $currentLeaveStartTimestamp);
?>

<?php $this->extend('master') ?>
<?php $this->section('styles') ?>
<link rel="stylesheet" href="https://unpkg.com/cal-heatmap/dist/cal-heatmap.css">
<?php $this->endSection() ?>
<?php $this->section('main') ?>

<x-page-head class="lv-show-head">
    <div class="row align-items-end g-3">
        <div class="col">
            <a href="<?= $adminLink ?>" class="back">&larr; <?= lang('Hr.leaveTitle') ?></a>
            <h2 class="mb-0 mt-1"><?= lang('Hr.leaveRequest') ?></h2>
            <p class="text-muted small mb-0 mt-1"><?= lang('Hr.leaveRequestSubtitle') ?></p>
        </div>
        <div class="col-auto d-flex flex-wrap gap-2 align-items-center">
            <?php if ($canApproveReject): ?>
                <button type="button" class="btn btn-primary rounded-pill px-3 d-flex align-items-center gap-2"
                        hx-get="<?= $adminLink . 'approvalform/' . $hashId ?>?return=show"
                        hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <i data-lucide="check" style="width:16px;height:16px;"></i> <?= lang('Hr.approve') ?>
                </button>
                <button type="button" class="btn btn-outline-danger rounded-pill px-3 d-flex align-items-center gap-2"
                        hx-get="<?= url_to('leave-rejectedform', $hashId) ?>?return=show"
                        hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <i data-lucide="x" style="width:16px;height:16px;"></i> <?= lang('Hr.reject') ?>
                </button>
            <?php endif; ?>

            <?php if ($canBackToDraft): ?>
                <button type="button" class="btn btn-outline-secondary rounded-pill px-3 d-flex align-items-center gap-2"
                        hx-get="<?= $adminLink . 'backtodraftform/' . $hashId ?>?return=show"
                        hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <i data-lucide="undo-2" style="width:16px;height:16px;"></i> <?= lang('Hr.backToDraft') ?>
                </button>
            <?php endif; ?>

            <?php if ($canRequest): ?>
                <button type="button" class="btn btn-primary rounded-pill px-3 d-flex align-items-center gap-2"
                        hx-get="<?= $adminLink . 'request-approvalfrom/' . $hashId ?>?return=show"
                        hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <i data-lucide="send" style="width:16px;height:16px;"></i> <?= lang('Hr.request') ?>
                </button>
            <?php endif; ?>

            <?php if ($canEdit): ?>
                <button type="button" class="btn btn-outline-secondary rounded-pill px-3 d-flex align-items-center gap-2"
                        hx-get="<?= $adminLink . 'editLeave/' . $hashId ?>?return=show"
                        hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <i data-lucide="pencil" style="width:16px;height:16px;"></i> <?= lang('Hr.edit') ?>
                </button>
            <?php endif; ?>
        </div>
    </div>
</x-page-head>

<div class="lv-show-page">
<!-- ════════════════ Hero: request identity ════════════════ -->
<div class="card border-0 shadow-sm rounded-4 mb-4 lv-hero">
    <div class="card-body p-4">
        <div class="lv-hero-top">
            <div class="lv-hero-person">
                <div class="lv-avatar rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">
                    <?= esc($empInitials) ?>
                </div>
                <div class="min-w-0">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <h4 class="mb-0 text-dark fw-semibold"><?= esc($employeeName) ?></h4>
                        <?php if (! empty($isOwn)): ?>
                            <span class="badge rounded-pill lv-neutral-badge"><?= lang('Hr.you') ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="lv-hero-meta small text-muted">
                        <?php if (! empty($employeeCode)): ?>
                            <span><i data-lucide="badge-check" aria-hidden="true"></i><?= lang('Hr.employeeID') ?>: <?= esc($employeeCode) ?></span>
                        <?php endif; ?>
                        <?php if ($employeePhone !== ''): ?>
                            <span><i data-lucide="phone" aria-hidden="true"></i><?= lang('Hr.phoneNumber') ?>: <?= esc($employeePhone) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="lv-hero-state text-md-end">
                <span class="badge rounded-pill px-3 py-2 d-inline-flex align-items-center gap-2 lv-status-chip is-<?= esc($statusTone) ?>">
                    <i data-lucide="<?= $statusIcon ?>" style="width:15px;height:15px;"></i>
                    <?= esc($stLabel) ?>
                </span>
                <div class="small text-muted mt-2">
                    <?= lang('Hr.requestedOn') ?> <strong class="text-dark"><?= $fmtDate($leave->created_at ?? null) ?></strong>
                </div>
            </div>
        </div>

        <div class="lv-hero-lower">
            <!-- Keep the approval stepper aligned on the right of the employee summary. -->
            <div class="lv-hero-stepper lv-odoo-stepper-wrap">
                <ul class="odoo-stepper flex-nowrap lv-odoo-stepper" aria-label="<?= esc(lang('Hr.leaveStatus')) ?>">
                    <li class="step <?= $status === 'draft' ? 'active' : '' ?>"><?= lang('Hr.statusDraft') ?></li>
                    <li class="step <?= $status === 'pending' ? 'active' : '' ?>"><?= lang('Hr.pending') ?></li>
                    <?php if ($status === 'approved'): ?>
                        <li class="step active"><?= lang('Hr.approved') ?></li>
                    <?php elseif ($status === 'rejected'): ?>
                        <li class="step rejected"><?= lang('Hr.rejected') ?></li>
                    <?php else: ?>
                        <li class="step"><?= lang('Hr.approvalOrReject') ?></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- ════════════════ Main column ════════════════ -->
    <div class="col-lg-8">

        <!-- Leave details -->
        <div class="card border-0 shadow-sm rounded-4 mb-4 lv-details-card">
            <section class="lv-details-section">
                <div class="lv-details-heading">
                    <span class="lv-details-heading-icon"><i data-lucide="circle-dot" aria-hidden="true"></i></span>
                    <h5><?= lang('Hr.leaveDetails') ?></h5>
                </div>
                <dl class="lv-details-grid">
                    <div class="lv-details-field"><dt><?= lang('Hr.startDate') ?></dt><dd><?= $fmtDate($leave->start_date ?? null) ?></dd></div>
                    <div class="lv-details-field"><dt><?= lang('Hr.endDate') ?></dt><dd><?= $fmtDate($leave->end_date ?? null) ?></dd></div>
                    <div class="lv-details-field"><dt><?= lang('Hr.returningDay') ?></dt><dd><?= $fmtDate($leave->return_date ?? null) ?></dd></div>
                    <div class="lv-details-field"><dt><?= lang('Hr.totalDays') ?></dt><dd><?= esc($leave->days_needed ?? '—') ?><small><?= lang('Hr.days') ?></small></dd></div>
                    <div class="lv-details-field"><dt><?= lang('Hr.leaveType') ?></dt><dd><?= esc($leaveType->name ?? 'N/A') ?></dd></div>
                    <div class="lv-details-field"><dt><?= lang('Hr.status') ?></dt><dd class="is-status is-<?= esc($statusTone) ?>"><?= esc($stLabel) ?></dd></div>
                </dl>
            </section>

            <section class="lv-details-section lv-reason-section">
                <div class="lv-details-heading">
                    <span class="lv-details-heading-icon"><i data-lucide="file-text" aria-hidden="true"></i></span>
                    <h5><?= lang('Hr.reason') ?></h5>
                </div>
                <p class="lv-details-reason mb-0">
                    <?= $leaveReason !== '' ? nl2br(esc($leaveReason)) : esc(lang('Hr.noLeaveReasonProvided')) ?>
                </p>
            </section>
        </div>

        <!-- Approval or rejection comment -->
        <?php if ($hasComment): ?>
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex align-items-center gap-2">
                    <span class="lv-card-icon rounded-3 d-inline-flex align-items-center justify-content-center">
                        <i data-lucide="message-square-text" style="width:18px;height:18px;"></i>
                    </span>
                    <h5 class="mb-0 text-dark"><?= lang('Hr.comment') ?></h5>
                </div>
                <div class="card-body px-4 pb-4 pt-3">
                    <blockquote class="lv-reason mb-0">
                        <?= nl2br(esc($leave->comment)) ?>
                    </blockquote>
                    <?php if (! empty($leave->commented_at)): ?>
                        <div class="small text-muted mt-2"><i data-lucide="clock" style="width:12px;height:12px;" class="me-1"></i><?= $fmtDate($leave->commented_at, true) ?></div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

    </div>

    <!-- ════════════════ Sidebar ════════════════ -->
    <div class="col-lg-4">

        <!-- Balance -->
        <?php if (! empty($leaveBalance)): ?>
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4 d-flex align-items-center">
                    <span class="lv-card-icon rounded-circle d-inline-flex align-items-center justify-content-center me-3" style="width:48px;height:48px;">
                        <i data-lucide="wallet" style="width:22px;height:22px;"></i>
                    </span>
                    <div>
                        <div class="fs-3 text-dark fw-semibold lh-1"><?= esc($leaveBalance->current_balance) ?></div>
                        <div class="small text-muted mt-1"><?= lang('Hr.balance') ?> · <?= esc($leaveType->name ?? '') ?></div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- People -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex align-items-center gap-2">
                <span class="lv-card-icon rounded-3 d-inline-flex align-items-center justify-content-center">
                    <i data-lucide="users" style="width:18px;height:18px;"></i>
                </span>
                <h5 class="mb-0 text-dark"><?= lang('Hr.people') ?></h5>
            </div>
            <div class="card-body px-4 pb-4 pt-3">
                <div class="d-flex align-items-center gap-3 py-2">
                    <span class="lv-avatar lv-avatar-sm rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"><?= esc($empInitials) ?></span>
                    <div class="min-w-0">
                        <div class="fw-semibold text-dark small text-truncate"><?= esc($employeeName) ?></div>
                        <div class="text-muted" style="font-size:.72rem;"><?= lang('Hr.employee') ?><?= ! empty($employeeCode) ? ' · ' . esc($employeeCode) : '' ?></div>
                    </div>
                </div>
                <hr class="text-opacity-10 my-2">
                <div class="d-flex align-items-center gap-3 py-2">
                    <span class="lv-avatar lv-avatar-sm lv-avatar-approver rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">
                        <i data-lucide="shield-check" style="width:16px;height:16px;"></i>
                    </span>
                    <div class="min-w-0">
                        <div class="fw-semibold text-dark small text-truncate"><?= esc($approver ?: '—') ?></div>
                        <div class="text-muted" style="font-size:.72rem;"><?= lang('Hr.approver') ?></div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Past requests: searchable at a glance in a table, or browsable by date. -->
<section class="card border-0 shadow-sm rounded-4 mb-4 lv-history-card" aria-labelledby="lv-past-requests-title">
    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-3 d-flex align-items-center gap-3">
        <span class="lv-card-icon rounded-3 d-inline-flex align-items-center justify-content-center">
            <i data-lucide="history" style="width:18px;height:18px;"></i>
        </span>
        <div class="flex-grow-1">
            <h5 id="lv-past-requests-title" class="mb-0 text-dark"><?= lang('Hr.pastLeaveRequests') ?></h5>
            <small class="text-muted"><?= lang('Hr.pastLeaveRequestsHint') ?></small>
        </div>
        <span class="badge rounded-pill bg-light text-dark border"><?= number_format(count($pastRequests)) ?></span>
    </div>

    <div class="px-4">
        <ul class="nav nav-underline lv-history-tabs" id="lv-past-request-tabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="lv-past-table-tab" data-bs-toggle="tab" data-bs-target="#lv-past-table-pane" type="button" role="tab" aria-controls="lv-past-table-pane" aria-selected="true">
                    <?= lang('Hr.tableView') ?>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="lv-leave-calendar-tab" data-bs-toggle="tab" data-bs-target="#lv-leave-calendar-pane" type="button" role="tab" aria-controls="lv-leave-calendar-pane" aria-selected="false">
                    <?= lang('Hr.calendarView') ?>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="lv-past-calendar-tab" data-bs-toggle="tab" data-bs-target="#lv-past-calendar-pane" type="button" role="tab" aria-controls="lv-past-calendar-pane" aria-selected="false">
                    <?= lang('Hr.calendarHeatmap') ?>
                </button>
            </li>
        </ul>
    </div>

    <div class="tab-content lv-history-content">
        <div class="tab-pane fade show active" id="lv-past-table-pane" role="tabpanel" aria-labelledby="lv-past-table-tab" tabindex="0">
            <?php if ($pastRequests === []): ?>
                <div class="lv-history-empty">
                    <span><i data-lucide="inbox"></i></span>
                    <strong><?= lang('Hr.noPastLeaveRequests') ?></strong>
                    <small><?= lang('Hr.noPastLeaveRequestsHint') ?></small>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table align-middle mb-0 lv-history-table">
                        <thead>
                            <tr>
                                <th><?= lang('Hr.leaveType') ?></th>
                                <th><?= lang('Hr.leavePeriod') ?></th>
                                <th><?= lang('Hr.returningDay') ?></th>
                                <th class="text-end"><?= lang('Hr.totalDays') ?></th>
                                <th><?= lang('Hr.requestedAt') ?></th>
                                <th><?= lang('Hr.status') ?></th>
                                <th class="text-end"><?= lang('Hr.actions') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pastRequests as $pastRequest): ?>
                                <?php
                                    $pastStatus = strtolower((string) ($pastRequest->status ?? 'draft'));
                                    $pastStatusTone = [
                                        'draft' => 'gray', 'pending' => 'amber',
                                        'approved' => 'green', 'rejected' => 'red',
                                    ][$pastStatus] ?? 'gray';
                                    $pastStatusLabel = [
                                        'draft' => lang('Hr.statusDraft'), 'pending' => lang('Hr.pending'),
                                        'approved' => lang('Hr.approved'), 'rejected' => lang('Hr.rejected'),
                                    ][$pastStatus] ?? ucfirst($pastStatus);
                                    $historyDate = $pastRequest->submitted_at ?? $pastRequest->created_at ?? null;
                                ?>
                                <tr>
                                    <td>
                                        <a class="lv-history-type" href="<?= url_to('leave-show', $pastRequest->hash_id) ?>">
                                            <?= esc($pastRequest->leave_type_name ?? lang('Hr.leaveRequest')) ?>
                                        </a>
                                    </td>
                                    <td class="text-nowrap">
                                        <span class="fw-semibold text-dark"><?= esc($fmtDate($pastRequest->start_date ?? null)) ?></span>
                                        <span class="text-muted mx-1">→</span>
                                        <span class="text-muted"><?= esc($fmtDate($pastRequest->end_date ?? null)) ?></span>
                                    </td>
                                    <td class="text-nowrap text-muted"><?= esc($fmtDate($pastRequest->return_date ?? null)) ?></td>
                                    <td class="text-end fw-semibold"><?= esc($pastRequest->days_needed ?? '—') ?></td>
                                    <td class="text-nowrap text-muted"><?= esc($fmtDate($historyDate)) ?></td>
                                    <td><span class="badge rounded-pill lv-history-status is-<?= esc($pastStatusTone) ?>"><?= esc($pastStatusLabel) ?></span></td>
                                    <td class="text-end"><a class="btn btn-sm btn-light rounded-pill px-3" href="<?= url_to('leave-show', $pastRequest->hash_id) ?>"><?= lang('Hr.show') ?></a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <div class="tab-pane fade" id="lv-leave-calendar-pane" role="tabpanel" aria-labelledby="lv-leave-calendar-tab" tabindex="0">
            <div class="lv-leave-calendar">
                <div class="lv-leave-calendar-header">
                    <div>
                        <strong><?= lang('Hr.leaveCalendarTitle') ?></strong>
                        <span><?= lang('Hr.leaveCalendarHint') ?></span>
                    </div>
                    <div class="lv-leave-calendar-controls" aria-label="<?= esc(lang('Hr.calendarView')) ?> navigation">
                        <button type="button" class="lv-leave-calendar-nav" data-leave-calendar-move="-1" aria-label="<?= esc(lang('Hr.previous')) ?>"><i data-lucide="chevron-left"></i></button>
                        <strong id="lv-leave-calendar-month" aria-live="polite"></strong>
                        <button type="button" class="lv-leave-calendar-nav" data-leave-calendar-move="1" aria-label="<?= esc(lang('Hr.next')) ?>"><i data-lucide="chevron-right"></i></button>
                        <button type="button" class="lv-leave-calendar-today" data-leave-calendar-today><?= lang('Hr.today') ?></button>
                    </div>
                </div>
                <div class="lv-leave-calendar-legend" aria-label="<?= esc(lang('Hr.status')) ?>">
                    <span><i class="is-gray"></i><?= lang('Hr.statusDraft') ?></span>
                    <span><i class="is-amber"></i><?= lang('Hr.pending') ?></span>
                    <span><i class="is-green"></i><?= lang('Hr.approved') ?></span>
                    <span><i class="is-red"></i><?= lang('Hr.rejected') ?></span>
                </div>
                <div class="lv-leave-calendar-shell">
                    <div class="lv-leave-calendar-weekdays" id="lv-leave-calendar-weekdays" aria-hidden="true"></div>
                    <div class="lv-leave-calendar-grid" id="lv-leave-calendar-grid" role="grid" aria-label="<?= esc(lang('Hr.leaveCalendarTitle')) ?>"></div>
                </div>
                <div class="lv-leave-calendar-details" id="lv-leave-calendar-details" aria-live="polite"></div>
            </div>
        </div>

        <div class="tab-pane fade" id="lv-past-calendar-pane" role="tabpanel" aria-labelledby="lv-past-calendar-tab" tabindex="0">
            <div class="lv-calendar-wrap">
                <div class="lv-heatmap-heading">
                    <div><strong><?= lang('Hr.leaveHeatmapTitle') ?></strong><span><?= lang('Hr.leaveHeatmapHint') ?></span></div>
                    <div class="lv-heatmap-legend" aria-label="<?= esc(lang('Hr.leaveHeatmapTitle')) ?>">
                        <span><?= lang('Hr.heatmapLess') ?></span>
                        <i data-level="0"></i><i data-level="1"></i><i data-level="2"></i><i data-level="3"></i><i data-level="4"></i>
                        <span><?= lang('Hr.heatmapMore') ?></span>
                    </div>
                </div>
                <?php if ($pastRequests === []): ?>
                    <div class="lv-calendar-empty"><?= lang('Hr.noPastLeaveRequestsHint') ?></div>
                <?php endif; ?>
                <div class="lv-heatmap-scroll"><div id="lv-past-leaves-calendar" class="lv-activity-heatmap" aria-label="<?= esc(lang('Hr.pastLeaveCalendar')) ?>"></div></div>
                <div class="lv-heatmap-details" id="lv-past-leave-heatmap-details" aria-live="polite"><?= lang('Hr.heatmapSelectDay') ?></div>
            </div>
        </div>
    </div>
</section>

<!-- Activity history spans the page so its status transitions stay readable. -->
<div class="card border-0 shadow-sm rounded-4 mb-4 lv-activity-card">
    <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex align-items-center gap-2">
        <span class="lv-card-icon rounded-3 d-inline-flex align-items-center justify-content-center">
            <i data-lucide="activity" style="width:18px;height:18px;"></i>
        </span>
        <div>
            <h5 class="mb-0 text-dark"><?= lang('Hr.leaveActivityHistory') ?></h5>
            <small class="text-muted"><?= lang('Hr.activityNewestFirst') ?></small>
        </div>
        <?php if (! empty($activities)): ?>
            <span class="badge rounded-pill bg-light text-dark border ms-auto"><?= count($activities) ?></span>
        <?php endif; ?>
    </div>
    <div class="card-body px-4 pb-3 pt-3">
        <?= $this->include('App\Modules\Hr\Views\leaves\_leave_activity', ['activities' => $activities]) ?>
    </div>
</div>
</div>

<style>
    /* ── Leave show page scoped styles ─────────────────────────────── */
    .lv-show-page {
        --lv-ink: #162033; --lv-body: #3b4658; --lv-muted: #6b7686; --lv-line: #e6ebf1; --lv-wash: #f6f8fb;
        --lv-blue: #1b5fa8; --lv-blue-soft: #eaf2fb; --erp-primary: #1b5fa8;
        color: var(--lv-ink); font-family: Inter, "Segoe UI", sans-serif; font-size: .875rem; -webkit-font-smoothing: antialiased;
    }
    .lv-show-head { font-family: Inter, "Segoe UI", sans-serif; }
    .lv-show-head h2 { color: #202124; font-size: 1.375rem; font-weight: 500; line-height: 1.75rem; letter-spacing: -.01em; }
    .lv-show-head p { font-size: .8125rem; line-height: 1.2rem; }
    .lv-show-head .btn-primary, .lv-show-page .btn-primary { --bs-btn-bg: #1b5fa8; --bs-btn-border-color: #1b5fa8; --bs-btn-hover-bg: #1b5fa8; --bs-btn-hover-border-color: #1b5fa8; --bs-btn-active-bg: #124173; --bs-btn-active-border-color: #124173; }
    .lv-show-page h4 { font-size: 1.05rem; font-weight: 600; }
    .lv-show-page h5 { font-size: .86rem; font-weight: 600; }
    .lv-show-page .btn { font-size: .8125rem; font-weight: 500; }
    .lv-show-page .card { border-color: var(--lv-line) !important; border-radius: 15px !important; box-shadow: 0 1px 2px rgba(22, 32, 51, .04), 0 14px 34px -18px rgba(22, 32, 51, .14) !important; }
    .lv-show-page .card-header { border-color: var(--lv-line) !important; }

    .lv-avatar {
        width: 48px; height: 48px;
        background: var(--lv-blue-soft);
        color: var(--lv-blue); font-weight: 700; font-size: 1rem; letter-spacing: .02em;
    }
    .lv-avatar-sm { width: 40px; height: 40px; font-size: .82rem; }
    .lv-avatar-approver { background: #edf0f5; color: #58637a; }
    .min-w-0 { min-width: 0; }

    .lv-card-icon { width: 38px; height: 38px; flex-shrink: 0; color: var(--lv-blue); background: var(--lv-blue-soft); }

    .lv-hero {
        background: linear-gradient(180deg, #f4f8fd 0%, #fff 100%);
        border: 1px solid var(--lv-line) !important;
    }
    .lv-hero .badge { white-space: nowrap; }
    .lv-hero-top { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem; }
    .lv-hero-state { margin-left: auto; }
    .lv-hero-lower { display: flex; justify-content: flex-end; margin-top: 1.5rem; }
    .lv-hero-stepper { width: min(100%, 560px); min-width: 0; }
    .lv-hero-stepper .lv-odoo-stepper { width: 100%; min-width: 0; margin-left: auto; }
    .lv-hero-stepper .lv-odoo-stepper .step { flex: 1 0 120px; }
    .lv-hero-person { display: flex; align-items: flex-start; gap: 1rem; min-width: 0; }
    .lv-hero-meta { display: grid; gap: .28rem; margin-top: .55rem; }
    .lv-hero-meta > span { display: flex; align-items: center; gap: .4rem; color: var(--lv-muted); font-size: .78rem; line-height: 1.3; }
    .lv-hero-meta [data-lucide] { width: 14px; height: 14px; flex: 0 0 auto; color: var(--lv-blue); }
    .lv-neutral-badge { border: 1px solid #cfe0f2; color: #1d4e89; background: var(--lv-blue-soft); }
    .lv-status-chip { border: 1px solid transparent; font-size: .78rem; font-weight: 600; }
    .lv-status-chip.is-gray { border-color: #dbe0e7; color: #5a6472; background: #eef0f3; }
    .lv-status-chip.is-amber { border-color: #f3d48d; color: #8a5b00; background: #fff2d2; }
    .lv-status-chip.is-green { border-color: #b8e6c6; color: #166534; background: #dcfce7; }
    .lv-status-chip.is-red { border-color: #f1c2c0; color: #a12b2b; background: #fcebea; }

    .lv-details-section { padding: 22px 24px; }
    .lv-details-section + .lv-details-section { border-top: 1px solid var(--lv-line); }
    .lv-details-heading { display: flex; align-items: center; gap: 10px; margin: 0 0 16px; }
    .lv-details-heading-icon { display: grid; place-items: center; width: 28px; height: 28px; flex: 0 0 auto; border-radius: 8px; color: var(--lv-blue); background: var(--lv-blue-soft); }
    .lv-details-heading-icon i { width: 14px; height: 14px; }
    .lv-details-heading h5 { margin: 0; color: var(--lv-ink); font-size: .95rem; font-weight: 650; }
    .lv-details-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px 28px; margin: 0; }
    .lv-details-field { min-width: 0; }
    .lv-details-field dt { margin: 0 0 4px; color: var(--lv-muted); font-size: .76rem; font-weight: 500; }
    .lv-details-field dd { margin: 0; color: var(--lv-ink); font-size: .92rem; font-weight: 600; line-height: 1.4; overflow-wrap: anywhere; font-variant-numeric: tabular-nums; }
    .lv-details-field dd small { margin-left: 4px; color: var(--lv-muted); font-size: .74rem; font-weight: 400; }
    .lv-details-field dd.is-status.is-gray { color: #5a6472; }
    .lv-details-field dd.is-status.is-amber { color: #8a5b00; }
    .lv-details-field dd.is-status.is-green { color: #166534; }
    .lv-details-field dd.is-status.is-red { color: #a12b2b; }
    .lv-details-reason { color: var(--lv-body); font-size: .86rem; font-weight: 400; line-height: 1.6; overflow-wrap: anywhere; }

    .lv-reason { padding: .75rem 1rem; border-left: 3px solid #cfe0f2; background: var(--lv-wash); border-radius: 0 .6rem .6rem 0; color: var(--lv-body); font-size: .875rem; }

    .lv-history-card { overflow: hidden; border: 1px solid var(--lv-line) !important; }
    .lv-history-tabs { display: flex; flex-wrap: wrap; gap: 0 8px; margin: 0; padding: 0 15px; overflow: visible; border: 0; border-bottom: 1px solid var(--lv-line); border-radius: 0; background: #fff; }
    .lv-history-tabs .nav-item { flex: 0 0 auto; margin-bottom: -1px; }
    .lv-history-tabs .nav-link { display: inline-flex; align-items: center; min-height: 39px; padding: 7px 10px 9px; border: 0; border-bottom: 2px solid transparent; border-radius: 0 !important; color: #667085; background: transparent; font-size: .77rem; font-weight: 500; white-space: nowrap; transition: color .15s ease, border-color .15s ease; }
    .lv-history-tabs .nav-link:hover { color: var(--lv-blue); }
    .lv-history-tabs .nav-link.active { color: var(--lv-ink); border-color: var(--lv-blue); background: transparent; font-weight: 600; }
    .lv-history-tabs .nav-link:focus-visible { outline: 2px solid #93b8e0; outline-offset: -3px; }
    .lv-history-content { padding: 0 1.5rem 1.5rem; }
    .lv-history-table { min-width: 780px; }
    .lv-history-table thead th { padding: .85rem .8rem; border-bottom: 1px solid var(--lv-line); color: var(--lv-muted); background: var(--lv-wash); font-size: .7rem; font-weight: 600; letter-spacing: .015em; text-transform: none; white-space: nowrap; }
    .lv-history-table tbody td { padding: .8rem .75rem; border-color: #edf0f4; font-size: .8125rem; }
    .lv-history-status { border: 1px solid transparent; font-size: .72rem; font-weight: 600; }
    .lv-history-status.is-gray { border-color: #dbe0e7; color: #5a6472; background: #eef0f3; }
    .lv-history-status.is-amber { border-color: #f3d48d; color: #8a5b00; background: #fff2d2; }
    .lv-history-status.is-green { border-color: #b8e6c6; color: #166534; background: #dcfce7; }
    .lv-history-status.is-red { border-color: #f1c2c0; color: #a12b2b; background: #fcebea; }
    .lv-history-table tbody tr:last-child td { border-bottom: 0; }
    .lv-history-type { color: var(--lv-blue); font-weight: 600; text-decoration: none; }
    .lv-history-type:hover { color: #174a7e; text-decoration: underline; }
    .lv-history-empty { display: grid; justify-items: center; gap: .5rem; padding: 3rem 1rem; text-align: center; color: var(--lv-muted); }
    .lv-history-empty > span { display: grid; place-items: center; width: 44px; height: 44px; border-radius: 50%; color: var(--lv-blue); background: var(--lv-blue-soft); }
    .lv-history-empty > span i { width: 22px; height: 22px; }
    .lv-history-empty strong { color: var(--lv-ink); font-size: .95rem; }
    .lv-history-empty small { font-size: .82rem; }
    .lv-leave-calendar { padding-top: 1rem; }
    .lv-leave-calendar-header { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem; margin-bottom: 1rem; }
    .lv-leave-calendar-header > div:first-child { display: grid; gap: 4px; }
    .lv-leave-calendar-header > div:first-child strong { color: var(--lv-ink); font-size: 1rem; font-weight: 650; }
    .lv-leave-calendar-header > div:first-child span { color: var(--lv-muted); font-size: .78rem; }
    .lv-leave-calendar-controls { display: flex; align-items: center; gap: 8px; }
    .lv-leave-calendar-controls > strong { min-width: 145px; color: var(--lv-ink); font-size: .92rem; text-align: center; }
    .lv-leave-calendar-nav, .lv-leave-calendar-today { display: inline-flex; align-items: center; justify-content: center; height: 36px; border: 1px solid var(--lv-line); border-radius: 9px; color: var(--lv-body); background: #fff; }
    .lv-leave-calendar-nav { width: 36px; padding: 0; }
    .lv-leave-calendar-nav i { width: 16px; height: 16px; }
    .lv-leave-calendar-today { padding: 0 12px; font-size: .76rem; font-weight: 600; }
    .lv-leave-calendar-nav:hover, .lv-leave-calendar-today:hover { border-color: #bfd3ea; color: var(--lv-blue); background: var(--lv-blue-soft); }
    .lv-leave-calendar-legend { display: flex; flex-wrap: wrap; align-items: center; gap: 8px 16px; margin: 0 0 12px; color: var(--lv-muted); font-size: .74rem; }
    .lv-leave-calendar-legend span { display: inline-flex; align-items: center; gap: 6px; }
    .lv-leave-calendar-legend i, .lv-leave-calendar-event { display: inline-block; width: 9px; height: 9px; border-radius: 50%; }
    .lv-leave-calendar-legend .is-gray, .lv-leave-calendar-event.is-gray { background: #94a3b8; }
    .lv-leave-calendar-legend .is-amber, .lv-leave-calendar-event.is-amber { background: #f59e0b; }
    .lv-leave-calendar-legend .is-green, .lv-leave-calendar-event.is-green { background: #22a45a; }
    .lv-leave-calendar-legend .is-red, .lv-leave-calendar-event.is-red { background: #e05252; }
    .lv-leave-calendar-shell { overflow: hidden; border: 1px solid var(--lv-line); border-radius: 14px; background: #fff; }
    .lv-leave-calendar-weekdays, .lv-leave-calendar-grid { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); }
    .lv-leave-calendar-weekdays { border-bottom: 1px solid var(--lv-line); background: #f7f9fc; }
    .lv-leave-calendar-weekdays span { padding: 10px 8px; color: #74819a; font-size: .69rem; font-weight: 650; text-align: center; text-transform: uppercase; letter-spacing: .04em; }
    .lv-leave-calendar-day { position: relative; display: flex; min-width: 0; min-height: 88px; flex-direction: column; align-items: flex-start; gap: 8px; padding: 9px; border: 0; border-right: 1px solid #edf0f4; border-bottom: 1px solid #edf0f4; color: var(--lv-body); background: #fff; font: inherit; text-align: left; cursor: pointer; transition: background-color .15s ease, box-shadow .15s ease; }
    .lv-leave-calendar-day:nth-child(7n) { border-right: 0; }
    .lv-leave-calendar-day:hover { background: #f7faff; }
    .lv-leave-calendar-day.is-outside { color: #aab3c0; background: #fafbfd; }
    .lv-leave-calendar-day.is-selected { z-index: 1; box-shadow: inset 0 0 0 2px #2d72b8; background: #f4f8fd; }
    .lv-leave-calendar-day.is-today .lv-leave-calendar-number { color: #fff; background: var(--lv-blue); }
    .lv-leave-calendar-number { display: grid; place-items: center; width: 27px; height: 27px; border-radius: 50%; color: inherit; font-size: .77rem; font-weight: 600; }
    .lv-leave-calendar-day.is-selected:not(.is-today) .lv-leave-calendar-number { color: var(--lv-blue); background: var(--lv-blue-soft); }
    .lv-leave-calendar-events { display: flex; align-items: center; flex-wrap: wrap; gap: 4px; min-height: 10px; }
    .lv-leave-calendar-event { width: 10px; height: 10px; }
    .lv-leave-calendar-count { color: var(--lv-muted); font-size: .65rem; line-height: 1; }
    .lv-leave-calendar-details { display: grid; gap: 8px; margin-top: 12px; padding: 13px; border: 1px solid var(--lv-line); border-radius: 12px; background: #f7f9fc; }
    .lv-leave-calendar-details-heading { display: flex; align-items: baseline; justify-content: space-between; flex-wrap: wrap; gap: 6px 12px; padding-bottom: 8px; border-bottom: 1px solid var(--lv-line); }
    .lv-leave-calendar-details-heading strong { color: var(--lv-ink); font-size: .86rem; }
    .lv-leave-calendar-details-heading span { color: var(--lv-muted); font-size: .74rem; }
    .lv-leave-calendar-entry { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 11px 12px; border: 1px solid var(--lv-line); border-radius: 10px; color: var(--lv-body); background: #fff; text-decoration: none; transition: border-color .15s ease, transform .15s ease; }
    .lv-leave-calendar-entry:hover { transform: translateY(-1px); border-color: #b8d0eb; }
    .lv-leave-calendar-entry-main { display: grid; gap: 4px; min-width: 0; }
    .lv-leave-calendar-entry-main strong { color: var(--lv-ink); font-size: .82rem; font-weight: 650; }
    .lv-leave-calendar-entry-main small { color: var(--lv-muted); font-size: .72rem; }
    .lv-leave-calendar-status { flex: 0 0 auto; padding: 4px 9px; border-radius: 999px; font-size: .7rem; font-weight: 650; }
    .lv-leave-calendar-status.is-gray { color: #586579; background: #edf1f5; }
    .lv-leave-calendar-status.is-amber { color: #885800; background: #fff1cc; }
    .lv-leave-calendar-status.is-green { color: #166534; background: #dcfce7; }
    .lv-leave-calendar-status.is-red { color: #a12b2b; background: #fcebea; }
    .lv-leave-calendar-empty { padding: 10px 0 2px; color: var(--lv-muted); font-size: .78rem; }
    .lv-calendar-wrap { padding-top: 1rem; }
    .lv-heatmap-heading { display: flex; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: .9rem; }
    .lv-heatmap-heading > div:first-child { display: grid; gap: 3px; }
    .lv-heatmap-heading strong { color: var(--lv-ink); font-size: .88rem; font-weight: 600; }
    .lv-heatmap-heading span { color: var(--lv-muted); font-size: .76rem; }
    .lv-heatmap-legend { display: flex; align-items: center; gap: 4px; color: #8792a6; font-size: .64rem; white-space: nowrap; }
    .lv-heatmap-legend i { display: block; width: 12px; height: 12px; border-radius: 3px; background: #eef2f7; }
    .lv-heatmap-legend i[data-level="1"] { background: #d6e5f6; }
    .lv-heatmap-legend i[data-level="2"] { background: #a8c8eb; }
    .lv-heatmap-legend i[data-level="3"] { background: #6f9fd5; }
    .lv-heatmap-legend i[data-level="4"] { background: #2d66a7; }
    .lv-heatmap-scroll { overflow-x: auto; padding: 12px 0; border: 0; border-radius: 0; background: transparent; }
    .lv-activity-heatmap { min-width: 830px; }
    .lv-activity-heatmap .ch-domain-text { fill: #5f6d84; font-size: 10px; font-weight: 650; }
    .lv-activity-heatmap .ch-subdomain { stroke: #fff; stroke-width: 1px; }
    .lv-heatmap-fallback { display: flex; min-width: 840px; align-items: flex-start; gap: 8px; padding: 2px 0 5px; }
    .lv-heatmap-weekdays { display: grid; grid-template-rows: 14px repeat(7, 10px); gap: 3px; width: 28px; padding-top: 17px; color: #78859b; font-size: 9px; line-height: 10px; }
    .lv-heatmap-weeks { display: flex; gap: 3px; }
    .lv-heatmap-week { display: grid; grid-template-rows: 14px repeat(7, 10px); gap: 3px; flex: 0 0 10px; }
    .lv-heatmap-month { overflow: visible; color: #64728a; font-size: 9px; line-height: 14px; white-space: nowrap; }
    .lv-heatmap-cell { display: block; width: 10px; height: 10px; padding: 0; border: 0; border-radius: 3px; background: #eef2f7; cursor: pointer; }
    .lv-heatmap-cell[data-level="1"] { background: #d6e5f6; }
    .lv-heatmap-cell[data-level="2"] { background: #a8c8eb; }
    .lv-heatmap-cell[data-level="3"] { background: #6f9fd5; }
    .lv-heatmap-cell[data-level="4"] { background: #2d66a7; }
    .lv-heatmap-cell:hover, .lv-heatmap-cell:focus-visible { outline: 2px solid #1d66b3; outline-offset: 1px; }
    .lv-activity-heatmap .ch-subdomain[data-lv-selected="true"] { stroke: #164e86; stroke-width: 2px; }
    .lv-heatmap-cell[data-lv-selected="true"] { outline: 2px solid #164e86; outline-offset: 1px; }
    .lv-heatmap-details { display: grid; gap: 8px; margin-top: 12px; padding: 12px 0; border: 0; border-radius: 0; color: var(--lv-muted); background: transparent; font-size: .78rem; }
    .lv-heatmap-selection { display: flex; align-items: baseline; justify-content: space-between; flex-wrap: wrap; gap: 4px 12px; padding-bottom: 0; border-bottom: 0; }
    .lv-heatmap-selection strong { color: var(--lv-ink); font-size: .86rem; font-weight: 650; }
    .lv-heatmap-selection span { color: var(--lv-muted); font-size: .74rem; }
    .lv-heatmap-request { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 9px 0; border: 0; border-radius: 0; color: var(--lv-body); background: transparent; text-decoration: none; }
    .lv-heatmap-request:hover { background: #f7f8fa; }
    .lv-heatmap-request-main { display: grid; gap: 3px; min-width: 0; }
    .lv-heatmap-request strong { color: var(--lv-blue); font-size: .8rem; font-weight: 600; }
    .lv-heatmap-request small { color: var(--lv-muted); font-size: .7rem; }
    .lv-heatmap-request .lv-heatmap-open-label { margin-top: 2px; color: var(--lv-blue); font-weight: 600; }
    .lv-heatmap-status { flex: 0 0 auto; padding: 3px 8px; border-radius: 999px; font-size: .67rem; font-weight: 600; }
    .lv-heatmap-status.is-gray { color: #5a6472; background: #eef0f3; }
    .lv-heatmap-status.is-amber { color: #8a5b00; background: #fff2d2; }
    .lv-heatmap-status.is-green { color: #166534; background: #dcfce7; }
    .lv-heatmap-status.is-red { color: #a12b2b; background: #fcebea; }
    .lv-calendar-empty { margin-bottom: 1rem; padding: .75rem 1rem; border-radius: .75rem; color: var(--lv-muted); background: var(--lv-wash); font-size: .85rem; }

    /* Stepper */
    .lv-odoo-stepper-wrap { overflow-x: auto; scrollbar-width: thin; scrollbar-color: #d3dbe4 transparent; }
    .lv-odoo-stepper { width: max-content; min-width: 100%; margin: 0; }
    .lv-odoo-stepper .step { font-family: inherit; font-size: .8125rem; }
    @media (max-width: 991.98px) {
        .lv-hero-lower { margin-top: 1.25rem; }
    }
    @media (max-width: 575.98px) {
        .lv-hero-state { margin-left: 0; text-align: left !important; }
        .lv-hero-stepper { width: 100%; }
        .lv-details-section { padding: 18px; }
        .lv-details-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 15px 18px; }
        .lv-leave-calendar-header { align-items: flex-start; }
        .lv-leave-calendar-controls { width: 100%; justify-content: space-between; gap: 5px; }
        .lv-leave-calendar-controls > strong { min-width: 0; flex: 1; }
        .lv-leave-calendar-day { min-height: 66px; gap: 5px; padding: 5px; }
        .lv-leave-calendar-number { width: 24px; height: 24px; font-size: .7rem; }
        .lv-leave-calendar-event { width: 8px; height: 8px; }
        .lv-leave-calendar-entry { align-items: flex-start; flex-direction: column; }
        .lv-history-content { padding-inline: 1rem; }
        .lv-odoo-stepper .step { min-width: 90px; padding: 8px 12px 8px 20px; font-size: .8125rem; }
        .lv-odoo-stepper .step:first-child { padding-left: 12px; }
        .lv-hero-person { align-items: flex-start; }
        .lv-heatmap-heading { align-items: flex-start; flex-direction: column; }
        .lv-heatmap-request { align-items: flex-start; flex-direction: column; }
    }
    @media (max-width: 380px) {
        .lv-details-grid { grid-template-columns: minmax(0, 1fr); }
    }
</style>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
(() => {
    const calendarTab = document.getElementById('lv-leave-calendar-tab');
    const monthTitle = document.getElementById('lv-leave-calendar-month');
    const weekdaysHost = document.getElementById('lv-leave-calendar-weekdays');
    const grid = document.getElementById('lv-leave-calendar-grid');
    const details = document.getElementById('lv-leave-calendar-details');
    if (!calendarTab || !monthTitle || !weekdaysHost || !grid || !details) return;

    const requests = <?= json_encode($leaveCalendarRequests, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    const initialMonth = <?= json_encode($leaveCalendarStartMonth, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    const initialDay = <?= json_encode(date('Y-m-d', $currentLeaveStartTimestamp === false ? time() : $currentLeaveStartTimestamp), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    const labels = {
        noRequest: <?= json_encode(lang('Hr.heatmapNoLeaveDay'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
        period: <?= json_encode(lang('Hr.leavePeriod'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
        days: <?= json_encode(lang('Hr.totalDays'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
        returning: <?= json_encode(lang('Hr.returningDay'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
        show: <?= json_encode(lang('Hr.show'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
    };
    let visibleMonth = new Date(initialMonth + 'T00:00:00');
    let selectedDay = initialDay;

    const dateKey = (date) => date.getFullYear() + '-' + String(date.getMonth() + 1).padStart(2, '0') + '-' + String(date.getDate()).padStart(2, '0');
    const dateFromKey = (key) => new Date(key + 'T00:00:00');
    const formatDate = (key) => new Intl.DateTimeFormat(undefined, { year: 'numeric', month: 'short', day: 'numeric' }).format(dateFromKey(key));
    const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' })[character]);
    const requestsForDay = (day) => requests.filter((request) => day >= request.startDate && day <= request.endDate);
    const monthText = new Intl.DateTimeFormat(undefined, { month: 'long', year: 'numeric' });
    const weekdayText = new Intl.DateTimeFormat(undefined, { weekday: 'short' });

    const renderWeekdays = () => {
        const monday = new Date(2024, 0, 1);
        weekdaysHost.innerHTML = Array.from({ length: 7 }, (_, index) => {
            const weekday = new Date(monday.getFullYear(), monday.getMonth(), monday.getDate() + index);
            return '<span>' + escapeHtml(weekdayText.format(weekday)) + '</span>';
        }).join('');
    };

    const renderDetails = () => {
        const dayRequests = requestsForDay(selectedDay);
        const dayLabel = formatDate(selectedDay);
        if (!dayRequests.length) {
            details.innerHTML = '<div class="lv-leave-calendar-details-heading"><strong>' + escapeHtml(dayLabel) + '</strong><span>' + escapeHtml(labels.noRequest) + '</span></div>';
            return;
        }

        details.innerHTML = '<div class="lv-leave-calendar-details-heading"><strong>' + escapeHtml(dayLabel) + '</strong><span>' + dayRequests.length + ' leave request' + (dayRequests.length === 1 ? '' : 's') + ' on this date</span></div>';
        dayRequests.forEach((request) => {
            const period = formatDate(request.startDate) + (request.startDate === request.endDate ? '' : ' – ' + formatDate(request.endDate));
            const returning = request.returnDate ? '<small>' + escapeHtml(labels.returning) + ': ' + escapeHtml(formatDate(request.returnDate)) + '</small>' : '';
            details.insertAdjacentHTML('beforeend',
                '<a class="lv-leave-calendar-entry" href="' + escapeHtml(request.url) + '">' +
                    '<span class="lv-leave-calendar-entry-main"><strong>' + escapeHtml(request.leaveType) + ' · ' + escapeHtml(request.reference) + '</strong>' +
                        '<small>' + escapeHtml(labels.period) + ': ' + escapeHtml(period) + '</small>' +
                        '<small>' + escapeHtml(labels.days) + ': ' + escapeHtml(request.daysNeeded || '—') + '</small>' + returning +
                        '<small>' + escapeHtml(labels.show) + ' →</small></span>' +
                    '<span class="lv-leave-calendar-status is-' + escapeHtml(request.statusTone) + '">' + escapeHtml(request.statusLabel) + '</span>' +
                '</a>'
            );
        });
    };

    const renderCalendar = () => {
        monthTitle.textContent = monthText.format(visibleMonth);
        const firstOfMonth = new Date(visibleMonth.getFullYear(), visibleMonth.getMonth(), 1);
        const firstGridDate = new Date(firstOfMonth.getFullYear(), firstOfMonth.getMonth(), 1 - ((firstOfMonth.getDay() + 6) % 7));
        const today = dateKey(new Date());
        const cells = [];

        for (let index = 0; index < 42; index++) {
            const date = new Date(firstGridDate.getFullYear(), firstGridDate.getMonth(), firstGridDate.getDate() + index);
            const day = dateKey(date);
            const dayRequests = requestsForDay(day);
            const outsideMonth = date.getMonth() !== visibleMonth.getMonth();
            const classes = ['lv-leave-calendar-day'];
            if (outsideMonth) classes.push('is-outside');
            if (day === selectedDay) classes.push('is-selected');
            if (day === today) classes.push('is-today');
            const requestSummary = dayRequests.length
                ? ': ' + dayRequests.map((request) => request.leaveType + ' (' + request.statusLabel + ')').join(', ')
                : ': no leave requests';
            const markers = dayRequests.slice(0, 4).map((request) => '<i class="lv-leave-calendar-event is-' + escapeHtml(request.statusTone) + '" title="' + escapeHtml(request.statusLabel + ' · ' + request.leaveType) + '" aria-hidden="true"></i>').join('');
            const count = dayRequests.length ? '<span class="lv-leave-calendar-count">' + dayRequests.length + '</span>' : '';
            cells.push(
                '<button type="button" class="' + classes.join(' ') + '" role="gridcell" data-leave-calendar-day="' + day + '" aria-pressed="' + (day === selectedDay ? 'true' : 'false') + '" aria-label="' + escapeHtml(formatDate(day) + requestSummary) + '">' +
                    '<span class="lv-leave-calendar-number">' + date.getDate() + '</span>' +
                    '<span class="lv-leave-calendar-events">' + markers + count + '</span>' +
                '</button>'
            );
        }

        grid.innerHTML = cells.join('');
        renderDetails();
    };

    renderWeekdays();
    renderCalendar();
    calendarTab.addEventListener('shown.bs.tab', renderCalendar);
    grid.addEventListener('click', (event) => {
        const dayButton = event.target.closest('[data-leave-calendar-day]');
        if (!dayButton) return;
        selectedDay = dayButton.dataset.leaveCalendarDay;
        const date = dateFromKey(selectedDay);
        if (date.getMonth() !== visibleMonth.getMonth() || date.getFullYear() !== visibleMonth.getFullYear()) {
            visibleMonth = new Date(date.getFullYear(), date.getMonth(), 1);
            renderCalendar();
            const selectedButton = grid.querySelector('[data-leave-calendar-day="' + selectedDay + '"]');
            if (selectedButton) selectedButton.focus();
            return;
        }
        grid.querySelectorAll('[data-leave-calendar-day]').forEach((button) => {
            const selected = button.dataset.leaveCalendarDay === selectedDay;
            button.classList.toggle('is-selected', selected);
            button.setAttribute('aria-pressed', selected ? 'true' : 'false');
        });
        renderDetails();
    });
    document.querySelectorAll('[data-leave-calendar-move]').forEach((button) => {
        button.addEventListener('click', () => {
            visibleMonth = new Date(visibleMonth.getFullYear(), visibleMonth.getMonth() + Number(button.dataset.leaveCalendarMove), 1);
            renderCalendar();
        });
    });
    const todayButton = document.querySelector('[data-leave-calendar-today]');
    if (todayButton) {
        todayButton.addEventListener('click', () => {
            selectedDay = dateKey(new Date());
            const todayDate = dateFromKey(selectedDay);
            visibleMonth = new Date(todayDate.getFullYear(), todayDate.getMonth(), 1);
            renderCalendar();
        });
    }
})();
</script>
<script src="https://unpkg.com/cal-heatmap"></script>
<script src="https://unpkg.com/cal-heatmap/dist/plugins/Tooltip.min.js"></script>
<script>
(() => {
    const calendarElement = document.getElementById('lv-past-leaves-calendar');
    const calendarTab = document.getElementById('lv-past-calendar-tab');
    const detailsElement = document.getElementById('lv-past-leave-heatmap-details');
    if (!calendarElement || !calendarTab || !detailsElement) return;

    const heatmapData = <?= json_encode($historyHeatmapData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    const dayDetails = <?= json_encode($historyHeatmapDetails, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    const detailLabels = {
        noLeave: <?= json_encode(lang('Hr.heatmapNoLeaveDay'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
        period: <?= json_encode(lang('Hr.leavePeriod'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
        days: <?= json_encode(lang('Hr.totalDays'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
        show: <?= json_encode(lang('Hr.show'), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
    };
    let calendar = null;
    let calendarRendered = false;
    let fallbackRendered = false;

    const dateKey = (value) => {
        const date = value instanceof Date ? value : new Date(value);
        return date.getFullYear() + '-' + String(date.getMonth() + 1).padStart(2, '0') + '-' + String(date.getDate()).padStart(2, '0');
    };
    const dateFromKey = (key) => new Date(key + 'T00:00:00');
    const formatDate = (key) => new Intl.DateTimeFormat(undefined, { year: 'numeric', month: 'short', day: 'numeric' }).format(dateFromKey(key));
    const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' })[character]);
    const addDays = (date, days) => {
        const result = new Date(date.getFullYear(), date.getMonth(), date.getDate());
        result.setDate(result.getDate() + days);
        return result;
    };

    const renderDayDetails = (day, clickedCell = null) => {
        calendarElement.querySelectorAll('[data-lv-selected="true"]').forEach((cell) => cell.removeAttribute('data-lv-selected'));
        if (clickedCell) clickedCell.setAttribute('data-lv-selected', 'true');

        const requests = dayDetails[day] || [];
        if (!requests.length) {
            detailsElement.innerHTML = '<div class="lv-heatmap-selection"><strong>' + escapeHtml(formatDate(day)) + '</strong><span>' + escapeHtml(detailLabels.noLeave) + '</span></div>';
            return;
        }

        detailsElement.innerHTML = '<div class="lv-heatmap-selection"><strong>' + escapeHtml(formatDate(day)) + '</strong><span>' + requests.length + ' leave request' + (requests.length === 1 ? '' : 's') + ' active on this date</span></div>';
        requests.forEach((request) => {
            const start = formatDate(request.startDate);
            const end = formatDate(request.endDate);
            detailsElement.insertAdjacentHTML('beforeend',
                '<a class="lv-heatmap-request" href="' + escapeHtml(request.url) + '">' +
                    '<span class="lv-heatmap-request-main"><strong>' + escapeHtml(request.leaveType) + '</strong>' +
                        '<small>' + escapeHtml(request.reference) + '</small>' +
                        '<small>' + escapeHtml(detailLabels.period) + ': ' + escapeHtml(start) + (request.startDate === request.endDate ? '' : ' – ' + escapeHtml(end)) + '</small>' +
                        '<small>' + escapeHtml(detailLabels.days) + ': ' + escapeHtml(request.daysNeeded || '—') + '</small>' +
                        '<small class="lv-heatmap-open-label">' + escapeHtml(detailLabels.show) + ' →</small></span>' +
                    '<span class="lv-heatmap-status is-' + escapeHtml(request.statusTone) + '">' + escapeHtml(request.statusLabel) + '</span>' +
                '</a>'
            );
        });
    };

    const renderFallbackCalendar = () => {
        if (fallbackRendered) return;
        fallbackRendered = true;
        if (calendar && typeof calendar.destroy === 'function') {
            try { calendar.destroy(); } catch (error) { /* Calendar cleanup is best-effort. */ }
        }
        calendar = null;

        const countByDate = Object.create(null);
        heatmapData.forEach((item) => { countByDate[item.date] = Number(item.count) || 0; });
        const maxCount = Object.keys(countByDate).reduce((max, day) => Math.max(max, countByDate[day]), 0);
        const today = new Date();
        let start = addDays(today, -364);
        start = addDays(start, -((start.getDay() + 6) % 7));
        const weeks = [];
        let previousMonth = '';

        for (let week = 0; week < 53; week++) {
            const weekDate = addDays(start, week * 7);
            let monthLabel = '';
            const cells = [];

            for (let day = 0; day < 7; day++) {
                const date = addDays(weekDate, day);
                const monthKey = date.getFullYear() + '-' + date.getMonth();
                if (monthKey !== previousMonth) {
                    monthLabel = new Intl.DateTimeFormat(undefined, { month: 'short' }).format(date);
                    previousMonth = monthKey;
                }
                const key = dateKey(date);
                const count = countByDate[key] || 0;
                const level = count === 0 ? 0 : (maxCount < 2 || count === 1 ? 1 : (count < 4 ? 2 : (count < 7 ? 3 : 4)));
                const label = count + ' leave request' + (count === 1 ? '' : 's') + ' on ' + key + '. Select for details.';
                cells.push('<button type="button" class="lv-heatmap-cell" data-level="' + level + '" data-lv-heatmap-day="' + key + '" title="' + escapeHtml(label) + '" aria-label="' + escapeHtml(label) + '"></button>');
            }

            weeks.push('<div class="lv-heatmap-week"><span class="lv-heatmap-month">' + escapeHtml(monthLabel) + '</span>' + cells.join('') + '</div>');
        }

        calendarElement.innerHTML = '<div class="lv-heatmap-fallback"><div class="lv-heatmap-weekdays" aria-hidden="true"><span>Mon</span><span></span><span>Wed</span><span></span><span>Fri</span><span></span><span></span></div><div class="lv-heatmap-weeks">' + weeks.join('') + '</div></div>';
    };

    calendarElement.addEventListener('click', (event) => {
        const dayCell = event.target.closest('[data-lv-heatmap-day]');
        if (dayCell) renderDayDetails(dayCell.dataset.lvHeatmapDay, dayCell);
    });

    const renderCalendar = () => {
        if (calendarRendered) return;

        if (!window.CalHeatmap) {
            calendarRendered = true;
            renderFallbackCalendar();
            return;
        }

        calendarRendered = true;
        const today = new Date();
        const rangeStart = new Date(today.getFullYear(), today.getMonth() - 11, 1);
        const startKey = dateKey(rangeStart);
        const todayKey = dateKey(today);
        const selectableDays = Object.keys(dayDetails).filter((day) => day >= startKey && day <= todayKey).sort();
        renderDayDetails(selectableDays.length ? selectableDays[selectableDays.length - 1] : todayKey);

        const entries = heatmapData.map((item) => ({ date: dateFromKey(item.date), count: Number(item.count) || 0 }));
        calendar = new window.CalHeatmap();
        if (typeof calendar.on === 'function') {
            calendar.on('click', (event, timestamp) => {
                const clickedCell = event && event.target && typeof event.target.closest === 'function'
                    ? event.target.closest('.ch-subdomain')
                    : null;
                renderDayDetails(dateKey(new Date(timestamp)), clickedCell);
            });
        }

        const options = {
            itemSelector: '#lv-past-leaves-calendar',
            date: { start: rangeStart },
            range: 12,
            domain: { type: 'month', gutter: 7, label: { position: 'top' } },
            subDomain: { type: 'day', radius: 2, width: 10, height: 10, gutter: 3 },
            data: { source: entries, x: 'date', y: 'count' },
            scale: { color: { type: 'threshold', domain: [1, 2, 4, 7], range: ['#eef2f7', '#d6e5f6', '#a8c8eb', '#6f9fd5', '#2d66a7'] } },
        };
        const plugins = window.Tooltip ? [[window.Tooltip, {
            text: (timestamp, value, dayjsDate) => (Number(value) || 0) + ' leave request' + (Number(value) === 1 ? '' : 's') + ' active on ' + dayjsDate.format('LL') + '. Select the date for details.',
        }]] : [];

        try {
            const painted = calendar.paint(options, plugins);
            if (painted && typeof painted.then === 'function') {
                painted.then(() => {
                    if (!calendarElement.querySelector('svg, .ch-container')) renderFallbackCalendar();
                }).catch(renderFallbackCalendar);
            } else {
                window.setTimeout(() => {
                    if (!calendarElement.querySelector('svg, .ch-container')) renderFallbackCalendar();
                }, 1200);
            }
        } catch (error) {
            renderFallbackCalendar();
        }
    };

    calendarTab.addEventListener('shown.bs.tab', renderCalendar);
})();
</script>
<script>
    // Re-render lucide icons for this view (master re-runs createIcons as well).
    if (window.lucide && typeof lucide.createIcons === 'function') {
        lucide.createIcons();
    }
</script>
<?php $this->endSection() ?>
