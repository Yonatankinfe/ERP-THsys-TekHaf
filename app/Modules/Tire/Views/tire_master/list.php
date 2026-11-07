<?php $this->extend('master') ?>

<?php $this->section('styles') ?>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-master.css') ?></style>
<?php $this->endSection() ?>

<?php $this->section('main') ?>
<?php
$filters = $filters ?? [];
$summary = $summary ?? ['total' => 0, 'in_stock' => 0, 'installed' => 0, 'under_repair' => 0];
$statusTone = static fn (string $status): string => match ($status) {
    'IN_STOCK', 'USABLE_STORE' => 'green',
    'ISSUED', 'INSTALLED' => 'blue',
    'UNDER_REPAIR', 'DRAFT' => 'amber',
    'SCRAP', 'LOST' => 'red',
    default => 'gray',
};
$conditionTone = static fn (string $condition): string => match ($condition) {
    'NEW' => 'green', 'USED_USABLE' => 'blue', 'REPAIRABLE' => 'amber', 'SCRAP' => 'red', default => 'gray',
};
$conditionLabels = [
    'NEW' => lang('Tire.conditionNew'),
    'USED_USABLE' => lang('Tire.conditionUsed'),
    'REPAIRABLE' => lang('Tire.conditionRepairable'),
    'SCRAP' => lang('Tire.conditionScrap'),
];
$statusLabels = [
    'DRAFT' => lang('Tire.statusDraft'),
    'IN_STOCK' => lang('Tire.statusInStock'),
    'ISSUED' => lang('Tire.statusIssued'),
    'INSTALLED' => lang('Tire.statusInstalled'),
    'UNDER_REPAIR' => lang('Tire.statusUnderRepair'),
    'USABLE_STORE' => lang('Tire.statusUsableStore'),
    'SCRAP' => lang('Tire.statusScrap'),
    'LOST' => lang('Tire.statusLost'),
];
$conditionLabel = static fn (string $condition): string => $conditionLabels[$condition] ?? ucwords(strtolower(str_replace('_', ' ', $condition)));
$statusLabel = static fn (string $status): string => $statusLabels[$status] ?? ucwords(strtolower(str_replace('_', ' ', $status)));
$advancedKeys = ['brand_id', 'tire_type_id', 'item_id', 'warehouse_id', 'supplier_id', 'received_from', 'received_to', 'long_storage_only', 'show_archived'];
$advancedOpen = count(array_filter($advancedKeys, static fn (string $key): bool => (string) ($filters[$key] ?? '') !== '')) > 0;
?>

