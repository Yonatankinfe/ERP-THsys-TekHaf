<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css">
<?php
    use Andegna\DateTime as EthiopianDateTime;
    use Andegna\Constants;
?>


<?php

function toEthiopian($gregorianDate) {
    if (empty($gregorianDate)) return '';
    try {
        $greg = new \DateTime($gregorianDate);
        $eth  = new EthiopianDateTime($greg);
        return $eth->format('j F Y') . ' ዓ.ም.';   // e.g. "12 መጋቢት 2016 ዓ.ም."
    } catch (\Exception $e) {
        return '';
    }
}
?>


<x-page-head>
    <div class="row align-items-center">
        <div class="col">
            <a href="<?= site_url(ADMIN_AREA . '/hr/employees') ?>" class="back">
                ← <?= lang('Hr.employeeTitle') ?>
            </a>
        </div>

        <?php if (auth()->user()->can('employees.create')): ?>
            <div class="col-auto text-end">
                <a href="<?= $adminLink . 'edit/' . esc($employee->hash_id) ?>"
                class="btn btn-primary px-4 py-2 rounded-pill">
                    <?= lang('Hr.edit') ?>
                </a>
            </div>
        <?php endif ?>
    </div>
</x-page-head>


<?php
    $fullName = mb_strtoupper(esc($employee->first_name . ' ' . $employee->last_name . ' ' . $employee->grand_father_name));
    /** @var array $positionHistory */
    $positionHistory = $positionHistory ?? [];

    $currentAssignment = ! empty($positionHistory) ? end($positionHistory) : null;

    /** @var array $workExpPositionHistory */
    $workExpPositionHistory = $workExpPositionHistory ?? [];

    $jobTitleValue = $currentAssignment->position_title ?? ($employee->job_title ?? null);
    $jobTitle = esc($jobTitleValue ?? 'Job Title Not Set'); // Added job title
    $initials = !empty($employee->first_name) ? strtoupper(substr($employee->first_name, 0, 1) . substr($employee->father_name, 0, 1)) : 'N/A';

    function copyBtn(string $text, string $label = 'Copy')
    {
        $safe = esc($text);
        return '<button type="button" class="btn btn-sm btn-link text-muted p-0 ms-2 align-baseline"'
            . ' title="' . esc($label) . '" data-copy-text="' . $safe . '" onclick="copyToClipboardFromBtn(this)">' 
            . '<i data-lucide="copy" style="width:14px;"></i>'
            . '</button>';
    }
 ?>


<x-admin-box>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start">
        <div class="d-flex align-items-center">
            <?php if (!empty($employee->photo)): ?>
                <img src="<?= esc($employee->photo) ?>" alt="<?= $fullName ?>" 
                     class="rounded-circle me-3" style="width: 72px; height: 72px; object-fit: cover;">
            <?php else: ?>
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold bg-light text-secondary me-3 flex-shrink-0" 
                     style="width: 72px; height: 72px; font-size: 1.5rem;">
                    <?= $initials ?>
                </div>
            <?php endif; ?>

            <div class="flex-grow-1">
                <div class="d-flex align-items-center flex-wrap gap-1">
                    <h3 class="mb-0"><?= $fullName ?></h3>
                    <?= copyBtn($fullName, 'Copy full name') ?>
                </div>
                
                <div class="d-flex flex-wrap align-items-center text-muted small gap-3 mt-2">
                    <?php if (!empty($user->email)): ?>
                        <div class="d-flex align-items-center">
                            <i data-lucide="mail" class="me-2" style="width:14px;"></i>
                            <a href="mailto:<?= esc($user->email) ?>" class="text-muted text-decoration-none">
                                <?= esc($user->email) ?>
                            </a>
                            <?= copyBtn((string) $user->email, 'Copy email') ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($employee->cell_phone)): ?>
                        <div class="d-flex align-items-center">
                            <i data-lucide="phone" class="me-2" style="width:14px;"></i>
                            <a href="tel:+251<?= esc($employee->cell_phone) ?>" class="text-muted text-decoration-none">
                                +251 <?= esc($employee->cell_phone) ?>
                            </a>
                            <?= copyBtn('+251 ' . (string) $employee->cell_phone, 'Copy phone') ?>
                        </div>
                    <?php endif; ?>
                </div>        
                
                <div class="d-flex align-items-center">
                    <?php if ((!empty($employee->residual_region))||(!empty($employee->residual_city))||(!empty($employee->residual_woreda_kebele))||(!empty($employee->residual_home_number))): ?>
                      <i data-lucide="map-pin" class="me-2" style="width:14px;"></i>
                        <a class="pt-1 text-muted text-decoration-none">
                            <?php if (!empty($employee->residual_region)): ?>
                                <?= esc($employee->residual_region) ?>
                            <?php endif; ?>

                            <?php if (!empty($employee->residual_city)): ?>
                                , <?= esc($employee->residual_city) ?>
                            <?php endif; ?>

                            <?php if (!empty($employee->residual_woreda_kebele)): ?>
                                , <?= esc($employee->residual_woreda_kebele) ?>
                            <?php endif; ?>

                            <?php if (!empty($employee->residual_home_number)): ?>
                              , <?= lang('Hr.houseNo') ?>: <?= esc($employee->residual_home_number) ?>
                            <?php endif; ?>
                        </a>
                    <?php endif; ?>
                </div>

              <div class="col">
               <div class="col">
                    <span class="badge <?php echo $badgeClass; ?>">
                        <?php echo ucfirst($status); ?>
                    </span>
                    <?php if (!empty($probationMessage)): ?>
                        <?php echo $probationMessage; ?>
                    <?php endif; ?>
                </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-box>

<div class="row">
    <div class="col-md-6 pb-4">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="p-3 bg-primary-subtle text-primary rounded-circle me-4">
                    <i data-lucide="briefcase"></i>
                </div>
                <div>
                    <h4 class="fs-4 text-dark mb-0"><?= $jobTitle ?></h4>
                    <h5 class="text-muted mb-1 pt-1"><?= lang('Hr.jobTitle') ?></h5>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 pb-4">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="p-3 bg-success-subtle text-success rounded-circle me-4">
                    <i data-lucide="building-2"></i>
                </div>
                <div>
                    <h4 class="fs-4 text-dark mb-0"><?= esc($departments) ?> 
                    <h5 class="text-muted mb-1"><?= lang('Hr.department') ?></h5>
                </div>
            </div>
        </div>
    </div>
</div>

