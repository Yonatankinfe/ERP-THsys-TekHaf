<?php

use CodeIgniter\Router\RouteCollection;

 $routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Bsc\Controllers'], static function ($routes) {

  $routes->group('bsc', static function ($routes): void {
        $routes->match(['GET', 'POST'], '/', 'BscController::list', ['as' => 'bsc-list']);
        $routes->post('my-tasks/plan/save', 'BscController::saveTaskPlan', ['as' => 'bsc-my-task-plan-save']);
        $routes->post('my-tasks/plan/use-version', 'BscController::useTaskPlanVersion', ['as' => 'bsc-my-task-plan-use-version']);
        $routes->post('my-tasks/plan/submit', 'BscController::submitTaskPlan', ['as' => 'bsc-my-task-plan-submit']);
        $routes->get('my-tasks/supervisor-inbox', 'BscController::supervisorTaskInbox', ['as' => 'bsc-my-task-supervisor-inbox']);
        $routes->get('new', 'BscController::new', ['as' => 'bsc-new']);
        $routes->post('store', 'BscController::store', ['as' => 'bsc-store']);

        // Public opaque hash_id in the URL — never the auto-increment id.
        //
        // The hash is an explicit 20-character hex segment, NOT (:any). (:any)
        // compiles to `.*`, which is greedy and matches ACROSS "/", so a longer
        // URL that starts with a shorter pattern gets swallowed by it and the
        // controller receives a hash with the rest of the path glued on — a
        // silent 404. Each segment is therefore pinned to its real shape.
        $hashSegment = '([a-f0-9]{20})';

        $routes->get("show/{$hashSegment}", 'BscController::show/$1', ['as' => 'bsc-show']);
        $routes->get("edit/{$hashSegment}", 'BscController::edit/$1', ['as' => 'bsc-edit']);
        $routes->post("update/{$hashSegment}", 'BscController::update/$1', ['as' => 'bsc-update']);
        $routes->get("file/{$hashSegment}/(:segment)", 'BscController::file/$1/$2', ['as' => 'bsc-file']);
        $routes->get("file/{$hashSegment}/(:segment)/(:num)", 'BscController::file/$1/$2/$3', ['as' => 'bsc-file-attachment']);

        // ── Set department KPI ─────────────────────────────
        // A department head cannot edit the corporate scorecard, so instead of
        // the Edit action they get this: the KPIs their department was actually
        // allocated, which they break down into their own measurements. The
        // save is a whole-submission replace, so it needs its own POST route.
        //
        // Same pinning as above: `department-kpi/(:any)` would otherwise swallow
        // the "/save" of the POST route below.
        $routes->get("department-kpi/{$hashSegment}", 'BscDepartmentKpisController::index/$1', ['as' => 'bsc-department-kpi']);
        $routes->get("department-kpi/{$hashSegment}/version/{$hashSegment}", 'BscDepartmentKpisController::index/$1/$2', ['as' => 'bsc-department-kpi-version']);
        $routes->get("department-kpi/{$hashSegment}/create-version-modal", 'BscDepartmentKpisController::createVersionModal/$1', ['as' => 'bsc-department-kpi-create-modal']);
        $routes->post("department-kpi/{$hashSegment}/create-version", 'BscDepartmentKpisController::createVersion/$1', ['as' => 'bsc-department-kpi-create-version']);
        $routes->post("department-kpi/{$hashSegment}/save", 'BscDepartmentKpisController::save/$1', ['as' => 'bsc-department-kpi-save']);
        $routes->post("department-kpi/{$hashSegment}/version/{$hashSegment}/save", 'BscDepartmentKpisController::save/$1/$2', ['as' => 'bsc-department-kpi-version-save']);



        // ── Assign Employees to Department KPI ──────────────
        $routes->get("department-kpi/{$hashSegment}/assign-employees", 'BscEmployeeKpisController::index/$1', ['as' => 'bsc-dept-kpi-assign-employees']);
        $routes->get("department-kpi/{$hashSegment}/version/{$hashSegment}/assign-employees", 'BscEmployeeKpisController::index/$1/$2', ['as' => 'bsc-dept-kpi-version-assign-employees']);
        $routes->get("department-kpi/{$hashSegment}/version/{$hashSegment}/assign-employees/emp-version/{$hashSegment}", 'BscEmployeeKpisController::index/$1/$2/$3', ['as' => 'bsc-dept-kpi-emp-version']);
        $routes->post("department-kpi/{$hashSegment}/assign-employees/save", 'BscEmployeeKpisController::save/$1', ['as' => 'bsc-dept-kpi-assign-employees-save']);
        $routes->post("department-kpi/{$hashSegment}/version/{$hashSegment}/assign-employees/save", 'BscEmployeeKpisController::save/$1/$2', ['as' => 'bsc-dept-kpi-version-assign-employees-save']);
        $routes->post("department-kpi/{$hashSegment}/version/{$hashSegment}/assign-employees/emp-version/{$hashSegment}/save", 'BscEmployeeKpisController::save/$1/$2/$3', ['as' => 'bsc-dept-kpi-emp-version-save']);
        $routes->post("department-kpi/{$hashSegment}/version/{$hashSegment}/assign-employees/create-version", 'BscEmployeeKpisController::createVersion/$1/$2', ['as' => 'bsc-dept-kpi-emp-create-version']);
        $routes->post("department-kpi/{$hashSegment}/version/{$hashSegment}/assign-employees/emp-version/{$hashSegment}/publish", 'BscEmployeeKpisController::publishVersion/$1/$2/$3', ['as' => 'bsc-dept-kpi-emp-publish-version']);

        // Versioning — a scorecard is ONE lineage of versions. The current one is
        // edited in place; older ones can be forked or restored forward. The
        // *-modal endpoints serve the dialogs the project's htmx modal standard
        // expects (swapped into #modals-container).
        //
        // Reusing $hashSegment from the top of this group: the sub-routes append
        // "/create-modal", "/restore-modal/<hash>" and so on, and each must be
        // matched by exactly one segment or the shorter route wins and the
        // dialog silently 404s.
        $routes->get("versions/{$hashSegment}", 'BscController::versions/$1', ['as' => 'bsc-versions']);
        $routes->get("versions/{$hashSegment}/create-modal", 'BscController::createVersionModal/$1', ['as' => 'bsc-version-create-modal']);
        $routes->post("versions/{$hashSegment}/create", 'BscController::createVersion/$1', ['as' => 'bsc-version-create']);
        $routes->get("versions/{$hashSegment}/restore-modal/{$hashSegment}", 'BscController::restoreVersionModal/$1/$2', ['as' => 'bsc-version-restore-modal']);
        $routes->post("versions/{$hashSegment}/restore", 'BscController::restoreVersion/$1', ['as' => 'bsc-version-restore']);

        // ── Delete scorecard ──────────────────────────────
        $routes->get("delete-modal/{$hashSegment}", 'BscController::deleteModal/$1', ['as' => 'bsc-delete-modal']);
        $routes->post("delete/{$hashSegment}", 'BscController::deleteScorecard/$1', ['as' => 'bsc-delete']);




        // ── Assign Employees: WBS Task Modals (htmx, no refresh) ──
        $routes->get("department-kpi/{$hashSegment}/assign-employees/task-modal", 'BscEmployeeKpisController::taskModal/$1');
        $routes->get("department-kpi/{$hashSegment}/version/{$hashSegment}/assign-employees/task-modal", 'BscEmployeeKpisController::taskModal/$1/$2');
        $routes->get("department-kpi/{$hashSegment}/version/{$hashSegment}/assign-employees/emp-version/{$hashSegment}/task-modal", 'BscEmployeeKpisController::taskModal/$1/$2/$3');

        $routes->post("department-kpi/{$hashSegment}/assign-employees/task-store", 'BscEmployeeKpisController::storeTask/$1');
        $routes->post("department-kpi/{$hashSegment}/version/{$hashSegment}/assign-employees/task-store", 'BscEmployeeKpisController::storeTask/$1/$2');
        $routes->post("department-kpi/{$hashSegment}/version/{$hashSegment}/assign-employees/emp-version/{$hashSegment}/task-store", 'BscEmployeeKpisController::storeTask/$1/$2/$3');

        $routes->get("department-kpi/{$hashSegment}/assign-employees/task-edit/(:num)", 'BscEmployeeKpisController::taskEditModal/$1/0/0/$2');
        $routes->get("department-kpi/{$hashSegment}/version/{$hashSegment}/assign-employees/task-edit/(:num)", 'BscEmployeeKpisController::taskEditModal/$1/$2/0/$3');
        $routes->get("department-kpi/{$hashSegment}/version/{$hashSegment}/assign-employees/emp-version/{$hashSegment}/task-edit/(:num)", 'BscEmployeeKpisController::taskEditModal/$1/$2/$3/$4');

        $routes->post("department-kpi/{$hashSegment}/assign-employees/task-update/(:num)", 'BscEmployeeKpisController::updateTask/$1/0/0/$2');
        $routes->post("department-kpi/{$hashSegment}/version/{$hashSegment}/assign-employees/task-update/(:num)", 'BscEmployeeKpisController::updateTask/$1/$2/0/$3');
        $routes->post("department-kpi/{$hashSegment}/version/{$hashSegment}/assign-employees/emp-version/{$hashSegment}/task-update/(:num)", 'BscEmployeeKpisController::updateTask/$1/$2/$3/$4');

        $routes->get("department-kpi/{$hashSegment}/assign-employees/task-delete/(:num)", 'BscEmployeeKpisController::taskDeleteModal/$1/0/0/$2');
        $routes->get("department-kpi/{$hashSegment}/version/{$hashSegment}/assign-employees/task-delete/(:num)", 'BscEmployeeKpisController::taskDeleteModal/$1/$2/0/$3');
        $routes->get("department-kpi/{$hashSegment}/version/{$hashSegment}/assign-employees/emp-version/{$hashSegment}/task-delete/(:num)", 'BscEmployeeKpisController::taskDeleteModal/$1/$2/$3/$4');

        $routes->post("department-kpi/{$hashSegment}/assign-employees/task-destroy/(:num)", 'BscEmployeeKpisController::destroyTask/$1/0/0/$2');
        $routes->post("department-kpi/{$hashSegment}/version/{$hashSegment}/assign-employees/task-destroy/(:num)", 'BscEmployeeKpisController::destroyTask/$1/$2/0/$3');
        $routes->post("department-kpi/{$hashSegment}/version/{$hashSegment}/assign-employees/emp-version/{$hashSegment}/task-destroy/(:num)", 'BscEmployeeKpisController::destroyTask/$1/$2/$3/$4');

        // ── Department KPI measurements: modal CRUD (htmx, no refresh) ──
        $routes->get("department-kpi/{$hashSegment}/measurements-modal", 'BscDepartmentKpisController::measurementsModal/$1');
        $routes->get("department-kpi/{$hashSegment}/version/{$hashSegment}/measurements-modal", 'BscDepartmentKpisController::measurementsModal/$1/$2');

        $routes->post("department-kpi/{$hashSegment}/measurements", 'BscDepartmentKpisController::storeMeasurements/$1');
        $routes->post("department-kpi/{$hashSegment}/version/{$hashSegment}/measurements", 'BscDepartmentKpisController::storeMeasurements/$1/$2');

        $routes->get("department-kpi/{$hashSegment}/measurement-edit/(:num)", 'BscDepartmentKpisController::measurementEditModal/$1/0/$2');
        $routes->get("department-kpi/{$hashSegment}/version/{$hashSegment}/measurement-edit/(:num)", 'BscDepartmentKpisController::measurementEditModal/$1/$2/$3');
        $routes->post("department-kpi/{$hashSegment}/measurement-update/(:num)", 'BscDepartmentKpisController::updateMeasurement/$1/0/$2');
        $routes->post("department-kpi/{$hashSegment}/version/{$hashSegment}/measurement-update/(:num)", 'BscDepartmentKpisController::updateMeasurement/$1/$2/$3');

        $routes->get("department-kpi/{$hashSegment}/measurement-delete/(:num)", 'BscDepartmentKpisController::measurementDeleteModal/$1/0/$2');
        $routes->get("department-kpi/{$hashSegment}/version/{$hashSegment}/measurement-delete/(:num)", 'BscDepartmentKpisController::measurementDeleteModal/$1/$2/$3');
        $routes->post("department-kpi/{$hashSegment}/measurement-destroy/(:num)", 'BscDepartmentKpisController::destroyMeasurement/$1/0/$2');
        $routes->post("department-kpi/{$hashSegment}/version/{$hashSegment}/measurement-destroy/(:num)", 'BscDepartmentKpisController::destroyMeasurement/$1/$2/$3');

        $routes->post("department-kpi/{$hashSegment}/publish", 'BscDepartmentKpisController::publish/$1');
        $routes->post("department-kpi/{$hashSegment}/version/{$hashSegment}/publish", 'BscDepartmentKpisController::publish/$1/$2');
    });
     

 
 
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

                // ── Unit routes ────────────────────────────────────
        $routes->group('units', static function ($routes) {
            $routes->post('reorder', 'BscUnitsController::updateUnitOrder', ['as' => 'bsc-unit-reorder']);
            $routes->get('add', 'BscUnitsController::addUnit', ['as' => 'bsc-unit-add']);
            $routes->post('store', 'BscUnitsController::storeUnit', ['as' => 'bsc-unit-store']);
            $routes->get('show/(:num)', 'BscUnitsController::showUnit/$1', ['as' => 'bsc-unit-show']);
            $routes->get('edit/(:num)', 'BscUnitsController::editUnit/$1', ['as' => 'bsc-unit-edit']);
            $routes->post('update/(:num)', 'BscUnitsController::updateUnit/$1', ['as' => 'bsc-unit-update']);
            $routes->get('delete/(:num)', 'BscUnitsController::deleteUnit/$1', ['as' => 'bsc-unit-delete']);
            $routes->post('remove/(:num)', 'BscUnitsController::removeUnit/$1', ['as' => 'bsc-unit-remove']);
            $routes->post('toggle/(:num)', 'BscUnitsController::toggleUnit/$1', ['as' => 'bsc-unit-toggle']);
        });

        // ── Formula routes ────────────────────────────────────
        $routes->group('formulas', static function ($routes) {
            $routes->post('reorder', 'BscFormulasController::updateFormulaOrder', ['as' => 'bsc-formula-reorder']);
            $routes->get('add', 'BscFormulasController::addFormula', ['as' => 'bsc-formula-add']);
            $routes->post('store', 'BscFormulasController::storeFormula', ['as' => 'bsc-formula-store']);
            $routes->get('show/(:num)', 'BscFormulasController::showFormula/$1', ['as' => 'bsc-formula-show']);
            $routes->get('edit/(:num)', 'BscFormulasController::editFormula/$1', ['as' => 'bsc-formula-edit']);
            $routes->post('update/(:num)', 'BscFormulasController::updateFormula/$1', ['as' => 'bsc-formula-update']);
            $routes->get('delete/(:num)', 'BscFormulasController::deleteFormula/$1', ['as' => 'bsc-formula-delete']);
            $routes->post('remove/(:num)', 'BscFormulasController::removeFormula/$1', ['as' => 'bsc-formula-remove']);
            $routes->post('toggle/(:num)', 'BscFormulasController::toggleFormula/$1', ['as' => 'bsc-formula-toggle']);
        });
    });
});
