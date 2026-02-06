<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<?php
if (!is_null($employee->id ?? null)) {
    $fullName = trim(esc($employee->first_name . ' ' . $employee->father_name . ' ' . $employee->last_name));
    $jobTitle = esc($employee->job_title ?? 'Job Title Not Set'); // Added job title
    $initials = !empty($employee->first_name) ? strtoupper(substr($employee->first_name, 0, 1) . substr($employee->father_name, 0, 1)) : 'N/A';
}
?>
<x-page-head>
    <div class="row">
        <div class="col">
            <a href="<?= site_url(ADMIN_AREA . '/hr/employees') ?>" class="back">&larr;
                <?= lang('Hr.employeeTitle') ?></a>
            <h2><?= !is_null($employee->id ?? null) ? lang('Hr.editEmployee') : lang('Hr.newEmployeesTitle') ?></h2>
        </div>


        <?php if (!is_null($employee->id ?? null) && auth()->user()->can('employees.view')): ?>
            <div class="col-auto">
                <a href="<?= url_to('employee-show', $employee->hash_id) ?>"
                    class="d-inline-flex align-items-center btn btn-outline-primary   px-4 py-2 rounded-pill"><?= lang('Hr.show') ?></a>
            </div>
        <?php endif ?>
    </div>
</x-page-head>

