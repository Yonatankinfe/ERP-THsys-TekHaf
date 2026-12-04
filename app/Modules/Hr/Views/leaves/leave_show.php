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
$statusPresentation = \App\Modules\Hr\Constants\LeaveViewConstants::statusPresentation();
$statusLabels = array_map(static fn (array $item): string => $item['label'], $statusPresentation);
$defaultLeaveStatus = \App\Modules\Hr\Constants\LeaveViewConstants::DEFAULT_STATUS;
$statusVisual = $statusPresentation[$status] ?? null;
$statusIcon = $statusVisual['icon'] ?? 'file-text';
$statusTone = $statusVisual['tone'] ?? 'gray';
$stLabel = $statusVisual['label'] ?? ucfirst($status);
$statusBadgeState = isset($statusPresentation[$status]) ? $status : $defaultLeaveStatus;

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

$daysNeededValue = $leave->days_needed ?? null;
$fmtDays = static function ($value): string {
    if ($value === null || $value === '') {
        return '—';
    }

    return rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.');
};
$daysNeededText  = $fmtDays($daysNeededValue);
$daysNeededUnit  = ($daysNeededValue !== null && (float) $daysNeededValue === 1.0) ? lang('Hr.labelDay') : lang('Hr.days');

$pastRequests = $pastRequests ?? [];
$historyHeatmapCounts = [];
$historyHeatmapDetails = [];

