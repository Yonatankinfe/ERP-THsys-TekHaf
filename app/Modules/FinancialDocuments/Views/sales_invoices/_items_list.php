<?php
use App\Modules\Items\Models\ItemModel;
$itemModel = new ItemModel();
?>

<table class="table table-bordered table-hover table-sm">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th class="text-uppercase"><?= lang('FinancialDocuments.labelCode') ?></th>
          <th><?= mb_strtoupper(lang('FinancialDocuments.labelItemDescription')) ?></th>
          <th><?= mb_strtoupper(lang('FinancialDocuments.labelItemQuantity')) ?></th>
          <th><?= mb_strtoupper(lang('FinancialDocuments.labelItemUnitPrice2')) ?></th>
          <th><?= mb_strtoupper(lang('FinancialDocuments.labelItemLineTotal')) ?></th>
        </tr>
      </thead>
      <tbody>
    <?php if (isset($items) && count($items)): ?>
    <?php $serialNumber = 1; ?>
    <?php foreach ($items as $item): ?>
    <?php
    $itemId = $item['item_id'];
    $itemCode = $itemModel->getCodeById($itemId);
    $vehicle = $vehicleModel->getVehicleById($item['vehicle_identification_id']); 
    ?>     

        <tr>
          <td><?= $serialNumber ?></td>
          <td><?= $itemCode ?></td>
          <td><?= esc(mb_strtoupper($item['item_description'])) ?>
            <?php if (!empty($vehicle)) : ?>
            <br>
            <br>
            <?= lang('FinancialDocuments.labelChassisNumber') ?>: <?= $vehicle->chassis_number ?><br>
            <?= lang('FinancialDocuments.labelEngineNumber') ?>: <?= $vehicle->engine_number ?><br>
            
        <?php else : ?>
                       
        <?php endif; ?>

          </td>
          <td><?= number_format($item['quantity'], 0) ?></td>
          <td><?= formatDecimal($item['unit_price']) ?></td>    
          <td><?= formatDecimal($item['line_amount']) ?></td>
        </tr>
    <?php $serialNumber++; ?>     
    <?php endforeach ?>
    <?php endif ?>

      </tbody>
      <tfoot>
        <tr>
          <td colspan="5" class="text-end"><strong><?= mb_strtoupper(lang('FinancialDocuments.labelSubTotal')) ?></strong></td>
          <td><?= formatDecimal($financialDocument->sub_total_amount) ?></td>
        </tr>
        <tr>
          <td colspan="5" class="text-end"><strong><?= mb_strtoupper(lang('FinancialDocuments.labelVat')) ?></strong></td>
          <td><?= formatDecimal($financialDocument->tax_amount) ?></td>
        </tr>
        <tr>
          <td colspan="5" class="text-end"><strong><?= mb_strtoupper(lang('FinancialDocuments.labelGrandTotal')) ?></strong></td>
          <td><?= formatDecimal($financialDocument->grand_total_amount) ?></td>
        </tr>
      </tfoot>
    </table>