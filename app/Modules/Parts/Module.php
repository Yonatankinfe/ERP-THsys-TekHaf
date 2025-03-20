<?php

namespace App\Modules\Parts;

use Bonfire\Core\BaseModule;
use Bonfire\Menus\MenuItem;

//use App\Modules\Parts\Models\PartsModel;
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
            'title'           => lang('Parts.partTitle'),
            'namedRoute'      => 'parts-list',
            'fontAwesomeIcon' => 'fas fa-cube',
            'permission'      => 'parts.view',
        ]);
        $sidebar->menu('sidebar')->collection('content')->addItem($item);       
        
    }
}
