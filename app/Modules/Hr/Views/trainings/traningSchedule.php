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
            <a href="<?= site_url($adminLink) ?>" class="text-decoration-none text-secondary small mb-2 d-inline-block">
                <i class="fas fa-arrow-left me-1"></i> Back to Trainings
            </a>
            <h2 class="fw-bold mb-0">Training Schedule: <?= esc($training->name) ?></h2>
            <p class="text-muted">View details and evaluate the training session.</p>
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
                                    case 'pending':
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
        <div class="container-fluid p-0" x-data="{ trainingType: 'internal' }">
            <div class="mb-5 pb-4 border-bottom">
                <label class="form-label fw-bold text-secondary text-uppercase small mb-3">Select Training Mode</label>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="card h-100 cursor-pointer transition-all" 
                            :class="trainingType === 'internal' ? 'border-primary bg-primary-subtle' : 'border-light bg-light hover-shadow'"
                            @click="trainingType = 'internal'">
                            <div class="card-body d-flex align-items-center p-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="training_type" value="internal" x-model="trainingType">
                                </div>
                                <div class="ms-3">
                                    <div class="d-flex align-items-center mb-1">
                                        <i data-lucide="users" class="text-primary me-2" style="width: 20px; height: 20px;"></i>
                                        <span class="fw-bold text-dark">Internal Training</span>
                                    </div>
                                    <small class="text-muted">Conducted by in-house staff or on-site resources.</small>
                                </div>
                            </div>
                        </label>
                    </div>

                    <div class="col-md-6">
                        <label class="card h-100 cursor-pointer transition-all" 
                            :class="trainingType === 'external' ? 'border-primary bg-primary-subtle' : 'border-light bg-light hover-shadow'"
                            @click="trainingType = 'external'">
                            <div class="card-body d-flex align-items-center p-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="training_type" value="external" x-model="trainingType">
                                </div>
                                <div class="ms-3">
                                    <div class="d-flex align-items-center mb-1">
                                        <i data-lucide="globe" class="text-success me-2" style="width: 20px; height: 20px;"></i>
                                        <span class="fw-bold text-dark">External Training</span>
                                    </div>
                                    <small class="text-muted">Off-site training or third-party provider.</small>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <!-- ==================== INTERNAL TRAINING ==================== -->
            <div x-show="trainingType === 'internal'" x-transition class="row g-4">
                <div class="col-12">
                    <div class="card border-0">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold text-dark mb-4 d-flex align-items-center">
                                <i data-lucide="user-check" class="text-primary me-2"></i> Facilitator & Assets
                            </h5>
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-secondary">Trainer Name</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white"><i data-lucide="user" width="16"></i></span>
                                        <input type="text" id="trainer_autocomplete" class="form-control ui-autocomplete-input" placeholder="" autocomplete="off">
                                        <input type="hidden" id="trainer_id" name="trainer_id" value="">
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>  
            </div>

            <!-- ==================== EXTERNAL TRAINING ==================== -->
            <div x-show="trainingType === 'external'" x-transition class="row g-4">
                <div class="col-12">
                    <div class="card border-0">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold text-dark mb-4 d-flex align-items-center">
                                <i data-lucide="building" class="text-success me-2"></i> External Training Provider Details
                            </h5>

                            <div class="row g-4">
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-secondary">
                                        Training Organization / Body <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white"><i data-lucide="building-2"></i></span>
                                        <input type="text" class="form-control" name="external_provider" 
                                            placeholder="Enter name of the training institute/body">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-12">
                    <div class="card border-0">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold text-dark mb-4 d-flex align-items-center">
                                <i data-lucide="file-text" class="text-primary me-2"></i> Training Documents
                            </h5>

                            <!-- Course Outline - Always Required -->
                            <div class="col-md-12 mb-4">
                                <label class="form-label small fw-bold text-secondary">
                                    Course Outline <span class="text-danger">*</span>
                                </label>
                                <input type="file" name="course_outline" id="course_outline" 
                                    class="form-control" accept=".pdf,.doc,.docx" required>
                                <small class="text-muted d-block mt-2">
                                    Supported formats: PDF, DOC, DOCX. This is required for all training types.
                                </small>
                            </div>

                            <!-- Trainer Documents - Only Required for External Training -->
                            <div class="col-md-12" x-show="trainingType === 'external'">
                                <label class="form-label small fw-bold text-secondary">
                                    Trainer Documents (PDF/Doc) <span class="text-danger">*</span>
                                </label>

                                <div x-data="{ trainerDocs: [0] }" class="mt-3">
                                    <template x-for="id in trainerDocs" :key="id">
                                        <div class="input-group mb-3">
                                            <input type="file" 
                                                :name="'trainer_documents[' + id + ']'" 
                                                class="form-control trainer-doc-input" 
                                                accept=".pdf,.doc,.docx"
                                                :required="trainingType === 'external' && id === trainerDocs[0]">
                                            <button type="button" 
                                                    class="btn btn-outline-danger" 
                                                    x-show="trainerDocs.length > 1"
                                                    @click="trainerDocs.splice(trainerDocs.indexOf(id), 1)">
                                                <i class="fas fa-times"></i> Remove
                                            </button>
                                        </div>
                                    </template>

                                    <button type="button" 
                                            class="btn btn-outline-primary btn-sm" 
                                            @click="trainerDocs.push(Date.now())">
                                        <i class="fas fa-plus me-1"></i> Add More Documents
                                    </button>

                                    <small class="text-muted d-block mt-2">
                                        Supported formats: PDF, DOC, DOCX. Required for external training only.
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Venue & Setup for External -->
                <div class="col-lg-7">
                    <div class="card border-0 h-100">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold text-dark mb-4 d-flex align-items-center">
                                <i data-lucide="map-pin" class="text-success me-2"></i> Venue & Setup
                            </h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Place / Location</label>
                                    <input type="text" class="form-control" name="place" placeholder="e.g. Hotel ABC, Dubai">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold text-secondary">Seating Arrangement</label>
                                    <select class="form-select" name="seating_arrangement">
                                        <option>U-Shape (Discussion)</option>
                                        <option>Classroom (Training)</option>
                                        <option>Theater (Presentation)</option>
                                        <option>Round Tables (Workshop)</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card border-0 shadow-sm bg-body-tertiary h-100">
                        <div class="card-body p-4">
                            <h5 class="card-title fw-bold text-dark mb-4 d-flex align-items-center">
                                <i data-lucide="coffee" class="text-warning me-2"></i> Services
                            </h5>
                            <div class="d-flex flex-column gap-3">
                                <div class="form-check form-switch p-3 bg-white border rounded d-flex justify-content-between align-items-center">
                                    <label class="form-check-label fw-medium cursor-pointer" for="checkRefreshment2">Refreshments / Tea</label>
                                    <input class="form-check-input m-0" type="checkbox" role="switch" id="checkRefreshment2" name="refreshments">
                                </div>
                                <div class="form-check form-switch p-3 bg-white border rounded d-flex justify-content-between align-items-center">
                                    <label class="form-check-label fw-medium cursor-pointer" for="checkLunch2">Lunch Provided</label>
                                    <input class="form-check-input m-0" type="checkbox" role="switch" id="checkLunch2" name="lunch">
                                </div>
                                <div class="form-check form-switch p-3 bg-white border rounded d-flex justify-content-between align-items-center">
                                    <label class="form-check-label fw-medium cursor-pointer" for="checkCert2">Print Certificates</label>
                                    <input class="form-check-input m-0" type="checkbox" role="switch" id="checkCert2" name="certificate">
                                </div>
                                <div class="form-check form-switch p-3 bg-white border rounded d-flex justify-content-between align-items-center">
                                    <label class="form-check-label fw-medium cursor-pointer" for="checkPhoto2">Photographer</label>
                                    <input class="form-check-input m-0" type="checkbox" role="switch" id="checkPhoto2" name="photography">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </x-admin-box>


    <!-- Employee List -->
    <x-admin-box>
        <div class="p-3">
            <h5 class="fw-bold text-dark mb-4 d-flex align-items-center">
                <span class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2 shadow-sm" style="width: 24px; height: 24px; font-size: 12px;">2</span>
                Employee List
            </h5>
            <div class="position-relative mb-3" style="width: 300px;">
                <input type="text" id="tableSearch" class="form-control rounded-3 ps-5" placeholder="Search employees...">
                <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
            </div>
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="employeeTable">
                        <thead class="bg-light">
                            <tr>
                                <th class="py-3 border-bottom text-secondary text-uppercase small fw-bold">Employee</th>
                                <th class="py-3 border-bottom text-secondary text-uppercase small fw-bold">Employee Code</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (isset($attendees) && count($attendees) > 0): ?>
                                <?php foreach ($attendees as $emp): 
                                    $initials = strtoupper(substr($emp->first_name ?? '', 0, 1) . substr($emp->last_name ?? '', 0, 1));
                                    $colors = ['#e0e7ff', '#fce7f3', '#d1fae5', '#fee2e2', '#fef3c7', '#e0e7ff'];
                                    $bgColor = $colors[array_rand($colors)];
                                    $textColor = in_array($bgColor, ['#e0e7ff', '#d1fae5']) ? '#4338ca' : '#be185d';
                                ?>
                                    <tr>
                                        <td class="align-middle p-3">
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-3 d-flex align-items-center justify-content-center fw-bold me-3 text-white" 
                                                    style="width: 40px; height: 40px; background-color: <?= $bgColor ?>; color: <?= $textColor ?>;">
                                                    <?= esc($initials ?: 'U') ?>
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-dark"><?= esc(($emp->first_name ?? '') . ' ' . ($emp->last_name ?? '')) ?: 'Unknown' ?></div>
                                                    <div class="small text-muted"><?= esc($emp->email ?? 'N/A') ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="align-middle p-3 text-muted"><?= esc($emp->employee_code ?? '—') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="2" class="text-center py-4 text-muted">
                                        No employees attending this training.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </x-admin-box>

    <!-- Evaluation Form -->
    <x-admin-box>
        <div class="p-3">
            <h5 class="fw-bold text-dark mb-4 d-flex align-items-center">
                <span class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2 shadow-sm" style="width: 24px; height: 24px; font-size: 12px;">3</span>
                Evaluation
            </h5>
                
                <?php
                $levels = [
                    1 => 'Reaction Level',
                    2 => 'Learning Level',
                    3 => 'Behavioral Change Level',
                    4 => 'Result Level',
                    5 => 'Return on Investment Level'
                ];
                ?>
                <div class="accordion" id="evaluationAccordion">
                    <?php foreach ($levels as $num => $name): ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="level<?= $num ?>Heading">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#level<?= $num ?>Collapse" aria-expanded="false" aria-controls="level<?= $num ?>Collapse">
                                    Level <?= $num ?>: <?= $name ?>
                                </button>
                            </h2>
                            <div id="level<?= $num ?>Collapse" class="accordion-collapse collapse" aria-labelledby="level<?= $num ?>Heading" data-bs-parent="#evaluationAccordion">
                                <div class="accordion-body">
                                    <div class="fields" data-level="<?= $num ?>">
                                        <!-- Initial textarea (always present) -->
                                        <div class="input-group mb-2">
                                            <textarea name="evaluation[<?= $num ?>][]" rows="4" class="form-control" ></textarea>                                            <!-- No remove button on first one -->
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-outline-secondary btn-sm add-field" data-level="<?= $num ?>">
                                        <i class="fas fa-plus me-1"></i> Add Another Field
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Schedule</button>
                </div>
            </form>
        </div>
    </x-admin-box>

