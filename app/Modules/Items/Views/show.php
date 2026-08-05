<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <a href="<?= site_url(ADMIN_AREA . '/items') ?>" 
               class="btn btn-outline-secondary btn-sm rounded-circle p-0" 
               style="width: 38px; height: 38px; display: inline-flex; align-items: center; justify-content: center;">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h1 class="h3 mb-0 fw-semibold"><?= old('title', $item->title ?? '') ?></h1>
                    <span class="badge bg-primary-soft text-primary px-3 py-2 rounded-pill">
                        <i class="fas fa-hashtag me-1"></i> <?= old('code', $item->code ?? '') ?>
                    </span>
                </div>
                <p class="text-muted mb-0 mt-1">
                    <?php 
                        $categoryNm  = esc($category->name ?? '');
                        $notAvailable       = 'N/A';
                    ?>
                    <i class="fas fa-tag me-1"></i> <?= lang('Items.itemTitle') ?> • 
                    <?= $categoryNm !== '' ? $categoryNm : $notAvailable ?>
                </p>
            </div>
        </div>
        
        <?php if (auth()->user()->can('items.edit')): ?>
            <a class="btn btn-primary px-4 py-2 rounded-pill" href="<?= url_to('item-edit', $item->id) ?>">
                <?= lang('Items.edit') ?>
            </a>
        <?php endif ?>
    </div>

</x-page-head>

<x-admin-box>

