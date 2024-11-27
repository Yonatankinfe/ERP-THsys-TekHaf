<?php

namespace App\Modules\StatusReports\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;
use App\Modules\StatusReports\Models\StatusReportModel;

class StatusReportsController extends AdminController
{
    protected $reportModel;
    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\StatusReports\Views\\';
    protected $modelPrefix = 'App\Modules\StatusReports\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->adminLink = site_url(ADMIN_AREA . '/status-reports/');
    }

    public function list()
    {
        if (!auth()->user()->can('statusreports.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $startDateDefault = date('Y-m-d', strtotime('-30 days'));
        $startDate = $this->request->getGet('start_date') ?? $startDateDefault; // Default starting date
        $startDatePast7Days = date('Y-m-d', strtotime('-7 days'));
        $today = date('Y-m-d');

        $statusReportModel = new StatusReportModel();
        $totalFollowedUpCustomersPast7Days = $statusReportModel->getTotalFollowedUpCustomersPast7Days();
        $totalFollowUpsPast7Days = $statusReportModel->getTotalStatusFollowUpsPast7Days();
        $totalFollowUpsPast1Hour = $statusReportModel->getTotalStatusFollowUpsPastHour();
        $totalFollowUpsPast24Hours = $statusReportModel->getTotalStatusFollowUpsPast24Hours();
        $followUpDataPast24Hours = $statusReportModel->getStatusFollowUpsGroupedByHour();
        $followUpsGroupedBySalesAgentPast24Hours = $statusReportModel->getStatusFollowUpsGroupedBySalesAgentPast24Hours('client');

        $statusFollowUpsForLastThreeMonthsGoogleChart = $statusReportModel->getStatusFollowUpsForLastThreeMonthsGoogleChart();        
    
        $statusFollowUpVsSalesAgentStackedColumnChart = $statusReportModel->getStatusFollowUpVsSalesAgentStackedColumnChart();

        $followUpsBreakdownByStatus = $statusReportModel->getFollowUpsBreakdownByStatus($startDate, 'client');
        $followUpsByOverdueIntervals = $statusReportModel->getFollowUpsByOverdueIntervals($startDate, 'client');

        // Current month data
        $currentMonthData = $statusReportModel->getWeeklyFollowUpMetrics(0);

        // Previous month data
        $previousMonthData = $statusReportModel->getWeeklyFollowUpMetrics(1);

        $teamPerformanceData = $statusReportModel->getTeamPerformance($startDateDefault, $today);
        $customerEngagement = $statusReportModel->getCustomerEngagement($startDateDefault, $today);

        // Follow-ups by sales agents (Past 7 days)
        $teamPerformanceDataPast7Days = $statusReportModel->getStatusFollowUpsGroupedBySalesAgent($startDatePast7Days, $today);


        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'statusreport';

        return $this->render($view, [
            'totalFollowedUpCustomersPast7Days' => $totalFollowedUpCustomersPast7Days,
            'totalFollowUpsPast7Days' => $totalFollowUpsPast7Days,
            'totalFollowUpsPast1Hour' => $totalFollowUpsPast1Hour,
            'totalFollowUpsPast24Hours' => $totalFollowUpsPast24Hours,
            'followUpDataPast24Hours' => $followUpDataPast24Hours,
            'followUpsGroupedBySalesAgentPast24Hours' => $followUpsGroupedBySalesAgentPast24Hours,       
            'statusFollowUpsForLastThreeMonthsGoogleChart' => $statusFollowUpsForLastThreeMonthsGoogleChart,
            'statusFollowUpVsSalesAgentStackedColumnChart' => $statusFollowUpVsSalesAgentStackedColumnChart,
            'followUpsBreakdownByStatus' => $followUpsBreakdownByStatus,
            'overdueData' => $followUpsByOverdueIntervals,
            'currentMonthData' => $currentMonthData,
            'previousMonthData' => $previousMonthData,
            'teamPerformanceData' => $teamPerformanceData,
            'teamPerformanceDataPast7Days' => $teamPerformanceDataPast7Days,
            'customerEngagement' => $customerEngagement,
            'startDateDefault' => $startDateDefault,
            'startDatePast7Days' => $startDatePast7Days,
            'today' => $today,
        ]);
    }

   
}
