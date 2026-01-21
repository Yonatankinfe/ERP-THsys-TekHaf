<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<x-page-head>
    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <a href="<?= site_url(ADMIN_AREA . '/hr/grievances') ?>" class="back">&larr; <?= lang('Hr.grievancesName') ?></a>
            <div class="d-flex align-items-center gap-2 mt-1">
                <h2 class="mb-0"><?= lang('Hr.grievanceCase') ?></h2>
                <?php
                    $statusColors = [
                        'draft'       => 'bg-secondary',
                        'pending'     => 'bg-warning',
                        'resolved'    => 'bg-success',
                        'hr_pending'  => 'bg-info',
                        'appealed'    => 'bg-primary',
                        'closed'      => 'bg-dark',
                        'final_closed'=> 'bg-danger',
                    ];
                    $status = $grievance->status;
                    $badgeClass = isset($statusColors[$status]) ? $statusColors[$status] : 'bg-secondary';
                ?>
                <span class="badge <?= $badgeClass ?> bg-opacity-9 border border-opacity-25 rounded-3 d-inline-flex align-items-center justify-content-center fw-medium">
                    <?= ucfirst(str_replace('_', ' ', $status)) ?>
                </span>
            </div>
            <p class="mb-0 mt-1">
                <i class="bi bi-calendar-event me-1"></i>
                <?= lang('Hr.filedOn') ?>: <?= date('M d, Y \a\t h:i A', strtotime($grievance->created_at)) ?>
            </p>
        </div>
        <?php if(($grievance->status == 'pending') &&
                 (auth()->user()->inGroup('hr_manager') ||
                 auth()->user()->inGroup('superadmin') || 
                 auth()->user()->inGroup('admin') || 
                 auth()->user()->inGroup('ceo'))): ?>
            <div>
                <a class="btn btn-primary rounded-pill"
                    hx-get="<?= $adminLink . 'closeCase/' . esc($grievance->hash_id) ?>"
                    hx-target="#modals-container"
                    hx-trigger="click"
                    hx-swap="innerHTML"
                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                   <?= lang('Hr.closeCase') ?> 
                </a>
            </div>
        <?php endif; ?>
        <?php if(($grievance->status == 'closed') && 
                ($grievance->appeal_date == null) && 
                ($grievance->appeal_by == null) && 
                ($grievance->appeal_reason == null) &&
                ($employee->user_id == $currentUser)): 
            ?>
            <div>
                <a class="btn btn-primary rounded-pill"
                    hx-get="<?= $adminLink . 'appealCase/' . esc($grievance->hash_id) ?>"
                    hx-target="#modals-container"
                    hx-trigger="click"
                    hx-swap="innerHTML"
                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <?= lang('Hr.appealCase') ?>
                </a>
            </div>
        <?php endif; ?>

        <?php if(($grievance->status == 'appealed') &&
                 (auth()->user()->inGroup('hr_manager') ||
                 auth()->user()->inGroup('superadmin') || 
                 auth()->user()->inGroup('admin') || 
                 auth()->user()->inGroup('ceo'))): 
            ?>
            <div>
                <a class="btn btn-primary rounded-pill"
                    hx-get="<?= $adminLink . 'finalDescision/' . esc($grievance->hash_id) ?>"
                    hx-target="#modals-container"
                    hx-trigger="click"
                    hx-swap="innerHTML"
                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <?= lang('Hr.finalDecision') ?>
                </a>
            </div>
        <?php endif; ?>

        <?php if(($grievance->status == 'draft')): 
            ?>
            <div>

                <a class="btn btn-primary rounded-pill"
                    href="#"
                    hx-get="<?= $adminLink . 'sendCase/' . esc($grievance->hash_id) ?>"
                    hx-target="#modals-container"
                    hx-trigger="click"
                    hx-swap="innerHTML"
                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <?= lang('Hr.send') ?>
                </a>
            </div>
        <?php endif; ?>
    </div>
