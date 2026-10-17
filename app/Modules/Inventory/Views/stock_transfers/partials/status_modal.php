<?php
/**
 * Stock Transfer action modal — approvalRequest / reject / dispatch / receive.
 *
 * Same .po-modal chrome as the rest of the ERP (see the Production quality
 * modal). Field names, hx-* wiring and line-item inputs are unchanged;
 * only the presentation is new.
 *
 * @var \App\Modules\Inventory\Entities\StockTransferEntity $transfer
* @var string $action    'approvalRequest' | 'approve' | 'returnDraft' | 'reject' | 'dispatch' | 'receive'
 * @var string $adminLink
 * @var string|null $from
 */

$isFromShow = ($from ?? '') === 'show';
$rowTarget  = '#transfer-row-' . (int) $transfer->id;
$formTarget = $isFromShow ? 'this' : $rowTarget;
$formSwap   = $isFromShow ? 'none' : 'outerHTML';
$formId   = 'stock-transfer-form';
$formSubmitId   = 'stock-transfer-submit';
$formSubmitIndicator   = '#stock-transfer-submit-indicator';
$formSubmitIndicatorId   = 'stock-transfer-submit-indicator';
?>
<div id="modal-backdrop" class="modal-backdrop fade"></div>
<div class="modal fade d-block po-modal" id="modal" tabindex="-1" role="dialog"
     aria-modal="true" aria-labelledby="st-modal-title">

    <div class="modal-dialog modal-dialog-centered <?= in_array($action, ['approvalRequest', 'approve', 'dispatch', 'receive'], true) ? 'modal-lg' : '' ?>">
        <div class="modal-content">


            <!-- ================= APPROVAL REQUEST ================= -->
    <?php if ($action === 'approvalRequest'): ?>
    <?php
        // Read-only totals for the review footer
        $totalRequested = 0.0;
        foreach ($transfer->items as $item) {
            $totalRequested += (float) $item->requested_qty;
        }
        $lineCount = count($transfer->items);
    ?>
    <div class="po-modal__head">
        <span class="po-modal__icon po-modal__icon--primary" aria-hidden="true">
            <i class="fas fa-paper-plane"></i>
        </span>
        <div class="po-modal__head-text">
            <h5 class="po-modal__title" id="st-modal-title">Submit for Approval</h5>
            <p class="po-modal__subtitle">
                #<?= esc($transfer->transfer_number) ?> ·
                <?= $lineCount ?> line<?= $lineCount === 1 ? '' : 's' ?>
            </p>
        </div>
        <button type="button" class="btn-close po-modal__close" aria-label="Close"
                onclick="closeModal()"></button>
    </div>

    <form id="<?= $formId ?>" 
            method="post"
            hx-post="<?= $adminLink . 'submit-approval/' . (int) $transfer->id ?>"
            hx-target="<?= $formTarget ?>"
            hx-swap="<?= $formSwap ?>"
            hx-indicator="<?= $formSubmitIndicator ?>"
          >
        <?= csrf_field() ?>
        <input type="hidden" name="from" value="<?= esc($from ?? '') ?>">

        <div class="po-modal__body">
            <div class="st-route">
                <span class="st-route__node">
                    <i class="fas fa-warehouse" aria-hidden="true"></i>
                    <?= esc($transfer->source_warehouse_name) ?>
                </span>
                <i class="fas fa-arrow-right st-route__arrow" aria-hidden="true"></i>
                <span class="st-route__node st-route__node--to">
                    <i class="fas fa-location-dot" aria-hidden="true"></i>
                    <?= esc($transfer->target_warehouse_name) ?>
                </span>
            </div>

            <div class="po-hint po-hint--info mb-3" role="note">
                <i class="fas fa-circle-info" aria-hidden="true"></i>
                <span>
                    Review the route and quantities below — nothing here can be edited.
                    Submitting locks this draft and routes the voucher for approval;
                    dispatch and receiving stay locked until it is approved or rejected.
                </span>
            </div>

            <!-- Read-only requisition summary -->
            <div class="po-context">               


                <div class="po-context__row">
                    <span class="po-context__label">Transfer date</span>
                    <span class="po-context__value"><?= esc(date('Y-m-d', strtotime((string) $transfer->transfer_date))) ?></span>
                </div>
                    <div class="po-context__row">
                        <span class="po-context__label">Transfer number</span>
                        <span class="po-context__value"><?= esc($transfer->transfer_number ) ?></span>
                    </div>                
                <?php if (! empty($transfer->truck_plate)): ?>
                    <div class="po-context__row">
                        <span class="po-context__label">Truck plate</span>
                        <span class="po-context__value"><?= esc($transfer->truck_plate) ?></span>
                    </div>
                <?php endif; ?>

                <?php if (! empty($transfer->notes)): ?>
                    <div class="po-context__row">
                        <span class="po-context__label">Notes / purpose</span>
                        <span class="po-context__wrap"><?= esc($transfer->notes) ?></span>
                    </div>
                <?php endif; ?>
            </div>            

            <!-- Read-only requisition summary -->
            <div class="st-table-wrap">
                <table class="st-table">
                    <thead>
                        <tr>
                            <th scope="col"><?= lang('Inventory.materialOrItem') ?? 'Material / Item' ?></th>
                            <th scope="col" class="st-th--num"><?= lang('Inventory.requested') ?? 'Requested' ?></th>
                            <th scope="col" class="st-th--num"><?= lang('Inventory.unitCost') ?? 'Unit Cost' ?></th>
                            <th scope="col" class="st-th--num"><?= lang('Inventory.totalCost') ?? 'Total Cost' ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($transfer->items as $item): ?>
                            <tr>
                                <td>
                                    <div class="st-item__title"><?= esc($item->item_title ?? '') ?></div>
                                    <div class="st-item__code"><?= esc($item->item_code ?? 'ITEM') ?></div>
                                </td>
                                <td class="st-td--num"><?= number_format((float) $item->requested_qty, 2) ?></td>
                                <td class="st-td--num"><?= number_format((float) $item->unit_cost, 2) ?></td>
                                <td class="st-td--num"><?= number_format((float) $item->total_cost, 2) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="st-tally is-ok">
                <i class="fas fa-check" aria-hidden="true"></i>
                <span>
                    <?= $lineCount ?> line<?= $lineCount === 1 ? '' : 's' ?> ·
                    total requested qty <strong><?= number_format($totalRequested, 2) ?></strong>
                </span>
            </div>
        </div>

        <div class="po-modal__foot">

            <button type="submit" class="po-modal__btn po-modal__btn--primary" id="<?= $formSubmitId ?>">
                <span id="<?= $formSubmitIndicatorId ?>" class="htmx-indicator spinner-border spinner-border-sm me-1 d-none" role="status"></span>                
                <i class="fas fa-paper-plane" aria-hidden="true"></i>
                Submit for Approval
            </button>
            <button type="button" class="po-modal__btn po-modal__btn--ghost" onclick="closeModal()">
                Cancel
            </button>
            
        </div>
    </form>


        <!-- ================= APPROVE ================= -->
        <?php elseif ($action === 'approve'): ?>
            <?php
                // Read-only totals for the review footer
                $totalRequested = 0.0;
                $totalValue     = 0.0;
                foreach ($transfer->items as $item) {
                    $totalRequested += (float) $item->requested_qty;
                    $totalValue     += (float) $item->total_cost;
                }
                $lineCount = count($transfer->items);
            ?>
            <div class="po-modal__head">
                <span class="po-modal__icon po-modal__icon--success" aria-hidden="true">
                    <i class="fas fa-check-double"></i>
                </span>
                <div class="po-modal__head-text">
                    <h5 class="po-modal__title" id="st-modal-title">Approve transfer</h5>
                    <p class="po-modal__subtitle">
                        #<?= esc($transfer->transfer_number) ?> ·
                        <?= $lineCount ?> line<?= $lineCount === 1 ? '' : 's' ?>
                    </p>
                </div>
                <button type="button" class="btn-close po-modal__close" aria-label="Close"
                        onclick="closeModal()"></button>
            </div>

            <form id="<?= $formId ?>"
                  method="post"
                  hx-post="<?= $adminLink . 'approve/' . (int) $transfer->id ?>"
                  hx-target="<?= $formTarget ?>"
                  hx-swap="<?= $formSwap ?>"
                  hx-indicator="<?= $formSubmitIndicator ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="from" value="<?= esc($from ?? '') ?>">

                <div class="po-modal__body">
                    <div class="st-route">
                        <span class="st-route__node">
                            <i class="fas fa-warehouse" aria-hidden="true"></i>
                            <?= esc($transfer->source_warehouse_name) ?>
                        </span>
                        <i class="fas fa-arrow-right st-route__arrow" aria-hidden="true"></i>
                        <span class="st-route__node st-route__node--to">
                            <i class="fas fa-location-dot" aria-hidden="true"></i>
                            <?= esc($transfer->target_warehouse_name) ?>
                        </span>
                    </div>

                    <div class="po-hint po-hint--success mb-3" role="note">
                        <i class="fas fa-circle-info" aria-hidden="true"></i>
                        <span>
                            Approving releases this voucher for dispatch from
                            <strong><?= esc($transfer->source_warehouse_name) ?></strong>.
                            Review the route and quantities below — nothing here can be edited.
                        </span>
                    </div>

                    <!-- Read-only requisition summary -->
                    <div class="po-context">
                        <div class="po-context__row">
                            <span class="po-context__label">Transfer date</span>
                            <span class="po-context__value"><?= esc(date('Y-m-d', strtotime((string) $transfer->transfer_date))) ?></span>
                        </div>
                        <div class="po-context__row">
                            <span class="po-context__label">Transfer number</span>
                            <span class="po-context__value"><?= esc($transfer->transfer_number) ?></span>
                        </div>
                        <?php if (! empty($transfer->truck_plate)): ?>
                            <div class="po-context__row">
                                <span class="po-context__label">Truck plate</span>
                                <span class="po-context__value"><?= esc($transfer->truck_plate) ?></span>
                            </div>
                        <?php endif; ?>
                        <?php if (! empty($transfer->sr_number)): ?>
                            <div class="po-context__row">
                                <span class="po-context__label">SR number</span>
                                <span class="po-context__value"><?= esc($transfer->sr_number) ?></span>
                            </div>
                        <?php endif; ?>
                        <?php if (! empty($transfer->notes)): ?>
                            <div class="po-context__row">
                                <span class="po-context__label">Notes / purpose</span>
                                <span class="po-context__wrap"><?= esc($transfer->notes) ?></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Read-only line items -->
                    <div class="st-table-wrap">
                        <table class="st-table">
                            <thead>
                                <tr>
                                    <th scope="col"><?= lang('Inventory.materialOrItem') ?? 'Material / Item' ?></th>
                                    <th scope="col" class="st-th--num"><?= lang('Inventory.requested') ?? 'Requested' ?></th>
                                    <th scope="col" class="st-th--num"><?= lang('Inventory.unitCost') ?? 'Unit Cost' ?></th>
                                    <th scope="col" class="st-th--num"><?= lang('Inventory.totalCost') ?? 'Total Cost' ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($transfer->items as $item): ?>
                                    <tr>
                                        <td>
                                            <div class="st-item__title"><?= esc($item->item_title ?? '') ?></div>
                                            <div class="st-item__code"><?= esc($item->item_code ?? 'ITEM') ?></div>
                                        </td>
                                        <td class="st-td--num"><?= number_format((float) $item->requested_qty, 2) ?></td>
                                        <td class="st-td--num"><?= number_format((float) $item->unit_cost, 2) ?></td>
                                        <td class="st-td--num"><?= number_format((float) $item->total_cost, 2) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="st-tally is-ok">
                        <i class="fas fa-check" aria-hidden="true"></i>
                        <span>
                            <?= $lineCount ?> line<?= $lineCount === 1 ? '' : 's' ?> ·
                            total requested qty <strong><?= number_format($totalRequested, 2) ?></strong> ·
                            total value <strong><?= number_format($totalValue, 2) ?></strong>
                        </span>
                    </div>

                    <!-- Optional remarks — kept for the audit trail -->
                    <div class="po-field mt-3 d-none">
                        <label for="approval_remarks" class="po-field__label">
                            Approval remarks
                            <small class="text-secondary fw-normal">(optional)</small>
                        </label>
                        <textarea id="approval_remarks" name="remarks" class="form-control"
                                  rows="2" autofocus
                                  placeholder="e.g. verified against stock levels, approved for urgent replenishment…"></textarea>
                    </div>
                </div>

                <div class="po-modal__foot">
                    <button type="submit" class="po-modal__btn po-modal__btn--success" id="<?= $formSubmitId ?>">
                        <span id="<?= $formSubmitIndicatorId ?>" class="htmx-indicator spinner-border spinner-border-sm me-1 d-none" role="status"></span>
                        <i class="fas fa-check-double" aria-hidden="true"></i>
                        Approve transfer
                    </button>
                    <button type="button" class="po-modal__btn po-modal__btn--ghost" onclick="closeModal()">
                        Cancel
                    </button>
                </div>
            </form>

    <!-- ================= RETURN TO DRAFT ================= -->
    <?php elseif ($action === 'returnDraft'): ?>
        <div class="po-modal__head">
            <span class="po-modal__icon po-modal__icon--warning" aria-hidden="true">
                <i class="fas fa-rotate-left"></i>
            </span>
            <div class="po-modal__head-text">
                <h5 class="po-modal__title" id="st-modal-title">Return to Draft</h5>
                <p class="po-modal__subtitle">
                    #<?= esc($transfer->transfer_number) ?> ·
                    <?= count($transfer->items) ?> line<?= count($transfer->items) === 1 ? '' : 's' ?>
                </p>
            </div>
            <button type="button" class="btn-close po-modal__close" aria-label="Close"
                    onclick="closeModal()"></button>
        </div>

        <form id="<?= $formId ?>"
            method="post"
            hx-post="<?= $adminLink . 'return-draft/' . (int) $transfer->id ?>"
            hx-target="<?= $formTarget ?>"
            hx-swap="<?= $formSwap ?>"
            hx-indicator="<?= $formSubmitIndicator ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="from" value="<?= esc($from ?? '') ?>">

            <div class="po-modal__body">
                <div class="st-route">
                    <span class="st-route__node">
                        <i class="fas fa-warehouse" aria-hidden="true"></i>
                        <?= esc($transfer->source_warehouse_name) ?>
                    </span>
                    <i class="fas fa-arrow-right st-route__arrow" aria-hidden="true"></i>
                    <span class="st-route__node st-route__node--to">
                        <i class="fas fa-location-dot" aria-hidden="true"></i>
                        <?= esc($transfer->target_warehouse_name) ?>
                    </span>
                </div>

                <div class="po-hint po-hint--warning mb-3" role="note">
                    <i class="fas fa-rotate-left" aria-hidden="true"></i>
                    <span>
                        Returning sets this voucher back to <strong>Draft</strong> and unlocks editing —
                        the requester can adjust the route, line items or voucher details and submit it
                        for approval again. Dispatch and receiving stay locked until it is re-approved.
                    </span>
                </div>

                <div class="po-field">
                    <label for="return_reason" class="po-field__label">
                        Return Reason
                        <span class="po-req" aria-hidden="true">*</span>
                    </label>
                    <textarea id="return_reason" name="reason" class="form-control"
                            rows="3" required autofocus
                            placeholder="e.g. adjust quantities, wrong destination, attach SR number…"></textarea>
                    <div class="form-text">Shown to the requester as guidance for the revision.</div>
                </div>
            </div>

            <div class="po-modal__foot">
                <button type="submit" class="po-modal__btn po-modal__btn--warning" id="<?= $formSubmitId ?>">
                    <span id="<?= $formSubmitIndicatorId ?>" class="htmx-indicator spinner-border spinner-border-sm me-1 d-none" role="status"></span>
                    <i class="fas fa-rotate-left" aria-hidden="true"></i>
                    Return to Draft
                </button>
                <button type="button" class="po-modal__btn po-modal__btn--ghost" onclick="closeModal()">
                    Cancel
                </button>
            </div>
        </form>

        <!-- ================= REJECTION ================= -->
        <?php elseif ($action === 'reject'): ?>
            
                <div class="po-modal__head">
                    <span class="po-modal__icon po-modal__icon--danger" aria-hidden="true">
                        <i class="fas fa-ban"></i>
                    </span>
                    <div class="po-modal__head-text">
                        <h5 class="po-modal__title" id="st-modal-title">Reject Transfer</h5>
                        <p class="po-modal__subtitle">
                            #<?= esc($transfer->transfer_number) ?> ·
                            <?= count($transfer->items) ?> line<?= count($transfer->items) === 1 ? '' : 's' ?> ·
                        </p>
                    </div>
                    <button type="button" class="btn-close po-modal__close" aria-label="Close"
                            onclick="closeModal()"></button>
                </div>

                <form id="<?= $formId ?>"
                        method="post"
                        hx-post="<?= $adminLink . 'reject/' . (int) $transfer->id ?>"
                        hx-target="<?= $formTarget ?>"
                        hx-swap="<?= $formSwap ?>"
                        hx-indicator="<?= $formSubmitIndicator ?>"
                        >
                    <?= csrf_field() ?>
                    <input type="hidden" name="from" value="<?= esc($from ?? '') ?>">

                    <div class="po-modal__body">
                    <div class="st-route">
                        <span class="st-route__node">
                            <i class="fas fa-warehouse" aria-hidden="true"></i>
                            <?= esc($transfer->source_warehouse_name) ?>
                        </span>
                        <i class="fas fa-arrow-right st-route__arrow" aria-hidden="true"></i>
                        <span class="st-route__node st-route__node--to">
                            <i class="fas fa-location-dot" aria-hidden="true"></i>
                            <?= esc($transfer->target_warehouse_name) ?>
                        </span>
                    </div>

                        <div class="po-hint po-hint--danger mb-3" role="note">
                            <i class="fas fa-triangle-exclamation" aria-hidden="true"></i>
                            <span>
                                Rejecting sets this voucher to <strong>Rejected</strong> and stops all
                                subsequent dispatch and receiving workflows.
                            </span>
                        </div>

                        <div class="po-field">
                            <label for="rejection_reason" class="po-field__label">
                                Rejection Reason
                                <span class="po-req" aria-hidden="true">*</span>
                            </label>
                            <textarea id="rejection_reason" name="reason" class="form-control"
                                      rows="3" required autofocus
                                      placeholder="e.g. stock needed locally, incorrect destination, damaged goods…"></textarea>
                        </div>
                    </div>

                    <div class="po-modal__foot">
                        <button type="submit" class="po-modal__btn po-modal__btn--danger" id="<?= $formSubmitId ?>">
                            <span id="<?= $formSubmitIndicatorId ?>" class="htmx-indicator spinner-border spinner-border-sm me-1 d-none" role="status"></span>
                            <i class="fas fa-ban" aria-hidden="true"></i>
                            Reject transfer
                        </button>                        
                        <button type="button" class="po-modal__btn po-modal__btn--ghost" onclick="closeModal()">
                            Cancel
                        </button>

                    </div>
                </form>

            <!-- ================= DISPATCH ================= -->
            <?php elseif ($action === 'dispatch'): ?>
                <div class="po-modal__head">
                    <span class="po-modal__icon po-modal__icon--primary" aria-hidden="true">
                        <i class="fas fa-truck"></i>
                    </span>
                    <div class="po-modal__head-text">
                        <h5 class="po-modal__title" id="st-modal-title">Dispatch Items</h5>
                        <p class="po-modal__subtitle">
                            #<?= esc($transfer->transfer_number) ?> ·
                            <?= count($transfer->items) ?> line<?= count($transfer->items) === 1 ? '' : 's' ?>
                        </p>
                    </div>
                    <button type="button" class="btn-close po-modal__close" aria-label="Close"
                            onclick="closeModal()"></button>
                </div>

                <!-- id="st-dispatch-form" OLD -->
                <form method="post" id="<?= $formId ?>" data-st-variance
                      data-v-match="Full" data-v-short="Short" data-v-over="Over" data-v-of="requested"
                      hx-post="<?= $adminLink . 'dispatch/' . (int) $transfer->id ?>"
                      hx-target="<?= $formTarget ?>"
                      hx-swap="<?= $formSwap ?>"
                      hx-indicator="<?= $formSubmitIndicator ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="from" value="<?= esc($from ?? '') ?>">

                    <div class="po-modal__body">
                        <div class="st-route">
                            <span class="st-route__node">
                                <i class="fas fa-warehouse" aria-hidden="true"></i>
                                <?= esc($transfer->source_warehouse_name) ?>
                            </span>
                            <i class="fas fa-arrow-right st-route__arrow" aria-hidden="true"></i>
                            <span class="st-route__node st-route__node--to">
                                <i class="fas fa-location-dot" aria-hidden="true"></i>
                                <?= esc($transfer->target_warehouse_name) ?>
                            </span>
                        </div>

                        <div class="po-hint po-hint--info mb-3" role="note">
                            <i class="fas fa-circle-info" aria-hidden="true"></i>
                            <span>
                                Confirm the quantities actually leaving <strong><?= esc($transfer->source_warehouse_name) ?></strong>.
                                Inventory balances will be deducted atomically on confirmation.
                            </span>
                        </div>

                        <div class="st-table-wrap">
                            <table class="st-table">
                                <thead>
                                    <tr>
                                        <th scope="col">Material / Item</th>
                                        <th scope="col" class="st-th--num">Requested</th>
                                        <th scope="col" class="st-th--num">Dispatched Qty</th>
                                        <th scope="col" class="st-th--var">Variance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($transfer->items as $item): ?>
                                        <tr>
                                            <td>
                                                <div class="st-item__title"><?= esc($item->item_title ?? '') ?></div>
                                                <div class="st-item__code"><?= esc($item->item_code ?? 'ITEM') ?></div>
                                            </td>
                                            <td class="st-td--num"><?= number_format((float) $item->requested_qty, 2) ?></td>
                                            <td class="st-td--input">
                                                <input type="hidden"
                                                       name="dispatched_items[<?= (int) $item->id ?>][item_line_id]"
                                                       value="<?= (int) $item->id ?>">
                                                <input type="number" step="0.01" min="0" inputmode="decimal"
                                                       name="dispatched_items[<?= (int) $item->id ?>][dispatched_qty]"
                                                       class="form-control st-qty"
                                                       value="<?= number_format((float) $item->requested_qty, 2, '.', '') ?>"
                                                       data-st-baseline="<?= number_format((float) $item->requested_qty, 2, '.', '') ?>"
                                                       aria-label="Dispatched quantity — <?= esc($item->item_title ?? $item->item_code ?? 'item', 'attr') ?>"
                                                       required>
                                            </td>
                                            <td class="st-td--var">
                                                <span class="st-variance is-match" aria-hidden="true">
                                                    <i class="fas fa-check"></i><span>Full</span>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="st-tally" aria-live="polite"></div>
                    </div>

                    <div class="po-modal__foot">

                        <button type="submit" class="po-modal__btn po-modal__btn--primary" id="<?= $formSubmitId ?>">
                            <span id="<?= $formSubmitIndicatorId ?>" class="htmx-indicator spinner-border spinner-border-sm me-1 d-none" role="status"></span>
                            <i class="fas fa-paper-plane" aria-hidden="true"></i>
                            Confirm &amp; Dispatch Stock
                        </button>

                        <button type="button" class="po-modal__btn po-modal__btn--ghost" onclick="closeModal()">
                            Cancel
                        </button>

                    </div>
                </form>

            <!-- ================= RECEIVING ================= -->
            <?php elseif ($action === 'receive'): ?>
                <div class="po-modal__head">
                    <span class="po-modal__icon po-modal__icon--success" aria-hidden="true">
                        <i class="fas fa-check-double"></i>
                    </span>
                    <div class="po-modal__head-text">
                        <h5 class="po-modal__title" id="st-modal-title">Receive items</h5>
                        <p class="po-modal__subtitle">
                            #<?= esc($transfer->transfer_number) ?> ·
                            <?= count($transfer->items) ?> line<?= count($transfer->items) === 1 ? '' : 's' ?>
                        </p>
                    </div>
                    <button type="button" class="btn-close po-modal__close" aria-label="Close"
                            onclick="closeModal()"></button>
                </div>

                <!-- id="st-receive-form" OLD -->
                <form method="post" id="<?= $formId ?>" data-st-variance
                      data-v-match="Match" data-v-short="Short" data-v-over="Over" data-v-of="dispatched"
                      hx-post="<?= $adminLink . 'receive/' . (int) $transfer->id ?>"
                      hx-target="<?= $formTarget ?>"
                      hx-swap="<?= $formSwap ?>"
                      hx-indicator="<?= $formSubmitIndicator ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="from" value="<?= esc($from ?? '') ?>">

                    <div class="po-modal__body">
                        <div class="st-route">
                            <span class="st-route__node">
                                <i class="fas fa-warehouse" aria-hidden="true"></i>
                                <?= esc($transfer->source_warehouse_name) ?>
                            </span>
                            <i class="fas fa-arrow-right st-route__arrow" aria-hidden="true"></i>
                            <span class="st-route__node st-route__node--to">
                                <i class="fas fa-location-dot" aria-hidden="true"></i>
                                <?= esc($transfer->target_warehouse_name) ?>
                            </span>
                        </div>

                        <div class="po-hint po-hint--success mb-3" role="note">
                            <i class="fas fa-circle-info" aria-hidden="true"></i>
                            <span>
                                Receiving into <strong><?= esc($transfer->target_warehouse_name) ?></strong>.
                                Verify the physical quantities — any difference against the dispatched
                                amounts will be logged as receiving variance.
                            </span>
                        </div>

                        <div class="st-table-wrap">
                            <table class="st-table">
                                <thead>
                                    <tr>
                                        <th scope="col">Material / Item</th>
                                        <th scope="col" class="st-th--num">Dispatched</th>
                                        <th scope="col" class="st-th--num">Received Qty</th>
                                        <th scope="col" class="st-th--var">Variance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($transfer->items as $item): ?>
                                        <tr>
                                            <td>
                                                <div class="st-item__title"><?= esc($item->item_title ?? '') ?></div>
                                                <div class="st-item__code"><?= esc($item->item_code ?? 'ITEM') ?></div>
                                            </td>
                                            <td class="st-td--num"><?= number_format((float) $item->dispatched_qty, 2) ?></td>
                                            <td class="st-td--input">
                                                <input type="hidden"
                                                       name="received_items[<?= (int) $item->id ?>][item_line_id]"
                                                       value="<?= (int) $item->id ?>">
                                                <input type="number" step="0.01" min="0" inputmode="decimal"
                                                       name="received_items[<?= (int) $item->id ?>][received_qty]"
                                                       class="form-control st-qty"
                                                       value="<?= number_format((float) $item->dispatched_qty, 2, '.', '') ?>"
                                                       data-st-baseline="<?= number_format((float) $item->dispatched_qty, 2, '.', '') ?>"
                                                       aria-label="Received quantity — <?= esc($item->item_title ?? $item->item_code ?? 'item', 'attr') ?>"
                                                       required>
                                            </td>
                                            <td class="st-td--var">
                                                <span class="st-variance is-match" aria-hidden="true">
                                                    <i class="fas fa-check"></i><span>Match</span>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="st-tally" aria-live="polite"></div>
                    </div>

                    <div class="po-modal__foot">
                        <button type="submit" class="po-modal__btn po-modal__btn--success" id="<?= $formSubmitId ?>">
                        <span id="<?= $formSubmitIndicatorId ?>" class="htmx-indicator spinner-border spinner-border-sm me-1 d-none" role="status"></span>                          
                            <i class="fas fa-check-double" aria-hidden="true"></i>
                            Confirm receiving
                        </button>                        
                        <button type="button" class="po-modal__btn po-modal__btn--ghost" onclick="closeModal()">
                            Cancel
                        </button>
                    </div>
                </form>
            <?php endif; ?>

        </div>
    </div>