<form action="<?= $adminLink . 'save' ?>" method="post" enctype="multipart/form-data" autocomplete="off" novalidate>
    <?= csrf_field() ?>
    <?php if (!is_null($employee->id ?? null)): ?>
        <input type="hidden" name="id" value="<?= $employee->id ?>">
        <input type="hidden" name="hash_id" value="<?= $employee->hash_id ?>"> <!-- Add hash_id -->
    <?php endif; ?>


    <x-admin-box>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

        <style>
            .line-input-group {
                transition: border-color 0.15s ease-in-out;
            }

            .line-input-group:focus-within {
                border-color: var(--bs-primary) !important;
                /* Uses Bootstrap's primary color for the focus line */
            }
        </style>



        <div class="row">
            <div class='col-md-1'>

            </div>
            <div class='col-md-4'>
                <input type="text" id="first_name" name="first_name" class="form-control  shadow-none px-3 fw-bold"
                    placeholder="First name" value="<?= old('first_name', $user->first_name ?? '') ?>" required>
            </div>
            <div class='col-md-4'>
                <input type="text" id="last_name" name="last_name" class="form-control  shadow-none px-3 fw-bold"
                    placeholder="Father name" value="<?= old('last_name', $user->last_name ?? '') ?>" required>
            </div>
            <div class='col-md-3'>
                <input type="text" id="grand_father_name" name="grand_father_name"
                    class="form-control  shadow-none px-3 fw-bold" placeholder="Grand father name"
                    value="<?= old('grand_father_name', $employee->grand_father_name ?? '----') ?>">
            </div>
        </div>


        <div class="d-flex flex-column flex-md-row align-items-md-start p-2 gap-3">
            <div class="flex-shrink-0">
                <label for="photoUpload" style="cursor: pointer;" title="Change profile photo">
                    <?php if (!empty($employee->photo)): ?>
                        <img src="<?= esc($employee->photo) ?>" alt="<?= $fullName ?>" class="rounded-circle"
                            style="width: 100px; height: 100px; object-fit: cover;">
                    <?php else: ?>
                        <div class="d-flex align-items-center justify-content-center rounded-circle bg-light text-secondary"
                            style="width: 100px; height: 100px;">
                            <i class="bi bi-camera" style="font-size: 2.5rem;"></i>
                        </div>
                    <?php endif; ?>
                </label>
                <input type="file" id="photoUpload" class="d-none" accept="image/*">
            </div>

            <div class="w-100 px-4">
                <div class="line-input-group d-flex align-items-center border-bottom ">
                    <i class="bi bi-envelope fs-5 text-secondary me-3"></i>
                    <input type="email" class="form-control border-0 shadow-none px-0" placeholder="Email Address"
                        name="primary_email" value="<?= old('primary_email', $user->email ?? '') ?>"
                        <?= isset($employee->id) ? 'readonly' : '' ?>>
                </div>

                <div class="line-input-group d-flex align-items-center border-bottom ">
                    <i class="bi bi-telephone fs-5 text-secondary me-3"></i>
                    <input type="tel" class="form-control border-0 shadow-none px-0" placeholder="Phone Number"
                        id="cell_phone" name="cell_phone" value="<?= old('cell_phone', $employee->cell_phone ?? '') ?>">

                </div>

                <div class="row ">

                    <div class="col line-input-group d-flex align-items-center border-bottom ">
                        <i class="bi bi-geo-alt fs-5 text-secondary me-3"></i>
                        <input type="text" class="form-control border-0 shadow-none px-3" id="city" name="residual_city"
                            placeholder="City" value="<?= old('residual_city', $employee->residual_city ?? '') ?>">
                    </div>
                    <div class="col line-input-group d-flex align-items-center border-bottom ">

                        <input type="text" class="form-control border-0 shadow-none line-input-group" id="region"
                            name="residual_region" placeholder="Region"
                            value="<?= old('residual_region', $employee->residual_region ?? '') ?>">
                    </div>
                    <div class="col line-input-group d-flex align-items-center border-bottom ">
                        <input type="text" class="form-control border-0 shadow-none line-input-group"
                            id="residual_woreda_kebele" name="residual_woreda_kebele" placeholder="Woreda/Kebele"
                            value="<?= old('residual_woreda_kebele', $employee->residual_woreda_kebele ?? '') ?>">
                    </div>
                    <div class="col line-input-group d-flex align-items-center border-bottom ">
                        <input type="text" class="form-control border-0 shadow-none line-input-group"
                            id="residual_home_number" name="residual_home_number" placeholder="House No"
                            value="<?= old('residual_home_number', $employee->residual_home_number ?? '') ?>">
                    </div>
                </div>



                <div class="line-input-group d-flex align-items-center border-bottom">
                    <i class="bi bi-gender-ambiguous fs-5 text-secondary me-3"></i>
                    <select class="form-select border-0 shadow-none px-0" name="gender" id="gender"
                        aria-label="Gender select" placeholder="Gender">
                        <option selected disabled>Select Gender</option>
                        <option value="male" <?= old('gender', $employee->gender ?? '') == 'male' ? 'selected' : '' ?>>
                            <?= lang('Hr.male') ?>
                        </option>
                        <option value="female" <?= old('gender', $employee->gender ?? '') == 'female' ? 'selected' : '' ?>>
                            <?= lang('Hr.female') ?>
                        </option>
                    </select>
                    </select>
                </div>
                <div>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-calendar-event fs-5 text-secondary me-3"></i>

                        <?php
                        // --- PHP Logic from your original code ---
                        $dob = old('date_of_birth', $employee->date_of_birth ?? '');
                        if ($dob === '0000-00-00' || empty($dob) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob)) {
                            $dob = '';  // Clear invalid
                        }
                        [$y, $m, $d] = $dob ? explode('-', $dob) : ['', '', ''];
                        $currentYear = date('Y');
                        // Using shorter month names for a better fit in the UI
                        $months = [
                            1 => 'Jan',
                            2 => 'Feb',
                            3 => 'Mar',
                            4 => 'Apr',
                            5 => 'May',
                            6 => 'Jun',
                            7 => 'Jul',
                            8 => 'Aug',
                            9 => 'Sep',
                            10 => 'Oct',
                            11 => 'Nov',
                            12 => 'Dec',
                        ];
                        ?>

                        <div class="d-flex gap-2 w-100">

                            <select id="dob_day" class="form-select border-0 shadow-none flex-fill">
                                <option value="" disabled <?= empty($d) ? 'selected' : '' ?>>Day</option>
                                <?php for ($i = 1; $i <= 31; $i++): ?>
                                    <option value="<?= $i ?>" <?= (int) $d === $i ? 'selected' : '' ?>><?= $i ?></option>
                                <?php endfor; ?>
                            </select>

                            <select id="dob_month" class="form-select border-0 shadow-none flex-fill">
                                <option value="" disabled <?= empty($m) ? 'selected' : '' ?>>Month</option>
                                <?php foreach ($months as $num => $name): ?>
                                    <option value="<?= $num ?>" <?= (int) $m === $num ? 'selected' : '' ?>><?= $name ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <select id="dob_year" class="form-select border-0 shadow-none flex-fill">
                                <option value="" disabled <?= empty($y) ? 'selected' : '' ?>>Year</option>
                                <?php for ($yr = $currentYear; $yr >= $currentYear - 100; $yr--): ?>
                                    <option value="<?= $yr ?>" <?= (int) $y === $yr ? 'selected' : '' ?>><?= $yr ?></option>
                                <?php endfor; ?>
                            </select>

                        </div>
                    </div>
                    <input type="hidden" id="date_of_birth" name="date_of_birth" value="<?= esc($dob) ?>">
                </div>

            </div>
        </div>
    </x-admin-box>



    <x-admin-box>
        <ul class="nav nav-underline mb-3" id="infoTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active text-dark fw-medium" id="personal-tab" data-bs-toggle="tab"
                    data-bs-target="#personal" type="button" role="tab" aria-controls="personal" aria-selected="true">
                    <i class="bi bi-person-vcard me-3 fs-4"></i><?= lang('Hr.general') ?>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link text-dark fw-semibold" id="family-tab" data-bs-toggle="tab"
                    data-bs-target="#family" type="button" role="tab" aria-controls="family" aria-selected="false">
                    <i class="bi bi-people me-3 fs-4"></i><?= lang('Hr.additional') ?>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link text-dark fw-semibold" id="info-tab" data-bs-toggle="tab" data-bs-target="#info"
                    type="button" role="tab" aria-controls="info" aria-selected="false">
                    <i class="bi bi-info-circle me-3 fs-4"></i>Other info
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link text-dark fw-semibold" id="payroll-tab" data-bs-toggle="tab"
                    data-bs-target="#payroll" type="button" role="tab" aria-controls="payroll" aria-selected="false">
                    <i class="bi bi-cash-coin me-3 fs-4"></i>Payroll
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link text-dark fw-semibold" id="position-history-tab"
                    data-bs-toggle="tab" data-bs-target="#position-history" type="button"
                    role="tab" aria-controls="position-history" aria-selected="false">
                    <i class="bi bi-clock-history me-3 fs-4"></i>Position History
                </button>
            </li>
        </ul>

        <div class="tab-content" id="infoTabsContent">

            <div class="tab-pane fade show active" id="personal" role="tabpanel" aria-labelledby="personal-tab">

                <h4 class="fs-6 fw-bold d-flex align-items-center pt-3 pb-3 mb-3 text-dark">
                    <i data-lucide="briefcase" class="me-2 text-info" style="width:18px;"></i>
                    <span><?= lang('Hr.jobandSalaryInformation') ?></span>
                </h4>
                <div class="row g-4 mb-5 px-2">
                    <div class="col-md-6">
                        <label for="employee_code" class=""><?= lang('Hr.employeeCode') ?></label>
                        <div class="line-input-group d-flex align-items-center border-bottom">
                            <i class="bi bi-upc-scan fs-5 text-secondary me-3"></i>
                            <input type="text" class="form-control border-0 shadow-none px-0" id="employee_code"
                                name="employee_code"
                                value="<?= old('employee_code', $employee->employee_code ?? '') ?>">
                        </div>
                    </div>
                </div>
                <!-- <div class="col-md-6">
                    <label for="JobTitle" class=""><?= lang('Hr.jobTitle') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-award fs-5 text-secondary me-3"></i>
                        <input type="text" class="form-control border-0 shadow-none px-0" id="JobTitle" name="job_title" value="<?= old('job_title', $employee->job_title ?? '') ?>">
                    </div>
                </div> -->
                <!-- <div class="col-md-6">
                    <label for="job_code" class=""><?= lang('Hr.jobCode') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-hash fs-5 text-secondary me-3"></i>
                        <input type="text" class="form-control border-0 shadow-none px-0" id="job_code" name="job_code" value="<?= old('job_code', $employee->job_code ?? '') ?>">
                    </div>
                </div> -->
                <!-- <div class="col-md-6">
                    <label for="Jobgrade" class=""><?= lang('Hr.jobGrade') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-bar-chart-steps fs-5 text-secondary me-3"></i>
                        <input type="text" class="form-control border-0 shadow-none px-0" id="Jobgrade" name="grade" value="<?= old('grade', $employee->grade ?? '') ?>">
                    </div>
                </div> -->
                <div class="col-md-6">
                    <label for="supervisor" class=""><?= lang('Hr.supervisorStatus') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-person-video3 fs-5 text-secondary me-3"></i>
                        <select class="form-select border-0 shadow-none px-0" id="supervisor" name="supervisor">
                            <?php $currentsupervisorStatus = old('supervisor', $employee->supervisor ?? ''); ?>
                            <option selected disabled value="">Is this employee a supervisor?</option>
                            <option value="Yes" <?= $currentsupervisorStatus == 'Yes' ? 'selected' : '' ?>><?= lang('Hr.yes') ?></option>
                            <option value="No" <?= $currentsupervisorStatus == 'No' ? 'selected' : '' ?>><?= lang('Hr.no') ?></option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="supervisor" class=""><?= lang('Hr.supervisorStatus') ?></label>
                        <div class="line-input-group d-flex align-items-center border-bottom">
                            <i class="bi bi-person-video3 fs-5 text-secondary me-3"></i>
                            <select class="form-select border-0 shadow-none px-0" id="supervisor" name="supervisor">
                                <?php $currentsupervisorStatus = old('supervisor', $employee->supervisor ?? ''); ?>
                                <option selected disabled value="">Is this employee a supervisor?</option>
                                <option value="Yes" <?= $currentsupervisorStatus == 'Yes' ? 'selected' : '' ?>>
                                    <?= lang('Hr.yes') ?>
                                </option>
                                <option value="No" <?= $currentsupervisorStatus == 'No' ? 'selected' : '' ?>>
                                    <?= lang('Hr.no') ?>
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="department_id" class=""><?= lang('Hr.department') ?></label>
                        <div class="line-input-group d-flex align-items-center border-bottom">
                            <i class="bi bi-buildings fs-5 text-secondary me-3"></i>
                            <select name="department_id" id="department_id"
                                class="form-select border-0 shadow-none px-0">
                                <option value="" disabled <?= empty(old('department_id', $employee->department_id ?? '')) ? 'selected' : '' ?>><?= lang('Hr.department') ?></option>
                                <?php foreach ($departments as $department): ?>
                                    <option value="<?= esc($department->id) ?>" <?= old('department_id', $employee->department_id ?? '') == $department->id ? 'selected' : '' ?>>
                                        <?= esc($department->title) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                <div class="col-md-6">
                    <label for="select_supervisor"><?= lang('Hr.Supervisor') ?> <span class="text-danger">*</span></label>
                    <input type="hidden" id="supervisor_id" name="supervisor_id" value="<?= old('supervisor_id', '') ?>">
                    <div class="dropdown">
                        <button class="btn btn-light border w-100 text-start d-flex justify-content-between align-items-center" type="button" id="select_supervisor" data-bs-toggle="dropdown" aria-expanded="false">
                            <span id="selected_supervisor_text">
                                <?php if (empty($employee->supervisor_id)): ?>
                                    Select a supervisor
                                <?php else: ?>
                                    <?= esc($supervisor) ?>
                                <?php endif; ?>
                            </span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-down text-muted" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/>
                            </svg>
                        </button>
                        <div class="dropdown-menu w-100" aria-labelledby="select_supervisor" style="max-height: 300px; overflow-y: auto;">
                            <div class="px-2 mb-2">
                                <input type="search"
                                    class="form-control form-control-sm"
                                    placeholder="Search employees by name or code..."
                                    id="employee_search"
                                    name="employee_search"
                                    hx-post="<?= site_url(ADMIN_AREA . '/hr/employees/search') ?>"
                                    hx-trigger="keyup changed delay:300ms"
                                    hx-target="#employee_list"
                                    hx-swap="innerHTML"
                                    hx-include="[name='employee_search']"
                                    hx-indicator="#search-indicator">
                                <div id="search-indicator" class="htmx-indicator small text-muted">Searching...</div>
                            </div>
                        </div>
                        <div class="invalid-feedback">The supervisor is required.</div>
                    </div>

                    <div class="col-md-6">
                        <label for="branch_id" class=""><?= lang('Hr.branch') ?></label>
                        <div class="line-input-group d-flex align-items-center border-bottom">
                            <i class="bi bi-geo-alt fs-5 text-secondary me-3"></i>
                            <select name="branch_id" id="branch_id" class="form-select border-0 shadow-none px-0">
                                <option value="" disabled <?= empty(old('branch_id', $employee->branch_id ?? '')) ? 'selected' : '' ?>><?= lang('Hr.branch') ?></option>
                                <?php foreach ($branches as $branch): ?>
                                    <option value="<?= esc($branch->id) ?>" <?= old('branch_id', $employee->branch_id ?? '') == $branch->id ? 'selected' : '' ?>>
                                        <?= esc($branch->branch_name) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

            <!-- Hire Date Display -->
                <div class="col-md-6">
                    <label for="hire_date" class=""><?= lang('Hr.hireDate') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-calendar-plus fs-5 text-secondary me-3"></i>
                        
                        <?php
                            $hireDate = old('hire_date', $employee->hire_date ?? '');
                            [$y, $m, $d] = $hireDate ? explode('-', $hireDate) : ['', '', ''];
                            $currentYear = date('Y');
                            $months = [
                                1 => 'Jan',
                                2 => 'Feb',
                                3 => 'Mar',
                                4 => 'Apr',
                                5 => 'May',
                                6 => 'Jun',
                                7 => 'Jul',
                                8 => 'Aug',
                                9 => 'Sep',
                                10 => 'Oct',
                                11 => 'Nov',
                                12 => 'Dec',
                            ];
                            ?>

                            <div class="d-flex gap-2 w-100">
                                <select id="hire_day" class="form-select border-0 shadow-none flex-fill"
                                    onchange="updateHireDate()">
                                    <option value="" disabled <?= empty($d) ? 'selected' : '' ?>>Day</option>
                                    <?php for ($i = 1; $i <= 31; $i++): ?>
                                        <option value="<?= $i ?>" <?= (int) $d === $i ? 'selected' : '' ?>><?= $i ?></option>
                                    <?php endfor; ?>
                                </select>

                                <select id="hire_month" class="form-select border-0 shadow-none flex-fill"
                                    onchange="updateHireDate()">
                                    <option value="" disabled <?= empty($m) ? 'selected' : '' ?>>Month</option>
                                    <?php foreach ($months as $num => $name): ?>
                                        <option value="<?= $num ?>" <?= (int) $m === $num ? 'selected' : '' ?>><?= $name ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>

                                <select id="hire_year" class="form-select border-0 shadow-none flex-fill"
                                    onchange="updateHireDate()">
                                    <option value="" disabled <?= empty($y) ? 'selected' : '' ?>>Year</option>
                                    <?php for ($yr = $currentYear; $yr >= $currentYear - 100; $yr--): ?>
                                        <option value="<?= $yr ?>" <?= (int) $y === $yr ? 'selected' : '' ?>><?= $yr ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        <input type="hidden" id="hire_date" name="hire_date" value="<?= esc($hireDate) ?>">
                    </div>



                    <div class="col-md-6">
                        <label for="placeOfAssignment" class=""><?= lang('Hr.placeOfAssignment') ?></label>
                        <div class="line-input-group d-flex align-items-center border-bottom">
                            <i class="bi bi-pin-map fs-5 text-secondary me-3"></i>
                            <input type="text" class="form-control border-0 shadow-none px-0" id="placeOfAssignment"
                                name="place_of_assignment"
                                value="<?= old('place_of_assignment', $employee->place_of_assignment ?? '') ?>">
                        </div>
                    </div>

                <div class="col-md-6">
                    <label for="contract_working_days" class=""><?= lang('Hr.contractWorkingDays') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-calendar-week fs-5 text-secondary me-3"></i>
                        <input type="number" class="form-control border-0 shadow-none px-0" id="contract_working_days" name="contract_working_days" value="<?= old('contract_working_days', $employee->contract_working_days ?? '30') ?>">
                    </div>
                </div>                
                
                
           
                    <!-- Orientation -->
                    <div class="col-md-6">
                        <label for="contract_working_days" class=""><?= lang('Hr.contractWorkingDays') ?></label>
                        <div class="line-input-group d-flex align-items-center border-bottom">
                            <i class="bi bi-calendar-week fs-5 text-secondary me-3"></i>
                            <input type="number" class="form-control border-0 shadow-none px-0"
                                id="contract_working_days" name="contract_working_days"
                                value="<?= old('contract_working_days', $employee->contract_working_days ?? '30') ?>">
                        </div>
                    </div>

                    <!-- Induction -->
                    <div class="col-md-6 ">
                        <label for="induction" class=""><?= lang('Hr.induction') ?></label>
                        <div class="line-input-group d-flex align-items-center border-bottom">
                            <i class="bi bi-person-check fs-5 text-secondary me-3"></i>
                            <select class="form-select border-0 shadow-none px-0" id="induction" name="induction">
                                <?php $currentInduction = old('induction', $employee->induction ?? 'no'); ?>
                                <option value="no" <?= $currentInduction == 'no' ? 'selected' : '' ?>><?= lang('Hr.no') ?></option>
                                <option value="yes" <?= $currentInduction == 'yes' ? 'selected' : '' ?>><?= lang('Hr.yes') ?></option>
                            </select>
                        </div>
                    </div>
        

                <!-- <div class="col-md-6">
                    <label for="basic_salary" class=""><?= lang('Hr.basicSalary') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-cash-coin fs-5 text-secondary me-3"></i>
                        <input type="number" step="0.01" class="form-control border-0 shadow-none px-0" id="basic_salary" name="basic_salary" value="<?= old('basic_salary', $employee->basic_salary ?? '') ?>">
                    </div>
                </div> -->
                <!-- <div class="col-md-6">
                    <label for="allowedPension" class=""><?= lang('Hr.allowedPension') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-piggy-bank fs-5 text-secondary me-3"></i>
                        <select class="form-select border-0 shadow-none px-0" id="allowedPension" name="is_under_pension">
                            <?php $currentPensionStatus = old('is_under_pension', $employee->is_under_pension ?? ''); ?>
                            <option selected disabled value=""><?= lang('Hr.allowedPension') ?></option>
                            <option value="Yes" <?= $currentPensionStatus == 'Yes' ? 'selected' : '' ?>><?= lang('Hr.yes') ?></option>
                            <option value="No" <?= $currentPensionStatus == 'No' ? 'selected' : '' ?>><?= lang('Hr.no') ?></option>
                        </select>
                    </div>
                </div> -->
                <!-- <div class="col-md-6">
                    <label for="other_taxable_benefits" class=""><?= lang('Hr.otherTaxableBenefits') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-plus-slash-minus fs-5 text-secondary me-3"></i>
                        <input type="number" step="0.01" class="form-control border-0 shadow-none px-0" id="other_taxable_benefits" name="other_taxable_benefits" value="<?= old('other_taxable_benefits', $employee->other_taxable_benefits ?? '') ?>">
                    </div>
                </div> -->
                <!-- <div class="col-md-6">
                    <label for="non_taxable_allowance" class=""><?= lang('Hr.nonTaxableAllowance') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-graph-down fs-5 text-secondary me-3"></i>
                        <input type="number" step="0.01" class="form-control border-0 shadow-none px-0" id="non_taxable_allowance" name="non_taxable_allowance" value="<?= old('non_taxable_allowance', $employee->non_taxable_allowance ?? '') ?>">
                    </div>
                </div> -->
            </div>

            <div class="tab-pane fade" id="family" role="tabpanel" aria-labelledby="family-tab">
                <h4 class="fs-6 fw-bold d-flex align-items-center pt-3 pb-3 mb-3 text-dark">
                    <i data-lucide="baby" class="me-2 text-info" style="width:18px;"></i>
                    <?= lang('Hr.personalAndBirthDetails') ?>
                </h4>
                <div class="row g-4 mb-5 px-2">
                    <div class="col-12">
                        <label for="pobCity" class=""><?= lang('Hr.placeOfBirth') ?></label>
                        <div class="line-input-group d-flex align-items-center border-bottom">
                            <i class="bi bi-geo-alt-fill fs-5 text-secondary me-3" title="Place of Birth"></i>
                            <div class="row g-2 w-100">
                                <div class="col-md-4">
                                    <input type="text" class="form-control border-0 shadow-none px-0" id="pobCity"
                                        name="place_of_birth_city" placeholder="City"
                                        value="<?= old('place_of_birth_city', $employee->place_of_birth_city ?? '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control border-0 shadow-none px-0" id="pobRegion"
                                        name="place_of_birth_region" placeholder="Region"
                                        value="<?= old('place_of_birth_region', $employee->place_of_birth_region ?? '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control border-0 shadow-none px-0" id="pobw_k"
                                        name="place_of_birth_woreda_kebele" placeholder="Woreda/Kebele"
                                        value="<?= old('place_of_birth_woreda_kebele', $employee->place_of_birth_woreda_kebele ?? '') ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="marital_status" class=""><?= lang('Hr.maritalStatus') ?></label>
                        <div class="line-input-group d-flex align-items-center border-bottom">
                            <i class="bi bi-gem fs-5 text-secondary me-3"></i>
                            <select class="form-select border-0 shadow-none px-0" id="marital_status"
                                name="marital_status">
                                <?php $maritalStatus = old('marital_status', $employee->marital_status ?? ''); ?>
                                <option selected disabled value=""><?= lang('Hr.maritalStatus') ?></option>
                                <option value="single" <?= $maritalStatus == 'single' ? 'selected' : '' ?>>
                                    <?= lang('Hr.single') ?>
                                </option>
                                <option value="married" <?= $maritalStatus == 'married' ? 'selected' : '' ?>>
                                    <?= lang('Hr.married') ?>
                                </option>
                                <option value="divorced" <?= $maritalStatus == 'divorced' ? 'selected' : '' ?>>
                                    <?= lang('Hr.divorced') ?>
                                </option>
                                <option value="widowed" <?= $maritalStatus == 'widowed' ? 'selected' : '' ?>>
                                    <?= lang('Hr.widowed') ?>
                                </option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="physicalStatus" class=""><?= lang('Hr.physicalStatus') ?></label>
                        <div class="line-input-group d-flex align-items-center border-bottom">
                            <i class="bi bi-person-wheelchair fs-5 text-secondary me-3"></i>
                            <select class="form-select border-0 shadow-none px-0" id="physicalStatus"
                                name="physical_status">
                                <?php $currentStatus = old('physical_status', $employee->physical_status ?? ''); ?>
                                <option selected disabled value=""><?= lang('Hr.physicalStatus') ?></option>
                                <option value="fit" <?= $currentStatus == 'fit' ? 'selected' : '' ?>><?= lang('Hr.fit') ?>
                                </option>
                                <option value="disabled" <?= $currentStatus == 'disabled' ? 'selected' : '' ?>>
                                    <?= lang('Hr.disabled') ?>
                                </option>
                            </select>
                        </div>
                    </div>
                </div>

                <h4 class="fs-6 fw-bold d-flex align-items-center pt-3 pb-3 mb-3 text-dark">
                    <i data-lucide="contact-2" class="me-2 text-info" style="width:18px;"></i>
                    <span><?= lang('Hr.identificationAndContactInfo') ?></span>
                </h4>
                <div class="row g-4 px-2">
                    <div class="col-md-6">
                        <label for="companyId" class=""><?= lang('Hr.companyIdNumber') ?></label>
                        <div class="line-input-group d-flex align-items-center border-bottom">
                            <i class="bi bi-person-vcard fs-5 text-secondary me-3"></i>
                            <input type="text" class="form-control border-0 shadow-none px-0" id="companyId"
                                name="company_id_number"
                                value="<?= old('company_id_number', $employee->company_id_number ?? '') ?>">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="fileNumber" class=""><?= lang('Hr.fileNumber') ?></label>
                        <div class="line-input-group d-flex align-items-center border-bottom">
                            <i class="bi bi-folder2-open fs-5 text-secondary me-3"></i>
                            <input type="text" class="form-control border-0 shadow-none px-0" id="fileNumber"
                                name="file_number" value="<?= old('file_number', $employee->file_number ?? '') ?>">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="tin_number" class=""><?= lang('Hr.tinNumber') ?></label>
                        <div class="line-input-group d-flex align-items-center border-bottom">
                            <i class="bi bi-file-earmark-ruled fs-5 text-secondary me-3"></i>
                            <input type="text" class="form-control border-0 shadow-none px-0" id="tin_number"
                                name="tin_number" value="<?= old('tin_number', $employee->tin_number ?? '') ?>">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="nationalId" class=""><?= lang('Hr.nationalIdNumber') ?></label>
                        <div class="line-input-group d-flex align-items-center border-bottom">
                            <i class="bi bi-person-badge fs-5 text-secondary me-3"></i>
                            <input type="text" class="form-control border-0 shadow-none px-0" id="nationalId"
                                name="national_id_number"
                                value="<?= old('national_id_number', $employee->national_id_number ?? '') ?>">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="nationality" class=""><?= lang('Hr.nationality') ?> *</label>
                        <div class="line-input-group d-flex align-items-center border-bottom">
                            <i class="bi bi-flag fs-5 text-secondary me-3"></i>
                            <input type="text" id="nationality" class="form-control border-0 shadow-none px-0"
                                name="nationality" value="<?= old('nationality', $employee->nationality ?? '') ?>" />
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="postal_address" class=""><?= lang('Hr.poBox') ?></label>
                        <div class="line-input-group d-flex align-items-center border-bottom">
                            <i class="bi bi-mailbox fs-5 text-secondary me-3"></i>
                            <input type="text" class="form-control border-0 shadow-none px-0" id="postal_address"
                                name="postal_address"
                                value="<?= old('postal_address', $employee->postal_address ?? '') ?>">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="employee_cell_phone_number" class=""><?= lang('Hr.cellNumber') ?></label>
                        <div class="line-input-group d-flex align-items-center border-bottom">
                            <i class="bi bi-phone fs-5 text-secondary me-3"></i>
                            <span class="text-muted pe-2">+251</span>
                            <input type="text" class="form-control border-0 shadow-none px-0"
                                id="employee_cell_phone_number" name="cell_phone"
                                value="<?= old('cell_phone', $employee->cell_phone ?? '') ?>">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label for="employee_phone_number" class=""><?= lang('Hr.phoneNumber') ?></label>
                        <div class="line-input-group d-flex align-items-center border-bottom">
                            <i class="bi bi-telephone fs-5 text-secondary me-3"></i>
                            <span class="text-muted pe-2">+251</span>
                            <input type="text" class="form-control border-0 shadow-none px-0" id="employee_phone_number"
                                name="telephone_number"
                                value="<?= old('telephone_number', $employee->telephone_number ?? '') ?>">
                        </div>
                    </div>



                    <div class="col-md-6">
                        <label for="secondary_email" class=""><?= lang('Hr.secondaryEmail') ?></label>
                        <div class="line-input-group d-flex align-items-center border-bottom">
                            <i class="bi bi-envelope fs-5 text-secondary me-3"></i>
                            <input type="email" class="form-control border-0 shadow-none px-0" id="secondary_email"
                                name="secondary_email"
                                value="<?= old('secondary_email', $employee->secondary_email ?? '') ?>">
                        </div>
                    </div>



                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            const dropdownButton = document.getElementById('select_supervisor');
                            const selectedText = document.getElementById('selected_supervisor_text');
                            const hiddenInput = document.getElementById('supervisor_id');

                            // Handle selection (use event delegation for dynamic HTMX updates)
                            document.addEventListener('click', function (e) {
                                if (e.target.closest('.select-employee')) {
                                    e.preventDefault();
                                    const item = e.target.closest('.select-employee');
                                    const value = item.getAttribute('data-value');
                                    const text = item.getAttribute('data-text').trim();
                                    if (text) {
                                        selectedText.textContent = text;
                                        hiddenInput.value = value;
                                        dropdownButton.classList.remove('is-invalid');
                                        // Close the dropdown
                                        const dropdown = bootstrap.Dropdown.getInstance(dropdownButton);
                                        if (dropdown) dropdown.hide();
                                    }
                                }
                            });

                            // Handle old value on load
                            const oldValue = hiddenInput.value;
                            if (oldValue) {
                                // You can fetch and set the text for the old value if needed (via another HTMX call or JS)
                                selectedText.textContent = 'Selected (ID: ' + oldValue + ')'; // Placeholder; enhance as needed
                            }
                        });
                    </script>
                </div>
            </div>

            <div class="tab-pane fade" id="info" role="tabpanel" aria-labelledby="info-tab">
                <h4 class="fs-6 fw-bold d-flex align-items-center pt-3 pb-3 mb-3 text-dark">
                    <i data-lucide="shield" class="me-2 text-info" style="width:18px;"></i>
                    <?= lang('Hr.emergencyContact') ?>
                </h4>
                <div class="row g-4 mb-5 px-2">
                    <div class="col-12">
                        <label for="refname" class=""><?= lang('Hr.emergencyContactName') ?></label>
                        <div class="line-input-group d-flex align-items-center border-bottom">
                            <i class="bi bi-person fs-5 text-secondary me-3" title="Emergency Contact Name"></i>
                            <div class="row g-2 w-100">
                                <div class="col-md-4">
                                    <input type="text" class="form-control border-0 shadow-none px-0" id="refname"
                                        name="incident_ref_first_name"
                                        value="<?= old('incident_ref_first_name', $employee->incident_ref_first_name ?? '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control border-0 shadow-none px-0" id="refMname"
                                        name="incident_ref_middle_name"
                                        value="<?= old('incident_ref_middle_name', $employee->incident_ref_middle_name ?? '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control border-0 shadow-none px-0" id="refLname"
                                        name="incident_ref_last_name"
                                        value="<?= old('incident_ref_last_name', $employee->incident_ref_last_name ?? '') ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="phoneNumber" class=""><?= lang('Hr.emergencyContactPhone') ?></label>
                        <div class="line-input-group d-flex align-items-center border-bottom">
                            <i class="bi bi-telephone-inbound fs-5 text-secondary me-3"></i>
                            <span class="text-muted pe-2">+251</span>
                            <input type="text" class="form-control border-0 shadow-none px-0" id="phoneNumber"
                                name="incident_ref_telephone_number"
                                value="<?= old('incident_ref_telephone_number', $employee->incident_ref_telephone_number ?? '') ?>">
                        </div>
                    </div>
                    <div class="col-12">
                        <label for="incident_ref_city" class=""><?= lang('Hr.emergencyContactAddress') ?></label>
                        <div class="line-input-group d-flex align-items-center border-bottom">
                            <i class="bi bi-house-door fs-5 text-secondary me-3" title="Emergency Contact Address"></i>
                            <div class="row g-2 w-100">
                                <div class="col-md-3">
                                    <input type="text" class="form-control border-0 shadow-none px-0"
                                        id="incident_ref_city" name="incident_ref_city"
                                        value="<?= old('incident_ref_city', $employee->incident_ref_city ?? '') ?>">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control border-0 shadow-none px-0"
                                        id="incident_ref_woreda_kebele" name="incident_ref_woreda_kebele"
                                        value="<?= old('incident_ref_woreda_kebele', $employee->incident_ref_woreda_kebele ?? '') ?>">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control border-0 shadow-none px-0"
                                        id="incident_ref_home_number" name="incident_ref_home_number"
                                        value="<?= old('incident_ref_home_number', $employee->incident_ref_home_number ?? '') ?>">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control border-0 shadow-none px-0"
                                        id="incident_ref_pobox" name="incident_ref_pobox"
                                        value="<?= old('incident_ref_pobox', $employee->incident_ref_pobox ?? '') ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="spouse-details" <?= old('marital_status', $employee->marital_status ?? '') === 'single' ? 'class="d-none"' : '' ?>>
                    <h4 class="fs-6 fw-bold d-flex align-items-center pt-3 mb-3 pb-3 text-dark">
                        <i data-lucide="heart" class="me-2 text-danger" style="width:18px;"></i>
                        <span><?= lang('Hr.spouseDetails') ?></span>
                    </h4>
                    <div class="row g-4 px-2">
                        <div class="col-12">
                            <label for="spousname" class=""><?= lang('Hr.spouseName') ?></label>
                            <div class="line-input-group d-flex align-items-center border-bottom">
                                <i class="bi bi-person-heart fs-5 text-secondary me-3" title="Spouse Name"></i>
                                <div class="row g-2 w-100">
                                    <div class="col-md-4">
                                        <input type="text" class="form-control border-0 shadow-none px-0" id="spousname"
                                            name="spouse_first_name"
                                            value="<?= old('spouse_first_name', $employee->spouse_first_name ?? '') ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" class="form-control border-0 shadow-none px-0"
                                            id="spouseMname" name="spouse_middle_name"
                                            value="<?= old('spouse_middle_name', $employee->spouse_middle_name ?? '') ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" class="form-control border-0 shadow-none px-0"
                                            id="spouseLname" name="spouse_last_name"
                                            value="<?= old('spouse_last_name', $employee->spouse_last_name ?? '') ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="spouse_telephone_number" class=""><?= lang('Hr.spousePhone') ?></label>
                            <div class="line-input-group d-flex align-items-center border-bottom">
                                <i class="bi bi-phone fs-5 text-secondary me-3"></i>
                                <span class="text-muted pe-2">+251</span>
                                <input type="text" class="form-control border-0 shadow-none px-0"
                                    id="spouse_telephone_number" name="spouse_telephone_number"
                                    value="<?= old('spouse_telephone_number', $employee->spouse_telephone_number ?? '') ?>">
                            </div>
                        </div>
                        <div class="col-12">
                            <label for="spouse_city" class=""><?= lang('Hr.spouseAddress') ?></label>
                            <div class="line-input-group d-flex align-items-center border-bottom">
                                <i class="bi bi-house-heart fs-5 text-secondary me-3" title="Spouse's Address"></i>
                                <div class="row g-2 w-100">
                                    <div class="col-md-3">
                                        <input type="text" class="form-control border-0 shadow-none px-0"
                                            id="spouse_city" name="spouse_city"
                                            value="<?= old('spouse_city', $employee->spouse_city ?? '') ?>">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" class="form-control border-0 shadow-none px-0"
                                            id="spouse_woreda_kebele" name="spouse_woreda_kebele"
                                            value="<?= old('spouse_woreda_kebele', $employee->spouse_woreda_kebele ?? '') ?>">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" class="form-control border-0 shadow-none px-0"
                                            id="spouse_home_number" name="spouse_home_number"
                                            value="<?= old('spouse_home_number', $employee->spouse_home_number ?? '') ?>">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" class="form-control border-0 shadow-none px-0"
                                            id="spouse_pobox" name="spouse_pobox"
                                            value="<?= old('spouse_pobox', $employee->spouse_pobox ?? '') ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="position-history" role="tabpanel" aria-labelledby="position-history-tab">
            <h4 class="fs-6 fw-bold d-flex align-items-center pt-3 pb-3 mb-3 text-dark">
                <i class="bi bi-clock-history me-2 text-info fs-5"></i>
                <span>Position History</span>
            </h4>

            <div class="card mb-4">
                <div class="card-body">
                    <?php
                        /** @var array $positionHistory */
                        $positionHistory = $positionHistory ?? [];
                    ?>

                    <?php if (empty($employee->id ?? null)): ?>
                        <p class="text-muted mb-0">Save the employee first to start tracking position history.</p>
                    <?php elseif (empty($positionHistory)): ?>
                        <p class="text-muted mb-0">No position changes recorded yet.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th class="px-3 py-2"> <?= lang('Hr.positon') ?></th>
                                        <th class="px-3 py-2"> <?= lang('Hr.grade') ?></th>
                                        <th class="px-3 py-2"> <?= lang('Hr.level') ?></th>
                                        <th class="px-3 py-2"> <?= lang('Hr.salary') ?></th>
                                        <th class="px-3 py-2"> <?= lang('Hr.startDate') ?></th>
                                        <th class="px-3 py-2"> <?= lang('Hr.endDate') ?></th>
                                        <th class="px-3 py-2"> <?= lang('Hr.reason') ?></th>
                                        <th class="px-3 py-2 text-end"> <?= lang('Hr.actions') ?></th>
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
                                                <?= esc($assignment->start_date ?? 'N/A') ?>
                                            </td>
                                            <td class="px-3 py-2">
                                                <?= esc($assignment->end_date ?? 'Current') ?>
                                            </td>
                                            <td class="px-3 py-2">
                                                <?= esc($assignment->reason ?? '-') ?>
                                            </td>
                                            <td class="px-3 py-2 text-end">
                                                <div class="btn-group btn-group-sm" role="group">
                                                    <button type="button"
                                                            class="btn btn-outline-primary"
                                                            hx-get="<?= $adminLink . 'editPositionAssignment/' . (int) $assignment->id ?>"
                                                            hx-target="#modals-container"
                                                            hx-trigger="click"
                                                            hx-swap="innerHTML"
                                                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </button>

                                                    <button type="button"
                                                            class="btn btn-outline-danger"
                                                            hx-get="<?= $adminLink . 'loadRemovePositionAssignmentModal/' . (int) $assignment->id ?>"
                                                            hx-target="#modals-container"
                                                            hx-trigger="click"
                                                            hx-swap="innerHTML"
                                                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="payroll" role="tabpanel" aria-labelledby="payroll-tab">
    
                <!-- Payroll Settings Section -->
                <h4 class="fs-6 fw-bold d-flex align-items-center pt-3 pb-3 mb-3 text-dark">
                    <i data-lucide="settings" class="me-2 text-info" style="width:18px;"></i>
                    <span>Payroll Settings</span>
                </h4>

            <div class="row g-4 mb-5 px-2">
                <?php
                    $positionAssignment = $positionAssignment ?? null;
                    $positionsOptions   = $positionsOptions ?? [];
                    $gradesOptions      = $gradesOptions ?? [];
                    $levelsGrouped      = $levelsGrouped ?? [];
                    $positionsMetaMap   = $positionsMetaMap ?? [];
                    $gradeMetaMap       = $gradeMetaMap ?? [];

                    $selectedPositionId  = old('position_id', $positionAssignment->position_id ?? '');
                    $selectedGradeId     = old('position_grade_id', $positionAssignment->grade_id ?? '');
                    $selectedLevelId     = old('position_level_id', $positionAssignment->level_id ?? '');
                    $positionStartDate   = old('position_start_date', $positionAssignment->start_date ?? ($employee->hire_date ?? date('Y-m-d')));
                    $positionReason      = old('position_reason', $positionAssignment->reason ?? '');
                    $positionSalaryValue = old('position_salary', $positionAssignment->salary ?? $employee->basic_salary ?? '');
                    $levelsForGrade      = $selectedGradeId && isset($levelsGrouped[(string) $selectedGradeId])
                        ? $levelsGrouped[(string) $selectedGradeId]
                        : [];

                    $selectPositionLabel = lang('Jobs.selectPosition');
                    $selectGradeLabel    = lang('Jobs.selectGrade');
                    $selectLevelLabel    = lang('Jobs.selectLevel');
                    if ($selectPositionLabel === 'Jobs.selectPosition') {
                        $selectPositionLabel = 'Select position';
                    }
                    if ($selectGradeLabel === 'Jobs.selectGrade') {
                        $selectGradeLabel = 'Select grade';
                    }
                    if ($selectLevelLabel === 'Jobs.selectLevel') {
                        $selectLevelLabel = 'Select level';
                    }
                ?>

                <input type="hidden" name="employee_position_id" value="<?= old('employee_position_id', $positionAssignment->id ?? '') ?>">

                <div class="col-md-6">
                    <label for="position_id" class="">Position</label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-briefcase fs-5 text-secondary me-3"></i>
                        <select class="form-select border-0 shadow-none px-0" id="position_id" name="position_id">
                            <option value=""><?= esc($selectPositionLabel) ?></option>
                            <?php foreach ($positionsOptions as $positionOption): ?>
                                <option value="<?= esc($positionOption->id) ?>" <?= (string) $selectedPositionId === (string) $positionOption->id ? 'selected' : '' ?>>
                                    <?= esc($positionOption->title) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="position_grade_id" class="">Grade</label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-bar-chart fs-5 text-secondary me-3"></i>
                        <select class="form-select border-0 shadow-none px-0" id="position_grade_id" name="position_grade_id">
                            <option value=""><?= esc($selectGradeLabel) ?></option>
                            <?php foreach ($gradesOptions as $gradeOption): ?>
                                <option value="<?= esc($gradeOption->id) ?>" <?= (string) $selectedGradeId === (string) $gradeOption->id ? 'selected' : '' ?>>
                                    <?= esc(trim($gradeOption->code . ' - ' . $gradeOption->name)) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="position_level_id" class="">Level</label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-layers fs-5 text-secondary me-3"></i>
                        <select class="form-select border-0 shadow-none px-0" id="position_level_id" name="position_level_id" data-selected="<?= esc($selectedLevelId) ?>">
                            <option value=""><?= esc($selectLevelLabel) ?></option>
                            <?php foreach ($levelsForGrade as $level): ?>
                                <option value="<?= esc($level['id']) ?>" data-salary="<?= esc($level['salary']) ?>" <?= (string) $selectedLevelId === (string) $level['id'] ? 'selected' : '' ?>>
                                    <?= esc($level['label']) ?> (<?= esc(number_format($level['salary'], 2)) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="position_salary" class="">Base Salary (ETB)</label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-currency-dollar fs-5 text-secondary me-3"></i>
                        <input type="number" step="0.01" class="form-control border-0 shadow-none px-0" id="position_salary" name="position_salary" value="<?= esc($positionSalaryValue) ?>" readonly>
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="position_start_date" class="">Effective Date</label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-calendar-event fs-5 text-secondary me-3"></i>
                        <input type="date" class="form-control border-0 shadow-none px-0" id="position_start_date" name="position_start_date" value="<?= esc($positionStartDate) ?>">
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="position_reason" class="">Change Reason</label>
                    <div class="line-input-group d-flex align-items-start border-bottom">
                        <i class="bi bi-chat-text fs-5 text-secondary me-3 mt-1"></i>
                        <textarea class="form-control border-0 shadow-none px-0" id="position_reason" name="position_reason" rows="2" placeholder="Optional"><?= esc($positionReason) ?></textarea>
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="labour_union_member" class="">Labour Union Member</label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-people fs-5 text-secondary me-3"></i>
                        <select class="form-select border-0 shadow-none px-0" id="labour_union_member" name="labour_union_member">
                            <?php $unionStatus = old('labour_union_member', $employee->labour_union_member ?? 0); ?>
                            <option value="0" <?= $unionStatus == 0 ? 'selected' : '' ?>>No</option>
                            <option value="1" <?= $unionStatus == 1 ? 'selected' : '' ?>>Yes</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="provident_fund_plan_code" class="">Provident Fund Plan</label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-piggy-bank fs-5 text-secondary me-3"></i>
                        <select class="form-select border-0 shadow-none px-0" id="provident_fund_plan_code" name="provident_fund_plan_code">
                            <option value="">Select Provident Fund Plan</option>
                            <?php if (isset($providentFundPlans) && !empty($providentFundPlans)): ?>
                                <?php foreach ($providentFundPlans as $plan): ?>
                                    <?php $selected = old('provident_fund_plan_code', $employee->provident_fund_plan_code ?? '') == $plan->plan_code ? 'selected' : ''; ?>
                                    <option value="<?= esc($plan->plan_code) ?>" <?= $selected ?>>
                                        <?= esc($plan->plan_code) ?> - <?= esc($plan->plan_name) ?>
                                        (Employee: <?= esc($plan->employee_share_percent) ?>%, Employer: <?= esc($plan->employer_share_percent) ?>%)
                                    </option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="PF7" <?= old('provident_fund_plan_code', $employee->provident_fund_plan_code ?? '') == 'PF7' ? 'selected' : '' ?>>PF7 - 7% Total Plan</option>
                                <option value="PF25" <?= old('provident_fund_plan_code', $employee->provident_fund_plan_code ?? '') == 'PF25' ? 'selected' : '' ?>>PF25 - 25% Total Plan</option>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="pension_rule_code" class="">Pension Rule</label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-shield-check fs-5 text-secondary me-3"></i>
                        <select class="form-select border-0 shadow-none px-0" id="pension_rule_code" name="pension_rule_code">
                            <option value="">Select Pension Rule</option>
                            <?php if (isset($pensionRules) && !empty($pensionRules)): ?>
                                <?php foreach ($pensionRules as $rule): ?>
                                    <?php $selected = old('pension_rule_code', $employee->pension_rule_code ?? '') == $rule->rule_code ? 'selected' : ''; ?>
                                    <option value="<?= esc($rule->rule_code) ?>" <?= $selected ?>>
                                        <?= esc($rule->rule_code) ?> - <?= esc($rule->rule_name) ?>
                                        (Employee: <?= esc($rule->employee_contribution_rate) ?>%, Employer: <?= esc($rule->employer_contribution_rate) ?>%)
                                    </option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="STANDARD" <?= old('pension_rule_code', $employee->pension_rule_code ?? '') == 'STANDARD' ? 'selected' : '' ?>>STANDARD - 11% Pension Plan</option>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>

                <div class="col-md-12">
                    <label for="provident_fund_bank_account" class="">Provident Fund Bank Account</label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-bank fs-5 text-secondary me-3"></i>
                        <input type="text" class="form-control border-0 shadow-none px-0" id="provident_fund_bank_account" name="provident_fund_bank_account" value="<?= old('provident_fund_bank_account', $employee->provident_fund_bank_account ?? '') ?>">
                    </div>
                </div>
    </div>
    
    <!-- Inline status message for payroll save -->
    <div class="row px-2 mb-2">
        <div class="col-12">
            <div id="payroll-settings-message" class="alert d-none mb-0" role="alert"></div>
        </div>
    </div>

    <!-- Save Button for Payroll Settings -->
    <div class="row px-2 mb-4">
        <div class="col-12">
            <button type="button" class="btn btn-primary" onclick="savePayrollSettings()">
                <i class="bi bi-save me-1"></i> Save Payroll Settings
            </button>
        </div>
    </div>

                <!-- Save Button for Payroll Settings -->
                <div class="row px-2 mb-4">
                    <div class="col-12">
                        <button type="button" class="btn btn-primary" onclick="savePayrollSettings()">
                            <i class="bi bi-save me-1"></i> Save Payroll Settings
                        </button>
                    </div>
                </div>

                <!-- Bank Accounts Section -->
                <h4 class="fs-6 fw-bold d-flex align-items-center pt-3 pb-3 mb-3 text-dark">
                    <i data-lucide="credit-card" class="me-2 text-info" style="width:18px;"></i>
                    <span>Bank Accounts</span>
                </h4>

                <div class="card mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0">Employee Bank Accounts</h6>
                            <button type="button" class="btn btn-outline-primary btn-sm rounded-pill"
                                hx-get="<?= $adminLink . 'addBankAccount/' . esc($hash_id ?? $employee->hash_id ?? '') ?>"
                                hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" <?= empty($hash_id ?? $employee->hash_id ?? '') ? 'disabled title="Save employee first"' : '' ?>
                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                <i class="bi bi-plus-circle me-1"></i> Add Bank Account
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-borderless table-hover align-middle table-sm"
                                id="bank-accounts-table">
                                <thead>
                                    <tr>
                                        <th class="px-4 py-3">Bank</th>
                                        <th class="px-4 py-3">Account Number</th>
                                        <th class="px-4 py-3">Primary</th>
                                        <th class="px-4 py-3">Status</th>
                                        <th class="px-4 py-3 text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">No bank accounts added yet
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Benefits Section -->
                <h4 class="fs-6 fw-bold d-flex align-items-center pt-3 pb-3 mb-3 text-dark">
                    <i data-lucide="gift" class="me-2 text-info" style="width:18px;"></i>
                    <span>Employee Benefits</span>
                </h4>

                <div class="card mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0">Active Benefits</h6>
                            <button type="button" class="btn btn-outline-primary btn-sm rounded-pill"
                                hx-get="<?= $adminLink . 'addBenefit/' . esc($hash_id ?? $employee->hash_id ?? '') ?>"
                                hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" <?= empty($hash_id ?? $employee->hash_id ?? '') ? 'disabled title="Save employee first"' : '' ?>
                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                <i class="bi bi-plus-circle me-1"></i> Add Benefit
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-borderless table-hover align-middle table-sm" id="benefits-table">
                                <thead>
                                    <tr>
                                        <th class="px-4 py-3">Benefit Type</th>
                                        <th class="px-4 py-3">Effective Date</th>
                                        <th class="px-4 py-3">End Date</th>
                                        <th class="px-4 py-3">Status</th>
                                        <th class="px-4 py-3 text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">No benefits assigned yet
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- Employee Deductions Section -->
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-bottom-0 py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-0 fw-semibold text-dark">
                                    <i class="bi bi-dash-circle text-danger me-2"></i>Employee Deductions
                                </h6>
                                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill"
                                    hx-get="<?= $adminLink . 'addDeduction/' . esc($hash_id ?? $employee->hash_id ?? '') ?>"
                                    hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                    <?= empty($hash_id ?? $employee->hash_id ?? '') ? 'disabled title="Save employee first"' : '' ?>
                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                    <i class="bi bi-dash-circle me-1"></i> Add Deduction
                                </button>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-borderless table-hover align-middle table-sm"
                                    id="deductions-table">
                                    <thead>
                                        <tr>
                                            <th class="px-4 py-3">Deduction Type</th>
                                            <th class="px-4 py-3">Effective Date</th>
                                            <th class="px-4 py-3">End Date</th>
                                            <th class="px-4 py-3">Status</th>
                                            <th class="px-4 py-3 text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">No deductions assigned
                                                yet</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Vehicle Assignment Section -->
                <h4 class="fs-6 fw-bold d-flex align-items-center pt-3 pb-3 mb-3 text-dark">
                    <i data-lucide="car" class="me-2 text-info" style="width:18px;"></i>
                    <span>Vehicle Assignment</span>
                </h4>

                <div class="card mb-4">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="mb-0">Assigned Vehicles</h6>
                            <button type="button" class="btn btn-outline-primary btn-sm rounded-pill"
                                hx-get="<?= $adminLink . 'assignVehicle/' . esc($hash_id ?? $employee->hash_id ?? '') ?>"
                                hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML" <?= empty($hash_id ?? $employee->hash_id ?? '') ? 'disabled title="Save employee first"' : '' ?>
                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                <i class="bi bi-plus-circle me-1"></i> Assign Vehicle
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-borderless table-hover align-middle table-sm"
                                id="vehicles-assignment-table">
                                <thead>
                                    <tr>
                                        <th class="px-4 py-3">Vehicle</th>
                                        <th class="px-4 py-3">Plate Number</th>
                                        <th class="px-4 py-3">Assigned Date</th>
                                        <th class="px-4 py-3">Return Date</th>
                                        <th class="px-4 py-3">Status</th>
                                        <th class="px-4 py-3 text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">No vehicles assigned yet
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<script>
        (function () {
            const positionsMeta = <?= json_encode($positionsMetaMap ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>;
            const levelsByGrade = <?= json_encode($levelsGrouped ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>;
            const gradeMeta     = <?= json_encode($gradeMetaMap ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?>;
            const defaultLevelText = <?= json_encode($selectLevelLabel ?? 'Select level') ?>;

            const positionSelect   = document.getElementById('position_id');
            const gradeSelect      = document.getElementById('position_grade_id');
            const levelSelect      = document.getElementById('position_level_id');
            const salaryInput      = document.getElementById('position_salary');
            const basicSalaryInput = document.getElementById('basic_salary');
            const jobTitleInput    = document.getElementById('JobTitle');
            const gradeTextInput   = document.getElementById('Jobgrade');
            const selectedLevelId  = levelSelect ? levelSelect.getAttribute('data-selected') : null;

            const formatSalaryDisplay = (value) => {
                if (value === null || value === undefined || value === '') {
                    return '';
                }
                return Number(value).toLocaleString(undefined, {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2,
                });
            };

            const updateSalary = (value) => {
                if (salaryInput) {
                    salaryInput.value = value || '';
                }
                if (basicSalaryInput) {
                    basicSalaryInput.value = value || '';
                }
            };

            const syncGradeText = (gradeId) => {
                if (!gradeTextInput) {
                    return;
                }
                if (!gradeId || !gradeMeta[gradeId]) {
                    gradeTextInput.value = '';
                    return;
                }
                const meta  = gradeMeta[gradeId];
                const parts = [];
                if (meta.code) {
                    parts.push(meta.code);
                }
                if (meta.name) {
                    parts.push(meta.name);
                }
                gradeTextInput.value = parts.join(' - ');
            };

            const populateLevels = (gradeId, presetLevelId) => {
                if (!levelSelect) {
                    return;
                }
                levelSelect.innerHTML = `<option value="">${defaultLevelText}</option>`;
                if (!gradeId || !levelsByGrade[gradeId]) {
                    levelSelect.dataset.selected = '';
                    return;
                }

                levelsByGrade[gradeId].forEach((level) => {
                    const option      = document.createElement('option');
                    option.value      = level.id;
                    option.dataset.salary = level.salary;
                    option.textContent    = `${level.label} (${formatSalaryDisplay(level.salary)})`;
                    if (presetLevelId && String(presetLevelId) === String(level.id)) {
                        option.selected = true;
                    }
                    levelSelect.appendChild(option);
                });

                levelSelect.dataset.selected = presetLevelId || '';
            };

            const updateSalaryFromLevel = () => {
                if (!levelSelect) {
                    return;
                }
                const selectedOption = levelSelect.options[levelSelect.selectedIndex];
                const salary         = selectedOption && selectedOption.dataset.salary ? selectedOption.dataset.salary : '';
                if (salary) {
                    updateSalary(salary);
                }
            };

            if (gradeSelect) {
                gradeSelect.addEventListener('change', () => {
                    const gradeId = gradeSelect.value || null;
                    populateLevels(gradeId, null);
                    syncGradeText(gradeId);
                });
            }

            if (levelSelect) {
                levelSelect.addEventListener('change', updateSalaryFromLevel);
            }

            if (positionSelect) {
                positionSelect.addEventListener('change', () => {
                    const meta = positionsMeta[positionSelect.value] || null;
                    if (meta && gradeSelect) {
                        const gradeId = meta.grade_id ? String(meta.grade_id) : '';
                        gradeSelect.value = gradeId;
                        syncGradeText(gradeId || null);
                        populateLevels(gradeId || null, meta.level_id || null);
                        updateSalaryFromLevel();
                    }
                    if (meta && jobTitleInput) {
                        jobTitleInput.value = meta.title || '';
                    }
                });
            }

            document.addEventListener('DOMContentLoaded', () => {
                if (gradeSelect && gradeSelect.value) {
                    populateLevels(gradeSelect.value, selectedLevelId);
                    syncGradeText(gradeSelect.value);
                }
                if (!salaryInput || !salaryInput.value) {
                    updateSalaryFromLevel();
                } else {
                    updateSalary(salaryInput.value);
                }
            });
        })();

        let currentEmployeeId = <?= isset($employee) && $employee ? $employee->id : 'null' ?>;
        let currentEmployeeHashId = '<?= !empty($hash_id ?? '') ? $hash_id : ($employee->hash_id ?? '') ?>';
        
        document.addEventListener('DOMContentLoaded', function() {
            if (currentEmployeeHashId) {
                loadPayrollSettings();
                loadBankAccounts();
                loadBenefits();
                loadDeductions();
                loadVehicleAssignments();
            }
            
            const payrollTab = document.getElementById('payroll-tab');
            if (payrollTab) {
                payrollTab.addEventListener('shown.bs.tab', function (e) {
                    if (currentEmployeeHashId) {
                        loadPayrollSettings();
                        loadBankAccounts();
                        loadBenefits();
                        loadDeductions();
                        loadVehicleAssignments();
                    }

        function setPayrollMessage(type, message) {
            const el = document.getElementById('payroll-settings-message');
            if (!el) {
                return;
            }

            let typeClass = 'alert-info';
            if (type === 'success') {
                typeClass = 'alert-success';
            } else if (type === 'error') {
                typeClass = 'alert-danger';
            } else if (type === 'warning') {
                typeClass = 'alert-warning';
            }

            el.className = 'alert mb-0 ' + typeClass;
            el.textContent = message;
            el.classList.remove('d-none');
        }

        function clearPayrollMessage() {
            const el = document.getElementById('payroll-settings-message');
            if (!el) {
                return;
            }
            el.classList.add('d-none');
            el.textContent = '';
        }

        function savePayrollSettings() {
            const basicSalaryEl        = document.getElementById('position_salary');
            const labourUnionEl        = document.getElementById('labour_union_member');
            const pfPlanEl             = document.getElementById('provident_fund_plan_code');
            const pensionRuleEl        = document.getElementById('pension_rule_code');
            const pfBankEl             = document.getElementById('provident_fund_bank_account');

            // Position assignment fields (for employee_positions table)
            const positionIdEl         = document.getElementById('position_id');
            const positionGradeIdEl    = document.getElementById('position_grade_id');
            const positionLevelIdEl    = document.getElementById('position_level_id');
            const positionStartDateEl  = document.getElementById('position_start_date');
            const positionReasonEl     = document.getElementById('position_reason');
            const assignmentIdEl       = document.querySelector('input[name="employee_position_id"]');
            
            if (!currentEmployeeId) {
                console.warn('[PAYROLL][SAVE] currentEmployeeId is not set; user must save the employee first.');
                setPayrollMessage('warning', 'Please save the employee first before saving payroll settings.');
                return;
            }

            if (!basicSalaryEl || !labourUnionEl || !pfPlanEl || !pensionRuleEl || !pfBankEl) {
                console.error('[PAYROLL][SAVE] One or more required form elements are missing.', {
                    hasBasicSalaryEl: !!basicSalaryEl,
                    hasLabourUnionEl: !!labourUnionEl,
                    hasPfPlanEl: !!pfPlanEl,
                    hasPensionRuleEl: !!pensionRuleEl,
                    hasPfBankEl: !!pfBankEl,
                });
                setPayrollMessage('error', 'Form elements not found. Please refresh the page and try again.');
                return;
            }
            
            const formData = new FormData();
            // Send both numeric employee_id and hash-based identifier; backend now
            // prefers employee_hash_id for consistency with getPayrollSettings.
            formData.append('employee_id', currentEmployeeId);
            if (currentEmployeeHashId) {
                formData.append('employee_hash_id', currentEmployeeHashId);
            }

            // Update employee's basic salary
            formData.append('basic_salary', basicSalaryEl ? basicSalaryEl.value : '');

            // Also provide the position salary field expected by persistEmployeePosition
            formData.append('position_salary', basicSalaryEl ? basicSalaryEl.value : '');

            // Payroll-related fields
            formData.append('labour_union_member', labourUnionEl.value);
            formData.append('provident_fund_plan_code', pfPlanEl.value);
            formData.append('pension_rule_code', pensionRuleEl.value);
            formData.append('provident_fund_bank_account', pfBankEl.value);

            // Position assignment fields used to populate employee_positions
            if (positionIdEl) {
                formData.append('position_id', positionIdEl.value);
            }
            if (positionGradeIdEl) {
                formData.append('position_grade_id', positionGradeIdEl.value);
            }
            if (positionLevelIdEl) {
                formData.append('position_level_id', positionLevelIdEl.value);
            }
            if (positionStartDateEl) {
                formData.append('position_start_date', positionStartDateEl.value);
            }
            if (positionReasonEl) {
                formData.append('position_reason', positionReasonEl.value);
            }
            if (assignmentIdEl) {
                formData.append('employee_position_id', assignmentIdEl.value);
            }

            // Log outgoing payroll payload for debugging
            const payrollDebugPayload = {
                employee_id: currentEmployeeId,
                employee_hash_id: currentEmployeeHashId || null,

                basic_salary: basicSalaryEl ? basicSalaryEl.value : '',
                position_salary: basicSalaryEl ? basicSalaryEl.value : '',
                labour_union_member: labourUnionEl ? labourUnionEl.value : null,
                provident_fund_plan_code: pfPlanEl ? pfPlanEl.value : null,
                pension_rule_code: pensionRuleEl ? pensionRuleEl.value : null,
                provident_fund_bank_account: pfBankEl ? pfBankEl.value : null,
                position_id: positionIdEl ? positionIdEl.value : null,
                position_grade_id: positionGradeIdEl ? positionGradeIdEl.value : null,
                position_level_id: positionLevelIdEl ? positionLevelIdEl.value : null,
                position_start_date: positionStartDateEl ? positionStartDateEl.value : null,
                position_reason: positionReasonEl ? positionReasonEl.value : null,
                employee_position_id: assignmentIdEl ? assignmentIdEl.value : null,
            };
            console.log('[PAYROLL][SAVE] About to send payroll settings payload to backend:', payrollDebugPayload);
            console.log('[PAYROLL][SAVE] FormData keys being sent:', Array.from(formData.keys()));

            // Clear previous inline status before sending a new request
            clearPayrollMessage();

            fetch('<?= site_url(ADMIN_AREA . '/hr/employees/savePayrollSettings') ?>', {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'  
                },
                body: formData
            })
            .then(response => {
                console.log('[PAYROLL][SAVE] Raw Response from savePayrollSettings:', response);
                return response.json().catch(err => {
                    console.error('[PAYROLL][SAVE] Failed to parse JSON response from savePayrollSettings.', err);
                    throw err;
                });
            })
            .then(data => {
                console.log('[PAYROLL][SAVE] Parsed JSON response from savePayrollSettings:', data);
                if (data.success) {
                    setPayrollMessage('success', 'Payroll settings saved successfully.');
                    loadPayrollSettings();
                } else {
                    console.warn('[PAYROLL][SAVE] Backend reported failure:', data);
                    setPayrollMessage('error', data.message || 'Unknown error while saving payroll settings.');
                }
            })
            .catch(error => {
                console.error('[PAYROLL][SAVE] Fetch/processing error while saving payroll settings:', error);
                setPayrollMessage('error', 'An error occurred while saving payroll settings: ' + error.message);
            });
        }

        function loadPayrollSettings() {
            if (!currentEmployeeHashId) {
                return;
            }

            console.log('[PAYROLL][LOAD] Requesting payroll settings for hash ID:', currentEmployeeHashId);

            const url = `<?= site_url(ADMIN_AREA . '/hr/employees/getPayrollSettings') ?>/${currentEmployeeHashId}`;
            
            fetch(url, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                console.log('[PAYROLL][LOAD] Raw Response from getPayrollSettings:', response);
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('[PAYROLL][LOAD] Parsed JSON payload from getPayrollSettings:', data);
                if (data.success) {
                    const employee = data.employee;
                    
                    // Update Basic Salary (position & main field)
                    const positionSalaryEl = document.getElementById('position_salary');
                    const mainBasicSalaryEl = document.getElementById('basic_salary');
                    if (employee.basic_salary) {
                        if (positionSalaryEl) {
                            positionSalaryEl.value = employee.basic_salary;
                        }
                        if (mainBasicSalaryEl) {
                            mainBasicSalaryEl.value = employee.basic_salary;
                        }
                    }
                    
                    // Update Labour Union Member
                    const labourUnionEl = document.getElementById('labour_union_member');
                    const pfPlanEl = document.getElementById('provident_fund_plan_code');
                    const pensionRuleEl = document.getElementById('pension_rule_code');
                    const pfBankEl = document.getElementById('provident_fund_bank_account');

                    if (!basicSalaryEl || !labourUnionEl || !pfPlanEl || !pensionRuleEl || !pfBankEl) {
                        alert('Error: Form elements not found. Please refresh the page and try again.');
                        return;
                    }

                    // --- Restore position / grade / level selection ---
                    const positionSelect   = document.getElementById('position_id');
                    const gradeSelect      = document.getElementById('position_grade_id');
                    const levelSelect      = document.getElementById('position_level_id');
                    const startDateEl      = document.getElementById('position_start_date');
                    const reasonEl         = document.getElementById('position_reason');
                    const assignmentIdEl   = document.querySelector('input[name="employee_position_id"]');

                    // Set the saved position, grade, and level. We rely on the
                    // existing change handlers wired up earlier in this script
                    // to rebuild levels and update salary when grade/level
                    // changes.
                    if (positionSelect && employee.position_id) {
                        positionSelect.value = String(employee.position_id);
                    }

                    if (gradeSelect && employee.position_grade_id) {
                        gradeSelect.value = String(employee.position_grade_id);
                        // Trigger the grade change handler so it repopulates
                        // the level options and updates the read-only grade
                        // text.
                        gradeSelect.dispatchEvent(new Event('change'));
                    }

                    if (levelSelect && employee.position_level_id) {
                        levelSelect.value = String(employee.position_level_id);
                        // Trigger the level change handler so salary is synced
                        // from the selected level.
                        levelSelect.dispatchEvent(new Event('change'));
                    }

                    if (startDateEl && employee.position_start_date) {
                        startDateEl.value = employee.position_start_date;
                    }

                    if (reasonEl && typeof employee.position_reason !== 'undefined') {
                        reasonEl.value = employee.position_reason || '';
                    }

                    if (assignmentIdEl && employee.employee_position_id) {
                        assignmentIdEl.value = employee.employee_position_id;
                    }
                } else {
                    console.warn('[PAYROLL][LOAD] Backend getPayrollSettings returned success = false:', data);
                }
            })
            .catch(error => {
                console.error('[PAYROLL][LOAD] Error loading payroll settings:', error);
            });
        }

        function loadBankAccounts() {
    if (!currentEmployeeHashId) {
        return;
    }
    
    const url = `<?= site_url(ADMIN_AREA . '/hr/employees/getBankAccounts') ?>/${currentEmployeeHashId}`;
    
    fetch(url)
    .then(response => response.text()) 
    .then(rawResponse => {
        
        try {
            const data = JSON.parse(rawResponse);
            
            const tbody = document.querySelector('#bank-accounts-table tbody');
            tbody.innerHTML = '';
            
            if (data.success === false) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">Error loading bank accounts</td></tr>';
                return;
            }
            
            const accounts = Array.isArray(data) ? data : (data.data || data);
            
            if (!accounts || accounts.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">No bank accounts added yet</td></tr>';
            } else {
                accounts.forEach(account => {
                    tbody.innerHTML += `
                        <tr>
                            <td class="px-4 py-2">${account.name || 'N/A'}</td>
                            <td class="px-4 py-2">${account.account_number}</td>
                            <td class="px-4 py-2">
                                <span class="badge ${account.is_primary ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis'} rounded-pill">
                                    ${account.is_primary ? 'Yes' : 'No'}
                                </span>
                            </td>
                            <td class="px-4 py-2">
                                <span class="badge bg-success-subtle text-success-emphasis rounded-pill">${account.status || 'Active'}</span>
                            </td>
                            <td class="text-end px-4 py-2">
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeBankAccount(${account.id})"> <i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    `;
                                    });
                                }
                            } catch (parseError) {
                                const tbody = document.querySelector('#bank-accounts-table tbody');
                                tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">Error parsing response</td></tr>';
                            }
                        })
                        .catch(error => {
                            const tbody = document.querySelector('#bank-accounts-table tbody');
                            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">Network error loading bank accounts</td></tr>';
                        });
                }


        function loadBenefits() {
            if (!currentEmployeeHashId) return;
            
            fetch(`<?= site_url(ADMIN_AREA . '/hr/employees/getBenefits') ?>/${currentEmployeeHashId}`)
            .then(response => response.json())
            .then(data => {
                const tbody = document.querySelector('#benefits-table tbody');
                tbody.innerHTML = '';
                
                if (data.success === false) {
                    tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">Error loading benefits</td></tr>';
                    return;
                }
                
                const benefits = Array.isArray(data) ? data : (data.data || data);
                
                if (!benefits || benefits.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">No benefits assigned yet</td></tr>';
                    } else {
                    benefits.forEach(benefit => {
                            tbody.innerHTML += `
                                <tr>
                                    <td class="px-4 py-2">${benefit.benefit_name || benefit.name}</td>
                                    <td class="px-4 py-2">${benefit.effective_date}</td>
                                    <td class="px-4 py-2">${benefit.end_date || 'N/A'}</td>
                                    <td class="px-4 py-2">
                                        <span class="badge bg-success-subtle text-success-emphasis rounded-pill">${benefit.status || 'Active'}</span>
                                    </td>
                                    <td class="text-end px-4 py-2">
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeBenefit('${benefit.hash_id}')" title="Remove Benefit">
                        <i class="bi bi-trash"></i>
                    </button>                                    </td>
                                </tr>
                            `;
                                });
                            }
                        })
                        .catch(error => {
                            console.error('Error loading benefits:', error);
                            const tbody = document.querySelector('#benefits-table tbody');
                            tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">Error loading benefits</td></tr>';
                        });
                }
            })
            .catch(error => {
                console.error('Error loading benefits:', error);
                const tbody = document.querySelector('#benefits-table tbody');
                tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">Error loading benefits</td></tr>';
            });
        }
        function loadDeductions() {
    console.log('Loading deductions for employee hash_id:', currentEmployeeHashId);
    if (!currentEmployeeHashId) return;
    
    fetch(`<?= site_url(ADMIN_AREA . '/hr/employees/getDeductions') ?>/${currentEmployeeHashId}`)
    .then(response => response.json())
    .then(data => {
        const tbody = document.querySelector('#deductions-table tbody');
        tbody.innerHTML = '';
        
        if (data.success === false) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">Error loading deductions</td></tr>';
            return;
        }
        
        const deductions = Array.isArray(data) ? data : (data.data || data);
        
        if (!deductions || deductions.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">No deductions assigned yet</td></tr>';
        } else {
            deductions.forEach(deduction => {
                tbody.innerHTML += `
                    <tr>
                        <td class="px-4 py-2">${deduction.deduction_name || deduction.name}</td>
                        <td class="px-4 py-2">${deduction.effective_date}</td>
                        <td class="px-4 py-2">${deduction.end_date || 'N/A'}</td>
                        <td class="px-4 py-2">
                            <span class="badge bg-success-subtle text-success-emphasis rounded-pill">${deduction.status || 'Active'}</span>
                        </td>
                        <td class="text-end px-4 py-2">
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeDeduction('${deduction.hash_id}')" title="Remove Deduction">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
        }
    })
    .catch(error => {
        console.error('Error loading deductions:', error);
        const tbody = document.querySelector('#deductions-table tbody');
        tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">Error loading deductions</td></tr>';
    });
}

function removeDeduction(deductionHashId) {
    const url = `<?= base_url(ADMIN_AREA . '/hr/employees/loadRemoveDeductionModal') ?>/${deductionHashId}`;
    
    fetch(url)
    .then(response => {
        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        return response.text(); 
    })
    .then(modalHtml => {
        const modalsContainer = document.getElementById('modals-container');
        if (modalsContainer) {
            modalsContainer.innerHTML = modalHtml;
            document.body.classList.add('modal-open');
        }
    })
    .catch(error => {
        console.error('Error loading modal:', error);
        alert('Failed to load confirmation modal');
    });
}

// Add this to form.js or form.php
function openDeductionModal() {
    const employeeHashId = '<?= isset($employee) ? $employee->hash_id : "" ?>';
    
    if (!employeeHashId) {
        if (window.location.pathname.includes('/employees/create')) {
            showToast('warning', 'Please save employee first');
            return;
        }
        showToast('error', 'Employee not loaded properly');
        return;
    }

    const btn = document.querySelector('[onclick="openDeductionModal()"]');
    const originalHtml = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Loading...';
    btn.disabled = true;

    fetch(`<?= site_url(ADMIN_AREA . '/hr/employees/addDeduction') ?>/${employeeHashId}`)
        .then(response => {
            if (!response.ok) throw new Error('Server returned ' + response.status);
            return response.text();
        })
        .then(html => {
            document.body.insertAdjacentHTML('beforeend', html);
        })
        .catch(error => {
            console.error('Error loading deduction modal:', error);
            showToast('error', 'Failed to load deduction form');
        })
        .finally(() => {
            btn.innerHTML = originalHtml;
            btn.disabled = false;
        });
}

                // Add this to form.js or form.php
                function openDeductionModal() {
                    const employeeHashId = '<?= isset($employee) ? $employee->hash_id : "" ?>';

                    if (!employeeHashId) {
                        if (window.location.pathname.includes('/employees/create')) {
                            showToast('warning', 'Please save employee first');
                            return;
                        }
                        showToast('error', 'Employee not loaded properly');
                        return;
                    }

function loadVehicleAssignments() {
            if (!currentEmployeeHashId) return;
            
            fetch(`<?= site_url(ADMIN_AREA . '/hr/employees/getVehicleAssignments') ?>/${currentEmployeeHashId}`)
            .then(response => response.json())
            .then(data => {
                const tbody = document.querySelector('#vehicles-assignment-table tbody');
                tbody.innerHTML = '';
                
                if (data.success === false) {
                    tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-4">Error loading vehicle assignments</td></tr>';
                    return;
                }



                function loadVehicleAssignments() {
                    if (!currentEmployeeHashId) return;

                    fetch(`<?= site_url(ADMIN_AREA . '/employees/getVehicleAssignments') ?>/${currentEmployeeHashId}`)
                        .then(response => response.json())
                        .then(data => {
                            const tbody = document.querySelector('#vehicles-assignment-table tbody');
                            tbody.innerHTML = '';

                            if (data.success === false) {
                                tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-4">Error loading vehicle assignments</td></tr>';
                                return;
                            }

                            const assignments = Array.isArray(data) ? data : (data.data || data);

                            if (!assignments || assignments.length === 0) {
                                tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-4">No vehicles assigned yet</td></tr>';
                            } else {
                                assignments.forEach(assignment => {
                                    tbody.innerHTML += `
                            <tr>
                                <td class="px-4 py-2">${assignment.vehicle_type || 'N/A'}</td>
                                <td class="px-4 py-2">${assignment.plate_number || 'N/A'}</td>
                                <td class="px-4 py-2">${assignment.assigned_date}</td>
                                <td class="px-4 py-2">${assignment.return_date || 'Current'}</td>
                                <td class="px-4 py-2">
                                    <span class="badge bg-success-subtle text-success-emphasis rounded-pill">${assignment.status || 'Active'}</span>
                                </td>
                                <td class="text-end px-4 py-2">
                                    <button type="button" class="btn btn-sm btn-outline-warning" onclick="returnVehicle('${assignment.hash_id}')">Return</button>                                </td>
                            </tr>
                        `;
                                });
                            }
                        })
                        .catch(error => {
                            console.error('Error loading vehicle assignments:', error);
                            const tbody = document.querySelector('#vehicles-assignment-table tbody');
                            tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-4">Error loading vehicle assignments</td></tr>';
                        });
                }


function removeBankAccount(accountId) {
    const url = `<?= base_url(ADMIN_AREA . '/hr/employees/loadRemoveBankAccountModal') ?>/${accountId}`;
    
    fetch(url)
    .then(response => {
        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        return response.text(); 
    })
    .then(modalHtml => {
        const modalsContainer = document.getElementById('modals-container');
        if (modalsContainer) {
            modalsContainer.innerHTML = modalHtml;
            document.body.classList.add('modal-open');
        }
    })
    .catch(error => {
        console.error('Error loading modal:', error);
        alert('Failed to load confirmation modal');
    });
}


function removeBenefit(benefitHashId) {
    const url = `<?= base_url(ADMIN_AREA . '/hr/employees/loadRemoveBenefitModal') ?>/${benefitHashId}`;
    
    fetch(url)
    .then(response => {
        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        return response.text(); 
    })
    .then(modalHtml => {
        const modalsContainer = document.getElementById('modals-container');
        if (modalsContainer) {
            modalsContainer.innerHTML = modalHtml;
            
            // Show modal directly
            const modalElement = modalsContainer.querySelector('.modal');
            if (modalElement) {
                const modal = new bootstrap.Modal(modalElement);
                modal.show();
            }
        }
    })
    .catch(error => {
        console.error('Error loading modal:', error);
        alert('Failed to load confirmation modal');
    });
}

                function returnVehicle(assignmentHashId) {
                    const assignmentIdEl = document.getElementById('returnVehicleAssignmentId');
                    const returnDateEl = document.getElementById('returnDate');
                    const modalEl = document.getElementById('returnVehicleModal');

                    if (!assignmentIdEl || !returnDateEl || !modalEl) {
                        console.error('Return vehicle modal elements not found');
                        return;
                    }

                    assignmentIdEl.value = assignmentHashId;

                    const today = new Date().toISOString().split('T')[0];
                    returnDateEl.value = today;

                    const modal = new bootstrap.Modal(modalEl);
                    modal.show();
                }

                function showNotification(message, type) {
                    const notification = document.createElement('div');
                    notification.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show position-fixed`;
                    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
                    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;

function confirmReturnVehicle() {
    const assignmentIdEl = document.getElementById('returnVehicleAssignmentId');
    const returnDateEl = document.getElementById('returnDate');
    
    if (!assignmentIdEl || !returnDateEl) {
        console.error('Return vehicle form elements not found');
        return;
    }
    
    const assignmentHashId = assignmentIdEl.value;
    const returnDate = returnDateEl.value;
    
    if (!returnDate) {
        alert('Please select a return date');
        return;
    }
    
    const submitBtn = document.getElementById('confirmReturnBtn');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span>Returning...';
    submitBtn.disabled = true;
    
    const url = `<?= site_url(ADMIN_AREA . '/hr/employees/returnVehicle') ?>/${assignmentHashId}`;
    
    fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            return_date: returnDate
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const modal = bootstrap.Modal.getInstance(document.getElementById('returnVehicleModal'));
            modal.hide();
          
            loadVehicleAssignments();
        } else {
            showNotification('Error: ' + data.message, 'error');
        }
    </script>

    <x-admin-box>
        <div class="col-12">
            <!-- Section Header -->
            <div class="col d-flex justify-content-between align-items-center pb-3">
                <h3 class="fs-5 fw-semibold text-dark mt-4 mb-3 border-bottom pb-2"><?= lang('Hr.attachments') ?></h3>
            </div>

            <!-- Document Display -->
            <?php if (!empty($policeDocument)): ?>
                <div class="row align-items-start g-3 py-3 rounded hover-bg-light">
                    <div class="col-auto text-primary">
                        <i data-lucide="paperclip"></i>
                    </div>
                    <div class="col">
                        <h4 class="fs-6 fw-bold mb-1">
                            <?= esc(ucfirst(str_replace('_', ' ', $policeDocument->document_type))) ?>
                        </h4>
                        <p class="text-muted mb-1"><?= esc($policeDocument->document_number) ?></p>
                        <small class="text-muted">
                            <?= lang('Hr.uploaded') ?>:
                            <?= $policeDocument->uploaded_at ? date('M d, Y', strtotime($policeDocument->uploaded_at)) : 'Unknown' ?>
                        </small>
                        <?php if (auth()->user()->inGroup('superadmin', 'admin', 'ceo', 'hr_manager')): ?>
                            <br />

        <?php
            $currentUser = auth()->user();
            $currentUserId = (int) ($currentUser->id ?? 0);
            $employeeSupervisorId = isset($employee->supervisor_id) ? (int) $employee->supervisor_id : 0;
            $canApproveEmployeeDocuments = $currentUser && (
                $currentUser->inGroup('superadmin') ||
                ($employeeSupervisorId > 0 && $employeeSupervisorId === $currentUserId)
            );
        ?>
        <!-- Police Certificate Display -->
        <?php if (!empty($policeDocument)): ?>
            <div class="row align-items-start g-3 py-3 rounded hover-bg-light">
                <div class="col-auto text-primary">
                    <i data-lucide="paperclip"></i>
                </div>
                <div class="col d-flex align-items-start gap-2">
                    <div>
                        <h4 class="fs-6 fw-bold mb-1"><?= esc(ucfirst(str_replace('_', ' ', $policeDocument->document_type))) ?></h4>
                        <p class="text-muted mb-1"><?= esc($policeDocument->document_number) ?></p>
                        <small class="text-muted d-block">
                            <?= lang('Hr.uploaded') ?>: <?= $policeDocument->uploaded_at ? date('M d, Y', strtotime($policeDocument->uploaded_at)) : 'Unknown' ?>
                            <?php if (isset($policeDocument->status) && $policeDocument->status): ?>
                                <span class="badge bg-<?= $policeDocument->status === 'approved' ? 'success' : 'warning' ?>">
                                    <?= esc(ucfirst($policeDocument->status)) ?>
                                </span>
                            <?php endif; ?>
                        </small>
                    </div>
                    <?php if (auth()->user()->inGroup('superadmin', 'admin', 'ceo', 'hr_manager')): ?>
                        <div class="ms-2">
                            <div class="dropdown">
                                <button
                                    class="btn btn-sm btn-outline-secondary border-0"
                                    type="button"
                                    id="policeDocumentActions"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false"
                                >
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="policeDocumentActions">
                                    <li>
                                        <a
                                            class="dropdown-item"
                                            href="<?= site_url($policeDocument->path) ?>"
                                            target="_blank"
                                        >
                                            <?= lang('DocumentType.view') ?>
                                        </a>
                                    </li>

                                    <?php if (isset($policeDocument->status) && $policeDocument->status === 'pending' && auth()->user()->can('documents.edit') && $canApproveEmployeeDocuments): ?>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a
                                                class="dropdown-item text-success"
                                                href="#"
                                                hx-get="<?= url_to('documents-approve-modal', esc($policeDocument->hash_id)) ?>"
                                                hx-target="#modals-container"
                                                hx-trigger="click"
                                                hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                            >
                                                <?= lang('DocumentType.approve') ?>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a
                                            class="dropdown-item text-danger"
                                            href="#"
                                            hx-get="<?= $adminLink . 'police_document_remove/' . esc($policeDocument->hash_id) ?>"
                                            hx-target="#modals-container"
                                            hx-trigger="click"
                                            hx-swap="innerHTML"
                                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                        >
                                            <?= lang('DocumentType.delete') ?>
                                        </a>
                                    </li>
                                </ul>
                            </div>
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
                    <div class="text-muted">No police document available</div>
                </div>
            </div>
            <?php if (! empty($hash_id) && auth()->user()->inGroup('superadmin', 'admin', 'ceo', 'hr_manager')): ?>
                <button 
                    class="btn btn-outline-primary d-flex align-items-center mt-4 rounded-pill"
                    hx-get="<?= $adminLink . 'addDocument/' . esc($hash_id) ?>"
                    hx-target="#modals-container"
                    hx-trigger="click"
                    hx-swap="innerHTML"
                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <i data-lucide="plus" class="me-2" style="width:16px;"></i>
                    <?= lang('Hr.addPoliceCertificate') ?>
                </button>
            <?php endif; ?>


        <!-- Medical Certificate Display -->
        <?php if (!empty($medicalDocument)): ?>
            <div class="row align-items-start g-3 py-3 rounded hover-bg-light">
                <div class="col-auto text-primary">
                    <i data-lucide="paperclip"></i>
                </div>
                <div class="col d-flex align-items-start gap-2">
                    <div>
                        <h4 class="fs-6 fw-bold mb-1"><?= esc(ucfirst(str_replace('_', ' ', $medicalDocument->document_type))) ?></h4>
                        <p class="text-muted mb-1"><?= esc($medicalDocument->document_number) ?: 'No document number' ?></p>
                        <small class="text-muted d-block">
                            <?= lang('Hr.uploaded') ?>: <?= $medicalDocument->uploaded_at ? date('M d, Y', strtotime($medicalDocument->uploaded_at)) : 'Unknown' ?>
                            <?php if (isset($medicalDocument->status) && $medicalDocument->status): ?>
                                <span class="badge bg-<?= $medicalDocument->status === 'approved' ? 'success' : 'warning' ?>">
                                    <?= esc(ucfirst($medicalDocument->status)) ?>
                                </span>
                            <?php endif; ?>
                        </small>
                    </div>
                    <?php if (auth()->user()->inGroup('superadmin', 'admin', 'ceo', 'hr_manager')): ?>
                        <div class="ms-2">
                            <div class="dropdown">
                                <button
                                    class="btn btn-sm btn-outline-secondary border-0"
                                    type="button"
                                    id="medicalDocumentActions"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false"
                                >
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="medicalDocumentActions">
                                    <li>
                                        <a
                                            class="dropdown-item"
                                            href="<?= site_url($medicalDocument->path) ?>"
                                            target="_blank"
                                        >
                                            <?= lang('DocumentType.view') ?>
                                        </a>
                                    </li>

                                    <?php if (isset($medicalDocument->status) && $medicalDocument->status === 'pending' && auth()->user()->can('documents.edit') && $canApproveEmployeeDocuments): ?>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a
                                                class="dropdown-item text-success"
                                                href="#"
                                                hx-get="<?= url_to('documents-approve-modal', esc($medicalDocument->hash_id)) ?>"
                                                hx-target="#modals-container"
                                                hx-trigger="click"
                                                hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                            >
                                                <?= lang('DocumentType.approve') ?>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a
                                            class="dropdown-item text-danger"
                                            href="#"
                                            hx-get="<?= $adminLink . 'medical_document_remove/' . esc($medicalDocument->hash_id) ?>"
                                            hx-target="#modals-container"
                                            hx-trigger="click"
                                            hx-swap="innerHTML"
                                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                        >
                                            <?= lang('DocumentType.delete') ?>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="row align-items-start g-3 py-3 rounded hover-bg-light">
                <div class="col-auto text-primary">
                    <i data-lucide="paperclip"></i>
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
            </div>
            <?php if (! empty($hash_id) && auth()->user()->inGroup('superadmin', 'admin', 'ceo', 'hr_manager')): ?>
                <button 
                    class="btn btn-outline-primary d-flex align-items-center mt-4 rounded-pill"
                    hx-get="<?= $adminLink . 'addMedicalDocument/' . esc($hash_id) ?>"
                    hx-target="#modals-container"
                    hx-trigger="click"
                    hx-swap="innerHTML"
                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <i data-lucide="plus" class="me-2" style="width:16px;"></i>
                    <?= lang('Hr.addMedicalCertificate') ?>
                </button>
            <?php endif; ?>
        <?php endif; ?>


        <!-- Personal Guarantor Display -->
        <?php if (!empty($personalGuarantorDocument)): ?>
            <div class="row align-items-start g-3 py-3 rounded hover-bg-light">
                <div class="col-auto text-primary">
                    <i data-lucide="paperclip"></i>
                </div>
                <div class="col d-flex align-items-start gap-2">
                    <div>
                        <h4 class="fs-6 fw-bold mb-1"><?= esc(ucfirst(str_replace('_', ' ', $personalGuarantorDocument->document_type))) ?></h4>
                        <p class="text-muted mb-1"><?= esc($personalGuarantorDocument->document_number) ?: 'No document number' ?></p>
                        <small class="text-muted d-block">
                            <?= lang('Hr.uploaded') ?>: <?= $personalGuarantorDocument->uploaded_at ? date('M d, Y', strtotime($personalGuarantorDocument->uploaded_at)) : 'Unknown' ?>
                            <?php if (isset($personalGuarantorDocument->status) && $personalGuarantorDocument->status): ?>
                                <span class="badge bg-<?= $personalGuarantorDocument->status === 'approved' ? 'success' : 'warning' ?>">
                                    <?= esc(ucfirst($personalGuarantorDocument->status)) ?>
                                </span>
                            <?php endif; ?>
                        </small>
                    </div>
                    <?php if (auth()->user()->inGroup('superadmin', 'admin', 'ceo', 'hr_manager')): ?>
                        <div class="ms-2">
                            <div class="dropdown">
                                <button
                                    class="btn btn-sm btn-outline-secondary border-0"
                                    type="button"
                                    id="personalGuarantorDocumentActions"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false"
                                >
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="personalGuarantorDocumentActions">
                                    <li>
                                        <a
                                            class="dropdown-item"
                                            href="<?= site_url($personalGuarantorDocument->path) ?>"
                                            target="_blank"
                                        >
                                            <?= lang('DocumentType.view') ?>
                                        </a>
                                    </li>

                                    <?php if (isset($personalGuarantorDocument->status) && $personalGuarantorDocument->status === 'pending' && auth()->user()->can('documents.edit') && $canApproveEmployeeDocuments): ?>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a
                                                class="dropdown-item text-success"
                                                href="#"
                                                hx-get="<?= url_to('documents-approve-modal', esc($personalGuarantorDocument->hash_id)) ?>"
                                                hx-target="#modals-container"
                                                hx-trigger="click"
                                                hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                            >
                                                <?= lang('DocumentType.approve') ?>
                                            </a>
                                        </li>
                                    <?php endif; ?>

                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a
                                            class="dropdown-item text-danger"
                                            href="#"
                                            hx-get="<?= $adminLink . 'personal_guarantor_document_remove/' . esc($personalGuarantorDocument->hash_id) ?>"
                                            hx-target="#modals-container"
                                            hx-trigger="click"
                                            hx-swap="innerHTML"
                                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                        >
                                            <?= lang('DocumentType.delete') ?>
                                        </a>
                                    </li>
                                </ul>
                            </div>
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
            <?php if (! empty($hash_id) && auth()->user()->inGroup('superadmin', 'admin', 'ceo', 'hr_manager')): ?>
                <button 
                    class="btn btn-outline-primary d-flex align-items-center mt-4 rounded-pill"
                    hx-get="<?= $adminLink . 'addPersonalGuarantorDocument/' . esc($hash_id) ?>"
                    hx-target="#modals-container"
                    hx-trigger="click"
                    hx-swap="innerHTML"
                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <i data-lucide="plus" class="me-2" style="width:16px;"></i>
                    <?= lang('Hr.addPersonalGuarantorDocument') ?>
                </button>
            <?php endif; ?>


            <!-- Personal Guarantor Display -->
            <?php if (!empty($personalGuarantorDocument)): ?>
                <div class="row align-items-start g-3 py-3 rounded hover-bg-light">
                    <div class="col-auto text-primary">
                        <i data-lucide="paperclip"></i>
                    </div>
                    <div class="col d-flex align-items-start gap-2">
                        <div>
                            <h4 class="fs-6 fw-bold mb-1"><?= esc(ucfirst(str_replace('_', ' ', $experienceDocument->document_type))) ?></h4>
                            <p class="text-muted mb-1"><?= esc($experienceDocument->document_number) ?: 'No document number' ?></p>
                            <small class="text-muted d-block">
                                <?= lang('Hr.uploaded') ?>: <?= $experienceDocument->uploaded_at ? date('M d, Y', strtotime($experienceDocument->uploaded_at)) : 'Unknown' ?>
                                <?php if (isset($experienceDocument->status) && $experienceDocument->status): ?>
                                    <span class="badge bg-<?= $experienceDocument->status === 'approved' ? 'success' : 'warning' ?>">
                                        <?= esc(ucfirst($experienceDocument->status)) ?>
                                    </span>
                                <?php endif; ?>
                            </small>
                        </div>
                        <?php if (auth()->user()->inGroup('superadmin', 'admin', 'ceo', 'hr_manager')): ?>
                            <div class="ms-2">
                                <div class="dropdown">
                                    <button
                                        class="btn btn-sm btn-outline-secondary border-0"
                                        type="button"
                                        id="experienceDocumentActions-<?= esc($experienceDocument->hash_id) ?>"
                                        data-bs-toggle="dropdown"
                                        aria-expanded="false"
                                    >
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="experienceDocumentActions-<?= esc($experienceDocument->hash_id) ?>">
                                        <li>
                                            <a
                                                class="dropdown-item"
                                                href="<?= site_url($experienceDocument->path) ?>"
                                                target="_blank"
                                            >
                                                <?= lang('DocumentType.view') ?>
                                            </a>
                                        </li>

                                        <?php if (isset($experienceDocument->status) && $experienceDocument->status === 'pending' && auth()->user()->can('documents.edit') && $canApproveEmployeeDocuments): ?>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a
                                                    class="dropdown-item text-success"
                                                    href="#"
                                                    hx-get="<?= url_to('documents-approve-modal', esc($experienceDocument->hash_id)) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                                >
                                                    <?= lang('DocumentType.approve') ?>
                                                </a>
                                            </li>
                                        <?php endif; ?>

                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <a
                                                class="dropdown-item text-danger"
                                                href="#"
                                                hx-get="<?= $adminLink . 'experience_document_remove/' . esc($experienceDocument->hash_id) ?>"
                                                hx-target="#modals-container"
                                                hx-trigger="click"
                                                hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                            >
                                                <?= lang('DocumentType.delete') ?>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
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
            <?php else: ?>
                <div class="row align-items-start g-3 py-3 rounded hover-bg-light">
                    <div class="col-auto text-primary">
                        <i data-lucide="paperclip"></i>
                    </div>
                    <div class="col">
                        <div class="text-muted">No personal guarantor document available</div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <button 
            class="btn btn-outline-primary d-flex align-items-center mt-4 rounded-pill"
            hx-get="<?= $adminLink . 'addExperienceDocument/' . esc($hash_id) ?>"
            hx-target="#modals-container"
            hx-trigger="click"
            hx-swap="innerHTML"
            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
            <i data-lucide="plus" class="me-2" style="width:16px;"></i>
            <?= lang('Hr.addExperienceLetter') ?>
        </button>
    </div>
</x-admin-box>
<x-admin-box>
    <div class="col d-flex justify-content-between align-items-center pb-3">
        <h3 class="fs-5 fw-semibold text-dark mt-4 mb-3 border-bottom pb-2"><?= lang('Hr.workExperience') ?></h3>        
        

    <?php if (!empty($workExperiences)): ?>
        <?php foreach ($workExperiences as $experience): ?>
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
            <?php endif; ?>
            <?php if (!empty($hash_id)): ?>
                <button class="btn btn-outline-primary d-flex align-items-center mt-4 rounded-pill"
                    hx-get="<?= $adminLink . 'addExperienceDocument/' . esc($hash_id) ?>" hx-target="#modals-container"
                    hx-trigger="click" hx-swap="innerHTML"
                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <i data-lucide="plus" class="me-2" style="width:16px;"></i>
                    <?= lang('Hr.addExperienceLetter') ?>
                </button>
            <?php endif; ?>
        </div>
    </x-admin-box>

    <x-admin-box>
        <div class="col-12">
            <div class="col d-flex justify-content-between align-items-center pb-3">
                <h3 class="fs-5 fw-semibold text-dark mt-4 mb-3 border-bottom pb-2"><?= lang('Hr.workExperience') ?>
                </h3>

                <button class="btn btn-sm btn-outline-danger rounded-pill"
                    hx-get="<?= $adminLink . 'remove_applicant_work_experience/' . esc($experience->hash_id) ?>"
                    hx-target="#modals-container"
                    hx-trigger="click"
                    hx-swap="innerHTML"
                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <i class="fa fa-trash"></i> <?= lang('Jobs.delete') ?>
                </button>
            </div>
        <?php endif; ?>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="text-muted">No work experience available</div>
    <?php endif; ?>
     <button 
        class="btn btn-outline-primary d-flex align-items-center mt-4 rounded-pill"
        hx-get="<?= site_url(ADMIN_AREA . '/hr/employees/addWorkExperienceEmployee/' . esc($hash_id)) ?>"
        hx-target="#modals-container"
        hx-trigger="click"
        hx-swap="innerHTML"
        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
    >
        <i data-lucide="plus" class="me-2" style="width:16px;"></i>
        <?= lang('Hr.addWorkExperience') ?>
    </button>
</div>
</x-admin-box>

<x-admin-box>
    <div class="col d-flex justify-content-between align-items-center pb-3">
    <h3 class="fs-5 fw-semibold text-dark mt-4 mb-3 border-bottom pb-2"><?= lang('Hr.education') ?></h3>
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
            <?php if (!empty($workExperiences)): ?>
                <?php foreach ($workExperiences as $experience): ?>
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
                    <?php if (auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') || auth()->user()->inGroup('ceo') || auth()->user()->inGroup('hr_manager')): ?>
                        <div class="col p-2 px-2">
                            <?php if (!empty($experience->hash_id)): ?>
                                <button class="btn btn-sm btn-outline-primary rounded-pill"
                                    hx-get="<?= $adminLink . 'edit_employee_work_experience/' . esc($experience->hash_id) ?>"
                                    hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                    <i class="fa fa-edit"></i> <?= lang('Hr.edit') ?>
                                </button>
                            <?php endif; ?>
                            <?php if (!empty($experience->hash_id)): ?>
                                <button class="btn btn-sm btn-outline-danger rounded-pill"
                                    hx-get="<?= $adminLink . 'remove_applicant_work_experience/' . esc($experience->hash_id) ?>"
                                    hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                    <i class="fa fa-trash"></i> <?= lang('Hr.delete') ?>
                                </button>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-muted">No work experience available</div>
            <?php endif; ?>
            <?php if (!empty($hash_id)): ?>
                <button class="btn btn-outline-primary d-flex align-items-center mt-4 rounded-pill"
                    hx-get="<?= site_url(ADMIN_AREA . '/employees/addWorkExperienceEmployee/' . esc($hash_id)) ?>"
                    hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <i class="fa fa-edit"></i> <?= lang('Hr.edit') ?>
                </button>
            <?php endif; ?>
        </div>

        <div class="col-12">
            <h3 class="fs-5 fw-semibold text-dark mt-4 mb-3 border-bottom pb-2"><?= lang('Hr.education') ?></h3>
            <?php if (!empty($educationHistory)): ?>
                <?php foreach ($educationHistory as $education): ?>
                    <div class="row align-items-start g-3 py-3 rounded hover-bg-light">
                        <!-- Icon Column -->
                        <div class="col-auto text-primary">
                            <i data-lucide="graduation-cap"></i>
                        </div>
                        <!-- Description Column -->
                        <div class="col">
                            <h4 class="fs-6 fw-bold mb-1"><?= esc(ucwords(str_replace('_', ' ', $education->degree_name))) ?>
                            </h4>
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
                    <?php if (auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') || auth()->user()->inGroup('ceo') || auth()->user()->inGroup('hr_manager')): ?>
                        <div class="col p-2 px-2">
                            <button class="btn btn-sm btn-outline-primary rounded-pill"
                                hx-get="<?= $adminLink . 'edit_employee_education/' . esc($education->hash_id) ?>"
                                hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                <i class="fa fa-edit"></i> <?= lang('Hr.edit') ?>
                            </button>

                            <button class="btn btn-sm btn-outline-danger rounded-pill"
                                hx-get="<?= $adminLink . 'remove_employee_education/' . esc($education->hash_id) ?>"
                                hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                <i class="fa fa-trash"></i> <?= lang('Hr.delete') ?>
                            </button>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="text-muted">No education history available</div>
            <?php endif; ?>
            <?php if (!empty($hash_id)): ?>
                <button class="btn btn-outline-primary d-flex align-items-center mt-4 rounded-pill"
                    hx-get="<?= site_url(ADMIN_AREA . '/employees/addEducationEmployee/' . esc($hash_id)) ?>"
                    hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <i class="fa fa-trash"></i> <?= lang('Hr.delete') ?>
                </button>
            </div>
        <?php endif; ?>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="text-muted">No education history available</div>
    <?php endif; ?>
    <button 
        class="btn btn-outline-primary d-flex align-items-center mt-4 rounded-pill"
        hx-get="<?= site_url(ADMIN_AREA . '/hr/employees/addEducationEmployee/' . esc($hash_id)) ?>"
        hx-target="#modals-container"
        hx-trigger="click"
        hx-swap="innerHTML"
        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
    >
        <i data-lucide="plus" class="me-2" style="width:16px;"></i>
         <?= lang('Hr.addEducation') ?>
    </button>
</div>                                                   
</x-admin-box>


<x-admin-box>
  
<!-- Tab Navigation -->
<ul class="nav nav-underline mb-4 p-2" id="employeeDetailsTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active text-dark fw-semibold" id="about-tab" data-bs-toggle="tab" 
            data-bs-target="#about-tab-pane" type="button" role="tab" aria-controls="about-tab-pane" aria-selected="true">
            <i data-lucide="user" class="me-1 text-secondary" style="width:16px;"></i> <?= lang('Hr.about') ?>
        </button>
    </li>

    <li class="nav-item" role="presentation">
        <button class="nav-link text-secondary fw-medium" id="notes-tab" data-bs-toggle="tab" 
            data-bs-target="#notes-tab-pane" type="button" role="tab" aria-controls="notes-tab-pane" aria-selected="false">
            <i data-lucide="notebook" class="me-1 text-muted" style="width:16px;"></i> <?= lang('Hr.notes') ?>
        </button>
    </li>

         <li class="nav-item" role="presentation">
            <button class="nav-link text-secondary fw-medium" id="languages-tab" data-bs-toggle="tab" 
                data-bs-target="#languages-tab-pane" type="button" role="tab" aria-controls="languages-tab-pane" aria-selected="false">
                <i data-lucide="globe" class="me-1 text-muted" style="width:16px;"></i> <?= lang('Hr.languages') ?>
            </button>
        </li>
    
    
   
        <li class="nav-item" role="presentation">
            <button class="nav-link text-danger fw-medium" id="terminated-tab" data-bs-toggle="tab" 
                data-bs-target="#terminated-tab-pane" type="button" role="tab" aria-controls="terminated-tab-pane" aria-selected="false">
                <i data-lucide="user-x" class="me-1 text-danger" style="width:16px;"></i> <?= lang('Hr.terminated') ?>
            </button>
        </li>
  
</ul>

<!-- Tab Content -->
<div class="tab-content" id="employeeDetailsTabContent">

    <!-- About Tab -->
    <div class="tab-pane fade show active" id="about-tab-pane" role="tabpanel" aria-labelledby="about-tab" tabindex="0">
        <div class="p-3">
            <div class="text-muted fst-italic">
            <textarea class="form-control" name="about" rows="6"><?= old('about', $employee->about ?? '') ?></textarea>            </div>
        </div>
    </x-admin-box>


    <x-admin-box>

        <!-- Tab Navigation -->
        <ul class="nav nav-underline mb-4 p-2" id="employeeDetailsTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active text-dark fw-semibold" id="about-tab" data-bs-toggle="tab"
                    data-bs-target="#about-tab-pane" type="button" role="tab" aria-controls="about-tab-pane"
                    aria-selected="true">
                    <i data-lucide="user" class="me-1 text-secondary" style="width:16px;"></i> <?= lang('Hr.about') ?>
                </button>
            </li>

            <li class="nav-item" role="presentation">
                <button class="nav-link text-secondary fw-medium" id="notes-tab" data-bs-toggle="tab"
                    data-bs-target="#notes-tab-pane" type="button" role="tab" aria-controls="notes-tab-pane"
                    aria-selected="false">
                    <i data-lucide="notebook" class="me-1 text-muted" style="width:16px;"></i> <?= lang('Hr.notes') ?>
                </button>
            </li>

            <li class="nav-item" role="presentation">
                <button class="nav-link text-secondary fw-medium" id="languages-tab" data-bs-toggle="tab"
                    data-bs-target="#languages-tab-pane" type="button" role="tab" aria-controls="languages-tab-pane"
                    aria-selected="false">
                    <i data-lucide="globe" class="me-1 text-muted" style="width:16px;"></i> <?= lang('Hr.languages') ?>
                </button>
            </li>



            <li class="nav-item" role="presentation">
                <button class="nav-link text-danger fw-medium" id="terminated-tab" data-bs-toggle="tab"
                    data-bs-target="#terminated-tab-pane" type="button" role="tab" aria-controls="terminated-tab-pane"
                    aria-selected="false">
                    <i data-lucide="user-x" class="me-1 text-danger" style="width:16px;"></i>
                    <?= lang('Hr.terminated') ?>
                </button>
            </li>

        </ul>

        <!-- Tab Content -->
        <div class="tab-content" id="employeeDetailsTabContent">

            <!-- About Tab -->
            <div class="tab-pane fade show active" id="about-tab-pane" role="tabpanel" aria-labelledby="about-tab"
                tabindex="0">
                <div class="p-3">
                    <div class="text-muted fst-italic">
                        <textarea class="form-control" name="about"
                            rows="6"><?= old('about', $employee->about ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Notes Tab -->
            <div class="tab-pane fade" id="notes-tab-pane" role="tabpanel" aria-labelledby="notes-tab" tabindex="0">
                <div class="p-3">
                    <div class="text-muted fst-italic">
                        <textarea class="form-control" name="notes"
                            rows="6"><?= old('notes', $employee->notes ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Languages Tab -->
            <div class="tab-pane fade" id="languages-tab-pane" role="tabpanel" aria-labelledby="languages-tab"
                tabindex="0">
                <div class="p-3">
                    <h6 class="fw-semibold text-dark"><?= lang('Hr.languages') ?></h6>
                    <div id="languagesContainer">
                        <?php
                        // Parse languages from database or old input
                        $languages = old('languages.name', isset($employee->language) ? array_filter(explode(',', $employee->language), 'trim') : ['']);
                        foreach ($languages as $index => $language):
                            // Split each language entry into name and level (e.g., "English:Fluent" -> ["English", "Fluent"])
                            $languageParts = !empty($language) ? explode(':', $language) : ['', ''];
                            $languageName = $languageParts[0] ?? '';
                            $languageLevel = $languageParts[1] ?? '';
                            ?>
                            <div class="input-group mb-2">
                                <select class="form-select" name="languages[name][]">
                                    <option value="" disabled <?= empty($languageName) ? 'selected' : '' ?>>
                                        <?= lang('Hr.selectLanguage') ?>
                                    </option>
                                    <option value="English" <?= $languageName === 'English' ? 'selected' : '' ?>>
                                        <?= lang('Hr.english') ?>
                                    </option>
                                    <option value="Amharic" <?= $languageName === 'Amharic' ? 'selected' : '' ?>>
                                        <?= lang('Hr.amharic') ?>
                                    </option>
                                    <option value="Spanish" <?= $languageName === 'Spanish' ? 'selected' : '' ?>>
                                        <?= lang('Hr.spanish') ?>
                                    </option>
                                    <option value="French" <?= $languageName === 'French' ? 'selected' : '' ?>>
                                        <?= lang('Hr.french') ?>
                                    </option>
                                    <option value="German" <?= $languageName === 'German' ? 'selected' : '' ?>>
                                        <?= lang('Hr.german') ?>
                                    </option>
                                    <option value="Chinese" <?= $languageName === 'Chinese' ? 'selected' : '' ?>>
                                        <?= lang('Hr.chinese') ?>
                                    </option>
                                </select>
                                <select class="form-select" name="languages[level][]">
                                    <option value="" disabled <?= empty($languageLevel) ? 'selected' : '' ?>>
                                        <?= lang('Hr.selectLevel') ?>
                                    </option>
                                    <option value="Beginner" <?= $languageLevel === 'Beginner' ? 'selected' : '' ?>>
                                        <?= lang('Hr.beginner') ?>
                                    </option>
                                    <option value="Intermediate" <?= $languageLevel === 'Intermediate' ? 'selected' : '' ?>>
                                        <?= lang('Hr.intermediate') ?>
                                    </option>
                                    <option value="Advanced" <?= $languageLevel === 'Advanced' ? 'selected' : '' ?>>
                                        <?= lang('Hr.advanced') ?>
                                    </option>
                                    <option value="Fluent" <?= $languageLevel === 'Fluent' ? 'selected' : '' ?>>
                                        <?= lang('Hr.fluent') ?>
                                    </option>
                                    <option value="Native" <?= $languageLevel === 'Native' ? 'selected' : '' ?>>
                                        <?= lang('Hr.native') ?>
                                    </option>
                                </select>
                                <?php if ($index > 0): ?>
                                    <button type="button"
                                        class="btn btn-outline-danger btn-sm rounded-pill ms-2 remove-language-btn"><?= lang('Hr.remove') ?></button>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" id="addLanguageBtn"
                        class="btn btn-outline-secondary btn-sm rounded-pill mt-2"><?= lang('Hr.addLanguage') ?></button>
                </div>

                <script>
                    document.getElementById('addLanguageBtn').addEventListener('click', () => {
                        const container = document.getElementById('languagesContainer');
                        const newLanguageGroup = document.createElement('div');
                        newLanguageGroup.className = 'input-group mb-2';
                        newLanguageGroup.innerHTML = `
                    <select class="form-select" name="languages[name][]">
                        <option value="" disabled selected>Select language</option>
                        <option value="English">English</option>
                        <option value="Amharic">Amharic</option>
                        <option value="Spanish">Spanish</option>
                        <option value="French">French</option>
                        <option value="German">German</option>
                        <option value="Chinese">Chinese</option>
                    </select>
                    <select class="form-select" name="languages[level][]">
                        <option value="" disabled selected>Select level</option>
                        <option value="Beginner">Beginner</option>
                        <option value="Intermediate">Intermediate</option>
                        <option value="Advanced">Advanced</option>
                        <option value="Fluent">Fluent</option>
                        <option value="Native">Native</option>
                    </select>
                    <button type="button" class="btn btn-outline-danger btn-sm rounded-pill remove-language-btn"><?= lang('Hr.remove') ?></button>
                `;
                        container.appendChild(newLanguageGroup);
                    });

                    document.getElementById('languagesContainer').addEventListener('click', (e) => {
                        if (e.target.classList.contains('remove-language-btn')) {
                            e.target.closest('.input-group').remove();
                        }
                    });
                </script>
            </div>

            <!-- Termination Tab -->

            <div class="tab-pane fade" id="terminated-tab-pane" role="tabpanel" aria-labelledby="terminated-tab"
                tabindex="0">
                <dl class="row mt-4">
                    <dt class="col-sm-3"><?= lang('Hr.terminationDate') ?></dt>
                    <dd class="col-sm-9 fw-semibold">
                        <div>
                            <div class="line-input-group d-flex align-items-center border-bottom">
                                <i class="bi bi-calendar-x fs-5 text-secondary me-3"></i>

                                <?php
                                // Get terminated_date value (yyyy-mm-dd) from DB or old input
                                $terminated = old('terminated_date', $employee->terminated_date ?? '');
                                [$ty, $tm, $td] = $terminated ? explode('-', $terminated) : ['', '', ''];
                                $currentYear = date('Y');
                                $months = [
                                    1 => 'Jan',
                                    2 => 'Feb',
                                    3 => 'Mar',
                                    4 => 'Apr',
                                    5 => 'May',
                                    6 => 'Jun',
                                    7 => 'Jul',
                                    8 => 'Aug',
                                    9 => 'Sep',
                                    10 => 'Oct',
                                    11 => 'Nov',
                                    12 => 'Dec',
                                ];
                                ?>

                                <div class="d-flex gap-2 w-100">
                                    <!-- Day -->
                                    <select id="terminated_day" class="form-select border-0 shadow-none flex-fill">
                                        <option value="" disabled <?= empty($td) ? 'selected' : '' ?>>
                                            <?= lang('Hr.day') ?>
                                        </option>
                                        <?php for ($i = 1; $i <= 31; $i++): ?>
                                            <option value="<?= $i ?>" <?= (int) $td === $i ? 'selected' : '' ?>><?= $i ?>
                                            </option>
                                        <?php endfor; ?>
                                    </select>

                                    <!-- Month -->
                                    <select id="terminated_month" class="form-select border-0 shadow-none flex-fill">
                                        <option value="" disabled <?= empty($tm) ? 'selected' : '' ?>>
                                            <?= lang('Hr.month') ?>
                                        </option>
                                        <?php foreach ($months as $num => $name): ?>
                                            <option value="<?= $num ?>" <?= (int) $tm === $num ? 'selected' : '' ?>>
                                                <?= $name ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <!-- Year -->
                                    <select id="terminated_year" class="form-select border-0 shadow-none flex-fill">
                                        <option value="" disabled <?= empty($ty) ? 'selected' : '' ?>>
                                            <?= lang('Hr.year') ?>
                                        </option>
                                        <?php for ($yr = $currentYear; $yr >= $currentYear - 100; $yr--): ?>
                                            <option value="<?= $yr ?>" <?= (int) $ty === $yr ? 'selected' : '' ?>><?= $yr ?>
                                            </option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                            </div>

                            <!-- Hidden full date field -->
                            <input type="hidden" id="terminated_date" name="terminated_date"
                                value="<?= esc($terminated) ?>">
                        </div>
                    </dd>
                    <script>
                        function updateTerminatedDate() {
                            const day = document.getElementById('terminated_day').value;
                            const month = document.getElementById('terminated_month').value;
                            const year = document.getElementById('terminated_year').value;
                            const dateInput = document.getElementById('terminated_date');

                            // Only set the date if all fields are selected
                            if (day && month && year) {
                                // Pad month and day with leading zeros if needed
                                const formattedMonth = month.padStart(2, '0');
                                const formattedDay = day.padStart(2, '0');
                                dateInput.value = `${year}-${formattedMonth}-${formattedDay}`;
                            } else {
                                dateInput.value = ''; // Clear the hidden input if the date is incomplete
                            }
                        }

                        // Attach event listeners to the dropdowns
                        document.getElementById('terminated_day').addEventListener('change', updateTerminatedDate);
                        document.getElementById('terminated_month').addEventListener('change', updateTerminatedDate);
                        document.getElementById('terminated_year').addEventListener('change', updateTerminatedDate);

                        // Run on page load to set initial value
                        document.addEventListener('DOMContentLoaded', updateTerminatedDate);
                    </script>

                    <dt class="col-sm-3"><?= lang('Hr.reasonForTermination') ?></dt>
                    <dd class="col-sm-9">
                        <textarea class="form-control" name="terminated_reason"
                            rows="4"><?= old('terminated_reason', $employee->terminated_reason ?? '') ?></textarea>
                    </dd>
                </dl>

            </div>

        </div>




        <x-button-container>
            <x-button><?= lang('Hr.save') ?></x-button>
        </x-button-container>




    </x-admin-box>


    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const daySelect = document.getElementById('dob_day');
            const monthSelect = document.getElementById('dob_month');
            const yearSelect = document.getElementById('dob_year');
            const hiddenDob = document.getElementById('date_of_birth');

            function updateDobField() {
                const day = daySelect.value.padStart(2, '0');
                const month = monthSelect.value.padStart(2, '0');
                const year = yearSelect.value;

                if (day && month && year) {
                    const dateStr = `${year}-${month}-${day}`;
                    // Optional: Validate date (e.g., not Feb 30)
                    const dateObj = new Date(dateStr);
                    if (dateObj.getFullYear() == year && dateObj.getMonth() + 1 == month && dateObj.getDate() == day) {
                        hiddenDob.value = dateStr;
                        return;
                    }
                }
                // Invalid/empty: Clear hidden
                hiddenDob.value = '';
            }

            // Listen to all three selects
            [daySelect, monthSelect, yearSelect].forEach(select => {
                select.addEventListener('change', updateDobField);
            });

            // Initial call in case pre-loaded
            updateDobField();
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const maritalStatusSelect = document.getElementById('marital_status');
            const spouseDetails = document.getElementById('spouse-details');

            function toggleSpouseDetails() {
                if (maritalStatusSelect.value === 'single') {
                    spouseDetails.classList.add('d-none');
                } else {
                    spouseDetails.classList.remove('d-none');
                }
            }

            // Run on page load
            toggleSpouseDetails();

            // Run on select change
            maritalStatusSelect.addEventListener('change', toggleSpouseDetails);
        });
    </script>



    <?php if (isset($page) && $page->deleted_at !== null): ?>
        <div class="alert danger">
            <?= lang('Pages.pageWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($page->deleted_at)->humanize() ?>.
            <a href="<?= url_to('recycler-restore', 'pages', $page->id) ?>"><?= lang('Pages.restorePage') ?></a>
        </div>
    <?php endif; ?>
    <!-- Return Vehicle Modal -->
    <div class="modal fade" id="returnVehicleModal" tabindex="-1" aria-labelledby="returnVehicleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="returnVehicleModalLabel">
                        <i class="bi bi-arrow-return-left me-2"></i>Return Vehicle
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="returnVehicleAssignmentId">
                    <div class="mb-3">
                        <label for="returnDate" class="form-label">Return Date</label>
                        <input type="date" class="form-control" id="returnDate">
                    </div>
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Are you sure you want to return this vehicle? This action cannot be undone.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmReturnBtn" onclick="confirmReturnVehicle()">
                        <i class="bi bi-arrow-return-left me-2"></i>Return Vehicle
                    </button>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-danger" id="confirmReturnBtn" onclick="confirmReturnVehicle()">
                    <i class="bi bi-arrow-return-left me-2"></i>Return Vehicle
                </button>
            </div>
        </div> 
    </div>

    <?php $this->endSection() ?>