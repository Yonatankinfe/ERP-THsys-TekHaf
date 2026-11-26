<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<?php
$itemTitle   = old('title', $item->title ?? '');
$itemCode    = old('code', $item->code ?? '');
$categoryNm  = trim((string) ($category->name ?? ''));
$currentQty  = old('current_quantity', $item->current_quantity ?? 0);
$minStock    = old('minimum_stock', $item->minimum_stock ?? 0);
$reorderQty  = old('reorder_quantity', $item->reorder_quantity ?? '');
$stockUnit   = old('stocking_unit_measurement', $item->stocking_unit_measurement ?? '');

$qtyNum      = (float) $currentQty;
$minNum      = (float) $minStock;
$isOut       = $qtyNum <= 0;
$isLow       = !$isOut && $qtyNum <= $minNum;
$inStock     = !$isOut && !$isLow;

if ($isOut) {
    $stockBadgeTheme  = 'theme-danger';
    $stockStatusLabel = lang('Items.outOfStock');
} elseif ($isLow) {
    $stockBadgeTheme  = 'theme-warning';
    $stockStatusLabel = lang('Items.lowStock');
} else {
    $stockBadgeTheme  = 'theme-success';
    $stockStatusLabel = lang('Items.inStock');
}

$canEditItem = (bool) ($canEdit ?? auth()->user()->can('items.edit'));
$hasSpecs    = ! empty($category) && (! empty($generalParameters) || ! empty($groups));

$metaItem = static function (string $label, string $valueHtml): string {
    return '<div class="erp-defgrid__item">'
        . '<span class="erp-defgrid__label">' . esc($label) . '</span>'
        . $valueHtml
        . '</div>';
};

$valueOrMuted = static function ($value) use ($metaItem): array {
    $str = trim((string) ($value ?? ''));
    return $str === ''
        ? ['<p class="erp-defgrid__value erp-defgrid__value--muted">—</p>', false]
        : ['<p class="erp-defgrid__value">' . esc($str) . '</p>', true];
};
?>

