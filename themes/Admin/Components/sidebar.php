<?php

$maintenance_links = [
    lang('Maintenance.maintenanceTitle') => 'maintenance/requests',
    lang('Maintenance.newMaintenanceRequestSidebarTitle') => 'maintenance/requests/new',
    
];


$vehicle_links = [
    lang('Vehicles.vehicleTitle') => 'vehicles',
    lang('Vehicles.newVehicle') => 'vehicles/new',
];


$qpmmetric_links = [
    lang('Qpmmetrics.qpmmetricTitle') => 'qpmmetrics',
    'New period' => 'qpmmetrics/new',
];

$user_links = [
    lang('Users.usersModTitle') => 'users',
    'New user' => 'users/new',
];

$report_links = [
    'Reports snapshot' => 'reports/snapshot',
    'Status reports' => 'reports/status',
    'Proformas reports' => 'reports/proformas',
    'Sales reports' => 'reports/sales',
    lang('InventoryReports.pageTitle') => 'reports/inventory',
    'Low stock items report' => 'reports/inventory/low-stock-items',
    'Slow-moving / idle stock' => 'reports/inventory/slow-moving-items',
    'Transaction history' => 'reports/inventory/transaction-history',
    lang('MaintenanceReports.pageTitle') => 'reports/maintenance',
    'Parts usage by vehicle' => 'reports/maintenance/parts-usage-by-vehicle'
];

$settings_links = [
    'Banks' => 'settings/banks',
    'Departments' => 'settings/departments',
    'Predefined feedback' => 'settings/predefined-feedback',
    'Email' => 'settings/email',
    'General' => 'settings/general',
    //'Consent' => 'settings/consent',
    'QPM items' => 'settings/qpmitems',
    //'Tax rates' => 'settings/tax-rates',
    'User groups' => 'settings/groups',
    //'Users' => 'settings/users',
    //'Widgets' => 'settings/widgets',
];
?> 



<a class="px-3 d-block fs-3 text-light text-decoration-none me-0" href="<?= site_url(ADMIN_AREA) ?>">
    <div class="site-stamp rounded d-inline-flex align-content-center justify-content-center">
        <?= substr(setting('Site.siteName') ?? 'bonfire', 0, 1) ?>
    </div>
    <span class="site-name"><?= setting('Site.siteName') ?? 'bonfire' ?></span>
</a>


<div class="pt-3">

    <!-- Dashboard -->
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link <?= url_is(ADMIN_AREA) ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA) ?>" title="<?= lang('Bonfire.dashboard') ?>">
                <i class="fas fa-home"></i>
                <span><?= lang('Bonfire.dashboard') ?></span>
            </a>
        </li>
    </ul>


<?php if (isset($menu)) : ?>
        <?php foreach ($menu->collections() as $collection) : ?>
            <?php if ($collection->hasVisibleItems()) : ?>
                <div>
                    <ul class="nav flex-column px-0 fd-none d-none">
                        <?php if ($collection->isCollapsible()) : ?>
                            <li class="nav-item">
                                <a class="nav-link <?= $collection->isActive() ? 'active' : '' ?>" href="#">
                                    <?= $collection->icon ?>
                                    <span><?= $collection->title ?></span>
                                </a>
                            </li>
                            <ul class="nav subnav flex-column mb-2  <?= $collection->isActive() ? 'active' : 'flyout' ?>">
                                <li class="nav-item nav-title">
                                    <a class="nav-link">
                                        <?= $collection->title ?>
                                    </a>
                                </li>
                        <?php endif ?>

                        <?php foreach ($collection->items() as $item) : ?>
                            <?php if ($item->userCanSee()): ?>
                                <li class="nav-item">
                                    <a class="nav-link <?= url_is($item->url . '*') ? 'active' : '' ?>" href="<?= $item->url ?>">
                                        <?php if (! $collection->isCollapsible()) : ?>
                                            <?= $item->icon ?>
                                        <?php endif ?>
                                        <span><?= $item->title ?></span>
                                    </a>
                                </li>
                            <?php endif ?>
                        <?php endforeach ?>
                        <?php if ($collection->isCollapsible()) : ?>
                            </ul>
                        <?php endif ?>
                    </ul>
                </div>
            <?php endif ?>
        <?php endforeach ?>
    <?php endif ?>






