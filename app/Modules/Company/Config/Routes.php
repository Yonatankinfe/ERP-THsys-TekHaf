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
    // Company Settings Routes
    $routes->get('settings/company', 'CompanySettingsController::index', ['as' => 'company-settings']);
    $routes->post('settings/company/save', 'CompanySettingsController::save');

    // Work Settings Routes
    $routes->post('settings/company/editWorkSettings/(:num)', 'CompanySettingsController::EditWorkSetting/$1');
    $routes->post('settings/company/addWorkSettings', 'CompanySettingsController::AddNewWorkSettings');
    $routes->post('settings/company/RemoveWorkSettings/(:num)', 'CompanySettingsController::RemoveWorkSettings/$1');

    // Leave Types Routes
    $routes->post('settings/company/editLeaveType/(:any)', 'CompanySettingsController::editLeaveType/$1');
    $routes->post('settings/company/addLeaveType', 'CompanySettingsController::addNewLeaveType');
    $routes->post('settings/company/RemoveLeaveType/(:any)','CompanySettingsController::removeLeaveType/$1');

    // Company Documents Routes
    $routes->get('settings/company/documents/add', 'CompanySettingsController::addCompanyDocumentModal');
    $routes->post('settings/company/documents/add', 'CompanySettingsController::addCompanyDocument');
    $routes->get('settings/company/documents/edit/(:any)', 'CompanySettingsController::editCompanyDocumentModal/$1');
    $routes->post('settings/company/documents/edit/(:any)', 'CompanySettingsController::editCompanyDocument/$1');
    $routes->get('settings/company/documents/delete/(:any)', 'CompanySettingsController::deleteCompanyDocument/$1');
    $routes->post('settings/company/documents/remove/(:any)', 'CompanySettingsController::removeCompanyDocument/$1');

    // Company Banks Routes
    $routes->get('settings/company/banks/add', 'CompanySettingsController::addCompanyBankModal');
    $routes->post('settings/company/banks/add', 'CompanySettingsController::addCompanyBank');
    $routes->get('settings/company/banks/edit/(:any)', 'CompanySettingsController::editCompanyBankModal/$1');
    $routes->post('settings/company/banks/edit/(:any)', 'CompanySettingsController::editCompanyBank/$1');
    $routes->get('settings/company/banks/delete/(:any)', 'CompanySettingsController::deleteCompanyBank/$1');
    $routes->post('settings/company/banks/remove/(:any)', 'CompanySettingsController::removeCompanyBank/$1');

    //htmx
    $routes->get('settings/company/add', 'CompanySettingsController::addLeaveType');
    $routes->get('settings/company/show/(:any)', 'CompanySettingsController::show/$1');
    $routes->get('settings/company/edit/(:any)', 'CompanySettingsController::edit/$1');
    $routes->get('settings/company/delete/(:any)', 'CompanySettingsController::delete/$1');

    // Job Settings Routes
    $routes->get('settings/company/job-settings/add', 'CompanySettingsController::jobSettingsAdd');
    $routes->post('settings/company/job-settings/store', 'CompanySettingsController::jobSettingsStore');
    //htmx - Work Settings
    $routes->get('settings/company/work-settings/add', 'CompanySettingsController::addWorkSettings');
    $routes->get('settings/company/work-settings/show/(:num)', 'CompanySettingsController::showWorkSettings/$1');
    $routes->get('settings/company/work-settings/edit/(:num)', 'CompanySettingsController::editWorkSettings/$1');
    $routes->get('settings/company/work-settings/delete/(:num)', 'CompanySettingsController::deleteWorkSettings/$1');

    // Succession Rules Routes
    $routes->get('settings/company/succession-rules/add', 'CompanySettingsController::addSuccessionRule');
    $routes->post('settings/company/succession-rules/store', 'CompanySettingsController::storeSuccessionRule');
    $routes->get('settings/company/succession-rules/show/(:any)', 'CompanySettingsController::showSuccessionRule/$1');
    $routes->get('settings/company/succession-rules/edit/(:any)', 'CompanySettingsController::editSuccessionRule/$1');
    $routes->post('settings/company/succession-rules/update/(:any)', 'CompanySettingsController::updateSuccessionRule/$1');
    $routes->get('settings/company/succession-rules/delete/(:any)', 'CompanySettingsController::deleteSuccessionRule/$1');
    $routes->post('settings/company/succession-rules/remove/(:any)', 'CompanySettingsController::removeSuccessionRule/$1');

    //Hoilday Routes
    $routes->get('settings/company/holidays-add', 'CompanySettingsController::addHoliday',['as' => 'add-holiday']);
    $routes->post('settings/company/holidays-add', 'CompanySettingsController::saveHoliday');
    $routes->get('settings/company/holidays-edit/(:any)', 'CompanySettingsController::editHoliday/$1',['as' => 'edit-holiday']);
    $routes->post('settings/company/holidays-update/(:any)', 'CompanySettingsController::updateHoliday/$1');
    $routes->get('settings/company/holidays-delete/(:any)', 'CompanySettingsController::deleteHoliday/$1',['as' => 'delete-holiday']);
    $routes->post('settings/company/holidays-remove/(:any)', 'CompanySettingsController::removeHoliday/$1');
});
