<?php 
use Bonfire\Users\Models\UserModel;
$userModel = new UserModel();
$positionsList = $positions ?? [];
$positionsPlaceholder = 'Select position';
?>

<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <a href="<?= site_url(ADMIN_AREA . '/hr/personnels') ?>" class="back">&larr; <?= lang('Hr.personnelRequestTitle') ?></a>
    <h2><?= ! is_null($personnel->id ?? null) ? lang('Hr.editPersonnelRequests') : lang('Hr.newPersonnelRequestes') ?></h2> 
</x-page-head>

<form action="<?= $adminLink . 'save' ?>" method="post" autocomplete="off">
    <?= csrf_field() ?>
    <?php if (! is_null($personnel->id ?? null)) : ?>
        <input type="hidden" name="id" value="<?= $personnel->id ?>">
    <?php endif; ?>
    
  
<div class="px-4 d-none">    
    <dl class="mb-0">
        <div class="d-flex flex-row align-items-start mb-4 gap-5">
            <div>
                <dd class="fw-bold fs-5 mb-0"><?= esc($departmentName) ?></dd>
                <dt class="text-muted fw-normal"><?= lang('Hr.department') ?></dt>
            </div>
            <div class="px-5">
                <dd class="fw-bold fs-5 mb-0"><?= esc($requesterName) ?></dd>
                <dt class="text-muted fw-normal"><?= lang('Hr.requester') ?></dt>
            </div>
        </div>
    </dl>
    
</div>

<ul class="nav nav-tabs nav-fill" id="infoTabs" role="tablist" style="margin-bottom: -2px;">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="details-tab" data-bs-toggle="tab" data-bs-target="#details" type="button" role="tab" aria-controls="details" aria-selected="true">
            <?= lang('Hr.general') ?>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="additional-tab" data-bs-toggle="tab" data-bs-target="#additional" type="button" role="tab" aria-controls="additional" aria-selected="false">
            <?= lang('Hr.additional') ?>
        </button>
    </li>
