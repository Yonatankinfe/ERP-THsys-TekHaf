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


<!-- My code start -->
 <ul class="nav flex-column px-0 d-none">

      <!-- CRM Group -->
        <li class="nav-item">
            <a class="nav-link <?= url_is(ADMIN_AREA . '/customers') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/customers/' . '*') ? 'active' : '' ?>" data-bs-toggle="collapse" href="#crmGroup" role="button">
                <i class="fas fa-users-cog"></i> CRM
                <i class="fas fa-angle-down float-end"></i>
            </a>
            <div class="collapse" id="crmGroup">
                <ul class="nav flex-column px-0">                 

                    <li class="nav-item">
                        <a class="nav-link <?= url_is(ADMIN_AREA . '/customers') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/customers/' . '*') ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/customers') ?>">
                            Customers
                        </a>
                    </li>
                   
                </ul>
            </div>
        </li>



        <!-- Transactions Group -->
        <li class="nav-item">
            <a class="nav-link <?= url_is(ADMIN_AREA . '/proformas') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/proformas/' . '*') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/sales-invoices') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/sales-invoices/' . '*') ? 'active' : '' ?>" data-bs-toggle="collapse" href="#transactionsGroup" role="button">
                <i class="fas fa-credit-card"></i> Transactions
                <i class="fas fa-angle-down float-end"></i>
            </a>
            <div class="collapse" id="transactionsGroup">
                <ul class="nav flex-column px-0">
                    <li class="nav-item">
                        <a class="nav-link <?= url_is(ADMIN_AREA . '/proformas') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/proformas/' . '*') ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/proformas') ?>">
                            Proformas
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= url_is(ADMIN_AREA . '/sales-invoices') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/sales-invoices/' . '*') ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/sales-invoices') ?>">
                            Sales invoices
                        </a>
                    </li>
                   
                </ul>
            </div>
        </li>

        <!-- Inventory Group -->
        <li class="nav-item">
            <a class="nav-link <?= url_is(ADMIN_AREA . '/items') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/items/' . '*') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/tractors') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/tractors/' . '*') ? 'active' : '' ?>" data-bs-toggle="collapse" href="#inventoryGroup" role="button">
                <i class="fas fa-cube"></i> Inventory
                <i class="fas fa-angle-down float-end"></i>
            </a>
            <div class="collapse" id="inventoryGroup">
                <ul class="nav flex-column px-0">
                    <li class="nav-item">
                        <a class="nav-link <?= url_is(ADMIN_AREA . '/items') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/items/' . '*') ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/items') ?>">
                            Items
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= url_is(ADMIN_AREA . '/tractors') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/tractors/' . '*') ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/tractors') ?>">
                            Tractors
                        </a>
                    </li>
                   
                </ul>
            </div>
        </li>

        <!-- Reports Group -->
        <li class="nav-item">
            <a class="nav-link 
            <?= url_is(ADMIN_AREA . '/reports/snapshot') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/reports/status') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/reports/proformas') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/reports/sales') ? 'active' : '' ?>
            <?= url_is(ADMIN_AREA . '/reports/inventory') ? 'active' : '' ?>
            " data-bs-toggle="collapse" href="#reportsGroup" role="button">
                <i class="fas fa-chart-column"></i> Reports
                <i class="fas fa-angle-down float-end"></i>
            </a>
            <div class="collapse" id="reportsGroup">
                <ul class="nav flex-column px-0">
                    <li class="nav-item">
                        <a class="nav-link <?= url_is(ADMIN_AREA . '/reports/snapshot') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/reports/snapshot/' . '*') ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/reports/snapshot') ?>">
                            Reports snapshot
                        </a>
                    </li>

                     <li class="nav-item">
                        <a class="nav-link <?= url_is(ADMIN_AREA . '/reports/status') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/reports/status/' . '*') ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/reports/status') ?>">
                            Status reports
                        </a>
                    </li>

                      <li class="nav-item">
                        <a class="nav-link <?= url_is(ADMIN_AREA . '/reports/proformas') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/reports/proformas/' . '*') ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/reports/proformas') ?>">
                            Proformas reports
                        </a>
                    </li>

                     <li class="nav-item">
                        <a class="nav-link <?= url_is(ADMIN_AREA . '/reports/sales') ? 'active' : '' ?><?= url_is(ADMIN_AREA . '/reports/sales/' . '*') ? 'active' : '' ?>" href="<?= site_url(ADMIN_AREA . '/reports/sales') ?>">
                            Sales reports
                        </a>
                    </li>

                    <li class="nav-item d-none">
                        <a class="nav-link" href="<?= site_url(ADMIN_AREA . '/reports/inventory') ?>">
                            Inventory reports
                        </a>
                    </li>
                    
                </ul>
            </div>
        </li>

        <!-- Settings Group -->

</ul>
                
<!-- My code end -->

    <?php if (isset($menu)) : ?>
        <?php foreach ($menu->collections() as $collection) : ?>
            <?php if ($collection->hasVisibleItems()) : ?>
                <div>
                    <ul class="nav flex-column px-0">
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
</div>

<script>
  // Optional: You can add some JavaScript to handle initial collapse state if needed.
  // For instance, if you want the CRM group to be open by default on certain pages.
  document.addEventListener('DOMContentLoaded', function() {
    const crmGroup = document.getElementById('crmGroup');
    const transactionsGroup = document.getElementById('transactionsGroup');
    const inventoryGroup = document.getElementById('inventoryGroup');
    const reportsGroup = document.getElementById('reportsGroup');
    // Example: Open the group if the current URL contains '/admin/customers'
    if (window.location.href.includes('/admin/customers')) {
      crmGroup.classList.add('show'); // Use Bootstrap's show class for visibility
    }

    if (window.location.href.includes('/admin/proformas')) {
      transactionsGroup.classList.add('show'); // Use Bootstrap's show class for visibility
    }

    if (window.location.href.includes('/admin/sales-invoices')) {
      transactionsGroup.classList.add('show'); 
    }

     if (window.location.href.includes('/admin/items')) {
      inventoryGroup.classList.add('show'); 
    }

     if (window.location.href.includes('/admin/tractors')) {
      inventoryGroup.classList.add('show'); 
    }

     if (window.location.href.includes('/admin/reports/snapshot')) {
      reportsGroup.classList.add('show'); 
    }

     if (window.location.href.includes('/admin/reports/status')) {
      reportsGroup.classList.add('show'); 
    }

     if (window.location.href.includes('/admin/reports/proformas')) {
      reportsGroup.classList.add('show'); 
    }

     if (window.location.href.includes('/admin/reports/sales')) {
      reportsGroup.classList.add('show'); 
    }
  });
</script>