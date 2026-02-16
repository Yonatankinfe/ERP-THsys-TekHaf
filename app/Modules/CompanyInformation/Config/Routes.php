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
$routes->group(ADMIN_AREA, ['namespace' => 'App\Modules\CompanyInformation\Controllers'], static function ($routes) {
    $routes->get('settings/company-information', 'CompanyInformationController::list', ['as' => 'company-information']);
    $routes->post('settings/company-information/save', 'CompanyInformationController::save');
});
