<?php

namespace App\Modules\Documents;

use Bonfire\Core\BaseModule;
use Bonfire\Menus\MenuItem;

class Module extends BaseModule
{
    /**
     * Setup our admin area needs.
     */
    public function initAdmin()
    {
        // Settings menu for sidebar - Documents
        $sidebar = service('menus');
        $item    = new MenuItem([
            'title'           => 'Documents',
            'namedRoute'      => 'company-settings',
            'fontAwesomeIcon' => 'fas fa-file-alt',
            'permission'      => 'dashboard.view',
        ]);

        $sidebar->menu('sidebar')->collection('settings')->addItem($item);
    }
}
