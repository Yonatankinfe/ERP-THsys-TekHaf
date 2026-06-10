<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row">
        <div class="col">
            <h2><?= lang('Benefits.title') ?></h2>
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
                    <?= lang('Benefits.newBenefit') ?>
                </button>
            </div>
        <?php endif ?>
    </div>

    <div class="row mt-3">
        <div class="col">
            <ul class="nav nav-tabs">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="<?= site_url(ADMIN_AREA . '/payroll/benefits') ?>"><?= lang('Benefits.tabBenefits') ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url(ADMIN_AREA . '/payroll/benefit-types') ?>"><?= lang('Benefits.tabBenefitTypes') ?></a>
                </li>
            </ul>
        </div>
    </div>
</x-page-head>

<?php
$hasData = ! empty($benefits);

$uniqueStatuses = [];
if ($hasData) {
    foreach ($benefits as $b) {
        $status = (string) ($b->status ?? '');
        if ($status !== '') {
            $uniqueStatuses[$status] = true;
        }
    }
}
$uniqueStatuses = array_keys($uniqueStatuses);
?>

<x-admin-box>
    <?php if ($hasData): ?>
        <div class="col-md-16 pt-3 pb-3">
            <div class="position-relative">
                <div class="d-flex justify-content-end">
                    <div class="position-relative w-100 w-sm-50 w-lg-40">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                            <input type="search" id="search-filter" class="form-control border-start-0" placeholder="<?= lang('Benefits.searchBenefits') ?>">
                            <button id="filter-toggle-button" class="btn btn-light border" type="button">
                                <i class="fas fa-sliders-h"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div id="filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                    <div class="card shadow-lg">
                        <div class="card-body p-4">
                            <h5 class="card-title mb-3"><?= lang('Benefits.filterOptions') ?></h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="status-filter" class="form-label"><?= lang('Benefits.status') ?></label>
                                    <select id="status-filter" class="form-select">
                                        <option value=""><?= lang('Benefits.allStatuses') ?></option>
                                        <?php foreach ($uniqueStatuses as $status) : ?>
                                            <option value="<?= esc($status) ?>"><?= esc($status) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="d-flex justify-content-end gap-2 pt-4">
                                <button id="clear-filters-button" class="btn btn-light"><?= lang('Benefits.clearFilters') ?></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-hover mb-0" id="benefits-table">
            <thead class="table-light">
                <tr>
                    <th><?= lang('Benefits.name') ?></th>
                    <th class="text-center"><?= lang('Benefits.status') ?></th>
                    <th class="text-center"><?= lang('Benefits.createdAt') ?></th>
                    <th class="text-center"><?= lang('Benefits.actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (! $hasData): ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4"><?= lang('Benefits.noBenefits') ?></td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($benefits as $benefit): ?>
                        <tr>
                            <td>
                                <div class="fw-medium">
                                    <a
                                        class="text-decoration-none"
                                        href="<?= $adminLink . 'show/' . (! empty($benefit->hash_id ?? '') ? ($benefit->hash_id ?? '') : ($benefit->id ?? '')) ?>"
                                        hx-get="<?= $adminLink . 'show/' . (! empty($benefit->hash_id ?? '') ? ($benefit->hash_id ?? '') : ($benefit->id ?? '')) ?>"
                                        hx-target="#modals-container"
                                        hx-trigger="click"
                                        hx-swap="innerHTML"
                                        _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                    >
                                        <?= esc($benefit->name ?? '') ?>
                                    </a>
                                </div>
                                <?php if (! empty($benefit->description ?? '')): ?>
                                    <div class="small text-muted"><?= esc($benefit->description) ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if (($benefit->status ?? '') === 'Active'): ?>
                                    <span class="badge bg-success-subtle text-success-emphasis rounded-pill"><?= lang('Benefits.active') ?></span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger-emphasis rounded-pill"><?= lang('Benefits.inactive') ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="small text-muted">
                                    <?= ! empty($benefit->created_at ?? '') ? esc($benefit->created_at) : 'N/A' ?>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="dropdown">
                                    <button
                                        type="button"
                                        class="btn btn-default btn-sm dropdown-toggle btn-3-dots"
                                        id="actionsDropdown<?= $benefit->id ?>"
                                        data-bs-toggle="dropdown"
                                        aria-expanded="false"></button>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="actionsDropdown<?= $benefit->id ?>">
                                        <li>
                                            <a
                                                class="dropdown-item"
                                                href="<?= $adminLink . 'show/' . (! empty($benefit->hash_id ?? '') ? ($benefit->hash_id ?? '') : ($benefit->id ?? '')) ?>"
                                                hx-get="<?= $adminLink . 'show/' . (! empty($benefit->hash_id ?? '') ? ($benefit->hash_id ?? '') : ($benefit->id ?? '')) ?>"
                                                hx-target="#modals-container"
                                                hx-trigger="click"
                                                hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                            >
                                                <i data-lucide="eye" class="me-2" style="width: 16px; height: 16px;"></i><?= lang('Benefits.view') ?>
                                            </a>
                                        </li>
                                        <?php if (auth()->user()->can('payroll.edit')): ?>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a
                                                    class="dropdown-item"
                                                    href="<?= $adminLink . 'edit/' . (! empty($benefit->hash_id ?? '') ? ($benefit->hash_id ?? '') : ($benefit->id ?? '')) ?>"
                                                    hx-get="<?= $adminLink . 'edit/' . (! empty($benefit->hash_id ?? '') ? ($benefit->hash_id ?? '') : ($benefit->id ?? '')) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                                >
                                                    <i data-lucide="pencil" class="me-2" style="width: 16px; height: 16px;"></i><?= lang('Benefits.edit') ?>
                                                </a>
                                            </li>
                                        <?php endif ?>
                                        <?php if (auth()->user()->can('benefits.delete')): ?>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a
                                                    class="dropdown-item text-danger"
                                                    href="<?= $adminLink . 'delete-modal/' . (! empty($benefit->hash_id ?? '') ? ($benefit->hash_id ?? '') : ($benefit->id ?? '')) ?>"
                                                    hx-get="<?= $adminLink . 'delete-modal/' . (! empty($benefit->hash_id ?? '') ? ($benefit->hash_id ?? '') : ($benefit->id ?? '')) ?>"
                                                    hx-target="#modals-container"
                                                    hx-trigger="click"
                                                    hx-swap="innerHTML"
                                                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop"
                                                >
                                                    <i data-lucide="trash-2" class="me-2" style="width: 16px; height: 16px;"></i><?= lang('Benefits.delete') ?>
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
    if (window.lucide) {
        lucide.createIcons();
    }

    $(document).ready(function() {
        const table = $('#benefits-table');
        const hasData = table.find('tbody tr:not(:has(td[colspan]))').length > 0;

        if (hasData) {
            const benefitsTable = table.DataTable({
                "searching": true,
                "dom": 'lrtip',
                "responsive": true,
                "autoWidth": false,
                "pageLength": 10,
                "language": {
                    "emptyTable": "No benefits found",
                    "zeroRecords": "No matching benefits found"
                },
                "columnDefs": [
                    {"orderable": false, "targets": -1}
                ]
            });

            const filterToggleButton = $('#filter-toggle-button');
            const filterPanel = $('#filter-panel');
            const clearButton = $('#clear-filters-button');

            $('#search-filter').on('keyup', function() {
                benefitsTable.search(this.value).draw();
            });

            filterToggleButton.on('click', function(event) {
                event.stopPropagation();
                filterPanel.toggleClass('d-none');
            });

            clearButton.on('click', function() {
                $('#search-filter').val('');
                $('#status-filter').val('');
                benefitsTable.search('').draw();
                benefitsTable.columns().search('').draw();
                filterPanel.addClass('d-none');
            });

            $(window).on('click', function(event) {
                const isClickInsidePanel = filterPanel.is(event.target) || filterPanel.has(event.target).length > 0;
                const isClickOnToggleButton = filterToggleButton.is(event.target) || filterToggleButton.has(event.target).length > 0;
                if (!filterPanel.hasClass('d-none') && !isClickInsidePanel && !isClickOnToggleButton) {
                    filterPanel.addClass('d-none');
                }
            });

            $('#status-filter').on('change', function() {
                benefitsTable.column(1).search(this.value).draw();
            });
        } else {
            table.addClass('no-datatables');
        }
    });
</script>

<?php $this->endSection() ?>
