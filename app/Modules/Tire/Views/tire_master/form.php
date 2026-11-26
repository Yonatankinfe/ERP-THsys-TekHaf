<?php $this->extend('master') ?>

<?php $this->section('styles') ?>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-master.css') ?></style>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-assignment.css') ?></style>
<?php $this->endSection() ?>

<?php $this->section('main') ?>
<?php
$editing = $tire !== null;
$action = $editing ? url_to('tire-master-update', $tire->hash_id) : url_to('tire-master-store');
$initialTypeHash = old('tire_type_hash_id', $tire->type_hash_id ?? '');
$specificationsUrl = url_to('tire-policy-settings') . '?tab=specifications';
$itemsUrl = site_url(ADMIN_AREA . '/items');
$currentCondition = old('condition_status', $tire->condition_status ?? 'NEW');
if ($currentCondition === 'USED') {
    $currentCondition = 'USED_USABLE';
}
$conditionDefaultStatus = match ($currentCondition) {
    'USED_USABLE' => 'AVAILABLE',
    'REPAIRABLE' => 'UNDER_REPAIR',
    'SCRAP' => 'SCRAP',
    default => 'AVAILABLE',
};
$currentStatus = old('lifecycle_status', $tire->lifecycle_status ?? $conditionDefaultStatus);
$currentSource = old('source_type', $tire->source_type ?? ($editing ? 'OPENING' : ''));
$selectedSupplierId = (string) old('supplier_id', $tire->supplier_id ?? '');
$selectedLocationId = (string) old('warehouse_location_id', $tire->warehouse_location_id ?? '');
$selectedVehicleId = (string) old('current_vehicle_id', $tire->current_vehicle_id ?? '');
$notSelectedLabel = lang('Tire.notSelected');
$selectedLocationLabel = $notSelectedLabel;
$selectedSupplierOption = null;
$selectedLocationOption = null;
$supplierAddressFor = static fn (object $supplier): string => trim(implode(', ', array_filter([
    trim((string) ($supplier->address ?? '')),
    trim((string) ($supplier->city ?? '')),
])));
$conditionLabels = [
    'NEW' => lang('Tire.conditionNew'),
    'USED_USABLE' => lang('Tire.conditionUsed'),
    'REPAIRABLE' => lang('Tire.conditionRepairable'),
    'SCRAP' => lang('Tire.conditionScrap'),
];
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
$sourceLabels = [
    'OPENING' => lang('Tire.sourceOpening'),
    'PURCHASE' => lang('Tire.sourcePurchase'),
    'RETURN' => lang('Tire.sourceReturn'),
    'TRANSFER' => lang('Tire.sourceTransfer'),
    'CANNIBALIZATION' => lang('Tire.sourceCannibalization'),
    'EXISTING_VEHICLE' => lang('Tire.sourceExistingVehicle'),
    'OTHER' => lang('Tire.sourceOther'),
];
foreach ($suppliers as $supplierOption) {
    if ((string) $supplierOption->id === $selectedSupplierId && $selectedSupplierId !== '') {
        $selectedSupplierOption = $supplierOption;
        break;
    }
}
foreach ($locations as $locationOption) {
    if ((string) $locationOption->id === $selectedLocationId && $selectedLocationId !== '') {
        $selectedLocationOption = $locationOption;
        $selectedLocationLabel = trim(($locationOption->warehouse_name ?? '') . ' · ' . $locationOption->name, ' ·');
        break;
    }
}
$selectedSupplierAddress = $selectedSupplierOption === null ? '—' : ($supplierAddressFor($selectedSupplierOption) ?: '—');
$selectedLocationWarehouse = trim((string) ($selectedLocationOption->warehouse_name ?? '')) ?: '—';
$selectedLocationZone = trim((string) ($selectedLocationOption->zone_identifier ?? '')) ?: '—';
$selectedLocationType = trim((string) ($selectedLocationOption->location_type ?? '')) ?: '—';
$selectedLocationCapacity = isset($selectedLocationOption->capacity) && $selectedLocationOption->capacity !== ''
    ? (string) $selectedLocationOption->capacity
    : '—';
$selectedLocationOccupancy = isset($selectedLocationOption->current_occupancy) && $selectedLocationOption->current_occupancy !== ''
    ? (string) $selectedLocationOption->current_occupancy
    : '—';
$selectedSupplierCode = $selectedSupplierOption === null
    ? '—'
    : (string) ($selectedSupplierOption->supplier_code ?? $selectedSupplierOption->code ?? $selectedSupplierOption->id);
$selectedSupplierStatus = $selectedSupplierOption === null
    ? '—'
    : (isset($selectedSupplierOption->is_active)
        ? ((bool) $selectedSupplierOption->is_active ? lang('Tire.active') : lang('Tire.inactive'))
        : (string) ($selectedSupplierOption->status ?? '—'));
$selectedLocationStatus = $selectedLocationOption === null
    ? '—'
    : (isset($selectedLocationOption->is_active)
        ? ((bool) $selectedLocationOption->is_active ? lang('Tire.active') : lang('Tire.inactive'))
        : '—');
$remarksValue = old('remarks', $tire->remarks ?? '');
$activeValue = (string) old('is_active', $tire === null ? '1' : (string) (int) $tire->is_active);
$hasRemarks = trim((string) $remarksValue) !== '';
$hasAdvancedDetails = $hasRemarks || $activeValue !== '1';
$currentStatusLabel = $statusLabels[$currentStatus] ?? ucwords(strtolower(str_replace('_', ' ', $currentStatus)));
$currentStatusTone = match ($currentStatus) {
    'AVAILABLE', 'IN_STOCK', 'USABLE_STORE' => 'green',
    'IN_USE', 'ISSUED', 'INSTALLED' => 'blue',
    'UNDER_REPAIR', 'DRAFT' => 'amber',
    'SCRAP', 'LOST' => 'red',
    default => 'gray',
};
$availableTypeCount = count(array_filter($tireTypes, static fn ($type): bool => (bool) ($type->is_selectable ?? false)));
$statusesForForm = array_values(array_unique([
    ...$statuses,
    ...(in_array($currentStatus, \App\Modules\Tire\Constants\TireMasterValues::LEGACY_LIFECYCLE_STATUSES, true) ? [$currentStatus] : []),
]));
$currentAssignment = $currentAssignment ?? null;
$currentEmployeeCode = trim((string) ($currentAssignment->responsible_employee_code ?? $currentAssignment->employee_code ?? ''));
$currentEmployeeName = trim((string) ($currentAssignment->responsible_employee_name ?? $currentAssignment->employee_name ?? ''));
$currentEmployeeLabel = $currentAssignment !== null && $currentAssignment->employee_id === null
    ? lang('Tire.notRecorded')
    : implode(' — ', array_values(array_filter([$currentEmployeeCode, $currentEmployeeName], static fn (string $value): bool => $value !== '')));
$selectedEmployeeId = (string) old('employee_id', $currentAssignment->employee_id ?? '');
?>

