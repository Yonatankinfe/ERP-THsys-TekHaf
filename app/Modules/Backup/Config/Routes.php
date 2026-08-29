<?php
/**
 * @var CodeIgniter\Router\RouteCollection $routes
*/

$routes->get('cron/backup', '\App\Modules\Backup\Controllers\BackupController::trigger');