<?php $this->endSection() ?>
<?php $this->section('scripts') ?>
<script>
    var availableEmployees = [
        <?php if (!empty($employeesAll)): ?>
            <?php foreach ($employeesAll as $e): 
                $fullName = trim(($e->first_name ?? '') . ' ' . ($e->last_name ?? ''));
                $code = $e->employee_code ?? 'N/A';
            ?>
                { label: "<?= addslashes($fullName . ' (' . $code . ')') ?>", value: "<?= $e->employee_id ?>" },
            <?php endforeach; ?>
        <?php endif; ?>
    ];
</script>
<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();

    // jQuery UI Autocomplete for Trainer
    $( "#trainer_autocomplete" ).autocomplete({
        source: availableEmployees,
        minLength: 0, // Show all on focus/click; adjust to 2 if you prefer typing first
        select: function( event, ui ) {
            event.preventDefault();
            $( "#trainer_autocomplete" ).val( ui.item.label );
            $( "#trainer_id" ).val( ui.item.value );
        },
        focus: function( event, ui ) {
            event.preventDefault();
            $( "#trainer_autocomplete" ).val( ui.item.label );
        }
    });

    // Add new field
    document.querySelectorAll('.add-field').forEach(button => {
        button.addEventListener('click', function () {
            const level = this.getAttribute('data-level');
            const container = this.parentElement.querySelector('.fields');

            const wrapper = document.createElement('div');
            wrapper.className = 'input-group mb-2 removable-field';

            const textarea = document.createElement('textarea');
            textarea.name = `evaluation[${level}][]`;
            textarea.rows = 4;
            textarea.className = 'form-control';
            textarea.placeholder = '';

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.className = 'btn btn-outline-danger';
            removeBtn.innerHTML = '<i class="fas fa-times"></i>';
            removeBtn.title = 'Remove this field';
            removeBtn.onclick = () => wrapper.remove();

            wrapper.appendChild(textarea);
            wrapper.appendChild(removeBtn);
            container.appendChild(wrapper);
        });
    });

    // Search functionality (unchanged)
    const searchInput = document.getElementById('tableSearch');
    const rows = document.querySelectorAll('#employeeTable tbody tr');

    searchInput?.addEventListener('keyup', function () {
        const term = this.value.toLowerCase();
        rows.forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
        });
    });


    document.addEventListener('alpine:init', () => {
    Alpine.data('trainingTypeHandler', () => ({
        trainingType: 'internal',
        
        init() {
            this.$watch('trainingType', value => {
                this.updateRequiredFields(value);
            });
            // Initialize on load
            this.updateRequiredFields(this.trainingType);
        },
        
        updateRequiredFields(type) {
            const externalProvider = document.querySelector('input[name="external_provider"]');
            const trainerDocs = document.querySelectorAll('.trainer-doc-input');
            
            if (type === 'external') {
                // External training: require provider and trainer docs
                if (externalProvider) {
                    externalProvider.setAttribute('required', 'required');
                }
                trainerDocs.forEach((input, index) => {
                    // Only first trainer document is required
                    if (index === 0) {
                        input.setAttribute('required', 'required');
                    }
                });
            } else {
                // Internal training: remove required from external fields
                if (externalProvider) {
                    externalProvider.removeAttribute('required');
                }
                trainerDocs.forEach(input => {
                    input.removeAttribute('required');
                });
            }
        }
    }));
});

