<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Items\Controllers'], static function ($routes) {
    
    // ==================== Items CRUD ====================
    $routes->match(['GET', 'POST'],'items', 'ItemController::list', ['as' => 'items-list']);
    $routes->get('items/get-data', 'ItemController::getTableData', ['as' => 'items-table-data']);    
    
    $routes->get('items/new', 'ItemController::create', ['as' => 'item-new']);
    $routes->post('items/save', 'ItemController::save');
    $routes->get('items/show/(:num)', 'ItemController::show/$1', ['as' => 'item-show']);   
        $routes->get('items/edit/(:num)', 'ItemController::edit/$1', ['as' => 'item-edit']);

 
    $routes->get('items/delete/(:num)', 'ItemController::delete/$1', ['as' => 'item-delete']);
    $routes->post('items/delete-batch', 'ItemController::deleteBatch');
    $routes->post('items/validateField/(:any)', 'ItemController::validateField/$1');
    $routes->post('items/saveAjax', 'ItemController::saveAjax');


    // ==================== Item Specifications ====================
    $routes->get('items/(:num)/specs', 'ItemController::specs/$1', ['as' => 'item-specs']);
    $routes->post('items/(:num)/specs', 'ItemController::saveSpecs/$1');
    $routes->get('items/(:num)/specs/view', 'ItemController::viewSpecs/$1', ['as' => 'item-specs-view']);
    $routes->get('items/(:num)/specs/print', 'ItemController::printSpecs/$1', ['as' => 'item-specs-print']);

    // Show single item history
    $routes->get('items/history/(:num)', 'ItemController::history/$1', ['as' => 'item-history']);

    // Import
    $routes->get('items/import', 'ItemController::importForm', ['as' => 'item-import']);
    $routes->post('items/saveImport', 'ItemController::saveImport', ['as' => 'item-save-import']);
    $routes->get('items/getImportProgress', 'ItemController::getImportProgress', ['as' => 'item-import-progress']);


    // Item Categories 
    $routes->match(['GET', 'POST'], 'items/categories', 'ItemCategoryController::list', ['as' => 'item-categories-list']);
    $routes->get('items/categories/new', 'ItemCategoryController::create', ['as' => 'item-category-new']);
    $routes->post('items/categories/save', 'ItemCategoryController::save');
    $routes->get('items/categories/(:num)', 'ItemCategoryController::edit/$1', ['as' => 'item-category-edit']);
    $routes->get('items/categories/(:num)/show', 'ItemCategoryController::show/$1', ['as' => 'item-category-show']);
    $routes->match(['GET', 'POST'], 'items/categories/(:num)/delete', 'ItemCategoryController::delete/$1', ['as' => 'item-category-delete']);
    // HTMX: load delete confirmation modal
    $routes->get('items/categories/(:num)/delete-confirm', 'ItemCategoryController::deleteConfirm/$1');
    $routes->post('items/categories/validateField/(:any)', 'ItemCategoryController::validateField/$1');

    // Item Category Specifications 
    $routes->get('items/categories/(:num)/specs', 'ItemCategoryController::specs/$1');
    $routes->post('items/categories/(:num)/specs/group', 'ItemCategoryController::saveGroup/$1');
    $routes->post('items/categories/(:num)/specs/group/(:num)/delete', 'ItemCategoryController::deleteGroup/$1/$2');
    $routes->post('items/categories/(:num)/specs/parameter', 'ItemCategoryController::saveParameter/$1');
    $routes->post('items/categories/(:num)/specs/parameter/(:num)/delete', 'ItemCategoryController::deleteParameter/$1/$2');
    $routes->post('items/categories/(:num)/specs/groups/reorder', 'ItemCategoryController::reorderGroups/$1');
    $routes->post('items/categories/(:num)/specs/parameters/reorder', 'ItemCategoryController::reorderParameters/$1');

    // Specification Groups
    $routes->match(['GET', 'POST'], 'items/spec-groups', 'SpecificationGroupController::list', ['as' => 'spec-groups-list']);
    $routes->get('items/spec-groups/new', 'SpecificationGroupController::create', ['as' => 'spec-group-new']);
    $routes->post('items/spec-groups/save', 'SpecificationGroupController::save');
    $routes->get('items/spec-groups/(:num)', 'SpecificationGroupController::edit/$1', ['as' => 'spec-group-edit']);
    $routes->get('items/spec-groups/(:num)/delete', 'SpecificationGroupController::delete/$1', ['as' => 'spec-group-delete']);
    $routes->post('items/spec-groups/validateField/(:any)', 'SpecificationGroupController::validateField/$1');

    // Specification Parameters
    $routes->match(['GET', 'POST'], 'items/spec-parameters', 'SpecificationParameterController::list', ['as' => 'spec-parameters-list']);
    $routes->get('items/spec-parameters/new', 'SpecificationParameterController::create', ['as' => 'spec-parameter-new']);
    $routes->post('items/spec-parameters/save', 'SpecificationParameterController::save');
    $routes->get('items/spec-parameters/(:num)', 'SpecificationParameterController::edit/$1', ['as' => 'spec-parameter-edit']);
    $routes->get('items/spec-parameters/(:num)/delete', 'SpecificationParameterController::delete/$1', ['as' => 'spec-parameter-delete']);
    $routes->post('items/spec-parameters/validateField/(:any)', 'SpecificationParameterController::validateField/$1');

    // Items Adjustment Routes
    $routes->group('items/adjustment', static function ($routes) {
        $routes->match(['GET', 'POST'], '/', 'ItemsAdjustmentController::list', ['as' => 'items-adjustment-list']);    
        $routes->get('create', 'ItemsAdjustmentController::create', ['as' => 'items-adjustment-create']);
        $routes->post('store', 'ItemsAdjustmentController::store', ['as' => 'items-adjustment-store']);
        $routes->get('history/(:num)', 'ItemsAdjustmentController::history/$1', ['as' => 'items-adjustment-history']);
        $routes->get('get-stock/(:num)', 'ItemsAdjustmentController::getItemStock/$1', ['as' => 'items-adjustment-getStock']);
        $routes->get('searchItem', 'ItemsAdjustmentController::searchItem');
        $routes->get('get-data', 'ItemsAdjustmentController::getItemAdjustmentData');
    });
});