</div>

<script>
// Live variance + tally: as quantities are edited, each line shows whether it
// matches its baseline (requested / dispatched) and a footer tally summarises
// the whole voucher. Informational only — the server stays the source of
// truth, so the submit button is never gated.
(function () {
    var form = document.querySelector('form[data-st-variance]');
    if (!form) { return; }

    var labels = {
        match: form.dataset.vMatch || 'Match',
        short: form.dataset.vShort || 'Short',
        over:  form.dataset.vOver  || 'Over',
        of:    form.dataset.vOf    || 'requested'
    };
    var inputs = form.querySelectorAll('.st-qty[data-st-baseline]');
    var tally  = form.querySelector('.st-tally');

    function fmt(n) { return n.toFixed(2); }

    function refresh() {
        var matched = 0, short = 0, over = 0, total = 0, baselineTotal = 0;

        inputs.forEach(function (input) {
            var baseline = parseFloat(input.dataset.stBaseline) || 0;
            var value = parseFloat(input.value);
            if (isNaN(value)) { value = 0; }

            total += value;
            baselineTotal += baseline;

            var row = input.closest('tr');
            var chip = row ? row.querySelector('.st-variance') : null;
            if (!chip) { return; }

            var diff = value - baseline;

            if (Math.abs(diff) <= 0.005) {
                chip.className = 'st-variance is-match';
                chip.innerHTML = '<i class="fas fa-check" aria-hidden="true"></i><span>' + labels.match + '</span>';
                matched++;
            } else if (diff < 0) {
                chip.className = 'st-variance is-short';
                chip.innerHTML = '<i class="fas fa-arrow-down" aria-hidden="true"></i><span>'
                    + labels.short + ' ' + fmt(Math.abs(diff)) + '</span>';
                short++;
            } else {
                chip.className = 'st-variance is-over';
                chip.innerHTML = '<i class="fas fa-arrow-up" aria-hidden="true"></i><span>'
                    + labels.over + ' ' + fmt(diff) + '</span>';
                over++;
            }
        });

        if (!tally) { return; }

        if (inputs.length > 0 && matched === inputs.length) {
            tally.className = 'st-tally is-ok';
            tally.innerHTML = '<i class="fas fa-check" aria-hidden="true"></i>'
                + '<span>All ' + inputs.length + ' lines match — <strong>' + fmt(total) + '</strong> of '
                + fmt(baselineTotal) + ' ' + labels.of + '</span>';
        } else {
            var parts = [];
            if (short > 0) { parts.push(short + (short === 1 ? ' line' : ' lines') + ' short'); }
            if (over  > 0) { parts.push(over  + (over  === 1 ? ' line' : ' lines') + ' over'); }
            tally.className = 'st-tally is-notice';
            tally.innerHTML = '<i class="fas fa-triangle-exclamation" aria-hidden="true"></i>'
                + '<span><strong>' + fmt(total) + '</strong> of ' + fmt(baselineTotal) + ' ' + labels.of
                + ' — ' + parts.join(' · ') + '</span>';
        }
    }

    inputs.forEach(function (input) { input.addEventListener('input', refresh); });
    refresh();
})();
</script>

