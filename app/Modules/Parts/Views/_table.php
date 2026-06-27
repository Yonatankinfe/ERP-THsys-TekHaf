<div class="table-responsive">
<table data-order='[[ 1, "asc" ]]' id="partsData2" class="table table-sm table-hover" width="100%" style="width:100%;"></table>
</div>

<script>

var dataSet = [
<?php if (isset($parts) && count($parts)) : ?>
<?php foreach ($parts as $part) : ?>

<?php

if (auth()->user()->can('parts.edit')) {
    $displayEdit = '';
} else {
    $displayEdit = 'display:none;';
}

$id = $part->id;


$showLink =
    "<li><a class='dropdown-item' href='" .
    url_to('part-show', $id) .
    "'>Show</a></li>";    


$editLink =
        "<li><hr class='dropdown-divider'></li><li><a class='dropdown-item' href='" .
        url_to('part-edit', $id) .
        "'>" .
        lang('Bonfire.edit') .
        '</a></li>';    


$buttons =
    "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'>" .
    $showLink .
    $editLink .
    '</ul></div>';


$code = esc($part->part_number);
$codeLink =
    "<a href='" . url_to('part-show', $part->id) . "'>" . $code . '</a>';


$title = esc(standardize_name($part->part_name));
$titleLink = $title;
$titleLink =
    "<a href='" . url_to('part-edit', $part->id) . "'>" . $title . '</a>';
?>



<?php echo ' [ "' .
    $codeLink .
    '", 
"' .
    esc(mb_strtoupper(trim($part->part_name))) .
    '",
"' .
    esc($part->unit_price) .
    '",
"' .
    esc($part->stock_quantity) .
    '",

"' .
    esc($part->updated_at) .
    '", 
"' .
    $buttons .
    '" ],'; ?>

<?php endforeach; ?>
<?php endif; ?>

];



$(document).ready(function() {


new DataTable('#partsData2', {
    columns: [
        { title: '<?= lang('Parts.partNumber') ?>' },
        { title: '<?= lang('Parts.partName') ?>' },
        { title: '<?= lang('Parts.unitPrice') ?>' },
        { title: '<?= lang('Parts.quantityOnHand') ?>' },
        { title: '<?= lang('Parts.updated') ?>' },
        { title: '<?= lang('Parts.labelAction') ?>' }
    ],
    pageLength: 25,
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


});


</script>