<x-admin-box>
    <div class="row g-4">
        <div class="col-12">
            <h3 class="fs-5 fw-semibold text-dark mb-3 border-bottom pb-2"><?= lang('Hr.personalInformation') ?></h3>
            <div class="row gy-3">

                <!-- Employee Code -->
                <div class="col-sm-3 profile-info-label"><?= lang('Hr.employeeCode') ?></div>
                <div class="col-sm-9">
                    <span><?= esc($employee->employee_code ?? '-') ?></span>
                    <?php if (! empty($employee->employee_code)): ?>
                        <?= copyBtn((string) $employee->employee_code, 'Copy employee code') ?>
                    <?php endif; ?>
                </div>


                
                <?php if (!empty($employee->date_of_birth) && $employee->date_of_birth !== '0000-00-00'): ?>
                    <div class="col-sm-3 profile-info-label"><?= lang('Hr.dateOfBirth') ?></div>
                    <div class="col-sm-9">
                        <?= esc($employee->date_of_birth) ?>
                        <?php $ethDOB = toEthiopian($employee->date_of_birth); ?>
                        <?php if ($ethDOB): ?>
                            <div class="mt-1 small">
                                <?= esc($ethDOB) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <!-- Hire Date (now directly below Date of Birth) -->
                <?php if (!empty($employee->hire_date) && $employee->hire_date !== '0000-00-00'): ?>
                    <div class="col-sm-3 profile-info-label"><?= lang('Hr.hireDate') ?></div>
                    <div class="col-sm-9">
                        <?= esc($employee->hire_date) ?>
                        <?php $ethHire = toEthiopian($employee->hire_date); ?>
                        <?php if ($ethHire): ?>
                            <div class="mt-1 small">
                                <?= esc($ethHire) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>



                <!-- Grade (using current assignment) -->
                <?php if (! empty($currentAssignment)): ?>
                    <?php
                        $gradeCode = $currentAssignment->grade_code ?? '';
                        $gradeName = $currentAssignment->grade_name ?? '';
                        $gradeText = trim($gradeCode . ' ' . $gradeName);
                    ?>
                    <?php if ($gradeText !== ''): ?>
                        <div class="col-sm-3 profile-info-label"><?= lang('Hr.Grade') ?></div>
                        <div class="col-sm-9"><?= esc($gradeText) ?></div>
                    <?php endif; ?>
                <?php endif; ?>

                <!-- Supervisor Name -->
                <?php if (!empty($employee->supervisor)): ?>
                    <div class="col-sm-3 profile-info-label"><?= lang('Hr.supervisor') ?></div>
                    <div class="col-sm-9">
                        <?= esc($employee->supervisor) ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($employee->supervisor_id)): ?>
                    <div class="col-sm-3 profile-info-label"><?= lang('Hr.supervisorId') ?></div>
                    <div class="col-sm-9">
                        <?php if (!empty($employee->supervisor_id)): ?>
                            <?= esc(ucfirst($supervisor)) ?>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($employee->gender)): ?>
                    <div class="col-sm-3 profile-info-label"><?= lang('Hr.gender') ?></div>
                    <div class="col-sm-9"><?= esc(ucfirst($employee->gender)) ?></div>
                <?php endif; ?>

                <?php if (!empty($employee->marital_status)): ?>
                    <div class="col-sm-3 profile-info-label"><?= lang('Hr.maritalStatus') ?></div>
                    <div class="col-sm-9"><?= esc(ucfirst($employee->marital_status)) ?></div>
                <?php endif; ?>

                <?php if (!empty($employee->nationality)): ?>
                    <div class="col-sm-3 profile-info-label"><?= lang('Hr.nationality') ?></div>
                    <div class="col-sm-9"><?= esc(ucfirst($employee->nationality)) ?></div>
                <?php endif; ?>

                <?php if (!empty($employee->national_id_number)): ?>
                    <div class="col-sm-3 profile-info-label"><?= lang('Hr.nationalId') ?></div>
                    <div class="col-sm-9"><?= esc($employee->national_id_number) ?></div>
                <?php endif; ?>

                <?php if (!empty($employee->physical_status)): ?>
                    <div class="col-sm-3 profile-info-label"><?= lang('Hr.physicalStatus') ?></div>
                    <div class="col-sm-9"><?= esc(ucfirst($employee->physical_status)) ?></div>
                <?php endif; ?>

            </div>
        </div>

        <!-- Tab Navigation -->
            <ul class="nav nav-underline mb-4 p-2" id="myTab" role="tablist">
              <li class="nav-item" role="presentation">
                <button class="nav-link active text-dark fw-semibold" id="contact-tab" data-bs-toggle="tab" 
                  data-bs-target="#contact-tab-pane" type="button" role="tab" aria-controls="contact-tab-pane" aria-selected="true">
                  <i data-lucide="phone" class="me-1 text-secondary" style="width:16px;"></i> <?= lang('Hr.contactDetails') ?>
                </button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link text-secondary fw-medium" id="employment-tab" data-bs-toggle="tab" 
                  data-bs-target="#employment-tab-pane" type="button" role="tab" aria-controls="employment-tab-pane" aria-selected="false">
                  <i data-lucide="briefcase" class="me-1 text-muted" style="width:16px;"></i><?= lang('Hr.employmentSalary') ?> 
                </button>
              </li>
              <li class="nav-item" role="presentation">
                <button class="nav-link text-muted" id="additional-tab" data-bs-toggle="tab" 
                  data-bs-target="#additional-tab-pane" type="button" role="tab" aria-controls="additional-tab-pane" aria-selected="false">
                  <i data-lucide="info" class="me-1 text-muted" style="width:16px;"></i> <?= lang('Hr.additionalInformation') ?>
                </button>
              </li>
            </ul>


                <!-- Tab Content -->
                <div class="tab-content" id="myTabContent">

                    <!-- Contact Details Pane -->
                <div class="tab-pane fade show active" id="contact-tab-pane" role="tabpanel" aria-labelledby="contact-tab" tabindex="0">
                    <div class="row g-4 details-list">

                    <div class="col-md-6">
                        <h4 class="fs-6 fw-bold d-flex align-items-center mb-3 text-dark">
                            <i data-lucide="file-badge-2" class="me-2 text-info" style="width:18px;"></i>
                            <?= lang('Hr.officialInformation') ?>
                        </h4>
                        <dl class="row">
                            <?php if (!empty($employee->company_id_number)): ?>
                                <dt class="col-sm-5"><?= lang('Hr.companyId') ?></dt>
                                <dd class="col-sm-7"><?= esc($employee->company_id_number) ?></dd>
                            <?php endif; ?>

                            <?php if (!empty($employee->file_number)): ?>
                                <dt class="col-sm-5"><?= lang('Hr.fileNumber') ?></dt>
                                <dd class="col-sm-7"><?= esc($employee->file_number) ?></dd>
                            <?php endif; ?>

                            <?php if (!empty($employee->contract_working_days)): ?>
                                <dt class="col-sm-5"><?= lang('Hr.workingDays') ?></dt>
                                <dd class="col-sm-7"><?= esc($employee->contract_working_days) ?></dd>
                            <?php endif; ?>

                            <?php if (isset($employee->pension_rule_code)): ?>
                            <dt class="col-sm-5"><?= lang('Hr.underPension') ?></dt>
                            <dd class="col-sm-7">
                                <?php
                                // Check if pension_rule_code has meaningful value (not empty, not null, not whitespace only)
                                $has_pension = !empty(trim($employee->pension_rule_code ?? ''));
                                ?>
                                
                                <?php if ($has_pension): ?>
                                    <span class="badge fs-base bg-success-subtle text-success-emphasis rounded-pill">
                                        <i data-lucide="check" class="me-1" style="width:1em;"></i> <?= lang('Hr.yes') ?>
                                    </span>
                                <?php else: ?>
                                    <span class="badge fs-base bg-danger-subtle text-secondary-emphasis rounded-pill">
                                        <i data-lucide="x" class="me-1" style="width:1em;"></i> <?= lang('Hr.no') ?>
                                    </span>
                                <?php endif; ?>
                            </dd>
                        <?php endif; ?>
                        </dl>
                    </div>

                    <div class="col-md-6">
                        <h4 class="fs-6 fw-bold d-flex align-items-center mb-3 text-dark">
                            <i data-lucide="contact-2" class="me-2 text-success" style="width:18px;"></i>
                            <?= lang('Hr.contactDetails') ?>
                        </h4>
                        <dl class="row">
                            <?php if (!empty($employee->telephone_number)): ?>
                                <dt class="col-sm-5"><?= lang('Hr.telephone') ?></dt>
                                <dd class="col-sm-7">+251 <?= esc($employee->telephone_number) ?></dd>
                            <?php endif; ?>


                            <?php if (!empty($employee->secondary_email)): ?>
                                <dt class="col-sm-5"><?= lang('Hr.secondaryEmail') ?></dt>
                                <dd class="col-sm-7"><?= esc($employee->secondary_email) ?></dd>
                            <?php endif; ?>

                            <?php if (!empty($employee->postal_address)): ?>
                                <dt class="col-sm-5"><?= lang('Hr.postalAddress') ?></dt>
                                <dd class="col-sm-7"><?= esc($employee->postal_address) ?></dd>
                            <?php endif; ?>
                            
                            <?php if (!empty($branches)): ?>
                                <dt class="col-sm-5"><?= lang('Hr.branch') ?></dt>
                                <dd class="col-sm-7"><?= esc($branches) ?></dd>
                            <?php endif; ?>

                            <?php 
                                // Cleanly combine place of birth fields
                                $placeOfBirth = implode(', ', array_filter([
                                    $employee->place_of_birth_city ?? null,
                                    $employee->place_of_birth_region ?? null,
                                    $employee->place_of_birth_woreda_kebele ?? null
                                ]));
                            ?>
                            <?php if (!empty($placeOfBirth)): ?>
                                <dt class="col-sm-5"><?= lang('Hr.placeOfBirth') ?></dt>
                                <dd class="col-sm-7"><?= esc($placeOfBirth) ?></dd>
                            <?php endif; ?>
                        </dl>
                    </div>
                </div>
                </div>

                    <!-- Employment & Salary Pane -->
                    <div class="tab-pane fade" id="employment-tab-pane" role="tabpanel" aria-labelledby="employment-tab" tabindex="0">
                        <div class="row g-4">
                            <div class="col-lg-6">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-header bg-transparent border-0 pb-0">
                                        <h4 class="fs-6 fw-bold d-flex align-items-center mb-0 text-dark">
                                            <i data-lucide="briefcase" class="me-2 text-primary" style="width:18px;"></i>
                                            <?= lang('Hr.employmentDetails') ?>
                                        </h4>
                                    </div>
                                    <div class="card-body pt-3">
                                        <dl class="row mb-0">
                                    <dt class="col-sm-5"><?= lang('Hr.employeeCode') ?></dt>
                                    <dd class="col-sm-7"><?= esc($employee->employee_code ?? '-') ?></dd>
                                    <!-- pension id number -->
                                    <?php if (!empty($employee->pension_id_number)): ?>
                                        <dt class="col-sm-5"><?= lang('Hr.pensionIdNumber') ?></dt>
                                        <dd class="col-sm-7"><?= esc($employee->pension_id_number) ?></dd>
                                    <?php endif; ?>
                                    
                                    <dt class="col-sm-5"><?= lang('Hr.hireDate') ?></dt>
                                    <dd class="col-sm-7">
                                        <?php if (!empty($employee->hire_date) && $employee->hire_date !== '0000-00-00'): ?>
                                            <?= esc($employee->hire_date) ?>
                                            <?php $ethHire = toEthiopian($employee->hire_date); ?>
                                            <?php if ($ethHire): ?>
                                                <div class="mt-1 small">
                                                    <?= esc($ethHire) ?>
                                                </div>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </dd>
                                    
                                    <?php if (!empty($employee->job_code) || !empty($employee->grade)): ?>
                                        <dt class="col-sm-5"><?= lang('Hr.jobCodeGrade') ?></dt>
                                        <dd class="col-sm-7">
                                            <?php if (!empty($employee->job_code)): ?>
                                                <?= esc($employee->job_code) ?>
                                            <?php endif; ?>

                                            <?php if (!empty($employee->grade)): ?>
                                                <?php if (!empty($employee->job_code)): ?> / <?php endif; ?>
                                                <?= esc($employee->grade) ?>
                                            <?php endif; ?>
                                        </dd>
                                    <?php endif; ?>

                                    <?php if (! empty($currentAssignment)): ?>
                                        <?php
                                            $gradeCode = $currentAssignment->grade_code ?? '';
                                            $gradeName = $currentAssignment->grade_name ?? '';
                                            $gradeText = trim($gradeCode . ' ' . $gradeName);
                                        ?>

                                        <?php if ($gradeText !== ''): ?>
                                            <dt class="col-sm-5"><?= lang('Hr.Grade') ?></dt>
                                            <dd class="col-sm-7"><?= esc($gradeText) ?></dd>
                                        <?php endif; ?>

                                        <?php if (! empty($currentAssignment->level_number)): ?>
                                            <dt class="col-sm-5"><?= lang('Hr.Level') ?></dt>
                                            <dd class="col-sm-7"><?= esc('Level ' . $currentAssignment->level_number) ?></dd>
                                        <?php endif; ?>
                                    <?php endif; ?>

                                    <?php if (!empty($employee->supervisor)): ?>
                                        <dt class="col-sm-5"><?= lang('Hr.supervisor') ?></dt>
                                        <dd class="col-sm-7">
                                            <?= esc($employee->supervisor) ?>
                                        </dd>
                                    <?php endif; ?>

                                    <?php if (!empty($employee->supervisor_id)): ?>
                                        <dt class="col-sm-5"><?= lang('Hr.supervisorId') ?></dt>
                                        <dd class="col-sm-7">
                                            <?php if (!empty($employee->supervisor_id)): ?>
                                                <?= esc(ucfirst($supervisor)) ?>
                                            <?php endif; ?>
                                        </dd>
                                    <?php endif; ?>

                                    <?php if (!empty($employee->orientation) || !empty($employee->induction)): ?>
                                        <dt class="col-sm-5"><?= lang('Hr.orientationInduction') ?></dt>
                                        <dd class="col-sm-7">
                                            <?php if (!empty($employee->orientation)): ?>
                                                <?= esc(ucfirst($employee->orientation)) ?>
                                            <?php endif; ?>

                                            <?php if (!empty($employee->induction)): ?>
                                                <?php if (!empty($employee->orientation)): ?> / <?php endif; ?>
                                                <?= esc(ucfirst($employee->induction)) ?>
                                            <?php endif; ?>
                                        </dd>
                                    <?php endif; ?>
                                </dl>
                            </div>
                            </div>

                            </div>
                            <div class="col-lg-6">
                                <div class="card border-0 shadow-sm h-100">
                                    <div class="card-header bg-transparent border-0 pb-0">
                                        <h4 class="fs-6 fw-bold d-flex align-items-center mb-0 text-dark">
                                            <i data-lucide="banknote" class="me-2 text-success" style="width:18px;"></i>
                                            <?= lang('Hr.salary') ?>
                                        </h4>
                                    </div>
                                    <div class="card-body pt-3">
                                        <dl class="row mb-0">
                                    <?php if (!empty($employee->basic_salary)): ?>
                                        <dt class="col-sm-5"><?= lang('Hr.basicSalary') ?></dt>
                                        <dd class="col-sm-7">
                                            <?= number_format($employee->basic_salary, 2) ?> ETB
                                            <?= copyBtn((string) number_format((float) $employee->basic_salary, 2), 'Copy basic salary') ?>
                                        </dd>
                                    <?php endif; ?>


                                    <?php if (!empty($employee->tin_number)): ?>
                                        <dt class="col-sm-5"><?= lang('Hr.tinNumber') ?></dt>
                                        <dd class="col-sm-7"><?= esc($employee->tin_number) ?></dd>
                                    <?php endif; ?>
                                        </dl>
                                    </div>
                                </div>

                            </div>
                            <div class="col-lg-12">
                                <?php $employeeBanks = $employeeBanks ?? []; ?>
                                <div class="card border-0 shadow-sm">
                                    <div class="card-header bg-transparent border-0 pb-0">
                                        <h4 class="fs-6 fw-bold d-flex align-items-center mb-0 text-dark">
                                            <i data-lucide="landmark" class="me-2 text-primary" style="width:18px;"></i>
                                            <?= lang('Hr.bank') ?>
                                        </h4>
                                    </div>
                                    <div class="card-body pt-3">
                                        <div class="table-responsive">
                                            <table class="table table-hover align-middle table-sm mb-0">
                                                <thead>
                                                    <tr>
                                                        <th class="px-3 py-2"><?= lang('Hr.bank') ?></th>
                                                        <th class="px-3 py-2"><?= lang('Hr.accountNumber') ?></th>
                                                        <th class="px-3 py-2"><?= lang('Hr.primaryAccount') ?></th>
                                                        <th class="px-3 py-2"><?= lang('Hr.status') ?></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if (empty($employeeBanks)): ?>
                                                        <tr>
                                                            <td colspan="4" class="text-center text-muted py-4"><?= lang('Hr.noBankAccountsAddedYet') ?></td>
                                                        </tr>
                                                    <?php else: ?>
                                                        <?php foreach ($employeeBanks as $bankAccount): ?>
                                                            <?php
                                                                $bankName = $bankAccount['name'] ?? $bankAccount->name ?? '-';
                                                                $accountNumber = $bankAccount['account_number'] ?? $bankAccount->account_number ?? '-';
                                                                $isPrimary = $bankAccount['is_primary'] ?? $bankAccount->is_primary ?? 0;
                                                                $statusValue = $bankAccount['status'] ?? $bankAccount->status ?? '-';

                                                                $statusBadgeClass = 'bg-secondary-subtle text-secondary-emphasis';
                                                                if (strtolower((string) $statusValue) === 'active') {
                                                                    $statusBadgeClass = 'bg-success-subtle text-success-emphasis';
                                                                } elseif (strtolower((string) $statusValue) === 'inactive') {
                                                                    $statusBadgeClass = 'bg-warning-subtle text-warning-emphasis';
                                                                }
                                                            ?>
                                                            <tr>
                                                                <td class="px-3 py-2 fw-medium"><?= esc($bankName) ?></td>
                                                                <td class="px-3 py-2">
                                                                    <code class="mb-0"><?= esc($accountNumber) ?></code>
                                                                    <?php if ($accountNumber !== '-' && trim((string) $accountNumber) !== ''): ?>
                                                                        <?= copyBtn((string) $accountNumber, 'Copy account number') ?>
                                                                    <?php endif; ?>
                                                                </td>
                                                                <td class="px-3 py-2">
                                                                    <?php if ((string) $isPrimary === '1'): ?>
                                                                        <span class="badge bg-primary-subtle text-primary-emphasis rounded-pill"><?= lang('Hr.yes') ?></span>
                                                                    <?php else: ?>
                                                                        <span class="badge bg-light text-dark border rounded-pill"><?= lang('Hr.no') ?></span>
                                                                    <?php endif; ?>
                                                                </td>
                                                                <td class="px-3 py-2">
                                                                    <span class="badge <?= esc($statusBadgeClass) ?> rounded-pill"><?= esc($statusValue) ?></span>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            <div class="col-lg-12">
                                <?php $employeeBenefits = $employeeBenefits ?? []; ?>
                                <div class="card border-0 shadow-sm">
                                    <div class="card-header bg-transparent border-0 pb-0">
                                        <h4 class="fs-6 fw-bold d-flex align-items-center mb-0 text-dark">
                                            <i data-lucide="gift" class="me-2 text-success" style="width:18px;"></i>
                                            <?= lang('Hr.benefit') ?>
                                        </h4>
                                    </div>
                                    <div class="card-body pt-3">
                                        <div class="table-responsive">
                                            <table class="table table-hover align-middle table-sm mb-0">
                                                <thead>
                                                    <tr>
                                                        <th class="px-3 py-2"><?= lang('Hr.benefit') ?></th>
                                                        <th class="px-3 py-2"><?= lang('Hr.amount') ?></th>
                                                        <th class="px-3 py-2"><?= lang('Hr.effectiveDate') ?></th>
                                                        <th class="px-3 py-2"><?= lang('Hr.endDate') ?></th>
                                                        <th class="px-3 py-2"><?= lang('Hr.status') ?></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if (empty($employeeBenefits)): ?>
                                                        <tr>
                                                            <td colspan="5" class="text-center text-muted py-4"><?= lang('Hr.noBenefitsAssignedYet') ?></td>
                                                        </tr>
                                                    <?php else: ?>
                                                        <?php foreach ($employeeBenefits as $benefit): ?>
                                                            <?php
                                                                $benefitName = $benefit['benefit_name'] ?? $benefit['name'] ?? $benefit->benefit_name ?? $benefit->name ?? '-';
                                                                $amountValue = $benefit['benefit_type_amount'] ?? $benefit->benefit_type_amount ?? null;
                                                                $effectiveDate = $benefit['effective_date'] ?? $benefit->effective_date ?? '-';
                                                                $endDate = $benefit['end_date'] ?? $benefit->end_date ?? '-';
                                                                $statusValue = $benefit['status'] ?? $benefit->status ?? '-';

                                                                $statusBadgeClass = 'bg-secondary-subtle text-secondary-emphasis';
                                                                if (strtolower((string) $statusValue) === 'active') {
                                                                    $statusBadgeClass = 'bg-success-subtle text-success-emphasis';
                                                                } elseif (strtolower((string) $statusValue) === 'inactive') {
                                                                    $statusBadgeClass = 'bg-warning-subtle text-warning-emphasis';
                                                                }
                                                            ?>
                                                            <tr>
                                                                <td class="px-3 py-2 fw-medium"><?= esc($benefitName) ?></td>
                                                                <td class="px-3 py-2">
                                                                    <?php if ($amountValue !== null && $amountValue !== ''): ?>
                                                                        <?= number_format((float) $amountValue, 2) ?>
                                                                    <?php else: ?>
                                                                        <span class="text-muted">-</span>
                                                                    <?php endif; ?>
                                                                </td>
                                                                <td class="px-3 py-2"><?= esc($effectiveDate) ?></td>
                                                                <td class="px-3 py-2">
                                                                    <?php if (! empty($endDate) && $endDate !== '0000-00-00'): ?>
                                                                        <?= esc($endDate) ?>
                                                                    <?php else: ?>
                                                                        <span class="text-muted">-</span>
                                                                    <?php endif; ?>
                                                                </td>
                                                                <td class="px-3 py-2">
                                                                    <span class="badge <?= esc($statusBadgeClass) ?> rounded-pill"><?= esc($statusValue) ?></span>
                                                                </td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    <?php endif; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Information Pane -->
                    <div class="tab-pane fade" id="additional-tab-pane" role="tabpanel" aria-labelledby="additional-tab" tabindex="0">
                        <div class="row">
                            <div class="col-md-6">
                                <h4 class="fs-6 fw-bold d-flex align-items-center mb-3 text-dark">
                                    <i data-lucide="heart" class="me-2 text-danger" style="width:18px;"></i>
                                    <?= lang('Hr.spouseDetails') ?>
                                </h4>
                               <dl class="details-list">
                                <?php if (!empty($employee->spouse_first_name) || !empty($employee->spouse_middle_name) || !empty($employee->spouse_last_name)): ?>
                                    <dt><?= lang('Hr.fullName') ?></dt>
                                    <dd>
                                        <?= esc($employee->spouse_first_name ?? '') ?>
                                        <?= esc($employee->spouse_middle_name ?? '') ?>
                                        <?= esc($employee->spouse_last_name ?? '') ?>
                                    </dd>
                                <?php endif; ?>

                                <?php if (!empty($employee->spouse_telephone_number)): ?>
                                    <dt class="mt-2"><?= lang('Hr.phoneNumber') ?></dt>
                                    <dd><?= esc($employee->spouse_telephone_number) ?></dd>
                                <?php endif; ?>

                                <?php if (!empty($employee->spouse_pobox)): ?>
                                    <dt class="mt-2"><?= lang('Hr.p.o.Box') ?></dt>
                                    <dd> <?= esc($employee->spouse_pobox) ?></dd>
                                <?php endif; ?>

                                <?php if (!empty($employee->spouse_city) || !empty($employee->spouse_woreda_kebele) || !empty($employee->spouse_home_number) || !empty($employee->spouse_pobox)): ?>
                                    <dt class="mt-2"><?= lang('Hr.address') ?></dt>
                                    <dd>
                                        <?php if (!empty($employee->spouse_city)): ?>
                                            <?= esc($employee->spouse_city) ?>
                                        <?php endif; ?>

                                        <?php if (!empty($employee->spouse_woreda_kebele)): ?>
                                            , <?= lang('Hr.woreda/kebele')?>: <?= esc($employee->spouse_woreda_kebele) ?>
                                        <?php endif; ?>

                                        <?php if (!empty($employee->spouse_home_number)): ?>
                                            , <?= lang('Hr.houseNo')?>: <?= esc($employee->spouse_home_number) ?>
                                        <?php endif; ?>

                                        
                                    </dd>
                                <?php endif; ?>
                            </dl>

                            </div>
                            <div class="col-md-6 mt-4 mt-md-0">
                                <h4 class="fs-6 fw-bold d-flex align-items-center mb-3 text-dark">
                                    <i data-lucide="shield" class="me-2 text-info" style="width:18px;"></i>
                                    <?= lang('Hr.emergencyContact') ?>
                                </h4>
                              <dl class="details-list">
                                <?php if (!empty($employee->incident_ref_first_name) || !empty($employee->incident_ref_middle_name) || !empty($employee->incident_ref_last_name)): ?>
                                    <dt><?= lang('Hr.emergencyFullName') ?></dt>
                                    <dd>
                                        <?= esc($employee->incident_ref_first_name ?? '') ?> 
                                        <?= esc($employee->incident_ref_middle_name ?? '') ?> 
                                        <?= esc($employee->incident_ref_last_name ?? '') ?>
                                    </dd>
                                <?php endif; ?>

                                <?php if (!empty($employee->incident_ref_telephone_number)): ?>
                                    <dt class="mt-2"><?= lang('Hr.emergencyPhoneNumber') ?></dt>
                                    <dd><?= esc($employee->incident_ref_telephone_number) ?></dd>
                                <?php endif; ?>
                                
                                <?php if (!empty($employee->incident_ref_pobox)): ?>
                                    <dt class="mt-2"><?= lang('Hr.emergencyPobox') ?></dt>
                                    <dd><?= esc($employee->incident_ref_pobox) ?></dd>
                                <?php endif; ?>

                                <?php if (!empty($employee->incident_ref_city) || !empty($employee->incident_ref_woreda_kebele) || !empty($employee->incident_ref_home_number)): ?>
                                    <dt class="mt-2"><?= lang('Hr.address') ?></dt>
                                    <?php if (!empty($employee->incident_ref_city)): ?>
                                        <?= esc($employee->incident_ref_city) ?>
                                    <?php endif; ?>

                                    <?php if (!empty($employee->incident_ref_woreda_kebele)): ?>
                                        , <?= lang('Hr.woreda/kebele')?>: <?= esc($employee->incident_ref_woreda_kebele) ?>
                                    <?php endif; ?>

                                    <?php if (!empty($employee->incident_ref_home_number)): ?>
                                        , <?= lang('Hr.houseNo')?>: <?= esc($employee->incident_ref_home_number) ?>
                                    <?php endif; ?>
                                <?php endif; ?>
                              
                            </dl>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
