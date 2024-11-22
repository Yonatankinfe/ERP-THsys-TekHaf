<?php

namespace App\Modules\StatusTracker;

use Bonfire\Core\BaseModule;
use Bonfire\Menus\MenuItem;

use App\Modules\StatusTracker\Models\StatusTrackerModel;
use Bonfire\Widgets\Types\Charts\ChartsItem;
use Bonfire\Widgets\Types\Stats\StatsItem;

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
            'title'           => lang('StatusTracker.statusTrackerTitle'),
            'namedRoute'      => 'status-tracker-list',
            'fontAwesomeIcon' => 'fas fa-file',
            'permission'      => 'statustracker.list',
        ]);
        //$sidebar->menu('sidebar')->collection('settings')->addItem($item);




    }
}
