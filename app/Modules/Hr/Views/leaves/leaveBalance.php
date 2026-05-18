<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<x-page-head>
    <div class="row align-items-center">
        <a href="<?= $adminLink ?>" class="back">&larr; <?= lang('Hr.leaveTitle') ?></a>
        <div class="col">
            <h2><?= lang('Hr.manageBalance') ?></h2> 
    
        </div>
        <?php if (auth()->user()->can('employees.create') || 
                    auth()->user()->inGroup('superadmin') ||
                    auth()->user()->inGroup('admin') || 
                    auth()->user()->inGroup('ceo')): 
                ?>
                <div class="col-auto">
                    <div class="d-flex align-items-center gap-2">
                        <!-- New button -->
                        
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary border-0 rounded-pill px-3 py-2"
                                    type="button"
                                    id="leaveOptions"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="leaveOptions">
                                <li>
                                    <button class="dropdown-item cursor-pointer"
                                        hx-get="<?= url_to('leave-import') ?>"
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
// Precompute unique values for filters
$jobTitles = [];
$hireYears = [];
if (!empty($employees)) {
    $jobTitles = array_unique(array_column($employees, 'job_title'));
    $hireYears = array_unique(array_map(function($emp) {
        return $emp->hire_date ? date('Y', strtotime($emp->hire_date)) : null;
    }, $employees));
    $hireYears = array_filter($hireYears);
    sort($hireYears);
}
?>

