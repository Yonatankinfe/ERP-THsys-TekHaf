<?php

namespace App\Modules\Inventory;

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

        $stockTransfer    = new MenuItem([
            'title'           => lang('Inventory.stockTransferVoucherTitle'),
            'namedRoute'      => 'stocktransfer-list',
            'fontAwesomeIcon' => 'fas fa-truck-moving',
            'permission'      => 'stocktransfer.view',
        ]);

        //$sidebar->menu('sidebar')->collection('content')->addItem($stockTransfer);


        // Warehouse Locations
        $warehouseLocations    = new MenuItem([
            'title'           => lang('Inventory.warehouseLocationsTitle'),
            'namedRoute'      => 'warehouselocations-list',
            'fontAwesomeIcon' => 'fas fa-warehouse',
            'permission'      => 'warehouselocations.list',
        ]);
        //$sidebar->menu('sidebar')->collection('content')->addItem($warehouseLocations);
        
        
    }
}
