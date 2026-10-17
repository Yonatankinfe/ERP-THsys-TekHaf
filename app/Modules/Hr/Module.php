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
        $employees = new MenuItem([
            'title' => lang('Hr.employeeTitle'),
            'namedRoute' => 'employees-list',
            'fontAwesomeIcon' => 'fas fa-id-card',
            'permission' => 'employees.list',
        ]);
        $sidebar->menu('sidebar')->collection('content')->addItem($employees);

        // leaves
        $leaves = new MenuItem([
            'title' => lang('Hr.leave'),
            'namedRoute' => 'leaves-list',
            'fontAwesomeIcon' => 'fas fa-user-clock',
            'permission' => 'leaves.list',
        ]);
        $sidebar->menu('sidebar')->collection('content')->addItem($leaves);

        // discipline
        $disciplines = new MenuItem([
            'title' => lang('Hr.disciplineTitle'),
            'namedRoute' => 'disciplines-list',
            'fontAwesomeIcon' => 'fas fa-triangle-exclamation',
            'permission' => 'disciplines.list',
        ]);

        //$sidebar->menu('sidebar')->collection('content')->addItem($disciplines);

        // personnels
        $personnels = new MenuItem([
            'title' => lang('Hr.personnel'),
            'namedRoute' => 'personnels-list',
            'fontAwesomeIcon' => 'fas fa-file-signature',
            'permission' => 'personnels.view',
        ]);

        //$sidebar->menu('sidebar')->collection('content')->addItem($personnels);


        // performances
       // $performances = new MenuItem([
        //    'title' => lang('Hr.performanceTitle'),
        //    'namedRoute' => 'performances-list',
        //    'fontAwesomeIcon' => 'fa-solid fa-gauge',
        //    'permission' => 'performances.view',
        //]);

       // $sidebar->menu('sidebar')->collection('content')->addItem($performances);

        // grievances
        $grievances = new MenuItem([
            'title' => lang('Hr.grievanceTitle'),
            'namedRoute' => 'grievances-list',
            'fontAwesomeIcon' => 'fa-solid fa-comments',
            'permission' => 'grievances.view',
        ]);

        //$sidebar->menu('sidebar')->collection('content')->addItem($grievances);

        //training
        $trainings = new MenuItem([
            'title' => lang('Hr.trainingTitle'),
            'namedRoute' => 'trainings-list',
            'fontAwesomeIcon' => 'fa-solid fa-graduation-cap',
            'permission' => 'trainings.view',
        ]);

        $sidebar->menu('sidebar')->collection('content')->addItem($trainings);

        // Jobs
        $job = new MenuItem([
            'title' => lang('Hr.jobTitle'),
            'namedRoute' => 'jobs-list',
            'fontAwesomeIcon' => 'fas fa-briefcase',
            'permission' => 'jobs.view',
        ]);
        //$sidebar->menu('sidebar')->collection('content')->addItem($job);

        // recruitments
        $recruitment    = new MenuItem([
            'title'           => lang('Hr.recruitment'),
            'namedRoute'      => 'recruitments-list',
            'fontAwesomeIcon' => 'fas fa-tasks',
            'permission'      => 'recruitments.view',
        ]);
        //$sidebar->menu('sidebar')->collection('content')->addItem($recruitment);

        // transfers
        $transfer    = new MenuItem([
            'title'           => lang('Hr.transferTitle'),
            'namedRoute'      => 'transfers-list',
            'fontAwesomeIcon' => 'fa-solid fa-right-left',
            'permission'      => 'transfers.view',
        ]);
        //$sidebar->menu('sidebar')->collection('content')->addItem($transfer);

           $item    = new MenuItem([
            'title'           => lang('Hr.exitTitle'),
            'namedRoute'      => 'exits-list',
            'fontAwesomeIcon' => 'fa-solid fa-door-open',
            'permission'      => 'exits.view',
        ]);

        $sidebar->menu('sidebar')->collection('content')->addItem($item);
    }
}