<main class="tm-master tm-form-page">
    <x-page-head>
        <div class="row align-items-end">
            <div class="col">
                <a href="<?= url_to('tire-master-list') ?>" class="back">&larr; <?= esc(lang('Tire.tireMasterHeading')) ?></a>
                <h2 class="bsc-headline tm-page-title mb-0"><?= esc(lang($editing ? 'Tire.editTireRecord' : 'Tire.registerTire')) ?></h2>
                
            </div>
            <?php if ($editing): ?><div class="col-auto"><a class="btn btn-outline-primary rounded-pill" href="<?= url_to('tire-master-show', $tire->hash_id) ?>"><?= esc(lang('Tire.viewTire')) ?></a></div><?php endif; ?>
        </div>
    </x-page-head>

    <?php if ($errors = session()->getFlashdata('errors')): ?>
        <div class="tm-alert error"><strong class="d-block mb-1"><?= esc(lang('Tire.reviewFormErrors')) ?></strong><ul class="mb-0"><?php foreach ((array) $errors as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <?php if ($isLocked): ?>
        <div class="tm-alert info"><?= esc(lang('Tire.tireTransactionLock')) ?></div>
    <?php endif; ?>
    <?php if ($tire?->long_storage_flag): ?>
        <div class="tm-alert"><?= esc(lang('Tire.longStorageWarning')) ?></div>
    <?php endif; ?>
    <?php if ($tireTypes === [] && ! $editing): ?>
        <div class="tm-alert d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
            <div><div class="fw-semibold"><?= esc(lang('Tire.noLinkedTireSpecifications')) ?></div><div class="small mt-1"><?= esc(lang('Tire.linkItemForTireSpecification')) ?></div></div>
            <div class="d-flex flex-wrap gap-2"><a class="btn btn-sm btn-outline-primary rounded-pill" href="<?= $specificationsUrl ?>"><?= esc(lang('Tire.manageSpecifications')) ?></a><a class="btn btn-sm btn-outline-secondary rounded-pill" href="<?= $itemsUrl ?>"><?= esc(lang('Tire.openItemMaster')) ?></a></div>
        </div>
    <?php endif; ?>
    <?php if ($tireTypes !== [] && $availableTypeCount === 0 && ! $editing): ?>
        <div class="tm-alert d-flex flex-wrap align-items-center justify-content-between gap-2">
            <span><?= esc(lang('Tire.unavailableLinkedSpecifications')) ?></span>
            <a class="btn btn-sm btn-outline-primary rounded-pill" href="<?= $specificationsUrl ?>"><?= esc(lang('Tire.reviewSpecifications')) ?></a>
        </div>
    <?php endif; ?>

    <div id="tire-form-feedback" hidden></div>
    <div id="modals-container"></div>
    <?= form_open($action, [
        'id' => 'tire-master-form',
        'hx-post' => $action,
        'hx-target' => '#tire-form-feedback',
        'hx-swap' => 'innerHTML',
        'novalidate' => 'novalidate',
        'data-active-assignment' => $currentAssignment !== null ? '1' : '0',
    ]) ?>
    <?= csrf_field() ?>
    <div class="tm-form-layout">
        <div class="tm-form-main">
            <div class="tm-panel tm-panel--wide" id="tire-identification" tabindex="-1">
                <header class="tm-panel-head"><span class="tm-panel-icon"><i class="fas fa-barcode" aria-hidden="true"></i></span><h2 class="bsc-headline mb-0"><?= esc(lang('Tire.identificationSpecification')) ?></h2><span class="badge badge-subtle theme-primary rounded-pill ms-auto"><?= $availableTypeCount ?> <?= esc(lang('Tire.availableSpecifications')) ?></span></header>
                <div class="tm-panel-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="tmf-label-row">
                                <label class="form-label" for="serial-no"><?= esc(lang('Tire.serialNumber')) ?> <span class="tm-required-mark" aria-hidden="true">*</span></label>
                                <button type="button" class="tmf-info" data-bs-toggle="tooltip" data-bs-title="<?= esc(lang('Tire.serialNumberHelp')) ?>"><i class="fas fa-circle-info" aria-hidden="true"></i><span class="visually-hidden"><?= esc(lang('Tire.serialNumber')) ?></span></button>
                                <span class="tmf-counter" id="serial-count" aria-hidden="true">0/100</span>
                            </div>
                            <input class="form-control text-uppercase" id="serial-no" name="serial_no" value="<?= esc(old('serial_no', $tire->serial_no ?? '')) ?>" maxlength="100" aria-required="true" data-required="<?= esc(lang('Tire.serialNumber')) ?>" <?= $isLocked && ! $canCorrectSerial ? 'readonly' : '' ?> placeholder="<?= esc(lang('Tire.serialNumberExample')) ?>" autocomplete="off">
                        </div>
                        <div class="col-md-6">
                            <div class="tmf-label-row">
                                <label class="form-label" for="barcode"><?= esc(lang('Tire.barcode')) ?></label>
                                <button type="button" class="tmf-info" data-bs-toggle="tooltip" data-bs-title="<?= esc(lang('Tire.barcodeHelp')) ?>"><i class="fas fa-circle-info" aria-hidden="true"></i><span class="visually-hidden"><?= esc(lang('Tire.barcode')) ?></span></button>
                                <span class="tmf-counter" id="barcode-count" aria-hidden="true">0/100</span>
                            </div>
                            <div class="input-group"><span class="input-group-text bg-white"><i class="fas fa-barcode text-muted" aria-hidden="true"></i></span><input class="form-control text-uppercase" id="barcode" name="barcode" value="<?= esc(old('barcode', $tire->barcode ?? '')) ?>" maxlength="100" placeholder="<?= esc(lang('Tire.optional')) ?>" autocomplete="off"></div>
                        </div>
                    </div>
                    <div class="tm-type-selector mt-3">
                        <div class="tmf-label-row">
                            <label class="form-label" for="tire-type"><?= esc(lang('Tire.tireType')) ?> <span class="tm-required-mark" aria-hidden="true">*</span></label>
                            <button type="button" class="tmf-info" data-bs-toggle="tooltip" data-bs-title="<?= esc(lang('Tire.tireTypeHelp')) ?>"><i class="fas fa-circle-info" aria-hidden="true"></i><span class="visually-hidden"><?= esc(lang('Tire.tireType')) ?></span></button>
                        </div>
                        <select class="form-select" name="tire_type_hash_id" id="tire-type" aria-required="true" data-required="<?= esc(lang('Tire.tireType')) ?>" <?= $isLocked ? 'disabled' : '' ?>>
                            <option value=""><?= esc(lang($tireTypes === [] ? 'Tire.noLinkedSpecificationsOption' : 'Tire.chooseSpecification')) ?></option>
                            <?php foreach ($tireTypes as $type): ?>
                                <?php $typeSelectable = (bool) ($type->is_selectable ?? false); ?>
                                <option value="<?= esc($type->hash_id) ?>" <?= (string) $initialTypeHash === (string) $type->hash_id ? 'selected' : '' ?> <?= ! $typeSelectable && (string) $initialTypeHash !== (string) $type->hash_id ? 'disabled' : '' ?>
                                    data-item="<?= esc($type->item_code . ' · ' . $type->item_title) ?>"
                                    data-brand="<?= esc($type->brand_name) ?>"
                                    data-size="<?= esc($type->tire_size) ?>"
                                    data-ply="<?= esc($type->ply_rating . ' PR') ?>"
                                    data-pattern="<?= esc($type->pattern) ?>"
                                    data-tube="<?= esc(ucfirst($type->tube_type)) ?>"
                                    data-pressure="<?= esc($type->effective_standard_pressure === null ? '—' : number_format((float) $type->effective_standard_pressure, 2) . ' bar') ?>"
                                    data-expected="<?= esc(number_format((float) $type->expected_distance_km) . ' km') ?>"
                                    data-axles="<?= esc(ucwords(str_replace('_', ' ', implode(', ', array_map('trim', explode(',', (string) ($type->suitable_axle_types ?? '')))))) ) ?>"
                                    <?= ! $typeSelectable ? 'data-unavailable="' . esc($type->unavailable_reason ?? lang('Tire.unavailable')) . '"' : '' ?>>
                                    <?= esc(($type->brand_name ?? 'Unknown brand') . ' · ' . $type->tire_size . ' · ' . $type->ply_rating . ' PR · ' . $type->pattern) ?><?= ! $typeSelectable ? ' — ' . esc($type->unavailable_reason ?? lang('Tire.unavailable')) : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <div class="form-text tmf-type-hint"><i class="fas fa-keyboard me-1" aria-hidden="true"></i><?= esc(lang('Tire.searchSpecificationHint')) ?></div>
                    </div>
                </div>
            </div>
            <ul class="nav nav-pills tmf-form-tabs" id="tire-registration-tabs" role="tablist" aria-label="<?= esc(lang('Tire.tireRegistrationSections')) ?>">
                <li class="nav-item" role="presentation"><button class="nav-link active" id="tire-sourcing-tab" data-bs-toggle="tab" data-bs-target="#tire-sourcing-pane" type="button" role="tab" aria-controls="tire-sourcing-pane" aria-selected="true"><i class="fas fa-box-open" aria-hidden="true"></i><span><?= esc(lang('Tire.sourceAndReceipt')) ?></span></button></li>
                <li class="nav-item" role="presentation"><button class="nav-link" id="tire-condition-tab" data-bs-toggle="tab" data-bs-target="#tire-condition-pane" type="button" role="tab" aria-controls="tire-condition-pane" aria-selected="false"><i class="fas fa-clipboard-check" aria-hidden="true"></i><span><?= esc(lang('Tire.conditionAndStatus')) ?></span></button></li>
                <li class="nav-item" role="presentation"><button class="nav-link" id="tire-measurements-tab" data-bs-toggle="tab" data-bs-target="#tire-measurements-pane" type="button" role="tab" aria-controls="tire-measurements-pane" aria-selected="false"><i class="fas fa-ruler-combined" aria-hidden="true"></i><span><?= esc(lang('Tire.measurements')) ?></span></button></li>
            </ul>
            <div class="tab-content tmf-form-tab-content" id="tire-registration-tab-content">
                <div class="tab-pane active show" id="tire-sourcing-pane" role="tabpanel" aria-labelledby="tire-sourcing-tab" tabindex="0">
            <div class="tm-panel tm-panel--wide" id="tire-sourcing" tabindex="-1">
                <div class="tm-panel-body">
                    <div class="row g-3">
                        <div class="col-md-4"><label class="form-label" for="supplier-id"><?= esc(lang('Tire.supplier')) ?> <span class="tm-required-mark <?= $currentSource === 'PURCHASE' ? '' : 'd-none' ?>" id="supplier-required-mark" aria-hidden="true">*</span></label><select class="form-select" name="supplier_id" id="supplier-id" aria-required="<?= $currentSource === 'PURCHASE' ? 'true' : 'false' ?>" data-required="<?= esc(lang('Tire.supplier')) ?>"><option value=""><?= esc(lang('Tire.chooseSupplier')) ?></option><?php foreach ($suppliers as $supplier): ?><option value="<?= (int) $supplier->id ?>" <?= $selectedSupplierId === (string) $supplier->id ? 'selected' : '' ?> data-supplier-code="<?= esc($supplier->supplier_code ?? $supplier->code ?? $supplier->id) ?>" data-contact-person="<?= esc($supplier->contact_person ?? '') ?>" data-phone="<?= esc($supplier->phone ?? '') ?>" data-primary-email="<?= esc($supplier->primary_email ?? '') ?>" data-address="<?= esc($supplierAddressFor($supplier)) ?>" data-tin="<?= esc($supplier->tin ?? '') ?>" data-supplier-status="<?= esc(isset($supplier->is_active) ? ((bool) $supplier->is_active ? lang('Tire.active') : lang('Tire.inactive')) : ($supplier->status ?? '—')) ?>"><?= esc($supplier->name) ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-4"><label class="form-label" for="source-type"><?= esc(lang('Tire.source')) ?> <span class="tm-required-mark" aria-hidden="true">*</span></label><select class="form-select" name="source_type" id="source-type" aria-required="true" data-required="<?= esc(lang('Tire.source')) ?>"><option value=""><?= esc(lang('Tire.chooseSource')) ?></option><?php foreach ($sourceTypes as $sourceType): ?><option value="<?= esc($sourceType) ?>" <?= (string) $currentSource === $sourceType ? 'selected' : '' ?>><?= esc($sourceLabels[$sourceType] ?? ucfirst(strtolower($sourceType))) ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-4"><label class="form-label" for="source-reference"><?= esc(lang('Tire.reference')) ?></label><input class="form-control" id="source-reference" name="source_reference" value="<?= esc(old('source_reference', $tire->source_reference ?? '')) ?>" maxlength="120" placeholder="<?= esc(lang('Tire.referencePlaceholder')) ?>"></div>
                    </div>
                    <div class="row g-3 mt-1">
                        <div class="col-md-4"><label class="form-label" for="manufacture-date"><?= esc(lang('Tire.manufactureDate')) ?></label><input class="form-control tm-date-picker" type="text" id="manufacture-date" name="manufacture_date" value="<?= esc(old('manufacture_date', $tire->manufacture_date ?? '')) ?>" placeholder="<?= esc(lang('Tire.selectDate')) ?>" autocomplete="off" readonly></div>
                        <div class="col-md-4"><label class="form-label" for="purchase-date"><?= esc(lang('Tire.purchaseDate')) ?> <span class="tm-required-mark <?= $currentSource === 'PURCHASE' ? '' : 'd-none' ?>" id="purchase-date-required-mark" aria-hidden="true">*</span></label><input class="form-control tm-date-picker" type="text" id="purchase-date" name="purchase_date" value="<?= esc(old('purchase_date', $tire->purchase_date ?? '')) ?>" placeholder="<?= esc(lang('Tire.selectDate')) ?>" autocomplete="off" readonly aria-required="<?= $currentSource === 'PURCHASE' ? 'true' : 'false' ?>" data-required="<?= esc(lang('Tire.purchaseDate')) ?>"></div>
                        <div class="col-md-4" id="received-date-group"><label class="form-label" for="received-date"><?= esc(lang('Tire.receivedDate')) ?> <span class="tm-required-mark <?= in_array($currentStatus, ['IN_STOCK', 'USABLE_STORE'], true) || in_array($currentSource, ['OPENING', 'PURCHASE', 'RETURN'], true) ? '' : 'd-none' ?>" id="received-date-required-mark" aria-hidden="true">*</span></label><input class="form-control tm-date-picker" type="text" id="received-date" name="received_date" value="<?= esc(old('received_date', $tire->received_date ?? ($tire === null ? date('Y-m-d') : ''))) ?>" placeholder="<?= esc(lang('Tire.selectDate')) ?>" autocomplete="off" readonly aria-required="<?= in_array($currentStatus, ['IN_STOCK', 'USABLE_STORE'], true) || in_array($currentSource, ['OPENING', 'PURCHASE', 'RETURN'], true) ? 'true' : 'false' ?>" data-required="<?= esc(lang('Tire.receivedDate')) ?>"></div>
                    </div>
                    <div class="row g-3 mt-1" id="purchase-cost-row">
                        <div class="col-md-6" id="purchase-cost-group">
                            <div class="tmf-label-row">
                                <label class="form-label" for="purchase-cost"><?= esc(lang('Tire.purchaseCost')) ?></label>
                                <button type="button" class="tmf-info" data-bs-toggle="tooltip" data-bs-title="<?= esc(lang('Tire.purchaseCostHelp')) ?>"><i class="fas fa-circle-info" aria-hidden="true"></i><span class="visually-hidden"><?= esc(lang('Tire.purchaseCost')) ?></span></button>
                            </div>
                            <div class="input-group"><input class="form-control" type="number" min="0" step="0.01" id="purchase-cost" name="purchase_cost" value="<?= esc(old('purchase_cost', $tire->purchase_cost ?? '')) ?>" placeholder="<?= esc(lang('Tire.optional')) ?>"><span class="input-group-text">ETB</span></div>
                        </div>
                        <div class="col-md-6 <?= $currentSource === 'PURCHASE' ? '' : 'd-none' ?>" id="goods-receiving-group">
                            <div class="tmf-label-row">
                                <label class="form-label" for="gr-item"><?= esc(lang('Tire.goodsReceivingReference')) ?></label>
                                <button type="button" class="tmf-info" data-bs-toggle="tooltip" data-bs-title="<?= esc(lang('Tire.receivingItemHelp')) ?>"><i class="fas fa-circle-info" aria-hidden="true"></i><span class="visually-hidden"><?= esc(lang('Tire.receivingItemId')) ?></span></button>
                            </div>
                            <input class="form-control" type="number" min="1" step="1" id="gr-item" name="goods_receiving_item_id" value="<?= esc(old('goods_receiving_item_id', $tire->goods_receiving_item_id ?? '')) ?>" placeholder="<?= esc(lang('Tire.optional')) ?>" aria-required="false">
                        </div>
                    </div>
                    <div class="row g-3 mt-1" id="long-storage-row" data-long-storage-days="<?= (int) $longStorageDays ?>">
                        <div class="col-12">
                            <div class="tmf-label-row"><label class="form-label mb-0"><?= esc(lang('Tire.longStorageFlag')) ?></label><span class="badge badge-subtle theme-success rounded-pill" id="long-storage-badge"><?= esc(lang(! empty($tire?->long_storage_flag) ? 'Tire.longStorageYes' : 'Tire.longStorageNo')) ?></span></div>
                            <div class="form-text"><?= esc(lang('Tire.longStoragePolicyHint')) ?></div>
                        </div>
                    </div>
                    <div class="tm-alert d-none mt-2" id="long-storage-warning"><?= esc(lang('Tire.longStorageWarning')) ?></div>
                </div>
            </div>
                </div>
                <div class="tab-pane" id="tire-condition-pane" role="tabpanel" aria-labelledby="tire-condition-tab" tabindex="0">
            <div class="tm-panel tm-panel--wide" id="tire-condition" tabindex="-1">
                <div class="tm-panel-body">
                    <div class="row g-3">
                        <div class="col-md-4"><label class="form-label" for="condition-status"><?= esc(lang('Tire.condition')) ?> <span class="tm-required-mark" aria-hidden="true">*</span></label><select class="form-select" name="condition_status" id="condition-status" aria-required="true" data-required="<?= esc(lang('Tire.condition')) ?>"><?php foreach ($conditions as $condition): ?><option value="<?= esc($condition) ?>" <?= $currentCondition === $condition ? 'selected' : '' ?>><?= esc($conditionLabels[$condition] ?? ucwords(strtolower(str_replace('_', ' ', $condition)))) ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-4"><label class="form-label" for="lifecycle-status"><?= esc(lang('Tire.status')) ?> <span class="tm-required-mark" aria-hidden="true">*</span></label><select class="form-select" name="lifecycle_status" id="lifecycle-status" aria-required="true" data-required="<?= esc(lang('Tire.status')) ?>"><?php foreach ($statusesForForm as $status): ?><option value="<?= esc($status) ?>" <?= $currentStatus === $status ? 'selected' : '' ?>><?= esc($statusLabels[$status] ?? ucwords(strtolower(str_replace('_', ' ', $status)))) ?></option><?php endforeach; ?></select></div>
                    </div>
                    <div class="row g-3 mt-1 <?= in_array($currentStatus, ['AVAILABLE', 'IN_STOCK', 'USABLE_STORE', 'UNDER_REPAIR', 'SCRAP'], true) ? '' : 'd-none' ?>" id="warehouse-location-row">
                        <div class="col-12" id="warehouse-location-group"><label class="form-label" for="warehouse-location"><?= esc(lang('Tire.storeLocation')) ?> <span class="tm-required-mark <?= in_array($currentStatus, ['AVAILABLE', 'IN_STOCK', 'USABLE_STORE', 'UNDER_REPAIR'], true) ? '' : 'd-none' ?>" id="warehouse-location-required-mark" aria-hidden="true">*</span></label><select class="form-select" name="warehouse_location_id" id="warehouse-location" aria-required="<?= in_array($currentStatus, ['AVAILABLE', 'IN_STOCK', 'USABLE_STORE', 'UNDER_REPAIR'], true) ? 'true' : 'false' ?>" data-required="<?= esc(lang('Tire.storeLocation')) ?>"><option value=""><?= esc(lang('Tire.chooseLocation')) ?></option><?php foreach ($locations as $location): ?><option value="<?= (int) $location->id ?>" <?= $selectedLocationId === (string) $location->id ? 'selected' : '' ?> data-warehouse-name="<?= esc($location->warehouse_name ?? '') ?>" data-zone-identifier="<?= esc($location->zone_identifier ?? '') ?>" data-location-type="<?= esc($location->location_type ?? '') ?>" data-capacity="<?= esc($location->capacity ?? '') ?>" data-current-occupancy="<?= esc($location->current_occupancy ?? '') ?>" data-is-active="<?= esc(isset($location->is_active) ? ((bool) $location->is_active ? '1' : '0') : '') ?>"><?= esc(trim(($location->warehouse_name ?? '') . ' · ' . $location->name, ' ·')) ?></option><?php endforeach; ?></select></div>
                    </div>
                    <?php $isTireInUse = in_array($currentStatus, ['IN_USE', 'INSTALLED', 'ISSUED'], true); ?>
                    <div class="tm-assignment-fields <?= $isTireInUse ? '' : 'd-none' ?>" id="installed-details">
                        <div class="tm-assignment-fields-head"><div><strong><?= esc(lang('Tire.assignmentDetails')) ?></strong><small><?= esc(lang('Tire.assignmentOnSaveHint')) ?></small></div><span class="badge rounded-pill text-bg-primary-subtle text-primary-emphasis"><?= esc(lang('Tire.inUse')) ?></span></div>
                        <?php if ($currentAssignment !== null): ?>
                            <div class="tm-alert d-none" id="status-assignment-guard"><strong class="d-block"><?= esc(lang('Tire.statusAwayRemoveTitle')) ?></strong><span class="d-block"><?= esc(lang('Tire.statusAwayRemoveHint')) ?></span><button type="button" class="btn btn-sm btn-outline-warning rounded-pill mt-1" hx-get="<?= url_to('tire-assignment-remove-modal', $currentAssignment->hash_id) ?>" hx-target="#modals-container" hx-swap="innerHTML"><?= esc(lang('Tire.removeTire')) ?></button></div>
                        <?php endif; ?>
                        <?php if ($currentAssignment !== null): ?>
                            <div class="tm-assignment-current">
                                <strong><?= esc($currentAssignment->plate_number ?? lang('Tire.sparePosition')) ?> &middot; <?= esc($currentAssignment->position_code) ?></strong>
                                <span><?= esc($currentAssignment->installed_date . ' &middot; ' . ($currentAssignment->installed_odometer === null ? '-' : number_format((float) $currentAssignment->installed_odometer, 2) . ' km')) ?></span>
                                <span><?= esc(lang('Tire.responsibleEmployee')) ?>: <strong><?= esc($currentEmployeeLabel !== '' ? $currentEmployeeLabel : lang('Tire.notRecorded')) ?></strong></span>
                                <span class="d-block"><?= esc(lang('Tire.segmentKm')) ?>: <strong><?= esc(number_format((float) $currentAssignment->active_segment_km, 2)) ?> km</strong> &middot; <?= esc(lang('Tire.totalLife')) ?>: <strong><?= esc(number_format((float) $currentAssignment->display_total_life_km, 2)) ?> km</strong></span>
                                <small><?= esc(lang('Tire.useAssignmentActionsToMove')) ?></small>
                                <?php $canRemoveAssignment = auth()->user()?->can(\App\Modules\Tire\Constants\TireAssignmentPermissions::REMOVE) ?? false; $canReassignAssignment = auth()->user()?->can(\App\Modules\Tire\Constants\TireAssignmentPermissions::REASSIGN) ?? false; ?>
                                <div class="d-flex flex-wrap gap-2 mt-2">
                                <?php if ($canRemoveAssignment): ?><button type="button" class="btn btn-sm btn-outline-warning rounded-pill" hx-get="<?= url_to('tire-assignment-remove-modal', $currentAssignment->hash_id) ?>" hx-target="#modals-container" hx-swap="innerHTML"><?= esc(lang('Tire.removeTire')) ?></button><?php endif; ?>
                                <?php if ($canReassignAssignment): ?><button type="button" class="btn btn-sm btn-outline-primary rounded-pill" hx-get="<?= url_to('tire-assignment-reassign-modal', $currentAssignment->hash_id) ?>" hx-target="#modals-container" hx-swap="innerHTML"><?= esc(lang('Tire.reassignTire')) ?></button><?php endif; ?>
                                </div>
                            </div>
                            <input type="hidden" name="current_vehicle_id" value="<?= esc($currentAssignment->vehicle_id ?? '') ?>"><input type="hidden" name="current_position_id" value="<?= (int) $currentAssignment->position_id ?>"><input type="hidden" name="installed_date" value="<?= esc($currentAssignment->installed_date) ?>"><input type="hidden" name="installed_odometer" value="<?= esc($currentAssignment->installed_odometer ?? '') ?>">
                        <?php else: ?>
                            <div class="row g-3">
                        <div class="col-md-6"><label class="form-label" for="current-vehicle"><?= esc(lang('Tire.vehicle')) ?></label><select class="form-select" id="current-vehicle" name="current_vehicle_id"><option value=""><?= esc(lang('Tire.spareWithoutVehicle')) ?></option><?php foreach ($vehicles as $vehicle): ?><option value="<?= (int) $vehicle->id ?>" data-type="<?= esc($vehicle->vehicle_type ?? '') ?>" data-odometer="<?= esc($vehicle->current_odometer ?? '') ?>" <?= $selectedVehicleId === (string) $vehicle->id ? 'selected' : '' ?>><?= esc(trim(($vehicle->plate_number ?? '') . ' · ' . ($vehicle->brand ?? '') . ' ' . ($vehicle->model ?? ''), ' ·')) ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-6"><label class="form-label" for="current-employee"><?= esc(lang('Tire.responsibleEmployee')) ?> <span class="tm-required-mark <?= $isTireInUse ? '' : 'd-none' ?>" id="responsible-employee-required-mark" aria-hidden="true">*</span></label><select class="form-select" id="current-employee" name="employee_id" data-required="<?= esc(lang('Tire.responsibleEmployee')) ?>" aria-required="<?= $isTireInUse ? 'true' : 'false' ?>" <?= $isTireInUse ? 'required' : '' ?>><option value=""><?= esc(lang('Tire.chooseResponsibleEmployee')) ?></option><?php foreach (($employees ?? []) as $employee): $employeeId = (int) ($employee['id'] ?? $employee['employee_id'] ?? 0); ?><option value="<?= $employeeId ?>" <?= $selectedEmployeeId === (string) $employeeId ? 'selected' : '' ?>><?= esc($employee['label'] ?? (string) ($employee['employee_name'] ?? $employee['username'] ?? lang('Tire.notRecorded'))) ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-6"><label class="form-label" for="current-position"><?= esc(lang('Tire.position')) ?> <span class="tm-required-mark" aria-hidden="true">*</span></label><select class="form-select" id="current-position" name="current_position_id" required><option value=""><?= esc(lang('Tire.choosePosition')) ?></option><?php foreach ($positions as $position): ?><option value="<?= (int) $position->id ?>" data-asset="<?= esc($position->asset_type) ?>" data-axle="<?= esc($position->axle_type) ?>" <?= (string) old('current_position_id', $tire->current_position_id ?? '') === (string) $position->id ? 'selected' : '' ?>><?= esc(ucfirst((string) $position->asset_type) . ' · ' . $position->position_code . ' · ' . ucfirst((string) $position->axle_type)) ?></option><?php endforeach; ?></select></div>
                                <div class="col-md-6"><label class="form-label" for="installed-date"><?= esc(lang('Tire.installedDate')) ?> <span class="tm-required-mark" aria-hidden="true">*</span></label><input class="form-control tm-date-picker" type="text" id="installed-date" name="installed_date" value="<?= esc(old('installed_date', date('Y-m-d'))) ?>" placeholder="<?= esc(lang('Tire.selectDate')) ?>" autocomplete="off" readonly required></div>
                                <div class="col-md-6"><label class="form-label" for="installed-odometer"><?= esc(lang('Tire.installedOdometer')) ?> <span class="tm-required-mark" id="installed-odometer-required" aria-hidden="true">*</span></label><div class="input-group"><input class="form-control" type="number" min="0" step="0.01" id="installed-odometer" name="installed_odometer" value="<?= esc(old('installed_odometer', $tire->installed_odometer_km ?? '')) ?>" placeholder="km"><span class="input-group-text">km</span></div></div>
                                <div class="col-md-4"><label class="form-label" for="pressure-at-install"><?= esc(lang('Tire.pressureAtInstallation')) ?></label><div class="input-group"><input class="form-control" type="number" min="0" step="0.01" id="pressure-at-install" name="pressure_at_install" value="<?= esc(old('pressure_at_install', $tire->latest_pressure_bar ?? '')) ?>"><span class="input-group-text">bar</span></div></div>
                                <div class="col-md-4"><label class="form-label" for="tread-at-install"><?= esc(lang('Tire.treadAtInstallation')) ?></label><div class="input-group"><input class="form-control" type="number" min="0" step="0.01" id="tread-at-install" name="tread_at_install" value="<?= esc(old('tread_at_install', $tire->latest_tread_depth ?? $tire->initial_tread_depth ?? '')) ?>"><span class="input-group-text">mm</span></div></div>
                                <div class="col-md-4"><label class="form-label" for="assignment-reason"><?= esc(lang('Tire.assignmentReason')) ?></label><input class="form-control" id="assignment-reason" name="assignment_reason" maxlength="255" value="<?= esc(old('assignment_reason')) ?>"></div>
                            </div>
                            <div class="form-check mt-3 d-none" id="tire-master-long-storage-approval"><input class="form-check-input" type="checkbox" value="1" name="long_storage_approved" id="tire-master-long-storage-approved"><label class="form-check-label" for="tire-master-long-storage-approved"><?= esc(lang('Tire.longStorageTrailerApproval')) ?></label></div>
                            <div class="form-check mt-2 d-none" id="tire-master-axle-ack"><input class="form-check-input" type="checkbox" value="1" name="axle_mismatch_ack" id="tire-master-axle-mismatch-ack"><label class="form-check-label" for="tire-master-axle-mismatch-ack"><?= esc(lang('Tire.axleMismatchConfirm')) ?></label></div>
                            <div class="ta-live" id="tire-master-live" role="status" aria-live="polite" hidden></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
                </div>
                <div class="tab-pane" id="tire-measurements-pane" role="tabpanel" aria-labelledby="tire-measurements-tab" tabindex="0">
            <div class="tm-panel tm-panel--wide" id="tire-measurements" tabindex="-1">
                <div class="tm-panel-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="tmf-label-row">
                                <label class="form-label" for="initial-tread"><?= esc(lang('Tire.initialTreadDepth')) ?> <span class="tm-required-mark <?= in_array($currentCondition, ['USED_USABLE', 'REPAIRABLE'], true) ? '' : 'd-none' ?>" id="initial-tread-required-mark" aria-hidden="true">*</span></label>
                                <button type="button" class="tmf-info" data-bs-toggle="tooltip" data-bs-title="<?= esc(lang('Tire.initialTreadHelp')) ?>"><i class="fas fa-circle-info" aria-hidden="true"></i><span class="visually-hidden"><?= esc(lang('Tire.initialTreadDepth')) ?></span></button>
                            </div>
                            <div class="input-group"><input class="form-control" type="number" min="0" step="0.01" id="initial-tread" name="initial_tread_depth" value="<?= esc(old('initial_tread_depth', $tire->initial_tread_depth ?? '')) ?>" placeholder="mm" aria-required="<?= in_array($currentCondition, ['USED_USABLE', 'REPAIRABLE'], true) ? 'true' : 'false' ?>" data-required="<?= esc(lang('Tire.initialTreadDepth')) ?>"><span class="input-group-text">mm</span></div>
                        </div>
                        <div class="col-md-3">
                            <div class="tmf-label-row">
                                <label class="form-label" for="latest-tread"><?= esc(lang('Tire.latestTreadDepth')) ?></label>
                                <button type="button" class="tmf-info" data-bs-toggle="tooltip" data-bs-title="<?= esc(lang('Tire.latestTreadHelp')) ?>"><i class="fas fa-circle-info" aria-hidden="true"></i><span class="visually-hidden"><?= esc(lang('Tire.latestTreadDepth')) ?></span></button>
                            </div>
                            <div class="input-group"><input class="form-control bg-light" type="number" id="latest-tread" name="latest_tread_depth" value="<?= esc($tire->latest_tread_depth ?? old('initial_tread_depth', $tire->initial_tread_depth ?? '')) ?>" placeholder="mm" readonly><span class="input-group-text">mm</span></div>
                        </div>
                        <div class="col-md-3">
                            <div class="tmf-label-row">
                                <label class="form-label" for="latest-pressure"><?= esc(lang('Tire.latestPressure')) ?></label>
                                <button type="button" class="tmf-info" data-bs-toggle="tooltip" data-bs-title="<?= esc(lang('Tire.latestPressureHelp')) ?>"><i class="fas fa-circle-info" aria-hidden="true"></i><span class="visually-hidden"><?= esc(lang('Tire.latestPressure')) ?></span></button>
                            </div>
                            <div class="input-group"><input class="form-control bg-light" type="number" id="latest-pressure" name="latest_pressure_bar" value="<?= esc($tire->latest_pressure_bar ?? $selectedType?->effective_standard_pressure ?? '') ?>" placeholder="bar" readonly><span class="input-group-text">bar</span></div>
                        </div>
                        <div class="col-md-3"><label class="form-label" for="total-life-recorded"><?= esc(lang('Tire.totalLifeRecorded')) ?></label><div class="input-group"><input class="form-control bg-light" id="total-life-recorded" value="<?= esc(number_format((float) ($tire->total_life_km ?? 0), 2)) ?>" readonly><span class="input-group-text">km</span></div></div>
                    </div>
                </div>
            </div>
            </div>
            </div>

            <div class="tm-panel tm-panel--wide" id="tire-other-details" tabindex="-1">
                <header class="tm-panel-head">
                    <span class="tm-panel-icon"><i class="fas fa-ellipsis-h" aria-hidden="true"></i></span>
                    <h2 class="bsc-headline mb-0">
                        <button class="tm-panel-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#tire-other-details-body" aria-expanded="<?= $hasAdvancedDetails ? 'true' : 'false' ?>" aria-controls="tire-other-details-body">
                            <span><?= esc(lang('Tire.otherDetails')) ?></span><span class="tm-panel-toggle-meta"><?= esc(lang($hasAdvancedDetails ? 'Tire.remarkAdded' : 'Tire.optional')) ?><i class="fas fa-chevron-down" aria-hidden="true"></i></span>
                        </button>
                    </h2>
                </header>
                <div class="collapse <?= $hasAdvancedDetails ? 'show' : '' ?>" id="tire-other-details-body">
                    <div class="tm-panel-body">
                        <div class="row g-3 align-items-end">
                            <div class="col-md-4"><label class="form-label" for="is-active"><?= esc(lang('Tire.recordStatus')) ?></label><select class="form-select" id="is-active" name="is_active"><option value="1" <?= $activeValue === '1' ? 'selected' : '' ?>><?= esc(lang('Tire.active')) ?></option><option value="0" <?= $activeValue === '0' ? 'selected' : '' ?>><?= esc(lang('Tire.inactive')) ?></option></select></div>
                            <div class="col-md-8"><label class="form-label" for="remarks"><?= esc(lang('Tire.remark')) ?> <span class="tm-required-mark <?= in_array($currentStatus, ['SCRAP', 'LOST'], true) ? '' : 'd-none' ?>" id="remarks-required-mark" aria-hidden="true">*</span></label><textarea class="form-control" rows="3" id="remarks" name="remarks" placeholder="<?= esc(lang('Tire.remarkPlaceholder')) ?>" aria-required="<?= in_array($currentStatus, ['SCRAP', 'LOST'], true) ? 'true' : 'false' ?>" data-required="<?= esc(lang('Tire.remark')) ?>"><?= esc((string) $remarksValue) ?></textarea></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <aside class="tm-form-aside">
            <section class="tm-spec-card" id="specification-summary" aria-live="polite">
                <div class="tm-spec-card-head">
                    <span class="tm-panel-icon"><i class="fas fa-dharmachakra" aria-hidden="true"></i></span>
                    <div class="tm-spec-card-title"><h2 class="bsc-headline mb-0"><?= esc(lang('Tire.selectedTireSpecification')) ?></h2><strong id="selected-specification-name"><?= $selectedType === null ? '' : esc(($selectedType->brand_name ?? lang('Tire.unknownBrand')) . ' · ' . $selectedType->tire_size . ' · ' . $selectedType->ply_rating . ' PR · ' . $selectedType->pattern) ?></strong></div>
                    <span class="tm-status-badge <?= esc($currentStatusTone) ?> <?= $selectedType === null ? 'd-none' : '' ?>" id="selected-status-badge" role="status"><?= esc($currentStatusLabel) ?></span>
                </div>
                <div class="tm-spec-empty <?= $selectedType === null ? '' : 'd-none' ?>" id="specification-empty">
                    <span class="tmf-empty-art" aria-hidden="true"><i class="fas fa-dharmachakra"></i></span>
                    <strong><?= esc(lang('Tire.nothingSelected')) ?></strong>
                    <span><?= esc(lang('Tire.selectTireTypePreviewHint')) ?></span>
                    <button type="button" class="tmf-empty-cta" id="spec-cta"><i class="fas fa-crosshairs" aria-hidden="true"></i> <?= esc(lang('Tire.chooseTireType')) ?></button>
                </div>
                <div class="tm-summary-grid <?= $selectedType === null ? 'd-none' : '' ?>" id="specification-details">
                    <div class="tm-summary-full"><small><?= esc(lang('Tire.inventoryItem')) ?></small><strong id="item-preview"><?= esc($selectedType === null ? '' : trim(($selectedType->item_code ?? '') . ' · ' . ($selectedType->item_title ?? ''), ' ·')) ?></strong></div>
                    <div><small><?= esc(lang('Tire.brand')) ?></small><strong id="brand-preview"><?= esc($selectedType?->brand_name ?? '') ?></strong></div>
                    <div><small><?= esc(lang('Tire.tireSize')) ?></small><strong id="size-preview"><?= esc($selectedType?->tire_size ?? '') ?></strong></div>
                    <div><small><?= esc(lang('Tire.plyRating')) ?></small><strong id="ply-preview"><?= esc(isset($selectedType->ply_rating) ? $selectedType->ply_rating . ' PR' : '') ?></strong></div>
                    <div><small><?= esc(lang('Tire.pattern')) ?></small><strong id="pattern-preview"><?= esc($selectedType?->pattern ?? '') ?></strong></div>
                    <div><small><?= esc(lang('Tire.tubeTypeLabel')) ?></small><strong id="tube-preview"><?= esc(ucfirst($selectedType?->tube_type ?? '')) ?></strong></div>
                    <div><small><?= esc(lang('Tire.pressure')) ?></small><strong id="pressure-preview"><?= esc($selectedType?->effective_standard_pressure === null ? '—' : number_format((float) $selectedType->effective_standard_pressure, 2) . ' bar') ?></strong></div>
                    <div><small><?= esc(lang('Tire.expectedDistance')) ?></small><strong id="expected-preview"><?= esc($selectedType === null ? '' : number_format((float) $selectedType->expected_distance_km) . ' km') ?></strong></div>
                    <div><small><?= esc(lang('Tire.suitableAxles')) ?></small><strong id="axle-preview"><?= esc(ucwords(str_replace('_', ' ', implode(', ', array_map('trim', explode(',', (string) ($selectedType?->suitable_axle_types ?? '')))))) ) ?></strong></div>
                </div>
            </section>
            <section class="tm-spec-card tm-context-card <?= $currentSource === 'PURCHASE' || $selectedSupplierOption !== null ? '' : 'd-none' ?>" id="supplier-card" aria-labelledby="supplier-summary-title" aria-live="polite">
                <div class="tm-spec-card-head">
                    <span class="tm-panel-icon"><i class="fas fa-industry" aria-hidden="true"></i></span>
                    <div class="tm-spec-card-title"><h2 class="bsc-headline mb-0" id="supplier-summary-title"><?= esc(lang('Tire.selectedSupplier')) ?></h2><strong id="supplier-name"><?= esc($selectedSupplierOption?->name ?? '') ?></strong></div>
                </div>
                <div class="tm-spec-empty <?= $selectedSupplierOption === null ? '' : 'd-none' ?>" id="supplier-empty">
                    <span class="tmf-empty-art" aria-hidden="true"><i class="fas fa-industry"></i></span>
                    <strong><?= esc(lang('Tire.notSelected')) ?></strong>
                    <span><?= esc(lang('Tire.supplierInfoHint')) ?></span>
                    <button type="button" class="tmf-empty-cta" id="supplier-cta"><i class="fas fa-user-plus" aria-hidden="true"></i> <?= esc(lang('Tire.chooseSupplier')) ?></button>
                </div>
                <div class="tm-summary-grid tm-context-summary <?= $selectedSupplierOption === null ? 'd-none' : '' ?>" id="supplier-details">
                    <div><small><?= esc(lang('Tire.supplierCode')) ?></small><strong id="supplier-code"><?= esc($selectedSupplierCode) ?></strong></div>
                    <div><small><?= esc(lang('Tire.supplierContactPerson')) ?></small><strong id="supplier-contact"><?= esc(($selectedSupplierOption->contact_person ?? '') ?: '—') ?></strong></div>
                    <div><small><?= esc(lang('Tire.supplierPhone')) ?></small><strong id="supplier-phone"><?= esc(($selectedSupplierOption->phone ?? '') ?: '—') ?></strong></div>
                    <div><small><?= esc(lang('Tire.supplierEmail')) ?></small><strong id="supplier-email"><?= esc(($selectedSupplierOption->primary_email ?? '') ?: '—') ?></strong></div>
                    <div><small><?= esc(lang('Tire.supplierTin')) ?></small><strong id="supplier-tin"><?= esc(($selectedSupplierOption->tin ?? '') ?: '—') ?></strong></div>
                    <div class="tm-summary-full"><small><?= esc(lang('Tire.supplierAddress')) ?></small><strong id="supplier-address"><?= esc($selectedSupplierAddress) ?></strong></div>
                    <div class="tm-summary-full"><small><?= esc(lang('Tire.supplierStatus')) ?></small><strong id="supplier-status"><?= esc($selectedSupplierStatus) ?></strong></div>
                </div>
            </section>
            <section class="tm-spec-card tm-context-card <?= in_array($currentStatus, ['IN_STOCK', 'USABLE_STORE', 'UNDER_REPAIR', 'SCRAP'], true) ? '' : 'd-none' ?>" id="location-card" aria-labelledby="location-summary-title" aria-live="polite">
                <div class="tm-spec-card-head">
                    <span class="tm-panel-icon"><i class="fas fa-warehouse" aria-hidden="true"></i></span>
                    <div class="tm-spec-card-title"><h2 class="bsc-headline mb-0" id="location-summary-title"><?= esc(lang('Tire.selectedStoreLocation')) ?></h2><strong id="location-name"><?= esc($selectedLocationOption === null ? '' : $selectedLocationLabel) ?></strong></div>
                </div>
                <div class="tm-spec-empty <?= $selectedLocationOption === null ? '' : 'd-none' ?>" id="location-empty">
                    <span class="tmf-empty-art" aria-hidden="true"><i class="fas fa-warehouse"></i></span>
                    <strong><?= esc(lang('Tire.notSelected')) ?></strong>
                    <span><?= esc(lang('Tire.locationInfoHint')) ?></span>
                    <button type="button" class="tmf-empty-cta" id="location-cta"><i class="fas fa-location-dot" aria-hidden="true"></i> <?= esc(lang('Tire.chooseLocation')) ?></button>
                </div>
                <div class="tm-summary-grid tm-context-summary <?= $selectedLocationOption === null ? 'd-none' : '' ?>" id="location-details">
                    <div><small><?= esc(lang('Tire.locationWarehouse')) ?></small><strong id="location-warehouse"><?= esc($selectedLocationWarehouse) ?></strong></div>
                    <div><small><?= esc(lang('Tire.locationZone')) ?></small><strong id="location-zone"><?= esc($selectedLocationZone) ?></strong></div>
                    <div><small><?= esc(lang('Tire.locationTypeLabel')) ?></small><strong id="location-type"><?= esc($selectedLocationType) ?></strong></div>
                    <div><small><?= esc(lang('Tire.locationCapacity')) ?></small><strong id="location-capacity"><?= esc($selectedLocationCapacity) ?></strong></div>
                    <div><small><?= esc(lang('Tire.locationOccupancy')) ?></small><strong id="location-occupancy"><?= esc($selectedLocationOccupancy) ?></strong></div>
                    <div><small><?= esc(lang('Tire.locationActiveStatus')) ?></small><strong id="location-active-status"><?= esc($selectedLocationStatus) ?></strong></div>
                </div>
            </section>
        </aside>
    </div>
    <?= form_close() ?>
    <?php if ($editing): ?>
        <?= view('App\\Modules\\Tire\\Views\\tire_master\\_activity_log', [
            'activityHistory' => $activityHistory ?? [],
            'activityTireHashId' => $activityTireHashId ?? $tire->hash_id,
            'canCommentActivity' => $canCommentActivity ?? true,
        ]) ?>
    <?php endif; ?>

    <div class="tm-form-bottom-bar tmf-action-bar">
        <div class="tm-form-actions">
            <a class="tm-cancel-button" id="cancel-link" href="<?= $editing ? url_to('tire-master-show', $tire->hash_id) : url_to('tire-master-list') ?>"><?= esc(lang('Tire.cancel')) ?></a>
            <button class="tm-save-button" id="save-button" type="submit" form="tire-master-form"><span class="tmf-save-spinner" aria-hidden="true"><i class="fas fa-circle-notch fa-spin"></i></span><span class="tmf-save-label"><i class="fas fa-floppy-disk" aria-hidden="true"></i><?= esc(lang($editing ? 'Tire.saveChanges' : 'Tire.createTire')) ?></span></button>
        </div>
    </div>
</main>

<script>
(() => {
    'use strict';

    const form = document.getElementById('tire-master-form');
    if (!form) return;

    const $ = (id) => document.getElementById(id);
    const serial = $('serial-no');
    const barcode = $('barcode');
    const type = $('tire-type');
    const specificationDetails = $('specification-details');
    const specificationEmpty = $('specification-empty');
    const specificationName = $('selected-specification-name');
    const status = $('lifecycle-status');
    const statusBadge = $('selected-status-badge');
    const condition = $('condition-status');
    const received = $('received-date');
    const manufactureDate = $('manufacture-date');
    const purchaseDate = $('purchase-date');
    const location_ = $('warehouse-location');
    const saveButton = $('save-button');
    const cancelLink = $('cancel-link');
    const supplier = $('supplier-id');
    const sourceType = $('source-type');
    const sourceReference = $('source-reference');
    const isActive = $('is-active');
    const goodsReceivingItem = $('gr-item');
    const purchaseCost = $('purchase-cost');
    const initialTread = $('initial-tread');
    const latestTread = $('latest-tread');
    const latestPressure = $('latest-pressure');
    const remarks = $('remarks');
    const installedDetails = $('installed-details');
    const supplierCard = $('supplier-card');
    const locationCard = $('location-card');
    const supplierName = $('supplier-name');
    const locationName = $('location-name');
    const longStorageRow = $('long-storage-row');
    const longStorageBadge = $('long-storage-badge');
    const longStorageWarning = $('long-storage-warning');
    const supplierEmpty = $('supplier-empty');
    const supplierDetails = $('supplier-details');
    const locationEmpty = $('location-empty');
    const locationDetails = $('location-details');
    const supplierInfo = {
        code: $('supplier-code'), status: $('supplier-status'),
        contact: $('supplier-contact'), phone: $('supplier-phone'), email: $('supplier-email'),
        address: $('supplier-address'), tin: $('supplier-tin'),
    };
    const locationInfo = {
        warehouse: $('location-warehouse'), zone: $('location-zone'), type: $('location-type'),
        capacity: $('location-capacity'), occupancy: $('location-occupancy'), status: $('location-active-status'),
    };
    const csrfTokenName = <?= json_encode(csrf_token(), JSON_THROW_ON_ERROR) ?>;
    const csrfHeaderName = <?= json_encode(config('Security')->headerName, JSON_THROW_ON_ERROR) ?>;
    const editing = <?= $editing ? 'true' : 'false' ?>;
    const L = <?= json_encode([
        'notSelected'         => lang('Tire.notSelected'),
        'active'              => lang('Tire.active'),
        'inactive'            => lang('Tire.inactive'),
        'unavailable'         => lang('Tire.unavailable'),
        'searchSuppliers'     => lang('Tire.searchSuppliers'),
        'searchStoreLocations' => lang('Tire.searchStoreLocations'),
        'searchVehicles'      => lang('Tire.searchVehicles'),
        'searchEmployees'     => lang('Tire.searchEmployees'),
        'chooseResponsibleEmployee' => lang('Tire.chooseResponsibleEmployee'),
        'notRecorded'         => lang('Tire.notRecorded'),
        'chooseVehicleFirst'  => lang('Tire.chooseVehicleFirst'),
        'searchPositions'     => lang('Tire.searchPositions'),
        'searchStatus'        => lang('Tire.searchStatus'),
        'searchCondition'     => lang('Tire.searchCondition'),
        'searchSpecifications' => lang('Tire.searchSpecificationsPlaceholder'),
        'unknownBrand'        => lang('Tire.unknownBrand'),
        'longStorageYes'      => lang('Tire.longStorageYes'),
        'longStorageNo'       => lang('Tire.longStorageNo'),
        'longStorageWarning'  => lang('Tire.longStorageWarning'),
        'requiredFieldSuffix' => lang('Tire.requiredFieldSuffix'),
        'statusLabels'        => $statusLabels,
        'leaveWithoutSavingTitle' => lang('Tire.leaveWithoutSavingTitle'),
        'unsavedChangesBody'  => lang('Tire.unsavedChangesBody'),
        'tireNotRegisteredYet' => lang('Tire.tireNotRegisteredYet'),
        'discardChanges'      => lang('Tire.discardChanges'),
        'keepEditing'         => lang('Tire.keepEditing'),
        'connectionFailed'    => lang('Tire.connectionFailed'),
        'checkTireDetails'    => lang('Tire.checkTireDetails'),
    ], JSON_THROW_ON_ERROR) ?>;
    let dirty = false;

    document.addEventListener('pointerdown', (event) => {
        const control = event.target.closest('.tm-form-page .ts-control, .tm-form-page .tm-date-picker, .ts-dropdown .option, .flatpickr-calendar .flatpickr-day');
        if (!control) return;
        const scrollX = window.scrollX;
        const scrollY = window.scrollY;
        requestAnimationFrame(() => requestAnimationFrame(() => {
            if (window.scrollX !== scrollX || window.scrollY !== scrollY) window.scrollTo(scrollX, scrollY);
            if (control.matches('.ts-control')) {
                const select = control.closest('.ts-wrapper')?.querySelector('select');
                select?.tomselect?.positionDropdown?.();
            }
        }));
    }, true);

    /* --------------------------------------------------------------- *
     * Selected supplier / store location cards
     * --------------------------------------------------------------- */
    const optionText = (select) => select?.selectedOptions?.[0]?.textContent.trim() || '';
    const optionData = (select, key) => select?.selectedOptions?.[0]?.dataset?.[key]?.trim() || '—';
    const showDetails = (details, empty, hasSelection) => {
        details?.classList.toggle('d-none', !hasSelection);
        empty?.classList.toggle('d-none', hasSelection);
    };
    const updateContextCards = () => {
        const hasSupplier = Boolean(supplier?.value);
        const hasLocation = Boolean(location_?.value);
        const supplierApplicable = sourceType?.value === 'PURCHASE' || hasSupplier;
        if (supplierName) supplierName.textContent = hasSupplier ? optionText(supplier) : '';
        if (locationName) locationName.textContent = hasLocation ? optionText(location_) : '';
        supplierCard?.classList.toggle('d-none', !supplierApplicable);
        showDetails(supplierDetails, supplierEmpty, hasSupplier);
        showDetails(locationDetails, locationEmpty, hasLocation);
        if (supplierInfo.code) supplierInfo.code.textContent = optionData(supplier, 'supplierCode');
        if (supplierInfo.status) supplierInfo.status.textContent = optionData(supplier, 'supplierStatus');
        if (supplierInfo.contact) supplierInfo.contact.textContent = optionData(supplier, 'contactPerson');
        if (supplierInfo.phone) supplierInfo.phone.textContent = optionData(supplier, 'phone');
        if (supplierInfo.email) supplierInfo.email.textContent = optionData(supplier, 'primaryEmail');
        if (supplierInfo.address) supplierInfo.address.textContent = optionData(supplier, 'address');
        if (supplierInfo.tin) supplierInfo.tin.textContent = optionData(supplier, 'tin');
        if (locationInfo.warehouse) locationInfo.warehouse.textContent = optionData(location_, 'warehouseName');
        if (locationInfo.zone) locationInfo.zone.textContent = optionData(location_, 'zoneIdentifier');
        if (locationInfo.type) locationInfo.type.textContent = optionData(location_, 'locationType');
        if (locationInfo.capacity) locationInfo.capacity.textContent = optionData(location_, 'capacity');
        if (locationInfo.occupancy) locationInfo.occupancy.textContent = optionData(location_, 'currentOccupancy');
        if (locationInfo.status) locationInfo.status.textContent = optionData(location_, 'isActive') === '0' ? L.inactive : (optionData(location_, 'isActive') === '1' ? L.active : '—');
    };

    const setRequired = (control, required, markerId = null) => {
        if (control) {
            control.required = required;
            control.setAttribute('aria-required', required ? 'true' : 'false');
        }
        $(markerId)?.classList.toggle('d-none', !required);
    };
    const setVisible = (element, visible) => element?.classList.toggle('d-none', !visible);
    const setSelectValue = (select, value) => {
        if (!select) return;
        if (select.tomselect) select.tomselect.setValue(value, true);
        else select.value = value;
    };
    const updateLongStorage = () => {
        if (!longStorageRow || !longStorageBadge) return;
        const startDate = received?.value || manufactureDate?.value || '';
        let longStored = false;
        if (startDate) {
            const start = Date.parse(`${startDate}T00:00:00Z`);
            const now = new Date();
            const today = Date.UTC(now.getFullYear(), now.getMonth(), now.getDate());
            const days = Math.max(0, Math.floor((today - start) / 86400000));
            longStored = days > Number(longStorageRow.dataset.longStorageDays || 730);
        }
        longStorageBadge.textContent = longStored ? L.longStorageYes : L.longStorageNo;
        longStorageBadge.classList.toggle('theme-warning', longStored);
        longStorageBadge.classList.toggle('theme-success', !longStored);
        longStorageWarning?.classList.toggle('d-none', !longStored);
    };
    const updateConditionalFields = () => {
        const source = sourceType?.value || '';
        const lifecycle = status?.value || '';
        const conditionValue = condition?.value || '';
        const isPurchase = source === 'PURCHASE';
        const isReceiptSource = ['OPENING', 'PURCHASE', 'RETURN'].includes(source);
        const isStockStatus = ['AVAILABLE', 'IN_STOCK', 'USABLE_STORE'].includes(lifecycle);
        const locationRequired = ['AVAILABLE', 'IN_STOCK', 'USABLE_STORE', 'UNDER_REPAIR'].includes(lifecycle);
        const locationVisible = locationRequired || lifecycle === 'SCRAP';
        const receivedRequired = isStockStatus || isReceiptSource;
        const receivedVisible = receivedRequired;
        const costApplicable = ['PURCHASE', 'OPENING'].includes(source);
        const initialTreadRequired = ['USED_USABLE', 'REPAIRABLE'].includes(conditionValue);
        const remarksRequired = ['SCRAP', 'LOST'].includes(lifecycle);
        const isInstalled = ['IN_USE', 'INSTALLED', 'ISSUED'].includes(lifecycle);

        setRequired(serial, true);
        setRequired(type, true);
        setRequired(sourceType, true);
        setRequired(condition, true);
        setRequired(status, true);
        setRequired(supplier, isPurchase, 'supplier-required-mark');
        setVisible($('goods-receiving-group'), isPurchase);
        setRequired(goodsReceivingItem, false);
        if (!isPurchase && goodsReceivingItem?.value) goodsReceivingItem.value = '';
        setVisible($('purchase-cost-group'), costApplicable);
        if (!costApplicable && purchaseCost) purchaseCost.value = '';
        setVisible($('purchase-cost-row'), costApplicable || isPurchase);
        setRequired(purchaseDate, isPurchase, 'purchase-date-required-mark');
        setVisible($('received-date-group'), receivedVisible);
        setRequired(received, receivedRequired, 'received-date-required-mark');
        if (receivedVisible && !received?.value) {
            const today = new Date();
            const localToday = `${today.getFullYear()}-${String(today.getMonth() + 1).padStart(2, '0')}-${String(today.getDate()).padStart(2, '0')}`;
            if (received?._flatpickr) received._flatpickr.setDate(localToday, true, 'Y-m-d');
            else if (received) received.value = localToday;
        }
        if (!receivedVisible && received) {
            received.value = '';
            received._flatpickr?.clear();
        }
        setVisible($('warehouse-location-row'), locationVisible);
        setRequired(location_, locationRequired, 'warehouse-location-required-mark');
        setRequired($('current-employee'), isInstalled, 'responsible-employee-required-mark');
        if (!locationVisible && location_?.value) setSelectValue(location_, '');
        setVisible(locationCard, locationVisible);
        setVisible(installedDetails, isInstalled);
        if (!isInstalled && !$('current-vehicle')?.dataset.keepAssignment) {
            setSelectValue($('current-vehicle'), '');
            setSelectValue($('current-position'), '');
            setSelectValue($('current-employee'), '');
            if ($('installed-date')) { $('installed-date').value = ''; $('installed-date')._flatpickr?.clear(); }
            if ($('installed-odometer')) $('installed-odometer').value = '';
        }
        setRequired(initialTread, initialTreadRequired, 'initial-tread-required-mark');
        setRequired(remarks, remarksRequired, 'remarks-required-mark');
        if (remarksRequired && window.bootstrap?.Collapse) {
            const advancedPanel = $('tire-other-details-body');
            if (advancedPanel && !advancedPanel.classList.contains('show')) {
                window.bootstrap.Collapse.getOrCreateInstance(advancedPanel, { toggle: false }).show();
            }
        }
        updateContextCards();
        updateLongStorage();
    };

    [supplier, sourceType, isActive, received, manufactureDate, location_, status, condition].forEach((el) => el?.addEventListener('change', updateConditionalFields));
    sourceReference?.addEventListener('input', updateContextCards);
    updateConditionalFields();

    /* --------------------------------------------------------------- *
     * Toasts for transport errors.
     * --------------------------------------------------------------- */
    const showToast = (message, type = 'error') => {
        const toastElement = $('successToast');
        const toastMessage = $('toastMessage');
        if (!toastElement || !toastMessage || !window.bootstrap?.Toast) return;
        toastMessage.textContent = message;
        toastElement.classList.remove('bg-success', 'bg-danger');
        toastElement.classList.add(type === 'success' ? 'bg-success' : 'bg-danger');
        window.bootstrap.Toast.getOrCreateInstance(toastElement).show();
    };

    form.addEventListener('htmx:configRequest', (event) => {
        const tokenField = form.querySelector(`input[name="${csrfTokenName}"]`);
        if (tokenField) event.detail.headers[csrfHeaderName] = tokenField.value;
    });
    form.addEventListener('htmx:afterRequest', (event) => {
        const xhr = event.detail?.xhr;
        const refreshedToken = xhr?.getResponseHeader(csrfHeaderName);
        if (!refreshedToken) return;
        form.querySelectorAll(`input[name="${csrfTokenName}"]`).forEach((tokenField) => {
            tokenField.value = refreshedToken;
        });
    });

    /* --------------------------------------------------------------- *
     * Date pickers
     * --------------------------------------------------------------- */
    if (window.flatpickr) {
        document.querySelectorAll('.tm-date-picker').forEach((input) => window.flatpickr(input, {
            dateFormat: 'Y-m-d',
            appendTo: document.body,
            maxDate: 'today',
            disableMobile: true,
            positionElement: input,
        }));
    }

    /* --------------------------------------------------------------- *
     * Tooltips
     * --------------------------------------------------------------- */
    if (window.bootstrap?.Tooltip) {
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
            new window.bootstrap.Tooltip(el, { trigger: 'hover focus', container: 'body', customClass: 'tmf-tooltip' });
        });
    }

    /* --------------------------------------------------------------- *
     * Character counters
     * --------------------------------------------------------------- */
    const bindCounter = (input, counter) => {
        if (!input || !counter) return;
        const update = () => {
            const length = input.value.length;
            counter.textContent = `${length}/100`;
            counter.classList.toggle('is-warn', length >= 90);
            counter.classList.toggle('is-filled', length > 0 && length < 90);
        };
        input.addEventListener('input', update);
        update();
    };
    bindCounter(serial, $('serial-count'));
    bindCounter(barcode, $('barcode-count'));

    /* --------------------------------------------------------------- *
     * Specification preview
     * --------------------------------------------------------------- */
    const previews = {
        item: $('item-preview'), brand: $('brand-preview'),
        size: $('size-preview'), ply: $('ply-preview'),
        pattern: $('pattern-preview'), tube: $('tube-preview'),
        pressure: $('pressure-preview'), expected: $('expected-preview'),
        axles: $('axle-preview')
    };
    const updateStatusCard = () => {
        if (!statusBadge || !status) return;
        const tones = { AVAILABLE: 'green', IN_STOCK: 'green', USABLE_STORE: 'green', ISSUED: 'blue', IN_USE: 'blue', INSTALLED: 'blue', UNDER_REPAIR: 'amber', DRAFT: 'amber', SCRAP: 'red', LOST: 'red' };
        statusBadge.textContent = L.statusLabels[status.value] || status.value;
        statusBadge.classList.remove('green', 'blue', 'amber', 'red', 'gray');
        statusBadge.classList.add(tones[status.value] || 'gray');
    };
    const updatePreview = () => {
        const option = type?.selectedOptions[0];
        const hasSelection = Boolean(option?.value);
        Object.keys(previews).forEach((key) => {
            if (previews[key]) previews[key].textContent = hasSelection ? (option.dataset[key] || '—') : '';
        });
        const specificationLabel = hasSelection
            ? [option.dataset.brand, option.dataset.size, option.dataset.ply, option.dataset.pattern].filter(Boolean).join(' · ')
            : '';
        if (specificationName) specificationName.textContent = specificationLabel;
        if (!editing && latestPressure) {
            const pressure = Number.parseFloat(option?.dataset.pressure || '');
            latestPressure.value = Number.isFinite(pressure) ? pressure.toFixed(2) : '';
        }
        if (!editing && latestTread) latestTread.value = initialTread?.value || '';
        specificationDetails?.classList.toggle('d-none', !hasSelection);
        specificationEmpty?.classList.toggle('d-none', hasSelection);
        statusBadge?.classList.toggle('d-none', !hasSelection);
        updateStatusCard();
    };
    type?.addEventListener('change', updatePreview);
    initialTread?.addEventListener('input', () => {
        if (!editing && latestTread) latestTread.value = initialTread.value;
    });

    /* --------------------------------------------------------------- *
     * Required fields
     * --------------------------------------------------------------- */
    const firstIncomplete = () => [...form.querySelectorAll('[required]')]
        .filter((el) => !el.closest('.d-none'))
        .find((el) => !String(el.value || '').trim());
    const feedback = $('tire-form-feedback');
    const showPanelTab = (panel) => {
        const pane = panel?.closest('.tab-pane');
        if (!pane || pane.classList.contains('active')) return;
        const trigger = document.querySelector(`[data-bs-target="#${pane.id}"]`);
        if (trigger && window.bootstrap?.Tab) window.bootstrap.Tab.getOrCreateInstance(trigger).show();
    };

    document.querySelectorAll('#tire-registration-tabs [data-bs-toggle="tab"]').forEach((trigger) => {
        trigger.addEventListener('shown.bs.tab', () => {
            const pane = document.querySelector(trigger.dataset.bsTarget);
            pane?.querySelectorAll('select').forEach((select) => select.tomselect?.positionDropdown?.());
        });
    });

    /* --------------------------------------------------------------- *
     * Tire type picker — rich option cards
     * --------------------------------------------------------------- */
    const chip = (text, extra = '') => text && text !== '—' ? `<span class="tmf-chip ${extra}">${text}</span>` : '';
    if (type && window.TomSelect && !type.tomselect && type.options.length > 1) {
        new TomSelect(type, {
            allowEmptyOption: true,
            closeAfterSelect: true,
            create: false,
            dropdownParent: 'body',
            maxOptions: null,
            placeholder: L.searchSpecifications,
            searchField: ['text', 'brand', 'size', 'pattern', 'item'],
            onChange: updatePreview,
            onInitialize() {
                updatePreview();
            },
            render: {
                option(data, escape) {
                    if (!data.brand) return `<div class="tmf-ts-option tmf-ts-option--empty">${escape(data.text || '')}</div>`;
                    const unavailable = Boolean(data.unavailable);
                    return `<div class="tmf-ts-option${unavailable ? ' is-unavailable' : ''}"${unavailable ? ` title="${escape(data.unavailable)}"` : ''}>`
                        + `<div class="tmf-ts-option-top"><span class="tmf-ts-brand">${escape(data.brand || L.unknownBrand)}</span>`
                        + (unavailable ? `<span class="tmf-ts-flag">${escape(data.unavailable || L.unavailable)}</span>` : '')
                        + '</div>'
                        + '<div class="tmf-ts-chips">'
                        + chip(escape(data.size), 'tmf-chip--accent') + chip(escape(data.ply)) + chip(escape(data.pattern)) + chip(escape(data.tube))
                        + '</div>'
                        + `<div class="tmf-ts-item">${escape(data.item || '')}</div>`
                        + '</div>';
                },
                item(data, escape) {
                    if (!data.brand) return `<div class="tmf-ts-item-chip">${escape(data.text || '')}</div>`;
                    return `<div class="tmf-ts-item-chip"><span class="tmf-ts-brand">${escape(data.brand || '')}</span>`
                        + chip(escape(data.size), 'tmf-chip--accent') + chip(escape(data.ply)) + chip(escape(data.pattern))
                        + '</div>';
                },
            },
        });
    }

    /* --------------------------------------------------------------- *
     * Other searchable selects
     * --------------------------------------------------------------- */
    const initSearchableSelect = (select, placeholder, allowEmptyOption = true) => {
        if (!select || !window.TomSelect || select.tomselect) return;
        new TomSelect(select, {
            allowEmptyOption,
            closeAfterSelect: true,
            create: false,
            dropdownParent: 'body',
            maxOptions: null,
            placeholder,
            searchField: ['text'],
        });
    };
    initSearchableSelect($('supplier-id'), L.searchSuppliers);
    initSearchableSelect($('warehouse-location'), L.searchStoreLocations);
    initSearchableSelect($('current-vehicle'), L.searchVehicles);
    initSearchableSelect($('current-employee'), L.searchEmployees);
    initSearchableSelect($('current-position'), L.searchPositions);
    initSearchableSelect(status, L.searchStatus, false);
    initSearchableSelect(condition, L.searchCondition, false);
    updatePreview();

    const assignmentVehicle = $('current-vehicle');
    const assignmentPosition = $('current-position');
    const assignmentOdometer = $('installed-odometer');
    const updateAssignmentOdometerRequirement = () => {
        const option = assignmentPosition?.selectedOptions[0];
        const isSpare = option?.dataset.asset === 'spare' || option?.textContent?.toLowerCase().includes('spare');
        if (assignmentOdometer) assignmentOdometer.required = !isSpare;
        $('installed-odometer-required')?.classList.toggle('d-none', isSpare);
        if (assignmentVehicle?.value && assignmentOdometer && !assignmentOdometer.value) {
            assignmentOdometer.value = assignmentVehicle.selectedOptions[0]?.dataset.odometer || '';
        }
        const approval = $('tire-master-long-storage-approval');
        const longStored = Boolean(document.getElementById('long-storage-warning') && !document.getElementById('long-storage-warning').classList.contains('d-none'));
        const newTire = condition?.value === 'NEW';
        const trailer = assignmentVehicle?.selectedOptions[0]?.dataset.type === 'trailer';
        approval?.classList.toggle('d-none', !(longStored && newTire && trailer));
    };
    assignmentVehicle?.addEventListener('change', () => {
        setSelectValue(assignmentPosition, '');
        updateAssignmentOdometerRequirement();
    });
    assignmentPosition?.addEventListener('change', updateAssignmentOdometerRequirement);
    updateAssignmentOdometerRequirement();

    /* --------------------------------------------------------------- *
     * Suggested status when condition changes
     * --------------------------------------------------------------- */
    status?.addEventListener('change', () => { updateStatusCard(); updateConditionalFields(); });
    const applySuggestedStatus = () => {
        if (!condition || !status) return;
        const value = condition.value;
        let suggestedStatus;
        if (value === 'SCRAP') suggestedStatus = 'SCRAP';
        else if (value === 'REPAIRABLE') suggestedStatus = 'UNDER_REPAIR';
        else if (value === 'USED_USABLE') suggestedStatus = 'USABLE_STORE';
        else suggestedStatus = 'IN_STOCK';
        setSelectValue(status, suggestedStatus);
        updateStatusCard();
        updateConditionalFields();
    };
    condition?.addEventListener('change', applySuggestedStatus);
    received?.addEventListener('change', updateLongStorage);
    manufactureDate?.addEventListener('change', updateLongStorage);

    /* --------------------------------------------------------------- *
     * Dirty tracking + guards
     * --------------------------------------------------------------- */
    const snapshot = () => {
        const data = new FormData(form);
        const parts = [];
        data.forEach((value, key) => parts.push(`${key}=${String(value)}`));
        return parts.join('&');
    };
    const initialSnapshot = snapshot();
    let confirmedLeave = false;
    const isDirty = () => dirty || snapshot() !== initialSnapshot;

    form.addEventListener('input', () => { dirty = true; }, { once: true });
    form.addEventListener('change', () => { dirty = true; }, { once: true });

    cancelLink?.addEventListener('click', (event) => {
        if (confirmedLeave || !isDirty() || !window.Swal) return;
        event.preventDefault();
        window.Swal.fire({
            title: L.leaveWithoutSavingTitle,
            text: editing ? L.unsavedChangesBody : L.tireNotRegisteredYet,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: L.discardChanges,
            confirmButtonColor: '#dc3545',
            cancelButtonText: L.keepEditing,
            cancelButtonColor: '#6c757d',
            reverseButtons: true,
        }).then((result) => {
            if (result.isConfirmed) {
                confirmedLeave = true;
                window.location.href = cancelLink.href;
            }
        });
    });

    /* --------------------------------------------------------------- *
     * Client-side essential check before the request goes out
     * --------------------------------------------------------------- */
    let lastProblemCheck = 0;
    const markFirstProblem = () => {
        const el = firstIncomplete();
        if (!el) {
            if (feedback?.dataset.clientValidation === '1') {
                feedback.replaceChildren();
                feedback.hidden = true;
                delete feedback.dataset.clientValidation;
            }
            return true;
        }
        const now = Date.now();
        const suppressed = now - lastProblemCheck < 500;
        lastProblemCheck = now;
        if (!suppressed) {
            if (feedback) {
                feedback.replaceChildren();
                const message = document.createElement('div');
                message.className = 'tm-alert error';
                message.setAttribute('role', 'alert');
                message.textContent = (el.dataset.required || el.name) + L.requiredFieldSuffix;
                feedback.appendChild(message);
                feedback.hidden = false;
                feedback.dataset.clientValidation = '1';
                feedback.scrollIntoView({behavior: 'smooth', block: 'center'});
            }
            el.classList.add('is-missing');
            setTimeout(() => el.classList.remove('is-missing'), 2400);
            const panel = el.closest('.tm-panel');
            const collapse = el.closest('.collapse:not(.show)');
            if (collapse && window.bootstrap?.Collapse) {
                window.bootstrap.Collapse.getOrCreateInstance(collapse, { toggle: false }).show();
            }
            if (panel) {
                showPanelTab(panel);
                panel.scrollIntoView({ behavior: 'smooth', block: 'start' });
                panel.classList.add('tmf-panel-flash');
                setTimeout(() => panel.classList.remove('tmf-panel-flash'), 1600);
            }
            const focusTarget = el.tomselect?.control_input || el.tomselect?.control || el;
            setTimeout(() => focusTarget?.focus?.(), collapse ? 450 : 350);
        }
        return false;
    };
    form.addEventListener('submit', (event) => {
        if (!markFirstProblem()) event.preventDefault();
    });
    form.addEventListener('htmx:beforeRequest', (event) => {
        if (!markFirstProblem()) event.preventDefault();
    });

    /* --------------------------------------------------------------- *
     * Save button state
     * --------------------------------------------------------------- */
    const setSaving = (value) => {
        saveButton?.classList.toggle('is-loading', value);
        if (saveButton) saveButton.disabled = value;
    };
    ['htmx:afterRequest', 'htmx:responseError', 'htmx:sendError'].forEach((eventName) => {
        form.addEventListener(eventName, () => setSaving(false));
    });
    form.addEventListener('htmx:beforeRequest', (event) => {
        if (!event.defaultPrevented) setSaving(true);
    });
    form.addEventListener('htmx:sendError', () => showToast(L.connectionFailed, 'error'));

    /* --------------------------------------------------------------- *
     * Ctrl + Enter / Ctrl + S to save
     * --------------------------------------------------------------- */
    form.addEventListener('keydown', (event) => {
        if ((event.ctrlKey || event.metaKey) && (event.key === 'Enter' || event.key.toLowerCase() === 's')) {
            event.preventDefault();
            if (form.requestSubmit) form.requestSubmit(saveButton);
            else saveButton?.click();
        }
    });

    $('spec-cta')?.addEventListener('click', () => {
        const panel = $('tire-identification');
        panel?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        setTimeout(() => {
            if (type?.tomselect) { type.tomselect.focus(); type.tomselect.open(); }
            else type?.focus();
        }, 420);
    });

    const focusSelectFromCard = (select, panelId) => {
        const panel = $(panelId);
        const openSelect = () => {
            panel?.scrollIntoView({ behavior: 'smooth', block: 'start' });
            setTimeout(() => {
                if (select?.tomselect) { select.tomselect.focus(); select.tomselect.open(); }
                else select?.focus();
            }, 420);
        };
        const pane = panel?.closest('.tab-pane');
        if (pane && !pane.classList.contains('active')) {
            const trigger = document.querySelector(`[data-bs-target="#${pane.id}"]`);
            if (trigger && window.bootstrap?.Tab) {
                trigger.addEventListener('shown.bs.tab', openSelect, { once: true });
                showPanelTab(panel);
                return;
            }
        }
        openSelect();
    };
    $('supplier-cta')?.addEventListener('click', () => focusSelectFromCard(supplier, 'tire-sourcing'));
    $('location-cta')?.addEventListener('click', () => focusSelectFromCard(location_, 'tire-condition'));

})();
</script>

