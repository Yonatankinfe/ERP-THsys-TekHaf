<table class="table table-bordered table-hover table-sm">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th><?= mb_strtoupper(lang('Purchasing.labelMaterialCode')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelDescription')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelUnitOfMeasurementShort2')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelMaterialQuantity')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelPurposeOfItemOrRemark')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelAction')) ?></th>
        </tr>
      </thead>
      <tbody>
    <?php if (isset($items) && count($items)) : ?>
    <?php $serialNumber = 1; ?>
    <?php foreach ($items as $pr_item) : ?>
     
    <?php
      $itemCode = esc(mb_strtoupper($pr_item->code));
      $itemDescription = esc(mb_strtoupper($pr_item->description));
      $unitOfMeasure = esc(mb_strtoupper($pr_item->unit_of_measure));
      $quantity = esc(number_format($pr_item->quantity, 0));
      $remark = esc($pr_item->notes);
    ?>

        <tr class="hover-reveal-row">
          <td><?= $serialNumber ?></td>
          <td><?= $itemCode ?></td>
          <td><?= $itemDescription ?></td>
          <td><?= $unitOfMeasure ?></td>
          <td><?= $quantity ?></td>
          <td><?= $remark ?></td>
          <td>
             <?php if (!$pr_item->item_id): ?>
              
            <button 
              hx-get="/item-conversion/show-modal/<?= $pr_item->id ?>"
              hx-target="#conversion-modal-container"
              hx-trigger="click"
              class="btn btn-outline-primary btn-sm rounded-pill hover-button">
              New item
            </button>
              
               <?php endif; ?>
          </td>
        </tr>
    <?php $serialNumber++; ?>     
    <?php endforeach ?>
    <?php endif ?>

      </tbody>

</table>
