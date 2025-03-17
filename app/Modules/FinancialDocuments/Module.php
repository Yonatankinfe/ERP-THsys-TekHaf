<?php

namespace App\Modules\FinancialDocuments;

use Bonfire\Core\BaseModule;
use Bonfire\Menus\MenuItem;

/*
use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
use Bonfire\Widgets\Types\Charts\ChartsItem;
use Bonfire\Widgets\Types\Stats\StatsItem;

*/
class Module extends BaseModule
{
    /**
     * Setup our admin area needs.
     */
    public function initAdmin()
    {
        // Add to the Content menu
        $sidebar = service('menus');       

        $itemSalesInvoice = new MenuItem([
            'title' => lang('FinancialDocuments.salesInvoiceTitle'),
            'namedRoute' => 'salesinvoices-list',
            'fontAwesomeIcon' => 'fas fa-file-invoice',
            'permission' => 'salesinvoices.list',
        ]);
        $sidebar->menu('sidebar')->collection('content')->addItem($itemSalesInvoice);       

        $itemQuote = new MenuItem([
            'title' => lang('FinancialDocuments.quoteName'),
            'namedRoute' => 'quote-list',
            'fontAwesomeIcon' => 'fas fa-file-invoice',
            'permission' => 'quotes.list',
        ]);

        $sidebar->menu('sidebar')->collection('content')->addItem($itemQuote);
    }
}
