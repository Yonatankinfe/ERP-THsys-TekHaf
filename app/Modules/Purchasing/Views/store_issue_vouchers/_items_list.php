<?php 
use App\Modules\Inventory\Models\WarehouseLocationModel;
$wlModel = new WarehouseLocationModel();
?>
<table class="table table-bordered table-hover table-sm">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th><?= mb_strtoupper(lang('Purchasing.labelCode')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelDescription')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelUnitOfMeasurementShort2')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelQuantity')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelUnitCost')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelTotal')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelWarehouseLocation')) ?></th>
          
        </tr>
      </thead>
      <tbody>
    <?php if (isset($items) && count($items)) : ?>
    <?php $serialNumber = 1; ?>
    <?php foreach ($items as $item) : ?>
     
    <?php

      $itemCode = esc(mb_strtoupper($item->item_code));
      $itemDescription = esc(mb_strtoupper($item->item_description));
      $unitOfMeasure = esc(mb_strtoupper($item->unit_of_measure));
      $quantity = esc($item->quantity_issued);
      $unitCost = formatDecimal(esc($item->unit_cost)) ?? '0.00';
      $totalCost = formatDecimal(esc($item->total_cost)) ?? '0.00';
      $locationName = $wlModel->getLocationName($item->warehouse_location_id);

    ?>
 

        <tr>
          <td><?= $serialNumber ?></td>
          <td><?= $itemCode ?></td>
          <td><?= $itemDescription ?></td>
          <td><?= $unitOfMeasure ?></td>
          <td><?= $quantity ?></td>
          <td><?= $unitCost ?></td>
          <td><?= $totalCost ?></td>
          <td><?= $locationName ?></td>
          
        </tr>
        
    <?php $serialNumber++; ?>     
    <?php endforeach ?>
    <?php endif ?>

      </tbody>

      <tfoot>
        <tr>
        <td colspan="4" class="text-end"><strong><?= mb_strtoupper(lang('Purchasing.labelTotalQuantity')) ?></strong></td>
        <td><b><?= formatDecimal($voucher->grand_total) ?></b></td>
        </tr>
      </tfoot>
</table>