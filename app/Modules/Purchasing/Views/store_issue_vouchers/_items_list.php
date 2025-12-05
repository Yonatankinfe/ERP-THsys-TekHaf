<?php 
use App\Modules\RawMaterials\Models\WarehouseLocationModel;
$warehouseLocationModel = new WarehouseLocationModel();
?>
<table class="table table-bordered table-hover table-sm">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th><?= mb_strtoupper(lang('Purchasing.labelMaterialCode')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelMaterialDescription')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelMaterialUM')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelMaterialQuantity')) ?></th>
          <th><?= mb_strtoupper(lang('RawMaterials.labelWarehouseLocation')) ?></th>
          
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
      //$location = $warehouseLocationModel->find($item->warehouse_location_id);
      $locationName = $warehouseLocationModel->getLocationName($item->warehouse_location_id);

      ?>
 

        <tr>
          <td><?= $serialNumber ?></td>
          <td><?= $itemCode ?></td>
          <td><?= $itemDescription ?></td>
          <td><?= $unitOfMeasure ?></td>
          <td><?= $quantity ?></td>
          <td><?= $locationName ?></td>
          
        </tr>
        
    <?php $serialNumber++; ?>     
    <?php endforeach ?>
    <?php endif ?>

      </tbody>

      <tfoot>
        <tr>
        <td colspan="4" class="text-end"><strong><?= mb_strtoupper(lang('Purchasing.labelTotalQuantity')) ?></strong></td>
        <td><b><?= formatDecimal($grandTotalQuantity) ?></b></td>
        </tr>
      </tfoot>

</table>