// Or if not using Alpine.js data object, use this simpler approach:
document.addEventListener('DOMContentLoaded', function() {
    const internalRadio = document.querySelector('input[name="training_type"][value="internal"]');
    const externalRadio = document.querySelector('input[name="training_type"][value="external"]');
    
    function updateRequiredFields() {
        const isExternal = externalRadio && externalRadio.checked;
        const externalProvider = document.querySelector('input[name="external_provider"]');
        const trainerDocs = document.querySelectorAll('.trainer-doc-input');
        
        if (isExternal) {
            if (externalProvider) {
                externalProvider.setAttribute('required', 'required');
            }
            trainerDocs.forEach((input, index) => {
                if (index === 0) {
                    input.setAttribute('required', 'required');
                }
            });
        } else {
            if (externalProvider) {
                externalProvider.removeAttribute('required');
                externalProvider.value = ''; // Clear value
            }
            trainerDocs.forEach(input => {
                input.removeAttribute('required');
            });
        }
    }
    
    if (internalRadio) {
        internalRadio.addEventListener('change', updateRequiredFields);
    }
    if (externalRadio) {
        externalRadio.addEventListener('change', updateRequiredFields);
    }
    
    // Initialize
    updateRequiredFields();
});
</script>
<?php $this->endSection() ?>