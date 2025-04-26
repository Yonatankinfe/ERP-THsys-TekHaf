<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
 */
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\Clients\Controllers'], static function ($routes) {
    //  Manage Items
    $routes->match(['GET', 'POST'],'customers', 'ClientController::list', ['as' => 'customer-list']);
    $routes->get('customers/new', 'ClientController::create', ['as' => 'customer-new']);
    $routes->post('customers/save', 'ClientController::save');
    $routes->get('customers/show/(:any)', 'ClientController::show/$1', ['as' => 'customer-show']);
    $routes->get('customers/edit/(:any)', 'ClientController::edit/$1', ['as' => 'customer-edit']);
    $routes->get('customers/(:num)/delete', 'ClientController::delete/$1', ['as' => 'customer-delete']);
    $routes->post('customers/delete-batch', 'ClientController::deleteBatch');
    $routes->post('customers/validateField/(:any)', 'ClientController::validateField/$1');
    // New client item interests
    $routes->get('customers/newInterest/(:any)', 'ClientController::newInterest/$1', ['as' => 'customer-new-interest']);
    $routes->post('customers/saveInterest', 'ClientController::saveInterest');

    // New client status follow-up
    $routes->get('customers/newStatusFollowUp/(:any)', 'ClientController::newStatusFollowUp/$1', ['as' => 'customer-new-status-followup']);
    $routes->post('customers/saveStatusFollowUp', 'ClientController::saveStatusFollowUp');

    // 
    $routes->get('customers/all', 'ClientController::allClients');
    $routes->get('customers/followedup', 'ClientController::followedUpList');
    $routes->get('customers/unfollowed', 'ClientController::unFollowedList');

});
