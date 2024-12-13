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

        $clientsByRegion = $reportModel->getClientsByRegion();
        $clientsBySalesAgent = $reportModel->getClientsBySalesAgent();
        $topItemsInterestByTractors = $reportModel->getTopItemsByInterest('tractors');
        $topItemsInterestByImplements = $reportModel->getTopItemsByInterest('implements');
        $topItemsInterestBySpareparts = $reportModel->getTopItemsByInterest('spareparts');
        $statusFollowUpVsSalesAgentStackedColumnChart = $reportModel->getStatusFollowUpVsSalesAgentStackedColumnChart();

        $customerInterests = $clientInterestModel->getCustomerLeadItemInterests();


        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'dashboard';

        return $this->render($view, [
            'clientsByRegion' => $clientsByRegion,
            'clientsBySalesAgent' => $clientsBySalesAgent,
            'topItemsInterestByTractors' => $topItemsInterestByTractors,
            'topItemsInterestByImplements' => $topItemsInterestByImplements,
            'topItemsInterestBySpareparts' => $topItemsInterestBySpareparts,
            'statusFollowUpVsSalesAgentStackedColumnChart' => $statusFollowUpVsSalesAgentStackedColumnChart,
            'customerInterests' => $customerInterests,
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
