<?php $this->extend('master') ?>

<?php $this->section('main') ?>
    <x-page-head>
        <div class="row">
            <div class="col">
                <h2 class="text-2xl font-semibold"><?= lang('Purchasing.purchaseRequisitionsTitle') ?></h2>
            </div>
            <?php if (auth()->user()->can('purchaserequisitions.create')): ?>
                <div class="col-auto">
            <button 
                class="btn btn-primary text-decoration-none" 
                hx-get="<?php $adminLink . 'purchase-requisitions/create' ?>"
                hx-target="#form-container"
                hx-swap="innerHTML"
            >
                <?= lang('Purchasing.newPurchaseRequisitionPage') ?> 

            </button>
                </div>
            <?php endif ?>
        </div>
    </x-page-head>

    <x-admin-box>

    <div id="form-container" class="mb-6"></div>

        <div 
            id="requisitions-list-container" 
            hx-get="<?php $adminLink . 'purchase-requisitions/all' ?>"
            hx-trigger="load" 
            hx-target="#requisitions-list-container"
            hx-swap="innerHTML"
        >
            <p class="text-center text-gray-500">Loading requisitions...</p>
        </div>

    </x-admin-box>


<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>

</script>
<?php $this->endSection() ?>
