<?php $this->extend('master') ?>

<?php $this->section('main') ?>

<!-- Breadcrumbs Header -->
<div class="row align-items-center mb-4">
    <div class="col">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 text-muted small">
                <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA) ?>" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= $adminLink ?>" class="text-decoration-none">Stock Transfers</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= esc($transfer->transfer_number) ?></li>
            </ol>
        </nav>
        <div class="d-flex align-items-center gap-3">
            <h2 class="h3 fw-bold text-dark mb-0 font-monospace">
                <?= esc($transfer->transfer_number) ?>
            </h2>
            <?= $transfer->getStatusBadge() ?>
            <?php if ($transfer->hasVariance()): ?>
                <span class="badge bg-warning text-dark">
                    <i class="fas fa-exclamation-triangle me-1"></i>Variance Detected
                </span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Workflow Action Buttons -->
    <div class="col-auto d-flex gap-2">
        <a href="<?= $adminLink ?>" class="btn btn-outline-secondary rounded-pill px-3">
            <i class="fas fa-arrow-left me-1"></i>Back
        </a>

        <!-- Submit for Approval (Draft) -->
        <?php if ($transfer->canSubmit()): ?>
            <button
                type="button"
                class="btn btn-warning rounded-pill px-3"
                hx-post="<?= $adminLink . 'submit-approval/' . (int) $transfer->id ?>"
                hx-confirm="Submit transfer for managerial approval?"
            >
                <i class="fas fa-paper-plane me-1"></i>Submit for Approval
            </button>
        <?php endif; ?>

        <!-- Approve / Reject (Requested) -->
        <?php if ($transfer->canBeApproved()): ?>
            <button
                type="button"
                class="btn btn-success rounded-pill px-3"
                hx-post="<?= $adminLink . 'approve/' . (int) $transfer->id ?>"
                hx-confirm="Confirm approval of stock transfer?"
            >
                <i class="fas fa-check me-1"></i>Approve
            </button>

            <button
                type="button"
                class="btn btn-danger rounded-pill px-3"
                hx-get="<?= $adminLink . 'status-modal/' . (int) $transfer->id . '?action=reject' ?>"
                hx-target="#modals-container"
                hx-swap="innerHTML"
            >
                <i class="fas fa-times me-1"></i>Reject
            </button>
        <?php endif; ?>

        <!-- Dispatch (Approved) -->
        <?php if ($transfer->canBeDispatched()): ?>
            <button
                type="button"
                class="btn btn-primary rounded-pill px-3"
                hx-get="<?= $adminLink . 'status-modal/' . (int) $transfer->id . '?action=dispatch' ?>"
                hx-target="#modals-container"
                hx-swap="innerHTML"
            >
                <i class="fas fa-truck me-1"></i>Dispatch Items
            </button>
        <?php endif; ?>

        <!-- Receive (Dispatched) -->
        <?php if ($transfer->canBeReceived()): ?>
            <button
                type="button"
                class="btn btn-success rounded-pill px-3"
                hx-get="<?= $adminLink . 'status-modal/' . (int) $transfer->id . '?action=receive' ?>"
                hx-target="#modals-container"
                hx-swap="innerHTML"
            >
                <i class="fas fa-box-open me-1"></i>Receive & Verify
            </button>
        <?php endif; ?>
    </div>
</div>

<!-- Details Summary Grid -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="card shadow-sm border-0 rounded-3 h-100 p-3">
            <div class="text-muted small text-uppercase fw-semibold mb-1">Source Warehouse</div>
            <div class="h5 fw-bold mb-0 text-dark">
                <i class="fas fa-warehouse text-secondary me-2"></i>
                <?= esc($transfer->source_warehouse_name) ?>
            </div>
            <div class="small text-muted font-monospace">[<?= esc($transfer->source_warehouse_code) ?>]</div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card shadow-sm border-0 rounded-3 h-100 p-3">
            <div class="text-muted small text-uppercase fw-semibold mb-1">Target Warehouse</div>
            <div class="h5 fw-bold mb-0 text-dark">
                <i class="fas fa-warehouse text-primary me-2"></i>
                <?= esc($transfer->target_warehouse_name) ?>
            </div>
            <div class="small text-muted font-monospace">[<?= esc($transfer->target_warehouse_code) ?>]</div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card shadow-sm border-0 rounded-3 h-100 p-3">
            <div class="text-muted small text-uppercase fw-semibold mb-1">Transfer Date</div>
            <div class="h5 fw-bold mb-0 text-dark">
                <i class="far fa-calendar-alt text-info me-2"></i>
                <?= esc(date('M d, Y', strtotime((string) $transfer->transfer_date))) ?>
            </div>
            <div class="small text-muted">Created: <?= esc(date('Y-m-d H:i', strtotime((string) $transfer->created_at))) ?></div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card shadow-sm border-0 rounded-3 h-100 p-3">
            <div class="text-muted small text-uppercase fw-semibold mb-1">Users & Approval</div>
            <div class="h6 fw-bold mb-1 text-dark">
                Requested by: <span class="fw-normal"><?= esc($transfer->requester_name) ?></span>
            </div>
            <div class="small text-muted">
                Approver: <?= esc($transfer->approver_name ?? '—') ?>
            </div>
        </div>
    </div>
