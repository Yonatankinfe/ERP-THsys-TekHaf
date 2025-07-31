<div class="table-responsive">

<table id="lowStockTable" class="table table-bordered table-hover table-striped dt-responsive nowrap" style="width:100%">
    <thead>
        <tr>
            <th><?= lang('InventoryReports.tableHeaderItemCode') ?></th>
            <th><?= lang('InventoryReports.tableHeaderItemName') ?></th>
            <th>Category</th>
            <th>Current stock</th>
            <th>Reorder point</th>
            <th>Difference</th>            
            <th><?= lang('InventoryReports.tableHeaderWeightedAverageCost') ?></th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($lowStockItems)): ?>
            <?php foreach ($lowStockItems as $item): ?>
                <tr>
                    <td><?= esc(mb_strtoupper(mb_strtolower($item->item_name))) ?></td>
                    <td><?= esc(mb_strtoupper(mb_strtolower($item->sku_code))) ?></td>
                    <td><?= esc(mb_strtoupper(mb_strtolower($item->product_category))) ?></td>
                    <td><?= esc($item->current_quantity) ?></td>
                    <td><?= esc($item->reorder_quantity) ?></td>
                    <td><?= esc($item->difference) ?></td>
                    
                    <td><?= esc(number_format($item->weighted_average_cost, 2)) ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" class="text-center">No low stock items found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

</div>