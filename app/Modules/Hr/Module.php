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

        // personnels
        $personnels  = new MenuItem([
            'title'           => lang('Hr.personnel'),
            'namedRoute'      => 'personnels-list',
            'fontAwesomeIcon' => 'fas fa-exclamation-triangle',
            'permission'      => 'personnels.view',
        ]);

        $sidebar->menu('sidebar')->collection('content')->addItem($personnels);


        // performances
        $performances  = new MenuItem([
            'title'           => lang('Hr.performanceTitle'),
            'namedRoute'      => 'performances-list',
            'fontAwesomeIcon' => 'fas fa-exclamation-triangle',
            'permission'      => 'performances.view',
        ]);

        $sidebar->menu('sidebar')->collection('content')->addItem($performances);

        // grievances
        $grievances  = new MenuItem([
            'title'           => lang('Hr.grievanceTitle'),
            'namedRoute'      => 'grievances-list',
            'fontAwesomeIcon' => 'fas fa-exclamation-triangle',
            'permission'      => 'grievances.view',
        ]);

        $sidebar->menu('sidebar')->collection('content')->addItem($grievances);
      
    }
}
