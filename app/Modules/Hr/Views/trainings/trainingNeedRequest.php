<?php $this->extend('master') ?>

<?php $this->section('styles') ?>
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
<style>
    .fc-event.branch     { background-color: #4361ee; border-color: #4361ee; }
    .fc-event.department { background-color: #3f37c9; border-color: #3f37c9; }
    .fc-event.user       { background-color: #7209b7; border-color: #7209b7; }

    .priority-high   { background-color: #fee2e2; color: #991b1b; }
    .priority-normal { background-color: #fef3c7; color: #92400e; }
    .priority-low    { background-color: #ecfdf5; color: #065f46; }

    .bg-purple1 { background-color: #6f42c1 !important; color: white; }


    .status-pending, .status-draft     { background-color: #fff4e5; color: #c2410c; }
    .status-approved, .status-scheduled { background-color: #ecfdf5; color: #166534; }
    .status-completed  { background-color: #f0f9ff; color: #0c4a6e; }

    .filter-panel {
        transition: all 0.25s ease;
    }
    :root {
        --card-hover-transform: translateY(-4px);
        --card-hover-shadow: 0 12px 24px rgba(0,0,0,0.1);
    }

    /* Stats Card Styling */
    .stats-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 16px;
        overflow: hidden;
        background: #fff;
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

<?php $this->section('main') ?>
<x-page-head>
    <div class="row align-items-center justify-content-between">
        <div class="col">
             <a href="<?= site_url(ADMIN_AREA . '/hr/trainings') ?>" class="text-decoration-none text-secondary small mb-2 d-inline-block">
                <i class="fas fa-arrow-left me-1"></i> <?= lang('Hr.backToAllTrainings') ?>
            </a>
            <h2 class="mb-0"><?= lang('Hr.trainingNeedsAssessment') ?></h2>
            <p class="text-muted mb-0"><?= lang('Hr.tnaDescription') ?></p>
        </div>
    </div>
</x-page-head>
<!-- Modern Stats Cards -->
<div class="row g-4 mb-5">
    <!-- Scheduled This Week -->
    <div class="col-xl-4 col-md-6">
        <div class="card stats-card h-100 border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-2 fw-medium fs-7"><?= lang('Hr.scheduled') ?></p>
                        <h3 class="fw-bold mb-0 text-dark"><?= $scheduledCount  ?></h3>
                    </div>
                    <div class="icon-wrapper bg-primary bg-gradient">
                        <i data-lucide="calendar-clock" class="text-white" style="width: 24px; height: 24px;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Requested Trainings -->
    <div class="col-xl-4 col-md-6">
        <div class="card stats-card h-100 border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-2 fw-medium fs-7"><?= lang('Hr.requestedTrainings') ?></p>
                        <h3 class="fw-bold mb-0 text-dark"><?= $requestedCount ?></h3>
                        <small class="text-warning fw-medium">
                            <i class="fas fa-hourglass-half me-1"></i> <?= lang('Hr.pendingApproval') ?>
                        </small>
                    </div>
                    <div class="icon-wrapper bg-warning bg-gradient">
                        <i data-lucide="clipboard-list" class="text-white" style="width: 24px; height: 24px;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Taken Trainings -->
    <div class="col-xl-4 col-md-6">
        <div class="card stats-card h-100 border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-2 fw-medium fs-7"><?= lang('Hr.totalTakenTrainings') ?></p>
                        <h3 class="fw-bold mb-0 text-dark"><?= $completedCount ?></h3>
                        <small class="text-success fw-medium">
                            <i class="fas fa-check-double me-1"></i> <?= lang('Hr.completed') ?>
                        </small>
                    </div>
                    <div class="icon-wrapper bg-success bg-gradient">
                        <i data-lucide="award" class="text-white" style="width: 24px; height: 24px;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<x-admin-box>
    <!-- Tabs -->
    <ul class="nav nav-underline mb-4" id="tnaTabs" role="tablist">
        
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#department">
                <?= lang('Hr.department') ?> <span class="badge bg-info ms-1"><?= count($trainingDepartments) ?></span>
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#individual">
                <?= lang('Hr.individual') ?> <span class="badge bg-success ms-1"><?= count($trainingIndividuals) ?></span>
            </button>
        </li>
    </ul>

    <!-- Search & Filters -->
    

    <!-- Filter Panel -->
    <div id="filter-panel" class="card border mb-4 d-none">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-5">
                    <label class="form-label"><?= lang('Hr.fromDate') ?></label>
                    <input type="date" id="filter-start-date" class="form-control">
                </div>
                <div class="col-md-5">
                    <label class="form-label"><?= lang('Hr.toDate') ?></label>
                    <input type="date" id="filter-end-date" class="form-control">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button id="clear-filters" class="btn btn-light w-100"><?= lang('Hr.clear') ?></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab Content -->
    <div class="tab-content">
        

        <!-- Department Trainings -->
        <div class="tab-pane fade show active" id="department">
            <div class="col-md-12 pt-3 pb-3">
                <div class="position-relative">
                    <div class="d-flex justify-content-end">
                        <div class="position-relative w-100 w-sm-50 w-lg-40">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="department-search" class="form-control border-start-0" placeholder="<?= lang('Hr.search') ?>...">
                                <button id="department-filter-toggle" class="btn btn-light border" type="button" aria-label="Additional Filters">
                                    <i class="fas fa-sliders-h"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div id="department-filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                        <div class="card shadow-lg">
                            <div class="card-body p-4">
                                <h5 class="card-title mb-3"><?= lang('Hr.filters') ?></h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="department-start-date" class="form-label"><?= lang('Hr.startDate') ?></label>
                                        <input type="text" id="department-start-date" class="form-control flatpickr" placeholder="<?= lang('Hr.selectStartDate') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="department-end-date" class="form-label"><?= lang('Hr.endDate') ?></label>
                                        <input type="text" id="department-end-date" class="form-control flatpickr" placeholder="<?= lang('Hr.selectEndDate') ?>">
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-4">
                                    <button id="department-clear-filters" class="btn btn-light rounded-pill"><?= lang('Hr.clear') ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover" id="department-table">
                    <thead class="table-light">
                        <tr>
                            <th><?= lang('Hr.department') ?></th>
                            <th><?= lang('Hr.trainingName') ?></th>
                            <th><?= lang('Hr.requestedBy') ?></th>
                            <th><?= lang('Hr.requestDate') ?></th>
                            <th><?= lang('Hr.startDate') ?></th>
                            <th><?= lang('Hr.endDate') ?></th>
                            <th><?= lang('Hr.duration') ?></th>
                            <th><?= lang('Hr.cost') ?></th>
                            <th><?= lang('Hr.status') ?></th>
                            <th><?= lang('Hr.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($trainingDepartments as $item): ?>
                        <tr>
                            <td><strong><?= esc($item->department_name ?? '—') ?></strong></td>
                            <td><?= esc($item->name) ?></td>
                            <td><?= esc($item->requested_by_name) ?></td>
                            <td><?= date('M d, Y', strtotime($item->request_date ?? $item->created_at)) ?></td>
                            
                            <td><?= date('M d, Y', strtotime($item->start_date)) ?></td>
                            <td><?= date('M d, Y', strtotime($item->end_date)) ?></td>
                            <td>
                                <?php
                                    $start = strtotime($item->start_date);
                                    $end   = strtotime($item->end_date);

                                    // Calculate day difference (+1 to include both start & end dates)
                                    $days = round(($end - $start) / 86400) + 1;
                                ?>

                                <?= $days ?> <?= lang('Hr.days') ?>
                            </td>
                            <td><?= $item->estimated_cost ?></td>
                             <td>
                                <?php
                                    $status = strtolower($item->status);

                                    // Badge colors based on status
                                    switch ($status) {
                                        case 'rejected':
                                            $badgeClass = 'bg-danger'; // red
                                            break;

                                        case 'draft':
                                            $badgeClass = 'bg-secondary'; // gray
                                            break;

                                        case 'schedule':
                                        case 'scheduled':
                                            $badgeClass = 'bg-success'; // green
                                            break;

                                        case 'completed':
                                            $badgeClass = 'bg-success'; // green
                                            break;

                                        case 'ceo pending':
                                        case 'ceo_pending':
                                        case 'ceopending':
                                            $badgeClass = 'bg-secondary'; // custom purple class (added below)
                                            break;

                                        case 'pending':
                                        default:
                                            $badgeClass = 'bg-warning text-dark'; // yellow
                                            break;
                                    }
                                ?>

                                <span class="badge <?= $badgeClass ?>">
                                    <?= ucfirst(str_replace('_', ' ', $item->status))  ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-light btn-sm dropdown-toggle" 
                                        type="button" 
                                        id="actionsDropdown<?=  $item->hash_id  ?>" 
                                        data-bs-toggle="dropdown" 
                                        aria-expanded="false">
                                    <i class="fas fa-ellipsis-h"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="actionsDropdown<?= $item->hash_id ?>">
                                     
                                    <!-- Request Show -->
                                    <li>
                                        <a class="dropdown-item"
                                        href="<?= $adminLink . 'requestShow/' . esc($item->hash_id) ?>">
                                            <i class="fas fa-eye me-2"></i>
                                            <?= lang('Hr.show') ?>
                                        </a>
                                    </li>

                                    
                                    <?php if($item->status == 'pending'): ?>
                                        <li><hr class="dropdown-divider"></li>

                                        <!-- Schedule -->
                                        <li>
                                            <a class="dropdown-item"
                                                href="<?= $adminLink .'traningSchedule/'. esc($item->hash_id) ?>">
                                                <i class="fa-solid fa-calendar-check me-2"></i> <?= lang('Hr.schedule') ?>
                                            </a>
                                        </li>

                                        <!-- Back to Draft -->
                                         <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item text-success"
                                                href="#"
                                                hx-get="<?= $adminLink . 'backTodraft/' . esc($item->hash_id) ?>"
                                                hx-target="#modals-container"
                                                hx-trigger="click"
                                                hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <i class="fa-solid fa-rotate-left me-2"></i> <?= lang('Hr.backToDraft') ?>
                                            </a>
                                        </li>

                                        <!-- Reject -->
                                         <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item text-danger"
                                                href="#"
                                                hx-get="<?= $adminLink . 'rejectTrainingForm/' . esc($item->hash_id) ?>"
                                                hx-target="#modals-container"
                                                hx-trigger="click"
                                                hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <i class="fa-solid fa-xmark me-2"></i> <?= lang('Hr.reject') ?>
                                            </a>
                                        </li>
                                    <?php endif ?>

                                    <?php if($item->status == 'scheduled'): ?>
                                        <li>
                                            <a class="dropdown-item"
                                                href="<?= $adminLink . 'viewSchedule/' . esc($item->hash_id) ?>">
                                                <i class="fa-solid fa-calendar me-2"></i> <?= lang('Hr.completed') ?>
                                            </a>
                                        </li>
                                        <!-- Reschedule -->
                                        <li>
                                            <a class="dropdown-item text-success"
                                                href="<?= $adminLink . 'reSchedule/' . esc($item->hash_id) ?>">
                                                <i class="fa-solid fa-calendar-plus me-2"></i> <?= lang('Hr.reschedule') ?>
                                            </a>
                                        </li>
                                    <?php endif ?>

                                </ul>                    
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Individual Trainings -->
        <div class="tab-pane fade" id="individual">
            <div class="col-md-12 pt-3 pb-3">
                <div class="position-relative">
                    <div class="d-flex justify-content-end">
                        <div class="position-relative w-100 w-sm-50 w-lg-40">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="user-search" class="form-control border-start-0" placeholder="<?= lang('Hr.search') ?>...">
                                <button id="user-filter-toggle" class="btn btn-light border" type="button" aria-label="Additional Filters">
                                    <i class="fas fa-sliders-h"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div id="user-filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                        <div class="card shadow-lg">
                            <div class="card-body p-4">
                                <h5 class="card-title mb-3"><?= lang('Hr.filters') ?></h5>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="user-job-title" class="form-label"><?= lang('Hr.jobTitle') ?></label>
                                        <input type="text" id="user-job-title" class="form-control" placeholder="<?= lang('Hr.filterByJobTitle') ?>...">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="user-job-grade" class="form-label"><?= lang('Hr.jobGrade') ?></label>
                                        <input type="text" id="user-job-grade" class="form-control" placeholder="<?= lang('Hr.filterByJobGrade') ?>...">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="user-start-date" class="form-label"><?= lang('Hr.startDate') ?></label>
                                        <input type="text" id="user-start-date" class="form-control flatpickr" placeholder="<?= lang('Hr.selectStartDate') ?>">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="user-end-date" class="form-label"><?= lang('Hr.endDate') ?></label>
                                        <input type="text" id="user-end-date" class="form-control flatpickr" placeholder="<?= lang('Hr.selectEndDate') ?>">
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-4">
                                    <button id="user-clear-filters" class="btn btn-light rounded-pill"><?= lang('Hr.clear') ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover" id="user-table">
                    <thead class="table-light">
                        <tr>
                            <th><?= lang('Hr.trainingName') ?></th>
                            <th><?= lang('Hr.requestedBy') ?></th>
                            <th><?= lang('Hr.requestDate') ?></th>
                            <th><?= lang('Hr.startDate') ?></th>
                            <th><?= lang('Hr.endDate') ?></th>
                            <th><?= lang('Hr.duration') ?></th>
                            <th><?= lang('Hr.cost') ?></th>
                            <th><?= lang('Hr.jobTitle') ?></th>
                            <th><?= lang('Hr.jobGrade') ?></th>
                            <th><?= lang('Hr.status') ?></th>
                            <th><?= lang('Hr.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($trainingIndividuals as $item): ?>
                        <tr>
                            <td><?= esc($item->name) ?></td>
                            <td><?= esc($item->requested_by_name) ?></td>
                            <td><?= date('M d, Y', strtotime($item->request_date ?? $item->created_at)) ?></td>
                            <td><?= date('M d, Y', strtotime($item->start_date)) ?></td>
                            <td><?= date('M d, Y', strtotime($item->end_date)) ?></td>
                            <td>
                                <?php
                                    $start = strtotime($item->start_date);
                                    $end   = strtotime($item->end_date);

                                    // Calculate day difference (+1 to include both start & end dates)
                                    $days = round(($end - $start) / 86400) + 1;
                                ?>

                                <?= $days ?> <?= lang('Hr.days') ?>
                            </td>
                            <td><?= $item->estimated_cost ?></td>
                            <td><?= esc($item->requester_job_title ?? '—') ?></td>
                            <td><?= esc($item->requester_job_grade ?? '—') ?></td>
                            <td>
                                <?php
                                    $status = strtolower($item->status);

                                    // Badge colors based on status
                                    switch ($status) {
                                        case 'rejected':
                                            $badgeClass = 'bg-danger'; // red
                                            break;

                                        case 'draft':
                                            $badgeClass = 'bg-secondary'; // gray
                                            break;

                                        case 'completed':
                                            $badgeClass = 'bg-success'; // green
                                            break;
                                        case 'scheduled':
                                            $badgeClass = 'bg-success'; // green
                                            break;

                                        case 'ceo pending':
                                        case 'ceo_pending':
                                        case 'ceopending':
                                            $badgeClass = 'badge bg-purple1'; // custom purple class (added below)
                                            break;

                                        case 'pending':
                                        default:
                                            $badgeClass = 'bg-warning text-dark'; // yellow
                                            break;
                                    }
                                ?>

                                <span class="badge <?= $badgeClass ?>">
                                    <?= ucfirst($item->status) ?>
                                </span>
                            </td>

                            <td>
                                <button class="btn btn-light btn-sm dropdown-toggle" 
                                        type="button" 
                                        id="actionsDropdown<?=  $item->hash_id  ?>" 
                                        data-bs-toggle="dropdown" 
                                        aria-expanded="false">
                                    <i class="fas fa-ellipsis-h"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="actionsDropdown<?= $item->hash_id ?>">

                                    <!-- Request Show -->
                                    <li>
                                        <a class="dropdown-item"
                                        href="<?= $adminLink . 'requestShow/' . esc($item->hash_id) ?>">
                                            <i class="fas fa-eye me-2"></i>
                                            <?= lang('Hr.show') ?>
                                        </a>
                                    </li>

                                    
                                    <?php if($item->status == 'pending'): ?>
                                        <li><hr class="dropdown-divider"></li>

                                        <!-- Schedule -->
                                        <li>
                                            <a class="dropdown-item"
                                                href="<?= $adminLink .'traningSchedule/'. esc($item->hash_id) ?>">
                                                <i class="fa-solid fa-calendar-check me-2"></i> <?= lang('Hr.schedule') ?>
                                            </a>
                                        </li>

                                        <!-- Back to Draft -->
                                         <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item text-success"
                                                href="#"
                                                hx-get="<?= $adminLink . 'backTodraft/' . esc($item->hash_id) ?>"
                                                hx-target="#modals-container"
                                                hx-trigger="click"
                                                hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <i class="fa-solid fa-rotate-left me-2"></i> <?= lang('Hr.backToDraft') ?>
                                            </a>
                                        </li>

                                        <!-- Reject -->
                                         <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a class="dropdown-item text-danger"
                                                href="#"
                                                hx-get="<?= $adminLink . 'rejectTrainingForm/' . esc($item->hash_id) ?>"
                                                hx-target="#modals-container"
                                                hx-trigger="click"
                                                hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <i class="fa-solid fa-xmark me-2"></i> <?= lang('Hr.reject') ?>
                                            </a>
                                        </li>
                                    <?php endif ?>

                                    <?php if($item->status == 'scheduled'): ?>
                                        <li>
                                            <a class="dropdown-item"
                                                href="<?= $adminLink . 'viewSchedule/' . esc($item->hash_id) ?>">
                                                <i class="fa-solid fa-calendar me-2"></i> <?= lang('Hr.completed') ?>
                                            </a>
                                        </li>
                                        <!-- Reschedule -->
                                        <li>
                                            <a class="dropdown-item text-success"
                                                href="<?= $adminLink . 'reSchedule/' . esc($item->hash_id) ?>">
                                                <i class="fa-solid fa-calendar-plus me-2"></i> <?= lang('Hr.reschedule') ?>
                                            </a>
                                        </li>
                                    <?php endif ?>

                                </ul>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-admin-box>

<x-admin-box>
    <h5 class="mb-3"><?= lang('Hr.scheduledTrainings') ?></h5>
    <!-- Tabs: Today / This Week / This Month -->
    <ul class="nav nav-underline mb-4" id="scheduledTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="today-tab" data-bs-toggle="tab" data-bs-target="#scheduled-today" type="button" role="tab">
                <?= lang('Hr.today') ?> <span class="badge bg-success ms-1"><?= count($scheduledToday) ?></span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="week-tab" data-bs-toggle="tab" data-bs-target="#scheduled-week" type="button" role="tab">
                <?= lang('Hr.thisWeek') ?> <span class="badge bg-primary ms-1"><?= count($scheduledThisWeek) ?></span>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="month-tab" data-bs-toggle="tab" data-bs-target="#scheduled-month" type="button" role="tab">
                <?= lang('Hr.thisMonth') ?> <span class="badge bg-info ms-1"><?= count($scheduledThisMonth) ?></span>
            </button>
        </li>
    </ul>
   
    <div class="tab-content">
        <!-- Today Tab -->
        <div class="tab-pane fade show active" id="scheduled-today">
            <?php if (empty($scheduledToday)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-calendar-day fa-3x mb-3 opacity-50"></i>
                    <p class="mb-0"><?= lang('Hr.noTrainingsToday') ?></p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th><?= lang('Hr.training') ?></th>
                                <th><?= lang('Hr.date') ?></th>
                                <th><?= lang('Hr.type') ?></th>
                                <th><?= lang('Hr.target') ?></th>
                                <th><?= lang('Hr.duration') ?></th>
                                <th><?= lang('Hr.cost') ?></th>
                                <th><?= lang('Hr.status') ?></th>
                                <th><?= lang('Hr.actions') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($scheduledToday as $t): ?>
                            <tr>
                                <td><strong><?= esc($t->name) ?></strong></td>
                                <td>
                                    <?= date('M d, Y', strtotime($t->start_date)) ?>
                                    <?php if (!empty($t->end_date) && $t->end_date !== '0000-00-00' && $t->end_date !== $t->start_date): ?>
                                        <br><small class="text-muted">→ <?= date('M d, Y', strtotime($t->end_date)) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?= ucfirst($t->type) ?></td>
                                <td>
                                    <?php if ($t->type === 'user'): ?>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar avatar-xs rounded-circle bg-primary text-white">
                                                <?= substr($t->employee_name ?? '??', 0, 2) ?>
                                            </div>
                                            <span><?= esc($t->employee_name) ?></span>
                                        </div>
                                    <?php elseif ($t->type === 'branch'): ?>
                                        <?= lang('Hr.branch') ?>: <strong><?= esc($t->branch_name ?? 'All') ?></strong>
                                    <?php elseif ($t->type === 'department'): ?>
                                        <?= lang('Hr.dept') ?>: <strong><?= esc($t->department_name ?? '—') ?></strong>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                        $start = strtotime($t->start_date);
                                        $end = strtotime($t->end_date);
                                        // Calculate day difference (+1 to include both start & end dates)
                                        $days = round(($end - $start) / 86400) + 1;
                                    ?>
                                    <?= $days ?> <?= lang('Hr.days') ?>
                                </td>
                                <td><?= $t->estimated_cost ?></td>
                                <td>
                                    <?php
                                        $status = strtolower($t->status);
                                        // Badge colors based on status
                                        switch ($status) {
                                            case 'rejected':
                                                $badgeClass = 'bg-danger'; // red
                                                break;
                                            case 'draft':
                                                $badgeClass = 'bg-secondary'; // gray
                                                break;
                                            case 'completed':
                                             $badgeClass = 'bg-success'; // green
                                            break;
                                            case 'schedule':
                                            case 'scheduled':
                                                $badgeClass = 'bg-success'; // green
                                                break;
                                            case 'ceo pending':
                                            case 'ceo_pending':
                                            case 'ceopending':
                                                $badgeClass = 'bg-purple1'; // custom purple class (added below)
                                                break;
                                            case 'pending':
                                            default:
                                                $badgeClass = 'bg-warning text-dark'; // yellow
                                                break;
                                        }
                                    ?>
                                    <span class="badge <?= $badgeClass ?>">
                                        <?= ucfirst($t->status) ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-light btn-sm dropdown-toggle"
                                            type="button"
                                            id="actionsDropdown<?= $t->hash_id ?>"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="actionsDropdown<?= $t->hash_id ?>">
                                        <!-- Request Show -->
                                        <li>
                                            <a class="dropdown-item"
                                            href="<?= $adminLink . 'requestShow/' . esc($t->hash_id) ?>">
                                                <i class="fas fa-eye me-2"></i>
                                                <?= lang('Hr.show') ?>
                                            </a>
                                        </li>
                                       
                                        <?php if($t->status == 'pending'): ?>
                                            <li><hr class="dropdown-divider"></li>
                                            <!-- Schedule -->
                                            <li>
                                                <a class="dropdown-item"
                                                    href="<?= $adminLink .'traningSchedule/'. esc($t->hash_id) ?>">
                                                    <i class="fa-solid fa-calendar-check me-2"></i> <?= lang('Hr.schedule') ?>
                                                </a>
                                            </li>
                                            <!-- Back to Draft -->
                                             <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a class="dropdown-item text-success"
                                                    href="#"
                                                    hx-get="<?= $adminLink . 'backTodraft/' . esc($t->hash_id) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <i class="fa-solid fa-rotate-left me-2"></i> <?= lang('Hr.backToDraft') ?>
                                                </a>
                                            </li>
                                            <!-- Reject -->
                                             <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a class="dropdown-item text-danger"
                                                    href="#"
                                                    hx-get="<?= $adminLink . 'rejectTrainingForm/' . esc($t->hash_id) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <i class="fa-solid fa-xmark me-2"></i> <?= lang('Hr.reject') ?>
                                                </a>
                                            </li>
                                        <?php endif ?>
                                        <?php if($t->status == 'scheduled'): ?>
                                            <li>
                                                <a class="dropdown-item"
                                                    href="<?= $adminLink . 'viewSchedule/' . esc($t->hash_id) ?>">
                                                    <i class="fa-solid fa-calendar me-2"></i> <?= lang('Hr.completed') ?>
                                                </a>
                                            </li>
                                            <!-- Reschedule -->
                                            <li>
                                                <a class="dropdown-item text-success"
                                                    href="<?= $adminLink . 'reSchedule/' . esc($t->hash_id) ?>">
                                                    <i class="fa-solid fa-calendar-plus me-2"></i> <?= lang('Hr.reschedule') ?>
                                                </a>
                                            </li>
                                        <?php endif ?>
                                    </ul>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        <!-- This Week Tab -->
        <div class="tab-pane fade" id="scheduled-week">
            <?php if (empty($scheduledThisWeek)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-calendar-week fa-3x mb-3 opacity-50"></i>
                    <p class="mb-0"><?= lang('Hr.noTrainingsThisWeek') ?></p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th><?= lang('Hr.training') ?></th>
                                <th><?= lang('Hr.date') ?></th>
                                <th><?= lang('Hr.type') ?></th>
                                <th><?= lang('Hr.target') ?></th>
                                <th><?= lang('Hr.duration') ?></th>
                                <th><?= lang('Hr.cost') ?></th>
                                <th><?= lang('Hr.status') ?></th>
                                <th><?= lang('Hr.actions') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($scheduledThisWeek as $t): ?>
                            <tr>
                                <td><strong><?= esc($t->name) ?></strong></td>
                                <td>
                                    <?= date('M d, Y', strtotime($t->start_date)) ?>
                                    <?php if (!empty($t->end_date) && $t->end_date !== '0000-00-00' && $t->end_date !== $t->start_date): ?>
                                        <br><small class="text-muted">→ <?= date('M d, Y', strtotime($t->end_date)) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?= ucfirst($t->type) ?></td>
                                <td>
                                    <?php if ($t->type === 'user'): ?>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar avatar-xs rounded-circle bg-primary text-white">
                                                <?= substr($t->employee_name ?? '??', 0, 2) ?>
                                            </div>
                                            <span><?= esc($t->employee_name) ?></span>
                                        </div>
                                    <?php elseif ($t->type === 'branch'): ?>
                                        <?= lang('Hr.branch') ?>: <strong><?= esc($t->branch_name ?? 'All') ?></strong>
                                    <?php elseif ($t->type === 'department'): ?>
                                        <?= lang('Hr.dept') ?>: <strong><?= esc($t->department_name ?? '—') ?></strong>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                        $start = strtotime($t->start_date);
                                        $end = strtotime($t->end_date);
                                        // Calculate day difference (+1 to include both start & end dates)
                                        $days = round(($end - $start) / 86400) + 1;
                                    ?>
                                    <?= $days ?> <?= lang('Hr.days') ?>
                                </td>
                                <td><?= $t->estimated_cost ?></td>
                                <td>
                                    <?php
                                        $status = strtolower($t->status);
                                        // Badge colors based on status
                                        switch ($status) {
                                            case 'rejected':
                                                $badgeClass = 'bg-danger'; // red
                                                break;
                                            case 'draft':
                                                $badgeClass = 'bg-secondary'; // gray
                                                break;
                                            case 'schedule':
                                            case 'scheduled':
                                                $badgeClass = 'bg-success'; // green
                                                break;
                                            case 'completed':
                                            $badgeClass = 'bg-success'; // green
                                            break;
                                            case 'ceo pending':
                                            case 'ceo_pending':
                                            case 'ceopending':
                                                $badgeClass = 'bg-purple'; // custom purple class (added below)
                                                break;
                                            case 'pending':
                                            default:
                                                $badgeClass = 'bg-warning text-dark'; // yellow
                                                break;
                                        }
                                    ?>
                                    <span class="badge <?= $badgeClass ?>">
                                        <?= ucfirst($t->status) ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-light btn-sm dropdown-toggle"
                                            type="button"
                                            id="actionsDropdown<?= $t->hash_id ?>"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="actionsDropdown<?= $t->hash_id ?>">
                                        <!-- Request Show -->
                                        <li>
                                            <a class="dropdown-item"
                                            href="<?= $adminLink . 'requestShow/' . esc($t->hash_id) ?>">
                                                <i class="fas fa-eye me-2"></i>
                                                <?= lang('Hr.show') ?>
                                            </a>
                                        </li>
                                       
                                        <?php if($t->status == 'pending'): ?>
                                            <li><hr class="dropdown-divider"></li>
                                            <!-- Schedule -->
                                            <li>
                                                <a class="dropdown-item"
                                                    href="<?= $adminLink .'traningSchedule/'. esc($t->hash_id) ?>">
                                                    <i class="fa-solid fa-calendar-check me-2"></i> <?= lang('Hr.schedule') ?>
                                                </a>
                                            </li>
                                            <!-- Back to Draft -->
                                            <li>
                                                <a class="dropdown-item text-success"
                                                    href="#"
                                                    hx-get="<?= $adminLink . 'backTodraft/' . esc($t->hash_id) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <i class="fa-solid fa-rotate-left me-2"></i> <?= lang('Hr.backToDraft') ?>
                                                </a>
                                            </li>
                                            <!-- Reject -->
                                            <li>
                                                <a class="dropdown-item text-danger"
                                                    href="#"
                                                    hx-get="<?= $adminLink . 'rejectTrainingForm/' . esc($t->hash_id) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <i class="fa-solid fa-xmark me-2"></i> <?= lang('Hr.reject') ?>
                                                </a>
                                            </li>
                                        <?php endif ?>
                                        <?php if($t->status == 'scheduled'): ?>
                                            <li>
                                                <a class="dropdown-item"
                                                    href="<?= $adminLink . 'viewSchedule/' . esc($t->hash_id) ?>">
                                                    <i class="fa-solid fa-calendar me-2"></i> <?= lang('Hr.completed') ?>
                                                </a>
                                            </li>
                                            <!-- Reschedule -->
                                            <li>
                                                <a class="dropdown-item text-success"
                                                    href="<?= $adminLink . 'reSchedule/' . esc($t->hash_id) ?>">
                                                    <i class="fa-solid fa-calendar-plus me-2"></i> <?= lang('Hr.reschedule') ?>
                                                </a>
                                            </li>
                                        <?php endif ?>
                                    </ul>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        <!-- This Month Tab -->
        <div class="tab-pane fade" id="scheduled-month">
            <?php if (empty($scheduledThisMonth)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-calendar-alt fa-3x mb-3 opacity-50"></i>
                    <p class="mb-0"><?= lang('Hr.noTrainingsThisMonth') ?></p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th><?= lang('Hr.training') ?></th>
                                <th><?= lang('Hr.date') ?></th>
                                <th><?= lang('Hr.type') ?></th>
                                <th><?= lang('Hr.target') ?></th>
                                <th><?= lang('Hr.duration') ?></th>
                                <th><?= lang('Hr.cost') ?></th>
                                <th><?= lang('Hr.status') ?></th>
                                <th><?= lang('Hr.actions') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($scheduledThisMonth as $t): ?>
                            <tr>
                                <td><strong><?= esc($t->name) ?></strong></td>
                                <td>
                                    <?= date('M d, Y', strtotime($t->start_date)) ?>
                                    <?php if (!empty($t->end_date) && $t->end_date !== '0000-00-00' && $t->end_date !== $t->start_date): ?>
                                        <br><small class="text-muted">→ <?= date('M d, Y', strtotime($t->end_date)) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td> <?= ucfirst($t->type) ?></td>
                                <td>
                                    <?php if ($t->type === 'user'): ?>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar avatar-xs rounded-circle bg-primary text-white">
                                                <?= substr($t->employee_name ?? '??', 0, 2) ?>
                                            </div>
                                            <span><?= esc($t->employee_name) ?></span>
                                        </div>
                                    <?php elseif ($t->type === 'branch'): ?>
                                        <?= lang('Hr.branch') ?>: <strong><?= esc($t->branch_name ?? 'All') ?></strong>
                                    <?php elseif ($t->type === 'department'): ?>
                                        <?= lang('Hr.dept') ?>: <strong><?= esc($t->department_name ?? '—') ?></strong>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                        $start = strtotime($t->start_date);
                                        $end = strtotime($t->end_date);
                                        // Calculate day difference (+1 to include both start & end dates)
                                        $days = round(($end - $start) / 86400) + 1;
                                    ?>
                                    <?= $days ?> <?= lang('Hr.days') ?>
                                </td>
                                <td><?= $t->estimated_cost ?></td>
                                <td>
                                    <?php
                                        $status = strtolower($t->status);
                                        // Badge colors based on status
                                        switch ($status) {
                                            case 'rejected':
                                                $badgeClass = 'bg-danger'; // red
                                                break;
                                            case 'draft':
                                                $badgeClass = 'bg-secondary'; // gray
                                                break;
                                            case 'completed':
                                            case 'schedule':
                                            case 'scheduled':
                                                $badgeClass = 'bg-success'; // green
                                                break;
                                            case 'ceo pending':
                                            case 'ceo_pending':
                                            case 'ceopending':
                                                $badgeClass = 'bg-purple'; // custom purple class (added below)
                                                break;
                                            case 'pending':
                                            default:
                                                $badgeClass = 'bg-warning text-dark'; // yellow
                                                break;
                                        }
                                    ?>
                                    <span class="badge <?= $badgeClass ?>">
                                        <?= ucfirst($t->status) ?>
                                    </span>
                                </td>
                                <td>
                                    <button class="btn btn-light btn-sm dropdown-toggle"
                                            type="button"
                                            id="actionsDropdown<?= $t->hash_id ?>"
                                            data-bs-toggle="dropdown"
                                            aria-expanded="false">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="actionsDropdown<?= $t->hash_id ?>">
                                        <!-- Request Show -->
                                        <li>
                                            <a class="dropdown-item"
                                            href="<?= $adminLink . 'requestShow/' . esc($t->hash_id) ?>">
                                                <i class="fas fa-eye me-2"></i>
                                                <?= lang('Hr.show') ?>
                                            </a>
                                        </li>
                                       
                                        <?php if($t->status == 'pending'): ?>
                                            <li><hr class="dropdown-divider"></li>
                                            <!-- Schedule -->
                                            <li>
                                                <a class="dropdown-item"
                                                    href="<?= $adminLink .'traningSchedule/'. esc($t->hash_id) ?>">
                                                    <i class="fa-solid fa-calendar-check me-2"></i> <?= lang('Hr.schedule') ?>
                                                </a>
                                            </li>
                                            <!-- Back to Draft -->
                                            <li>
                                                <a class="dropdown-item text-success"
                                                    href="#"
                                                    hx-get="<?= $adminLink . 'backTodraft/' . esc($t->hash_id) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <i class="fa-solid fa-rotate-left me-2"></i> <?= lang('Hr.backToDraft') ?>
                                                </a>
                                            </li>
                                            <!-- Reject -->
                                            <li>
                                                <a class="dropdown-item text-danger"
                                                    href="#"
                                                    hx-get="<?= $adminLink . 'rejectTrainingForm/' . esc($t->hash_id) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <i class="fa-solid fa-xmark me-2"></i> <?= lang('Hr.reject') ?>
                                                </a>
                                            </li>
                                        <?php endif ?>
                                        <?php if($t->status == 'scheduled'): ?>
                                            <li>
                                                <a class="dropdown-item"
                                                    href="<?= $adminLink . 'viewSchedule/' . esc($t->hash_id) ?>">
                                                    <i class="fa-solid fa-calendar me-2"></i> <?= lang('Hr.completed') ?>
                                                </a>
                                            </li>
                                            <!-- Reschedule -->
                                            <li>
                                                <a class="dropdown-item text-success"
                                                    href="<?= $adminLink . 'reSchedule/' . esc($t->hash_id) ?>">
                                                    <i class="fa-solid fa-calendar-plus me-2"></i> <?= lang('Hr.reschedule') ?>
                                                </a>
                                            </li>
                                        <?php endif ?>
                                    </ul>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</x-admin-box>

<!-- Calendar -->
<x-admin-box class="mt-4">
    <h5 class="mb-3"><?= lang('Hr.trainingScheduleCalendar') ?></h5>
    <div id="tna-calendar"></div>
</x-admin-box>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    lucide.createIcons();

    // Use events passed from controller (best practice)
    const calendarEvents = <?= $calendarEvents ?>;

    const calendar = new FullCalendar.Calendar(document.getElementById('tna-calendar'), {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,listMonth'
        },
        height: 'auto',
        events: calendarEvents,
        eventDidMount: function(info) {
            const title = info.event.title;
            const type = info.event.className || '';
            const label = type.includes('branch') ? 'Branch' : type.includes('department') ? 'Department' : 'Individual';
            info.el.title = `${label}: ${title}`;
        }
    });
    calendar.render();

    flatpickr('.flatpickr', {
        dateFormat: 'Y-m-d',
    });

    // Initialize DataTables
    const tables = {
        branch: $('#branch-table').DataTable({
            searching: true,
            dom: 'lrtip',
            responsive: true,
            autoWidth: false,
            paging: true,
            info: false
        }),
        department: $('#department-table').DataTable({
            searching: true,
            dom: 'lrtip',
            responsive: true,
            autoWidth: false,
            paging: true,
            info: false
        }),
        user: $('#user-table').DataTable({
            searching: true,
            dom: 'lrtip',
            responsive: true,
            autoWidth: false,
            paging: true,
            info: false
        })
    };

    // Branch Events
    $('#branch-search').on('keyup', function() {
        tables.branch.search(this.value).draw();
    });

    let branchDateFilter = null;
    function updateBranchDateFilter() {
        const start = $('#branch-start-date').val();
        const end = $('#branch-end-date').val();

        if (branchDateFilter) {
            const index = $.fn.dataTable.ext.search.indexOf(branchDateFilter);
            if (index !== -1) $.fn.dataTable.ext.search.splice(index, 1);
        }

        if (start || end) {
            branchDateFilter = function(settings, data, dataIndex) {
                if (settings.nTable.id !== 'branch-table') return true;
                const dateStr = data[3];
                if (!dateStr) return true;
                const dateParts = dateStr.match(/(\w{3}) (\d{2}), (\d{4})/);
                if (!dateParts) return true;
                const month = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'].indexOf(dateParts[1]);
                const day = parseInt(dateParts[2], 10);
                const year = parseInt(dateParts[3], 10);
                const date = new Date(year, month, day);
                const startDate = start ? new Date(start) : null;
                const endDate = end ? new Date(end) : null;
                if (startDate && date < startDate) return false;
                if (endDate && date > endDate) return false;
                return true;
            };
            $.fn.dataTable.ext.search.push(branchDateFilter);
        } else {
            branchDateFilter = null;
        }
        tables.branch.draw();
    }
    $('#branch-start-date, #branch-end-date').on('change', updateBranchDateFilter);

    $('#branch-filter-toggle').on('click', function(event) {
        event.stopPropagation();
        $('#branch-filter-panel').toggleClass('d-none');
    });

    $('#branch-clear-filters').on('click', function() {
        $('#branch-start-date').val('');
        $('#branch-end-date').val('');
        updateBranchDateFilter();
        $('#branch-filter-panel').addClass('d-none');
    });

    // Department Events
    $('#department-search').on('keyup', function() {
        tables.department.search(this.value).draw();
    });

    let departmentDateFilter = null;
    function updateDepartmentDateFilter() {
        const start = $('#department-start-date').val();
        const end = $('#department-end-date').val();

        if (departmentDateFilter) {
            const index = $.fn.dataTable.ext.search.indexOf(departmentDateFilter);
            if (index !== -1) $.fn.dataTable.ext.search.splice(index, 1);
        }

        if (start || end) {
            departmentDateFilter = function(settings, data, dataIndex) {
                if (settings.nTable.id !== 'department-table') return true;
                const dateStr = data[3];
                if (!dateStr) return true;
                const dateParts = dateStr.match(/(\w{3}) (\d{2}), (\d{4})/);
                if (!dateParts) return true;
                const month = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'].indexOf(dateParts[1]);
                const day = parseInt(dateParts[2], 10);
                const year = parseInt(dateParts[3], 10);
                const date = new Date(year, month, day);
                const startDate = start ? new Date(start) : null;
                const endDate = end ? new Date(end) : null;
                if (startDate && date < startDate) return false;
                if (endDate && date > endDate) return false;
                return true;
            };
            $.fn.dataTable.ext.search.push(departmentDateFilter);
        } else {
            departmentDateFilter = null;
        }
        tables.department.draw();
    }
    $('#department-start-date, #department-end-date').on('change', updateDepartmentDateFilter);

    $('#department-filter-toggle').on('click', function(event) {
        event.stopPropagation();
        $('#department-filter-panel').toggleClass('d-none');
    });

    $('#department-clear-filters').on('click', function() {
        $('#department-start-date').val('');
        $('#department-end-date').val('');
        updateDepartmentDateFilter();
        $('#department-filter-panel').addClass('d-none');
    });

    // User (Individual) Events
    $('#user-search').on('keyup', function() {
        tables.user.search(this.value).draw();
    });

    $('#user-job-title').on('keyup', function() {
        tables.user.column(5).search(this.value).draw();
    });

    $('#user-job-grade').on('keyup', function() {
        tables.user.column(6).search(this.value).draw();
    });

    let userDateFilter = null;
    function updateUserDateFilter() {
        const start = $('#user-start-date').val();
        const end = $('#user-end-date').val();

        if (userDateFilter) {
            const index = $.fn.dataTable.ext.search.indexOf(userDateFilter);
            if (index !== -1) $.fn.dataTable.ext.search.splice(index, 1);
        }

        if (start || end) {
            userDateFilter = function(settings, data, dataIndex) {
                if (settings.nTable.id !== 'user-table') return true;
                const dateStr = data[2];
                if (!dateStr) return true;
                const dateParts = dateStr.match(/(\w{3}) (\d{2}), (\d{4})/);
                if (!dateParts) return true;
                const month = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'].indexOf(dateParts[1]);
                const day = parseInt(dateParts[2], 10);
                const year = parseInt(dateParts[3], 10);
                const date = new Date(year, month, day);
                const startDate = start ? new Date(start) : null;
                const endDate = end ? new Date(end) : null;
                if (startDate && date < startDate) return false;
                if (endDate && date > endDate) return false;
                return true;
            };
            $.fn.dataTable.ext.search.push(userDateFilter);
        } else {
            userDateFilter = null;
        }
        tables.user.draw();
    }
    $('#user-start-date, #user-end-date').on('change', updateUserDateFilter);

    $('#user-filter-toggle').on('click', function(event) {
        event.stopPropagation();
        $('#user-filter-panel').toggleClass('d-none');
    });

    $('#user-clear-filters').on('click', function() {
        $('#user-job-title').val('');
        $('#user-job-grade').val('');
        $('#user-start-date').val('');
        $('#user-end-date').val('');
        tables.user.columns().search('').draw();
        updateUserDateFilter();
        $('#user-filter-panel').addClass('d-none');
    });

    // Close filter panels on outside click
    $(window).on('click', function(event) {
        const panels = [$('#branch-filter-panel'), $('#department-filter-panel'), $('#user-filter-panel')];
        const toggles = [$('#branch-filter-toggle'), $('#department-filter-toggle'), $('#user-filter-toggle')];
        panels.forEach((panel, index) => {
            const isClickInsidePanel = panel.is(event.target) || panel.has(event.target).length > 0;
            const isClickOnToggle = toggles[index].is(event.target) || toggles[index].has(event.target).length > 0;
            if (!panel.hasClass('d-none') && !isClickInsidePanel && !isClickOnToggle) {
                panel.addClass('d-none');
            }
        });
    });

    // Resize calendar on tab change
    document.querySelectorAll('#tnaTabs button[data-bs-toggle="tab"]').forEach(tab => {
        tab.addEventListener('shown.bs.tab', () => calendar.updateSize());
    });
});
</script>
<?php $this->endSection() ?>