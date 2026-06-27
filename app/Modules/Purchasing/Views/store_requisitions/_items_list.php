<table class="table table-bordered table-hover table-sm">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th><?= mb_strtoupper(lang('Purchasing.labelCode')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelDescription')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.plateNumber')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelUnitOfMeasurementShort2')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelQuantity')) ?></th>
        </tr>
      </thead>
      <tbody>
    <?php if (isset($items) && count($items)) : ?>
    <?php $serialNumber = 1; ?>
    <?php foreach ($items as $pr_item) : ?>
     
    <?php
      $itemCode = esc(mb_strtoupper($pr_item->code));
      $itemDescription = nl2br(esc(mb_strtoupper($pr_item->description)));
      $plateNumber = esc($pr_item->plate_number);
      $unitOfMeasure = esc(mb_strtoupper($pr_item->unit_of_measure));
      $quantity = esc(number_format($pr_item->quantity, 0));
      $remark = esc($pr_item->notes);      

    ?>

        <tr>
          <td><?= $serialNumber ?></td>
          <td><?= $itemCode ?></td>
          <td><?= $itemDescription ?></td>
          <td><?= $plateNumber ?></td>
          <td><?= $unitOfMeasure ?></td>
          <td><?= $quantity ?></td>
          
        </tr>
    <?php $serialNumber++; ?>     
    <?php endforeach ?>
    <?php endif ?>

      </tbody>

</table>