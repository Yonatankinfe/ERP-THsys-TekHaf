<?php

namespace App\Modules\Purchasing\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;


class ApiController extends AdminController
{
    
    
    protected $adminLink;

    protected $theme      = 'Admin';
    protected $viewPrefix = 'App\Modules\Purchasing\Views\\';
    protected $modelPrefix = 'App\Modules\Purchasing\Models\\';


    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        
        $this->adminLink = site_url(ADMIN_AREA . '/purchase-order/');
    }

    
}
