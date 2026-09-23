<?php
namespace App\Modules\Bsc;

use App\Modules\Bsc\Models\BscPerformanceModel;
use Bonfire\Core\BaseModule;
use Bonfire\Menus\MenuItem;
use Bonfire\Widgets\Types\Charts\ChartsItem;
use Bonfire\Widgets\Types\Stats\StatsItem;
/**
 * Bsc Module setup
 */
class Module extends BaseModule
{
    /**
     * Setup our admin area needs.
     */
    public function initAdmin()
    {
        // Settings menu for sidebar
        $sidebar = service('menus');
        $item    = new MenuItem([
            'title'           => lang('Bsc.bscTitle'),
            'namedRoute'      => 'bsc-settings',
            'fontAwesomeIcon' => 'fas fa-envelope',
            'permission'      => 'dashboard.view',
        ]);
        $sidebar->menu('sidebar')->collection('settings')->addItem($item);
    }
}