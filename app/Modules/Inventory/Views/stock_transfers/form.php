<?php
/**
 * Stock Transfers Form (Create & Edit)
 *
 * @var \App\Modules\Inventory\Entities\StockTransferEntity|null $transfer
 * @var list<\App\Modules\Inventory\Entities\WarehouseEntity> $warehouses
 * @var list<\App\Modules\Inventory\Entities\WarehouseBinEntity> $bins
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
?>

<!-- Breadcrumbs & Header -->
<x-page-head>
    <div class="row align-items-center">
        <div class="col">
            <ol class="breadcrumb mb-1 fs-12">
                <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA) ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= $adminLink ?>"><?= lang('Inventory.stockTransfersTitle') ?? 'Stock Transfers' ?></a></li>
                <li class="breadcrumb-item active">
                    <?= $isNew ? (lang('Inventory.newTransfer') ?? 'New Transfer') : 'Edit #' . esc($transfer->transfer_number) ?>
                </li>
            </ol>
            <h2 class="mb-0 fw-semibold">
                <?= $isNew ? (lang('Inventory.newTransfer') ?? 'New Stock Transfer') : 'Edit Stock Transfer #' . esc($transfer->transfer_number) ?>
            </h2>
            <small class="text-muted">
                <?= $isNew ? (lang('Inventory.newStockTransferSubtitle') ?? 'Create and route a warehouse-to-warehouse stock transfer requisition') : 'Update requisition details and manage line items' ?>
            </small>
        </div>

        <?php if (! $isNew): ?>
            <div class="col-auto d-flex align-items-center gap-2">
                <?= $transfer->getStatusBadge() ?>
                <a href="<?= $adminLink . 'show/' . (int) $transfer->id ?>" class="btn btn-outline-primary rounded-pill px-3 btn-sm">
                    <i class="fas fa-eye me-1"></i>Show Details
                </a>
            </div>
        <?php endif; ?>
    </div>
</x-page-head>

<!-- Restricted Access Alert for Non-Draft Records -->
<?php if (! $isEditable): ?>
    <div class="alert alert-warning border-left-warning shadow-sm mb-4" role="alert">
        <div class="d-flex align-items-start">
            <i class="fas fa-lock me-3 mt-1 fa-2x text-warning"></i>
            <div>
                <h5 class="alert-heading fw-bold mb-1">Restricted Access: Record Finalized</h5>
                <p class="mb-1">
                    This <strong>Stock Transfer</strong> has been processed and is currently in
                    <strong><?= strtoupper(esc($transfer->status)) ?></strong> status.
                </p>
                <p class="mb-0 small text-muted">
                    To maintain audit trail integrity, modifications to non-draft records are prohibited. The form is now in <strong>Read-Only</strong> mode.
                </p>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Main Form -->
<form
    id="stockTransferForm"
    action="<?= $isNew ? $adminLink . 'store' : $adminLink . 'update/' . (int) $transfer->id ?>"
    method="post"
    autocomplete="off"
>
    <?= csrf_field() ?>

    <?php if (! $isNew): ?>
        <input type="hidden" name="id" id="id" value="<?= (int) $transfer->id ?>">
    <?php endif; ?>

    <input type="hidden" id="next_item_index" name="next_item_index" value="<?= $nextItemIndex ?>">

    <!-- Card 1: Header Information -->
    <div class="card shadow-sm border-0 rounded-3 mb-4">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="card-title fw-semibold mb-0 text-dark">
                <i class="fas fa-info-circle text-primary me-2"></i>Transfer Details
            </h5>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <!-- Source Warehouse -->
                <div class="col-md-4">
                    <label for="source_warehouse_id" class="form-label fw-semibold">
                        <?= lang('Inventory.sourceWarehouse') ?? 'Source Warehouse' ?> <span class="text-danger">*</span>
                    </label>
                    <select
                        id="source_warehouse_id"
                        name="source_warehouse_id"
                        class="form-select"
                        required
                        <?= ! $isEditable ? 'disabled' : '' ?>
                    >
                        <option value="">-- Select Source Location --</option>
                        <?php foreach ($warehouses as $wh): ?>
                            <option
                                value="<?= (int) $wh->id ?>"
                                <?= $sourceWarehouseId === (int) $wh->id ? 'selected' : '' ?>
                            >
                                [<?= esc($wh->code) ?>] <?= esc($wh->name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text small">Warehouse dispatching the inventory</div>
                </div>

                <!-- Target Warehouse -->
                <div class="col-md-4">
                    <label for="target_warehouse_id" class="form-label fw-semibold">
                        <?= lang('Inventory.targetWarehouse') ?? 'Destination Warehouse' ?> <span class="text-danger">*</span>
                    </label>
                    <select
                        id="target_warehouse_id"
                        name="target_warehouse_id"
                        class="form-select"
                        required
                        <?= ! $isEditable ? 'disabled' : '' ?>
                    >
                        <option value="">-- Select Destination Location --</option>
                        <?php foreach ($warehouses as $wh): ?>
                            <option
                                value="<?= (int) $wh->id ?>"
                                <?= $targetWarehouseId === (int) $wh->id ? 'selected' : '' ?>
                            >
                                [<?= esc($wh->code) ?>] <?= esc($wh->name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text small">Warehouse receiving the inventory</div>
                </div>

                <!-- Transfer Date -->
                <div class="col-md-4">
                    <label for="transfer_date" class="form-label fw-semibold">
                        <?= lang('Inventory.transferDate') ?? 'Transfer Date' ?> <span class="text-danger">*</span>
                    </label>
                    <input
                        type="text"
                        id="transfer_date"
                        name="transfer_date"
                        class="form-control"
                        value="<?= esc($transferDate) ?>"
                        required
                        <?= ! $isEditable ? 'disabled' : '' ?>
                    >
                </div>

                <!-- Notes / Justification -->
                <div class="col-12">
                    <label for="transfer_notes" class="form-label fw-semibold">
                        <?= lang('Inventory.transferNotes') ?? 'Notes / Purpose' ?>
                    </label>
                    <textarea
                        id="transfer_notes"
                        name="notes"
                        class="form-control"
                        rows="2"
                        placeholder="Provide justification, requisition memo number, or relevant operational instructions..."
                        <?= ! $isEditable ? 'disabled' : '' ?>
                    ><?= esc($notes) ?></textarea>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 2: Line Items -->
    <div class="card shadow-sm border-0 rounded-3 mb-4">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title fw-semibold mb-0 text-dark">
                <i class="fas fa-boxes-stacked text-primary me-2"></i><?= lang('Inventory.labelLineItems') ?? 'Transfer Line Items' ?>
            </h5>

            <?php if ($isEditable): ?>
                <button
                    type="button"
                    class="btn btn-outline-primary btn-sm rounded-pill px-3 shadow-sm"
                    hx-post="<?= $adminLink . 'add-item-row' ?>"
                    hx-target="#transfer_items"
                    hx-swap="beforeend"
                    hx-include="#next_item_index"
                >
                    <i class="fas fa-plus me-1"></i><?= lang('Inventory.labelAddLineItem') ?? 'Add Line Item' ?>
                </button>
            <?php else: ?>
                <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" disabled>
                    <i class="fas fa-lock me-1"></i>Line Items Locked
                </button>
            <?php endif; ?>
        </div>

        <div class="card-body p-4">
            <!-- Items Header Row (Flexbox) -->
            <div class="d-flex flex-wrap align-items-center gap-2 pb-2 mb-2 border-bottom text-muted small fw-bold text-uppercase">
                <div style="min-width: 35px; flex: 0 0 35px;" class="text-center">#</div>
                <div style="min-width: 140px; flex: 2;">Item Code <span class="text-danger">*</span></div>
                <div style="min-width: 200px; flex: 3;">Description</div>
                <div style="min-width: 75px; flex: 1;" class="text-center">UOM</div>
                <div style="min-width: 140px; flex: 2;">Destination Bin</div>
                <div style="min-width: 110px; flex: 1.5;" class="text-end">Requested Qty <span class="text-danger">*</span></div>
                <div style="min-width: 35px; flex: 0 0 35px;" class="text-center"></div>
            </div>

            <!-- Sortable Line Items Container -->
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
                    <!-- Default initial row for new transfer -->
                    <?= view('App\Modules\Inventory\Views\stock_transfers\partials\item_row', [
                        'index'      => 1,
                        'bins'       => $bins,
                        'item'       => null,
                        'isEditable' => $isEditable,
                    ]) ?>
                <?php endif; ?>
            </div>

            <!-- Summary Totals Footer -->
            <div class="row mt-4 pt-3 border-top align-items-center">
                <div class="col-md-7">
                    <span class="text-muted small">
                        <i class="fas fa-info-circle me-1"></i>Drag the handle <span class="fas fa-grip-vertical text-secondary"></span> to reorder items. Search by item code to auto-populate description and UOM.
                    </span>
                </div>
                <div class="col-md-5">
                    <table class="table table-sm table-borderless mb-0">
                        <tbody>
                            <tr>
                                <th class="text-end text-muted">Total Lines:</th>
                                <td class="text-end fw-semibold" id="total_lines_display" style="width: 120px;">0</td>
                            </tr>
                            <tr class="fs-6">
                                <th class="text-end fw-bold">Total Requested Qty:</th>
                                <td class="text-end fw-bold text-primary font-monospace" id="total_quantity_display">0.00</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Sticky Action Box -->
    <x-admin-stick-box>
        <?php if ($isEditable): ?>
            <button
                type="submit"
                class="btn btn-primary btn-lg rounded-pill px-4 me-2"
            >
                <i class="fas fa-save me-1"></i><?= lang('Inventory.labelSave') ?? 'Save Transfer' ?>
            </button>
            <a href="<?= $adminLink ?>" class="btn btn-outline-secondary btn-lg text-decoration-none px-4 rounded-pill">
                <?= lang('Inventory.labelCancel') ?? 'Cancel' ?>
            </a>
        <?php else: ?>
            <button type="button" class="btn btn-secondary btn-lg rounded-pill px-4 me-2" disabled>
                <i class="fas fa-lock me-1"></i><?= lang('Inventory.labelSave') ?? 'Save' ?> (Locked)
            </button>
            <a href="<?= $adminLink ?>" class="btn btn-outline-secondary btn-lg text-decoration-none px-4 rounded-pill">
                Back to Transfers
            </a>
        <?php endif; ?>
    </x-admin-stick-box>
</form>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>

<?= asset_link('admin/jqueryui/jquery-ui.min.css', 'css') ?>
<?= asset_link('admin/jqueryui/jquery-ui.min.js', 'js') ?>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>

<style>
.sortable-ghost {
    opacity: 0.35;
    background-color: #f0f7ff !important;
    border: 2px dashed #0d6efd !important;
}
.sortable-chosen {
    background-color: #f8f9fa !important;
}
.cursor-move {
    cursor: grab;
}
.cursor-move:active {
    cursor: grabbing;
}
.ui-autocomplete {
    max-height: 250px;
    overflow-y: auto;
    overflow-x: hidden;
    z-index: 1055 !important;
    border-radius: 6px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.12);
}
.ui-menu-item .ui-menu-item-wrapper {
    padding: 6px 12px;
    font-size: 0.875rem;
}
.ui-menu-item .ui-menu-item-wrapper.ui-state-active {
    background-color: #0d6efd !important;
    color: #fff !important;
    border: none;
}
</style>

<script>
let sortableInstance = null;

// Initialize SortableJS on line items container
window.initSortable = function() {
    const container = document.getElementById('transfer_items');
    if (!container) {
        return;
    }

    if (sortableInstance) {
        sortableInstance.destroy();
        sortableInstance = null;
    }

    const allRows = container.querySelectorAll('span[id^="row"]');
    if (allRows.length === 0) {
        return;
    }

    sortableInstance = new Sortable(container, {
        handle: '.cursor-move',
        animation: 200,
        ghostClass: 'sortable-ghost',
        chosenClass: 'sortable-chosen',
        dragClass: 'sortable-drag',
        draggable: 'span[id^="row"]',
        onEnd: function() {
            if (typeof updateTotals === 'function') {
                updateTotals();
            }
        }
    });
};

// Remove Row function
window.removeRow = function(button) {
    const row = $(button).closest('.tr_input');
    const span = row.closest('span[id^="row"]');
    
    const totalLines = $('#transfer_items .tr_input').length;
    if (totalLines <= 1) {
        alert('A stock transfer requisition must have at least one line item.');
        return;
    }

    if (span.length) {
        span.remove();
    } else {
        row.remove();
    }

    if (typeof updateTotals === 'function') {
        updateTotals();
    }

    setTimeout(function() {
        if (typeof initSortable === 'function') {
            initSortable();
        }
    }, 100);
};

// Calculate and update totals summary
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
    // ========== AUTOCOMPLETE FOR ITEM CODE ==========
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
                    success: function(data) {
                        response(data);
                    }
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

    // Update totals on quantity input changes
    $(document).on('keyup change', '.itemquantity', function() {
        updateTotals();
    });

    // Prevent selecting identical warehouses
    $('#source_warehouse_id, #target_warehouse_id').on('change', function() {
        const sourceId = $('#source_warehouse_id').val();
        const targetId = $('#target_warehouse_id').val();

        if (sourceId && targetId && sourceId === targetId) {
            alert('Source and destination warehouse cannot be the same location.');
            $(this).val('');
        }
    });

    // Initial calculations & Sortable initialization
    updateTotals();
    setTimeout(function() {
        initSortable();
    }, 100);
});

// Flatpickr Date Picker
flatpickr("#transfer_date", {
    enableTime: false,
    dateFormat: "Y-m-d",
    maxDate: "today",
    disableMobile: "true",
    locale: { firstDayOfWeek: 1 }
});

// HTMX event hooks
document.addEventListener('DOMContentLoaded', function () {
    document.body.addEventListener('htmx:configRequest', function (evt) {
        const csrfTokenName = '<?= csrf_token() ?>';
        const csrfHeaderName = 'X-CSRF-TOKEN';
        const csrfInput = document.querySelector('input[name="' + csrfTokenName + '"]');
        if (csrfInput) {
            evt.detail.headers[csrfHeaderName] = csrfInput.value;
        }
    });
});

document.addEventListener("htmx:afterRequest", function(event) {
    if (typeof updateTotals === 'function') {
        updateTotals();
    }
    setTimeout(function() {
        if (typeof initSortable === 'function') {
            initSortable();
        }
    }, 100);
});
</script>
<?= $this->endSection() ?>
