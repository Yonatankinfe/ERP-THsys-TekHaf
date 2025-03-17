<?php

namespace App\Modules\Banks;

use Bonfire\Core\BaseModule;
use Bonfire\Menus\MenuItem;

//use App\Modules\Banks\Models\BanksModel;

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
            'title'           => lang('Banks.bankTitle'),
            'namedRoute'      => 'banks-list',
            'fontAwesomeIcon' => 'fas fa-building',
            'permission'      => 'banks.view',
        ]);
        $sidebar->menu('sidebar')->collection('settings')->addItem($item);

       
    }
}
