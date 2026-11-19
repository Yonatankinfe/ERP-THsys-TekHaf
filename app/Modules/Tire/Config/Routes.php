<?php

declare(strict_types=1);

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Tire\Controllers'], static function ($routes): void {
    $routes->get('tires/list', 'TireMasterController::listing', ['as' => 'tire-master-list']);
    $routes->get('tires/new', 'TireMasterController::create', ['as' => 'tire-master-new']);
    $routes->get('tires', 'TireMasterController::listing');
    $routes->get('tires/create', 'TireMasterController::create');
    $routes->post('tires', 'TireMasterController::store', [
        'as' => 'tire-master-store',
        'filter' => 'csrf',
    ]);
    $routes->get('tires/(:segment)/quick-view', 'TireMasterController::quickView/$1', ['as' => 'tire-master-quick-view']);
    $routes->get('tires/(:segment)/edit', 'TireMasterController::edit/$1', ['as' => 'tire-master-edit']);
    $routes->post('tires/(:segment)/activity/comment', 'TireMasterController::addActivityComment/$1', [
        'as' => 'tire-master-activity-comment',
        'filter' => 'csrf',
    ]);
    $routes->get('tires/assignments', 'TireAssignmentController::listing', ['as' => 'tire-assignment-list']);
    $routes->get('tires/assignments/new', 'TireAssignmentController::assignModal', ['as' => 'tire-assignment-new']);
    $routes->post('tires/assignments', 'TireAssignmentController::store', ['as' => 'tire-assignment-store', 'filter' => 'csrf']);
    $routes->get('tires/assignments/(:segment)/quick-view', 'TireAssignmentController::quickView/$1', ['as' => 'tire-assignment-quick-view']);
    $routes->get('tires/assignments/(:segment)', 'TireAssignmentController::show/$1', ['as' => 'tire-assignment-show']);
    $routes->get('tires/assignments/(:segment)/remove', 'TireAssignmentController::removeModal/$1', ['as' => 'tire-assignment-remove-modal']);
    $routes->post('tires/assignments/(:segment)/remove', 'TireAssignmentController::remove/$1', ['as' => 'tire-assignment-remove', 'filter' => 'csrf']);
    $routes->get('tires/assignments/(:segment)/reassign', 'TireAssignmentController::reassignModal/$1', ['as' => 'tire-assignment-reassign-modal']);
    $routes->post('tires/assignments/(:segment)/reassign', 'TireAssignmentController::reassign/$1', ['as' => 'tire-assignment-reassign', 'filter' => 'csrf']);
    $routes->get('tires/vehicle-card', 'TireAssignmentController::vehicleCard', ['as' => 'tire-vehicle-card']);
    $routes->get('vehicles/(:segment)/tire-card/quick-view', 'TireAssignmentController::vehicleCardQuickView/$1', ['as' => 'tire-vehicle-card-quick-view']);
    $routes->get('vehicles/(:segment)/tire-card', 'TireAssignmentController::vehicleCardByHash/$1', ['as' => 'tire-vehicle-card-show']);
    $routes->post('vehicles/(:segment)/tire-card/odometer', 'TireAssignmentController::updateOdometer/$1', ['as' => 'tire-vehicle-card-odometer', 'filter' => 'csrf']);
    $routes->get('tires/activity', 'TireAssignmentController::activity', ['as' => 'tire-activity-list']);
    $routes->get('tires/api/vehicles/(:num)/positions', 'TireAssignmentController::vehiclePositions/$1', ['as' => 'tire-vehicle-positions']);
    $routes->get('tires/api/assignable', 'TireAssignmentController::assignableTires', ['as' => 'tire-assignable-tires']);
    $routes->get('tires/api/assignment-validate', 'TireAssignmentController::validateAssignment', ['as' => 'tire-assignment-validate']);

    // Driver Daily Check
    $routes->get('tires/daily-checks', 'TireDailyCheckController::listing', ['as' => 'tire-daily-check-list']);
    $routes->get('tires/daily-checks/create', 'TireDailyCheckController::create', ['as' => 'tire-daily-check-create']);
    $routes->post('tires/daily-checks', 'TireDailyCheckController::store', ['as' => 'tire-daily-check-store', 'filter' => 'csrf']);
    $routes->get('tires/daily-checks/(:segment)/edit', 'TireDailyCheckController::edit/$1', ['as' => 'tire-daily-check-edit']);
    $routes->match(['put', 'post'], 'tires/daily-checks/(:segment)', 'TireDailyCheckController::update/$1', ['as' => 'tire-daily-check-update', 'filter' => 'csrf']);
    $routes->post('tires/daily-checks/(:segment)/submit', 'TireDailyCheckController::submitCheck/$1', ['as' => 'tire-daily-check-submit', 'filter' => 'csrf']);
    $routes->post('tires/daily-checks/(:segment)/create-requests', 'TireDailyCheckController::createRequests/$1', ['as' => 'tire-daily-check-create-requests', 'filter' => 'csrf']);
    $routes->get('tires/daily-checks/(:segment)', 'TireDailyCheckController::show/$1', ['as' => 'tire-daily-check-show']);
    $routes->get('api/vehicles/(:num)/daily-check-grid', 'TireDailyCheckController::grid/$1', ['as' => 'tire-daily-check-grid']);

    $routes->get('tires/(:segment)/assignments', 'TireAssignmentController::tireAssignments/$1', ['as' => 'tire-assignments-for-tire']);
    $routes->get('tires/(:segment)/activity', 'TireAssignmentController::tireActivity/$1', ['as' => 'tire-activity-for-tire']);
    $routes->post('tires/(:segment)', 'TireMasterController::update/$1', [
        'as' => 'tire-master-update',
        'filter' => 'csrf',
    ]);
    $routes->post('tires/(:segment)/deactivate', 'TireMasterController::deactivate/$1', [
        'as' => 'tire-master-deactivate',
        'filter' => 'csrf',
    ]);
    $routes->post('tires/(:segment)/delete', 'TireMasterController::delete/$1', [
        'as' => 'tire-master-delete',
        'filter' => 'csrf',
    ]);
    $routes->get('tires/(:segment)', 'TireMasterController::show/$1', ['as' => 'tire-master-show']);

    $routes->get('settings/tire-setting', 'TirePolicyController::index', ['as' => 'tire-policy-settings']);
    $routes->get('settings/tire-setting/table', 'TirePolicyController::table', ['as' => 'tire-policy-table']);
    $routes->get('settings/tire-setting/add', 'TirePolicyController::add', ['as' => 'tire-policy-add']);
    $routes->post('settings/tire-setting/store', 'TirePolicyController::store', [
        'as'     => 'tire-policy-store',
        'filter' => 'csrf',
    ]);
    $routes->get('settings/tire-setting/(:segment)/show', 'TirePolicyController::show/$1', ['as' => 'tire-policy-show']);
    $routes->get('settings/tire-setting/(:segment)/edit', 'TirePolicyController::edit/$1', ['as' => 'tire-policy-edit']);
    $routes->post('settings/tire-setting/(:segment)/update', 'TirePolicyController::update/$1', [
        'as'     => 'tire-policy-update',
        'filter' => 'csrf',
    ]);
    $routes->get('settings/tire-setting/(:segment)/delete', 'TirePolicyController::deleteModal/$1', ['as' => 'tire-policy-delete-modal']);
    $routes->post('settings/tire-setting/(:segment)/remove', 'TirePolicyController::remove/$1', [
        'as'     => 'tire-policy-remove',
        'filter' => 'csrf',
    ]);
    $routes->post('settings/tire-setting/(:segment)/toggle', 'TirePolicyController::toggleStatus/$1', [
        'as'     => 'tire-policy-toggle',
        'filter' => 'csrf',
    ]);

    $routes->get('settings/tire-setting/positions/table', 'TirePositionController::table', ['as' => 'tire-position-table']);
    $routes->get('settings/tire-setting/positions/add', 'TirePositionController::add', ['as' => 'tire-position-add']);
    $routes->post('settings/tire-setting/positions/store', 'TirePositionController::store', [
        'as'     => 'tire-position-store',
        'filter' => 'csrf',
    ]);
    $routes->get('settings/tire-setting/positions/(:segment)/show', 'TirePositionController::show/$1', ['as' => 'tire-position-show']);
    $routes->get('settings/tire-setting/positions/(:segment)/edit', 'TirePositionController::edit/$1', ['as' => 'tire-position-edit']);
    $routes->post('settings/tire-setting/positions/(:segment)/update', 'TirePositionController::update/$1', [
        'as'     => 'tire-position-update',
        'filter' => 'csrf',
    ]);
    $routes->get('settings/tire-setting/positions/(:segment)/delete', 'TirePositionController::deleteModal/$1', ['as' => 'tire-position-delete-modal']);
    $routes->post('settings/tire-setting/positions/(:segment)/remove', 'TirePositionController::remove/$1', [
        'as'     => 'tire-position-remove',
        'filter' => 'csrf',
    ]);
    $routes->post('settings/tire-setting/positions/(:segment)/toggle', 'TirePositionController::toggleStatus/$1', [
        'as'     => 'tire-position-toggle',
        'filter' => 'csrf',
    ]);

    $routes->get('settings/tire-setting/service-locations/table', 'TireServiceLocationController::table', ['as' => 'tire-service-location-table']);
    $routes->get('settings/tire-setting/service-locations/add', 'TireServiceLocationController::add', ['as' => 'tire-service-location-add']);
    $routes->post('settings/tire-setting/service-locations/store', 'TireServiceLocationController::store', [
        'as'     => 'tire-service-location-store',
        'filter' => 'csrf',
    ]);
    $routes->get('settings/tire-setting/service-locations/(:segment)/show', 'TireServiceLocationController::show/$1', ['as' => 'tire-service-location-show']);
    $routes->get('settings/tire-setting/service-locations/(:segment)/edit', 'TireServiceLocationController::edit/$1', ['as' => 'tire-service-location-edit']);
    $routes->post('settings/tire-setting/service-locations/(:segment)/update', 'TireServiceLocationController::update/$1', [
        'as'     => 'tire-service-location-update',
        'filter' => 'csrf',
    ]);
    $routes->get('settings/tire-setting/service-locations/(:segment)/delete', 'TireServiceLocationController::deleteModal/$1', ['as' => 'tire-service-location-delete-modal']);
    $routes->post('settings/tire-setting/service-locations/(:segment)/remove', 'TireServiceLocationController::remove/$1', [
        'as'     => 'tire-service-location-remove',
        'filter' => 'csrf',
    ]);

    $routes->get('settings/tire-setting/brands/table', 'TireBrandController::table', ['as' => 'tire-brand-table']);
    $routes->get('settings/tire-setting/brands/add', 'TireBrandController::add', ['as' => 'tire-brand-add']);
    $routes->post('settings/tire-setting/brands/store', 'TireBrandController::store', [
        'as'     => 'tire-brand-store',
        'filter' => 'csrf',
    ]);
    $routes->get('settings/tire-setting/brands/(:segment)/show', 'TireBrandController::show/$1', ['as' => 'tire-brand-show']);
    $routes->get('settings/tire-setting/brands/(:segment)/edit', 'TireBrandController::edit/$1', ['as' => 'tire-brand-edit']);
    $routes->post('settings/tire-setting/brands/(:segment)/update', 'TireBrandController::update/$1', [
        'as'     => 'tire-brand-update',
        'filter' => 'csrf',
    ]);
    $routes->get('settings/tire-setting/brands/(:segment)/delete', 'TireBrandController::deleteModal/$1', ['as' => 'tire-brand-delete-modal']);
    $routes->post('settings/tire-setting/brands/(:segment)/remove', 'TireBrandController::remove/$1', [
        'as'     => 'tire-brand-remove',
        'filter' => 'csrf',
    ]);
    $routes->post('settings/tire-setting/brands/(:segment)/toggle', 'TireBrandController::toggleStatus/$1', [
        'as'     => 'tire-brand-toggle',
        'filter' => 'csrf',
    ]);

    $routes->get('settings/tire-setting/brand-categories/table', 'TireBrandCategoryController::table', ['as' => 'tire-brand-category-table']);
    $routes->get('settings/tire-setting/brand-categories/add', 'TireBrandCategoryController::add', ['as' => 'tire-brand-category-add']);
    $routes->post('settings/tire-setting/brand-categories/store', 'TireBrandCategoryController::store', [
        'as'     => 'tire-brand-category-store',
        'filter' => 'csrf',
    ]);
    $routes->get('settings/tire-setting/brand-categories/(:segment)/show', 'TireBrandCategoryController::show/$1', ['as' => 'tire-brand-category-show']);
    $routes->get('settings/tire-setting/brand-categories/(:segment)/edit', 'TireBrandCategoryController::edit/$1', ['as' => 'tire-brand-category-edit']);
    $routes->post('settings/tire-setting/brand-categories/(:segment)/update', 'TireBrandCategoryController::update/$1', [
        'as'     => 'tire-brand-category-update',
        'filter' => 'csrf',
    ]);
    $routes->get('settings/tire-setting/brand-categories/(:segment)/delete', 'TireBrandCategoryController::deleteModal/$1', ['as' => 'tire-brand-category-delete-modal']);
    $routes->post('settings/tire-setting/brand-categories/(:segment)/remove', 'TireBrandCategoryController::remove/$1', [
        'as'     => 'tire-brand-category-remove',
        'filter' => 'csrf',
    ]);
    $routes->post('settings/tire-setting/brand-categories/(:segment)/toggle', 'TireBrandCategoryController::toggleStatus/$1', [
        'as'     => 'tire-brand-category-toggle',
        'filter' => 'csrf',
    ]);

    $routes->get('settings/tire-setting/specifications/table', 'TireSpecificationController::table', ['as' => 'tire-specification-table']);
    $routes->get('settings/tire-setting/specifications/add', 'TireSpecificationController::add', ['as' => 'tire-specification-add']);
    $routes->post('settings/tire-setting/specifications/store', 'TireSpecificationController::store', [
        'as'     => 'tire-specification-store',
        'filter' => 'csrf',
    ]);
    $routes->get('settings/tire-setting/specifications/(:segment)/show', 'TireSpecificationController::show/$1', ['as' => 'tire-specification-show']);
    $routes->get('settings/tire-setting/specifications/(:segment)/edit', 'TireSpecificationController::edit/$1', ['as' => 'tire-specification-edit']);
    $routes->post('settings/tire-setting/specifications/(:segment)/update', 'TireSpecificationController::update/$1', [
        'as'     => 'tire-specification-update',
        'filter' => 'csrf',
    ]);
    $routes->get('settings/tire-setting/specifications/(:segment)/delete', 'TireSpecificationController::deleteModal/$1', ['as' => 'tire-specification-delete-modal']);
    $routes->post('settings/tire-setting/specifications/(:segment)/remove', 'TireSpecificationController::remove/$1', [
        'as'     => 'tire-specification-remove',
        'filter' => 'csrf',
    ]);
});