</x-admin-box>

<x-admin-box>
  <div class="col-12">
    <div class="col d-flex justify-content-between align-items-center pb-3">
        <h3 class="fs-5 fw-semibold text-dark mt-4 mb-3 pb-2"><?= lang('Hr.workExperience') ?></h3>        
        
    </div>
    <?php if (!empty($workExperiencesEmployee)): ?>
        <?php foreach ($workExperiencesEmployee as $experience): ?>
            <div class="row align-items-start g-3 py-3 rounded hover-bg-light">
                <!-- Icon Column -->
                <div class="col-auto text-primary">
                   <i data-lucide="briefcase"></i>
                </div>
                <!-- Description Column -->
                <div class="col">
                    <h4 class="fs-6 fw-bold mb-1"><?= esc($experience->job_title) ?></h4>
                    <p class="text-muted mb-1"><?= esc($experience->company) ?></p>
                    <small class="text-muted">
                        <?= $experience->start_date ? date('M Y', strtotime($experience->start_date)) : 'Unknown' ?> 
                        - 
                        <?= $experience->end_date ? date('M Y', strtotime($experience->end_date)) : 'Present' ?>
                    </small>
                </div>
            </div>
            
        <?php endforeach; ?>
       
    <?php else: ?>
        <div class="text-muted">No work experience available</div>
    <?php endif; ?>
