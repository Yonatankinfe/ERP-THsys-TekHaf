<?php

namespace App\Modules\Qpmitems;

use Bonfire\Core\BaseModule;
use Bonfire\Menus\MenuItem;

use App\Modules\Qpmitems\Models\QpmitemsModel;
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
            'title'           => lang('Qpmitems.qpmitemTitle'),
            'namedRoute'      => 'qpmitems-list',
            'fontAwesomeIcon' => 'fas fa-building',
            'permission'      => 'qpmitems.view',
        ]);
        $sidebar->menu('sidebar')->collection('settings')->addItem($item);

       /* $widgets = service('widgets');
        $qpmitems = new QpmitemsModel();
        $statsItem = new StatsItem([
            'bgColor' => 'bg-blue',
            'title' => lang('Qpmitems.qpmitemTitle'),
            'value' => $qpmitems->where('deleted_at', null)->countAllResults(),
            'url' => ADMIN_AREA . '/settings/qpmitems',
            'faIcon' => 'fas fa-file',
        ]);
        $widgets->widget("stats")->collection('stats')->addItem($statsItem);

        $statsItem = new ChartsItem([
            'title'   => lang('Qpmitems.qpmitemsClassByCat'),
            'type'   => 'pie',
            'cssClass'   => 'col-3',
        ]);
        $statsItem->addDataset('qpm_items', 'target_value', 'id');
        $widgets->widget('charts')->collection('charts')->addItem($statsItem);
        */
    }
}
