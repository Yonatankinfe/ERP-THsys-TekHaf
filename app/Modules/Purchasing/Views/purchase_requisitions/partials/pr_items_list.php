<div id="conversion-modal-container"></div>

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
      <?= view('App\Modules\Purchasing\Views\purchase_requisitions/partials/pr_item_row', ['pr_item' => $pr_item, 'serialNumber' => $serialNumber]) ?>
    <?php $serialNumber++; ?>
      <?php endforeach ?>
    <?php endif ?>
  </tbody>

</table>
