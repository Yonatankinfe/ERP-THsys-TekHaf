<?php

namespace App\Modules\JobSettings;

use Bonfire\Core\BaseModule;
use Bonfire\Menus\MenuItem;

class Module extends BaseModule
{
    public function initAdmin()
    {
        $sidebar = service('menus');
        $item    = new MenuItem([
            'title'           => lang('JobSettings.moduleTitle'),
            'namedRoute'      => 'job-settings',
            'fontAwesomeIcon' => 'fas fa-briefcase',
            'permission'      => 'admin.settings',
        ]);

        $sidebar->menu('sidebar')
            ->collection('settings')
            ->addItem($item);
    }
}
