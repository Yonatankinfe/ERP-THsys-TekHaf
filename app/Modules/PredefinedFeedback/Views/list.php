<?php $this->extend('master'); ?>

<?php $this->section('main'); ?>

    <x-page-head>
        <div class="row">
            <div class="col">
                <h2><?= lang(
                    'PredefinedFeedback.predefinedFeedbackTitle',
                ) ?></h2>
            </div>
            <?php if (auth()->user()->can('predefinedfeedback.create')): ?>
                <div class="col-auto">
                    <a href="<?= url_to(
                        'predefined-feedback-new',
                    ) ?>" class="btn btn-primary"><?= lang(
    'PredefinedFeedback.newPredefinedFeedback',
) ?></a>
                </div>
            <?php endif; ?>
        </div>
    </x-page-head>



<x-admin-box>  
<div class="table-responsive">
<table data-order='[[ 0, "asc" ]]' id="predefinedFeedbackDatatable" class="table table-sm table-hover" width="100%" style="width:100%;"></table>
</div>
</x-admin-box>



<?php $this->endSection(); ?>



<?php $this->section('scripts'); ?>

<script>

var dataSet = [
<?php if (isset($predefinedfeedback) && count($predefinedfeedback)): ?>
<?php foreach ($predefinedfeedback as $feedback): ?>

<?php
if (auth()->user()->can('predefinedfeedback.edit')) {
    $displayEdit = '';
} else {
    $displayEdit = 'display:none;';
}
$id = $feedback->id;
$feedbackText = esc($feedback->feedback_text);
$event = esc($feedback->event);
$category = esc($feedback->category);
$isActive = esc($feedback->active) == 1 ? 'Yes' : 'No';
$position = esc($feedback->position);
$buttons =
    "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'><li style='$displayEdit'><a class='dropdown-item' href='" .
    url_to('predefined-feedback-edit', $id) .
    "'>" .
    lang('Bonfire.edit') .
    '</a></li></ul></div>';
?>

<?php echo ' [ "' .
    $feedbackText .
    '", 
"' .
    standardize_name($event) .
    ' ",
"' .
    standardize_name($category) .
    ' ",

"' .
    $isActive .
    '",

"' .
    $buttons .
    '" ],'; ?>

<?php endforeach; ?>
<?php endif; ?>

];



$(document).ready(function() {


new DataTable('#predefinedFeedbackDatatable', {
    columns: [
        { title: '<?= lang('PredefinedFeedback.feedbackText') ?>' },
        { title: '<?= lang('PredefinedFeedback.labelEvent') ?>' },
        { title: '<?= lang('PredefinedFeedback.category') ?>' },
        { title: '<?= lang('PredefinedFeedback.active') ?>' },
        { title: '<?= lang('PredefinedFeedback.labelAction') ?>' }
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

});

</script>

<?php $this->endSection(); ?> 