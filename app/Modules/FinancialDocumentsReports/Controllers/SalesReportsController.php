<?php

namespace App\Modules\FinancialDocumentsReports\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use App\Modules\FinancialDocumentsReports\Services\SalesReportService;
use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;
use App\Modules\Items\Repositories\ItemCategoryRepository;

/**
 * Class SalesReportsController
 *
 * @package App\Modules\FinancialDocumentsReports\Controllers
 * @extends Bonfire\Core\AdminController
 */
class SalesReportsController extends AdminController
{
    protected $fdModel;
    protected $salesReportService;
    protected $itemCategoryRepository;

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

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        $this->fdModel = new FinancialDocumentModel();
        $this->salesReportService = new SalesReportService();
        $this->itemCategoryRepository = new ItemCategoryRepository();
        $this->adminLink = site_url(ADMIN_AREA . '/sales-reports/');
    }


    /**
     * Displays a comprehensive list of sales-related reports.
     *
     * @return ResponseInterface|string
     */
    public function list()
    {
        if (!auth()->user()->can('salesinvoices.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $currentUrl = $this->adminLink;
        $defaultStartDate = date('Y-m-d', strtotime('-3 months'));
        $defaultEndDate = date('Y-m-d');

        $startDate = $this->request->getPost('start_date') ?? $defaultStartDate;
        $endDate = $this->request->getPost('end_date') ?? $defaultEndDate;

        $rangeLabel = $this->request->getPost('start_date') && $this->request->getPost('end_date')
            ? lang('FinancialDocumentsReports.customRange')
            : lang('FinancialDocumentsReports.labelPast3Months');

        if (strtotime($endDate) < strtotime($startDate)) {
            $endDate = $startDate;
        }

        $today = date('Y-m-d');
        $documentTypes = ['cash_sales_invoice', 'credit_sales_invoice', 'sales_invoice'];

        // Set limit based on date range
        $limitItemsPerCategory = $this->request->getPost('start_date') ? 250 : 50;

        // Fetch summary statistics
        $past7DaysSum = $this->fdModel->sumFinancialDocumentPast7Days($documentTypes);
        $past30DaysSum = $this->fdModel->sumFinancialDocumentPast30Days($documentTypes);
        $past90DaysSum = $this->fdModel->sumFinancialDocuments($documentTypes, $startDate, $endDate);

        $past7DaysCount = $this->fdModel->countFinancialDocumentPast7Days($documentTypes);
        $past30DaysCount = $this->fdModel->countFinancialDocumentPast30Days($documentTypes);
        $past90DaysCount = $this->fdModel->countFinancialDocuments($documentTypes, $startDate, $endDate);

        // Fetch all reports using the service
        $topPerformingProducts = $this->fdModel->getTopFinancialDocumentsPerformingProducts(
            $documentTypes,
            $startDate,
            $endDate
        );

        $salesAmountsPerRegion = $this->fdModel->getFinancialDocumentsAmountsPerRegion(
            $documentTypes,
            $startDate,
            $endDate
        );

        $monthlySalesComparison = $this->fdModel->getMonthlyFinancialDocumentsComparison(
            $documentTypes,
            $startDate,
            $endDate
        );

        $financialDocumentData = $this->fdModel->getChartDataByType($documentTypes, $startDate, $endDate);
        $financialDocumentTrendByQuantity = $this->fdModel->getFinancialDocumentTrendByQuantityAndType(
            $documentTypes, 
            $startDate, 
            $endDate
        );

        // Get active category IDs instead of hardcoded strings
        $categoryIds = $this->itemCategoryRepository->getActiveCategoryIds();
        
        // Or get all active categories with details
        $activeCategories = $this->itemCategoryRepository->getActiveCategoriesWithStats();

        // Fetch top-performing products/services by category using category IDs
        $topPerformingProductsByCategory = $this->fdModel->getTopPerformingProductsByCategory(
            $documentTypes,
            $categoryIds,
            $startDate,
            $endDate,
            $limitItemsPerCategory
        );

        // Get detailed category data including summaries
        $detailedCategoryData = $this->salesReportService->getDetailedTopPerformingProductsByCategory(
            $documentTypes,
            $startDate,
            $endDate,
            $limitItemsPerCategory
        );

        // Get category statistics
        $categoryStatistics = $this->salesReportService->getCategorySummaryStatistics(
            $documentTypes,
            $startDate,
            $endDate
        );

        // Get all active categories
        $activeCategories = $this->itemCategoryRepository->getActiveCategoriesWithStats();
        $categoryTree = $this->itemCategoryRepository->getCategoryTree();

        // Sales per category
        $salesAmountsPerCategory = $this->fdModel->getTopFinancialDocumentsByCategory(
            $documentTypes,
            $startDate,
            $endDate
        );

        $salesAmountsPerCustomer = $this->fdModel->getFinancialDocumentsDistributionByCustomer(
            $documentTypes,
            $startDate,
            $endDate
        );

        // Prepare chart data
        $financialDocumentChartData = [['Date', 'Sales amount']];
        foreach ($financialDocumentData as $q) {
            $financialDocumentChartData[] = [
                $q->date,
                (float) $q->grand_total_amount,
            ];
        }

        $financialDocumentTrendByQuantityChartData = [['Date', 'Sales quantity']];
        foreach ($financialDocumentTrendByQuantity as $quantity) {
            $financialDocumentTrendByQuantityChartData[] = [
                $quantity->date,
                (float) $quantity->document_count,
            ];
        }

        $view = $this->viewPrefix . 'salesreports';
        $data = [
            'past7DaysCount' => $past7DaysCount,
            'past30DaysCount' => $past30DaysCount,
            'past90DaysCount' => $past90DaysCount,
            'past7DaysSum' => $past7DaysSum,
            'past30DaysSum' => $past30DaysSum,
            'past90DaysSum' => $past90DaysSum,
            'financialDocumentLineChartData' => json_encode($financialDocumentChartData),
            'financialDocumentTrendByQuantityChartData' => json_encode($financialDocumentTrendByQuantityChartData),
            'topPerformingProducts' => $topPerformingProducts,
            'salesAmountsPerRegion' => $salesAmountsPerRegion,
            'monthlySalesComparison' => $monthlySalesComparison,
            'topPerformingProductsByCategory' => $topPerformingProductsByCategory,
            'detailedCategoryData' => $detailedCategoryData,
            'categoryStatistics' => $categoryStatistics,
            'activeCategories' => $activeCategories,
            'categoryTree' => $categoryTree,
            'salesAmountsPerCategory' => $salesAmountsPerCategory,
            'salesAmountsPerCustomer' => $salesAmountsPerCustomer,
            'startDate' => $startDate,
            'endDate' => $endDate,
            'today' => $today,
            'rangeLabel' => $rangeLabel,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Get top performing products for a specific category
     * 
     * @param string $categoryName
     * @return ResponseInterface
     */
    public function getCategoryProducts($categoryName)
    {
        if (!auth()->user()->can('salesinvoices.list')) {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(403);
        }

        $documentTypes = ['cash_sales_invoice', 'credit_sales_invoice', 'sales_invoice'];
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-d', strtotime('-90 days'));
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-d');
        $page = (int) $this->request->getGet('page') ?: 1;
        $perPage = (int) $this->request->getGet('per_page') ?: 20;

        $result = $this->salesReportService->getTopProductsByCategoryPaginated(
            $documentTypes,
            $categoryName,
            $startDate,
            $endDate,
            $page,
            $perPage
        );

        return $this->response->setJSON($result);
    }

    /**
     * Get category statistics
     * 
     * @return ResponseInterface
     */
    public function getCategoryStatistics()
    {
        if (!auth()->user()->can('salesinvoices.list')) {
            return $this->response->setJSON(['error' => 'Unauthorized'])->setStatusCode(403);
        }

        $documentTypes = ['cash_sales_invoice', 'credit_sales_invoice', 'sales_invoice'];
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-d', strtotime('-90 days'));
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-d');

        $statistics = $this->salesReportService->getCategorySummaryStatistics(
            $documentTypes,
            $startDate,
            $endDate
        );

        return $this->response->setJSON($statistics);
    }
}