

<?php $this->extend('master') ?>
<?php $this->section('main') ?>
<x-page-head>
    <div class="row align-items-center mb-4">
        <div class="col">
            <h2 class="mb-0"><?= lang('Crm.afterSales') ?></h2>
        </div>
         <div class="col-auto">
            <div class="d-flex align-items-center gap-2">
                 <a 
                    class="d-inline-flex align-items-center btn btn-primary px-4 py-2 text-decoration-none rounded-pill"
                    href="<?= url_to('newcase-new') ?>"
                >
                    <i class="fas fa-plus me-2"></i>
                    <?= lang('Crm.newCase') ?>
</a>


                
            </div>
        </div>

</x-page-head>






<x-admin-box>
</x-admin-box>


<?php $this->endSection() ?>

