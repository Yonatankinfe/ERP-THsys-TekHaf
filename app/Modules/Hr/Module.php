<?php

namespace App\Modules\Hr;

use App\Modules\Hr\Models\EmployeesModel;
use Bonfire\Core\BaseModule;
use Bonfire\Menus\MenuItem;

class Module extends BaseModule
{
    /**
     * Setup our admin area needs.
     */
    public function initAdmin()
    {
        // Add to the Content menu
        $sidebar = service('menus');
        $employees    = new MenuItem([
            'title'           => lang('Hr.employeeTitle'),
            'namedRoute'      => 'employees-list',
            'fontAwesomeIcon' => 'fas fa-id-card',
            'permission'      => 'employees.list',
        ]);
        $sidebar->menu('sidebar')->collection('content')->addItem($employees);

        // leaves
        $leaves    = new MenuItem([
                'title'           => lang('Hr.leave'),
                'namedRoute'      => 'leaves-list',
                'fontAwesomeIcon' => 'fas fa-solid fa-clock',
                'permission'      => 'leaves.view',
            ]);
        $sidebar->menu('sidebar')->collection('content')->addItem($leaves); 
        
        // discipline
        $disciplines  = new MenuItem([
            'title'           => lang('Hr.disciplineTitle'),
            'namedRoute'      => 'disciplines-list',
            'fontAwesomeIcon' => 'fas fa-exclamation-triangle',
            'permission'      => 'disciplines.view',
        ]);

        $sidebar->menu('sidebar')->collection('content')->addItem($disciplines);
      
    }
}
