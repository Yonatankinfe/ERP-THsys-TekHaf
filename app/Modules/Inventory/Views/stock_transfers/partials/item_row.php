<?php
/**
 * @var int $index
 * @var list<\App\Modules\Inventory\Entities\WarehouseBinEntity> $bins
 * @var \App\Modules\Inventory\Entities\StockTransferItemEntity|null $item
 * @var bool $isEditable
 */
$isEditable        = $isEditable ?? true;
$selectedItemId    = (int) ($item->item_id ?? old("items.{$index}.item_id", 0));
$selectedItemCode  = (string) ($item->item_code ?? old("items.{$index}.item_code", ''));
$selectedItemTitle = (string) ($item->item_title ?? old("items.{$index}.item_description", ''));
$selectedItemUom   = (string) ($item->uom ?? old("items.{$index}.uom", ''));
$requestedQty      = (float) ($item->requested_qty ?? old("items.{$index}.requested_qty", '1.00'));
$selectedBinId     = (int) ($item->bin_id ?? old("items.{$index}.bin_id", 0));
?>
<span id="row<?= $index ?>">
    <div class="d-flex flex-wrap align-items-center gap-2 tr_input mb-2 p-2 rounded border bg-white shadow-sm" data-row-id="<?= $index ?>">
        <!-- Drag Handle -->
        <div style="min-width: 35px; flex: 0 0 35px;" class="text-center">
            <span class="cursor-move text-muted d-inline-block p-1" style="cursor: grab;" title="Drag to reorder">
                <span class="fas fa-grip-vertical fa-lg text-secondary"></span>
            </span>
        </div>

        <!-- Item Code (Autocomplete) -->
        <div style="min-width: 140px; flex: 2;">
            <input type="hidden" class="itemid" name="items[<?= $index ?>][item_id]" value="<?= $selectedItemId > 0 ? $selectedItemId : '' ?>" required>
            <input
                type="text"
                class="form-control form-control-sm itemcode"
                name="items[<?= $index ?>][item_code]"
                placeholder="Search code..."
                value="<?= esc($selectedItemCode) ?>"
                autocomplete="off"
                required
                <?= ! $isEditable ? 'disabled' : '' ?>
            >
        </div>

        <!-- Description -->
        <div style="min-width: 200px; flex: 3;">
            <input
                type="text"
                class="form-control form-control-sm itemdescription bg-light"
                name="items[<?= $index ?>][item_description]"
                placeholder="Material Description"
                value="<?= esc($selectedItemTitle) ?>"
                readonly
            >
        </div>

        <!-- UOM -->
        <div style="min-width: 75px; flex: 1;">
            <input
                type="text"
                class="form-control form-control-sm itemunitofmeasure bg-light text-center"
                name="items[<?= $index ?>][uom]"
                placeholder="UOM"
                value="<?= esc($selectedItemUom) ?>"
                readonly
            >
        </div>

        <!-- Destination Bin -->
        <div style="min-width: 140px; flex: 2;">
            <select
                class="form-select form-select-sm itembin"
                name="items[<?= $index ?>][bin_id]"
                <?= ! $isEditable ? 'disabled' : '' ?>
            >
                <option value="">-- Storage Bin --</option>
                <?php if (! empty($bins)): ?>
                    <?php foreach ($bins as $bin): ?>
                        <option
                            value="<?= (int) $bin->id ?>"
                            <?= $selectedBinId === (int) $bin->id ? 'selected' : '' ?>
                        >
                            <?= esc($bin->code) ?><?= ! empty($bin->description) ? ' (' . esc($bin->description) . ')' : '' ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>

        <!-- Requested Qty -->
        <div style="min-width: 110px; flex: 1.5;">
            <input
                type="number"
                step="0.01"
                min="0.01"
                class="form-control form-control-sm text-end itemquantity font-monospace"
                name="items[<?= $index ?>][requested_qty]"
                placeholder="0.00"
                value="<?= number_format($requestedQty, 2, '.', '') ?>"
                required
                <?= ! $isEditable ? 'disabled' : '' ?>
            >
        </div>

        <!-- Remove Button -->
        <div style="min-width: 35px; flex: 0 0 35px;" class="text-center">
            <?php if ($isEditable): ?>
                <button
                    type="button"
                    class="btn btn-sm btn-outline-danger remove-row"
                    onclick="removeRow(this)"
                    title="Remove item"
                >
                    <span class="fas fa-trash-alt"></span>
                </button>
            <?php endif; ?>
        </div>
    </div>
</span>
<?php
// Only emit the OOB counter on HTMX requests. On the initial server-side
// render it would create a duplicate #next_item_index element inside the
// form, and hx-include="#next_item_index" would then submit both values
// (the stale one wins in PHP), pinning every added row to index 2.
$isHxRequest = service('request')->hasHeader('HX-Request');
?>
<?php if ($isHxRequest): ?>
<input type="hidden" name="next_item_index" id="next_item_index" value="<?= $index + 1 ?>" hx-swap-oob="true">
<?php endif; ?>
