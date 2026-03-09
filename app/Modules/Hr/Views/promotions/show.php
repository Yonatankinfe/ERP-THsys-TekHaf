<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row align-items-center">
        <div class="col">
            <a href="<?= url_to('promotions-index') ?>" class="back d-inline-flex align-items-center text-decoration-none text-muted mb-3">
                <i class="bi bi-arrow-left me-2"></i><?= lang('Hr.backToInternalVacancies') ?>
            </a>
            <h1 class="h2 fw-bold text-gradient mb-2"><?= esc($job->title ?? lang('Hr.internalVacancyFallback')) ?></h1>
            <div class="d-flex flex-wrap align-items-center gap-3 text-muted">
                <span class="d-inline-flex align-items-center badge bg-light text-dark">
                    <i class="bi bi-building me-1"></i>
                    <?= esc($departmentName ?? lang('Hr.notSpecified')) ?>
                </span>
                <span class="d-inline-flex align-items-center badge bg-light text-dark">
                    <i class="bi bi-geo-alt me-1"></i>
                    <?= esc($job->registration_place ?? lang('Hr.notSpecified')) ?>
                </span>
                <?php if (!empty($job->closing_date)): ?>
                    <span class="d-inline-flex align-items-center badge bg-warning bg-opacity-20 text-dark">
                        <i class="bi bi-clock me-1"></i>
                        <?= lang('Hr.closesLabel') ?> <?= esc(date('d M Y', strtotime($job->closing_date))) ?>
                    </span>
                <?php endif; ?>
            </div>
        </div>

    </div>
</x-page-head>

<div class="row g-4">
    <!-- Left Column - Main Content -->
    <div class="col-12 col-lg-8">
        <div class="d-flex flex-column gap-4">
            <!-- Quick Stats Card -->
            <div class="row g-3">
                <div class="col-12 col-sm-4">
                    <x-admin-box class="border-0 bg-primary bg-opacity-10 h-100">
                        <div class="card-body p-3 text-center">
                            <div class="bg-primary bg-opacity-25 rounded-circle p-2 d-inline-flex mb-2">
                                <i class="bi bi-person-badge text-primary"></i>
                            </div>
                            <h4 class="h6 fw-bold mb-1"><?= lang('Hr.positions') ?></h4>
                            <p class="h4 fw-bold text-primary mb-0"><?= esc($job->number_of_positions ?? 1) ?></p>
                        </div>
                    </x-admin-box>
                </div>
                <div class="col-12 col-sm-4">
                    <x-admin-box class="border-0 bg-success bg-opacity-10 h-100">
                        <div class="card-body p-3 text-center">
                            <div class="bg-success bg-opacity-25 rounded-circle p-2 d-inline-flex mb-2">
                                <i class="bi bi-graph-up text-success"></i>
                            </div>
                            <h4 class="h6 fw-bold mb-1"><?= lang('Hr.experienceLevel') ?></h4>
                            <p class="h6 fw-bold text-success mb-0 text-capitalize"><?= esc($job->experience_level ?? 'Not specified') ?></p>
                        </div>
                    </x-admin-box>
                </div>
                <div class="col-12 col-sm-4">
                    <x-admin-box class="border-0 bg-info bg-opacity-10 h-100">
                        <div class="card-body p-3 text-center">
                            <div class="bg-info bg-opacity-25 rounded-circle p-2 d-inline-flex mb-2">
                                <i class="bi bi-tags text-info"></i>
                            </div>
                            <h4 class="h6 fw-bold mb-1"><?= lang('Hr.categoryLabel') ?></h4>
                            <p class="h6 fw-bold text-info mb-0"><?= esc($job->category ?? lang('Hr.nA')) ?></p>
                        </div>
                    </x-admin-box>
                </div>
            </div>

            <!-- About & Responsibilities Card -->
            <x-admin-box class="border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="row g-4">
                        <!-- About Section -->
                        <div class="col-12">
                            <div class="d-flex align-items-start mb-3">
                                <div class="bg-primary bg-opacity-10 rounded p-2 me-3 mt-1">
                                    <i class="bi bi-info-circle text-primary fs-5"></i>
                                </div>
                                <div>
                                    <h3 class="h5 fw-bold mb-1"><?= lang('Hr.about') ?></h3>
                                    <p class="text-muted mb-0"><?= lang('Hr.overviewThisPosition') ?></p>
                                </div>
                            </div>
                            <div class="ps-5">
                            <div class="job-summary">
    <?php if (!empty($job->job_summary)): ?>
        <?= html_entity_decode(strip_tags($job->job_summary)) ?>
    <?php else: ?>
        <p class="text-muted fst-italic"><?= lang('Hr.summaryNotProvided') ?></p>
    <?php endif; ?>
