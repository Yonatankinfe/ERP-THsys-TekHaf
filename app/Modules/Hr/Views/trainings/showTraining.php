<?php 
use Bonfire\Users\Models\UserModel;
$user = new UserModel();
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
                <i class="fas fa-arrow-left me-1"></i> <?= lang('Hr.backToTrainings') ?>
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
                        <?= lang('Hr.request') ?>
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
                        <?= lang('Hr.request') ?>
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
                    <?= lang('Hr.schedule') ?>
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
                    <?= lang('Hr.trainingDetails') ?>
                </h5>
            </div>

            <div class="row g-4">
                <div class="col-md-12">
                    <div class="d-flex">
                        <div class="me-3 text-primary mt-1">
                            <i data-lucide="clipboard-list"></i>
                        </div>
                        <div>
                            <label class="d-block text-muted small fw-bold text-uppercase mb-1"><?= lang('Hr.name') ?></label>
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
                            <label class="d-block text-muted small fw-bold text-uppercase mb-1"><?= lang('Hr.startDate') ?></label>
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
                            <label class="d-block text-muted small fw-bold text-uppercase mb-1"><?= lang('Hr.endDate') ?></label>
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
                            <label class="d-block text-muted small fw-bold text-uppercase mb-1"><?= lang('Hr.requestDate') ?></label>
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
                            <label class="d-block text-muted small fw-bold text-uppercase mb-1"><?= lang('Hr.status') ?></label>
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
                                <?= lang('Hr.' . $status) ?? esc($training->status) ?>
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
                            <label class="d-block text-muted small fw-bold text-uppercase mb-1"><?= lang('Hr.learningStrategy') ?></label>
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
                            <label class="d-block text-muted small fw-bold text-uppercase mb-1"><?= lang('Hr.plan') ?></label>
                            <?php
                                $planText = str_replace('_', ' ', $training->plan);
                                $planText = ucfirst($planText);
                            ?>
                            <p class="mb-0 text-dark"><?= esc($planText) ?></p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="d-flex align-items-start">
                        <div class="me-3 text-primary opacity-75">
                            <i data-lucide="tag"></i>
                        </div>
                        <div>
                            <label class="d-block text-muted small fw-bold text-uppercase mb-1"><?= lang('Hr.type') ?></label>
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
                            <label class="d-block text-muted small fw-bold text-uppercase mb-1"><?= lang('Hr.mode') ?></label>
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
                            <label class="d-block text-muted small fw-bold text-uppercase mb-1"><?= lang('Hr.trainingProvider') ?></label>
                            <p class="mb-0 text-dark fw-medium">
                            <?php if(!empty($training->training_provider)): ?>
                                <?= esc($training->training_provider) ?>
                            <?php endif; ?> 
                            <?php if($trainerUserID !== null && isset($trainerName)): ?>
                                <?= esc($trainerName->first_name . ' ' . $trainerName->last_name) ?>
                            <?php endif; ?>
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="d-flex align-items-start">
                        <div class="me-3 text-success">
                            <i data-lucide="banknote"></i>
                        </div>
                        <div>
                            <label class="d-block text-muted small fw-bold text-uppercase mb-1"><?= lang('Hr.estimatedCost') ?></label>
                            <p class="mb-0 text-dark fw-bold fs-5 font-monospace"><?= esc($training->estimated_cost) ?></p>
                        </div>
                    </div>
                </div>

                <div class="col-12 mt-4">
                    <div class="bg-light p-4 rounded border-start border-4 border-primary">
                        <div class="d-flex align-items-center mb-2">
                            <i data-lucide="align-left" class="me-2 text-primary" style="width: 18px"></i>
                            <label class="fw-bold text-dark mb-0"><?= lang('Hr.justification') ?></label>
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
            <?= lang('Hr.attendanceList') ?> (<?= count($attendees) ?>)
        </h5>
    </div>

    <?php if (empty($attendees)): ?>
        <div class="text-center py-5 text-muted">
            <i data-lucide="user-x" style="width: 60px; height: 60px;" class="mb-3 opacity-50"></i>
            <p class="mb-0"><?= lang('Hr.noEmployeesAssigned') ?></p>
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
                            <th><?= lang('Hr.employee') ?></th>
                            <th><?= lang('Hr.employeeCode') ?></th>
                            <th><?= lang('Hr.department') ?></th>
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

