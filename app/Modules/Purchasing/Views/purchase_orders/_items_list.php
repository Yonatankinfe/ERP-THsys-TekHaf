<table class="table table-bordered table-hover table-sm">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th><?= mb_strtoupper(lang('Purchasing.labelCode')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelDescription')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelUnitOfMeasurementShort2')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelQuantity')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelUnitPrice')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelLineTotal')) ?></th>
          
        </tr>
      </thead>
      <tbody>
    <?php if (isset($items) && count($items)) : ?>
    <?php $serialNumber = 1; ?>
    <?php foreach ($items as $pr_item) : ?>
     
    <?php
      $itemCode = esc(mb_strtoupper($pr_item->item_code));
      $itemDescription = esc(mb_strtoupper($pr_item->item_description));
      $unitOfMeasure = esc(mb_strtoupper($pr_item->unit_of_measure));
      $quantity = esc(number_format($pr_item->ordered_qty, 0));
      $unitPrice = esc(number_format($pr_item->unit_price, 2));
      $lineTotal = $pr_item->ordered_qty * $pr_item->unit_price;
      $lineTotal = formatDecimal($lineTotal);     

    ?>

        <tr>
          <td><?= $serialNumber ?></td>
          <td><?= $itemCode ?></td>
          <td><?= $itemDescription ?></td>
          <td><?= $unitOfMeasure ?></td>
          <td><?= $quantity ?></td>
          <td><?= $unitPrice ?></td>
          <td><?= $lineTotal ?></td>
          
        </tr>
    <?php $serialNumber++; ?>     
    <?php endforeach ?>
    <?php endif ?>

      </tbody>

      <tfoot>
        <tr>
          <td colspan="6" class="text-end"><strong><?= mb_strtoupper(lang('Purchasing.subTotal')) ?></strong></td>
          <td><?= formatDecimal($record->sub_total_amount) ?></td>
        </tr>
        <tr>
          <td colspan="6" class="text-end"><strong><?= mb_strtoupper(lang('Purchasing.vatPercent')) ?></strong></td>
          <td><?= formatDecimal($record->tax_amount) ?></td>
        </tr>
        <tr>
          <td colspan="6" class="text-end"><strong><?= mb_strtoupper(lang('Purchasing.grandTotal')) ?></strong></td>
          <td><?= formatDecimal($record->grand_total_amount) ?></td>
        </tr>
      </tfoot>


</table>