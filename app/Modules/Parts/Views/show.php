<?php $this->extend('master') ?>

<?php $this->section('main') ?>

<?php $this->section('styles') ?>
<?= load_module_css('Inventory', 'inventory') ?>
<?php $this->endSection() ?>

<?php
// ---------------------------------------------------------------------------
// View state — plain reads off the entity; no controller changes.
// old() is dropped: this is a GET page with nothing to repopulate.
// ---------------------------------------------------------------------------
 $unitPrice   = (float) ($part->unit_price ?? 0);
 $stockQty    = (float) ($part->stock_quantity ?? 0);
 $createdAt   = $part->created_at ?? null;
 $updatedAt   = $part->updated_at ?? $createdAt;
 $description = trim((string) ($part->description ?? ''));
?>

<!-- ======================= Page header ======================= -->
<div class="st-head mt-2">
    <div class="st-head__main">
        <nav class="st-breadcrumb" aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA) ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA . '/parts') ?>"><?= lang('Parts.partTitle') ?></a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= esc($part->part_number ?? '') ?></li>
            </ol>
        </nav>

        <div class="st-head__title-row">
            <h1 class="st-head__title"><?= esc($part->part_name ?? '—') ?></h1>
            <span class="po-chip po-chip--primary">
                <i class="fas fa-barcode me-1" aria-hidden="true"></i><?= esc($part->part_number ?? '') ?>
            </span>
        </div>

        <p class="st-head__sub">Spare part record — pricing, stock on hand and change history.</p>
    </div>

    <div class="st-head__actions">
        <a href="<?= site_url(ADMIN_AREA . '/parts') ?>" class="st-btn st-btn--ghost">
            <i class="fas fa-arrow-left" aria-hidden="true"></i>Back
        </a>
        <?php if (auth()->user()->can('parts.edit')): ?>
            <a href="<?= url_to('part-edit', $part->id) ?>" class="st-btn st-btn--primary">
                <i class="fas fa-pen" aria-hidden="true"></i><?= lang('Bonfire.edit') ?>
            </a>
        <?php endif ?>
    </div>
</div>

