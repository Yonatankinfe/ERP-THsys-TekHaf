<?php

namespace App\Modules\Clients;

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
            'title'           => lang('Clients.clientTitle'),
            'namedRoute'      => 'customer-list',
            'fontAwesomeIcon' => 'fas fa-building',
            'permission'      => 'clients.view',
        ]);
        $sidebar->menu('sidebar')->collection('content')->addItem($item);
      
    }
}
