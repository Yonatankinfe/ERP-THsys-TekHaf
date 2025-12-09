<?php

namespace App\Modules\Hr;

use App\Modules\Hr\Models\EmployeeModel;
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
        $item    = new MenuItem([
            'title'           => lang('Hr.employeeTitle'),
            'namedRoute'      => 'employees-list',
            'fontAwesomeIcon' => 'fas fa-id-badge',
            'permission'      => 'employees.list',
        ]);
        $sidebar->menu('sidebar')->collection('content')->addItem($item);
    
      
    }
}
