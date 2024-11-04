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

        $main_nav = [
            [
                'title' => 'Translations',
                'namedRoute' => 'invoice-list',
                'fontAwesomeIcon' => 'admin',
                'permission' => 'invoices.list',
                'submenu' => [
                    [
                        'title' => 'Invoies',
                        'namedRoute' => 'invoice-list',
                        'fontAwesomeIcon' => 'fas fa-file-alt',
                        'permission' => 'invoices.list',
                    ],
                    [
                        'title' => 'Proforma',
                        'namedRoute' => 'invoice-list',
                        'fontAwesomeIcon' => 'fas fa-file-alt',
                        'permission' => 'invoices.list',
                    ],
                ],
            ],
        ];

        $item = new MenuItem([
            'title' => lang('Invoices.invoiceName'),
            'namedRoute' => 'invoice-list',
            'fontAwesomeIcon' => 'fas fa-file-alt',
            'permission' => 'invoices.list',
        ]);
        $sidebar->menu('sidebar')->collection('content')->addItem($item);

        $widgets = service('widgets');
        $invoice = new InvoiceModel();
        $statsItem = new StatsItem([
            'bgColor' => 'bg-blue',
            'title' => lang('Invoices.invoiceTitle'),
            'value' => $invoice->where('deleted_at', null)->countAllResults(),
            'url' => ADMIN_AREA . '/invoices',
            'faIcon' => 'fas fa-credit-card',
        ]);

        $widgets->widget('stats')->collection('stats')->addItem($statsItem);

        $statsItem = new ChartsItem([
            'title' => lang('Invoices.labelInvoiceRegions'),
            'type' => 'pie',
            'cssClass' => 'col-3',
        ]);
        $statsItem->addDataset('invoices', 'invoice_date', 'id');
        $widgets->widget('charts')->collection('charts')->addItem($statsItem);

        $item = new MenuItem([
            'title' => 'Proforma',
            'namedRoute' => 'invoice-list',
            'fontAwesomeIcon' => 'fas fa-file',
            'permission' => 'invoices.list',
        ]);

        //$sidebar->menu('sidebar')->collection('content')->addItem($item);
    }
}