</div>

<div class="col-12">
    <h3 class="fs-5 fw-semibold text-dark mt-4 mb-3  pb-2"><?= lang('Hr.education') ?></h3>
    <?php if (!empty($educationHistory)): ?>
        <?php foreach ($educationHistory as $education): ?>
            <div class="row align-items-start g-3 py-3 rounded hover-bg-light">
                <!-- Icon Column -->
                <div class="col-auto text-primary">
                    <i data-lucide="graduation-cap"></i>
                </div>
                <!-- Description Column -->
                <div class="col">
                    <h4 class="fs-6 fw-bold mb-1"><?= esc(ucwords(str_replace('_', ' ', $education->degree_name))) ?></h4>
                    <p class="text-muted mb-1"><?= esc($education->field_of_study) ?></p>
                    <p class="text-muted mb-1"><?= esc($education->institution) ?></p>
                    <small class="text-muted">
                        <?= $education->start_date ? date('M Y', strtotime($education->start_date)) : 'Unknown' ?> 
                        - 
                        <?= $education->end_date ? date('M Y', strtotime($education->end_date)) : 'Present' ?>
                        <?= isset($education->cgpa) ? ' | CGPA: ' . esc($education->cgpa) : '' ?>
                    </small>
                
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="text-muted">No education history available</div>
    <?php endif; ?>
</div>                                                   
</x-admin-box>

<div class="row">
    <div class="col-12 pb-4">
        <div class="card h-100">
            <div class="card-body">
                <h4 class="fs-6 fw-bold d-flex align-items-center mb-3 text-dark">
                    <i data-lucide="history" class="me-2 text-info" style="width:18px;"></i>
                    <span><?= lang('Hr.positionHistory')?></span>
                </h4>

                <?php
                    $isTerminated = (($employee->employment_status ?? null) === 'terminated');
                    $terminatedDate = $employee->terminated_date ?? null;
                ?>

                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="px-3 py-2"><?= lang('Hr.position')?></th>
                                <th class="px-3 py-2"><?= lang('Hr.grade')?></th>
                                <th class="px-3 py-2"><?= lang('Hr.level')?></th>
                                <th class="px-3 py-2"><?= lang('Hr.salary')?></th>
                                <th cla]ss="px-3 py-2"><?= lang('Hr.period')?></th>
                                <th class="px-3 py-2"><?= lang('Hr.reason')?></th>
                                <th class="px-3 py-2">Changed By</th>
                                <th class="px-3 py-2">Changed At</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($positionHistory as $assignment): ?>
                                <tr>
                                    <td class="px-3 py-2">
                                        <?= esc($assignment->position_title ?? 'N/A') ?>
                                    </td>
                                    <td class="px-3 py-2">
                                        <?php
                                            $gradeCode = $assignment->grade_code ?? '';
                                            $gradeName = $assignment->grade_name ?? '';
                                            $gradeText = trim($gradeCode . ' ' . $gradeName);
                                        ?>
                                        <?= esc($gradeText ?: 'N/A') ?>
                                    </td>
                                    <td class="px-3 py-2">
                                        <?= esc(isset($assignment->level_number) ? 'Level ' . $assignment->level_number : 'N/A') ?>
                                    </td>
                                    <td class="px-3 py-2">
                                        <?= esc(number_format((float) ($assignment->salary ?? 0), 2)) ?>
                                    </td>
                                    <td class="px-3 py-2">
                                        <?php
                                            $start = $assignment->start_date ?? '';
                                            $endRaw = $assignment->end_date ?? null;
                                            if (empty($endRaw) && $isTerminated && ! empty($terminatedDate)) {
                                                $end = $terminatedDate;
                                            } else {
                                                $end = $endRaw ?? 'Current';
                                            }
                                        ?>
                                        <?= esc(trim($start . ' - ' . $end)) ?>
                                    </td>
                                    <td class="px-3 py-2">
                                        <?= esc($assignment->reason ?? '-') ?>
                                    </td>
                                    <td class="px-3 py-2">
                                        <?php
                                            $changedByUsers = $changedByUsers ?? [];
                                            $changedById = $assignment->changed_by ?? null;
                                            $changedByName = '-';
                                            if ($changedById !== null && $changedById !== '' && is_numeric($changedById)) {
                                                $changedByName = $changedByUsers[(int) $changedById] ?? '-';
                                            }
                                        ?>
                                        <?= esc($changedByName) ?>
                                    </td>
                                    <td class="px-3 py-2">
                                        <?php
                                            $changedAtRaw = $assignment->changed_at ?? null;
                                            $changedAt = ! empty($changedAtRaw) ? date('Y-m-d H:i', strtotime($changedAtRaw)) : '-';
                                        ?>
                                        <?= esc($changedAt) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>


