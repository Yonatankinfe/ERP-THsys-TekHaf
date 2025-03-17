<?php

namespace App\Modules\Clients;

use Bonfire\Core\BaseModule;
use Bonfire\Menus\MenuItem;

use App\Modules\Clients\Models\ClientModel;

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
            'title'           => lang('Clients.clientName'),
            'namedRoute'      => 'customer-list',
            'fontAwesomeIcon' => 'fas fa-users',
            'permission'      => 'clients.list',
        ]);
        $sidebar->menu('sidebar')->collection('content')->addItem($item);


        $widgets = service('widgets');
        $client = new ClientModel();
        $clientQty = $client->where('deleted_at', null)->countAllResults();
        $clientQty = number_format($clientQty, 0);
        
        $statsItem = new StatsItem([
            'bgColor' => 'bg-blue',
            'title' => lang('Clients.clientTitle'),
            'value' => $clientQty,
            'url' => ADMIN_AREA . '/customers',
            'faIcon' => 'fas fa-users',
        ]);
        
        $widgets->widget("stats")->collection('stats')->addItem($statsItem);

        $statsItem = new ChartsItem([
            'title'   => lang('Clients.labelClientRegions'),
            'type'   => 'pie',
            'cssClass'   => 'col-3',
        ]);
        $statsItem->addDataset('clients', 'region_id', 'id');
        $widgets->widget('charts')->collection('charts')->addItem($statsItem);

        
        
      
    }
}
