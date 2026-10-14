<?php
use App\Modules\Items\Models\ItemModel;

$itemModel = new ItemModel();
?>

<table class="table table-hover table-sm mtl-table">
    <thead>
        <tr>
            <th scope="col">#</th>
            <th scope="col" class="text-uppercase"><?= lang('FinancialDocuments.labelCode') ?></th>
            <th scope="col" class="text-uppercase"><?= lang('FinancialDocuments.labelItemDescription') ?></th>
            <th scope="col" class="text-uppercase text-center"><?= lang('FinancialDocuments.labelItemQuantity') ?></th>
            <th scope="col" class="text-uppercase text-end"><?= lang('FinancialDocuments.labelItemUnitPrice') ?></th>
            <th scope="col" class="text-uppercase text-end"><?= lang('FinancialDocuments.labelItemLineTotal') ?></th>
        </tr>
    </thead>
    <tbody>
        <?php if (isset($items) && count($items)): ?>
            <?php $serialNumber = 1; ?>
            <?php foreach ($items as $item): ?>
                <?php
                    $itemId = $item['item_id'];
                $itemCode = $itemModel->getCodeById($itemId);
                ?>  
                <tr>
                    <td><?= $serialNumber ?></td>
                    <td><?= esc($itemCode) ?></td>
                    <td><?= esc(mb_strtoupper($item['item_description'])) ?></td>
                    <td class="text-center"><?= number_format($item['quantity'], 0) ?></td>
                    <td class="text-end"><?= formatDecimal($item['unit_price']) ?></td>
                    <td class="text-end"><?= formatDecimal($item['line_amount']) ?></td>
                </tr>
                <?php $serialNumber++; ?>     
            <?php endforeach ?>
        <?php else: ?>
            <tr>
                <td colspan="6" class="text-center text-muted py-3">No items found</td>
            </tr>
        <?php endif ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="5" class="text-end text-uppercase"><strong><?= lang('FinancialDocuments.labelInvoiceSubTotal') ?></strong></td>
            <td class="text-end"><strong><?= formatDecimal($financialDocument->sub_total_amount) ?></strong></td>
        </tr>
        <tr>
            <td colspan="5" class="text-end"><strong><?= lang('FinancialDocuments.labelInvoiceVATPercent') ?></strong></td>
            <td class="text-end"><strong><?= formatDecimal($financialDocument->tax_amount) ?></strong></td>
        </tr>
        <tr>
            <td colspan="5" class="text-end text-uppercase"><strong><?= lang('FinancialDocuments.labelInvoiceGrandTotal') ?></strong></td>
            <td class="text-end"><strong><?= formatDecimal($financialDocument->grand_total_amount) ?></strong></td>
        </tr>
    </tfoot>
</table>