<div class="table-responsive">
<table data-order='[[ 1, "asc" ]]' id="itemsDatatable" class="table table-sm table-hover" style="width:100%;">

<thead>
<tr>
<th><?= lang('Items.itemCode') ?></th>
<th><?= lang('Items.title') ?></th>
<th><?= lang('Items.itemCategoryType') ?></th>
<th><?= lang('Items.itemClass') ?></th>
<th><?= lang('Items.itemQuantity') ?></th>
<th><?= lang('Items.itemPrice') ?></th>
<th><?= lang('Items.labelAction') ?></th>
</tr>
</thead>

<tbody>
<?php if (isset($items) && count($items)) : ?>
<?php foreach ($items as $item) : ?>
<tr>                    
<?= view('App\Modules\Items\Views\_row_info', ['item' => $item]) ?>
</tr>
<?php endforeach ?>
<?php endif ?>
</tbody>
</table>
</div>