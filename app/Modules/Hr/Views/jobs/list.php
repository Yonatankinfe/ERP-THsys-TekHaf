<?php 
use Bonfire\Users\Models\UserModel;
$userModel = new UserModel();

use App\Modules\Company\Models\CompanyModel;

$companyModel = new CompanyModel();

// Context: 'all' for normal jobs list, 'internal' for internal vacancies page
$context = $context ?? 'all';
?>

<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row">
        <div class="col">
            <h2><?= lang('Hr.jobTitle') ?></h2>
        </div>
        <?php if (auth()->user()->can('jobs.create')): ?>
            <div class="col-auto">
                <a href="<?= url_to('job-new') ?>" class="d-inline-flex align-items-center btn btn-primary px-4 py-2 rounded-pill"><?= lang('Hr.new') ?></a>
            </div>
        <?php endif ?>
    </div>    
</x-page-head>

<div class="row">
    <!-- Fixed Filter Sidebar -->
    <div class="col-12 col-md-3 d-block" id="job-filter-box">
        <style>
            @media (min-width: 768px) {
                #job-filter-box {
                    position: fixed;
                    height: 100vh;
                    overflow-y: auto;
                }
            }

            @media (max-width: 767.98px) {
                #job-filter-box {
                    position: static;
                }
            }
        </style>
        <x-admin-box>
            <form id="searchForm" method="post"
                  hx-post="<?= site_url(ADMIN_AREA . '/hr/jobs/search' )?>"
                  hx-target="#card"
                  hx-trigger="submit"
                  hx-swap="innerHTML">
                  
                <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                <input type="hidden" name="context" value="<?= esc($context) ?>">
                <?php if ($context === 'internal'): ?>
                    <!-- Always restrict to internal jobs on the internal vacancies page -->
                    <input type="hidden" name="job_type[]" value="internal">
                <?php endif; ?>
                  
                <div class="row d-flex align-items-center gap-2 p-2">
                    <div class="col-12 col-md-5">
                        <p class="mb-0 fs-5 fw-semibold"><?= $openedJobs ?> <?= lang('Hr.jobsOpened') ?></p>
                    </div>
                    <div class="row-12 row-md-3 ms-auto">
                        <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill">
                            <?= lang('Hr.findJob') ?>
                        </button>
                    </div>
                </div>
                
                <div class="accordion" id="filterAccordion">
                    <!-- Status Filter -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="statusHeading">
                            <button class="accordion-button fs-6 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#statusCollapse" aria-expanded="false" aria-controls="statusCollapse">
                                <?= lang('Hr.status') ?>
                            </button>
                        </h2>
                        <div id="statusCollapse" class="accordion-collapse collapse" aria-labelledby="statusHeading" data-bs-parent="#filterAccordion">
                            <div class="accordion-body">
                                <div class="row">
                                    <?php
                                    $statuses = ['open', 'closed', 'draft', 'pending', 'rejected', 'archived'];
                                    foreach ($statuses as $status): ?>
                                        <div class="col-6">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="status[]" value="<?= esc($status) ?>" id="status-<?= esc(strtolower($status)) ?>">
                                                <label class="form-check-label fs-6" for="status-<?= esc(strtolower($status)) ?>">
                                                    <?= esc(ucfirst(str_replace('_', ' ', $status))) ?>
                                                </label>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Job Type Filter (hidden when viewing internal vacancies, since job_type is fixed to internal) -->
                    <?php if ($context !== 'internal'): ?>
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="jobTypeHeading">
                            <button class="accordion-button fs-6 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#jobTypeCollapse" aria-expanded="false" aria-controls="jobTypeCollapse">
                                Job Type
                            </button>
                        </h2>
                        <div id="jobTypeCollapse" class="accordion-collapse collapse" aria-labelledby="jobTypeHeading" data-bs-parent="#filterAccordion">
                            <div class="accordion-body">
                                <div class="row">
                                    <?php $jobTypes = ['external', 'internal']; ?>
                                    <?php foreach ($jobTypes as $type): ?>
                                        <div class="col-6">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="job_type[]" value="<?= esc($type) ?>" id="job-type-<?= esc($type) ?>">
                                                <label class="form-check-label fs-6" for="job-type-<?= esc($type) ?>">
                                                    <?= esc(ucfirst($type)) ?>
                                                </label>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Department Filter -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="departmentHeading">
                            <button class="accordion-button fs-6 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#departmentCollapse" aria-expanded="false" aria-controls="departmentCollapse">
                                <?= lang('Hr.department') ?>
                            </button>
                        </h2>
                        <div id="departmentCollapse" class="accordion-collapse collapse" aria-labelledby="departmentHeading" data-bs-parent="#filterAccordion">
                            <div class="accordion-body">
                                <div id="departmentsContainer">
                                    <?php
                                    // Initialize departments array (use old input or default to one empty select)
                                    $selectedDepartments = old('departments', []) ?: [''];
                                    foreach ($selectedDepartments as $selectedDepartmentId):
                                        $selectedDepartmentId = trim($selectedDepartmentId);
                                    ?>
                                        <div class="input-group mb-2">
                                            <select class="form-select" name="departments[]">
                                                <option value="" <?= $selectedDepartmentId === '' ? 'selected' : '' ?>>All</option>
                                                <?php foreach ($departments as $department): ?>
                                                    <option value="<?= esc($department->id) ?>" <?= $selectedDepartmentId == $department->id ? 'selected' : '' ?>>
                                                        <?= esc($department->title) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <?php if ($selectedDepartmentId !== ''): ?>
                                                <button type="button" class="btn btn-outline-danger remove-department-btn">Remove</button>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                                <button type="button" class="btn btn-outline-dark btn-sm rounded-pill mt-2" id="addDepartmentBtn">Add</button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Category Filter -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="catagoryHeading">
                            <button class="accordion-button fs-6 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#catagoryCollapse" aria-expanded="false" aria-controls="catagoryCollapse">
                                <?= lang('Hr.catagory') ?>
                            </button>
                        </h2>
                        <div id="catagoryCollapse" class="accordion-collapse collapse" aria-labelledby="catagoryHeading" data-bs-parent="#filterAccordion">
                            <div class="accordion-body">
                                <div id="categoriesContainer">
                                    <?php
                                    // Split stored categories into an array, or use a single empty select if none exist
                                    $categories = !empty($job->category) ? explode(',', $job->category) : [''];
                                    foreach ($categories as $category):
                                        $category = trim($category);
                                    ?>
                                        <div class="input-group mb-2">
                                            <select class="form-select" name="categories[]">
                                                <option value="" <?php echo $category === '' ? 'selected' : ''; ?>>All </option>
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
                                </div>
                                <button type="button" class="btn btn-outline-dark btn-sm rounded-pill mt-2" id="addCategoryBtn">Add</button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Location Filter -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="locationHeading">
                            <button class="accordion-button fs-6 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#locationCollapse" aria-expanded="false" aria-controls="locationCollapse">
                                <?= lang('Hr.location') ?>
                            </button>
                        </h2>
                        <div id="locationCollapse" class="accordion-collapse collapse" aria-labelledby="locationHeading" data-bs-parent="#filterAccordion">
                            <div class="accordion-body">
                                <div class="row">
                                    <input type="text" class="form-control mb-2" name="location" id="location">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Education Level Filter -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="educationlevelHeading">
                            <button class="accordion-button fs-6 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#educationlevelCollapse" aria-expanded="false" aria-controls="educationCollapse">
                                <?= lang('Hr.education') ?>
                            </button>
                        </h2>
                        <div id="educationlevelCollapse" class="accordion-collapse collapse" aria-labelledby="educationlevelHeading" data-bs-parent="#filterAccordion">
                            <div class="accordion-body">
                                <div id="educationContainer">
                                    <?php
                                    // Split stored education levels into an array
                                    $educations = !empty($job->education_level) ? explode(',', $job->education_level) : [''];
                                    foreach ($educations as $education):
                                        $education = trim($education);
                                    ?>
                                        <div class="input-group mb-2">
                                            <select class="form-select" name="education">
                                                <option value="" <?= $education === '' ? 'selected' : ''; ?>>All</option>
                                                <option value="High School" <?= $education === 'High School' ? 'selected' : ''; ?>>High School</option>
                                                <option value="Diploma" <?= $education === 'Diploma' ? 'selected' : ''; ?>>Diploma</option>
                                                <option value="Bachelor's Degree" <?= $education === "Bachelor's Degree" ? 'selected' : ''; ?>>Bachelor's Degree</option>
                                                <option value="Master's Degree" <?= $education === "Master's Degree" ? 'selected' : ''; ?>>Master's Degree</option>
                                                <option value="PhD" <?= $education === 'PhD' ? 'selected' : ''; ?>>PhD</option>
                                                <option value="Other" <?= $education === 'Other' ? 'selected' : ''; ?>>Other</option>
                                            </select>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Experience Filter -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="educationHeading">
                            <button class="accordion-button fs-6 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#educationCollapse" aria-expanded="false" aria-controls="educationCollapse">
                                <?= lang('Hr.experience') ?>
                            </button>
                        </h2>
                        <div id="educationCollapse" class="accordion-collapse collapse" aria-labelledby="educationHeading" data-bs-parent="#filterAccordion">
                            <div class="accordion-body">
                                <div class="row">
                                    <?php
                                    $educationLevels = ['entry', 'mid', 'senior', 'executive'];
                                    foreach ($educationLevels as $index => $level): ?>
                                        <div class="col-6">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="experience[]" value="<?= ucfirst(esc($level)) ?>" id="education-<?= esc(strtolower($level)) ?>">
                                                <label class="form-check-label fs-6" for="education-<?= esc(strtolower($level)) ?>">
                                                    <?= esc($level) ?>
                                                </label>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Position Type Filter -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="positionTypeHeading">
                            <button class="accordion-button fs-6 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#positionTypeCollapse" aria-expanded="false" aria-controls="positionTypeCollapse">
                                <?= lang('Hr.positionType') ?>
                            </button>
                        </h2>
                        <div id="positionTypeCollapse" class="accordion-collapse collapse" aria-labelledby="positionTypeHeading" data-bs-parent="#filterAccordion">
                            <div class="accordion-body">
                                <div class="row">
                                    <?php
                                    $positionTypes = ['full_time', 'part_time', 'contractor'];
                                    foreach ($positionTypes as $type): ?>
                                        <div class="col-6">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="position_type[]" value="<?= esc($type) ?>" id="position-type-<?= esc(strtolower($type)) ?>">
                                                <label class="form-check-label fs-6" for="position-type-<?= esc(strtolower($type)) ?>">
                                                    <?= esc(ucfirst(str_replace('_', ' ', $type))) ?>
                                                </label>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Work Experience Filter -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="workExperienceHeading">
                            <button class="accordion-button fs-6 collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#workExperienceCollapse" aria-expanded="false" aria-controls="workExperienceCollapse">
                                <?= lang('Hr.workExperienceYears') ?>
                            </button>
                        </h2>
                        <div id="workExperienceCollapse" class="accordion-collapse collapse" aria-labelledby="workExperienceHeading" data-bs-parent="#filterAccordion">
                            <div class="accordion-body">
                                <input type="number" class="form-control mb-2" name="work_experience"  min="0" step="1" id="work-experience">
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </x-admin-box>
    </div>
    
    <!-- Jobs Cards -->
    <div class="col-12 col-md-8 offset-md-4">
        <x-admin-box>
            <div class="form-floating">
            <input type="search"
                   class="form-control"
                   placeholder="<?= lang('Hr.search') ?>"
                   id="searchJobs"
                   name="searchJobs"
                   hx-post="<?= site_url(ADMIN_AREA . '/hr/jobs/search' )?>"
                   hx-trigger="keyup changed delay:500ms"
                   hx-target="#card"
                   hx-swap="innerHTML"
                   hx-include="#searchForm"
                   hx-push-url="false"
                   hx-indicator=".htmx-indicator">
                <div class="htmx-indicator">Loading...</div>
                <label for="searchJobs" class="fs-6"><?= lang('Hr.search') ?></label>
            </div>
        </x-admin-box>
        <div id="card">
            <!-- job card list -->   
            <?php echo view('App\Modules\Hr\Views\jobs/_job_card', [
                'jobs' => $jobs ?? [],
                'companyModel' => $companyModel,
            ]); ?>  
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Department functionality
    const departmentsContainer = document.getElementById('departmentsContainer');
    const addDepartmentBtn = document.getElementById('addDepartmentBtn');

    // Department options template (generated dynamically from PHP)
    const departmentOptions = `
        <option value="" selected disabled> </option>
        <?php foreach ($departments as $department): ?>
            <option value="<?= esc($department->id) ?>"><?= esc($department->title) ?></option>
        <?php endforeach; ?>
    `;

    // Add new department select
    if (addDepartmentBtn) {
        addDepartmentBtn.addEventListener('click', function () {
            const newDepartmentGroup = document.createElement('div');
            newDepartmentGroup.className = 'input-group mb-2';
            newDepartmentGroup.innerHTML = `
                <select class="form-select" name="departments[]">
                    ${departmentOptions}
                </select>
                <button type="button" class="btn btn-outline-danger remove-department-btn">Remove</button>
            `;
            departmentsContainer.appendChild(newDepartmentGroup);
        });
    }

    // Remove department
    if (departmentsContainer) {
        departmentsContainer.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-department-btn')) {
                e.target.closest('.input-group').remove();
            }
        });
    }

    // Category functionality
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
    if (addCategoryBtn) {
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
    }

    // Remove category
    if (categoriesContainer) {
        categoriesContainer.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-category-btn')) {
                e.target.closest('.input-group').remove();
            }
        });
    }
});
</script>

<?php $this->endSection() ?>
<?php $this->section('scripts') ?>
<?php $this->endSection() ?>