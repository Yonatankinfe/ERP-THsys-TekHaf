<?php 
use App\Modules\Departments\Models\DepartmentsModel;
$departmentModel = new DepartmentsModel();
?>

<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

<x-page-head>
    <div class="row align-items-center">
        <div class="col">
            <h2><?= lang('Hr.employeeTitle') ?></h2>
        </div>
        <?php if (auth()->user()->can('employees.create') || 
                  auth()->user()->inGroup('superadmin') ||
                  auth()->user()->inGroup('admin') || 
                  auth()->user()->inGroup('ceo')): 
            ?>
            <div class="col-auto">
                <div class="d-flex align-items-center gap-2">
                    <!-- New button -->
                    <a href="<?= url_to('employee-new') ?>"
                    class="d-inline-flex align-items-center btn btn-primary px-4 py-2 rounded-pill">
                        <?= lang('Hr.new') ?>
                    </a>
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary border-0 rounded-pill px-3 py-2"
                                type="button"
                                id="employeeOptions"
                                data-bs-toggle="dropdown"
                                aria-expanded="false">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="employeeOptions">
                            <li>
                                <button class="dropdown-item cursor-pointer"
                                    hx-get="<?= url_to('employee-importEmployeeShow') ?>"
                                    hx-target="#modals-container"
                                    hx-trigger="click"
                                    hx-swap="innerHTML"
                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                    <?= lang('Hr.import') ?>
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</x-page-head>

    <?php
        // --- Pre-calculate stats and filters for efficiency ---
        $totalEmployees = count($employees);
        $underPensionCount = count(array_filter($employees, fn($e) => $e->is_under_pension === 'Yes'));
        $uniqueJobTitles = array_unique(array_column($employees, 'job_title'));
    ?>

    <div class="row">
        <div class="col-md-6 pb-4">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="p-3 bg-primary-subtle text-primary rounded-circle me-4">
                        <i data-lucide="users-round"></i>
                    </div>
                    <div>
                        <h6 class="fs-2 text-dark mb-0"><?= $employeeStatusCounts ?>
                        <h5 class="text-muted mb-1"><?= lang('Hr.totalEmployees') ?></h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 pb-4">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center">
                    <div class="p-3 bg-success-subtle text-success rounded-circle me-4">
                        <i data-lucide="shield-check"></i>
                    </div>
                    <div>
                        <h5 class="fs-2 text-dark mb-0"><?= $underPensionCount ?></h5>
                        <h5 class="text-muted mb-1"><?= lang('Hr.underPension') ?></h5>
                    </div>
                </div>
            </div>
        </div>
    </div>



