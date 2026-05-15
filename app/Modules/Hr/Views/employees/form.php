<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<?php
    use Andegna\DateTime as EthiopianDateTime;
    use Andegna\Constants;

    use Bonfire\Users\Models\UserModel;
    $userModel = new UserModel();    


        $currentUserId = intval(auth()->id());
        $userForBlock = $userModel->find($currentUserId);

        // Get user's groups for debugging
        $userGroups = $userForBlock->getGroups();



        $allowedGroups = [
                'superadmin',
                'general_manager',
                ];

        $hasAccess = false;
        foreach ($allowedGroups as $allowedGroup) {
            if ($userForBlock->inGroup($allowedGroup)) {
                $hasAccess = true;
                break;
            }
        }    


?>


<?php
if (!is_null($employee->id ?? null)) {
    $fullName = trim(esc($employee->first_name . ' ' . $employee->father_name . ' ' . $employee->last_name));
    $jobTitle = esc($employee->job_title ?? lang('Hr.jobTitleNotSet')); // Added job title
    $initials = !empty($employee->first_name) ? strtoupper(substr($employee->first_name, 0, 1) . substr($employee->father_name, 0, 1)) : lang('Hr.notAvailable');
}
?>

<?php
    $isEdit = ! is_null($employee->id ?? null);
    $restrictedFieldAttrs = ($isEdit && ! $canEditRestrictedFields) ? 'disabled' : '';
    $isTerminatedEmployee = ($isEdit && ($employee->employment_status ?? '') === 'terminated');
?>

<x-page-head>
    <div class="row">
        <div class="col"> 
            <a href="<?= site_url(ADMIN_AREA . '/hr/employees') ?>" class="back">&larr; <?= lang('Hr.employeeTitle') ?></a>
            <h2><?= ! is_null($employee->id ?? null) ? lang('Hr.editEmployee') : lang('Hr.newEmployeesTitle') ?></h2> 
        </div>
        <?php if (! is_null($employee->id ?? null) && auth()->user()->can('employees.view')): ?>
            <div class="col-auto">
                <a href="<?= url_to('employee-show', $employee->hash_id) ?>" class="d-inline-flex align-items-center btn btn-outline-primary   px-4 py-2 rounded-pill"><?= lang('Hr.show') ?></a>
            </div>
        <?php endif ?>
    </div>
</x-page-head>

<?php if ($isTerminatedEmployee && !$hasAccess): ?>
    <div class="alert alert-danger d-flex align-items-center gap-3 rounded-0 border-0 border-start border-4 border-danger shadow-sm mb-3" role="alert">
        <i class="bi bi-slash-circle fs-4 text-danger flex-shrink-0"></i>
        <div>
            <strong><?= lang('Hr.terminatedEmployeeCannotEdit') ?? 'Cannot edit terminated employee.' ?></strong>
            <?= lang('Hr.terminatedEmployeeContactICT') ?? 'If modification is needed, please contact the ICT department.' ?>
        </div>
    </div>
<?php endif; ?>

