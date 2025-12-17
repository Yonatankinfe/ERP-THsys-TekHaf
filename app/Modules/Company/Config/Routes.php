<?php

use CodeIgniter\Router\RouteCollection;

/**
 * This file is part of Bonfire.
 *
 * (c) Lonnie Ezell <lonnieje@gmail.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */
/**
 * @var RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Company\Controllers'], static function ($routes) {
    $routes->get('settings/company', 'CompanySettingsController::index', ['as' => 'company-settings']);
    $routes->post('settings/company', 'CompanySettingsController::save');

    // Work Settings Routes
    $routes->post('settings/company/editWorkSettings/(:num)', 'CompanySettingsController::EditWorkSetting/$1');
    $routes->post('settings/company/addWorkSettings', 'CompanySettingsController::AddNewWorkSettings');
    $routes->post('settings/company/RemoveWorkSettings/(:num)', 'CompanySettingsController::RemoveWorkSettings/$1');

    //htmx - Leave Types

    $routes->post('settings/company/editLeaveType/(:any)', 'CompanySettingsController::editLeaveType/$1');
    $routes->post('settings/company/addLeaveType', 'CompanySettingsController::addNewLeaveType');
    $routes->post('settings/company/RemoveLeaveType/(:any)','CompanySettingsController::removeLeaveType/$1');
    $routes->post('settings/company/documentTypeUpdate/(:any)','CompanySettingsController::documentTypeUpdate/$1');
    $routes->post('settings/company/documentTypeStore','CompanySettingsController::documentTypeStore');
    //htmx

    $routes->get('settings/company/add', 'CompanySettingsController::addLeaveType');
    $routes->get('settings/company/documentTypesAdd','CompanySettingsController::documentTypesAdd');
    $routes->get('settings/company/show/(:any)', 'CompanySettingsController::show/$1');
    $routes->get('settings/company/edit/(:any)', 'CompanySettingsController::edit/$1');
    $routes->get('settings/company/delete/(:any)', 'CompanySettingsController::delete/$1');


    //htmx - Work Settings
    $routes->get('settings/company/work-settings/add', 'CompanySettingsController::addWorkSettings');
    $routes->get('settings/company/work-settings/show/(:num)', 'CompanySettingsController::showWorkSettings/$1');
    $routes->get('settings/company/work-settings/edit/(:num)', 'CompanySettingsController::editWorkSettings/$1');
    $routes->get('settings/company/work-settings/delete/(:num)', 'CompanySettingsController::deleteWorkSettings/$1');

    $routes->get('settings/company/documentTypeShow/(:any)','CompanySettingsController::documentTypeShow/$1');
    $routes->get('settings/company/documentTypesEdit/(:any)','CompanySettingsController::documentTypesEdit/$1');

});
