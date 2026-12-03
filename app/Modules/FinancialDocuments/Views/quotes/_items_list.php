<?php
/**
 * Quote line items + totals (rendered inside .erp-lines on quotes/show.php).
 *
 * Expects:  $items (iterable of rows), $financialDocument
 * Styling:  erp.css only (.erp-table-wrap, .erp-table, .erp-totals, .erp-code …)
 *           plus .qt-icon-btn, which show.php defines.
 *
 * Line items are arrays/objects with: item_id, item_description, quantity, unit_price, line_amount
 * (the same keys the approval modal reads). The item code comes from ItemModel::getCodeById().
 * The UoM column only appears when at least one line actually carries a unit.
 * Everything the view reads from a row goes through $field() with candidate names (FIELD MAP below).
 */
use App\Modules\Items\Models\ItemModel;

$itemModel = null;

$doc   = $financialDocument;
$items = is_iterable($items ?? null) ? $items : [];

/* ---- FIELD MAP: first non-empty property wins ---- */
$map = [
    'id'    => ['item_id', 'id'],
    'name'  => ['item_description', 'item_name', 'name', 'description', 'title'],
    'code'  => ['item_code', 'code', 'sku'],
    'note'  => ['remarks', 'note', 'specification'],
    'uom'   => ['uom_name', 'uom', 'unit', 'unit_name'],
    'qty'   => ['quantity', 'qty'],
    'price' => ['unit_price', 'price', 'rate'],
    'total' => ['line_amount', 'total_price', 'line_total', 'total', 'amount'],
];

$field = static function ($row, string $key) use ($map) {
    foreach ($map[$key] as $prop) {
        if (isset($row->{$prop}) && $row->{$prop} !== '') {
            return $row->{$prop};
        }
    }

    return null;
};

/* Show the UoM column only if some line has a unit. */
$hasUom = false;
foreach ($items as $probe) {
    $probe = is_array($probe) ? (object) $probe : $probe;
    if ($field($probe, 'uom') !== null) { $hasUom = true; break; }
}

$money = static fn ($value): string => ($value === null || $value === '') ? '—' : formatDecimal($value);

/* Optional currency suffix for the money column heads. */
$currency = trim((string) ($doc->currency ?? ''));
$curSuffix = $currency !== '' ? ' (' . esc($currency) . ')' : '';

/* Totals block: a row only renders when the document actually carries that value. */
$totals = [
    ['label' => 'Subtotal', 'value' => $doc->sub_total_amount ?? null],
    ['label' => 'Discount', 'value' => $doc->discount_amount ?? null],
    ['label' => 'VAT',      'value' => $doc->tax_amount ?? null],
];
$totals = array_filter($totals, static fn ($row) => $row['value'] !== null && $row['value'] !== '' && (float) $row['value'] !== 0.0);

$specsTrigger = static function (int $itemId): string {
    return 'class="qt-icon-btn js-item-specs-link"'
        . ' data-item-id="' . $itemId . '"'
        . ' hx-get="' . esc(site_url(ADMIN_AREA . '/items/' . $itemId . '/specs/view')) . '"'
        . ' hx-target="#itemSpecsBody"'
        . ' hx-swap="innerHTML"';
};
?>

<?php if ($items === [] || (is_countable($items) && count($items) === 0)): ?>
    <div class="erp-empty">No items on this quote.</div>
<?php else: ?>
    <div class="erp-table-wrap">
        <table class="erp-table erp-table--compact">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Item</th>
                    <?php if ($hasUom): ?><th scope="col">UoM</th><?php endif ?>
                    <th scope="col" class="erp-th--num">Qty</th>
                    <th scope="col" class="erp-th--num">Unit price<?= $curSuffix ?></th>
                    <th scope="col" class="erp-th--num">Total<?= $curSuffix ?></th>
                    <th scope="col" class="erp-th--act"><span class="visually-hidden">Specifications</span></th>
                </tr>
            </thead>
            <tbody>
                <?php $line = 0; foreach ($items as $row): $line++; ?>
                    <?php
                    $row   = is_array($row) ? (object) $row : $row;
                    $qty   = $field($row, 'qty');
                    $price = $field($row, 'price');
                    $total = $field($row, 'total');
                    if ($total === null && is_numeric($qty) && is_numeric($price)) {
                        $total = (float) $qty * (float) $price;
                    }
                    $itemId = (int) ($field($row, 'id') ?? 0);
                    $name = (string) ($field($row, 'name') ?? '');
                    $code = (string) ($field($row, 'code') ?? '');
                    if ($code === '' && $itemId > 0) {
                        $itemModel ??= model(ItemModel::class);
                        $code = (string) ($itemModel->getCodeById($itemId) ?? '');
                    }
                    $note = (string) ($field($row, 'note') ?? '');
                    ?>
                    <tr>
                        <td class="erp-td--ln"><?= $line ?></td>
                        <td>
                            <div class="erp-desc"><?= esc($name !== '' ? $name : '—') ?></div>
                            <?php if ($code !== ''): ?><div class="erp-code"><?= esc($code) ?></div><?php endif ?>
                            <?php if ($note !== ''): ?><div class="erp-uom"><?= esc($note) ?></div><?php endif ?>
                        </td>
                        <?php if ($hasUom): ?><td><?= esc((string) ($field($row, 'uom') ?? '—')) ?></td><?php endif ?>
                        <td class="erp-td--num"><?= $money($qty) ?></td>
                        <td class="erp-td--num"><?= $money($price) ?></td>
                        <td class="erp-td--num"><?= $money($total) ?></td>
                        <td class="erp-td--act">
                            <?php if ($itemId > 0): ?>
                                <button type="button"
                                        <?= $specsTrigger($itemId) ?>
                                        title="View specifications"
                                        aria-label="View specifications for <?= esc($name) ?>">
                                    <i class="fas fa-circle-info" aria-hidden="true"></i>
                                </button>
                            <?php endif ?>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>

    <div class="qt-totals-wrap">
        <div class="erp-totals">
            <?php foreach ($totals as $row): ?>
                <div class="erp-totals__row">
                    <span class="erp-totals__label"><?= esc($row['label']) ?></span>
                    <span class="erp-totals__value"><?= $money($row['value']) ?></span>
                </div>
            <?php endforeach ?>
            <div class="erp-totals__row erp-totals__row--total">
                <span class="erp-totals__label"><?= lang('FinancialDocuments.labelInvoiceGrandTotal') ?></span>
                <span class="erp-totals__value"><?= $money($doc->grand_total_amount ?? null) ?></span>
            </div>
        </div>
    </div>
<?php endif ?>
