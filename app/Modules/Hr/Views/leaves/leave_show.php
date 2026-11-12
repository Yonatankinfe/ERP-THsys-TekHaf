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
$employeeCode = $employee->employee_code ?? $employee->employee_number ?? null;

// Contact details present on the request?
$hasContact = !empty($leave->phone_number) || !empty($leave->city)
    || !empty($leave->kebele_wereda) || !empty($leave->house_number);

$hasReason = (isset($leave->comment) && $leave->comment !== null && $leave->comment !== '');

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
            'url' => url_to('leave-show', $pastRequest->hash_id),
        ];
    }
}

$historyHeatmapData = [];
foreach ($historyHeatmapCounts as $day => $count) {
    $historyHeatmapData[] = ['date' => $day, 'count' => $count];
}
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
            <div class="lv-request-ref">
                <span><?= lang('Hr.leaveRequest') ?></span>
                <strong>LV-<?= esc(strtoupper(substr($leave->hash_id, 0, 8))) ?></strong>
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
            <!-- Shared admin Odoo stepper sits to the left of employee identity. -->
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
                    <div class="lv-hero-meta small text-muted mt-1 d-flex flex-wrap gap-x-3">
                        <?php if (! empty($employeeCode)): ?>
                            <span class="d-inline-flex align-items-center gap-1"><i data-lucide="badge-check" style="width:14px;height:14px;"></i> <?= esc($employeeCode) ?></span>
                        <?php endif; ?>
                        <?php if (! empty($department->name)): ?>
                            <span class="d-inline-flex align-items-center gap-1"><i data-lucide="building-2" style="width:14px;height:14px;"></i> <?= esc($department->name) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- ════════════════ Main column ════════════════ -->
    <div class="col-lg-8">

        <!-- Leave details -->
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex align-items-center gap-2">
                <span class="lv-card-icon rounded-3 d-inline-flex align-items-center justify-content-center">
                    <i data-lucide="calendar-days" style="width:18px;height:18px;"></i>
                </span>
                <div>
                    <h5 class="mb-0 text-dark"><?= lang('Hr.leaveDetails') ?></h5>
                    <small class="text-muted"><?= lang('Hr.summaryOfTheLeavePeriod') ?></small>
                </div>
                <span class="badge rounded-pill bg-light text-dark border ms-auto">
                    <i data-lucide="sparkles" style="width:12px;height:12px;" class="me-1"></i><?= esc($leaveType->name ?? 'N/A') ?>
                </span>
            </div>
            <div class="card-body px-4 pb-4 pt-3">
                <div class="row g-4">
                    <div class="col-sm-6 col-lg-4">
                        <div class="lv-fact">
                            <span class="lv-fact-label"><?= lang('Hr.startDate') ?></span>
                            <span class="lv-fact-value"><?= $fmtDate($leave->start_date ?? null) ?></span>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div class="lv-fact">
                            <span class="lv-fact-label"><?= lang('Hr.endDate') ?></span>
                            <span class="lv-fact-value"><?= $fmtDate($leave->end_date ?? null) ?></span>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div class="lv-fact">
                            <span class="lv-fact-label"><?= lang('Hr.returningDay') ?></span>
                            <span class="lv-fact-value"><?= $fmtDate($leave->return_date ?? null) ?></span>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div class="lv-fact">
                            <span class="lv-fact-label"><?= lang('Hr.totalDays') ?></span>
                            <span class="lv-fact-value"><?= esc($leave->days_needed ?? '—') ?> <small class="text-muted fw-normal"><?= lang('Hr.days') ?></small></span>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div class="lv-fact">
                            <span class="lv-fact-label"><?= lang('Hr.leaveType') ?></span>
                            <span class="lv-fact-value"><?= esc($leaveType->name ?? 'N/A') ?></span>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-4">
                        <div class="lv-fact">
                            <span class="lv-fact-label"><?= lang('Hr.status') ?></span>
                            <span class="lv-fact-value"><?= esc($stLabel) ?></span>
                        </div>
                    </div>
                </div>

                <?php if ($hasContact): ?>
                    <hr class="text-opacity-10 my-4">
                    <h6 class="text-uppercase small text-muted fw-semibold mb-3" style="letter-spacing:.05em;"><?= lang('Hr.contactDetails') ?></h6>
                    <div class="row g-4">
                        <div class="col-sm-6 col-lg-3">
                            <div class="lv-fact">
                                <span class="lv-fact-label"><?= lang('Hr.phoneNumber') ?></span>
                                <span class="lv-fact-value"><?= esc($leave->phone_number ?: '—') ?></span>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <div class="lv-fact">
                                <span class="lv-fact-label"><?= lang('Hr.city') ?></span>
                                <span class="lv-fact-value"><?= esc($leave->city ?: '—') ?></span>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <div class="lv-fact">
                                <span class="lv-fact-label"><?= lang('Hr.kebeleWereda') ?></span>
                                <span class="lv-fact-value"><?= esc($leave->kebele_wereda ?: '—') ?></span>
                            </div>
                        </div>
                        <div class="col-sm-6 col-lg-3">
                            <div class="lv-fact">
                                <span class="lv-fact-label"><?= lang('Hr.houseNo') ?></span>
                                <span class="lv-fact-value"><?= esc($leave->house_number ?: '—') ?></span>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Reason -->
        <?php if ($hasReason): ?>
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0 d-flex align-items-center gap-2">
                    <span class="lv-card-icon rounded-3 d-inline-flex align-items-center justify-content-center">
                        <i data-lucide="message-square-text" style="width:18px;height:18px;"></i>
                    </span>
                    <h5 class="mb-0 text-dark"><?= lang('Hr.reason') ?></h5>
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
        <ul class="nav nav-pills lv-history-tabs" id="lv-past-request-tabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="lv-past-table-tab" data-bs-toggle="tab" data-bs-target="#lv-past-table-pane" type="button" role="tab" aria-controls="lv-past-table-pane" aria-selected="true">
                    <i data-lucide="list" class="me-1" style="width:15px;height:15px;"></i><?= lang('Hr.tableView') ?>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="lv-past-calendar-tab" data-bs-toggle="tab" data-bs-target="#lv-past-calendar-pane" type="button" role="tab" aria-controls="lv-past-calendar-pane" aria-selected="false">
                    <i data-lucide="calendar-days" class="me-1" style="width:15px;height:15px;"></i><?= lang('Hr.calendarHeatmap') ?>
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
    .lv-request-ref { display: flex; align-items: center; gap: 9px; color: var(--lv-muted); font-size: .78rem; }
    .lv-request-ref strong { color: var(--lv-ink); font-size: .82rem; font-weight: 600; letter-spacing: .025em; }
    .lv-hero-top { display: flex; align-items: flex-start; justify-content: space-between; flex-wrap: wrap; gap: 1rem; }
    .lv-hero-state { margin-left: auto; }
    .lv-hero-lower { display: grid; grid-template-columns: minmax(0, 1.1fr) minmax(0, .9fr); align-items: center; gap: 2rem; margin-top: 1.5rem; }
    .lv-hero-stepper { min-width: 0; }
    .lv-hero-stepper .lv-odoo-stepper { width: max-content; min-width: 100%; }
    .lv-hero-stepper .lv-odoo-stepper .step { flex: 1 0 120px; }
    .lv-hero-person { display: flex; align-items: center; gap: 1rem; min-width: 0; }
    .lv-hero-meta [data-lucide] { color: var(--lv-blue); }
    .lv-neutral-badge { border: 1px solid #cfe0f2; color: #1d4e89; background: var(--lv-blue-soft); }
    .lv-status-chip { border: 1px solid transparent; font-size: .78rem; font-weight: 600; }
    .lv-status-chip.is-gray { border-color: #dbe0e7; color: #5a6472; background: #eef0f3; }
    .lv-status-chip.is-amber { border-color: #f3d48d; color: #8a5b00; background: #fff2d2; }
    .lv-status-chip.is-green { border-color: #b8e6c6; color: #166534; background: #dcfce7; }
    .lv-status-chip.is-red { border-color: #f1c2c0; color: #a12b2b; background: #fcebea; }

    .lv-fact { display: flex; flex-direction: column; gap: .15rem; padding: .65rem .75rem; background: linear-gradient(180deg, #fbfcfe 0%, #fff 100%); border: 1px solid var(--lv-line); border-radius: .7rem; height: 100%; }
    .lv-fact-label { font-size: .67rem; text-transform: uppercase; letter-spacing: .045em; color: var(--lv-muted); font-weight: 500; }
    .lv-fact-value { font-weight: 600; color: var(--lv-ink); font-size: .875rem; }

    .lv-reason { padding: .75rem 1rem; border-left: 3px solid #cfe0f2; background: var(--lv-wash); border-radius: 0 .6rem .6rem 0; color: var(--lv-body); font-size: .875rem; }

    .lv-history-card { overflow: hidden; border: 1px solid var(--lv-line) !important; }
    .lv-history-tabs { gap: .25rem; border-bottom: 1px solid var(--lv-line); }
    .lv-history-tabs .nav-link { display: inline-flex; align-items: center; gap: .15rem; border-radius: .65rem .65rem 0 0; color: var(--lv-muted); font-weight: 500; }
    .lv-history-tabs .nav-link.active { color: var(--lv-blue); background: linear-gradient(180deg, transparent 0%, rgba(27, 95, 168, .08) 100%); font-weight: 600; }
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
    .lv-heatmap-scroll { overflow-x: auto; padding: 12px 14px; border: 1px solid var(--lv-line); border-radius: 12px; background: #fff; }
    .lv-activity-heatmap { min-width: 830px; }
    .lv-activity-heatmap .ch-domain-text { fill: #5f6d84; font-size: 10px; font-weight: 650; }
    .lv-activity-heatmap .ch-subdomain { stroke: #fff; stroke-width: 1px; }
    .lv-heatmap-details { display: grid; gap: 8px; margin-top: 12px; padding: 12px 14px; border: 1px solid var(--lv-line); border-radius: 10px; color: var(--lv-muted); background: #f7f9fc; font-size: .78rem; }
    .lv-heatmap-date { color: var(--lv-ink); font-size: .8rem; font-weight: 600; }
    .lv-heatmap-request { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 9px 10px; border: 1px solid var(--lv-line); border-radius: 8px; color: var(--lv-body); background: #fff; text-decoration: none; }
    .lv-heatmap-request:hover { border-color: #bfd3ea; background: var(--lv-blue-soft); }
    .lv-heatmap-request > span { display: grid; gap: 2px; min-width: 0; }
    .lv-heatmap-request strong { color: var(--lv-blue); font-size: .8rem; font-weight: 600; }
    .lv-heatmap-request small { color: var(--lv-muted); font-size: .7rem; }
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
        .lv-hero-lower { grid-template-columns: minmax(0, 1fr); gap: 1.25rem; }
    }
    @media (max-width: 575.98px) {
        .lv-history-content { padding-inline: 1rem; }
        .lv-odoo-stepper .step { min-width: 90px; padding: 8px 12px 8px 20px; font-size: .8125rem; }
        .lv-odoo-stepper .step:first-child { padding-left: 12px; }
        .lv-hero-person { align-items: flex-start; }
        .lv-heatmap-heading { align-items: flex-start; flex-direction: column; }
        .lv-heatmap-request { align-items: flex-start; flex-direction: column; }
    }
</style>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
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
    let calendar = null;

    const dateKey = (value) => {
        const date = value instanceof Date ? value : new Date(value);
        return date.getFullYear() + '-' + String(date.getMonth() + 1).padStart(2, '0') + '-' + String(date.getDate()).padStart(2, '0');
    };
    const dateFromKey = (key) => new Date(key + 'T00:00:00');
    const formatDate = (key) => new Intl.DateTimeFormat(undefined, { year: 'numeric', month: 'short', day: 'numeric' }).format(dateFromKey(key));
    const escapeHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (character) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' })[character]);

    const renderDayDetails = (day) => {
        const requests = dayDetails[day] || [];
        if (!requests.length) {
            detailsElement.textContent = <?= json_encode(lang('Hr.heatmapNoLeaveDay')) ?> + ' ' + formatDate(day);
            return;
        }

        detailsElement.innerHTML = '<div class="lv-heatmap-date">' + escapeHtml(formatDate(day)) + '</div>';
        requests.forEach((request) => {
            const start = formatDate(request.startDate);
            const end = formatDate(request.endDate);
            detailsElement.insertAdjacentHTML('beforeend',
                '<a class="lv-heatmap-request" href="' + escapeHtml(request.url) + '">' +
                    '<span><strong>' + escapeHtml(request.leaveType) + '</strong>' +
                        '<small>' + escapeHtml(start) + (request.startDate === request.endDate ? '' : ' – ' + escapeHtml(end)) + '</small></span>' +
                    '<span class="lv-heatmap-status is-' + escapeHtml(request.statusTone) + '">' + escapeHtml(request.statusLabel) + '</span>' +
                '</a>'
            );
        });
    };

    const renderCalendar = () => {
        if (calendar) {
            return;
        }

        if (!window.CalHeatmap) {
            calendarElement.innerHTML = '<div class="lv-calendar-empty"><?= esc(lang('Hr.heatmapUnavailable')) ?></div>';
            return;
        }

        const today = new Date();
        const rangeStart = new Date(today.getFullYear(), today.getMonth() - 11, 1);
        const startKey = dateKey(rangeStart);
        const todayKey = dateKey(today);
        const selectableDays = Object.keys(dayDetails).filter((day) => day >= startKey && day <= todayKey).sort();
        renderDayDetails(selectableDays.length ? selectableDays[selectableDays.length - 1] : todayKey);

        const entries = heatmapData.map((item) => ({ date: dateFromKey(item.date), count: Number(item.count) || 0 }));
        calendar = new window.CalHeatmap();
        if (typeof calendar.on === 'function') {
            calendar.on('click', (event, timestamp) => renderDayDetails(dateKey(new Date(timestamp))));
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
            text: (timestamp, value, dayjsDate) => (Number(value) || 0) + ' leave request' + (Number(value) === 1 ? '' : 's') + ' active on ' + dayjsDate.format('LL'),
        }]] : [];

        try {
            const painted = calendar.paint(options, plugins);
            if (painted && typeof painted.catch === 'function') {
                painted.catch(() => { calendarElement.innerHTML = '<div class="lv-calendar-empty"><?= esc(lang('Hr.heatmapUnavailable')) ?></div>'; });
            }
        } catch (error) {
            calendarElement.innerHTML = '<div class="lv-calendar-empty"><?= esc(lang('Hr.heatmapUnavailable')) ?></div>';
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
