<?php 
use App\Modules\Inventory\Models\WarehouseLocationModel;
$warehouseLocationModel = new WarehouseLocationModel();
?>

<table class="table table-bordered table-hover table-sm">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th><?= mb_strtoupper(lang('Purchasing.labelMaterialCode')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelMaterialDescription')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelMaterialUM')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelOrderedQty')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelReceivedQty')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelUnitPrice')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelLineTotal')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelWarehouseLocation')) ?></th>
          
        </tr>
      </thead>
      <tbody>
    <?php if (isset($items) && count($items)) : ?>
    <?php $serialNumber = 1; ?>
    <?php foreach ($items as $item) : ?>

      <?php
        $location = $warehouseLocationModel->find($item->warehouse_location_id);

        if (!empty($location)) {
            // Handle both array and object responses
            if (is_array($location)) {
                $locationName = isset($location['name']) ? esc($location['name']) : 'N/A';
            } else {
                $locationName = esc($location->name);
            }
        } else {
            $locationName = 'N/A';
        }
      ?>      
       
        <?php
          $itemCode = esc(mb_strtoupper($item->item_code));
          $itemDescription = esc(mb_strtoupper($item->item_description));
          $unitOfMeasure = esc(mb_strtoupper($item->unit_of_measure));
          $quantityOrdered = esc(number_format($item->quantity_ordered, 0));
          $quantity = esc(number_format($item->quantity_received, 0));
          $unitPrice = esc(number_format($item->unit_price, 2));
          $lineTotal = $item->quantity_received * $item->unit_price;
          $lineTotal = formatDecimal($lineTotal);
        ?>

        <tr>
          <td><?= $serialNumber ?></td>
          <td><?= $itemCode ?></td>
          <td><?= $itemDescription ?></td>
          <td><?= $unitOfMeasure ?></td>
          <td><?= $quantityOrdered ?></td>
          <td><?= $quantity ?></td>
          <td><?= $unitPrice ?></td>
          <td><?= $lineTotal ?></td>
          <td><?= $locationName ?></td>
          
        </tr>
    <?php $serialNumber++; ?>     
    <?php endforeach ?>
    <?php endif ?>

      </tbody>

      <tfoot>

     

      </tfoot>   


      <tfoot>
        <tr>
          <td colspan="7" class="text-end"><strong><?= mb_strtoupper(lang('Purchasing.subTotal')) ?></strong></td>
          <td><?= formatDecimal($grv->sub_total_amount) ?></td>
        </tr>
        <tr>
          <td colspan="7" class="text-end"><strong><?= mb_strtoupper(lang('Purchasing.vatPercent')) ?></strong></td>
          <td><?= formatDecimal($grv->tax_amount) ?></td>
        </tr>
        <tr>
          <td colspan="7" class="text-end"><strong><?= mb_strtoupper(lang('Purchasing.grandTotal')) ?></strong></td>
          <td><b><?= formatDecimal($grandTotal) ?></b></td>
        </tr>
      </tfoot>



</table>