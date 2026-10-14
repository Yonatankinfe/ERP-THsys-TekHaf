<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<?php $this->section('styles') ?>
<?= load_module_css('Inventory', 'inventory') ?>
<?php $this->endSection() ?>

<?php
// ---------------------------------------------------------------------------
// View state — everything below is derived from the entity's existing
// capability methods and totals helpers; no entity or controller changes.
// ---------------------------------------------------------------------------
 $lineCount       = count($transfer->items);
 $totalRequested  = (float) $transfer->getTotalRequestedQty();
 $totalDispatched = (float) $transfer->getTotalDispatchedQty();
 $totalReceived   = (float) $transfer->getTotalReceivedQty();
 $totalCost  = (float) $transfer->getTotalCost();

// Variance lines (only meaningful once the voucher has been received).
 $varianceLines = 0;
if ($transfer->isReceived()) {
    foreach ($transfer->items as $item) {
        // 0.005 epsilon absorbs float dust (e.g. 3 - 2.9 = 0.10000000000009).
        if (abs((float) $item->getVariance()) > 0.005) {
            $varianceLines++;
        }
    }
}

// Workflow position from capability methods only: 0 Created · 1 Submitted ·
// 2 Approved · 3 Dispatched · 4 Received.
 $workflowStep = 0;
if ($transfer->isReceived())          { $workflowStep = 4; }
elseif ($transfer->canBeReceived())   { $workflowStep = 3; }
elseif ($transfer->canBeDispatched()) { $workflowStep = 2; }
elseif ($transfer->canBeApproved())   { $workflowStep = 1; }

// Terminal state: once rejected or cancelled, no capability remains.
 $isClosed = ! $transfer->canSubmit() && ! $transfer->canBeApproved()
    && ! $transfer->canBeDispatched() && ! $transfer->canBeReceived()
    && ! $transfer->isReceived();

 $dispatchedPct = $totalRequested > 0 ? min(100, (int) round($totalDispatched / $totalRequested * 100)) : 0;
 $fulfilledPct  = $totalRequested > 0 ? min(100, (int) round($totalReceived   / $totalRequested * 100)) : 0;

 $workflowSteps = [
    ['Created',    'Draft saved'],
    ['Submitted',  'Awaiting approval'],
    ['Approved',   'Cleared for dispatch'],
    ['Dispatched', 'In transit'],
    ['Received',   'Stock booked in'],
];
?>

