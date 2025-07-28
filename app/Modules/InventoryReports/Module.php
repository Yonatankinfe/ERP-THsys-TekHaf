<?php

namespace App\Modules\InventoryReports;

use Bonfire\Core\BaseModule;
use Bonfire\Menus\MenuItem;

use App\Modules\InventoryReports\Models\InventoryReportsModel;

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
            'title' => lang('InventoryReports.pageTitle'),
            'namedRoute' => 'inventoryreport-list',
            'fontAwesomeIcon' => 'fas fa-chart-column',
            'permission' => 'inventoryreport.list',
        ]);

        $sidebar->menu('sidebar')->collection('content')->addItem($item);


    }
}