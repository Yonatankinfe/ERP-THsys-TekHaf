<?php

namespace Config;

use Bonfire\Auth\Config\AuthGroups as BonfireAuthGroups;
use CodeIgniter\Shield\Config\AuthGroups as ShieldAuthGroups;

class AuthGroups extends BonfireAuthGroups
{
    /**
     * --------------------------------------------------------------------
     * Default Group
     * --------------------------------------------------------------------
     * The group that a newly registered user is added to.
     */
    public string $defaultGroup = 'user';

    /**
     * --------------------------------------------------------------------
     * Groups
     * --------------------------------------------------------------------
     * An associative array of the available groups in the system, where the keys
     * are the group names and the values are arrays of the group info.
     *
     * Whatever value you assign as the key will be used to refer to the group
     * when using functions such as:
     *      $user->addGroup('superadmin');
     *
     * @var array<string, array<string, string>>
     *
     * @see https://codeigniter4.github.io/shield/quick_start_guide/using_authorization/#change-available-groups for more info
     */
    public array $groups = [
        'superadmin' => [
            'title'       => 'Super admin',
            'description' => 'Complete control of the site.',
        ],
        'admin' => [
            'title'       => 'Admin',
            'description' => 'Day to day administrators of the site.',
        ],
        'manager' => [
            'title'       => 'Manager',
            'description' => 'Day to day administrators of the site.',
        ],
        'developer' => [
            'title'       => 'Developer',
            'description' => 'Site programmers.',
        ],
        'user' => [
            'title'       => 'User',
            'description' => 'General users of the site. Often customers.',
        ],
        'beta' => [
            'title'       => 'Beta User',
            'description' => 'Has access to beta-level features.',
        ],
    ];

    /**
     * --------------------------------------------------------------------
     * Permissions
     * --------------------------------------------------------------------
     * The available permissions in the system.
     *
     * If a permission is not listed here it cannot be used.
     */
    public array $permissions = [
        'admin.access'        => 'Can access the sites admin area',
        'admin.settings'      => 'Can access the main site settings',
        'groups.settings'     => 'Can access the groups settings',
        'groups.edit'         => 'Can edit existing user groups',
        'users.list'          => 'Can view a list of users in the system',
        'users.manage-admins' => 'Can manage other admins',
        'users.view'          => 'Can view user details',
        'users.create'        => 'Can create new non-admin users',
        'users.edit'          => 'Can edit existing non-admin users',
        'users.delete'        => 'Can delete existing non-admin users',
        'users.settings'      => 'Can manage User settings in admin area',
        'beta.access'         => 'Can access beta-level features',
        'site.viewOffline'    => 'Can view the site even when in "offline" mode',
        'widgets.settings'    => 'Can view the settings for site Widgets',
        'consent.settings'    => 'Can view the settings for the Consent module',
        'recycler.view'       => 'Can view the Recycler area',
        'logs.view'           => 'Can view the logs',
        'logs.manage'         => 'Can manage the logs',
        'me.edit'             => "Can edit user's own settings",
        'me.security'         => "Can change user's own password",
       
        // Pages module related permissions:
        'pages.list'          => 'Can view list of pages',
        'pages.view'          => 'Can view pages details',
        'pages.create'        => 'Can create new pages',
        'pages.edit'          => 'Can edit existing pages',
        'pages.delete'        => 'Can delete existing pages',
        'pages.settings'      => 'Can manage pages settings in admin area',

        // Departments module related permissions:
        'departments.list'          => 'Can view list of departments',
        'departments.view'          => 'Can view departments details',
        'departments.create'        => 'Can create new departments',
        'departments.edit'          => 'Can edit existing departments',
        'departments.delete'        => 'Can delete existing departments',
        'departments.settings'      => 'Can manage departments settings in admin area',

        // Quality Performance Measurement (QPM) items module related permissions:
        'qpmitems.list'          => 'Can view list of quality performance measurement (QPM) items',
        'qpmitems.view'          => 'Can view quality qerformance measurement (QPM) item details',
        'qpmitems.create'        => 'Can create new quality performance measurement (QPM) item',
        'qpmitems.edit'          => 'Can edit existing quality performance measurement (QPM) item',
        'qpmitems.delete'        => 'Can delete existing quality performance measurement (QPM) item',
        'qpmitems.settings'      => 'Can manage quality performance measurement (QPM) item settings in admin area',

        // Quality Performance Measurement (QPM) metrics module related permissions:
        'qpmmetrics.list'          => 'Can view list of quality performance measurement (QPM) qpmmetrics',
        'qpmmetrics.view'          => 'Can view quality qerformance measurement (QPM) qpmmetric details',
        'qpmmetrics.create'        => 'Can create new quality performance measurement (QPM) metric',
        'qpmmetrics.edit'          => 'Can edit existing quality performance measurement (QPM) metric',
        'qpmmetrics.delete'        => 'Can delete existing quality performance measurement (QPM) metric',
        'qpmmetrics.settings'      => 'Can manage quality performance measurement (QPM) metric settings in admin area',

        // Quality Performance Measurement (QPM) metrics module related permissions:
        'qpmmeasurements.list'          => 'Can view list of quality performance measurement (QPM) measurements',
        'qpmmeasurements.view'          => 'Can view quality qerformance measurement (QPM) measurements details',
        'qpmmeasurements.create'        => 'Can create new quality performance measurement (QPM) measurements',
        'qpmmeasurements.edit'          => 'Can edit existing quality performance measurement (QPM) measurements',
        'qpmmeasurements.delete'        => 'Can delete existing quality performance measurement (QPM) measurements',
        'qpmmeasurements.settings'      => 'Can manage quality performance measurement (QPM) measurements settings in admin area',

    ];

    /**
     * --------------------------------------------------------------------
     * Permissions Matrix
     * --------------------------------------------------------------------
     * Maps permissions to groups.
     *
     * This defines group-level permissions.
     */
    public array $matrix = [
        'superadmin' => [
            'admin.*',
            'groups.*',
            'users.*',
            'beta.*',
            'widgets.*',
            'consent.*',
            'recycler.*',
            'site.*',
            'logs.*',
            'me.*',
            'pages.*',
            'departments.*',
            'qpmitems.*',
            'qpmmetrics.*',
            'qpmmeasurements.*',
        ],
        'admin' => [
            'admin.access',
            'users.list',
            'users.create',
            'users.edit',
            'users.delete',
            'users.settings',
            'groups.settings',
            'beta.access',
            'widgets.*',
            'consent.*',
            'logs.view',
            'me.*',
            'pages.*',
            'departments.*',
            'qpmitems.*',
            'qpmmetrics.*',
            'qpmmeasurements.*',
            

        ],
        'developer' => [
            'admin.access',
            'admin.settings',
            'users.list',
            'users.create',
            'users.edit',
            'users.settings',
            'groups.settings',
            'beta.*',
            'site.viewOffline',
            'widgets.*',
            'consent.*',
            'recycler.*',
            'logs.*',
            'me.edit',
            'me.security',
        ],
        'manager' => [
            'admin.access',
            'users.list',
            'users.create',
            'users.edit',
            'users.delete',
            'users.settings',
           'groups.settings',
            'beta.access',
            'widgets.*',
            'consent.*',
            'logs.view',
            'me.*',
            'pages.*',
            'departments.list',
            'departments.create',
            'qpmitems.create',
            'qpmmetrics.list',
            'qpmmetrics.create',
            'qpmmeasurements.create',


        ],
        'user' => [],
        'beta' => [
            'beta.access',
        ],
    ];
}
