<?php $this->extend('master'); ?>
<?php $this->section('main'); ?>

<x-page-head>
<div class="row">
    <div class="col">
        <h2><?= lang('Clients.clientTitle') ?></h2>
    </div>
    <?php if (auth()->user()->can('clients.create')): ?>
        <div class="col-auto">
            <a href="<?= url_to(
                'customer-new',
            ) ?>" class="d-inline-flex align-items-center btn btn-primary px-4 py-2 text-decoration-none rounded-pill"><i class="fas fa-plus me-2"></i><?= lang(
'Clients.newClient',
) ?></a>
        </div>
    <?php endif; ?>
</div>
</x-page-head>




<!-- Tabs -->
<ul class="nav nav-tabs nav-fill" id="customerTabs" role="tablist" style="margin-bottom: -2px;">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="allCustomers-tab" data-bs-toggle="tab" data-bs-target="#allCustomers" type="button" role="tab" aria-controls="allCustomers" aria-selected="true"
                hx-get="<?= $adminLink . 'all' ?>" hx-trigger="load" hx-target="#allCustomers" hx-swap="innerHTML">
                <?= view('App\Modules\Clients\Views\partials\_skeleton', 
                    [
                        'rows'  => 5,
                        'label' => lang('Clients.loading'),
                    ]) 
                ?>
            <?= lang('Clients.all') ?>
        </button>
    </li>

    <li class="nav-item" role="presentation">
        <button class="nav-link" id="followedUp-tab" data-bs-toggle="tab" data-bs-target="#followedUp" type="button" role="tab" aria-controls="followedUp" aria-selected="false"
                hx-get="<?= $adminLink . 'followedup' ?>" hx-trigger="click once" hx-target="#followedUp" hx-swap="innerHTML">
            <?= lang('Clients.followedUp') ?>
        </button>
    </li>

    <li class="nav-item" role="presentation">
        <button class="nav-link" id="unFollowed-tab" data-bs-toggle="tab" data-bs-target="#unFollowed" type="button" role="tab" aria-controls="unFollowed" aria-selected="false"
                hx-get="<?= $adminLink . 'unfollowed' ?>" hx-trigger="click once" hx-target="#unFollowed" hx-swap="innerHTML">
            <?= lang('Clients.unFollowed') ?>
        </button>
    </li>   
</ul>

<div class="bg-white p-2 p-sm-4 mb-5 border rounded-2 shadow-sm">
    
    <div class="tab-content mt-4" id="customerTabsContent">        
        <div class="tab-pane fade show active" id="allCustomers" role="tabpanel" aria-labelledby="allCustomers-tab">
            <div class="tab-pane-loading"><?= lang('Clients.loading') ?></div>
                
                <?= view('App\Modules\Clients\Views\partials\_skeleton', 
                    [
                        'rows'  => 5,
                        'label' => lang('Clients.loading'),
                    ]) 
                ?>

        </div>
        <div class="tab-pane fade" id="followedUp" role="tabpanel" aria-labelledby="followedUp-tab">
            <div class="tab-pane-loading"><?= lang('Clients.loading') ?></div>
        </div>
        <div class="tab-pane fade" id="unFollowed" role="tabpanel" aria-labelledby="unFollowed-tab">
            <div class="tab-pane-loading"><?= lang('Clients.loading') ?></div>
        </div>     
    </div>
</div>

<?php $this->endSection(); ?>