<?php

namespace App\Modules\Qpmmetrics;

use Bonfire\Core\BaseModule;
use Bonfire\Menus\MenuItem;

use App\Modules\Qpmmetrics\Models\QpmmetricsModel;
//use Bonfire\Widgets\Types\Charts\ChartsItem;
//use Bonfire\Widgets\Types\Stats\StatsItem;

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
            'title'           => lang('Qpmmetrics.qpmmetricTitle'),
            'namedRoute'      => 'qpmmetrics-list',
            'fontAwesomeIcon' => 'fas fa-tachometer',
            'permission'      => 'qpmmetrics.view',
        ]);
        //$sidebar->menu('sidebar')->collection('content')->addItem($item);

       /* $widgets = service('widgets');
        $qpmmetrics = new QpmmetricsModel();
        $statsItem = new StatsItem([
            'bgColor' => 'bg-blue',
            'title' => lang('Qpmmetrics.qpmmetricTitle'),
            'value' => $qpmmetrics->where('deleted_at', null)->countAllResults(),
            'url' => ADMIN_AREA . '/qpmmetrics',
            'faIcon' => 'fas fa-tachometer',
        ]);
        $widgets->widget("stats")->collection('stats')->addItem($statsItem);

        $statsItem = new ChartsItem([
            'title'   => lang('Qpmmetrics.qpmmetricsClassByCat'),
            'type'   => 'pie',
            'cssClass'   => 'col-3',
        ]);
        $statsItem->addDataset('qpm_items', 'target_value', 'id');
        $widgets->widget('charts')->collection('charts')->addItem($statsItem);
        */
    }
}