</div>

<!-- Notes / Logs Section -->
<?php if (! empty($transfer->notes)): ?>
    <div class="card shadow-sm border-0 rounded-3 mb-4">
        <div class="card-header bg-white border-bottom py-2">
            <span class="fw-semibold text-muted small text-uppercase"><i class="fas fa-sticky-note me-1"></i>Notes & Workflow Log</span>
        </div>
        <div class="card-body p-3 bg-light">
            <pre class="mb-0 small text-dark" style="white-space: pre-wrap; font-family: inherit;"><?= esc($transfer->notes) ?></pre>
        </div>
    </div>
<?php endif; ?>

<!-- Items Table Card -->
<div class="card shadow-sm border-0 rounded-3 mb-4">
    <div class="card-header bg-white border-bottom py-3">
        <h5 class="card-title fw-bold text-dark mb-0">
            <i class="fas fa-list-check text-primary me-2"></i>Voucher Line Items
        </h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light border-bottom">
                    <tr>
                        <th scope="col" class="py-3 px-3" style="width: 10%;">#</th>
                        <th scope="col" class="py-3" style="width: 40%;">Material / Item</th>
                        <th scope="col" class="py-3 text-end" style="width: 15%;">Requested Qty</th>
                        <th scope="col" class="py-3 text-end" style="width: 15%;">Dispatched Qty</th>
                        <th scope="col" class="py-3 text-end" style="width: 15%;">Received Qty</th>
                        <th scope="col" class="py-3 text-center" style="width: 5%;">Variance</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $lineIndex = 1; ?>
                    <?php foreach ($transfer->items as $item): ?>
                        <tr>
                            <td class="px-3 text-muted"><?= $lineIndex++ ?></td>
                            <td>
                                <div class="fw-bold text-dark">[<?= esc($item->item_code ?? 'ITEM') ?>] <?= esc($item->item_title ?? '') ?></div>
                                <?php if (! empty($item->bin_code)): ?>
                                    <div class="small text-muted font-monospace"><i class="fas fa-box text-secondary me-1"></i>Bin: <?= esc($item->bin_code) ?></div>
                                <?php endif; ?>
                            </td>
                            <td class="text-end font-monospace">
                                <?= number_format((float) $item->requested_qty, 2) ?>
                            </td>
                            <td class="text-end font-monospace text-primary">
                                <?= number_format((float) $item->dispatched_qty, 2) ?>
                            </td>
                            <td class="text-end font-monospace text-success">
                                <?= number_format((float) $item->received_qty, 2) ?>
                            </td>
                            <td class="text-center font-monospace">
                                <?php if ($transfer->isReceived()): ?>
                                    <?php $var = $item->getVariance(); ?>
                                    <?php if ($var > 0): ?>
                                        <span class="badge bg-danger">-<?= number_format($var, 2) ?></span>
                                    <?php elseif ($var < 0): ?>
                                        <span class="badge bg-warning text-dark">+<?= number_format(abs($var), 2) ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-success"><i class="fas fa-check"></i></span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="table-light border-top fw-bold">
                    <tr>
                        <td colspan="2" class="px-3 text-end">Totals:</td>
                        <td class="text-end font-monospace"><?= number_format($transfer->getTotalRequestedQty(), 2) ?></td>
                        <td class="text-end font-monospace text-primary"><?= number_format($transfer->getTotalDispatchedQty(), 2) ?></td>
                        <td class="text-end font-monospace text-success"><?= number_format($transfer->getTotalReceivedQty(), 2) ?></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<?php $this->endSection() ?>