<!-- ======================= Page header ======================= -->
<div class="st-head mt-2">
    <div class="st-head__main">
        <nav class="st-breadcrumb" aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA) ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= $adminLink ?>">Stock Transfers</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= esc($transfer->transfer_number) ?></li>
            </ol>
        </nav>

        <div class="st-head__title-row">
            <h1 class="st-head__title"><?= esc($transfer->transfer_number) ?></h1>
            <?= $transfer->getStatusBadge() ?>
            <?php if ($transfer->hasVariance()): ?>
                <span class="st-chip st-chip--warning">
                    <i class="fas fa-triangle-exclamation" aria-hidden="true"></i>Variance Detected
                </span>
            <?php endif; ?>
        </div>

        <p class="st-head__sub">
            <span class="st-head__route">
                <strong><?= esc($transfer->source_warehouse_name) ?></strong>
                <i class="fas fa-arrow-right-long" aria-hidden="true"></i>
                <strong><?= esc($transfer->target_warehouse_name) ?></strong>
            </span>
            <span aria-hidden="true">·</span>
            <span><?= esc(date('M d, Y', strtotime((string) $transfer->transfer_date))) ?></span>
            <span aria-hidden="true">·</span>
            <span><?= $lineCount ?> line<?= $lineCount === 1 ? '' : 's' ?></span>
        </p>
    </div>

    <!-- Workflow actions — same hx wiring as before, restyled. -->
    <div class="st-head__actions">
        <a href="<?= $adminLink ?>" class="st-btn st-btn--ghost">
            <i class="fas fa-arrow-left" aria-hidden="true"></i>Back
        </a>

        <?php if ($transfer->isEditable()): ?>
            <a href="<?= $adminLink . 'edit/' . $transfer->hash_id ?>" class="st-btn st-btn--outline">
                <i class="fas fa-pencil" aria-hidden="true"></i>Edit
            </a>
        <?php endif; ?>

        <?php if ($transfer->canSubmit()): ?>
            <button type="button" class="st-btn st-btn--primary"
                    hx-post="<?= $adminLink . 'submit-approval/' . (int) $transfer->id ?>"
                    hx-vals='{"from": "show"}'
                    hx-target="this"
                    hx-swap="none"
                    hx-confirm="Submit transfer for managerial approval?">
                <i class="fas fa-paper-plane" aria-hidden="true"></i>Submit for Approval
            </button>
        <?php endif; ?>

        <?php if ($transfer->canBeApproved()): ?>
            <button type="button" class="st-btn st-btn--success"
                    hx-post="<?= $adminLink . 'approve/' . (int) $transfer->id ?>"
                    hx-vals='{"from": "show"}'
                    hx-target="this"
                    hx-swap="none"
                    hx-confirm="Confirm approval of stock transfer?">
                <i class="fas fa-check" aria-hidden="true"></i>Approve
            </button>

            <button type="button" class="st-btn st-btn--danger"
                    hx-get="<?= $adminLink . 'status-modal/' . (int) $transfer->id . '?action=reject&from=show' ?>"
                    hx-target="#modals-container" hx-swap="innerHTML">
                <i class="fas fa-ban" aria-hidden="true"></i>Reject
            </button>
        <?php endif; ?>

        <?php if ($transfer->canBeDispatched()): ?>
            <button type="button" class="st-btn st-btn--primary"
                    hx-get="<?= $adminLink . 'status-modal/' . (int) $transfer->id . '?action=dispatch&from=show' ?>"
                    hx-target="#modals-container" hx-swap="innerHTML">
                <i class="fas fa-truck" aria-hidden="true"></i>Dispatch Items
            </button>
        <?php endif; ?>

        <?php if ($transfer->canBeReceived()): ?>
            <button type="button" class="st-btn st-btn--success"
                    hx-get="<?= $adminLink . 'status-modal/' . (int) $transfer->id . '?action=receive&from=show' ?>"
                    hx-target="#modals-container" hx-swap="innerHTML">
                <i class="fas fa-box-open" aria-hidden="true"></i>Receive &amp; Verify
            </button>
        <?php endif; ?>
    </div>
</div>

<!-- ======================= Workflow progress ======================= -->
<?php if ($isClosed): ?>
    <div class="st-closed-note" role="note">
        <i class="fas fa-ban" aria-hidden="true"></i>
        <span>
            This transfer has been rejected or cancelled — the workflow is closed
            and no further actions are available.
        </span>
    </div>
<?php else: ?>
    <ol class="st-stepper d-none" aria-label="Transfer workflow progress">
        <?php foreach ($workflowSteps as $i => [$stepLabel, $stepHint]): ?>
            <li class="st-step<?= $i < $workflowStep ? ' is-reached' : '' ?><?= $i === $workflowStep ? ' is-current' : '' ?>">
                <span class="st-step__dot" aria-hidden="true">
                    <?php if ($i < $workflowStep): ?>
                        <i class="fas fa-check"></i>
                    <?php else: ?>
                        <?= $i + 1 ?>
                    <?php endif; ?>
                </span>
                <span class="st-step__text">
                    <span class="st-step__label"><?= esc($stepLabel) ?></span>
                    <span class="st-step__hint"><?= esc($stepHint) ?></span>
                </span>
            </li>
        <?php endforeach; ?>
    </ol>
<?php endif; ?>