<script>
// Target resolution safeguard: if the table row is not present in DOM (e.g. invoked from
// the detail/show page or standalone view), adapt hx-target/hx-swap to prevent htmx:targetError.
(function () {
    var rowId = 'transfer-row-<?= (int) $transfer->id ?>';
    var hasRow = !!document.getElementById(rowId);
    var forms = document.querySelectorAll('#modal form');
    forms.forEach(function (form) {
        if (!hasRow && form.getAttribute('hx-target') === '#' + rowId) {
            form.setAttribute('hx-target', 'this');
            form.setAttribute('hx-swap', 'none');
            var fromInput = form.querySelector('input[name="from"]');
            if (fromInput) {
                fromInput.value = 'show';
            }
        }
    });
})();
</script>

<script>
// Modal reveal/close. The markup ships WITHOUT .show; this adds it two
// animation frames after htmx inserts it, forcing the browser to paint the
// hidden state (backdrop opacity 0, dialog translated -50px) BEFORE the
// change — so the Bootstrap fade runs exactly once, smoothly. Shipping
// "fade show" together in the server HTML is what makes it pop/flicker.
(function () {
    var modal    = document.getElementById('modal');
    var backdrop = document.getElementById('modal-backdrop');

    function openModal() {
        requestAnimationFrame(function () {
            requestAnimationFrame(function () {
                modal.classList.add('show');
                if (backdrop) { backdrop.classList.add('show'); }
                var af = modal.querySelector('[autofocus]');
                if (af) { af.focus(); }
            });
        });
    }

    function closeModal() {
        modal.classList.remove('show');
        if (backdrop) { backdrop.classList.remove('show'); }
        // Bootstrap's dialog transition is .3s ease-out — remove the nodes
        // after it finishes so the exit fades instead of vanishing.
        setTimeout(function () {
            document.removeEventListener('keydown', onKeydown);
            modal.remove();
            if (backdrop) { backdrop.remove(); }
        }, 300);
    }

    function onKeydown(e) { if (e.key === 'Escape') { closeModal(); } }

    window.closeModal = closeModal; // keeps onclick="closeModal()" buttons working
    document.addEventListener('keydown', onKeydown);
    openModal();
})();
</script>

