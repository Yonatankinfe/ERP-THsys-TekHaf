<?php
/**
 * Stock Transfers Form (Create & Edit)
 *
 * @var \App\Modules\Inventory\Entities\StockTransferEntity|null $transfer
 * @var list<\App\Modules\Inventory\Entities\WarehouseEntity> $warehouses
 * @var list<\App\Modules\Inventory\Entities\WarehouseBinEntity> $bins
 * @var list<object>|null $users
 * @var string $adminLink
 */
$this->extend('master');
$this->section('main');

$isNew        = ! isset($transfer) || empty($transfer->id);
$isEditable   = $isNew || (isset($transfer) && $transfer->isEditable());

$sourceWarehouseId = (int) old('source_warehouse_id', $transfer->source_warehouse_id ?? 0);
$targetWarehouseId = (int) old('target_warehouse_id', $transfer->target_warehouse_id ?? 0);
$transferDate      = old('transfer_date', ! empty($transfer->transfer_date) ? date('Y-m-d', strtotime((string) $transfer->transfer_date)) : date('Y-m-d'));
$notes             = old('notes', $transfer->notes ?? '');

$existingItems  = isset($transfer->items) && ! empty($transfer->items) ? $transfer->items : [];
$nextItemIndex  = ! empty($existingItems) ? count($existingItems) + 1 : 2;

$pageTitle = $isNew
    ? (lang('Inventory.newTransfer') ?? 'New Stock Transfer')
    : (lang('Inventory.editTransfer') ?? 'Edit Stock Transfer') . ' #' . esc($transfer->transfer_number);
?>

<?php $this->section('styles') ?>
<?= load_module_css('Inventory', 'inventory') ?>
<?php $this->endSection() ?>

<!-- ======================= Page header ======================= -->
<div class="st-head mt-2">
    <div class="st-head__main">
        <nav class="st-breadcrumb" aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA) ?>"><?= lang('Inventory.dashboard') ?? 'Dashboard' ?></a></li>
                <li class="breadcrumb-item"><a href="<?= $adminLink ?>"><?= lang('Inventory.stockTransfersTitle') ?? 'Stock Transfers' ?></a></li>
                <li class="breadcrumb-item active" aria-current="page">
                    <?= $isNew ? (lang('Inventory.newTransfer') ?? 'New') : '#' . esc($transfer->transfer_number) ?>
                </li>
            </ol>
        </nav>

        <div class="st-head__title-row">
            <h1 class="st-head__title"><?= $pageTitle ?></h1>
            <?php if (! $isNew): ?>
                <?= $transfer->getStatusBadge() ?>
            <?php endif; ?>
        </div>

        <p class="st-head__sub">
            <?= $isNew
                ? (lang('Inventory.newStockTransferSubtitle') ?? 'Create and route a warehouse-to-warehouse stock transfer requisition')
                : (lang('Inventory.editStockTransferSubtitle') ?? 'Update requisition details and manage line items.') ?>
        </p>
    </div>

    <div class="st-head__actions">
        <?php if (! $isNew): ?>
            <a href="<?= $adminLink . 'show/' . $transfer->hash_id ?>" class="st-btn st-btn--ghost">
                <i class="fas fa-eye" aria-hidden="true"></i> <?= lang('Inventory.labelShow') ?? 'Show' ?>
            </a>
        <?php endif; ?>
        <a href="<?= $adminLink ?>" class="st-btn st-btn--ghost">
            <i class="fas fa-arrow-left" aria-hidden="true"></i> <?= lang('Inventory.labelBack') ?? 'Back' ?>
        </a>
    </div>
</div>

<!-- Read-only banner (std. §15 — persistent condition) -->
<?php if (! $isEditable): ?>
    <div class="alert alert-warning d-flex align-items-start gap-2" role="alert">
        <i class="fas fa-lock flex-shrink-0 mt-1" aria-hidden="true"></i>
        <span>
            <strong><?= lang('Inventory.readOnlyRecordFinalized') ?? 'Read-only — record finalized.' ?></strong><br>
            <?= lang('Inventory.readOnlyRecordMessage') ?? 'This transfer is in' ?> <strong><?= strtoupper(esc($transfer->status)) ?></strong> <?= lang('Inventory.status') ?? 'status' ?>.
            <?= lang('Inventory.readOnlyAuditMessage') ?? 'To preserve the audit trail, non-draft records cannot be modified.' ?>
        </span>
    </div>
