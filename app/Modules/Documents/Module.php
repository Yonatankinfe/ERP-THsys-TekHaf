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

        $reportsItem = new MenuItem([
            'title'           => 'Documents Reports',
            'namedRoute'      => 'documents-reports-list',
            'fontAwesomeIcon' => 'fas fa-chart-column',
            'permission'      => 'documents.list',
        ]);

        $sidebar->menu('sidebar')->collection('content')->addItem($reportsItem);
    }
}
