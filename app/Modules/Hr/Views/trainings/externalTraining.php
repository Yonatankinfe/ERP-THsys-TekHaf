<?php $this->extend('master') ?>

<?php $this->section('styles') ?>
<style>
    :root {
        --card-hover-transform: translateY(-4px);
        --card-hover-shadow: 0 12px 24px rgba(0,0,0,0.12);
    }
    .stats-card {
        transition: all 0.3s ease;
        border-radius: 16px;
        overflow: hidden;
        background: #fff;
        border: none;
    }
    .stats-card:hover {
        transform: var(--card-hover-transform);
        box-shadow: var(--card-hover-shadow);
    }
    .icon-wrapper {
        width: 56px;
        height: 56px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .stats-card h3 {
        font-size: 2.2rem;
        font-weight: 700;
    }
</style>
<?php $this->endSection() ?>

<?php $this->section('main') ?>
<x-page-head>
    <div class="row align-items-center">
        <div class="col">
            <a href="<?= $adminLink ?>" class="text-decoration-none text-secondary small mb-2 d-inline-block">
                <i class="fas fa-arrow-left me-1"></i> <?= lang('Hr.backToTraining') ?>
            </a>
            <h2 class="mb-0"><?= lang('Hr.ceoPendingExternal') ?></h2>
            <p class="text-muted mb-0"><?= lang('Hr.ceoPendingDesc') ?></p>
        </div>
    </div>
</x-page-head>

<!-- Stats Cards -->
<div class="row g-4 mb-5">
    <!-- This Week -->
    <div class="col-xl-3 col-md-6">
        <div class="card stats-card h-100 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-2 fw-medium"><?= lang('Hr.thisWeek') ?></p>
                        <h3 class="mb-0 text-primary"><?= $thisWeekCount ?></h3>
                        <small class="text-primary"><i class="fas fa-calendar-week me-1"></i> <?= lang('Hr.newRequests') ?></small>
                    </div>
                    <div class="icon-wrapper bg-primary bg-gradient text-white">
                        <i data-lucide="calendar-days"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- This Month -->
    <div class="col-xl-3 col-md-6">
        <div class="card stats-card h-100 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-2 fw-medium"><?= lang('Hr.thisMonth') ?></p>
                        <h3 class="mb-0 text-info"><?= $thisMonthCount ?></h3>
                        <small class="text-info"><i class="fas fa-calendar-alt me-1"></i> <?= lang('Hr.newRequests') ?></small>
                    </div>
                    <div class="icon-wrapper bg-info bg-gradient text-white">
                        <i data-lucide="calendar-range"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- This Year -->
    <div class="col-xl-3 col-md-6">
        <div class="card stats-card h-100 shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-2 fw-medium"><?= lang('Hr.thisYear') ?></p>
                        <h3 class="mb-0 text-success"><?= $thisYearCount ?></h3>
                        <small class="text-success"><i class="fas fa-calendar-check me-1"></i> <?= lang('Hr.newRequests') ?></small>
                    </div>
                    <div class="icon-wrapper bg-success bg-gradient text-white">
                        <i data-lucide="calendar-search"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total CEO Pending (Highlighted) -->
    <div class="col-xl-3 col-md-6">
        <div class="card stats-card h-100 shadow-sm border-warning border-2">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-2 fw-medium"><?= lang('Hr.totalPending') ?></p>
                        <h3 class="mb-0 text-warning fw-bold"><?= $totalPending ?></h3>
                        <small class="text-warning fw-bold"><i class="fas fa-exclamation-triangle me-1"></i> <?= lang('Hr.awaitingCEOApproval') ?></small>
                    </div>
                    <div class="icon-wrapper bg-warning bg-gradient text-white">
                        <i data-lucide="alert-circle"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<x-admin-box>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="mb-0"><?= lang('Hr.ceoPendingRequests') ?></h5>
        <div class="input-group w-25">
            <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
            <input type="search" id="table-search" class="form-control border-start-0" placeholder="<?= lang('Hr.search') ?>...">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle" id="pending-table" style="width:100%">
            <thead class="bg-light">
                <tr>
                    <th><?= lang('Hr.courseName') ?></th>
                    <th><?= lang('Hr.requestedOn') ?></th>
                    <th class="text-end"><?= lang('Hr.actions') ?></th>
                </tr>
            </thead>
            <tbody>

                    <?php foreach ($training as $req): ?>
                        <tr>
                            <td class="fw-medium"><?= esc($req->course_name ?? $req->name) ?></td>
                            <td><?= date('d M Y', strtotime($req->created_at ?? $req->request_date)) ?></td>
                            
                            <td class="text-end">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item" href="<?= $adminLink . 'requestShow/' . $req->hash_id ?>">
                                                <i class="fas fa-eye me-2"></i> <?= lang('Hr.show') ?>
                                            </a>
                                        </li>

                                        <li>
                                            <li><hr class="dropdown-divider"></li>
                                            <a class="dropdown-item text-success"
                                                hx-get="<?= $adminLink . 'externalTrainingApproveFrom/' . $req->hash_id ?>"
                                                hx-target="#modals-container"
                                                hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <i class="fas fa-check me-2"></i> <?= lang('Hr.approve') ?>
                                            </a>
                                        </li>
                                         <!-- Back to Draft -->
                                        <li>
                                            <li><hr class="dropdown-divider"></li>
                                            <a class="dropdown-item text-success"
                                                href="#"
                                                hx-get="<?= $adminLink . 'backTodraft/' . esc($req->hash_id) ?>"
                                                hx-target="#modals-container"
                                                hx-trigger="click"
                                                hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <i class="fa-solid fa-rotate-left me-2"></i> <?= lang('Hr.backToDraft') ?>
                                            </a>
                                        </li>

                                        <!-- Reject -->
                                        <li>
                                            <li><hr class="dropdown-divider"></li>
                                            <a class="dropdown-item text-danger"
                                                href="#"
                                                hx-get="<?= $adminLink . 'rejectTrainingForm/' . esc($req->hash_id) ?>"
                                                hx-target="#modals-container"
                                                hx-trigger="click"
                                                hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <i class="fa-solid fa-xmark me-2"></i> <?= lang('Hr.reject') ?>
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
</x-admin-box>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        lucide.createIcons();

        const table = $('#pending-table').DataTable({
            responsive: true,
            pageLength: 15,
            dom: 'rtip',
            language: {
                emptyTable: "<?= lang('Hr.noCeoRequests') ?>"
            }
        });

        $('#table-search').on('keyup', function () {
            table.search(this.value).draw();
        });
    });
</script>
<?php $this->endSection() ?>