<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<x-page-head>
    <div class="row align-items-center">
        <div class="col">
            <h2 class="mb-0"><?= lang('Hr.performancesTitle') ?></h2>
        </div>
        <?php if (auth()->user()->can('performances.create')): ?>
            <div class="col-auto">
                <?php if (auth()->user()->inGroup('superadmin') ||
                        auth()->user()->inGroup('admin') ||
                        auth()->user()->inGroup('ceo')): ?>
                            <button
                                class="btn btn-primary d-flex align-items-center gap-2 rounded-pill"
                                hx-get="<?= url_to('performance-newPerformance') ?>"
                                hx-target="#modals-container"
                                hx-swap="innerHTML"
                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                <?= lang('Hr.new') ?>
                            </button>
                <?php endif; ?>
            </div>
        <?php endif ?>
    </div>
</x-page-head>

    <?php if(auth()->user()->inGroup('ceo') || auth()->user()->inGroup('admin') || auth()->user()->inGroup('superadmin')): ?>
        <!-- Modern Stats Cards -->
        <div class="row g-4 mb-5">
            <!-- Active Performances -->
            <div class="col-xl-4 col-md-6">
                <div class="card stats-card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted mb-2 fw-medium fs-7"><?= lang('Hr.activePerformances') ?></p>
                                <h3 class="fw-bold mb-0 text-dark"><?= $activeCount ?></h3>
                                <small class="text-primary fw-medium">
                                    <i class="fas fa-chart-line me-1"></i><?= lang('Hr.allActive') ?>
                                </small>
                            </div>
                            <div class="icon-wrapper bg-primary bg-gradient">
                                <i data-lucide="activity" class="text-white" style="width: 24px; height: 24px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Completed Performances -->
            <div class="col-xl-4 col-md-6">
                <div class="card stats-card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted mb-2 fw-medium fs-7"><?= lang('Hr.completedPerformances') ?></p>
                                <h3 class="fw-bold mb-0 text-dark"><?= $completedCount ?></h3>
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
            <!-- Draft Performances -->
            <div class="col-xl-4 col-md-6">
                <div class="card stats-card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <p class="text-muted mb-2 fw-medium fs-7"><?= lang('Hr.draftPerformances') ?></p>
                                <h3 class="fw-bold mb-0 text-dark"><?= $draftCount ?></h3>
                                <small class="text-warning fw-medium">
                                    <i class="fas fa-file me-1"></i><?= lang('Hr.drafts') ?>
                                </small>
                            </div>
                            <div class="icon-wrapper bg-warning bg-gradient">
                                <i data-lucide="file-text" class="text-white" style="width: 24px; height: 24px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
             <!-- Completed Performances -->
        </div>
    <?php elseif(auth()->user()->inGroup('employee_user')): ?>
    <div class="row g-4 mb-5">
        <!-- assined Performances -->
        <div class="col-xl-4 col-md-6">
            <div class="card stats-card h-100 border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-2 fw-medium fs-7">
                                <?= lang('Hr.assignedPerformances') ?>
                            </p>

                            <h3 class="fw-bold mb-0 text-dark">
                                <?= $employeeAssinedPerformance ?>
                            </h3>

                            <small class="text-primary fw-medium">
                                <i class="fas fa-user-check me-1"></i>
                                <?= lang('Hr.assigned') ?>
                            </small>
                        </div>

                        <div class="icon-wrapper bg-primary bg-gradient">
                            <i data-lucide="user-check" class="text-white" style="width: 24px; height: 24px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card stats-card h-100 border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-2 fw-medium fs-7">
                                <?= lang('Hr.performancesInReview') ?>
                            </p>

                            <h3 class="fw-bold mb-0 text-dark">
                                <?= $employeeInReviewCount ?>
                            </h3>

                            <small class="text-warning fw-medium">
                                <i class="fas fa-clock me-1"></i>
                                <?= lang('Hr.inReview') ?>
                            </small>
                        </div>

                        <div class="icon-wrapper bg-warning bg-gradient">
                            <i data-lucide="clock" class="text-white" style="width: 24px; height: 24px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card stats-card h-100 border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="text-muted mb-2 fw-medium fs-7">
                                <?= lang('Hr.completedPerformances') ?>
                            </p>

                            <h3 class="fw-bold mb-0 text-dark">
                                <?= $employeeCompletedCount ?>
                            </h3>

                            <small class="text-success  fw-medium">
                                <i class="fas fa-check-circle me-1"></i>
                                <?= lang('Hr.completedStatus') ?>
                            </small>
                        </div>

                        <div class="icon-wrapper bg-success  bg-gradient">
                            <i data-lucide="check-circle" class="text-white" style="width: 24px; height: 24px;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


