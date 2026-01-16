<?php 
use Bonfire\Users\Models\UserModel;
?>

<?php $this->extend('master') ?>
<?php $this->section('styles') ?>
<style>
    .form-group label { font-weight: bold; color: #6c757d; }
    .form-group p { margin-bottom: 0; padding: 10px; background-color: #f8f9fa; border-radius: 4px; }
    .table th { text-transform: uppercase; font-size: 0.875rem; }
</style>
<?php $this->endSection() ?>

<?php $this->section('main') ?>
<x-page-head>
    <div class="row align-items-center mb-3">
        <div class="col">
            <a href="<?= $adminLink ?>" class="text-decoration-none text-secondary small mb-2 d-inline-block">
                <i class="fas fa-arrow-left me-1"></i> Back to trainings
            </a>
            <h2 class="fw-bold mb-0"><?= esc($training->name) ?></h2>
        </div>
        <div class="col-auto d-flex gap-2">
            <?php if($training->status == 'draft'): ?>
                <?php if($training->type == 'user'): ?>
                    <button class="d-inline-flex align-items-center btn btn-primary px-4 py-2 rounded-pill"
                        href="#"
                        hx-get="<?= $adminLink . 'requestTrainingEmployee/' . esc($training->hash_id) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        Request
                    </button>
                <?php endif ?>
                <?php if($training->type == 'branch'): ?>
                    <button class="d-inline-flex align-items-center btn btn-primary px-4 py-2 rounded-pill"
                        href="#"
                        hx-get="<?= $adminLink . 'requestTrainingBranch/' . esc($training->hash_id) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        Request
                    </button>
                <?php endif ?>
                <?php if($training->type == 'department'): ?>
                    <button class="d-inline-flex align-items-center btn btn-primary px-4 py-2 rounded-pill"
                        href="#"
                        hx-get="<?= $adminLink . 'requestTrainingDepartment/' . esc($training->hash_id) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        Request
                    </button>
                <?php endif ?>
                
            <?php endif ?>
            <?php if($training->status == 'pending'): ?>

                <?php if(auth()->user()->inGroup('superadmin') ||
                            auth()->user()->inGroup('admin') ||
                            auth()->user()->inGroup('ceo') ||
                            auth()->user()->inGroup('hr_manager')): 
                ?>
                <a class="d-inline-flex align-items-center btn btn-primary px-4 py-2 rounded-pill"
                    href="<?= $adminLink . 'traningSchedule/' . esc($training->hash_id) ?>"
                    >
                    Schedule
                </a>
                <?php endif ?>
            <?php endif ?>
        </div>
    </div>
</x-page-head>

<link rel="stylesheet" href="https://code.jquery.com/ui/1.14.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.14.1/jquery-ui.js"></script>

<form method="post" action="<?= $adminLink . 'saveSchedule/' . $training->hash_id ?>" enctype="multipart/form-data" autocomplete="off">
    <?= csrf_field() ?>
<!-- Training Details -->
    <x-admin-box>
        <div class="p-4 bg-white rounded">
            <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom">
                <h5 class="fw-bold text-dark m-0 d-flex align-items-center">
                    <span class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                        <i data-lucide="book-open" style="width: 20px; height: 20px;"></i>
                    </span>
                    Training Details
                </h5>
            </div>

            <div class="row g-4">
                <div class="col-md-12">
                    <div class="d-flex">
                        <div class="me-3 text-primary mt-1">
                            <i data-lucide="clipboard-list"></i>
                        </div>
                        <div>
                            <label class="d-block text-muted small fw-bold text-uppercase mb-1">Training Name</label>
                            <h5 class="text-dark fw-bold mb-0"><?= esc($training->name) ?></h5>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="d-flex align-items-start">
                        <div class="me-3 text-secondary opacity-75">
                            <i data-lucide="calendar-plus"></i>
                        </div>
                        <div>
                            <label class="d-block text-muted small fw-bold text-uppercase mb-1">Start Date</label>
                            <span class="fw-semibold text-dark"><?= esc($training->start_date) ?></span>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="d-flex align-items-start">
                        <div class="me-3 text-secondary opacity-75">
                            <i data-lucide="calendar-check"></i>
                        </div>
                        <div>
                            <label class="d-block text-muted small fw-bold text-uppercase mb-1">End Date</label>
                            <span class="fw-semibold text-dark"><?= esc($training->end_date) ?></span>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="d-flex align-items-start">
                        <div class="me-3 text-secondary opacity-75">
                            <i data-lucide="clock"></i>
                        </div>
                        <div>
                            <label class="d-block text-muted small fw-bold text-uppercase mb-1">Request Date</label>
                            <span class="fw-semibold text-dark"><?= esc($training->request_date) ?></span>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="d-flex align-items-start">
                        <div class="me-3 text-secondary opacity-75">
                            <i data-lucide="activity"></i>
                        </div>
                        <div>
                            <label class="d-block text-muted small fw-bold text-uppercase mb-1">Status</label>
                            <?php 
                                $status = strtolower($training->status ?? '');
                                switch ($status) {
                                    case 'approved':
                                        $statusClass = 'bg-success';
                                        break;
                                    case 'scheduled':
                                        $statusClass = 'bg-success';
                                        break;
                                    case 'pending':
                                        $statusClass = 'bg-warning text-dark';
                                        break;
                                    case 'ceo_pending':
                                        $statusClass = 'bg-warning text-dark';
                                        break;
                                    case 'rejected':
                                        $statusClass = 'bg-danger';
                                        break;
                                    default:
                                        $statusClass = 'bg-secondary';
                                }
                            ?>
                            <span class="badge <?= $statusClass ?> rounded-pill px-3 py-2">
                                <?= esc($training->status) ?>
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-12"><hr class="text-muted opacity-25"></div>

                <div class="col-md-6">
                    <div class="d-flex align-items-start">
                        <div class="me-3 text-primary opacity-75">
                            <i data-lucide="compass"></i>
                        </div>
                        <div>
                            <label class="d-block text-muted small fw-bold text-uppercase mb-1">Learning Strategy</label>
                            <p class="mb-0 text-dark"><?= esc($training->learning_strategy) ?></p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="d-flex align-items-start">
                        <div class="me-3 text-primary opacity-75">
                            <i data-lucide="map"></i>
                        </div>
                        <div>
                            <label class="d-block text-muted small fw-bold text-uppercase mb-1">Plan</label>
                            <p class="mb-0 text-dark"><?= esc($training->plan) ?></p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="d-flex align-items-start">
                        <div class="me-3 text-primary opacity-75">
                            <i data-lucide="tag"></i>
                        </div>
                        <div>
                            <label class="d-block text-muted small fw-bold text-uppercase mb-1">Type</label>
                            <p class="mb-0 text-dark"><?= esc($training->type) ?></p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="d-flex align-items-start">
                        <div class="me-3 text-primary opacity-75">
                            <i data-lucide="layers"></i>
                        </div>
                        <div>
                            <label class="d-block text-muted small fw-bold text-uppercase mb-1">Mode</label>
                            <p class="mb-0 text-dark"><?= esc($training->mode) ?></p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="d-flex align-items-start">
                        <div class="me-3 text-primary opacity-75">
                            <i data-lucide="building-2"></i>
                        </div>
                        <div>
                            <label class="d-block text-muted small fw-bold text-uppercase mb-1">Training Provider</label>
                            <p class="mb-0 text-dark fw-medium"><?= esc($training->training_provider) ?></p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="d-flex align-items-start">
                        <div class="me-3 text-success">
                            <i data-lucide="banknote"></i>
                        </div>
                        <div>
                            <label class="d-block text-muted small fw-bold text-uppercase mb-1">Estimated Cost</label>
                            <p class="mb-0 text-dark fw-bold fs-5 font-monospace"><?= esc($training->estimated_cost) ?></p>
                        </div>
                    </div>
                </div>

                <div class="col-12 mt-4">
                    <div class="bg-light p-4 rounded border-start border-4 border-primary">
                        <div class="d-flex align-items-center mb-2">
                            <i data-lucide="align-left" class="me-2 text-primary" style="width: 18px"></i>
                            <label class="fw-bold text-dark mb-0">Justification</label>
                        </div>
                        <p class="mb-0 text-secondary" style="line-height: 1.6;">
                            <?= esc($training->justification) ?>
                        </p>
                    </div>
                </div>
                
            </div>
        </div>
    </x-admin-box>

<x-admin-box>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold text-dark mb-0">
            <i data-lucide="users" class="me-2"></i>
            Attendance List (<?= count($attendees) ?>)
        </h5>
        
    </div>

    <?php if (empty($attendees)): ?>
        <div class="text-center py-5 text-muted">
            <i data-lucide="user-x" style="width: 60px; height: 60px;" class="mb-3 opacity-50"></i>
            <p class="mb-0">No employees assigned to this training yet.</p>
        </div>
    <?php else: ?>
        <form id="attendance-form">
            <?= csrf_field() ?>
            <input type="hidden" name="training_hash" value="<?= $training->hash_id ?>">

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Employee</th>
                            <th>Employee Code</th>
                            <th>Department</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($attendees as $index => $attendee): ?>
                        <?php 
                            $fullName = trim("{$attendee->first_name} {$attendee->last_name}");
                            $isPresent = !empty($attendee->present);
                        ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm rounded-circle bg-light text-dark me-3 fw-bold">
                                        <?= substr($fullName, 0, 2) ?>
                                    </div>
                                    <div>
                                        <div class="fw-semibold"><?= esc($fullName) ?></div>
                                    </div>
                                </div>
                            </td>
                            <td><?= esc($attendee->employee_code ?? '—') ?></td>
                            <td><?= esc($attendee->department_name ?? '—') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </form>
    <?php endif; ?>
</x-admin-box>

<!-- Attachments -->
<x-admin-box>
    <?php
    $visible_attachments = [];
    $is_restricted_user = auth()->user()->inGroup('superadmin', 'admin', 'ceo', 'hr_manager');
    foreach ($attachments as $attachment) {
        if (strpos($attachment->document_number, 'TR-TD-') !== 0 || $is_restricted_user) {
            $visible_attachments[] = $attachment;
        }
    }
    ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold text-dark mb-0">
            <i data-lucide="paperclip" class="me-2"></i>
            Attachments (<?= count($visible_attachments) ?>)
        </h5>
    </div>

    <?php if (empty($visible_attachments)): ?>
        <div class="text-center py-5 text-muted">
            <i data-lucide="file-x" style="width: 60px; height: 60px;" class="mb-3 opacity-50"></i>
            <p class="mb-0">No attachments for this training.</p>
        </div>
    <?php else: ?>
        <?php foreach ($visible_attachments as $attachment): ?>
            <div class="alert alert-info d-flex justify-content-between align-items-center mb-3">
                <div>
                    <i data-lucide="file-text" class="me-1 text-primary"></i>
                    <strong>Document:</strong> <?= esc($attachment->document_number) ?> <!--( esc($attachment->document_type) ) -->
                    <small class="text-muted d-block">File: <?= esc(basename($attachment->path)) ?></small>
                </div>
                <a href="<?= base_url($attachment->path) ?>" target="_blank" class="btn btn-outline-primary rounded-pill btn-sm">
                    <i data-lucide="eye" class="me-1"></i>View
                </a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</x-admin-box>

<x-admin-box>




<?php $this->endSection() ?>
<?php $this->section('scripts') ?>
<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
</script>
   
<?php $this->endSection() ?>