<!-- Quick Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 bg-gradient-primary-soft h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="avatar-sm bg-primary text-white rounded-3">
                            <i class="fas fa-box"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1"><?= lang('Items.currentStock') ?></h6>
                        <h4 class="mb-0 fw-bold"><?= old('current_quantity', $item->current_quantity ?? '0') ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 bg-gradient-success-soft h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="avatar-sm bg-success text-white rounded-3">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1"><?= lang('Items.itemSellingPrice') ?></h6>
                        <h4 class="mb-0 fw-bold"><?= number_format(old('price', $item->price ?? 0), 2) ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 bg-gradient-info-soft h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="avatar-sm bg-info text-white rounded-3">
                            <i class="fas fa-calculator"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1"><?= lang('Items.averageCost') ?></h6>
                        <h4 class="mb-0 fw-bold"><?= number_format(old('weighted_average_cost', $item->weighted_average_cost ?? 0), 2) ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 bg-gradient-warning-soft h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="avatar-sm bg-warning text-white rounded-3">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="text-muted mb-1"><?= lang('Items.itemMinimumStock') ?></h6>
                        <h4 class="mb-0 fw-bold"><?= old('minimum_stock', $item->minimum_stock ?? '0') ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modern Tabs Design -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-transparent border-0 pt-4 px-4">
        <ul class="nav nav-tabs card-header-tabs" id="itemTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <a href="#tabs-general" class="nav-link active" data-bs-toggle="tab" role="tab">
                    <i class="fas fa-info-circle me-2"></i><?= lang('Items.general') ?>
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a href="#tabs-specs" class="nav-link" data-bs-toggle="tab" role="tab">
                    <i class="fas fa-sliders-h me-2"></i><?= lang('Items.specifications') ?>
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <a href="#tabs-notes" class="nav-link" data-bs-toggle="tab" role="tab">
                    <i class="fas fa-sticky-note me-2"></i><?= lang('Items.notes') ?>
                </a>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="history-tab" data-bs-toggle="tab" data-bs-target="#itemhistory" type="button" role="tab"
                        hx-get="<?= url_to('item-history', $item->id) ?>" hx-trigger="click once" hx-target="#itemhistory" hx-swap="innerHTML">
                    <i class="fas fa-history me-2"></i><?= lang('Items.labelHistory') ?>
                </button>
            </li>
        </ul>
    </div>
    
    <div class="card-body p-4">
        <div class="tab-content" id="itemTabsContent">
            <!-- General Tab -->
            <div class="tab-pane fade show active" id="tabs-general" role="tabpanel">
                <?php
                    $code        = old('code', $item->code ?? '');
                    $name        = old('title', $item->title ?? '');
                    $class       = esc($itemTypes[$item->type] ?? '');
                    $categoryNm  = esc($category->name ?? '');
                    $description = old('description', esc($item->description ?? ''));
                    $stockUnit   = old('stocking_unit_measurement', $item->stocking_unit_measurement ?? '');
                    $location    = old('location', $item->location ?? '');
                    $taxRate     = esc($taxRates[$item->default_tax_rate_id] ?? '');
                    $partNumber  = old('part_number', $item->part_number ?? '');
                    $modelNumber = old('model_number', $item->model_number ?? '');
                    $openingBal  = old('opening_balance', $item->opening_balance ?? '');
                    $reorderQty  = old('reorder_quantity', $item->reorder_quantity ?? '');
                    $inStock     = ($item->current_quantity ?? 0) > ($item->minimum_stock ?? 0);
                    $empty       = '<span class="text-muted-value">—</span>';
                ?>
                <div class="row g-4">
                    <!-- Left Column -->
                    <div class="col-lg-6">
                        <div class="card bg-light border-0 h-100">
                            <div class="card-body">
                                <h6 class="card-title mb-4">
                                    <i class="fas fa-box-open me-2 text-primary"></i>Basic Information
                                </h6>

                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="detail-item">
                                            <div class="detail-label"><i class="fas fa-hashtag"></i><?= lang('Items.itemCode') ?></div>
                                            <div class="detail-value"><?= $code !== '' ? esc($code) : $empty ?></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="detail-item">
                                            <div class="detail-label"><i class="fas fa-tag"></i><?= lang('Items.labelName') ?></div>
                                            <div class="detail-value"><?= $name !== '' ? esc($name) : $empty ?></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="detail-item">
                                            <div class="detail-label"><i class="fas fa-layer-group"></i>Class</div>
                                            <div class="detail-value"><?= $class !== '' ? $class : $empty ?></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="detail-item">
                                            <div class="detail-label"><i class="fas fa-folder"></i>Category</div>
                                            <div class="detail-value"><?= $categoryNm !== '' ? $categoryNm : $empty ?></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="detail-item">
                                    <div class="detail-label"><i class="fas fa-align-left"></i><?= lang('Items.itemDescription') ?></div>
                                    <div class="detail-value detail-block"><?= $description !== '' ? $description : '<span class="text-muted-value">No description provided</span>' ?></div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="detail-item mb-0">
                                            <div class="detail-label"><i class="fas fa-ruler"></i><?= lang('Items.itemStockingUnitMeasurement') ?></div>
                                            <div class="detail-value"><?= $stockUnit !== '' ? esc($stockUnit) : $empty ?></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="detail-item mb-0">
                                            <div class="detail-label"><i class="fas fa-map-marker-alt"></i><?= lang('Items.itemLocation') ?></div>
                                            <div class="detail-value"><?= $location !== '' ? esc($location) : $empty ?></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Column -->
                    <div class="col-lg-6">
                        <div class="card bg-light border-0 h-100">
                            <div class="card-body">
                                <h6 class="card-title mb-4">
                                    <i class="fas fa-chart-line me-2 text-primary"></i>Financial & Stock Details
                                </h6>

                                <div class="detail-item">
                                    <div class="detail-label"><i class="fas fa-percent"></i>Tax Rate</div>
                                    <div class="detail-value"><?= $taxRate !== '' ? $taxRate : $empty ?></div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="detail-item">
                                            <div class="detail-label"><i class="fas fa-barcode"></i><?= lang('Items.itemPartNumber') ?></div>
                                            <div class="detail-value"><?= $partNumber !== '' ? esc($partNumber) : $empty ?></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="detail-item">
                                            <div class="detail-label"><i class="fas fa-cube"></i><?= lang('Items.labelModelNumber') ?></div>
                                            <div class="detail-value"><?= $modelNumber !== '' ? esc($modelNumber) : $empty ?></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-6">
                                        <div class="detail-item">
                                            <div class="detail-label"><i class="fas fa-boxes"></i><?= lang('Items.openingBalance') ?></div>
                                            <div class="detail-value"><?= $openingBal !== '' ? esc($openingBal) : $empty ?></div>
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="detail-item">
                                            <div class="detail-label"><i class="fas fa-redo"></i><?= lang('Items.reorderQuantity') ?></div>
                                            <div class="detail-value"><?= $reorderQty !== '' ? esc($reorderQty) : $empty ?></div>
                                        </div>
                                    </div>
                                </div>

                                <div class="alert alert-info bg-white border-0 shadow-sm mt-3 mb-0">
                                    <div class="d-flex">
                                        <i class="fas fa-info-circle mt-1 me-2"></i>
                                        <div>
                                            <small class="fw-semibold d-block">Stock Status</small>
                                            <span class="badge bg-<?= $inStock ? 'success' : 'warning' ?>-soft text-<?= $inStock ? 'success' : 'warning' ?> px-3 py-2 mt-1">
                                                <?= $inStock ? 'In Stock' : 'Low Stock' ?>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Specifications Tab -->
           <div class="tab-pane" id="tabs-specs" role="tabpanel">

