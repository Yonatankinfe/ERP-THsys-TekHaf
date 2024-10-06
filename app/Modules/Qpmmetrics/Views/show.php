<?php $this->extend('master') ?>
<?php $this->section('main') ?>
  <x-page-head>
        <div class="row">
            <div class="col">
                <a href="<?= site_url(ADMIN_AREA . '/qpmmetrics') ?>" class="back">&larr; <?= lang('Qpmmetrics.qpmmetricTitle') ?></a>
                <h2><?= ! is_null($qpmmetric->id) ? lang('Qpmmetrics.showPage') : lang('Qpmmetrics.newPeriod') ?>
                </h2>
            </div>
            <?php if (auth()->user()->can('qpmmetrics.create')): ?>
                <div class="col-auto">
                    <a href="<?= url_to('qpmmetric-measurements', $qpmmetric->id) ?>" class="btn btn-primary"><?= lang('Qpmmetrics.newMetricMeasurement') ?></a>
                </div>
            <?php endif ?>
        </div>
    </x-page-head>



<?php if (isset($qpmmetric) && $qpmmetric->deleted_at !== null) : ?>
<div class="alert danger">
<?= lang('Qpmmetrics.qpmmetricWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($qpmmetric->deleted_at)->humanize() ?>.
<a href="<?= url_to('recycler-restore', 'qpmmetrics', $qpmmetric->id) ?>"><?= lang('Qpmmetrics.restorePage')?></a>
</div>
<?php endif; ?>
<x-admin-box>
<form>
<?= csrf_field() ?>
<?php if (! is_null($qpmmetric->id)) : ?>
<input type="hidden" name="id" value="<?= $qpmmetric->id ?>">
<?php endif; ?>
<fieldset class="first">
<!-- <legend>Main Info</legend> todo: lang -->
<div class="row">
<div class="form-group col-12 col-lg-4">
<label for="period"
class="form-label"><?= lang('Qpmmetrics.period') ?></label>
<input disabled placeholder="<?= lang('Qpmmetrics.period') ?>" type="text" name="period" id="period" class="form-control" autocomplete="period"
value="<?= old('period', $qpmmetric->period ?? '') ?>">
</div> 
<div class="form-group col-12 col-lg-4">
<label for="month"
class="form-label"><?= lang('Qpmmetrics.month') ?></label>
<?php
$currentMonth = date('m');
$pMonth = old('month', $qpmmetric->month ?? '');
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
<!-- Content -->
<div class="form-group col-12 col-lg-4">
<label for="year"
class="form-label"><?= lang('Qpmmetrics.year') ?></label>

<input disabled placeholder="<?= lang('Qpmmetrics.year') ?>" type="text" name="year" id="year" class="form-control" autocomplete="year"
value="<?= old('year', $qpmmetric->year ?? '') ?>">

</div>
</div>             
</fieldset>
</form>
</x-admin-box>

<!-- Measurements -->
<x-admin-box>


<div class="table-responsive">
    <table class="table table-hover table-borderless">

        <?= $this->setData(['headers' => [
        'name'            => lang('Departments.department'),
        'title'         => lang('Qpmmetrics.title'),
        'target_value'       => lang('Qpmmetrics.targetValue'),
        'actual_value'       => lang('Qpmmetrics.actualValue'),
        'measurement_unit'       => lang('Qpmmetrics.measurementUnit'),
        'evaluated_by'       => lang('Qpmmetrics.evaluatedBy'),
        'measurement_date'    => lang('Qpmmetrics.measurementDate')
    ]])->include('_table_head') ?>
        
        <tbody>
        <?php if (isset($qpmmetricmeasurements) && count($qpmmetricmeasurements)) : ?>
            <?php foreach ($qpmmetricmeasurements as $measurement) : ?>
                <tr>                   
                       
                    
                   <td><?= esc($measurement['dept_name']) ?></td>
                   <td><?= esc($measurement['title']) ?></td>
                   <td><?= esc($measurement['target_value']) ?></td>
                    <td><?= esc($measurement['actual_value']) ?></td>
                    <td><?= esc($measurement['measurement_unit']) ?></td>
                    <td><?= esc($measurement['evaluated_by']) ?></td>

                    <td><?= esc($measurement['created_at']) ?></td>

                    <td class="justify-content-end">
                    <?php if (auth()->user()->can('qpmmetrics.edit') || auth()->user()->can('qpmmetrics.delete')): ?>
                    <!-- Action Menu -->
                    <div class="dropdown">
                    <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots" type="button"  data-bs-toggle="dropdown" aria-expanded="false"></button>
                    <ul class="dropdown-menu">
                    <?php if (auth()->user()->can('qpmmetrics.edit')) : ?>
                    <li><a href="<?= url_to('qpmmetric-edit', $measurement['id']) ?>" class="dropdown-item"><?= lang('Bonfire.edit') ?></a></li>
                    <?php endif ?>
                    <?php if (auth()->user()->can('qpmmetrics.delete')): ?>
                    <li><hr class="dropdown-divider"></li>
                    <li><a href="<?= url_to('qpmmetric-delete', $measurement['id']) ?>" class="dropdown-item"
                    onclick="return confirm(<?= lang('Bonfire.deleteResource', [lang('QpmItems.qpmitem')]) ?>)">
                    <?= lang('Bonfire.delete') ?>
                    </a>
                    </li>
                    <?php endif ?>
                    </ul>
                    </div>
                    <?php endif ?>
                    </td>

                </tr>
            <?php endforeach ?>
        <?php endif ?>
        </tbody>
    </table>
</div>


</x-admin-box>
<?php $this->endSection() ?>
