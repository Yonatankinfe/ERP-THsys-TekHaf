<?php $this->extend('master') ?>
<?php $this->section('styles') ?>
<style>
    .nav-underline .nav-link { color: #6c757d; }
    .nav-underline .nav-link.active { color: #0d6efd; font-weight: 600; }
    .performance-card { background: #f8f9fa; border-left: 4px solid #0d6efd; }
    .avatar-circle {
        width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center;
        font-weight: bold; color: white; font-size: 14px;
    }
    #weightWarning {
        display: none;
    }
    .child-goals {
        padding-left: 2rem;
    }
    .badge-dynamic {
        display: inline-flex;
        align-items: center;
        padding: 0.4rem 0.8rem;
        font-size: 0.85rem;
        font-weight: 600;
        border-radius: 2rem;
    
        /* These use the --brand-color variable we set in JS */
        border: 1.5px solid var(--brand-color);
        color: var(--brand-color);
        background-color: transparent;
    
        transition: all 0.2s ease-in-out;
        cursor: default;
    }
    .badge-dynamic:hover {
        /* Subtle background tint on hover */
        background-color: var(--brand-color);
        color: white;
    }
    .remove-badge {
        margin-left: 8px;
        cursor: pointer;
        opacity: 0.6;
        font-size: 1.1rem;
        line-height: 1;
    }
    .remove-badge:hover {
        opacity: 1;
        transform: scale(1.2);
    }
</style>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<?php $this->endSection() ?>
<?php $this->section('main') ?>
<x-page-head>
    <div class="row align-items-center mb-3">
        <div class="col">
            <a href="<?= $backLink ?? site_url(ADMIN_AREA . '/performances') ?>"
               class="text-decoration-none text-secondary small mb-2 d-inline-block">
                <i class="fas fa-arrow-left me-1"></i> <?= lang('Hr.back') ?>
            </a>
            <h2 class="fw-bold mb-0"><?= lang('Hr.startSettingGoals') ?></h2>
      
        </div>
    </div>
</x-page-head>
<style>
    .step-badge {
        background: linear-gradient(135deg, #0d6efd 0%, #0043a8 100%);
        width: 32px;
        height: 32px;
        font-weight: 700;
        box-shadow: 0 4px 10px rgba(13, 110, 253, 0.3);
    }
    .info-label {
   
        letter-spacing: 0.05rem;
        font-size: 0.72rem;
        color: #6c757d;
        margin-bottom: 4px;
        display: block;
    }
    .info-value-box {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 12px 16px;
        min-height: 48px;
        display: flex;
        align-items: center;
        color: #1e293b;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    .weight-badge {
        font-size: 1.25rem;
        font-weight: 800;
        color: #0d6efd;
    }
    .description-text {
        line-height: 1.6;
        color: #475569;
    }
</style>
    <x-admin-box>
        <div class="p-4">
            <div class="d-flex align-items-center mb-4">
                <span class="step-badge text-white rounded-circle d-flex align-items-center justify-content-center me-3">1</span>
                <div>
                    <h5 class="fw-bold text-dark mb-0"><?= lang('Hr.performancePlanDetails') ?></h5>
                    <small class="text-muted"><?= lang('Hr.reviewCoreDetails') ?></small>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-8">
                    <label class="info-label fw-bold"><?= lang('Hr.planTitle') ?></label>
                    <div class="info-value-box shadow-sm">
                        <i class="fas fa-file-alt text-primary me-2 opacity-50"></i>
                        <?= esc($performance->title ?? lang('Hr.untitledPerformancePlan')) ?>
                    </div>
                </div>
                <div class="col-md-4 text-md-center">
                    <label class="info-label fw-bold"><?= lang('Hr.targetWeight') ?></label>
                    <div class="info-value-box shadow-sm justify-content-md-center">
                        <span class="weight-badge"><?= esc($performance->total_weight ?? '0') ?></span>
                        <span class="ms-1 text-muted fw-bold">%</span>
                    </div>
                </div>
                <div class="col-12">
                    <label class="info-label fw-bold"><?= lang('Hr.planObjectivesDescription') ?></label>
                    <div class="info-value-box shadow-sm align-items-start py-3">
                        <div class="description-text w-100">
                            <i class="fas fa-info-circle text-primary me-2 opacity-50"></i>
                            <?= nl2br(esc($performance->description ?? lang('Hr.noDescriptionProvided'))) ?>
                        </div>
                    </div>
                </div>
                <div>
                    <!-- Performance Documents / Attachments Section -->
                    <div class="mb-4">
                        <h5 class="mb-3">
                            <i data-lucide="paperclip" class="me-2 text-primary"></i>
                            <?= lang('Hr.attachedDocuments') ?>
                            <?php if (!empty($performanceDocument)): ?>
                                <span class="badge bg-primary rounded-pill"><?= count($performanceDocument) ?></span>
                            <?php else: ?>
                                <span class="badge bg-secondary rounded-pill">0</span>
                            <?php endif; ?>
                        </h5>
                        <?php if (!empty($performanceDocument)): ?>
                            <div class="row g-3">
                                <?php foreach ($performanceDocument as $doc): ?>
                                    <?php
                                        // Assuming your documents table has these columns:
                                        // - file_name (original name)
                                        // - file_path (stored path, e.g. 'uploads/performances/abc.pdf')
                                        // - mime_type (optional)
                                        $documentName = $doc->document_number;
                                        $uploadedAt = $doc->uploaded_at ?? '';
                                        $documentPath = $doc->path ?? '';
                                    ?>
                                    <div class="col-lg-6 col-xl-4">
                                        <div class="card border shadow-sm h-100">
                                            <div class="card-body info-value-box d-flex flex-column justify-content-between">
                                                <div>
                                                    <div class="d-flex align-items-start mb-3">
                                                        <i data-lucide="file-text" class="text-primary me-3" style="font-size: 2rem;"></i>
                                                        <div class="flex-grow-1">
                                                            <h6 class="mb-1 text-truncate" title="<?= esc($documentName) ?>">
                                                                <?= esc($documentName) ?>
                                                            </h6>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="mt-3">
                                                    <a href="<?= base_url($documentPath) ?>"
                                                       target="_blank"
                                                       class="btn btn-outline-primary btn-sm w-100 rounded-pill">
                                                        <i data-lucide="eye" class="me-1"></i>
                                                        <?= lang('Hr.viewDocument') ?>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-light border text-center py-4">
                                <i data-lucide="inbox" class="text-muted mb-3" style="font-size: 3rem;"></i>
                                <p class="text-muted mb-0"><?= lang('Hr.noDocumentsAttached') ?></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </x-admin-box>
<form action="<?= $adminLink . 'saveGoalSetting/' . $performance->hash_id ?>" method="post" id="goalSettingForm" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <x-admin-box>
        <div class="p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold text-dark mb-0 d-flex align-items-center">
                    <span class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2 shadow-sm"
                          style="width: 28px; height: 28px; font-size: 14px;">2</span>
                    <?= lang('Hr.evaluation') ?>
                </h5>
                <div class="text-end">
                    <div class="d-flex align-items-center justify-content-end gap-3">
                        <div class="text-secondary small">
                            <?= lang('Hr.totalAssigned') ?>:
                            <strong id="totalWeight" class="text-primary fw-bold">0%</strong>
                            <span class="text-muted">/ <?= esc($performance->total_weight ?? '100') ?>%</span>
                        </div>
                    </div>
                    <!-- Progress Bar -->
                    <div class="progress mt-2" style="height: 8px;">
                        <div id="weightProgressBar"
                             class="progress-bar bg-primary"
                             role="progressbar"
                             style="width: 0%"
                             aria-valuenow="0"
                             aria-valuemin="0"
                             aria-valuemax="100">
                        </div>
                        <div id="weightProgressBarWarning"
                             class="progress-bar bg-danger"
                             role="progressbar"
                             style="width: 0%"
                             aria-valuenow="0"
                             aria-valuemin="0"
                             aria-valuemax="100">
                        </div>
                    </div>
                    <!-- Optional small text below progress bar -->
                    <small class="text-muted d-block mt-1 text-end">
                        <span id="progressText">0</span> of <?= esc($performance->total_weight ?? '100') ?>% <?= lang('Hr.allocated') ?>
                    </small>
                </div>
            </div>
            <div id="weightWarning" class="alert alert-danger weight-warning py-2 px-3 small" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <?= lang('Hr.weightExceedsLimit') ?> (<strong><?= esc($performance->total_weight ?? '0') ?>%</strong>). <?= lang('Hr.pleaseReduceWeights') ?>
            </div>
            <div id="evaluationFields" class="mb-4">
                <!-- Initial criterion row -->
                <div class="evaluation-row row g-3 align-items-start mb-4 p-4 border rounded-3 bg-light shadow-sm">
               
                    <div class="col-12 text-end py-2">
                        <button type="button" class="btn btn-outline-primary btn-sm rounded-pill add-child-goal">
                            <i class="fas fa-plus me-2"></i> <?= lang('Hr.addSubGoals') ?>
                        </button>
                    </div>
               
                    <div class="col-lg-2 col-md-6">
                        <label class="form-label small fw-bold"><?= lang('Hr.weight') ?> <span class="text-danger">*</span></label>
                        <input type="number"
                               name="goals[0][weight]"
                               class="form-control main-weight-input"
                               min="1"
                               max="<?= $performance->total_weight ?? 100 ?>"
                               step="1"
                               required>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <label class="form-label small fw-bold"><?= lang('Hr.supportingDocument') ?></label>
                        <input type="file" name="goals[0][attachment][]" class="form-control" multiple>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <label class="form-label small fw-bold"><?= lang('Hr.assignDepartments') ?></label>
                        <input type="text" class="form-control department-autocomplete" placeholder="<?= lang('Hr.typeDepartment') ?>">
                    </div>
               
                    <div class="row">
                        <div class="col-lg-12">
                            <label class="form-label small fw-bold"><?= lang('Hr.description') ?> <span class="text-danger">*</span></label>
                            <textarea name="goals[0][description]" rows="3" class="form-control" required></textarea>
                        </div>
                    </div>
                    <div class="col-lg-1 col-md-2 d-flex align-items-end justify-content-end">
                        <!-- First row has no remove button -->
                    </div>
                    <div class="col-12 mt-3">
                        <div class="selected-departments d-flex flex-wrap gap-1"></div>
                    </div>
                    <div class="child-goals mt-3"></div>
                </div>
            </div>
            <button type="button" id="addEvaluation" class="btn btn-outline-primary rounded-pill">
                <i class="fas fa-plus me-2"></i> <?= lang('Hr.addAnotherEvaluation') ?>
            </button>
        </div>
    </x-admin-box>
 
    <!-- Sticky Footer -->
    <div id="stickyFooter"
         class="position-fixed start-50 translate-middle-x bg-dark text-white rounded-pill shadow-lg d-flex align-items-center gap-4 px-4 py-3"
         style="bottom: 30px; opacity: 0; pointer-events: none; transition: all 0.3s ease; z-index: 1050;">
        <div class="d-flex flex-column lh-1">
            <span class="fw-bold fs-6 mb-1"><?= lang('Hr.saveGoal') ?></span>
         
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary rounded-pill px-4 btn-sm fw-bold shadow">
                <?= lang('Hr.save') ?>
            </button>
        </div>
    </div>
</form>
<?php $this->endSection() ?>
<?php $this->section('scripts') ?>
<?php
$uniqueDepartments = array_unique(array_map(function($head) { return $head->department_name ?? ''; }, $departmentHeads));
sort($uniqueDepartments);
?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
<script>
    const departments = <?= json_encode($uniqueDepartments) ?>;
</script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const footer = document.getElementById('stickyFooter');
        const totalWeightDisplay = document.getElementById('totalWeight');
        const weightWarning = document.getElementById('weightWarning');
        const evaluationFields = document.getElementById('evaluationFields');
        const maxTotal = <?= json_encode($performance->total_weight ?? 100) ?>;
        let criteriaIndex = 1; // Start from 1 since initial is 0
        // Assign index to initial row
        const initialRow = document.querySelector('.evaluation-row');
        initialRow.dataset.index = 0;
        // Initialize autocomplete for initial main row
        $(initialRow.querySelector('.department-autocomplete')).autocomplete({
            source: departments,
            minLength: 1,
            select: function(event, ui) {
                addBadge(initialRow, ui.item.value, initialRow.dataset.index, null);
                this.value = '';
                return false;
            }
        });
        function hasDepartments() {
            return document.querySelectorAll('.badge-dynamic').length > 0;
        }
        // Update sticky footer
        function updateFooterUI() {
            const hasDept = hasDepartments();
            footer.style.opacity = hasDept ? '1' : '0';
            footer.style.pointerEvents = hasDept ? 'all' : 'none';
        }
        // Calculate total weight and show/hide warning
        function updateWeights() {
                let mainTotal = 0;
                let hasMainExcess = false;
                let hasChildExcess = false;
                document.querySelectorAll('.evaluation-row').forEach(row => {
                    const mainInput = row.querySelector('.main-weight-input');
                    const parentWeight = parseFloat(mainInput.value) || 0;
                    mainTotal += parentWeight;
                    let childSum = 0;
                    row.querySelectorAll('.child-row .weight-input').forEach(childInput => {
                        childSum += parseFloat(childInput.value) || 0;
                    });
                    // Handle child warning
                    let childWarning = row.querySelector('.child-weight-warning');
                    if (!childWarning) {
                        childWarning = document.createElement('div');
                        childWarning.className = 'alert alert-danger py-2 px-3 small mt-3 child-weight-warning';
                        row.appendChild(childWarning);
                    }
                    if (childSum > parentWeight && parentWeight > 0) {
                        childWarning.innerHTML = `<i class="fas fa-exclamation-triangle me-2"></i> <?= lang('Hr.subGoalsExceedParent') ?> (<strong>${parentWeight}%</strong>). <?= lang('Hr.currentSum') ?>: ${childSum}%`;
                        childWarning.style.display = 'block';
                        hasChildExcess = true;
                    } else {
                        childWarning.style.display = 'none';
                    }
                });
                const percentage = maxTotal > 0 ? (mainTotal / maxTotal) * 100 : 0;
                // Update text displays
                totalWeightDisplay.textContent = mainTotal + '%';
                document.getElementById('progressText').textContent = mainTotal;
                // Update progress bar
                const progressBar = document.getElementById('weightProgressBar');
                const warningBar = document.getElementById('weightProgressBarWarning');
                if (mainTotal > maxTotal) {
                    progressBar.style.width = '<?= $performance->total_weight ?? 100 ?>%';
                    progressBar.classList.remove('bg-danger');
                    progressBar.classList.add('bg-success');
                    warningBar.style.width = (percentage - 100) + '%';
                    warningBar.style.display = 'block';
                    weightWarning.style.display = 'block';
                    hasMainExcess = true;
                } else {
                    progressBar.style.width = percentage + '%';
                    progressBar.classList.remove('bg-success');
                    progressBar.classList.add('bg-primary');
                    warningBar.style.width = '0%';
                    warningBar.style.display = 'none';
                    weightWarning.style.display = 'none';
                }
                return mainTotal;
            }
        // Add new criterion row
        document.getElementById('addEvaluation').addEventListener('click', function() {
            const row = document.createElement('div');
            row.className = 'evaluation-row row g-3 align-items-start mb-4 p-4 border rounded-3 bg-light shadow-sm';
            row.dataset.index = criteriaIndex++;
            row.innerHTML = `
                <div class="col-12 text-end py-2">
                    <button type="button" class="btn btn-outline-primary btn-sm rounded-pill add-child-goal">
                        <i class="fas fa-plus me-2"></i> <?= lang('Hr.addSubGoals') ?>
                    </button>
                </div>
                <div class="col-lg-2 col-md-3">
                    <label class="form-label small fw-bold"><?= lang('Hr.weight') ?> <span class="text-danger">*</span></label>
                    <input type="number" name="goals[${row.dataset.index}][weight]" class="form-control main-weight-input" min="1" max="${maxTotal}" step="1" required>
                </div>
                <div class="col-lg-3 col-md-4">
                    <label class="form-label small fw-bold"><?= lang('Hr.supportingDocument') ?></label>
                    <input type="file" name="goals[${row.dataset.index}][attachment][]" class="form-control" multiple>
                </div>
                <div class="col-lg-4 col-md-6">
                    <label class="form-label small fw-bold"><?= lang('Hr.assignDepartments') ?></label>
                    <input type="text" class="form-control department-autocomplete" placeholder="<?= lang('Hr.typeDepartment') ?>">
                </div>
                <div class="col-lg-1 col-md-2 d-flex align-items-end justify-content-end">
                    <button type="button" class="btn btn-danger btn-sm remove-row" title="<?= lang('Hr.removeThisCriterion') ?>">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <label class="form-label small fw-bold"><?= lang('Hr.criterionDescription') ?> <span class="text-danger">*</span></label>
                        <textarea name="goals[${row.dataset.index}][description]" rows="3" class="form-control" required></textarea>
                    </div>
                </div>
                <div class="col-12 mt-3">
                    <div class="selected-departments d-flex flex-wrap gap-1"></div>
                </div>
                <div class="child-goals mt-3"></div>
            `;
            evaluationFields.appendChild(row);
            // Initialize autocomplete for new main row
            $(row.querySelector('.department-autocomplete')).autocomplete({
                source: departments,
                minLength: 1,
                select: function(event, ui) {
                    addBadge(row, ui.item.value, row.dataset.index, null);
                    this.value = '';
                    return false;
                }
            });
            // Remove row
            row.querySelector('.remove-row').addEventListener('click', function() {
                row.remove();
                updateWeights();
                updateFooterUI();
            });
            // Listen to weight changes in new row
            row.querySelector('.main-weight-input').addEventListener('input', updateWeights);
            // Init sortable for new child container
            const childCont = row.querySelector('.child-goals');
            if (childCont) {
                new Sortable(childCont, {
                    animation: 150,
                    handle: '.sort-handle',
                    ghostClass: 'bg-light',
                });
            }
            // Recalculate total
            updateWeights();
        });
        // Attach input listeners to all existing weight inputs (including initial row)
        document.querySelectorAll('.main-weight-input').forEach(input => {
            input.addEventListener('input', updateWeights);
        });
        document.querySelectorAll('.child-row .weight-input').forEach(input => {
            input.addEventListener('input', updateWeights);
        });
        // Handle add child goal
        document.addEventListener('click', function(e) {
            const button = e.target.closest('.add-child-goal');
            if (button) {
                const parentRow = button.closest('.evaluation-row');
                const childContainer = parentRow.querySelector('.child-goals');
                addChildRow(childContainer, parentRow);
            }
        });
        function addChildRow(container, parentRow) {
            const parentIndex = parentRow.dataset.index;
            let childIndex = parseInt(parentRow.dataset.nextChildIndex) || 0;
            parentRow.dataset.nextChildIndex = childIndex + 1;
            const childRow = document.createElement('div');
            childRow.className = 'child-row row g-3 align-items-start mb-2 p-2 border rounded bg-white';
            childRow.innerHTML = `
                <div class="col-auto d-flex align-items-center sort-handle" style="cursor: move;">
                    <i class="fas fa-grip-lines text-muted"></i>
                </div>
                <div class="col">
                    <input type="text" name="goals[${parentIndex}][sub_goals][${childIndex}][description]" class="form-control" required>
                </div>
                <div class="col-2">
                    <input type="number" name="goals[${parentIndex}][sub_goals][${childIndex}][weight]" class="form-control weight-input" min="1" step="1" required>
                </div>
                <div class="col-4">
                    <input type="text" class="form-control department-autocomplete" placeholder="<?= lang('Hr.typeDepartment') ?>">
                </div>
                <div class="col-auto">
                    <button type="button" class="btn btn-danger btn-sm remove-child">
                        <i class="fas fa-trash-can"></i>
                    </button>
                </div>
                <div class="col-12 mt-3">
                    <div class="selected-departments d-flex flex-wrap gap-1"></div>
                </div>
            `;
            container.appendChild(childRow);
            // Initialize autocomplete
            $(childRow.querySelector('.department-autocomplete')).autocomplete({
                source: departments,
                minLength: 1,
                select: function(event, ui) {
                    addBadge(childRow, ui.item.value, parentIndex, childIndex);
                    this.value = '';
                    return false;
                }
            });
            // Weight input listener
            childRow.querySelector('.weight-input').addEventListener('input', updateWeights);
            // Remove child
            childRow.querySelector('.remove-child').addEventListener('click', function() {
                childRow.remove();
                updateWeights();
                updateFooterUI();
            });
            updateWeights();
        }
        function addBadge(row, dept, parentIndex, childIndex) {
            const container = row.querySelector('.selected-departments');
            const badge = document.createElement('span');
            // A curated list of sophisticated UI colors
            const colors = [
                '#6366f1', // Indigo
                '#ec4899', // Pink
                '#10b981', // Emerald
                '#f59e0b', // Amber
                '#3b82f6', // Blue
                '#8b5cf6', // Violet
                '#f43f5e' // Rose
            ];
            const randomColor = colors[Math.floor(Math.random() * colors.length)];
            badge.className = 'badge-dynamic me-2 mb-2';
            badge.style.setProperty('--brand-color', randomColor);
            badge.innerHTML = `${dept} <span class="remove-badge" title="<?= lang('Hr.removeThisCriterion') ?>">&times;</span>`;
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            if (childIndex !== null && childIndex !== undefined) {
                hidden.name = `goals[${parentIndex}][sub_goals][${childIndex}][departments][]`;
            } else {
                hidden.name = `goals[${parentIndex}][departments][]`;
            }
            hidden.value = dept;
            badge.appendChild(hidden);
            container.appendChild(badge);
            badge.querySelector('.remove-badge').addEventListener('click', () => {
                badge.remove();
                updateFooterUI();
            });
            updateFooterUI();
        }
        // Init sortable for initial child container
        const initialChild = document.querySelector('.evaluation-row .child-goals');
        if (initialChild) {
            new Sortable(initialChild, {
                animation: 150,
                handle: '.sort-handle',
                ghostClass: 'bg-light',
            });
        }
        // Initial setup
        updateWeights();
        updateFooterUI();
    });
</script>
<?php $this->endSection() ?>