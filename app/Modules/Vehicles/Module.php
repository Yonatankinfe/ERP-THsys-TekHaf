<?php

namespace App\Modules\Vehicles;

use Bonfire\Core\BaseModule;
use Bonfire\Menus\MenuItem;

use App\Modules\Vehicles\Models\VehiclesModel;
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
        $item    = new MenuItem([
            'title'           => lang('Vehicles.vehicleTitle'),
            'namedRoute'      => 'vehicles-list',
            'fontAwesomeIcon' => 'fas fa-truck',
            'permission'      => 'vehicles.view',
        ]);
        
        $sidebar->menu('sidebar')->collection('content')->addItem($item);

        /*$widgets = service('widgets');
        $vehicles = new PagesModel();
        $statsItem = new StatsItem([
            'bgColor' => 'bg-blue',
            'title' => lang('Vehicles.vehicleTitle'),
            'value' => $vehicles->where('deleted_at', null)->countAllResults(),
            'url' => ADMIN_AREA . '/vehicles',
            'faIcon' => 'fas fa-file',
        ]);
        $widgets->widget("stats")->collection('stats')->addItem($statsItem);

        $statsItem = new ChartsItem([
            'title'   => lang('Vehicles.vehiclesClassByCat'),
            'type'   => 'pie',
            'cssClass'   => 'col-3',
        ]);
        $statsItem->addDataset('vehicles', 'category', 'id');
        $widgets->widget('charts')->collection('charts')->addItem($statsItem);
        */
    }
}