<!-- ======================= Fulfilment summary ======================= -->
<div class="st-kpis">
    <div class="st-kpi">
        <span class="st-kpi__label">Line Items</span>
        <span class="st-kpi__value"><?= $lineCount ?></span>
        <?php if ($varianceLines > 0): ?>
            <span class="st-kpi__meta st-kpi__meta--warn">
                <?= $varianceLines ?> line<?= $varianceLines === 1 ? '' : 's' ?> with variance
            </span>
        <?php else: ?>
            <span class="st-kpi__meta"><?= $transfer->isReceived() ? 'no variance detected' : 'on this voucher' ?></span>
        <?php endif; ?>
    </div>

    <div class="st-kpi">
        <span class="st-kpi__label">Requested Qty</span>
        <span class="st-kpi__value"><?= number_format($totalRequested, 2) ?></span>
        <span class="st-kpi__meta">sum of all lines</span>
    </div>

    <div class="st-kpi">
        <span class="st-kpi__label">Dispatched Qty</span>
        <span class="st-kpi__value"><?= number_format($totalDispatched, 2) ?></span>
        <span class="st-kpi__meta"><?= $totalDispatched > 0 ? $dispatchedPct . '% of requested' : 'awaiting dispatch' ?></span>
        <span class="st-kpi__bar"><span class="st-kpi__fill" style="width: <?= $dispatchedPct ?>%"></span></span>
    </div>

    <div class="st-kpi">
        <span class="st-kpi__label">Received Qty</span>
        <span class="st-kpi__value"><?= number_format($totalReceived, 2) ?></span>
        <span class="st-kpi__meta"><?= $totalReceived > 0 ? $fulfilledPct . '% fulfilled' : 'awaiting receipt' ?></span>
        <span class="st-kpi__bar"><span class="st-kpi__fill st-kpi__fill--success" style="width: <?= $fulfilledPct ?>%"></span></span>
    </div>
</div>

<!-- ======================= Route & parties ======================= -->
<div class="st-card st-overview">
    <div class="st-overview__route">
        <div class="st-node">
            <span class="st-node__icon" aria-hidden="true"><i class="fas fa-warehouse"></i></span>
            <span class="st-node__text">
                <span class="st-node__role">Source</span>
                <span class="st-node__name"><?= esc($transfer->source_warehouse_name) ?></span>
                <span class="st-node__code"><?= esc($transfer->source_warehouse_code) ?></span>
            </span>
        </div>

        <span class="st-overview__flow" aria-hidden="true"><i class="fas fa-arrow-right-long"></i></span>

        <div class="st-node st-node--to">
            <span class="st-node__icon" aria-hidden="true"><i class="fas fa-location-dot"></i></span>
            <span class="st-node__text">
                <span class="st-node__role">Destination</span>
                <span class="st-node__name"><?= esc($transfer->target_warehouse_name) ?></span>
                <span class="st-node__code"><?= esc($transfer->target_warehouse_code) ?></span>
            </span>
        </div>
    </div>

    <dl class="st-defgrid">
        <div class="st-defgrid__item">
            <dt class="st-defgrid__label">Transfer Date</dt>
            <dd class="st-defgrid__value"><?= esc(date('M d, Y', strtotime((string) $transfer->transfer_date))) ?></dd>
        </div>
        <div class="st-defgrid__item">
            <dt class="st-defgrid__label">Created</dt>
            <dd class="st-defgrid__value st-defgrid__value--muted"><?= esc(date('Y-m-d H:i', strtotime((string) $transfer->created_at))) ?></dd>
        </div>
        <div class="st-defgrid__item">
            <dt class="st-defgrid__label">Requested By</dt>
            <dd class="st-defgrid__value"><?= esc($transfer->requester_name) ?></dd>
        </div>
        <div class="st-defgrid__item">
            <dt class="st-defgrid__label">Approved By</dt>
            <dd class="st-defgrid__value<?= empty($transfer->approver_name) ? ' st-defgrid__value--muted' : '' ?>">
                <?= esc($transfer->approver_name ?? '—') ?>
            </dd>
        </div>
    </dl>
</div>

<!-- ======================= Notes / workflow log ======================= -->
<?php if (! empty($transfer->notes)): ?>
    <div class="st-notes">
        <div class="st-notes__title">
            <i class="fas fa-sticky-note" aria-hidden="true"></i>Notes &amp; Workflow Log
        </div>
        <p class="st-notes__body"><?= nl2br(esc($transfer->notes)) ?></p>
    </div>
<?php endif; ?>

