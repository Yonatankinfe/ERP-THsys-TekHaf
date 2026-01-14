<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<x-page-head>
    <div class="row">
        <div class="col">
            <h2><?= lang('Hr.disciplineTitle') ?></h2>
        </div>
        <?php if (auth()->user()->can('disciplines.create')): ?>
            <div class="col-auto">
                <a href="<?= url_to('discipline-new') ?>" class="d-inline-flex align-items-center btn btn-primary px-4 py-2 rounded-pill"><?= lang('Hr.new') ?></a>
            </div>
        <?php endif ?>
    </div>    
</x-page-head>

<!-- Stats Cards -->
<div class="row">
    <div class="col-md-6 pb-4">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="p-3 bg-warning-subtle text-warning rounded-circle me-4">
                    <i data-lucide="clock"></i>
                </div>
                <div>
                    <h6 class="fs-2 text-dark mb-0"><?= $pendingCases ?></h6>
                    <h5 class="text-muted mb-1"><?= lang('Hr.pendingCases') ?></h5>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6 pb-4">
        <div class="card h-100">
            <div class="card-body d-flex align-items-center">
                <div class="p-3 bg-primary-subtle text-primary rounded-circle me-4">
                    <i data-lucide="calendar"></i>
                </div>
                <div>
                    <h6 class="fs-2 text-dark mb-0"><?= $thisMonthCases ?></h6>
                    <h5 class="text-muted mb-1"><?= lang('Hr.casesThisMonth') ?></h5>
                </div>
            </div>
        </div>
    </div>
</div>

