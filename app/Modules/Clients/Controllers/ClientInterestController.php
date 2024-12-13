<?php

namespace App\Modules\Clients\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;



//use CodeIgniter\Database\Exceptions\DataException;

class ClientInterestController extends AdminController
{
    protected $clientInterestsFilter;
    protected $clientInterestsModel;
    protected $adminLink;

    protected $theme      = 'Admin';
    protected $viewPrefix = 'App\Modules\Clients\Views\\';
    protected $modelPrefix = 'App\Modules\Clients\Models\\';


    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->clientInterestsFilter = model($this->modelPrefix . 'PagesFilter');
        $this->adminLink = site_url(ADMIN_AREA . '/customers/');
    }

    
}
