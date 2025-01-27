<?php

namespace App\Modules\FinancialDocumentsReports\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;
use App\Modules\FinancialDocumentsReports\Models\FinancialDocumentsReportModel;
use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;

class QuoteReportsController extends AdminController
{
    protected $reportModel;
    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\FinancialDocumentsReports\Views\\';
    protected $modelPrefix = 'App\Modules\FinancialDocumentsReports\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->adminLink = site_url(ADMIN_AREA . '/proforma-reports/');
    }

    public function list()
    {
        if (!auth()->user()->can('quotereports.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $financialDocumentsReportModel = new FinancialDocumentsReportModel();
        

        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'quotereports';

        return $this->render($view, [
            
            'adminLink' => $this->adminLink,
        ]);
    }

    
}
