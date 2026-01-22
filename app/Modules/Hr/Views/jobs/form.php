<?php 
use Bonfire\Users\Models\UserModel;
$userModel = new UserModel();
$positionsList = $positions ?? [];
$positionsPlaceholder = lang('Hr.selectPosition');
if ($positionsPlaceholder === 'Jobs.selectPosition') {
    $positionsPlaceholder = 'Select position';
}
?>

<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <a href="<?= $adminLink ?>" class="back">← <?= lang('Hr.jobTitle') ?></a>
    <h2><?= ! is_null($job->id ?? null) ? lang('Hr.editJobPost') : lang('Hr.postJobs') ?></h2> 
</x-page-head>

<!-- Include Bootstrap 5, jQuery, Summernote, and Flatpickr CDN -->


<form action="<?= $adminLink . 'save' ?>" method="post" autocomplete="off" id="jobForm">
    <?= csrf_field() ?>
    <?php if (! is_null($job->id ?? null)) : ?>
        <input type="hidden" name="id" value="<?= $job->id ?>">
    <?php endif; ?>
    
    <x-admin-box>
        <!-- Error Alert -->
        <div id="errorAlert" class="alert alert-danger d-none mb-4" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>
            <span id="errorMessage">Please fill all required fields before proceeding.</span>
        </div>

        <!-- Progress Bar -->
        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="progress w-100" style="height: 10px;">
                    <div id="progressBar" class="progress-bar bg-primary" role="progressbar" style="width: 33.33%;" aria-valuenow="33.33" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
            <div class="d-flex justify-content-between text-muted small">
                <span class="fw-medium"><?= lang('Hr.general') ?></span>
                <span class="fw-medium"><?= lang('Hr.qualificationsSkills') ?></span>
                <span class="fw-medium"><?= lang('Hr.additionalDetails') ?></span>
            </div>
        </div>

        <!-- Section 1: Basic Information -->
        <div id="section1" class="section">
            <h3 class="fs-5 fw-semibold mb-3"><?= lang('Hr.general') ?></h3>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="title" class="   "><?= lang('Hr.title') ?> <span class="text-danger">*</span></label>
                    <select class="form-select" id="title" name="title" required>
                        <option value=""><?= esc($positionsPlaceholder) ?></option>
                        <?php foreach ($positionsList as $position): ?>
                            <option value="<?= esc($position->title) ?>" <?= old('title', $job->title ?? '') === $position->title ? 'selected' : '' ?>>
                                <?= esc($position->title) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback">The job title is required.</div>
                </div>
                 <div class="col-md-6">
                    <label for="position_type" class="   "><?= lang('Hr.positionType') ?></label>
                    <select class="form-select" id="position_type" name="position_type">
                        <option value=""></option>
                        <option value="full_time" <?= old('position_type', $job->position_type ?? '') === 'full_time' ? 'selected' : '' ?>><?= lang('Hr.fullTime') ?></option>
                        <option value="part_time" <?= old('position_type', $job->position_type ?? '') === 'part_time' ? 'selected' : '' ?>><?= lang('Hr.partTime') ?></option>
                        <option value="contract" <?= old('position_type', $job->position_type ?? '') === 'contract' ? 'selected' : '' ?>><?= lang('Hr.contract') ?></option>
                    </select>
                </div>
            </div>

            <div class="row g-3 mt-3">
                <div class="col-md-6">
                    <label for="job_type" class="   ">Job Type</label>
                    <select class="form-select" id="job_type" name="job_type">
                        <?php $currentJobType = old('job_type', $job->job_type ?? 'external'); ?>
                        <option value="external" <?= $currentJobType === 'external' ? 'selected' : '' ?>>External</option>
                        <option value="internal" <?= $currentJobType === 'internal' ? 'selected' : '' ?>>Internal</option>
                    </select>
                </div>

               <div class="col-md-6">
                    <label for="request_number_button" class=""><?= lang('Hr.requestNumber') ?> <span class="text-danger">*</span></label>
                    <input type="hidden" id="request_number" name="request_number" value="<?= old('request_number', $job->request_number ?? '') ?>">
                    <div class="dropdown">
                        <button class="btn btn-light border w-100 text-start d-flex justify-content-between align-items-center" type="button" id="request_number_button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span id="selected_request_text"> </span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-down text-muted" viewBox="0 16 16">
                                <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/>
                            </svg>
                        </button>
                        <ul class="dropdown-menu w-100" aria-labelledby="request_number_button">
                            <?php foreach ($personnel_requests as $request): ?>
                                <li>
                                    <a class="dropdown-item" href="#" data-value="<?= esc($request->request_number) ?>">
                                        <div class="fw-bold"><?= esc($request->position_title) ?></div>
                                        <small class="text-muted"><?= esc($request->request_number) ?></small>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="invalid-feedback">The personnel request is required.</div>
                </div>
          
            </div>

            <div id="internal_criteria" class="row g-3 mt-3 d-none">
                <div class="col-md-6">
                    <label for="internal_performance_requirement" class="   ">Internal Performance Requirement (%)</label>
                    <input type="number" min="0" max="100" step="1" class="form-control" id="internal_performance_requirement" name="internal_performance_requirement" value="<?= old('internal_performance_requirement', $job->internal_performance_requirement ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label for="internal_years_at_position" class="   ">Minimum Years at Position (Internal)</label>
                    <input type="number" min="0" step="1" class="form-control" id="internal_years_at_position" name="internal_years_at_position" value="<?= old('internal_years_at_position', $job->internal_years_at_position ?? '') ?>">
                </div>
            </div>

            
            
            
            <div class="row g-3 mt-3">
                <div class="col-md-6">
                    <label for="posted_date" class=""><?= lang('Hr.postedDate') ?><span class="text-danger">*</span></label>
                    <input type="text" class="form-control flatpickr" id="posted_date_input" required>
                    <input type="hidden" id="posted_date" name="posted_date" value="<?= old('posted_date', $job->posted_date ?? date('Y-m-d')) ?>">
                </div>
                <div class="col-md-6">
                    <label for="closing_date" class=""><?= lang('Hr.closingDate') ?></label>
                    <input type="text" class="form-control flatpickr" id="closing_date_input">
                    <input type="hidden" id="closing_date" name="closing_date" value="<?= old('closing_date', $job->closing_date ?? '') ?>">
                </div>
            </div>
            <div class="accordion py-4" id="additionalDetailsAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="jobSummaryHeading">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#jobSummaryCollapse" aria-expanded="false" aria-controls="jobSummaryCollapse">
                            <?= lang('Hr.jobSummary') ?> <span class="text-danger">*</span>
                        </button>
                    </h2>
                    <div id="jobSummaryCollapse" class="accordion-collapse collapse" aria-labelledby="jobSummaryHeading" data-bs-parent="#additionalDetailsAccordion">
                        <div class="accordion-body">
                            <div id="job_summary"></div>
                            <input type="hidden" id="job_summary_hidden" name="job_summary" value="<?= old('job_summary', $job->job_summary ?? '') ?>">
                            <div class="invalid-feedback d-none" id="job_summary_error">The job summary is required.</div>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="responsibilitiesHeading">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#responsibilitiesCollapse" aria-expanded="false" aria-controls="responsibilitiesCollapse">
                            <?= lang('Hr.responsibilities') ?>
                        </button>
                    </h2>
                    <div id="responsibilitiesCollapse" class="accordion-collapse collapse" aria-labelledby="responsibilitiesHeading" data-bs-parent="#additionalDetailsAccordion">
                        <div class="accordion-body">
                            <textarea class="form-control" id="responsibilities" name="responsibilities" rows="6"><?= old('responsibilities', $job->responsibilities ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Qualifications & Skills -->
        <div id="section2" class="section d-none">
            <h3 class="fs-5 fw-semibold mb-3"><?= lang('Hr.qualificationsSkills') ?></h3>
            <div class="accordion py-4" id="qualificationsAccordion">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="minimumQualificationsHeading">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#minimumQualificationsCollapse" aria-expanded="false" aria-controls="minimumQualificationsCollapse">
                            <?= lang('Hr.minimumQualifications') ?>
                        </button>
                    </h2>
                    <div id="minimumQualificationsCollapse" class="accordion-collapse collapse" aria-labelledby="minimumQualificationsHeading" data-bs-parent="#qualificationsAccordion">
                        <div class="accordion-body">
                            <textarea class="form-control" id="minimum_qualifications" name="minimum_qualifications" rows="4"><?= old('minimum_qualifications', $job->minimum_qualifications ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="preferredQualificationsHeading">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#preferredQualificationsCollapse" aria-expanded="false" aria-controls="preferredQualificationsCollapse">
                            <?= lang('Hr.preferredQualifications') ?>
                        </button>
                    </h2>
                    <div id="preferredQualificationsCollapse" class="accordion-collapse collapse" aria-labelledby="preferredQualificationsHeading" data-bs-parent="#qualificationsAccordion">
                        <div class="accordion-body">
                            <textarea class="form-control" id="preferred_qualifications" name="preferred_qualifications" rows="4"><?= old('preferred_qualifications', $job->preferred_qualifications ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-3 mt-3">
                <div class="col-md-4">
                    <label for="experience_level" class=""><?= lang('Hr.experienceLevel') ?></label>
                    <select class="form-select" id="experience_level" name="experience_level">
                        <option value=""></option>
                        <option value="entry" <?= old('experience_level', $job->experience_level ?? '') === 'entry' ? 'selected' : '' ?>><?= lang('Hr.entryLevel') ?></option>
                        <option value="mid" <?= old('experience_level', $job->experience_level ?? '') === 'mid' ? 'selected' : '' ?>><?= lang('Hr.midLevel') ?></option>
                        <option value="senior" <?= old('experience_level', $job->experience_level ?? '') === 'senior' ? 'selected' : '' ?>><?= lang('Hr.seniorLevel') ?></option>
                        <option value="executive" <?= old('experience_level', $job->experience_level ?? '') === 'executive' ? 'selected' : '' ?>><?= lang('Hr.executive') ?></option>
                    </select>
                </div>

                


                <div class="col-md-4">
                    <label for="education_level" class="   "><?= lang('Hr.educationLevel') ?></label>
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
                 <div class="col-md-4">
                        <label for="field_of_study" class="   "><?= lang('Hr.fieldOfStudy') ?></label>
                        <input type="text" class="form-control" id="field_of_study" name="field_of_study" value="<?= old('field_of_study', $job->field_of_study ?? '') ?>">
                    </div>
                <div class="row g-3 mt-3">
                   
                    <div class="col-md-6">
                        <label for="cgpa" class="   "><?= lang('Hr.cgpa') ?></label>
                        <input type="number" step="0.01" class="form-control" id="cgpa" name="cgpa" value="<?= old('cgpa', $job->cgpa ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="required_work_experience" class="   "><?= lang('Hr.requiredWorkExperience') ?></label>
                        <input type="number" class="form-control" id="required_work_experience" name="required_work_experience" value="<?= old('required_work_experience', $job->required_work_experience ?? '') ?>">
                    </div>
                </div>
                
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="job_code" class="   "><?= lang('Hr.jobCode') ?></label>
                    <input type="text" class="form-control" id="job_code" name="job_code" value="<?= old('job_code', $job->job_code ?? '') ?>">
                </div>
                <div class="col-md-6">
                    <label for="number_of_positions" class="   "><?= lang('Hr.numberOfPositions') ?></label>
                    <input type="number" class="form-control" id="number_of_positions" name="number_of_positions" value="<?= old('number_of_positions', $job->number_of_positions ?? '1') ?>" min="1">
                </div>
            </div>
        </div>

             
            <div class="mt-4">
                <label for="required_skills" class="   "><?= lang('Hr.requiredSkills') ?></label>
                <div id="skillsContainer">
                    <?php 
                    $skills = old('required_skills', isset($job->required_skills) ? (is_array($job->required_skills) ? $job->required_skills : explode(',', $job->required_skills)) : ['']);
                    foreach ($skills as $index => $skill): 
                    ?>
                    <div class="input-group d-flex align-items-center mb-2">
                        <input type="text" class="form-control" name="required_skills[]" value="<?= trim($skill) ?>" placeholder=" ">
                        <?php if ($index > 0): ?>
                        <button type="button" class="btn btn-outline-danger rounded-pill ms-2 remove-skill-btn"><?= lang('Hr.remove') ?></button>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <button type="button" id="addSkillBtn" class="btn btn-outline-secondary rounded-pill mt-2"><?= lang('Hr.addSkill') ?></button>
            </div>
        </div>

        <!-- Section 3: Additional Details -->
        <div id="section3" class="section d-none">
            <h3 class="fs-5 fw-semibold mb-3"><?= lang('Hr.additionalDetails') ?></h3>
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="salary_min" class="   "><?= lang('Hr.salaryMin') ?></label>
                    <input type="number" class="form-control" id="salary_min" name="salary_min" value="<?= old('salary_min', $job->salary_min ?? '') ?>" step="0.01">
                </div>
                <div class="col-md-4">
                    <label for="salary_max" class="   "><?= lang('Hr.salaryMax') ?></label>
                    <input type="number" class="form-control" id="salary_max" name="salary_max" value="<?= old('salary_max', $job->salary_max ?? '') ?>" step="0.01">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <div class="form-check">
                        <!-- Hidden input ensures 0 is sent if unchecked -->
                        <input type="hidden" name="salary_benefits_visible" value="0">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            id="salary_benefits_visible"
                            name="salary_benefits_visible"
                            value="1"
                            <?= old('salary_benefits_visible', $job->salary_benefits_visible ?? 0) ? 'checked' : '' ?>
                        >

                        <label class="form-check-label" for="salary_benefits_visible">
                            <?= lang('Hr.salaryBenefitsVisible') ?>
                        </label>
                    </div>
                </div>

            </div>
            <div class="mt-4">
                <label for="benefits" class="   "><?= lang('Hr.benefits') ?></label>
                <textarea class="form-control" id="benefits" name="benefits" rows="4"><?= old('benefits', $job->benefits ?? '') ?></textarea>
            </div>
            <div class="mt-4">
                <label for="categories" class="">Select category</label>
                <div id="categoriesContainer">
                    <?php
                    // Split stored categories into an array, or use a single empty select if none exist
                    $categories = !empty($job->category) ? explode(',', $job->category) : [''];
                    foreach ($categories as $category):
                        $category = trim($category);
                    ?>
                        <div class="input-group mb-2">
                            <select class="form-select" name="categories[]">
                               <option value="" <?php echo $category === '' ? 'selected' : ''; ?> disabled></option>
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

           
            <div class="col-md-6">
                <div class="mt-2">
                    <label for="registration_place" class=""><?= lang('Hr.registrationPlace') ?></label>
                    <input type="text" class="form-control" id="registration_place" name="registration_place" value="<?= old('registration_place', $job->registration_place ?? '') ?>">
                </div>
            </div>
            <div class="mt-4">
                <button type="button" class="btn btn-outline-secondary rounded-pill btn-sm px-3" onclick="toggleRemarks()">Show Remarks</button>
                <div id="remarksSection" class="d-none mt-3">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="private_remark" class=""><?= lang('Hr.privateRemark') ?></label>
                            <textarea class="form-control" id="private_remark" name="private_remark" rows="3"><?= old('private_remark', $job->private_remark ?? '') ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="public_remark" class=""><?= lang('Hr.publicRemark') ?></label>
                            <textarea class="form-control" id="public_remark" name="public_remark" rows="3"><?= old('public_remark', $job->public_remark ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <?php
                $jobSettings = $jobSettings ?? null;
                $externalInterviewWeight     = (float) ($jobSettings->external_interview_weight ?? 0);
                $externalWrittenWeight       = (float) ($jobSettings->external_written_exam_weight ?? 0);
                $externalTechnicalWeight     = (float) ($jobSettings->external_technical_exam_weight ?? 0);
                $internalExamWeight          = (float) ($jobSettings->internal_exam_weight ?? 0);
                $internalTechnicalWeight     = (float) ($jobSettings->internal_technical_exam_weight ?? 0);
                $internalInterviewWeight     = (float) ($jobSettings->internal_interview_weight ?? 0);
                $internalPerformanceWeight   = (float) ($jobSettings->internal_performance_weight ?? 0);
                $internalPersonnelFileWeight = (float) ($jobSettings->internal_personnel_file_weight ?? 0);
                $internalTenureWeight        = (float) ($jobSettings->internal_tenure_weight ?? 0);

                // Determine which weights to show in the Exam/Interview/Technical
                // screening block based on job type.
                $currentJobType = $currentJobType ?? 'external';
                if ($currentJobType === 'internal') {
                    $screenInterviewWeight = $internalInterviewWeight;
                    $screenWrittenWeight   = $internalExamWeight;
                    $screenTechnicalWeight = $internalTechnicalWeight;
                } else {
                    $screenInterviewWeight = $externalInterviewWeight;
                    $screenWrittenWeight   = $externalWrittenWeight;
                    $screenTechnicalWeight = $externalTechnicalWeight;
                }
            ?>


           <div id="external_screening" class="row g-3 mt-3">
    <div class="col-12">
        <h5 class="fs-6 fw-semibold mb-2">Screening Components (Exam, Interview, Technical)</h5>
        <p class="text-muted small mb-2">
            Company weights:
            Interview <span id="company_weight_interview"><?= number_format($screenInterviewWeight, 2) ?></span>%,
            Written Exam <span id="company_weight_written"><?= number_format($screenWrittenWeight, 2) ?></span>%,
            Technical Exam <span id="company_weight_technical"><?= number_format($screenTechnicalWeight, 2) ?></span>%
        </p>
                <div class="d-flex flex-wrap gap-4 mt-2">
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" id="use_external_interview" name="use_external_interview" value="1"
                    <?= old('use_external_interview', $job->use_external_interview ?? ($screenInterviewWeight > 0 ? 1 : 0)) ? 'checked' : '' ?>>
                <label class="form-check-label fw-semibold" for="use_external_interview">
                    Interview
                    <span class="text-muted small">(<span id="label_weight_interview"><?= number_format($screenInterviewWeight, 2) ?></span>%)</span>
                </label>
            </div>

            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" id="use_external_written_exam" name="use_external_written_exam" value="1"
                    <?= old('use_external_written_exam', $job->use_external_written_exam ?? ($screenWrittenWeight > 0 ? 1 : 0)) ? 'checked' : '' ?>>
                <label class="form-check-label fw-semibold" for="use_external_written_exam">
                    Written Exam
                    <span class="text-muted small">(<span id="label_weight_written"><?= number_format($screenWrittenWeight, 2) ?></span>%)</span>
                </label>
            </div>

            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" id="use_external_technical_exam" name="use_external_technical_exam" value="1"
                    <?= old('use_external_technical_exam', $job->use_external_technical_exam ?? ($screenTechnicalWeight > 0 ? 1 : 0)) ? 'checked' : '' ?>>
                <label class="form-check-label fw-semibold" for="use_external_technical_exam">
                    Technical Exam
                    <span class="text-muted small">(<span id="label_weight_technical"><?= number_format($screenTechnicalWeight, 2) ?></span>%)</span>
                </label>
            </div>
        </div>
    </div>
</div>


            <div id="internal_screening" class="row g-3 mt-3 d-none">
    <div class="col-12">
        <h5 class="fs-6 fw-semibold mb-2">Internal Screening Components</h5>
        <p class="text-muted small mb-2">
            Company weights:
            Performance <?= number_format($internalPerformanceWeight, 2) ?>%,
            Experience / Tenure <?= number_format($internalTenureWeight, 2) ?>%,
            Personnel File Quality <?= number_format($internalPersonnelFileWeight, 2) ?>%
        </p>
                <div class="d-flex flex-wrap gap-4 mt-2">
            <?php
                // Default internal-only evaluations based on job type:
                // - For internal jobs: use existing value, or enable when company weight > 0.
                // - For external jobs: default to unchecked (0) so hidden flags are not set.
                $defaultInternalPerf = ($currentJobType === 'internal')
                    ? ($job->use_internal_performance ?? ($internalPerformanceWeight > 0 ? 1 : 0))
                    : ($job->use_internal_performance ?? 0);

                $defaultInternalTenure = ($currentJobType === 'internal')
                    ? ($job->use_internal_tenure ?? ($internalTenureWeight > 0 ? 1 : 0))
                    : ($job->use_internal_tenure ?? 0);
            ?>

            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" id="use_internal_performance" name="use_internal_performance" value="1"
                    <?= old('use_internal_performance', $defaultInternalPerf) ? 'checked' : '' ?>>
                <label class="form-check-label fw-semibold" for="use_internal_performance">
                    Performance
                    <span class="text-muted small">(<?= number_format($internalPerformanceWeight, 2) ?>%)</span>
                </label>
            </div>

            <div class="form-check form-check-inline">
                <input class="form-check-input" type="checkbox" id="use_internal_tenure" name="use_internal_tenure" value="1"
                    <?= old('use_internal_tenure', $defaultInternalTenure) ? 'checked' : '' ?>>
                <label class="form-check-label fw-semibold" for="use_internal_tenure">
                    Experience / Tenure
                    <span class="text-muted small">(<?= number_format($internalTenureWeight, 2) ?>%)</span>
                </label>
            </div>
        </div>
    </div>
</div>


            
            <script>
            document.addEventListener('DOMContentLoaded', function () {
                const jobTypeSelect     = document.getElementById('job_type');
                const internalCriteria  = document.getElementById('internal_criteria');
                const externalScreening = document.getElementById('external_screening');
                const internalScreening = document.getElementById('internal_screening');

                // Company job evaluation weights from settings (PHP -> JS)
                const extInterview = <?= json_encode($externalInterviewWeight) ?>;
                const extWritten   = <?= json_encode($externalWrittenWeight) ?>;
                const extTechnical = <?= json_encode($externalTechnicalWeight) ?>;
                const intInterview = <?= json_encode($internalInterviewWeight) ?>;
                const intWritten   = <?= json_encode($internalExamWeight) ?>;
                const intTechnical = <?= json_encode($internalTechnicalWeight) ?>;

                const companyInterviewSpan = document.getElementById('company_weight_interview');
                const companyWrittenSpan   = document.getElementById('company_weight_written');
                const companyTechnicalSpan = document.getElementById('company_weight_technical');
                const labelInterviewSpan   = document.getElementById('label_weight_interview');
                const labelWrittenSpan     = document.getElementById('label_weight_written');
                const labelTechnicalSpan   = document.getElementById('label_weight_technical');

                function formatWeight(value) {
                    return Number(value || 0).toFixed(2);
                }

                function updateJobTypeSections() {
                    if (!jobTypeSelect) {
                        return;
                    }

                    const isInternal = jobTypeSelect.value === 'internal';

                    // Toggle internal-only sections
                    if (isInternal) {
                        if (internalCriteria)  internalCriteria.classList.remove('d-none');
                        if (internalScreening) internalScreening.classList.remove('d-none');
                    } else { // external
                        if (internalCriteria)  internalCriteria.classList.add('d-none');
                        if (internalScreening) internalScreening.classList.add('d-none');
                    }

                    // Exam/Interview/Technical block is visible for both job types.
                    if (externalScreening) externalScreening.classList.remove('d-none');

                    // Update displayed company weights for Screening Components
                    const interviewWeight = isInternal ? intInterview : extInterview;
                    const writtenWeight   = isInternal ? intWritten   : extWritten;
                    const technicalWeight = isInternal ? intTechnical : extTechnical;

                    if (companyInterviewSpan) companyInterviewSpan.textContent = formatWeight(interviewWeight);
                    if (companyWrittenSpan)   companyWrittenSpan.textContent   = formatWeight(writtenWeight);
                    if (companyTechnicalSpan) companyTechnicalSpan.textContent = formatWeight(technicalWeight);

                    if (labelInterviewSpan)   labelInterviewSpan.textContent   = formatWeight(interviewWeight);
                    if (labelWrittenSpan)     labelWrittenSpan.textContent     = formatWeight(writtenWeight);
                    if (labelTechnicalSpan)   labelTechnicalSpan.textContent   = formatWeight(technicalWeight);
                }

                if (jobTypeSelect) {
                    jobTypeSelect.addEventListener('change', updateJobTypeSections);
                }
                updateJobTypeSections();
            });
            </script>
        </div>

        <!-- Navigation Buttons -->
        <div class="d-flex justify-content-between mt-4">
            <button type="button" id="prevBtn" class="btn btn-outline-secondary rounded-pill px-4 d-none">
                <i class="bi bi-arrow-left me-2"></i><?= lang('Hr.previous') ?>
            </button>
            <button type="button" id="nextBtn" class="btn btn-primary rounded-pill px-4">
                <?= lang('Hr.next') ?><i class="bi bi-arrow-right ms-2"></i>
            </button>
            <button type="submit" id="submitBtn" class="btn btn-primary rounded-pill px-4 d-none">
                </i><?= lang('Hr.save') ?>
            </button>
        </div>
    </x-admin-box>
</form>

<script>
$(document).ready(function() {
    $('#job_summary').summernote({
        height: 200,
        tabsize: 2,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'clear']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link']],
            ['view', ['fullscreen', 'codeview']]
        ],
        callbacks: {
            onChange: function(contents) {
                $('#job_summary_hidden').val(contents);
            }
        }
    });

    const jobSummaryContent = '<?= addslashes(old('job_summary', $job->job_summary ?? '')) ?>';
    if (jobSummaryContent) {
        $('#job_summary').summernote('code', jobSummaryContent);
        $('#job_summary_hidden').val(jobSummaryContent);
    }

    // Initialize Flatpickr for date inputs
    $("#posted_date_input").flatpickr({
        dateFormat: "Y-m-d",
        defaultDate: '<?= old('posted_date', $job->posted_date ?? date('Y-m-d')) ?>',
        onChange: function(selectedDates, dateStr) {
            $("#posted_date").val(dateStr);
        }
    });

    $("#closing_date_input").flatpickr({
        dateFormat: "Y-m-d",
        defaultDate: '<?= old('closing_date', $job->closing_date ?? '') ?>',
        onChange: function(selectedDates, dateStr) {
            $("#closing_date").val(dateStr);
        }
    });
});

function validateSection(sectionNumber) {
    const section = document.getElementById(`section${sectionNumber}`);
    const requiredFields = section.querySelectorAll('[required]');
    let isValid = true;
    const errorMessages = [];

    // Validate required fields
    requiredFields.forEach(field => {
        if (field.id === 'job_summary_hidden') {
            const summernoteContent = field.value.trim();
            if (!summernoteContent || $('#job_summary').summernote('isEmpty')) {
                isValid = false;
                $('#job_summary').parent().addClass('is-invalid');
                $('#job_summary_error').removeClass('d-none');
                $('#jobSummaryCollapse').collapse('show');
                setTimeout(() => {
                    $('#job_summary').parent().removeClass('is-invalid');
                    $('#job_summary_error').addClass('d-none');
                }, 3000);
                errorMessages.push('The job summary is required.');
            }
        } else if (!field.value.trim()) {
            isValid = false;
            field.classList.add('is-invalid');
            setTimeout(() => {
                field.classList.remove('is-invalid');
            }, 3000);
            errorMessages.push(`The ${field.closest('.col-md-6, .col-md-4')?.querySelector('label')?.textContent || 'field'} is required.`);
        }
    });

    // Validate posted_date and closing_date
    const postedDateInput = document.getElementById('posted_date');
    const closingDateInput = document.getElementById('closing_date');
    const postedDateValue = postedDateInput.value.trim();
    const closingDateValue = closingDateInput.value.trim();

    // Check if posted_date is a valid date and not before today
    if (postedDateValue) {
        const postedDate = new Date(postedDateValue);
        const today = new Date();
        today.setHours(0, 0, 0, 0); // Normalize to midnight for comparison

        if (isNaN(postedDate.getTime())) {
            isValid = false;
            postedDateInput.classList.add('is-invalid');
            setTimeout(() => {
                postedDateInput.classList.remove('is-invalid');
            }, 3000);
            errorMessages.push('The Posted date must be a valid date in YYYY-MM-DD format.');
        } else if (postedDate < today) {
            isValid = false;
            postedDateInput.classList.add('is-invalid');
            setTimeout(() => {
                postedDateInput.classList.remove('is-invalid');
            }, 3000);
            errorMessages.push('The Posted date cannot be before the current date.');
        }
    } else {
        isValid = false;
        postedDateInput.classList.add('is-invalid');
        setTimeout(() => {
            postedDateInput.classList.remove('is-invalid');
        }, 3000);
        errorMessages.push('The Posted date is required.');
    }

    // Check if closing_date is valid and not before posted_date (if provided)
    if (closingDateValue) {
        const closingDate = new Date(closingDateValue);
        const postedDate = new Date(postedDateValue);

        if (isNaN(closingDate.getTime())) {
            isValid = false;
            closingDateInput.classList.add('is-invalid');
            setTimeout(() => {
                closingDateInput.classList.remove('is-invalid');
            }, 3000);
            errorMessages.push('The Closing date must be a valid date in YYYY-MM-DD format.');
        } else if (postedDateValue && closingDate < postedDate) {
            isValid = false;
            closingDateInput.classList.add('is-invalid');
            setTimeout(() => {
                closingDateInput.classList.remove('is-invalid');
            }, 3000);
            errorMessages.push('The Closing date cannot be before the Posted date.');
        }
    }

    // Display error messages if validation fails
    if (!isValid) {
        const errorAlert = document.getElementById('errorAlert');
        const errorMessage = document.getElementById('errorMessage');
        errorMessage.innerHTML = errorMessages.join('<br>');
        errorAlert.classList.remove('d-none');
        setTimeout(() => {
            errorAlert.classList.add('d-none');
            errorMessage.innerHTML = 'Please fill all required fields before proceeding.';
        }, 3000);
    }

    return isValid;
}

function toggleRemarks() {
    const remarksSection = document.getElementById('remarksSection');
    const button = document.querySelector('button[onclick="toggleRemarks()"]');
    if (remarksSection.classList.contains('d-none')) {
        remarksSection.classList.remove('d-none');
        button.textContent = 'Hide Remarks';
        button.classList.replace('btn-outline-secondary', 'btn-outline-secondary');
    } else {
        remarksSection.classList.add('d-none');
        button.textContent = 'Show Remarks';
        button.classList.replace('btn-outline-secondary', 'btn-outline-secondary');
    }
}

let currentSection = 1;
const totalSections = 3;

function updateProgressBar() {
    const progressBar = document.getElementById('progressBar');
    progressBar.style.width = `${(currentSection / totalSections) * 100}%`;
    progressBar.setAttribute('aria-valuenow', (currentSection / totalSections) * 100);
}

function showSection(sectionNumber) {
    document.querySelectorAll('.section').forEach(section => section.classList.add('d-none'));
    document.getElementById(`section${sectionNumber}`).classList.remove('d-none');

    document.getElementById('prevBtn').classList.toggle('d-none', sectionNumber === 1);
    document.getElementById('nextBtn').classList.toggle('d-none', sectionNumber === totalSections);
    document.getElementById('submitBtn').classList.toggle('d-none', sectionNumber !== totalSections);

    updateProgressBar();
}

document.getElementById('nextBtn').addEventListener('click', () => {
    if (currentSection < totalSections) {
        if (validateSection(currentSection)) {
            currentSection++;
            showSection(currentSection);
        }
    }
});

document.getElementById('prevBtn').addEventListener('click', () => {
    if (currentSection > 1) {
        currentSection--;
        showSection(currentSection);
    }
});

document.getElementById('addSkillBtn').addEventListener('click', () => {
    const container = document.getElementById('skillsContainer');
    const newInputGroup = document.createElement('div');
    newInputGroup.className = 'input-group d-flex align-items-center mb-2';
    newInputGroup.innerHTML = `
        <input type="text" class="form-control" name="required_skills[]">
        <button type="button" class="btn btn-outline-danger rounded-pill ms-2 remove-skill-btn"><?= lang('Hr.remove') ?></button>
    `;
    container.appendChild(newInputGroup);
});

document.getElementById('skillsContainer').addEventListener('click', (e) => {
    if (e.target.classList.contains('remove-skill-btn')) {
        e.target.closest('.input-group').remove();
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const dropdownButton = document.getElementById('request_number_button');
    const selectedText = document.getElementById('selected_request_text');
    const hiddenInput = document.getElementById('request_number');
    const dropdownMenu = dropdownButton.nextElementSibling;

    function selectOption(value, textElement) {
        hiddenInput.value = value;
        selectedText.innerHTML = textElement.innerHTML;
        dropdownButton.classList.add('text-dark');
        dropdownButton.classList.remove('text-muted');
    }

    dropdownMenu.querySelectorAll('.dropdown-item').forEach(item => {
        item.addEventListener('click', function (e) {
            e.preventDefault();
            const value = this.getAttribute('data-value');
            selectOption(value, this);
        });
    });

    const initialValue = hiddenInput.value;
    if (initialValue) {
        const initialItem = dropdownMenu.querySelector(`.dropdown-item[data-value="${initialValue}"]`);
        if (initialItem) {
            selectOption(initialValue, initialItem);
        }
    }
});

showSection(currentSection);
</script>

<?php if (isset($job) && $job->deleted_at !== null) : ?>
<div class="mt-4 p-3 bg-danger-subtle text-danger rounded">
    <?= lang('Pages.pageWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($job->deleted_at)->humanize() ?>.
    <a href="<?= url_to('recycler-restore', 'jobs', $job->id) ?>" class="text-primary text-decoration-underline"><?= lang('Pages.restorePage')?></a>
</div>
<?php endif; ?>
<?php $this->endSection() ?>