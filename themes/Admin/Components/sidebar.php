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
    // Example: Open the group if the current URL contains '/admin/customers'
    if (window.location.href.includes('/admin/customers')) {
      crmGroup.classList.add('show'); // Use Bootstrap's show class for visibility
    }

    if (window.location.href.includes('/admin/proformas')) {
      transactionsGroup.classList.add('show'); // Use Bootstrap's show class for visibility
    }

    if (window.location.href.includes('/admin/sales-invoices')) {
      transactionsGroup.classList.add('show'); // Use Bootstrap's show class for visibility
    }
  });
</script>