<?php $this->extend('master') ?>
<?php $this->section('main') ?>
  <x-page-head>
        <div class="row">
            <div class="col">
            	<a href="<?= url_to('qpmmetric-show', $metric->id) ?>" class="back">&larr; <?= lang('Qpmmetrics.showPage') ?></a>
                <h2>Create measurement</h2>
            </div>
           
        </div>
    </x-page-head>



<x-admin-box>
<form action="<?= current_url() ?>" method="post" autocomplete="off">
<?= csrf_field() ?>

<input type="hidden" name="userId" id="userId" value="<?= auth()->id() ?>">


<?php if (! is_null($metric->id)) : ?>
<input type="hidden" name="qpm_metric_id" id="qpm_metric_id" value="<?= $metric->id ?>">
<?php endif; ?>



<fieldset class="first">
<!-- <legend>Main Info</legend> todo: lang -->
<div class="row">

<div class="col-12 col-lg-8">


<div class="mb-3">
<label for="department_id" class="form-label">Department name</label>

<select name="department_id" id="department_id" required class="form-control mb-3">
<option value="">Choose...</option>
<?php foreach ($departments as $department) : ?>
<option value="<?= $department['id'] ?>">
<?= $department['title'] ?? $department ?>
</option>
<?php endforeach ?>
</select>

</div>



</div>

<div class="col-12 col-lg-4">


<div class="form-group mb-2 d-none">
<label for="period"
class="form-label"><?= lang('Qpmmetrics.period') ?></label>
<input disabled placeholder="<?= lang('Qpmmetrics.period') ?>" type="text" name="period" id="period" class="form-control" autocomplete="period"
value="<?= old('period', $metric->period ?? '') ?>">
</div> 


<div class="row">


<div class="form-group mb-2 col-12 col-lg-6">
<label for="month"
class="form-label"><?= lang('Qpmmetrics.month') ?></label>
<?php
$currentMonth = date('m');
$pMonth = old('month', $metric->month ?? '');
?>
<?php
$monthList = "<select id='month' name='month' class='form-control' disabled>";
$monthList .= "<option value=''>Month</option>";
$monthList .= "<option value=\"01\"";
if ($pMonth == "01") {
$monthList .= " selected";
}
$monthList .= ">" . "January" . "</option>";

$monthList .= "<option value=\"02\"";
if (@$pMonth == "02") {
$monthList .= " selected";
}
$monthList .= ">" . "February" . "</option>";

$monthList .= "<option value=\"03\"";
if (@$pMonth == "03") {
$monthList .= " selected";
}
$monthList .= ">" . "March" . "</option>";

$monthList .= "<option value=\"04\"";
if (@$pMonth == "04") {
$monthList .= " selected";
}
$monthList .= ">" . "April" . "</option>";

$monthList .= "<option value=\"05\"";
if (@$pMonth == "05") {
$monthList .= " selected";
}
$monthList .= ">" . "May" . "</option>";

$monthList .= "<option value=\"06\"";
if (@$pMonth == "06") {
$monthList .= " selected";
}
$monthList .= ">" . "June" . "</option>";

$monthList .= "<option value=\"07\"";
if (@$pMonth == "07") {
$monthList .= " selected";
}
$monthList .= ">" . "July" . "</option>";

$monthList .= "<option value=\"08\"";
if (@$pMonth == "08") {
$monthList .= " selected";
}
$monthList .= ">" . "August" . "</option>";

$monthList .= "<option value=\"09\"";
if (@$pMonth == "09") {
$monthList .= " selected";
}
$monthList .= ">" . "September" . "</option>";

$monthList .= "<option value=\"10\"";
if (@$pMonth == "10") {
$monthList .= " selected";
}
$monthList .= ">" . "October" . "</option>";

$monthList .= "<option value=\"11\"";
if (@$pMonth == "11") {
$monthList .= " selected";
}
$monthList .= ">" . "November" . "</option>";

$monthList .= "<option value=\"12\"";
if (@$pMonth == "12") {
$monthList .= " selected";
}
$monthList .= ">" . "December" . "</option>";
$monthList .= "</select>";
echo $monthList;
?>
<p id="month_error" class="text-danger">
<?php if (has_error('month')) {
echo error('month');
} ?>
</p>
</div>



<div class="form-group mb-2 col-12 col-lg-6">
<label for="year"
class="form-label"><?= lang('Qpmmetrics.year') ?></label>
<input disabled placeholder="<?= lang('Qpmmetrics.year') ?>" type="text" name="year" id="year" class="form-control" autocomplete="year"
value="<?= old('year', $metric->year ?? '') ?>">
</div>
</div>
</div>
</div>             
</fieldset>

</x-admin-box>

<x-admin-box>

<fieldset class="first">
<legend class="d-none9">Metric measurements</legend>
<p>Please fill accurate information for each measurement.</p> 

<div class="row">
<div class="col-12">
<div class="table-responsive">
<table class="table table-border table-hover table-nowrap">
<thead>
<tr>
<td class="w-50">Quality performance measurements</td>
<td style="width: 4rem">Unit</td>
<td>Target value</td>
<td>Actual value</td>
</tr>
</thead>
<tbody>
<?php foreach ($items as $item) : ?>
<tr>
<td>
<div class="text-wrap">
<?= $item['title'] ?>
<input class="form-control" type="hidden" value="<?= $item['id'] ?>" name="item_id[]" id="item_id">
<input class="form-control" type="hidden" value="<?= $item['title'] ?>" name="title[]" id="title">


</div>
</td>
<td>
<?= $item['measurement_unit'] ?>
<input type="hidden" value="<?= $item['measurement_unit'] ?>" name="measurement_unit[]" id="measurement_unit">
</td>
<td>
<?= $item['target_value'] ?>
<input type="hidden" name="target_value[]" id="target_value_<?= $item['id'] ?>" value="<?= $item['target_value'] ?>">
</td>
<td>

<input type="text" name="actual_value[]" id="actual_value_<?= $item['id'] ?>" class="form-control" value="" required>


</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
</div>
</div>
 
</fieldset>
<x-button-container>
<x-button>Save measurement</x-button>
</x-button-container>

</form>
</x-admin-box>

<br/>

<?php $this->endSection() ?>

