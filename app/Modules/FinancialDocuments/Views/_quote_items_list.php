<table class="table table-bordered table-hover">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>DESCRIPTION</th>
          <th>QUANTITY</th>
          <th>UNIT COST</th>
          <th>LINE TOTAL</th>
        </tr>
      </thead>
      <tbody>
    <?php if (isset($items) && count($items)) : ?>
    <?php $serialNumber = 1; // Start the serial number from 1 ?>
    <?php foreach ($items as $item) : ?>
     

        <tr>
          <td><?= $serialNumber ?></td>
          <td><?= $item['item_description'] ?></td>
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
          <td colspan="4" class="text-end"><strong>SUB TOTAL</strong></td>
          <td><?= formatDecimal($financialDocument->sub_total_amount) ?></td>
        </tr>
        <tr>
          <td colspan="4" class="text-end"><strong>VAT - 15%</strong></td>
          <td><?= formatDecimal($financialDocument->tax_amount) ?></td>
        </tr>
        <tr>
          <td colspan="4" class="text-end"><strong>GRAND TOTAL</strong></td>
          <td><?= formatDecimal($financialDocument->grand_total_amount) ?></td>
        </tr>
      </tfoot>
    </table>