<div id="save-response"></div>
    <form action="<?= $adminLink . 'save' ?>" id="employee-form"
        method="post" 
        enctype="multipart/form-data" 
        autocomplete="off"
        hx-post="<?= $adminLink . 'save' ?>"
        hx-target="#save-response"
        hx-swap="innerHTML"
        hx-encoding="multipart/form-data"
        hx-disabled-elt="#saveBtn"
        hx-indicator="#save-spinner"
        novalidate>   
        <?= csrf_field() ?>


    <?php if (! is_null($employee->id ?? null)) : ?>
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
            border-color: var(--bs-primary) !important; /* Uses Bootstrap's primary color for the focus line */
        }

        .transition-all { transition: all 0.2s ease-in-out; }
    
        .transition-all {
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        

        #terminated_date_inline {
            cursor: pointer;
            background: transparent;
        }

        /* Flatpickr Modern Tweaks */
        .flatpickr-calendar-terminated {
            border-radius: 12px;
            border: none;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }
        
        .flatpickr-day-terminated.selected {
            background: #dc3545;
            border-color: #dc3545;
        }

        
    </style>
    
    <div class="row">
        <div class='col-md-1'>

        </div>
       <div class="col-md-4">
            
            <input type="text" id="first_name" name="first_name" 
                class="form-control border-0 shadow-none px-3 fw-bold"
                placeholder="<?= lang('Hr.firstName') ?>"
                value="<?= old('first_name', $user->first_name ?? '') ?>" onblur="this.value=this.value.toUpperCase()" required>
        </div>

        <div class="col-md-3">
            
            <input type="text" id="last_name" name="last_name" 
                class="form-control border-0 shadow-none px-3 fw-bold"
                placeholder="<?= lang('Hr.fatherName') ?>"
                value="<?= old('last_name', $user->last_name ?? '') ?>" onblur="this.value=this.value.toUpperCase()" required>
        </div>

        <div class="col-md-3">
            
            <input type="text" id="grand_father_name" name="grand_father_name" 
                class="form-control border-0 shadow-none px-3 fw-bold"
                placeholder="<?= lang('Hr.grandFatherName') ?>"
                value="<?= old('grand_father_name', $employee->grand_father_name ?? '----') ?>" onblur="this.value=this.value.toUpperCase()" required>
        </div>
    </div>

    <div class="d-flex flex-column flex-md-row align-items-md-start p-2 gap-3">
        <div class="flex-shrink-0">
            <label for="photoUpload" style="cursor: pointer;" title="<?= lang('Hr.changeProfilePhoto') ?>">
                <?php if (!empty($employee->photo)): ?>
                    <img src="<?= esc($employee->photo) ?>" alt="<?= $fullName ?>" 
                         class="rounded-circle" style="width: 100px; height: 100px; object-fit: cover;">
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
                <input type="email" class="form-control border-0 shadow-none px-0" placeholder="<?= lang('Hr.emailAddress') ?>" value="<?= old('email', $user->email ?? '') ?>" 
                    <?= isset($employee->id) ? 'readonly' : '' ?>>
            </div>

            <div class="line-input-group d-flex align-items-center border-bottom ">
                <i class="bi bi-telephone fs-5 text-secondary me-3"></i>
                <input type="tel" class="form-control border-0 shadow-none px-0" placeholder="<?= lang('Hr.phoneNumber') ?>" id="cell_phone" name="cell_phone"   value="<?= old('cell_phone', $employee->cell_phone ?? '') ?>">

            </div>

            <div class="row ">
                
                <div class="col line-input-group d-flex align-items-center border-bottom ">
                    <i class="bi bi-geo-alt fs-5 text-secondary me-3"></i>
                    <input type="text" class="form-control border-0 shadow-none px-3" 
                            id="city" name="residual_city"  placeholder="<?= lang('Hr.city') ?>"
                            value="<?= old('residual_city', $employee->residual_city ?? '') ?>">
                </div>
                <div class="col line-input-group d-flex align-items-center border-bottom ">
                    
                    <input type="text" class="form-control border-0 shadow-none line-input-group" 
                        id="region" name="residual_region" placeholder="<?= lang('Hr.region') ?>"  
                        value="<?= old('residual_region', $employee->residual_region ?? '') ?>">
                </div>
                <div class="col line-input-group d-flex align-items-center border-bottom ">
                    <input type="text" class="form-control border-0 shadow-none line-input-group" 
                        id="residual_woreda_kebele" name="residual_woreda_kebele" placeholder="<?= lang('Hr.woredaKebele') ?>"  
                        value="<?= old('residual_woreda_kebele', $employee->residual_woreda_kebele ?? '') ?>">
                </div>
                 <div class="col line-input-group d-flex align-items-center border-bottom ">
                    <input type="text" class="form-control border-0 shadow-none line-input-group" 
                        id="residual_home_number" name="residual_home_number" placeholder="<?= lang('Hr.homeNo') ?>"  
                        value="<?= old('residual_home_number', $employee->residual_home_number ?? '') ?>">
                </div>
            </div>          

            <div class="line-input-group d-flex align-items-center border-bottom">
                <i class="bi bi-gender-ambiguous fs-5 text-secondary me-3"></i>
                <select class="form-select border-0 shadow-none px-0" name="gender" id="gender" aria-label="<?= lang('Hr.gender') ?>" placeholder="<?= lang('Hr.gender') ?>">
                        <option selected disabled><?= lang('Hr.selectGender') ?></option>
                        <option value="male" <?= old('gender', $employee->gender ?? '') == 'male' ? 'selected' : '' ?>><?= lang('Hr.male') ?></option>
                        <option value="female" <?= old('gender', $employee->gender ?? '') == 'female' ? 'selected' : '' ?>><?= lang('Hr.female') ?></option>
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
                        $months     = [
                            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'May', 6 => 'Jun',
                            7 => 'Jul', 8 => 'Aug', 9 => 'Sep', 10 => 'Oct', 11 => 'Nov', 12 => 'Dec',
                        ];
                    ?>

                    <div class="d-flex gap-2 w-100">

                        <select id="dob_day" class="form-select border-0 shadow-none flex-fill" >
                            <option value="" disabled <?= empty($d) ? 'selected' : '' ?>><?= lang('Hr.day') ?></option>
                            <?php for($i=1; $i<=31; $i++): ?>
                                <option value="<?= $i ?>" <?= (int)$d === $i ? 'selected' : '' ?>><?= $i ?></option>
                            <?php endfor; ?>
                        </select>

                        <select id="dob_month" class="form-select border-0 shadow-none flex-fill" >
                            <option value="" disabled <?= empty($m) ? 'selected' : '' ?>><?= lang('Hr.month') ?></option>
                            <?php foreach($months as $num => $name): ?>
                                <option value="<?= $num ?>" <?= (int)$m === $num ? 'selected' : '' ?>><?= $name ?></option>
                            <?php endforeach; ?>
                        </select>

                        <select id="dob_year" class="form-select border-0 shadow-none flex-fill" >
                            <option value="" disabled <?= empty($y) ? 'selected' : '' ?>><?= lang('Hr.year') ?></option>
                            <?php for($yr=$currentYear; $yr >= $currentYear - 100; $yr--): ?>
                                <option value="<?= $yr ?>" <?= (int)$y === $yr ? 'selected' : '' ?>><?= $yr ?></option>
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
                <button class="nav-link active text-dark fw-medium" id="personal-tab" data-bs-toggle="tab" data-bs-target="#personal" type="button" role="tab" aria-controls="personal" aria-selected="true">
                    <i class="bi bi-person-vcard me-3 fs-4"></i><?= lang('Hr.general') ?>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link text-dark fw-semibold" id="family-tab" data-bs-toggle="tab" data-bs-target="#family" type="button" role="tab" aria-controls="family" aria-selected="false">
                    <i class="bi bi-people me-3 fs-4"></i><?= lang('Hr.additional') ?>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link text-dark fw-semibold" id="info-tab"
                    data-bs-toggle="tab" data-bs-target="#info" type="button"
                    role="tab" aria-controls="info" aria-selected="false">
                <i class="bi bi-info-circle me-3 fs-4"></i><?= lang('Hr.otherInfo') ?>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link text-dark fw-semibold" id="payroll-tab"
                    data-bs-toggle="tab" data-bs-target="#payroll" type="button"
                    role="tab" aria-controls="payroll" aria-selected="false">
                <i class="bi bi-cash-coin me-3 fs-4"></i><?= lang('Hr.payroll') ?>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link text-dark fw-semibold" id="position-history-tab"
                    data-bs-toggle="tab" data-bs-target="#position-history" type="button"
                    role="tab" aria-controls="position-history" aria-selected="false">
                    <i class="bi bi-clock-history me-3 fs-4"></i><?= lang('Hr.positionHistory') ?>
                </button>
            </li>
        </ul>

    <div class="tab-content" id="infoTabsContent" 
     x-data="{ isTerminated: '<?= old('employment_status', $employee->employment_status ?? '') ?>' === 'terminated' }">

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
                        <input type="text" class="form-control border-0 shadow-none px-0" id="employee_code" name="employee_code" value="<?= old('employee_code', $employee->employee_code ?? '') ?>">
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="employment_status" class=""><?= lang('Hr.employmentStatus') ?></label><span class="text-danger">*</span>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-person-check fs-5 text-secondary me-3"></i>
                        <select class="form-select border-0 shadow-none px-0" id="employment_status" name="employment_status" @change="isTerminated = $event.target.value === 'terminated'">                            <?php $status = old('employment_status', $employee->employment_status ?? ''); ?>
                            <option value="" disabled <?= empty($status) ? 'selected' : '' ?>><?= lang('Hr.employmentStatus') ?></option>
                            <option value="probation" <?= $status == 'probation' ? 'selected' : '' ?>><?= lang('Hr.probation') ?></option>
                            <option value="active" <?= $status == 'active' ? 'selected' : '' ?>><?= lang('Hr.employmentStatusActive') ?></option>
                            <option value="pending" <?= $status == 'pending' ? 'selected' : '' ?>><?= lang('Hr.employmentStatusPending') ?></option>
                            <option value="terminated" <?= $status == 'terminated' ? 'selected' : '' ?>><?= lang('Hr.employmentStatusTerminated') ?></option>
                            <option value="suspended" <?= $status == 'suspended' ? 'selected' : '' ?>><?= lang('Hr.employmentStatusSuspended') ?></option>
                        </select>
                    </div>
                    <?php if ($isEdit && ! $canEditRestrictedFields): ?>
                        <input type="hidden" name="employment_status" value="<?= esc(old('employment_status', $employee->employment_status ?? '')) ?>">
                    <?php endif; ?>
                </div>

                <div class="col-12" x-show="isTerminated" x-transition:enter.duration.300ms x-cloak>
                <div class=" bg-opacity-10 border-0 rounded-4">

                    <div class="bg-white rounded-3">
                        <label for="terminated_date_inline" class="form-label fw-semibold text-secondary small uppercase-label mb-2">
                            <?= lang('Hr.terminationDate') ?> <span class="text-danger">*</span>
                        </label>
                        
                        <div class="line-input-group d-flex align-items-center border-bottom border-2 border-light pb-1 transition-all" id="flatpickr-container">
                            <i class="bi bi-calendar-x fs-5 text-danger me-3"></i>
                            <?php
                                $terminated = old('terminated_date', $employee->terminated_date ?? '');
                                if ($terminated === '0000-00-00') $terminated = '';
                                
                                
                            ?>
                            <input 
                                type="text" 
                                class="form-control border-0 shadow-none px-0 fw-bold text-dark"
                                id="terminated_date_inline"
                                name="terminated_date"
                                placeholder="YYYY-MM-DD"
                                value="<?= esc($terminated) ?>">
                        </div>

                       
                    </div>
                </div>
            </div>

                <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const ethDisplay = document.getElementById('ethiopian-date-display');

                    flatpickr("#terminated_date_inline", {
                        dateFormat: "Y-m-d",
                        maxDate: "today",
                        disableMobile: "true"
                    });
                });
                </script>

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
                            <option selected disabled value=""><?= lang('Hr.isSupervisorQuestion') ?></option>
                            <option value="Yes" <?= $currentsupervisorStatus == 'Yes' ? 'selected' : '' ?>><?= lang('Hr.yes') ?></option>
                            <option value="No" <?= $currentsupervisorStatus == 'No' ? 'selected' : '' ?>><?= lang('Hr.no') ?></option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="department_id" class=""><?= lang('Hr.department') ?><span class="text-danger"> *</span></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-buildings fs-5 text-secondary me-3"></i>
                        <select name="department_id" id="department_id" class="form-select border-0 shadow-none px-0">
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
                    <label for="select_supervisor"><?= lang('Hr.Supervisor') ?> </label>
                    <input type="hidden" id="supervisor_id" name="supervisor_id" value="<?= old('supervisor_id', '') ?>">
                    <div class="dropdown">
                        <button class="btn btn-light border w-100 text-start d-flex justify-content-between align-items-center" type="button" id="select_supervisor" data-bs-toggle="dropdown" aria-expanded="false">
                            <span id="selected_supervisor_text">
                                <?php if (empty($employee->supervisor_id)): ?>
                                    <?= lang('Hr.selectSupervisor') ?>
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
                                    placeholder="<?= lang('Hr.searchEmployeesByNameOrCode') ?>"
                                    id="employee_search"
                                    name="employee_search"
                                    hx-post="<?= site_url(ADMIN_AREA . '/hr/employees/search') ?>"
                                    hx-trigger="keyup changed delay:300ms"
                                    hx-target="#employee_list"
                                    hx-swap="innerHTML"
                                    hx-include="[name='employee_search']"
                                    hx-indicator="#search-indicator">
                                <div id="search-indicator" class="htmx-indicator small text-muted"><?= lang('Hr.searching') ?></div>
                            </div>
                            <ul id="employee_list" class="list-unstyled m-0">
                                <?php if (empty($employees)): ?>
                                    <li class="dropdown-item text-center text-muted py-2"><?= lang('Hr.noEmployeesFound') ?></li>
                                <?php else: ?>
                                    <?php foreach ($employees as $employeeRaw): ?>
                                        <li>
                                            <a class="dropdown-item select-employee" href="#" data-value="<?= esc($employeeRaw->id) ?>" data-text="<?= esc(($employeeRaw->first_name ?? '') . ' ' . ($employeeRaw->last_name ?? '')) ?>">
                                                <div class="fw-bold"><?= esc(($employeeRaw->first_name ?? '') . ' ' . ($employeeRaw->last_name ?? '')) ?></div>
                                                <small class="text-muted d-block"><?= esc($employeeRaw->employee_code ?? 'N/A') ?></small>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                    <div class="invalid-feedback"><?= lang('Hr.supervisorRequired') ?></div>
                </div> 

                <div class="col-md-6">
                    <label for="branch_id" class=""><?= lang('Hr.branch') ?><span class="text-danger"> *</span></label>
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
                    <label for="hire_date" class=""><?= lang('Hr.hireDate') ?><span class="text-danger"> *</span></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-calendar-plus fs-5 text-secondary me-3"></i>
                        
                        <?php
                            // Keep only the value for pre-filling (no more day/month/year selects)
                            $hireDate = old('hire_date', $employee->hire_date ?? '');
                            if ($hireDate === '0000-00-00' || empty($hireDate)) {
                                $hireDate = '';
                            }
                        ?>

                        
                        <!-- ✅ Replaced the 3 selects + hidden input with a single Flatpickr input -->
                        <input 
                            type="text" 
                            id="hire_date" 
                            name="hire_date" 
                            class="form-control border-0 shadow-none px-0"
                            value="<?= esc($hireDate) ?>"
                            placeholder="<?= lang('Hr.selectDate') ?? 'YYYY-MM-DD' ?>"
                            readonly> <!-- readonly is optional - Flatpickr handles it nicely -->


                    </div>

                    <!-- Ethiopian Calendar Display (unchanged - shows only on edit) -->
                    <?php if (!empty($hireDate) && $hireDate !== '0000-00-00'): ?>
                        <?php
                            $gregorian = new \DateTime($hireDate);
                            $ethDate = new EthiopianDateTime($gregorian);
                            $ethiopianFormatted = $ethDate->format('j F Y') . ' ዓ.ም.';
                        ?>
                        <div class="mt-3">
                            <small class="text-muted d-flex align-items-center gap-2">
                                <i class="bi bi-calendar3"></i>
                                <?= lang('Hr.hireDateEthiopian') ?? 'ቀጠሮ ቀን (ኢትዮጵያ)' ?>:
                            </small>
                            <div class="mt-1">
                                <?= esc($ethiopianFormatted) ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                
                <?php if (!empty($employee) && !empty($employee->id)): ?>
                    <?php if ($employee->employment_status === 'probation' || !$employee): ?>
                        <div class="col-sm-5 profile-info-label">Probation End Date (Manual)</div>
                        <div class="col-sm-7">
                            <input type="text" 
                                id="probation_end_date"
                                name="probation_end_date" 
                                class="form-control flatpickr"
                                value="<?= esc($employee->probation_end_date ?? '') ?>"
                                placeholder="Select end date">
                            <small class="text-muted">
                                Leave empty to use automatic calculation (hire date + company working days)
                            </small>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>


        
                <div class="col-md-6">
                    <label for="placeOfAssignment" class=""><?= lang('Hr.placeOfAssignment') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-pin-map fs-5 text-secondary me-3"></i>
                        <input type="text" class="form-control border-0 shadow-none px-0" id="placeOfAssignment" name="place_of_assignment" value="<?= old('place_of_assignment', $employee->place_of_assignment ?? '') ?>">                    </div>
                </div>

                <div class="col-md-6">
                    <label for="contract_working_days" class=""><?= lang('Hr.contractWorkingDays') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-calendar-week fs-5 text-secondary me-3"></i>
                        <input type="number" class="form-control border-0 shadow-none px-0" id="contract_working_days" name="contract_working_days" value="<?= old('contract_working_days', $employee->contract_working_days ?? '30') ?>">
                    </div>
                </div>                
                
                <!-- Pension ID Number -->
                <div class="col-md-6">
                    <label for="pension_id_number" class=""><?= lang('Hr.pensionIdNumber') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-card-text fs-5 text-secondary me-3"></i>
                        <input type="text" class="form-control border-0 shadow-none px-0" 
                            id="pension_id_number" name="pension_id_number" 
                            value="<?= old('pension_id_number', $employee->pension_id_number ?? '') ?>">
                    </div>
                </div>
           
                <!-- Orientation -->
                <div class="col-md-6">
                    <label for="orientation" class=""><?= lang('Hr.orientation') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-people fs-5 text-secondary me-3"></i>
                        <select class="form-select border-0 shadow-none px-0" id="orientation" name="orientation">
                            <?php $currentOrientation = old('orientation', $employee->orientation ?? 'no'); ?>
                            <option value="no" <?= $currentOrientation == 'no' ? 'selected' : '' ?>><?= lang('Hr.no') ?></option>
                            <option value="yes" <?= $currentOrientation == 'yes' ? 'selected' : '' ?>><?= lang('Hr.yes') ?></option>
                        </select>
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
                        <i class="bi bi-geo-alt-fill fs-5 text-secondary me-3" title="<?= lang('Hr.placeOfBirth') ?>"></i>
                        <div class="row g-2 w-100">
                            <div class="col-md-4">
                                <input type="text" class="form-control border-0 shadow-none px-0" id="pobCity" name="place_of_birth_city" placeholder="<?= lang('Hr.city') ?>" value="<?= old('place_of_birth_city', $employee->place_of_birth_city ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control border-0 shadow-none px-0" id="pobRegion" name="place_of_birth_region" placeholder="<?= lang('Hr.region') ?>" value="<?= old('place_of_birth_region', $employee->place_of_birth_region ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control border-0 shadow-none px-0" id="pobw_k" name="place_of_birth_woreda_kebele" placeholder="<?= lang('Hr.woredaKebele') ?>" value="<?= old('place_of_birth_woreda_kebele', $employee->place_of_birth_woreda_kebele ?? '') ?>">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="marital_status" class=""><?= lang('Hr.maritalStatus') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-gem fs-5 text-secondary me-3"></i>
                        <select class="form-select border-0 shadow-none px-0" id="marital_status" name="marital_status">
                            <?php $maritalStatus = old('marital_status', $employee->marital_status ?? ''); ?>
                            <option selected disabled value=""><?= lang('Hr.maritalStatus') ?></option>
                            <option value="single" <?= $maritalStatus == 'single' ? 'selected' : '' ?>><?= lang('Hr.single') ?></option>
                            <option value="married" <?= $maritalStatus == 'married' ? 'selected' : '' ?>><?= lang('Hr.married') ?></option>
                            <option value="divorced" <?= $maritalStatus == 'divorced' ? 'selected' : '' ?>><?= lang('Hr.divorced') ?></option>
                            <option value="widowed" <?= $maritalStatus == 'widowed' ? 'selected' : '' ?>><?= lang('Hr.widowed') ?></option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="physicalStatus" class=""><?= lang('Hr.physicalStatus') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-person-wheelchair fs-5 text-secondary me-3"></i>
                        <select class="form-select border-0 shadow-none px-0" id="physicalStatus" name="physical_status">
                            <?php $currentStatus = old('physical_status', $employee->physical_status ?? ''); ?>
                            <option selected disabled value=""><?= lang('Hr.physicalStatus') ?></option>
                            <option value="fit" <?= $currentStatus == 'fit' ? 'selected' : '' ?>><?= lang('Hr.fit') ?></option>
                            <option value="disabled" <?= $currentStatus == 'disabled' ? 'selected' : '' ?>><?= lang('Hr.disabled') ?></option>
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
                        <input type="text" class="form-control border-0 shadow-none px-0" 
                            id="companyId" name="company_id_number" 
                            value="<?= old('company_id_number', $employee->company_id_number ?? '') ?>">
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="fileNumber" class=""><?= lang('Hr.fileNumber') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-folder2-open fs-5 text-secondary me-3"></i>
                        <input type="text" class="form-control border-0 shadow-none px-0" 
                            id="fileNumber" name="file_number" 
                            value="<?= old('file_number', $employee->file_number ?? '') ?>">
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="tin_number" class=""><?= lang('Hr.tinNumber') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-file-earmark-ruled fs-5 text-secondary me-3"></i>
                        <input type="text" class="form-control border-0 shadow-none px-0" 
                            id="tin_number" name="tin_number" 
                            value="<?= old('tin_number', $employee->tin_number ?? '') ?>">
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="nationalId" class=""><?= lang('Hr.nationalIdNumber') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-person-badge fs-5 text-secondary me-3"></i>
                        <input type="text" class="form-control border-0 shadow-none px-0" 
                            id="nationalId" name="national_id_number" 
                            value="<?= old('national_id_number', $employee->national_id_number ?? '') ?>">
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="nationality" class=""><?= lang('Hr.nationality') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-flag fs-5 text-secondary me-3"></i>
                        <input type="text" id="nationality" class="form-control border-0 shadow-none px-0" 
                            name="nationality"  
                            value="<?= old('nationality', $employee->nationality ?? 'Ethiopia') ?>" />
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="postal_address" class=""><?= lang('Hr.poBox') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-mailbox fs-5 text-secondary me-3"></i>
                        <input type="text" class="form-control border-0 shadow-none px-0" 
                            id="postal_address" name="postal_address" 
                            value="<?= old('postal_address', $employee->postal_address ?? '') ?>">
                    </div>
                </div>

                

                <div class="col-md-6">
                    <label for="employee_phone_number" class=""><?= lang('Hr.secondePhoneNumber') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-telephone fs-5 text-secondary me-3"></i>
                        <span class="text-muted pe-2">+251</span>
                        <input type="text" class="form-control border-0 shadow-none px-0" 
                            id="employee_phone_number" name="telephone_number" 
                            value="<?= old('telephone_number', $employee->telephone_number ?? '') ?>">
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="secondary_email" class=""><?= lang('Hr.secondaryEmail') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-envelope fs-5 text-secondary me-3"></i>
                        <input type="email" class="form-control border-0 shadow-none px-0" 
                            id="secondary_email" name="secondary_email" 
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
                        selectedText.textContent = payrollStrings.selectedIdPrefix + ' ' + oldValue;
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
                        <i class="bi bi-person fs-5 text-secondary me-3" title="<?= lang('Hr.emergencyContactName') ?>"></i>
                        <div class="row g-2 w-100">
                            <div class="col-md-4">
                                <input type="text" class="form-control border-0 shadow-none px-0" id="refname" placeholder="<?= lang('Hr.firstName') ?>" name="incident_ref_first_name"  value="<?= old('incident_ref_first_name', $employee->incident_ref_first_name ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control border-0 shadow-none px-0" id="refMname"  placeholder="<?= lang('Hr.middleName') ?>" name="incident_ref_middle_name"  value="<?= old('incident_ref_middle_name', $employee->incident_ref_middle_name ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <input type="text" class="form-control border-0 shadow-none px-0" id="refLname"  placeholder="<?= lang('Hr.lastName') ?>" name="incident_ref_last_name"  value="<?= old('incident_ref_last_name', $employee->incident_ref_last_name ?? '') ?>">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <label for="phoneNumber" class=""><?= lang('Hr.emergencyContactPhone') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-telephone-inbound fs-5 text-secondary me-3"></i>
                        <span class="text-muted pe-2">+251</span>
                        <input type="text" class="form-control border-0 shadow-none px-0" id="phoneNumber" name="incident_ref_telephone_number"  value="<?= old('incident_ref_telephone_number', $employee->incident_ref_telephone_number ?? '') ?>">
                    </div>
                </div>
                <div class="col-12">
                    <label for="incident_ref_city" class=""><?= lang('Hr.emergencyContactAddress') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-house-door fs-5 text-secondary me-3" title="<?= lang('Hr.emergencyContactAddress') ?>"></i>
                        <div class="row g-2 w-100">
                            <div class="col-md-3">
                                <input type="text" class="form-control border-0 shadow-none px-0" placeholder="<?= lang('Hr.city') ?>" id="incident_ref_city" name="incident_ref_city"  value="<?= old('incident_ref_city', $employee->incident_ref_city ?? '') ?>">
                            </div>
                            <div class="col-md-3">
                                <input type="text" class="form-control border-0 shadow-none px-0" placeholder="<?= lang('Hr.woredaKebele') ?>" id="incident_ref_woreda_kebele" name="incident_ref_woreda_kebele"  value="<?= old('incident_ref_woreda_kebele', $employee->incident_ref_woreda_kebele ?? '') ?>">
                            </div>
                            <div class="col-md-3">
                                <input type="text" class="form-control border-0 shadow-none px-0" placeholder="<?= lang('Hr.homeNo') ?>" id="incident_ref_home_number" name="incident_ref_home_number"  value="<?= old('incident_ref_home_number', $employee->incident_ref_home_number ?? '') ?>">
                            </div>
                            <div class="col-md-3">
                                <input type="text" class="form-control border-0 shadow-none px-0" placeholder="<?= lang('Hr.poBox') ?>" id="incident_ref_pobox" name="incident_ref_pobox"  value="<?= old('incident_ref_pobox', $employee->incident_ref_pobox ?? '') ?>">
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
                            <i class="bi bi-person-heart fs-5 text-secondary me-3" title="<?= lang('Hr.spouseName') ?>"></i>
                            <div class="row g-2 w-100">
                                <div class="col-md-4">
                                    <input type="text" class="form-control border-0 shadow-none px-0" id="spousname" placeholder="<?= lang('Hr.firstName') ?>" name="spouse_first_name"  value="<?= old('spouse_first_name', $employee->spouse_first_name ?? '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control border-0 shadow-none px-0" id="spouseMname" placeholder="<?= lang('Hr.middleName') ?>" name="spouse_middle_name" value="<?= old('spouse_middle_name', $employee->spouse_middle_name ?? '') ?>">
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control border-0 shadow-none px-0" id="spouseLname" placeholder="<?= lang('Hr.lastName') ?>" name="spouse_last_name"  value="<?= old('spouse_last_name', $employee->spouse_last_name ?? '') ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label for="spouse_telephone_number" class=""><?= lang('Hr.spousePhone') ?></label>
                        <div class="line-input-group d-flex align-items-center border-bottom">
                            <i class="bi bi-phone fs-5 text-secondary me-3"></i>
                            <span class="text-muted pe-2">+251</span>
                            <input type="text" class="form-control border-0 shadow-none px-0" id="spouse_telephone_number" name="spouse_telephone_number"  value="<?= old('spouse_telephone_number', $employee->spouse_telephone_number ?? '') ?>">
                        </div>
                    </div>
                    <div class="col-12">
                        <label for="spouse_city" class=""><?= lang('Hr.spouseAddress') ?></label>
                        <div class="line-input-group d-flex align-items-center border-bottom">
                            <i class="bi bi-house-heart fs-5 text-secondary me-3" title="<?= lang('Hr.spouseAddress') ?>"></i>
                            <div class="row g-2 w-100">
                                <div class="col-md-3">
                                    <input type="text" class="form-control border-0 shadow-none px-0" placeholder="<?= lang('Hr.city') ?>" id="spouse_city" name="spouse_city"  value="<?= old('spouse_city', $employee->spouse_city ?? '') ?>">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control border-0 shadow-none px-0" placeholder="<?= lang('Hr.woredaKebele') ?>" id="spouse_woreda_kebele" name="spouse_woreda_kebele"  value="<?= old('spouse_woreda_kebele', $employee->spouse_woreda_kebele ?? '') ?>">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control border-0 shadow-none px-0" placeholder="<?= lang('Hr.homeNo') ?>" id="spouse_home_number" name="spouse_home_number"  value="<?= old('spouse_home_number', $employee->spouse_home_number ?? '') ?>">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control border-0 shadow-none px-0" placeholder="<?= lang('Hr.poBox') ?>" id="spouse_pobox" name="spouse_pobox"  value="<?= old('spouse_pobox', $employee->spouse_pobox ?? '') ?>">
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
                <span><?= lang('Hr.positionHistory') ?></span>
            </h4>

            <div class="card mb-4">
                <div class="card-body">
                    <?php
                        /** @var array $positionHistory */
                        $positionHistory = $positionHistory ?? [];
                    ?>

                    <?php if (empty($employee->id ?? null)): ?>
                        <p class="text-muted mb-0"><?= lang('Hr.saveEmployeeFirstToTrackPositionHistory') ?></p>
                    <?php elseif (empty($positionHistory)): ?>
                        <p class="text-muted mb-0"><?= lang('Hr.noPositionChangesRecordedYet') ?></p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th class="px-3 py-2"><?= lang('Hr.position') ?></th>
                                        <th class="px-3 py-2"><?= lang('Hr.grade') ?></th>
                                        <th class="px-3 py-2"><?= lang('Hr.level') ?></th>
                                        <th class="px-3 py-2"><?= lang('Hr.salary') ?></th>
                                        <th class="px-3 py-2"><?= lang('Hr.startDate') ?></th>
                                        <th class="px-3 py-2"><?= lang('Hr.endDate') ?></th>
                                        <th class="px-3 py-2"><?= lang('Hr.reason') ?></th>
                                        <th class="px-3 py-2"> Changed By</th>
                                        <th class="px-3 py-2"> Changed At</th>
                                        <th class="px-3 py-2 text-end"><?= lang('Hr.actions') ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($positionHistory as $assignment): ?>
                                        <tr>
                                            <td class="px-3 py-2"><?= esc($assignment->position_title ?? 'N/A') ?></td>
                                            <td class="px-3 py-2">
                                                <?php
                                                    $gradeCode = $assignment->grade_code ?? '';
                                                    $gradeName = $assignment->grade_name ?? '';
                                                    $gradeText = trim($gradeCode . ' ' . $gradeName);
                                                ?>
                                                <?= esc($gradeText ?: 'N/A') ?>
                                            </td>
                                            <td class="px-3 py-2"><?= esc(isset($assignment->level_number) ? 'Level ' . $assignment->level_number : 'N/A') ?></td>
                                            <td class="px-3 py-2"><?= esc(number_format((float) ($assignment->salary ?? 0), 2)) ?></td>
                                            <td class="px-3 py-2"><?= esc($assignment->start_date ?? 'N/A') ?></td>
                                            <td class="px-3 py-2"><?= esc($assignment->end_date ?? 'Current') ?></td>
                                            <td class="px-3 py-2"><?= esc($assignment->reason ?? '-') ?></td>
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
                    <span><?= lang('Hr.payrollSettings') ?></span>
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
                        $selectPositionLabel = lang('Hr.selectPosition');
                    }
                    if ($selectGradeLabel === 'Jobs.selectGrade') {
                        $selectGradeLabel = lang('Hr.selectGrade');
                    }
                    if ($selectLevelLabel === 'Jobs.selectLevel') {
                        $selectLevelLabel = lang('Hr.selectLevel');
                    }
                ?>

                <input type="hidden" name="employee_position_id" value="<?= old('employee_position_id', $positionAssignment->id ?? '') ?>">

                <div class="col-md-6">
                    <label for="position_id" class=""><?= lang('Hr.position') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-briefcase fs-5 text-secondary me-3"></i>
                        <select id="position_id" name="position_id" data-placeholder="<?= esc($selectPositionLabel) ?>" class="form-select border-0 shadow-none px-0">
                            <option value=""></option>
                            <?php foreach ($positionsOptions as $positionOption): ?>
                                <option value="<?= esc($positionOption->id) ?>" <?= (string) $selectedPositionId === (string) $positionOption->id ? 'selected' : '' ?>>
                                    <?= esc($positionOption->title) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const el = document.getElementById('position_id');
                    if (el && typeof TomSelect !== 'undefined' && !el.tomselect) {
                        new TomSelect(el, {
                            controlClass: 'ts-control form-control',
                            copyClassesToDropdown: false,
                            placeholder: <?= json_encode($selectPositionLabel) ?>,
                            maxItems: 1,
                            hideSelected: true,
                            closeAfterSelect: true,
                            allowEmptyOption: true,
                            searchField: ['text'], 
                            searchConjunction: 'and',
                            sortField: {
                                field: 'text',
                                direction: 'asc'
                            },
                            render: {
                                option: function(data, escape) {
                                    return '<div>' + escape(data.text) + '</div>';
                                }
                            }
                        });
                    }
                });
                </script>

                <div class="col-md-6">
                    <label for="position_grade_id" class=""><?= lang('Hr.grade') ?></label>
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
                    <label for="position_level_id" class=""><?= lang('Hr.level') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-layers fs-5 text-secondary me-3"></i>
                        <select class="form-select border-0 shadow-none px-0" id="position_level_id" name="position_level_id" data-selected="<?= esc($selectedLevelId) ?>">
                            <option value=""><?= esc($selectLevelLabel) ?></option>
                            <?php
                                $firstLevel = null;
                                $lastLevel  = null;
                                $gradeBaseSalary = null;
                                $gradeCeilingSalary = null;
                                if (! empty($levelsForGrade)) {
                                    $tmpLevels = array_values($levelsForGrade);
                                    $firstLevel = $tmpLevels[0] ?? null;
                                    $lastLevel  = $tmpLevels[count($tmpLevels) - 1] ?? null;
                                }
                                if ($selectedGradeId && isset($gradeMetaMap[(string) $selectedGradeId])) {
                                    $gradeBaseSalary = $gradeMetaMap[(string) $selectedGradeId]['base_salary'] ?? null;
                                    $gradeCeilingSalary = $gradeMetaMap[(string) $selectedGradeId]['ceiling_salary'] ?? null;
                                }

                                $baseSalaryDisplay = $gradeBaseSalary !== null && $gradeBaseSalary !== ''
                                    ? (float) $gradeBaseSalary
                                    : ($firstLevel['salary'] ?? null);
                                $ceilingSalaryDisplay = $gradeCeilingSalary !== null && $gradeCeilingSalary !== ''
                                    ? (float) $gradeCeilingSalary
                                    : ($lastLevel['salary'] ?? null);
                            ?>
                            <?php if ($firstLevel && $lastLevel && (string) $firstLevel['id'] === (string) $lastLevel['id']): ?>
                                <option value="<?= esc($firstLevel['id']) ?>" data-salary="<?= esc($baseSalaryDisplay) ?>" <?= (string) $selectedLevelId === (string) $firstLevel['id'] ? 'selected' : '' ?>>
                                    Base/Ceiling salary (<?= esc(number_format((float) $baseSalaryDisplay, 2)) ?>)
                                </option>
                            <?php elseif ($firstLevel && $lastLevel): ?>
                                <option value="<?= esc($firstLevel['id']) ?>" data-salary="<?= esc($baseSalaryDisplay) ?>" <?= (string) $selectedLevelId === (string) $firstLevel['id'] ? 'selected' : '' ?>>
                                    Base salary (<?= esc(number_format((float) $baseSalaryDisplay, 2)) ?>)
                                </option>
                            <?php endif; ?>

                            <?php foreach ($levelsForGrade as $level): ?>
                                <?php
                                    $isFirst = $firstLevel && (string) $level['id'] === (string) $firstLevel['id'];
                                    $isLast  = $lastLevel && (string) $level['id'] === (string) $lastLevel['id'];
                                    $selectedAttr = ((string) $selectedLevelId === (string) $level['id'] && ! $isFirst && ! $isLast) ? 'selected' : '';
                                ?>
                                <option value="<?= esc($level['id']) ?>" data-salary="<?= esc($level['salary']) ?>" <?= $selectedAttr ?>>
                                    <?= esc($level['label']) ?> (<?= esc(number_format($level['salary'], 2)) ?>)
                                </option>
                            <?php endforeach; ?>

                            <?php if ($firstLevel && $lastLevel && (string) $firstLevel['id'] !== (string) $lastLevel['id']): ?>
                                <option value="<?= esc($lastLevel['id']) ?>" data-salary="<?= esc($ceilingSalaryDisplay) ?>" <?= (string) $selectedLevelId === (string) $lastLevel['id'] ? 'selected' : '' ?>>
                                    Ceiling salary (<?= esc(number_format((float) $ceilingSalaryDisplay, 2)) ?>)
                                </option>
                            <?php endif; ?>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="position_salary" class=""><?= lang('Hr.baseSalaryEtb') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-currency-dollar fs-5 text-secondary me-3"></i>
                        <input type="number" step="0.01" class="form-control border-0 shadow-none px-0" id="position_salary" name="position_salary" value="<?= esc($positionSalaryValue) ?>" <?= $restrictedFieldAttrs ?> >
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="position_start_date" class=""><?= lang('Hr.effectiveDate') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-calendar-event fs-5 text-secondary me-3"></i>
                        <input type="date" class="form-control border-0 shadow-none px-0" id="position_start_date" name="position_start_date" value="<?= esc($positionStartDate) ?>">
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="position_reason" class=""><?= lang('Hr.changeReason') ?></label>
                    <div class="line-input-group d-flex align-items-start border-bottom">
                        <i class="bi bi-chat-text fs-5 text-secondary me-3 mt-1"></i>
                        <textarea class="form-control border-0 shadow-none px-0" id="position_reason" name="position_reason" rows="2" placeholder="<?= lang('Hr.optional') ?>" <?= $restrictedFieldAttrs ?> ><?= esc($positionReason) ?></textarea>
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="labour_union_member" class=""><?= lang('Hr.labourUnionMember') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-people fs-5 text-secondary me-3"></i>
                        <select class="form-select border-0 shadow-none px-0" id="labour_union_member" name="labour_union_member" <?= $restrictedFieldAttrs ?> >
                            <?php $unionStatus = old('labour_union_member', $employee->labour_union_member ?? 0); ?>
                            <option value="0" <?= $unionStatus == 0 ? 'selected' : '' ?>><?= lang('Hr.no') ?></option>
                            <option value="1" <?= $unionStatus == 1 ? 'selected' : '' ?>><?= lang('Hr.yes') ?></option>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="provident_fund_plan_code" class=""><?= lang('Hr.providentFundPlan') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-piggy-bank fs-5 text-secondary me-3"></i>
                        <select class="form-select border-0 shadow-none px-0" id="provident_fund_plan_code" name="provident_fund_plan_code" <?= $restrictedFieldAttrs ?> >
                            <option value=""><?= lang('Hr.selectProvidentFundPlan') ?></option>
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
                    <label for="pension_rule_code" class=""><?= lang('Hr.pensionRule') ?></label>
                    <div class="line-input-group d-flex align-items-center border-bottom">
                        <i class="bi bi-shield-check fs-5 text-secondary me-3"></i>
                        <select class="form-select border-0 shadow-none px-0" id="pension_rule_code" name="pension_rule_code" <?= $restrictedFieldAttrs ?> >
                            <option value=""><?= lang('Hr.selectPensionRule') ?></option>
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
                    <label for="provident_fund_bank_account" class=""><?= lang('Hr.providentFundBankAccount') ?></label>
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
            <button type="button" class="btn btn-primary" onclick="savePayrollSettings()" <?= $restrictedFieldAttrs ?> >
                <i class="bi bi-save me-1"></i> <?= lang('Hr.payrollSettingsSave') ?>
            </button>
        </div>
    </div>

    <!-- Bank Accounts Section -->
    <h4 class="fs-6 fw-bold d-flex align-items-center pt-3 pb-3 mb-3 text-dark">
        <i data-lucide="credit-card" class="me-2 text-info" style="width:18px;"></i>
        <span><?= lang('Hr.bankAccounts') ?></span>
    </h4>

    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0"><?= lang('Hr.employeeBankAccounts') ?></h6>
                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill" 
                    hx-get="<?= $adminLink . 'addBankAccount/' . esc($hash_id ?? $employee->hash_id ?? '') ?>"
                    hx-target="#modals-container"
                    hx-trigger="click"
                    hx-swap="innerHTML"
                    <?= empty($hash_id ?? $employee->hash_id ?? '') ? 'disabled title="' . esc(lang('Hr.saveEmployee')) . '"' : '' ?>
                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <i class="bi bi-plus-circle me-1"></i> <?= lang('Hr.addBankAccount') ?>
                </button>
            </div>
            
                <div class="table-responsive">
                    <table class="table table-borderless table-hover align-middle table-sm" id="bank-accounts-table">
                        <thead>
                            <tr>
                                <th class="px-4 py-3"><?= lang('Hr.bank') ?></th>
                                <th class="px-4 py-3"><?= lang('Hr.accountNumber') ?></th>
                                <th class="px-4 py-3"><?= lang('Hr.primaryAccount') ?></th>
                                <th class="px-4 py-3"><?= lang('Hr.status') ?></th>
                                <th class="px-4 py-3 text-end"><?= lang('Hr.actions') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4"><?= lang('Hr.noBankAccountsAddedYet') ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Benefits Section -->
    <h4 class="fs-6 fw-bold d-flex align-items-center pt-3 pb-3 mb-3 text-dark">
        <i data-lucide="gift" class="me-2 text-info" style="width:18px;"></i>
        <span><?= lang('Hr.benefits') ?></span>
    </h4>
    
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0"><?= lang('Hr.benefits') ?></h6>
                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill" 
                    hx-get="<?= $adminLink . 'addBenefit/' . esc($hash_id ?? $employee->hash_id ?? '') ?>"
                    hx-target="#modals-container"
                    hx-trigger="click"
                    hx-swap="innerHTML"
                    <?= empty($hash_id ?? $employee->hash_id ?? '') ? 'disabled title="' . esc(lang('Hr.saveEmployee')) . '"' : '' ?>
                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <i class="bi bi-plus-circle me-1"></i> <?= lang('Hr.addBenefit') ?>
                                        </button>
            </div>
            
            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle table-sm" id="benefits-table">
                    <thead>
                        <tr>
                            <th class="px-4 py-3"><?= lang('Hr.benefitType') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.amount') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.effectiveDate') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.endDate') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.status') ?></th>
                            <th class="px-4 py-3 text-end"><?= lang('Hr.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4"><?= lang('Hr.noBenefitsAssignedYet') ?></td>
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
                    <i class="bi bi-dash-circle text-danger me-2"></i><?= lang('Hr.deductions') ?>
                </h6>
                <button type="button" 
                    class="btn btn-sm btn-outline-danger rounded-pill"
                    hx-get="<?= $adminLink . 'addDeduction/' . esc($hash_id ?? $employee->hash_id ?? '') ?>"
                    hx-target="#modals-container"
                    hx-trigger="click"
                    hx-swap="innerHTML"
                    <?= empty($hash_id ?? $employee->hash_id ?? '') ? 'disabled title="' . esc(lang('Hr.saveEmployee')) . '"' : '' ?>
                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <i class="bi bi-dash-circle me-1"></i> <?= lang('Hr.addDeduction') ?>
                </button>
</div>
        </div>
        
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle table-sm" id="deductions-table">
                    <thead>
                        <tr>
                            <th class="px-4 py-3"><?= lang('Hr.deductionType') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.effectiveDate') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.endDate') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.status') ?></th>
                            <th class="px-4 py-3 text-end"><?= lang('Hr.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4"><?= lang('Hr.noDeductionsAssignedYet') ?></td>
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
        <span><?= lang('Hr.vehicles') ?></span>
    </h4>

    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0"><?= lang('Hr.vehicles') ?></h6>
                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill" 
                    hx-get="<?= $adminLink . 'assignVehicle/' . esc($hash_id ?? $employee->hash_id ?? '') ?>"
                    hx-target="#modals-container"
                    hx-trigger="click"
                    hx-swap="innerHTML"
                    <?= empty($hash_id ?? $employee->hash_id ?? '') ? 'disabled title="' . esc(lang('Hr.saveEmployee')) . '"' : '' ?>
                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <i class="bi bi-plus-circle me-1"></i> <?= lang('Hr.assignVehicle') ?>
                </button>
            </div>
            
            <div class="table-responsive">
                <table class="table table-borderless table-hover align-middle table-sm" id="vehicles-assignment-table">
                    <thead>
                        <tr>
                            <th class="px-4 py-3"><?= lang('Hr.vehicle') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.plateNumber') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.assignedDate') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.returnDate') ?></th>
                            <th class="px-4 py-3"><?= lang('Hr.status') ?></th>
                            <th class="px-4 py-3 text-end"><?= lang('Hr.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4"><?= lang('Hr.noVehiclesAssignedYet') ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<script>
        var payrollStrings = {
            notAvailable: <?= json_encode(lang('Hr.notAvailable')) ?>,
            unknown: <?= json_encode(lang('Hr.unknown')) ?>,
            present: <?= json_encode(lang('Hr.present')) ?>,
            current: <?= json_encode(lang('Hr.current')) ?>,
            yes: <?= json_encode(lang('Hr.yes')) ?>,
            no: <?= json_encode(lang('Hr.no')) ?>,
            saveEmployeeFirst: <?= json_encode(lang('Hr.payrollSettingsSaveEmployeeFirst')) ?>,
            formElementsNotFound: <?= json_encode(lang('Hr.payrollSettingsFormElementsNotFound')) ?>,
            savedSuccessfully: <?= json_encode(lang('Hr.payrollSettingsSavedSuccessfully')) ?>,
            unknownError: <?= json_encode(lang('Hr.payrollSettingsUnknownError')) ?>,
            errorOccurredPrefix: <?= json_encode(lang('Hr.genericErrorPrefix')) ?>,
            statusActive: <?= json_encode(lang('Hr.employmentStatusActive')) ?>,
            returnAction: <?= json_encode(lang('Hr.returnAction')) ?>,
            returning: <?= json_encode(lang('Hr.returning')) ?>,
            removeBenefitTitle: <?= json_encode(lang('Hr.removeBenefit')) ?>,
            removeDeductionTitle: <?= json_encode(lang('Hr.removeDeduction')) ?>,
            returnVehicleModalElementsNotFound: <?= json_encode(lang('Hr.returnVehicleModalElementsNotFound')) ?>,
            returnVehicleFormElementsNotFound: <?= json_encode(lang('Hr.returnVehicleFormElementsNotFound')) ?>,
            pleaseSelectReturnDate: <?= json_encode(lang('Hr.pleaseSelectReturnDate')) ?>,
            errorLoadingModal: <?= json_encode(lang('Hr.failedToLoadConfirmationModal')) ?>,
            htmxErrorPrefix: <?= json_encode(lang('Hr.genericErrorPrefix')) ?>,
            errorReturningVehiclePrefix: <?= json_encode(lang('Hr.errorReturningVehiclePrefix')) ?>,
            errorReturningVehicleGeneric: <?= json_encode(lang('Hr.errorReturningVehicleGeneric')) ?>,
            selectedIdPrefix: <?= json_encode(lang('Hr.selectedIdPrefix')) ?>,
        };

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

                const gradeLevels = Array.isArray(levelsByGrade[gradeId]) ? levelsByGrade[gradeId] : [];
                if (!gradeLevels.length) {
                    levelSelect.dataset.selected = '';
                    return;
                }

                const firstLevel = gradeLevels[0] || null;
                const lastLevel  = gradeLevels[gradeLevels.length - 1] || null;
                const hasSingleLevel = firstLevel && lastLevel && String(firstLevel.id) === String(lastLevel.id);

                const meta = gradeMeta && gradeMeta[gradeId] ? gradeMeta[gradeId] : null;
                const baseSalary = meta && meta.base_salary !== null && meta.base_salary !== undefined && meta.base_salary !== ''
                    ? meta.base_salary
                    : (firstLevel ? firstLevel.salary : '');
                const ceilingSalary = meta && meta.ceiling_salary !== null && meta.ceiling_salary !== undefined && meta.ceiling_salary !== ''
                    ? meta.ceiling_salary
                    : (lastLevel ? lastLevel.salary : '');

                const addOption = (value, salary, text, selected) => {
                    const option = document.createElement('option');
                    option.value = value;
                    option.dataset.salary = salary;
                    option.textContent = text;
                    if (selected) {
                        option.selected = true;
                    }
                    levelSelect.appendChild(option);
                };

                if (hasSingleLevel) {
                    addOption(
                        firstLevel.id,
                        baseSalary,
                        `Base/Ceiling salary (${formatSalaryDisplay(baseSalary)})`,
                        presetLevelId && String(presetLevelId) === String(firstLevel.id)
                    );
                    levelSelect.dataset.selected = presetLevelId || '';
                    return;
                }

                if (firstLevel) {
                    addOption(
                        firstLevel.id,
                        baseSalary,
                        `Base salary (${formatSalaryDisplay(baseSalary)})`,
                        presetLevelId && String(presetLevelId) === String(firstLevel.id)
                    );
                }

                gradeLevels.forEach((level) => {
                    const isFirst = firstLevel && String(level.id) === String(firstLevel.id);
                    const isLast  = lastLevel && String(level.id) === String(lastLevel.id);
                    const shouldPreventDuplicateSelected = presetLevelId && (isFirst || isLast);

                    addOption(
                        level.id,
                        level.salary,
                        `${level.label} (${formatSalaryDisplay(level.salary)})`,
                        ! shouldPreventDuplicateSelected && presetLevelId && String(presetLevelId) === String(level.id)
                    );
                });

                if (lastLevel) {
                    addOption(
                        lastLevel.id,
                        ceilingSalary,
                        `Ceiling salary (${formatSalaryDisplay(ceilingSalary)})`,
                        presetLevelId && String(presetLevelId) === String(lastLevel.id)
                    );
                }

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
                });
            }
        });

        function setPayrollMessage(type, message) {
            const el = document.getElementById('payroll-settings-message');
            if (!el) {
                return;
            }

            const resolvedMessage = (message === null || message === undefined || String(message).trim() === '')
                ? (type === 'success'
                    ? (payrollStrings.savedSuccessfully || 'Payroll settings saved successfully')
                    : (payrollStrings.unknownError || 'An error occurred'))
                : String(message);

            let typeClass = 'alert-info';
            if (type === 'success') {
                typeClass = 'alert-success';
            } else if (type === 'error') {
                typeClass = 'alert-danger';
            } else if (type === 'warning') {
                typeClass = 'alert-warning';
            }

            el.className = 'alert mb-0 ' + typeClass;
            el.textContent = resolvedMessage;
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
                setPayrollMessage('warning', payrollStrings.saveEmployeeFirst);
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
                setPayrollMessage('error', payrollStrings.formElementsNotFound);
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
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                }
                return response.json().catch(err => {
                    console.error('[PAYROLL][SAVE] Failed to parse JSON response from savePayrollSettings.', err);
                    setPayrollMessage('error', payrollStrings.unknownError);
                    throw err;
                });
            })
            .then(data => {
                console.log('[PAYROLL][SAVE] Parsed JSON response from savePayrollSettings:', data);
                if (data.success) {
                    setPayrollMessage('success', data.message || payrollStrings.savedSuccessfully);
                    loadPayrollSettings();
                } else {
                    console.warn('[PAYROLL][SAVE] Backend reported failure:', data);
                    setPayrollMessage('error', data.message || payrollStrings.unknownError);
                }
            })
            .catch(error => {
                console.error('[PAYROLL][SAVE] Fetch/processing error while saving payroll settings:', error);
                setPayrollMessage('error', payrollStrings.errorOccurredPrefix + ' ' + error.message);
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
                    if (positionSalaryEl) {
                        if (typeof employee.position_salary !== 'undefined' && employee.position_salary !== null && employee.position_salary !== '') {
                            positionSalaryEl.value = employee.position_salary;
                        } else if (employee.basic_salary) {
                            positionSalaryEl.value = employee.basic_salary;
                        }
                    }
                    if (mainBasicSalaryEl && employee.basic_salary) {
                        mainBasicSalaryEl.value = employee.basic_salary;
                    }
                    
                    // Update Labour Union Member
                    const labourUnionEl = document.getElementById('labour_union_member');
                    if (labourUnionEl) {
                        labourUnionEl.value = employee.labour_union_member || '0';
                    }
                    
                    // Update Provident Fund Plan
                    const pfPlanEl = document.getElementById('provident_fund_plan_code');
                    if (pfPlanEl && employee.provident_fund_plan_code) {
                        pfPlanEl.value = employee.provident_fund_plan_code;
                    }
                    
                    // Update Pension Rule
                    const pensionRuleEl = document.getElementById('pension_rule_code');
                    if (pensionRuleEl && employee.pension_rule_code) {
                        pensionRuleEl.value = employee.pension_rule_code;
                    }
                    
                    // Update Provident Fund Bank Account
                    const pfBankEl = document.getElementById('provident_fund_bank_account');
                    if (pfBankEl && employee.provident_fund_bank_account) {
                        pfBankEl.value = employee.provident_fund_bank_account;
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
                        const positionIdStr = String(employee.position_id);
                        if (positionSelect.tomselect) {
                            positionSelect.tomselect.setValue(positionIdStr, true);
                        } else {
                            positionSelect.value = positionIdStr;
                        }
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
                tbody.innerHTML = `<tr><td colspan="5" class="text-center text-muted py-4"><?= esc(lang('Hr.errorLoadingBankAccounts')) ?></td></tr>`;
                return;
            }
            
            const accounts = Array.isArray(data) ? data : (data.data || data);
            
            if (!accounts || accounts.length === 0) {
                tbody.innerHTML = `<tr><td colspan="5" class="text-center text-muted py-4"><?= esc(lang('Hr.noBankAccountsAddedYet')) ?></td></tr>`;
            } else {
                accounts.forEach(account => {
                    const isPrimary = String(account.is_primary) === '1';
                    tbody.innerHTML += `
                        <tr>
                            <td class="px-4 py-2">${account.name || payrollStrings.notAvailable}</td>
                            <td class="px-4 py-2">${account.account_number}</td>
                            <td class="px-4 py-2">
                                <span class="badge ${isPrimary ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis'} rounded-pill">
                                    ${isPrimary ? payrollStrings.yes : payrollStrings.no}
                                </span>
                            </td>
                            <td class="px-4 py-2">
                                <span class="badge bg-success-subtle text-success-emphasis rounded-pill">${account.status || payrollStrings.statusActive}</span>
                            </td>
                            <td class="text-end px-4 py-2">
                                <button type="button" class="btn btn-sm btn-outline-primary" onclick="editBankAccount(${account.id})"><i class="bi bi-pencil"></i></button>
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeBankAccount(${account.id})"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    `;
                });
            }
        } catch (parseError) {
            const tbody = document.querySelector('#bank-accounts-table tbody');
            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4"><?= esc(lang('Hr.errorParsingResponse')) ?></td></tr>';
        }
    })
    .catch(error => {
        const tbody = document.querySelector('#bank-accounts-table tbody');
        tbody.innerHTML = `<tr><td colspan="5" class="text-center text-muted py-4"><?= esc(lang('Hr.networkErrorLoadingBankAccounts')) ?></td></tr>`;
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
                    tbody.innerHTML = `<tr><td colspan="6" class="text-center text-muted py-4"><?= esc(lang('Hr.errorLoadingBenefits')) ?></td></tr>`;
                    return;
                }
                
                const benefits = Array.isArray(data) ? data : (data.data || data);
                
                if (!benefits || benefits.length === 0) {
                        tbody.innerHTML = `<tr><td colspan="6" class="text-center text-muted py-4"><?= esc(lang('Hr.noBenefitsAssignedYet')) ?></td></tr>`;
                    } else {
                    benefits.forEach(benefit => {
                            const amountValue = (benefit.benefit_type_amount !== undefined && benefit.benefit_type_amount !== null && benefit.benefit_type_amount !== '')
                                ? Number(benefit.benefit_type_amount).toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })
                                : payrollStrings.notAvailable;
                            tbody.innerHTML += `
                                <tr>
                                    <td class="px-4 py-2">${benefit.benefit_name || benefit.name}</td>
                                    <td class="px-4 py-2">${amountValue}</td>
                                    <td class="px-4 py-2">${benefit.effective_date}</td>
                                    <td class="px-4 py-2">${benefit.end_date || payrollStrings.notAvailable}</td>
                                    <td class="px-4 py-2">
                                        <span class="badge bg-success-subtle text-success-emphasis rounded-pill">${benefit.status || payrollStrings.statusActive}</span>
                                    </td>
                                    <td class="text-end px-4 py-2">
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeBenefit('${benefit.hash_id}')" title="${payrollStrings.removeBenefitTitle}">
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
                tbody.innerHTML = `<tr><td colspan="6" class="text-center text-muted py-4"><?= esc(lang('Hr.errorLoadingBenefits')) ?></td></tr>`;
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
            tbody.innerHTML = `<tr><td colspan="6" class="text-center text-muted py-4"><?= esc(lang('Hr.errorLoadingDeductions')) ?></td></tr>`;
            return;
        }
        
        const deductions = Array.isArray(data) ? data : (data.data || data);
        
        if (!deductions || deductions.length === 0) {
            tbody.innerHTML = `<tr><td colspan="6" class="text-center text-muted py-4"><?= esc(lang('Hr.noDeductionsAssignedYet')) ?></td></tr>`;
        } else {
            deductions.forEach(deduction => {
                tbody.innerHTML += `
                    <tr>
                        <td class="px-4 py-2">${deduction.deduction_name || deduction.name}</td>
                        <td class="px-4 py-2">${deduction.effective_date}</td>
                        <td class="px-4 py-2">${deduction.end_date || payrollStrings.notAvailable}</td>
                        <td class="px-4 py-2">
                            <span class="badge bg-success-subtle text-success-emphasis rounded-pill">${deduction.status || payrollStrings.statusActive}</span>
                        </td>
                        <td class="text-end px-4 py-2">
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeDeduction('${deduction.hash_id}')" title="${payrollStrings.removeDeductionTitle}">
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
        tbody.innerHTML = `<tr><td colspan="6" class="text-center text-muted py-4"><?= esc(lang('Hr.errorLoadingDeductions')) ?></td></tr>`;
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
            const modalElement = modalsContainer.querySelector('.modal');
            if (modalElement) {
                const modal = new bootstrap.Modal(modalElement);
                modalElement.addEventListener('hidden.bs.modal', () => {
                    modalsContainer.innerHTML = '';
                    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                    document.body.classList.remove('modal-open');
                    document.body.style.removeProperty('padding-right');
                }, { once: true });
                modal.show();
            }
        }
    })
    .catch(error => {
        console.error('Error loading modal:', error);
        alert(payrollStrings.errorLoadingModal);
    });
}

