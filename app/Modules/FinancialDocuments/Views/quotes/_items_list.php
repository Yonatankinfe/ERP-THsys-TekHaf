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
          <th scope="col" class="text-uppercase text-center"><?=  lang('FinancialDocuments.specs') ?></th>
        </tr>
      </thead>
      <tbody>
    <?php if (isset($items) && count($items)): ?>
    <?php $serialNumber = 1; ?>
    <?php foreach ($items as $item): ?>
    <?php
      $itemId   = $item['item_id'];
        $itemCode = $itemModel->getCodeById($itemId);

        $itemEntity    = null;
        $categoryName  = '';

        try {
            $itemEntity = $itemModel->find($itemId);
            if ($itemEntity && property_exists($itemEntity, 'category_id')) {
                $categoryId = (int) ($itemEntity->category_id ?? 0);
                if ($categoryId > 0 && isset($itemModel->itemCategories[$categoryId])) {
                    $categoryName = $itemModel->itemCategories[$categoryId];
                }
            }
        } catch (\Throwable $e) {
            $categoryName = '';
        }
        ?>  

        <tr>
          <td><?= $serialNumber ?></td>
          <td><?= $itemCode ?? '' ?></td>
          <td><?= esc(mb_strtoupper($item['item_description'])) ?></td>
          <td class="text-center"><?= number_format($item['quantity'], 0) ?></td>
          <td class="text-end"><?= formatDecimal($item['unit_price']) ?></td>
          <td class="text-end"><?= formatDecimal($item['line_amount']) ?></td>
          <td class="text-center" style="width: 1%; white-space: nowrap;">
              <button type="button"
                      class="btn btn-outline-secondary btn-sm rounded-pill js-item-specs-link"
                      title="View specifications"
                      data-item-id="<?= (int) $itemId ?>"
                      data-category-name="<?= esc($categoryName) ?>"
                      hx-get="<?= site_url(ADMIN_AREA . '/items/' . (int) $itemId . '/specs/view') ?>"
                      hx-target="#itemSpecsBody"
                      hx-swap="innerHTML">
                  <i class="fas fa-sliders-h"></i>
              </button>
          </td>
        </tr>
    <?php $serialNumber++; ?>     
    <?php endforeach ?>
    <?php endif ?>

      </tbody>
      <tfoot>
        <tr>
          <td colspan="5" class="text-end text-uppercase"><strong><?= lang('FinancialDocuments.labelInvoiceSubTotal') ?></strong></td>
          <td class="text-end"><strong><?= formatDecimal($financialDocument->sub_total_amount) ?></strong></td>
          <td></td>
        </tr>
        <tr>
          <td colspan="5" class="text-end"><strong><?= lang('FinancialDocuments.labelInvoiceVATPercent') ?></strong></td>
          <td class="text-end"><strong><?= formatDecimal($financialDocument->tax_amount) ?></strong></td>
          <td></td>
        </tr>
        <tr>
          <td colspan="5" class="text-end text-uppercase"><strong><?= lang('FinancialDocuments.labelInvoiceGrandTotal') ?></strong></td>
          <td class="text-end"><strong><?= formatDecimal($financialDocument->grand_total_amount) ?></strong></td>
          <td></td>
        </tr>
      </tfoot>
    </table> 