<?php $this->extend('master'); ?>

<?php $this->section('main'); ?>

<x-page-head>
<div class="row align-items-center mb-4">
    <div class="col">
        <h2><?= lang('InventoryReports.pageTitle') ?></h2>
    </div>
    <div class="col-auto">
        <form hx-get="<?= $adminLink . 'render-report-partial' ?>" hx-target="#report_content" hx-swap="innerHTML" hx-push-url="false">

            <div class="input-group">
                <span class="input-group-text"><i class="fa-solid fa-calendar"></i></span>
                <input type="text" class="form-control" name="start_date" id="start_date" placeholder="Start date" required value="<?= esc($startDate) ?>">
                <span class="input-group-text">to</span>
                <input type="text" class="form-control" name="end_date" id="end_date" placeholder="End date" required value="<?= old('end_date', $endDate ?? '') ?>">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-chart-line"></i> <?= lang('InventoryReports.generateReport') ?></button>
            </div>
        </form>
    </div>
</div>
</x-page-head>


    <!-- Report content start here -->
    <div id="report_content">

          <?= $this->include('App\Modules\InventoryReports\Views\_report_partial') ?>

    </div>    


<?php $this->endSection() ?>

