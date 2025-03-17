<?php

namespace App\Modules\Departments;

use Bonfire\Core\BaseModule;
use Bonfire\Menus\MenuItem;

use App\Modules\Departments\Models\DepartmentsModel;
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
            'title'           => lang('Departments.departmentTitle'),
            'namedRoute'      => 'departments-list',
            'fontAwesomeIcon' => 'fas fa-building',
            'permission'      => 'departments.view',
        ]);
        $sidebar->menu('sidebar')->collection('settings')->addItem($item);

        /*$widgets = service('widgets');
        $departments = new DepartmentsModel();
        $statsItem = new StatsItem([
            'bgColor' => 'bg-blue',
            'title' => lang('Departments.departmentTitle'),
            'value' => $departments->where('deleted_at', null)->countAllResults(),
            'url' => ADMIN_AREA . '/settings/departments',
            'faIcon' => 'fas fa-building',
        ]);
        $widgets->widget("stats")->collection('stats')->addItem($statsItem);

        $statsItem = new ChartsItem([
            'title'   => lang('Departments.departmentsClassByCat'),
            'type'   => 'pie',
            'cssClass'   => 'col-3',
        ]);
        $statsItem->addDataset('departments', 'head_of_department', 'id');
        $widgets->widget('charts')->collection('charts')->addItem($statsItem);
        */
    }
}
