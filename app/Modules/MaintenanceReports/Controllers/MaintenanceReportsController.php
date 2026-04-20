<?php

namespace App\Modules\MaintenanceReports\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest; // Although imported, not directly used in this snippet's logic
use CodeIgniter\HTTP\IncomingRequest; // Although imported, not directly used in this snippet's logic
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use CodeIgniter\API\ResponseTrait;

use Bonfire\Core\AdminController; // Assuming Bonfire AdminController is the base
use CodeIgniter\I18n\Time; // Although imported, not directly used in this snippet's logic
use App\Modules\MaintenanceReports\Models\MaintenanceReportsModel;
use App\Modules\Maintenance\Models\MaintenanceRequestModel;


/**
 * Class MaintenanceReportController
 *
 * This controller handles the generation and display of various reports related to sales quotes.
 * It extends Bonfire's AdminController for administrative functionalities and permissions.
 *
 * @package App\Modules\MaintenanceReportController\Controllers
 */
class MaintenanceReportsController extends AdminController
{
    /**
     * @var MaintenanceReportModel|null The report model instance.
     * (Note: This property is declared but not initialized in __construct or initController,
     * instead, it's instantiated directly in the 'list' method. This might be a stylistic choice.)
     */
    
    use ResponseTrait;

    protected $reportModel;

    protected $maintenanceReportModel;
    protected $maintenanceRequestModel;

    /**
     * @var string The name of the theme to be used for rendering views.
     */
    protected $theme = 'Admin';

    /**
     * @var string The prefix for view paths, directing to the module's views.
     */
    protected $viewPrefix = 'App\Modules\MaintenanceReports\Views\\';

    /**
     * @var string The prefix for model paths, directing to the module's models.
     */
    protected $modelPrefix = 'App\Modules\MaintenanceReports\Models\\';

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
        
