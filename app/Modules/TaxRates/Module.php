<?php

namespace App\Modules\TaxRates;

use Bonfire\Core\BaseModule;
use Bonfire\Menus\MenuItem;

use App\Modules\TaxRates\Models\TaxRatesModel;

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
            'title' => lang('TaxRates.taxRateTitle'),
            'namedRoute' => 'taxrates-list',
            'fontAwesomeIcon' => 'fas fa-file',
            'permission' => 'taxrates.view',
        ]);
        $sidebar->menu('sidebar')->collection('settings')->addItem($item);
    }
}