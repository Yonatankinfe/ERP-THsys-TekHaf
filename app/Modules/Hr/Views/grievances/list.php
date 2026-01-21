<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<x-page-head>
    <div class="row align-items-center">
        <div class="col">
            <h2 class="mb-0"><?= lang('Hr.grievanceTitle') ?></h2>
        </div>
        <?php if (auth()->user()->can('grievances.create')): ?>
            <div class="col-auto">
                <a href="<?= url_to('grievance-new') ?>" class="d-inline-flex align-items-center btn btn-primary px-4 py-2 rounded-pill"><?= lang('Hr.new') ?></a>
                <?php if (auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') || auth()->user()->inGroup('ceo') || auth()->user()->inGroup('hr_manager')): ?>
                    <a href="<?= $adminLink . 'request' ?>" class="d-inline-flex align-items-center btn btn-primary px-4 py-2 rounded-pill"><?= lang('Hr.requestes') ?></a>
                <?php endif; ?>
            </div>
        <?php endif ?>
    </div>    
</x-page-head>

<!-- Modern Stats Cards -->
<div class="row g-4 mb-5">
    <!-- Total Cases -->
    <div class="col-xl-3 col-md-6">
        <div class="card stats-card h-100 border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-2 fw-medium fs-7"><?= lang('Hr.totalCases') ?></p>
                        <h3 class="fw-bold mb-0 text-dark"><?= $totalCases ?></h3>
                        <small class="text-primary fw-medium">
                            <i class="fas fa-chart-line me-1"></i><?= lang('Hr.allActive') ?>
                        </small>
                    </div>
                    <div class="icon-wrapper bg-primary bg-gradient">
                        <i data-lucide="file-text" class="text-white" style="width: 24px; height: 24px;"></i>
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
                        <p class="text-muted mb-2  fw-medium fs-7"><?= lang('Hr.pendingCases') ?></p>
                        <h3 class="fw-bold mb-0 text-dark"><?= $pendingCases ?></h3>
                        <small class="text-warning fw-medium">
                            <i class="fas fa-clock me-1"></i><?= lang('Hr.requiresAction') ?>
                        </small>
                    </div>
                    <div class="icon-wrapper bg-warning bg-gradient">
                        <i data-lucide="clock" class="text-white" style="width: 24px; height: 24px;"></i>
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
                        <p class="text-muted mb-2  fw-medium fs-7"><?= lang('Hr.closedCases') ?></p>
                        <h3 class="fw-bold mb-0 text-dark"><?= $closedCases ?></h3>
                        <small class="text-success fw-medium">
                            <i class="fas fa-check-circle me-1"></i><?= lang('Hr.completed') ?>
                        </small>
                    </div>
                    <div class="icon-wrapper bg-success bg-gradient">
                        <i data-lucide="check-circle" class="text-white" style="width: 24px; height: 24px;"></i>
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
                        <p class="text-muted mb-2  fw-medium fs-7"><?= lang('Hr.appealedCases') ?></p>
                        <h3 class="fw-bold mb-0 text-dark"><?= $appealedCases ?? 0 ?></h3>
                        <small class="text-info fw-medium">
                            <i class="fas fa-gavel me-1"></i><?= lang('Hr.appealed') ?>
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
    <ul class="nav nav-underline mb-4" id="grievancesTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active text-dark" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab" aria-selected="true">
                <i class="fas fa-list me-1"></i><?= lang('Hr.all') ?>
                <span class="badge bg-secondary ms-2"><?= $totalCases ?></span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-dark" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button" role="tab" aria-selected="false">
                <i class="fas fa-clock me-1"></i><?= lang('Hr.pending') ?>
                <span class="badge bg-warning ms-2"><?= $pendingCases ?></span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-dark" id="closed-tab" data-bs-toggle="tab" data-bs-target="#closed" type="button" role="tab" aria-selected="false">
                <i class="fas fa-check-circle me-1"></i><?= lang('Hr.closed') ?>
                <span class="badge bg-success ms-2"><?= $closedCases ?></span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-dark" id="appealed-tab" data-bs-toggle="tab" data-bs-target="#appealed" type="button" role="tab" aria-selected="false">
                <i class="fas fa-gavel me-1"></i><?= lang('Hr.appealed') ?>
                <span class="badge bg-info ms-2"><?= $appealedCases ?? 0 ?></span>
            </button>
        </li>
    </ul>

    <div class="tab-content" id="grievancesTabContent">
        <!-- All Tab -->
        <div class="tab-pane fade show active" id="all" role="tabpanel">
            <div class="col-md-12 pt-3 pb-3">
                <div class="position-relative">
                    <div class="d-flex justify-content-end">
                        <div class="position-relative w-100 w-sm-50 w-lg-40">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="all-search-filter" class="form-control border-start-0" placeholder="Search all grievances...">
                                <button id="all-filter-toggle-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                                    <i class="fas fa-sliders-h"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div id="all-filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                        <div class="card shadow-lg">
                            <div class="card-body p-4">
                                <h5 class="card-title mb-3"><?= lang('Hr.filter') ?></h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="all-subject-filter" class="form-label"><?= lang('Hr.subject') ?></label>
                                        <input type="text" id="all-subject-filter" class="form-control" placeholder="Filter by subject...">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="all-category-filter" class="form-label"><?= lang('Hr.category') ?></label>
                                        <select id="all-category-filter" class="form-select">
                                            <option value=""><?= lang('Hr.allCategories') ?></option>
                                            <option value="Workplace harassment">
                                                <?= lang('Hr.workplaceHarassment') ?>
                                            </option>
                                            <option value="discrimination">
                                                <?= lang('Hr.discrimination') ?>
                                            </option>
                                            <option value="Unfair treatment">
                                                <?= lang('Hr.unfairTreatment') ?>
                                            </option>
                                            <option value="Pay and benefits">
                                                <?= lang('Hr.payAndBenefits') ?>
                                            </option>
                                            <option value="Health and Safety">
                                                <?= lang('Hr.healthAndSafety') ?>
                                            </option>
                                            <option value="Promotion">
                                                <?= lang('Hr.Promotion') ?>
                                            </option>
                                            <option value="Career development">
                                                <?= lang('Hr.Career development') ?>
                                            </option>
                                            <option value="Leave and Attendance">
                                                <?= lang('Hr.leaveAndAttendance') ?>
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-4">
                                    <button id="all-clear-filters-button" class="btn btn-light rounded-pill"><?= lang('Hr.clear') ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle" id="all-grievances-table">
                    <thead>
                        <tr>
                            <th class="px-4 py-3"><?= lang('Hr.subject') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.category') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.status') ?></th>
                            <th class="px-4 py-3 text-end"><?= lang('Hr.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($allGrievances as $grievance) : ?>
                            <?php
                            $statusClass = match($grievance->status) {
                                'pending' => 'bg-warning-subtle text-warning-emphasis',
                                'closed' => 'bg-success-subtle text-success-emphasis',
                                'appealed' => 'bg-info-subtle text-info-emphasis',
                                default => 'bg-secondary-subtle text-secondary-emphasis'
                            };
                            $statusText = ucfirst(str_replace('_', ' ', $grievance->status ?? ''));
                            $categoryText = ucfirst($grievance->category ?? 'N/A');
                            ?>
                            <tr>
                                <td class="px-4 py-2">
                                    <a href="<?= $adminLink . 'show/' . esc($grievance->hash_id) ?>">
                                        <?= esc($grievance->subject) ?>
                                    </a>
                                </td>
                                <td class="px-4 py-2">
                                    <span class="badge bg-info-subtle text-info-emphasis rounded-pill"><?= esc($categoryText) ?></span>
                                </td>
                                <td class="px-4 py-2">
                                    <span class="badge <?= $statusClass ?> rounded-pill"><?= esc($statusText) ?></span>
                                </td>
                                <td class="text-end px-4 py-2">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="actionsDropdown<?= $grievance->id ?>" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu" aria-labelledby="actionsDropdown<?= $grievance->id ?>">
                                            <li>
                                                <a class="dropdown-item"href="<?= $adminLink . 'show/' . esc($grievance->hash_id) ?>">
                                                    <i class="fas fa-eye me-2 text-info"></i>
                                                    <?= lang('Hr.view') ?>
                                                </a>
                                            </li>
                                           <?php if ($grievance->status == 'draft'): ?>
                                                <li>
                                                    <a class="dropdown-item" href="<?= $adminLink . 'edit/' . esc($grievance->hash_id) ?>">
                                                        <i class="fas fa-edit me-2 text-primary"></i>
                                                        <?= lang('Hr.edit') ?>
                                                    </a>
                                                </li>
                                            <?php endif; ?>
                                            <?php if ($grievance->status == 'draft'): ?>
                                                <li>
                                                    <a class="dropdown-item"
                                                    href="#"
                                                    hx-get="<?= $adminLink . 'sendCase/' . esc($grievance->hash_id) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                        <i class="fas fa-paper-plane me-2 text-success"></i>
                                                        <?= lang('Hr.send') ?>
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

        <!-- Pending Tab -->
        <div class="tab-pane fade" id="pending" role="tabpanel">
            <div class="col-md-12 pt-3 pb-3">
                <div class="position-relative">
                    <div class="d-flex justify-content-end">
                        <div class="position-relative w-100 w-sm-50 w-lg-40">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="pending-search-filter" class="form-control border-start-0" placeholder="Search pending grievances...">
                                <button id="pending-filter-toggle-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                                    <i class="fas fa-sliders-h"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div id="pending-filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                        <div class="card shadow-lg">
                            <div class="card-body p-4">
                                <h5 class="card-title mb-3"><?= lang('Hr.filter') ?></h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="pending-subject-filter" class="form-label"><?= lang('Hr.subject') ?></label>
                                        <input type="text" id="pending-subject-filter" class="form-control" placeholder="Filter by subject...">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="pending-category-filter" class="form-label"><?= lang('Hr.category') ?></label>
                                        <select id="pending-category-filter" class="form-select">
                                            <option value=""><?= lang('Hr.allCategories') ?></option>
                                            <option value="Workplace harassment">
                                                <?= lang('Hr.workplaceHarassment') ?>
                                            </option>
                                            <option value="discrimination">
                                                <?= lang('Hr.discrimination') ?>
                                            </option>
                                            <option value="Unfair treatment">
                                                <?= lang('Hr.unfairTreatment') ?>
                                            </option>
                                            <option value="Pay and benefits">
                                                <?= lang('Hr.payAndBenefits') ?>
                                            </option>
                                            <option value="Health and Safety">
                                                <?= lang('Hr.healthAndSafety') ?>
                                            </option>
                                            <option value="Promotion">
                                                <?= lang('Hr.Promotion') ?>
                                            </option>
                                            <option value="Career development">
                                                <?= lang('Hr.Career development') ?>
                                            </option>
                                            <option value="Leave and Attendance">
                                                <?= lang('Hr.leaveAndAttendance') ?>
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-4">
                                    <button id="pending-clear-filters-button" class="btn btn-light rounded-pill"><?= lang('Hr.clear') ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle" id="pending-grievances-table">
                    <thead>
                        <tr>
                            <th class="px-4 py-3"><?= lang('Hr.subject') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.category') ?></th>
                            <th class="px-4 py-3 text-end"><?= lang('Hr.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pendingGrievances as $grievance) : ?>
                            <?php
                            $statusClass = match($grievance->status) {
                                'pending' => 'bg-warning-subtle text-warning-emphasis',
                                'closed' => 'bg-success-subtle text-success-emphasis',
                                'appealed' => 'bg-info-subtle text-info-emphasis',
                                default => 'bg-secondary-subtle text-secondary-emphasis'
                            };
                            $statusText = ucfirst(str_replace('_', ' ', $grievance->status ?? ''));
                            $categoryText = ucfirst($grievance->category ?? 'N/A');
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
                                                    <?= lang('Hr.view') ?>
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
                                <input type="search" id="closed-search-filter" class="form-control border-start-0" placeholder="Search closed grievances...">
                                <button id="closed-filter-toggle-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                                    <i class="fas fa-sliders-h"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div id="closed-filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                        <div class="card shadow-lg">
                            <div class="card-body p-4">
                                <h5 class="card-title mb-3"><?= lang('Hr.filter') ?></h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="closed-subject-filter" class="form-label"><?= lang('Hr.subject') ?></label>
                                        <input type="text" id="closed-subject-filter" class="form-control" placeholder="Filter by subject...">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="closed-category-filter" class="form-label"><?= lang('Hr.category') ?></label>
                                        <select id="closed-category-filter" class="form-select">
                                            <option value=""><?= lang('Hr.allCategories') ?></option>
                                            <option value="Workplace harassment">
                                                <?= lang('Hr.workplaceHarassment') ?>
                                            </option>
                                            <option value="discrimination">
                                                <?= lang('Hr.discrimination') ?>
                                            </option>
                                            <option value="Unfair treatment">
                                                <?= lang('Hr.unfairTreatment') ?>
                                            </option>
                                            <option value="Pay and benefits">
                                                <?= lang('Hr.payAndBenefits') ?>
                                            </option>
                                            <option value="Health and Safety">
                                                <?= lang('Hr.healthAndSafety') ?>
                                            </option>
                                            <option value="Promotion">
                                                <?= lang('Hr.Promotion') ?>
                                            </option>
                                            <option value="Career development">
                                                <?= lang('Hr.Career development') ?>
                                            </option>
                                            <option value="Leave and Attendance">
                                                <?= lang('Hr.leaveAndAttendance') ?>
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-4">
                                    <button id="closed-clear-filters-button" class="btn btn-light rounded-pill"><?= lang('Hr.clear') ?></button>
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
                            <th class="px-4 py-3"><?= lang('Hr.subject') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.category') ?></th>
                            <th class="px-4 py-3 text-end"><?= lang('Hr.actions') ?></th>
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
                            $statusText = ucfirst(str_replace('_', ' ', $grievance->status ?? ''));
                            $categoryText = ucfirst($grievance->category ?? 'N/A');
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
                                                    <?= lang('Hr.view') ?>
                                                </a>
                                            </li>
                                            <?php if ($grievance->status == 'draft'): ?>
                                                <li>
                                                    <a class="dropdown-item" href="<?= $adminLink . 'edit/' . esc($grievance->hash_id) ?>">
                                                        <i class="fas fa-pencil-alt me-2"></i> <?= lang('Hr.edit') ?>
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

        <!-- Appealed Tab -->
        <div class="tab-pane fade" id="appealed" role="tabpanel">
            <div class="col-md-12 pt-3 pb-3">
                <div class="position-relative">
                    <div class="d-flex justify-content-end">
                        <div class="position-relative w-100 w-sm-50 w-lg-40">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="appealed-search-filter" class="form-control border-start-0" placeholder="Search appealed grievances...">
                                <button id="appealed-filter-toggle-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                                    <i class="fas fa-sliders-h"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div id="appealed-filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                        <div class="card shadow-lg">
                            <div class="card-body p-4">
                                <h5 class="card-title mb-3"><?= lang('Hr.filter') ?></h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="appealed-subject-filter" class="form-label"><?= lang('Hr.subject') ?></label>
                                        <input type="text" id="appealed-subject-filter" class="form-control" placeholder="Filter by subject...">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="appealed-category-filter" class="form-label"><?= lang('Hr.category') ?></label>
                                        <select id="appealed-category-filter" class="form-select">
                                            <option value=""><?= lang('Hr.allCategories') ?></option>
                                            <?php foreach ($grievancesModel->grievanceCategories ?? [] as $cat): ?>
                                                <option value="<?= esc($cat) ?>"><?= lang('Hr.' . $cat) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-4">
                                    <button id="appealed-clear-filters-button" class="btn btn-light rounded-pill"><?= lang('Hr.clear') ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle" id="appealed-grievances-table">
                    <thead>
                        <tr>
                            <th class="px-4 py-3"><?= lang('Hr.subject') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.category') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.status') ?></th>
                            <th class="px-4 py-3 text-end"><?= lang('Hr.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($appealedGrievance ?? [] as $grievance) : ?>
                            <?php
                            $statusClass = match($grievance->status) {
                                'pending' => 'bg-warning-subtle text-warning-emphasis',
                                'closed' => 'bg-success-subtle text-success-emphasis',
                                'appealed' => 'bg-info-subtle text-info-emphasis',
                                default => 'bg-secondary-subtle text-secondary-emphasis'
                            };
                            $statusText = ucfirst(str_replace('_', ' ', $grievance->status ?? ''));
                            $categoryText = ucfirst($grievance->category ?? 'N/A');
                            ?>
                            <tr>
                                <td class="px-4 py-2"><?= esc($grievance->subject) ?></td>
                                <td class="px-4 py-2">
                                    <span class="badge bg-info-subtle text-info-emphasis rounded-pill"><?= esc($categoryText) ?></span>
                                </td>
                                <td class="px-4 py-2">
                                    <span class="badge <?= $statusClass ?> rounded-pill"><?= esc($statusText) ?></span>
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
                                                    <?= lang('Hr.view') ?>
                                                </a>
                                            </li>
                                            <?php if ($grievance->status == 'draft'): ?>
                                                <li>
                                                    <a class="dropdown-item" href="<?= $adminLink . 'edit/' . esc($grievance->hash_id) ?>">
                                                        <i class="fas fa-pencil-alt me-2"></i> <?= lang('Hr.edit') ?>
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
<?php $this->endSection() ?>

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
</style>
<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
    // Activate Lucide Icons
    lucide.createIcons();

    $(document).ready(function() {
        // DataTable for All Tab
        const allTable = $('#all-grievances-table').DataTable({
            "searching": true,
            "dom": 'lrtip',
            "responsive": true,
            "autoWidth": false,
        });

        // DataTable for Pending Tab
        const pendingTable = $('#pending-grievances-table').DataTable({
            "searching": true,
            "dom": 'lrtip',
            "responsive": true,
            "autoWidth": false,
            "columnDefs": [
            
            ]
        });

        // DataTable for Closed Tab
        const closedTable = $('#closed-grievances-table').DataTable({
            "searching": true,
            "dom": 'lrtip',
            "responsive": true,
            "autoWidth": false,
            "columnDefs": [
          
            ]
        });

        // DataTable for Appealed Tab
        const appealedTable = $('#appealed-grievances-table').DataTable({
            "searching": true,
            "dom": 'lrtip',
            "responsive": true,
            "autoWidth": false,
            "columnDefs": [
   
            ]
        });

        // All Tab Events
        $('#all-search-filter').on('keyup', function() {
            allTable.search(this.value).draw();
        });
        $('#all-subject-filter').on('keyup', function() {
            allTable.column(0).search(this.value).draw();
        });
        $('#all-category-filter').on('change', function() {
            const categoryValue = this.value ? `^${this.value}$` : '';
            allTable.column(1).search(categoryValue, true, false).draw();
        });
        const allFilterToggle = $('#all-filter-toggle-button');
        const allFilterPanel = $('#all-filter-panel');
        const allClearButton = $('#all-clear-filters-button');
        const toggleAllFilterPanel = (panel) => panel.toggleClass('d-none');
        allFilterToggle.on('click', function(event) {
            event.stopPropagation();
            toggleAllFilterPanel(allFilterPanel);
        });
        allClearButton.on('click', function() {
            $('#all-search-filter').val('');
            $('#all-subject-filter').val('');
            $('#all-category-filter').val('');
            allTable.search('').columns().search('').draw();
            toggleAllFilterPanel(allFilterPanel);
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
            pendingTable.column(1).search(categoryValue, true, false).draw();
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

        // Appealed Tab Events
        $('#appealed-search-filter').on('keyup', function() {
            appealedTable.search(this.value).draw();
        });
        $('#appealed-subject-filter').on('keyup', function() {
            appealedTable.column(0).search(this.value).draw();
        });
        $('#appealed-category-filter').on('change', function() {
            const categoryValue = this.value ? `^${this.value}$` : '';
            appealedTable.column(1).search(categoryValue, true, false).draw();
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
            const panels = [allFilterPanel, pendingFilterPanel, closedFilterPanel, appealedFilterPanel];
            const toggles = [allFilterToggle, pendingFilterToggle, closedFilterToggle, appealedFilterToggle];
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