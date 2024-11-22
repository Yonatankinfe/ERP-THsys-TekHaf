<?php

namespace App\Modules\StatusReports;

use Bonfire\Core\BaseModule;
use Bonfire\Menus\MenuItem;

use App\Modules\StatusReports\Models\StatusReportModel;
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
            'title'           => 'Status reports',
            'namedRoute'      => 'statusreports-list',
            'fontAwesomeIcon' => 'fas fa-chart-column',
            'permission'      => 'statusreports.list',
        ]);
       $sidebar->menu('sidebar')->collection('content')->addItem($item);

  
    }
}