<div class="tm-master">
    <x-page-head>
        <div class="tm-page-header">
            <div>
                <h2><?= esc(lang('Tire.tireMasterHeading')) ?></h2>
                <p><?= esc(lang('Tire.tireMasterIntro')) ?></p>
            </div>
            <?php if ($canCreate): ?><div class="tm-page-actions"><a class="btn btn-primary px-4" href="<?= url_to('tire-master-new') ?>"><i class="fas fa-plus" aria-hidden="true"></i> <?= esc(lang('Tire.registerTire')) ?></a></div><?php endif; ?>
        </div>
    </x-page-head>

    <?php if ($message = session()->getFlashdata('message')): ?><div class="tm-flash" role="status"><i class="fas fa-check-circle me-2" aria-hidden="true"></i><?= esc($message) ?></div><?php endif; ?>
    <?php if ($error = session()->getFlashdata('error')): ?><div class="tm-flash error" role="alert"><i class="fas fa-exclamation-circle me-2" aria-hidden="true"></i><?= esc($error) ?></div><?php endif; ?>

    <section class="row g-3 tm-metrics" aria-label="<?= esc(lang('Tire.tireInventorySummary')) ?>">
        <?php foreach ([
            [lang('Tire.activeTireRecords'), $summary['total']],
            [lang('Tire.inStockUsable'), $summary['in_stock']],
            [lang('Tire.installed'), $summary['installed']],
            [lang('Tire.underRepair'), $summary['under_repair']],
        ] as [$label, $value]): ?>
            <div class="col-6 col-xl-3"><article class="tm-metric"><div><div class="tm-metric-label"><?= esc($label) ?></div><div class="tm-metric-value"><?= number_format((int) $value) ?></div></div></article></div>
        <?php endforeach; ?>
    </section>

    <div class="tm-results-grid">
        <section class="tm-surface" aria-labelledby="tire-list-title">
            <div class="tm-list-head">
                <span class="tm-list-title" id="tire-list-title"><?= esc(lang('Tire.tireRecords')) ?></span>
                <span class="tm-list-count"><span id="tire-record-count"><?= number_format($total) ?></span> <?= esc(lang('Tire.matchingRecords')) ?></span>
            </div>
            <form method="get" action="<?= url_to('tire-master-list') ?>" class="tm-toolbar" id="tire-master-filters">
                <label class="tm-search" for="tire-search"><i class="fas fa-search" aria-hidden="true"></i><input type="search" id="tire-search" name="search" value="<?= esc($filters['search'] ?? '') ?>" placeholder="<?= esc(lang('Tire.searchTires')) ?>" aria-label="<?= esc(lang('Tire.searchTires')) ?>"></label>
                <select class="form-select tm-filter" name="lifecycle_status" aria-label="<?= esc(lang('Tire.lifecycleStatus')) ?>"><option value=""><?= esc(lang('Tire.allStatuses')) ?></option><?php foreach ($statuses as $status): ?><option value="<?= esc($status) ?>" <?= ($filters['lifecycle_status'] ?? '') === $status ? 'selected' : '' ?>><?= esc($statusLabel($status)) ?></option><?php endforeach; ?></select>
                <select class="form-select tm-filter" name="condition_status" aria-label="<?= esc(lang('Tire.tireCondition')) ?>"><option value=""><?= esc(lang('Tire.allConditions')) ?></option><?php foreach ($conditions as $condition): ?><option value="<?= esc($condition) ?>" <?= ($filters['condition_status'] ?? '') === $condition ? 'selected' : '' ?>><?= esc($conditionLabel($condition)) ?></option><?php endforeach; ?></select>
                <button class="btn btn-primary rounded-pill px-3" type="submit"><?= esc(lang('Tire.filter')) ?></button>
                <details class="tm-toolbar-details" <?= $advancedOpen ? 'open' : '' ?>>
                    <summary><i class="fas fa-sliders-h" aria-hidden="true"></i> <?= esc(lang('Tire.moreFilters')) ?></summary>
                    <div class="tm-advanced-grid">
                        <label class="tm-filter-label"><?= esc(lang('Tire.brand')) ?><select class="form-select" name="brand_id"><option value=""><?= esc(lang('Tire.allBrands')) ?></option><?php foreach ($brands as $brand): ?><option value="<?= (int) $brand->id ?>" <?= (string) ($filters['brand_id'] ?? '') === (string) $brand->id ? 'selected' : '' ?>><?= esc($brand->brand_name) ?></option><?php endforeach; ?></select></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.specification')) ?><select class="form-select" name="tire_type_id"><option value=""><?= esc(lang('Tire.allSpecifications')) ?></option><?php foreach ($tireTypes as $type): ?><option value="<?= (int) $type->id ?>" <?= (string) ($filters['tire_type_id'] ?? '') === (string) $type->id ? 'selected' : '' ?>><?= esc($type->brand_name . ' · ' . $type->tire_size . ' · ' . $type->ply_rating . ' PR') ?></option><?php endforeach; ?></select></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.item')) ?><select class="form-select" name="item_id"><option value=""><?= esc(lang('Tire.allItems')) ?></option><?php foreach ($items as $item): ?><option value="<?= (int) $item->id ?>" <?= (string) ($filters['item_id'] ?? '') === (string) $item->id ? 'selected' : '' ?>><?= esc($item->code . ' · ' . $item->title) ?></option><?php endforeach; ?></select></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.storeLocation')) ?><select class="form-select" name="warehouse_id"><option value=""><?= esc(lang('Tire.allLocations')) ?></option><?php foreach ($locations as $location): ?><option value="<?= (int) $location->id ?>" <?= (string) ($filters['warehouse_id'] ?? '') === (string) $location->id ? 'selected' : '' ?>><?= esc(trim(($location->warehouse_name ?? '') . ' · ' . $location->name, ' ·')) ?></option><?php endforeach; ?></select></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.supplier')) ?><select class="form-select" name="supplier_id"><option value=""><?= esc(lang('Tire.allSuppliers')) ?></option><?php foreach ($suppliers as $supplier): ?><option value="<?= (int) $supplier->id ?>" <?= (string) ($filters['supplier_id'] ?? '') === (string) $supplier->id ? 'selected' : '' ?>><?= esc($supplier->name) ?></option><?php endforeach; ?></select></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.receivedFrom')) ?><input class="form-control" type="date" name="received_from" value="<?= esc($filters['received_from'] ?? '') ?>"></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.receivedTo')) ?><input class="form-control" type="date" name="received_to" value="<?= esc($filters['received_to'] ?? '') ?>"></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.storageAge')) ?><select class="form-select" name="long_storage_only"><option value=""><?= esc(lang('Tire.anyDuration')) ?></option><option value="1" <?= ($filters['long_storage_only'] ?? '') === '1' ? 'selected' : '' ?>><?= esc(lang('Tire.longStoredOnly')) ?></option></select></label>
                    </div>
                    <div class="tm-toolbar-actions">
                        <label class="form-check-label me-auto"><input class="form-check-input me-1" type="checkbox" value="1" name="show_archived" <?= ($filters['show_archived'] ?? '') === '1' ? 'checked' : '' ?>> <?= esc(lang('Tire.includeInactiveDeleted')) ?></label>
                        <a class="btn btn-light" href="<?= url_to('tire-master-list') ?>"><?= esc(lang('Tire.clearSearch')) ?></a>
                        <button class="btn btn-primary" type="submit"><?= esc(lang('Tire.applyAdvancedFilters')) ?></button>
                    </div>
                </details>
            </form>

            <?php if ($records === []): ?>
                <div class="tm-surface-empty"><i class="fas fa-search" aria-hidden="true"></i><?= esc(lang('Tire.noTiresFound')) ?></div>
            <?php else: ?>
                <div class="tm-table-wrap">
                    <table class="table align-middle tm-table" id="tire-master-table" dir="ltr">
                        <thead><tr><th><?= esc(lang('Tire.serialNumberColumn')) ?></th><th><?= esc(lang('Tire.specification')) ?></th><th><?= esc(lang('Tire.conditionStatusColumn')) ?></th><th><?= esc(lang('Tire.storeLocation')) ?></th><th><?= esc(lang('Tire.received')) ?></th><th class="text-end"><?= esc(lang('Tire.actions')) ?></th></tr></thead>
                        <tbody>
                        <?php foreach ($records as $tire): ?>
                            <?php
                            $isDeleted = $tire->deleted_at !== null;
                            $condition = $conditionLabel($tire->condition_status);
                            $lifecycle = $statusLabel($tire->lifecycle_status);
                            $specification = trim(($tire->tire_size ?? '—') . ' · ' . ($tire->ply_rating ?? '—') . ' PR · ' . ($tire->pattern ?? ''), ' ·');
                            $storeLocation = trim(($tire->warehouse_name ?? '') . ' · ' . ($tire->warehouse_location_name ?? ''), ' ·') ?: lang('Tire.noLocation');
                            ?>
                            <tr>
                                <td><a href="<?= $isDeleted ? '#' : url_to('tire-master-show', $tire->hash_id) ?>" data-tire-link><?= esc($tire->serial_no) ?></a><span class="tm-cell-sub"><?= esc($tire->barcode ? lang('Tire.barcode') . ' ' . $tire->barcode : lang('Tire.noBarcode')) ?></span></td>
                                <td><?= esc($tire->brand_name ?? '—') ?><span class="tm-cell-sub"><?= esc($specification) ?></span><span class="visually-hidden"><?= esc(trim(($tire->item_code ?? '') . ' · ' . ($tire->item_title ?? ''), ' ·')) ?></span></td>
                                <td class="tm-row-status"><span class="tm-status-badge <?= esc($conditionTone($tire->condition_status)) ?>"><?= esc($condition) ?></span><span class="tm-cell-sub"><span class="tm-status-badge <?= esc($statusTone($tire->lifecycle_status)) ?>"><?= esc($lifecycle) ?></span></span></td>
                                <td><?= esc($storeLocation) ?></td>
                                <td><?= esc($tire->received_date ?: '—') ?><?php if ($tire->long_storage_flag): ?><span class="tm-cell-sub"><?= esc(lang('Tire.longStored')) ?></span><?php endif; ?></td>
                                <td class="text-end text-nowrap align-middle">
                                    <?php if (! $isDeleted): ?>
                                        <div class="dropdown">
                                            <button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots" data-bs-toggle="dropdown" data-bs-strategy="fixed" data-bs-boundary="viewport" data-bs-popper-config='{"strategy":"fixed"}' aria-expanded="false" aria-haspopup="true" title="<?= esc(lang('Tire.tireActions')) ?>" aria-label="<?= esc(lang('Tire.tireActions')) ?>: <?= esc($tire->serial_no) ?>"></button>
                                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                                <li><a class="dropdown-item" href="<?= url_to('tire-master-show', $tire->hash_id) ?>"><?= esc(lang('Tire.view')) ?></a></li>
                                                <?php if ($canEdit): ?>
                                                    <li><hr class="dropdown-divider mx-2"></li>
                                                    <li><a class="dropdown-item" href="<?= url_to('tire-master-edit', $tire->hash_id) ?>"><?= esc(lang('Tire.edit')) ?></a></li>
                                                <?php endif; ?>
                                                <?php if ($canEdit && $tire->is_active): ?>
                                                    <li><hr class="dropdown-divider mx-2"></li>
                                                    <li><?= form_open(url_to('tire-master-deactivate', $tire->hash_id), ['class' => 'm-0', 'onsubmit' => "return confirm('" . lang('Tire.deactivateThisTireConfirmation') . "')"]) ?><?= csrf_field() ?><button class="dropdown-item" type="submit"><?= esc(lang('Tire.deactivate')) ?></button><?= form_close() ?></li>
                                                <?php endif; ?>
                                                <?php if ($canDelete): ?>
                                                    <li><hr class="dropdown-divider mx-2"></li>
                                                    <li><?= form_open(url_to('tire-master-delete', $tire->hash_id), ['class' => 'm-0', 'onsubmit' => "return confirm('" . lang('Tire.removeTireConfirmation') . "')"]) ?><?= csrf_field() ?><button class="dropdown-item text-danger" type="submit"><?= esc(lang('Tire.remove')) ?></button><?= form_close() ?></li>
                                                <?php endif; ?>
                                            </ul>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>

    </div>