<?php endif; ?>

<form id="stockTransferForm"
      action="<?= $isNew ? $adminLink . 'store' : $adminLink . 'update/' . (int) $transfer->id ?>"
      method="post"
      autocomplete="off">
    <?= csrf_field() ?>

    <?php if (! $isNew): ?>
        <input type="hidden" name="id" id="id" value="<?= (int) $transfer->id ?>">
        <input type="hidden" name="hash_id" id="hash_id" value="<?= esc($transfer->hash_id) ?>">
    <?php endif; ?>

    <input type="hidden" id="next_item_index" name="next_item_index" value="<?= $nextItemIndex ?>">



    <!-- ======================= Transfer details ======================= -->
    <div class="st-lines mb-4" x-data="{
            sourceWarehouse: '<?= $sourceWarehouseId ?: '' ?>',
            targetWarehouse: '<?= $targetWarehouseId ?: '' ?>'
        }">
        <div class="st-lines__head border-bottom-0">
            <div class="st-lines__head-text">
                <h2 class="st-lines__title"><?= lang('Inventory.labelTransferDetails') ?? 'Transfer details' ?></h2>
                <p class="st-lines__sub"><?= lang('Inventory.transferDetailsSub') ?? 'Route, date and justification for this requisition.' ?></p>
            </div>
        </div>

        <div class="p-3 p-md-4">
            <div class="row g-3">
                <!-- Source Warehouse -->
                <div class="col-12 col-md-4">
                    <label for="source_warehouse_id" class="form-label required">
                        <?= lang('Inventory.sourceWarehouse') ?? 'Source Warehouse' ?>
                    </label>
                    <select id="source_warehouse_id" name="source_warehouse_id"
                            class="form-select" required
                            x-model="sourceWarehouse"
                            <?= ! $isEditable ? 'disabled' : '' ?>>
                        <option value=""><?= lang('Inventory.labelSelectSourceLocation') ?? '-- Select source location --' ?></option>
                        <?php foreach ($warehouses as $wh): ?>
                            <option value="<?= (int) $wh->id ?>"
                                    :disabled="targetWarehouse == '<?= (int) $wh->id ?>'">
                                [<?= esc($wh->code) ?>] <?= esc($wh->name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text"><?= lang('Inventory.sourceWarehouseHint') ?? 'Warehouse dispatching the inventory' ?></div>
                </div>

                <!-- Target Warehouse -->
                <div class="col-12 col-md-4">
                    <label for="target_warehouse_id" class="form-label required">
                        <?= lang('Inventory.targetWarehouse') ?? 'Destination Warehouse' ?>
                    </label>
                    <select id="target_warehouse_id" name="target_warehouse_id"
                            class="form-select" required
                            x-model="targetWarehouse"
                            <?= ! $isEditable ? 'disabled' : '' ?>>
                        <option value=""><?= lang('Inventory.labelSelectDestinationLocation') ?? '-- Select destination location --' ?></option>
                        <?php foreach ($warehouses as $wh): ?>
                            <option value="<?= (int) $wh->id ?>"
                                    :disabled="sourceWarehouse == '<?= (int) $wh->id ?>'">
                                [<?= esc($wh->code) ?>] <?= esc($wh->name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text"><?= lang('Inventory.targetWarehouseHint') ?? 'Warehouse receiving the inventory' ?></div>
                </div>

                <!-- Transfer Date -->
                <div class="col-12 col-md-4">
                    <div class="mb-2">
                    <label for="transfer_date" class="form-label required">
                        <?= lang('Inventory.transferDate') ?? 'Transfer Date' ?>
                        
                    </label>
                    <input type="text" id="transfer_date" name="transfer_date"
                           class="form-control" required
                           value="<?= esc($transferDate) ?>"
                           <?= ! $isEditable ? 'disabled' : '' ?>>
                    </div>


                 <!-- Truck Plate -->                 
                     <label for="truck_plate" class="form-label">
                         <?= lang('Inventory.truckPlate') ?? 'Truck plate number' ?>
                        </label>
                     <input type="text" id="truck_plate" name="truck_plate"
                            class="form-control"
                            value="<?= esc(old('truck_plate', $transfer->truck_plate ?? '')) ?>"
                            <?= ! $isEditable ? 'disabled' : '' ?>>
                                   

                    
                </div>


             </div>
         </div>
     </div>


    <!-- ======================= Line items ======================= -->
    <div class="st-lines mb-4">
        <div class="st-lines__head border-bottom-0">
            <div class="st-lines__head-text">
                <h2 class="st-lines__title"><?= lang('Inventory.labelLineItems') ?? 'Line Items' ?></h2>
                <p class="st-lines__sub"><?= lang('Inventory.lineItemsSub') ?? 'Materials to move — search an item code to auto-fill the line.' ?></p>
            </div>

            <?php if ($isEditable): ?>
                <button type="button" class="st-btn st-btn--ghost"
                        hx-post="<?= $adminLink . 'add-item-row' ?>"
                        hx-target="#transfer_items"
                        hx-swap="beforeend"
                        hx-include="#next_item_index">
                    <i class="fas fa-plus" aria-hidden="true"></i> <?= lang('Inventory.labelAddLineItem') ?? 'Add Line Item' ?>
                </button>
            <?php else: ?>
                <button type="button" class="st-btn st-btn--ghost opacity-50 pe-none" disabled>
                    <i class="fas fa-lock" aria-hidden="true"></i> <?= lang('Inventory.lineItemsLocked') ?? 'Line Items Locked' ?>
                </button>
            <?php endif; ?>
        </div>

        <div class="p-3 p-md-4">
            <!-- Inline notice target — shown when removing the last row (replaces alert(), std. §16). -->
            <div id="line-items-notice" class="alert alert-warning py-2 small mb-2 d-none" role="alert"></div>

             <!-- Items header row -->
             <div class="d-flex flex-wrap align-items-center gap-2 pb-2 mb-2 border-bottom text-muted small fw-bold text-uppercase">
                 <div style="min-width: 35px; flex: 0 0 35px;" class="text-center">#</div>
                 <div style="min-width: 140px; flex: 2;"><?= lang('Inventory.itemCode') ?? 'Item code' ?> <span class="text-danger">*</span></div>
                 <div style="min-width: 200px; flex: 3;"><?= lang('Inventory.description') ?? 'Description' ?></div>
                 <div style="min-width: 75px; flex: 1;" class="text-center"><?= lang('Inventory.uom') ?? 'UOM' ?></div>
                <div style="min-width: 100px; flex: 1.25;"><?= lang('Inventory.serialNumber') ?? 'Serial number' ?></div>                 
                 
                 <div style="min-width: 110px; flex: 1.5;" class="text-end"><?= lang('Inventory.quantity') ?? 'Quantity' ?> <span class="text-danger">*</span></div>                 
                 
                 <div style="min-width: 100px; flex: 1.25;" class="text-end"><?= lang('Inventory.unitCost') ?? 'Unit Cost' ?></div>
                 <div style="min-width: 100px; flex: 1.25;" class="text-end"><?= lang('Inventory.totalCost') ?? 'Total Cost' ?></div>
                 
                 <div style="min-width: 35px; flex: 0 0 35px;" class="text-center"></div>
             </div>

            <!-- Sortable line items container -->
            <div id="transfer_items">
                <?php if (! empty($existingItems)): ?>
                    <?php foreach ($existingItems as $idx => $item): ?>
                        <?= view('App\Modules\Inventory\Views\stock_transfers\partials\item_row', [
                            'index'      => $idx + 1,
                            'bins'       => $bins,
                            'item'       => $item,
                            'isEditable' => $isEditable,
                        ]) ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <?= view('App\Modules\Inventory\Views\stock_transfers\partials\item_row', [
                        'index'      => 1,
                        'bins'       => $bins,
                        'item'       => null,
                        'isEditable' => $isEditable,
                    ]) ?>
                <?php endif; ?>
            </div>

            <!-- Summary footer — ids are read by updateTotals() -->
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 pt-3 border-top">
                <span class="small text-secondary">
                    <i class="fas fa-lightbulb me-1" aria-hidden="true"></i>
                    <?= lang('Inventory.dragToReorder') ?? 'Drag the' ?> <span class="fas fa-grip-vertical mx-1" aria-hidden="true"></span> <?= lang('Inventory.handleToReorderLines') ?? 'handle to reorder lines.' ?>
                </span>
                <span class="small">
                    <strong class="me-3"><span id="total_lines_display">0</span> <?= lang('Inventory.lines') ?? 'lines' ?></strong>
                    <?= lang('Inventory.totalRequestedQty') ?? 'Total requested qty:' ?>
                    <strong class="font-monospace ms-1" id="total_quantity_display">0.00</strong>
                </span>
            </div>
        </div>
    </div>


     <!-- Notes / Justification -->
     <div class="row">
     <div class="col-12">
         <label for="transfer_notes" class="form-label">
             <?= lang('Inventory.transferNotes') ?? 'Notes / Purpose' ?>
             <small class="text-secondary fw-normal"></small>
         </label>
         <textarea id="transfer_notes" name="notes" class="form-control" rows="2"
                   placeholder="<?= lang('Inventory.transferNotesPlaceholder') ?? 'Justification, requisition memo number, or operational instructions…' ?>"
                   <?= ! $isEditable ? 'disabled' : '' ?>><?= esc($notes) ?></textarea>
     </div>
     </div>    

    <!-- ======================= Sticky action bar ======================= -->
    <div class="sg-sticky-actions">
        <div class="d-flex flex-wrap justify-content-end gap-2">
            <?php if ($isEditable): ?>
                <button type="submit" id="transfer-save-btn" class="st-btn st-btn--primary">
                    <?= lang('Inventory.labelSave') ?? 'Save' ?>
                </button>
                
                <a href="<?= $adminLink ?>" class="st-btn st-btn--ghost me-3">
                    <?= lang('Inventory.labelCancel') ?? 'Cancel' ?>
                </a>                
            <?php else: ?>
                <a href="<?= $adminLink ?>" class="st-btn st-btn--ghost">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i> <?= lang('Inventory.backToTransfers') ?? 'Back to Transfers' ?>
                </a>
            <?php endif; ?>
        </div>
    </div>
</form>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?= asset_link('admin/jqueryui/jquery-ui.min.css', 'css') ?>
<?= asset_link('admin/jqueryui/jquery-ui.min.js', 'js') ?>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>

<style>
.ui-autocomplete { max-height: 250px; overflow-y: auto; overflow-x: hidden; }
</style>

<script>
let sortableInstance = null;

window.initSortable = function() {
    const container = document.getElementById('transfer_items');
    if (!container) return;

    if (sortableInstance) {
        sortableInstance.destroy();
        sortableInstance = null;
    }

    const allRows = container.querySelectorAll('span[id^="row"]');
    if (allRows.length === 0) return;

    sortableInstance = new Sortable(container, {
        handle: '.cursor-move',
        animation: 200,
        ghostClass: 'sortable-ghost',
        chosenClass: 'sortable-chosen',
        dragClass: 'sortable-drag',
        draggable: 'span[id^="row"]',
        onEnd: function() {
            if (typeof updateTotals === 'function') updateTotals();
        }
    });
};

function showLineItemsNotice(message) {
    var $el = $('#line-items-notice');
    $el.html('<i class="fas fa-circle-exclamation me-1" aria-hidden="true"></i>' + message).removeClass('d-none');
    clearTimeout(window.__lineItemsNoticeTimer);
    window.__lineItemsNoticeTimer = setTimeout(function () {
        $el.addClass('d-none');
    }, 4000);
}

window.removeRow = function(button) {
    const row = $(button).closest('.tr_input');
    const span = row.closest('span[id^="row"]');
    const totalLines = $('#transfer_items .tr_input').length;
    
    if (totalLines <= 1) {
        showLineItemsNotice('<?= lang('Inventory.minOneLineItemRequired') ?? 'A stock transfer requisition must have at least one line item.' ?>');
        return;
    }

    if (span.length) span.remove();
    else row.remove();

    syncNextItemIndex();
    if (typeof updateTotals === 'function') updateTotals();

    setTimeout(function() {
        if (typeof initSortable === 'function') initSortable();
    }, 100);
};

window.syncNextItemIndex = function() {
    var maxId = 0;
    document.querySelectorAll('#transfer_items .tr_input[data-row-id]').forEach(function(el) {
        var id = parseInt(el.getAttribute('data-row-id'), 10);
        if (!isNaN(id) && id > maxId) maxId = id;
    });
    var counter = document.getElementById('next_item_index');
    if (counter) counter.value = String(maxId + 1);
};

window.updateTotals = function() {
    let totalLines = 0;
    let totalQty = 0;

    $('#transfer_items .tr_input').each(function() {
        totalLines++;
        const qty = parseFloat($(this).find('.itemquantity').val()) || 0;
        totalQty += qty;
    });

    $('#total_lines_display').text(totalLines);
    $('#total_quantity_display').text(totalQty.toFixed(2));
};

$(document).ready(function() {
    $(document).on("focus", ".itemcode", function() {
        var $input = $(this);
        var $row   = $input.closest('.tr_input');

        $input.autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: "<?= $adminLink . 'searchItems/' ?>",
                    type: "GET",
                    dataType: "json",
                    data: { term: request.term, request: 1 },
                    success: function(data) { response(data); }
                });
            },
            minLength: 1,
            select: function(event, ui) {
                $input.val(ui.item.code);
                $.ajax({
                    url: "<?= $adminLink . 'getItemDetails/' ?>",
                    type: "GET",
                    data: { searchTerm: ui.item.code, request: 2 },
                    dataType: "json",
                    success: function(response) {
                        if (response.length > 0) {
                            $row.find('.itemid').val(response[0].itemid);
                            $row.find('.itemdescription').val(response[0].itemdescription);
                            $row.find('.itemunitofmeasure').val(response[0].itemunitofmeasure);
                            updateTotals();
                        }
                    }
                });
                return false;
            }
        }).autocomplete("search", $input.val());
    });

    $(document).on('keyup change', '.itemquantity', function() { updateTotals(); });

    $('#source_warehouse_id, #target_warehouse_id').on('change', function () {
        const sourceId = $('#source_warehouse_id').val();
        const targetId = $('#target_warehouse_id').val();

        if (sourceId && targetId && sourceId === targetId) {
            $(this).val('');
            $('#warehouse_match_error').removeClass('d-none');
        } else {
            $('#warehouse_match_error').addClass('d-none');
        }
    });

    updateTotals();
    setTimeout(function() { initSortable(); }, 100);
});

