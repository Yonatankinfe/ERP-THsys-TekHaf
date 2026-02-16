<?php 
use Bonfire\Users\Models\UserModel;
$userModel = new UserModel();

use App\Modules\Company\Models\CompanyModel;
$companyModel = new CompanyModel();

$currentUser   = auth()->user();
$isHrUser      = $currentUser && $currentUser->inGroup('superadmin', 'admin', 'ceo', 'hr_manager');
$isEmployeeUser = $currentUser && $currentUser->inGroup('employee_user') && ! $isHrUser;
?>

<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<x-page-head>
<div id="modals-container"></div>
<div class="row">
    <div class="col">
        <div class="row align-items-start">
            <div class="col-md-7">
                <a href="<?= site_url(ADMIN_AREA . '/jobs') ?>" class="back">← <?= lang('Hr.jobTitle') ?></a>
                <h2 class="mb-0"><?= $job->title ?></h2>
            </div>
            <div class="col ms-auto text-end">
                <?php if (auth()->user()->can('Jobs.create')): ?>
                    <div class="actions d-flex flex-wrap gap-2 justify-content-end">
                        <?php if ($job->status === 'hr_pending' && (auth()->user()->inGroup('hr_manager') || auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') || auth()->user()->inGroup('ceo'))): ?>
                            <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 py-2 rounded-pill publish-btn"
                                hx-get="<?= url_to('jobs-approvalformceo', esc($job->hash_id)) ?>"
                                hx-target="#modals-container"
                                hx-trigger="click"
                                hx-swap="innerHTML"
                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                <?= lang('Hr.publish') ?>
                            </button>
                            <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 py-2 rounded-pill backtodraft-btn"
                                hx-get="<?= url_to('jobs-backtodraftform',esc($job->hash_id)) ?>"
                                hx-target="#modals-container"
                                hx-trigger="click"
                                hx-swap="innerHTML"
                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                <?= lang('Hr.backToDraft') ?>
                            </button>
                            <button class="d-inline-flex align-items-center btn btn-outline-danger px-4 py-2 rounded-pill rejected-btn"
                                hx-get="<?= url_to('jobs-rejectedceoForm',esc($job->hash_id)) ?>"
                                hx-target="#modals-container"
                                hx-trigger="click"
                                hx-swap="innerHTML"
                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                <?= lang('Hr.rejected') ?>
                            </button>
                        <?php elseif ($job->status === 'draft'): ?>
                            <a href="<?= $adminLink . 'edit/' . esc($job->hash_id) ?>"
                                class="d-inline-flex align-items-center btn btn-outline-primary px-4 py-2 rounded-pill edit-btn">
                                <?= lang('Hr.edit') ?>
                            </a>
                            <?php if (auth()->user()->inGroup('hr_manager') || auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') || auth()->user()->inGroup('ceo')): ?>
                                <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 py-2 rounded-pill publish-btn"
                                    hx-get="<?= url_to('jobs-approvalformceo', esc($job->hash_id)) ?>"
                                    hx-target="#modals-container"
                                    hx-trigger="click"
                                    hx-swap="innerHTML"
                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                    <?= lang('Hr.publish') ?>
                                </button>
                                <button class="d-inline-flex align-items-center btn btn-outline-danger px-4 py-2 rounded-pill rejected-btn"
                                    hx-get="<?= url_to('jobs-rejectedceoForm',esc($job->hash_id)) ?>"
                                    hx-target="#modals-container"
                                    hx-trigger="click"
                                    hx-swap="innerHTML"
                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                    <?= lang('Hr.rejected') ?>
                                </button>
                            <?php else: ?>
                                <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 py-2 rounded-pill request-approval-btn"
                                    hx-get="<?= url_to('jobs-requestform',esc($job->hash_id)) ?>"
                                    hx-target="#modals-container"
                                    hx-trigger="click"
                                    hx-swap="innerHTML"
                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                    <?= lang('Hr.requestApproval') ?>
                                </button>
                            <?php endif; ?>
                        <?php elseif ($job->status === 'hr_pending' && auth()->user()->inGroup('hr_manager')): ?>
                            <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 py-2 rounded-pill request-ceo-btn"
                                hx-get="<?= url_to('jobs-requestceoform',esc($job->hash_id)) ?>"
                                hx-target="#modals-container"
                                hx-trigger="click"
                                hx-swap="innerHTML"
                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                <?= lang('Hr.requestCEO') ?>
                            </button>
                            <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 py-2 rounded-pill backtodraft-btn"
                                hx-get="<?= url_to('jobs-backtodraftform',esc($job->hash_id)) ?>"
                                hx-target="#modals-container"
                                hx-trigger="click"
                                hx-swap="innerHTML"
                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                <?= lang('Hr.backToDraft') ?>
                            </button>
                            <button class="d-inline-flex align-items-center btn btn-outline-danger px-4 py-2 rounded-pill rejected-btn"
                                hx-get="<?= url_to('jobs-rejectedhrform/',esc($job->hash_id)) ?>"
                                hx-target="#modals-container"
                                hx-trigger="click"
                                hx-swap="innerHTML"
                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                <?= lang('Hr.rejected') ?>
                            </button>
                        <?php elseif (in_array($job->status, ['publish', 'rejected']) && (auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('hr_manager'))): ?>
                            <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 py-2 rounded-pill backtodraft-btn"
                                hx-get="<?= url_to('jobs-backtodraftform',esc($job->hash_id)) ?>"
                                hx-target="#modals-container"
                                hx-trigger="click"
                                hx-swap="innerHTML"
                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                <?= lang('Hr.backToDraft') ?>
                            </button>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        <!-- Large Div with Job Details (Left) and Personnel Request Card (Right) in Left Corner -->
        <div class="d-flex flex-row justify-content-between p-2  rounded  w-100">
            <!-- Job Details (Left) -->
            <div class="col-md-6 p-3">
                <div class="row">
                    <div class="row-auto d-flex align-items-center gap-2 p-2">
                        <i class="fa-solid fa-building"></i>
                        <span><?= esc($companyModel->first()->company_name) ?: 'N/A' ?></span>
                    </div>
                    <div class="row-auto d-flex align-items-center gap-2 p-2">
                        <i class="fa-solid fa-location-dot"></i>
                        <span><?= esc($job->registration_place) ?: 'N/A' ?></span>
                    </div>
                    <div class="row-auto d-flex align-items-center gap-2 p-2">
                        <i class="fa-solid fa-chart-simple"></i>
                        <span><?= esc($job->experience_level) ?: 'N/A' ?></span>
                    </div>
                    <?php if (!empty($job->closing_date) && $job->closing_date !== null): ?>
                        <div class="row-auto d-flex align-items-center gap-2 p-2">
                            <i class="fa-solid fa-calendar"></i>
                            <span><?= esc(date('d/m/Y', strtotime($job->closing_date))) ?></span>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="row px-1">
                    <div class="col">
                        <?php if ($job->status === 'draft'): ?>
                            <span class="badge bg-secondary bg-opacity-80 text-white rounded-pill mb-2"><?= lang('Hr.draft') ?></span>
                        <?php elseif ($job->status === 'hr_pending'): ?>
                            <span class="badge bg-warning bg-opacity-80 text-dark rounded-pill mb-2"><?= lang('Hr.hrPending') ?></span>
                        <?php elseif ($job->status === 'open'): ?>
                            <span class="badge bg-success bg-opacity-80 text-white rounded-pill mb-2"><?= lang('Hr.open') ?></span>
                        <?php elseif ($job->status === 'closed'): ?>
                            <span class="badge bg-danger bg-opacity-80 text-white rounded-pill mb-2"><?= lang('Hr.closed') ?></span>
                        <?php elseif ($job->status === 'rejected'): ?>
                            <span class="badge bg-danger bg-opacity-80 text-white rounded-pill"><?= lang('Hr.rejected') ?></span>
                        <?php elseif ($job->status === 'archived'): ?>
                            <span class="badge bg-dark bg-opacity-80 text-white rounded-pill mb-2"><?= lang('Hr.archived') ?></span>
                        <?php else: ?>
                            <span class="badge bg-secondary bg-opacity-80 text-muted rounded-pill mb-2"><?= lang('Hr.unknown') ?></span>
                        <?php endif; ?>
                    </div>
                </div>

                <?php if ($isEmployeeUser && $job->status === 'open'): ?>
                <div class="row px-1 mt-2">
                    <div class="col">
                        <button class="d-inline-flex align-items-center btn btn-primary px-4 py-2 rounded-pill"
                            hx-get="<?= site_url(ADMIN_AREA . '/promotions/apply-modal/' . esc($job->hash_id)) ?>"
                            hx-target="#modals-container"
                            hx-trigger="click"
                            hx-swap="innerHTML"
                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                            <?= lang('Hr.apply') ?>
                        </button>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <!-- Personnel Request Details Card (Right) -->
            <?php if ($isHrUser): ?>
            <div class="card card-sm col-md-5">
                <div class="card-body">
                    <h6 class="card-title fw-semibold mb-1 fs-6"><?= lang('Hr.personnelRequests') ?></h6>
                    <?php if (!empty($personnelRequest) && is_object($personnelRequest) && $personnelRequest->request_number === $job->request_number): ?>
                        <div class="col g-1">
                            <div class="row-auto d-flex align-items-center gap-1 p-1">
                                <span class="fw-medium col-4 fs-7"><?= lang('Hr.requestNo') ?>:</span>
                                <span class="fs-7"><?= esc($personnelRequest->request_number) ?: 'N/A' ?></span>
                            </div>
                            <div class="row-auto d-flex align-items-center gap-1 p-1">
                                <span class="fw-medium col-4 fs-7"><?= lang('Hr.title') ?>:</span>
                                <span class="fs-7 text-truncate"><?= esc($personnelRequest->position_title) ?: 'N/A' ?></span>
                            </div>
                            <div class="row-auto d-flex align-items-center gap-1 p-1">
                                <span class="fw-medium col-4 fs-7"><?= lang('Hr.type') ?>:</span>
                                <span class="fs-7"><?= esc(ucfirst(str_replace('_', ' ', $personnelRequest->position_type))) ?: 'N/A' ?></span>
                            </div>
                            <div class="row-auto d-flex align-items-center gap-1 p-1">
                                <span class="fw-medium col-4 fs-7"><?= lang('Hr.positions') ?>:</span>
                                <span class="fs-7"><?= esc($personnelRequest->number_of_positions) ?: 'N/A' ?></span>
                            </div>
                            <div class="row-auto d-flex align-items-center gap-1 p-1">
                                <span class="fw-medium col-4 fs-7"><?= lang('Hr.budget') ?>:</span>
                                <span class="fs-7"><?= esc($personnelRequest->budget_amount) ? number_format($personnelRequest->budget_amount, 2) : 'N/A' ?></span>
                            </div>
                            <div class="row-auto d-flex align-items-center gap-1 p-1">
                                <a href="<?= $adminLinktoPR . 'show/' . esc($personnelRequest->hash_id) ?>"
                                    class="d-inline-flex align-items-center btn btn-outline-primary px-3 btn-sm rounded-pill edit-btn">
                                    <?= lang('Hr.show') ?>
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <p class="text-muted fs-7 m-0">No request: <?= esc($job->request_number) ?: 'N/A' ?>.</p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</x-page-head>

<?php 
// Fetch requested_by user details
$createdBy = $job->requested_by;
$user = $userModel->find($createdBy);
$fullNameCreatedBy = $user ? ($user->first_name . ' ' . $user->last_name) : 'N/A';
?>

<?php
$actionBy = $job->action_by;
$fullNameActionBy = 'N/A'; // Default value

if (!empty($actionBy)) {
    $actionByUser = $userModel->find($actionBy);
    if (!empty($actionByUser) && isset($actionByUser->first_name) && isset($actionByUser->last_name)) {
        $fullNameActionBy = $actionByUser->first_name . ' ' . $actionByUser->last_name;
    }
}
?>
<?php if (!empty($job->minimum_qualifications) && $job->minimum_qualifications !== null): ?>
    <x-admin-box>
        <!-- Minimum qualification -->
            <div class="">
                <h5 class="fw-semibold"><?= lang('Hr.minimumQualifications') ?></h5>
            <ul class="list-disc pl-5">
                    <?php
                    // Split the qualifications by periods and semicolons, then filter out empty entries
                    $qualifications = array_filter(array_map('trim', preg_split('/[.;]/', $job->minimum_qualifications)));
                    foreach ($qualifications as $qualification): ?>
                        <?php if (!empty($qualification)): ?>
                            <li><?= esc($qualification) ?></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </div>
    </x-admin-box>
<?php endif; ?>

<?php if (!empty($job->preferred_qualifications) && $job->preferred_qualifications !== null): ?>
    <x-admin-box>
        <!-- preferred qualifications -->
            <div class="">
                <h5 class="fw-semibold"><?= lang('Hr.preferredQualifications') ?></h5>
            <ul class="list-disc pl-5">
                    <?php
                    // Split the qualifications by periods and semicolons, then filter out empty entries
                    $qualifications = array_filter(array_map('trim', preg_split('/[.;]/', $job->preferred_qualifications)));
                    foreach ($qualifications as $qualification): ?>
                        <?php if (!empty($qualification)): ?>
                            <li><?= esc($qualification) ?></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </div>
    </x-admin-box>
<?php endif; ?>

<x-admin-box>
    <!-- job summery -->
    <div class="">
        <h5 class="fw-semibold"><?= lang('Hr.about') ?></h5>
   <div class="col g-3 py-2">
    <div class="row-auto d-flex align-items-center gap-2 p-2">
        <h6 class="mb-0" style="width: 150px;"><?= lang('Hr.jobType') ?>:</h6>
        <span><?= esc(ucfirst(ucwords(str_replace('_', ' ',$job->position_type)))) ?></span>
    </div>
    <?php if ($job->salary_benefits_visible == 1 && (!empty($job->salary_min) || !empty($job->salary_max))): ?>
        <div class="row-auto d-flex align-items-center gap-2 p-2">
            <h6 class="mb-0" style="width: 150px;"><?= lang('Hr.salary') ?>:</h6>
            <span>
                <?php
                if (!empty($job->salary_min) && !empty($job->salary_max)) {
                    echo esc($job->salary_min) . ' - ' . esc($job->salary_max);
                } elseif (!empty($job->salary_min)) {
                    echo esc($job->salary_min);
                } elseif (!empty($job->salary_max)) {
                    echo esc($job->salary_max);
                }
                ?>
            </span>
        </div>
    <?php endif; ?>
    <div class="row-auto d-flex align-items-center gap-2 p-2">
        <h6 class="mb-0" style="width: 150px;"><?= lang('Hr.education') ?>:</h6>
        <span><?= esc($job->education_level) ?></span>
    </div>
    <?php if (!empty($job->field_of_study) && $job->field_of_study !== null): ?>
        <div class="row-auto d-flex align-items-center gap-2 p-2">
            <h6 class="mb-0" style="width: 150px;"><?= lang('Hr.fieldOfStudy') ?>:</h6>
            <span><?= esc($job->field_of_study) ?></span>
        </div>
    <?php endif; ?>
    <?php if (!empty($job->cgpa) && $job->cgpa !== null): ?>
        <div class="row-auto d-flex align-items-center gap-2 p-2">
            <h6 class="mb-0" style="width: 150px;"><?= lang('Hr.cgpa') ?>:</h6>
            <span><?= esc($job->cgpa) ?></span>
        </div>
    <?php endif; ?>
    <div class="row-auto d-flex align-items-center gap-2 p-2">
        <h6 class="mb-0" style="width: 150px;"><?= lang('Hr.yearsOfExperience') ?>:</h6>
        <span><?= esc($job->required_work_experience) ?></span>
    </div>
    <div class="row-auto d-flex align-items-center gap-2 p-2">
        <h6 class="mb-0" style="width: 150px;"><?= lang('Hr.vacancies') ?>:</h6>
        <span><?= esc($job->number_of_positions) ?></span>
    </div>
<div class="job-summary">
    <?php if (!empty($job->job_summary)): ?>
        <?= html_entity_decode(strip_tags($job->job_summary)) ?>
    <?php else: ?>
        <p class="text-muted fst-italic"><?= lang('Hr.summaryNotProvided') ?></p>
    <?php endif; ?>
</div>
    <?php
        $useExtInterview  = ! empty($job->use_external_interview);
        $useExtExam       = ! empty($job->use_external_written_exam);
        $useExtTechnical  = ! empty($job->use_external_technical_exam);
        $useIntExam       = ! empty($job->use_internal_written_exam);
        $useIntInterview  = ! empty($job->use_internal_interview);
        $useIntTechnical  = ! empty($job->use_internal_technical_exam);
        $useIntPerf       = ! empty($job->use_internal_performance);
        $useIntTenure     = ! empty($job->use_internal_tenure);

        $isInternalJob = ($job->job_type === 'internal');

        $showExtInterview  = ! $isInternalJob && $useExtInterview;
        $showExtExam       = ! $isInternalJob && $useExtExam;
        $showExtTechnical  = ! $isInternalJob && $useExtTechnical;

        $showIntExam       = $isInternalJob && $useIntExam;
        $showIntInterview  = $isInternalJob && $useIntInterview;
        $showIntTechnical  = $isInternalJob && $useIntTechnical;
        $showIntPerf       = $isInternalJob && $useIntPerf;
        $showIntTenure     = $isInternalJob && $useIntTenure;

        $hasAnyEvaluation  = $showExtInterview || $showExtExam || $showExtTechnical
            || $showIntExam || $showIntInterview || $showIntTechnical || $showIntPerf || $showIntTenure;
    ?>

    <?php if ($hasAnyEvaluation): ?>
        <div class="row-auto d-flex align-items-start gap-2 p-2 mt-1">
            <h6 class="mb-0" style="width: 150px;">Evaluations Required:</h6>
            <div>
                <ul class="mb-0 ps-3">
                    <?php if ($showExtInterview): ?>
                        <li>External Interview</li>
                    <?php endif; ?>
                    <?php if ($showExtExam): ?>
                        <li>External Written Exam</li>
                    <?php endif; ?>
                    <?php if ($showExtTechnical): ?>
                        <li>External Technical Exam</li>
                    <?php endif; ?>

                    <?php if ($showIntExam): ?>
                        <li>Internal Written Exam</li>
                    <?php endif; ?>
                    <?php if ($showIntTechnical): ?>
                        <li>Internal Technical Exam</li>
                    <?php endif; ?>
                    <?php if ($showIntInterview): ?>
                        <li>Internal Interview</li>
                    <?php endif; ?>
                    <?php if ($showIntPerf): ?>
                        <li>Performance (min <?= esc($job->internal_performance_requirement) ?>%)</li>
                    <?php endif; ?>
                    <?php if ($showIntTenure): ?>
                        <li>Tenure (min <?= esc($job->internal_years_at_position) ?> years in position)</li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    <?php endif; ?>
    </div>
        <?php if (!empty($job->responsibilities) && $job->responsibilities !== null): ?>
            <!-- responsibilities qualifications -->
                <div class="">
                    <h5 class="fw-semibold"><?= lang('Hr.responsibilities') ?></h5>
                <ul class="list-disc pl-5">
                        <?php
                        // Split the qualifications by periods and semicolons, then filter out empty entries
                        $qualifications = array_filter(array_map('trim', preg_split('/[.;]/', $job->responsibilities)));
                        foreach ($qualifications as $qualification): ?>
                            <?php if (!empty($qualification)): ?>
                                <li><?= esc($qualification) ?></li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <hr class="my-5">
        <?php endif; ?>


        <?php if (!empty($job->benefits) && $job->benefits !== null): ?>
            <!-- benefits qualifications -->
                <div class="">
                    <h5 class="fw-semibold"><?= lang('Hr.benefits') ?></h5>
                <ul class="list-disc pl-5">
                        <?php
                        // Split the qualifications by periods and semicolons, then filter out empty entries
                        $qualifications = array_filter(array_map('trim', preg_split('/[.;]/', $job->benefits)));
                        foreach ($qualifications as $qualification): ?>
                            <?php if (!empty($qualification)): ?>
                                <li><?= esc($qualification) ?></li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                </div>
             <hr class="my-5">
        <?php endif; ?>

        <?php if (!empty($job->public_remark) && $job->public_remark !== null): ?>
            <div class="bg-light border-start border-5 border-secondary rounded-3 p-4">
                <h5 class="fw-semibold mb-2">
                    <i class="bi bi-lock-fill"></i> <?= lang('Hr.publicRemark') ?>
                </h5>

                <div class="bg-white p-3 mt-3 rounded">
                        <p class="mb-0"><?= esc($job->public_remark) ?></p>
                </div>
            </div>
        <?php endif; ?>
        <br/>

        <?php if (!empty($job->private_remark) && $job->private_remark !== null): ?>
            <div class="bg-light border-start border-5 border-secondary rounded-3 p-4 py-2">
                <h5 class="fw-semibold mb-2">
                    <i class="bi bi-lock-fill"></i> <?= lang('Hr.privateRemark') ?>
                </h5>
                <p class="text-muted small">
                    <i class="bi bi-info-circle-fill"></i> These remarks are for internal use only and are <strong class="text-danger">not</strong> visible to applicants.
                </p>
                <div class="bg-white p-3 mt-3 rounded">
                        <p class="mb-0"><?= esc($job->private_remark) ?></p>
                </div>
            </div>
        </div>
      <?php endif; ?>
    </div>
</x-admin-box>

<?php if ($isHrUser && !empty($job->required_skills) && $job->required_skills !== null): ?>
    <x-admin-box>
        <!-- Required Skills -->
        <div class="mb-4">
            <h5 class="fw-semibold mb-2"><?= lang('Hr.requiredSkills') ?></h5>
            <div class="d-flex flex-wrap gap-2">
                <?php
                // Split the skills by commas, then filter out empty entries
                $skills = array_filter(array_map('trim', explode(',', $job->required_skills)));
                foreach ($skills as $skill): ?>
                    <?php if (!empty($skill)): ?>
                        <span class="badge fs-base fw-medium rounded-pill bg-primary-subtle text-primary-emphasis"><?= esc($skill) ?></span>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (!empty($job->category) && $job->category !== null): ?>
            <!-- catagory -->
            <div class="mb-4">
                <h5 class="fw-semibold mb-2"><?= lang('Hr.catagory') ?></h5>
                <div class="d-flex flex-wrap gap-2">
                    <?php
                    // Split the categories by commas, then filter out empty entries
                    $skills = array_filter(array_map('trim', explode(',', $job->category)));
                    foreach ($skills as $skill): ?>
                        <?php if (!empty($skill)): ?>
                            <span class="badge fs-base fw-medium rounded-pill bg-info-subtle text-primary-emphasis"><?= esc($skill) ?></span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </x-admin-box>
<?php endif; ?>


<?php if ($isHrUser): ?>
<x-admin-box>
  <table id="jobs" class="table table-hover" style="width:100%">
    <thead>
      <tr>
        <th><?= lang('Hr.comment') ?></th>
        <th><?= lang('Hr.actionBy') ?></th>
        <th><?= lang('Hr.actionAt') ?></th>
        <th><?= lang('Hr.status') ?></th>
      </tr>
    </thead>
    <tbody>
        <td>
          <p>
            <?php
            if (!empty($job->ceo_comments)) {
                echo htmlspecialchars($job->ceo_comments);
            } elseif (!empty($job->hr_comment)) {
                echo htmlspecialchars($job->hr_comment);
            } else {
                echo 'No comments';
            }
            ?>
          </p>
        </td>
      <td>
        <?php
          echo esc($fullNameActionBy);
        ?>
      </td>
      <td>
        <?php
          // Use the most recent date
          $dates = array_filter([
            !empty($job->hr_reviewed_at) ? strtotime($job->hr_reviewed_at) : null,
            !empty($job->ceo_reviewed_at) ? strtotime($job->ceo_reviewed_at) : null,
          ]);
          echo !empty($dates) ? esc(date('d/m/Y', max($dates))) : 'N/A';
        ?>
      </td>
      <td>
        <?php if ($job->status === 'draft'): ?>
            <span class="badge bg-secondary bg-opacity-80 text-white rounded-pill"><?= lang('Hr.draft') ?></span>
        <?php elseif ($job->status === 'pending'): ?>
            <span class="badge bg-warning bg-opacity-80 text-dark rounded-pill"><?= lang('Hr.pending') ?></span>
        <?php elseif ($job->status === 'hr_pending'): ?>
            <span class="badge bg-warning bg-opacity-80 text-dark rounded-pill"><?= lang('Hr.hr_pending') ?></span>
        <?php elseif ($job->status === 'ceo_pending'): ?>
            <span class="badge bg-warning bg-opacity text-dark rounded-pill"><?= lang('Hr.ceoPending') ?></span>
        <?php elseif ($job->status === 'open'): ?>
            <span class="badge bg-success bg-opacity-80 text-white rounded-pill"><?= lang('Hr.publish') ?></span>
        <?php elseif ($job->status === 'publish'): ?>
            <span class="badge bg-success bg-opacity-80 text-white rounded-pill"><?= lang('Hr.publish') ?></span>
        <?php elseif ($job->status === 'rejected'): ?>
            <span class="badge bg-danger bg-opacity-80 text-white rounded-pill"><?= lang('Hr.rejected') ?></span>
        <?php elseif ($job->status === 'closed'): ?>
            <span class="badge bg-danger bg-opacity-80 text-white rounded-pill"><?= lang('Hr.closed') ?></span>
        <?php else: ?>
            <span class="badge bg-secondary bg-opacity-80 text-muted rounded-pill">Unknown</span>
        <?php endif; ?>
      </td>
    </tbody>

  </table>
      <script>
    $(document).ready(function() {
        const table = $('#jobs').DataTable({
        });
        table.draw();
    });
    </script>
</x-admin-box>
<x-admin-box>

<?php if ($job->job_type === 'internal' && ! empty($internalApplicants)): ?>
    <?php
        // Define which components are enabled for this job
        $useExam       = ! empty($job->use_internal_written_exam);
        $useInterview  = ! empty($job->use_internal_interview);
        $useTechnical  = ! empty($job->use_internal_technical_exam);
        $usePerf       = ! empty($job->use_internal_performance);
        $useTenure     = ! empty($job->use_internal_tenure);
    ?>

    <!-- Internal Applicants Section with Tabs -->
    <ul class="nav nav-tabs nav-fill" id="internalApplicantsTabs" role="tablist" style="margin-bottom: -2px;">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="internal-applicants-tab" data-bs-toggle="tab" data-bs-target="#internal-applicants" type="button" role="tab" aria-controls="internal-applicants" aria-selected="true">
                Internal Applicants
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="internal-shortlisted-tab" data-bs-toggle="tab" data-bs-target="#internal-shortlisted" type="button" role="tab" aria-controls="internal-shortlisted" aria-selected="false">
                Internal Shortlisted
            </button>
        </li>
    </ul>

    <div class="tab-content mt-2" id="internalApplicantsTabsContent">
        <!-- Internal Applicants Tab -->
        <div class="tab-pane fade show active" id="internal-applicants" role="tabpanel" aria-labelledby="internal-applicants-tab">
            <div class="card border-0 mb-4">
                <div class="col-md-16 py-4">
                    <div class="position-relative">
                        <!-- Main filter bar -->
                        <div class="d-flex justify-content-end">
                            <!-- Combined Search Input with Integrated Filter Button -->
                            <div class="position-relative w-100 w-sm-50 w-lg-40">
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                    <input type="search" id="internal-search-filter" class="form-control border-start-0" placeholder="Search by name, department, etc...">
                                    <button id="internal-filter-toggle-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                                        <i class="fas fa-sliders-h"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Hidden Filter Panel -->
                        <div id="internal-filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                            <div class="card shadow-lg">
                                <div class="card-body p-4">
                                    <div class="row g-3">
                                        <!-- Experience Filter -->
                                        <div class="col-md-4">
                                            <label for="internal-experience-filter" class="">Years in Position</label>
                                            <select id="internal-experience-filter" class="form-select">
                                                <option value="">Any</option>
                                                <option value="0-2">0-2 years</option>
                                                <option value="3-5">3-5 years</option>
                                                <option value="6-10">6-10 years</option>
                                                <option value="10+">10+ years</option>
                                            </select>
                                        </div>
                                        <!-- Department Filter -->
                                        <div class="col-md-4">
                                            <label for="internal-department-filter" class="">Department</label>
                                            <select id="internal-department-filter" class="form-select">
                                                <option value="">Any</option>
                                                <?php if (!empty($internalApplicants)): ?>
                                                    <?php 
                                                    $departments = array_unique(array_filter(array_column($internalApplicants, 'department_name')));
                                                    foreach ($departments as $dept): ?>
                                                        <?php if (!empty($dept)): ?>
                                                            <option value="<?= esc($dept) ?>"><?= esc($dept) ?></option>
                                                        <?php endif; ?>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </select>
                                        </div>
                                        
                                        <div class="col-md-4">
                                            <label for="internal-score-filter" class="">Performance</label>
                                            <select id="internal-score-filter" class="form-select">
                                                <option value="">All</option>
                                                <option value="91-100">91-100% (Excellent)</option>
                                                <option value="81-90">81-90% (Great)</option>
                                                <option value="71-80">71-80% (Very Good)</option>
                                                <option value="61-70">61-70% (Good)</option>
                                                <option value="50-60">50-60% (Average)</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end gap-2 p-2">
                                        <button id="internal-clear-filters-button" class="btn btn-light rounded-pill">Clear</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle" id="internal-applicants-table">
                    <thead>
                        <tr>
                            <th class="px-3 py-2">Employee</th>
                            <th class="px-3 py-2">Position / Department</th>
                            <th class="px-3 py-2">Performance</th>
                            <th class="px-3 py-2 text-center">Score</th>
                            <th class="px-3 py-2 text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="p-2">   
                        <?php if (!empty($internalApplicants)): ?>
                            <?php foreach ($internalApplicants as $internalApplicants_index => $internalApplicant): ?>
                                      <?php
                                    $status = $internalApplicant['status'] ?? '';
                                    if (in_array($status, ['approved','pending', 'shortlisted', 'promoted'], true)):
                                ?>
                                    <?php
                                        $employeeHashID = esc($internalApplicant['employee_hash_id']);
                                        $fullName       = esc($internalApplicant['full_name'] ?? 'N/A');

                                        $nameParts = explode(' ', trim($internalApplicant['full_name'] ?? ''));
                                        $initials  = '';
                                        if (!empty($nameParts[0])) {
                                            $initials .= mb_substr($nameParts[0], 0, 1);
                                        }
                                        if (!empty($nameParts[1])) {
                                            $initials .= mb_substr($nameParts[1], 0, 1);
                                        }
                                        if ($initials === '') {
                                            $initials = 'NA';
                                        }

                                        // Experience & score
                                        $yearsInPosition = $internalApplicant['years_in_position'] ?? null;
                                        $performance     = $internalApplicant['performance'] ?? 0;
                                        $weightedTotal   = $internalApplicant['total_score'] ?? null;

                                        $scoreValue      = $weightedTotal !== null ? (int) $weightedTotal : (int) $performance;
                                        $score           = max(0, min(100, $scoreValue));
                                        $angle           = $score * 3.6;
                                        $scoreColor      = '#35dc5fff';
                                    ?>
                                    <tr data-id="<?= $employeeHashID ?>">
                                        <td class="px-3 py-2">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle fw-medium bg-secondary-subtle text-secondary" style="width: 48px; height:48px; font-size:1.1rem;"><?= $initials ?></div>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <div class="fw-bold">
                                                        <a class="text-dark" href="<?= url_to('employee-show', $employeeHashID) ?>">
                                                            <?= $fullName ?>
                                                        </a>
                                                    </div>
                                                    <div class="small text-muted">
                                                        <?php if (!empty($internalApplicant['employee_number'])): ?>
                                                            Employee #<?= esc($internalApplicant['employee_number']) ?>
                                                        <?php else: ?>
                                                            Internal Applicant
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-3 py-2" data-experience="<?= esc($yearsInPosition ?? 0) ?>">
                                            <div class="fw-medium">
                                                <?= $yearsInPosition !== null ? $yearsInPosition . ' yrs in position' : 'N/A' ?>
                                            </div>
                                            <div class="small text-muted">
                                                <?= esc($internalApplicant['department_name'] ?? 'N/A') ?>
                                            </div>
                                        </td>
                                        <td class="px-3 py-2">
                                            <div class="fw-medium"><?= esc($internalApplicant['performance'] ?? 0) ?>%</div>
                                            <div class="small text-muted">Applied: <?= isset($internalApplicant['applied_at']) ? date('M d, Y', strtotime($internalApplicant['applied_at'])) : 'N/A' ?></div>
                                        </td>
                                        <td class="px-3 py-2 text-center">
                                            <div class="d-inline-flex justify-content-center align-items-center rounded-circle" style="width: 50px; height: 50px; background: conic-gradient(<?= $scoreColor ?> <?= $angle ?>deg, #e9ecef 0deg);">
                                                <div class="d-flex justify-content-center align-items-center rounded-circle bg-white" style="width: 40px; height: 40px;">
                                                    <span class="fw-bold" style="color: <?= $scoreColor ?>; font-size: 0.8rem;"><?= $score ?>%</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end px-3 py-2">
                                            <div class="btn-group">
                                                <a href="<?= url_to('employee-show', $employeeHashID) ?>" class="btn btn-sm btn-light" title="View Details"><i class="fas fa-eye"></i></a>
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" title="More Actions">
                                                        <i class="fas fa-ellipsis-h"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <li>
                                                            <form method="post" action="<?= site_url(ADMIN_AREA . '/hr/recruitments/internal_shortlist/' . esc($internalApplicant['employee_hash_id']) . '/' . esc($job->hash_id)) ?>" class="d-inline">
                                                                <?= csrf_field() ?>
                                                                <button type="submit" class="dropdown-item cursor-pointer">
                                                                    <i class="fas fa-star fa-fw me-2"></i>Shortlist
                                                                </button>
                                                            </form>
                                                        </li>
                                                        <li>
                                                            <button class="dropdown-item cursor-pointer"
                                                                hx-get="<?= site_url(ADMIN_AREA . '/hr/recruitments/internal_promotion_application/' . esc($job->hash_id) . '/' . esc($employeeHashID)) ?>"
                                                                hx-target="#modals-container"
                                                                hx-trigger="click"
                                                                hx-swap="innerHTML"
                                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                                <i class="fas fa-file-alt fa-fw me-2"></i>View Application Letter
                                                            </button>
                                                        </li>
                                                        <li><a class="dropdown-item" href="<?= url_to('employee-show', $employeeHashID) ?>"><i class="fas fa-file-alt fa-fw me-2"></i>View Profile</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Internal Shortlisted Tab -->
        <div class="tab-pane fade" id="internal-shortlisted" role="tabpanel" aria-labelledby="internal-shortlisted-tab">
            <div class="card border-0 mb-4">
                <div class="col-md-16 py-4">
                    <div class="position-relative">
                        <!-- Main filter bar -->
                        <div class="d-flex justify-content-end">
                            <!-- Combined Search Input with Integrated Filter Button -->
                            <div class="position-relative w-100 w-sm-50 w-lg-40">
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                    <input type="search" id="internal-search-filter-shortlist" class="form-control border-start-0" placeholder="Search by name, department, etc...">
                                    <button id="internal-filter-toggle-shortlist-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                                        <i class="fas fa-sliders-h"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Hidden Filter Panel -->
                        <div id="internal-filter-panel-shortlist" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                            <div class="card shadow-lg">
                                <div class="card-body p-4">
                                    <div class="row g-3">
                                        <!-- Exam Score Filter -->
                                        <?php if ($useExam): ?>
                                        <div class="col-md-4">
                                            <label for="internal-scoreFilter-exam-shortlist" class="">Exam Score</label>
                                            <select id="internal-scoreFilter-exam-shortlist" class="form-select">
                                                <option value="">All</option>
                                                <option value="91-100">91-100%</option>
                                                <option value="81-90">81-90%</option>
                                                <option value="71-80">71-80% </option>
                                                <option value="61-70">61-70% </option>
                                                <option value="51-60">50-60% </option>
                                                <option value="41-50">41-50% </option>
                                                <option value="31-40">31-40% </option>
                                                <option value="21-30">21-30% </option>
                                                <option value="11-20">11-20% </option>
                                                <option value="1-10">1-10% </option>
                                            </select>
                                        </div>
                                        <?php endif; ?>

                                        <!-- Interview Score Filter -->
                                        <?php if ($useInterview): ?>
                                        <div class="col-md-4">
                                            <label for="internal-scoreFilter-interview-shortlist" class="">Interview Score</label>
                                            <select id="internal-scoreFilter-interview-shortlist" class="form-select">
                                                <option value="">All</option>
                                                <option value="91-100">91-100%</option>
                                                <option value="81-90">81-90%</option>
                                                <option value="71-80">71-80%</option>
                                                <option value="61-70">61-70%</option>
                                                <option value="50-60">50-60%</option>
                                                <option value="41-50">41-50% </option>
                                                <option value="31-40">31-40% </option>
                                                <option value="21-30">21-30% </option>
                                                <option value="11-20">11-20% </option>
                                                <option value="1-10">1-10% </option>
                                            </select>
                                        </div>
                                        <?php endif; ?>

                                         <!-- Total Score Filter -->
                                        <div class="col-md-4">
                                            <label for="internal-total-score-shortlist" class="">Total score</label>
                                            <select id="internal-total-score-shortlist" class="form-select">
                                                <option value="">All</option>
                                                <option value="91-100">91-100%</option>
                                                <option value="81-90">81-90%</option>
                                                <option value="71-80">71-80%</option>
                                                <option value="61-70">61-70%</option>
                                                <option value="50-60">50-60%</option>
                                                <option value="41-50">41-50% </option>
                                                <option value="31-40">31-40% </option>
                                                <option value="21-30">21-30% </option>
                                                <option value="11-20">11-20% </option>
                                                <option value="1-10">1-10% </option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end gap-2 p-2">
                                        <button id="internal-clear-filters-shortlist-button" class="btn btn-light rounded-pill">Clear</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle" id="internal-shortlist-table">
                    <thead>
                        <tr>
                            <th class="px-3 py-2">Employee</th>

                            <?php if ($useExam): ?>
                                <th class="px-3 py-2">Exam</th>
                            <?php endif; ?>

                            <?php if ($useInterview): ?>
                                <th class="px-3 py-2">Interview</th>
                            <?php endif; ?>

                            <?php if ($useTechnical): ?>
                                <th class="px-3 py-2">Technical</th>
                            <?php endif; ?>

                            <?php if ($usePerf): ?>
                                <th class="px-3 py-2">Performance</th>
                            <?php endif; ?>

                            <?php if ($useTenure): ?>
                                <th class="px-3 py-2">Experience</th>
                            <?php endif; ?>

                            <th class="px-3 py-2 text-center">Score</th>
                            <th class="px-3 py-2 text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="p-2">   
                        <?php if (!empty($internalApplicants)): ?>
                            <?php foreach ($internalApplicants as $internalApplicants_index => $internalApplicant): ?>
                                <?php
                                    $status = $internalApplicant['status'] ?? '';
                                    if (in_array($status, ['approved', 'shortlisted', 'promoted'], true)):
                                ?>
                                    <?php
                                        $employeeHashID   = esc($internalApplicant['employee_hash_id']); 
                                        $fullName         = esc($internalApplicant['full_name'] ?? 'N/A');
                                        $department       = esc($internalApplicant['department_name'] ?? 'None');
                                        $yearsInPosition  = isset($internalApplicant['years_in_position']) ? (int) $internalApplicant['years_in_position'] : 0;

                                        // Build initials
                                        $nameParts = explode(' ', trim($internalApplicant['full_name'] ?? ''));
                                        $initials  = '';
                                        if (! empty($nameParts[0])) {
                                            $initials .= mb_substr($nameParts[0], 0, 1);
                                        }
                                        if (! empty($nameParts[1])) {
                                            $initials .= mb_substr($nameParts[1], 0, 1);
                                        }
                                        if ($initials === '') {
                                            $initials = 'NA';
                                        }

                                        $score      = max(0, min(100, (int) ($internalApplicant['total_score'] ?? 0)));
                                        $angle      = $score * 3.6;
                                        $scoreColor = '#35dc5fff';
                                    ?>
                                    <tr
                                        data-id="<?= $employeeHashID ?>"
                                        data-department="<?= $department ?>"
                                        data-experience="<?= $yearsInPosition ?>"
                                        data-exam-result="<?= $internalApplicant['exam_result'] ?? 0 ?>"
                                        data-interview-result="<?= $internalApplicant['interview_result'] ?? 0 ?>"
                                        data-technical-result="<?= $internalApplicant['technical_exam_result'] ?? 0 ?>"
                                        data-total-result="<?= $score ?>"
                                    >
                                        <td class="px-3 py-2">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-shrink-0">
                                                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle fw-medium bg-secondary-subtle text-secondary" style="width: 48px; height:48px; font-size:1.1rem;"><?= $initials ?></div>
                                                </div>
                                                <div class="flex-grow-1 ms-3">
                                                    <div class="fw-bold">
                                                        <a class="text-dark" href="<?= url_to('employee-show', $employeeHashID) ?>">
                                                            <?= $fullName ?>
                                                        </a>
                                                    </div>
                                                    <div class="small text-muted">
                                                        <?php if (! empty($internalApplicant['employee_number'])): ?>
                                                            Employee #<?= esc($internalApplicant['employee_number']) ?>
                                                        <?php else: ?>
                                                            Internal Applicant
                                                        <?php endif; ?>
                                                    </div>
                                                    <div class="mt-1">
                                                        <?php if ($status === 'promoted'): ?>
                                                            <span class="badge bg-success bg-opacity-75 text-white">Promoted</span>
                                                        <?php else: ?>
                                                            <span class="badge bg-info bg-opacity-75 text-white">Shortlisted</span>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <?php if ($useExam): ?>
                                        <td class="px-3 py-2">
                                            <?php if ($internalApplicant['has_exam'] ?? false): ?>
                                                <div class="fw-medium"><?= $internalApplicant['exam_result'] ?? 0 ?>%</div>
                                            <?php else: ?>
                                                <button class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1"
                                                    hx-get="<?= site_url(ADMIN_AREA . '/hr/recruitments/exam_result/' . esc($job->hash_id) . '/' . esc($employeeHashID)) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= lang('Hr.add') ?>
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                        <?php endif; ?>

                                        <?php if ($useInterview): ?>
                                        <td class="px-3 py-2">
                                            <?php if ($internalApplicant['has_interview'] ?? false): ?>
                                                <div class="fw-medium"><?= $internalApplicant['interview_result'] ?? 0 ?>%</div>
                                            <?php else: ?>
                                                <button class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1"
                                                    hx-get="<?= site_url(ADMIN_AREA . '/hr/recruitments/interview_result/' . esc($job->hash_id) . '/' . esc($employeeHashID)) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= lang('Hr.add') ?>
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                        <?php endif; ?>

                                        <?php if ($useTechnical): ?>
                                        <td class="px-3 py-2">
                                            <?php if ($internalApplicant['has_technical_exam'] ?? false): ?>
                                                <div class="fw-medium"><?= $internalApplicant['technical_exam_result'] ?? 0 ?>%</div>
                                            <?php else: ?>
                                                <button class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1"
                                                    hx-get="<?= site_url(ADMIN_AREA . '/hr/recruitments/technical_exam_result/' . esc($job->hash_id) . '/' . esc($employeeHashID)) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= lang('Hr.add') ?>
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                        <?php endif; ?>

                                        <?php if ($usePerf): ?>
                                        <td class="px-3 py-2">
                                            <?php if (! empty($internalApplicant['performance'])): ?>
                                                <div class="fw-medium"><?= esc($internalApplicant['performance']) ?>%</div>
                                                <div class="small text-muted">
                                                    <button type="button" class="btn btn-link btn-sm p-0"
                                                        hx-get="<?= site_url(ADMIN_AREA . '/hr/recruitments/internal_performance_result/' . esc($job->hash_id) . '/' . esc($employeeHashID)) ?>"
                                                        hx-target="#modals-container"
                                                        hx-trigger="click"
                                                        hx-swap="innerHTML"
                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                        Edit
                                                    </button>
                                                </div>
                                            <?php else: ?>
                                                <button class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1"
                                                    hx-get="<?= site_url(ADMIN_AREA . '/hr/recruitments/internal_performance_result/' . esc($job->hash_id) . '/' . esc($employeeHashID)) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= lang('Hr.add') ?>
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                        <?php endif; ?>

                                        <?php if ($useTenure): ?>
                                        <td class="px-3 py-2">
                                            <div class="fw-medium">
                                                <?= $yearsInPosition > 0 ? $yearsInPosition . ' yrs in position' : 'N/A' ?>
                                            </div>
                                        </td>
                                        <?php endif; ?>

                                        <td class="px-3 py-2 text-center">
                                            <div class="d-inline-flex justify-content-center align-items-center rounded-circle" style="width: 50px; height: 50px; background: conic-gradient(<?= $scoreColor ?> <?= $angle ?>deg, #e9ecef 0deg);">
                                                <div class="d-flex justify-content-center align-items-center rounded-circle bg-white" style="width: 40px; height: 40px;">
                                                    <span class="fw-bold" style="color: <?= $scoreColor ?>; font-size: 0.8rem;"><?= $score ?>%</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-end px-3 py-2">
                                            <div class="btn-group">
                                                <a href="<?= url_to('employee-show', $employeeHashID) ?>"  class="btn btn-sm btn-light" title="View Details"><i class="fas fa-eye"></i></a>
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" title="More Actions">
                                                        <i class="fas fa-ellipsis-h"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end">
                                                        <?php if ($useExam): ?>
                                                        <li>
                                                            <button class="dropdown-item cursor-pointer"
                                                                hx-get="<?= site_url(ADMIN_AREA . '/hr/recruitments/edit_exam_result/' . esc($job->hash_id) . '/' . esc($employeeHashID)) ?>"
                                                                hx-target="#modals-container"
                                                                hx-trigger="click"
                                                                hx-swap="innerHTML"
                                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                                <i class="fas fa-edit fa-fw me-2"></i>Edit exam score
                                                            </button>
                                                        </li>
                                                        <?php endif; ?>

                                                        <?php if ($useInterview): ?>
                                                        <li>
                                                            <button class="dropdown-item cursor-pointer"
                                                                hx-get="<?= site_url(ADMIN_AREA . '/hr/recruitments/edit_interview_result/' . esc($job->hash_id) . '/' . esc($employeeHashID)) ?>"
                                                                hx-target="#modals-container"
                                                                hx-trigger="click"
                                                                hx-swap="innerHTML"
                                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                                <i class="fas fa-pencil-alt fa-fw me-2"></i>Edit interview score
                                                            </button>
                                                        </li>
                                                        <?php endif; ?>

                                                        <?php if ($useTechnical): ?>
                                                        <li>
                                                            <button class="dropdown-item cursor-pointer"
                                                                hx-get="<?= site_url(ADMIN_AREA . '/hr/recruitments/edit_technical_exam_result/' . esc($job->hash_id) . '/' . esc($employeeHashID)) ?>"
                                                                hx-target="#modals-container"
                                                                hx-trigger="click"
                                                                hx-swap="innerHTML"
                                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                                <i class="fas fa-wrench fa-fw me-2"></i>Edit technical exam score
                                                            </button>
                                                        </li>
                                                        <?php endif; ?>

                                                        <li>
                                                            <a class="dropdown-item" href="<?= url_to('employee-show', $employeeHashID) ?>">
                                                                <i class="fas fa-eye fa-fw me-2"></i>View Profile
                                                            </a>
                                                        </li>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <?php if ($status === 'promoted'): ?>
                                                            <li>
                                                                <span class="dropdown-item text-success">
                                                                    <i class="fas fa-user-check fa-fw me-2"></i>Promoted
                                                                </span>
                                                            </li>
                                                        <?php else: ?>
                                                            <li>
                                                                <button class="dropdown-item text-success cursor-pointer"
                                                                    hx-get="<?= site_url(ADMIN_AREA . '/hr/recruitments/internal_promote/' . esc($job->hash_id) . '/' . esc($employeeHashID)) ?>"
                                                                    hx-target="#modals-container"
                                                                    hx-trigger="click"
                                                                    hx-swap="innerHTML"
                                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                                    <i class="fas fa-user-check fa-fw me-2"></i>Promote                                                   
                                                                 </button>
                                                            </li>
                                                        <?php endif; ?>
                                                        <li>
                                                            <button class="dropdown-item text-danger cursor-pointer"
                                                                hx-get="<?= site_url(ADMIN_AREA . '/hr/recruitments/back_to_pending/' . esc($job->hash_id) . '/' . esc($employeeHashID)) ?>"
                                                                hx-target="#modals-container"
                                                                hx-trigger="click"
                                                                hx-swap="innerHTML"
                                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                                <i class="fas fa-times-circle fa-fw me-2"></i>Remove shortlist                                                   
                                                             </button>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
    // Internal Applicants Table Script
    $(document).ready(function() {
        const internalTable = $('#internal-applicants-table').DataTable({
            "searching": true,
            "dom": 'lrtip',
            "responsive": true,
            "autoWidth": false
        });

        // Search filter
        $('#internal-search-filter').on('keyup', function() {
            internalTable.search(this.value).draw();
        });

        $('#internal-department-filter').on('change', function() {
            internalTable.column(1).search(this.value).draw();
        });

        $('#internal-experience-filter').on('change', function() {
            const range = $(this).val();
            $.fn.dataTable.ext.search.push(
                function(settings, data, dataIndex) {
                    if (!range) return true;
                    const experience = parseInt($(internalTable.row(dataIndex).node()).find('td:eq(1)').attr('data-experience')) || 0;
                    if (range === '0-2') return experience >= 0 && experience <= 2;
                    if (range === '3-5') return experience >= 3 && experience <= 5;
                    if (range === '6-10') return experience >= 6 && experience <= 10;
                    if (range === '10+') return experience > 10;
                    return true;
                }
            );
            internalTable.draw();
            $.fn.dataTable.ext.search.pop();
        });

        // Internal Shortlisted Table Script
        const internalShortlistTable = $('#internal-shortlist-table').DataTable({
            "searching": true,
            "dom": 'lrtip',
            "responsive": true,
            "autoWidth": false
        });

        // Search filter for shortlisted
        $('#internal-search-filter-shortlist').on('keyup', function() {
            internalShortlistTable.search(this.value).draw();
        });

        // Exam score filter for shortlisted
        $('#internal-scoreFilter-exam-shortlist').on('change', function() {
            const range = $(this).val();
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                if (!range) return true;
                const score = parseFloat($(internalShortlistTable.row(dataIndex).node()).attr('data-exam-result')) || 0;
                const [min, max] = range.split('-').map(Number);
                return score >= min && score <= max;
            });
            internalShortlistTable.draw();
            $.fn.dataTable.ext.search.pop();
        });

        // Interview score filter for shortlisted
        $('#internal-scoreFilter-interview-shortlist').on('change', function() {
            const range = $(this).val();
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                if (!range) return true;
                const score = parseFloat($(internalShortlistTable.row(dataIndex).node()).attr('data-interview-result')) || 0;
                const [min, max] = range.split('-').map(Number);
                return score >= min && score <= max;
            });
            internalShortlistTable.draw();
            $.fn.dataTable.ext.search.pop();
        });

        // Total score filter for shortlisted
        $('#internal-total-score-shortlist').on('change', function() {
            const range = $(this).val();
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                if (!range) return true;
                const score = parseFloat($(internalShortlistTable.row(dataIndex).node()).attr('data-total-result')) || 0;
                const [min, max] = range.split('-').map(Number);
                return score >= min && score <= max;
            });
            internalShortlistTable.draw();
            $.fn.dataTable.ext.search.pop();
        });

        // Filter panel toggle for internal applicants
        const internalFilterToggleButton = $('#internal-filter-toggle-button');
        const internalFilterPanel = $('#internal-filter-panel');
        const internalClearButton = $('#internal-clear-filters-button');

        internalFilterToggleButton.on('click', function(event) {
            event.stopPropagation();
            internalFilterPanel.toggleClass('d-none');
        });

        internalClearButton.on('click', function() {
            $('#internal-search-filter').val('');
            $('#internal-experience-filter').val('');
            $('#internal-department-filter').val('');
            $('#internal-score-filter').val('');
            $.fn.dataTable.ext.search.length = 0;
            internalTable.search('').columns().search('').draw();
            internalFilterPanel.addClass('d-none');
        });

        // Filter panel toggle for internal shortlisted
        const internalFilterToggleShortlistButton = $('#internal-filter-toggle-shortlist-button');
        const internalFilterPanelShortlist = $('#internal-filter-panel-shortlist');
        const internalClearShortlistButton = $('#internal-clear-filters-shortlist-button');

        internalFilterToggleShortlistButton.on('click', function(event) {
            event.stopPropagation();
            internalFilterPanelShortlist.toggleClass('d-none');
        });

        internalClearShortlistButton.on('click', function() {
            $('#internal-search-filter-shortlist').val('');
            $('#internal-scoreFilter-exam-shortlist').val('');
            $('#internal-scoreFilter-interview-shortlist').val('');
            $('#internal-total-score-shortlist').val('');
            $.fn.dataTable.ext.search.length = 0;
            internalShortlistTable.search('').columns().search('').draw();
            internalFilterPanelShortlist.addClass('d-none');
        });

        // Close panels when clicking outside
        $(document).on('click', function(event) {
            if (!internalFilterPanel.hasClass('d-none') &&
                !internalFilterPanel.is(event.target) &&
                internalFilterPanel.has(event.target).length === 0 &&
                !internalFilterToggleButton.is(event.target) &&
                internalFilterToggleButton.has(event.target).length === 0) {
                internalFilterPanel.addClass('d-none');
            }

            if (!internalFilterPanelShortlist.hasClass('d-none') &&
                !internalFilterPanelShortlist.is(event.target) &&
                internalFilterPanelShortlist.has(event.target).length === 0 &&
                !internalFilterToggleShortlistButton.is(event.target) &&
                internalFilterToggleShortlistButton.has(event.target).length === 0) {
                internalFilterPanelShortlist.addClass('d-none');
            }
        });
    });