<script>
// Handle form submission button state
document.getElementById('<?= $formId ?>')?.addEventListener('htmx:configRequest', function(evt) {
    
    // Show loading state on button
    const submitBtn = document.getElementById('<?= $formSubmitId ?>');
    const indicator = document.getElementById('<?= $formSubmitIndicatorId ?>');
    if (submitBtn && indicator) {
        submitBtn.disabled = true;
        indicator.classList.remove('d-none');
        const icon = submitBtn.querySelector('i');
        if (icon) icon.style.display = 'none';
    }
});

// Reset button state after request
document.getElementById('<?= $formId ?>')?.addEventListener('htmx:afterRequest', function(evt) {
    const submitBtn = document.getElementById('<?= $formSubmitId ?>');
    const indicator = document.getElementById('<?= $formSubmitIndicatorId ?>');
    if (submitBtn && indicator) {
        submitBtn.disabled = false;
        indicator.classList.add('d-none');
        const icon = submitBtn.querySelector('i');
        if (icon) icon.style.display = 'inline-block';
    }
    
    // Check if response is JSON
    const contentType = evt.detail.xhr.getResponseHeader('Content-Type');
    if (contentType && contentType.includes('application/json')) {
        try {
            const response = JSON.parse(evt.detail.xhr.response);
            if (response.success) {
                // Close modal and reload after delay
                setTimeout(closeModal, 1500);
                setTimeout(() => window.location.reload(), 2000);
            }
        } catch(e) {
            // Not JSON, keep HTML response
        }
    }
});
</script> 