</ul>
<x-admin-box>
    <div class="admin-box">
        <div class="tab-content mt-3 p-4" id="infoTabsContent">
            <div class="tab-pane fade show active" id="details" role="tabpanel" aria-labelledby="details-tab">
                <div class="row mb-3">
                    <?php if (! is_null($personnel->id ?? null) && ! empty($personnel->request_number)) : ?>
                        <!-- Request Number (shown only in edit view) -->
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="request_number" class=""><?= lang('Hr.requestNumber') ?></label>
                            <input type="text" class="form-control" id="request_number" name="request_number" value="<?= esc($personnel->request_number) ?>" readonly>
                        </div>
                        <!-- Position title (select from positions table) -->
                        <div class="col-md-6 mb-3 mb-md-0">
                            <label for="position_title" class=""><?= lang('Hr.positionTitle') ?>
                                <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="position_title" name="position_title" required>
                                <option value=""><?= esc($positionsPlaceholder) ?></option>
                                <?php foreach ($positionsList as $position): ?>
                                    <option value="<?= esc($position->title) ?>" <?= old('position_title', $personnel->position_title ?? '') === $position->title ? 'selected' : '' ?>>
                                        <?= esc($position->title) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>                           
                        </div>
                    <?php else : ?>
                        <!-- Position title (full width for new requests, from positions table) -->
                        <div class="col-md-12 mb-3 mb-md-0">
                            <label for="position_title" class=""><?= lang('Hr.positionTitle') ?>
                                <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="position_title" name="position_title" required>
                                <option value=""><?= esc($positionsPlaceholder) ?></option>
                                <?php foreach ($positionsList as $position): ?>
                                    <option value="<?= esc($position->title) ?>" <?= old('position_title', $personnel->position_title ?? '') === $position->title ? 'selected' : '' ?>>
                                        <?= esc($position->title) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="row mb-3">
                    <!-- Number of positions -->
                    <div class="col-md-6">
                        <label for="number_of_positions" class=""><?= lang('Hr.numberOfPositions') ?>
                            <span class="text-danger">*</span>
                        </label>
                        <input type="number" min="1" class="form-control" id="number_of_positions" name="number_of_positions" value="<?= old('number_of_positions', $personnel->number_of_positions ?? '') ?>" required>
                    </div>
                    <!-- expected_start_date -->
                    <div class="col-md-6">
                        <label for="expected_start_date" class=""><?= lang('Hr.expectedStartDate') ?><span class="text-danger">*</span></label>
                        <?php
                            $dob = old('expected_start_date', $personnel->expected_start_date ?? '');
                            [$y, $m, $d] = $dob ? explode('-', $dob) : ['', '', ''];
                            $currentYear = date('Y') - 5;
                            $endYear = date('Y') + 5;
                            $months = [
                                1 => 'January', 2 => 'February', 3 => 'March',
                                4 => 'April', 5 => 'May', 6 => 'June',
                                7 => 'July', 8 => 'August', 9 => 'September',
                                10 => 'October', 11 => 'November', 12 => 'December',
                            ];
                        ?>
                        <div class="d-flex gap-3">
                            <!-- Day -->
                            <select id="dob_day" class="form-select w-auto" required>
                                <option value=""></option>
                                <?php for($i=1; $i<=31; $i++): ?>
                                    <option value="<?= $i ?>" <?= (int)$d === $i ? 'selected' : '' ?>><?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                            <!-- Month -->
                            <select id="dob_month" class="form-select w-auto flex-grow-1 px-2" required>
                                <option value=""></option>
                                <?php foreach($months as $num => $name): ?>
                                    <option value="<?= $num ?>" <?= (int)$m === $num ? 'selected' : '' ?>><?= $name ?></option>
                                <?php endforeach; ?>
                            </select>
                            <!-- Year -->
                            <select id="dob_year" class="form-select w-auto" required>
                                <option value=""></option>
                                <?php for($yr=$endYear; $yr >= $currentYear; $yr--): ?>
                                    <option value="<?= $yr ?>" <?= (int)$y === $yr ? 'selected' : '' ?>><?= $yr ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <input type="hidden" id="expected_start_date" name="expected_start_date" value="<?= esc($dob) ?>">
                    </div>
                </div>
                <div class="row mb-3">
                    <!-- request type -->
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label for="request_type" class=""><?= lang('Hr.requestType') ?>
                            <span class="text-danger">*</span>
                        </label>
                        <select class="form-select" id="request_type" name="request_type" required>
                            <?php $currentRequestType = old('request_type', $personnel->request_type ?? ''); ?>
                            <option selected disabled value=""></option>
                            <option value="long_term" <?= $currentRequestType == 'long_term' ? 'selected' : '' ?>><?= lang('Hr.longtTerm') ?></option>
                            <option value="annual" <?= $currentRequestType == 'annual' ? 'selected' : '' ?>><?= lang('Hr.annual') ?></option>
                        </select>
                    </div>
                    <!-- position type -->
                    <div class="col-md-6">
                        <label for="position_type" class=""><?= lang('Hr.positionType') ?></label>
                        <select class="form-select" id="position_type" name="position_type" required>
                            <?php $currentPositionType = old('position_type', $personnel->position_type ?? ''); ?>
                            <option selected disabled value=""></option>
                            <option value="full_time" <?= $currentPositionType == 'full_time' ? 'selected' : '' ?>><?= lang('Hr.fullTime') ?></option>
                            <option value="part_time" <?= $currentPositionType == 'part_time' ? 'selected' : '' ?>><?= lang('Hr.partTime') ?></option>
                            <option value="contractor" <?= $currentPositionType == 'contractor' ? 'selected' : '' ?>><?= lang('Hr.contract') ?></option>
                        </select>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="budget_amount" class=""><?= lang('Hr.budgetAmount') ?>
                            <span class="text-danger">*</span>
                        </label>
                        <input type="number" class="form-control" id="budget_amount" name="budget_amount" value="<?= old('budget_amount', $personnel->budget_amount ?? '') ?>" required>
                    </div>
                     <!-- priority level -->
                    <div class="col-md-6 mb-3 mb-md-0">
                        <label for="priority_level" class=""><?= lang('Hr.priorityLevel') ?></label>
                        <select class="form-select" id="priority_level" name="priority_level" required>
                            <?php $currentPriority = old('priority_level', $personnel->priority_level ?? ''); ?>
                            <option selected disabled value=""></option>
                            <option value="low" <?= $currentPriority == 'low' ? 'selected' : '' ?>><?= lang('Hr.low') ?></option>
                            <option value="medium" <?= $currentPriority == 'medium' ? 'selected' : '' ?>><?= lang('Hr.medium') ?></option>
                            <option value="high" <?= $currentPriority == 'high' ? 'selected' : '' ?>><?= lang('Hr.high') ?></option>
                            <option value="urgent" <?= $currentPriority == 'urgent' ? 'selected' : '' ?>><?= lang('Hr.urgent') ?></option>
                        </select>
                    </div>
                </div>
                <!-- Categories -->
                <div class="mt-4">
                    <label for="categories" class="">Select Category</label>
                    <div id="categoriesContainer">
                        <?php
                        // Split stored categories into an array, or use a single empty select if none exist
                        $categories = !empty($personnel->category) ? explode(',', $personnel->category) : [''];
                        foreach ($categories as $category):
                            $category = trim($category);
                        ?>
                            <div class="input-group mb-2">
                                <select class="form-select" name="categories[]">
                                   <option value="" <?php echo $category === '' ? 'selected' : ''; ?>>None</option>
                                    <option value="Accounting and Finance" <?php echo $category === 'Accounting and Finance' ? 'selected' : ''; ?>>Accounting and Finance</option>
                                    <option value="Admin, Secretarial, and Clerical" <?php echo $category === 'Admin, Secretarial, and Clerical' ? 'selected' : ''; ?>>Admin, Secretarial, and Clerical</option>
                                    <option value="Agriculture" <?php echo $category === 'Agriculture' ? 'selected' : ''; ?>>Agriculture</option>
                                    <option value="Architecture and Construction" <?php echo $category === 'Architecture and Construction' ? 'selected' : ''; ?>>Architecture and Construction</option>
                                    <option value="Automotive" <?php echo $category === 'Automotive' ? 'selected' : ''; ?>>Automotive</option>
                                    <option value="Banking and Insurance" <?php echo $category === 'Banking and Insurance' ? 'selected' : ''; ?>>Banking and Insurance</option>
                                    <option value="Business and Administration" <?php echo $category === 'Business and Administration' ? 'selected' : ''; ?>>Business and Administration</option>
                                    <option value="Business Development" <?php echo $category === 'Business Development' ? 'selected' : ''; ?>>Business Development</option>
                                    <option value="Consultancy and Training" <?php echo $category === 'Consultancy and Training' ? 'selected' : ''; ?>>Consultancy and Training</option>
                                    <option value="Creative Arts" <?php echo $category === 'Creative Arts' ? 'selected' : ''; ?>>Creative Arts</option>
                                    <option value="Customer Service" <?php echo $category === 'Customer Service' ? 'selected' : ''; ?>>Customer Service</option>
                                    <option value="Development and Project Management" <?php echo $category === 'Development and Project Management' ? 'selected' : ''; ?>>Development and Project Management</option>
                                    <option value="Economics" <?php echo $category === 'Economics' ? 'selected' : ''; ?>>Economics</option>
                                    <option value="Education" <?php echo $category === 'Education' ? 'selected' : ''; ?>>Education</option>
                                    <option value="Engineering" <?php echo $category === 'Engineering' ? 'selected' : ''; ?>>Engineering</option>
                                    <option value="Environment and Natural Resource" <?php echo $category === 'Environment and Natural Resource' ? 'selected' : ''; ?>>Environment and Natural Resource</option>
                                    <option value="Event Management" <?php echo $category === 'Event Management' ? 'selected' : ''; ?>>Event Management</option>
                                    <option value="Graduate and Management Trainee" <?php echo $category === 'Graduate and Management Trainee' ? 'selected' : ''; ?>>Graduate and Management Trainee</option>
                                    <option value="Health Care" <?php echo $category === 'Health Care' ? 'selected' : ''; ?>>Health Care</option>
                                    <option value="Hotel and Hospitality" <?php echo $category === 'Hotel and Hospitality' ? 'selected' : ''; ?>>Hotel and Hospitality</option>
                                    <option value="Human Resource and Recruitment" <?php echo $category === 'Human Resource and Recruitment' ? 'selected' : ''; ?>>Human Resource and Recruitment</option>
                                    <option value="IT, Computer Science and Software Engineering" <?php echo $category === 'IT, Computer Science and Software Engineering' ? 'selected' : ''; ?>>IT, Computer Science and Software Engineering</option>
                                    <option value="Legal" <?php echo $category === 'Legal' ? 'selected' : ''; ?>>Legal</option>
                                    <option value="Logistics, Transport and Supply Chain" <?php echo $category === 'Logistics, Transport and Supply Chain' ? 'selected' : ''; ?>>Logistics, Transport and Supply Chain</option>
                                    <option value="Management" <?php echo $category === 'Management' ? 'selected' : ''; ?>>Management</option>
                                    <option value="FMCG and Manufacturing" <?php echo $category === 'FMCG and Manufacturing' ? 'selected' : ''; ?>>FMCG and Manufacturing</option>
                                    <option value="Communications, Media and Journalism" <?php echo $category === 'Communications, Media and Journalism' ? 'selected' : ''; ?>>Communications, Media and Journalism</option>
                                    <option value="Natural Sciences" <?php echo $category === 'Natural Sciences' ? 'selected' : ''; ?>>Natural Sciences</option>
                                    <option value="Pharmaceutical" <?php echo $category === 'Pharmaceutical' ? 'selected' : ''; ?>>Pharmaceutical</option>
                                    <option value="Purchasing and Procurement" <?php echo $category === 'Purchasing and Procurement' ? 'selected' : ''; ?>>Purchasing and Procurement</option>
                                    <option value="Quality Assurance" <?php echo $category === 'Quality Assurance' ? 'selected' : ''; ?>>Quality Assurance</option>
                                    <option value="Research and Development" <?php echo $category === 'Research and Development' ? 'selected' : ''; ?>>Research and Development</option>
                                    <option value="Retail, Wholesale and Distribution" <?php echo $category === 'Retail, Wholesale and Distribution' ? 'selected' : ''; ?>>Retail, Wholesale and Distribution</option>
                                    <option value="Sales and Marketing" <?php echo $category === 'Sales and Marketing' ? 'selected' : ''; ?>>Sales and Marketing</option>
                                    <option value="Security" <?php echo $category === 'Security' ? 'selected' : ''; ?>>Security</option>
                                    <option value="Technology" <?php echo $category === 'Technology' ? 'selected' : ''; ?>>Technology</option>
                                    <option value="Social Sciences and Community Service" <?php echo $category === 'Social Sciences and Community Service' ? 'selected' : ''; ?>>Social Sciences and Community Service</option>
                                    <option value="Telecommunications" <?php echo $category === 'Telecommunications' ? 'selected' : ''; ?>>Telecommunications</option>
                                    <option value="Travel and Tourism" <?php echo $category === 'Travel and Tourism' ? 'selected' : ''; ?>>Travel and Tourism</option>
                                    <option value="Veterinary Services" <?php echo $category === 'Veterinary Services' ? 'selected' : ''; ?>>Veterinary Services</option>
                                    <option value="Warehouse, Supply Chain and Distribution" <?php echo $category === 'Warehouse, Supply Chain and Distribution' ? 'selected' : ''; ?>>Warehouse, Supply Chain and Distribution</option>
                                    <option value="Water and Sanitation" <?php echo $category === 'Water and Sanitation' ? 'selected' : ''; ?>>Water and Sanitation</option>

                                </select>
                                <?php if ($category !== ''): ?>
                                    <button type="button" class="btn btn-outline-danger remove-category-btn">Remove</button>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                        <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            const categoriesContainer = document.getElementById('categoriesContainer');
                            const addCategoryBtn = document.getElementById('addCategoryBtn');

                            // Category options template
                            const categoryOptions = `
                                <option value="" selected disabled></option>
                                <option value="Accounting and Finance">Accounting and Finance</option>
                                <option value="Admin, Secretarial, and Clerical">Admin, Secretarial, and Clerical</option>
                                <option value="Agriculture">Agriculture</option>
                                <option value="Architecture and Construction">Architecture and Construction</option>
                                <option value="Automotive">Automotive</option>
                                <option value="Banking and Insurance">Banking and Insurance</option>
                                <option value="Business and Administration">Business and Administration</option>
                                <option value="Business Development">Business Development</option>
                                <option value="Consultancy and Training">Consultancy and Training</option>
                                <option value="Creative Arts">Creative Arts</option>
                                <option value="Customer Service">Customer Service</option>
                                <option value="Development and Project Management">Development and Project Management</option>
                                <option value="Economics">Economics</option>
                                <option value="Education">Education</option>
                                <option value="Engineering">Engineering</option>
                                <option value="Environment and Natural Resource">Environment and Natural Resource</option>
                                <option value="Event Management">Event Management</option>
                                <option value="Graduate and Management Trainee">Graduate and Management Trainee</option>
                                <option value="Health Care">Health Care</option>
                                <option value="Hotel and Hospitality">Hotel and Hospitality</option>
                                <option value="Human Resource and Recruitment">Human Resource and Recruitment</option>
                                <option value="IT, Computer Science and Software Engineering">IT, Computer Science and Software Engineering</option>
                                <option value="Legal">Legal</option>
                                <option value="Logistics, Transport and Supply Chain">Logistics, Transport and Supply Chain</option>
                                <option value="Management">Management</option>
                                <option value="FMCG and Manufacturing">FMCG and Manufacturing</option>
                                <option value="Communications, Media and Journalism">Communications, Media and Journalism</option>
                                <option value="Natural Sciences">Natural Sciences</option>
                                <option value="Pharmaceutical">Pharmaceutical</option>
                                <option value="Purchasing and Procurement">Purchasing and Procurement</option>
                                <option value="Quality Assurance">Quality Assurance</option>
                                <option value="Research and Development">Research and Development</option>
                                <option value="Retail, Wholesale and Distribution">Retail, Wholesale and Distribution</option>
                                <option value="Sales and Marketing">Sales and Marketing</option>
                                <option value="Security">Security</option>
                                <option value="Technology">Technology</option>
                                <option value="Social Sciences and Community Service">Social Sciences and Community Service</option>
                                <option value="Telecommunications">Telecommunications</option>
                                <option value="Travel and Tourism">Travel and Tourism</option>
                                <option value="Veterinary Services">Veterinary Services</option>
                                <option value="Warehouse, Supply Chain and Distribution">Warehouse, Supply Chain and Distribution</option>
                                <option value="Water and Sanitation">Water and Sanitation</option>
                            `;
                
                            // Add new category select
                            addCategoryBtn.addEventListener('click', function () {
                                const newCategoryGroup = document.createElement('div');
                                newCategoryGroup.className = 'input-group mb-2';
                                newCategoryGroup.innerHTML = `
                                    <select class="form-select" name="categories[]">
                                        ${categoryOptions}
                                    </select>
                                    <button type="button" class="btn btn-outline-danger remove-category-btn">Remove</button>
                                `;
                                categoriesContainer.appendChild(newCategoryGroup);
                            });

                            // Remove category
                            categoriesContainer.addEventListener('click', function (e) {
                                if (e.target.classList.contains('remove-category-btn')) {
                                    e.target.closest('.input-group').remove();
                                }
                            });
                        });
                        </script>
                    </div>
                        <button type="button" class="btn btn-outline-dark rounded-pill mt-2" id="addCategoryBtn">Add</button>
                    </div>
            <div class="row g-6 mb-4"> 
                </div>
                <div class="row mb-2">
                    <!-- Description Field -->
                    <div class="col-md-12 mb-2">
                        <label for="request_description" class=""><?= lang('Branches.description') ?></label>
                        <textarea class="form-control" name="request_description" rows="3"><?= old('request_description', $personnel->request_description ?? '') ?></textarea>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade" id="additional" role="tabpanel" aria-labelledby="additional-tab">
                <div class="accordion" id="additionalAccordion">
                    <!-- Reason -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="reasonHeading">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#reasonCollapse" aria-expanded="false" aria-controls="reasonCollapse">
                                <?= lang('Hr.reason') ?>
                            </button>
                        </h2>
                        <div id="reasonCollapse" class="accordion-collapse collapse" aria-labelledby="reasonHeading" data-bs-parent="#additionalAccordion">
                            <div class="accordion-body">
                                <textarea class="form-control" id="reason" name="reason" rows="4"><?= old('reason', $personnel->reason ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>
                    <!-- Notes -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="notesHeading">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#notesCollapse" aria-expanded="false" aria-controls="notesCollapse">
                                <?= lang('Hr.note') ?>
                            </button>
                        </h2>
                        <div id="notesCollapse" class="accordion-collapse collapse" aria-labelledby="notesHeading" data-bs-parent="#additionalAccordion">
                            <div class="accordion-body">
                                <textarea class="form-control" id="notes" name="notes" rows="4"><?= old('notes', $personnel->notes ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>
                    <!-- Summary -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="summaryHeading">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#summaryCollapse" aria-expanded="false" aria-controls="summaryCollapse">
                                <?= lang('Hr.summary') ?>
                            </button>
                        </h2>
                        <div id="summaryCollapse" class="accordion-collapse collapse" aria-labelledby="summaryHeading" data-bs-parent="#additionalAccordion">
                            <div class="accordion-body">
                                <textarea class="form-control" id="summary" name="summary" rows="4"><?= old('summary', $personnel->summary ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Required Skills -->
                <div class="mt-4">
                    <label for="required_skills" class=""><?= lang('Hr.requiredSkills') ?></label>
                    <div id="skillsContainer">
                        <?php
                        // Split stored skills into an array, or use a single empty input if none exist
                        $skills = !empty($personnel->required_skills) ? explode(',', $personnel->required_skills) : [''];
                        foreach ($skills as $skill):
                            $skill = trim($skill);
                        ?>
                            <div class="input-group mb-2">
                                <input type="text" class="form-control" name="required_skills[]" value="<?= esc($skill) ?>" placeholder="">
                                <?php if ($skill !== ''): ?>
                                    <button type="button" class="btn btn-outline-danger remove-skill-btn">Remove</button>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" class="btn btn-outline-dark rounded-pill mt-2" id="addSkillBtn"><?= lang('Hr.addSkill') ?></button>
                </div>
            </div>
            <div class="text-end mt-4">
                <button type="submit" class="btn btn-primary btn-lg px-5 rounded-pill">
                    <?= lang('Hr.save') ?>
                </button>
            </div>
        </div>
    </div>
</x-admin-box>
<script>
// Handle adding new skill input fields
document.getElementById('addSkillBtn').addEventListener('click', function() {
    const container = document.getElementById('skillsContainer');
    const newInputGroup = document.createElement('div');
    newInputGroup.className = 'input-group mb-2';
    newInputGroup.innerHTML = `
        <input type="text" class="form-control" name="required_skills[]" placeholder="">
        <button type="button" class="btn btn-outline-danger remove-skill-btn">Remove</button>
    `;
    container.appendChild(newInputGroup);
});

// Handle removing skill input fields
document.getElementById('skillsContainer').addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-skill-btn')) {
        e.target.closest('.input-group').remove();
    }
});
</script>
</form>  
<!-- Add this to your main layout file if you haven't already -->
     <script>