</div>
<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
(() => {
    const table = $('#tire-master-table');
    if (!table.length || typeof $.fn.DataTable === 'undefined' || $.fn.DataTable.isDataTable(table[0])) return;

    const dataTable = table.DataTable({
        paging: true,
        searching: true,
        info: true,
        dom: 'lrtip',
        order: [],
        autoWidth: false,
        pageLength: 25,
        lengthMenu: [10, 25, 50, 100],
        language: {
            lengthMenu: <?= json_encode(lang('Tire.dataTableLengthMenu'), JSON_THROW_ON_ERROR) ?>,
            info: <?= json_encode(lang('Tire.dataTableInfo'), JSON_THROW_ON_ERROR) ?>,
            infoEmpty: <?= json_encode(lang('Tire.dataTableInfoEmpty'), JSON_THROW_ON_ERROR) ?>,
            infoFiltered: <?= json_encode(lang('Tire.dataTableInfoFiltered'), JSON_THROW_ON_ERROR) ?>,
            zeroRecords: <?= json_encode(lang('Tire.dataTableZeroRecords'), JSON_THROW_ON_ERROR) ?>,
            emptyTable: <?= json_encode(lang('Tire.dataTableEmptyTable'), JSON_THROW_ON_ERROR) ?>,
            processing: <?= json_encode(lang('Tire.dataTableProcessing'), JSON_THROW_ON_ERROR) ?>,
            paginate: {
                previous: <?= json_encode(lang('Tire.dataTablePrevious'), JSON_THROW_ON_ERROR) ?>,
                next: <?= json_encode(lang('Tire.dataTableNext'), JSON_THROW_ON_ERROR) ?>,
            },
        },
        columnDefs: [{ orderable: false, searchable: false, targets: [5] }],
        drawCallback() {
            if (window.htmx) htmx.process(this.api().table().body());
            const info = this.api().page.info();
            const count = document.getElementById('tire-record-count');
            if (count) count.textContent = new Intl.NumberFormat().format(info.recordsDisplay);
        },
    });

    const search = document.getElementById('tire-search');
    if (search) {
        $(search).off('input.tireMaster').on('input.tireMaster', function () {
            dataTable.search(this.value).draw();
        });
        if (search.value) dataTable.search(search.value).draw();
    }
})();
</script>
<?php $this->endSection() ?>
