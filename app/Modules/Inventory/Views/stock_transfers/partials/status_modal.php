<?php
/**
 * @var \App\Modules\Inventory\Entities\StockTransferEntity $transfer
 * @var string $action 'reject' | 'dispatch' | 'receive'
 * @var string $adminLink
 */
?>
<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>
<div class="modal fade show" id="modal" tabindex="-1" style="display:block;" aria-modal="true" role="dialog">
    <div class="modal-dialog <?= in_array($action, ['dispatch', 'receive'], true) ? 'modal-lg' : 'modal-dialog-centered' ?>">
        <div class="modal-content shadow-lg border-0 rounded-3">

            <!-- ================= REJECTION MODAL ================= -->
            <?php if ($action === 'reject'): ?>
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-times-circle me-2"></i>Reject Transfer #<?= esc($transfer->transfer_number) ?>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" aria-label="Close" onclick="closeModal()"></button>
                </div>
                <form
                    method="post"
                    hx-post="<?= $adminLink . 'reject/' . (int) $transfer->id ?>"
                    hx-target="#transfer-row-<?= (int) $transfer->id ?>"
                    hx-swap="outerHTML"
                >
                    <?= csrf_field() ?>
                    <div class="modal-body p-4">
                        <div class="alert alert-warning mb-3">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Rejecting this transfer voucher will transition its status to <strong>Rejected</strong> and stop all subsequent dispatch/receiving workflows.
                        </div>

                        <div class="mb-3">
                            <label for="rejection_reason" class="form-label fw-semibold">
                                Rejection Reason <span class="text-danger">*</span>
                            </label>
                            <textarea
                                id="rejection_reason"
                                name="reason"
                                class="form-control"
                                rows="3"
                                placeholder="Explain why this transfer is being rejected (e.g. stock needed locally, incorrect destination)..."
                                required
                                autofocus
                            ></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-top">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" onclick="closeModal()">Cancel</button>
                        <button type="submit" class="btn btn-danger rounded-pill px-4">
                            <i class="fas fa-ban me-1"></i>Confirm Rejection
                        </button>
                    </div>
                </form>

            <!-- ================= DISPATCH MODAL ================= -->
            <?php elseif ($action === 'dispatch'): ?>
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-truck me-2"></i>Dispatch Items: #<?= esc($transfer->transfer_number) ?>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" aria-label="Close" onclick="closeModal()"></button>
                </div>
                <form
                    method="post"
                    hx-post="<?= $adminLink . 'dispatch/' . (int) $transfer->id ?>"
                    hx-target="#transfer-row-<?= (int) $transfer->id ?>"
                    hx-swap="outerHTML"
                >
                    <?= csrf_field() ?>
                    <div class="modal-body p-4">
                        <div class="alert alert-info mb-3">
                            <i class="fas fa-info-circle me-2"></i>
                            Confirm dispatched quantities from <strong><?= esc($transfer->source_warehouse_name) ?></strong>. Inventory balances will be deducted atomically.
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Material / Item</th>
                                        <th class="text-end">Requested Qty</th>
                                        <th class="text-end" style="width: 25%;">Dispatched Qty</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($transfer->items as $item): ?>
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">[<?= esc($item->item_code ?? 'ITEM') ?>] <?= esc($item->item_title ?? '') ?></div>
                                            </td>
                                            <td class="text-end font-monospace">
                                                <?= number_format((float) $item->requested_qty, 2) ?>
                                            </td>
                                            <td class="text-end">
                                                <input
                                                    type="hidden"
                                                    name="dispatched_items[<?= (int) $item->id ?>][item_line_id]"
                                                    value="<?= (int) $item->id ?>"
                                                >
                                                <input
                                                    type="number"
                                                    step="0.01"
                                                    min="0.00"
                                                    name="dispatched_items[<?= (int) $item->id ?>][dispatched_qty]"
                                                    class="form-control form-control-sm text-end font-monospace"
                                                    value="<?= number_format((float) $item->requested_qty, 2, '.', '') ?>"
                                                    required
                                                >
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-top">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" onclick="closeModal()">Cancel</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                            <i class="fas fa-paper-plane me-1"></i>Confirm & Dispatch Stock
                        </button>
                    </div>
                </form>

            <!-- ================= RECEIVING MODAL ================= -->
            <?php elseif ($action === 'receive'): ?>
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-clipboard-check me-2"></i>Receive Items: #<?= esc($transfer->transfer_number) ?>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" aria-label="Close" onclick="closeModal()"></button>
                </div>
                <form
                    method="post"
                    hx-post="<?= $adminLink . 'receive/' . (int) $transfer->id ?>"
                    hx-target="#transfer-row-<?= (int) $transfer->id ?>"
                    hx-swap="outerHTML"
                >
                    <?= csrf_field() ?>
                    <div class="modal-body p-4">
                        <div class="alert alert-success bg-success-subtle text-success-emphasis border-success mb-3">
                            <i class="fas fa-check-circle me-2"></i>
                            Receiving into <strong><?= esc($transfer->target_warehouse_name) ?></strong>. Verify actual quantities received. Any differences will be logged as receiving variance.
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Material / Item</th>
                                        <th class="text-end">Dispatched</th>
                                        <th class="text-end" style="width: 28%;">Received Qty</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($transfer->items as $item): ?>
                                        <tr>
                                            <td>
                                                <div class="fw-semibold">[<?= esc($item->item_code ?? 'ITEM') ?>] <?= esc($item->item_title ?? '') ?></div>
                                            </td>
                                            <td class="text-end font-monospace text-muted">
                                                <?= number_format((float) $item->dispatched_qty, 2) ?>
                                            </td>
                                            <td class="text-end">
                                                <input
                                                    type="hidden"
                                                    name="received_items[<?= (int) $item->id ?>][item_line_id]"
                                                    value="<?= (int) $item->id ?>"
                                                >
                                                <input
                                                    type="number"
                                                    step="0.01"
                                                    min="0.00"
                                                    name="received_items[<?= (int) $item->id ?>][received_qty]"
                                                    class="form-control form-control-sm text-end font-monospace"
                                                    value="<?= number_format((float) $item->dispatched_qty, 2, '.', '') ?>"
                                                    required
                                                >
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-top">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-4" onclick="closeModal()">Cancel</button>
                        <button type="submit" class="btn btn-success rounded-pill px-4">
                            <i class="fas fa-check-double me-1"></i>Confirm Receiving
                        </button>
                    </div>
                </form>
            <?php endif; ?>

        </div>
    </div>
</div>
