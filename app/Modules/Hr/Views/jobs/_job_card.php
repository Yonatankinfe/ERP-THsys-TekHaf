<?php
use App\Modules\Company\Models\CompanyModel;
use App\Models\ApplicationsModel;
use App\Modules\Hr\Models\PromotionApplicationsModel;

$applicantModel = new ApplicationsModel();
$promotionApplicantModel = new PromotionApplicationsModel();
$companyModel = new CompanyModel();
$learnMoreRoute = $learnMoreRoute ?? 'job-show';
?>

<div class="search-results">
    <?php if (!empty($jobs)): ?>
        <?php foreach ($jobs as $job): ?>
            <x-admin-box>
                   <?php
                        // 1. Set up the dates
                        $postedDate  = new DateTime($job->posted_date ?? 'now');
                        $closingDate = new DateTime($job->closing_date ?? 'now');
                        // NOTE: In production, use new DateTime('now') for the current date.
                        $currentDate = new DateTime('now');
                        $jobID       = $job->id;

                        // 1b. Determine number of applicants based on job type.
                        // Only count applications submitted on or after the job's posted_date.
                        if (! empty($job->job_type) && $job->job_type === 'internal') {
                            // Internal vacancies: applicants stored in promotion_applications
                            $builder = $promotionApplicantModel->where('job_id', $jobID);

                            if (! empty($job->posted_date)) {
                                $builder->where('applied_at >=', $job->posted_date);
                            }

                            $applicantNo = $builder->countAllResults();
                        } else {
                            // External or unspecified jobs: applicants stored in applications
                            $builder = $applicantModel->where('job_id', $jobID);

                            if (! empty($job->posted_date)) {
                                $builder->where('applied_at >=', $job->posted_date);
                            }

                            $applicantNo = $builder->countAllResults();
                        }

                        // 2. Determine text and color for the closing badge
                        $badgeText       = 'N/A';
                        $badgeColorClass = 'text-bg-secondary'; // Bootstrap 5 color class

                        if ($currentDate > $closingDate) {
                            $badgeText       = 'Closed';
                            $badgeColorClass = 'text-bg-danger';
                        } else {
                            $daysLeftInterval = $currentDate->diff($closingDate);
                            $daysLeft         = $daysLeftInterval->days;

                            if ($daysLeft == 0) {
                                $badgeText       = 'Closes Today';
                                $badgeColorClass = 'text-bg-danger';
                            } elseif ($daysLeft == 1) {
                                $badgeText       = '1 day left';
                                $badgeColorClass = 'text-bg-warning';
                            } else {
                                $badgeText = esc($daysLeft) . ' days left';
                                if ($daysLeft <= 7) {
                                    $badgeColorClass = 'text-bg-warning';
                                } else {
                                    $badgeColorClass = 'text-bg-success';
                                }
                            }
                        }
                    ?>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex flex-column">
                        <h5 class="card-title mb-0"><?= esc(ucfirst(str_replace('_', ' ', $job->title ?? ''))) ?></h5>
                        <?php if (!empty($job->job_type)): ?>
                            <span class="badge bg-info bg-opacity-75 text-dark rounded-pill mt-1">
                                <?= $job->job_type === 'internal' ? 'Internal Job' : 'External Job' ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <span class="badge <?= $badgeColorClass ?>"><?= $badgeText ?></span>
                </div>
                <div class="row mb-3">
                    <div class="col-12 col-sm-6 col-md-3 d-flex align-items-center gap-2 p-2">
                        <i class="fa-solid fa-building text-secondary"></i>
                        <span><?= esc($companyModel->first()->company_name ?? 'N/A') ?></span>
                    </div>
                   
                    <div class="col-12 col-sm-6 col-md-3 d-flex align-items-center gap-2 p-2">
                        <i class="fa-solid fa-location-dot text-secondary"></i>
                        <span><?= esc($job->registration_place ?? 'N/A') ?></span>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3 d-flex align-items-center gap-2 p-2">
                        <i class="fa-solid fa-chart-simple text-secondary"></i>
                        <span><?= esc($job->experience_level ?? 'N/A') ?></span>
                    </div>
                    <?php if (!empty($job->closing_date)): ?>
                        <div class="col-12 col-sm-6 col-md-3 d-flex align-items-center gap-2 p-2">
                            <i class="fa-solid fa-calendar text-secondary"></i>
                            <span><?= esc(date('d/m/Y', strtotime($job->closing_date))) ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="row">
                        <div class="col-12 col-sm-6 col-md-3 d-flex align-items-center gap-2 p-2">
                            <i class="fa-solid fa-users text-secondary"></i>
                            <span class="small"><strong><?= esc($applicantNo) ?></strong> Applicants</span>
                    </div>
                    </div>
                    <div class="row p-2">
                        <div class="col">
                            <?php if ($job->status === 'draft'): ?>
                                <span class="badge bg-secondary bg-opacity-80 text-white rounded-pill"><?= lang('Hr.draft') ?></span>
                            <?php elseif ($job->status === 'hr_pending'): ?>
                                <span class="badge bg-warning bg-opacity-80 text-dark rounded-pill"><?= lang('Hr.hrPending') ?></span>
                            <?php elseif ($job->status === 'open'): ?>
                                <span class="badge bg-success bg-opacity-80 text-white rounded-pill"><?= lang('Hr.open') ?></span>
                            <?php elseif ($job->status === 'closed'): ?>
                                <span class="badge bg-danger bg-opacity-80 text-white rounded-pill"><?= lang('Hr.closed') ?></span>
                            <?php elseif ($job->status === 'rejected'): ?>
                                <span class="badge bg-danger bg-opacity-80 text-white rounded-pill"><?= lang('Hr.rejected') ?></span>
                            <?php elseif ($job->status === 'archived'): ?>
                                <span class="badge bg-dark bg-opacity-80 text-white rounded-pill"><?= lang('Hr.archived') ?></span>
                            <?php else: ?>
                                <span class="badge bg-secondary bg-opacity-80 text-muted rounded-pill"><?= lang('Hr.unknown') ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <h5 class="fw-semibold"><?= lang('Hr.about') ?></h5>
                <div class="h-10">
                    <p><?= character_limiter(strip_tags(html_entity_decode($job->job_summary ?? '')), 150) ?></p>
                </div>    
                <div class="mt-auto d-flex justify-content-between align-items-center">
                    <a class="d-inline-flex align-items-center btn btn-outline-primary px-3 btn-sm rounded-pill"
                       href="<?= url_to($learnMoreRoute, $job->hash_id) ?>">
                        <?= lang('Hr.learnMore') ?>
                    </a>
                </div>
            </x-admin-box>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="d-flex flex-column align-items-center justify-content-center min-vh-50  rounded-3 p-4 mx-auto" style="max-width: 500px;">
            <i class="fa-solid fa-search text-secondary mb-3" style="font-size: 3rem;"></i>
                <p class="fs-3 text-dark mb-4"><?= lang('Hr.noResults') ?></p>
                    <button class="d-inline-flex align-items-center btn btn-outline-primary btn rounded-pill"
                        hx-post="<?= site_url(ADMIN_AREA . '/jobs/search' )?>"
                        hx-target="#card"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        >
                        <?= lang('Hr.clear') ?>
                    </button>
        </div>
    <?php endif; ?>
</div>