</script>

<?php endif; ?>

<?php if ($job->job_type !== 'internal'): ?>
    <!-- External Applicants Section -->
    <ul class="nav nav-tabs nav-fill" id="applicantsTabs" role="tablist" style="margin-bottom: -2px;">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="applicants-tab" data-bs-toggle="tab" data-bs-target="#applicants" type="button" role="tab" aria-controls="applicants" aria-selected="true">
                Applicants
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="shortlisted-tab" data-bs-toggle="tab" data-bs-target="#shortlisted" type="button" role="tab" aria-controls="shortlisted" aria-selected="false">
                Shortlisted
            </button>
        </li>
    </ul>

    <div class="tab-content mt-2" id="applicantsTabsContent">
        <!-- External Applicants Tab -->
        <div class="tab-pane fade show active" id="applicants" role="tabpanel" aria-labelledby="applicants-tab">
            <div class="card border-0 mb-4">
                <div class="col-md-16 py-4">
                    <div class="position-relative">
                        <div class="d-flex justify-content-end">
                            <div class="position-relative w-100 w-sm-50 w-lg-40">
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                    <input type="search" id="external-search-filter" class="form-control border-start-0" placeholder="Search by name, skill, etc...">
                                    <button id="external-filter-toggle-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                                        <i class="fas fa-sliders-h"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div id="external-filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                            <div class="card shadow-lg">
                                <div class="card-body p-4">
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label for="external-experience-filter" class="">Experience</label>
                                            <select id="external-experience-filter" class="form-select">
                                                <option value="">Any</option>
                                                <option value="0-2">0-2 years</option>
                                                <option value="3-5">3-5 years</option>
                                                <option value="6-10">6-10 years</option>
                                                <option value="10+">10+ years</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="external-education-filter" class="">Education</label>
                                            <select id="external-education-filter" class="form-select">
                                                <option value="">Any</option>
                                                <option value="Certificate">Certificate</option>
                                                <option value="Diploma">Diploma</option>
                                                <option value="Advanced Diploma">Advanced Diploma</option>
                                                <option value="Bachelor's Degree">Bachelor's Degree</option>
                                                <option value="Master's Degree">Master's Degree</option>
                                                <option value="Doctorate / PhD">Doctorate / PhD</option>
                                                <option value="Professional Certification">Professional Certification</option>
                                                <option value="TVET Level I">TVET Level I</option>
                                                <option value="TVET Level II">TVET Level II</option>
                                                <option value="TVET Level III">TVET Level III</option>
                                                <option value="TVET Level IV">TVET Level IV</option>
                                                <option value="TVET Level V">TVET Level V</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="external-score-filter" class="">Score</label>
                                            <select id="external-score-filter" class="form-select">
                                                <option value="">All</option>
                                                <option value="91-100">91-100% (Excellent)</option>
                                                <option value="81-90">81-90% (Great)</option>
                                                <option value="71-80">71-80% (Very Good)</option>
                                                <option value="61-70">61-70% (Good)</option>
                                                <option value="50-60">50-60% (Pass)</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end gap-2 p-2">
                                        <button id="external-clear-filters-button" class="btn btn-light rounded-pill">Clear</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive mt-3">
                <?php if (! empty($applicants)): ?>
                    <table class="table table-hover align-middle" id="external-applicants-table">
                        <thead>
                            <tr>
                                <th class="px-3 py-2">Applicant</th>
                                <th class="px-3 py-2">Age / Experience</th>
                                <th class="px-3 py-2">Education</th>
                                <th class="px-3 py-2 text-center">Score</th>
                                <th class="px-3 py-2 text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($applicants as $applicant): ?>
                                <?php
                                    $firstName   = trim($applicant['first_name'] ?? '');
                                    $fatherName  = trim($applicant['father_name'] ?? '');
                                    $grandName   = trim($applicant['grand_father_name'] ?? '');
                                    $fullName    = trim($firstName . ' ' . $fatherName . ' ' . $grandName);
                                    $fullName    = $fullName !== '' ? $fullName : ($applicant['email'] ?? 'N/A');

                                    $initials = strtoupper(mb_substr($firstName, 0, 1)) . strtoupper(mb_substr($fatherName, 0, 1));

                                    $dateOfBirth = $applicant['date_of_birth'] ?? null;
                                    $ageYears    = $dateOfBirth
                                        ? date_diff(date_create($dateOfBirth), date_create('today'))->y
                                        : null;

                                    $experienceYears = $applicant['total_work_experience_years'] ?? null;

                                    $degreeRaw   = (string) ($applicant['highest_degree_name'] ?? '');
                                    $degreeLabel = $degreeRaw !== ''
                                        ? ucwords(str_replace(['_', '/'], [' ', ' / '], $degreeRaw))
                                        : 'N/A';

                                    $degreeEndRaw   = $applicant['highest_degree_end_date'] ?? null;
                                    $degreeEndLabel = $degreeEndRaw ? date('M Y', strtotime($degreeEndRaw)) : '';

                                    $score       = (int) ($applicant['score'] ?? 0);

                                    $applicantHashId = $applicant['hash_id'] ?? '';
                                ?>
                                <tr data-id="<?= esc($applicantHashId) ?>" data-experience="<?= esc($experienceYears ?? 0) ?>">
                                    <td class="px-3 py-2">
                                        <div class="d-flex align-items-center">
                                            <div class="flex-shrink-0">
                                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle fw-medium bg-secondary-subtle text-secondary" style="width: 48px; height:48px; font-size:1.1rem;">
                                                    <?= esc($initials) ?>
                                                </div>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <div class="fw-bold">
                                                    <a class="text-dark text-decoration-none" href="<?= url_to('recruitment-show', $applicantHashId) ?>">
                                                        <?= esc($fullName) ?>
                                                    </a>
                                                </div>
                                                <div class="small text-muted">
                                                    <?= esc($applicant['email'] ?? '') ?><br />
                                                    <?= esc($applicant['phone_number'] ?? '') ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-2" data-experience="<?= esc($experienceYears ?? 0) ?>">
                                        <div class="fw-medium">
                                            <?= $ageYears !== null ? esc($ageYears) . ' years old' : 'N/A' ?>
                                        </div>
                                        <div class="small text-muted">
                                            <?= $experienceYears !== null ? esc($experienceYears) . ' yrs exp.' : 'N/A' ?>
                                        </div>
                                        <span style="display: none;">
                                            <?= esc($applicant['username'] ?? '') ?>
                                            <?= esc($applicant['skills'] ?? '') ?>
                                            <?= esc($applicant['first_name'] ?? '') ?>
                                            <?= esc($applicant['father_name'] ?? '') ?>
                                            <?= esc($applicant['grand_father_name'] ?? '') ?>
                                            <?= esc($applicant['deleted_at'] ?? '') ?>
                                            <?= esc($applicant['updated_at'] ?? '') ?>
                                        </span>
                                    </td>
                                    <td class="px-3 py-2">
                                        <div class="fw-medium"><?= esc($degreeLabel) ?></div>
                                        <?php if ($degreeEndLabel !== ''): ?>
                                            <div class="small text-muted"><?= esc($degreeEndLabel) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-3 py-2 text-center">
                                        <?php
                                            $scoreNormalized = max(0, min(100, (int) $score));
                                            $angle           = $scoreNormalized * 3.6;
                                            $scoreColor      = '#35dc5fff';
                                        ?>
                                        <div class="d-inline-flex justify-content-center align-items-center rounded-circle"
                                             style="width: 50px; height: 50px; background: conic-gradient(<?= $scoreColor ?> <?= $angle ?>deg, #e9ecef 0deg);">
                                            <div class="d-flex justify-content-center align-items-center rounded-circle bg-white"
                                                 style="width: 40px; height: 40px;">
                                                <span class="fw-bold" style="color: <?= $scoreColor ?>; font-size: 0.8rem;">
                                                    <?= esc($scoreNormalized) ?>%
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-end px-3 py-2">
                                        <div class="btn-group">
                                            <a href="<?= url_to('recruitment-show', $applicantHashId) ?>" class="btn btn-sm btn-light" title="<?= lang('Hr.show') ?>">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" title="More Actions">
                                                    <i class="fas fa-ellipsis-h"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end">
                                                    <li>
                                                        <button class="dropdown-item cursor-pointer"
                                                            hx-get="<?= site_url(ADMIN_AREA . '/hr/recruitments/shortlistapproval/' . esc($applicantHashId) . '/' . esc($job->hash_id)) ?>"
                                                            hx-target="#modals-container"
                                                            hx-trigger="click"
                                                            hx-swap="innerHTML"
                                                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                            <i class="fas fa-star fa-fw me-2"></i><?= lang('Recruitment.shortList') ?>
                                                        </button>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item" href="<?= url_to('recruitment-show', $applicantHashId) ?>">
                                                            <i class="fas fa-file-alt fa-fw me-2"></i><?= lang('Hr.show') ?>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-muted px-3 py-2 mb-0">No applicants have applied for this job yet.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- External Shortlisted Tab -->
        <div class="tab-pane fade" id="shortlisted" role="tabpanel" aria-labelledby="shortlisted-tab">
            <div class="card border-0 mb-4">
                <div class="col-md-16 py-4">
                    <div class="position-relative">
                        <div class="d-flex justify-content-end">
                            <div class="position-relative w-100 w-sm-50 w-lg-40">
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                    <input type="search" id="external-search-filter-shortlist" class="form-control border-start-0" placeholder="Search by name, skill, etc...">
                                    <button id="external-filter-toggle-shortlist-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                                        <i class="fas fa-sliders-h"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div id="external-filter-panel-shortlist" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                            <div class="card shadow-lg">
                                <div class="card-body p-4">
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label for="external-scoreFilter-exam-shortlist" class="">Exam Score</label>
                                            <select id="external-scoreFilter-exam-shortlist" class="form-select">
                                                <option value="">All</option>
                                                <option value="91-100">91-100%</option>
                                                <option value="81-90">81-90%</option>
                                                <option value="71-80">71-80%</option>
                                                <option value="61-70">61-70%</option>
                                                <option value="50-60">50-60%</option>
                                                <option value="41-50">41-50%</option>
                                                <option value="31-40">31-40%</option>
                                                <option value="21-30">21-30%</option>
                                                <option value="11-20">11-20%</option>
                                                <option value="1-10">1-10%</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="external-scoreFilter-interview-shortlist" class="">Interview Score</label>
                                            <select id="external-scoreFilter-interview-shortlist" class="form-select">
                                                <option value="">All</option>
                                                <option value="91-100">91-100%</option>
                                                <option value="81-90">81-90%</option>
                                                <option value="71-80">71-80%</option>
                                                <option value="61-70">61-70%</option>
                                                <option value="50-60">50-60%</option>
                                                <option value="41-50">41-50%</option>
                                                <option value="31-40">31-40%</option>
                                                <option value="21-30">21-30%</option>
                                                <option value="11-20">11-20%</option>
                                                <option value="1-10">1-10%</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="external-total-score-shortlist" class="">Total score</label>
                                            <select id="external-total-score-shortlist" class="form-select">
                                                <option value="">All</option>
                                                <option value="91-100">91-100%</option>
                                                <option value="81-90">81-90%</option>
                                                <option value="71-80">71-80%</option>
                                                <option value="61-70">61-70%</option>
                                                <option value="50-60">50-60%</option>
                                                <option value="41-50">41-50%</option>
                                                <option value="31-40">31-40%</option>
                                                <option value="21-30">21-30%</option>
                                                <option value="11-20">11-20%</option>
                                                <option value="1-10">1-10%</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end gap-2 p-2">
                                        <button id="external-clear-filters-shortlist-button" class="btn btn-light rounded-pill">Clear</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive mt-3">
                <?php
                    $shortlistedApplicants = array_filter($applicants ?? [], static function ($a) {
                        $status = strtolower((string) ($a['status'] ?? ''));
                        return $status === 'shortlisted';
                    });
                ?>

                <?php if (! empty($shortlistedApplicants)): ?>
                    <table class="table table-hover align-middle" id="external-shortlisted-table">
                        <thead>
                            <tr>
                                <th class="px-3 py-2">Applicant</th>
                                <?php if (! empty($job->use_external_written_exam)): ?>
                                    <th class="px-3 py-2">Exam</th>
                                <?php endif; ?>

                                <?php if (! empty($job->use_external_interview)): ?>
                                    <th class="px-3 py-2">Interview</th>
                                <?php endif; ?>

                                <th class="px-3 py-2 text-center">Score</th>
                                <th class="px-3 py-2 text-end">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($shortlistedApplicants as $applicant): ?>
                                <?php
                                    $firstName   = trim($applicant['first_name'] ?? '');
                                    $fatherName  = trim($applicant['father_name'] ?? '');
                                    $grandName   = trim($applicant['grand_father_name'] ?? '');
                                    $fullName    = trim($firstName . ' ' . $fatherName . ' ' . $grandName);
                                    $fullName    = $fullName !== '' ? $fullName : ($applicant['email'] ?? 'N/A');

                                    $degreeRaw   = (string) ($applicant['highest_degree_name'] ?? '');
                                    $degreeLabel = $degreeRaw !== ''
                                        ? ucwords(str_replace(['_', '/'], [' ', ' / '], $degreeRaw))
                                        : 'N/A';

                                    $score         = (int) round(((int) ($applicant['total_score'] ?? 0)) / 2);

                                    $statusRaw     = (string) ($applicant['status'] ?? 'shortlisted');
                                    $status        = strtolower($statusRaw);
                                    $applicantHashId = $applicant['hash_id'] ?? '';
                                ?>

                                <tr data-id="<?= esc($applicantHashId) ?>" data-exam-result="<?= (int) ($applicant['exam_result'] ?? 0) ?>" data-interview-result="<?= (int) ($applicant['interview_result'] ?? 0) ?>" data-total-result="<?= esc($score) ?>">
                                    <td class="px-3 py-2">
                                        <div class="fw-semibold">
                                            <a class="text-decoration-none" href="<?= url_to('recruitment-show', $applicantHashId) ?>">
                                                <?= esc($fullName) ?>
                                            </a>
                                        </div>
                                        <div class="small text-muted">
                                            <?= esc($applicant['email'] ?? '') ?>
                                        </div>
                                    </td>

                                    <?php if (! empty($job->use_external_written_exam)): ?>
                                    <td class="px-3 py-2">
                                        <?php if (! empty($applicant['has_exam'])): ?>
                                            <div class="fw-medium"><?= (int) ($applicant['exam_result'] ?? 0) ?>%</div>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1"
                                                hx-get="<?= site_url(ADMIN_AREA . '/hr/recruitments/exam_result/' . esc($job->hash_id) . '/' . esc($applicantHashId)) ?>"
                                                hx-target="#modals-container"
                                                hx-trigger="click"
                                                hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <?= lang('Hr.add') ?>
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                    <?php endif; ?>

                                    <?php if (! empty($job->use_external_interview)): ?>
                                    <td class="px-3 py-2">
                                        <?php if (! empty($applicant['has_interview'])): ?>
                                            <div class="fw-medium"><?= (int) ($applicant['interview_result'] ?? 0) ?>%</div>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1"
                                                hx-get="<?= site_url(ADMIN_AREA . '/hr/recruitments/interview_result/' . esc($job->hash_id) . '/' . esc($applicantHashId)) ?>"
                                                hx-target="#modals-container"
                                                hx-trigger="click"
                                                hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <?= lang('Hr.add') ?>
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                    <?php endif; ?>

                                    <td class="px-3 py-2 text-center">
                                        <?php
                                            $scoreNormalized = max(0, min(100, (int) $score));
                                            $angle           = $scoreNormalized * 3.6;
                                            $scoreColor      = '#35dc5fff';
                                        ?>
                                        <div class="d-inline-flex justify-content-center align-items-center rounded-circle"
                                             style="width: 50px; height: 50px; background: conic-gradient(<?= $scoreColor ?> <?= $angle ?>deg, #e9ecef 0deg);">
                                            <div class="d-flex justify-content-center align-items-center rounded-circle bg-white"
                                                 style="width: 40px; height: 40px;">
                                                <span class="fw-bold" style="color: <?= $scoreColor ?>; font-size: 0.8rem;">
                                                    <?= esc($scoreNormalized) ?>%
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-3 py-2 text-end">
                                        <div class="btn-group">
                                            <a href="<?= url_to('recruitment-show', $applicantHashId) ?>" class="btn btn-sm btn-light" title="<?= lang('Hr.show') ?>">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-light dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
                                                <span class="visually-hidden">Toggle actions</span>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <?php if (! empty($job->use_external_written_exam)): ?>
                                                <li>
                                                    <button class="dropdown-item cursor-pointer"
                                                        hx-get="<?= site_url(ADMIN_AREA . '/hr/recruitments/edit_exam_result/' . esc($job->hash_id) . '/' . esc($applicantHashId)) ?>"
                                                        hx-target="#modals-container"
                                                        hx-trigger="click"
                                                        hx-swap="innerHTML"
                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                        <i class="fas fa-edit fa-fw me-2"></i><?= lang('Recruitment.editExam') ?>
                                                    </button>
                                                </li>
                                                <?php endif; ?>

                                                <?php if (! empty($job->use_external_interview)): ?>
                                                <li>
                                                    <button class="dropdown-item cursor-pointer"
                                                        hx-get="<?= site_url(ADMIN_AREA . '/hr/recruitments/edit_interview_result/' . esc($job->hash_id) . '/' . esc($applicantHashId)) ?>"
                                                        hx-target="#modals-container"
                                                        hx-trigger="click"
                                                        hx-swap="innerHTML"
                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                        <i class="fas fa-pencil-alt fa-fw me-2"></i><?= lang('Recruitment.editInterview') ?>
                                                    </button>
                                                </li>
                                                <?php endif; ?>

                                                <li>
                                                    <a class="dropdown-item" href="<?= url_to('recruitment-show', $applicantHashId) ?>">
                                                        <i class="fas fa-eye fa-fw me-2"></i><?= lang('Hr.show') ?>
                                                    </a>
                                                </li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li>
                                                    <button class="dropdown-item text-success cursor-pointer"
                                                        hx-get="<?= site_url(ADMIN_AREA . '/hr/recruitments/applicant_to_employee/' . esc($applicantHashId) . '/' . esc($job->hash_id)) ?>"
                                                        hx-target="#modals-container"
                                                        hx-trigger="click"
                                                        hx-swap="innerHTML"
                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                        <i class="fas fa-user-check fa-fw me-2"></i><?= lang('Recruitment.hire') ?>
                                                    </button>
                                                </li>
                                                <li>
                                                    <button class="dropdown-item text-danger cursor-pointer"
                                                        hx-get="<?= site_url(ADMIN_AREA . '/hr/recruitments/back_to_pending/' . esc($job->hash_id) . '/' . esc($applicantHashId)) ?>"
                                                        hx-target="#modals-container"
                                                        hx-trigger="click"
                                                        hx-swap="innerHTML"
                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                        <i class="fas fa-times-circle fa-fw me-2"></i><?= lang('Recruitment.backToPending') ?>
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>

                                </tr>

                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-muted px-3 py-2 mb-0">No applicants have been shortlisted yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
    $(document).ready(function() {
        var extApplicantsTable = $('#external-applicants-table');
        var extShortlistedTable = $('#external-shortlisted-table');

        if (extApplicantsTable.length && $.fn.DataTable) {
            extApplicantsTable = extApplicantsTable.DataTable({
                searching: true,
                dom: 'lrtip',
                responsive: true,
                autoWidth: false
            });

            // External Applicants: search
            $('#external-search-filter').on('keyup', function() {
                extApplicantsTable.search(this.value).draw();
            });

            // External Applicants: education filter (column 2)
            $('#external-education-filter').on('change', function() {
                var value = $(this).val();
                extApplicantsTable.column(2).search(value).draw();
            });

            // External Applicants: experience filter (uses data-experience on Age/Experience column)
            $('#external-experience-filter').on('change', function() {
                var range = $(this).val();
                $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                    if (settings.nTable.getAttribute('id') !== 'external-applicants-table') {
                        return true;
                    }
                    if (!range) return true;
                    var rowNode = extApplicantsTable.row(dataIndex).node();
                    var experience = parseInt($(rowNode).find('td:eq(1)').attr('data-experience')) || 0;
                    if (range === '0-2') return experience >= 0 && experience <= 2;
                    if (range === '3-5') return experience >= 3 && experience <= 5;
                    if (range === '6-10') return experience >= 6 && experience <= 10;
                    if (range === '10+') return experience > 10;
                    return true;
                });
                extApplicantsTable.draw();
                $.fn.dataTable.ext.search.pop();
            });

            // External Applicants: score filter (0-100 on score column text)
            $('#external-score-filter').on('change', function() {
                var range = $(this).val();
                if (!range) {
                    extApplicantsTable.column(3).search('').draw();
                    return;
                }

                var bounds = range.split('-');
                var min = parseInt(bounds[0]) || 0;
                var max = parseInt(bounds[1]) || 100;

                $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                    if (settings.nTable.getAttribute('id') !== 'external-applicants-table') {
                        return true;
                    }
                    var cellText = (data[3] || '').toString();
                    var score = parseInt(cellText.replace(/[^0-9]/g, '')) || 0;
                    return score >= min && score <= max;
                });

                extApplicantsTable.draw();
                $.fn.dataTable.ext.search.pop();
            });

            // External Applicants: filter panel toggle & clear
            var externalFilterToggleButton = $('#external-filter-toggle-button');
            var externalFilterPanel = $('#external-filter-panel');
            var externalClearButton = $('#external-clear-filters-button');

            externalFilterToggleButton.on('click', function(event) {
                event.stopPropagation();
                externalFilterPanel.toggleClass('d-none');
            });

            externalClearButton.on('click', function() {
                $('#external-search-filter').val('');
                $('#external-experience-filter').val('');
                $('#external-education-filter').val('');
                $('#external-score-filter').val('');
                $.fn.dataTable.ext.search.length = 0;
                extApplicantsTable.search('').columns().search('').draw();
                externalFilterPanel.addClass('d-none');
            });

            // Close external applicants filter panel when clicking outside
            $(document).on('click', function(event) {
                if (!externalFilterPanel.hasClass('d-none') &&
                    !externalFilterPanel.is(event.target) &&
                    externalFilterPanel.has(event.target).length === 0 &&
                    !externalFilterToggleButton.is(event.target) &&
                    externalFilterToggleButton.has(event.target).length === 0) {
                    externalFilterPanel.addClass('d-none');
                }
            });
        }

        if (extShortlistedTable.length && $.fn.DataTable) {
            extShortlistedTable = extShortlistedTable.DataTable({
                searching: true,
                dom: 'lrtip',
                responsive: true,
                autoWidth: false
            });

            // External Shortlisted: search
            $('#external-search-filter-shortlist').on('keyup', function() {
                extShortlistedTable.search(this.value).draw();
            });

            // External Shortlisted: exam score filter
            $('#external-scoreFilter-exam-shortlist').on('change', function() {
                var range = $(this).val();
                $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                    if (settings.nTable.getAttribute('id') !== 'external-shortlisted-table') {
                        return true;
                    }
                    if (!range) return true;
                    var rowNode = extShortlistedTable.row(dataIndex).node();
                    var score = parseFloat($(rowNode).attr('data-exam-result')) || 0;
                    var bounds = range.split('-');
                    var min = parseFloat(bounds[0]) || 0;
                    var max = parseFloat(bounds[1]) || 100;
                    return score >= min && score <= max;
                });
                extShortlistedTable.draw();
                $.fn.dataTable.ext.search.pop();
            });

            // External Shortlisted: interview score filter
            $('#external-scoreFilter-interview-shortlist').on('change', function() {
                var range = $(this).val();
                $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                    if (settings.nTable.getAttribute('id') !== 'external-shortlisted-table') {
                        return true;
                    }
                    if (!range) return true;
                    var rowNode = extShortlistedTable.row(dataIndex).node();
                    var score = parseFloat($(rowNode).attr('data-interview-result')) || 0;
                    var bounds = range.split('-');
                    var min = parseFloat(bounds[0]) || 0;
                    var max = parseFloat(bounds[1]) || 100;
                    return score >= min && score <= max;
                });
                extShortlistedTable.draw();
                $.fn.dataTable.ext.search.pop();
            });

            // External Shortlisted: total score filter (uses data-total-result attribute)
            $('#external-total-score-shortlist').on('change', function() {
                var range = $(this).val();
                $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                    if (settings.nTable.getAttribute('id') !== 'external-shortlisted-table') {
                        return true;
                    }
                    if (!range) return true;
                    var rowNode = extShortlistedTable.row(dataIndex).node();
                    var score = parseFloat($(rowNode).attr('data-total-result')) || 0;
                    var bounds = range.split('-');
                    var min = parseFloat(bounds[0]) || 0;
                    var max = parseFloat(bounds[1]) || 100;
                    return score >= min && score <= max;
                });
                extShortlistedTable.draw();
                $.fn.dataTable.ext.search.pop();
            });

            // External Shortlisted: filter panel toggle & clear
            var externalFilterToggleShortlistButton = $('#external-filter-toggle-shortlist-button');
            var externalFilterPanelShortlist = $('#external-filter-panel-shortlist');
            var externalClearShortlistButton = $('#external-clear-filters-shortlist-button');

            externalFilterToggleShortlistButton.on('click', function(event) {
                event.stopPropagation();
                externalFilterPanelShortlist.toggleClass('d-none');
            });

            externalClearShortlistButton.on('click', function() {
                $('#external-search-filter-shortlist').val('');
                $('#external-scoreFilter-exam-shortlist').val('');
                $('#external-scoreFilter-interview-shortlist').val('');
                $('#external-total-score-shortlist').val('');
                $.fn.dataTable.ext.search.length = 0;
                extShortlistedTable.search('').columns().search('').draw();
                externalFilterPanelShortlist.addClass('d-none');
            });

            // Close external shortlisted filter panel when clicking outside
            $(document).on('click', function(event) {
                if (!externalFilterPanelShortlist.hasClass('d-none') &&
                    !externalFilterPanelShortlist.is(event.target) &&
                    externalFilterPanelShortlist.has(event.target).length === 0 &&
                    !externalFilterToggleShortlistButton.is(event.target) &&
                    externalFilterToggleShortlistButton.has(event.target).length === 0) {
                    externalFilterPanelShortlist.addClass('d-none');
                }
            });
        }
    });
    </script>

    <script>
    function closeModal() {
        $('#modal').removeClass('show');
        $('#modal-backdrop').removeClass('show');
        $('#modals-container').html('');
    }
    </script>

<?php endif; ?>

</x-admin-box>
<?php endif; ?>

<?php $this->endSection() ?>