<!-- My code start -->
<div>
    <ul class="nav flex-column px-0"> 

      <!-- CRM Group -->
        <div class="nav-item">
            <a class="nav-link  <?= url_is(ADMIN_AREA . '/customers') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/customers/' . '*') ? 'active' : '' ?>" data-bs-toggle="collapse" href="#crmGroup" role="button">
                <i class="fas fa-users"></i> <span>CRM<i class="fas fa-angle-down float-end"></i></span>
            </a>
            <div class="collapse" id="crmGroup">
                <ul class="nav flex-column px-0">                 

                    <li class="nav-item">
                        <a class="nav-link <?= url_is(ADMIN_AREA . '/customers') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/customers/' . '*') ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/customers') ?>">
                           <span><?= lang('Clients.clientName') ?></span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= url_is(ADMIN_AREA . '/customers/new') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/customers/' . '*') ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/customers/new') ?>">
                           <span><?= lang('Clients.newClient') ?></span>
                        </a>
                    </li>

                     <li class="nav-item d-none">
                        <a class="nav-link <?= url_is(ADMIN_AREA . '/followedup') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/followedup/' . '*') ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/followedup') ?>">
                            <span><?= lang('Clients.followedUp') ?></span>
                        </a>
                    </li>


                    <li class="nav-item d-none">
                        <a class="nav-link <?= url_is(ADMIN_AREA . '/unfollowed') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/unfollowed/' . '*') ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/unfollowed') ?>">
                            <span><?= lang('Clients.unFollowed') ?></span>
                        </a>
                    </li>
                   
                </ul>
            </div>
        </li>



        <!-- Transactions Group -->
        <li class="nav-item">
            <a class="nav-link <?= url_is(ADMIN_AREA . '/proformas') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/proformas/' . '*') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/sales-invoices') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/sales-invoices/' . '*') ? 'active' : '' ?>" data-bs-toggle="collapse" href="#transactionsGroup" role="button">
                <i class="fas fa-credit-card"></i> <span>Transactions
                <i class="fas fa-angle-down float-end"></i></span>
            </a>
            <div class="collapse" id="transactionsGroup">
                <ul class="nav flex-column px-0">
                    <li class="nav-item">
                        <a class="nav-link <?= url_is(ADMIN_AREA . '/proformas') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/proformas/' . '*') ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/proformas') ?>">
                            <span><?= lang('FinancialDocuments.quoteTitle') ?></span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url(ADMIN_AREA . '/proformas/new') ?>">
                            <span><?= lang('FinancialDocuments.newQuote') ?></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= url_is(ADMIN_AREA . '/sales-invoices') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/sales-invoices/' . '*') ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/sales-invoices') ?>">
                            <span><?= lang('FinancialDocuments.salesInvoiceTitle') ?></span>
                        </a>
                    </li>

                     <li class="nav-item">
                        <a class="nav-link" href="<?= site_url(ADMIN_AREA . '/sales-invoices/new') ?>">
                            <span><?= lang('FinancialDocuments.newSalesInvoice2') ?></span>
                        </a>
                    </li>
                   
                </ul>
            </div>
        </li>

        <!-- Maintenance Group -->
        <li class="nav-item">
        <a class="nav-link collapsed 
            <?= url_is(ADMIN_AREA . '/maintenance/requests') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/maintenance/requests/new') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/maintenance/activities') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/maintenance/schedule') ? 'active' : '' ?>" data-bs-toggle="collapse" href="#maintenanceGroup" role="button" aria-expanded="false" aria-controls="maintenanceGroup">
        <i class="fas fa-wrench"></i> <span><?= lang('Maintenance.maintenanceTitle') ?>
        <i class="fas fa-angle-down float-end"></i></span>
        </a>
        <div class="collapse" id="maintenanceGroup">
        <ul class="nav flex-column px-0">
            <?php foreach ($maintenance_links as $maintenance => $url): ?>  <li class="nav-item">
                    <a class="nav-link <?= url_is(ADMIN_AREA . '/' . $url) ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/' . $url) ?>">
                        <span><?= $maintenance ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        </div>
        </li>

        <!-- Qpmmetrics Group -->
        <li class="nav-item">
        <a class="nav-link collapsed 
            <?= url_is(ADMIN_AREA . '/qpmmetrics') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/qpmmetrics/new') ? 'active' : '' ?>            
            " data-bs-toggle="collapse" href="#qpmmetricsGroup" role="button" aria-expanded="false" aria-controls="qpmmetricsGroup">
        <i class="fas fa-tachometer"></i> <span>QPM metrics
        <i class="fas fa-angle-down float-end"></i></span>
        </a>
        <div class="collapse" id="qpmmetricsGroup">
        <ul class="nav flex-column px-0">
            <?php foreach ($qpmmetric_links as $qpmmetric => $url): ?>  <li class="nav-item">
                    <a class="nav-link <?= url_is(ADMIN_AREA . '/' . $url) ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/' . $url) ?>">
                        <span><?= $qpmmetric ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        </div>
        </li>

        <!-- Inventory Group -->
        <li class="nav-item">
            <a class="nav-link 
            <?= url_is(ADMIN_AREA . '/items') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/items/' . '*') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/parts') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/parts/' . '*') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/tractors') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/tractors/' . '*') ? 'active' : '' ?>
            " data-bs-toggle="collapse" href="#inventoryGroup" role="button">
                <i class="fas fa-cube"></i> <span>Inventory
                <i class="fas fa-angle-down float-end"></i></span>
            </a>
            <div class="collapse" id="inventoryGroup">
                <ul class="nav flex-column px-0">
                    <li class="nav-item">
                        <a class="nav-link <?= url_is(ADMIN_AREA . '/items') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/items/' . '*') ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/items') ?>">
                            <span>Items</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= url_is(ADMIN_AREA . '/parts') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/parts/' . '*') ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/parts') ?>">
                            <span>Parts</span>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= url_is(ADMIN_AREA . '/tractors') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/tractors/' . '*') ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/tractors') ?>">
                            <span>Tractors</span>
                        </a>
                    </li>
                   
                </ul>
            </div>
        </li>


        <!-- Vehicles Group -->
        <li class="nav-item">
        <a class="nav-link collapsed 
            <?= url_is(ADMIN_AREA . '/vehicles') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/vehicles/' . '*') ? 'active' : '' ?>" data-bs-toggle="collapse" href="#vehiclesGroup" role="button" aria-expanded="false" aria-controls="vehiclesGroup">
        <i class="fas fa-truck"></i> <span>Vehicles
        <i class="fas fa-angle-down float-end"></i></span>
        </a>
        <div class="collapse" id="vehiclesGroup">
        <ul class="nav flex-column px-0">
            <?php foreach ($vehicle_links as $vehicle => $url): ?>  <li class="nav-item">
                    <a class="nav-link <?= url_is(ADMIN_AREA . '/' . $url) ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/' . $url) ?>">
                        <span><?= $vehicle ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        </div>
        </li>

        <!-- Users Group -->
        <li class="nav-item">
        <a class="nav-link collapsed 
            <?= url_is(ADMIN_AREA . '/users') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/users/' . '*') ? 'active' : '' ?>" data-bs-toggle="collapse" href="#usersGroup" role="button" aria-expanded="false" aria-controls="usersGroup">
        <i class="fas fa-users"></i> <span><?= lang('Users.usersModTitle') ?>
        <i class="fas fa-angle-down float-end"></i></span>
        </a>
        <div class="collapse" id="usersGroup">
        <ul class="nav flex-column px-0">
            <?php foreach ($user_links as $user => $url): ?>  <li class="nav-item">
                    <a class="nav-link <?= url_is(ADMIN_AREA . '/' . $url) ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/' . $url) ?>">
                        <span><?= $user ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        </div>
        </li>

        <!-- Reports Group -->
        <li class="nav-item">
        <a class="nav-link collapsed 
            <?= url_is(ADMIN_AREA . '/reports/snapshot') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/reports/status') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/reports/proformas') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/reports/sales') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/reports/maintenance') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/reports/inventory') ? 'active' : '' ?>" data-bs-toggle="collapse" href="#reportsGroup" role="button" aria-expanded="false" aria-controls="reportsGroup">
        <i class="fas fa-chart-column"></i> <span>Reports
        <i class="fas fa-angle-down float-end"></i></span>
        </a>
        <div class="collapse" id="reportsGroup">
        <ul class="nav flex-column px-0">
            <?php foreach ($report_links as $report => $url): ?>  <li class="nav-item">
                    <a class="nav-link <?= url_is(ADMIN_AREA . '/' . $url) ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/' . $url) ?>">
                        <span><?= $report ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        </div>
        </li>

        <!-- Settings Group -->
        <li class="nav-item">
        <a class="nav-link collapsed 
            <?= url_is(ADMIN_AREA . '/settings/banks') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/settings/consent') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/settings/departments') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/settings/email') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/settings/general') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/settings/predefined-feedback') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/settings/qpmitems') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/settings/tax-rates') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/settings/groups') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/settings/users') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/settings/widgets') ? 'active' : '' ?>
            " data-bs-toggle="collapse" href="#settingsGroup" role="button" aria-expanded="false" aria-controls="settingsGroup">
        <i class="fas fas fa-cog"></i> <span>Settings
        <i class="fas fa-angle-down float-end"></i></span>
        </a>
        <div class="collapse" id="settingsGroup">
        <ul class="nav flex-column px-0">
            <?php foreach ($settings_links as $setting => $url): ?>  <li class="nav-item">
                    <a class="nav-link <?= url_is(ADMIN_AREA . '/' . $url) ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/' . $url) ?>">
                        <span><?= $setting ?></span>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        </div>
        </li>
        