<x-admin-box>
    <div class="col-12">
        <!-- Section Header -->
        <div class="col d-flex justify-content-between align-items-center pb-3">
            <h3 class="fs-5 fw-semibold text-dark mt-4 mb-3 border-bottom pb-2"><?= lang('Hr.attachments') ?></h3>
        </div>

        <!-- Police Certificate Display -->
        <?php if (!empty($policeDocument)): ?>
            <div class="row align-items-start g-3 py-3 rounded hover-bg-light">
                <div class="col-auto text-primary">
                    <i data-lucide="paperclip"></i>
                </div>
                <div class="col d-flex justify-content-between align-items-start">
                    <div>
                        <h4 class="fs-6 fw-bold mb-1"><?= esc(ucfirst(str_replace('_', ' ', $policeDocument->document_type))) ?></h4>
                        <p class="text-muted mb-1"><?= esc($policeDocument->document_number) ?: 'No document number' ?></p>
                        <small class="text-muted">
                            <?= lang('Hr.uploadedAt') ?>: <?= $policeDocument->uploaded_at ? date('M d, Y', strtotime($policeDocument->uploaded_at)) : 'Unknown' ?>
                        </small>
                    </div>
                    <?php if (!empty($policeDocument->path)): ?>
                        <?php
                            $policePath = str_replace('\\', '/', (string) $policeDocument->path);
                            if (strpos($policePath, 'public/') === 0) {
                                $policePath = substr($policePath, strlen('public/'));
                            }
                        ?>
                        <div class="ms-3 mt-1">
                            <a href="<?= base_url(ltrim($policePath, '/')) ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill d-inline-flex align-items-center gap-1">
                                <i data-lucide="eye" style="width:14px;"></i>
                                <span><?= lang('Hr.view') ?></span>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="row align-items-start g-3 py-3 rounded hover-bg-light">
                <div class="col-auto text-primary">
                    <i data-lucide="paperclip"></i>
                </div>
                <div class="col">
                    <div class="text-muted">No police certificate available</div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Medical Certificate Display -->
        <?php if (!empty($medicalDocument)): ?>
            <div class="row align-items-start g-3 py-3 rounded hover-bg-light">
                <div class="col-auto text-primary">
                    <i data-lucide="paperclip"></i>
                </div>
                <div class="col d-flex justify-content-between align-items-start">
                    <div>
                        <h4 class="fs-6 fw-bold mb-1"><?= esc(ucfirst(str_replace('_', ' ', $medicalDocument->document_type))) ?></h4>
                        <p class="text-muted mb-1"><?= esc($medicalDocument->document_number) ?: 'No document number' ?></p>
                        <small class="text-muted">
                            <?= lang('Hr.uploadedAt') ?>: <?= $medicalDocument->uploaded_at ? date('M d, Y', strtotime($medicalDocument->uploaded_at)) : 'Unknown' ?>
                        </small>
                    </div>
                    <?php if (!empty($medicalDocument->path)): ?>
                        <?php
                            $medicalPath = str_replace('\\', '/', (string) $medicalDocument->path);
                            if (strpos($medicalPath, 'public/') === 0) {
                                $medicalPath = substr($medicalPath, strlen('public/'));
                            }
                        ?>
                        <div class="ms-3 mt-1">
                            <a href="<?= base_url(ltrim($medicalPath, '/')) ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill d-inline-flex align-items-center gap-1">
                                <i data-lucide="eye" style="width:14px;"></i>
                                <span><?= lang('Hr.view') ?></span>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="row align-items-start g-3 py-3 rounded hover-bg-light">
                <div class="col-auto text-primary">
                    <i data-lucide="paperclip"></i>
                </div>
                <div class="col">
                    <div class="text-muted">No medical certificate available</div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Personal Guarantor Display -->
        <?php if (!empty($personalGuarantorDocument)): ?>
            <div class="row align-items-start g-3 py-3 rounded hover-bg-light">
                <div class="col-auto text-primary">
                    <i data-lucide="paperclip"></i>
                </div>
                <div class="col d-flex justify-content-between align-items-start">
                    <div>
                        <h4 class="fs-6 fw-bold mb-1"><?= esc(ucfirst(str_replace('_', ' ', $personalGuarantorDocument->document_type))) ?></h4>
                        <p class="text-muted mb-1"><?= esc($personalGuarantorDocument->document_number) ?: 'No document number' ?></p>
                        <small class="text-muted">
                            <?= lang('Hr.uploadedAt') ?>: <?= $personalGuarantorDocument->uploaded_at ? date('M d, Y', strtotime($personalGuarantorDocument->uploaded_at)) : 'Unknown' ?>
                        </small>
                    </div>
                    <?php if (!empty($personalGuarantorDocument->path)): ?>
                        <?php
                            $guarantorPath = str_replace('\\', '/', (string) $personalGuarantorDocument->path);
                            if (strpos($guarantorPath, 'public/') === 0) {
                                $guarantorPath = substr($guarantorPath, strlen('public/'));
                            }
                        ?>
                        <div class="ms-3 mt-1">
                            <a href="<?= base_url(ltrim($guarantorPath, '/')) ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill d-inline-flex align-items-center gap-1">
                                <i data-lucide="eye" style="width:14px;"></i>
                                <span><?= lang('Hr.view') ?></span>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="row align-items-start g-3 py-3 rounded hover-bg-light">
                <div class="col-auto text-primary">
                    <i data-lucide="paperclip"></i>
                </div>
                <div class="col">
                    <div class="text-muted">No personal guarantor document available</div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Experience Letters Display -->
        <?php if (!empty($experienceDocuments)): ?>
            <?php foreach ($experienceDocuments as $experienceDocument): ?>
                <div class="row align-items-start g-3 py-3 rounded hover-bg-light">
                    <div class="col-auto text-primary">
                        <i data-lucide="paperclip"></i>
                    </div>
                    <div class="col d-flex justify-content-between align-items-start">
                        <div>
                            <h4 class="fs-6 fw-bold mb-1"><?= esc(ucfirst(str_replace('_', ' ', $experienceDocument->document_type))) ?></h4>
                            <p class="text-muted mb-1"><?= esc($experienceDocument->document_number) ?: 'No document number' ?></p>
                            <small class="text-muted">
                                <?= lang('Hr.uploadedAt') ?>: <?= $experienceDocument->uploaded_at ? date('M d, Y', strtotime($experienceDocument->uploaded_at)) : 'Unknown' ?>
                            </small>
                        </div>
                        <?php if (!empty($experienceDocument->path)): ?>
                            <?php
                                $experiencePath = str_replace('\\', '/', (string) $experienceDocument->path);
                                if (strpos($experiencePath, 'public/') === 0) {
                                    $experiencePath = substr($experiencePath, strlen('public/'));
                                }
                            ?>
                            <div class="ms-3 mt-1">
                                <a href="<?= base_url(ltrim($experiencePath, '/')) ?>" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill d-inline-flex align-items-center gap-1">
                                    <i data-lucide="eye" style="width:14px;"></i>
                                    <span><?= lang('Hr.view') ?></span>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="row align-items-start g-3 py-3 rounded hover-bg-light">
                <div class="col-auto text-primary">
                    <i data-lucide="paperclip"></i>
                </div>
                <div class="col">
                    <div class="text-muted">No experience letters available</div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</x-admin-box>


