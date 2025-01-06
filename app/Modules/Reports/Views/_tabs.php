<ul class="nav nav-tabs nav-fill" style="margin-bottom: -2px;">
    <li class="nav-item">
        <a class="nav-link <?php if ($tab === 'quote') : ?> active <?php endif ?>"
           href="<?= site_url(ADMIN_AREA . '/reports') ?>">
            Proformas
            
        </a>
    </li>
    
        
            <li class="nav-item">
                <a class="nav-link <?php if ($tab === 'permissions') : ?> active <?php endif ?>"
                   href="<?= site_url(ADMIN_AREA . '/reports/sales') ?>">
                    Sales invoices
                </a>
            </li>
        
    

    <?= service('resourceTabs')->renderTabsFor('reports') ?>
</ul>
