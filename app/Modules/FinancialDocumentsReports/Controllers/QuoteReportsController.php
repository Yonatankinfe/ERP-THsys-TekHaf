<?php

namespace App\Modules\FinancialDocumentsReports\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest; // Although imported, not directly used in this snippet's logic
use CodeIgniter\HTTP\IncomingRequest; // Although imported, not directly used in this snippet's logic
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController; // Assuming Bonfire AdminController is the base
use CodeIgniter\I18n\Time; // Although imported, not directly used in this snippet's logic
use App\Modules\FinancialDocumentsReports\Models\FinancialDocumentsReportModel;
use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;

/**
 * Class QuoteReportsController
 *
 * This controller handles the generation and display of various reports related to sales quotes.
 * It extends Bonfire's AdminController for administrative functionalities and permissions.
 *
 * @package App\Modules\FinancialDocumentsReports\Controllers
 */
class QuoteReportsController extends AdminController
{
    /**
     * @var FinancialDocumentsReportModel|null The report model instance.
     * (Note: This property is declared but not initialized in __construct or initController,
     * instead, it's instantiated directly in the 'list' method. This might be a stylistic choice.)
     */
    protected $reportModel;

    /**
     * @var string The name of the theme to be used for rendering views.
     */
    protected $theme = 'Admin';

    /**
     * @var string The prefix for view paths, directing to the module's views.
     */
    protected $viewPrefix = 'App\Modules\FinancialDocumentsReports\Views\\';

    /**
     * @var string The prefix for model paths, directing to the module's models.
     */
    protected $modelPrefix = 'App\Modules\FinancialDocumentsReports\Models\\';