document.addEventListener('DOMContentLoaded', function() {
    const daySelect = document.getElementById('dob_day');
    const monthSelect = document.getElementById('dob_month');
    const yearSelect = document.getElementById('dob_year');
    const hiddenInput = document.getElementById('expected_start_date');
    const initialDay = <?= $d ? (int)$d : 'null' ?>;

    function daysInMonth(y, m) {
        return new Date(y, m, 0).getDate();
    }

    function updateDayOptions() {
        const y = parseInt(yearSelect.value, 10),
              m = parseInt(monthSelect.value, 10);
        if (!y || !m) return;
        const count = daysInMonth(y, m);
        const prev = initialDay;
        daySelect.innerHTML = '<option value=""></option>';
        for (let i = 1; i <= count; i++) {
            const opt = document.createElement('option');
            opt.value = i;
            opt.text = i;
            if (i === prev) opt.selected = true;
            daySelect.appendChild(opt);
        }
    }

    function updateHidden() {
        const d = daySelect.value.padStart(2, '0'),
              m = monthSelect.value.padStart(2, '0'),
              y = yearSelect.value;
        if (d && m && y) hiddenInput.value = `${y}-${m}-${d}`;
    }

    [monthSelect, yearSelect].forEach(el =>
        el.addEventListener('change', () => {
            updateDayOptions();
            updateHidden();
        })
    );
    daySelect.addEventListener('change', updateHidden);

    updateDayOptions();
    updateHidden();
});
</script>

<?php if (isset($page) && $page->deleted_at !== null) : ?>
<div class="alert danger">
    <?= lang('Pages.pageWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($page->deleted_at)->humanize() ?>.
    <a href="<?= url_to('recycler-restore', 'pages', $page->id) ?>"><?= lang('Pages.restorePage')?></a>
</div>
<?php endif; ?>
<?php $this->endSection() ?>