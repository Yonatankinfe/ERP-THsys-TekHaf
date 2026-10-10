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

        // Stock Transfers (TEKHAF v3.0 / HTMX)
        $stockTransfer = new MenuItem([
            'title'           => 'Stock Transfers',
            'namedRoute'      => 'stock-transfers-list',
            'fontAwesomeIcon' => 'fas fa-truck-moving',
            'permission'      => 'stocktransfers.list',
        ]);
        $sidebar->menu('sidebar')->collection('content')->addItem($stockTransfer);



        // Warehouses (TEKHAF v3.0 / HTMX)
        $warehouses = new MenuItem([
            'title'           => 'Warehouses',
            'namedRoute'      => 'warehouses-list',
            'fontAwesomeIcon' => 'fas fa-warehouse',
            'permission'      => 'warehouses.list',
        ]);
        //$sidebar->menu('sidebar')->collection('content')->addItem($warehouses);
    }

}
