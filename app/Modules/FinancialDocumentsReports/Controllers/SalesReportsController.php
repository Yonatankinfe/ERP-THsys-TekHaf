<?php

namespace App\Modules\FinancialDocumentsReports\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest; // Imported but not directly used in this snippet
use CodeIgniter\HTTP\IncomingRequest; // Imported but not directly used in this snippet
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController; // Assuming Bonfire AdminController is the base class
use CodeIgniter\I18n\Time; // Imported but not directly used in this snippet
use App\Modules\FinancialDocumentsReports\Models\FinancialDocumentsReportModel;
use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
use App\Modules\FinancialDocuments\Models\FinancialDocumentItemModel;

/**
 * Class SalesReportsController
 *
 * This controller is responsible for generating and displaying various sales-related reports
 * within the administrative area. It leverages the FinancialDocumentsReportModel and
 * FinancialDocumentModel to fetch comprehensive data on sales invoices (cash, credit, and general).
 *
 * @package App\Modules\FinancialDocumentsReports\Controllers
 * @extends Bonfire\Core\AdminController
 * @property IncomingRequest $request The current request instance.
 * @property ResponseInterface $response The current response instance.
 * @property LoggerInterface $logger The logger instance.
 */
class SalesReportsController extends AdminController
{
    /**
     * @var FinancialDocumentsReportModel|null The report model instance.
     * (Note: This property is declared but instantiated directly in the 'list' method.)
     */
    protected $reportModel;
    protected $fdModel;
    protected $fdItemModel;    

    /**
     * @var string The name of the theme used for rendering views in the admin area.
     */
    protected $theme = 'Admin';

    /**
     * @var string The base path for views specific to this module.
     */
    protected $viewPrefix = 'App\Modules\FinancialDocumentsReports\Views\\';

    /**
     * @var string The base path for models specific to this module.
     */
    protected $modelPrefix = 'App\Modules\FinancialDocumentsReports\Models\\';

    /**
     * Initializes the controller.
     *
     * This method is called by CodeIgniter's front controller before any action methods are executed.
     * It sets up the administrative link specific to sales reports.
     *
     * @param RequestInterface  $request  The incoming request object.
     * @param ResponseInterface $response The response object.
     * @param LoggerInterface   $logger   The logger instance.
     * @return void
     */
    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */

