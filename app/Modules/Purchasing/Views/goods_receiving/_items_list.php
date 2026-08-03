<?php 
use App\Modules\Vehicles\Models\VehiclesModel;
use App\Modules\Inventory\Models\WarehouseLocationModel;

$vehiclesModel = new VehiclesModel();
$warehouseLocationModel = new WarehouseLocationModel();
?>

<table class="table table-bordered table-hover table-sm align-middle">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th><?= mb_strtoupper(lang('Purchasing.labelCode')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelDescription')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelPlateNumber')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelUom')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelReceivedQty')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelUnitPrice')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelLineTotal')) ?></th>
          <th><?= mb_strtoupper(lang('Purchasing.labelWarehouse')) ?></th>
          
        </tr>
      </thead>
      <tbody>
    <?php if (isset($items) && count($items)) : ?>
    <?php $serialNumber = 1; ?>
    <?php foreach ($items as $item) : ?>

      <?php
        $vehicle = $vehiclesModel->find($item->vehicle_id);
        $location = $warehouseLocationModel->find($item->warehouse_location_id);

      // Plate number
        if (!empty($vehicle)) {
            // Handle both array and object responses
            if (is_array($vehicle)) {
                $plateNumber = isset($vehicle['plate_number']) ? esc($vehicle['plate_number']) : '';
            } else {
                $plateNumber = esc($vehicle->plate_number);
            }
        } else {
            $plateNumber = '';
        }

        // Location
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
          <td><?= $plateNumber ?></td>
          <td><?= $unitOfMeasure ?></td>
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
          <td><b><?= formatDecimal($grv->grand_total_amount) ?></b></td>
        </tr>
      </tfoot>
      
</table>