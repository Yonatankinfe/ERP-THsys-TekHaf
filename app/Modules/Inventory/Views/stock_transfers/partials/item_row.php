<?php
/**
 * @var int $index
 * @var list<array{id: int, code: string, title: string}> $availableItems
 * @var list<\App\Modules\Inventory\Entities\WarehouseBinEntity> $bins
 * @var \App\Modules\Inventory\Entities\StockTransferItemEntity|null $item
 */
$selectedItemId = (int) ($item->item_id ?? old("items.{$index}.item_id", 0));
$requestedQty   = (float) ($item->requested_qty ?? old("items.{$index}.requested_qty", '1.00'));
$selectedBinId  = (int) ($item->bin_id ?? old("items.{$index}.bin_id", 0));
?>
<tr id="item-row-<?= $index ?>" class="item-line-row align-middle">
    <!-- Item Selection -->
    <td style="width: 45%;">
        <select
            name="items[<?= $index ?>][item_id]"
            class="form-select form-select-sm item-select"
            required
        >
            <option value="">-- Select Material / Item --</option>
            <?php foreach ($availableItems as $avail): ?>
                <option
                    value="<?= (int) $avail['id'] ?>"
                    <?= $selectedItemId === (int) $avail['id'] ? 'selected' : '' ?>
                >
                    [<?= esc($avail['code']) ?>] <?= esc($avail['title']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </td>

    <!-- Storage Bin (Optional) -->
    <td style="width: 25%;">
        <select
            name="items[<?= $index ?>][bin_id]"
            class="form-select form-select-sm"
        >
            <option value="">-- Default / None --</option>
            <?php if (! empty($bins)): ?>
                <?php foreach ($bins as $bin): ?>
                    <option
                        value="<?= (int) $bin->id ?>"
                        <?= $selectedBinId === (int) $bin->id ? 'selected' : '' ?>
                    >
                        <?= esc($bin->code) ?> <?= ! empty($bin->description) ? '(' . esc($bin->description) . ')' : '' ?>
                    </option>
                <?php endforeach; ?>
            <?php endif; ?>
        </select>
    </td>

    <!-- Requested Quantity (Right-aligned numeric) -->
    <td style="width: 20%;" class="text-end">
        <div class="input-group input-group-sm">
            <input
                type="number"
                name="items[<?= $index ?>][requested_qty]"
                class="form-control form-control-sm text-end font-monospace requested-qty-input"
                step="0.01"
                min="0.01"
                value="<?= number_format($requestedQty, 2, '.', '') ?>"
                placeholder="0.00"
                required
            >
            <span class="input-group-text small bg-light text-muted">Qty</span>
        </div>
    </td>

    <!-- Action: Remove Line -->
    <td style="width: 10%;" class="text-center text-nowrap">
        <button
            type="button"
            class="btn btn-outline-danger btn-sm rounded-pill px-2"
            title="Remove line"
            onclick="this.closest('tr').remove();"
        >
            <i class="fas fa-times"></i>
        </button>
    </td>
</tr>
