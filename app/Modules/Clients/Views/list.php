<?php $this->extend('master'); ?>
<?php $this->section('main'); ?>

<!-- ======================= Page header ======================= -->
<div class="erp-page-head mt-3 mb-0">
    <div class="erp-page-head__main">
        <nav class="erp-breadcrumb" aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA) ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= url_to('customer-list') ?>">CRM</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= lang('Clients.clientTitle') ?></li>
            </ol>
        </nav>

        <div class="erp-page-head__title-row">
            <h1 class="erp-page-head__title"><?= lang('Clients.clientTitle') ?></h1>
        </div>

        <p class="erp-page-head__sub">
            Manage customer profiles, contact details, and account relationships.
        </p>
    </div>

    <div class="erp-page-head__actions">
        <?php if (auth()->user()->can('clients.create')): ?>
            <a href="<?= url_to('customer-new') ?>" class="erp-btn erp-btn--primary text-decoration-none">
                <i class="fas fa-plus me-2"></i><?= lang('Clients.newClient') ?>
            </a>
        <?php endif ?>
    </div>
</div>

<!-- Stream tabs -->
<div class="erp-tabs-container">
    <button type="button" class="erp-tabs-scroll-btn" id="streamTabsScrollLeft" aria-label="Scroll tabs left" style="display: none;">
        <i class="fas fa-chevron-left" aria-hidden="true"></i>
    </button>

    <div class="erp-tabs">
        <ul class="nav nav-nowrap" id="customerStreamTabs" role="tablist" aria-label="Customers">
            <li class="nav-item" role="presentation">
            <button class="nav-link active" id="allCustomers-tab" data-bs-toggle="tab" data-bs-target="#allCustomers" type="button" role="tab" aria-controls="allCustomers" aria-selected="true"
                    hx-get="<?= $adminLink . 'all' ?>" hx-trigger="load" hx-target="#allCustomers" hx-swap="innerHTML">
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
    </div>

    <button type="button" class="erp-tabs-scroll-btn" id="tabsScrollRight" aria-label="Scroll tabs right" style="display: none;">
        <i class="fas fa-chevron-right" aria-hidden="true"></i>
    </button>
</div>

<div class="bg-white p-2 p-sm-4 mb-4 border rounded-3 shadow-sm">
    
    <div class="tab-content mt-4" id="customerTabsContent">
        
        <div class="tab-pane fade show active" id="allCustomers" role="tabpanel" aria-labelledby="allCustomers-tab">
            <?= view('App\Views\components\skeletons\_table', [
                'cols'         => 7,
                'rows'         => 5,
                'hasSelection' => false,
                'hasActions'   => true,
                'identityType' => 'simple',
                'density'      => 'compact',
                'card'         => false,
                'label'        => lang('Clients.loading'),
            ]) ?>            
        </div>

        <div class="tab-pane fade" id="followedUp" role="tabpanel" aria-labelledby="followedUp-tab">
            <?= view('App\Views\components\skeletons\_table', [
                'cols'         => 7,
                'rows'         => 5,
                'hasSelection' => false,
                'hasActions'   => true,
                'identityType' => 'simple',
                'density'      => 'compact',
                'card'         => false,
                'label'        => lang('Clients.loading'),
            ]) ?>    
        </div>

        <div class="tab-pane fade" id="unFollowed" role="tabpanel" aria-labelledby="unFollowed-tab">
            <?= view('App\Views\components\skeletons\_table', [
                'cols'         => 7,
                'rows'         => 5,
                'hasSelection' => false,
                'hasActions'   => true,
                'identityType' => 'simple',
                'density'      => 'compact',
                'card'         => false,
                'label'        => lang('Clients.loading'),
            ]) ?>    
        </div>
     
    </div>
</div>


<?php $this->endSection(); ?>
