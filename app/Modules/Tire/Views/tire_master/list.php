<?php $this->extend('master') ?>

<?php $this->section('styles') ?>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-master.css') ?></style>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-assignment.css') ?></style>
<?php $this->endSection() ?>

<?php $this->section('main') ?>
<?php
$filters = $filters ?? [];
$summary = $summary ?? ['total' => 0, 'in_stock' => 0, 'installed' => 0, 'under_repair' => 0];
$conditionLabels = [
    'NEW' => lang('Tire.conditionNew'),
    'USED_USABLE' => lang('Tire.conditionUsed'),
    'REPAIRABLE' => lang('Tire.conditionRepairable'),
    'SCRAP' => lang('Tire.conditionScrap'),
];
$conditionLabel = static fn (string $condition): string => $conditionLabels[$condition] ?? ucwords(strtolower(str_replace('_', ' ', $condition)));
$statusLabels = [
    'DRAFT' => lang('Tire.statusDraft'),
    'AVAILABLE' => lang('Tire.statusAvailable'),
    'IN_USE' => lang('Tire.statusInUse'),
    'IN_STOCK' => lang('Tire.statusInStock'),
    'ISSUED' => lang('Tire.statusIssued'),
    'INSTALLED' => lang('Tire.statusInstalled'),
    'UNDER_REPAIR' => lang('Tire.statusUnderRepair'),
    'USABLE_STORE' => lang('Tire.statusUsableStore'),
    'SCRAP' => lang('Tire.statusScrap'),
    'LOST' => lang('Tire.statusLost'),
];
$statusLabel = static fn (string $status): string => $statusLabels[$status] ?? ucwords(strtolower(str_replace('_', ' ', $status)));
$advancedKeys = ['brand_id', 'tire_type_id', 'item_id', 'warehouse_id', 'supplier_id', 'current_vehicle_id', 'current_position_id', 'received_from', 'received_to', 'created_from', 'created_to', 'long_storage_only', 'show_archived'];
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
                <button class="btn btn-light border d-flex align-items-center px-4 rounded-pill" type="submit"><i class="fas fa-sliders-h me-2" aria-hidden="true"></i><?= esc(lang('Tire.filter')) ?></button>
                <details class="tm-toolbar-details" <?= $advancedOpen ? 'open' : '' ?>>
                    <summary><i class="fas fa-sliders-h" aria-hidden="true"></i> <?= esc(lang('Tire.moreFilters')) ?></summary>
                    <div class="tm-advanced-grid">
                        <label class="tm-filter-label"><?= esc(lang('Tire.brand')) ?><select class="form-select" name="brand_id"><option value=""><?= esc(lang('Tire.allBrands')) ?></option><?php foreach ($brands as $brand): ?><option value="<?= (int) $brand->id ?>" <?= (string) ($filters['brand_id'] ?? '') === (string) $brand->id ? 'selected' : '' ?>><?= esc($brand->brand_name) ?></option><?php endforeach; ?></select></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.specification')) ?><select class="form-select" name="tire_type_id"><option value=""><?= esc(lang('Tire.allSpecifications')) ?></option><?php foreach ($tireTypes as $type): ?><option value="<?= (int) $type->id ?>" <?= (string) ($filters['tire_type_id'] ?? '') === (string) $type->id ? 'selected' : '' ?>><?= esc($type->brand_name . ' · ' . $type->tire_size . ' · ' . $type->ply_rating . ' PR') ?></option><?php endforeach; ?></select></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.item')) ?><select class="form-select" name="item_id"><option value=""><?= esc(lang('Tire.allItems')) ?></option><?php foreach ($items as $item): ?><option value="<?= (int) $item->id ?>" <?= (string) ($filters['item_id'] ?? '') === (string) $item->id ? 'selected' : '' ?>><?= esc($item->code . ' · ' . $item->title) ?></option><?php endforeach; ?></select></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.storeLocation')) ?><select class="form-select" name="warehouse_id"><option value=""><?= esc(lang('Tire.allLocations')) ?></option><?php foreach ($locations as $location): ?><option value="<?= (int) $location->id ?>" <?= (string) ($filters['warehouse_id'] ?? '') === (string) $location->id ? 'selected' : '' ?>><?= esc(trim(($location->warehouse_name ?? '') . ' · ' . $location->name, ' ·')) ?></option><?php endforeach; ?></select></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.supplier')) ?><select class="form-select" name="supplier_id"><option value=""><?= esc(lang('Tire.allSuppliers')) ?></option><?php foreach ($suppliers as $supplier): ?><option value="<?= (int) $supplier->id ?>" <?= (string) ($filters['supplier_id'] ?? '') === (string) $supplier->id ? 'selected' : '' ?>><?= esc($supplier->name) ?></option><?php endforeach; ?></select></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.vehicle')) ?><select class="form-select" name="current_vehicle_id"><option value=""><?= esc(lang('Tire.allVehicles')) ?></option><?php foreach ($vehicles as $vehicle): ?><option value="<?= (int) $vehicle->id ?>" <?= (string) ($filters['current_vehicle_id'] ?? '') === (string) $vehicle->id ? 'selected' : '' ?>><?= esc($vehicle->plate_number . ' · ' . ucfirst($vehicle->vehicle_type ?? '')) ?></option><?php endforeach; ?></select></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.position')) ?><select class="form-select" name="current_position_id"><option value=""><?= esc(lang('Tire.allPositions')) ?></option><?php foreach ($positions as $position): ?><option value="<?= (int) $position->id ?>" <?= (string) ($filters['current_position_id'] ?? '') === (string) $position->id ? 'selected' : '' ?>><?= esc(ucfirst($position->asset_type) . ' · ' . $position->position_code) ?></option><?php endforeach; ?></select></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.receivedFrom')) ?><input class="form-control" type="date" name="received_from" value="<?= esc($filters['received_from'] ?? '') ?>"></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.receivedTo')) ?><input class="form-control" type="date" name="received_to" value="<?= esc($filters['received_to'] ?? '') ?>"></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.createdFrom')) ?><input class="form-control" type="date" name="created_from" value="<?= esc($filters['created_from'] ?? '') ?>"></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.createdTo')) ?><input class="form-control" type="date" name="created_to" value="<?= esc($filters['created_to'] ?? '') ?>"></label>
                        <label class="tm-filter-label"><?= esc(lang('Tire.storageAge')) ?><select class="form-select" name="long_storage_only"><option value=""><?= esc(lang('Tire.anyDuration')) ?></option><option value="1" <?= ($filters['long_storage_only'] ?? '') === '1' ? 'selected' : '' ?>><?= esc(lang('Tire.longStoredOnly')) ?></option></select></label>
                    </div>
                    <div class="tm-toolbar-actions">
                        <label class="form-check-label me-auto"><input class="form-check-input me-1" type="checkbox" value="1" name="show_archived" <?= ($filters['show_archived'] ?? '') === '1' ? 'checked' : '' ?>> <?= esc(lang('Tire.includeInactiveDeleted')) ?></label>
                        <a class="btn btn-light" href="<?= url_to('tire-master-list') ?>" data-tire-master-clear><?= esc(lang('Tire.clearSearch')) ?></a>
                        <button class="btn btn-primary" type="submit"><?= esc(lang('Tire.applyAdvancedFilters')) ?></button>
                    </div>
                </details>
            </form>

            <div class="tm-table-wrap" id="tire-master-results">
                <div class="tm-table-skeleton" id="tire-master-table-skeleton" aria-hidden="true" hidden><?php for ($skeletonRow = 0; $skeletonRow < 6; $skeletonRow++): ?><div class="tm-skeleton-row"><?php for ($skeletonCell = 0; $skeletonCell < 8; $skeletonCell++): ?><span></span><?php endfor; ?></div><?php endfor; ?></div>
                <div id="tire-master-results-content" aria-live="polite"><?= view(\App\Modules\Tire\Constants\TireViews::TIRE_MASTER_RESULTS, ['records' => $records, 'total' => $total, 'canEdit' => $canEdit]) ?></div>
            </div>
        </section>

    </div>