<x-admin-box>
   
    <ul class="nav nav-underline mb-4 p-2" id="employeeTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active text-dark fw-semibold" id="all-employees-tab" data-bs-toggle="tab" 
                data-bs-target="#all-employees-pane" type="button" role="tab" aria-controls="all-employees-pane" aria-selected="true">
                <i data-lucide="users" class="me-1 text-secondary" style="width:16px;"></i> <?= lang('Hr.employees') ?>
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link text-secondary fw-medium" id="probation-tab" data-bs-toggle="tab" 
                data-bs-target="#probation-pane" type="button" role="tab" aria-controls="probation-pane" aria-selected="false">
                <i data-lucide="user-check" class="me-1 text-muted" style="width:16px;"></i> <?= lang('Hr.probation') ?>
            </button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="employeeTabsContent">

        <!-- All Employees Tab -->
        <div class="tab-pane fade show active" id="all-employees-pane" role="tabpanel" aria-labelledby="all-employees-tab" tabindex="0">

           <div class="col-md-16 pt-3 pb-3">
                <div class="position-relative">
                    <div class="d-flex justify-content-end">
                        <div class="position-relative w-100 w-sm-50 w-lg-40">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="search-filter" class="form-control border-start-0" placeholder="Search employees...">
                                <button id="filter-toggle-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                                    <i class="fas fa-sliders-h"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div id="filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                        <div class="card shadow-lg">
                            <div class="card-body p-4">
                                <h5 class="card-title mb-3"><?= lang('Hr.filterOptions') ?></h5>
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label for="job-title-filter" class="form-label"><?= lang('Hr.jobTitle') ?></label>
                                        <select id="job-title-filter" class="form-select">
                                            <option value=""><?= lang('Hr.allTitles') ?></option>
                                            <?php foreach ($uniqueJobTitles as $title) : ?>
                                                <option value="<?= esc($title) ?>"><?= esc($title) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <!-- Gender -->
                                    <div class="col-md-3">
                                        <label for="gender-filter" class="form-label"><?= lang('Hr.gender') ?></label>
                                        <select id="gender-filter" class="form-select">
                                            <option value="">All</option>
                                            <option value="male"><?= lang('Hr.male') ?></option>
                                            <option value="female"><?= lang('Hr.female') ?></option>
                                        </select>
                                    </div>
                                    <!-- Status Filter -->
                                    <div class="col-md-3">
                                        <label for="status-filter" class="form-label"><?= lang('Hr.status') ?></label>
                                        <select id="status-filter" class="form-select">
                                            <option value=""><?= lang('Hr.allStatuses') ?></option>
                                            <option value="active">Active (<?= $activeEmployeeCount ?>)</option>
                                            <option value="probation">Probation (<?= $probationEmployeeCount ?>)</option>
                                            <option value="terminated">Terminated (<?= $terminatedEmployeeCount ?>)</option>
                                            <option value="suspended">Suspended (<?= $suspendedEmployeeCount ?>)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="pension-filter" class="form-label"><?= lang('Hr.allowedPension') ?></label>
                                        <select id="pension-filter" class="form-select">
                                            <option value=""><?= lang('Hr.anyStatus') ?></option>
                                            <option value="Yes"><?= lang('Hr.yes') ?></option>
                                            <option value="No"><?= lang('Hr.no') ?></option>
                                        </select>
                                    </div>

                                    <!-- Hire Date range -->
                                    <div class="col-md-4">
                                        <label class="form-label"><?= lang('Hr.hireDate') ?></label>
                                        <div class="input-group">
                                            <input type="text" id="hire-from" class="form-control flatpickr" placeholder="From">
                                            <span class="input-group-text">to</span>
                                            <input type="text" id="hire-to"   class="form-control flatpickr" placeholder="To">
                                        </div>
                                    </div>

                                    <!-- Birth Date range -->
                                    <div class="col-md-4">
                                        <label class="form-label"><?= lang('Hr.birthDate') ?></label>
                                        <div class="input-group">
                                            <input type="text" id="birth-from" class="form-control flatpickr" placeholder="From">
                                            <span class="input-group-text">to</span>
                                            <input type="text" id="birth-to"   class="form-control flatpickr" placeholder="To">
                                        </div>
                                    </div>
                                    
                                    <!-- Basic Salary -->
                                    <div class="col-md-4">
                                        <label class="form-label"><?= lang('Hr.basicSalary') ?></label>
                                        <div class="input-group">
                                            <select id="salary-op" class="form-select" style="max-width:80px;">
                                                <option value="=">=</option>
                                                <option value=">">></option>
                                                <option value=">=">≥</option>
                                                <option value="<"><</option>
                                                <option value="<=">≤</option>
                                            </select>
                                            <input type="number" id="salary-amt" class="form-control" placeholder="Amount" min="0" step="0.01">
                                        </div>
                                    </div>

                                    
                                </div>
                                <div class="d-flex justify-content-end gap-2 pt-4">
                                    <button id="clear-filters-button" class="btn btn-light rounded-pill"><?= lang('Hr.clear') ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <div class="table-responsive">
            <table class="table table-borderlesss table-hover align-middle" id="employees-table">
                <thead>
                    <tr>
                        <th class="px-4 py-3"><?= lang('Hr.employees') ?></th>
                        <th class="px-4 py-3"><?= lang('Hr.jobTitleAndDepartment') ?></th>
                        <th class="px-4 py-3"><?= lang('Hr.hire_date_tenure') ?></th>
                        <th class="px-4 py-3"><?= lang('Hr.supervisor') ?></th>
                        <th class="px-4 py-3"><?= lang('Hr.pensionStatus') ?></th>
                        <th class="px-4 py-3"><?= lang('Hr.status') ?></th>
                        <th class="px-4 py-3 text-end"><?= lang('Hr.actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($employees as $employee) : ?>
                        <?php
                        // Get user for this employee
                        $user = $users[$employee->user_id] ?? null;
                        $firstName = $user ? ($user->first_name ?? '') : '';
                        $lastName = $user ? ($user->last_name ?? '') : '';
                        $fullName = trim(esc($firstName . ' ' . $lastName . ' ' . $employee->last_name ));
                        $initials = !empty($firstName) ? strtoupper(substr($firstName, 0, 1) . substr($employee->father_name, 0, 1)) : 'N/A';
                        $departmentId = $employee->department_id;
                        if(!empty($departmentId)) {
                            $departmentName = $departmentModel->getDepartmentsName($departmentId);    
                        } else {
                          $departmentName = NULL;     
                        }

                        $latestPositionTitle = $employee->position_title ?? null;
                        $latestPositionDepartment = $employee->position_department_title ?? null;

                        $supervisor = $users[$employee->supervisor_id] ?? null;
                        $supervisorFirstName = $supervisor ? ($supervisor->first_name ?? '') : '';
                        $supervisorLastName = $supervisor ? ($supervisor->last_name ?? '') : '';
                        $supervisorFullName = trim(esc($supervisorFirstName . ' ' . $supervisorLastName));
                        

                        ?>
                        <?php
                    // --- Prepare Employee Data ---
                    $fullName = trim((string) ($employee->first_name . ' ' . $employee->father_name . ' ' . $employee->last_name));
                    $initials = !empty($employee->first_name) ? strtoupper(substr($employee->first_name, 0, 1) . substr($employee->father_name, 0, 1)) : 'N/A';
                    
                    // --- Calculate Tenure ---
                    $tenureString = 'N/A';
                    if (!empty($employee->hire_date) && $employee->hire_date !== '0000-00-00') {
                        $hireDate = new DateTime($employee->hire_date);
                        $today = new DateTime('today');
                        $tenure = $hireDate->diff($today);
                        
                        $years = $tenure->y > 0 ? $tenure->y . ' ' . ($tenure->y > 1 ? 'years' : 'year') : '';
                        $months = $tenure->m > 0 ? $tenure->m . ' ' . ($tenure->m > 1 ? 'months' : 'month') : '';
                        
                        $tenureString = trim($years . ' ' . $months);
                        if (empty($tenureString)) {
                        $tenureString = 'Less than a month';
                        }
                    }
                    ?>
                        <tr data-status="<?= esc($employee->employment_status ?? '') ?>"
                            data-gender="<?= esc($employee->gender ?? '') ?>"
                            data-hire-date="<?= $employee->hire_date ?? '' ?>"
                            data-birth-date="<?= $employee->date_of_birth ?? '' ?>"
                            data-basic-salary="<?= floatval($employee->basic_salary ?? 0) ?>"
                            data-allowance="<?= floatval($employee->allowance ?? 0) ?>">
                            <td class="px-4 py-2">
                                <div class="d-flex align-items-center">
                                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold bg-light text-secondary me-3" style="width: 48px; height: 48px; font-size: 1.1rem;"><?= $initials ?></div>
                                    <div>
                                        <div class="fw-medium">
                                            <a href="<?= $adminLink . 'show/' . esc($employee->hash_id) ?>" class="text-dark text-decoration-none">
                                                <?= esc(mb_strtoupper((string) $fullName, 'UTF-8')) ?>
                                            </a>
                                        </div>
                                        <div class="small text-muted">
                                            +251 <?= esc($employee->cell_phone) ?>
                                            <?= esc($employee->email) ?>
                                        </div>
                                        
                                    </div>
                                </div>
                                <span style="display: none;">
                                    <?= $employee->gender ?> <?= $employee->marital_status ?> <?= $employee->hash_id ?> <?= $employee->employee_code ?> <?= $employee->first_name ?> <?= $employee->middle_name ?> <?= $employee->last_name ?>
                                </span>
                                <span style="display: none;">
                                    <?= $employee->gender ?>
                                    <?= $employee->marital_status ?>
                                    <?= $employee->hash_id ?>
                                    <?= $employee->employee_code ?>
                                    <?= $employee->first_name ?>
                                    <?= $employee->middle_name ?>
                                    <?= $employee->last_name ?>
                                    <?= $employee->supervisor ?>
                                    <?= $employee->date_of_birth ?>
                                    <?= $employee->place_of_assignment ?>
                                    <?= $employee->marital_status ?>
                                    <?= $employee->nationality ?>
                                    <?= $employee->national_id_number ?>
                                    <?= $employee->physical_status ?>
                                    <?= $employee->postal_address ?>
                                    <?= $employee->company_id_number ?>
                                    <?= $employee->file_number ?>
                                    <?= $employee->incident_ref_first_name ?>
                                    <?= $employee->incident_ref_middle_name ?>
                                    <?= $employee->incident_ref_last_name ?>
                                    <?= $employee->incident_ref_city ?>
                                    <?= $employee->incident_ref_woredakebele ?>
                                    <?= $employee->incident_ref_homeno ?>
                                    <?= $employee->incident_ref_pobox ?>
                                    <?= $employee->incident_ref_telephone_number ?>
                                    <?= $employee->spouse_first_name ?>
                                    <?= $employee->spouse_middle_name ?>
                                    <?= $employee->spouse_last_name ?>
                                    <?= $employee->spouse_city ?>
                                    <?= $employee->spouse_woredakebele ?>
                                    <?= $employee->spouse_homeno ?>
                                    <?= $employee->spouse_pobox ?>
                                    <?= $employee->spouse_telephone_number ?>
                                    <?= $employee->hire_date ?>
                                    <?= $employee->place_of_birth_region ?>
                                    <?= $employee->place_of_birth_city ?>
                                    <?= $employee->residual_city ?>
                                    <?= $employee->residual_woredakebele ?>
                                    <?= $employee->residual_homeno ?>
                                    <?= $employee->residual_region ?>
                                    <?= $employee->place_of_birth_woredakebele ?>
                                </span>
                            </td>

                            <td class="px-4 py-2">
                                <div class="fw-medium">
                                    <?= esc($latestPositionTitle ?: ($employee->job_title ?? '')) ?>
                                </div>

                                <div class="small text-muted">
                                    <?= esc($latestPositionDepartment ?: ($departmentName ?? '')) ?><br/>
                                </div>
                            </td>
                            <td class="px-4 py-2">
                                <div class="fw-medium">
                                    <?= (!empty($employee->hire_date) && $employee->hire_date !== '0000-00-00') ? date('M j, Y', strtotime($employee->hire_date)) : 'N/A' ?>
                                </div>
                                <div class="small text-muted"><?= $tenureString ?></div>
                            </td>
                            <td class="px-4 py-2">
                                <?= esc(mb_strtoupper((string) $supervisorFullName, 'UTF-8')) ?>
                            </td>
                            <td class="px-4 py-2">
                                <?php if ($employee->is_under_pension === 'Yes') : ?>
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill">Yes</span>
                                <?php else : ?>
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill">No</span>
                                <?php endif; ?>
                            </td>                            

                             <td class="px-4 py-2">
                                <?php if ($employee->employment_status === 'active') : ?>
                                    <span class="badge bg-success-subtle text-success-emphasis rounded-pill">Active</span>
                                <?php elseif ($employee->employment_status === 'probation') : ?>
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill">Probation</span>
                                <?php elseif ($employee->employment_status === 'terminated') : ?>
                                    <span class="badge bg-danger-subtle text-danger-emphasis rounded-pill">Terminated</span>
                                <?php elseif ($employee->employment_status === 'suspended') : ?>
                                    <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill">Suspended</span>
                                <?php else : ?>
                                    <span class="badge bg-light text-dark rounded-pill">Unknown</span>
                                <?php endif; ?>
                            </td>

                            <td class="text-center">
                                <div class="dropdown">
                                    <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li class="text-first">
                                            <a href="<?= $adminLink . 'show/' . esc($employee->hash_id) ?>" class="dropdown-item"><?= lang('Departments.show') ?></a>
                                        </li>
                                            <li><hr class="dropdown-divider"></li>
                                        <li class="text-first edit-item">
                                            <a href="<?= $adminLink . 'edit/' . esc($employee->hash_id) ?>" class="dropdown-item"><?= lang('Departments.edit') ?></a>
                                        </li>
                                    </ul>
                                </div>
                            </td>

                            
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        </div>

         <!-- Probation Tab -->
            <div class="tab-pane fade" id="probation-pane" role="tabpanel" aria-labelledby="probation-tab" tabindex="0">
                <div class="col-md-16 pt-3 pb-3">
                    <div class="position-relative">
                        <div class="d-flex justify-content-end">
                            <div class="position-relative w-100 w-sm-50 w-lg-40">
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                    <input type="search" id="probation-search-filter" class="form-control border-start-0" placeholder="Search probation employees...">
                                    <button id="probation-filter-toggle-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                                        <i class="fas fa-sliders-h"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div id="probation-filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                            <div class="card shadow-lg">
                                <div class="card-body p-4">
                                    <h5 class="card-title mb-3">Filter options</h5>
                                    <div class="row g-2">
                                        <div class="col-md-6">
                                            <label for="probation-job-title-filter" class="form-label">Job title</label>
                                            <select id="probation-job-title-filter" class="form-select">
                                                <option value=""><? lang('Hr.allTitles') ?></option>
                                                <?php foreach ($uniqueJobTitles as $title) : ?>
                                                    <option value="<?= esc($title) ?>"><?= esc($title) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <label for="probation-is-supervisor-filter" class="form-label"><?= lang('Hr.isSupervisor') ?></label>
                                            <select id="probation-is-supervisor-filter" class="form-select">
                                                <option value=""><?= lang('Hr.anyStatus') ?></option>
                                                <option value="Yes"><?= lang('Hr.yes') ?></option>
                                                <option value="No"><?= lang('Hr.no') ?></option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end gap-2 pt-4">
                                        <button id="probation-clear-filters-button" class="btn btn-light">Clear filters</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-borderless table-hover align-middle" id="probation-table">
                        <thead>
                            <tr>
                                <th class="px-4 py-3"><?= lang('Hr.employee') ?></th>
                                <th class="px-4 py-3"><?= lang('Hr.jobTitle') ?></th>
                                <th class="px-4 py-3"><?= lang('Hr.hire_date_tenure') ?></th>
                                <th class="px-4 py-3"><?= lang('Hr.isSupervisor') ?></th>
                                <th class="px-4 py-3 text-end"><?= lang('Hr.actions') ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($employees as $employee) : ?>
                                <?php if ($employee->employment_status === 'probation') : ?>
                                    <?php
                                    // Prepare Employee Data
                                    $fullName = trim((string) ($employee->first_name . ' ' . $employee->father_name . ' ' . $employee->last_name));
                                    $initials = !empty($employee->first_name) ? strtoupper(substr($employee->first_name, 0, 1) . substr($employee->father_name, 0, 1)) : 'N/A';

                                    // Calculate Tenure
                                    $tenureString = 'N/A';
                                    if (!empty($employee->hire_date) && $employee->hire_date !== '0000-00-00') {
                                        $hireDate = new DateTime($employee->hire_date);
                                        $today = new DateTime('today');
                                        $tenure = $hireDate->diff($today);

                                        $years = $tenure->y > 0 ? $tenure->y . ' ' . ($tenure->y > 1 ? 'years' : 'year') : '';
                                        $months = $tenure->m > 0 ? $tenure->m . ' ' . ($tenure->m > 1 ? 'months' : 'month') : '';
                                        $tenureString = trim($years . ' ' . $months);
                                        if (empty($tenureString)) {
                                            $tenureString = 'Less than a month';
                                        }
                                    }
                                    ?>
                                    <tr>
                                        <td class="px-4 py-2">
                                            <div class="d-flex align-items-center">
                                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold bg-light text-secondary me-3" style="width: 48px; height: 48px; font-size: 1.1rem;"><?= $initials ?></div>
                                                <div>
                                                    <div class="fw-medium">
                                                        <a href="<?= $adminLink . 'show/' . esc($employee->hash_id) ?>" class="text-dark text-decoration-none">
                                                            <?= esc(mb_strtoupper((string) $fullName, 'UTF-8')) ?>
                                                        </a>
                                                    </div>
                                                    <div class="small text-muted">
                                                        +251 <?= esc($employee->cell_phone) ?>
                                                        <?= esc($employee->email) ?>

                                                    </div>
                                                </div>
                                            </div>
                                            <span style="display: none;">
                                                <?= $employee->gender ?> 
                                                <?= $employee->supervisor ?>
                                                <?= $employee->marital_status ?>
                                                <?= $employee->hash_id ?>
                                                <?= $employee->employee_code ?>
                                                <?= $employee->first_name ?>
                                                <?= $employee->middle_name ?> 
                                                <?= $employee->last_name ?>
                                                <?= $employee->date_of_birth ?>
                                                <?= $employee->place_of_assignment ?> 
                                                <?= $employee->nationality ?> 
                                                <?= $employee->national_id_number ?>
                                                <?= $employee->physical_status ?> 
                                                <?= $employee->postal_address ?>
                                                <?= $employee->company_id_number ?>
                                                <?= $employee->file_number ?>
                                                <?= $employee->incident_ref_first_name ?>
                                                <?= $employee->incident_ref_middle_name ?>
                                                <?= $employee->incident_ref_last_name ?>
                                                <?= $employee->incident_ref_city ?>
                                                <?= $employee->incident_ref_woredakebele ?>
                                                <?= $employee->incident_ref_homeno ?>
                                                <?= $employee->incident_ref_pobox ?> 
                                                <?= $employee->incident_ref_telephone_number ?>
                                                <?= $employee->spouse_first_name ?>
                                                <?= $employee->spouse_middle_name ?> 
                                                <?= $employee->spouse_last_name ?> 
                                                <?= $employee->spouse_city ?>
                                                <?= $employee->spouse_woredakebele ?>
                                                <?= $employee->spouse_homeno ?> 
                                                <?= $employee->spouse_pobox ?>
                                                <?= $employee->spouse_telephone_number ?>
                                                <?= $employee->hire_date ?>
                                                <?= $employee->place_of_birth_region ?>
                                                <?= $employee->place_of_birth_city ?>
                                                <?= $employee->residual_city ?> 
                                                <?= $employee->residual_woredakebele ?>
                                                <?= $employee->residual_homeno ?>
                                                <?= $employee->residual_region ?> 
                                                <?= $employee->place_of_birth_woredakebele ?>
                                            </span>
                                        </td>
                                        <td class="px-4 py-2">
                                            <div class="fw-medium">
                                                <?= esc($employee->job_title) ?>
                                            </div>
                                            <div class="small text-muted">
                                                <?= esc($employee->place_of_assignment) ?><br/>
                                            </div>
                                        </td>
                                        <td class="px-4 py-2">
                                            <div class="fw-medium">
                                                <?= (!empty($employee->hire_date) && $employee->hire_date !== '0000-00-00') ? date('M j, Y', strtotime($employee->hire_date)) : 'N/A' ?>
                                            </div>
                                            <div class="small text-muted"><?= $tenureString ?></div>
                                        </td>
                                        <td class="px-4 py-2">
                                            <?php if ($employee->supervisor === 'Yes') : ?>
                                                <span class="badge bg-success-subtle text-success-emphasis rounded-pill"><?= lang('Hr.yes') ?></span>
                                            <?php else : ?>
                                                <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill"><?= lang('Hr.no') ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end px-4 py-2">
                                            <div class="btn-group">
                                                <a href="<?= $adminLink . 'show/' . esc($employee->hash_id) ?>" class="btn btn-sm btn-light" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="<?= $adminLink . 'edit/' . esc($employee->hash_id) ?>" class="btn btn-sm btn-light" title="Edit Employee">
                                                    <i class="fas fa-pencil-alt"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
    </div>

</x-admin-box>

<?php $this->endSection() ?>


<?php $this->section('scripts') ?>
 

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
// Activate Lucide Icons
lucide.createIcons();

$(document).ready(function() {
    // --- Flatpickr Initialization (add this first) ---
    $(".flatpickr").flatpickr({
        dateFormat: "Y-m-d",
        allowInput: true,
        clickOpens: true
    });

    // --- DataTable Initialization for All Employees ---
    const employeesTable = $('#employees-table').DataTable({
        "searching": true,
        "dom": 'lrtip', // Hides the default search box, we have a custom one
        "responsive": true,
        "autoWidth": false,
        "pageLength": 10,
        "columnDefs": [{
            "orderable": false, // Disable sorting on the 'Actions' column
            "targets": 4
        }]
    });

    // --- DataTable Initialization for Probation Table ---
    const probationTable = $('#probation-table').DataTable({
        "searching": true,
        "dom": 'lrtip', 
        "responsive": true,
        "autoWidth": false,
        "pageLength": 10,
        "columnDefs": [{
            "orderable": false, 
            "targets": 4
        }]
    });

    // --- Get references to All Employees DOM elements ---
    const employeesFilterToggleButton = $('#filter-toggle-button');
    const employeesFilterPanel = $('#filter-panel');
    const employeesClearButton = $('#clear-filters-button');

    // --- Get references to Probation DOM elements ---
    const probationFilterToggleButton = $('#probation-filter-toggle-button');
    const probationFilterPanel = $('#probation-filter-panel');
    const probationClearButton = $('#probation-clear-filters-button');

    // --- Real-time search for All Employees ---
    $('#search-filter').on('keyup', function() {
        employeesTable.search(this.value).draw();
    });

    // --- Real-time search for Probation ---
    $('#probation-search-filter').on('keyup', function() {
        probationTable.search(this.value).draw();
    });

    // --- Custom Filter Logic for All Employees (existing) ---
    $('#job-title-filter').on('change', function() {
        employeesTable.column(1).search(this.value).draw();
    });

    $('#pension-filter').on('change', function() {
        employeesTable.column(4).search(this.value).draw();
    });

    $('#is-supervisor-filter').on('change', function() {
        employeesTable.search(this.value).draw();
    });

    // --- Custom Filter Logic for Probation (existing) ---
    $('#probation-job-title-filter').on('change', function() {
        probationTable.column(1).search(this.value).draw();
    });

    $('#probation-pension-filter').on('change', function() {
        probationTable.column(3).search(this.value).draw();
    });

    $('#probation-is-supervisor-filter').on('change', function() {
        probationTable.search(this.value).draw();
    });

    // --- NEW: Custom DataTables Search for New Filters (add this) ---
    $.fn.dataTable.ext.search.push(
        function(settings, data, dataIndex, rowData, counter) {
            if (settings.nTable !== document.getElementById('employees-table')) return true;

            const $row = $(employeesTable.row(dataIndex).node());

            // Status
            const status = $('#status-filter').val().trim();
            if (status && $row.data('status') !== status) return false;

            // Gender
            const gender = $('#gender-filter').val().trim();
            if (gender && $row.data('gender') !== gender) return false;

            // Hire Date Range
            const hireFrom = $('#hire-from').val().trim();
            const hireTo = $('#hire-to').val().trim();
            const hireDate = $row.data('hire-date');
            if (hireFrom && hireDate && hireDate < hireFrom) return false;
            if (hireTo && hireDate && hireDate > hireTo) return false;

            // Birth Date Range
            const birthFrom = $('#birth-from').val().trim();
            const birthTo = $('#birth-to').val().trim();
            const birthDate = $row.data('birth-date');
            if (birthFrom && birthDate && birthDate < birthFrom) return false;
            if (birthTo && birthDate && birthDate > birthTo) return false;

            // Basic Salary
            const salaryOp = $('#salary-op').val();
            const salaryAmt = parseFloat($('#salary-amt').val()) || 0;
            const salary = parseFloat($row.data('basic-salary')) || 0;
            if (salaryAmt > 0) {
                let ok = false;
                switch (salaryOp) {
                    case '=':  ok = salary === salaryAmt; break;
                    case '>':  ok = salary > salaryAmt; break;
                    case '>=': ok = salary >= salaryAmt; break;
                    case '<':  ok = salary < salaryAmt; break;
                    case '<=': ok = salary <= salaryAmt; break;
                }
                if (!ok) return false;
            }

            // Allowance
            const allowOp = $('#allowance-op').val();
            const allowAmt = parseFloat($('#allowance-amt').val()) || 0;
            const allowance = parseFloat($row.data('allowance')) || 0;
            if (allowAmt > 0) {
                let ok = false;
                switch (allowOp) {
                    case '=':  ok = allowance === allowAmt; break;
                    case '>':  ok = allowance > allowAmt; break;
                    case '>=': ok = allowance >= allowAmt; break;
                    case '<':  ok = allowance < allowAmt; break;
                    case '<=': ok = allowance <= allowAmt; break;
                }
                if (!ok) return false;
            }

            return true;
        }
    );

    // --- NEW: Event Listeners for New Filters (add this) ---
    $('#status-filter').on('change', function() { employeesTable.draw(); });
    $('#gender-filter').on('change', function() { employeesTable.draw(); });
    $('#hire-from, #hire-to, #birth-from, #birth-to').on('change', function() { employeesTable.draw(); });
    $('#salary-op, #salary-amt, #allowance-op, #allowance-amt').on('change keyup', function() { employeesTable.draw(); });

    // --- Function to toggle filter panels ---
    const toggleFilterPanel = (panel) => {
        panel.toggleClass('d-none');
    };

    // --- Event Listeners for All Employees Filter Panel ---
    employeesFilterToggleButton.on('click', function(event) {
        event.stopPropagation();
        toggleFilterPanel(employeesFilterPanel);
    });

    // --- Event Listeners for Probation Filter Panel ---
    probationFilterToggleButton.on('click', function(event) {
        event.stopPropagation();
        toggleFilterPanel(probationFilterPanel);
    });

    // --- UPDATED: Clear all filters for All Employees ---
    employeesClearButton.on('click', function() {
        $('#search-filter').val('');
        $('#status-filter').val('');
        $('#job-title-filter').val('');
        $('#pension-filter').val('');
        $('#is-supervisor-filter').val('');
        $('#gender-filter').val('');
        $('#hire-from').val(''); $('#hire-to').val('');
        $('#birth-from').val(''); $('#birth-to').val('');
        $('#salary-op').val('='); $('#salary-amt').val('');
        $('#allowance-op').val('='); $('#allowance-amt').val('');
        employeesTable.search('').columns().search('').draw();
        toggleFilterPanel(employeesFilterPanel);
    });

    // --- Clear all filters for Probation (unchanged) ---
    probationClearButton.on('click', function() {
        $('#probation-search-filter').val('');
        $('#probation-job-title-filter').val('');
        $('#probation-pension-filter').val('');
        $('#probation-is-supervisor-filter').val('');
        probationTable.search('').columns().search('').draw();
        toggleFilterPanel(probationFilterPanel);
    });

    // --- Close filter panels when clicking outside (unchanged) ---
    $(window).on('click', function(event) {
        // All Employees Panel
        const isClickInsideEmployeesPanel = employeesFilterPanel.is(event.target) || employeesFilterPanel.has(event.target).length > 0;
        const isClickOnEmployeesToggleButton = employeesFilterToggleButton.is(event.target) || employeesFilterToggleButton.has(event.target).length > 0;
        if (!employeesFilterPanel.hasClass('d-none') && !isClickInsideEmployeesPanel && !isClickOnEmployeesToggleButton) {
            toggleFilterPanel(employeesFilterPanel);
        }

        // Probation Panel
        const isClickInsideProbationPanel = probationFilterPanel.is(event.target) || probationFilterPanel.has(event.target).length > 0;
        const isClickOnProbationToggleButton = probationFilterToggleButton.is(event.target) || probationFilterToggleButton.has(event.target).length > 0;
        if (!probationFilterPanel.hasClass('d-none') && !isClickInsideProbationPanel && !isClickOnProbationToggleButton) {
            toggleFilterPanel(probationFilterPanel);
        }
    });
});
</script>

<?php $this->endSection() ?>