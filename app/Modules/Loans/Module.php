<?php

namespace App\Modules\Loans;

use Bonfire\Core\BaseModule;
use Bonfire\Menus\MenuItem;
use Bonfire\Widgets\Types\Stats\StatsItem;

class Module extends BaseModule
{
    /**
     * Admin-area setup for the Loans module.
     *
     * Intentionally minimal for now: we keep the existing Payroll menu
     * entry pointing at loans so we don't change navigation unexpectedly.
     * You can later move the menu definition here if you want Loans to
     * appear in a different sidebar collection.
     */
    public function initAdmin()
    {

        $sidebar = service('menus');

        $item = new MenuItem([
            'title'           => 'Loans',
            'namedRoute'      => 'loans-list',
            'fontAwesomeIcon' => 'fas fa-hand-holding-usd',
            'permission'      => 'loans.view',
        ]);

        //$sidebar->menu('sidebar')->collection('content')->addItem($item);

        $widgets = service('widgets');

        $statsItem = new StatsItem([
            'bgColor' => 'bg-green',
            'title'   => 'Loans',
            'id'      => 'loansCount2347',
            'url'     => ADMIN_AREA . '/loans',
            'faIcon'  => 'fas fa-hand-holding-usd',
        ]);

        //$statsItem->addValue('loans');

        //$widgets->widget('stats')->collection('stats')->addItem($statsItem);
    }
}
