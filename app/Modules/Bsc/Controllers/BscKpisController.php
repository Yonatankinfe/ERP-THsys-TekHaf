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

        $errors = [];
        $count  = 0;

        // Group new KPIs by objective to sum their weights accurately
        $newWeightsByObjective = [];
        foreach ($kpis as $kpi) {
            $oid = $kpi['objective_id'] ?? 0;
            if (!isset($newWeightsByObjective[$oid])) {
                $newWeightsByObjective[$oid] = 0;
            }
            if (isset($kpi['is_active'])) {
                $newWeightsByObjective[$oid] += (float)($kpi['weight'] ?? 0);
            }
        }

        $objectiveModel = new \App\Modules\Bsc\Models\BscObjectivesModel();

        foreach ($newWeightsByObjective as $oid => $newWeightSum) {
            $objective = $objectiveModel->find($oid);
            if ($objective) {
                $objWeight = (float)$objective->weight;
                
                $usedWeight = (float) ($this->kpiModel->builder()
                    ->selectSum('weight')
                    ->where('objective_id', $oid)
                    ->where('is_active', 1)
                    ->get()
                    ->getRow()
                    ->weight ?? 0);
                
                if (($usedWeight + $newWeightSum) > $objWeight) {
                    $available = $objWeight - $usedWeight;
                    $errors[] = "Total weight for '{$objective->name}' exceeds the available limit. Available: {$available}%. Attempted to add: {$newWeightSum}%.";
                }
            }
        }

        if (!empty($errors)) {
            if ($isHtmx) return $this->response->setBody(alert('danger', implode('<br>', $errors)));
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        foreach ($kpis as $kpi) {
            if (!$this->validateData($kpi, $this->kpiModel->validationRules)) {
                $errors = array_merge($errors, $this->validator->getErrors());
                continue;
            }
            $ok = $this->kpiService->store($kpi, auth()->id() ?? null);
            if ($ok) $count++;
        }

        if (!empty($errors)) {
            $uniqueErrors = array_unique($errors);
            if ($isHtmx) return $this->response->setBody(alert('danger', implode('<br>', $uniqueErrors)));
            return redirect()->back()->withInput()->with('errors', $uniqueErrors);
        }

        if ($isHtmx) {
            $msg    = $count . ' KPI(s) saved successfully!';
            $script = '<script>setTimeout(() => { closeModal(); window.location.reload(); }, 1000);</script>';
            return $this->response->setBody(alert('primary', $msg) . $script);
        }

        return redirect()->to($this->adminLink)->with('message', 'KPIs saved successfully');
    }

    public function showKpi(int $id)
    {
        $kpi = $this->kpiService->findWithDetails($id);
        if (!$kpi) {
            return redirect()->to($this->kpisLink)->with('error', 'KPI not found.');
        }

        helper('form');
        return $this->render($this->viewPrefix . '_show_kpi', ['kpi' => $kpi]);
    }

    public function editKpi(int $id)
    {
        $kpi = $this->kpiService->find($id);
        if (!$kpi) {
            return redirect()->to($this->kpisLink)->with('error', 'KPI not found.');
        }

        helper('form');
        return $this->render($this->viewPrefix . '_edit_kpi', [
            'kpi'               => $kpi,
            'groupedObjectives' => $this->kpiService->objectivesGrouped($id), // exclude current KPI from used weight
        ]);
    }

    public function updateKpi(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        $kpi = $this->kpiService->find($id);
        if (!$kpi) {
            return $this->respond(false, $isHtmx, '', 'KPI not found.');
        }

        $post = $this->request->getPost();
        $objectiveId = (int) ($post['objective_id'] ?? $kpi->objective_id);
        $newWeight = (float) ($post['weight'] ?? 0);

        $objectiveModel = new \App\Modules\Bsc\Models\BscObjectivesModel();
        $objective = $objectiveModel->find($objectiveId);
        
        if ($objective) {
            $objWeight = (float)$objective->weight;
            
            $usedWeight = (float) ($this->kpiModel->builder()
                ->selectSum('weight')
                ->where('objective_id', $objectiveId)
                ->where('is_active', 1)
                ->where('id !=', $id)
                ->get()
                ->getRow()
                ->weight ?? 0);
            
            $futureTotalWeight = $usedWeight + (isset($post['is_active']) ? $newWeight : 0);
            
            if ($futureTotalWeight > $objWeight) {
                $available = $objWeight - $usedWeight;
                $msg = "KPI weight exceeds the available limit for this Objective. Available: {$available}%. You tried to set: {$newWeight}%.";
                if ($isHtmx) return $this->response->setBody(alert('danger', $msg));
                return redirect()->back()->withInput()->with('error', $msg);
            }
        }

        if (!$this->validate($this->kpiModel->validationRules)) {
            return $this->failValidation($isHtmx);
        }

        $ok = $this->kpiService->update($id, $this->request->getPost(), auth()->id() ?? null);
        return $this->respond($ok, $isHtmx, 'KPI updated successfully.', 'KPI could not be updated.');
    }

    public function deleteKpi(int $id)
    {
        $kpi = $this->kpiService->findWithDetails($id);
        if (!$kpi) {
            return redirect()->to($this->kpisLink)->with('error', 'KPI not found.');
        }

        helper('form');
        return $this->render($this->viewPrefix . '_remove_kpi', ['kpi' => $kpi]);
    }

    public function removeKpi(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $ok     = $this->kpiService->delete($id);
        return $this->respond($ok, $isHtmx, 'KPI removed successfully.', 'KPI could not be removed.');
    }

    private function failValidation(bool $isHtmx)
    {
        $errors = $this->validator->getErrors();
        if ($isHtmx) {
            $html = '';
            foreach ($errors as $msg) {
                $html .= alert('danger', $msg);
            }
            return $this->response->setBody($html);
        }
        return redirect()->back()->withInput()->with('errors', $errors);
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

        if ($isHtmx) {
            return $this->response->setBody(alert('danger', $failMsg));
        }
        return redirect()->back()->withInput()->with('error', $failMsg);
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
}