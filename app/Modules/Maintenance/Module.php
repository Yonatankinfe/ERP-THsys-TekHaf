<?php

namespace App\Modules\Maintenance;

use Bonfire\Core\BaseModule;
use Bonfire\Menus\MenuItem;


class Module extends BaseModule
{
    /**
     * Setup our admin area needs.
     */
    public function initAdmin()
    {
        // Add to the Content menu
        $sidebar = service('menus');
        $item    = new MenuItem([
            'title'           => lang('Maintenance.maintenanceRequestTitle'),
            'namedRoute'      => 'maintenancerequest-list',
            'fontAwesomeIcon' => 'fas fa-tractor',
            'permission'      => 'maintenancerequest.list',
        ]);
        $sidebar->menu('sidebar')->collection('content')->addItem($item);
        

       
    }
}
