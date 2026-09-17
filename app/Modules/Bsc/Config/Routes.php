<?php

use CodeIgniter\Router\RouteCollection;

 $routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Bsc\Controllers'], static function ($routes) {
    
    // BSC Settings group
    $routes->group('settings/bsc', static function ($routes) {
        
        // BSC Settings landing page
        $routes->match(['GET', 'POST'],'/', 'BscSettingsController::list', ['as' => 'bsc-settings']);

        
            $routes->post('reorder', 'BscSettingsController::updatePerspectiveOrder', ['as' => 'bsc-perspective-reorder']);
            $routes->get('add', 'BscSettingsController::addPerspective', ['as' => 'bsc-perspective-add']);
            $routes->post('store', 'BscSettingsController::storePerspective', ['as' => 'bsc-perspective-store']);
            $routes->get('show/(:num)', 'BscSettingsController::showPerspective/$1', ['as' => 'bsc-perspective-show']);
            $routes->get('edit/(:num)', 'BscSettingsController::editPerspective/$1', ['as' => 'bsc-perspective-edit']);
            $routes->post('update/(:num)', 'BscSettingsController::updatePerspective/$1', ['as' => 'bsc-perspective-update']);
            $routes->get('delete/(:num)', 'BscSettingsController::deletePerspective/$1', ['as' => 'bsc-perspective-delete']);
            $routes->post('remove/(:num)', 'BscSettingsController::removePerspective/$1', ['as' => 'bsc-perspective-remove']);
            $routes->post('toggle/(:num)', 'BscSettingsController::togglePerspective/$1', ['as' => 'bsc-perspective-toggle']);

        // ── Objective routes ────────────────────────────────
        $routes->group('objectives', static function ($routes) {
            $routes->post('reorder', 'BscObjectivesController::updateObjectiveOrder', ['as' => 'bsc-objective-reorder']);
            $routes->get('add', 'BscObjectivesController::addObjective', ['as' => 'bsc-objective-add']);
            $routes->post('store', 'BscObjectivesController::storeObjective', ['as' => 'bsc-objective-store']);
            $routes->get('show/(:num)', 'BscObjectivesController::showObjective/$1', ['as' => 'bsc-objective-show']);
            $routes->get('edit/(:num)', 'BscObjectivesController::editObjective/$1', ['as' => 'bsc-objective-edit']);
            $routes->post('update/(:num)', 'BscObjectivesController::updateObjective/$1', ['as' => 'bsc-objective-update']);
            $routes->get('delete/(:num)', 'BscObjectivesController::deleteObjective/$1', ['as' => 'bsc-objective-delete']);
            $routes->post('remove/(:num)', 'BscObjectivesController::removeObjective/$1', ['as' => 'bsc-objective-remove']);
            $routes->post('toggle/(:num)', 'BscObjectivesController::toggleObjective/$1', ['as' => 'bsc-objective-toggle']);
        });

        // ── KPI Routes ────────────────────────────────────
        $routes->group('kpis', static function ($routes) {
            $routes->post('reorder', 'BscKpisController::updateKpiOrder', ['as' => 'bsc-kpi-reorder']); 
            $routes->get('add', 'BscKpisController::addKpi', ['as' => 'bsc-kpi-add']);
            $routes->post('store', 'BscKpisController::storeKpi', ['as' => 'bsc-kpi-store']);
            $routes->get('show/(:num)', 'BscKpisController::showKpi/$1', ['as' => 'bsc-kpi-show']);
            $routes->get('edit/(:num)', 'BscKpisController::editKpi/$1', ['as' => 'bsc-kpi-edit']);
            $routes->post('update/(:num)', 'BscKpisController::updateKpi/$1', ['as' => 'bsc-kpi-update']);
            $routes->get('delete/(:num)', 'BscKpisController::deleteKpi/$1', ['as' => 'bsc-kpi-delete']);
            $routes->post('remove/(:num)', 'BscKpisController::removeKpi/$1', ['as' => 'bsc-kpi-remove']);
        });

          // ── Threshold routes ────────────────────────────────
        $routes->group('thresholds', static function ($routes) {
            $routes->post('reorder', 'BscThresholdsController::updateThresholdOrder', ['as' => 'bsc-threshold-reorder']);
            $routes->get('add', 'BscThresholdsController::addThreshold', ['as' => 'bsc-threshold-add']);
            $routes->post('store', 'BscThresholdsController::storeThreshold', ['as' => 'bsc-threshold-store']);
            $routes->get('show/(:num)', 'BscThresholdsController::showThreshold/$1', ['as' => 'bsc-threshold-show']);
            $routes->get('edit/(:num)', 'BscThresholdsController::editThreshold/$1', ['as' => 'bsc-threshold-edit']);
            $routes->post('update/(:num)', 'BscThresholdsController::updateThreshold/$1', ['as' => 'bsc-threshold-update']);
            $routes->get('delete/(:num)', 'BscThresholdsController::deleteThreshold/$1', ['as' => 'bsc-threshold-delete']);
            $routes->post('remove/(:num)', 'BscThresholdsController::removeThreshold/$1', ['as' => 'bsc-threshold-remove']);
        });


        // ── Period routes ────────────────────────────────────
        $routes->group('periods', static function ($routes) {
            $routes->post('reorder', 'BscPeriodsController::updatePeriodOrder', ['as' => 'bsc-period-reorder']);
            $routes->get('add', 'BscPeriodsController::addPeriod', ['as' => 'bsc-period-add']);
            $routes->post('store', 'BscPeriodsController::storePeriod', ['as' => 'bsc-period-store']);
            $routes->get('show/(:num)', 'BscPeriodsController::showPeriod/$1', ['as' => 'bsc-period-show']);
            $routes->get('edit/(:num)', 'BscPeriodsController::editPeriod/$1', ['as' => 'bsc-period-edit']);
            $routes->post('update/(:num)', 'BscPeriodsController::updatePeriod/$1', ['as' => 'bsc-period-update']);
            $routes->get('delete/(:num)', 'BscPeriodsController::deletePeriod/$1', ['as' => 'bsc-period-delete']);
            $routes->post('remove/(:num)', 'BscPeriodsController::removePeriod/$1', ['as' => 'bsc-period-remove']);
            $routes->post('toggle/(:num)', 'BscPeriodsController::togglePeriod/$1', ['as' => 'bsc-period-toggle']);
        });
    });
});