foreach ($pastRequests as $pastRequest) {
    $startTimestamp = strtotime((string) ($pastRequest->start_date ?? ''));
    $endTimestamp = strtotime((string) ($pastRequest->end_date ?? ''));
    if ($startTimestamp === false || $endTimestamp === false || $endTimestamp < $startTimestamp) {
        continue;
    }

    $pastStatus = strtolower((string) ($pastRequest->status ?? $defaultLeaveStatus));
    $pastStatusPresentation = $statusPresentation[$pastStatus] ?? null;
    $heatmapStatusTone = $pastStatusPresentation['tone'] ?? 'gray';
    $heatmapStatusLabel = $pastStatusPresentation['label'] ?? ucfirst($pastStatus);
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

    $calendarStatus = strtolower((string) ($calendarRequest->status ?? $defaultLeaveStatus));
    $calendarStatusPresentation = $statusPresentation[$calendarStatus] ?? null;
    $leaveCalendarRequests[] = [
        'leaveType' => (string) ($calendarRequest->leave_type_name ?? (($calendarRequest->hash_id ?? '') === ($leave->hash_id ?? '') ? ($leaveType->name ?? lang('Hr.leaveRequest')) : lang('Hr.leaveRequest'))),
        'statusLabel' => $calendarStatusPresentation['label'] ?? ucfirst($calendarStatus),
        'statusTone' => $calendarStatusPresentation['tone'] ?? 'gray',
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
            <a href="<?= $adminLink ?>" class="back erp-link-btn">&larr; <?= lang('Hr.leaveTitle') ?></a>
            <h2 class="erp-page-head__title mb-0 mt-1"><?= lang('Hr.leaveRequest') ?></h2>
            <p class="erp-page-head__sub mb-0 mt-1"><?= lang('Hr.leaveRequestSubtitle') ?></p>
        </div>
        <div class="col-auto erp-page-head__actions d-flex flex-wrap gap-2 align-items-center">
            <?php if ($canApproveReject): ?>
                <button type="button" class="erp-btn erp-btn--success px-3"
                        hx-get="<?= $adminLink . 'approvalform/' . $hashId ?>?return=show"
                        hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <i data-lucide="check" style="width:16px;height:16px;"></i> <?= lang('Hr.approve') ?>
                </button>
                <button type="button" class="erp-btn erp-btn--danger px-3"
                        hx-get="<?= url_to('leave-rejectedform', $hashId) ?>?return=show"
                        hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <i data-lucide="x" style="width:16px;height:16px;"></i> <?= lang('Hr.reject') ?>
                </button>
            <?php endif; ?>

            <?php if ($canBackToDraft): ?>
                <button type="button" class="erp-btn erp-btn--warning px-3"
                        hx-get="<?= $adminLink . 'backtodraftform/' . $hashId ?>?return=show"
                        hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <i data-lucide="undo-2" style="width:16px;height:16px;"></i> <?= lang('Hr.backToDraft') ?>
                </button>
            <?php endif; ?>

            <?php if ($canRequest): ?>
                <button type="button" class="erp-btn erp-btn--primary px-3"
                        hx-get="<?= $adminLink . 'request-approvalfrom/' . $hashId ?>?return=show"
                        hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <i data-lucide="send" style="width:16px;height:16px;"></i> <?= lang('Hr.submit') ?>
                </button>
            <?php endif; ?>

            <?php if ($canEdit): ?>
                <button type="button" class="erp-btn erp-btn--ghost px-3"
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

        <div class="lv-hero-lower mb-3">
            <!-- Keep the approval stepper aligned on the right of the employee summary. -->
            <div class="lv-hero-stepper lv-odoo-stepper-wrap">
                <ul class="odoo-stepper flex-nowrap lv-odoo-stepper" aria-label="<?= esc(lang('Hr.leaveStatus')) ?>">
                    <li class="step <?= $status === $defaultLeaveStatus ? 'active' : '' ?>"><?= lang('Hr.statusDraft') ?></li>
                    <li class="step <?= $status === \App\Modules\Hr\Constants\LeaveConstants::STATUS_PENDING ? 'active' : '' ?>"><?= lang('Hr.pending') ?></li>
                    <?php if ($status === \App\Modules\Hr\Constants\LeaveConstants::STATUS_APPROVED): ?>
                        <li class="step active"><?= lang('Hr.approved') ?></li>
                    <?php elseif ($status === \App\Modules\Hr\Constants\LeaveConstants::STATUS_REJECTED): ?>
                        <li class="step rejected"><?= lang('Hr.rejected') ?></li>
                    <?php else: ?>
                        <li class="step"><?= lang('Hr.approvalOrReject') ?></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>

<div class="card erp-card mb-4 lv-hero0">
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
                <span class="status-badge <?= esc($statusBadgeState) ?> lv-status-chip d-inline-flex align-items-center gap-2">
                    <i data-lucide="<?= $statusIcon ?>" style="width:15px;height:15px;"></i>
                    <?= esc($stLabel) ?>
                </span>
                <div class="small text-muted mt-2">
                    <?= lang('Hr.requestedOn') ?> <strong class="text-dark"><?= $fmtDate($leave->created_at ?? null) ?></strong>
                </div>
            </div>
        </div>


    </div>
</div>

<div class="row g-4">
    <!-- ════════════════ Main column ════════════════ -->
    <div class="col-lg-8">

        <!-- Leave details -->
        <div class="card erp-card mb-4 lv-details-card">
            <section class="lv-details-section">
                <div class="lv-details-heading">
                    <span class="lv-details-heading-icon"><i data-lucide="circle-dot" aria-hidden="true"></i></span>
                    <h5><?= lang('Hr.leaveDetails') ?></h5>
                </div>
                <dl class="lv-details-grid">
                    <div class="lv-details-field"><dt><?= lang('Hr.startDate') ?></dt><dd><?= $fmtDate($leave->start_date ?? null) ?></dd></div>
                    <div class="lv-details-field"><dt><?= lang('Hr.endDate') ?></dt><dd><?= $fmtDate($leave->end_date ?? null) ?></dd></div>
                    <div class="lv-details-field"><dt><?= lang('Hr.returningDay') ?></dt><dd><?= $fmtDate($leave->return_date ?? null) ?></dd></div>
                    <div class="lv-details-field"><dt><?= lang('Hr.totalDays') ?></dt><dd><?= esc($daysNeededText) ?><small><?= esc($daysNeededUnit) ?></small></dd></div>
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
            <div class="card erp-card mb-4">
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
            <div class="card erp-card mb-4">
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
        <div class="card erp-card mb-4">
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
                <?php if (! empty($departmentHeadName)): ?>
                    <hr class="text-opacity-10 my-2">
                    <div class="d-flex align-items-center gap-3 py-2">
                        <span class="lv-avatar lv-avatar-sm lv-avatar-approver rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">
                            <i data-lucide="building-2" style="width:16px;height:16px;"></i>
                        </span>
                        <div class="min-w-0">
                            <div class="fw-semibold text-dark small text-truncate"><?= esc($departmentHeadName) ?></div>
                            <div class="text-muted" style="font-size:.72rem;"><?= lang('Hr.departmentHead') ?></div>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if (! empty($supervisorName)): ?>
                    <hr class="text-opacity-10 my-2">
                    <div class="d-flex align-items-center gap-3 py-2">
                        <span class="lv-avatar lv-avatar-sm lv-avatar-approver rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">
                            <i data-lucide="user-check" style="width:16px;height:16px;"></i>
                        </span>
                        <div class="min-w-0">
                            <div class="fw-semibold text-dark small text-truncate"><?= esc($supervisorName) ?></div>
                            <div class="text-muted" style="font-size:.72rem;"><?= lang('Hr.Supervisor') ?></div>
                        </div>
                    </div>
                <?php endif; ?>
                <?php if (! empty($approver) && $approver !== ($departmentHeadName ?? '') && $approver !== ($supervisorName ?? '')): ?>
                    <hr class="text-opacity-10 my-2">
                    <div class="d-flex align-items-center gap-3 py-2">
                        <span class="lv-avatar lv-avatar-sm lv-avatar-approver rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">
                            <i data-lucide="shield-check" style="width:16px;height:16px;"></i>
                        </span>
                        <div class="min-w-0">
                            <div class="fw-semibold text-dark small text-truncate"><?= esc($approver) ?></div>
                            <div class="text-muted" style="font-size:.72rem;"><?= lang('Hr.approver') ?></div>
                        </div>
                    </div>
                <?php elseif (empty($departmentHeadName) && empty($supervisorName)): ?>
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
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<!-- Past requests: searchable at a glance in a table, or browsable by date. -->
<section class="card erp-card mb-4 lv-history-card" aria-labelledby="lv-past-requests-title">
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
                    <table class="table align-middle erp-table mb-0 lv-history-table">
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
                                    $pastStatus = strtolower((string) ($pastRequest->status ?? $defaultLeaveStatus));
                                    $pastStatusBadge = isset($statusPresentation[$pastStatus]) ? $pastStatus : $defaultLeaveStatus;
                                    $pastStatusLabel = $statusLabels[$pastStatus] ?? ucfirst($pastStatus);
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
                                    <td class="text-end fw-semibold"><?= esc($fmtDays($pastRequest->days_needed ?? null)) ?></td>
                                    <td class="text-nowrap text-muted"><?= esc($fmtDate($historyDate)) ?></td>
                                    <td><span class="status-badge <?= esc($pastStatusBadge) ?> lv-history-status"><?= esc($pastStatusLabel) ?></span></td>
                                    <td class="text-end"><a class="erp-btn erp-btn--ghost px-3" href="<?= url_to('leave-show', $pastRequest->hash_id) ?>"><?= lang('Hr.show') ?></a></td>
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
<div class="card erp-card mb-4 lv-activity-card">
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
        --lv-ink: var(--erp-text); --lv-body: var(--erp-on-surface-variant); --lv-muted: var(--erp-text-muted);
        --lv-line: var(--erp-border); --lv-wash: var(--erp-surface-variant); --lv-blue: var(--erp-primary);
        --lv-blue-soft: var(--erp-primary-tint-strong);
        color: var(--erp-text); font-family: inherit; font-size: .875rem; -webkit-font-smoothing: antialiased;
    }
    .lv-show-head { font-family: inherit; }
    .lv-show-head h2 { color: var(--erp-text); font-size: 1.5rem; font-weight: 500; line-height: 1.2; letter-spacing: -.01em; }
    .lv-show-head p { color: var(--erp-text-muted); font-size: .875rem; line-height: 1.35; }
    .lv-show-page h4 { font-size: 1.125rem; font-weight: 500; }
    .lv-show-page h5 { font-size: 1rem; font-weight: 500; }
    .lv-show-page .erp-btn { font-size: .875rem; font-weight: 500; }
    .lv-show-page .card { border-color: var(--erp-border); border-radius: var(--erp-radius-md); box-shadow: var(--erp-shadow-sm); }
    .lv-show-page .card-header { border-color: var(--lv-line) !important; }

    .lv-avatar {
        width: 48px; height: 48px;
        background: var(--lv-blue-soft);
        color: var(--lv-blue); font-weight: 700; font-size: 1rem; letter-spacing: .02em;
    }
    .lv-avatar-sm { width: 40px; height: 40px; font-size: .8125rem; }
    .lv-avatar-approver { background: var(--erp-surface-variant); color: var(--erp-text-muted); }
    .min-w-0 { min-width: 0; }

    .lv-card-icon { width: 38px; height: 38px; flex-shrink: 0; color: var(--lv-blue); background: var(--lv-blue-soft); }

    .lv-hero {
        background: linear-gradient(180deg, var(--erp-primary-tint) 0%, var(--erp-surface) 100%);
        border: 1px solid var(--erp-border);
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
    .lv-hero-meta > span { display: flex; align-items: center; gap: .4rem; color: var(--erp-text-muted); font-size: .8125rem; line-height: 1.35; }
    .lv-hero-meta [data-lucide] { width: 14px; height: 14px; flex: 0 0 auto; color: var(--lv-blue); }
    .lv-neutral-badge { border: 1px solid var(--erp-primary-border); color: var(--erp-primary); background: var(--erp-primary-tint-strong); }
    .lv-status-chip { font-size: .75rem; font-weight: 500; }

    .lv-details-section { padding: 22px 24px; }
    .lv-details-section + .lv-details-section { border-top: 1px solid var(--lv-line); }
    .lv-details-heading { display: flex; align-items: center; gap: 10px; margin: 0 0 16px; }
    .lv-details-heading-icon { display: grid; place-items: center; width: 28px; height: 28px; flex: 0 0 auto; border-radius: 8px; color: var(--lv-blue); background: var(--lv-blue-soft); }
    .lv-details-heading-icon i { width: 14px; height: 14px; }
    .lv-details-heading h5 { margin: 0; color: var(--erp-text); font-size: 1rem; font-weight: 500; }
    .lv-details-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px 28px; margin: 0; }
    .lv-details-field { min-width: 0; }
    .lv-details-field dt { margin: 0 0 4px; color: var(--erp-text-muted); font-size: .8125rem; font-weight: 500; }
    .lv-details-field dd { margin: 0; color: var(--erp-text); font-size: .875rem; font-weight: 500; line-height: 1.45; overflow-wrap: anywhere; font-variant-numeric: tabular-nums; }
    .lv-details-field dd small { margin-left: 4px; color: var(--erp-text-muted); font-size: .8125rem; font-weight: 400; }
    .lv-details-field dd.is-status.is-gray { color: var(--erp-text-muted); }
    .lv-details-field dd.is-status.is-amber { color: var(--erp-warning); }
    .lv-details-field dd.is-status.is-green { color: var(--erp-success); }
    .lv-details-field dd.is-status.is-red { color: var(--erp-danger); }
    .lv-details-reason { color: var(--erp-on-surface-variant); font-size: .875rem; font-weight: 400; line-height: 1.6; overflow-wrap: anywhere; }

    .lv-reason { padding: .75rem 1rem; border-left: 3px solid var(--erp-primary-border); background: var(--erp-surface-variant); border-radius: 0 var(--erp-radius-sm) var(--erp-radius-sm) 0; color: var(--erp-on-surface-variant); font-size: .875rem; }

    .lv-history-card { overflow: hidden; }
    .lv-history-tabs { display: flex; flex-wrap: wrap; gap: 0 8px; margin: 0; padding: 0 15px; overflow: visible; border: 0; border-bottom: 1px solid var(--erp-border); border-radius: 0; background: var(--erp-surface); }
    .lv-history-tabs .nav-item { flex: 0 0 auto; margin-bottom: -1px; }
    .lv-history-tabs .nav-link { display: inline-flex; align-items: center; min-height: 42px; padding: 7px 10px 9px; border: 0; border-bottom: 2px solid transparent; border-radius: 0; color: var(--erp-text-muted); background: transparent; font-size: .875rem; font-weight: 500; white-space: nowrap; transition: color .15s ease, border-color .15s ease; }
    .lv-history-tabs .nav-link:hover { color: var(--erp-primary); }
    .lv-history-tabs .nav-link.active { color: var(--erp-text); border-color: var(--erp-primary); background: transparent; font-weight: 600; }
    .lv-history-tabs .nav-link:focus-visible { outline: 2px solid var(--erp-primary); outline-offset: -3px; }
    .lv-history-content { padding: 0 1.5rem 1.5rem; }
    .lv-history-table { min-width: 780px; }
    .lv-history-table thead th { padding: .75rem .875rem; border-bottom: 1px solid var(--erp-border); color: var(--erp-text-muted); background: var(--erp-surface-variant); font-size: .6875rem; font-weight: 500; letter-spacing: .04em; text-transform: uppercase; white-space: nowrap; }
    .lv-history-table tbody td { padding: .75rem .875rem; border-color: var(--erp-border); font-size: .875rem; }
    .lv-history-status { display: inline-flex; align-items: center; font-size: .75rem; font-weight: 500; }
    .lv-history-table tbody tr:last-child td { border-bottom: 0; }
    .lv-history-type { color: var(--erp-primary); font-weight: 500; text-decoration: none; }
    .lv-history-type:hover { color: var(--erp-primary-hover); text-decoration: underline; }
    .lv-history-empty { display: grid; justify-items: center; gap: .5rem; padding: 3rem 1rem; text-align: center; color: var(--erp-text-muted); }
    .lv-history-empty > span { display: grid; place-items: center; width: 44px; height: 44px; border-radius: 50%; color: var(--lv-blue); background: var(--lv-blue-soft); }
    .lv-history-empty > span i { width: 22px; height: 22px; }
    .lv-history-empty strong { color: var(--erp-text); font-size: .9375rem; }
    .lv-history-empty small { font-size: .875rem; }
    .lv-leave-calendar { padding-top: 1rem; }
    .lv-leave-calendar-header { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem; margin-bottom: 1rem; }
    .lv-leave-calendar-header > div:first-child { display: grid; gap: 4px; }
    .lv-leave-calendar-header > div:first-child strong { color: var(--erp-text); font-size: 1rem; font-weight: 500; }
    .lv-leave-calendar-header > div:first-child span { color: var(--erp-text-muted); font-size: .8125rem; }
    .lv-leave-calendar-controls { display: flex; align-items: center; gap: 8px; }
    .lv-leave-calendar-controls > strong { min-width: 145px; color: var(--erp-text); font-size: .9375rem; font-weight: 500; text-align: center; }
    .lv-leave-calendar-nav, .lv-leave-calendar-today { display: inline-flex; align-items: center; justify-content: center; height: 40px; border: 1px solid var(--erp-border); border-radius: var(--erp-radius-sm); color: var(--erp-text); background: var(--erp-surface); }
    .lv-leave-calendar-nav { width: 36px; padding: 0; }
    .lv-leave-calendar-nav i { width: 16px; height: 16px; }
    .lv-leave-calendar-today { padding: 0 12px; font-size: .875rem; font-weight: 500; }
    .lv-leave-calendar-nav:hover, .lv-leave-calendar-today:hover { border-color: var(--erp-primary-border); color: var(--erp-primary); background: var(--erp-primary-tint); }
    .lv-leave-calendar-legend { display: flex; flex-wrap: wrap; align-items: center; gap: 8px 16px; margin: 0 0 12px; color: var(--erp-text-muted); font-size: .8125rem; }
    .lv-leave-calendar-legend span { display: inline-flex; align-items: center; gap: 6px; }
    .lv-leave-calendar-legend i, .lv-leave-calendar-event { display: inline-block; width: 9px; height: 9px; border-radius: 50%; }
    .lv-leave-calendar-legend .is-gray, .lv-leave-calendar-event.is-gray { background: var(--erp-text-disabled); }
    .lv-leave-calendar-legend .is-amber, .lv-leave-calendar-event.is-amber { background: var(--erp-warning); }
    .lv-leave-calendar-legend .is-green, .lv-leave-calendar-event.is-green { background: var(--erp-success); }
    .lv-leave-calendar-legend .is-red, .lv-leave-calendar-event.is-red { background: var(--erp-danger); }
    .lv-leave-calendar-shell { overflow: hidden; border: 1px solid var(--erp-border); border-radius: var(--erp-radius-md); background: var(--erp-surface); }
    .lv-leave-calendar-weekdays, .lv-leave-calendar-grid { display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); }
    .lv-leave-calendar-weekdays { border-bottom: 1px solid var(--erp-border); background: var(--erp-surface-variant); }
    .lv-leave-calendar-weekdays span { padding: 10px 8px; color: var(--erp-text-muted); font-size: .6875rem; font-weight: 500; text-align: center; text-transform: uppercase; letter-spacing: .04em; }
    .lv-leave-calendar-day { position: relative; display: flex; min-width: 0; min-height: 88px; flex-direction: column; align-items: flex-start; gap: 8px; padding: 9px; border: 0; border-right: 1px solid var(--erp-border); border-bottom: 1px solid var(--erp-border); color: var(--erp-on-surface-variant); background: var(--erp-surface); font: inherit; text-align: left; cursor: pointer; transition: background-color .15s ease, box-shadow .15s ease; }
    .lv-leave-calendar-day:nth-child(7n) { border-right: 0; }
    .lv-leave-calendar-day:hover { background: var(--erp-primary-tint); }
    .lv-leave-calendar-day.is-outside { color: var(--erp-text-disabled); background: var(--erp-surface-variant); }
    .lv-leave-calendar-day.is-selected { z-index: 1; box-shadow: inset 0 0 0 2px var(--erp-primary); background: var(--erp-primary-tint); }
    .lv-leave-calendar-day.is-today .lv-leave-calendar-number { color: var(--erp-surface); background: var(--erp-primary); }
    .lv-leave-calendar-number { display: grid; place-items: center; width: 27px; height: 27px; border-radius: 50%; color: inherit; font-size: .8125rem; font-weight: 500; }
    .lv-leave-calendar-day.is-selected:not(.is-today) .lv-leave-calendar-number { color: var(--erp-primary); background: var(--erp-primary-tint-strong); }
    .lv-leave-calendar-events { display: flex; align-items: center; flex-wrap: wrap; gap: 4px; min-height: 10px; }
    .lv-leave-calendar-event { width: 10px; height: 10px; }
    .lv-leave-calendar-count { color: var(--erp-text-muted); font-size: .6875rem; line-height: 1; }
    .lv-leave-calendar-details { display: grid; gap: 8px; margin-top: 12px; padding: 13px; border: 1px solid var(--erp-border); border-radius: var(--erp-radius-md); background: var(--erp-surface-variant); }
    .lv-leave-calendar-details-heading { display: flex; align-items: baseline; justify-content: space-between; flex-wrap: wrap; gap: 6px 12px; padding-bottom: 8px; border-bottom: 1px solid var(--lv-line); }
    .lv-leave-calendar-details-heading strong { color: var(--lv-ink); font-size: .86rem; }
    .lv-leave-calendar-details-heading span { color: var(--erp-text-muted); font-size: .8125rem; }
    .lv-leave-calendar-entry { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 11px 12px; border: 1px solid var(--erp-border); border-radius: var(--erp-radius-sm); color: var(--erp-on-surface-variant); background: var(--erp-surface); text-decoration: none; transition: border-color .15s ease, transform .15s ease; }
    .lv-leave-calendar-entry:hover { transform: translateY(-1px); border-color: var(--erp-primary-border); }
    .lv-leave-calendar-entry-main { display: grid; gap: 4px; min-width: 0; }
    .lv-leave-calendar-entry-main strong { color: var(--erp-text); font-size: .875rem; font-weight: 500; }
    .lv-leave-calendar-entry-main small { color: var(--erp-text-muted); font-size: .8125rem; }
    .lv-leave-calendar-status { flex: 0 0 auto; padding: 4px 9px; border-radius: var(--erp-radius-pill); font-size: .75rem; font-weight: 500; }
    .lv-leave-calendar-status.is-gray { color: var(--erp-text-muted); background: var(--erp-surface-variant); }
    .lv-leave-calendar-status.is-amber { color: var(--erp-warning); background: var(--erp-warning-tint); }
    .lv-leave-calendar-status.is-green { color: var(--erp-success); background: var(--erp-success-tint); }
    .lv-leave-calendar-status.is-red { color: var(--erp-danger); background: var(--erp-danger-tint); }
    .lv-leave-calendar-empty { padding: 10px 0 2px; color: var(--erp-text-muted); font-size: .875rem; }
    .lv-calendar-wrap { padding-top: 1rem; }
    .lv-heatmap-heading { display: flex; align-items: flex-end; justify-content: space-between; gap: 1rem; margin-bottom: .9rem; }
    .lv-heatmap-heading > div:first-child { display: grid; gap: 3px; }
    .lv-heatmap-heading strong { color: var(--erp-text); font-size: .9375rem; font-weight: 500; }
    .lv-heatmap-heading span { color: var(--erp-text-muted); font-size: .8125rem; }
    .lv-heatmap-legend { display: flex; align-items: center; gap: 4px; color: var(--erp-text-muted); font-size: .6875rem; white-space: nowrap; }
    .lv-heatmap-legend i { display: block; width: 13px; height: 13px; border-radius: 3px; background: var(--erp-surface-variant); }
    .lv-heatmap-legend i[data-level="1"] { background: #a7f3d0; }
    .lv-heatmap-legend i[data-level="2"] { background: #34d399; }
    .lv-heatmap-legend i[data-level="3"] { background: #059669; }
    .lv-heatmap-legend i[data-level="4"] { background: #065f46; }
    .lv-heatmap-scroll { overflow-x: auto; padding: 12px 0; border: 0; border-radius: 0; background: transparent; }
    .lv-activity-heatmap { min-width: 980px; }
    .lv-activity-heatmap .ch-domain-text { fill: var(--erp-text-muted); font-size: 10px; font-weight: 500; }
    .lv-activity-heatmap .ch-subdomain { stroke: var(--erp-surface); stroke-width: 1px; }
    .lv-heatmap-fallback { display: flex; min-width: 980px; align-items: flex-start; gap: 10px; padding: 2px 0 5px; }
    .lv-heatmap-weekdays { display: grid; grid-template-rows: 16px repeat(7, 13px); gap: 4px; width: 30px; padding-top: 17px; color: var(--erp-text-muted); font-size: .6875rem; line-height: 13px; }
    .lv-heatmap-weeks { display: flex; gap: 4px; }
    .lv-heatmap-week { display: grid; grid-template-rows: 16px repeat(7, 13px); gap: 4px; flex: 0 0 13px; }
    .lv-heatmap-month { overflow: visible; color: var(--erp-text-muted); font-size: .6875rem; line-height: 16px; white-space: nowrap; }
    .lv-heatmap-cell { display: block; width: 13px; height: 13px; padding: 0; border: 0; border-radius: 3px; background: var(--erp-surface-variant); cursor: pointer; }
    .lv-heatmap-cell[data-level="1"] { background: #a7f3d0; }
    .lv-heatmap-cell[data-level="2"] { background: #34d399; }
    .lv-heatmap-cell[data-level="3"] { background: #059669; }
    .lv-heatmap-cell[data-level="4"] { background: #065f46; }
    .lv-heatmap-cell:hover, .lv-heatmap-cell:focus-visible { outline: 2px solid #059669; outline-offset: 1px; }
    .lv-activity-heatmap .ch-subdomain[data-lv-selected="true"] { stroke: #059669; stroke-width: 2px; }
    .lv-heatmap-cell[data-lv-selected="true"] { outline: 2px solid #059669; outline-offset: 1px; }
    .lv-heatmap-details { display: grid; gap: 8px; margin-top: 12px; padding: 12px 0; border: 0; border-radius: 0; color: var(--erp-text-muted); background: transparent; font-size: .875rem; }
    .lv-heatmap-selection { display: flex; align-items: baseline; justify-content: space-between; flex-wrap: wrap; gap: 4px 12px; padding-bottom: 0; border-bottom: 0; }
    .lv-heatmap-selection strong { color: var(--erp-text); font-size: .875rem; font-weight: 500; }
    .lv-heatmap-selection span { color: var(--erp-text-muted); font-size: .8125rem; }
    .lv-heatmap-request { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 9px 0; border: 0; border-radius: 0; color: var(--lv-body); background: transparent; text-decoration: none; }
    .lv-heatmap-request:hover { background: var(--erp-surface-variant); }
    .lv-heatmap-request-main { display: grid; gap: 3px; min-width: 0; }
    .lv-heatmap-request strong { color: var(--erp-primary); font-size: .875rem; font-weight: 500; }
    .lv-heatmap-request small { color: var(--erp-text-muted); font-size: .8125rem; }
    .lv-heatmap-request .lv-heatmap-open-label { margin-top: 2px; color: var(--erp-primary); font-weight: 500; }
    .lv-heatmap-status { flex: 0 0 auto; padding: 4px 9px; border-radius: var(--erp-radius-pill); font-size: .75rem; font-weight: 500; }
    .lv-heatmap-status.is-gray { color: var(--erp-text-muted); background: var(--erp-surface-variant); }
    .lv-heatmap-status.is-amber { color: var(--erp-warning); background: var(--erp-warning-tint); }
    .lv-heatmap-status.is-green { color: var(--erp-success); background: var(--erp-success-tint); }
    .lv-heatmap-status.is-red { color: var(--erp-danger); background: var(--erp-danger-tint); }
    .lv-calendar-empty { margin-bottom: 1rem; padding: .75rem 1rem; border-radius: var(--erp-radius-md); color: var(--erp-text-muted); background: var(--erp-surface-variant); font-size: .875rem; }

    /* Stepper */
    .lv-odoo-stepper-wrap { overflow-x: auto; scrollbar-width: thin; scrollbar-color: var(--erp-border) transparent; }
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
    const labels = <?= json_encode(
        \App\Modules\Hr\Constants\LeaveViewConstants::calendarLabels(),
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;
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
    const detailLabels = <?= json_encode(
        \App\Modules\Hr\Constants\LeaveViewConstants::heatmapDetailLabels(),
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;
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
            domain: { type: 'month', gutter: 8, label: { position: 'top' } },
            subDomain: { type: 'day', radius: 3, width: 13, height: 13, gutter: 4 },
            data: { source: entries, x: 'date', y: 'count' },
            scale: { color: { type: 'threshold', domain: [1, 2, 4, 7], range: ['#ebedf0', '#a7f3d0', '#34d399', '#059669', '#065f46'] } },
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
