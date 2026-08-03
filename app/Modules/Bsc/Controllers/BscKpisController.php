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
    protected $kpiModel;
    protected $kpiService;

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        $this->adminLink   = site_url(ADMIN_AREA . '/settings/bsc/');
        $this->kpisLink    = site_url(ADMIN_AREA . '/settings/bsc/kpis/');
        $this->kpiModel    = new BscKpisModel();
        $this->kpiService  = new KpiService();
    }

    public function addKpi()
    {
        helper('form');
        $objectiveId = $this->request->getGet('objective_id');

        return $this->render($this->viewPrefix . '_add_kpi', [
            'groupedObjectives' => $this->kpiService->objectivesGrouped(),
            'objectiveId'       => $objectiveId,
        ]);
    }

    public function storeKpi()
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $kpis   = $this->request->getPost('kpis');

        if (empty($kpis)) {
            if ($isHtmx) return $this->response->setBody(alert('danger', 'Please add at least one KPI.'));
            return redirect()->back()->with('errors', ['kpis' => 'Please add at least one KPI']);
        }

        $result = $this->kpiService->storeBatch($kpis, auth()->id() ?? null);

        if (!$result['success']) {
            $errors = $result['errors'];
            if ($isHtmx) return $this->response->setBody(alert('danger', implode('<br>', $errors)));
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        if ($isHtmx) {
            $msg    = $result['count'] . ' KPI(s) saved successfully!';
            $script = '<script>setTimeout(() => { closeModal(); window.location.reload(); }, 1000);</script>';
            return $this->response->setBody(alert('primary', $msg) . $script);
        }

        return redirect()->to($this->adminLink)->with('message', 'KPIs saved successfully');
    }

    public function showKpi(int $id)
    {
        $kpi = $this->kpiService->findWithDetails($id);
        if (!$kpi) return redirect()->to($this->kpisLink)->with('error', 'KPI not found.');
        helper('form');
        return $this->render($this->viewPrefix . '_show_kpi', ['kpi' => $kpi]);
    }

    public function editKpi(int $id)
    {
        $kpi = $this->kpiService->find($id);
        if (!$kpi) return redirect()->to($this->kpisLink)->with('error', 'KPI not found.');
        helper('form');
        return $this->render($this->viewPrefix . '_edit_kpi', [
            'kpi'               => $kpi,
            'groupedObjectives' => $this->kpiService->objectivesGrouped($id),
        ]);
    }

    public function updateKpi(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $post   = $this->request->getPost();

        $result = $this->kpiService->update($id, $post, auth()->id() ?? null);

        if (!$result['success']) {
            $msg = $result['error'];
            if ($isHtmx) return $this->response->setBody(alert('danger', $msg));
            return redirect()->back()->withInput()->with('error', $msg);
        }

        return $this->respond(true, $isHtmx, 'KPI updated successfully.', '');
    }

    public function deleteKpi(int $id)
    {
        $kpi = $this->kpiService->findWithDetails($id);
        if (!$kpi) return redirect()->to($this->kpisLink)->with('error', 'KPI not found.');
        helper('form');
        return $this->render($this->viewPrefix . '_remove_kpi', ['kpi' => $kpi]);
    }

    public function removeKpi(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $ok     = $this->kpiService->delete($id);
        return $this->respond($ok, $isHtmx, 'KPI removed successfully.', 'KPI could not be removed.');
    }

    public function updateKpiOrder()
    {
        $data       = $this->request->getJSON(true);
        $orderedIds = $data['ids'] ?? [];

        if (!empty($orderedIds)) {
            $this->kpiModel->reorder($orderedIds);
            return $this->response->setJSON(['success' => true]);
        }
        return $this->response->setJSON(['success' => false])->setStatusCode(400);
    }

    private function respond(bool $ok, bool $isHtmx, string $successMsg, string $failMsg)
    {
        if ($ok) {
            if ($isHtmx) {
                $script = '<script>setTimeout(() => { closeModal(); window.location.reload(); }, 900);</script>';
                return $this->response->setBody(alert('primary', $successMsg) . $script);
            }
            return redirect()->to($this->adminLink)->with('message', $successMsg);
        }
        if ($isHtmx) return $this->response->setBody(alert('danger', $failMsg));
        return redirect()->back()->withInput()->with('error', $failMsg);
    }
}