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

class SalesReportsController extends AdminController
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
        $this->adminLink = site_url(ADMIN_AREA . '/sales-reports/');
    }

    public function list()
    {
        if (!auth()->user()->can('salesinvoices.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $validation = \Config\Services::validation();

        $financialDocumentsReportModel = new FinancialDocumentsReportModel();
        $financialDocumentModel = new FinancialDocumentModel();

        $currentUrl = $this->adminLink;

        /*
        $startDate =
            $this->request->getPost('start_date') ??
            date('Y-m-d', strtotime('-90 days'));
        $endDate = $this->request->getPost('end_date') ?? date('Y-m-d');
        */

        // Default to past 3 months if no dates are provided
        
        $defaultStartDate = date('Y-m-d', strtotime('-3 months'));        
        $defaultEndDate = date('Y-m-d');

        // Get posted dates or use defaults
        $startDate = $this->request->getPost('start_date') ?? $defaultStartDate;
        $endDate = $this->request->getPost('end_date') ?? $defaultEndDate;

        // Determine the label based on whether the form was submitted
        $rangeLabel = $this->request->getPost('start_date') && $this->request->getPost('end_date')
            ? lang('FinancialDocumentsReports.customRange')
            : lang('FinancialDocumentsReports.labelPast3Months');   

       
       

        $validationRules = [
            'start_date' => [
                'label' => 'Start date',
                'rules' => 'required|valid_date[Y-m-d]',
            ],
            'end_date' => [
                'label' => 'End date',
                'rules' => 'required|valid_date[Y-m-d]',
            ],
            
        ];


        /* if (!$this->validate($validationRules)) {
            
            return redirect()->to($currentUrl)->withInput()->with('errors', $validation->getErrors());
        }
        */


        // Ensure end_date is not before start_date
        if (strtotime($endDate) < strtotime($startDate)) {
            $validation->setError('end_date', 'End date must be after start date.');
            return view('admin/reports/sales', [
                'startDate'  => $startDate,
                'endDate'    => $endDate,
                'rangeLabel' => $rangeLabel, // Pass the dynamic label
                'validation' => $this->validator,
            ]);
        }                  


         // Debugging output
        //dd(['Start Date' => $startDate, 'End Date' => $endDate]);

        $startDatePast90Days = date('Y-m-d', strtotime('-90 days'));
        $today = date('Y-m-d');

        $documentTypes = ['cash_sales_invoice', 'credit_sales_invoice', 'sales_invoice']; // Document types
        $userSelectedCategories = [
            'tractors',
            'implements',
            'spareparts',
            'transport',
            'thresher',
            'tyre',
            'export',
            'other',
        ]; // User-selected categories

        // Get top 5 items per category
        //$limitItemsPerCategory = 15; 

        if ($this->request->getPost('start_date')) {
            $limitItemsPerCategory = 250; // increased from 50 to 100
        } else {
            $limitItemsPerCategory = 50;  // optionally increase this too
        }


        $past7DaysSum = $financialDocumentModel->sumFinancialDocumentPast7Days($documentTypes);

        $past30DaysSum = $financialDocumentModel->sumFinancialDocumentPast30Days($documentTypes);

        $past90DaysSum = $financialDocumentModel->sumFinancialDocuments($documentTypes, $startDate, $endDate);

        $past7DaysCount = $financialDocumentModel->countFinancialDocumentPast7Days($documentTypes);

        $past30DaysCount = $financialDocumentModel->countFinancialDocumentPast30Days($documentTypes);

        //$past90DaysCount = $financialDocumentModel->countFinancialDocumentPast90Days('cash_sales_invoice', 'credit_sales_invoice');
        $past90DaysCount = $financialDocumentModel->countFinancialDocuments($documentTypes, $startDate, $endDate);

        // Fetch the top-performing products/services        
        $topPerformingProducts = $financialDocumentModel->getTopFinancialDocumentsPerformingProducts($documentTypes,
            $startDate,
            $endDate,
        );

        // Sales invoices amount generated per region (Past 3 months)
        $quoteAmountsPerRegion = $financialDocumentModel->getFinancialDocumentsAmountsPerRegion(
            $documentTypes,
            $startDate,
            $endDate,
        );

        // Monthly comparisons of sales invoice generation (Past 3 months)       
        $monthlySalesComparison = $financialDocumentModel->getMonthlyFinancialDocumentsComparison($documentTypes,
            $startDate,
            $endDate,
        );

        // Fetch chart data for sales (last 90 days)
        $financialDocumentData = $financialDocumentModel->getChartDataByType($documentTypes, $startDate, $endDate);

        // Fetch chart data for sales  (last 90 days)
        $financialDocumentTrendByQuantity = $financialDocumentModel->getFinancialDocumentTrendByQuantityAndType($documentTypes, $startDate, $endDate);

        // Top-performing products/services by category (Past 3 months)
        $topPerformingProductsByCategory = $financialDocumentModel->getTopPerformingProductsByCategory(
            $documentTypes,
            $userSelectedCategories,
            $startDate,
            $endDate,
            $limitItemsPerCategory,
        );


        // Sales amounts distribution by category (Past 3 months)
        $salesAmountsPerCategory = $financialDocumentModel->getTopFinancialDocumentsByCategory(
            $documentTypes,
            $startDate,
            $endDate,            
        );


        // Sales amounts distribution by customer (Past 3 months)
        $salesAmountsPerCustomer = $financialDocumentModel->getFinancialDocumentsDistributionByCustomer(
            $documentTypes,
            $startDate,
            $endDate,            
        );

        

        $financialDocumentChartData = [['Date', 'Sales amount']];
        $financialDocumentTrendByQuantityChartData = [
            ['Date', 'Sales quantity'],
        ];

        foreach ($financialDocumentData as $q) {
            $financialDocumentChartData[] = [
                $q->date,
                (float) $q->grand_total_amount,
            ];
        }

        foreach ($financialDocumentTrendByQuantity as $quantity) {
            $financialDocumentTrendByQuantityChartData[] = [
                $quantity->date,
                (float) $quantity->document_count,
            ];
        }

        $view = $this->viewPrefix . 'salesreports';

        return $this->render($view, [
            'past7DaysCount' => $past7DaysCount,
            'past30DaysCount' => $past30DaysCount,
            'past90DaysCount' => $past90DaysCount,
            'past7DaysSum' => $past7DaysSum,
            'past30DaysSum' => $past30DaysSum,
            'past90DaysSum' => $past90DaysSum,
            'financialDocumentLineChartData' => json_encode(
                $financialDocumentChartData,
            ),
            'financialDocumentTrendByQuantityChartData' => json_encode(
                $financialDocumentTrendByQuantityChartData,
            ),
            'topPerformingProducts' => $topPerformingProducts,
            'quoteAmountsPerRegion' => $quoteAmountsPerRegion,
            'monthlySalesComparison' => $monthlySalesComparison,
            'topPerformingProductsByCategory' => $topPerformingProductsByCategory,
            'salesAmountsPerCategory' => $salesAmountsPerCategory,
            'salesAmountsPerCustomer' => $salesAmountsPerCustomer,
            
            'startDateDefault' => $startDate,
            'startDatePast90Days' => $startDate,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'today' => $today,
            'rangeLabel' => $rangeLabel,
            'adminLink' => $this->adminLink,
        ]);
    }
}