<script>
function closeTireAssignmentModal(){document.querySelector('#modals-container #modal')?.classList.remove('show');document.querySelector('#modal-backdrop')?.classList.remove('show');setTimeout(()=>{document.getElementById('modals-container').innerHTML='';},150);}
</script>
<script>
(() => {
 const form = document.getElementById('tire-master-form');
 const status = document.getElementById('lifecycle-status');
 const guard = document.getElementById('status-assignment-guard');
 if (form && status && guard && form.dataset.activeAssignment === '1') {
  const mounted = ['IN_USE', 'INSTALLED'];
  const enforce = () => {
   if (mounted.includes(status.value)) { guard.classList.add('d-none'); return; }
   if (status.tomselect) status.tomselect.setValue('IN_USE', true); else status.value = 'IN_USE';
   guard.classList.remove('d-none');
   status.dispatchEvent(new Event('change'));
  };
  status.addEventListener('change', enforce);
  document.getElementById('condition-status')?.addEventListener('change', () => setTimeout(enforce, 0));
 }
})();
</script>
<?php if ($editing): ?>
<script><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-assignment-live.js') ?></script>
<script>
(() => {
 window.tireLiveValidate({
  form: document.getElementById('tire-master-form'), url: <?= json_encode(url_to('tire-assignment-validate')) ?>,
  fixedTireId: <?= (int) $tire->id ?>,
  names: { vehicle_id: 'current_vehicle_id', position_id: 'current_position_id' },
  feedback: document.getElementById('tire-master-live'), ackWrap: document.getElementById('tire-master-axle-ack'),
  gate: () => ['IN_USE', 'INSTALLED'].includes(document.getElementById('lifecycle-status')?.value || ''),
  labels: {ready: <?= json_encode(lang('Tire.liveChecksPassed')) ?>, axle: <?= json_encode(lang('Tire.liveSameAxle')) ?>},
 });
})();
</script>
<?php endif; ?>
<?php $this->endSection() ?>
