<?php

namespace App\Modules\Vehicles;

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
            'title'           => lang('Vehicles.vehicleTitle'),
            'namedRoute'      => 'vehicleidentification-list',
            'fontAwesomeIcon' => 'fas fa-tractor',
            'permission'      => 'vehicleidentification.list',
        ]);
        $sidebar->menu('sidebar')->collection('content')->addItem($item);
        

       
    }
}