<?php endif; ?>

<x-admin-box>
    <!-- Tabs Navigation -->
    <ul class="nav nav-underline mb-4" id="performancesTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active text-dark" id="all-tab" data-bs-toggle="tab" data-bs-target="#all" type="button" role="tab" aria-selected="true">
                <i class="fas fa-list me-1"></i><?= lang('Hr.all') ?>
                <span class="badge bg-secondary ms-2"><?= $totalCount ?></span>
            </button>
        </li>
        <?php if (auth()->user()->inGroup('ceo') || auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin')): ?>
            <li class="nav-item" role="presentation">
                <button class="nav-link text-dark" id="completed-tab" data-bs-toggle="tab" data-bs-target="#completed" type="button" role="tab" aria-selected="false">
                    <i class="fas fa-check-circle me-1"></i><?= lang('Hr.completed') ?>
                    <span class="badge bg-success ms-2"><?= $completedCount ?></span>
                </button>
            </li>
        <?php endif; ?>
        <?php if (auth()->user()->inGroup('ceo') || auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin')): ?>
            <li class="nav-item" role="presentation">
                <button class="nav-link text-dark" id="draft-tab" data-bs-toggle="tab" data-bs-target="#draft" type="button" role="tab" aria-selected="false">
                    <i class="fas fa-file me-1"></i><?= lang('Hr.draft') ?>
                    <span class="badge bg-warning ms-2"><?= $draftCount ?></span>
                </button>
            </li>
        <?php endif; ?>
    </ul>
    <div class="tab-content" id="performancesTabContent">
        <!-- All Tab -->
        <div class="tab-pane fade show active" id="all" role="tabpanel">
            <div class="col-md-12 pt-3 pb-3">
                <div class="position-relative">
                    <div class="d-flex justify-content-end">
                        <div class="position-relative w-100 w-sm-50 w-lg-40">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="all-search-filter" class="form-control border-start-0" placeholder="<?= lang('Hr.searchAllPlaceholder') ?>">
                                <button id="all-filter-toggle-button" class="btn btn-light border" type="button" aria-label="<?= lang('Hr.filter') ?>">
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
                                    <!-- Start Date Range -->
                                    <div class="col-md-6">
                                        <label class="form-label"><?= lang('Hr.startDate') ?></label>
                                        <div class="input-group">
                                            <input type="text" id="all-start-from" class="form-control flatpickr" placeholder="<?= lang('Hr.startDateFrom') ?>">
                                            <span class="input-group-text">to</span>
                                            <input type="text" id="all-start-to" class="form-control flatpickr" placeholder="<?= lang('Hr.startDateTo') ?>">
                                        </div>
                                    </div>
                                    <!-- End Date Range -->
                                    <div class="col-md-6">
                                        <label class="form-label"><?= lang('Hr.endDate') ?></label>
                                        <div class="input-group">
                                            <input type="text" id="all-end-from" class="form-control flatpickr" placeholder="<?= lang('Hr.endDateFrom') ?>">
                                            <span class="input-group-text">to</span>
                                            <input type="text" id="all-end-to" class="form-control flatpickr" placeholder="<?= lang('Hr.endDateTo') ?>">
                                        </div>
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
                <table class="table table-borderless table-hover align-middle" id="all-performances-table">
                    <thead>
                        <tr>
                            <th class="px-4 py-3"><?= lang('Hr.title') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.startDate') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.endDate') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.createdAt') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.totalWeight') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.status') ?></th>
                            <th class="px-4 py-3 text-end"><?= lang('Hr.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($allPerformances as $performance): ?>
                            <?php
                            $creator = $userModel->find($performance->created_by);

                            $status = $performance->status ?? 'draft';
                            $badgeClass = match($status) {
                                'draft' => 'bg-secondary bg-opacity-80 text-white-emphasis',
                                'approved' => 'bg-success-subtle text-success-emphasis',
                                'rejected' => 'bg-danger bg-opacity-80 text-white-emphasis',
                                'active' => 'bg-success-subtle text-success-emphasis',
                                'completed' => 'bg-success-subtle text-success-emphasis',
                                default => 'bg-light text-dark'
                            };
                            
                            // Updated to use language keys
                            $statusText = match($status) {
                                'draft' => lang('Hr.draft'),
                                'active' => lang('Hr.statusActive'),
                                'approved' => lang('Hr.statusApproved'),
                                'rejected' => lang('Hr.statusRejected'),
                                'completed' => lang('Hr.completedStatus'),
                                default => ucfirst($status)
                            };
                            ?>
                            <?php if (
                                $performance->status !== 'draft' ||
                                ($performance->status === 'draft' && $performance->created_by == auth()->id())
                            ): ?>
                            <tr>
                                <td class="px-4 py-2">
                                    <a href="
                                        <?php if (auth()->user()->inGroup('ceo') || auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') ): ?>
                                                <?= url_to('performance-show', $performance->hash_id) ?>
                                        <?php else: ?>
                                                <?= url_to('performance-departmentShow', $performance->hash_id) ?>
                                        <?php endif; ?>
                                    ">
                                        <?= esc($performance->title) ?>
                                    </a>
                                </td> 

                             
                                <td class="px-4 py-2"><?= esc($performance->start_date ? date('F j, Y', strtotime($performance->start_date)) : '-') ?></td>
                                <td class="px-4 py-2"><?= esc($performance->end_date ? date('F j, Y', strtotime($performance->end_date)) : '-') ?></td>
                                <td class="px-4 py-2"><?= date('F j, Y H:i', strtotime($performance->created_at)) ?></td>
                                <td class="px-4 py-2"><?= esc($performance->total_weight ?? '-') ?></td>
                                <td class="px-4 py-2">
                                    <span class="badge <?= $badgeClass ?> rounded-pill"><?= $statusText ?></span>
                                </td>
                                <td class="text-end px-4 py-2">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu">

                                             <?php if (auth()->user()->inGroup('ceo') || auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') ): ?>
                                                
                                                <li>
                                                    <a href="<?= url_to('performance-show', $performance->hash_id) ?>"
                                                       class="dropdown-item">
                                                      <i class="fas fa-eye me-2"></i>
                                                        <?= lang('Hr.view') ?>
                                                    </a>
                                                </li>
                                            <?php endif; ?>
                                            <?php if (auth()->user()->inGroup('employee_user')): ?>

                                                <li>
                                                    <a href="<?= url_to('performance-departmentShow', $performance->hash_id) ?>"
                                                       class="dropdown-item">
                                                      <i class="fas fa-eye me-2"></i>
                                                        <?= lang('Hr.view') ?>
                                                    </a>
                                                </li>
                                            <?php endif; ?>

  
                                            <?php if ($status !== 'active' && $status !== 'approved' && $status !== 'rejected' && $status !== 'completed'): ?>
                                                <li class="approve-item" data-hash="<?= esc($performance->hash_id) ?>">
                                                    <a href="javascript:void(0)" class="dropdown-item text-success">
                                                        <i class="fas fa-check me-2"></i> <?= lang('Hr.activate') ?>
                                                    </a>
                                                </li>
                                            <?php endif; ?>
                                            <?php if ($status == 'active' && (auth()->user()->inGroup('ceo') || auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') )): ?>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a href="<?= $adminLink.'newGoal/' . esc($performance->hash_id) ?>"
                                                       class="dropdown-item edit-item">
                                                       <i class="fas fa-bullseye me-2"></i> <?= lang('Hr.newGoal') ?>
                                                    </a>
                                                </li>
                                            <?php endif; ?>
                                            <?php if ($status == 'active' && auth()->user()->inGroup('employee_user')): ?>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a href="<?= url_to('performance-newTasks',$performance->hash_id) ?>"
                                                       class="dropdown-item edit-item">
                                                       <i class="fas fa-bullseye me-2"></i> <?= lang('Hr.newTasks') ?>
                                                    </a>
                                                </li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- Completed Tab -->
        <div class="tab-pane fade" id="completed" role="tabpanel">
            <div class="col-md-12 pt-3 pb-3">
                <div class="position-relative">
                    <div class="d-flex justify-content-end">
                        <div class="position-relative w-100 w-sm-50 w-lg-40">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="completed-search-filter" class="form-control border-start-0" placeholder="<?= lang('Hr.searchCompletedPlaceholder') ?>">
                                <button id="completed-filter-toggle-button" class="btn btn-light border" type="button" aria-label="<?= lang('Hr.filter') ?>">
                                    <i class="fas fa-sliders-h"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div id="completed-filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                        <div class="card shadow-lg">
                            <div class="card-body p-4">
                                <h5 class="card-title mb-3"><?= lang('Hr.filter') ?></h5>
                                <div class="row g-3">
                                    <!-- Start Date Range -->
                                    <div class="col-md-6">
                                        <label class="form-label"><?= lang('Hr.startDate') ?></label>
                                        <div class="input-group">
                                            <input type="text" id="completed-start-from" class="form-control flatpickr" placeholder="<?= lang('Hr.startDateFrom') ?>">
                                            <span class="input-group-text">to</span>
                                            <input type="text" id="completed-start-to" class="form-control flatpickr" placeholder="<?= lang('Hr.startDateTo') ?>">
                                        </div>
                                    </div>
                                    <!-- End Date Range -->
                                    <div class="col-md-6">
                                        <label class="form-label"><?= lang('Hr.endDate') ?></label>
                                        <div class="input-group">
                                            <input type="text" id="completed-end-from" class="form-control flatpickr" placeholder="<?= lang('Hr.endDateFrom') ?>">
                                            <span class="input-group-text">to</span>
                                            <input type="text" id="completed-end-to" class="form-control flatpickr" placeholder="<?= lang('Hr.endDateTo') ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-4">
                                    <button id="completed-clear-filters-button" class="btn btn-light rounded-pill"><?= lang('Hr.clear') ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle" id="completed-performances-table">
                    <thead>
                        <tr>
                            <th class="px-4 py-3"><?= lang('Hr.title') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.startDate') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.endDate') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.createdAt') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.totalWeight') ?></th>
                            <th class="px-4 py-3 text-end"><?= lang('Hr.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($completedPerformances as $performance): ?>
                            <tr>
                                <td class="px-4 py-2">
                                    <a href="<?= url_to('performance-show', $performance->hash_id) ?>">
                                        <?= esc($performance->title) ?>
                                    </a>
                                </td>
                                <td class="px-4 py-2"><?= esc($performance->start_date ? date('F j, Y', strtotime($performance->start_date)) : '-') ?></td>
                                <td class="px-4 py-2"><?= esc($performance->end_date ? date('F j, Y', strtotime($performance->end_date)) : '-') ?></td>
                                <td class="px-4 py-2"><?= date('F j, Y H:i', strtotime($performance->created_at)) ?></td>
                                <td class="px-4 py-2"><?= esc($performance->total_weight ?? '-') ?></td>
                                <td class="text-end px-4 py-2">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a href="<?= url_to('performance-show', $performance->hash_id) ?>"
                                                   class="dropdown-item">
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
        <!-- Draft Tab -->
        <div class="tab-pane fade" id="draft" role="tabpanel">
            <div class="col-md-12 pt-3 pb-3">
                <div class="position-relative">
                    <div class="d-flex justify-content-end">
                        <div class="position-relative w-100 w-sm-50 w-lg-40">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="draft-search-filter" class="form-control border-start-0" placeholder="<?= lang('Hr.searchDraftPlaceholder') ?>">
                                <button id="draft-filter-toggle-button" class="btn btn-light border" type="button" aria-label="<?= lang('Hr.filter') ?>">
                                    <i class="fas fa-sliders-h"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div id="draft-filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                        <div class="card shadow-lg">
                            <div class="card-body p-4">
                                <h5 class="card-title mb-3"><?= lang('Hr.filter') ?></h5>
                                <div class="row g-3">
                                    <!-- Start Date Range -->
                                    <div class="col-md-6">
                                        <label class="form-label"><?= lang('Hr.startDate') ?></label>
                                        <div class="input-group">
                                            <input type="text" id="draft-start-from" class="form-control flatpickr" placeholder="<?= lang('Hr.startDateFrom') ?>">
                                            <span class="input-group-text">to</span>
                                            <input type="text" id="draft-start-to" class="form-control flatpickr" placeholder="<?= lang('Hr.startDateTo') ?>">
                                        </div>
                                    </div>
                                    <!-- End Date Range -->
                                    <div class="col-md-6">
                                        <label class="form-label"><?= lang('Hr.endDate') ?></label>
                                        <div class="input-group">
                                            <input type="text" id="draft-end-from" class="form-control flatpickr" placeholder="<?= lang('Hr.endDateFrom') ?>">
                                            <span class="input-group-text">to</span>
                                            <input type="text" id="draft-end-to" class="form-control flatpickr" placeholder="<?= lang('Hr.endDateTo') ?>">
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-4">
                                    <button id="draft-clear-filters-button" class="btn btn-light rounded-pill"><?= lang('Hr.clear') ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle" id="draft-performances-table">
                    <thead>
                        <tr>
                            <th class="px-4 py-3"><?= lang('Hr.title') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.startDate') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.endDate') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.createdAt') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.totalWeight') ?></th>
                            <th class="px-4 py-3 text-end"><?= lang('Hr.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($draftPerformances as $performance): ?>
                            <tr>
                                <td class="px-4 py-2">
                                    <a href="<?= url_to('performance-show', $performance->hash_id) ?>">
                                        <?= esc($performance->title) ?>
                                    </a>
                                </td>
                                <td class="px-4 py-2"><?= esc($performance->start_date ? date('F j, Y', strtotime($performance->start_date)) : '-') ?></td>
                                <td class="px-4 py-2"><?= esc($performance->end_date ? date('F j, Y', strtotime($performance->end_date)) : '-') ?></td>
                                <td class="px-4 py-2"><?= date('F j, Y H:i', strtotime($performance->created_at)) ?></td>
                                <td class="px-4 py-2"><?= esc($performance->total_weight ?? '-') ?></td>
                                <td class="text-end px-4 py-2">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a href="<?= url_to('performance-show', $performance->hash_id) ?>"
                                                   class="dropdown-item">
                                                    <?= lang('Hr.view') ?>
                                                </a>
                                            </li>
                                            <li class="approve-item" data-hash="<?= esc($performance->hash_id) ?>">
                                                <a href="javascript:void(0)" class="dropdown-item text-success">
                                                    <i class="fas fa-check me-2"></i> <?= lang('Hr.activate') ?>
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
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<?php $this->endSection() ?>
<?php $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    lucide.createIcons();
    $(document).ready(function() {
        // Initialize Flatpickr
        $(".flatpickr").flatpickr({
            dateFormat: "Y-m-d",
            altInput: true,
            altFormat: "F j, Y"
        });
        // Date parsing function
        function parseDate(dateStr) {
            if (!dateStr || dateStr === '-') return null;
            return new Date(dateStr);
        }
        // Custom search for date ranges
        $.fn.dataTable.ext.search.push(
            function(settings, data, dataIndex) {
                const tableId = settings.nTable.id;
                let minStart, maxStart, minEnd, maxEnd, startDateStr, endDateStr;
                if (tableId === 'all-performances-table') {
                    minStart = parseDate($('#all-start-from').val());
                    maxStart = parseDate($('#all-start-to').val());
                    minEnd = parseDate($('#all-end-from').val());
                    maxEnd = parseDate($('#all-end-to').val());
                    startDateStr = data[1];
                    endDateStr = data[2];
                } else if (tableId === 'completed-performances-table') {
                    minStart = parseDate($('#completed-start-from').val());
                    maxStart = parseDate($('#completed-start-to').val());
                    minEnd = parseDate($('#completed-end-from').val());
                    maxEnd = parseDate($('#completed-end-to').val());
                    startDateStr = data[1];
                    endDateStr = data[2];
                } else if (tableId === 'draft-performances-table') {
                    minStart = parseDate($('#draft-start-from').val());
                    maxStart = parseDate($('#draft-start-to').val());
                    minEnd = parseDate($('#draft-end-from').val());
                    maxEnd = parseDate($('#draft-end-to').val());
                    startDateStr = data[1];
                    endDateStr = data[2];
                } else {
                    return true;
                }
                const startDate = parseDate(startDateStr);
                const endDate = parseDate(endDateStr);
                if (minStart && startDate < minStart) return false;
                if (maxStart && startDate > maxStart) return false;
                if (minEnd && endDate < minEnd) return false;
                if (maxEnd && endDate > maxEnd) return false;
                return true;
            }
        );
        // DataTable for All Tab
        const allTable = $('#all-performances-table').DataTable({
            "searching": true,
            "dom": 'lrtip',
            "responsive": true,
            "autoWidth": false,
            "pageLength": 25,
            "order": [[3, 'desc']],
            "columnDefs": [
                { orderable: false, targets: 6 }
            ]
        });
        // DataTable for Completed Tab
        const completedTable = $('#completed-performances-table').DataTable({
            "searching": true,
            "dom": 'lrtip',
            "responsive": true,
            "autoWidth": false,
            "pageLength": 25,
            "order": [[3, 'desc']],
            "columnDefs": [
                { orderable: false, targets: 5 }
            ]
        });
        // DataTable for Draft Tab
        const draftTable = $('#draft-performances-table').DataTable({
            "searching": true,
            "dom": 'lrtip',
            "responsive": true,
            "autoWidth": false,
            "pageLength": 25,
            "order": [[3, 'desc']],
            "columnDefs": [
                { orderable: false, targets: 5 }
            ]
        });
        // All Tab Events
        $('#all-search-filter').on('keyup', function() {
            allTable.search(this.value).draw();
        });
        $('#all-start-from, #all-start-to, #all-end-from, #all-end-to').on('change', function() {
            allTable.draw();
        });
        const allFilterToggle = $('#all-filter-toggle-button');
        const allFilterPanel = $('#all-filter-panel');
        const allClearButton = $('#all-clear-filters-button');
        allFilterToggle.on('click', function(event) {
            event.stopPropagation();
            allFilterPanel.toggleClass('d-none');
        });
        allClearButton.on('click', function() {
            $('#all-search-filter').val('');
            $('#all-start-from').val('');
            $('#all-start-to').val('');
            $('#all-end-from').val('');
            $('#all-end-to').val('');
            allTable.search('').draw();
            allFilterPanel.toggleClass('d-none');
        });
        // Completed Tab Events
        $('#completed-search-filter').on('keyup', function() {
            completedTable.search(this.value).draw();
        });
        $('#completed-start-from, #completed-start-to, #completed-end-from, #completed-end-to').on('change', function() {
            completedTable.draw();
        });
        const completedFilterToggle = $('#completed-filter-toggle-button');
        const completedFilterPanel = $('#completed-filter-panel');
        const completedClearButton = $('#completed-clear-filters-button');
        completedFilterToggle.on('click', function(event) {
            event.stopPropagation();
            completedFilterPanel.toggleClass('d-none');
        });
        completedClearButton.on('click', function() {
            $('#completed-search-filter').val('');
            $('#completed-start-from').val('');
            $('#completed-start-to').val('');
            $('#completed-end-from').val('');
            $('#completed-end-to').val('');
            completedTable.search('').draw();
            completedFilterPanel.toggleClass('d-none');
        });
        // Draft Tab Events
        $('#draft-search-filter').on('keyup', function() {
            draftTable.search(this.value).draw();
        });
        $('#draft-start-from, #draft-start-to, #draft-end-from, #draft-end-to').on('change', function() {
            draftTable.draw();
        });
        const draftFilterToggle = $('#draft-filter-toggle-button');
        const draftFilterPanel = $('#draft-filter-panel');
        const draftClearButton = $('#draft-clear-filters-button');
        draftFilterToggle.on('click', function(event) {
            event.stopPropagation();
            draftFilterPanel.toggleClass('d-none');
        });
        draftClearButton.on('click', function() {
            $('#draft-search-filter').val('');
            $('#draft-start-from').val('');
            $('#draft-start-to').val('');
            $('#draft-end-from').val('');
            $('#draft-end-to').val('');
            draftTable.search('').draw();
            draftFilterPanel.toggleClass('d-none');
        });
        // Close filter panels on outside click
        $(window).on('click', function(event) {
            const panels = [allFilterPanel, completedFilterPanel, draftFilterPanel];
            const toggles = [allFilterToggle, completedFilterToggle, draftFilterToggle];
            panels.forEach((panel, index) => {
                const isClickInsidePanel = panel.is(event.target) || panel.has(event.target).length > 0;
                const isClickOnToggle = toggles[index].is(event.target) || toggles[index].has(event.target).length > 0;
                if (!panel.hasClass('d-none') && !isClickInsidePanel && !isClickOnToggle) {
                    panel.toggleClass('d-none');
                }
            });
        });
        // Approve/Activate logic (adapted from original)
        $('table').on('click', '.approve-item a', function(e) {
            e.preventDefault();
            const hashId = $(this).closest('.approve-item').data('hash');
            const approveUrl = '<?= site_url(ADMIN_AREA . "/hr/performances/activePerformance") ?>/' + hashId;
            Swal.fire({
                title: '<?= lang('Hr.alertActivateTitle') ?>',
                text: '<?= lang('Hr.alertActivateText') ?>',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<?= lang('Hr.alertConfirmButton') ?>',
                cancelButtonText: '<?= lang('Hr.alertCancelButton') ?>'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: '<?= lang('Hr.alertProcessingTitle') ?>',
                        text: '<?= lang('Hr.alertProcessingText') ?>',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    const csrfToken = '<?= csrf_token() ?>';
                    const csrfHash = '<?= csrf_hash() ?>';
                    fetch(approveUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-CSRF-TOKEN-HASH': csrfHash
                        },
                        body: JSON.stringify({
                            [csrfToken]: csrfHash
                        })
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                title: '<?= lang('Hr.alertActivatedTitle') ?>',
                                text: data.message || '<?= lang('Hr.alertActivatedText') ?>',
                                icon: 'success'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            throw new Error(data.message || 'Activation failed');
                        }
                    })
                    .catch(error => {
                        Swal.fire({
                            title: '<?= lang('Hr.alertErrorTitle') ?>',
                            text: error.message || '<?= lang('Hr.alertErrorText') ?>',
                            icon: 'error'
                        });
                        console.error(error);
                    });
                }
            });
        });
        // Status-based button visibility (adapted)
        [allTable, completedTable, draftTable].forEach(table => {
            table.on('draw', function() {
                table.rows().every(function() {
                    const row = this.node();
                    const statusText = $(row).find('td .badge').text().trim().toLowerCase();
                    if (['pending', 'approved', 'rejected', 'completed'].includes(statusText)) {
                        $(row).find('.edit-item').closest('li').hide();
                    } else {
                        $(row).find('.edit-item').closest('li').show();
                    }
                });
            });
        });
    });
</script>
<?php $this->endSection() ?>