<x-admin-box>
    <!-- Tab Navigation -->
    <ul class="nav nav-underline mb-4 p-2" id="employeeDetailsTab" role="tablist">
     <li class="nav-item" role="presentation">
            <button class="nav-link active text-dark fw-semibold" id="about-tab" data-bs-toggle="tab" 
                data-bs-target="#about-tab-pane" type="button" role="tab" aria-controls="about-tab-pane" aria-selected="true">
                <i data-lucide="user" class="me-1 text-secondary" style="width:16px;"></i>  <?= lang('Hr.aboutEmployee') ?>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-secondary fw-medium" id="notes-tab" data-bs-toggle="tab" 
                data-bs-target="#notes-tab-pane" type="button" role="tab" aria-controls="notes-tab-pane" aria-selected="false">
                <i data-lucide="notebook" class="me-1 text-muted" style="width:16px;"></i> <?= lang('Hr.internalNotes') ?>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-secondary fw-medium" id="languages-tab" data-bs-toggle="tab" 
                data-bs-target="#languages-tab-pane" type="button" role="tab" aria-controls="languages-tab-pane" aria-selected="false">
                <i data-lucide="globe" class="me-1 text-muted" style="width:16px;"></i> <?= lang('Hr.languages') ?>
            </button>
        </li>
        
        <li class="nav-item" role="presentation">
            <button class="nav-link text-secondary fw-medium" id="documents-tab" data-bs-toggle="tab" 
            data-bs-target="#documents-tab-pane" type="button" role="tab" aria-controls="documents-tab-pane" aria-selected="false">
            <i data-lucide="file-text" class="me-1 text-muted" style="width:16px;"></i> <?= lang('Hr.documents') ?>
            </button>
        </li>

         <li class="nav-item" role="presentation">
            <button class="nav-link text-secondary fw-medium" id="training-tab" 
                data-bs-toggle="tab" 
                data-bs-target="#training-tab-pane" 
                type="button" 
                role="tab">
                <i data-lucide="graduation-cap" class="me-1 text-secondary" style="width:16px;"></i> 
                <?= lang('Hr.trainingEmployee') ?>
            </button>
        </li>
        
        <li class="nav-item" role="presentation">
            <button class="nav-link text-secondary fw-medium" id="workexp-tab" data-bs-toggle="tab" 
                data-bs-target="#workexp-tab-pane" type="button" role="tab" aria-controls="workexp-tab-pane" aria-selected="false">
                <i data-lucide="briefcase" class="me-1 text-muted" style="width:16px;"></i> <?= lang('Hr.workExperience') ?>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-secondary fw-medium" id="loans-tab" data-bs-toggle="tab" 
                data-bs-target="#loans-tab-pane" type="button" role="tab" aria-controls="loans-tab-pane" aria-selected="false">
                <i data-lucide="banknote" class="me-1 text-muted" style="width:16px;"></i> <?= lang('Hr.loans')?>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-secondary fw-medium" id="payroll-tab" data-bs-toggle="tab" 
                data-bs-target="#payroll-tab-pane" type="button" role="tab" aria-controls="payroll-tab-pane" aria-selected="false">
                <i data-lucide="wallet" class="me-1 text-muted" style="width:16px;"></i> Payroll
            </button>
        </li>
        
        <?php if (($employee->employment_status ?? null) === 'terminated' || ! empty($latestExit ?? null)): ?>
            <li class="nav-item" role="presentation">
                <button class="nav-link text-danger fw-medium" id="terminated-tab" data-bs-toggle="tab" 
                    data-bs-target="#terminated-tab-pane" type="button" role="tab" aria-controls="terminated-tab-pane" aria-selected="false">
                    <i data-lucide="user-x" class="me-1 text-danger" style="width:16px;"></i> <?= lang('Hr.terminated') ?>
                </button>
            </li>
        <?php endif; ?>
       
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="employeeDetailsTabContent">
        <!-- About Tab -->
        <div class="tab-pane fade show active" id="about-tab-pane" role="tabpanel" aria-labelledby="about-tab" tabindex="0">
            <div class="p-3">
                <h6 class="fw-semibold text-dark"><?= lang('Hr.aboutEmployee') ?></h6>
                <div class="text-muted fst-italic">
                    <?= !empty($employee->about) ? esc($employee->about) : 'No summary provided.' ?>
                </div>
            </div>
        </div>

        <!-- Notes Tab -->
        <div class="tab-pane fade" id="notes-tab-pane" role="tabpanel" aria-labelledby="notes-tab" tabindex="0">
            <div class="p-3">
                <h6 class="fw-semibold text-dark"><?= lang('Hr.internalNotes') ?></h6>
                <div class="text-muted fst-italic">
                    <?= !empty($employee->notes) ? nl2br(esc($employee->notes)) : 'No internal notes have been added for this employee.' ?>
                </div>
            </div>
        </div>

        <!-- Languages Tab -->
        <div class="tab-pane fade" id="languages-tab-pane" role="tabpanel" aria-labelledby="languages-tab" tabindex="0">
            <div class="p-3">
                <h6 class="fw-semibold text-dark"><?= lang('Hr.languages') ?></h6>
                <div class="d-flex flex-column gap-2">
                    <?php

                    $language = $employee->language;
                    $languageString = '';
                    if (is_array($language)) {
                        if (isset($language['name']) && isset($language['level'])) {
                            $languages = [];
                            foreach ($language['name'] as $index => $name) {
                                if (!empty($name) && !empty($language['level'][$index])) {
                                    $languages[] = "{$name}:{$language['level'][$index]}";
                                }
                            }
                            $languageString = implode(',', $languages);
                        } elseif (!empty($language)) {
                            $languageString = implode(',', array_filter($language, 'trim'));
                        }
                    } else {
                        $languageString = $language ?: '';
                    }
                    ?>
                    <?php if (!empty($languageString)): ?>
                        <?php
                        $languages = array_filter(explode(',', $languageString), 'trim');
                        foreach ($languages as $lang):
                            $languageParts = explode(':', $lang);
                            $languageName = $languageParts[0] ?? 'Unknown';
                            $languageLevel = $languageParts[1] ?? 'Beginner';
                            $progressValue = [
                                'Beginner' => 20,
                                'Intermediate' => 40,
                                'Advanced' => 60,
                                'Fluent' => 80,
                                'Native' => 100
                            ][$languageLevel] ?? 20;
                        ?>
                            <div class="mb-2">
                                <label class="fw-medium"><?= esc($languageName) ?> (<?= esc($languageLevel) ?>)</label>
                                <div class="progress" role="progressbar" aria-label="<?= esc($languageName) ?>" aria-valuenow="<?= $progressValue ?>" aria-valuemin="0" aria-valuemax="100" style="height: 4px;">
                                    <div class="progress-bar bg-primary bg-opacity-75" style="width: <?= $progressValue ?>%;"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="badge bg-secondary bg-opacity-10 text-secondary fw-medium"><?= lang('Hr.noLanguageAdded') ?></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Documents Tab -->
        <div class="tab-pane fade" id="documents-tab-pane" role="tabpanel" aria-labelledby="documents-tab" tabindex="0">
            <div class="card-body">
                
                <?php
                $documents = [
                    'offer_letter' => [
                        'title' => 'Offer letter',
                        'description' => 'Generate the initial job offer letter for the candidate.',
                        'link' => esc($adminLink . '/show/' . $employee->hash_id . '?generate_pdf=1'),
                        'requirements' => [
                            'Basic Salary (must be greater than 0)' => !empty($employee->basic_salary) && $employee->basic_salary > 0,
                            'Hire Date' => !empty($employee->hire_date),
                            'Place of Assignment' => !empty($employee->place_of_assignment),
                            //'Job Title' => !empty($employee->job_title),
                            'Cell Phone Number' => !empty($employee->cell_phone),
                        ],
                    ],
                    'employment_letter' => [
                        'title' => 'Permanent employment letter',
                        'description' => 'Create the official employment contract once the profile is active.',
                        'link' => esc($adminLink . '/show/' . $employee->hash_id . '?generate_permanent=1'),
                        'requirements' => [
                            'Employee Status (must be "Active")' => $employee->employment_status === 'active',
                            'Basic Salary (must be greater than 0)' => !empty($employee->basic_salary) && $employee->basic_salary > 0,
                            'Hire Date' => !empty($employee->hire_date),
                            'Place of Assignment' => !empty($employee->place_of_assignment),
                            //'Job Title' => !empty($employee->job_title),
                            'Cell Phone Number' => !empty($employee->cell_phone),
                        ],
                    ],
                ];

                $anyPrerequisitesMissing = false;
                ?>

                <div class="vstack gap-4">
                    <?php foreach ($documents as $doc): ?>
                        <?php
                        // Check if all requirements for THIS document are met
                        $missingPrerequisites = array_keys(array_filter($doc['requirements'], fn($met) => !$met));
                        $isReady = empty($missingPrerequisites);
                        if (!$isReady) {
                            $anyPrerequisitesMissing = true;
                        }
                        ?>

                        <div class="card border <?= $isReady ? '' : 'border-warning-subtle' ?>">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-3">
                                        <?php if ($isReady): ?>
                                            <i data-lucide="check-circle-2" class="text-success" style="width: 22px; height: 22px;"></i>
                                        <?php else: ?>
                                            <i data-lucide="alert-triangle" class="text-warning" style="width: 22px; height: 22px;"></i>
                                        <?php endif; ?>
                                    </div>

                                    <div class="flex-grow-1">
                                        <h5 class="card-title mb-1"><?= $doc['title'] ?></h5>
                                        <p class="card-text text-muted mb-0"><?= $doc['description'] ?></p>
                                    </div>

                                    <div class="ms-4">
                                        <?php if ($isReady): ?>
                                            <a href="<?= $doc['link'] ?>" class="btn btn-outline-primary rounded-pill">
                                                <i data-lucide="file-text" class="me-2" style="width:16px;"></i>
                                                <?= lang('Hr.view') ?>
                                            </a>
                                        <?php else: ?>
                                            <button class="btn btn-secondary rounded-pill" disabled>View</button>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <?php if (!$isReady): ?>
                                    <div class="mt-3 ps-5">
                                        <p class="mb-1 small text-muted">The following items must be completed:</p>
                                        <ul class="list-unstyled mb-0 small">
                                            <?php foreach ($missingPrerequisites as $requirement): ?>
                                                <li class="d-flex align-items-center">
                                                <i data-lucide="x" class="text-danger me-2" style="width:14px;"></i> 
                                                <?= esc($requirement) ?>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                    <?php endforeach; ?>
                </div>

                <?php if ($anyPrerequisitesMissing): ?>
                    <div class="text-center mt-4 pt-3 border-top">
                        <p class="text-muted">Some information is missing to generate all documents.</p>
                        <a href="<?= $adminLink . 'edit/' . esc($employee->hash_id) ?>" class="btn btn-outline-primary rounded-pill">
                            <i data-lucide="edit-3" class="me-2" style="width:16px;"></i>
                            <?= lang('Hr.completeProfile') ?>
                        </a>
                    </div>
                <?php endif; ?> 
            </div>


           <div class="card-body">
                
                <?php
                $documents = [
                    'offer_letter' => [
                        'title' => 'Offer Letter',
                        'description' => 'Generate the initial job offer letter for the candidate.',
                        'link' => esc($adminLink . '/show/' . $employee->hash_id . '?generate_pdf=1'),
                        'requirements' => [
                            'Basic Salary (must be greater than 0)' => !empty($employee->basic_salary) && $employee->basic_salary > 0,
                            'Hire Date' => !empty($employee->hire_date),
                            'Place of Assignment' => !empty($employee->place_of_assignment),
                            'Job Title' => !empty($employee->job_title),
                            'Cell Phone Number' => !empty($employee->cell_phone),
                        ],
                    ],
                    'employment_letter' => [
                        'title' => 'Permanent Employment Letter',
                        'description' => 'Create the official employment contract once the profile is active.',
                        'link' => esc($adminLink . '/show/' . $employee->hash_id . '?generate_permanent=1'),
                        'requirements' => [
                            'Employee Status (must be "Active")' => $employee->employment_status === 'active',
                            'Basic Salary (must be greater than 0)' => !empty($employee->basic_salary) && $employee->basic_salary > 0,
                            'Hire Date' => !empty($employee->hire_date),
                            'Place of Assignment' => !empty($employee->place_of_assignment),
                            'Job Title' => !empty($employee->job_title),
                            'Cell Phone Number' => !empty($employee->cell_phone),
                        ],
                    ],
                ];

                $anyPrerequisitesMissing = false;
                ?>

                <div class="vstack gap-4 pt-4">
                    <div class="card border">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0 me-3">
                                    <i data-lucide="check-circle-2" class="text-success" style="width: 22px; height: 22px;"></i>
                                </div>

                                <div class="flex-grow-1">
                                    <h5 class="card-title mb-1"><?= lang('Hr.pensionForm') ?></h5>
                                    <p class="card-text text-muted mb-0">Download and complete the pension form to start your claim.</p>
                                </div>

                                <div class="ms-4">
                                    <a href="<?= base_url('uploads/pension_form/pension_form1.pdf') ?>" class="btn btn-outline-primary rounded-pill" target="_blank">
                                        <i data-lucide="file-text" class="me-2" style="width:16px;"></i>
                                        <?= lang('Hr.view') ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Traning tab -->
         <div class="tab-content mt-4" id="myTabContent">
            <div class="tab-pane fade" id="training-tab-pane" role="tabpanel" aria-labelledby="training-tab" tabindex="0">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 fw-bold text-dark"><?= lang('Hr.trainingHistory') ?></h5>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th scope="col" class="ps-4 py-3 text-secondary text-uppercase fs-7 fw-semibold" style="font-size: 0.75rem;">
                                    <?= lang('Hr.trainingProgram') ?>
                                </th>
                                <th scope="col" class="py-3 text-secondary text-uppercase fs-7 fw-semibold" style="font-size: 0.75rem;">
                                    <?= lang('Hr.duration') ?>
                                </th>
                                <th scope="col" class="py-3 text-secondary text-uppercase fs-7 fw-semibold" style="font-size: 0.75rem;">
                                    <?= lang('Hr.dateCompleted') ?>
                                </th>
                                <th scope="col" class="py-3 text-secondary text-uppercase fs-7 fw-semibold" style="font-size: 0.75rem;">
                                    <?= lang('Hr.status') ?>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($completedTrainings)): ?>
                                <?php foreach ($completedTrainings as $training): ?>
                                    <?php
                                        $icon = 'shield-check';
                                        $bgColor = 'bg-primary-subtle text-primary';
                                        $keywords = [
                                            'security' => ['icon' => 'shield-check', 'color' => 'bg-primary-subtle text-primary'],
                                            'ux'       => ['icon' => 'layout',       'color' => 'bg-info-subtle text-info-emphasis'],
                                            'leadership' => ['icon' => 'users',      'color' => 'bg-warning-subtle text-warning-emphasis'],
                                            'agile'    => ['icon' => 'users',         'color' => 'bg-warning-subtle text-warning-emphasis'],
                                        ];
                                        $lowerName = strtolower($training->training_name);
                                        foreach ($keywords as $key => $config) {
                                            if (strpos($lowerName, $key) !== false) {
                                                $icon = $config['icon'];
                                                $bgColor = $config['color'];
                                                break;
                                            }
                                        }
                                    ?>
                                    <tr>
                                        <td class="ps-4 py-3">
                                            <div class="d-flex align-items-center">
                                                <div class="<?= $bgColor ?> rounded p-2 me-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                    <i data-lucide="<?= $icon ?>" style="width:20px;"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-semibold text-dark"><?= esc($training->training_name) ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-secondary">
                                            <div class="d-flex flex-column">
                                                <span class="fs-6"><?= date('M d, Y', strtotime($training->start_date)) ?></span>
                                                <span class="text-muted" style="font-size: 0.8rem;">
                                                    <?= lang('Hr.startDate') ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td class="text-secondary">
                                            <div class="d-flex flex-column">
                                                <span class="fs-6"><?= $training->end_date ? date('M d, Y', strtotime($training->end_date)) : '—' ?></span>
                                                <span class="text-muted" style="font-size: 0.8rem;">
                                                    <?= lang('Hr.endDate') ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">
                                                <?= lang('Hr.completed') ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i data-lucide="inbox" class="mb-3" style="width:48px; height:48px; opacity:0.3;"></i>
                                        <div><?= lang('Hr.noCompletedTrainings') ?></div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


        <!-- Loans Tab -->
        <div class="tab-pane fade" id="loans-tab-pane" role="tabpanel" aria-labelledby="loans-tab" tabindex="0">
            <div class="p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-semibold text-dark mb-0 d-flex align-items-center">
                        <i data-lucide="banknote" class="me-2 text-success" style="width:16px;"></i>
                        <?= lang('Hr.loans')?>
                    </h6>
                    <?php if (! empty($employeeLoans)): ?>
                        <div class="text-muted small">
                            <span class="me-3"><?= lang('Hr.total')?>: <strong><?= (int) ($employeeLoanStats['total'] ?? 0) ?></strong></span>
                            <span class="me-3"><?= lang('Hr.active')?>: <strong><?= (int) ($employeeLoanStats['active'] ?? 0) ?></strong></span>
                            <span class="me-3"><?= lang('Hr.paid')?>: <strong><?= (int) ($employeeLoanStats['paid'] ?? 0) ?></strong></span>
                            <span class="me-3"><?= lang('Hr.defaulted')?>: <strong><?= (int) ($employeeLoanStats['defaulted'] ?? 0) ?></strong></span>
                            <span><?= lang('Hr.totalPrincipal')?>: <strong><?= number_format((float) ($employeeLoanStats['principal'] ?? 0), 2) ?></strong></span>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if (empty($employeeLoans)): ?>
                    <div class="alert alert-light border d-flex align-items-center" role="alert">
                        <i data-lucide="info" class="me-2 text-muted" style="width:16px;"></i>
                        <div class="text-muted small mb-0">No loans have been recorded for this employee.</div>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-3 py-2"><?= lang('Hr.type')?></th>
                                    <th class="px-3 py-2 text-end"><?= lang('Hr.principal')?></th>
                                    <th class="px-3 py-2 text-end"><?= lang('Hr.monthlyPayment')?></th>
                                    <th class="px-3 py-2 text-center"><?= lang('Hr.installments')?></th>
                                    <th class="px-3 py-2 text-center"><?= lang('Hr.status')?></th>
                                    <th class="px-3 py-2 text-center"><?= lang('Hr.request')?></th>
                                    <th class="px-3 py-2"><?= lang('Hr.startDate')?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($employeeLoans as $loan): ?>
                                    <tr>
                                        <td class="px-3 py-2">
                                            <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary rounded-pill">
                                                <?= esc($loan['loan_type'] ?? '-') ?>
                                            </span>
                                        </td>
                                        <td class="px-3 py-2 text-end">
                                            <strong><?= number_format((float) ($loan['principal_amount'] ?? 0), 2) ?></strong>
                                        </td>
                                        <td class="px-3 py-2 text-end">
                                            <?= number_format((float) ($loan['monthly_payment'] ?? 0), 2) ?>
                                        </td>
                                        <td class="px-3 py-2 text-center">
                                            <?php
                                            $totalInst = (int) ($loan['total_installments'] ?? 0);
                                            $paidInst  = (int) ($loan['paid_installments'] ?? 0);
                                            ?>
                                            <span class="small">
                                                <?= $paidInst ?>/<?= $totalInst ?>
                                            </span>
                                        </td>
                                        <td class="px-3 py-2 text-center">
                                            <?php
                                            $status = $loan['status'] ?? 'Active';
                                            $statusClass = match ($status) {
                                                'Active'    => 'bg-success-subtle text-success-emphasis',
                                                'Paid'      => 'bg-info-subtle text-info-emphasis',
                                                'Defaulted' => 'bg-danger-subtle text-danger-emphasis',
                                                default     => 'bg-secondary-subtle text-secondary-emphasis',
                                            };
                                            ?>
                                            <span class="badge rounded-pill <?= $statusClass ?> small">
                                                <?= esc($status) ?>
                                            </span>
                                        </td>
                                        <td class="px-3 py-2 text-center">
                                            <?php
                                            $requestStatus = $loan['request_status'] ?? 'draft';
                                            $requestClass = match ($requestStatus) {
                                                'draft'    => 'bg-secondary-subtle text-secondary-emphasis',
                                                'pending'  => 'bg-warning-subtle text-warning-emphasis',
                                                'approved' => 'bg-success-subtle text-success-emphasis',
                                                'rejected' => 'bg-danger-subtle text-danger-emphasis',
                                                default    => 'bg-secondary-subtle text-secondary-emphasis',
                                            };
                                            ?>
                                            <span class="badge rounded-pill <?= $requestClass ?> small">
                                                <?= ucfirst($requestStatus) ?>
                                            </span>
                                        </td>
                                        <td class="px-3 py-2">
                                            <?= ! empty($loan['start_date']) ? date('M d, Y', strtotime($loan['start_date'])) : '-' ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Payroll Tab -->
        <div class="tab-pane fade" id="payroll-tab-pane" role="tabpanel" aria-labelledby="payroll-tab" tabindex="0">
            <div class="p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-semibold text-dark mb-0 d-flex align-items-center">
                        <i data-lucide="wallet" class="me-2 text-primary" style="width:16px;"></i>
                        Payroll
                    </h6>
                    <?php $payrollHistory = $payrollHistory ?? []; ?>
                    <div class="text-muted small">
                        Total: <strong><?= esc((string) count($payrollHistory)) ?></strong>
                    </div>
                </div>

                <?php if (empty($payrollHistory)): ?>
                    <div class="alert alert-light border d-flex align-items-center" role="alert">
                        <i data-lucide="info" class="me-2 text-muted" style="width:16px;"></i>
                        <div class="text-muted small mb-0">No payroll history found for this employee.</div>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table id="employeePayrollHistoryTable" class="table table-sm table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-3 py-2">Period</th>
                                    <th class="px-3 py-2 text-end">Basic</th>
                                    <th class="px-3 py-2 text-end">Taxable</th>
                                    <th class="px-3 py-2 text-end">Income Tax</th>
                                    <th class="px-3 py-2 text-end">Pension</th>
                                    <th class="px-3 py-2 text-end">Other Ded.</th>
                                    <th class="px-3 py-2 text-end">Total Ded.</th>
                                    <th class="px-3 py-2 text-end">Net Pay</th>
                                    <th class="px-3 py-2 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($payrollHistory as $sheet): ?>
                                    <?php
                                        $periodName = $sheet['period_name'] ?? '-';
                                        $basicSalary = (float) ($sheet['basic_salary'] ?? 0);
                                        $taxableIncome = (float) ($sheet['taxable_income'] ?? 0);
                                        $incomeTax = (float) ($sheet['income_tax'] ?? 0);
                                        $pensionEmployee = (float) ($sheet['pension_employee_amount'] ?? 0);
                                        $otherDeductions = (float) ($sheet['other_deductions'] ?? 0);
                                        $totalDeductions = (float) ($sheet['total_deductions'] ?? 0);
                                        $netPay     = (float) ($sheet['net_pay'] ?? 0);
                                        $status     = $sheet['status'] ?? 'Draft';
                                        $statusClass = match ($status) {
                                            'Paid'     => 'bg-success-subtle text-success-emphasis',
                                            'Approved' => 'bg-primary-subtle text-primary-emphasis',
                                            'Verified' => 'bg-info-subtle text-info-emphasis',
                                            'Onhold'   => 'bg-warning-subtle text-warning-emphasis',
                                            default    => 'bg-secondary-subtle text-secondary-emphasis',
                                        };
                                    ?>
                                    <tr>
                                        <td class="px-3 py-2 fw-medium"><?= esc($periodName) ?></td>
                                        <td class="px-3 py-2 text-end"><?= number_format($basicSalary, 2) ?></td>
                                        <td class="px-3 py-2 text-end"><?= number_format($taxableIncome, 2) ?></td>
                                        <td class="px-3 py-2 text-end"><?= number_format($incomeTax, 2) ?></td>
                                        <td class="px-3 py-2 text-end"><?= number_format($pensionEmployee, 2) ?></td>
                                        <td class="px-3 py-2 text-end"><?= number_format($otherDeductions, 2) ?></td>
                                        <td class="px-3 py-2 text-end"><?= number_format($totalDeductions, 2) ?></td>
                                        <td class="px-3 py-2 text-end">
                                            <strong><?= number_format((float) $netPay, 2) ?></strong>
                                        </td>
                                        <td class="px-3 py-2 text-center">
                                            <span class="badge rounded-pill <?= esc($statusClass) ?> small"><?= esc($status) ?></span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Work Experience Tab (internal positions for letter) -->
        <div class="tab-pane fade" id="workexp-tab-pane" role="tabpanel" aria-labelledby="workexp-tab" tabindex="0">
            <div class="p-3">
                <h6 class="fw-semibold text-dark mb-2"><?= lang('Hr.workExperience') ?></h6>

                <?php if (!empty($workExpPositionHistory)): ?>
                    <p class="text-muted small mb-2">
                        The following internal positions at the company will be included in the work experience letter:
                    </p>
                    <ul class="small text-muted mb-3">
                        <?php foreach ($workExpPositionHistory as $assignment): ?>
                            <li>
                                <strong><?= esc($assignment->position_title ?? 'N/A') ?></strong>
                                <?php if (!empty($assignment->start_date) || !empty($assignment->end_date)): ?>
                                    (<?= !empty($assignment->start_date) ? date('M Y', strtotime($assignment->start_date)) : 'Unknown' ?>
                                    &ndash;
                                    <?php
                                        $endDateRaw = $assignment->end_date ?? null;
                                        if (empty($endDateRaw) && (($employee->employment_status ?? null) === 'terminated') && ! empty($employee->terminated_date)) {
                                            $endDateText = date('M Y', strtotime($employee->terminated_date));
                                        } elseif (! empty($endDateRaw)) {
                                            $endDateText = date('M Y', strtotime($endDateRaw));
                                        } else {
                                            $endDateText = 'Present';
                                        }
                                    ?>
                                    <?= esc($endDateText) ?>)
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <button
                        type="button"
                        class="btn btn-outline-primary rounded-pill"
                        hx-get="<?= $adminLink . 'work-experience-letter-modal/' . esc($employee->hash_id) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i data-lucide="file-text" class="me-2" style="width:16px;"></i>
                        <?= lang('Hr.view') ?> <?= lang('Hr.workExperienceLetter')?>
                    </button>
                <?php else: ?>
                    <p class="text-muted mb-2">No internal position history available for this employee.</p>
                <?php endif; ?>
            </div>
        </div>
        <!-- Termination Tab -->
        <?php if (($employee->employment_status ?? null) === 'terminated' || ! empty($latestExit ?? null)): ?>
            <div class="tab-pane fade" id="terminated-tab-pane" role="tabpanel" aria-labelledby="terminated-tab" tabindex="0">

                <?php if (($employee->employment_status ?? null) === 'terminated'): ?>
                    <dl class="row mt-4">
                        <dt class="col-sm-3"><?= lang('Hr.terminationDate') ?></dt>
                        <dd class="col-sm-9 fw-semibold"><?= !empty($employee->terminated_date) ? esc($employee->terminated_date) : '-' ?></dd>
                        <dt class="col-sm-3"><?= lang('Hr.terminationReason') ?></dt>
                        <dd class="col-sm-9"><?= !empty($employee->terminated_reason) ? esc(trim(strip_tags((string) $employee->terminated_reason))) : 'No reason was provided.' ?></dd>
                    </dl>
                <?php endif; ?>

                <div class="mt-4">
                    <h4 class="fs-6 fw-bold d-flex align-items-center mb-3 text-dark">
                        <i data-lucide="clipboard-check" class="me-2 text-primary" style="width:18px;"></i>
                        <?= lang('Hr.exitInterviewTitle') ?>
                    </h4>

                    <?php
                        $latestExit = $latestExit ?? null;
                        $latestExitInterview = $latestExitInterview ?? null;
                    ?>

                    <?php if (! empty($latestExit)): ?>
                        <div class="row gy-3 mb-3">
                            <div class="col-sm-3 profile-info-label"><?= lang('Hr.exitType') ?></div>
                            <div class="col-sm-9"><?= esc($latestExit['exit_type'] ?? '-') ?></div>

                            <div class="col-sm-3 profile-info-label"><?= lang('Hr.lastWorkingDate') ?></div>
                            <div class="col-sm-9"><?= esc($latestExit['last_working_date'] ?? '-') ?></div>

                            <div class="col-sm-3 profile-info-label"><?= lang('Hr.status') ?></div>
                            <div class="col-sm-9"><?= esc($latestExit['status'] ?? '-') ?></div>
                        </div>

                        <?php if (! empty($latestExitInterview)): ?>
                            <div class="row gy-3">
                                <div class="col-sm-3 profile-info-label"><?= lang('Hr.exitInterviewConductedAtLabel') ?></div>
                                <div class="col-sm-9"><?= esc($latestExitInterview['conducted_at'] ?? '-') ?></div>

                                <div class="col-sm-3 profile-info-label"><?= lang('Hr.exitInterviewReasonLabel') ?></div>
                                <div class="col-sm-9"><?= esc(trim(strip_tags((string) ($latestExitInterview['reason_for_leaving'] ?? '-')))) ?></div>

                                <div class="col-sm-3 profile-info-label"><?= lang('Hr.exitInterviewFeedbackLabel') ?></div>
                                <div class="col-sm-9"><?= esc(trim(strip_tags((string) ($latestExitInterview['feedback'] ?? '-')))) ?></div>

                                <div class="col-sm-3 profile-info-label"><?= lang('Hr.exitInterviewIssuesLabel') ?></div>
                                <div class="col-sm-9"><?= esc(trim(strip_tags((string) ($latestExitInterview['issues_faced'] ?? '-')))) ?></div>

                                <div class="col-sm-3 profile-info-label"><?= lang('Hr.exitInterviewSuggestionsLabel') ?></div>
                                <div class="col-sm-9"><?= esc(trim(strip_tags((string) ($latestExitInterview['suggestions'] ?? '-')))) ?></div>

                                <div class="col-sm-3 profile-info-label"><?= lang('Hr.exitInterviewSatisfactionLabel') ?></div>
                                <div class="col-sm-9"><?= esc($latestExitInterview['satisfaction_rating'] ?? '-') ?></div>

                                <div class="col-sm-3 profile-info-label"><?= lang('Hr.exitInterviewAttachmentLabel') ?></div>
                                <div class="col-sm-9">
                                    <?php if (! empty($latestExitInterview['attachment_path'] ?? null)): ?>
                                        <?php
                                            $storedPath     = (string) $latestExitInterview['attachment_path'];
                                            $normalizedPath = str_replace('\\', '/', $storedPath);
                                            if (strpos($normalizedPath, 'public/') === 0) {
                                                $normalizedPath = substr($normalizedPath, strlen('public/'));
                                            }
                                        ?>
                                        <?php if ($normalizedPath !== ''): ?>
                                            <a href="<?= base_url($normalizedPath) ?>" target="_blank"><?= esc(basename($normalizedPath)) ?></a>
                                        <?php else: ?>
                                            <?= esc($storedPath) ?>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="text-muted"><?= lang('Hr.exitInterviewNotFoundForLatestExit') ?></div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="text-muted"><?= lang('Hr.exitRequestNotFoundForEmployee') ?></div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</x-admin-box>





