<?php

namespace App\Modules\InventoryReports\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest; // Although imported, not directly used in this snippet's logic
use CodeIgniter\HTTP\IncomingRequest; // Although imported, not directly used in this snippet's logic
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController; // Assuming Bonfire AdminController is the base
use CodeIgniter\I18n\Time; // Although imported, not directly used in this snippet's logic
use CodeIgniter\API\ResponseTrait; // Import ResponseTrait for setJSON method

use App\Modules\Items\Models\ItemModel;
use App\Modules\InventoryTransactions\Models\InventoryTransactionsModel;
use App\Modules\InventoryReports\Models\InventoryReportsModel;


/**
 * Class MaintenanceReportController
 *
 * This controller handles the generation and display of various reports related to sales quotes.
 * It extends Bonfire's AdminController for administrative functionalities and permissions.
 *
 * @package App\Modules\MaintenanceReportController\Controllers
 */
class InventoryReportsController extends AdminController
{
    /**
     * @var InventoryReportsModel|null The report model instance.
     * (Note: This property is declared but not initialized in __construct or initController,
     * instead, it's instantiated directly in the 'list' method. This might be a stylistic choice.)
     */
    protected $inventoryReportsModel;
    protected $itemModel;
    protected $inventoryTransactionModel;
    protected $helpers = ['form', 'url']; // Ensure 'url' helper is loaded if not already


    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\InventoryReports\Views\\';
    protected $modelPrefix = 'App\Modules\InventoryReports\Models\\';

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

        $this->itemModel = new ItemModel();
        $this->inventoryTransactionModel = new InventoryTransactionsModel();
        $this->inventoryReportsModel = model($this->modelPrefix . 'InventoryReportsModel');

