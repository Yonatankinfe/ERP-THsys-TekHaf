<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<x-page-head>
    <div class="row align-items-center">
        <a href="<?= $adminLink ?>" class="back">&larr; <?= lang('Hr.leaveTitle') ?></a>
        <div class="col">
            <h2><?= lang('Hr.addBalance') ?></h2> 
    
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

<x-admin-box>
    <div class="col-md-16 py-4">
        <div class="position-relative">
            <!-- Main filter bar -->
            <div class="d-flex justify-content-end">
                <!-- Combined Search Input with Integrated Filter Button -->
                <div class="position-relative w-100 w-sm-50 w-lg-40">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="search" id="search-filter" class="form-control border-start-0" placeholder="Search by name, code, etc...">
                        <button id="filter-toggle-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                            <i class="fas fa-sliders-h"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Hidden Filter Panel -->
            <div id="filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                <div class="card shadow-lg">
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <!-- Job Title Filter -->
                            <div class="col-md-6">
                                <label for="job-title-filter" class="form-label"><?= lang('Hr.jobTitle') ?></label>
                                <select id="job-title-filter" class="form-select">
                                    <option value=""><?= lang('Hr.any') ?></option>
                                    <?php foreach ($listOfPosition as $position): ?>
                                        <option value="<?= esc($position->title) ?>"><?= esc(ucwords(str_replace('_', ' ', $position->title))) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <!-- Hire Year Filter -->
                            <div class="col-md-6">
                                <label for="hire-year-filter" class="form-label"><?= lang('Hr.hireYear') ?></label>
                                <select id="hire-year-filter" class="form-select">
                                    <option value=""><?= lang('Hr.any') ?></option>
                                    <?php foreach ($hireYears as $year): ?>
                                        <option value="<?= esc($year) ?>"><?= esc($year) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2 p-2">
                            <button id="clear-filters-button" class="btn btn-light rounded-pill">Clear</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-box>

<x-admin-box>
    <div class="table-responsive" id="list-employees-container"
            hx-get="<?= $adminLink.'addLeaveBalance' ?>"
            hx-trigger="leaveBalanceTable:refresh from:body"
            hx-target="this"
            hx-swap="innerHTML"
            hx-select="#list-employees-container"
        >
        
    
        <table class="table table-border-1 table-hover align-middle" id="employees-table">
            <thead>
                <tr>
                    <th class="px-3 py-2"><?= lang('Hr.employee') ?></th>
                    <th class="px-3 py-2"><?= lang('Hr.employeeCode') ?></th>
                    <th class="px-3 py-2"><?= lang('Hr.jobTitle') ?></th>
                    <th class="px-3 py-2"><?= lang('Hr.hiredDate') ?></th>
                    <th class="px-3 py-2 text-end"><?= lang('Hr.actions') ?></th>
                </tr>
            </thead>
            <tbody class="p-2">
                <?php if (!empty($employees)): ?>
                    <?php foreach ($employees as $emp): ?>
                        <?php
                            // Construct full name from users table (first_name + last_name)
                            $firstName = $emp->first_name ?? '';
                            $lastName = $emp->last_name ?? '';
                            $fullName = trim(esc($firstName . ' ' . $lastName));
                            $initials = substr($firstName, 0, 1) . substr($lastName, 0, 1);
                            $hireYear = $emp->hire_date ? date('Y', strtotime($emp->hire_date)) : 'N/A';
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
                                    <?= esc($emp->job_title ?? '') ?>
                                    <?= esc($emp->hire_date ?? '') ?>
                                </span>
                            </td>
                            <td class="px-3 py-2 fw-medium" data-code="<?= esc($emp->employee_code ?? '') ?>">
                                <?= esc($emp->employee_code ?? 'N/A') ?>
                            </td>
                            <td class="px-3 py-2" data-job-title="<?= esc($emp->position_title ?? '') ?>">
                                <div class="fw-medium"><?= esc(ucwords(str_replace('_', ' ', $emp->position_title ?? 'N/A'))) ?></div>
                            </td>
                            <td class="px-3 py-2" data-hire-year="<?= esc($hireYear) ?>">
                                <div class="fw-medium"><?= $formattedHireDate ?></div>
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
                                                <?= lang('Hr.add') ?>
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
        <script>
            $(document).ready(function() {
                // --- DataTable Initialization ---
                const table = $('#employees-table').DataTable({
                    "searching": true,
                    "dom": 'lrtip', 
                    "responsive": true,
                    "autoWidth": false,
                    "columnDefs": [
                        { "orderable": false, "targets": 4 } // Disable sorting on Actions column
                    ],
                });

                // --- Get references to the DOM elements ---
                const filterToggleButton = $('#filter-toggle-button');
                const filterPanel = $('#filter-panel');
                const clearButton = $('#clear-filters-button');

                // --- Real-time search from the main search bar ---
                $('#search-filter').on('keyup', function() {
                    table.search(this.value).draw();
                });

                // --- Job Title Filter (column search) ---
                $('#job-title-filter').on('change', function() {
                    const jobTitle = $(this).val();
                    table.column(2).search(jobTitle).draw();
                });

                // --- Hire Year Filter (custom search) ---
                $('#hire-year-filter').on('change', function() {
                    const year = $(this).val();
                    $.fn.dataTable.ext.search.push(
                        function(settings, data, dataIndex) {
                            if (!year) return true;
                            // Get the hire year from the data-hire-year attribute
                            const hireYear = parseInt($(table.row(dataIndex).node()).find('td:eq(3)').attr('data-hire-year')) || 0;
                            return hireYear.toString() === year;
                        }
                    );
                    table.draw();
                    $.fn.dataTable.ext.search.pop();
                });

                // --- Function to toggle the filter panel's visibility ---
                const toggleFilterPanel = () => {
                    filterPanel.toggleClass('d-none');
                };

                // --- Event Listeners for the Filter Panel ---
                filterToggleButton.on('click', function(event) {
                    event.stopPropagation();
                    toggleFilterPanel();
                });

                // --- Clear all filters and redraw the table ---
                clearButton.on('click', function() {
                    $('#job-title-filter').val('');
                    $('#hire-year-filter').val('');
                    
                    $.fn.dataTable.ext.search.length = 0;
                    table.columns().search('').draw();

                    toggleFilterPanel();
                });

                // --- Close the panel if clicking outside of it ---
                $(window).on('click', function(event) {
                    if (!filterPanel.hasClass('d-none') && !filterPanel.is(event.target) && filterPanel.has(event.target).length === 0 && !filterToggleButton.is(event.target) && filterToggleButton.has(event.target).length === 0) {
                        toggleFilterPanel();
                    }
                });
            });
            </script>
    </div>
</x-admin-box>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>

<?php $this->endSection() ?>