        $this->maintenanceReportModel = new MaintenanceReportsModel();
        $this->maintenanceRequestModel = new maintenanceRequestModel();
        $this->adminLink = site_url(ADMIN_AREA . '/maintenance/reports/');
        $this->adminLink = site_url(ADMIN_AREA . '/maintenance/reports/');
        helper('form');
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
        if (!auth()->user()->can('maintenancereport.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }


        $maintenanceReportsModel = model($this->modelPrefix . 'MaintenanceReportsModel');
       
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
        $startDate = $this->request->getGet('start_date') ?? $defaultStartDate;
        $endDate = $this->request->getGet('end_date') ?? $defaultEndDate;

        // Determine the label based on whether the form was submitted
        $rangeLabel = $this->request->getGet('start_date') && $this->request->getGet('end_date')
            ? lang('MaintenanceReports.customRange')
            : lang('MaintenanceReports.labelPast3Months');


        // This line correctly captures 'all' or specific status
        $statusFilter = $this->request->getGet('status') ?? 'all';

        // Ensure end_date is not before start_date
        if (strtotime($endDate) < strtotime($startDate)) {
           $endDate = $startDate;
        }      

        // Fetch summary statistics for maintenance for different past periods
        $approvalStatusTypesAll = ['draft','requested','in_progress','ready_for_inspection','rework_required','completed'];
        $approvalStatusTypesCompleted = ['completed'];

        $past7DaysSum = 0;
        $past30DaysSum = 0;
        $past90DaysSum = 0;
        
        $past7DaysCount = $this->maintenanceRequestModel->countMaintenanceRequestsPast7Days();
        $past30DaysCount = $this->maintenanceRequestModel->countMaintenanceRequestsPast30Days();

        $past90DaysCountAllStatus = $this->maintenanceRequestModel->countMaintenanceRequestsCustomRange($approvalStatusTypesAll, $startDate, $endDate);
        $past90DaysCountCompletedStatus = $this->maintenanceRequestModel->countMaintenanceRequestsCustomRange($approvalStatusTypesCompleted, $startDate, $endDate);

        // numberOfMaintenanceRequestsOverTime
        $numberOfMaintenanceRequestsOverTimeTitle = lang('MaintenanceReports.numberOfMaintenanceRequestsOverTime');
        $numberOfMaintenanceRequestsOverTimeSubtitle = 'By request date (Status: ' . ucfirst(str_replace('_', ' ', $statusFilter)) . ')';
        $monthlyMaintenanceCosts = $maintenanceReportsModel->getMonthlyMaintenanceCosts($startDate, $endDate);

        // --- Prepare data for Google Charts ---
        // Google Charts expects an array like:
        $maintenanceCostsOverTimeChartData = [[lang('MaintenanceReports.month'), lang('MaintenanceReports.totalCost')]];
        foreach ($monthlyMaintenanceCosts as $monthlyCostsRow) {
            $maintenanceCostsOverTimeChartData[] = [$monthlyCostsRow['month'], (float)$monthlyCostsRow['total_cost']];
        }
        $maintenanceCostsOverTimeChartData = json_encode($maintenanceCostsOverTimeChartData);

        // Number of maintenance requests over time line charts data
        $monthlyRequestCounts = $maintenanceReportsModel->getMonthlyMaintenanceRequestCounts($startDate, $endDate, $statusFilter);        

        $numberOfMaintenanceRequestsOverTimeData = [[lang('MaintenanceReports.month'), lang('MaintenanceReports.numberOfRequests')]];

        // --- Prepare data for Google Charts ---
        // Google Charts expects an array like:
        foreach ($monthlyRequestCounts as $monthlyRequestCountsRow) {
            $numberOfMaintenanceRequestsOverTimeData[] = [$monthlyRequestCountsRow['month'], (int)$monthlyRequestCountsRow['request_count']];
        }
        $numberOfMaintenanceRequestsOverTimeData = json_encode($numberOfMaintenanceRequestsOverTimeData);        

        // vehicleDowntimeHoursOverTime
        $vehicleDowntimeHoursOverTimeTitle = lang('MaintenanceReports.vehicleDowntimeHoursOverTime');
        $vehicleDowntimeHoursOverTimeSubtitle = lang('MaintenanceReports.totalHoursVehiclesWereUnavailableDueToMaintenance');

        $monthlyDowntimeHours = $maintenanceReportsModel->getMonthlyVehicleDowntimeHours($startDate, $endDate);
        // Prepare data for Google Charts
        $vehicleDowntimeHoursOverTimeChartData = [[lang('MaintenanceReports.month'), lang('MaintenanceReports.totalActualDowntimeHours')]];

        foreach ($monthlyDowntimeHours as &$monthlyDowntimeHoursRow) {

            $vehicleDowntimeHoursOverTimeChartData[] = [$monthlyDowntimeHoursRow['month'], (float)$monthlyDowntimeHoursRow['total_downtime_hours']];                    
        }

        $vehicleDowntimeHoursOverTimeChartData = json_encode($vehicleDowntimeHoursOverTimeChartData);

      
        // 2. Prepare Chart Header
        $chartData = [[lang('MaintenanceReports.month'), lang('MaintenanceReports.totalActualDowntimeHours')]];

        // 3. Enrich the data with Capacity and Percentage
        foreach ($monthlyDowntimeHours as &$row) {
            // Calculate theoretical capacity for this specific month
            $totalPossible = $maintenanceReportsModel->getFleetCapacityHours($row['month']);
            
            $row['total_capacity_hours'] = $totalPossible;
            $row['fleet_size'] = 40; // Total power vehicles
            
            // Calculate Downtime %
            if ($totalPossible > 0) {
                $row['downtime_percentage'] = round(($row['total_downtime_hours'] / $totalPossible) * 100, 2);
            } else {
                $row['downtime_percentage'] = 0;
            }

            // Add to Google Charts array
            $chartData[] = [$row['month'], (float)$row['total_downtime_hours']];
        }


        // Top 5 vehicles by maintenance cost (top5VehiclesByMaintenanceCost)
        $top5VehiclesByMaintenanceCostData = $maintenanceReportsModel->getTopVehiclesByMaintenanceCost($startDate, $endDate, 5);

        // Prepare data for Google Column Chart
        $top5VehiclesByMaintenanceCostChartData = [[lang('MaintenanceReports.vehicle'), lang('MaintenanceReports.maintenanceCost')]];
        foreach ($top5VehiclesByMaintenanceCostData as $top5VehiclesByMaintenanceCostDataRow) {
            $vehicleName = $top5VehiclesByMaintenanceCostDataRow['year'] . ' ' . $top5VehiclesByMaintenanceCostDataRow['brand'] . ' (' . $top5VehiclesByMaintenanceCostDataRow['plate_number'] . ')';
            $top5VehiclesByMaintenanceCostChartData[] = [$vehicleName, (float)$top5VehiclesByMaintenanceCostDataRow['total_maintenance_cost']];
        }
        $top5VehiclesByMaintenanceCostChartData = json_encode($top5VehiclesByMaintenanceCostChartData);    

        
        // Top 5 mechanics by completed requests
        $top5MechanicsByCompletedRequestsTitle = lang('MaintenanceReports.top5MechanicsByCompletedRequests');
        $topMechanics = $maintenanceReportsModel->getTopMechanicsByCompletedRequests($startDate, $endDate, 5);

        // Google Charts expects an array
        $top5MechanicsByCompletedRequestsChartData = [[lang('MaintenanceReports.mechanic'), lang('MaintenanceReports.completedRequests')]];
        foreach ($topMechanics as $topMechanicsRow) {
            $top5MechanicsByCompletedRequestsChartData[] = [$topMechanicsRow['mechanic_name'], (int)$topMechanicsRow['completed_requests_count']];
        }
        $top5MechanicsByCompletedRequestsChartData = json_encode($top5MechanicsByCompletedRequestsChartData);

        // Maintenance Status Distribution
        $maintenanceStatusDistributionTitle = lang('MaintenanceReports.maintenanceStatusDistribution');
        $statusDistributionData = $maintenanceReportsModel->getMaintenanceStatusDistribution($startDate, $endDate);

        // Prepare data for Google Column Chart
        // Google Charts expects: [['Status', 'Number of Requests'], ['Requested', 10], ['In Progress', 5], ...]
        $maintenanceStatusDistributionChartData = [[lang('MaintenanceReports.status'), lang('MaintenanceReports.numberOfRequests')]];
        foreach ($statusDistributionData as $statusDistributionDataRow) {
            // Make status labels user-friendly (e.g., "in_progress" to "In Progress")
            $friendlyStatus = ucwords(str_replace('_', ' ', $statusDistributionDataRow['status']));
            $maintenanceStatusDistributionChartData[] = [$friendlyStatus, (int)$statusDistributionDataRow['request_count']];
        }
        
        $maintenanceStatusDistributionChartData = json_encode($maintenanceStatusDistributionChartData);   


        // Maintenance cost distribution by mechanic
        $maintenanceCostDistributionByMechanicTitle = lang('MaintenanceReports.maintenanceCostDistributionByMechanic');
        $costDistribution = $maintenanceReportsModel->getMaintenanceCostDistributionByMechanic($startDate, $endDate);
        $mechanicCostData = $costDistribution;

        // Prepare data for Google Pie Chart
        // Google Charts expects an array like: [['Mechanic', 'Total Cost'], ['John Doe', 15000], ['Jane Smith', 10000], ...]
        $maintenanceCostDistributionByMechanicChartData = [['Mechanic', lang('MaintenanceReports.totalCost')]];
        if (!empty($mechanicCostData)) { // Only add data if there are results
            foreach ($mechanicCostData as $mechanicCostDataRow) {
                $mechanicName = ucwords(strtolower($mechanicCostDataRow['mechanic_name']));
                $mechanicCostTotalCost = (float)$mechanicCostDataRow['total_cost'];
                $maintenanceCostDistributionByMechanicChartData[] = [$mechanicName, $mechanicCostTotalCost];
            }
        } else {
            // Add a dummy slice if no data, to ensure chart renders (optional, but good practice for empty states)
            $maintenanceCostDistributionByMechanicChartData[] = [lang('MaintenanceReports.noData'), 1];
        }
        $maintenanceCostDistributionByMechanicChartData = json_encode($maintenanceCostDistributionByMechanicChartData);


        // Maintenance cost distribution by status (by cost)
        $costDistributionByMaintenanceStatusByCostTitle = lang('MaintenanceReports.maintenanceCostDistributionByMaintenanceStatusByCost');
        $costDistribution = $maintenanceReportsModel->getMaintenanceCostDistributionByStatus($startDate, $endDate);
        $statusCostData = $costDistribution;

        // Prepare data for Google Donut Chart
        // Google Charts expects an array like: [['Status', 'Total cost'], ['Requested', 5000], ['In Progress', 12000], ...]
        $costDistributionByMaintenanceStatusByCostChartData = [[lang('MaintenanceReports.status'), lang('MaintenanceReports.totalCost')]];
        if (!empty($statusCostData)) { // Only add data if there are results
            foreach ($statusCostData as $statusCostDataRow) {
                // Make status labels user-friendly (e.g., "in_progress" to "In Progress")
                $friendlyStatus = ucwords(str_replace('_', ' ', $statusCostDataRow['status']));
                $costDistributionByMaintenanceStatusByCostChartData[] = [$friendlyStatus, (float)$statusCostDataRow['total_cost']];
            }
        } else {
            // Add a dummy slice if no data, to ensure chart renders gracefully
            $costDistributionByMaintenanceStatusByCostChartData[] = [lang('MaintenanceReports.noData'), 1];
        }
        $costDistributionByMaintenanceStatusByCostChartData = json_encode($costDistributionByMaintenanceStatusByCostChartData);
        
        // Maintenance cost distribution by vehicle age group (by year)
        $costDistributionByVehicleAgeGroupByYearTitle = lang('MaintenanceReports.maintenanceCostDistributionByVehicleAgeGroupByYear'); 
        
        $maintenanceCostDistributionByVehicleAgeGroupByYearCostDistribution = $maintenanceReportsModel->getMaintenanceCostDistributionByVehicleAgeGroup($startDate, $endDate);
        $vehicleAgeGroupCostData = $maintenanceCostDistributionByVehicleAgeGroupByYearCostDistribution;

        // Prepare data for Google Donut Chart
        $costDistributionByVehicleAgeGroupByYearChartData = [[lang('MaintenanceReports.ageGroup'), lang('MaintenanceReports.totalCost')]];

        if (!empty($vehicleAgeGroupCostData)) {
            foreach ($vehicleAgeGroupCostData as $vehicleAgeGroupCostDataRow) {
                $costDistributionByVehicleAgeGroupByYearChartData[] = [$vehicleAgeGroupCostDataRow['age_group'], (float)$vehicleAgeGroupCostDataRow['total_cost']];
            }
        } else {
            // If no costs, add dummy data to show "No data" slice
            $costDistributionByVehicleAgeGroupByYearChartData[] = [lang('MaintenanceReports.noData'), 1];
        }
        $costDistributionByVehicleAgeGroupByYearChartData = json_encode($costDistributionByVehicleAgeGroupByYearChartData);

        // Detailed vehicle maintenance history
        $vehicleMaintenanceHistory = $maintenanceReportsModel->getDetailedVehicleMaintenanceHistory($startDate, $endDate);

        // Current open maintenance requests
        $openRequestsTitle = lang('MaintenanceReports.openRequestsTitle'); 
        $openRequests = $maintenanceReportsModel->getCurrentOpenMaintenanceRequests();

        // Overdue maintenance requests
        $overdueRequestsTitle = lang('MaintenanceReports.overdueRequestsTitle');
        $overdueRequests = $maintenanceReportsModel->getOverdueMaintenanceRequests();
        $mechanics = $maintenanceReportsModel->getUsersForDropdown();

        
    



        // Define the view to render
        $view = $this->viewPrefix . 'list';

        // Render the view with all collected report data
        return $this->render($view, [
            'past7DaysCount' => $past7DaysCount,
            'past30DaysCount' => $past30DaysCount,
            'past90DaysCountAllStatus' => $past90DaysCountAllStatus,
            'past90DaysCountCompletedStatus' => $past90DaysCountCompletedStatus, 
            'past7DaysSum' => $past7DaysSum,
            'past30DaysSum' => $past30DaysSum,                       
            'startDate' => $startDate,
            'endDate' => $endDate,
            'today' => $today,
            'statusFilter' => $statusFilter,
            'numberOfMaintenanceRequestsOverTimeTitle' => $numberOfMaintenanceRequestsOverTimeTitle,
            'numberOfMaintenanceRequestsOverTimeSubtitle' => $numberOfMaintenanceRequestsOverTimeSubtitle,
            'maintenanceCostsOverTimeChartData' => $maintenanceCostsOverTimeChartData,
            'numberOfMaintenanceRequestsOverTimeData' => $numberOfMaintenanceRequestsOverTimeData,
            'vehicleDowntimeHoursOverTimeTitle' => $vehicleDowntimeHoursOverTimeTitle,
            'vehicleDowntimeHoursOverTimeSubtitle' => $vehicleDowntimeHoursOverTimeSubtitle,
            'vehicleDowntimeHoursOverTimeChartData' => $vehicleDowntimeHoursOverTimeChartData,
            'top5VehiclesByMaintenanceCostChartData' => $top5VehiclesByMaintenanceCostChartData,
            'top5MechanicsByCompletedRequestsTitle' => $top5MechanicsByCompletedRequestsTitle,
            'top5MechanicsByCompletedRequestsChartData' => $top5MechanicsByCompletedRequestsChartData,
            'maintenanceStatusDistributionTitle' => $maintenanceStatusDistributionTitle,
            'maintenanceStatusDistributionChartData' => $maintenanceStatusDistributionChartData,            
            'maintenanceCostDistributionByMechanicTitle' => $maintenanceCostDistributionByMechanicTitle,
            'maintenanceCostDistributionByMechanicChartData' =>  $maintenanceCostDistributionByMechanicChartData,
            'costDistributionByMaintenanceStatusByCostTitle' =>  $costDistributionByMaintenanceStatusByCostTitle,
            'costDistributionByMaintenanceStatusByCostChartData' =>  $costDistributionByMaintenanceStatusByCostChartData,
            'costDistributionByVehicleAgeGroupByYearTitle' => $costDistributionByVehicleAgeGroupByYearTitle,
            'costDistributionByVehicleAgeGroupByYearChartData' => $costDistributionByVehicleAgeGroupByYearChartData,
            'vehicleMaintenanceHistory' => $vehicleMaintenanceHistory,
            //'downtimeData' => $downtimeData,
            'monthlyDowntimeHours'    => $monthlyDowntimeHours,            
            'vehicleDowntimeAnalysis'   => 'Vehicle Downtime Analysis',
            'openRequests' => $openRequests,
            'overdueRequests' => $overdueRequests,
            'mechanics' => $mechanics,
            'rangeLabel' => $rangeLabel,
            'adminLink' => $this->adminLink, 
        ]);
    }


    /**
     * Displays the Spare Parts Usage by Vehicle page.
     */
    public function partsUsageByVehicleList()
    {
        $data = [
            'head' => 'Spare parts usage by vehicle',
            'tabTitle' => 'Parts usage report',
        ];

        $head = $data['head'];
        $tabTitle = $data['tabTitle'];

        // Define the view to render
        $view = $this->viewPrefix . 'parts_usage_by_vehicle_list';
        $adminLink = site_url(ADMIN_AREA . '/reports/maintenance/');

        // Render the view with all collected report data
        return $this->render($view, [
            'head' => $head,
            'tabTitle' => $tabTitle,
            'adminLink' => $adminLink, 
        ]);



    }

    /**
     * Fetches Spare Parts Usage data for DataTables.
     * Returns JSON data.
     */
    public function getPartsUsageByVehicleData()
    {
        $request = service('request');

        // Collect filters from DataTables or custom form
        $filters = [
            'start_date' => $request->getGet('start_date'),
            'end_date' => $request->getGet('end_date'),
            'plate_number' => $request->getGet('plate_number'),
            'part_search' => $request->getGet('part_search'),
        ];

        $usageRecords = $this->maintenanceReportModel->getPartsUsageByVehicle($filters);

        $dataSet = [];
        foreach ($usageRecords as $record) {
            $totalAmount = $record->quantity * $record->unit_cost;
            $dataSet[] = [
                esc($record->order_number),
                esc(date('Y-m-d', strtotime($record->start_date))),
                esc($record->plate_number),
                esc($record->vehicle_brand),
                esc(mb_strtoupper($record->part_name)),
                esc($record->part_number),
                esc($record->quantity),
                esc(number_format($record->unit_cost, 2)),
                esc(number_format($totalAmount, 2))
            ];
        }

        return $this->response->setJSON(['data' => $dataSet]);
    }


}