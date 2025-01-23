<?php

namespace App\Modules\FinancialDocumentsReports;

use Bonfire\Core\BaseModule;
use Bonfire\Menus\MenuItem;

use App\Modules\FinancialDocumentsReports\Models\FinancialDocumentsReportModel;

class Module extends BaseModule
{
    /**
     * Setup our admin area needs.
     */
    public function initAdmin()
    {
        // Add to the Content menu
        $sidebar = service('menus');

        $itemSalesInvoicesReport = new MenuItem([
            'title' => lang('FinancialDocumentsReports.salesReportsTitle'),
            'namedRoute' => 'salesreports-list',
            'fontAwesomeIcon' => 'fas fa-chart-column',
            'permission' => 'salesreports.list',
        ]);
        $sidebar
            ->menu('sidebar')
            ->collection('content')
            ->addItem($itemSalesInvoicesReport);

        $itemQuoteReport = new MenuItem([
            'title' => lang('FinancialDocumentsReports.quoteName'),
            'namedRoute' => 'quotereports-list',
            'fontAwesomeIcon' => 'fas fa-chart-column',
            'permission' => 'quotereports.list',
        ]);

        $sidebar->menu('sidebar')->collection('content')->addItem($itemQuoteReport);
    }
}