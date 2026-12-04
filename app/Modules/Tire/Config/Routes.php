<?php

declare(strict_types=1);

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Tire\Controllers'], static function ($routes): void {
    $routes->get('tires/dashboard', 'TireDashboardController::index', ['as' => 'tire-dashboard']);
    $routes->get('tires/dashboard/data', 'TireDashboardController::data', ['as' => 'tire-dashboard-data']);
    $routes->get('tires/dashboard/chart', 'TireDashboardController::chart', ['as' => 'tire-dashboard-chart-data']);
    $routes->get('tires/dashboard/day', 'TireDashboardController::day', ['as' => 'tire-dashboard-day-data']);
    $routes->get('tires/dashboard/ledger', 'TireDashboardController::ledger', ['as' => 'tire-dashboard-ledger-data']);
    $routes->get('tires/dashboard/leaders', 'TireDashboardController::leaders', ['as' => 'tire-dashboard-leaders-data']);

    // Inspector draft / submit workflow.
    $routes->get('tires/inspections', 'TireInspectionController::index', ['as' => 'tire-inspection-list']);
    $routes->get('tires/inspections/requests/(:segment)/quick-view', 'TireInspectionController::quickView/$1', ['as' => 'tire-inspection-quick-view']);
    $routes->get('tires/inspections/(:segment)/create', 'TireInspectionController::create/$1', ['as' => 'tire-inspection-create']);
    $routes->post('tires/inspections/save-draft', 'TireInspectionController::saveDraft', ['as' => 'tire-inspection-save-draft', 'filter' => 'csrf']);
    $routes->get('tires/inspections/(:segment)/edit', 'TireInspectionController::edit/$1', ['as' => 'tire-inspection-edit']);
    $routes->match(['put', 'post'], 'tires/inspections/(:segment)', 'TireInspectionController::update/$1', ['as' => 'tire-inspection-update', 'filter' => 'csrf']);
    $routes->post('tires/inspections/(:segment)/submit', 'TireInspectionController::submit/$1', ['as' => 'tire-inspection-submit', 'filter' => 'csrf']);
    $routes->get('tires/inspections/(:segment)/photo/(:num)', 'TireInspectionController::photo/$2', ['as' => 'tire-inspection-photo']);
    $routes->get('tires/inspections/(:segment)', 'TireInspectionController::show/$1', ['as' => 'tire-inspection-show']);

    // Garage Head queue and decision gate.
    $routes->get('tires/inspection-requests', 'TireInspectionController::reviewQueue', ['as' => 'tire-inspection-queue']);
    $routes->get('tires/inspection-requests/(:segment)', 'TireInspectionController::show/$1', ['as' => 'tire-inspection-review']);
    $routes->post('tires/inspection-requests/(:segment)/submit-for-approval', 'TireInspectionController::submitForApproval/$1', ['as' => 'tire-inspection-submit-for-approval', 'filter' => 'csrf']);
    $routes->post('tires/inspection-requests/(:segment)/forward', 'TireInspectionController::submitForApproval/$1', ['as' => 'tire-inspection-forward', 'filter' => 'csrf']);
    $routes->post('tires/inspection-requests/(:segment)/approve', 'TireInspectionController::approve/$1', ['as' => 'tire-inspection-approve', 'filter' => 'csrf']);
    $routes->post('tires/inspection-requests/(:segment)/reject', 'TireInspectionController::reject/$1', ['as' => 'tire-inspection-reject', 'filter' => 'csrf']);
    $routes->post('tires/inspection-requests/(:segment)/return', 'TireInspectionController::returnForReworkDecision/$1', ['as' => 'tire-inspection-return', 'filter' => 'csrf']);
    $routes->get('tires/final-approvals', 'TireFinalWorkflowController::approvals', ['as' => 'tire-final-approval-queue']);
    $routes->get('tires/final-approvals/(:segment)', 'TireFinalWorkflowController::approval/$1', ['as' => 'tire-final-approval-show']);
    $routes->post('tires/final-approvals/(:segment)/approve', 'TireFinalWorkflowController::approve/$1', ['as' => 'tire-final-approval-approve', 'filter' => 'csrf']);
    $routes->post('tires/final-approvals/(:segment)/reject', 'TireFinalWorkflowController::reject/$1', ['as' => 'tire-final-approval-reject', 'filter' => 'csrf']);
    $routes->post('tires/final-approvals/(:segment)/execute', 'TireFinalWorkflowController::execute/$1', ['as' => 'tire-final-approval-execute', 'filter' => 'csrf']);
    $routes->post('tires/final-approvals/(:segment)/disposition', 'TireFinalWorkflowController::execute/$1', ['as' => 'tire-final-approval-disposition', 'filter' => 'csrf']);
    $routes->get('tires/executions', 'TireFinalWorkflowController::executions', ['as' => 'tire-execution-queue']);
    $routes->get('tires/executions/(:segment)', 'TireFinalWorkflowController::execution/$1', ['as' => 'tire-execution-show']);
    $routes->post('tires/executions/(:segment)/execute', 'TireFinalWorkflowController::execute/$1', ['as' => 'tire-execution-run', 'filter' => 'csrf']);
    $routes->get('api/tires/available-for-source', 'TireFinalWorkflowController::availableForSource', ['as' => 'tire-available-for-source']);
    $routes->get('api/tires/vehicles/(:num)/free-positions', 'TireFinalWorkflowController::freePositions/$1', ['as' => 'tire-free-positions']);
    $routes->get('api/tires/requests/(:num)/execution-context', 'TireFinalWorkflowController::executionContext/$1', ['as' => 'tire-execution-context']);
    $routes->get('api/tires/inspections/preview-verdict', 'TireInspectionController::previewVerdict', ['as' => 'tire-inspection-preview-verdict']);
    $routes->get('api/tires/requests/(:num)/inspection-context', 'TireInspectionController::inspectionContext/$1', ['as' => 'tire-request-inspection-context']);

    $routes->get('tires/list/data', 'TireMasterController::listData', ['as' => 'tire-master-data']);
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
    $routes->get('tires/assignments/data', 'TireAssignmentController::listData', ['as' => 'tire-assignment-data']);
    $routes->get('tires/assignments', 'TireAssignmentController::listing', ['as' => 'tire-assignment-list']);
    $routes->get('tires/assignments/new', 'TireAssignmentController::assignModal', ['as' => 'tire-assignment-new']);
    $routes->post('tires/assignments', 'TireAssignmentController::store', ['as' => 'tire-assignment-store', 'filter' => 'csrf']);
    $routes->get('tires/assignments/(:segment)/change-driver', 'TireAssignmentController::changeDriverModal/$1', ['as' => 'tire-assignment-change-driver-modal']);
    $routes->post('tires/assignments/(:segment)/change-driver', 'TireAssignmentController::changeDriver/$1', ['as' => 'tire-assignment-change-driver', 'filter' => 'csrf']);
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
    $routes->get('tires/api/assignments/vehicles/(:num)/positions', 'TireAssignmentController::assignmentPositions/$1', ['as' => 'tire-assignment-positions']);
    $routes->get('tires/api/vehicles/(:num)/positions', 'TireAssignmentController::vehiclePositions/$1', ['as' => 'tire-vehicle-positions']);
    $routes->get('api/vehicles/(:num)/assigned-driver', 'TireAssignmentController::assignedDriver/$1', ['as' => 'tire-assigned-driver']);
    $routes->get('api/employees/search', 'TireAssignmentController::employeeSearch', ['as' => 'tire-employee-search']);
    $routes->get('tires/api/assignable', 'TireAssignmentController::assignableTires', ['as' => 'tire-assignable-tires']);
    $routes->get('tires/api/assignment-validate', 'TireAssignmentController::validateAssignment', ['as' => 'tire-assignment-validate']);

    // Driver request portal. These routes precede the generic tire hash routes below.
    $routes->get('tires/my-requests', 'TireRequestController::index', ['as' => 'tire-my-requests']);
    $routes->get('tires/my-requests/create', 'TireRequestController::create', ['as' => 'tire-my-request-create']);
    $routes->post('tires/my-requests', 'TireRequestController::store', ['as' => 'tire-my-request-store', 'filter' => 'csrf']);
    $routes->get('tires/my-requests/(:segment)/quick-view', 'TireRequestController::quickView/$1', ['as' => 'tire-my-request-quick-view']);
    $routes->get('tires/my-requests/(:segment)/edit', 'TireRequestController::edit/$1', ['as' => 'tire-my-request-edit']);
    $routes->post('tires/my-requests/(:segment)/edit', 'TireRequestController::update/$1', ['as' => 'tire-my-request-update', 'filter' => 'csrf']);
    $routes->post('tires/my-requests/(:segment)/submit', 'TireRequestController::submitDraft/$1', ['as' => 'tire-my-request-submit', 'filter' => 'csrf']);
    $routes->post('tires/my-requests/(:segment)/delete', 'TireRequestController::deleteDraft/$1', ['as' => 'tire-my-request-delete', 'filter' => 'csrf']);
    $routes->get('tires/my-requests/(:segment)/photo', 'TireRequestController::photo/$1', ['as' => 'tire-my-request-photo']);
    $routes->get('tires/my-requests/(:segment)', 'TireRequestController::show/$1', ['as' => 'tire-my-request-show']);
    $routes->post('tires/my-requests/(:segment)/cancel', 'TireRequestController::cancel/$1', ['as' => 'tire-my-request-cancel', 'filter' => 'csrf']);
    $routes->post('tires/my-requests/(:segment)/comment', 'TireRequestController::comment/$1', ['as' => 'tire-my-request-comment', 'filter' => 'csrf']);
    $routes->post('tires/my-requests/(:segment)/advance', 'TireRequestController::advance/$1', ['as' => 'tire-my-request-advance', 'filter' => 'csrf']);
    $routes->get('api/tires/my-vehicles', 'TireRequestController::myVehicles', ['as' => 'tire-request-my-vehicles']);
    $routes->get('api/tires/vehicle/(:num)/positions', 'TireRequestController::positions/$1', ['as' => 'tire-request-vehicle-positions']);
    $routes->get('api/tires/position/(:num)/history', 'TireRequestController::positionHistory/$1', ['as' => 'tire-request-position-history']);
    $routes->get('api/tires/check-open-request', 'TireRequestController::checkOpenRequest', ['as' => 'tire-request-check-open']);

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
