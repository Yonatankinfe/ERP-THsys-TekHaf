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
<div class="row">
    <div class="col">
        <div class="row align-items-start">
            <div class="col-md-7">
                <a href="<?= site_url(ADMIN_AREA . '/jobs') ?>" class="back">← <?= lang('Jobs.jobTitle') ?></a>
                <h2 class="mb-0"><?= $job->title ?></h2>
            </div>
            <div class="col ms-auto text-end">
                <?php if (auth()->user()->can('Jobs.create')): ?>
                    <div class="actions d-flex flex-wrap gap-2 justify-content-end">
                        <?php if ($job->status === 'hr_pending' && (auth()->user()->inGroup('hr_manager') || auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') || auth()->user()->inGroup('ceo'))): ?>
                            <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 py-2 rounded-pill publish-btn"
                                hx-get="<?= site_url(ADMIN_AREA . '/jobs/approvalformceo/' . esc($job->hash_id)) ?>"
                                hx-target="#modals-container"
                                hx-trigger="click"
                                hx-swap="innerHTML"
                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                <?= lang('Jobs.publish') ?>
                            </button>
                            <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 py-2 rounded-pill backtodraft-btn"
                                hx-get="<?= site_url(ADMIN_AREA . '/jobs/backtodraftform/' . esc($job->hash_id)) ?>"
                                hx-target="#modals-container"
                                hx-trigger="click"
                                hx-swap="innerHTML"
                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                <?= lang('Jobs.backToDraft') ?>
                            </button>
                            <button class="d-inline-flex align-items-center btn btn-outline-danger px-4 py-2 rounded-pill rejected-btn"
                                hx-get="<?= site_url(ADMIN_AREA . '/jobs/rejectedceoForm/' . esc($job->hash_id)) ?>"
                                hx-target="#modals-container"
                                hx-trigger="click"
                                hx-swap="innerHTML"
                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                <?= lang('Jobs.rejected') ?>
                            </button>
                        <?php elseif ($job->status === 'draft'): ?>
                            <a href="<?= $adminLink . 'edit/' . esc($job->hash_id) ?>"
                                class="d-inline-flex align-items-center btn btn-outline-primary px-4 py-2 rounded-pill edit-btn">
                                <?= lang('Employees.edit') ?>
                            </a>
                            <?php if (auth()->user()->inGroup('hr_manager') || auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') || auth()->user()->inGroup('ceo')): ?>
                                <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 py-2 rounded-pill publish-btn"
                                    hx-get="<?= site_url(ADMIN_AREA . '/jobs/approvalformceo/' . esc($job->hash_id)) ?>"
                                    hx-target="#modals-container"
                                    hx-trigger="click"
                                    hx-swap="innerHTML"
                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                    <?= lang('Jobs.publish') ?>
                                </button>
                                <button class="d-inline-flex align-items-center btn btn-outline-danger px-4 py-2 rounded-pill rejected-btn"
                                    hx-get="<?= site_url(ADMIN_AREA . '/jobs/rejectedceoForm/' . esc($job->hash_id)) ?>"
                                    hx-target="#modals-container"
                                    hx-trigger="click"
                                    hx-swap="innerHTML"
                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                    <?= lang('Jobs.rejected') ?>
                                </button>
                            <?php else: ?>
                                <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 py-2 rounded-pill request-approval-btn"
                                    hx-get="<?= site_url(ADMIN_AREA . '/jobs/requestform/' . esc($job->hash_id)) ?>"
                                    hx-target="#modals-container"
                                    hx-trigger="click"
                                    hx-swap="innerHTML"
                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                    <?= lang('Jobs.requestApproval') ?>
                                </button>
                            <?php endif; ?>
                        <?php elseif ($job->status === 'hr_pending' && auth()->user()->inGroup('hr_manager')): ?>
                            <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 py-2 rounded-pill request-ceo-btn"
                                hx-get="<?= site_url(ADMIN_AREA . '/jobs/requestceoform/' . esc($job->hash_id)) ?>"
                                hx-target="#modals-container"
                                hx-trigger="click"
                                hx-swap="innerHTML"
                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                <?= lang('Jobs.requestCEO') ?>
                            </button>
                            <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 py-2 rounded-pill backtodraft-btn"
                                hx-get="<?= site_url(ADMIN_AREA . '/jobs/backtodraftform/' . esc($job->hash_id)) ?>"
                                hx-target="#modals-container"
                                hx-trigger="click"
                                hx-swap="innerHTML"
                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                <?= lang('Jobs.backToDraft') ?>
                            </button>
                            <button class="d-inline-flex align-items-center btn btn-outline-danger px-4 py-2 rounded-pill rejected-btn"
                                hx-get="<?= site_url(ADMIN_AREA . '/jobs/rejectedhrform/' . esc($job->hash_id)) ?>"
                                hx-target="#modals-container"
                                hx-trigger="click"
                                hx-swap="innerHTML"
                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                <?= lang('Jobs.rejected') ?>
                            </button>
                        <?php elseif (in_array($job->status, ['publish', 'rejected']) && (auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('hr_manager'))): ?>
                            <button class="d-inline-flex align-items-center btn btn-outline-primary px-4 py-2 rounded-pill backtodraft-btn"
                                hx-get="<?= site_url(ADMIN_AREA . '/jobs/backtodraftform/' . esc($job->hash_id)) ?>"
                                hx-target="#modals-container"
                                hx-trigger="click"
                                hx-swap="innerHTML"
                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                <?= lang('Jobs.backToDraft') ?>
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
                            <span class="badge bg-secondary bg-opacity-80 text-white rounded-pill mb-2"><?= lang('Branches.draft') ?></span>
                        <?php elseif ($job->status === 'hr_pending'): ?>
                            <span class="badge bg-warning bg-opacity-80 text-dark rounded-pill mb-2"><?= lang('Jobs.hrPending') ?></span>
                        <?php elseif ($job->status === 'open'): ?>
                            <span class="badge bg-success bg-opacity-80 text-white rounded-pill mb-2"><?= lang('Jobs.open') ?></span>
                        <?php elseif ($job->status === 'closed'): ?>
                            <span class="badge bg-danger bg-opacity-80 text-white rounded-pill mb-2"><?= lang('Jobs.closed') ?></span>
                        <?php elseif ($job->status === 'rejected'): ?>
                            <span class="badge bg-danger bg-opacity-80 text-white rounded-pill"><?= lang('Branches.rejected') ?></span>
                        <?php elseif ($job->status === 'archived'): ?>
                            <span class="badge bg-dark bg-opacity-80 text-white rounded-pill mb-2"><?= lang('Jobs.archived') ?></span>
                        <?php else: ?>
                            <span class="badge bg-secondary bg-opacity-80 text-muted rounded-pill mb-2"><?= lang('Jobs.unknown') ?></span>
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
                            <?= lang('Jobs.apply') ?>
                        </button>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <!-- Personnel Request Details Card (Right) -->
            <?php if ($isHrUser): ?>
            <div class="card card-sm col-md-5">
                <div class="card-body">
                    <h6 class="card-title fw-semibold mb-1 fs-6"><?= lang("Jobs.personnelRequests") ?></h6>
                    <?php if (!empty($personnelRequest) && is_object($personnelRequest) && $personnelRequest->request_number === $job->request_number): ?>
                        <div class="col g-1">
                            <div class="row-auto d-flex align-items-center gap-1 p-1">
                                <span class="fw-medium col-4 fs-7"><?= lang("Jobs.requestNo") ?>:</span>
                                <span class="fs-7"><?= esc($personnelRequest->request_number) ?: 'N/A' ?></span>
                            </div>
                            <div class="row-auto d-flex align-items-center gap-1 p-1">
                                <span class="fw-medium col-4 fs-7"><?= lang("Jobs.title") ?>:</span>
                                <span class="fs-7 text-truncate"><?= esc($personnelRequest->position_title) ?: 'N/A' ?></span>
                            </div>
                            <div class="row-auto d-flex align-items-center gap-1 p-1">
                                <span class="fw-medium col-4 fs-7"><?= lang("Jobs.type") ?>:</span>
                                <span class="fs-7"><?= esc(ucfirst(str_replace('_', ' ', $personnelRequest->position_type))) ?: 'N/A' ?></span>
                            </div>
                            <div class="row-auto d-flex align-items-center gap-1 p-1">
                                <span class="fw-medium col-4 fs-7"><?= lang("Jobs.positions") ?>:</span>
                                <span class="fs-7"><?= esc($personnelRequest->number_of_positions) ?: 'N/A' ?></span>
                            </div>
                            <div class="row-auto d-flex align-items-center gap-1 p-1">
                                <span class="fw-medium col-4 fs-7"><?= lang("Jobs.budget") ?>:</span>
                                <span class="fs-7"><?= esc($personnelRequest->budget_amount) ? number_format($personnelRequest->budget_amount, 2) : 'N/A' ?></span>
                            </div>
                            <div class="row-auto d-flex align-items-center gap-1 p-1">
                                <a href="<?= $adminLinktoPR . 'show/' . esc($personnelRequest->hash_id) ?>"
                                    class="d-inline-flex align-items-center btn btn-outline-primary px-3 btn-sm rounded-pill edit-btn">
                                    <?= lang('Jobs.show') ?>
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
                <h5 class="fw-semibold"><?= lang('Jobs.minimumQualifications') ?></h5>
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
                <h5 class="fw-semibold"><?= lang('Jobs.preferredQualifications') ?></h5>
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
        <h5 class="fw-semibold"><?= lang('Jobs.about') ?></h5>
   <div class="col g-3 py-2">
    <div class="row-auto d-flex align-items-center gap-2 p-2">
        <h6 class="mb-0" style="width: 150px;"><?= lang('Jobs.jobType') ?>:</h6>
        <span><?= esc(ucfirst(ucwords(str_replace('_', ' ',$job->position_type)))) ?></span>
    </div>
    <?php if ($job->salary_benefits_visible == 1 && (!empty($job->salary_min) || !empty($job->salary_max))): ?>
        <div class="row-auto d-flex align-items-center gap-2 p-2">
            <h6 class="mb-0" style="width: 150px;"><?= lang('Jobs.salary') ?>:</h6>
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
        <h6 class="mb-0" style="width: 150px;"><?= lang('Jobs.education') ?>:</h6>
        <span><?= esc($job->education_level) ?></span>
    </div>
    <?php if (!empty($job->field_of_study) && $job->field_of_study !== null): ?>
        <div class="row-auto d-flex align-items-center gap-2 p-2">
            <h6 class="mb-0" style="width: 150px;"><?= lang('Jobs.fieldOfStudy') ?>:</h6>
            <span><?= esc($job->field_of_study) ?></span>
        </div>
    <?php endif; ?>
    <?php if (!empty($job->cgpa) && $job->cgpa !== null): ?>
        <div class="row-auto d-flex align-items-center gap-2 p-2">
            <h6 class="mb-0" style="width: 150px;"><?= lang('Jobs.cgpa') ?>:</h6>
            <span><?= esc($job->cgpa) ?></span>
        </div>
    <?php endif; ?>
    <div class="row-auto d-flex align-items-center gap-2 p-2">
        <h6 class="mb-0" style="width: 150px;"><?= lang('Jobs.yearsOfExperience') ?>:</h6>
        <span><?= esc($job->required_work_experience) ?></span>
    </div>
    <div class="row-auto d-flex align-items-center gap-2 p-2">
        <h6 class="mb-0" style="width: 150px;"><?= lang('Jobs.vacancies') ?>:</h6>
        <span><?= esc($job->number_of_positions) ?></span>
    </div>
    <p><?= $job->job_summary ?></p>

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
                    <h5 class="fw-semibold"><?= lang('Jobs.responsibilities') ?></h5>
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
                    <h5 class="fw-semibold"><?= lang('Jobs.benefits') ?></h5>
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
                    <i class="bi bi-lock-fill"></i> <?= lang('Jobs.publicRemark') ?>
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
                    <i class="bi bi-lock-fill"></i> <?= lang('Jobs.privateRemark') ?>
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
            <h5 class="fw-semibold mb-2"><?= lang('Jobs.requiredSkills') ?></h5>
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
                <h5 class="fw-semibold mb-2"><?= lang('Jobs.catagory') ?></h5>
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
        <th><?= lang('Jobs.comment') ?></th>
        <th><?= lang('Jobs.actionBy') ?></th>
        <th><?= lang('Jobs.actionAt') ?></th>
        <th><?= lang('jobs.status') ?></th>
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
            <span class="badge bg-secondary bg-opacity-80 text-white rounded-pill"><?= lang('Branches.draft') ?></span>
        <?php elseif ($job->status === 'pending'): ?>
            <span class="badge bg-warning bg-opacity-80 text-dark rounded-pill"><?= lang('Branches.pending') ?></span>
        <?php elseif ($job->status === 'hr_pending'): ?>
            <span class="badge bg-warning bg-opacity-80 text-dark rounded-pill"><?= lang('Jobs.hr_pending') ?></span>
        <?php elseif ($job->status === 'ceo_pending'): ?>
            <span class="badge bg-warning bg-opacity text-dark rounded-pill"><?= lang('Jobs.ceoPending') ?></span>
        <?php elseif ($job->status === 'open'): ?>
            <span class="badge bg-success bg-opacity-80 text-white rounded-pill"><?= lang('Jobs.publish') ?></span>
        <?php elseif ($job->status === 'publish'): ?>
            <span class="badge bg-success bg-opacity-80 text-white rounded-pill"><?= lang('Branches.publish') ?></span>
        <?php elseif ($job->status === 'rejected'): ?>
            <span class="badge bg-danger bg-opacity-80 text-white rounded-pill"><?= lang('jobs.rejected') ?></span>
        <?php elseif ($job->status === 'closed'): ?>
            <span class="badge bg-danger bg-opacity-80 text-white rounded-pill"><?= lang('jobs.closed') ?></span>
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
                                <?php if (!in_array(($internalApplicant['status'] ?? ''), ['approved', 'promoted'], true)): ?>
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
                                                            <form method="post" action="<?= site_url(ADMIN_AREA . '/recruitments/internal_shortlist/' . esc($internalApplicant['employee_hash_id']) . '/' . esc($job->hash_id)) ?>" class="d-inline">
                                                                <?= csrf_field() ?>
                                                                <button type="submit" class="dropdown-item cursor-pointer">
                                                                    <i class="fas fa-star fa-fw me-2"></i>Shortlist
                                                                </button>
                                                            </form>
                                                        </li>
                                                        <li>
                                                            <button class="dropdown-item cursor-pointer"
                                                                hx-get="<?= site_url(ADMIN_AREA . '/recruitments/internal_promotion_application/' . esc($job->hash_id) . '/' . esc($employeeHashID)) ?>"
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
                                    if (in_array($status, ['approved', 'promoted'], true)):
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
                                                    hx-get="<?= site_url(ADMIN_AREA . '/recruitments/exam_result/' . esc($job->hash_id) . '/' . esc($employeeHashID)) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= lang('Jobs.add') ?>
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
                                                    hx-get="<?= site_url(ADMIN_AREA . '/recruitments/interview_result/' . esc($job->hash_id) . '/' . esc($employeeHashID)) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= lang('Jobs.add') ?>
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
                                                    hx-get="<?= site_url(ADMIN_AREA . '/recruitments/technical_exam_result/' . esc($job->hash_id) . '/' . esc($employeeHashID)) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= lang('Jobs.add') ?>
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
                                                        hx-get="<?= site_url(ADMIN_AREA . '/recruitments/internal_performance_result/' . esc($job->hash_id) . '/' . esc($employeeHashID)) ?>"
                                                        hx-target="#modals-container"
                                                        hx-trigger="click"
                                                        hx-swap="innerHTML"
                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                        Edit
                                                    </button>
                                                </div>
                                            <?php else: ?>
                                                <button class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1"
                                                    hx-get="<?= site_url(ADMIN_AREA . '/recruitments/internal_performance_result/' . esc($job->hash_id) . '/' . esc($employeeHashID)) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= lang('Jobs.add') ?>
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
                                                                hx-get="<?= site_url(ADMIN_AREA . '/recruitments/edit_exam_result/' . esc($job->hash_id) . '/' . esc($employeeHashID)) ?>"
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
                                                                hx-get="<?= site_url(ADMIN_AREA . '/recruitments/edit_interview_result/' . esc($job->hash_id) . '/' . esc($employeeHashID)) ?>"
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
                                                                hx-get="<?= site_url(ADMIN_AREA . '/recruitments/edit_technical_exam_result/' . esc($job->hash_id) . '/' . esc($employeeHashID)) ?>"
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
                                                                    hx-get="<?= site_url(ADMIN_AREA . '/recruitments/internal_promote/' . esc($job->hash_id) . '/' . esc($employeeHashID)) ?>"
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
                                                                hx-get="<?= site_url(ADMIN_AREA . '/recruitments/back_to_pending/' . esc($job->hash_id) . '/' . esc($employeeHashID)) ?>"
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
        </div>

        <!-- External Shortlisted Tab -->
        <div class="tab-pane fade" id="shortlisted" role="tabpanel" aria-labelledby="shortlisted-tab">
        </div>
    </div>
<?php endif; ?>

</x-admin-box>
<?php endif; ?>

<?php $this->endSection() ?>