// Add this to form.js or form.php
function openDeductionModal() {
    const employeeHashId = '<?= isset($employee) ? $employee->hash_id : "" ?>';
    
    if (!employeeHashId) {
        if (window.location.pathname.includes('/employees/create')) {
            showToast('warning', <?= json_encode(lang('Hr.payrollSettingsSaveEmployeeFirst')) ?>);
            return;
        }
        showToast('error', <?= json_encode(lang('Hr.employeeNotLoadedProperly')) ?>);
        return;
    }

    const btn = document.querySelector('[onclick="openDeductionModal()"]');
    const originalHtml = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> ' + <?= json_encode(lang('Hr.loading')) ?>;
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
            showToast('error', <?= json_encode(lang('Hr.failedToLoadDeductionForm')) ?>);
        })
        .finally(() => {
            btn.innerHTML = originalHtml;
            btn.disabled = false;
        });
}



function loadVehicleAssignments() {
            if (!currentEmployeeHashId) return;
            
            fetch(`<?= site_url(ADMIN_AREA . '/hr/employees/getVehicleAssignments') ?>/${currentEmployeeHashId}`)
            .then(response => response.json())
            .then(data => {
                const tbody = document.querySelector('#vehicles-assignment-table tbody');
                tbody.innerHTML = '';
                
                if (data.success === false) {
                    tbody.innerHTML = `<tr><td colspan="7" class="text-center text-muted py-4"><?= esc(lang('Hr.errorLoadingVehicleAssignments')) ?></td></tr>`;
                    return;
                }
                
                const assignments = Array.isArray(data) ? data : (data.data || data);
                
                if (!assignments || assignments.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="7" class="text-center text-muted py-4"><?= esc(lang('Hr.noVehiclesAssignedYet')) ?></td></tr>`;
                } else {
                    assignments.forEach(assignment => {
                        tbody.innerHTML += `
                            <tr>
                                <td class="px-4 py-2">${assignment.vehicle_type || payrollStrings.notAvailable}</td>
                                <td class="px-4 py-2">${assignment.plate_number || payrollStrings.notAvailable}</td>
                                <td class="px-4 py-2">${assignment.assigned_date}</td>
                                <td class="px-4 py-2">${assignment.return_date || payrollStrings.current}</td>
                                <td class="px-4 py-2">
                                    <span class="badge bg-success-subtle text-success-emphasis rounded-pill">${assignment.status || payrollStrings.statusActive}</span>
                                </td>
                                <td class="text-end px-4 py-2">
                                    <button type="button" class="btn btn-sm btn-outline-warning" onclick="returnVehicle('${assignment.hash_id}')">${payrollStrings.returnAction}</button>                                </td>
                            </tr>
                        `;
                    });
                }
            })
            .catch(error => {
                console.error('Error loading vehicle assignments:', error);
                const tbody = document.querySelector('#vehicles-assignment-table tbody');
                tbody.innerHTML = `<tr><td colspan="7" class="text-center text-muted py-4"><?= esc(lang('Hr.errorLoadingVehicleAssignments')) ?></td></tr>`;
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
            const modalElement = modalsContainer.querySelector('.modal');
            if (modalElement) {
                const modal = new bootstrap.Modal(modalElement);
                modalElement.addEventListener('hidden.bs.modal', () => {
                    modalsContainer.innerHTML = '';
                    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                    document.body.classList.remove('modal-open');
                    document.body.style.removeProperty('padding-right');
                }, { once: true });
                modal.show();
            }
        }
    })
    .catch(error => {
        console.error('Error loading modal:', error);
        alert(payrollStrings.errorLoadingModal);
    });
}

function editBankAccount(accountId) {
    const url = `<?= base_url(ADMIN_AREA . '/hr/employees/editBankAccount') ?>/${accountId}`;

    fetch(url)
    .then(response => {
        if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
        return response.text();
    })
    .then(modalHtml => {
        const modalsContainer = document.getElementById('modals-container');
        if (modalsContainer) {
            modalsContainer.innerHTML = modalHtml;
        }
    })
    .catch(error => {
        console.error('Error loading modal:', error);
        alert(payrollStrings.errorLoadingModal);
    });
}

function closeModal() {
    const modalsContainer = document.getElementById('modals-container');
    if (modalsContainer) {
        modalsContainer.innerHTML = '';
    }

    document.querySelectorAll('#modal-backdrop, .modal-backdrop').forEach(el => el.remove());
    document.body.classList.remove('modal-open');
    document.body.style.removeProperty('padding-right');
}

document.addEventListener('submit', function(e) {
    const form = e.target;
    if (!form || form.id !== 'bank-account-form') {
        return;
    }

    e.preventDefault();

    const saveButton = form.querySelector('#save-button');
    const saveText = form.querySelector('#save-text');
    const saveSpinner = form.querySelector('#save-spinner');
    const alertContainer = document.getElementById('alert-container');

    const actionUrl = form.getAttribute('action');
    if (!actionUrl) {
        if (alertContainer) {
            alertContainer.innerHTML = `
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Missing form action URL.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;
        }
        return;
    }

    if (saveButton) saveButton.disabled = true;
    if (saveText) saveText.textContent = 'Saving...';
    if (saveSpinner) saveSpinner.classList.remove('d-none');

    const formData = new FormData(form);

    fetch(actionUrl, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.json().then(data => ({ ok: response.ok, data })))
    .then(({ ok, data }) => {
        if (saveButton) saveButton.disabled = false;
        if (saveText) saveText.textContent = 'Save';
        if (saveSpinner) saveSpinner.classList.add('d-none');

        if (alertContainer) {
            alertContainer.innerHTML = '';
        }

        if (!ok) {
            if (alertContainer) {
                alertContainer.innerHTML = `
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        ${data?.error || 'Request failed'}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
            }
            return;
        }

        if (data && data.success) {
            if (alertContainer) {
                alertContainer.innerHTML = `
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        ${data.message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
            }

            setTimeout(() => {
                closeModal();
                if (typeof loadBankAccounts === 'function') {
                    loadBankAccounts();
                }
            }, 500);
        } else {
            if (alertContainer) {
                alertContainer.innerHTML = `
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        ${data?.error || 'An error occurred'}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
            }
        }
    })
    .catch(error => {
        if (saveButton) saveButton.disabled = false;
        if (saveText) saveText.textContent = 'Save';
        if (saveSpinner) saveSpinner.classList.add('d-none');

        if (alertContainer) {
            alertContainer.innerHTML = `
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    Network error. Please try again.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            `;
        }

        console.error('Error:', error);
    });
});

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
                modalElement.addEventListener('hidden.bs.modal', () => {
                    modalsContainer.innerHTML = '';
                    document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                    document.body.classList.remove('modal-open');
                    document.body.style.removeProperty('padding-right');
                }, { once: true });
                modal.show();
            }
        }
    })
    .catch(error => {
        console.error('Error loading modal:', error);
        alert(payrollStrings.errorLoadingModal);
    });
}

function returnVehicle(assignmentHashId) {
    const assignmentIdEl = document.getElementById('returnVehicleAssignmentId');
    const returnDateEl = document.getElementById('returnDate');
    const modalEl = document.getElementById('returnVehicleModal');
    
    if (!assignmentIdEl || !returnDateEl || !modalEl) {
        console.error(payrollStrings.returnVehicleModalElementsNotFound);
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
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        if (notification.parentNode) {
            notification.remove();
        }
    }, 5000);
}

function confirmReturnVehicle() {
    const assignmentIdEl = document.getElementById('returnVehicleAssignmentId');
    const returnDateEl = document.getElementById('returnDate');
    
    if (!assignmentIdEl || !returnDateEl) {
        console.error(payrollStrings.returnVehicleFormElementsNotFound);
        return;
    }
    
    const assignmentHashId = assignmentIdEl.value;
    const returnDate = returnDateEl.value;
    
    if (!returnDate) {
        alert(payrollStrings.pleaseSelectReturnDate);
        return;
    }
    
    const submitBtn = document.getElementById('confirmReturnBtn');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span> ' + payrollStrings.returning;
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
            showNotification(payrollStrings.errorReturningVehiclePrefix + ' ' + (data.message || ''), 'error');
        }
    })
    .catch(error => {
        console.error(payrollStrings.errorReturningVehiclePrefix, error);
        showNotification(payrollStrings.errorReturningVehicleGeneric, 'error');
    })
    .finally(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}

document.addEventListener('DOMContentLoaded', function() {
    if (currentEmployeeId) {
        loadBankAccounts();
        loadBenefits();
        loadVehicleAssignments();
        loadDeductions();
        loadPayrollSettings();
    }
    
    const payrollTab = document.getElementById('payroll-tab');
    if (payrollTab) {
        payrollTab.addEventListener('shown.bs.tab', function (e) {
            if (currentEmployeeId) {
                loadBankAccounts();
                loadBenefits();
                loadVehicleAssignments();
                loadDeductions();
                loadPayrollSettings();
            }
        });
    }
});

</script>
    </div>
</x-admin-box>

<script>
    function updateHireDate() {
        const canEditRestrictedFields = <?= json_encode($canEditRestrictedFields) ?>;
        if (!canEditRestrictedFields) {
            return;
        }
        const day = document.getElementById('hire_day').value;
        const month = document.getElementById('hire_month').value;
        const year = document.getElementById('hire_year').value;

        if(day && month && year){
            // Format as YYYY-MM-DD
            const formatted = `${year}-${String(month).padStart(2,'0')}-${String(day).padStart(2,'0')}`;
            document.getElementById('hire_date').value = formatted;
        } else {
            document.getElementById('hire_date').value = '';
        }
    }
</script>

<x-admin-box>
    <div class="col-12">
        <!-- Section Header -->
        <div class="col d-flex justify-content-between align-items-center pb-3">
            <h3 class="fs-5 fw-semibold text-dark mt-4 mb-3 border-0 pb-2"><?= lang('Hr.attachments') ?></h3>
        </div>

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
                            <?= lang('Hr.uploaded') ?>: <?= $policeDocument->uploaded_at ? date('M d, Y', strtotime($policeDocument->uploaded_at)) : lang('Hr.unknown') ?>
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
                    <div class="text-muted"><?= lang('Hr.noPoliceDocument') ?></div>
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
                        <p class="text-muted mb-1"><?= esc($medicalDocument->document_number) ?: lang('Hr.noDocumentNumber') ?></p>
                        <small class="text-muted d-block">
                            <?= lang('Hr.uploaded') ?>: <?= $medicalDocument->uploaded_at ? date('M d, Y', strtotime($medicalDocument->uploaded_at)) : lang('Hr.unknown') ?>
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
                <div class="col">
                    <div class="text-muted"><?= lang('Hr.noMedicalCertificate') ?></div>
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
                        <p class="text-muted mb-1"><?= esc($personalGuarantorDocument->document_number) ?: lang('Hr.noDocumentNumber') ?></p>
                        <small class="text-muted d-block">
                            <?= lang('Hr.uploaded') ?>: <?= $personalGuarantorDocument->uploaded_at ? date('M d, Y', strtotime($personalGuarantorDocument->uploaded_at)) : lang('Hr.unknown') ?>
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
                    <div class="text-muted"><?= lang('Hr.noPersonalGuarantorDocument') ?></div>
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
        <?php endif; ?>


        <!-- Experience Letters Display -->
        <?php if (!empty($experienceDocuments)): ?>
            <?php foreach ($experienceDocuments as $experienceDocument): ?>
                <div class="row align-items-start g-3 py-3 rounded hover-bg-light">
                    <div class="col-auto text-primary">
                        <i data-lucide="paperclip"></i>
                    </div>
                    <div class="col d-flex align-items-start gap-2">
                        <div>
                            <h4 class="fs-6 fw-bold mb-1"><?= esc(ucfirst(str_replace('_', ' ', $experienceDocument->document_type))) ?></h4>
                            <p class="text-muted mb-1"><?= esc($experienceDocument->document_number) ?: lang('Hr.noDocumentNumber') ?></p>
                            <small class="text-muted d-block">
                                <?= lang('Hr.uploaded') ?>: <?= $experienceDocument->uploaded_at ? date('M d, Y', strtotime($experienceDocument->uploaded_at)) : lang('Hr.unknown') ?>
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
                <div class="col">
                    <div class="text-muted"><?= lang('Hr.noExperienceLetters') ?></div>
                </div>
            </div>
        <?php endif; ?>
         <?php if (!empty($hash_id)): ?>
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
        <?php endif; ?>
    </div>
</x-admin-box>
<x-admin-box>
    <div id="work-experience-card-container">
        
        <div class="col d-flex justify-content-between align-items-center pb-3">
            <h3 class="fs-5 fw-semibold text-dark mt-4 mb-3 pb-2"><?= lang('Hr.workExperience') ?></h3>        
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
                            <?= $experience->start_date ? date('M Y', strtotime($experience->start_date)) : lang('Hr.unknown') ?> 
                            - 
                            <?= $experience->end_date ? date('M Y', strtotime($experience->end_date)) : lang('Hr.present') ?>
                        </small>
                    </div>
                </div>
                <?php if (auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') || auth()->user()->inGroup('ceo') || auth()->user()->inGroup('hr_manager')): ?>
                <div class="col p-2 px-2">
                    <button class="btn btn-sm btn-outline-primary rounded-pill"
                        hx-get="<?= $adminLink . 'edit_employee_work_experience/'. esc($experience->hash_id) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i class="fa fa-edit"></i> <?= lang('Hr.edit') ?>
                    </button>

                    <button class="btn btn-sm btn-outline-danger rounded-pill"
                        hx-get="<?= $adminLink . 'remove_applicant_work_experience/' . esc($experience->hash_id) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i class="fa fa-trash"></i> <?= lang('Hr.delete') ?>
                    </button>
                </div>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-muted"><?= lang('Hr.noWorkExperienceAvailable') ?></div>
        <?php endif; ?>
        
        <?php if (!empty($hash_id)): ?>
            <button 
                class="btn btn-outline-primary d-flex align-items-center mt-4 rounded-pill"
                hx-get="<?= site_url(ADMIN_AREA . '/hr/employees/addWorkExperienceEmployee/' . esc($hash_id)) ?>"
                hx-target="#modals-container"
                hx-trigger="click"
                hx-swap="innerHTML"
                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                <i data-lucide="plus" class="me-2" style="width:16px;"></i>
                <?= lang('Hr.addWorkExperience') ?>
            </button>
        <?php endif; ?>
    </div>
</x-admin-box>


<x-admin-box>
    <div id="education-card-container">
        
        <div class="col d-flex justify-content-between align-items-center pb-3">
            <h3 class="fs-5 fw-semibold text-dark mt-4 mb-3 pb-2"><?= lang('Hr.education') ?></h3>        
        </div>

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
                            <?= $education->start_date ? date('M Y', strtotime($education->start_date)) : lang('Hr.unknown') ?> 
                            - 
                            <?= $education->end_date ? date('M Y', strtotime($education->end_date)) : lang('Hr.present') ?>
                            <?= isset($education->cgpa) ? ' | ' . lang('Hr.cgpaPrefix') . ' ' . esc($education->cgpa) : '' ?>
                        </small>
                    </div>
                </div>
                <?php if (auth()->user()->inGroup('superadmin') || auth()->user()->inGroup('admin') || auth()->user()->inGroup('ceo') || auth()->user()->inGroup('hr_manager')): ?>
                <div class="col p-2 px-2">
                    <button class="btn btn-sm btn-outline-primary rounded-pill"
                        hx-get="<?= $adminLink . 'edit_employee_education/'. esc($education->hash_id) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i class="fa fa-edit"></i> <?= lang('Hr.edit') ?>
                    </button>

                    <button class="btn btn-sm btn-outline-danger rounded-pill"
                        hx-get="<?= $adminLink . 'remove_employee_education/' . esc($education->hash_id) ?>"
                        hx-target="#modals-container"
                        hx-trigger="click"
                        hx-swap="innerHTML"
                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                        <i class="fa fa-trash"></i> <?= lang('Hr.delete') ?>
                    </button>
                </div>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-muted"><?= lang('Hr.noEducationHistoryAvailable') ?></div>
        <?php endif; ?>
        
        <?php if (!empty($hash_id)): ?>
            <button 
                class="btn btn-outline-primary d-flex align-items-center mt-4 rounded-pill"
                hx-get="<?= site_url(ADMIN_AREA . '/hr/employees/addEducationEmployee/' . esc($hash_id)) ?>"
                hx-target="#modals-container"
                hx-trigger="click"
                hx-swap="innerHTML"
                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                <i data-lucide="plus" class="me-2" style="width:16px;"></i>
                <?= lang('Hr.addEducation') ?>
            </button>
        <?php endif; ?>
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

        <?php if (isset($employee->employment_status) && $employee->employment_status === 'terminated'): ?>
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
            <div class="text-muted fst-italic">
            <textarea class="form-control" name="about" rows="6"><?= old('about', $employee->about ?? '') ?></textarea>            </div>
        </div>
    </div>

    <!-- Notes Tab -->
    <div class="tab-pane fade" id="notes-tab-pane" role="tabpanel" aria-labelledby="notes-tab" tabindex="0">
        <div class="p-3">
            <div class="text-muted fst-italic">
                <textarea class="form-control" name="notes" rows="6"><?= old('notes', $employee->notes ?? '') ?></textarea>            </div>
        </div>
    </div>

     <!-- Languages Tab -->
        <div class="tab-pane fade" id="languages-tab-pane" role="tabpanel" aria-labelledby="languages-tab" tabindex="0">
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
                                        <option value="" disabled <?= empty($languageName) ? 'selected' : '' ?>><?= lang('Hr.selectLanguage') ?></option>
                                        <option value="English" <?= $languageName === 'English' ? 'selected' : '' ?>><?= lang('Hr.english') ?></option>
                                        <option value="Amharic" <?= $languageName === 'Amharic' ? 'selected' : '' ?>><?= lang('Hr.amharic') ?></option>
                                        <option value="Spanish" <?= $languageName === 'Spanish' ? 'selected' : '' ?>><?= lang('Hr.spanish') ?></option>
                                        <option value="French" <?= $languageName === 'French' ? 'selected' : '' ?>><?= lang('Hr.french') ?></option>
                                        <option value="German" <?= $languageName === 'German' ? 'selected' : '' ?>><?= lang('Hr.german') ?></option>
                                        <option value="Chinese" <?= $languageName === 'Chinese' ? 'selected' : '' ?>><?= lang('Hr.chinese') ?></option>
                                    </select>
                                    <select class="form-select" name="languages[level][]">
                                        <option value="" disabled <?= empty($languageLevel) ? 'selected' : '' ?>><?= lang('Hr.selectLevel') ?></option>
                                        <option value="Beginner" <?= $languageLevel === 'Beginner' ? 'selected' : '' ?>><?= lang('Hr.beginner') ?></option>
                                        <option value="Intermediate" <?= $languageLevel === 'Intermediate' ? 'selected' : '' ?>><?= lang('Hr.intermediate') ?></option>
                                        <option value="Advanced" <?= $languageLevel === 'Advanced' ? 'selected' : '' ?>><?= lang('Hr.advanced') ?></option>
                                        <option value="Fluent" <?= $languageLevel === 'Fluent' ? 'selected' : '' ?>><?= lang('Hr.fluent') ?></option>
                                        <option value="Native" <?= $languageLevel === 'Native' ? 'selected' : '' ?>><?= lang('Hr.native') ?></option>
                                    </select>
                                    <?php if ($index > 0): ?>
                                        <button type="button" class="btn btn-outline-danger btn-sm rounded-pill ms-2 remove-language-btn"><?= lang('Hr.remove') ?></button>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="button" id="addLanguageBtn" class="btn btn-outline-secondary btn-sm rounded-pill mt-2"><?= lang('Hr.addLanguage') ?></button>
            </div>

            <script>
                document.getElementById('addLanguageBtn').addEventListener('click', () => {
                const container = document.getElementById('languagesContainer');
                const newLanguageGroup = document.createElement('div');
                newLanguageGroup.className = 'input-group mb-2';
                newLanguageGroup.innerHTML = `
                    <select class="form-select" name="languages[name][]">
                        <option value="" disabled selected><?= esc(lang('Hr.selectLanguage')) ?></option>
                        <option value="English"><?= esc(lang('Hr.english')) ?></option>
                        <option value="Amharic"><?= esc(lang('Hr.amharic')) ?></option>
                        <option value="Spanish"><?= esc(lang('Hr.spanish')) ?></option>
                        <option value="French"><?= esc(lang('Hr.french')) ?></option>
                        <option value="German"><?= esc(lang('Hr.german')) ?></option>
                        <option value="Chinese"><?= esc(lang('Hr.chinese')) ?></option>
                    </select>
                    <select class="form-select" name="languages[level][]">
                        <option value="" disabled selected><?= esc(lang('Hr.selectLevel')) ?></option>
                        <option value="Beginner"><?= esc(lang('Hr.beginner')) ?></option>
                        <option value="Intermediate"><?= esc(lang('Hr.intermediate')) ?></option>
                        <option value="Advanced"><?= esc(lang('Hr.advanced')) ?></option>
                        <option value="Fluent"><?= esc(lang('Hr.fluent')) ?></option>
                        <option value="Native"><?= esc(lang('Hr.native')) ?></option>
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
    
    <div class="tab-pane fade" id="terminated-tab-pane" role="tabpanel" aria-labelledby="terminated-tab" tabindex="0">
        <dl class="row mt-4">
           

            <dt class="col-sm-3"><?= lang('Hr.reasonForTermination') ?></dt>
            <dd class="col-sm-9">                        
                <textarea class="form-control" name="terminated_reason" rows="4"><?= old('terminated_reason', $employee->terminated_reason ?? '') ?></textarea>
            </dd>
        </dl>

    </div>
 
</div>

    <x-button-container>
        

<?php if ($isTerminatedEmployee && !$hasAccess): ?>

<button type="disabled" class="btn btn-primary btn-lg text-decoration-none px-4 rounded-pill" disabled>
    Save (Locked)</button>
<?php else: ?>
<x-button><?= lang('Hr.save') ?></x-button>     

<?php endif; ?>

    </x-button-container>

</x-admin-box>

    <script>
        document.body.addEventListener('htmx:afterRequest', function(evt) {
            if (evt.detail.elt.id === 'saveBtn' || evt.detail.elt.closest('form')) {
                document.getElementById('save-spinner').classList.add('d-none');
            }
        });
    </script>
    <?php if (!is_null($employee->id ?? null)): ?>
        <script>
        // Convert PHP arrays to JavaScript
        const workingDays = <?= json_encode($workingDays) ?>;
        const holidayDates = <?= json_encode($holidayDates) ?>;

        // Map day names to weekday index (0 = Sunday, 1 = Monday, ...)
        const dayNameToIndex = {
            'Sun': 0, 'Mon': 1, 'Tue': 2, 'Wed': 3,
            'Thu': 4, 'Fri': 5, 'Sat': 6
        };

        const workingDayIndexes = new Set(workingDays.map(d => dayNameToIndex[d]));

        // Function that returns true for dates that should be disabled
        function isNonWorkingDay(date) {
            // 1. Disable if the day of week is not a working day
            if (!workingDayIndexes.has(date.getDay())) return true;
            
            // 2. Disable if the date is a company holiday
            const dateStr = date.toISOString().split('T')[0];
            return holidayDates.includes(dateStr);
        }

        // Initialise Flatpickr with the disable function
        document.addEventListener('DOMContentLoaded', function() {
            flatpickr("#probation_end_date", {
                dateFormat: "Y-m-d",
                locale: { firstDayOfWeek: 1 },
                allowInput: true,
                minDate: "today",
                disable: [isNonWorkingDay]
            });
        });
        </script>
    <?php endif; ?>
    
    <script>
      


        document.addEventListener('DOMContentLoaded', function() {
            const daySelect = document.getElementById('dob_day');
            const monthSelect = document.getElementById('dob_month');
            const yearSelect = document.getElementById('dob_year');
            const hiddenDob = document.getElementById('date_of_birth');
            const hireDateInput = document.getElementById('hire_date');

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

            if (hireDateInput) {
                flatpickr(hireDateInput, {
                    // Date format expected by your backend (YYYY-MM-DD)
                    dateFormat: "Y-m-d",
                    
                    // ✅ DISABLE FUTURE DATES - last selectable day is TODAY
                    maxDate: "today",
                    
                    // You can also set a minimum date if you want (example: 10 years ago)
                    // minDate: "2015-01-01",   // ← uncomment & adjust if needed
                    
                    // Nice UX options
                    allowInput: true,           // user can type the date manually
                    altInput: true,             // shows a more readable format to the user
                    altFormat: "d M Y",         // e.g. "15 Apr 2025"
                    disableMobile: true,        // forces desktop calendar on mobile (better UX)
                    
                    // Optional: default to today when creating a new employee
                    defaultDate: hireDateInput.value || null,
                    
                    });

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


<script>
    // Add event listener for `hx:beforeRequest`
    document.addEventListener("htmx:beforeRequest", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Disable all inputs in the form
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = true);

                
        }
    });

    // Add event listener for `htmx:afterRequest`
    document.addEventListener("htmx:afterRequest", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Re-enable all inputs in the form
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);
            
                if (typeof closeModal === 'function') {
                    closeModal();
                    }
        }
    });

    // Optionally handle errors using `htmx:responseError`
    document.addEventListener("htmx:responseError", function (event) {
        const form = event.target; // The form being submitted
        if (form.tagName === "FORM") {
            // Re-enable all inputs if there's an error
            form.querySelectorAll("input, textarea, select, button").forEach(el => el.disabled = false);


        }
        
        alert(payrollStrings.htmxErrorPrefix + ' ' + event.detail.xhr.statusText);
    });
</script>



<?php if (isset($page) && $page->deleted_at !== null) : ?>
<div class="alert danger">
    <?= lang('Pages.pageWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($page->deleted_at)->humanize() ?>.
    <a href="<?= url_to('recycler-restore', 'pages', $page->id) ?>"><?= lang('Pages.restorePage')?></a>
</div>
<?php endif; ?>
<!-- Return Vehicle Modal -->
<div class="modal fade" id="returnVehicleModal" tabindex="-1" aria-labelledby="returnVehicleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="returnVehicleModalLabel">
                    <i class="bi bi-arrow-return-left me-2"></i><?= lang('Hr.returnVehicle') ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="returnVehicleAssignmentId">
                <div class="mb-3">
                    <label for="returnDate" class="form-label"><?= lang('Hr.returnDate') ?></label>
                    <input type="date" class="form-control" id="returnDate"  >
                </div>
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <?= lang('Hr.returnVehicleConfirmWarning') ?>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?= lang('Hr.cancel') ?></button>
                <button type="button" class="btn btn-danger" id="confirmReturnBtn" onclick="confirmReturnVehicle()">
                    <i class="bi bi-arrow-return-left me-2"></i><?= lang('Hr.returnVehicle') ?>
                </button>
            </div>
        </div> 
    </div>
</div>
<?php if ($isTerminatedEmployee && ! $canEditRestrictedFields): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Disable every input, select, textarea, and button inside the form
    const form = document.getElementById('employee-form');
    if (form) {
        form.querySelectorAll(
            'input, select, textarea, button'
        ).forEach(function (el) {
            el.disabled = true;
        });
    }

    // Also disable the Save button rendered by <x-button-container>
    // (it lives inside the form, but just in case it's outside too)
    document.querySelectorAll(
        '#saveBtn, [type="submit"], .btn-primary'
    ).forEach(function (el) {
        el.disabled = true;
    });

    // Disable all HTMX-powered buttons (Add Bank Account, Add Benefit, etc.)
    document.querySelectorAll('[hx-get], [hx-post]').forEach(function (el) {
        el.disabled = true;
        el.setAttribute('disabled', 'disabled');
        // Strip HTMX attributes so they don't fire on click
        el.removeAttribute('hx-get');
        el.removeAttribute('hx-post');
        el.removeAttribute('hx-trigger');
        el.style.pointerEvents = 'none';
        el.style.opacity = '0.5';
    });

    // Prevent the form from being submitted via any method
    form && form.addEventListener('submit', function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();
    });

    // Override the savePayrollSettings function so the payroll save button
    // also does nothing
    window.savePayrollSettings = function () { return false; };
});
</script>
<?php endif; ?>
<?php $this->endSection() ?>