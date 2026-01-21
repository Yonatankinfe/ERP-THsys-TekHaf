<?php $this->extend('master') ?>

<!-- Include FullCalendar CSS (CDN for demonstration, strictly recommended to host locally in production) -->
<?php $this->section('styles') ?>
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
<style>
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

    /* Calendar Customization */
    #calendar {
        font-family: inherit;
    }
    .fc-toolbar-title {
        font-size: 1.25rem !important;
        font-weight: 600;
    }
    .fc-button-primary {
        background-color: var(--bs-primary) !important;
        border-color: var(--bs-primary) !important;
    }
    .fc-event {
        cursor: pointer;
        border: none;
        padding: 2px 4px;
        font-size: 0.85rem;
        border-radius: 4px;
    }
    
    /* Tabs Styling */
    .nav-underline .nav-link {
        color: #6c757d;
        font-weight: 500;
        padding-bottom: 1rem;
    }
    .nav-underline .nav-link.active {
        color: var(--bs-primary);
        font-weight: 600;
    }
    .nav-underline .nav-link:hover {
        color: var(--bs-primary);
    }
</style>
<?php $this->endSection() ?>

<?php $this->section('main') ?>
<x-page-head>
    <div class="row align-items-center">
        <div class="col">
            <h2 class="mb-0"><?= lang('Hr.trainingTitle') ?></h2>
            <p class="text-muted mb-0 fs-7"></p>
        </div>
        <div class="col-auto">
    <div class="btn-group flex-wrap" role="group">
            <!-- Department Head -->
                <?php if ($isDepartmentHead ?? false): ?>
                    <a 
                        href="<?= $adminLink . 'department/' . $deptHead->hash_id ?>"
                        class="btn btn-outline-primary d-flex align-items-center gap-2">
                        <i data-lucide="users" class="w-4 h-4"></i>
                        <?= lang('Hr.department') ?>
                    </a>
                <?php endif; ?>

                <!-- External Training (CEO/Admin) -->
                <?php if (auth()->user()->inGroup('superadmin') || 
                        auth()->user()->inGroup('admin') || 
                        auth()->user()->inGroup('ceo')): ?>
                    <a 
                        href="<?= $adminLink . 'externalTraining' ?>"
                        class="btn btn-outline-primary d-flex align-items-center gap-2">
                        <i data-lucide="presentation" class="w-4 h-4"></i>
                        <?= lang('Hr.externalTraining') ?>
                    </a>
                <?php endif; ?>

                <!-- TNA -->
                <?php if (auth()->user()->inGroup('superadmin') ||
                        auth()->user()->inGroup('admin') ||
                        auth()->user()->inGroup('ceo') ||
                        auth()->user()->inGroup('hr_manager')): ?>
                    <a 
                        href="<?= $adminLink . 'traningNeedRequest' ?>"
                        class="btn btn-outline-primary d-flex align-items-center gap-2">
                        <i data-lucide="clipboard-list" class="w-4 h-4"></i>
                        <?= lang('Hr.TNA') ?>
                    </a>
                <?php endif; ?>

                <!-- Overview -->
                <?php if (auth()->user()->inGroup('superadmin') ||
                        auth()->user()->inGroup('admin') ||
                        auth()->user()->inGroup('ceo') ||
                        auth()->user()->inGroup('hr_manager')): ?>
                    <a 
                        href="<?= $adminLink . 'overView' ?>"
                        class="btn btn-outline-primary d-flex align-items-center gap-2">
                        <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                        <?= lang('Hr.overview') ?>
                    </a>
                <?php endif; ?>

                <!-- Request Course (always visible) -->
                <button 
                    class="btn btn-outline-primary d-flex align-items-center gap-2"
                    hx-get="<?= site_url(ADMIN_AREA . '/hr/trainings/requestForm') ?>"
                    hx-target="#modals-container"
                    hx-swap="innerHTML"
                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <i data-lucide="file-plus" class="w-4 h-4"></i>
                    <?= lang('Hr.request') ?>
                </button>
    </div>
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
                        <p class="text-muted mb-2 fw-medium fs-7"><?= lang('Hr.scheduledThisWeek') ?></p>
                        <h3 class="fw-bold mb-0 text-dark"><?= $scheduledCount ?></h3>
                        <small class="text-primary fw-medium">
                            <i class="fas fa-calendar-week me-1"></i> <?= lang('Hr.upcomingSessions') ?>
                        </small>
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
                        <h3 class="fw-bold mb-0 text-dark"><?= $totalTaken ?></h3>
                        <small class="text-success fw-medium">
                            <i class="fas fa-check-double me-1"></i> <?= lang('Hr.completedThisMonth') ?>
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
    <!-- Tabs Navigation -->
    <ul class="nav nav-underline mb-4 border-bottom" id="trainingTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="scheduler-tab" data-bs-toggle="tab" data-bs-target="#scheduler" type="button" role="tab" aria-selected="true">
                <i data-lucide="calendar" class="me-2" style="width: 18px; height: 18px; vertical-align: text-bottom;"></i>
                <?= lang('Hr.scheduler') ?>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="requests-tab" data-bs-toggle="tab" data-bs-target="#requests" type="button" role="tab" aria-selected="false">
                <i data-lucide="inbox" class="me-2" style="width: 18px; height: 18px; vertical-align: text-bottom;"></i>
                <?= lang('Hr.requests') ?>
                <span class="badge bg-warning-subtle text-warning-emphasis ms-2 rounded-pill"><?= $requestedCountTab ?></span>
            </button>
        </li>
    </ul>

    <div class="tab-content" id="trainingTabContent">
        
        <!-- Tab 1: Scheduler (Calendar View) -->
        <div class="tab-pane fade show active" id="scheduler" role="tabpanel">
            <div class="row">
                <div class="col-12">
                    <style>
                        .legend-dot { width:12px; height:12px; border-radius:50%; display:inline-block; box-shadow:0 1px 2px rgba(0,0,0,0.08); }
                        .legend-item small { font-size:.85rem; }
                        .legend-dot.draft { background:#6c757d; }           /* gray */
                        .legend-dot.scheduled { background:#198754; }       /* green (bootstrap success) */
                        .legend-dot.approved { background:#198754; }        /* green */
                        .legend-dot.pending { background: #ffc107;}
                        .legend-dot.rejected { background: #ff2407ff;}
                        .legend-dot.completed { background: #0749ffff;}
                        .legend-dot.completedEX {background: purple;}      /* green */
                        @media (max-width:576px){ .legend-item small { font-size:.78rem } }
                    </style>

                    <div class="d-flex flex-wrap gap-3 align-items-center mb-3">
                        <div class="legend-item d-flex align-items-center">
                            <span class="legend-dot draft me-2"></span>
                            <small class="text-muted"><?= lang('Hr.draft') ?></small>
                        </div>

                        <div class="legend-item d-flex align-items-center">
                            <span class="legend-dot approved me-2"></span>
                            <small class="text-success"><?= lang('Hr.scheduled') ?></small>
                        </div>

                        <div class="legend-item d-flex align-items-center">
                            <span class="legend-dot completed me-2"></span>
                            <small class="text-primary"><?= lang('Hr.completed') ?></small>
                        </div>

                        <div class="legend-item d-flex align-items-center">
                            <span class="legend-dot completedEX me-2"></span>
                            <small class=""><?= lang('Hr.externalTraining') ?></small>
                        </div>

                        <div class="legend-item d-flex align-items-center">
                            <span class="legend-dot pending me-2"></span>
                            <small class=""><?= lang('Hr.pending') ?></small>
                        </div>

                        <div class="legend-item d-flex align-items-center">
                            <span class="legend-dot rejected me-2"></span>
                            <small class=""><?= lang('Hr.rejected') ?></small>
                        </div>
                    </div>
                    
                    <!-- Calendar Container -->
                    <div class="p-2">
                        <div id="calendar" style="min-height: 600px;"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 2: Requests (DataTable) -->
        <div class="tab-pane fade" id="requests" role="tabpanel">
            <div class="col-md-12 pt-2 pb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-0"><?= lang('Hr.pendingTrainingRequests') ?></h5>
                    <div class="input-group w-25">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="search" id="requests-search" class="form-control border-start-0" placeholder="Search requests...">
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle" id="requests-table" style="width:100%">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3"><?= lang('Hr.courseName') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.requester') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.requestedDate') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.status') ?></th>
                            <th class="px-4 py-3 text-end"><?= lang('Hr.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pendingRequests as $req): ?>
                            <tr>
                                <td class="px-4 py-3">
                                    <a href="<?= $adminLink . 'requestShow/' . $req->hash_id ?>" class="text-decoration-none">
                                        <?= esc($req->name) ?>
                                    </a>
                                </td>
                                <td class="px-4 py-3">
                                    <?= $req->type ?>
                                </td>
                                <td class="px-4 py-3"><?= date('M d, Y', strtotime($req->request_date)) ?></td>
                                
                                <?php
                                    $statusClasses = [
                                        'approved'  => 'bg-success',
                                        'completed' => 'bg-success',
                                        'scheduled' => 'bg-info',
                                        'rejected'  => 'bg-danger',
                                        'draft'     => 'bg-secondary',
                                        'pending'   => 'bg-warning text-dark'
                                    ];

                                    $badgeClass = $statusClasses[$req->status] ?? 'bg-secondary';
                                ?>
                                <td class="px-4 py-3">
                                    <span class="badge <?= $badgeClass ?> text-capitalize">
                                        <?= lang('Hr.' . $req->status) ?? esc($req->status) ?>
                                    </span>
                                </td>

                                <td class="text-end px-4 py-3">
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm dropdown-toggle" 
                                                type="button" 
                                                id="actionsDropdown<?= $req->hash_id ?>" 
                                                data-bs-toggle="dropdown" 
                                                aria-expanded="false">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="actionsDropdown<?= $req->hash_id ?>">
                                            <!-- Request Show -->
                                            <li>
                                                <a class="dropdown-item"
                                                href="<?= $adminLink . 'requestShow/' . esc($req->hash_id) ?>">
                                                    <i class="fas fa-eye me-2"></i>
                                                    <?= lang('Hr.show') ?>
                                                </a>
                                            </li>

                                            <?php if($req->status == 'draft'): ?>
                                                <!-- Request Edit -->
                                                 <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <a class="dropdown-item"
                                                    href="<?= $adminLink . 'requestEdit/' . esc($req->hash_id) ?>">
                                                    <i class="fas fa-pencil-alt me-2"></i>
                                                        <?= lang('Hr.edit') ?>
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <!-- Request -->
                                                <li>
                                                    <a class="dropdown-item text-success"
                                                        href="#"
                                                        hx-get="<?= $adminLink . 'requestTrainingEmployee/' . esc($req->hash_id) ?>"
                                                        hx-target="#modals-container"
                                                        hx-trigger="click"
                                                        hx-swap="innerHTML"
                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                        <i class="fas fa-check me-2"></i>
                                                        <?= lang('Hr.request') ?>
                                                    </a>
                                                </li>
                                            <?php endif ?>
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

<?php $this->section('scripts') ?>
<!-- FullCalendar JS -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>

<script>
    // Activate Lucide Icons
    lucide.createIcons();

    $(document).ready(function() {
        
        // Initialize DataTable for Requests
        const requestTable = $('#requests-table').DataTable({
            "searching": true,
            "dom": 'rtip', // Hide default search box to use our custom one
            "responsive": true,
            "pageLength": 10,
            "language": {
                "emptyTable": "No pending training requests found"
            }
        });

        // Link Custom Search Input to DataTable
        $('#requests-search').on('keyup', function() {
            requestTable.search(this.value).draw();
        });

        // Initialize FullCalendar
        // We wrap this in a function to render it properly when the tab is shown
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,listWeek'
            },
            height: 'auto',
            events: <?= $calendarEvents ?? '[]' ?>,
            eventClick: function(info) {
                alert('Training: ' + info.event.title);
            }
        });

        // Fix for FullCalendar rendering inside hidden tab
        // When the tab is clicked, ask calendar to refetch/render size
        var calendarTab = document.getElementById('scheduler-tab');
        calendarTab.addEventListener('shown.bs.tab', function (event) {
            calendar.render();
            calendar.updateSize();
        });

        // Render immediately on load since it's the active tab
        calendar.render();
    });
</script>
<?php $this->endSection() ?>