</div>


                            </div>
                        </div>

                        <!-- Responsibilities Section -->
                        <?php if (!empty($job->responsibilities)): ?>
                        <div class="col-12">
                            <div class="d-flex align-items-start mb-3">
                                <div class="bg-success bg-opacity-10 rounded p-2 me-3 mt-1">
                                    <i class="bi bi-list-check text-success fs-5"></i>
                                </div>
                                <div>
                                    <h3 class="h5 fw-bold mb-1"><?= lang('Hr.responsibilities') ?></h3>
                                    <p class="text-muted mb-0"><?= lang('Hr.keyDutiesTasks') ?></p>
                                </div>
                            </div>
                            <div class="ps-5">
                                <?= $job->responsibilities ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </x-admin-box>


            <!-- Qualifications Card -->
            <x-admin-box class="border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-warning bg-opacity-10 rounded p-2 me-3">
                            <i class="bi bi-award text-warning fs-5"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-0"><?= lang('Hr.qualificationsRequirements') ?></h3>
                    </div>

                <?php
$hasMinimum = !empty($job->minimum_qualifications);
$hasPreferred = !empty($job->preferred_qualifications);
$colClass = ($hasMinimum && $hasPreferred) ? 'col-12 col-md-6' : 'col-12';
?>

<div class="row g-4">
    <?php if ($hasMinimum): ?>
    <div class="<?= $colClass ?>">
        <div class="card border-warning border-2 h-100">
            <div class="card-header bg-warning bg-opacity-10 border-bottom border-warning border-opacity-25">
                <h4 class="h6 fw-bold text-warning mb-0">
                    <i class="bi bi-check-circle me-2"></i>
                    <?= lang('Hr.minimumQualifications') ?>
                </h4>
            </div>
            <div class="card-body">
                <?= $job->minimum_qualifications ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <?php if ($hasPreferred): ?>
    <div class="<?= $colClass ?>">
        <div class="card border-info border-2 h-100">
            <div class="card-header bg-info bg-opacity-10 border-bottom border-info border-opacity-25">
                <h4 class="h6 fw-bold text-info mb-0">
                    <i class="bi bi-star me-2"></i>
                    <?= lang('Hr.preferredQualifications') ?>
                </h4>
            </div>
            <div class="card-body">
                <?= $job->preferred_qualifications ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

                </div>
            </x-admin-box>
        </div>
    </div>

    <!-- Right Column - Sidebar -->
    <div class="col-12 col-lg-4">
        <div class="d-flex flex-column gap-4">
            <!-- Eligibility Status Card -->
            <x-admin-box class="border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-danger bg-opacity-10 rounded p-2 me-3">
                            <i class="bi bi-clipboard-check text-danger"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-0"><?= lang('Hr.eligibilityStatus') ?></h3>
                    </div>

                    <!-- Requirements List -->
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded-3 mb-2">
                            <span class="fw-medium"><?= lang('Hr.performanceRequirement') ?></span>
                            <span class="badge bg-<?= $performanceRequirement > 0 ? 'primary' : 'secondary' ?>">
                                <?= $performanceRequirement > 0 ? esc($performanceRequirement) . '%' : lang('Hr.notSet') ?>
                            </span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded-3">
                            <span class="fw-medium"><?= lang('Hr.yearsInPosition') ?></span>
                            <span class="badge bg-<?= $yearRequirement > 0 ? 'primary' : 'secondary' ?>">
                                <?= $yearRequirement > 0 ? esc($yearRequirement) . ' ' . lang('Hr.yearsSuffix') : lang('Hr.notSet') ?>
                            </span>
                        </div>
                    </div>

                    <!-- Your Status -->
                    <?php if ($canApply && ! is_null($employeeYears)): ?>
                    <div class="alert <?= $meetsYearRequirement === false ? 'alert-warning' : 'alert-success' ?> rounded-3 border-0">
                        <div class="d-flex align-items-start">
                            <i class="bi bi-<?= $meetsYearRequirement === false ? 'exclamation-triangle' : 'check-circle-fill' ?> me-2 mt-1"></i>
                            <div>
                                <strong><?= lang('Hr.yourCurrentStatus') ?></strong>
                                <div class="mt-1">
                                    <span class="fw-medium"><?= lang('Hr.tenureLabel') ?></span> <?= number_format($employeeYears, 2) ?> <?= lang('Hr.yearsSuffix') ?>
                                    <?php if (! is_null($meetsYearRequirement)): ?>
                                    <span class="badge bg-<?= $meetsYearRequirement ? 'success' : 'warning' ?> ms-2">
                                        <?= $meetsYearRequirement ? lang('Hr.eligible') : lang('Hr.reviewNeeded') ?>
                                    </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </x-admin-box>

            <!-- Quick Apply Card -->
            <x-admin-box class="border-0 bg-gradient-primary text-white shadow-lg">
                <div class="card-body p-4 text-center">
                    <div class="bg-white bg-opacity-20 rounded-circle p-3 d-inline-flex mb-3">
                        <i class="bi bi-rocket-takeoff fs-4"></i>
                    </div>
                    <h3 class="h5 fw-bold mb-2"><?= lang('Hr.readyToAdvance') ?></h3>
                    <p class="mb-4 opacity-75"><?= lang('Hr.careerJourneyCta') ?></p>
                    <?php
                        $statusClosed = ($job->status ?? '') === 'closed';
                        $dateClosed = ! empty($job->closing_date) && strtotime($job->closing_date) < strtotime(date('Y-m-d'));
                        $isClosed = $statusClosed || $dateClosed;
                    ?>
                    
                    <button
                        type="button"
                        class="btn btn-light rounded-pill px-4 py-2 fw-bold text-primary shadow-sm"
                        <?= $isClosed ? 'disabled' : '' ?>
                        <?= $isClosed ? 'aria-disabled="true"' : '' ?>
                        <?= $isClosed ? '' : 'hx-get="' . url_to('promotions-apply-modal', $hashId) . '"' ?>
                        <?= $isClosed ? '' : 'hx-target="#modals-container"' ?>
                        <?= $isClosed ? '' : 'hx-trigger="click"' ?>
                        <?= $isClosed ? '' : 'hx-swap="innerHTML"' ?>
                        <?= $isClosed ? '' : '_="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"' ?>
                    >
                        <i class="bi bi-send me-2"></i><?= lang('Hr.applyForPromotion') ?>
                    </button>

                    <?php if ($isClosed): ?>
                        <?php if ($statusClosed): ?>
                            <div class="mt-3 small opacity-75">This vacancy is closed.</div>
                        <?php else: ?>
                            <div class="mt-3 small opacity-75">The application period for this vacancy has ended.</div>
                        <?php endif; ?>
                    <?php endif; ?>
                    
                    <div class="mt-3 small opacity-75">
                        <i class="bi bi-shield-check me-1"></i>
                        <?= lang('Hr.applicationConfidential') ?>
                    </div>
                </div>
            </x-admin-box>

            <!-- Additional Details Card -->
            <x-admin-box class="border-0 shadow-sm">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-secondary bg-opacity-10 rounded p-2 me-3">
                            <i class="bi bi-info-square text-secondary"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-0"><?= lang('Hr.additionalDetails') ?></h3>
                    </div>
                    
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-0 border-bottom">
                            <span class="text-muted"><?= lang('Hr.jobType') ?></span>
                            <span class="fw-medium text-capitalize"><?= esc($job->job_type ?? 'internal') ?></span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-0 border-bottom">
                            <span class="text-muted"><?= lang('Hr.department') ?></span>
                            <span class="fw-medium text-end"><?= esc($departmentName ?? 'N/A') ?></span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-0 border-bottom">
                            <span class="text-muted"><?= lang('Hr.location') ?></span>
                            <span class="fw-medium text-end"><?= esc($job->registration_place ?? 'N/A') ?></span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-0">
                            <span class="text-muted">Posted Date</span>
                            <span class="fw-medium text-end"><?= !empty($job->created_at) ? date('M j, Y', strtotime($job->created_at)) : 'N/A' ?></span>
                        </div>
                    </div>
                </div>
            </x-admin-box>
        </div>
    </div>
</div>

<?php $this->endSection() ?>