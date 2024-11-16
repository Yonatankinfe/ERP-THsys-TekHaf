<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\PredefinedFeedback\Controllers'], static function ($routes) {
    //  Manage Items
    $routes->match(['get', 'post'],'settings/predefined-feedback', 'PredefinedFeedbackController::list', ['as' => 'predefined-feedback-list']);
    $routes->get('settings/predefined-feedback/new', 'PredefinedFeedbackController::create', ['as' => 'predefined-feedback-new']);
    $routes->post('settings/predefined-feedback/save', 'PredefinedFeedbackController::save');
    $routes->get('settings/predefined-feedback/(:num)', 'PredefinedFeedbackController::edit/$1', ['as' => 'predefined-feedback-edit']);
    $routes->get('settings/predefined-feedback/(:num)/delete', 'PredefinedFeedbackController::delete/$1', ['as' => 'predefined-feedback-delete']);
    $routes->post('settings/predefined-feedback/delete-batch', 'PredefinedFeedbackController::deleteBatch');
    $routes->post('settings/predefined-feedback/validateField/(:any)', 'PredefinedFeedbackController::validateField/$1');
});