<style>
    .profile-info-label {
        font-weight: 600;
        color: #6c757d; /* text-muted */
    }
    dl dt {
        font-weight: 600;
        color: #495057;
        margin-top: 0.5rem;
    }
</style>

<script>
let __copyToastTimer;

function showCopyToast(message) {
    try {
        const el = document.getElementById('copyClipboardToast');
        const textEl = document.getElementById('copyClipboardToastText');
        if (!el || !textEl) {
            return;
        }

        textEl.textContent = message || 'Copied to clipboard';
        el.style.display = 'block';

        if (__copyToastTimer) {
            window.clearTimeout(__copyToastTimer);
        }

        __copyToastTimer = window.setTimeout(function () {
            try {
                el.style.display = 'none';
            } catch (e) {
            }
        }, 1500);
    } catch (e) {
    }
}

function fallbackCopyTextToClipboard(text) {
    const el = document.createElement('textarea');
    el.value = text;
    el.setAttribute('readonly', '');
    el.style.position = 'absolute';
    el.style.left = '-9999px';

    document.body.appendChild(el);
    el.select();
    try {
        document.execCommand('copy');
    } catch (e) {
    }
    document.body.removeChild(el);
}

function copyToClipboardFromBtn(btn) {
    try {
        const text = (btn && btn.dataset) ? (btn.dataset.copyText || '') : '';
        if (!text) {
            return;
        }

        const setCopiedState = function () {
            const oldTitle = btn.getAttribute('title') || '';
            btn.setAttribute('data-old-title', oldTitle);
            btn.setAttribute('title', 'Copied');
            showCopyToast('Copied to clipboard');
            window.setTimeout(function () {
                try {
                    const prev = btn.getAttribute('data-old-title') || oldTitle;
                    btn.setAttribute('title', prev);
                } catch (e) {
                }
            }, 1200);
        };

        if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
            navigator.clipboard.writeText(text).then(setCopiedState).catch(function () {
                fallbackCopyTextToClipboard(text);
                setCopiedState();
            });
            return;
        }

        fallbackCopyTextToClipboard(text);
        setCopiedState();
    } catch (e) {
    }
}

if (typeof lucide !== 'undefined' && typeof lucide.createIcons === 'function') {
    try {
        lucide.createIcons();
    } catch (e) {
    }
}
</script>

<div
    id="copyClipboardToast"
    class="shadow-sm border bg-white text-dark px-3 py-2 rounded"
    style="display:none; position:fixed; right:20px; top:20px; z-index: 1080;">
    <div class="d-flex align-items-center">
        <i data-lucide="check" class="me-2" style="width:16px;"></i>
        <span id="copyClipboardToastText">Copied to clipboard</span>
    </div>
</div>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.js"></script>
<script>
$(document).ready(function () {
    try {
        if (typeof $ === 'undefined' || !$.fn || typeof $.fn.DataTable !== 'function') {
            return;
        }

        if (document.getElementById('employeePayrollHistoryTable')) {
            $('#employeePayrollHistoryTable').DataTable({
                layout: {
                    topStart: {
                        search: {
                            placeholder: 'Search'
                        }
                    },
                    topEnd: 'pageLength',
                    bottomStart: 'info',
                    bottomEnd: 'paging'
                }
            });
        }
    } catch (e) {
    }
});
</script>
<?php $this->endSection() ?>