<x-admin-box>
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <h5 class="fw-bold text-dark mb-0 d-flex align-items-center">
            <i data-lucide="map-pin" class="text-primary me-2"></i>
            <?= lang('Hr.venueSetup') ?>
        </h5>
    </div>

    <?php
    // 1. Group items in an array for cleaner code
    $venueItems = [
        ['icon' => 'fas fa-chair text-primary', 'label' => lang('Hr.seatingArrangement'), 'val' => $getTrainingDetails->seating_arrangement],
        ['icon' => 'fas fa-building text-secondary', 'label' => lang('Hr.trainingHall'), 'val' => $getTrainingDetails->training_hall],
        ['icon' => 'fas fa-coffee text-success', 'label' => lang('Hr.refreshments'), 'val' => $getTrainingDetails->refreshments],
        ['icon' => 'fas fa-utensils text-warning', 'label' => lang('Hr.lunch'), 'val' => $getTrainingDetails->lunch],
        ['icon' => 'fas fa-certificate text-info', 'label' => lang('Hr.certificate'), 'val' => $getTrainingDetails->certificate],
        ['icon' => 'fas fa-camera text-danger', 'label' => lang('Hr.photography'), 'val' => $getTrainingDetails->photography],
        ['icon' => 'fas fa-map-marker-alt text-primary', 'label' => lang('Hr.place'), 'val' => $getTrainingDetails->place],
    ];

    // 2. Filter out NULL or empty strings, BUT keep '0' so we can display "No"
    $activeItems = array_filter($venueItems, function($item) {
        return isset($item['val']) && $item['val'] !== '';
    });
    ?>

    <?php if (empty($activeItems)): ?>
        <div class="text-center py-5 text-muted bg-light rounded-3 border">
            <div class="d-inline-flex align-items-center justify-content-center bg-white rounded-circle shadow-sm mb-3" style="width: 80px; height: 80px;">
                <i class="fas fa-map-marked-alt text-muted" style="font-size: 2rem; opacity: 0.5;"></i>
            </div>
            <p class="mb-0 fw-semibold fs-5"><?= lang('Hr.venueAndSetup') ?></p>
            <small class="text-secondary">No setup details have been configured yet.</small>
        </div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($activeItems as $item): ?>
                <div class="col-12 col-md-6">
                    <div class="d-flex align-items-center justify-content-between p-3 border rounded-3 bg-light transition-all">
                        
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-white shadow-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <i class="<?= $item['icon'] ?>"></i>
                            </div>
                            <strong class="text-dark mb-0"><?= $item['label'] ?></strong>
                        </div>

                        <div class="ms-2 text-end">
                            <?php if ($item['val'] === '1' || $item['val'] === 1): ?>
                                <span class="badge bg-success text-white rounded-pill px-3 py-2 shadow-sm">
                                    <i class="fas fa-check me-1"></i> Yes
                                </span>
                            <?php elseif ($item['val'] === '0' || $item['val'] === 0): ?>
                                <span class="badge bg-danger text-white rounded-pill px-3 py-2 shadow-sm">
                                    <i class="fas fa-times me-1"></i> No
                                </span>
                            <?php else: ?>
                                <span class="text-dark fw-medium"><?= esc($item['val']) ?></span>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>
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
            <?= lang('Hr.attachments') ?> (<?= count($visible_attachments) ?>)
        </h5>
    </div>

    <?php if (empty($visible_attachments)): ?>
        <div class="text-center py-5 text-muted">
            <i data-lucide="file-x" style="width: 60px; height: 60px;" class="mb-3 opacity-50"></i>
            <p class="mb-0"><?= lang('Hr.noAttachments') ?></p>
        </div>
    <?php else: ?>
        <?php foreach ($visible_attachments as $attachment): ?>
            <div class="alert alert-info d-flex justify-content-between align-items-center mb-3">
                <div>
                    <i data-lucide="file-text" class="me-1 text-primary"></i>
                    <strong><?= lang('Hr.document') ?>:</strong> <?= esc($attachment->document_number) ?>
                    <small class="text-muted d-block"><?= lang('Hr.file') ?>: <?= esc(basename($attachment->path)) ?></small>
                </div>
                <a href="<?= base_url($attachment->path) ?>" target="_blank" class="btn btn-outline-primary rounded-pill btn-sm">
                    <i data-lucide="eye" class="me-1"></i><?= lang('Hr.view') ?>
                </a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</x-admin-box>

<?php $this->endSection() ?>
<?php $this->section('scripts') ?>
<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
</script>
   
<?php $this->endSection() ?>