<!-- Deleted-record banner (std. §15) -->
<?php if ($part->deleted_at !== null): ?>
    <div class="alert alert-warning d-flex align-items-center gap-2" role="alert">
        <i class="fas fa-triangle-exclamation flex-shrink-0" aria-hidden="true"></i>
        <span>
            <?= lang('Parts.partWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($part->deleted_at)->humanize() ?>.
            <a href="<?= url_to('recycler-restore', 'parts', $part->id) ?>"><?= lang('Parts.restorePart') ?></a>
        </span>
    </div>
<?php endif; ?>

<!-- ======================= Quick figures ======================= -->
<div class="st-kpis">
    <div class="st-kpi">
        <span class="st-kpi__label"><?= lang('Parts.unitPrice') ?></span>
        <span class="st-kpi__value"><?= number_format($unitPrice, 2) ?></span>
        <span class="st-kpi__meta">per unit</span>
    </div>

    <div class="st-kpi">
        <span class="st-kpi__label"><?= lang('Parts.quantityOnHand') ?></span>
        <span class="st-kpi__value"><?= number_format($stockQty, 2) ?></span>
        <span class="st-kpi__meta<?= $stockQty <= 0 ? ' st-kpi__meta--warn' : '' ?>">
            <?= $stockQty <= 0 ? 'out of stock' : 'units on hand' ?>
        </span>
    </div>

    <div class="st-kpi">
        <span class="st-kpi__label">Last Updated</span>
        <span class="st-kpi__value po-kpi__value--sm">
            <?= $updatedAt ? esc(date('M d, Y', strtotime((string) $updatedAt))) : '—' ?>
        </span>
        <span class="st-kpi__meta">
            <?= $createdAt ? 'created ' . esc(date('M d, Y', strtotime((string) $createdAt))) : '' ?>
        </span>
    </div>
</div>

<!-- ======================= Tabs ======================= -->
<div class="production-order-tabs-container">
    <div class="production-order-tabs">
        <ul class="nav" role="tablist">
            <li class="nav-item" role="presentation">
                <button type="button" class="nav-link active" id="part-general-tab"
                        data-bs-toggle="tab" data-bs-target="#tabs-general"
                        role="tab" aria-controls="tabs-general" aria-selected="true">
                    <i class="fas fa-circle-info" aria-hidden="true"></i><?= lang('Parts.labelGeneral') ?>
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button type="button" class="nav-link" id="part-history-tab"
                        data-bs-toggle="tab" data-bs-target="#parthistory"
                        role="tab" aria-controls="parthistory" aria-selected="false"
                        hx-get="<?= url_to('part-history', $part->id) ?>"
                        hx-trigger="click once"
                        hx-target="#parthistory"
                        hx-swap="innerHTML">
                    <i class="fas fa-clock-rotate-left" aria-hidden="true"></i><?= lang('Parts.labelHistory') ?>
                </button>
            </li>
        </ul>
    </div>
</div>

<div class="tab-content">

    <!-- ================= General pane ================= -->
    <div class="tab-pane fade show active" id="tabs-general" role="tabpanel"
         aria-labelledby="part-general-tab" tabindex="0">
        <div class="st-lines">

            <div class="st-lines__head">
                <div class="st-lines__head-text">
                    <h2 class="st-lines__title">Part details</h2>
                    <p class="st-lines__sub">Full catalogue record as stored in the system.</p>
                </div>
            </div>

            <div class="p-3 p-md-4">
                <dl class="po-deflist">
                    <div class="po-deflist__row">
                        <dt><?= lang('Parts.partNumber') ?></dt>
                        <dd><span class="st-item__code"><?= esc($part->part_number ?? '') ?></span></dd>
                    </div>

                    <div class="po-deflist__row">
                        <dt><?= lang('Parts.unitPrice') ?></dt>
                        <dd><?= number_format($unitPrice, 2) ?></dd>
                    </div>

                    <div class="po-deflist__row">
                        <dt><?= lang('Parts.quantityOnHand') ?></dt>
                        <dd><?= number_format($stockQty, 2) ?></dd>
                    </div>

                    <div class="po-deflist__row">
                        <dt><?= lang('Parts.description') ?></dt>
                        <dd>
                            <?php if ($description !== ''): ?>
                                <?= nl2br(esc($description)) ?>
                            <?php else: ?>
                                <span class="text-secondary">No description on file.</span>
                            <?php endif ?>
                        </dd>
                    </div>

                    <?php if ($createdAt): ?>
                        <div class="po-deflist__row">
                            <dt>Created</dt>
                            <dd><?= esc(date('M d, Y H:i', strtotime((string) $createdAt))) ?></dd>
                        </div>
                    <?php endif ?>

                    <?php if ($updatedAt): ?>
                        <div class="po-deflist__row">
                            <dt>Last Updated</dt>
                            <dd><?= esc(date('M d, Y H:i', strtotime((string) $updatedAt))) ?></dd>
                        </div>
                    <?php endif ?>
                </dl>
            </div>
        </div>
    </div>

    <!-- ================= History pane ================= -->
    <div class="tab-pane fade" id="parthistory" role="tabpanel"
         aria-labelledby="part-history-tab" tabindex="0">
        <!-- Skeleton shimmer while the hx-get loads (std. §17) — replaced
             wholesale when the swap lands. -->
        <div class="po-skeleton p-3" aria-hidden="true">
            <?php for ($i = 0; $i < 4; $i++): ?>
                <div class="po-skeleton__row">
                    <span class="po-skeleton__bar po-skeleton__bar--avatar"></span>
                    <span class="po-skeleton__bar po-skeleton__bar--text"></span>
                    <span class="po-skeleton__bar po-skeleton__bar--chip"></span>
                </div>
            <?php endfor ?>
        </div>
        <p class="visually-hidden" role="status">Loading history…</p>
    </div>

</div>

<?php $this->endSection() ?>