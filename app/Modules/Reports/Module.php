<?php

namespace App\Modules\Reports;

use Bonfire\Core\BaseModule;
use Bonfire\Menus\MenuItem;

use App\Modules\Reports\Models\ReportModel;
use Bonfire\Widgets\Types\Charts\ChartsItem;
use Bonfire\Widgets\Types\Stats\StatsItem;

class Module extends BaseModule
{
    /**
     * Setup our admin area needs.
     */
    public function initAdmin()
    {
        // Add to the Content menu <i class="fa-solid fa-chart-column"></i>
        $sidebar = service('menus');
        $item    = new MenuItem([
            'title'           => 'Reports',
            'namedRoute'      => 'reports-list',
            'fontAwesomeIcon' => 'fas fa-chart-column',
            'permission'      => 'reports.list',
        ]);
        $sidebar->menu('sidebar')->collection('content')->addItem($item);


       

  
    }
}
