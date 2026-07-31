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