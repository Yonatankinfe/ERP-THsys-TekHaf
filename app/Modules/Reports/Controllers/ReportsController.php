<?php

namespace App\Modules\Reports\Controllers;


use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;
use App\Modules\Reports\Models\ReportModel;
use App\Modules\Clients\Models\ClientInterestModel;
use App\Modules\FinancialDocuments\Models\FinancialDocumentModel;

class ReportsController extends AdminController
{
    protected $reportModel;
    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\Reports\Views\\';
    protected $modelPrefix = 'App\Modules\Reports\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->adminLink = site_url(ADMIN_AREA . '/reports/');
    }

    public function list()
    {
        if (!auth()->user()->can('reports.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

       



        $reportModel = new ReportModel();
        $clientInterestModel = new ClientInterestModel();
        $financialDocumentModel = new FinancialDocumentModel();

        $clientsByRegion = $reportModel->getClientsByRegion();
        $clientsBySalesAgent = $reportModel->getClientsBySalesAgent();
        $topItemsInterestByTractors = $reportModel->getTopItemsByInterest(
            'tractors',
        );
        $topItemsInterestByImplements = $reportModel->getTopItemsByInterest(
            'implements',
        );
        $topItemsInterestBySpareparts = $reportModel->getTopItemsByInterest(
            'spareparts',
        );
        $statusFollowUpVsSalesAgentStackedColumnChart = $reportModel->getStatusFollowUpVsSalesAgentStackedColumnChart();

        $customerInterests = $clientInterestModel->getCustomerLeadItemInterests();

        $todaySum = $financialDocumentModel->sumFinancialDocumentToday('quote');

        $past7DaysSum = $financialDocumentModel->sumFinancialDocumentPast7Days(
            'quote',
        );

        $past30DaysSum = $financialDocumentModel->sumFinancialDocumentPast30Days(
            'quote',
        );

        $past90DaysSum = $financialDocumentModel->sumFinancialDocumentPast90Days(
            'quote',
        );

        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'snapshot';

        return $this->render($view, [
            'clientsByRegion' => $clientsByRegion,
            'clientsBySalesAgent' => $clientsBySalesAgent,
            'topItemsInterestByTractors' => $topItemsInterestByTractors,
            'topItemsInterestByImplements' => $topItemsInterestByImplements,
            'topItemsInterestBySpareparts' => $topItemsInterestBySpareparts,
            'statusFollowUpVsSalesAgentStackedColumnChart' => $statusFollowUpVsSalesAgentStackedColumnChart,
            'customerInterests' => $customerInterests,
            'todaySum' => $todaySum,
            'past7DaysSum' => $past7DaysSum,
            'past30DaysSum' => $past30DaysSum,
            'past90DaysSum' => $past90DaysSum,
            'adminLink' => $this->adminLink,
        ]);
    }

    // Reports snapshot
    public function snapshot()
    {
        if (!auth()->user()->can('reports.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $reportModel = new ReportModel();
        $clientInterestModel = new ClientInterestModel();
        $financialDocumentModel = new FinancialDocumentModel();

        $clientsByRegion = $reportModel->getClientsByRegion();
        $clientsBySalesAgent = $reportModel->getClientsBySalesAgent();
        $topItemsInterestByTractors = $reportModel->getTopItemsByInterest(
            'tractors',
        );
        $topItemsInterestByImplements = $reportModel->getTopItemsByInterest(
            'implements',
        );
        $topItemsInterestBySpareparts = $reportModel->getTopItemsByInterest(
            'spareparts',
        );
        $statusFollowUpVsSalesAgentStackedColumnChart = $reportModel->getStatusFollowUpVsSalesAgentStackedColumnChart();

        $customerInterests = $clientInterestModel->getCustomerLeadItemInterests();

        $todaySum = $financialDocumentModel->sumFinancialDocumentToday('quote');

        $past7DaysSum = $financialDocumentModel->sumFinancialDocumentPast7Days(
            'quote',
        );

        $past30DaysSum = $financialDocumentModel->sumFinancialDocumentPast30Days(
            'quote',
        );

        $past90DaysSum = $financialDocumentModel->sumFinancialDocumentPast90Days(
            'quote',
        );

        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'snapshot';

        return $this->render($view, [
            'clientsByRegion' => $clientsByRegion,
            'clientsBySalesAgent' => $clientsBySalesAgent,
            'topItemsInterestByTractors' => $topItemsInterestByTractors,
            'topItemsInterestByImplements' => $topItemsInterestByImplements,
            'topItemsInterestBySpareparts' => $topItemsInterestBySpareparts,
            'statusFollowUpVsSalesAgentStackedColumnChart' => $statusFollowUpVsSalesAgentStackedColumnChart,
            'customerInterests' => $customerInterests,
            'todaySum' => $todaySum,
            'past7DaysSum' => $past7DaysSum,
            'past30DaysSum' => $past30DaysSum,
            'past90DaysSum' => $past90DaysSum,
            'adminLink' => $this->adminLink,
        ]);
    }

    // Reports proformaReport
    public function proformaReport()
    {
        if (!auth()->user()->can('reports.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $reportModel = new ReportModel();
        $clientInterestModel = new ClientInterestModel();
        $financialDocumentModel = new FinancialDocumentModel();



        $todaySum = $financialDocumentModel->sumFinancialDocumentToday('quote');

        $past7DaysSum = $financialDocumentModel->sumFinancialDocumentPast7Days(
            'quote',
        );

        $past30DaysSum = $financialDocumentModel->sumFinancialDocumentPast30Days(
            'quote',
        );

        $past90DaysSum = $financialDocumentModel->sumFinancialDocumentPast90Days(
            'quote',
        );

        
     // Fetch chart data for quotes (last 90 days)      
     $financialDocumentData = $financialDocumentModel->getChartDataByType(['quote']);
    $financialDocumentChartData = [['Date', 'Proforma amount']];
    foreach ($financialDocumentData as $q) {
        $financialDocumentChartData[] = [$q->date, (float) $q->grand_total_amount];
    }



        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'proforma';

        return $this->render($view, [
            'todaySum' => $todaySum,
            'past7DaysSum' => $past7DaysSum,
            'past30DaysSum' => $past30DaysSum,
            'past90DaysSum' => $past90DaysSum,
            'financialDocumentLineChartData' => json_encode($financialDocumentChartData),
            'adminLink' => $this->adminLink,
        ]);
    }

    // Reports salesSnapshot
    public function salesSnapshot()
    {
        if (!auth()->user()->can('reports.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $reportModel = new ReportModel();
        $clientInterestModel = new ClientInterestModel();
        $financialDocumentModel = new FinancialDocumentModel();

        $todaySum = $financialDocumentModel->sumFinancialDocumentToday(['cash_sales_invoice', 'credit_sales_invoice']);

        $past7DaysSum = $financialDocumentModel->sumFinancialDocumentPast7Days([
            'cash_sales_invoice',
            'credit_sales_invoice',
        ]);

        $past30DaysSum = $financialDocumentModel->sumFinancialDocumentPast30Days(
            ['cash_sales_invoice', 'credit_sales_invoice'],
        );

        $past90DaysSum = $financialDocumentModel->sumFinancialDocumentPast90Days(
            ['cash_sales_invoice', 'credit_sales_invoice'],
        );


         // Fetch chart data for credit and cash sales invoices (last 90 days)      
     $financialDocumentData = $financialDocumentModel->getChartDataByType(['cash_sales_invoice', 'credit_sales_invoice']);
    $financialDocumentChartData = [['Date', 'Sales amount']];
    foreach ($financialDocumentData as $q) {
        $financialDocumentChartData[] = [$q->date, (float) $q->grand_total_amount];
    }

        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'sales';

        return $this->render($view, [
            'todaySum' => $todaySum,
            'past7DaysSum' => $past7DaysSum,
            'past30DaysSum' => $past30DaysSum,
            'past90DaysSum' => $past90DaysSum,
            'financialDocumentLineChartData' => json_encode($financialDocumentChartData),
            'adminLink' => $this->adminLink,
        ]);
    }

    public function widget()
    {
        $reportModel = new ReportModel();
        $data['reports'] = $reportModel->getSummaryData(); // Fetch summary data
        return view('Reports/widget', $data);
    }

    /**
     * Show the clients grouped by region.
     *
     * @return \CodeIgniter\HTTP\Response
     */
    public function clientsByRegion()
    {
        $data['clientsByRegion'] = $this->reportModel->getClientsByRegion();
        return view('Reports/clients_by_region', $data);
    }

    /**
     * Show detailed client data with region info.
     *
     * @return \CodeIgniter\HTTP\Response
     */
    public function detailedClientsByRegion()
    {
        $data[
            'detailedClientsByRegion'
        ] = $this->reportModel->getDetailedClientsByRegion();
        return view('Reports/detailed_clients_by_region', $data);
    }
}