        $this->adminLink = site_url(ADMIN_AREA . '/reports/inventory/');
    }





    /**
     * Displays a comprehensive list of quote-related reports.
     *
     * This method fetches various data points and statistics for sales quotes,
     * including sums, counts, top-performing products, regional amounts, monthly comparisons,
     * user-generated reports, and customer segmentation. It also prepares data for charts.
     * Access is restricted to users with 'maintenancereport.list' permission.
     *
     * @return ResponseInterface|string Renders the 'maintenancereport' view with compiled report data,
     * or redirects with an error message if the user is not authorized.
     */
    public function list()
    {
        // Check if the current user has permission to view quote reports.
        if (!auth()->user()->can('inventoryreport.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }


        //$inventoryReportsModel = model($this->modelPrefix . 'InventoryReportsModel');
       
       // --- Date Range Handling (already in your snippet, good to reuse) ---
       
        $defaultStartDate = Time::now()->subMonths(3)->toDateString(); // YYYY-MM-DD, 3 months ago
        $defaultEndDate   = Time::now()->toDateString(); // YYYY-MM-DD

        $today = Time::now()->toDateString();

        $startDate = $this->request->getGet('start_date') ?? $defaultStartDate;
        $endDate   = $this->request->getGet('end_date')   ?? $defaultEndDate;

        // Ensure end_date is not before start_date
        if (strtotime($endDate) < strtotime($startDate)) {
           $endDate = $startDate;
        }

        $rangeLabel = $this->getRangeLabel($startDate, $endDate);


        // --- Data Fetching (Using the InventoryReportsModel) ---
        // For line charts, we'll fetch data for the chart directly.
        // The HTMX requests will target specific methods in the controller that call the model.

        // Example for summary statistics (though you marked them 0, this is where you'd call model methods)
        // $past7DaysSum  = $inventoryReportsModel->getInventorySummaryValue(Time::now()->subDays(7)->toDateString(), $defaultEndDate);
        // $past30DaysSum = $inventoryReportsModel->getInventorySummaryValue(Time::now()->subDays(30)->toDateString(), $defaultEndDate);
        // $past90DaysSum = $inventoryReportsModel->getInventorySummaryValue(Time::now()->subDays(90)->toDateString(), $defaultEndDate);
        // ... and counts if needed. 

       
        // Define the view to render
        $view = $this->viewPrefix . 'list';


        // Check if this is an HTMX request
    if ($this->request->getHeaderLine('HX-Request') === 'true') {

        $view = $this->viewPrefix . '_list';
                return $this->render($view, [
            'startDate' => $startDate,
            'endDate'   => $endDate,
            'today'     => $today,
            'rangeLabel' => $rangeLabel,
            'adminLink' => $this->adminLink, 
        ]);
    }



        // Render the view with all collected report data
        return $this->render($view, [
            
            'startDate' => $startDate,
            'endDate'   => $endDate,
            'today'     => $today,
            'rangeLabel' => $rangeLabel,
            'adminLink' => $this->adminLink, 
        ]);
    }


/**
     * This method is only for HTMX requests. It fetches data and returns
     * ONLY the partial view for the report table.
     */
    public function renderReportPartial()
    {

        $defaultStartDate = Time::now()->subMonths(3)->toDateString(); // YYYY-MM-DD, 3 months ago
        $defaultEndDate   = Time::now()->toDateString(); // YYYY-MM-DD

        $today = Time::now()->toDateString();

        $startDate = $this->request->getGet('start_date') ?? $defaultStartDate;
        $endDate   = $this->request->getGet('end_date')   ?? $defaultEndDate;

        // Ensure end_date is not before start_date
        if (strtotime($endDate) < strtotime($startDate)) {
           $endDate = $startDate;
        }

        $rangeLabel = $this->getRangeLabel($startDate, $endDate);


        $view = $this->viewPrefix . '_report_partial';

        // Fetch your report data here based on the dates
        // $reportData = $this->inventoryReportsModel->getReportData($startDate, $endDate);

            return $this->render($view, [
            // Pass any fixed summary data if you calculate it here
            // 'past7DaysCount' => $past7DaysCount,
            // 'past30DaysCount' => $past30DaysCount,
            // 'past90DaysCount' => $past90DaysCount,
            // 'past7DaysSum' => $past7DaysSum,
            // 'past30DaysSum' => $past30DaysSum,
            // 'past90DaysSum' => $past90DaysSum,

            'startDate' => $startDate,
            'endDate'   => $endDate,
            'today'     => $today,
            'rangeLabel' => $rangeLabel,
            'adminLink' => $this->adminLink, 
        ]);

        // Render just the partial view
        //return view('App\Modules\InventoryReports\Views\_report_partial'); // Pass your data here
    }




    private function getRangeLabel(string $startDate, string $endDate): string
    {
        $start = Time::parse($startDate);
        $end   = Time::parse($endDate);

        if ($start->toDateString() == Time::now()->subMonths(3)->toDateString() && $end->toDateString() == Time::now()->toDateString()) {
            return 'Past 3 months';
        } elseif ($start->toDateString() == Time::now()->subMonths(6)->toDateString() && $end->toDateString() == Time::now()->toDateString()) {
            return 'Past 6 months';
        } elseif ($start->toDateString() == Time::now()->subYears(1)->toDateString() && $end->toDateString() == Time::now()->toDateString()) {
            return 'Past year';
        } else {
            //return $start->format('M d, Y') . ' - ' . $end->format('M d, Y');
            return 'Custom range';
        }
    }


    /**
     * HTMX endpoint to get data for Inventory Value Trend Line Chart.
     * This method is public so HTMX can access it.
     */
    public function getInventoryValueTrendChartData()
    {
        // Get the date range from query parameters, or use a default if not provided
        $startDate = $this->request->getGet('start_date') ?? Time::now()->subMonths(3)->toDateString();
        $endDate   = $this->request->getGet('end_date')   ?? Time::now()->toDateString();

        $chartData = $this->inventoryReportsModel->getInventoryValueTrend($startDate, $endDate);

        return $this->response->setJSON($chartData);
    }

    /**
     * HTMX endpoint to get data for Stock Quantity Trend by Category Line Chart.
     * Returns JSON data.
     */
    public function getStockQuantityTrendChartDataByCategory()
    {
        $startDate = $this->request->getGet('start_date') ?? Time::now()->subMonths(3)->toDateString();
        $endDate   = $this->request->getGet('end_date')   ?? Time::now()->toDateString();

        $chartData = $this->inventoryReportsModel->getStockQuantityTrendByCategory($startDate, $endDate);

        return $this->response->setJSON($chartData);
    }


    // Fetch data for Current Stock Quantity by Category Chart
    public function getCurrentStockByCategoryChartData()
    {
        $chartData = $this->inventoryReportsModel->getCurrentStockQuantityByCategory();
        return $this->response->setJSON($chartData);
    }


    // Fetch data for Top 10 Most Sold/Quantity Out Items Chart
    public function getTop10ItemsByQuantityOutChartData()
    {
        // Use query parameters or default to past 3 months
        $startDate = $this->request->getGet('start_date') ?: Time::now()->subMonths(3)->toDateString();
        $endDate   = $this->request->getGet('end_date') ?: Time::now()->toDateString();
        
        $chartData = $this->inventoryReportsModel->getTop10ItemsByQuantityOut($startDate, $endDate);
        return $this->response->setJSON($chartData);
    }


    // Fetch data for Low Stock Items Count by Category Chart
    public function getLowStockItemsByCategoryChartData()
    {
        $chartData = $this->inventoryReportsModel->getLowStockItemsByCategory();
        return $this->response->setJSON($chartData);
    }

    // Fetch data for Inventory Value Distribution by Category Chart
    public function getInventoryValueDistributionByCategoryChartData()
    {
        $chartData = $this->inventoryReportsModel->getInventoryValueDistributionByCategory();
        return $this->response->setJSON($chartData);
    }   


    // NEW METHOD: Fetch data for Transaction Count Distribution by Category Chart
    public function getTransactionCountDistributionByCategoryChartData()
    {
        // Use query parameters or default to past 3 months
        $startDate = $this->request->getGet('start_date') ?: Time::now()->subMonths(3)->toDateString();
        $endDate   = $this->request->getGet('end_date') ?: Time::now()->toDateString();
        
        $chartData = $this->inventoryReportsModel->getTransactionCountDistributionByCategory($startDate, $endDate);
        return $this->response->setJSON($chartData);
    }     


    /**
     * Example HTMX endpoint for a table report.
     * Returns rendered HTML.
     */
    public function getCurrentStockTableData()
    {
        $stockList = $this->inventoryReportsModel->getCurrentStockDetailList();
        $view = $this->viewPrefix . '_stock_table_partial';

        return $this->render($view, [
            'stockList' => $stockList,            
        ]);


        //return view('InventoryReports/partials/current_stock_table', $data);
    }   


 /**
     * Displays the Low Stock / Reorder Point Items List page.
     */
    public function lowStockList()
    {

        $defaultStartDate = Time::now()->subMonths(3)->toDateString(); // YYYY-MM-DD, 3 months ago
        $defaultEndDate   = Time::now()->toDateString(); // YYYY-MM-DD

        $today = Time::now()->toDateString();

        $startDate = $this->request->getGet('start_date') ?? $defaultStartDate;
        $endDate   = $this->request->getGet('end_date')   ?? $defaultEndDate;

        // Ensure end_date is not before start_date
        if (strtotime($endDate) < strtotime($startDate)) {
           $endDate = $startDate;
        }

        $rangeLabel = $this->getRangeLabel($startDate, $endDate);



        $data = [
            'head' => 'Low stock / reorder point items',
            'tabTitle' => 'Low stock report',
        ];

        $head = $data['head'];
        $tabTitle = $data['tabTitle'];

        $view = $this->viewPrefix . 'low_stock_list';

        // The initial page load might not have the table data directly
        // We will load the table data via HTMX on page load using getLowStockTableData
        return $this->render($view, [
            'head' => $head,
            'tabTitle' => $tabTitle,
            'startDate' => $startDate,
            'endDate'   => $endDate,
            'today'     => $today,
            'rangeLabel' => $rangeLabel,
            'adminLink' => $this->adminLink,
        ]);
    }


    /**
     * Fetches Low Stock / Reorder Point Items data for the DataTables.
     * This method is called by HTMX.
     */
    public function getLowStockTableData()
    {


        // Adjust column names if they are different in your 'items' table
        $lowStockItems = $this->itemModel->select('
                title as item_name,
                code as sku_code,
                current_quantity,
                reorder_quantity,
                (reorder_quantity - current_quantity) as difference,
                category_type as product_category,
                weighted_average_cost
            ')
            ->where('current_quantity < reorder_quantity')
            ->findAll();

        

        $view = $this->viewPrefix . '_low_stock_table_partial';

        return $this->render($view, [
            'lowStockItems' => $lowStockItems,            
        ]);
    }



    /**
     * Displays the Slow-moving / Idle stock detail list page.
     */
    public function slowMovingList()
    {

        $defaultStartDate = Time::now()->subMonths(3)->toDateString(); // YYYY-MM-DD, 3 months ago
        $defaultEndDate   = Time::now()->toDateString(); // YYYY-MM-DD

        $today = Time::now()->toDateString();

        $startDate = $this->request->getGet('start_date') ?? $defaultStartDate;
        $endDate   = $this->request->getGet('end_date')   ?? $defaultEndDate;

        // Ensure end_date is not before start_date
        if (strtotime($endDate) < strtotime($startDate)) {
           $endDate = $startDate;
        }

        $rangeLabel = $this->getRangeLabel($startDate, $endDate);


        $data = [
            'head' => 'Slow-moving / idle stock detail list - in 90 days',
            'tabTitle' => 'Slow-moving stock report',
        ];
        

        $head = $data['head'];
        $tabTitle = $data['tabTitle'];

        $view = $this->viewPrefix . 'slow_moving_list';

         return $this->render($view, [
            'head' => $head,
            'tabTitle' => $tabTitle,
            'startDate' => $startDate,
            'endDate'   => $endDate,
            'today'     => $today,
            'rangeLabel' => $rangeLabel,
            'adminLink' => $this->adminLink,
        ]);

    }


    /**
     * Fetches Slow-moving / Idle stock detail data for the DataTables.
     * This method will now return JSON data.
     */
    public function getSlowMovingTableData()
    {
        $slowMovingItems = $this->itemModel->getSlowMovingItems(90); // Fetch data from your model

        $dataSet = [];
        foreach ($slowMovingItems as $item) {
            // Map the object properties to an ordered array for DataTables
            $dataSet[] = [
                esc(mb_strtoupper($item->item_name)),
                esc(mb_strtoupper($item->sku_code)),
                esc(mb_strtoupper($item->product_category)),
                esc($item->current_quantity),                
                esc(number_format($item->unit_cost, 2)),
                esc(number_format($item->total_value, 2)),
                $item->last_sale_date ? esc(date('Y-m-d', strtotime($item->last_sale_date))) : 'Never sold',
                $item->days_since_last_sale !== null ? esc($item->days_since_last_sale) : 'N/A (Never sold)'
            ];
        }

        // Return data in JSON format that DataTables expects
        return $this->response->setJSON(['data' => $dataSet]);
        
    }


/**
     * Displays the Inventory Transaction History (Detailed) page.
     */
    public function transactionHistoryList()
    {

        $defaultStartDate = Time::now()->subMonths(3)->toDateString(); // YYYY-MM-DD, 3 months ago
        $defaultEndDate   = Time::now()->toDateString(); // YYYY-MM-DD

        $today = Time::now()->toDateString();

        $startDate = $this->request->getGet('start_date') ?? $defaultStartDate;
        $endDate   = $this->request->getGet('end_date')   ?? $defaultEndDate;

        // Ensure end_date is not before start_date
        if (strtotime($endDate) < strtotime($startDate)) {
           $endDate = $startDate;
        }

        $rangeLabel = $this->getRangeLabel($startDate, $endDate);        
        $data = [
            'head' => 'Inventory transaction history (Detailed)',
            'tabTitle' => 'Transaction history report',
            'transactionTypes' => $this->inventoryTransactionModel->getDistinctTransactionTypes()
            ];

        $head = $data['head'];
        $tabTitle = $data['tabTitle'];        
        $transactionTypes = $data['transactionTypes']; 

        $view = $this->viewPrefix . 'transaction_history_list';
        //return view($view, $data);

        return $this->render($view, [
            'head' => $head,
            'tabTitle' => $tabTitle,
            'transactionTypes' => $transactionTypes,
            'today' => $today,
           'adminLink' => $this->adminLink,
        ]);        

    }

    /**
     * Fetches Inventory Transaction History data for DataTables.
     * Returns JSON data.
     */
    public function getTransactionHistoryTableData()
    {
        $request = service('request');

        // Collect filters from DataTables or custom form
        $filters = [
            'start_date' => $request->getGet('start_date'),
            'end_date' => $request->getGet('end_date'),
            'transaction_type' => $request->getGet('transaction_type'),
            'item_search' => $request->getGet('item_search'),
        ];

        $historyRecords = $this->inventoryTransactionModel->getTransactionHistory($filters);

        $dataSet = [];
        foreach ($historyRecords as $record) {
            $dataSet[] = [
                esc($record->transaction_id),
                esc(date('Y-m-d', strtotime($record->transaction_date))), // Format date nicely
                esc(mb_strtoupper($record->item_name)),
                esc($record->sku_code),
                esc(standardize_name($record->transaction_type)),
                esc($record->quantity),
                esc($record->reference),
                esc($record->remarks),
                esc($record->current_item_stock),
                esc(number_format($record->transaction_value, 2))
            ];
        }

        return $this->response->setJSON(['data' => $dataSet]);
    }    

}