<?php

namespace App\Modules\Invoices;

use Bonfire\Core\BaseModule;
use Bonfire\Menus\MenuItem;

use App\Modules\Invoices\Models\InvoiceModel;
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

        $item = new MenuItem([
            'title' => lang('Invoices.invoiceName'),
            'namedRoute' => 'invoice-list',
            'fontAwesomeIcon' => 'fas fa-file-invoice',
            'permission' => 'invoices.list',
        ]);
        $sidebar->menu('sidebar')->collection('content')->addItem($item);       

        $item = new MenuItem([
            'title' => 'Quotes',
            'namedRoute' => 'invoice-list',
            'fontAwesomeIcon' => 'fas fa-file-invoice',
            'permission' => 'quotes.list',
        ]);

        $sidebar->menu('sidebar')->collection('content')->addItem($item);
    }
}
