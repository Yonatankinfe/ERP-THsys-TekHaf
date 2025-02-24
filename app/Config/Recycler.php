<?php

/**
 * This file is part of Bonfire.
 *
 * (c) Lonnie Ezell <lonnieje@gmail.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

namespace Config;

use Bonfire\Users\Models\UserModel;
use Bonfire\Recycler\Config\Recycler as BonfireRecycler;

class Recycler extends BonfireRecycler
{
    /**
     * --------------------------------------------------------------------------
     * Default Resource
     * --------------------------------------------------------------------------
     *
     * The resource list that should display when the user
     * views the landing page for the recycler.
     *
     * Must be one of the resource listed in $this->resources.
     */
    public $defaultResource = 'users';

    /**
     * --------------------------------------------------------------------------
     * Available Resources
     * --------------------------------------------------------------------------
     *
     * Provides a list of the available resources that can be recycled,
     * along with some basic information about how to display that data.
     */
    public $resources = [
        'users' => [
            'label' => 'Users',
            'model' => UserModel::class,
            'columns' => ['username', 'first_name', 'last_name', 'email'],
        ],
        'pages' => [
            'label' => 'Pages',
            'model' => 'App\Modules\Pages\Models\PagesModel',
            'columns' => ['id', 'title', 'excerpt', 'deleted_at'],
        ],
        'departments' => [
            'label' => 'Departments',
            'model' => 'App\Modules\Departments\Models\DepartmentsModel',
            'columns' => ['id', 'title', 'head_of_department', 'deleted_at'],
        ],
         'vehicles' => [
            'label' => 'Vehicles',
            'model' => 'App\Modules\Vehicles\Models\VehiclesModel',
            'columns' => ['id', 'plate_number', 'brand', 'vehicle_type', 'deleted_at'],
        ],
        'qpmitems' => [
            'label' => 'Qpmitems',
            'model' => 'App\Modules\Qpmitems\Models\QpmitemsModel',
            'columns' => ['id', 'title', 'target_value', 'deleted_at'],
        ],
        'qpmmetrics' => [
            'label' => 'Qpmmetrics',
            'model' => 'App\Modules\Qpmmetrics\Models\QpmmetricsModel',
            'columns' => ['id', 'period', 'month', 'deleted_at'],
        ],

        'inventoryitems' => [
            'label' => 'Inventoryitems',
            'model' => 'App\Modules\Inventoryitems\Models\InventoryitemsModel',
            'columns' => ['id', 'code', 'title', 'deleted_at'],
        ],

       
    ];
}
