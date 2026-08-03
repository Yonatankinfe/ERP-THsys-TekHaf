<?php

namespace App\Modules\Bsc\Controllers;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use Bonfire\Core\AdminController;
use App\Modules\Bsc\Models\BscObjectivesModel;
use App\Modules\Bsc\Services\ObjectiveService;

class BscObjectivesController extends AdminController
{
    protected $theme      = 'Admin';
    protected $viewPrefix = 'App\Modules\Bsc\Views\setting\\';
    protected $adminLink;
    protected $objectivesLink;
    protected $objectiveModel;
    protected $objectiveService;

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        $this->adminLink         = site_url(ADMIN_AREA . '/settings/bsc/');
        $this->objectivesLink    = site_url(ADMIN_AREA . '/settings/bsc/objectives/');
        $this->objectiveModel    = new BscObjectivesModel();
        $this->objectiveService  = new ObjectiveService();
    }

    public function addObjective()
    {
        helper('form');

        $data = [
            'objectivesLink' => $this->objectivesLink,
            'perspectives'   => $this->objectiveService->perspectives(),
        ];

        return $this->render($this->viewPrefix . '_add_objective', $data);
    }

    public function storeObjective()
    {
        $isHtmx     = $this->request->getHeaderLine('HX-Request') === 'true';
        $objectives = $this->request->getPost('objectives');

        if (empty($objectives)) {
            if ($isHtmx) return $this->response->setBody(alert('danger', 'Please add at least one objective.'));
            return redirect()->back()->with('errors', ['objectives' => 'Please add at least one objective']);
        }

        $errors = [];
        $count  = 0;

        // Group new objectives by perspective to sum their weights accurately
        $newWeightsByPerspective = [];
        foreach ($objectives as $obj) {
            $pid = $obj['perspective_id'] ?? 0;
            if (!isset($newWeightsByPerspective[$pid])) {
                $newWeightsByPerspective[$pid] = 0;
            }
            if (isset($obj['is_active'])) {
                $newWeightsByPerspective[$pid] += (float)($obj['weight'] ?? 0);
            }
        }

        $perspectiveModel = new \App\Modules\Bsc\Models\BscPerspectivesModel();

        foreach ($newWeightsByPerspective as $pid => $newWeightSum) {
            $perspective = $perspectiveModel->find($pid);
            if ($perspective) {
                $perspWeight = (float)$perspective->weight;
                
                $usedWeight = (float) ($this->objectiveModel->builder()
                    ->selectSum('weight')
                    ->where('perspective_id', $pid)
                    ->where('is_active', 1)
                    ->get()
                    ->getRow()
                    ->weight ?? 0);
                
                if (($usedWeight + $newWeightSum) > $perspWeight) {
                    $available = $perspWeight - $usedWeight;
                    $errors[] = "Total weight for '{$perspective->name}' exceeds the available limit. Available: {$available}%. Attempted to add: {$newWeightSum}%.";
                }
            }
        }

        if (!empty($errors)) {
            if ($isHtmx) return $this->response->setBody(alert('danger', implode('<br>', $errors)));
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        foreach ($objectives as $obj) {
            if (!$this->validateData($obj, $this->objectiveModel->validationRules)) {
                $errors = array_merge($errors, $this->validator->getErrors());
                continue;
            }
            $ok = $this->objectiveService->store($obj, auth()->id() ?? null);
            if ($ok) $count++;
        }

        if (!empty($errors)) {
            $uniqueErrors = array_unique($errors);
            if ($isHtmx) return $this->response->setBody(alert('danger', implode('<br>', $uniqueErrors)));
            return redirect()->back()->withInput()->with('errors', $uniqueErrors);
        }

        if ($isHtmx) {
            $msg    = $count . ' objective(s) saved successfully!';
            $script = '<script>setTimeout(() => { closeModal(); window.location.reload(); }, 1000);</script>';
            return $this->response->setBody(alert('primary', $msg) . $script);
        }

        return redirect()->to($this->adminLink)->with('message', 'Objectives saved successfully');
    }

    public function updateObjectiveOrder()
    {
        $data       = $this->request->getJSON(true);
        $orderedIds = $data['ids'] ?? [];

        if (!empty($orderedIds)) {
            $this->objectiveModel->reorder($orderedIds);
            return $this->response->setJSON(['success' => true]);
        }

        return $this->response->setJSON(['success' => false])->setStatusCode(400);
    }

    public function showObjective(int $id)
    {
        $objective = $this->objectiveService->findWithPerspective($id);
        if (!$objective) {
            return redirect()->to($this->objectivesLink)->with('error', 'Objective not found.');
        }

        helper('form');

        return $this->render($this->viewPrefix . '_show_objective', [
            'objective' => $objective,
        ]);
    }

    public function editObjective(int $id)
    {
        $objective = $this->objectiveService->find($id);
        if (!$objective) {
            return redirect()->to($this->objectivesLink)->with('error', 'Objective not found.');
        }

        helper('form');

        return $this->render($this->viewPrefix . '_edit_objective', [
            'objective'      => $objective,
            'objectivesLink' => $this->objectivesLink,
            'perspectives'   => $this->objectiveService->perspectives(),
        ]);
    }

    public function updateObjective(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        $objective = $this->objectiveService->find($id);
        if (!$objective) {
            return $this->respond(false, $isHtmx, '', 'Objective not found.');
        }

        $post = $this->request->getPost();
        $perspectiveId = (int) ($post['perspective_id'] ?? $objective->perspective_id);
        $newWeight = (float) ($post['weight'] ?? 0);

        $perspectiveModel = new \App\Modules\Bsc\Models\BscPerspectivesModel();
        $perspective = $perspectiveModel->find($perspectiveId);
        
        if ($perspective) {
            $perspWeight = (float)$perspective->weight;
            
            $usedWeight = (float) ($this->objectiveModel->builder()
                ->selectSum('weight')
                ->where('perspective_id', $perspectiveId)
                ->where('is_active', 1)
                ->where('id !=', $id)
                ->get()
                ->getRow()
                ->weight ?? 0);
            
            $futureTotalWeight = $usedWeight + (isset($post['is_active']) ? $newWeight : 0);
            
            if ($futureTotalWeight > $perspWeight) {
                $available = $perspWeight - $usedWeight;
                $msg = "Weight for '{$perspective->name}' exceeds the available limit. Available: {$available}%. You tried to set: {$newWeight}%.";
                if ($isHtmx) return $this->response->setBody(alert('danger', $msg));
                return redirect()->back()->withInput()->with('error', $msg);
            }
        }

        if (!$this->validate($this->objectiveModel->validationRules)) {
            return $this->failValidation($isHtmx);
        }

        $ok = $this->objectiveService->update(
            $id,
            $this->request->getPost(),
            auth()->id() ?? null
        );

        return $this->respond($ok, $isHtmx, 'Objective updated successfully.', 'Objective could not be updated.');
    }

    public function deleteObjective(int $id)
    {
        $objective = $this->objectiveService->findWithPerspective($id);
        if (!$objective) {
            return redirect()->to($this->objectivesLink)->with('error', 'Objective not found.');
        }

        helper('form');

        return $this->render($this->viewPrefix . '_remove_objective', [
            'objective'      => $objective,
            'objectivesLink' => $this->objectivesLink,
        ]);
    }

    public function removeObjective(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $ok     = $this->objectiveService->delete($id);
        return $this->respond($ok, $isHtmx, 'Objective removed successfully.', 'Objective could not be removed.');
    }

    public function toggleObjective(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $ok     = $this->objectiveService->toggleActive($id, auth()->id() ?? null);
        return $this->respond($ok, $isHtmx, 'Objective status updated.', 'Could not change objective status.');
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
}