<?php

namespace App\Modules\Branches;

use App\Modules\Branches\Models\BranchesModel;
use Bonfire\Core\BaseModule;
use Bonfire\Menus\MenuItem;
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
            'title'           => lang('Branches.branchTitle'),
            'namedRoute'      => 'branches-list',
            'fontAwesomeIcon' => 'fas fa-building',
            'permission'      => 'branches.view',
        ]);
        $sidebar->menu('sidebar')->collection('settings')->addItem($item);

        $widgets = service('widgets');

        $statsItem = new StatsItem([
            'bgColor' => 'bg-blue',
            'title'   => lang('Branches.branchTitle'),
            'id'      => 'branchesCount2347',
            'url'     => ADMIN_AREA . '/branches',
            'faIcon'  => 'fas fa-file',
            // 'value'   => (new branchesModel())->countAllResults(),
        ]);
        $statsItem->addValue('branches');
        $widgets->widget('stats')->collection('stats')->addItem($statsItem);

        $chartsItem = new ChartsItem([
            'title'    => lang('Branches.branchesClassByCat'),
            'type'     => 'pie',
            'id'       => 'branchesByCategoryPie129',
            'cssClass' => 'col-3',
        ]);
        $chartsItem->addDataset('branches', 'category', 'id');
        $widgets->widget('charts')->collection('charts')->addItem($chartsItem);

        $chartsItem1 = new ChartsItem([
            'title'    => lang('Branches.branchesClassByCat'),
            'type'     => 'bar',
            'id'       => 'branchesByCategoryBar654',
            'cssClass' => 'col-6',
        ]);
        $chartsItem1->addDataset('branches', 'category', 'id');
        $widgets->widget('charts')->collection('charts')->addItem($chartsItem1);
    }
}
