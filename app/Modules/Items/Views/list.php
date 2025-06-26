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
<label for="categoryFilter" class="form-label">Category</label>

<select id="categoryFilter" class="form-select">
    <option value="">All</option>
    <option value="spareparts">Spare parts</option>
    <option value="tractors">Tractors</option>
    <option value="implements">Implements</option>
    <option value="transport">Transport</option>
    <option value="thresher">Thresher</option>
    <option value="tyre">Tyre</option>
    <option value="export">Export</option>
    <option value="other">Other</option>
</select>

</div>

<div class="col-md-2">

<label for="itemClassFilter" class="form-label">Item class</label>
<select id="itemClassFilter" class="form-select">
    <option value="">All</option>
    <option value="stock_item">Stock item</option>
    <option value="non_stock_item">Non-stock item</option>
    <option value="description_only">Description only</option>
</select>

</div>

<div class="col-md-8">

</div>
</div>



<x-admin-box>  
<div class="table-responsive">
<table data-order='[[ 1, "asc" ]]' id="itemsDatatable2" class="table table-sm table-hover" width="100%" style="width:100%;"></table>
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

$buttons =
    "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'><li style='$displayEdit'><a class='dropdown-item' href='" .
    url_to('item-edit', $id) .
    "'>" .
    lang('Bonfire.edit') .
    '</a></li></ul></div>';

$title = esc(standardize_name($item->title));
$titleLink = $title;
$titleLink =
    "<a href='" . url_to('item-edit', $item->id) . "'>" . $title . '</a>';
?>

<?php echo ' [ "' .
    esc(trim($item->code)) .
    '", 
"' .
    esc(mb_strtoupper(trim($item->title))) .
    '",
"' .
    esc(ucfirst(mb_strtolower($item->category_type))) .
    '",
"' .
    esc($item->type) .
    '",
"' .
    esc($item->current_quantity) .
    '",
"' .
    esc($item->price) .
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
        { title: '<?= lang('Items.title') ?>' },
        { title: '<?= lang('Items.itemCategoryType') ?>' },
        { title: '<?= lang('Items.itemClass') ?>' },
        { title: '<?= lang('Items.itemQuantity') ?>' },
        { title: '<?= lang('Items.itemPrice') ?>' },
        { title: '<?= lang('Items.labelAction') ?>' }
    ],
    layout: {
            topEnd: 'pageLength',
        topStart: {
            search: {
                placeholder: 'Search'
            }
        },

    },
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