        // Sets the base URL for admin-area links related to sales reports.
        $this->fdModel = new FinancialDocumentModel();
        $this->fdItemModel = new FinancialDocumentItemModel();        
        $this->adminLink = site_url(ADMIN_AREA . '/sales-reports/');
    }

    /**
     * Displays a comprehensive list of sales-related reports.
     *
     * This method gathers various statistics and data visualizations for sales invoices,
     * including sums, counts, top-performing products, regional distribution, monthly trends,
     * category-wise sales, and customer-wise sales. It allows filtering by a custom date range
     * provided via POST request. Access is restricted to users with 'salesinvoices.list' permission.
     *
     * @return ResponseInterface|string Renders the 'salesreports' view with compiled report data,
     * or redirects with an error message if the user is not authorized.
     */
    public function list()
    {
        // Check if the current user has permission to view sales reports.
        if (!auth()->user()->can('salesinvoices.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        // Instantiate necessary models for data retrieval.
        $financialDocumentsReportModel = new FinancialDocumentsReportModel();
        $financialDocumentModel = new FinancialDocumentModel();

        // Get the current URL for potential use in the view (e.g., form action).
        $currentUrl = $this->adminLink;

        // Define default start and end dates for reports (past 3 months).
        $defaultStartDate = date('Y-m-d', strtotime('-3 months'));
        $defaultEndDate = date('Y-m-d');

        // Get start and end dates from POST data, or use defaults if not provided.
        $startDate = $this->request->getPost('start_date') ?? $defaultStartDate;
        $endDate = $this->request->getPost('end_date') ?? $defaultEndDate;

        // Determine the label for the date range based on user input.
        $rangeLabel =
            $this->request->getPost('start_date') && $this->request->getPost('end_date')
                ? lang('FinancialDocumentsReports.customRange')
                : lang('FinancialDocumentsReports.labelPast3Months');

        // Ensure end_date is not before start_date
        if (strtotime($endDate) < strtotime($startDate)) {
           $endDate = $startDate;
        }            
                

        // Define fixed date ranges for summary statistics (e.g., for comparison).
        $startDatePast90Days = date('Y-m-d', strtotime('-90 days'));
        $today = date('Y-m-d');

        // Define the types of financial documents considered as sales invoices.
        $documentTypes = ['cash_sales_invoice', 'credit_sales_invoice', 'sales_invoice'];

        // Define user-selected categories for filtering and reporting.
        $userSelectedCategories = [
            'tractors',
            'implements',
            'spareparts',
            'transport',
            'thresher',
            'tyre',
            'export',
            'other',
        ];

        // Adjust the limit for top items per category based on whether a custom date range was submitted.
        if ($this->request->getPost('start_date')) {
            $limitItemsPerCategory = 250; // Increased limit for custom range to show more data.
        } else {
            $limitItemsPerCategory = 50;  // Default limit for the past 3 months.
        }

        // Fetch summary statistics (sums and counts) for sales documents.
        $past7DaysSum = $financialDocumentModel->sumFinancialDocumentPast7Days($documentTypes);
        $past30DaysSum = $financialDocumentModel->sumFinancialDocumentPast30Days($documentTypes);
        // Note: past90DaysSum uses the dynamic $startDate and $endDate, not a fixed 90-day period.
        $past90DaysSum = $financialDocumentModel->sumFinancialDocuments($documentTypes, $startDate, $endDate);

        $past7DaysCount = $financialDocumentModel->countFinancialDocumentPast7Days($documentTypes);
        $past30DaysCount = $financialDocumentModel->countFinancialDocumentPast30Days($documentTypes);
        // Note: past90DaysCount uses the dynamic $startDate and $endDate, not a fixed 90-day period.
        $past90DaysCount = $financialDocumentModel->countFinancialDocuments($documentTypes, $startDate, $endDate);

        // Fetch top-performing products/services based on the selected date range.
        $topPerformingProducts = $financialDocumentModel->getTopFinancialDocumentsPerformingProducts(
            $documentTypes,
            $startDate,
            $endDate
        );

        // Fetch sales amounts generated per region for the selected date range.
        $salesAmountsPerRegion = $financialDocumentModel->getFinancialDocumentsAmountsPerRegion(
            $documentTypes,
            $startDate,
            $endDate
        );

        // Fetch monthly comparisons of sales invoice generation for the selected date range.
        $monthlySalesComparison = $financialDocumentModel->getMonthlyFinancialDocumentsComparison(
            $documentTypes,
            $startDate,
            $endDate
        );

        // Fetch chart data for sales amounts over the selected date range.
        $financialDocumentData = $financialDocumentModel->getChartDataByType($documentTypes, $startDate, $endDate);

        // Fetch chart data for sales quantity trend over the selected date range.
        $financialDocumentTrendByQuantity = $financialDocumentModel->getFinancialDocumentTrendByQuantityAndType($documentTypes, $startDate, $endDate);

        // Fetch top-performing products/services by category for the selected date range.
        $topPerformingProductsByCategory = $financialDocumentModel->getTopPerformingProductsByCategory(
            $documentTypes,
            $userSelectedCategories,
            $startDate,
            $endDate,
            $limitItemsPerCategory
        );

        // Fetch sales amounts distribution by category for the selected date range.
        $salesAmountsPerCategory = $financialDocumentModel->getTopFinancialDocumentsByCategory(
            $documentTypes,
            $startDate,
            $endDate
        );

        // Fetch sales amounts distribution by customer for the selected date range.
        $salesAmountsPerCustomer = $financialDocumentModel->getFinancialDocumentsDistributionByCustomer(
            $documentTypes,
            $startDate,
            $endDate
        );

        // Prepare data for Google Charts (or similar JavaScript charting libraries).
        // Initialize chart data arrays with headers.
        $financialDocumentChartData = [['Date', 'Sales amount']];
        $financialDocumentTrendByQuantityChartData = [
            ['Date', 'Sales quantity'],
        ];

        // Populate sales amount chart data.
        foreach ($financialDocumentData as $q) {
            $financialDocumentChartData[] = [
                $q->date,
                (float) $q->grand_total_amount, // Cast to float for correct charting.
            ];
        }

        // Populate sales quantity trend chart data.
        foreach ($financialDocumentTrendByQuantity as $quantity) {
            $financialDocumentTrendByQuantityChartData[] = [
                $quantity->date,
                (float) $quantity->document_count, // Cast to float for correct charting.
            ];
        }

        $clientId = 1178;
        $salesDataByCategory = $this->fdModel->getSalesByCategory($clientId);

        $db = \Config\Database::connect();
        $client = $db->table('clients')->select('title')->where('id', $clientId)->get()->getRow();

        // Define the view to be rendered.
        $view = $this->viewPrefix . 'salesreports';
        $data = [
            'past7DaysCount' => $past7DaysCount,
            'past30DaysCount' => $past30DaysCount,
            'past90DaysCount' => $past90DaysCount,
            'past7DaysSum' => $past7DaysSum,
            'past30DaysSum' => $past30DaysSum,
            'past90DaysSum' => $past90DaysSum,
            'financialDocumentLineChartData' => json_encode(
                $financialDocumentChartData
            ),
            'financialDocumentTrendByQuantityChartData' => json_encode(
                $financialDocumentTrendByQuantityChartData
            ),
            'topPerformingProducts' => $topPerformingProducts,
            'salesAmountsPerRegion' => $salesAmountsPerRegion, 
            'monthlySalesComparison' => $monthlySalesComparison,
            'topPerformingProductsByCategory' => $topPerformingProductsByCategory,
            'salesAmountsPerCategory' => $salesAmountsPerCategory,
            'salesAmountsPerCustomer' => $salesAmountsPerCustomer,
            'client' => $client,
            'salesDataByCategory' => $salesDataByCategory,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'today' => $today,
            'rangeLabel' => $rangeLabel,
            'adminLink' => $this->adminLink,
        ];
        

        // Render the view, passing all compiled report data.
        return $this->render($view, $data);
    }
}