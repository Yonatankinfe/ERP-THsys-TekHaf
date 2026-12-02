<?php
use App\Modules\Items\Models\ItemModel;

$itemModel = new ItemModel();
$items = is_iterable($items ?? null) ? $items : [];
?>

<?php if ($items === []): ?>
    <div class="erp-empty">No items on this quote.</div>
<?php else: ?>
    <table class="erp-table erp-table--compact">
        <thead>
            <tr>
                <th scope="col" style="width: 4rem;">#</th>
                <th scope="col"><?= lang('FinancialDocuments.labelItemDescription') ?></th>
                <th scope="col" class="erp-th--num"><?= lang('FinancialDocuments.labelItemQuantity') ?></th>
                <th scope="col" class="erp-th--num"><?= lang('FinancialDocuments.labelItemUnitPrice') ?></th>
                <th scope="col" class="erp-th--num"><?= lang('FinancialDocuments.labelItemLineTotal') ?></th>
            </tr>
        </thead>
        <tbody>
            <?php $line = 0; foreach ($items as $item): $line++; ?>
                <?php
                    $itemId = $item['item_id'] ?? null;
                    $itemCode = $itemId ? $itemModel->getCodeById($itemId) : '';
                    $qty = $item['quantity'] ?? 0;
                    $price = $item['unit_price'] ?? 0;
                    $total = $item['line_amount'] ?? (float) ($qty * $price);
                ?>
                <tr>
                    <td class="erp-td--ln"><?= $line ?></td>
                    <td>
                        <div class="erp-desc"><?= esc(mb_strtoupper($item['item_description'] ?? '')) ?></div>
                        <div class="erp-item__code"><?= esc($itemCode) ?></div>
                    </td>
                    <td class="erp-td--num"><?= number_format($qty, 0) ?></td>
                    <td class="erp-td--num"><?= formatDecimal($price) ?></td>
                    <td class="erp-td--num"><?= formatDecimal($total) ?></td>
                </tr>
            <?php endforeach ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" class="text-end text-uppercase"><?= lang('FinancialDocuments.labelInvoiceSubTotal') ?></td>
                <td class="text-end"><?= formatDecimal($financialDocument->sub_total_amount ?? 0) ?></td>
            </tr>
            <tr>
                <td colspan="4" class="text-end"><?= lang('FinancialDocuments.labelInvoiceVATPercent') ?></td>
                <td class="text-end"><?= formatDecimal($financialDocument->tax_amount ?? 0) ?></td>
            </tr>
            <tr>
                <td colspan="4" class="text-end text-uppercase fw-bold"><?= lang('FinancialDocuments.labelInvoiceGrandTotal') ?></td>
                <td class="text-end fw-bold"><?= formatDecimal($financialDocument->grand_total_amount ?? 0) ?></td>
            </tr>
        </tfoot>
    </table>
<?php endif ?>
