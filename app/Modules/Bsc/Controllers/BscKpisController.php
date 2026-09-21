<?php

namespace App\Modules\Bsc\Controllers;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use Bonfire\Core\AdminController;
use App\Modules\Bsc\Models\BscKpisModel;
use App\Modules\Bsc\Services\KpiService;

class BscKpisController extends AdminController
{
    protected $theme      = 'Admin';
    protected $viewPrefix = 'App\Modules\Bsc\Views\setting\\';

    protected $adminLink;
    protected $kpisLink;

    private KpiService $kpiService;

    // Models for direct access (legacy support)
    private $kpiModel;

    protected $commonData = [];

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        $this->adminLink = site_url(ADMIN_AREA . '/settings/bsc/');
        $this->kpisLink  = site_url(ADMIN_AREA . '/settings/bsc/kpis/');

        $this->kpiService = service('kpiService');

        // Load models for direct access
        $this->kpiModel = new BscKpisModel();

        $this->commonData = [
            'adminLink' => $this->adminLink,
            'kpisLink'  => $this->kpisLink,
        ];
    }

    public function addKpi()
    {
        helper('form');
        $objectiveId = $this->request->getGet('objective_id');

        return $this->render(
            $this->viewPrefix . '_add_kpi',
            array_merge($this->commonData, [
                'groupedObjectives' => $this->kpiService->objectivesGrouped(),
                'objectiveId'       => $objectiveId,
                'units'             => service('unitService')->forSelect(),     // dynamic — from bsc_units
                'formulas'          => service('formulaService')->forSelect(),  // dynamic — from bsc_formulas
            ])
        );
    }

    public function storeKpi()
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $kpis   = $this->request->getPost('kpis');

        if (empty($kpis)) {
            return $this->failResponse($isHtmx, ['kpis' => 'Please add at least one KPI.']);
        }

        $result = $this->kpiService->validateAndSaveBatch($kpis, auth()->id());

        if (! $result['success']) {
            return $this->failResponse($isHtmx, $result['errors']);
        }

        return $this->successResponse(
            $isHtmx,
            $result['count'] . ' KPI(s) saved successfully!',
            'KPIs saved successfully'
        );
    }

    public function showKpi(int $id)
    {
        $kpi = $this->kpiService->findWithDetails($id);
        if (! $kpi) return redirect()->to($this->kpisLink)->with('error', 'KPI not found.');
        helper('form');

        return $this->render(
            $this->viewPrefix . '_show_kpi',
            array_merge($this->commonData, [
                'kpi'     => $kpi,
                'formula' => $kpi->formula_id ? service('formulaService')->find((int) $kpi->formula_id) : null,
            ])
        );
    }

    public function editKpi(int $id)
    {
        $kpi = $this->kpiService->find($id);
        if (! $kpi) return redirect()->to($this->kpisLink)->with('error', 'KPI not found.');
        helper('form');

        return $this->render(
            $this->viewPrefix . '_edit_kpi',
            array_merge($this->commonData, [
                'kpi'               => $kpi,
                'groupedObjectives' => $this->kpiService->objectivesGrouped($id),
                'units'             => service('unitService')->forSelect(),     // dynamic — from bsc_units
                'formulas'          => service('formulaService')->forSelect(),  // dynamic — from bsc_formulas
            ])
        );
    }

    public function updateKpi(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        $result = $this->kpiService->validateAndUpdate(
            $id,
            $this->request->getPost(),
            auth()->id()
        );

        if (! $result['success']) {
            if (! empty($result['errors'])) {
                return $this->failResponse($isHtmx, $result['errors']);
            }
            return $this->failResponse($isHtmx, [$result['message'] ?? 'KPI could not be updated.']);
        }

        return $this->successResponse($isHtmx, 'KPI updated successfully.', 'KPI updated successfully.');
    }

    public function deleteKpi(int $id)
    {
        $kpi = $this->kpiService->findWithDetails($id);
        if (! $kpi) return redirect()->to($this->kpisLink)->with('error', 'KPI not found.');
        helper('form');

        return $this->render(
            $this->viewPrefix . '_remove_kpi',
            array_merge($this->commonData, ['kpi' => $kpi])
        );
    }

    public function removeKpi(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $ok     = $this->kpiService->delete($id);

        return $this->booleanResponse(
            $ok,
            $isHtmx,
            'KPI removed successfully.',
            'KPI could not be removed.'
        );
    }

    public function updateKpiOrder()
    {
        $data       = $this->request->getJSON(true);
        $orderedIds = $data['ids'] ?? [];

        if (! empty($orderedIds) && $this->kpiService->reorder($orderedIds)) {
            return $this->response->setJSON(['success' => true]);
        }
        return $this->response->setJSON(['success' => false])->setStatusCode(400);
    }

    // ==================== Helpers ====================

    private function failResponse(bool $isHtmx, array $errors)
    {
        if ($isHtmx) {
            $html = '';
            foreach ($errors as $msg) {
                $html .= alert('danger', $msg);
            }
            return $this->response->setBody($html);
        }
        return redirect()->back()->withInput()->with('errors', $errors);
    }

    private function successResponse(bool $isHtmx, string $htmxMsg, string $redirectMsg)
    {
        if ($isHtmx) {
            $script = '<script>setTimeout(() => { closeModal(); window.location.reload(); }, 900);</script>';
            return $this->response->setBody(alert('primary', $htmxMsg) . $script);
        }
        return redirect()->to($this->adminLink)->with('message', $redirectMsg);
    }

    private function booleanResponse(bool $ok, bool $isHtmx, string $successMsg, string $failMsg)
    {
        if ($ok) {
            return $this->successResponse($isHtmx, $successMsg, $successMsg);
        }
        return $this->failResponse($isHtmx, [$failMsg]);
    }
}