    /**
     * Initializes the controller.
     *
     * This method is called by CodeIgniter's front controller before any action methods are executed.
     * It sets up the admin link specific to quote reports.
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
        // Sets the base URL for admin-area links related to proforma reports.
        $this->adminLink = site_url(ADMIN_AREA . '/proforma-reports/');
    }

    /**
     * Displays a comprehensive list of quote-related reports.
     *
     * This method fetches various data points and statistics for sales quotes,
     * including sums, counts, top-performing products, regional amounts, monthly comparisons,
     * user-generated reports, and customer segmentation. It also prepares data for charts.
     * Access is restricted to users with 'quotereports.list' permission.
     *
     * @return ResponseInterface|string Renders the 'quotereports' view with compiled report data,
     * or redirects with an error message if the user is not authorized.
     */
    public function list()
    {
        // Check if the current user has permission to view quote reports.
        if (!auth()->user()->can('quotereports.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        // Instantiate necessary models
        $financialDocumentsReportModel = new FinancialDocumentsReportModel();
        $financialDocumentModel = new FinancialDocumentModel();

        // Determine start and end dates for reports. Defaults to last 90 days.
        $startDate =
            $this->request->getGet('start_date') ??
            date('Y-m-d', strtotime('-90 days'));
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-d');

        // Define fixed date ranges for summary statistics
        $startDatePast90Days = date('Y-m-d', strtotime('-90 days'));
        $today = date('Y-m-d');


        // Default to past 3 months if no dates are provided
        $defaultEndDate = date('Y-m-d');
        $defaultStartDate = date('Y-m-d', strtotime('-3 months'));

        // Get posted dates or use defaults
        $startDate = $this->request->getPost('start_date') ?? $defaultStartDate;
        $endDate = $this->request->getPost('end_date') ?? $defaultEndDate;

        // Determine the label based on whether the form was submitted
        $rangeLabel = $this->request->getPost('start_date') && $this->request->getPost('end_date')
            ? lang('FinancialDocumentsReports.customRange')
            : lang('FinancialDocumentsReports.labelPast3Months');


        // Ensure end_date is not before start_date
        if (strtotime($endDate) < strtotime($startDate)) {
           $endDate = $startDate;
        }            



        // Define document types and user-selected categories for filtering
        $documentTypes = ['quote']; // Specific document type for this controller
        $userSelectedCategories = [
            'tractors',
            'implements',
            'spareparts',
            'transport',
            'thresher',
            'tyre',
        ]; // Example categories for filtering products

        $limitItemsPerCategory = 5; // Number of top items to retrieve per category

        // Fetch summary statistics for quotes for different past periods
        $past7DaysSum = $financialDocumentModel->sumFinancialDocumentPast7Days(
            'quote'
        );
        $past30DaysSum = $financialDocumentModel->sumFinancialDocumentPast30Days(
            'quote'
        );
        $past90DaysSum = $financialDocumentModel->sumFinancialDocuments(
            $documentTypes, 
            $startDate, 
            $endDate
        );

        $past7DaysCount = $financialDocumentModel->countFinancialDocumentPast7Days(
            'quote'
        );
        $past30DaysCount = $financialDocumentModel->countFinancialDocumentPast30Days(
            'quote'
        );
       
        $past90DaysCount = $financialDocumentModel->countFinancialDocuments(
            $documentTypes, 
            $startDate, 
            $endDate
        );

        // Fetch more detailed report data
        $topPerformingProducts = $financialDocumentModel->getTopFinancialDocumentsPerformingProducts(
            $documentTypes,
            $startDate,
            $endDate
        );

        // Quote amounts generated per region for the selected date range
        $quoteAmountsPerRegion = $financialDocumentModel->getQuoteAmountsPerRegion(
            $startDate,
            $endDate
        );

        // Monthly comparisons of quote generation for the selected date range
        $monthlyProformaComparison = $financialDocumentModel->getMonthlyFinancialDocumentsComparison(
            $documentTypes,
            $startDate,
            $endDate
        );

        // Quotes generated by each user for the selected date range
        $proformaInvoicesByUser = $financialDocumentModel->getProformaInvoicesByUser(
            $startDate,
            $endDate
        );

        // Chart data for quote amounts over the last 90 days
        $financialDocumentData = $financialDocumentModel->getChartDataByType($documentTypes, $startDate, $endDate);

        // Chart data for quote quantity trend over the last 90 days
        $financialDocumentTrendByQuantity = $financialDocumentModel->getFinancialDocumentTrendByQuantityAndType($documentTypes, $startDate, $endDate);

        // Top-performing products/services filtered by specified document types and categories
        $topPerformingProductsByCategory = $financialDocumentModel->getTopPerformingProductsByCategory(
            $documentTypes,
            $userSelectedCategories,
            $startDate,
            $endDate,
            $limitItemsPerCategory
        );

        // Customer segmentation report for quotes within the selected date range
        $customerSegmentationForQuotes = $financialDocumentModel->getCustomerSegmentationForQuotes(
            $startDate,
            $endDate
        );

        // Prepare data for Google Charts (assuming these are for Google Charts format)
        // Initialize chart data arrays with headers
        $financialDocumentChartData = [['Date', 'Proforma amount']];
        $financialDocumentTrendByQuantityChartData = [
            ['Date', 'Proforma quantity'],
        ];

        // Populate financial document amount chart data
        foreach ($financialDocumentData as $q) {
            $financialDocumentChartData[] = [
                $q->date,
                (float) $q->grand_total_amount, // Ensure amount is a float for charting
            ];
        }

        // Populate financial document quantity trend chart data
        foreach ($financialDocumentTrendByQuantity as $quantity) {
            $financialDocumentTrendByQuantityChartData[] = [
                $quantity->date,
                (float) $quantity->document_count, // Ensure count is a float for charting
            ];
        }

        // Define the view to render
        $view = $this->viewPrefix . 'quotereports';

        // Render the view with all collected report data
        return $this->render($view, [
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
            'quoteAmountsPerRegion' => $quoteAmountsPerRegion,
            'monthlyProformaComparison' => $monthlyProformaComparison,
            'proformaInvoicesByUser' => $proformaInvoicesByUser,
            'topPerformingProductsByCategory' => $topPerformingProductsByCategory,
            'customerSegmentationForQuotes' => $customerSegmentationForQuotes,
            'startDate' => $startDate, // The active start date for filtered reports
            'endDate' => $endDate,     // The active end date for filtered reports
            'today' => $today,         // Today's date
            'rangeLabel' => $rangeLabel,
            'adminLink' => $this->adminLink, // Admin area link for this section
        ]);
    }


    
}