<!-- ======================= Voucher line items ======================= -->
<div class="st-lines">
    <div class="st-lines__head">
        <div class="st-lines__head-text">
            <h2 class="st-lines__title">Voucher Line Items</h2>
            <p class="st-lines__sub">Requested · dispatched · received quantities per line</p>
        </div>
        <?php if ($varianceLines > 0): ?>
            <span class="st-chip st-chip--warning">
                <i class="fas fa-triangle-exclamation" aria-hidden="true"></i>
                <?= $varianceLines ?> line<?= $varianceLines === 1 ? '' : 's' ?> with variance
            </span>
        <?php endif; ?>
    </div>

    <div class="st-table-wrap">
        <table class="st-table st-table--audit">
            <thead>
                <tr>
                    <th scope="col" class="st-th--num">#</th>
                    <th scope="col">Material / Item</th>
                    <th scope="col" class="st-th--num">Requested</th>
                    <th scope="col" class="st-th--num">Dispatched</th>
                    <th scope="col" class="st-th--num">Received</th>
                    <th scope="col" class="st-th--var">Variance</th>
                    <th scope="col" class="st-th--var"><?= lang('Inventory.unitCost') ?? 'Unit Cost' ?></th>
                    <th scope="col" class="st-th--var"><?= lang('Inventory.totalCost') ?? 'Total Cost' ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transfer->items as $i => $item): ?>
                    <?php $variance = (float) $item->getVariance(); ?>
                    <tr>
                        <td class="st-td--ln"><?= $i + 1 ?></td>
                        <td>
                            <div class="st-item__title"><?= esc($item->item_title ?? '') ?></div>
                            <div class="st-item__code">
                                <?= esc($item->item_code ?? 'ITEM') ?>
                                <?php if (! empty($item->bin_code)): ?>
                                    <span class="st-item__bin">
                                        <i class="fas fa-box" aria-hidden="true"></i>Bin <?= esc($item->bin_code) ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td class="st-td--num"><?= number_format((float) $item->requested_qty, 2) ?></td>
                        <td class="st-td--num<?= $item->dispatched_qty > 0 ? ' is-disp' : '' ?>">
                            <?= number_format((float) $item->dispatched_qty, 2) ?>
                        </td>
                        <td class="st-td--num<?= $item->received_qty > 0 ? ' is-recv' : '' ?>">
                            <?= number_format((float) $item->received_qty, 2) ?>
                        </td>
                        <td class="st-td--var">
                            <?php if ($transfer->isReceived()): ?>
                                <?php if ($variance > 0.005): ?>
                                    <span class="st-variance is-short">
                                        <i class="fas fa-arrow-down" aria-hidden="true"></i>
                                        <span>Short <?= number_format($variance, 2) ?></span>
                                    </span>
                                <?php elseif ($variance < -0.005): ?>
                                    <span class="st-variance is-over">
                                        <i class="fas fa-arrow-up" aria-hidden="true"></i>
                                        <span>Over +<?= number_format(abs($variance), 2) ?></span>
                                    </span>
                                <?php else: ?>
                                    <span class="st-variance is-match">
                                        <i class="fas fa-check" aria-hidden="true"></i>
                                        <span>Match</span>
                                    </span>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="st-pending" aria-hidden="true">—</span>
                                <span class="visually-hidden">pending receipt</span>
                            <?php endif; ?>
                        </td>
                        <td class="st-td--num"><?= number_format((float) $item->unit_cost, 2) ?></td>
                        <td class="st-td--num"><?= number_format((float) $item->total_cost, 2) ?></td>
                    </tr>
                <?php endforeach; ?>

                <?php if ($lineCount === 0): ?>
                    <tr><td colspan="6" class="st-empty">No line items on this voucher.</td></tr>
                <?php endif; ?>
            </tbody>

            <?php if ($lineCount > 0): ?>
                <tfoot>
                    <tr>
                        <td colspan="2" class="st-tf__label">Totals</td>
                        <td class="st-td--num"><?= number_format($totalRequested, 2) ?></td>
                        <td class="st-td--num<?= $totalDispatched > 0 ? ' is-disp' : '' ?>"><?= number_format($totalDispatched, 2) ?></td>
                        <td class="st-td--num<?= $totalReceived > 0 ? ' is-recv' : '' ?>"><?= number_format($totalReceived, 2) ?></td>
                        <td></td>
                        <td></td>
                        <td class="st-td--num"><?= number_format($totalCost, 2) ?></td>
                    </tr>
                </tfoot>
            <?php endif; ?>
        </table>
    </div>
</div>

<?php $this->endSection() ?>