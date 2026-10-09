<?php
/**
 * @var \App\Modules\Inventory\Entities\StockTransferEntity $transfer
 * @var string $adminLink
 */
?>
<tr id="transfer-row-<?= (int) $transfer->id ?>" class="align-middle">
    <!-- Transfer Number -->
    <td class="text-start">
        <a href="<?= $adminLink . 'show/' . (int) $transfer->id ?>" class="fw-bold font-monospace text-decoration-none">
            <?= esc($transfer->transfer_number) ?>
        </a>
    </td>

    <!-- Transfer Date -->
    <td class="text-start text-muted small text-nowrap">
        <i class="far fa-calendar me-1"></i>
        <?= esc(date('Y-m-d', strtotime((string) $transfer->transfer_date))) ?>
    </td>

    <!-- Route: Source -> Destination -->
    <td class="text-start">
        <div class="d-flex align-items-center gap-1 small">
            <span class="badge bg-light text-dark border">
                <i class="fas fa-warehouse text-secondary me-1"></i>
                <?= esc($transfer->source_warehouse_name ?? 'Source') ?>
            </span>
            <i class="fas fa-arrow-right text-muted small"></i>
            <span class="badge bg-light text-dark border">
                <i class="fas fa-warehouse text-primary me-1"></i>
                <?= esc($transfer->target_warehouse_name ?? 'Target') ?>
            </span>
        </div>
    </td>

    <!-- Requester -->
    <td class="text-start small">
        <?= esc($transfer->requester_name ?? 'System') ?>
        <?php if (! empty($transfer->approver_name)): ?>
            <div class="text-muted smaller" style="font-size: 0.75rem;">
                Appr: <?= esc($transfer->approver_name) ?>
            </div>
        <?php endif; ?>
    </td>

    <!-- Quantities Summary (Right-aligned numeric) -->
    <td class="text-end font-monospace small">
        <div><strong>Req:</strong> <?= number_format($transfer->getTotalRequestedQty(), 2) ?></div>
        <?php if ($transfer->isDispatched() || $transfer->isReceived()): ?>
            <div class="text-muted"><strong>Disp:</strong> <?= number_format($transfer->getTotalDispatchedQty(), 2) ?></div>
        <?php endif; ?>
        <?php if ($transfer->isReceived()): ?>
            <div class="text-success"><strong>Rec:</strong> <?= number_format($transfer->getTotalReceivedQty(), 2) ?></div>
        <?php endif; ?>
    </td>

    <!-- Workflow Status Badge -->
    <td class="text-center">
        <?= $transfer->getStatusBadge() ?>
        <?php if ($transfer->hasVariance()): ?>
            <span class="badge bg-warning text-dark mt-1" title="Discrepancy detected during receiving">
                <i class="fas fa-exclamation-triangle"></i> Variance
            </span>
        <?php endif; ?>
    </td>

    <!-- Workflow Actions -->
    <td class="text-end text-nowrap">
        <div class="btn-group btn-group-sm" role="group">
            <!-- View Details Button -->
            <a
                href="<?= $adminLink . 'show/' . (int) $transfer->id ?>"
                class="btn btn-outline-secondary"
                title="View Transfer Details"
            >
                <i class="fas fa-eye"></i>
            </a>

            <!-- Edit Button (Draft Only) -->
            <?php if ($transfer->isEditable()): ?>
                <a
                    href="<?= $adminLink . 'edit/' . (int) $transfer->id ?>"
                    class="btn btn-outline-primary"
                    title="Edit Transfer Requisition"
                >
                    <i class="fas fa-edit"></i>
                </a>
            <?php endif; ?>

            <!-- State Machine Action 1: Submit for Approval (Draft) -->
            <?php if ($transfer->canSubmit()): ?>
                <button
                    type="button"
                    class="btn btn-outline-warning"
                    title="Submit Requisition for Approval"
                    hx-post="<?= $adminLink . 'submit-approval/' . (int) $transfer->id ?>"
                    hx-target="#transfer-row-<?= (int) $transfer->id ?>"
                    hx-swap="outerHTML"
                    hx-confirm="Submit transfer #<?= esc($transfer->transfer_number) ?> for managerial approval?"
                >
                    <i class="fas fa-paper-plane"></i>
                </button>
            <?php endif; ?>

            <!-- State Machine Action 2: Approve / Reject (Requested) -->
            <?php if ($transfer->canBeApproved()): ?>
                <button
                    type="button"
                    class="btn btn-outline-success"
                    title="Approve Transfer"
                    hx-post="<?= $adminLink . 'approve/' . (int) $transfer->id ?>"
                    hx-target="#transfer-row-<?= (int) $transfer->id ?>"
                    hx-swap="outerHTML"
                    hx-confirm="Approve stock transfer #<?= esc($transfer->transfer_number) ?>?"
                >
                    <i class="fas fa-check"></i>
                </button>

                <button
                    type="button"
                    class="btn btn-outline-danger"
                    title="Reject Transfer"
                    hx-get="<?= $adminLink . 'status-modal/' . (int) $transfer->id . '?action=reject' ?>"
                    hx-target="#modals-container"
                    hx-swap="innerHTML"
                >
                    <i class="fas fa-times"></i>
                </button>
            <?php endif; ?>

            <!-- State Machine Action 3: Dispatch (Approved) -->
            <?php if ($transfer->canBeDispatched()): ?>
                <button
                    type="button"
                    class="btn btn-outline-primary"
                    title="Execute Dispatch"
                    hx-get="<?= $adminLink . 'status-modal/' . (int) $transfer->id . '?action=dispatch' ?>"
                    hx-target="#modals-container"
                    hx-swap="innerHTML"
                >
                    <i class="fas fa-truck"></i> Dispatch
                </button>
            <?php endif; ?>

            <!-- State Machine Action 4: Receive (Dispatched) -->
            <?php if ($transfer->canBeReceived()): ?>
                <button
                    type="button"
                    class="btn btn-outline-success"
                    title="Receive & Verify Items"
                    hx-get="<?= $adminLink . 'status-modal/' . (int) $transfer->id . '?action=receive' ?>"
                    hx-target="#modals-container"
                    hx-swap="innerHTML"
                >
                    <i class="fas fa-box-open"></i> Receive
                </button>
            <?php endif; ?>

            <!-- Delete (Draft Only) -->
            <?php if ($transfer->isDraft()): ?>
                <button
                    type="button"
                    class="btn btn-outline-danger"
                    title="Delete Draft"
                    hx-delete="<?= $adminLink . 'delete/' . (int) $transfer->id ?>"
                    hx-target="#transfer-row-<?= (int) $transfer->id ?>"
                    hx-swap="outerHTML swap:350ms"
                    hx-confirm="Delete draft transfer #<?= esc($transfer->transfer_number) ?>?"
                >
                    <i class="fas fa-trash-alt"></i>
                </button>
            <?php endif; ?>
        </div>
    </td>
</tr>
