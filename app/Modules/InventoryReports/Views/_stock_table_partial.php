<?php if (! empty($stockList) && is_array($stockList)) : ?>
<div class="table-responsive">
    <table id="currentStockTable" class="table table-hover align-middle" width="100%" style="width:100%;">
        <thead>
            <tr>
                <th><?= lang('InventoryReports.tableHeaderItemCode') ?></th>
                <th><?= lang('InventoryReports.tableHeaderItemName') ?></th>
                <th><?= lang('InventoryReports.tableHeaderCategory') ?></th>
                <th class="text-end"><?= lang('InventoryReports.tableHeaderCurrentStock') ?></th>
                <th class="text-end"><?= lang('InventoryReports.tableHeaderMinimumStock') ?></th>
                <th class="text-end"><?= lang('InventoryReports.tableHeaderWeightedAverageCost') ?></th>
                <th class="text-end"><?= lang('InventoryReports.tableHeaderSellingPrice') ?></th>
                <th class="text-end"><?= lang('InventoryReports.tableHeaderTotalValue') ?></th>
                <th><?= lang('InventoryReports.tableHeaderLocation') ?></th>
                <th><?= lang('InventoryReports.tableHeaderLastIncomingDate') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($stockList as $item) : ?>
                <?php
                // Determine if item is low stock for highlighting
                $isLowStock = $item->current_quantity <= $item->minimum_stock;
                $rowClass = $isLowStock ? 'table-danger' : ''; // Bootstrap class for danger/red background
                ?>
                <tr class="<?= $rowClass ?>">
                    <td><?= esc($item->code) ?></td>
                    <td><?= esc(mb_strtoupper(trim($item->title))) ?></td>
                    <td><?= esc(ucfirst(mb_strtolower($item->category))) ?></td>
                    <td class="text-end"><?= number_format($item->current_quantity) ?></td>
                    <td class="text-end"><?= number_format($item->minimum_stock) ?></td>
                    <td class="text-end"><?= number_format($item->weighted_average_cost, 2) ?></td>
                    <td class="text-end"><?= number_format($item->price, 2) ?></td>
                    <td class="text-end"><?= number_format($item->total_value, 2) ?></td>
                    <td><?= esc(ucwords(mb_strtolower($item->location)) ?? 'N/A') ?></td>
                    <td><?= esc($item->last_incoming_date ? date('M d, Y', strtotime($item->last_incoming_date)) : 'N/A') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php else : ?>
    <div class="alert alert-info text-center">
        <p class="mb-0">No current stock items found.</p>
    </div>
<?php endif; ?>



