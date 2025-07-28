<?php

namespace Config;

use Bonfire\Config\Bonfire as BonfireBonfire;

class Bonfire extends BonfireBonfire
{

    public $views = [
        'filter_list' => 'Bonfire\Views\_filter_list',
    ];

    /**
     * --------------------------------------------------------------------------
     * App Module locations
     * --------------------------------------------------------------------------
     *
     * Any folders that contain modules can be configured here.
     * When Bonfire boots up it will automatitcally load any modules in these
     * folders. The entries MUST be the namespace as the key, and the location
     * as the value.
     *
     *   'MyStuff' => 'app/Modules',
     *
     *  You may leave the array empty if you do not wish to use module discovery.
     */
    public $appModules = [
        'App\Modules' => APPPATH . 'Modules',
    ];

    /**
     * --------------------------------------------------------------------------
     * Menu ordering
     * --------------------------------------------------------------------------
     *
     * $menuWeights property is an array of named routes as keys with weight
     * asigned to each named route as a value. If the module's named route
     * is not represented in this array, it's weight will default to 0 (highest
     * in the menu).
     *
     *   // Main content:
     *   'user-list'     => 1,
     *   'custom-list'    => 2,
     *
     *   // Settings submenu:
     *   'user-group-settings' => 0,
     *   // ... other items here
     *
     *   // Tools submenu:
     *   'recycler'      => 1,
     *   'sys-info'      => 2,
     *   'sys-logs'      => 3,
     *
     * It is used by MenuItem class to assign non-default weight to a menu.
     *
     * Menu Users and the menus belonging to custom modules can be arranged
     * this way, as well as the submenus of Tools and Settings. The placement
     * of menus Tools and Settings will not be affected by this setting.
     */
    public $menuWeights = [
        'customer-list' => 0,
        'quote-list' => 2,
        'salesinvoices-list' => 3,
        'maintenancerequest-list' => 4,
        'qpmmetrics-list' => 4,
        'items-list' => 5,
        'parts-list' => 5,
        'vehicles-list' => 5,
        'vehicleidentification-list' => 5,
        'pages-list' => 6,
        'user-list' => 6,
        'reports-list' => 7,
        'statusreports-list' => 8,
        'quotereports-list' => 9,
        'salesreports-list' => 10,
        'inventoryreport-list' => 11,
        'maintenancereport-list' => 12,
    ];
}