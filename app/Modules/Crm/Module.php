<?php

namespace App\Modules\Crm;

use App\Modules\Crm\Models\AftersalesModel;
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

       

        $item = new MenuItem([
            'title' => lang('Crm.afterSales'),
            'namedRoute' => 'aftersales-list',
            'fontAwesomeIcon' => 'fas fa-headset',
            'permission' => 'aftersales.list',
        ]);

        //$sidebar->menu('sidebar')->collection('content')->addItem($item);
    }
}
