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
    $mfgPartNo         = (string) ($item->mfg_part_no ?? old("items.{$index}.mfg_part_no", ''));
    $serialNumber      = (string) ($item->serial_number ?? old("items.{$index}.serial_number", ''));
    $unitCost          = (float) ($item->unit_cost ?? old("items.{$index}.unit_cost", '0.00'));
    $totalCost         = (float) ($item->total_cost ?? old("items.{$index}.total_cost", '0.00'));
    $remark            = (string) ($item->remark ?? old("items.{$index}.remark", ''));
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
                    placeholder="<?= lang('Inventory.description') ?? 'Description' ?>"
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
                    placeholder="<?= lang('Inventory.uom') ?? 'UOM' ?>"
                    value="<?= esc($selectedItemUom) ?>"
                    readonly
                >
                <select
                    class="form-select form-select-sm itembin d-none"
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

            <!-- Serial Number -->
            <div style="min-width: 100px; flex: 1.25;">

                <input
                    type="hidden"
                    class="form-control form-control-sm"
                    name="items[<?= $index ?>][mfg_part_no]"
                    placeholder="MFG Part No"
                    value="<?= esc($mfgPartNo) ?>"
                    <?= ! $isEditable ? 'disabled' : '' ?>
                >

                <input
                    type="text"
                    class="form-control form-control-sm"
                    name="items[<?= $index ?>][serial_number]"
                    placeholder="<?= lang('Inventory.serialNumber') ?? 'Serial number' ?>"
                    value="<?= esc($serialNumber) ?>"
                    <?= ! $isEditable ? 'disabled' : '' ?>
                >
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



            <!-- Unit Cost -->
            <div style="min-width: 100px; flex: 1.25;">
                <input
                    type="number"
                    step="0.01"
                    min="0"
                    class="form-control form-control-sm text-end unitcost"
                    name="items[<?= $index ?>][unit_cost]"
                    placeholder="0.00"
                    value="<?= number_format($unitCost, 2, '.', '') ?>"
                    <?= ! $isEditable ? 'disabled' : '' ?>
                >
            </div>

            <!-- Total Cost -->
            <div style="min-width: 100px; flex: 1.25;">
                <input
                    type="number"
                    step="0.01"
                    min="0"
                    class="form-control form-control-sm text-end totalcost"
                    name="items[<?= $index ?>][total_cost]"
                    placeholder="0.00"
                    value="<?= number_format($totalCost, 2, '.', '') ?>"
                    readonly
                >

                <input
                    type="hidden"
                    class="form-control form-control-sm"
                    name="items[<?= $index ?>][remark]"
                    placeholder="Remark"
                    value="<?= esc($remark) ?>"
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
