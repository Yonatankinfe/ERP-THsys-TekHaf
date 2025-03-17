<?php

namespace App\Modules\Regions;

use Bonfire\Core\BaseModule;
use Bonfire\Menus\MenuItem;

use App\Modules\Regions\Models\RegionsModel;
//use Bonfire\Widgets\Types\Charts\ChartsItem;
//use Bonfire\Widgets\Types\Stats\StatsItem;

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
            'title'           => lang('Regions.regionTitle'),
            'namedRoute'      => 'regions-list',
            'fontAwesomeIcon' => 'fas fa-building',
            'permission'      => 'regions.view',
        ]);
        $sidebar->menu('sidebar')->collection('settings')->addItem($item);

        
    }
}
