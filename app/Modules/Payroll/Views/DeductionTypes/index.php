<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row">
        <div class="col">
            <h2><?= lang('DeductionTypes.deductionTypeTitle') ?></h2>
        </div>
        <?php if (auth()->user()->can('payroll.create')): ?>
            <div class="col-auto">
                <button
                    type="button"
                    class="d-inline-flex align-items-center btn btn-primary px-4 py-2 rounded-pill"
                    hx-get="<?= $adminLink . 'create' ?>"
                    hx-target="#modals-container"
                    hx-trigger="click"
                    hx-swap="innerHTML"
                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                >
                    <?= lang('DeductionTypes.newDeductionType') ?>
                </button>
            </div>
        <?php endif ?>
    </div>    
</x-page-head>

<?php
$totalDeductionTypes = count($deductionTypes);
$activeDeductionTypes = count(array_filter($deductionTypes, fn($d) => $d->status === 'Active'));
$uniqueCalculationMethods = array_unique(array_column($deductionTypes, 'calculation_method'));
$uniqueStatuses = array_unique(array_column($deductionTypes, 'status'));

$hasData = !empty($deductionTypes);
?>


<x-admin-box>
    <?php if ($hasData): ?>
    <div class="col-md-16 pt-3 pb-3">
        <div class="position-relative">
            <div class="d-flex justify-content-end">
                <div class="position-relative w-100 w-sm-50 w-lg-40">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="search" id="search-filter" class="form-control border-start-0" placeholder="<?= lang('DeductionTypes.searchPlaceholder') ?>">
                        <button id="filter-toggle-button" class="btn btn-light border" type="button">
                            <i class="fas fa-sliders-h"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div id="filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                <div class="card shadow-lg">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-3"><?= lang('DeductionTypes.filterOptions') ?></h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="calculation-method-filter" class="form-label"><?= lang('DeductionTypes.calculationMethod') ?></label>
                                <select id="calculation-method-filter" class="form-select">
                                    <option value=""><?= lang('DeductionTypes.allMethods') ?></option>
                                    <?php foreach ($uniqueCalculationMethods as $method) : ?>
                                        <option value="<?= esc($method) ?>"><?= esc($method) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="status-filter" class="form-label"><?= lang('DeductionTypes.status') ?></label>
                                <select id="status-filter" class="form-select">
                                    <option value=""><?= lang('DeductionTypes.allStatuses') ?></option>
                                    <?php foreach ($uniqueStatuses as $status) : ?>
                                        <option value="<?= esc($status) ?>"><?= esc($status) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2 pt-4">
                            <button id="clear-filters-button" class="btn btn-light"><?= lang('DeductionTypes.clearFilters') ?></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-borderless table-hover align-middle" id="deduction-types-table">
            <thead>
                <tr>
                    <th class="px-4 py-3"><?= lang('DeductionTypes.name') ?></th>
                    <th class="px-4 py-3"><?= lang('DeductionTypes.calculationMethod') ?></th>
                    <th class="px-4 py-3"><?= lang('DeductionTypes.rate') ?></th>
                    <th class="px-4 py-3"><?= lang('DeductionTypes.fixedAmount') ?></th>
                    <th class="px-4 py-3"><?= lang('DeductionTypes.status') ?></th>
                    <th class="px-4 py-3"><?= lang('DeductionTypes.createdAt') ?></th>
                    <th class="px-4 py-3 text-end"><?= lang('DeductionTypes.actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$hasData): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4"><?= lang('DeductionTypes.noDeductionTypesFound') ?></td>
                    </tr>
                <?php else: ?>
                    <?php foreach($deductionTypes as $deductionType): ?>
                        <tr>
                            <td class="px-4 py-2">
                                <div class="fw-medium"><?= esc($deductionType->name) ?></div>
                            </td>
                            <td class="px-4 py-2">
                                <span class="badge bg-info-subtle text-info-emphasis rounded-pill"><?= esc($deductionType->calculation_method) ?></span>
                            </td>
                            <td class="px-4 py-2">
                                <div class="fw-medium"><?= $deductionType->rate ? number_format($deductionType->rate, 2) . '%' : lang('DeductionTypes.notAvailable') ?></div>
                            </td>
                            <td class="px-4 py-2">
                                <div class="fw-medium"><?= $deductionType->fixed_amount ? number_format($deductionType->fixed_amount, 2) . ' ETB' : lang('DeductionTypes.notAvailable') ?></div>
                            </td>
                            <td class="px-4 py-2">
                                <?php if ($deductionType->status === 'Active'): ?>
                                    <span class="badge bg-success-subtle text-success-emphasis rounded-pill"><?= lang('DeductionTypes.active') ?></span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger-emphasis rounded-pill"><?= lang('DeductionTypes.inactive') ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-2">
                                <div class="small text-muted"><?= $deductionType->created_at ? $deductionType->created_at->humanize() : lang('DeductionTypes.notAvailable') ?></div>
                            </td>
                            <td class="text-end px-4 py-2">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a
                                                class="dropdown-item"
                                                href="#"
                                                hx-get="<?= $adminLink . 'show/' . $deductionType->hash_id ?>"
                                                hx-target="#modals-container"
                                                hx-trigger="click"
                                                hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                            >
                                                <?= lang('DeductionTypes.view') ?>
                                            </a>
                                        </li>
                                        <?php if (auth()->user()->can('payroll.edit')): ?>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a
                                                    class="dropdown-item"
                                                    href="#"
                                                    hx-get="<?= $adminLink . 'edit/' . $deductionType->hash_id ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                                >
                                                    <?= lang('DeductionTypes.edit') ?>
                                                </a>
                                            </li>
                                        <?php endif ?>
                                        <?php if (auth()->user()->can('payroll.delete')): ?>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a
                                                    class="dropdown-item text-danger"
                                                    href="#"
                                                    hx-get="<?= $adminLink . 'delete-modal/' . $deductionType->hash_id ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                                >
                                                    <?= lang('DeductionTypes.delete') ?>
                                                </a>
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
        const table = $('#deduction-types-table');
        const hasData = table.find('tbody tr:not(:has(td[colspan]))').length > 0;
        
        if (hasData) {
            const deductionTypesTable = table.DataTable({
                "searching": true,
                "dom": 'lrtip',
                "responsive": true,
                "autoWidth": false,
                "pageLength": 10,
                "language": {
                    "emptyTable": "<?= lang('DeductionTypes.emptyTable') ?>",
                    "zeroRecords": "<?= lang('DeductionTypes.zeroRecords') ?>"
                },
                "columnDefs": [
                    {"orderable": false, "targets": -1}
                ]
            });

            const filterToggleButton = $('#filter-toggle-button');
            const filterPanel = $('#filter-panel');
            const clearButton = $('#clear-filters-button');

            $('#search-filter').on('keyup', function() {
                deductionTypesTable.search(this.value).draw();
            });

            filterToggleButton.on('click', function(event) {
                event.stopPropagation();
                filterPanel.toggleClass('d-none');
            });

            clearButton.on('click', function() {
                $('#search-filter').val('');
                $('#calculation-method-filter').val('');
                $('#status-filter').val('');
                deductionTypesTable.search('').draw();
                deductionTypesTable.columns().search('').draw();
                filterPanel.addClass('d-none');
            });

            $(window).on('click', function(event) {
                const isClickInsidePanel = filterPanel.is(event.target) || filterPanel.has(event.target).length > 0;
                const isClickOnToggleButton = filterToggleButton.is(event.target) || filterToggleButton.has(event.target).length > 0;
                if (!filterPanel.hasClass('d-none') && !isClickInsidePanel && !isClickOnToggleButton) {
                    filterPanel.addClass('d-none');
                }
            });

            $('#calculation-method-filter').on('change', function() {
                deductionTypesTable.column(1).search(this.value).draw();
            });

            $('#status-filter').on('change', function() {
                deductionTypesTable.column(4).search(this.value).draw();
            });

        } else {
            table.addClass('no-datatables');
        }
    });
</script>


<?php $this->endSection() ?>
