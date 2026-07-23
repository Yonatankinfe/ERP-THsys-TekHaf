<?php $this->extend('master') ?>

<?php $this->section('main') ?>

    <x-page-head>
        <div class="row">
            <div class="col">
                <h2><?= lang('Items.itemTitle') ?></h2>
            </div>
            <?php if (auth()->user()->can('items.create')): ?>
                <div class="col-auto">
                    <a href="<?= url_to('item-new') ?>" class="btn btn-primary text-decoration-none px-3 rounded-pill"><?= lang('Items.newItem') ?></a>
                </div>
            <?php endif ?>
        </div>
    </x-page-head>




<div class="row mb-3">

<div class="col-md-2">
<label for="categoryFilter" class="form-label"><?= lang('Items.itemCategoryType') ?></label>

<select id="categoryFilter" class="form-select">
    <option value=""><?= lang('Items.labelAll') ?></option>
    <option value="spareparts"><?= lang('Items.labelSpareParts') ?></option>
    <option value="tractors"><?= lang('Items.labelTractors') ?></option>
    <option value="implements"><?= lang('Items.labelImplements') ?></option>
    <option value="transport"><?= lang('Items.labelTransport') ?></option>
    <option value="export"><?= lang('Items.labelConstructionMachinery') ?></option>
    <option value="thresher"><?= lang('Items.labelThresher') ?></option>
    <option value="tyre"><?= lang('Items.labelTyre') ?></option>
    <option value="export"><?= lang('Items.labelExport') ?></option>
    <option value="other"><?= lang('Items.labelOther') ?></option>
</select>

</div>

<div class="col-md-2">

<label for="itemClassFilter" class="form-label"><?= lang('Items.itemClass') ?></label>
<select id="itemClassFilter" class="form-select">
    <option value=""><?= lang('Items.labelAll') ?></option>
    <option value="<?= getItemTypeName('stock_item') ?>"><?= lang('Items.labelStockItem') ?></option>
    <option value="<?= getItemTypeName('non_stock_item') ?>"><?= lang('Items.labelNonStockItem') ?></option>
    <option value="<?= getItemTypeName('description_only') ?>"><?= lang('Items.labelDescriptionOnly') ?></option>
</select>

</div>

<div class="col-md-8">

</div>
</div>



<x-admin-box>  
<div class="table-responsive">
<table data-order='[[ 1, "asc" ]]' id="itemsDatatable2" class="table table-hover align-middle" width="100%" style="width:100%;"></table>
</div>
</x-admin-box>




<?php $this->endSection() ?>

<?php $this->section('scripts') ?>

<script>

var dataSet = [
<?php if (isset($items) && count($items)) : ?>
<?php foreach ($items as $item) : ?>

<?php

if (auth()->user()->can('items.edit')) {
    $displayEdit = '';
} else {
    $displayEdit = 'display:none;';
}

$id = $item->id;


$showLink =
    "<li><a class='dropdown-item' href='" .
    url_to('item-show', $id) .
    "'>Show</a></li>";    


$editLink =
        "<li><hr class='dropdown-divider'></li><li><a class='dropdown-item' href='" .
        url_to('item-edit', $id) .
        "'>" .
        lang('Bonfire.edit') .
        '</a></li>';    


$buttons =
    "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'>" .
    $showLink .
    $editLink .
    '</ul></div>';


$code = esc($item->code);
$codeLink =
    "<a href='" . url_to('item-show', $item->id) . "'>" . $code . '</a>';


$title = esc(standardize_name($item->title));
$titleLink = $title;
$titleLink =
    "<a href='" . url_to('item-edit', $item->id) . "'>" . $title . '</a>';
?>



<?php echo ' [ "' .
    $codeLink .
    '", 
"' .
    esc(mb_strtoupper(trim($item->title))) .
    '",
"' .
    esc(ucfirst(mb_strtolower($item->category_type))) .
    '",
"' .
    getItemTypeName(esc($item->type)) .
    '",
"' .
    esc(number_format($item->price, 2)) .
    '", 
"' .
    esc($item->current_quantity) .
    '",    
"' .
    $buttons .
    '" ],'; ?>

<?php endforeach; ?>
<?php endif; ?>

];



$(document).ready(function() {


new DataTable('#itemsDatatable2', {
    columns: [
        { title: '<?= lang('Items.itemCode') ?>' },
        { title: '<?= lang('Items.labelName') ?>' },
        { title: '<?= lang('Items.itemCategoryType') ?>' },
        { title: '<?= lang('Items.itemClass') ?>' },        
        { title: '<?= lang('Items.itemSellingPrice') ?>' },
        { title: '<?= lang('Items.currentStock') ?>' },
        { title: '<?= lang('Items.labelAction') ?>' }
    ],
    pageLength: 25,
                layout: {
                topStart: {
                    search: {
                        placeholder: 'Search' // Custom search placeholder
                    }
                },
                topEnd: ['pageLength', 'buttons'],
                bottomStart: 'info',
                bottomEnd: 'paging'
            },
        buttons: [
                {
                    extend: 'excelHtml5',
                    text: '<i class="fa fa-file-excel"></i> Export to Excel',
                    title: 'Items_list_<?= date('YmdHis') ?>',
                    className: 'btn btn-success btn-sm me-1',
                    exportOptions: {
                        columns: ':visible:not(:last-child)'
                    }
                }

            ],
    autoWidth: false,
    data: dataSet

});


var thtable = $('#itemsDatatable2').DataTable();

$('#categoryFilter, #itemClassFilter').on('change', function () {
        thtable.column(2).search($('#categoryFilter').val());
        thtable.column(3).search($('#itemClassFilter').val());
        thtable.draw();
    });

});


</script>


<?php $this->endSection() ?>
