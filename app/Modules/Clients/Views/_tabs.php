<ul class="nav nav-tabs nav-fill" style="margin-bottom: -2px;">
    
    <li class="nav-item">
        <a class="nav-link <?php if ($tab === 'all') : ?> active <?php endif ?>"
           href="<?= site_url(ADMIN_AREA . '/customers') ?>">
            Followed up
            
        </a>
    </li>

        <li class="nav-item">
            <a class="nav-link <?php if ($tab === 'followedup') : ?> active <?php endif ?>"
               href="<?= site_url(ADMIN_AREA . '/customers/followedup') ?>">
                Followed up            
            </a>
        </li>   
        
    <li class="nav-item">
        <a class="nav-link <?php if ($tab === 'notfollowedup') : ?> active <?php endif ?>"
           href="<?= site_url(ADMIN_AREA . '/customers/notfollowedup') ?>">
            Not followed up
        </a>
    </li>      
    

    <?= service('resourceTabs')->renderTabsFor('customers') ?>

</ul>
