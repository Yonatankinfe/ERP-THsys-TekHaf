<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->group(
    ADMIN_AREA,
    ['namespace' => 'App\Modules\JobSettings\Controllers'],
    static function ($routes) {
        $routes->get('settings/job-settings', 'JobSettingsController::index', ['as' => 'job-settings']);

        // Grades
        $routes->get('settings/job-settings/grades/add', 'JobSettingsController::addGrade');
        $routes->post('settings/job-settings/grades/store', 'JobSettingsController::storeGrade');
        $routes->get('settings/job-settings/grades/show/(:any)', 'JobSettingsController::showGrade/$1');
        $routes->get('settings/job-settings/grades/edit/(:any)', 'JobSettingsController::editGrade/$1');
        $routes->post('settings/job-settings/grades/update/(:any)', 'JobSettingsController::updateGrade/$1');
        $routes->get('settings/job-settings/grades/delete/(:any)', 'JobSettingsController::deleteGrade/$1');
        $routes->post('settings/job-settings/grades/remove/(:any)', 'JobSettingsController::removeGrade/$1');

        // Levels
        $routes->get('settings/job-settings/levels/add', 'JobSettingsController::addLevel');
        $routes->post('settings/job-settings/levels/store', 'JobSettingsController::storeLevel');
        $routes->get('settings/job-settings/levels/bulk', 'JobSettingsController::bulkLevels');
        $routes->post('settings/job-settings/levels/store-bulk', 'JobSettingsController::storeBulkLevels');
        $routes->get('settings/job-settings/levels/adjust-salary', 'JobSettingsController::adjustSalaryLevels');
        $routes->post('settings/job-settings/levels/apply-salary-adjustments', 'JobSettingsController::applySalaryAdjustments');
        $routes->get('settings/job-settings/levels/sync-employee-salaries', 'JobSettingsController::syncEmployeeSalariesModal');
        $routes->post('settings/job-settings/levels/sync-employee-salaries', 'JobSettingsController::syncEmployeeSalaries');
        $routes->get('settings/job-settings/levels/show/(:any)', 'JobSettingsController::showLevel/$1');
        $routes->get('settings/job-settings/levels/edit/(:any)', 'JobSettingsController::editLevel/$1');
        $routes->post('settings/job-settings/levels/update/(:any)', 'JobSettingsController::updateLevel/$1');
        $routes->get('settings/job-settings/levels/delete/(:any)', 'JobSettingsController::deleteLevel/$1');
        $routes->post('settings/job-settings/levels/remove/(:any)', 'JobSettingsController::removeLevel/$1');

        // Positions
        $routes->get('settings/job-settings/positions/add', 'JobSettingsController::addPosition');
        $routes->get('settings/job-settings/positions/export', 'JobSettingsController::exportPositions');
        $routes->get('settings/job-settings/positions/export-docx', 'JobSettingsController::exportPositionsDocx');
        $routes->post('settings/job-settings/positions/store', 'JobSettingsController::storePosition');
        $routes->get('settings/job-settings/positions/show/(:any)', 'JobSettingsController::showPosition/$1');
        $routes->get('settings/job-settings/positions/edit/(:any)', 'JobSettingsController::editPosition/$1');
        $routes->post('settings/job-settings/positions/update/(:any)', 'JobSettingsController::updatePosition/$1');
        $routes->get('settings/job-settings/positions/delete/(:any)', 'JobSettingsController::deletePosition/$1');
        $routes->post('settings/job-settings/positions/remove/(:any)', 'JobSettingsController::removePosition/$1');
    }
);
