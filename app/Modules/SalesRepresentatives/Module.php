<?php

namespace App\Modules\SalesRepresentatives;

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
            'title'           => lang('SalesRepresentatives.salesRepTitle'),
            'namedRoute'      => 'salesrep-list',
            'fontAwesomeIcon' => 'fas fa-tachometer',
            'permission'      => 'salesrepresentatives.view',
        ]);
        $sidebar->menu('sidebar')->collection('settings')->addItem($item);

     
    }
}
