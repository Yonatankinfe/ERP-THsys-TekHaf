<?php

namespace App\Modules\MaintenanceReports;

use Bonfire\Core\BaseModule;
use Bonfire\Menus\MenuItem;

use App\Modules\MaintenanceReports\Models\MaintenanceReportModel;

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
            'title' => lang('MaintenanceReports.pageTitle'),
            'namedRoute' => 'maintenancereport-list',
            'fontAwesomeIcon' => 'fas fa-chart-column',
            'permission' => 'maintenancereport.list',
        ]);

        $sidebar->menu('sidebar')->collection('content')->addItem($item);


    }
}