</x-page-head>
<div class="row">
    <div class="col-md-4">
        <x-admin-box>
                <div class="card-body p-1">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="avatar-circle-secondory">
                            <?= strtoupper(substr($employeeName->first_name ?? 'N', 0, 1) . substr($employeeName->last_name ?? 'A', 0, 1)) ?>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="mb-0 fw-bold"><?= esc($employeeName) ?></h5>
                            <p class="text-muted mb-0 small"><?= esc($employee->employee_code) ?></p>
                        </div>
                    </div>
                    
                    <div class="d-flex flex-column gap-2 mt-3">
                        <div class="d-flex align-items-center gap-2 text-muted small">
                            <i class="bi bi-envelope text-primary"></i>
                            <span class="text-truncate"><?= esc($user->email) ?></span>
                        </div>
                        <div class="d-flex align-items-center gap-2 text-muted small">
                            <i class="bi bi-phone text-primary"></i>
                            <span class="text-truncate">+251<?= ' '.esc($employee->cell_phone) ?></span>
                        </div>

                        <div class="d-flex flex-column">
                            <div class="d-flex align-items-center gap-2 text-muted small">
                                <i class="bi bi-briefcase text-info"></i>
                                <span class="text-truncate"><?= esc($employee->job_title ?? 'N/A') ?></span>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-center gap-2 text-muted small">
                            <i class="bi bi-building text-info"></i>
                            <span class="text-truncate"><?= esc($departmentname ?? 'N/A') ?></span>
                        </div>
                    </div>
                </div>
        </x-admin-box>

        <x-admin-box>
            <div class="d-flex align-items-center pb-5">
                <i class="bi bi-clock-history fs-3 text-info me-3"></i>
                <div>
                    <h5 class="card-title mb-0"><?= lang('Hr.caseTimeline') ?></h5>
                    <small class="text-muted"><?= lang('Hr.statusHistory') ?></small>
                </div>
            </div>
            <div class="card-body">
            <!-- Timeline -->
            <div class="ps-3">
                <!-- Case Filed - Always shown -->
                <div class="d-flex align-items-start gap-3 mb-4 pb-4 ">
                    <i class="bi bi-file-earmark-plus fs-5"></i>
                    <div class="flex-grow-1">
                        <h6 class="mb-1 fw-semibold"><?= lang('Hr.caseFiled') ?></h6>
                        <p class="text-muted small mb-0">
                            <i class="bi bi-clock me-1"></i>
                            <?= date('M d, Y h:i A', strtotime($grievance->created_at)) ?>
                        </p>
                    </div>
                </div>

                <?php 
                // Check if updated_at is after created_at to show status update only if there was an update
                $createdTimestamp = strtotime($grievance->created_at);
                $updatedTimestamp = strtotime($grievance->updated_at ?? $grievance->created_at); // Fallback if updated_at is null
                if ($updatedTimestamp > $createdTimestamp && !empty($grievance->status)): 
                ?>
                <div class="d-flex align-items-start gap-3 mb-4 pb-4 ">
                    <i class="bi bi-arrow-repeat fs-5"></i>
                    <div class="flex-grow-1">
                        <h6 class="mb-1 fw-semibold"><?= lang('Hr.statusUpdated') ?></h6>
                        <p class="mb-1">
                            <span class="badge bg-warning text-dark"><?= esc($grievance->status) ?></span>
                        </p>
                        <?php if (!empty($grievance->hr_comment) || !empty($grievance->action_taken)): ?>
                            <div class="bg-light border rounded p-2 mb-1">
                                <i class="bi bi-chat-text me-1 text-muted"></i>
                                <span class="small text-dark">
                                    <?= !empty($grievance->hr_comment) ? esc($grievance->hr_comment) : '' ?> 
                                    <?= !empty($grievance->action_taken) ? ' | Action: ' . esc($grievance->action_taken) : '' ?>
                                </span>
                            </div>
                        <?php endif; ?>
                        <p class="text-muted small mb-0">
                            <i class="bi bi-clock me-1"></i>
                            <?= date('M d, Y h:i A', $updatedTimestamp) ?>
                        </p>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($grievance->resolution_date)): ?>
                <div class="d-flex align-items-start gap-3 mb-4 pb-4 ">
                    <i class="bi bi-check-circle fs-5"></i>
                    <div class="flex-grow-1">
                        <h6 class="mb-1 fw-semibold"><?= lang('Hr.caseResolved') ?></h6>
                        <?php if (!empty($grievance->reviewed_by)): ?>
                            <p class="text-muted small mb-1">
                                <i class="bi bi-person me-1"></i>
                                <?= lang('Hr.reviewedBy') ?>: <?= esc($reviewName) ?>
                            </p>
                        <?php endif; ?>
                        <p class="text-muted small mb-0">
                            <i class="bi bi-clock me-1"></i>
                            <?= date('M d, Y h:i A', strtotime($grievance->resolution_date)) ?>
                        </p>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($grievance->appeal_date)): ?>
                <div class="d-flex align-items-start gap-3 mb-4 pb-4 border-bottom">
                    <i class="bi bi-arrow-clockwise fs-5"></i>
                    <div class="flex-grow-1">
                        <h6 class="mb-1 fw-semibold"><?= lang('Hr.appealFiled') ?></h6>
                        <?php if (!empty($grievance->appeal_by)): ?>
                            <p class="text-muted small mb-1">
                                <i class="bi bi-person me-1"></i>
                                <?= lang('Hr.filedBy') ?>: <?= esc($appealedFullNameFilled) ?>
                            </p>
                        <?php endif; ?>
                        <?php if (!empty($grievance->appeal_reason)): ?>
                            <div class="bg-light border rounded p-2 mb-1">
                                <p class="small mb-0"><?= esc($grievance->appeal_reason) ?></p>
                            </div>
                        <?php endif; ?>
                        <p class="text-muted small mb-0">
                            <i class="bi bi-clock me-1"></i>
                            <?= date('M d, Y h:i A', strtotime($grievance->appeal_date)) ?>
                        </p>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (!empty($grievance->final_decision) || !empty($grievance->final_reviewed_by)): ?>
                <div class="d-flex align-items-start gap-3 mb-4">
                    <i class="bi bi-award fs-5"></i>
                    <div class="flex-grow-1">
                        <h6 class="mb-1 fw-semibold"><?= lang('Hr.finalDecision') ?></h6>
                        <?php if (!empty($grievance->final_reviewed_by)): ?>
                            <p class="text-muted small mb-1">
                                <i class="bi bi-person me-1"></i>
                               <?= lang('Hr.finalReviewBy') ?>: <?= esc($grievance->final_reviewed_by) ?>
                            </p>
                        <?php endif; ?>
                        <?php if (!empty($grievance->final_decision)): ?>
                           
                        <?php endif; ?>
                        <p class="text-muted small mb-0">
                            <i class="bi bi-clock me-1"></i>
                            <?= date('M d, Y h:i A', strtotime($grievance->updated_at ?? $grievance->appeal_date ?? $grievance->created_at)) ?>
                        </p>
                    </div>
                </div>
                <?php endif; ?>

                <?php if (empty($grievance->resolution_date) && empty($grievance->appeal_date) && $updatedTimestamp <= $createdTimestamp): ?>
                <div class="text-center text-muted py-5">
                    <i class="bi bi-clock-history fs-1"></i>
                    <p class="mb-0 mt-2">No updates yet. Awaiting HR review.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
        </x-admin-box>
    </div>

    <div class="col-md-8">
        <?php 
        $hasAppeal = (($grievance->status === 'appealed' || $grievance->status === 'closed') && (!empty($grievance->appeal_date) || !empty($grievance->appeal_by) || !empty($grievance->appeal_reason)));
        $hasResolution = !empty($grievance->reviewed_by);
        $appealTabActive = $hasAppeal;
        $resolutionTabActive = !$hasAppeal && $hasResolution;
        $caseTabActive = !$hasAppeal && !$hasResolution;
        ?>
    <x-admin-box>
        <!-- Tab Navigation -->

        <ul class="nav nav-underline mb-4" id="grievanceTabs" role="tablist">
            <li class="nav-item" role="presentation">
            <button class="nav-link <?= $caseTabActive ? 'active' : '' ?> fw-semibold px-4 py-3" 
                    id="case-tab" 
                    data-bs-toggle="tab" 
                    data-bs-target="#case-content" 
                    type="button" 
                    role="tab">
                <i class="bi bi-info-circle me-2"></i> <?= lang('Hr.caseInformation') ?>
            </button>
            </li>
            <?php if ($hasResolution): ?>
                <li class="nav-item" role="presentation">
                <button class="nav-link <?= $resolutionTabActive ? 'active' : '' ?> fw-semibold px-4 py-3" 
                        id="resolution-tab" 
                        data-bs-toggle="tab" 
                        data-bs-target="#resolution-content" 
                        type="button" 
                        role="tab">
                    <i class="bi bi-check-circle me-2"></i> <?= lang('Hr.resolution') ?>
                </button>
                </li>
                <?php endif; ?>
                <?php if ($hasAppeal): ?>
                <li class="nav-item" role="presentation">
                    <button class="nav-link <?= $appealTabActive ? 'active' : '' ?> fw-semibold px-4 py-3" 
                            id="appeal-tab" 
                            data-bs-toggle="tab" 
                            data-bs-target="#appeal-content" 
                            type="button" 
                            role="tab">
                    <i class="bi bi-arrow-clockwise me-2"></i> <?= lang('Hr.appeal') ?>
                    </button>
                </li>
                <?php endif; ?>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content" id="grievanceTabsContent">
                
                <!-- Case Information Tab Pane -->
                <div class="tab-pane fade <?= $caseTabActive ? 'show active' : '' ?>" id="case-content" role="tabpanel">
                    <!-- Header -->
                    <div class="card-header bg-white p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-warning bg-opacity-10 rounded-3 p-3 me-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                        <i class="bi bi-info-circle fs-3 text-warning"></i>
                        </div>
                        <div>
                        <h5 class="card-title mb-1 fw-bold text-dark"><?= lang('Hr.caseInformation') ?></h5>
                        <p class="mb-0 text-muted small"><?= lang('Hr.grievanceDetails') ?></p>
                        </div>
                    </div>
                    </div>
                    <div class="card-body p-4">
                    <!-- Subject -->
                    <div class="mb-4">
                        <label class="  fw-semibold small text-muted mb-2">
                        <i class="bi bi-info-circle"></i> <?= lang('Hr.subject') ?>
                        </label>
                        <div class="p-3">
                        <span class="fs-5 fw-medium text-dark"><?= esc($grievance->subject ?? 'No Subject') ?></span>
                        </div>
                    </div>

                    <!-- Category -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                        <div class="p-3 bg-white rounded-3 h-100">
                            <label class="  fw-semibold small text-muted mb-2"><?= lang('Hr.category') ?></label>
                            <div>
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill fw-semibold px-3 py-2">
                                <i class="bi bi-tag-fill me-1"></i> <?= esc($grievance->category ?? 'General') ?>
                            </span>
                            </div>
                        </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <label class="  fw-semibold small text-muted mb-2"><?= lang('Hr.description') ?></label>
                        <div class="p-3 bg-light rounded-3" style="min-height: 120px;">
                        <p class="mb-0 text-dark"><?= $grievance->description ?? 'No description provided.' ?></p>
                        </div>
                    </div>

                    <!-- Attachments -->
                        <?php if (!empty($grievance->attachment_id)): ?>
                            <?php if ($documentName && $documentPath): ?>
                                <div class="alert alert-info d-flex justify-content-between align-items-center">
                                    <div>
                                        <i data-lucide="file-text" class="me-1 text-primary"></i>
                                        <strong><?= lang('Hr.document') ?>:</strong> <?= esc($documentName) ?>
                                        <small class="text-muted d-block"><?= lang('Hr.file') ?>: <?= esc(basename($documentPath)) ?></small>
                                    </div>
                                    <a href="<?= base_url($documentPath) ?>" target="_blank" class="btn btn-outline-primary rounded-pill btn-sm">
                                        <i data-lucide="eye" class="me-1"></i><?= lang('Hr.view') ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Resolution Tab Pane -->
                <?php if ($hasResolution): ?>
                <div class="tab-pane fade <?= $resolutionTabActive ? 'show active' : '' ?>" id="resolution-content" role="tabpanel">
                    <!-- Header -->
                    <div class="card-header bg-white p-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-success bg-opacity-10 rounded-3 p-3 me-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                        <i class="bi bi-check-circle fs-3 text-success"></i>
                        </div>
                        <div>
                        <h5 class="card-title mb-1 fw-bold text-dark"><?= lang('Hr.resolutionInformation') ?></h5>
                        <p class="mb-0 text-muted small"><?= lang('Hr.hrResponseOutcome') ?></p>
                        </div>
                    </div>
                    </div>
                    <div class="card-body p-4">
                    <!-- Reviewed By -->
                    <div class="mb-4">
                        <label class="  fw-semibold small text-muted mb-2">
                        <i class="bi bi-person-check"></i> <?= lang('Hr.reviewedBy') ?>
                        </label>
                        <div class="p-3">
                        <span class="fw-medium text-dark"><?= esc($reviewName) ?></span>
                        </div>
                    </div>

                    <!-- Final Decision -->
                    <div class="mb-4">
                        <label class="  fw-semibold small text-muted mb-2">
                        <i class="bi bi-gavel"></i> <?= lang('Hr.finalDecision') ?>
                        </label>
                        <div class="p-3">
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill fw-semibold px-3 py-2">
                            <i class="bi bi-check2-circle me-1"></i> <?= esc($grievance->final_decision) ?>
                        </span>
                        </div>
                    </div>

                    <!-- Action Taken -->
                    <div class="mb-4">
                        <label class="  fw-semibold small text-muted mb-2">
                        <i class="bi bi-activity"></i> <?= lang('Hr.actionTaken') ?>
                        </label>
                        <div class="p-3 bg-light rounded-3" style="min-height: 100px;">
                        <p class="mb-0 text-dark"><?= $grievance->action_taken ?? 'No action recorded yet.' ?></p>
                        </div>
                    </div>

                    <!-- HR Comment -->
                    <div class="mb-4">
                        <label class="  fw-semibold small text-muted mb-2">
                        <i class="bi bi-chat-left-text"></i> <?= lang('Hr.hrComment') ?>
                        </label>
                        <div class="p-3 bg-light rounded-3" style="min-height: 100px;">
                        <p class="mb-0 text-dark"><?= $grievance->hr_comment ?? 'No comments added.' ?></p>
                        </div>
                    </div>

                    <!-- Resolution Date -->
                    <div class="row g-3">
                        <div class="col-md-6">
                        <div class="p-3 bg-white rounded-3 h-100">
                            <label class="  fw-semibold small text-muted mb-2">
                            <i class="bi bi-calendar-check"></i> <?= lang('Hr.resolutionDate') ?>
                            </label>
                            <div>
                            <span class="fw-medium text-dark">
                                <i class="bi bi-calendar3 me-1"></i> <?= date('M d, Y', strtotime($grievance->resolution_date)) ?>
                            </span>
                            </div>
                        </div>
                        </div>
                    </div>
                    </div>
                </div>
            <?php endif; ?>
                <?php if ($hasAppeal): ?>
                <div class="tab-pane fade <?= $appealTabActive ? 'show active' : '' ?>" id="appeal-content" role="tabpanel">
                    <!-- Header -->
                    <div class="card-header bg-white p-4">
                        <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 rounded-3 p-3 me-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                            <i class="bi bi-arrow-clockwise fs-3 text-primary"></i>
                        </div>
                        <div>
                            <h5 class="card-title mb-1 fw-bold text-dark"><?= lang('Hr.appealInformation') ?></h5>
                            <p class="mb-0 text-muted small"><?= lang('Hr.appealDetails') ?></p>
                        </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <!-- Appeal Date -->
                        <div class="mb-4">
                        <label class="  fw-semibold small text-muted mb-2">
                            <i class="bi bi-calendar-plus"></i> <?= lang('Hr.appealDate') ?>
                        </label>
                        <div class="p-3">
                            <span class="fw-medium text-dark">
                            <i class="bi bi-calendar3 me-1"></i> <?= date('M d, Y \a\t h:i A', strtotime($grievance->appeal_date)) ?>
                            </span>
                        </div>
                        </div>

                        <!-- Appeal By -->
                        <div class="mb-4">
                        <label class="  fw-semibold small text-muted mb-2">
                            <i class="bi bi-person-plus"></i> <?= lang('Hr.appealBy') ?>
                        </label>
                        <div class="p-3">
                            <span class="fw-medium text-dark"><?= esc($appealedName ?? 'Unknown') ?></span>
                        </div>
                        </div>

                        <!-- Appeal Reason -->
                        <div class="mb-4">
                        <label class="  fw-semibold small text-muted mb-2">
                            <i class="bi bi-chat-text"></i> <?= lang('Hr.appealReason') ?>
                        </label>
                        <div class="p-3 bg-light rounded-3" style="min-height: 100px;">
                            <p class="mb-0 text-dark"><?= $grievance->appeal_reason ?? 'No reason provided.' ?></p>
                        </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
    </div>
</x-admin-box>
</div>


<script>
function editGrievance(hashId) {
    alert('Edit functionality for: ' + hashId);
}

function markResolved(hashId) {
    if (confirm('Are you sure you want to mark this grievance as resolved?')) {
        window.location.href = '<?= $adminLink ?>/grievances/resolve/' + hashId;
    }
}

function addNote(hashId) {
    alert('Add note functionality for: ' + hashId);
}

function deleteGrievance(hashId) {
    if (confirm('Are you sure you want to delete this grievance? This action cannot be undone.')) {
        window.location.href = '<?= $adminLink ?>/grievances/delete/' + hashId;
    }
}
</script>

<?php $this->endSection() ?>