<div class="row mt-3">

<div class="col-12">
<?php if (! empty($category) && (! empty($generalParameters) || ! empty($groups))) : ?>

    <div class="d-flex justify-content-between align-items-center mb-2">
        <p class="text-muted mb-0">
            <?= lang('Items.forCategory') ?>
            <span class="badge bg-primary"><?= esc($category->name ?? '') ?></span>
        </p>

        <div class="d-flex gap-2">
            <?php if (auth()->user()->can('items.edit')) : ?>
                <button type="button"
                        class="btn btn-outline-secondary btn-sm rounded-pill js-item-specs-link"
                        data-item-id="<?= (int) $item->id ?>"
                        data-category-name="<?= esc($category->name ?? '') ?>"
                        hx-get="<?= site_url(ADMIN_AREA . '/items/' . (int) $item->id . '/specs') ?>"
                        hx-target="#itemSpecsBody"
                        hx-swap="innerHTML">
                 <i class="fas fa-cogs me-2"></i>   <?= lang('Items.specifications') ?>
                </button>
            <?php endif; ?>

           <a href="<?= site_url(ADMIN_AREA . '/items/' . (int) $item->id . '/specs/print') ?>"
   target="_blank"
   class="btn btn-outline-primary btn-sm rounded-pill">
    <i class="fas fa-print"></i>
