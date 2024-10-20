<?php $this->extend('master') ?>

<?php $this->section('main') ?>
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.bootstrap5.css">
    <x-page-head>
        <div class="row">
            <div class="col">
                <h2><?= lang('SalesRepresentatives.salesRepTitle') ?></h2>
            </div>
            <?php if (auth()->user()->can('salesrepresentatives.create')): ?>
                <div class="col-auto">
                    <a href="<?= url_to('salesrep-new') ?>" class="btn btn-primary"><?= lang('SalesRepresentatives.newSalesRep') ?></a>
                </div>
            <?php endif ?>
        </div>
    </x-page-head>

    <x-admin-box>
        
           

            <div class="row">
                <!-- List items -->
                <div class="col" >
                    <form action="<?= site_url(ADMIN_AREA . '/salesrepresentatives/delete-batch') ?>" method="post">
                        <?= csrf_field() ?>

                        <?= $this->include('App\Modules\SalesRepresentatives\Views\_table') ?>
                    </form>
                </div>

              
            </div>
        

    </x-admin-box>
<?php $this->endSection() ?>

<?php $this->section('scripts') ?>

<script>
    $(document).ready(function() {

    $('#salesRepDatatable').DataTable({
        layout: {
            topEnd: 'pageLength',
        topStart: {
            search: {
                placeholder: 'Search here...'
            }
        },

    }
    
    });

} );
</script>

<script src="https://cdn.datatables.net/2.1.8/js/dataTables.js"></script> 
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.bootstrap5.js"></script> 
<?php $this->endSection() ?>