</ul>
</div>
               
<!-- My code end -->
   
</div>

<script>
  // Optional: You can add some JavaScript to handle initial collapse state if needed.
  // For instance, if you want the CRM group to be open by default on certain pages.
    // vehiclesGroup
  document.addEventListener('DOMContentLoaded', function() {
    const crmGroup = document.getElementById('crmGroup');
    const transactionsGroup = document.getElementById('transactionsGroup');
    const inventoryGroup = document.getElementById('inventoryGroup');
    const reportsGroup = document.getElementById('reportsGroup');
    const settingsGroup = document.getElementById('settingsGroup');
    const vehiclesGroup = document.getElementById('vehiclesGroup');
    const maintenanceGroup = document.getElementById('maintenanceGroup');
    const usersGroup = document.getElementById('usersGroup');
    const qpmmetricsGroup = document.getElementById('qpmmetricsGroup');
    
    
    if (window.location.href.includes('<?= site_url(ADMIN_AREA . '/') ?>customers')) {
      crmGroup.classList.add('show'); 
    }

    if (window.location.href.includes('<?= site_url(ADMIN_AREA . '/') ?>proformas')) {
      transactionsGroup.classList.add('show'); 
    }

    if (window.location.href.includes('<?= site_url(ADMIN_AREA . '/') ?>sales-invoices')) {
      transactionsGroup.classList.add('show'); 
    }

    if (window.location.href.includes('<?= site_url(ADMIN_AREA . '/') ?>items')) {
      inventoryGroup.classList.add('show'); 
    }
    
    if (window.location.href.includes('<?= site_url(ADMIN_AREA . '/') ?>parts')) {
      inventoryGroup.classList.add('show'); 
    }

    if (window.location.href.includes('<?= site_url(ADMIN_AREA . '/') ?>tractors')) {
      inventoryGroup.classList.add('show'); 
    }

    if (window.location.href.includes('<?= site_url(ADMIN_AREA . '/') ?>vehicles')) {
      vehiclesGroup.classList.add('show'); 
    }

    if (window.location.href.includes('<?= site_url(ADMIN_AREA . '/') ?>users')) {
      usersGroup.classList.add('show'); 
    }

    if (window.location.href.includes('<?= site_url(ADMIN_AREA . '/') ?>qpmmetrics')) {
      qpmmetricsGroup.classList.add('show'); 
    }

    if (window.location.href.includes('<?= site_url(ADMIN_AREA . '/') ?>reports/snapshot')) {
      reportsGroup.classList.add('show'); 
    }

    if (window.location.href.includes('<?= site_url(ADMIN_AREA . '/') ?>reports/status')) {
      reportsGroup.classList.add('show'); 
    }

    if (window.location.href.includes('<?= site_url(ADMIN_AREA . '/') ?>reports/proformas')) {
      reportsGroup.classList.add('show'); 
    }

    if (window.location.href.includes('<?= site_url(ADMIN_AREA . '/') ?>reports/sales')) {
      reportsGroup.classList.add('show'); 
    }

    if (window.location.href.includes('<?= site_url(ADMIN_AREA . '/') ?>reports/inventory')) {
      reportsGroup.classList.add('show'); 
    }


    if (window.location.href.includes('<?= site_url(ADMIN_AREA . '/') ?>reports/maintenance')) {
      reportsGroup.classList.add('show'); 
    }

    if (window.location.href.includes('<?= site_url(ADMIN_AREA . '/maintenance/') ?>requests')) {
      maintenanceGroup.classList.add('show'); 
    }

    if (window.location.href.includes('<?= site_url(ADMIN_AREA . '/settings/') ?>banks')) {
      settingsGroup.classList.add('show'); 
    }

    if (window.location.href.includes('<?= site_url(ADMIN_AREA . '/settings/') ?>consent')) {
      settingsGroup.classList.add('show'); 
    }

    if (window.location.href.includes('<?= site_url(ADMIN_AREA . '/settings/') ?>departments')) {
      settingsGroup.classList.add('show'); 
    }

    if (window.location.href.includes('<?= site_url(ADMIN_AREA . '/settings/') ?>email')) {
      settingsGroup.classList.add('show'); 
    }

    if (window.location.href.includes('<?= site_url(ADMIN_AREA . '/settings/') ?>general')) {
      settingsGroup.classList.add('show'); 
    }

    if (window.location.href.includes('<?= site_url(ADMIN_AREA . '/settings/') ?>predefined-feedback')) {
      settingsGroup.classList.add('show'); 
    }
    
    if (window.location.href.includes('<?= site_url(ADMIN_AREA . '/settings/') ?>groups')) {
      settingsGroup.classList.add('show'); 
    }

    if (window.location.href.includes('<?= site_url(ADMIN_AREA . '/settings/') ?>users')) {
      settingsGroup.classList.add('show'); 
    }

    if (window.location.href.includes('<?= site_url(ADMIN_AREA . '/settings/') ?>widgets')) {
      settingsGroup.classList.add('show'); 
    }

    if (window.location.href.includes('<?= site_url(ADMIN_AREA . '/settings/') ?>tax-rates')) {
      settingsGroup.classList.add('show'); 
    }

    if (window.location.href.includes('<?= site_url(ADMIN_AREA . '/settings/') ?>qpmitems')) {
      settingsGroup.classList.add('show'); 
    }

  });
</script>