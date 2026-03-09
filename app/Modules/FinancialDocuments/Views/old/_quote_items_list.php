<?php
use App\Modules\Items\Models\ItemModel;
$itemModel = new ItemModel();
?>

<table class="table table-bordered table-hover table-sm">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th class="text-uppercase"><?= lang('FinancialDocuments.labelCode') ?></th>
          <th class="text-uppercase"><?= lang('FinancialDocuments.labelItemDescription') ?></th>
          <th class="text-uppercase"><?= lang('FinancialDocuments.labelItemQuantity') ?></th>
          <th class="text-uppercase"><?= lang('FinancialDocuments.labelItemUnitPrice') ?></th>
          <th class="text-uppercase"><?= lang('FinancialDocuments.labelItemLineTotal') ?></th>
          <th class="text-uppercase text-center" style="width: 1%; white-space: nowrap;"><?=  lang('FinancialDocuments.specs') ?></th>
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
          <td><?= $itemCode ?></td>
          <td><?= esc(mb_strtoupper($item['item_description'])) ?></td>
          <td><?= number_format($item['quantity'], 0) ?></td>
          <td><?= formatDecimal($item['unit_price']) ?></td>
          <td><?= formatDecimal($item['line_amount']) ?></td>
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
          <td><?= formatDecimal($financialDocument->sub_total_amount) ?></td>
          <td></td>
        </tr>
        <tr>
          <td colspan="5" class="text-end"><strong><?= lang('FinancialDocuments.labelInvoiceVATPercent') ?></strong></td>
          <td><?= formatDecimal($financialDocument->tax_amount) ?></td>
          <td></td>
        </tr>
        <tr>
          <td colspan="5" class="text-end text-uppercase"><strong><?= lang('FinancialDocuments.labelInvoiceGrandTotal') ?></strong></td>
          <td><?= formatDecimal($financialDocument->grand_total_amount) ?></td>
          <td></td>
        </tr>
      </tfoot>
    </table> 