</a>
        </div>
    </div>

    <div class="table-responsive mb-3">
        <table class="table table-sm table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="bg-light"><?= lang('Items.name') ?></th>
                    <th class="bg-light"><?= lang('Items.unit') ?></th>
                    <th class="border-start"><?= lang('Items.value') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (! empty($generalParameters)) : ?>
                    <tr class="table-light">
                        <td colspan="3" class="fw-semibold text-uppercase small text-muted">
                            <?= lang('Items.generalParameters') ?>
                        </td>
                    </tr>
                    <?php foreach ($generalParameters as $parameter) : ?>
                        <?php $paramId = (int) $parameter->id; ?>
                        <?php $existing = $valuesByParameterId[$paramId] ?? null; ?>
                        <tr>
                            <td class="p-1 small bg-light"><?= esc($parameter->parameter_name) ?></td>
                            <td class="p-1 small bg-light"><?= esc($parameter->measurement_unit) ?></td>
                            <td class="p-1 small border-start"><?= esc($existing->specification_value ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>

                <?php if (! empty($groups)) : ?>
                    <?php foreach ($groups as $group) : ?>
                        <?php $groupId = (int) ($group->id ?? 0); ?>
                        <?php $groupParameters = $parametersByGroup[$groupId] ?? []; ?>

                        <?php if (! empty($groupParameters)) : ?>
                            <tr class="table-light">
                                <td colspan="3" class="fw-semibold">
                                    <?= esc($group->group_name) ?>
                                </td>
                            </tr>

                            <?php foreach ($groupParameters as $parameter) : ?>
                                <?php $paramId = (int) $parameter->id; ?>
                                <?php $existing = $valuesByParameterId[$paramId] ?? null; ?>
                                <tr>
                                    <td class="p-1 small bg-light"><?= esc($parameter->parameter_name) ?></td>
                                    <td class="p-1 small bg-light"><?= esc($parameter->measurement_unit) ?></td>
                                    <td class="p-1 small border-start"><?= esc($existing->specification_value ?? '') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

<?php else : ?>
    <p class="text-muted small fst-italic mb-0"><?= lang('Items.noSpecificationsForItem') ?></p>
<?php endif; ?>
</div>
</div>
</div>
            
            <!-- Notes Tab -->
            <div class="tab-pane fade" id="tabs-notes" role="tabpanel">
                <div class="card bg-light border-0">
                    <div class="card-body">
                        <h6 class="card-title mb-3">
                            <i class="fas fa-sticky-note me-2 text-primary"></i>Additional Notes
                        </h6>
                        <?php $notes = old('notes', esc($item->notes ?? '')); ?>
                        <div class="detail-value detail-block" style="min-height: 180px;">
                            <?= $notes !== '' ? nl2br($notes) : '<span class="text-muted-value">No notes have been added for this item.</span>' ?>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- History Tab -->
            <div class="tab-pane fade" id="itemhistory" role="tabpanel">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= view('App\Modules\Items\Views\_item_specs_modal') ?>

<style>
/* Custom styles */
.bg-gradient-primary-soft { background: linear-gradient(135deg, rgba(13, 110, 253, 0.1) 0%, rgba(13, 110, 253, 0.05) 100%); }
.bg-gradient-success-soft { background: linear-gradient(135deg, rgba(25, 135, 84, 0.1) 0%, rgba(25, 135, 84, 0.05) 100%); }
.bg-gradient-info-soft { background: linear-gradient(135deg, rgba(13, 202, 240, 0.1) 0%, rgba(13, 202, 240, 0.05) 100%); }
.bg-gradient-warning-soft { background: linear-gradient(135deg, rgba(255, 193, 7, 0.1) 0%, rgba(255, 193, 7, 0.05) 100%); }
.bg-primary-soft { background-color: rgba(13, 110, 253, 0.1); }
.bg-success-soft { background-color: rgba(25, 135, 84, 0.1); }
.bg-warning-soft { background-color: rgba(255, 193, 7, 0.1); }
.bg-info-soft { background-color: rgba(13, 202, 240, 0.1); }
.table-primary-soft { background-color: rgba(13, 110, 253, 0.05); }
.table-info-soft { background-color: rgba(13, 202, 240, 0.05); }
.avatar-sm {
    width: 45px;
    height: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
}
.card-header-tabs {
    margin-bottom: -0.75rem;
    border-bottom: 0;
}
.card-header-tabs .nav-link {
    border: none;
    color: #6c757d;
    padding: 0.75rem 1.25rem;
    font-weight: 500;
    transition: all 0.2s;
}
.card-header-tabs .nav-link:hover {
    color: #0d6efd;
    background-color: rgba(13, 110, 253, 0.05);
    border-radius: 0.5rem 0.5rem 0 0;
}
.card-header-tabs .nav-link.active {
    color: #0d6efd;
    background-color: transparent;
    border-bottom: 3px solid #0d6efd;
}
.input-group-text {
    border-right: none;
}
.input-group .form-control {
    border-left: none;
}
.input-group .form-control:focus {
    border-left: none;
}

/* Read-only detail view (show page) */
.detail-item {
    margin-bottom: 1.35rem;
}
.detail-label {
    display: flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #8a94a6;
    margin-bottom: 0.35rem;
}
.detail-label i {
    font-size: 0.75rem;
    color: #0d6efd;
    opacity: 0.65;
    width: 14px;
    text-align: center;
}
.detail-value {
    font-size: 0.95rem;
    font-weight: 500;
    color: #212529;
    padding-left: 1.35rem;
    word-break: break-word;
    line-height: 1.4;
}
.detail-value.detail-block {
    padding: 0.85rem 1rem;
    background-color: #fff;
    border-radius: 0.5rem;
    border: 1px solid rgba(0, 0, 0, 0.06);
    line-height: 1.6;
    white-space: pre-wrap;
}
.text-muted-value {
    color: #adb5bd;
    font-style: italic;
    font-weight: 400;
}
</style>

<?php $this->endSection() ?>