</div>
<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
(() => {
    const form = document.getElementById('tire-master-filters');
    const results = document.getElementById('tire-master-results-content');
    const skeleton = document.getElementById('tire-master-table-skeleton');
    const count = document.getElementById('tire-record-count');
    const search = document.getElementById('tire-search');
    let dataTable = null;
    let searchTimer = null;
    let requestController = null;

    const showSkeleton = () => {
        if (skeleton) skeleton.hidden = false;
        if (results) results.hidden = true;
    };
    const hideSkeleton = () => {
        if (skeleton) skeleton.hidden = true;
        if (results) results.hidden = false;
    };

    const initializeTable = () => {
        const table = document.getElementById('tire-master-table');
        if (!table || typeof $.fn.DataTable === 'undefined') {
            dataTable = null;
            return;
        }

        dataTable = $(table).DataTable({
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
            columnDefs: [{ orderable: false, searchable: false, targets: [7] }],
            drawCallback() {
                if (window.htmx) htmx.process(this.api().table().body());
                const info = this.api().page.info();
                if (count) count.textContent = new Intl.NumberFormat().format(info.recordsDisplay);
            },
        });
        if (search?.value) dataTable.search(search.value).draw();
    };

    if (search) {
        $(search).off('input.tireMaster').on('input.tireMaster', function () {
            const query = this.value;
            showSkeleton();
            window.clearTimeout(searchTimer);
            searchTimer = window.setTimeout(() => {
                dataTable?.search(query).draw();
                hideSkeleton();
                dataTable?.columns.adjust();
            }, 140);
        });
    }

    const makeFilterUrl = () => {
        const params = new URLSearchParams();
        if (form) {
            new FormData(form).forEach((value, key) => {
                const normalized = String(value).trim();
                if (normalized !== '') params.append(key, normalized);
            });
        }
        const query = params.toString();
        return query ? `${form.action}?${query}` : form.action;
    };

    const loadFilteredResults = async (updateHistory = true, url = makeFilterUrl()) => {
        if (!results) return;
        window.clearTimeout(searchTimer);
        requestController?.abort();
        requestController = new AbortController();
        showSkeleton();

        try {
            const response = await fetch(url, {
                method: 'GET',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
                signal: requestController.signal,
            });
            if (!response.ok) throw new Error(`Tire list request failed (${response.status})`);
            const html = await response.text();

            if (dataTable) {
                dataTable.destroy(false);
                dataTable = null;
            }
            results.innerHTML = html;
            results.hidden = false;
            skeleton.hidden = true;
            const fragment = results.querySelector('[data-tire-total]');
            if (count && fragment) count.textContent = new Intl.NumberFormat().format(Number(fragment.dataset.tireTotal || 0));
            if (updateHistory) history.pushState({ tireMasterFilters: true }, '', url);
            if (window.htmx) htmx.process(results);
            initializeTable();
        } catch (error) {
            if (error.name !== 'AbortError') {
                hideSkeleton();
                console.error(error);
            }
        }
    };

    form?.addEventListener('submit', (event) => {
        event.preventDefault();
        loadFilteredResults();
    });
    document.querySelector('[data-tire-master-clear]')?.addEventListener('click', (event) => {
        event.preventDefault();
        form?.querySelectorAll('input, select').forEach((element) => {
            if (element.type === 'checkbox') element.checked = false;
            else element.value = '';
        });
        dataTable?.search('').draw();
        loadFilteredResults(true, form.action);
    });

    window.addEventListener('popstate', () => {
        const params = new URLSearchParams(window.location.search);
        if (form) {
            Array.from(form.elements).forEach((element) => {
                if (!element.name) return;
                if (element.type === 'checkbox') element.checked = params.get(element.name) === element.value;
                else if (params.has(element.name)) element.value = params.get(element.name);
                else element.value = '';
            });
        }
        loadFilteredResults(false, window.location.pathname + window.location.search);
    });

    initializeTable();
})();
</script>
<script>
document.body.addEventListener('htmx:afterSwap', (event) => {
    if (event.detail?.target?.id !== 'modals-container') return;
    const modal = document.querySelector('#modals-container #modal');
    if (!modal) return;
    requestAnimationFrame(() => { modal.classList.add('show'); modal.setAttribute('aria-hidden', 'false'); document.querySelector('#modal-backdrop')?.classList.add('show'); });
});
function closeTireAssignmentModal() { document.querySelector('#modals-container #modal')?.classList.remove('show'); document.querySelector('#modal-backdrop')?.classList.remove('show'); setTimeout(() => { const target = document.getElementById('modals-container'); if (target) target.innerHTML = ''; }, 150); }
</script>
<div id="modals-container"></div>
<?php $this->endSection() ?>
