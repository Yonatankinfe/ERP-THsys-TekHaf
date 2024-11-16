<?php

namespace App\Modules\PredefinedFeedback;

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
            'title'           => lang('PredefinedFeedback.predefinedFeedbackTitle'),
            'namedRoute'      => 'predefined-feedback-list',
            'fontAwesomeIcon' => 'fas fa-tachometer',
            'permission'      => 'predefinedfeedback.list',
        ]);
        $sidebar->menu('sidebar')->collection('settings')->addItem($item);

     
    }
}
