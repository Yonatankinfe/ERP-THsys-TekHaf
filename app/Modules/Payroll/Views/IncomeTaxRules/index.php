<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row">
        <div class="col">
            <h2><?= lang('IncomeTaxRules.incomeTaxRuleTitle') ?></h2>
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
                    <?= lang('IncomeTaxRules.newIncomeTaxRule') ?>
                </button>
            </div>
        <?php endif ?>
    </div>    
</x-page-head>

<?php
$totalRules = count($incomeTaxRules);
$activeRules = count(array_filter($incomeTaxRules, fn($r) => $r->status === 'active'));
$uniqueStatuses = array_unique(array_column($incomeTaxRules, 'status'));

// Check if table has data
$hasData = !empty($incomeTaxRules);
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
                        <input type="search" id="search-filter" class="form-control border-start-0" placeholder="Search tax rules...">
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
                                <label for="status-filter" class="form-label">Status</label>
                                <select id="status-filter" class="form-select">
                                    <option value="">All Statuses</option>
                                    <?php foreach ($uniqueStatuses as $status) : ?>
                                        <option value="<?= esc($status) ?>"><?= esc(ucfirst($status)) ?></option>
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
        <table class="table table-borderless table-hover align-middle" id="tax-rules-table">
            <thead>
                <tr>
                    <th class="px-4 py-3"><?= lang('IncomeTaxRules.range') ?></th>
                    <th class="px-4 py-3"><?= lang('IncomeTaxRules.taxRate') ?></th>
                    <th class="px-4 py-3"><?= lang('IncomeTaxRules.fixedDeduction') ?></th>
                    <th class="px-4 py-3"><?= lang('IncomeTaxRules.effectiveDate') ?></th>
                    <th class="px-4 py-3"><?= lang('IncomeTaxRules.status') ?></th>
                    <th class="px-4 py-3"><?= lang('IncomeTaxRules.createdAt') ?></th>
                    <th class="px-4 py-3 text-end"><?= lang('IncomeTaxRules.actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$hasData): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4"><?= lang('IncomeTaxRules.noIncomeTaxRulesFound') ?></td>
                    </tr>
                <?php else: ?>
                    <?php foreach($incomeTaxRules as $rule): ?>
                        <tr>
                            <td class="px-4 py-2">
                                <div class="fw-medium"><?= $rule->getIncomeRange() ?></div>
                                <?php if ($rule->max_amount === null): ?>
                                    <small class="text-muted"><?= lang('IncomeTaxRules.noUpperLimit') ?></small>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-2">
                                <span class="badge bg-info-subtle text-info-emphasis rounded-pill"><?= $rule->getFormattedTaxRate() ?></span>
                            </td>
                            <td class="px-4 py-2">
                                <div class="fw-medium"><?= $rule->getFormattedFixedDeduction() ?></div>
                            </td>
                            <td class="px-4 py-2">
                                <div class="fw-medium"><?= $rule->effective_date->format('M d, Y') ?></div>
                            </td>
                            <td class="px-4 py-2">
                                <span class="badge <?= $rule->getStatusBadgeClass() ?> rounded-pill">
                                    <?= $rule->getStatusLabel() ?>
                                </span>
                            </td>
                            <td class="px-4 py-2">
                                <div class="small text-muted"><?= $rule->created_at ? $rule->created_at->humanize() : 'N/A' ?></div>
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
                                                hx-get="<?= $adminLink . 'show/' . $rule->hash_id ?>"
                                                hx-target="#modals-container"
                                                hx-trigger="click"
                                                hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                            >
                                                <?= lang('IncomeTaxRules.view') ?>
                                            </a>
                                        </li>
                                        <?php if (auth()->user()->can('payroll.edit')): ?>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a
                                                    class="dropdown-item"
                                                    href="#"
                                                    hx-get="<?= $adminLink . 'edit/' . $rule->hash_id ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                                >
                                                    <?= lang('IncomeTaxRules.edit') ?>
                                                </a>
                                            </li>
                                        <?php endif ?>
                                        <?php if (auth()->user()->can('payroll.delete')): ?>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a
                                                    class="dropdown-item text-danger"
                                                    href="#"
                                                    hx-get="<?= $adminLink . 'delete-modal/' . $rule->hash_id ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                                >
                                                    <?= lang('IncomeTaxRules.delete') ?>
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
        const table = $('#tax-rules-table');
        const hasData = table.find('tbody tr:not(:has(td[colspan]))').length > 0;
        
        if (hasData) {
            // Initialize DataTable only when there's actual data
            const taxRulesTable = table.DataTable({
                "searching": true,
                "dom": 'lrtip',
                "responsive": true,
                "autoWidth": false,
                "pageLength": 10,
                "language": {
                    "emptyTable": "<?= lang('IncomeTaxRules.noIncomeTaxRulesFound') ?>",
                    "zeroRecords": "No matching tax rules found"
                },
                "columnDefs": [
                    {"orderable": false, "targets": 6} // Make actions column non-orderable
                ]
            });

            // Only initialize search/filter functionality if there's data
            const filterToggleButton = $('#filter-toggle-button');
            const filterPanel = $('#filter-panel');
            const clearButton = $('#clear-filters-button');

            $('#search-filter').on('keyup', function() {
                taxRulesTable.search(this.value).draw();
            });

            $('#status-filter').on('change', function() {
                taxRulesTable.column(4).search(this.value).draw();
            });

            filterToggleButton.on('click', function(event) {
                event.stopPropagation();
                filterPanel.toggleClass('d-none');
            });

            clearButton.on('click', function() {
                $('#search-filter').val('');
                $('#status-filter').val('');
                taxRulesTable.search('').columns().search('').draw();
                filterPanel.addClass('d-none');
            });

            $(window).on('click', function(event) {
                const isClickInsidePanel = filterPanel.is(event.target) || filterPanel.has(event.target).length > 0;
                const isClickOnToggleButton = filterToggleButton.is(event.target) || filterToggleButton.has(event.target).length > 0;
                if (!filterPanel.hasClass('d-none') && !isClickInsidePanel && !isClickOnToggleButton) {
                    filterPanel.addClass('d-none');
                }
            });

        } else {
            // For empty tables, don't initialize DataTables at all
            table.addClass('no-datatables');
        }
    });
</script>

<?php $this->endSection() ?>