flatpickr("#transfer_date", {
     enableTime: false,
     dateFormat: "Y-m-d",
     maxDate: "today",
     disableMobile: "true",
     locale: { firstDayOfWeek: 1 }
});

$(document).on('keyup change', '.unitcost, .itemquantity', function() {
     const $row = $(this).closest('.tr_input');
     const unitCost = parseFloat($row.find('.unitcost').val()) || 0;
     const qty = parseFloat($row.find('.itemquantity').val()) || 0;
     $row.find('.totalcost').val((unitCost * qty).toFixed(2));
     updateTotals();
});

document.getElementById('stockTransferForm').addEventListener('submit', function () {
     var btn = document.getElementById('transfer-save-btn');
     if (!btn) return;
     btn.disabled = true;
     btn.classList.add('opacity-50', 'pe-none');
     btn.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> <?= lang('Inventory.saving') ?? 'Saving…' ?>';
});

document.addEventListener('DOMContentLoaded', function () {
    document.body.addEventListener('htmx:configRequest', function (evt) {
        const csrfTokenName = '<?= csrf_token() ?>';
        const csrfHeaderName = 'X-CSRF-TOKEN';
        const csrfInput = document.querySelector('input[name="' + csrfTokenName + '"]');
        if (csrfInput) evt.detail.headers[csrfHeaderName] = csrfInput.value;
    });
});

document.addEventListener("htmx:afterRequest", function(event) {
    if (typeof syncNextItemIndex === 'function') syncNextItemIndex();
    if (typeof updateTotals === 'function') updateTotals();
    setTimeout(function() {
        if (typeof initSortable === 'function') initSortable();
    }, 100);
});
</script>
<?= $this->endSection() ?>