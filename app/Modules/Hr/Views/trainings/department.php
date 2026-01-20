<?php $this->extend('master') ?>

<?php $this->section('styles') ?>
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
<style>
    :root {
        --card-hover-transform: translateY(-4px);
        --card-hover-shadow: 0 12px 24px rgba(0,0,0,0.1);
    }
    .stats-card {
        transition: all 0.3s ease;
        border-radius: 16px;
        overflow: hidden;
        background: #fff;
    }
    .stats-card:hover {
        transform: var(--card-hover-transform);
        box-shadow: var(--card-hover-shadow);
    }
    .stats-card .icon-wrapper {
        width: 56px; height: 56px; border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.12);
    }
    .nav-underline .nav-link { color: #6c757d; font-weight: 500; padding-bottom: 1rem; }
    .nav-underline .nav-link.active { color: var(--bs-primary); font-weight: 600; border-bottom: 3px solid var(--bs-primary); }
    .fc-event { cursor: pointer; font-size: 0.85rem; border-radius: 6px; padding: 2px 6px; }
</style>
<?php $this->endSection() ?>

<?php $this->section('main') ?>
<x-page-head>
    <div class="row align-items-center mb-4">
        <div class="col">
            <a href="<?= site_url(ADMIN_AREA . '/hr/trainings') ?>" class="text-decoration-none text-secondary small mb-2 d-inline-block">
                <i class="fas fa-arrow-left me-1"></i> <?= lang('Hr.backToAllTrainings') ?>
            </a>
            <h2 class="mb-0 fw-bold">
                <i class="fas fa-building me-2 text-primary"></i>
                <?= esc($department->name) ?> <?= lang('Hr.department') ?>
            </h2>
            <p class="text-muted"><?= lang('Hr.departmentOverview') ?></p>
        </div>
        <div class="col-auto">
             <a href="<?= $adminLink . 'requestFormDepartment/'. $deptHead->hash_id  ?>"
                       class="d-inline-flex align-items-center btn btn-success px-4 py-2 rounded-pill shadow-sm">
                    <i data-lucide="users" class="me-2" style="width:18px"></i>
                    <?= lang('Hr.requestForDepartment') ?>
                </a>
        </div>
    </div>
</x-page-head>

<!-- Stats Cards -->
<div class="row g-4 mb-5">
    <div class="col-md-4">
        <div class="card stats-card h-100 border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-2 fw-medium"><?= lang('Hr.scheduled') ?></p>
                        <h3 class="mb-0"><?= $scheduledCount ?></h3>
                    </div>
                    <div class="icon-wrapper bg-success bg-gradient text-white">
                        <i data-lucide="calendar-check"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stats-card h-100 border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-2 fw-medium"><?= lang('Hr.pendingRequests') ?></p>
                        <h3 class="mb-0"><?= $requestedCount ?></h3>
                    </div>
                    <div class="icon-wrapper bg-warning bg-gradient text-white">
                        <i data-lucide="clock"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stats-card h-100 border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-2 fw-medium"><?= lang('Hr.completed') ?></p>
                        <h3 class="mb-0"><?= $completedCount ?></h3>
                    </div>
                    <div class="icon-wrapper bg-primary bg-gradient text-white">
                        <i data-lucide="award"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<x-admin-box>
    <ul class="nav nav-underline mb-4" id="deptTabs">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#calendar-tab">
                <i data-lucide="calendar"></i> <?= lang('Hr.calendar') ?>
            </button>
        </li>
        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#requests-tab">
                <i data-lucide="inbox"></i> <?= lang('Hr.requests') ?>
                <?php if ($requestedCount > 0): ?>
                    <span class="badge bg-warning text-dark ms-2"><?= $requestedCount ?></span>
                <?php endif; ?>
            </button>
        </li>
    </ul>

    <div class="tab-content">
        <!-- Calendar Tab -->
        <div class="tab-pane fade show active" id="calendar-tab">
            <div id="calendar"></div>
        </div>

        <!-- Requests Tab -->
        <!-- Requests Tab -->
        <div class="tab-pane fade" id="requests-tab">
            <div class="table-responsive">
                <table class="table table-hover" id="requestsTable">
                    <thead class="bg-light">
                        <tr>
                            <th><?= lang('Hr.course') ?></th>
                            <th><?= lang('Hr.requestedBy') ?></th>
                            <th><?= lang('Hr.date') ?></th>
                            <th><?= lang('Hr.status') ?></th>
                            <th><?= lang('Hr.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($pendingRequests)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <?= lang('Hr.noPendingRequests') ?>
                                </td>
                            </tr>
                        <?php else: foreach ($pendingRequests as $req): ?>
                            <tr>
                                <td>
                                    <a href="<?= $adminLink . 'requestShow/' . esc($req->hash_id) ?>">
                                        <strong><?= esc($req->name) ?></strong>
                                    </a>
                                </td>
                                <td><?= esc($req->first_name . ' ' . $req->last_name) ?></td>
                                <td><?= date('M d, Y', strtotime($req->request_date)) ?></td>
                                    <?php
                                            $statusClasses = [
                                                'approved'  => 'bg-success',
                                                'rejected'  => 'bg-danger',
                                                'scheduled' => 'bg-info',
                                                'draft'     => 'bg-secondary',
                                                'pending'   => 'bg-warning text-dark'
                                            ];

                                            $badgeClass = $statusClasses[$req->status] ?? 'bg-secondary';
                                        ?>
                                        <td class="px-4 py-3">
                                            <span class="badge <?= $badgeClass ?> text-capitalize">
                                                <?= lang('Hr.' . $req->status) ?? ucfirst($req->status) ?>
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
                                                    href="<?= $adminLink .'requestEdit/'. esc($req->hash_id) ?>">
                                                    <i class="fas fa-pencil-alt me-2"></i>
                                                        <?= lang('Hr.edit') ?>
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <!-- request -->
                                                <li>
                                                    <a class="dropdown-item text-success"
                                                        href="#"
                                                        hx-get="<?= $adminLink . 'requestTrainingDepartment/' . esc($req->hash_id) ?>"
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
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-admin-box>
<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        lucide.createIcons();

        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek'
            },
            events: <?= $calendarEvents ?>,
            eventClick: function(info) {
                window.location = info.event.url;
                info.jsEvent.preventDefault();
            }
        });
        calendar.render();

        // Re-render when tab is shown
        document.querySelector('[data-bs-target="#calendar-tab"]').addEventListener('shown.bs.tab', function () {
            calendar.render();
            calendar.updateSize();
        });
    });
</script>
<?php $this->endSection() ?>