<x-admin-box>
    <div class="col-md-12 pt-3 pb-3">
        <div class="position-relative">
            <div class="d-flex justify-content-end">
                <div class="position-relative w-100 w-sm-50 w-lg-40">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="search" id="search-filter" class="form-control border-start-0" placeholder="Search disciplines...">
                        <button id="filter-toggle-button" class="btn btn-light border" type="button" aria-label="Additional Filters">
                            <i class="fas fa-sliders-h"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div id="filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                <div class="card shadow-lg">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-3"><?= lang('Hr.filter') ?></h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="status-filter" class="form-label"><?= lang('Hr.status') ?></label>
                                <select id="status-filter" class="form-select">
                                    <option value=""><?= lang('Hr.allStatuses') ?></option>
                                    <option value="pending"><?= lang('Hr.pending') ?></option>
                                    <option value="under_investigation"><?= lang('Hr.underInvestigation') ?></option>
                                    <option value="resolved"><?= lang('Hr.resolved') ?></option>
                                    <option value="appealed"><?= lang('Hr.appealed') ?></option>
                                    <option value="closed"><?= lang('Hr.closed') ?></option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="severity-filter" class="form-label"><?= lang('Hr.severity') ?></label>
                                <select id="severity-filter" class="form-select">
                                    <option value=""><?= lang('Hr.allSeverities') ?></option>
                                    <option value="low"><?= lang('Hr.low') ?></option>
                                    <option value="medium"><?= lang('Hr.medium') ?></option>
                                    <option value="high"><?= lang('Hr.high') ?></option>
                                    <option value="critical"><?= lang('Hr.critical') ?></option>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2 pt-4">
                            <button id="clear-filters-button" class="btn btn-light"><?= lang('Hr.clear') ?></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-border-1 table-hover align-middle" id="disciplines-table">
            <thead>
                <tr>
                    <th class="px-4 py-3"><?= lang('Hr.employee') ?></th>
                    <th class="px-4 py-3"><?= lang('Hr.date') ?></th>
                    <th class="px-4 py-3"><?= lang('Hr.policyViolated') ?></th>
                    <th class="px-4 py-3 text-end"><?= lang('Hr.severity') ?></th>
                    <th class="px-4 py-3 text-end"><?= lang('Hr.status') ?></th>
                    <th class="px-4 py-3 text-end"><?= lang('Hr.actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php
                $employeeMap = [];
                foreach ($employeesAll as $e) {
                    $employeeMap[$e->employee_id] = $e;
                }
                ?>
                <?php foreach ($disciplines as $discipline) : ?>
                    <?php
                    $emp = $employeeMap[$discipline->employee_id] ?? null;
                    $fullName = $emp ? trim($emp->first_name . ' ' . $emp->last_name) : 'N/A';
                    $initials = $emp ? strtoupper(substr($emp->first_name, 0, 1) . substr($emp->last_name, 0, 1)) : 'N/A';
                    $cellPhone = $emp ? $emp->cell_phone ?? '' : '';
                    $email = $emp ? $emp->email ?? '' : '';
                    $statusClass = match($discipline->status) {
                        'pending' => 'bg-warning-subtle text-warning-emphasis',
                        'under_investigation' => 'bg-info-subtle text-info-emphasis',
                        'resolved' => 'bg-success-subtle text-success-emphasis',
                        'appealed' => 'bg-secondary-subtle text-secondary-emphasis',
                        'closed' => 'bg-danger-subtle text-danger-emphasis',
                        default => 'bg-secondary-subtle text-secondary-emphasis'
                    };
                    $statusText = ucfirst(str_replace('_', ' ', $discipline->status));
                    $severityClass = match($discipline->severity) {
                        'low' => 'bg-success-subtle text-success-emphasis',
                        'medium' => 'bg-warning-subtle text-warning-emphasis',
                        'high' => 'bg-danger-subtle text-danger-emphasis',
                        'critical' => 'bg-dark text-white',
                        default => 'bg-secondary-subtle text-secondary-emphasis'
                    };
                    $severityText = ucfirst($discipline->severity ?? 'N/A');
                    $disciplineDate = (!empty($discipline->created_at)) ? date('M j, Y', strtotime($discipline->created_at)) : 'N/A';
                    $policyViolated = $discipline->policy_violated ?? 'N/A';
                    ?>
                    <tr>
                        <td class="px-4 py-2">
                            <div class="d-flex align-items-center">
                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold bg-light text-secondary me-3" style="width: 48px; height: 48px; font-size: 1.1rem;"><?= esc($initials) ?></div>
                                <div>
                                    <div class="fw-medium">
                                        <a class="text-dark text-decoration-none"
                                            href="#"
                                            hx-get="<?= $adminLink . 'showForm/' . esc($discipline->hash_id) ?>"
                                            hx-target="#modals-container"
                                            hx-trigger="click"
                                            hx-swap="innerHTML"
                                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                            <?= esc($fullName) ?>
                                        </a>
                                    </div>
                                    <div class="small text-muted">
                                        +251 <?= esc($cellPhone) ?><br>
                                        <?= esc($email) ?>
                                    </div>
                                </div>
                            </div>
                            <span style="display: none;" class="search-data">
                                <?= esc($fullName) ?> <?= esc($emp->employee_code ?? '') ?> <?= esc($disciplineDate) ?> <?= esc($statusText) ?> <?= esc($severityText) ?> <?= esc($policyViolated) ?>
                            </span>
                        </td>
                        <td class="px-4 py-2">
                            <div class="fw-medium"><?= esc($disciplineDate) ?></div>
                        </td>
                        <td class="px-4 py-2">
                            <div class="fw-medium"><?= esc($policyViolated) ?></div>
                        </td>
                        <td class="px-4 py-2 text-end">
                            <span class="badge <?= $severityClass ?> rounded-pill"><?= esc($severityText) ?></span>
                        </td>
                        <td class="px-4 py-2 text-end">
                            <span class="badge <?= $statusClass ?> rounded-pill"><?= esc($statusText) ?></span>
                        </td>
                        <td class="text-end px-4 py-2">
                            <div class="dropdown">
                                <button class="btn btn-sm btn-light dropdown-toggle" type="button" id="actionsDropdown<?= $discipline->id ?>" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="actionsDropdown<?= $discipline->id ?>">
                                    <li>
                                        <a class="dropdown-item"
                                            href="#"
                                            hx-get="<?= $adminLink . 'showForm/' . esc($discipline->hash_id) ?>"
                                            hx-target="#modals-container"
                                            hx-trigger="click"
                                            hx-swap="innerHTML"
                                            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                            <i class="fas fa-eye me-2 text-warning"></i>
                                            <?= lang('Hr.view') ?>
                                        </a>
                                    </li>
                                    <?php if (auth()->user()->can('disciplines.edit')): ?>
                                        <li>
                                            <a class="dropdown-item" href="<?= $adminLink . 'edit/' . esc($discipline->hash_id) ?>">
                                                <i class="fas fa-pencil-alt me-2"></i> <?= lang('Hr.edit') ?>
                                            </a>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</x-admin-box>
<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
    // Activate Lucide Icons
    lucide.createIcons();
    $(document).ready(function() {
        // --- DataTable Initialization ---
        const table = $('#disciplines-table').DataTable({
            "searching": true,
            "dom": 'lrtip',
            "responsive": true,
            "autoWidth": false,
            "pageLength": 10,
            "columnDefs": [
                {
                    "orderable": false,
                    "targets": [3, 4] // Status/Severity and Actions columns
                },
                {
                    "data": null,
                    "render": function(data, type, row, meta) {
                        if (type === 'search') {
                            // Use the hidden span for searching
                            return $(row[0]).find('.search-data').text();
                        }
                        return data;
                    },
                   //"targets": 0
                }
            ]
        });

        // --- Get references to DOM elements ---
        const filterToggleButton = $('#filter-toggle-button');
        const filterPanel = $('#filter-panel');
        const clearButton = $('#clear-filters-button');

        // --- Real-time search ---
        $('#search-filter').on('keyup', function() {
            table.search(this.value).draw();
        });

        // --- Custom Filter Logic ---
        $('#status-filter').on('change', function() {
            const statusValue = this.value ? `^${this.value}$` : '';
            table.column(4).search(statusValue, true, false).draw();
        });

        $('#severity-filter').on('change', function() {
            const severityValue = this.value ? `^${this.value}$` : '';
            table.column(3).search(severityValue, true, false).draw();
        });

        // --- Function to toggle filter panel ---
        const toggleFilterPanel = (panel) => {
            panel.toggleClass('d-none');
        };

        // --- Event Listeners ---
        filterToggleButton.on('click', function(event) {
            event.stopPropagation();
            toggleFilterPanel(filterPanel);
        });

        // --- Clear all filters ---
        clearButton.on('click', function() {
            $('#search-filter').val('');
            $('#status-filter').val('');
            $('#severity-filter').val('');
            table.search('').columns().search('').draw();
            toggleFilterPanel(filterPanel);
        });

        // --- Close filter panel when clicking outside ---
        $(window).on('click', function(event) {
            const isClickInsidePanel = filterPanel.is(event.target) || filterPanel.has(event.target).length > 0;
            const isClickOnToggleButton = filterToggleButton.is(event.target) || filterToggleButton.has(event.target).length > 0;
            if (!filterPanel.hasClass('d-none') && !isClickInsidePanel && !isClickOnToggleButton) {
                toggleFilterPanel(filterPanel);
            }
        });
    });
</script>
<?php $this->endSection() ?>