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
        $financialDocumentModel = new FinancialDocumentModel();

        // Get start and end dates from request (if provided)
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');

        $past7DaysSum = $financialDocumentModel->sumFinancialDocumentPast7Days(
            'quote',
        );

        $past30DaysSum = $financialDocumentModel->sumFinancialDocumentPast30Days(
            'quote',
        );

        $past90DaysSum = $financialDocumentModel->sumFinancialDocumentPast90Days(
            'quote',
        );

        $past7DaysCount = $financialDocumentModel->countFinancialDocumentPast7Days(
            'quote',
        );

        $past30DaysCount = $financialDocumentModel->countFinancialDocumentPast30Days(
            'quote',
        );

         $past90DaysCount = $financialDocumentModel->countFinancialDocumentPast90Days(
            'quote',
        );

        // Fetch the top-performing products/services
        $topPerformingProducts = $financialDocumentModel->getTopQuotePerformingProducts($startDate, $endDate);

        // Proforma invoices amount generated per region (Past 3 months)
        $quoteAmountsPerRegion = $financialDocumentModel->getQuoteAmountsPerRegion($startDate, $endDate);



        // Fetch chart data for quotes (last 90 days)      
        $financialDocumentData = $financialDocumentModel->getChartDataByType(['quote']);

        // Fetch chart data for quotes  (last 90 days)      
        $financialDocumentTrendByQuantity = $financialDocumentModel->getFinancialDocumentTrendByQuantityAndType(['quote']);

        $financialDocumentChartData = [['Date', 'Proforma amount']];
        $financialDocumentTrendByQuantityChartData = [['Date', 'Proforma quantity']];



        foreach ($financialDocumentData as $q) {
            $financialDocumentChartData[] = [$q->date, (float) $q->grand_total_amount];
        }


        foreach ($financialDocumentTrendByQuantity as $quantity) {
            $financialDocumentTrendByQuantityChartData[] = [$quantity->date, (float) $quantity->document_count];
        }

        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'quotereports';

        return $this->render($view, [            
            'past7DaysCount' => $past7DaysCount,
            'past30DaysCount' => $past30DaysCount,
            'past90DaysCount' => $past90DaysCount,
            'past7DaysSum' => $past7DaysSum,
            'past30DaysSum' => $past30DaysSum,
            'past90DaysSum' => $past90DaysSum,
            'financialDocumentLineChartData' => json_encode($financialDocumentChartData),
            'financialDocumentTrendByQuantityChartData' => json_encode($financialDocumentTrendByQuantityChartData),
            'topPerformingProducts' => $topPerformingProducts,
            'quoteAmountsPerRegion' => $quoteAmountsPerRegion,
            'adminLink' => $this->adminLink,
        ]);
    }
}
