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
        $documentContent    = new MenuItem([
            'title'           => 'Documents',
            'url'             => site_url(ADMIN_AREA . '/documents'),
            'fontAwesomeIcon' => 'fas fa-folder-open',
            'permission'      => 'documents.list',
        ]);

        $sidebar->menu('sidebar')->collection('content')->addItem($documentContent);

        // Settings menu for sidebar - Documents
        $sidebar = service('menus');
        $documentSettings    = new MenuItem([
            'title'           => 'Documents',
            'url'             => site_url(ADMIN_AREA . '/settings/documents'),
            'fontAwesomeIcon' => 'fas fa-file-alt',
            'permission'      => 'documents.list',
        ]);

        $sidebar->menu('sidebar')->collection('settings')->addItem($documentSettings);

        // Content menu for sidebar - Documents reports
        $documentReportsItem = new MenuItem([
            'title'           => 'Documents reports',
            'namedRoute'      => 'documents-reports-list',
            'fontAwesomeIcon' => 'fas fa-chart-column',
            'permission'      => 'documents.list',
        ]);

        $sidebar->menu('sidebar')->collection('content')->addItem($documentReportsItem);
    }
}
