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
        'stocktransfer-list' => 15,
        'payroll-work-entries-list' => 16,
        'leaves-list' => 17,

        // HR modules
        'jobs-list' => 17,
        'recruitments-list' => 18,
        'performances-list' => 19,
        'trainings-list' => 20,   
        'transfers-list' => 21,
        'personnels-list' => 22,
        'loans-list' => 23,
        'suppliers-list' => 24,
        'items-list' => 25,
        'parts-list' => 26,
        'warehouselocations-list' => 27,
        'vehicles-list' => 28,
        'vehicleidentification-list' => 29,
        'documents-list' => 30,
        'disciplines-list' => 31,
        'grievances-list' => 32,
        'exits-list' => 33,
        'qpmmetrics-list' => 33,     
        'pages-list' => 34,
        'user-list' => 35,
        'reports-list' => 36,
        'statusreports-list' => 37,
        'quotereports-list' => 38,
        'salesreports-list' => 39,
        'inventoryreport-list' => 40,
        'maintenancereport-list' => 41,
        'documents-reports-list' => 42,
    ];
}