<x-admin-box title="Leave Balance Management">

    <!-- Tabs -->
    <ul class="nav nav-underline mb-4" id="leaveBalanceTab" role="tablist">
        
        <!-- Add Balance Tab (active by default) -->
        <li class="nav-item" role="presentation">
            <button class="nav-link active fw-normal" id="add-tab"
                    data-bs-toggle="tab" data-bs-target="#add-tab-pane"
                    type="button" role="tab" aria-controls="add-tab-pane" aria-selected="true">
                <i data-lucide="plus-circle"></i> <?= lang('Hr.addLeaveBalance') ?>
            </button>
        </li>

        <!-- Modify Balance Tab -->
        <li class="nav-item" role="presentation">
            <button class="nav-link fw-normal" id="modify-tab"
                    data-bs-toggle="tab" data-bs-target="#modify-tab-pane"
                    type="button" role="tab" aria-controls="modify-tab-pane" aria-selected="false">
                <i data-lucide="edit-3"></i> <?= lang('Hr.modifyExistingBalances') ?>
            </button>
        </li>
    </ul>

    <div class="tab-content" id="leaveBalanceTabContent">

        <!-- ====================== TAB 1: ADD LEAVE BALANCE ====================== -->
        <div class="tab-pane fade show active" id="add-tab-pane" role="tabpanel" aria-labelledby="add-tab">

            <div class="col-md-16 py-4">
                <div class="position-relative">
                    <!-- Main filter bar -->
                    <div class="d-flex justify-content-end">
                        <!-- Combined Search Input with Integrated Filter Button -->
                        <div class="position-relative w-100 w-sm-50 w-lg-40">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="search-filter-add" class="form-control border-start-0" 
                                       placeholder="Search by name, code, etc...">
                                <button id="filter-toggle-button-add" class="btn btn-light border" type="button" aria-label="Additional Filters">
                                    <i class="fas fa-sliders-h"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Hidden Filter Panel (only Position - Hire Year removed to match your current data) -->
                    <div id="filter-panel-add" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                        <div class="card shadow-lg">
                            <div class="card-body p-4">
                                <div class="row g-3">
                                    <!-- Job Title / Position Filter -->
                                    <div class="col-md-12">
                                        <label for="job-title-filter-add" class="form-label"><?= lang('Hr.jobTitle') ?? 'Position' ?></label>
                                        <select id="job-title-filter-add" class="form-select">
                                            <option value=""><?= lang('Hr.any') ?? 'Any' ?></option>
                                            <?php foreach ($listOfPosition as $position): ?>
                                                <option value="<?= esc($position->title) ?>"><?= esc(ucwords(str_replace('_', ' ', $position->title))) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 p-2">
                                    <button id="clear-filters-button-add" class="btn btn-light rounded-pill"><?= lang('Hr.clear') ?></button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table Container -->
            <div class="table-responsive" id="list-employees-container">
                
                <table class="table table-border-1 table-hover align-middle" id="employees-table">
                    <thead>
                        <tr>
                            <th class="px-3 py-2"><?= lang('Hr.employee') ?? 'Employee' ?></th>
                            <th class="px-3 py-2"><?= lang('Hr.employeeCode') ?? 'Code' ?></th>
                            <th class="px-3 py-2"><?= lang('Hr.jobTitle') ?? 'Position' ?></th>
                            <th class="px-3 py-2"><?= lang('Hr.hiredDate') ?? 'Hired Date' ?></th>
                            <th class="px-3 py-2"><?= lang('Hr.status') ?? 'Status' ?></th>
                            <th class="px-3 py-2 text-end"><?= lang('Hr.actions') ?? 'Actions' ?></th>
                        </tr>
                    </thead>
                    <tbody class="p-2">
                        <?php if (!empty($employees)): ?>
                            <?php foreach ($employees as $emp): ?>
                                <?php
                                    $firstName = $emp->first_name ?? '';
                                    $lastName = $emp->last_name ?? '';
                                    $fullName = trim(esc($firstName . ' ' . $lastName));
                                    $initials = substr($firstName, 0, 1) . substr($lastName, 0, 1);
                                    $formattedHireDate = $emp->hire_date ? (new DateTime($emp->hire_date))->format('M j, Y') : 'N/A';
                                ?>
                                <tr>
                                    <td class="px-3 py-2">
                                        <div class="d-flex align-items-center">
                                            <div class="d-inline-flex align-items-center justify-content-center rounded-circle fw-medium bg-light text-secondary"
                                                style="width: 48px; height:48px; font-size:1.1rem; me-3"><?= esc($initials) ?></div>
                                            <div>
                                                <div class="fw-bold px-2">
                                                    <?= $fullName ?: 'N/A' ?>
                                                </div>
                                                <div class="small text-muted px-2">
                                                    <?php if (!empty($emp->cell_phone)): ?>
                                                        +251 <?= esc($emp->cell_phone ?? 'N/A') ?>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                        <span style="display: none;">
                                            <?= esc($fullName) ?>
                                            <?= esc($emp->employee_code ?? '') ?>
                                            <?= esc($emp->position_title ?? '') ?>
                                        </span>
                                    </td>
                                    
                                    <td class="px-3 py-2 fw-medium" data-code="<?= esc($emp->employee_code ?? '') ?>">
                                        <?= esc($emp->employee_code ?? 'N/A') ?>
                                    </td>
                                    <td class="px-3 py-2" data-job-title="<?= esc($emp->position_title ?? '') ?>">
                                        <div class="fw-medium"><?= esc(ucwords(str_replace('_', ' ', $emp->position_title ?? 'N/A'))) ?></div>
                                    </td>
                                    <td class="px-3 py-2">
                                        <div class="fw-medium"><?= $formattedHireDate ?></div>
                                    </td>
                                    
                                    <?php
                                        $status = $emp->employment_status ?? 'N/A';
                                        $statusClass = 'badge rounded-pill bg-secondary';
                                        switch (strtolower(trim($status))) {
                                            case 'active':
                                                $statusClass = 'badge rounded-pill bg-success';
                                                break;
                                            case 'terminated':
                                                $statusClass = 'badge rounded-pill bg-danger';
                                                break;
                                            case 'probation':
                                            case 'probationary':
                                                $statusClass = 'badge rounded-pill bg-info';
                                                break;
                                        }
                                    ?>
                                    <td class="px-3 py-2 fw-medium" data-code="<?= esc($emp->employee_code ?? '') ?>">
                                        <span class="<?= esc($statusClass) ?>"><?= esc(strtoupper($status)) ?></span>
                                    </td>
                                    
                                    <td class="text-end px-3 py-2">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-light" type="button" id="actionDropdown<?= esc($emp->id) ?>" data-bs-toggle="dropdown" aria-expanded="false">
                                                <i class="fas fa-ellipsis-h"></i>
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="actionDropdown<?= esc($emp->id) ?>">
                                                <li>
                                                    <a class="dropdown-item"
                                                        hx-get="<?= $adminLink . 'addbalance/' . esc($emp->hash_id) ?>"
                                                        hx-target="#modals-container"
                                                        hx-trigger="click"
                                                        hx-swap="innerHTML"
                                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                        <i class="fas fa-plus"></i>
                                                        <?= lang('Hr.add') ?? 'Add' ?>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
                <!-- DataTable + Filter Script (Add Tab) - Unique IDs -->
            <script>
            // ================== REFRESH ADD TAB TABLE (employees-table) ON SUCCESS ==================
            document.body.addEventListener('leaveBalanceUpdated', function () {
                setTimeout(() => {
                    const container = $('#list-employees-container');
                    container.css('opacity', '0.6');

                    $.ajax({
                        url: window.location.href,
                        type: 'GET',
                        dataType: 'html',
                        success: function (fullPageHTML) {
                            const tempDiv = document.createElement('div');
                            tempDiv.innerHTML = fullPageHTML;
                            const newContainer = tempDiv.querySelector('#list-employees-container');

                            if (newContainer) {
                                container.html(newContainer.innerHTML);
                                htmx.process(container[0]);
                            }

                            reInitAddEmployeesDataTable();
                            container.css('opacity', '1');
                        },
                        error: function () {
                            container.css('opacity', '1');
                            console.error('Add table refresh failed');
                        }
                    });
                }, 400);
            });

            // ================== RE-INIT ADD TAB DATATABLE ==================
            function reInitAddEmployeesDataTable() {
                const tableSelector = '#employees-table';

                if ($.fn.DataTable.isDataTable(tableSelector)) {
                    $(tableSelector).DataTable().destroy();
                }

                const tableAdd = $(tableSelector).DataTable({
                    "searching": true,
                    "dom": 'lrtip', 
                    "responsive": true,
                    "autoWidth": false,
                    "columnDefs": [
                        { "orderable": false, "targets": 4 }
                    ],
                });

                // Re-attach filters
                $('#search-filter-add').off('keyup').on('keyup', function() {
                    tableAdd.search(this.value).draw();
                });

                $('#job-title-filter-add').off('change').on('change', function() {
                    const jobTitle = $(this).val();
                    tableAdd.column(2).search(jobTitle).draw();
                });

                const filterPanelAdd = $('#filter-panel-add');
                $('#filter-toggle-button-add').off('click').on('click', function(e) {
                    e.stopPropagation();
                    filterPanelAdd.toggleClass('d-none');
                });

                $('#clear-filters-button-add').off('click').on('click', function() {
                    $('#search-filter-add').val('');
                    $('#job-title-filter-add').val('');
                    tableAdd.columns().search('').draw();
                    filterPanelAdd.addClass('d-none');
                });
            }

            // ================== EXISTING MODIFY TABLE REFRESH (unchanged) ==================
            document.body.addEventListener('leaveBalanceUpdateTable:refresh', function () {
                setTimeout(() => {
                    const container = $('#list-employees-update-container');
                    container.css('opacity', '0.6');

                    $.ajax({
                        url: window.location.href,
                        type: 'GET',
                        dataType: 'html',
                        success: function (fullPageHTML) {
                            const tempDiv = document.createElement('div');
                            tempDiv.innerHTML = fullPageHTML;
                            const newContainer = tempDiv.querySelector('#list-employees-update-container');

                            if (newContainer) {
                                container.html(newContainer.innerHTML);
                                htmx.process(container[0]);
                            }

                            reInitLeaveBalanceDataTable();
                            container.css('opacity', '1');
                        },
                        error: function () {
                            container.css('opacity', '1');
                            console.error('Table refresh failed');
                        }
                    });
                }, 350);
            });

            function reInitLeaveBalanceDataTable() {
                const tableSelector = '#leaveBalanceUpdateTable';

                if ($.fn.DataTable.isDataTable(tableSelector)) {
                    $(tableSelector).DataTable().destroy();
                }

                const table = $(tableSelector).DataTable({
                    "searching": true,
                    "dom": 'lrtip',
                    "responsive": true,
                    "autoWidth": false,
                    "pageLength": 25,
                    "order": [[0, 'asc']]
                });

                $('#search-filter-balance').off('keyup').on('keyup', function () {
                    table.search(this.value).draw();
                });

                $('#position-filter').off('change').on('change', function () {
                    const val = $(this).val();
                    table.column(1).search(val ? '^' + $.fn.dataTable.util.escapeRegex(val) + '$' : '', true, false).draw();
                });

                $('#clear-filters-button-balance').off('click').on('click', function () {
                    $('#search-filter-balance').val('');
                    $('#position-filter').val('');
                    table.columns().search('').draw();
                    $('#filter-panel-balance').addClass('d-none');
                });
            }

            // Initial load
            $(document).ready(function () {
                reInitAddEmployeesDataTable();
                reInitLeaveBalanceDataTable();
            });
            </script>
            </div>

            

        </div>

        <!-- ====================== TAB 2: MODIFY EXISTING BALANCES ====================== -->
        <div class="tab-pane fade" id="modify-tab-pane" role="tabpanel" aria-labelledby="modify-tab">

            <!-- Search + Filter Bar (same beautiful style) -->
            <div class="col-md-16 py-4">
                <div class="position-relative">
                    <div class="d-flex justify-content-end">
                        <div class="position-relative w-100 w-sm-50 w-lg-40">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                                <input type="search" id="search-filter-balance" class="form-control border-start-0" 
                                       placeholder="Search by employee name or leave type...">
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            


            <!-- Employees with Leave Balance DataTable -->
            <div class="table-responsive" id="list-employees-update-container">
                <table class="table table-border-1 table-hover align-middle" id="leaveBalanceUpdateTable">
                    <thead>
                        <tr>
                            <th class="px-3 py-2"><?= lang('Hr.employee') ?></th>
                            <th class="px-3 py-2"><?= lang('Hr.position') ?></th>
                            <th class="px-3 py-2 text-center"><?= lang('Hr.currentBalance') ?></th>
                            <th class="px-3 py-2"><?= lang('Hr.note') ?></th>
                            <th class="px-3 py-2"><?= lang('Hr.status') ?></th>
                            <th class="px-3 py-2 text-end"><?= lang('Hr.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($existingBalances)): ?>
                            <?php foreach ($existingBalances as $balance): 
                                $firstName = $balance->first_name ?? '';
                                $lastName  = $balance->last_name ?? '';
                                $fullName  = trim($firstName . ' ' . $lastName);
                                $initials  = strtoupper(substr($firstName, 0, 1) . substr($lastName, 0, 1));
                            ?>
                            <tr>
                                <td class="px-3 py-2">
                                    <div class="d-flex align-items-center">
                                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle fw-medium bg-light text-secondary"
                                             style="width: 48px; height:48px; font-size:1.1rem; margin-right: 12px;">
                                            <?= esc($initials ?: '??') ?>
                                        </div>
                                        <div>
                                            <div class="fw-bold"><?= esc($fullName ?: 'N/A') ?></div>
                                        </div>
                                    </div>
                                    <span style="display: none;">
                                        <?= esc($fullName) ?> 
                                        <?= esc($balance->position_title ?? '') ?> 
                                    </span>
                                </td>
                                <td class="px-3 py-2" data-position="<?= esc($balance->position_title ?? '') ?>">
                                    <?= esc(ucwords(str_replace('_', ' ', $balance->position_title ?? '—'))) ?>
                                </td>
                               
                                <td class="px-3 py-2 text-center">
                                    <strong class="text-primary fs-5"><?= esc($balance->current_balance) ?></strong>
                                </td>
                                <td class="px-3 py-2 text-muted small">
                                    <?= esc($balance->note ?? '—') ?>
                                </td>
                                <td class="px-3 py-2" data-status="<?= esc($balance->employment_status ?? 'N/A') ?>">
                                    <?php
                                        $status = $balance->employment_status ?? 'N/A';
                                        $statusClass = 'badge rounded-pill bg-secondary';
                                        switch (strtolower(trim($status))) {
                                            case 'active':
                                                $statusClass = 'badge rounded-pill bg-success';
                                                break;
                                            case 'terminated':
                                                $statusClass = 'badge rounded-pill bg-danger';
                                                break;
                                            case 'probation':
                                            case 'probationary':
                                                $statusClass = 'badge rounded-pill bg-info';
                                                break;
                                        }
                                    ?>
                                    <span class="<?= esc($statusClass) ?>"><?= esc(strtoupper($status)) ?></span>
                                </td>
                                <td class="text-end px-3 py-2">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-light" type="button" id="actionDropdown<?= esc($balance->hash_id) ?>" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="fas fa-ellipsis-h"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="actionDropdown<?= esc($balance->hash_id) ?>">
                                            <li>
                                                <a class="dropdown-item"
                                                    hx-get="<?= $adminLink . 'edit-Balance-From/' . esc($balance->hash_id) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                    <?= lang('Hr.edit') ?? 'Edit' ?>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No leave balances recorded yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                
            </div>
        </div>
        
    </div>
    
</x-admin-box>


<?php $this->endSection() ?>

<?php $this->section('scripts') ?>



<?php $this->endSection() ?>