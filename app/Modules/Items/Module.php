<?php

namespace App\Modules\Items;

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
            'title'           => lang('Items.itemTitle'),
            'namedRoute'      => 'items-list',
            'fontAwesomeIcon' => 'fas fa-cube',
            'permission'      => 'items.view',
        ]);
        $sidebar->menu('sidebar')->collection('content')->addItem($item);


        // Call the centralized menu configuration
      //  Menus::adminSidebar();
        

       
    }
}
