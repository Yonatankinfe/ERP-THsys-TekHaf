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
            'App\Modules' => APPPATH . 'Modules',              // ← umbrella (causes {})
            'App\Modules\Bsc'      => APPPATH . 'Modules/Bsc',      // ← explicit
            'App\Modules\Tire'      => APPPATH . 'Modules/Tire'      // ← explicit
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
     * Menu Users and the menus belonging to custom modules can be arranged
     * this way, as well as the submenus of Tools and Settings. The placement
     * of menus Tools and Settings will not be affected by this setting.
     */
    public $menuWeights = [
        'customer-list' => 0,
        'employees-list' => 0,
        'quote-list' => 1,
        'salesinvoices-list' => 2,
        'maintenancerequest-list' => 3,
        
        // Purchasing Module
        'storerequisitions-list' => 4,
        'purchaserequisitions-list' => 5,
        'purchaseorders-list' => 6,
        'grv-list' => 7,
        'store-issue-vouchers-list' => 8,
        'stock-transfers-list' => 15,
        'payroll-work-entries-list' => 16,
        'leaves-list' => 17,

        // HR modules
        'jobs-list' => 18,
        'recruitments-list' => 19,
        'performances-list' => 20,
        'trainings-list' => 21,   
        'transfers-list' => 22,
        'personnels-list' => 23,
        'loans-list' => 24,
        'suppliers-list' => 25,
        'items-list' => 26,
        'parts-list' => 27,
        'warehouselocations-list' => 28,
        'vehicles-list' => 29,
        'vehicleidentification-list' => 30,
        'documents-list' => 31,
        'disciplines-list' => 32,
        'grievances-list' => 33,
        'exits-list' => 34,
        'qpmmetrics-list' => 35,     
        'pages-list' => 36,
        'user-list' => 37,
        'reports-snapshot-list' => 38,
        'statusreports-list' => 39,
        'quotereports-list' => 40,
        'salesreports-list' => 41,
        'inventoryreport-list' => 42,
        'maintenancereport-list' => 43,
        'documents-reports-list' => 44,
    ];
}