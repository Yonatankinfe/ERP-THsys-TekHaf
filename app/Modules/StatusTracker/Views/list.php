<?php $this->extend('master') ?>

<?php $this->section('main') ?>
    <x-page-head>
        <div class="row">
            <div class="col">
                <h2><?= lang('StatusTracker.statusTrackerTitle') ?></h2>
            </div>
            <?php if (auth()->user()->can('statustracker.create')): ?>
                <div class="col-auto">
                    <a href="<?= url_to('status-tracker-new') ?>" class="btn btn-primary"><?= lang('StatusTracker.newStatusTracker') ?></a>
                </div>
            <?php endif ?>
        </div>
    </x-page-head>

   <x-admin-box>  
<div class="table-responsive">
<table data-order='[[ 0, "asc" ]]' id="statusTrackerDatatable" class="table table-sm table-hover" width="100%" style="width:100%;"></table>
</div>
</x-admin-box>
<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>

</script>
<?php $this->endSection() ?>
