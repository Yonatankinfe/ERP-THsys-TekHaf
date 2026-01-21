<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row align-items-center">
        <a href="<?= site_url(ADMIN_AREA . '/grievances') ?>" class="back">&larr; <?= lang('Grievances.grievancesName') ?></a>
        <div class="col">
            <h2 class="mb-0"><?= lang('Grievances.request') ?></h2>
            <p class="text-muted mt-1 mb-0"><?= lang('Grievances.trackManage') ?></p>
        </div>
    </div>
</x-page-head>

<!-- Modern Stats Cards -->
<div class="row g-4 mb-5">
    <!-- This Month Cases -->
    <div class="col-xl-3 col-md-6">
        <div class="card stats-card h-100 border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-2  fw-medium fs-7"><?= lang('Grievances.thisMonth') ?></p>
                        <h3 class="fw-bold mb-0 text-dark"><?= $thisMonthCases ?></h3>
                        <small class="text-success fw-medium">
                            <i class="fas fa-arrow-trend-up me-1"></i><?= lang('Grievances.activePeriod') ?>
                        </small>
                    </div>
                    <div class="icon-wrapper bg-primary bg-gradient">
                        <i data-lucide="calendar-days" class="text-white" style="width: 24px; height: 24px;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Cases -->
    <div class="col-xl-3 col-md-6">
        <div class="card stats-card h-100 border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-2  fw-medium fs-7"><?= lang('Grievances.pendingReview') ?></p>
                        <h3 class="fw-bold mb-0 text-dark"><?= $pendingCases ?? 0 ?></h3>
                        <small class="text-warning fw-medium">
                            <i class="fas fa-clock me-1"></i><?= lang('Grievances.requiresAction') ?>
                        </small>
                    </div>
                    <div class="icon-wrapper bg-warning bg-gradient">
                        <i data-lucide="hourglass" class="text-white" style="width: 24px; height: 24px;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Closed Cases -->
    <div class="col-xl-3 col-md-6">
        <div class="card stats-card h-100 border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-2 text-uppercase fw-medium fs-7"><?= lang('Grievances.closed') ?></p>
                        <h3 class="fw-bold mb-0 text-dark"><?= $closedCases ?? 0 ?></h3>
                        <small class="text-success fw-medium">
                            <i class="fas fa-check-circle me-1"></i><?= lang('Grievances.completed') ?>
                        </small>
                    </div>
                    <div class="icon-wrapper bg-success bg-gradient">
                        <i data-lucide="check-circle-2" class="text-white" style="width: 24px; height: 24px;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Appealed Cases -->
    <div class="col-xl-3 col-md-6">
        <div class="card stats-card h-100 border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-2 text-uppercase fw-medium fs-7"><?= lang('Grievances.underAppeal') ?></p>
                        <h3 class="fw-bold mb-0 text-dark"><?= $appealedCases ?? 0 ?></h3>
                        <small class="text-info fw-medium">
                            <i class="fas fa-gavel me-1"></i></i><?= lang('Grievances.reviewRequested') ?>
                        </small>
                    </div>
                    <div class="icon-wrapper bg-info bg-gradient">
                        <i data-lucide="gavel" class="text-white" style="width: 24px; height: 24px;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<x-admin-box>
    <!-- Tabs Navigation -->
    <ul class="nav nav-underline mb-4" id="casesTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active text-dark" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button" role="tab" aria-selected="true">
                <i class="fas fa-clock me-1"></i><?= lang('Grievances.pendingCases') ?>
                <span class="badge bg-warning ms-2"><?= $pendingCases ?? 0 ?></span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-dark" id="appealed-tab" data-bs-toggle="tab" data-bs-target="#appealed" type="button" role="tab" aria-selected="false">
                 <i class="fas fa-gavel me-1"></i><?= lang('Grievances.appealedCases') ?>
                <span class="badge bg-info ms-2"><?= $appealedCases ?? 0 ?></span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-dark" id="closed-tab" data-bs-toggle="tab" data-bs-target="#closed" type="button" role="tab" aria-selected="false">
                <i class="fas fa-check-circle me-1"></i><?= lang('Grievances.closed') ?>
                <span class="badge bg-success ms-2"><?= $closedCases ?></span>
            </button>
        </li>
    </ul>

    <!-- Tabs Content -->
    <div class="tab-content" id="casesTabContent">
        <!-- Pending Cases Tab -->
        <div class="tab-pane fade show active" id="pending" role="tabpanel">
            <div class="col-md-12 pt-3 pb-3">
                <div class="position-relative">
                    <div class="d-flex justify-content-end">
                        <div class="position-relative w-100 w-sm-50 w-lg-40">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="pending-search-filter" class="form-control border-start-0" placeholder="<?= lang('Grievances.searchPending') ?>">
                                <button id="pending-filter-toggle-button" class="btn btn-light border" type="button" aria-label="<?= lang('Grievances.filter') ?>">
                                    <i class="fas fa-sliders-h"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div id="pending-filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                        <div class="card shadow-lg">
                            <div class="card-body p-4">
                                <h5 class="card-title mb-3"><?= lang('Grievances.filter') ?></h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="pending-subject-filter" class="form-label"><?= lang('Grievances.subject') ?></label>
                                        <input type="text" id="pending-subject-filter" class="form-control" placeholder="<?= lang('Grievances.filterBySubject') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="all-category-filter" class="form-label"><?= lang('Grievances.category') ?></label>
                                        <select id="pending-category-filter" class="form-select">
                                            <option value=""><?= lang('Grievances.allCategories') ?></option>
                                            <option value="Workplace harassment">
                                                <?= lang('Grievances.workplaceHarassment') ?>
                                            </option>

                                            <option value="discrimination">
                                                <?= lang('Grievances.discrimination') ?>
                                            </option>

                                            <option value="Unfair treatment">
                                                <?= lang('Grievances.unfairTreatment') ?>
                                            </option>

                                            <option value="Pay and benefits">
                                                <?= lang('Grievances.payAndBenefits') ?>
                                            </option>

                                            <option value="Health and Safety">
                                                <?= lang('Grievances.healthAndSafety') ?>
                                            </option>

                                            <option value="Promotion">
                                                <?= lang('Grievances.Promotion') ?>
                                            </option>

                                            <option value="Career development">
                                                <?= lang('Grievances.Career development') ?>
                                            </option>

                                            <option value="Leave and Attendance">
                                                <?= lang('Grievances.leaveAndAttendance') ?>
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-4">
                                    <button id="pending-clear-filters-button" class="btn btn-light rounded-pill"><?= lang('Grievances.clear') ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle" id="pending-table">
                    <thead>
                        <tr>
                            <th class="px-4 py-3"><?= lang('Grievances.subject') ?></th>
                            <th class="px-4 py-3"><?= lang('Grievances.dateFiled') ?></th>
                            <th class="px-4 py-3"><?= lang('Grievances.category') ?></th>
                            <th class="px-4 py-3"><?= lang('Grievances.status') ?></th>
                            <th class="px-4 py-3 text-end"><?= lang('Grievances.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($pendingCasesList as $case): ?>
                            <tr>
                                <td class="px-4 py-2">
                                    <div class="fw-medium"><?= esc($case->subject) ?></div>
                                    <small class="text-muted"><?= substr(strip_tags($case->description ?? ''), 0, 80) ?>...</small>
                                </td>
                              
                                <td class="px-4 py-2"><?= date('M j, Y', strtotime($case->created_at)) ?></td>
                                <td class="px-4 py-2">
                                    <span class="badge bg-info-subtle text-info-emphasis rounded-pill"><?= esc($case->category ?? lang('Grievances.notAvailable')) ?></span>
                                </td>
                                <td class="px-4 py-2">
                                    <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-3">
                                        <?= lang('Grievances.pending') ?>
                                    </span>
                                </td>
                                <td class="text-end px-4 py-2">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="actionsDropdown<?= $case->id ?>" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu" aria-labelledby="actionsDropdown<?= $case->id ?>">
                                            <li>
                                                <a class="dropdown-item"href="<?= $adminLink . 'show/' . esc($case->hash_id) ?>">
                                                    <i class="fas fa-eye me-2 text-info"></i>
                                                    <?= lang('Grievances.view') ?>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Appealed Cases Tab -->
        <div class="tab-pane fade" id="appealed" role="tabpanel">
            <div class="col-md-12 pt-3 pb-3">
                <div class="position-relative">
                    <div class="d-flex justify-content-end">
                        <div class="position-relative w-100 w-sm-50 w-lg-40">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="appealed-search-filter" class="form-control border-start-0" placeholder="<?= lang('Grievances.searchAppealed') ?>">
                                <button id="appealed-filter-toggle-button" class="btn btn-light border" type="button" aria-label="<?= lang('Grievances.filter') ?>">
                                    <i class="fas fa-sliders-h"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div id="appealed-filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                        <div class="card shadow-lg">
                            <div class="card-body p-4">
                                <h5 class="card-title mb-3"><?= lang('Grievances.filter') ?></h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="appealed-subject-filter" class="form-label"><?= lang('Grievances.subject') ?></label>
                                        <input type="text" id="appealed-subject-filter" class="form-control" placeholder="<?= lang('Grievances.filterBySubject') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="appealed-category-filter" class="form-label"><?= lang('Grievances.category') ?></label>
                                        <select id="appealed-category-filter" class="form-select">
                                            <option value=""><?= lang('Grievances.allCategories') ?></option>
                                            <option value="Workplace harassment">
                                                <?= lang('Grievances.workplaceHarassment') ?>
                                            </option>

                                            <option value="discrimination">
                                                <?= lang('Grievances.discrimination') ?>
                                            </option>

                                            <option value="Unfair treatment">
                                                <?= lang('Grievances.unfairTreatment') ?>
                                            </option>

                                            <option value="Pay and benefits">
                                                <?= lang('Grievances.payAndBenefits') ?>
                                            </option>

                                            <option value="Health and Safety">
                                                <?= lang('Grievances.healthAndSafety') ?>
                                            </option>

                                            <option value="Promotion">
                                                <?= lang('Grievances.Promotion') ?>
                                            </option>

                                            <option value="Career development">
                                                <?= lang('Grievances.Career development') ?>
                                            </option>

                                            <option value="Leave and Attendance">
                                                <?= lang('Grievances.leaveAndAttendance') ?>
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-4">
                                    <button id="appealed-clear-filters-button" class="btn btn-light rounded-pill"><?= lang('Grievances.clear') ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle" id="appealed-table">
                    <thead>
                        <tr>
                            <th class="px-4 py-3"><?= lang('Grievances.subject') ?></th>
                            <th class="px-4 py-3"><?= lang('Grievances.appealDate') ?></th>
                            <th class="px-4 py-3"><?= lang('Grievances.category') ?></th>
                            <th class="px-4 py-3 text-end"><?= lang('Grievances.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($appealedCasesList as $case): ?>
                            <tr>
                                <td class="px-4 py-2">
                                    <div class="fw-medium"><?= esc($case->subject) ?></div>
                                    <small class="text-muted"><?= lang('Grievances.appeal') ?>: <?= substr(esc($case->appeal_reason ?? ''), 0, 60) ?>...</small>
                                </td>
                               
                                <td class="px-4 py-2"><?= date('M j, Y', strtotime($case->appeal_date ?? $case->updated_at)) ?></td>
                                 <td class="px-4 py-2">
                                    <span class="badge bg-info-subtle text-info-emphasis rounded-pill"><?= esc($case->category ?? lang('Grievances.notAvailable')) ?></span>
                                </td>
                                
                                <td class="text-end px-4 py-2">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="actionsDropdown<?= $case->id ?>" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu" aria-labelledby="actionsDropdown<?= $case->id ?>">
                                            <li>
                                                <a class="dropdown-item"href="<?= $adminLink . 'show/' . esc($case->hash_id) ?>">
                                                    <i class="fas fa-eye me-2 text-info"></i>
                                                    <?= lang('Grievances.view') ?>
                                                </a>
                                            </li>   
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

         <!-- Closed Tab -->
        <div class="tab-pane fade" id="closed" role="tabpanel">
            <div class="col-md-12 pt-3 pb-3">
                <div class="position-relative">
                    <div class="d-flex justify-content-end">
                        <div class="position-relative w-100 w-sm-50 w-lg-40">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="closed-search-filter" class="form-control border-start-0" placeholder="<?= lang('Grievances.searchClosed') ?>">
                                <button id="closed-filter-toggle-button" class="btn btn-light border" type="button" aria-label="<?= lang('Grievances.filter') ?>">
                                    <i class="fas fa-sliders-h"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div id="closed-filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                        <div class="card shadow-lg">
                            <div class="card-body p-4">
                                <h5 class="card-title mb-3"><?= lang('Grievances.filter') ?></h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="closed-subject-filter" class="form-label"><?= lang('Grievances.subject') ?></label>
                                        <input type="text" id="closed-subject-filter" class="form-control" placeholder="<?= lang('Grievances.filterBySubject') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="closed-category-filter" class="form-label"><?= lang('Grievances.category') ?></label>
                                        <select id="closed-category-filter" class="form-select">
                                            <option value=""><?= lang('Grievances.allCategories') ?></option>
                                            <option value="Workplace harassment">
                                                <?= lang('Grievances.workplaceHarassment') ?>
                                            </option>
                                            <option value="discrimination">
                                                <?= lang('Grievances.discrimination') ?>
                                            </option>
                                            <option value="Unfair treatment">
                                                <?= lang('Grievances.unfairTreatment') ?>
                                            </option>
                                            <option value="Pay and benefits">
                                                <?= lang('Grievances.payAndBenefits') ?>
                                            </option>
                                            <option value="Health and Safety">
                                                <?= lang('Grievances.healthAndSafety') ?>
                                            </option>
                                            <option value="Promotion">
                                                <?= lang('Grievances.Promotion') ?>
                                            </option>
                                            <option value="Career development">
                                                <?= lang('Grievances.Career development') ?>
                                            </option>
                                            <option value="Leave and Attendance">
                                                <?= lang('Grievances.leaveAndAttendance') ?>
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-4">
                                    <button id="closed-clear-filters-button" class="btn btn-light rounded-pill"><?= lang('Grievances.clear') ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle" id="closed-grievances-table">
                    <thead>
                        <tr>
                            <th class="px-4 py-3"><?= lang('Grievances.subject') ?></th>
                            <th class="px-4 py-3"><?= lang('Grievances.category') ?></th>
                            <th class="px-4 py-3 text-end"><?= lang('Grievances.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($closedGrievances as $grievance) : ?>
                            <?php
                            $statusClass = match($grievance->status) {
                                'pending' => 'bg-warning-subtle text-warning-emphasis',
                                'closed' => 'bg-success-subtle text-success-emphasis',
                                'appealed' => 'bg-info-subtle text-info-emphasis',
                                default => 'bg-secondary-subtle text-secondary-emphasis'
                            };
                            $statusText = match($grievance->status) {
                                'pending' => lang('Grievances.pending'),
                                'closed' => lang('Grievances.closed'),
                                'appealed' => lang('Grievances.appealed'),
                                'draft' => lang('Grievances.draft'),
                                default => ucfirst(str_replace('_', ' ', $grievance->status ?? ''))
                            };
                            $categoryText = match($grievance->category) {
                                'Workplace harassment' => lang('Grievances.workplaceHarassment'),
                                'discrimination' => lang('Grievances.discrimination'),
                                'Unfair treatment' => lang('Grievances.unfairTreatment'),
                                'Pay and benefits' => lang('Grievances.payAndBenefits'),
                                'Health and Safety' => lang('Grievances.healthAndSafety'),
                                'Promotion' => lang('Grievances.Promotion'),
                                'Career development' => lang('Grievances.Career development'),
                                'Leave and Attendance' => lang('Grievances.leaveAndAttendance'),
                                default => $grievance->category ?? lang('Grievances.notAvailable')
                            };
                            ?>
                            <tr>
                                <td class="px-4 py-2"><?= esc($grievance->subject) ?></td>
                                <td class="px-4 py-2">
                                    <span class="badge bg-info-subtle text-info-emphasis rounded-pill"><?= esc($categoryText) ?></span>
                                </td>
                                <td class="text-end px-4 py-2">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="actionsDropdown<?= $grievance->id ?>" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu" aria-labelledby="actionsDropdown<?= $grievance->id ?>">
                                            <li>
                                                <a class="dropdown-item" href="<?= $adminLink . 'show/' . esc($grievance->hash_id) ?>">
                                                    <i class="fas fa-eye me-2 text-info"></i>
                                                    <?= lang('Grievances.view') ?>
                                                </a>
                                            </li>
                                            <?php if ($grievance->status == 'draft'): ?>
                                                <li>
                                                    <a class="dropdown-item" href="<?= $adminLink . 'edit/' . esc($grievance->hash_id) ?>">
                                                        <i class="fas fa-pencil-alt me-2"></i> <?= lang('Grievances.edit') ?>
                                                    </a>
                                                </li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-admin-box>

<?php $this->section('styles') ?>
<style>
    :root {
        --card-hover-transform: translateY(-4px);
        --card-hover-shadow: 0 12px 24px rgba(0,0,0,0.1);
    }

    .stats-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 16px;
        overflow: hidden;
    }

    .stats-card:hover {
        transform: var(--card-hover-transform);
        box-shadow: var(--card-hover-shadow);
    }

    .stats-card .icon-wrapper {
        width: 56px;
        height: 56px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .stats-card h3 {
        font-size: 2rem;
        font-weight: 700;
        letter-spacing: -0.5px;
    }

    .nav-pills .nav-link {
        border-radius: 12px;
        padding: 12px 20px;
        font-weight: 500;
        transition: all 0.2s;
    }

    .nav-pills .nav-link.active {
        background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
    }

    .nav-pills .nav-link:not(.active) {
        color: #6c757d;
    }

    .nav-pills .nav-link:not(.active):hover {
        background: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
    }

    
</style>
<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
    // Activate Lucide Icons
    lucide.createIcons();

    $(document).ready(function() {
        // DataTable for Pending Tab
        const pendingTable = $('#pending-table').DataTable({
            "searching": true,
            "dom": 'lrtip',
            "responsive": true,
            "autoWidth": false,
            "pageLength": 10,
          
        });

        // DataTable for Appealed Tab
        const appealedTable = $('#appealed-table').DataTable({
            "searching": true,
            "dom": 'lrtip',
            "responsive": true,
            "autoWidth": false,
            "columnDefs": [
             
            ]
        });

        const closedTable = $('#closed-grievances-table').DataTable({
            "searching": true,
            "dom": 'lrtip',
            "responsive": true,
            "autoWidth": false,
            "columnDefs": [
          
            ]
        });

        // Pending Tab Events
        $('#pending-search-filter').on('keyup', function() {
            pendingTable.search(this.value).draw();
        });
        $('#pending-subject-filter').on('keyup', function() {
            pendingTable.column(0).search(this.value).draw();
        });
        $('#pending-category-filter').on('change', function() {
            const categoryValue = this.value ? `^${this.value}$` : '';
            pendingTable.column(2).search(categoryValue, true, false).draw();
        });
         // Closed Tab Events
        $('#closed-search-filter').on('keyup', function() {
            closedTable.search(this.value).draw();
        });
        $('#closed-subject-filter').on('keyup', function() {
            closedTable.column(0).search(this.value).draw();
        });
        $('#closed-category-filter').on('change', function() {
            const categoryValue = this.value ? `^${this.value}$` : '';
            closedTable.column(1).search(categoryValue, true, false).draw();
        });
        const closedFilterToggle = $('#closed-filter-toggle-button');
        const closedFilterPanel = $('#closed-filter-panel');
        const closedClearButton = $('#closed-clear-filters-button');
        const toggleClosedFilterPanel = (panel) => panel.toggleClass('d-none');
        closedFilterToggle.on('click', function(event) {
            event.stopPropagation();
            toggleClosedFilterPanel(closedFilterPanel);
        });
        closedClearButton.on('click', function() {
            $('#closed-search-filter').val('');
            $('#closed-subject-filter').val('');
            $('#closed-category-filter').val('');
            closedTable.search('').columns().search('').draw();
            toggleClosedFilterPanel(closedFilterPanel);
        });


        const pendingFilterToggle = $('#pending-filter-toggle-button');
        const pendingFilterPanel = $('#pending-filter-panel');
        const pendingClearButton = $('#pending-clear-filters-button');
        const togglePendingFilterPanel = (panel) => panel.toggleClass('d-none');
        pendingFilterToggle.on('click', function(event) {
            event.stopPropagation();
            togglePendingFilterPanel(pendingFilterPanel);
        });
        pendingClearButton.on('click', function() {
            $('#pending-search-filter').val('');
            $('#pending-subject-filter').val('');
            $('#pending-category-filter').val('');
            pendingTable.search('').columns().search('').draw();
            togglePendingFilterPanel(pendingFilterPanel);
        });

        // Appealed Tab Events
        $('#appealed-search-filter').on('keyup', function() {
            appealedTable.search(this.value).draw();
        });
        $('#appealed-subject-filter').on('keyup', function() {
            appealedTable.column(0).search(this.value).draw();
        });
        $('#appealed-category-filter').on('change', function() {
            const categoryValue = this.value ? `^${this.value}$` : '';
            appealedTable.column(2).search(categoryValue, true, false).draw();
        });
        const appealedFilterToggle = $('#appealed-filter-toggle-button');
        const appealedFilterPanel = $('#appealed-filter-panel');
        const appealedClearButton = $('#appealed-clear-filters-button');
        const toggleAppealedFilterPanel = (panel) => panel.toggleClass('d-none');
        appealedFilterToggle.on('click', function(event) {
            event.stopPropagation();
            toggleAppealedFilterPanel(appealedFilterPanel);
        });
        appealedClearButton.on('click', function() {
            $('#appealed-search-filter').val('');
            $('#appealed-subject-filter').val('');
            $('#appealed-category-filter').val('');
            appealedTable.search('').columns().search('').draw();
            toggleAppealedFilterPanel(appealedFilterPanel);
        });

        // Close filter panels on outside click (global)
        $(window).on('click', function(event) {
            const panels = [pendingFilterPanel, appealedFilterPanel];
            const toggles = [pendingFilterToggle, appealedFilterToggle];
            panels.forEach((panel, index) => {
                const isClickInsidePanel = panel.is(event.target) || panel.has(event.target).length > 0;
                const isClickOnToggle = toggles[index].is(event.target) || toggles[index].has(event.target).length > 0;
                if (!panel.hasClass('d-none') && !isClickInsidePanel && !isClickOnToggle) {
                    panel.toggleClass('d-none');
                }
            });
        });
    });
</script>
<?php $this->endSection() ?>

<?php $this->endSection() ?>