<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row">
        <div class="col">
            <h2>Benefit Types</h2>
        </div>
        <?php if (auth()->user()->can('payroll.create')): ?>
            <div class="col-auto">
                <a href="<?= $adminLink . 'create' ?>" class="d-inline-flex align-items-center btn btn-primary px-4 py-2 rounded-pill">New Benefit Type</a>
            </div>
        <?php endif ?>
    </div>    
</x-page-head>

<?php
// Pre-calculate stats and filters for efficiency
$totalBenefitTypes = count($benefitTypes);
$activeBenefitTypes = count(array_filter($benefitTypes, fn($b) => $b->status === 'Active'));
$taxableBenefitTypes = count(array_filter($benefitTypes, fn($b) => $b->is_taxable));
$uniqueCalculationMethods = array_unique(array_column($benefitTypes, 'calculation_method'));
$uniqueStatuses = array_unique(array_column($benefitTypes, 'status'));

// Check if table has data
$hasData = !empty($benefitTypes);
?>


<x-admin-box>
    <!-- Search and Filter Section - Only show if there's data -->
    <?php if ($hasData): ?>
    <div class="col-md-16 pt-3 pb-3">
        <div class="position-relative">
            <div class="d-flex justify-content-end">
                <div class="position-relative w-100 w-sm-50 w-lg-40">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="search" id="search-filter" class="form-control border-start-0" placeholder="Search benefit types...">
                        <button id="filter-toggle-button" class="btn btn-light border" type="button">
                            <i class="fas fa-sliders-h"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div id="filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                <div class="card shadow-lg">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-3">Filter Options</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="calculation-method-filter" class="form-label">Calculation Method</label>
                                <select id="calculation-method-filter" class="form-select">
                                    <option value="">All Methods</option>
                                    <?php foreach ($uniqueCalculationMethods as $method) : ?>
                                        <option value="<?= esc($method) ?>"><?= esc($method) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="status-filter" class="form-label">Status</label>
                                <select id="status-filter" class="form-select">
                                    <option value="">All Statuses</option>
                                    <?php foreach ($uniqueStatuses as $status) : ?>
                                        <option value="<?= esc($status) ?>"><?= esc($status) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2 pt-4">
                            <button id="clear-filters-button" class="btn btn-light">Clear Filters</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-borderless table-hover align-middle" id="benefit-types-table">
            <thead>
                <tr>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Calculation Method</th>
                    <th class="px-4 py-3">Is Taxable</th>
                    <th class="px-4 py-3">Percentage Rate</th>
                    <th class="px-4 py-3">Default Amount</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Created At</th>
                    <th class="px-4 py-3 text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$hasData): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No benefit types found</td>
                    </tr>
                <?php else: ?>
                    <?php foreach($benefitTypes as $benefitType): ?>
                        <tr>
                            <td class="px-4 py-2">
                                <div class="fw-medium"><?= esc($benefitType->name) ?></div>
                            </td>
                            <td class="px-4 py-2">
                                <span class="badge bg-info-subtle text-info-emphasis rounded-pill"><?= esc($benefitType->calculation_method) ?></span>
                            </td>
                            <td class="px-4 py-2">
                                <?php if ($benefitType->is_taxable): ?>
                                    <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill">Yes</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill">No</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-2">
                                <div class="fw-medium"><?= $benefitType->percentage_rate ? number_format($benefitType->percentage_rate, 2) . '%' : 'N/A' ?></div>
                            </td>
                            <td class="px-4 py-2">
                                <div class="fw-medium"><?= $benefitType->default_amount ? number_format($benefitType->default_amount, 2) . ' ETB' : 'N/A' ?></div>
                            </td>
                            <td class="px-4 py-2">
                                <?php if ($benefitType->status === 'Active'): ?>
                                    <span class="badge bg-success-subtle text-success-emphasis rounded-pill">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger-emphasis rounded-pill">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-2">
                                <div class="small text-muted"><?= $benefitType->created_at ? $benefitType->created_at->humanize() : 'N/A' ?></div>
                            </td>
                            <td class="text-end px-4 py-2">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="<?= $adminLink . 'show/' . $benefitType->hash_id ?>">View</a></li>
                                        <?php if (auth()->user()->can('payroll.edit')): ?>
                                            <li><a class="dropdown-item" href="<?= $adminLink . 'edit/' . $benefitType->hash_id ?>">Edit</a></li>
                                        <?php endif ?>
                                        <?php if (auth()->user()->can('payroll.delete')): ?>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a class="dropdown-item text-danger" href="<?= $adminLink . 'delete/' . $benefitType->hash_id ?>" 
                                                   onclick="return confirm('Are you sure you want to delete this benefit type?')">Delete</a>
                                            </li>
                                        <?php endif ?>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</x-admin-box>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
    lucide.createIcons();

    $(document).ready(function() {
        const table = $('#benefit-types-table');
        const hasData = table.find('tbody tr:not(:has(td[colspan]))').length > 0;
        
        if (hasData) {
            // Initialize DataTable only when there's actual data
            const benefitTypesTable = table.DataTable({
                "searching": true,
                "dom": 'lrtip',
                "responsive": true,
                "autoWidth": false,
                "pageLength": 10,
                "language": {
                    "emptyTable": "No benefit types found",
                    "zeroRecords": "No matching benefit types found"
                },
                "columnDefs": [
                    {"orderable": false, "targets": -1} // Make actions column non-orderable
                ]
            });

            // Only initialize search/filter functionality if there's data
            const filterToggleButton = $('#filter-toggle-button');
            const filterPanel = $('#filter-panel');
            const clearButton = $('#clear-filters-button');

            $('#search-filter').on('keyup', function() {
                benefitTypesTable.search(this.value).draw();
            });

            filterToggleButton.on('click', function(event) {
                event.stopPropagation();
                filterPanel.toggleClass('d-none');
            });

            clearButton.on('click', function() {
                $('#search-filter').val('');
                $('#calculation-method-filter').val('');
                $('#status-filter').val('');
                benefitTypesTable.search('').draw();
                benefitTypesTable.columns().search('').draw();
                filterPanel.addClass('d-none');
            });

            $(window).on('click', function(event) {
                const isClickInsidePanel = filterPanel.is(event.target) || filterPanel.has(event.target).length > 0;
                const isClickOnToggleButton = filterToggleButton.is(event.target) || filterToggleButton.has(event.target).length > 0;
                if (!filterPanel.hasClass('d-none') && !isClickInsidePanel && !isClickOnToggleButton) {
                    filterPanel.addClass('d-none');
                }
            });

            // Add column-specific filtering
            $('#calculation-method-filter').on('change', function() {
                benefitTypesTable.column(1).search(this.value).draw();
            });

            $('#status-filter').on('change', function() {
                benefitTypesTable.column(5).search(this.value).draw();
            });

        } else {
            // For empty tables, don't initialize DataTables at all
            // or initialize with minimal configuration if needed for styling
            table.addClass('no-datatables');
        }
    });
</script>


<?php $this->endSection() ?>