<div class="mt-3">

    <!-- ================================================================
         PAGE HEADER — breadcrumb, title, status, primary actions
         ================================================================ -->
    <div class="erp-page-head">
        <div class="erp-page-head__main">
            <nav class="erp-breadcrumb" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item">
                        <a href="<?= site_url(ADMIN_AREA . '/items') ?>">
                            <i class="fas fa-arrow-left me-1" aria-hidden="true"></i><?= lang('Items.itemTitle') ?>
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <?= esc($itemCode !== '' ? $itemCode : $itemTitle) ?>
                    </li>
                </ol>
            </nav>

            <div class="erp-page-head__title-row">
                <h1 class="erp-page-head__title"><?= esc($itemTitle) ?></h1>
            </div>

            <div class="erp-page-head__sub">
                <span class="badge badge-subtle <?= $stockBadgeTheme ?>"><?= esc($stockStatusLabel) ?></span>
                <?php if ($itemCode !== ''): ?>
                    <span class="erp-chip erp-chip--primary">
                        <i class="fas fa-hashtag" aria-hidden="true"></i><?= esc($itemCode) ?>
                    </span>
                <?php endif ?>
                <?php if ($categoryNm !== ''): ?>
                    <span class="erp-chip erp-chip--muted">
                        <i class="fas fa-tag" aria-hidden="true"></i><?= esc($categoryNm) ?>
                    </span>
                <?php endif ?>
            </div>
        </div>

        <div class="erp-page-head__actions">
            <?php if ($hasSpecs): ?>
                <a class="erp-btn erp-btn--ghost"
                   target="_blank"
                   rel="noopener"
                   href="<?= site_url(ADMIN_AREA . '/items/' . (int) $item->id . '/specs/print') ?>">
                    <i class="fas fa-print" aria-hidden="true"></i> <?= lang('Items.print') ?>
                </a>
            <?php endif ?>
            <?php if ($canEditItem): ?>
                <a class="erp-btn erp-btn--primary" href="<?= url_to('item-edit', $item->id) ?>">
                    <i class="fas fa-pencil-alt" aria-hidden="true"></i> <?= lang('Items.edit') ?>
                </a>
            <?php endif ?>
        </div>
    </div>

    <!-- ================================================================
         KPI STRIP — stock, price, cost, threshold at a glance
         ================================================================ -->
    <div class="erp-kpis">
        <div class="erp-kpi">
            <span class="erp-kpi__label"><?= lang('Items.currentStock') ?></span>
            <span class="erp-kpi__value <?= $isOut ? 'text-danger' : ($isLow ? 'text-warning' : 'text-success') ?>">
                <?= esc($currentQty) ?>
                <?php if ($stockUnit !== ''): ?>
                    <span class="erp-kpi__unit"><?= esc($stockUnit) ?></span>
                <?php endif ?>
            </span>
            <span class="erp-kpi__meta<?= !$inStock ? ' erp-kpi__meta--warn' : '' ?>"><?= esc($stockStatusLabel) ?></span>
        </div>

        <div class="erp-kpi">
            <span class="erp-kpi__label"><?= lang('Items.itemSellingPrice') ?></span>
            <span class="erp-kpi__value"><?= number_format((float) old('price', $item->price ?? 0), 2) ?></span>
            <span class="erp-kpi__meta"><?= lang('Items.itemPrice') ?></span>
        </div>

        <div class="erp-kpi">
            <span class="erp-kpi__label"><?= lang('Items.averageCost') ?></span>
            <span class="erp-kpi__value"><?= number_format((float) old('weighted_average_cost', $item->weighted_average_cost ?? 0), 2) ?></span>
            <span class="erp-kpi__meta"><?= lang('Items.weightedAverageCost') ?></span>
        </div>

        <div class="erp-kpi">
            <span class="erp-kpi__label"><?= lang('Items.itemMinimumStock') ?></span>
            <span class="erp-kpi__value">
                <?= esc($minStock) ?>
                <?php if ($stockUnit !== ''): ?>
                    <span class="erp-kpi__unit"><?= esc($stockUnit) ?></span>
                <?php endif ?>
            </span>
            <span class="erp-kpi__meta">
                <?= lang('Items.reorderQuantity') ?>: <?= $reorderQty !== '' ? esc($reorderQty) : '—' ?>
            </span>
        </div>
    </div>

    <!-- ================================================================
         TABS — general · specifications · notes · history
         ================================================================ -->
    <div class="erp-tabs-container">
        <div class="erp-tabs">
            <ul class="nav" id="itemTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button type="button" class="nav-link active" id="item-tab-general"
                            data-bs-toggle="tab" data-bs-target="#tabs-general"
                            role="tab" aria-controls="tabs-general" aria-selected="true">
                        <i class="fas fa-info-circle" aria-hidden="true"></i><?= lang('Items.general') ?>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button type="button" class="nav-link" id="item-tab-specs"
                            data-bs-toggle="tab" data-bs-target="#tabs-specs"
                            role="tab" aria-controls="tabs-specs" aria-selected="false" tabindex="-1">
                        <i class="fas fa-sliders-h" aria-hidden="true"></i><?= lang('Items.specifications') ?>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button type="button" class="nav-link" id="item-tab-notes"
                            data-bs-toggle="tab" data-bs-target="#tabs-notes"
                            role="tab" aria-controls="tabs-notes" aria-selected="false" tabindex="-1">
                        <i class="fas fa-sticky-note" aria-hidden="true"></i><?= lang('Items.notes') ?>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button type="button" class="nav-link" id="history-tab"
                            data-bs-toggle="tab" data-bs-target="#itemhistory"
                            role="tab" aria-controls="itemhistory" aria-selected="false" tabindex="-1"
                            hx-get="<?= url_to('item-history', $item->id) ?>"
                            hx-trigger="click once"
                            hx-target="#itemhistory"
                            hx-swap="innerHTML">
                        <i class="fas fa-history" aria-hidden="true"></i><?= lang('Items.labelHistory') ?>
                    </button>
                </li>
            </ul>
        </div>
    </div>

    <div class="tab-content" id="itemTabsContent">

        <!-- Tab 1 — General -->
        <div class="tab-pane fade show active" id="tabs-general" role="tabpanel" aria-labelledby="item-tab-general" tabindex="0">
            <?php
                $class       = $itemTypes[$item->type] ?? '';
                $description = old('description', $item->description ?? '');
                $location    = old('location', $item->location ?? '');
                $taxRate     = $taxRates[$item->default_tax_rate_id] ?? '';
                $partNumber  = old('part_number', $item->part_number ?? '');
                $modelNumber = old('model_number', $item->model_number ?? '');
                $openingBal  = old('opening_balance', $item->opening_balance ?? '');
            ?>
            <div class="row g-3">
                <!-- Left Column: Basic Information -->
                <div class="col-lg-6">
                    <div class="erp-card h-100 mb-0">
                        <div class="card-header-custom">
                            <h6><i class="fas fa-box-open me-2 text-primary" aria-hidden="true"></i><?= lang('Items.basicInformation') ?></h6>
                        </div>
                        <div class="card-body p-3 p-md-4">
                            <div class="erp-defgrid pt-0">
                                <?= $metaItem(lang('Items.itemCode'), $valueOrMuted($itemCode)[0]) ?>
                                <?= $metaItem(lang('Items.labelName'), $valueOrMuted($itemTitle)[0]) ?>
                                <?= $metaItem(lang('Items.itemClass'), $valueOrMuted($class)[0]) ?>
                                <?= $metaItem(lang('Items.category'), $valueOrMuted($categoryNm)[0]) ?>
                                <?= $metaItem(lang('Items.itemStockingUnitMeasurement'), $valueOrMuted($stockUnit)[0]) ?>
                                <?= $metaItem(lang('Items.itemLocation'), $valueOrMuted($location)[0]) ?>
                            </div>

                            <dl class="erp-deflist mt-3 mb-0">
                                <div class="erp-deflist__row erp-deflist__row--notes">
                                    <dt><?= lang('Items.itemDescription') ?></dt>
                                    <dd>
                                        <?php if (trim((string) $description) !== ''): ?>
                                            <?= nl2br(esc($description)) ?>
                                        <?php else: ?>
                                            <span class="erp-defgrid__value--muted"><?= lang('Items.noDescriptionProvided') ?></span>
                                        <?php endif ?>
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Financial & Stock Details -->
                <div class="col-lg-6">
                    <div class="erp-card h-100 mb-0">
                        <div class="card-header-custom">
                            <h6><i class="fas fa-chart-line me-2 text-primary" aria-hidden="true"></i><?= lang('Items.financialAndStockDetails') ?></h6>
                        </div>
                        <div class="card-body p-3 p-md-4">
                            <div class="erp-defgrid pt-0">
                                <?= $metaItem(lang('Items.taxRate'), $valueOrMuted($taxRate)[0]) ?>
                                <?= $metaItem(lang('Items.itemPartNumber'), $valueOrMuted($partNumber)[0]) ?>
                                <?= $metaItem(lang('Items.labelModelNumber'), $valueOrMuted($modelNumber)[0]) ?>
                                <?= $metaItem(lang('Items.openingBalance'), $valueOrMuted($openingBal)[0]) ?>
                                <?= $metaItem(lang('Items.reorderQuantity'), $valueOrMuted($reorderQty)[0]) ?>
                                <?= $metaItem(
                                    lang('Items.stockStatus'),
                                    '<p class="erp-defgrid__value"><span class="badge badge-subtle ' . $stockBadgeTheme . '">' . esc($stockStatusLabel) . '</span></p>'
                                ) ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 2 — Specifications -->
        <div class="tab-pane fade" id="tabs-specs" role="tabpanel" aria-labelledby="item-tab-specs" tabindex="0">
            <?php if ($hasSpecs) : ?>
                <div class="erp-lines">
                    <div class="erp-lines__head">
                        <div class="erp-lines__head-text">
                            <h2 class="erp-lines__title"><?= lang('Items.specifications') ?></h2>
                            <p class="erp-lines__sub mb-0">
                                <?= lang('Items.forCategory') ?>
                                <span class="erp-chip erp-chip--primary ms-1"><?= esc($category->name ?? '') ?></span>
                            </p>
                        </div>

                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <?php if ($canEditItem) : ?>
                                <button type="button"
                                        class="erp-btn erp-btn--ghost js-item-specs-link"
                                        data-item-id="<?= (int) $item->id ?>"
                                        data-category-name="<?= esc($category->name ?? '') ?>"
                                        hx-get="<?= site_url(ADMIN_AREA . '/items/' . (int) $item->id . '/specs') ?>"
                                        hx-target="#itemSpecsBody"
                                        hx-swap="innerHTML">
                                    <i class="fas fa-cogs" aria-hidden="true"></i> <?= lang('Items.specifications') ?>
                                </button>
                            <?php endif; ?>

                            <a href="<?= site_url(ADMIN_AREA . '/items/' . (int) $item->id . '/specs/print') ?>"
                               target="_blank"
                               rel="noopener"
                               class="erp-btn erp-btn--ghost"
                               title="<?= lang('Items.print') ?>"
                               aria-label="<?= lang('Items.print') ?>">
                                <i class="fas fa-print" aria-hidden="true"></i> <?= lang('Items.print') ?>
                            </a>
                        </div>
                    </div>

                    <div class="erp-table-wrap">
                        <table class="erp-table erp-table--compact">
                            <thead>
                                <tr>
                                    <th scope="col"><?= lang('Items.name') ?></th>
                                    <th scope="col"><?= lang('Items.unit') ?></th>
                                    <th scope="col"><?= lang('Items.value') ?></th>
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
                                            <td class="fw-medium"><?= esc($parameter->parameter_name) ?></td>
                                            <td class="text-muted"><?= esc($parameter->measurement_unit) ?></td>
                                            <td><?= esc($existing->specification_value ?? '') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>

                                <?php if (! empty($groups)) : ?>
                                    <?php foreach ($groups as $group) : ?>
                                        <?php $groupId = (int) ($group->id ?? 0); ?>
                                        <?php $groupParameters = $parametersByGroup[$groupId] ?? []; ?>

                                        <?php if (! empty($groupParameters)) : ?>
                                            <tr class="table-light">
                                                <td colspan="3" class="fw-semibold text-uppercase small text-muted">
                                                    <?= esc($group->group_name) ?>
                                                </td>
                                            </tr>

                                            <?php foreach ($groupParameters as $parameter) : ?>
                                                <?php $paramId = (int) $parameter->id; ?>
                                                <?php $existing = $valuesByParameterId[$paramId] ?? null; ?>
                                                <tr>
                                                    <td class="fw-medium"><?= esc($parameter->parameter_name) ?></td>
                                                    <td class="text-muted"><?= esc($parameter->measurement_unit) ?></td>
                                                    <td><?= esc($existing->specification_value ?? '') ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php else : ?>
                <div class="erp-card">
                    <div class="erp-empty"><?= lang('Items.noSpecificationsForItem') ?></div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Tab 3 — Notes -->
        <div class="tab-pane fade" id="tabs-notes" role="tabpanel" aria-labelledby="item-tab-notes" tabindex="0">
            <?php $notes = trim((string) old('notes', $item->notes ?? '')); ?>
            <?php if ($notes !== ''): ?>
                <div class="erp-card">
                    <div class="card-header-custom">
                        <h6><i class="fas fa-sticky-note me-2 text-primary" aria-hidden="true"></i><?= lang('Items.additionalNotes') ?></h6>
                    </div>
                    <div class="card-body p-3 p-md-4">
                        <p class="mb-0"><?= nl2br(esc($notes)) ?></p>
                    </div>
                </div>
            <?php else: ?>
                <div class="erp-card">
                    <div class="erp-empty"><?= lang('Items.noNotesAdded') ?></div>
                </div>
            <?php endif ?>
        </div>

        <!-- Tab 4 — History (HTMX lazy-loaded) -->
        <div class="tab-pane fade" id="itemhistory" role="tabpanel" aria-labelledby="history-tab" tabindex="0">
            <div class="erp-card">
                <div class="erp-empty">
                    <div class="spinner-border spinner-border-sm text-primary me-2" role="status">
                        <span class="visually-hidden"><?= lang('Items.loading') ?></span>
                    </div>
                    <?= lang('Items.loading') ?>
                </div>
            </div>
        </div>

    </div><!-- /.tab-content -->

</div>

<?= view('App\Modules\Items\Views\_item_specs_modal') ?>

<?php $this->endSection() ?>
