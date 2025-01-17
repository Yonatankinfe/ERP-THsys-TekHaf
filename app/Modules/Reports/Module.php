<?php

namespace App\Modules\Reports;

use Bonfire\Core\BaseModule;
use Bonfire\Menus\MenuItem;

use App\Modules\Reports\Models\ReportModel;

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
            'title'           => lang('Reports.reportTitle'),
            'namedRoute'      => 'reports-list',
            'fontAwesomeIcon' => 'fas fa-chart-column',
            'permission'      => 'reports.list',
        ]);
        $sidebar->menu('sidebar')->collection('content')->addItem($item);


       

  
    }
}
