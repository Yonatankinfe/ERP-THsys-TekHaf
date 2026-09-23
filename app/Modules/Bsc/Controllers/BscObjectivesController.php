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

    private ObjectiveService $objectiveService;
    
    // Models for direct access (legacy support)
    private $objectiveModel;

    protected $commonData = [];

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        $this->adminLink      = site_url(ADMIN_AREA . '/settings/bsc/');
        $this->objectivesLink = site_url(ADMIN_AREA . '/settings/bsc/objectives/');

        $this->objectiveService = service('objectiveService');

        // Load models for direct access
        $this->objectiveModel = new BscObjectivesModel();

        $this->commonData = [
            'adminLink'      => $this->adminLink,
            'objectivesLink' => $this->objectivesLink,
        ];
    }

    public function addObjective()
    {
        helper('form');

        return $this->render(
            $this->viewPrefix . '_add_objective',
            array_merge($this->commonData, [
                'perspectives' => $this->objectiveService->perspectives(),
            ])
        );
    }

    public function storeObjective()
    {
        $isHtmx     = $this->request->getHeaderLine('HX-Request') === 'true';
        $objectives = $this->request->getPost('objectives');

        if (empty($objectives)) {
            return $this->failResponse($isHtmx, ['objectives' => 'Please add at least one objective.']);
        }

        $result = $this->objectiveService->validateAndSaveBatch($objectives, auth()->id());

        if (! $result['success']) {
            return $this->failResponse($isHtmx, $result['errors']);
        }

        return $this->successResponse(
            $isHtmx,
            $result['count'] . ' objective(s) saved successfully!',
            'Objectives saved successfully'
        );
    }

    public function showObjective(int $id)
    {
        $objective = $this->objectiveService->findWithPerspective($id);
        if (! $objective) return redirect()->to($this->objectivesLink)->with('error', 'Objective not found.');
        helper('form');

        return $this->render(
            $this->viewPrefix . '_show_objective',
            array_merge($this->commonData, ['objective' => $objective])
        );
    }

    public function editObjective(int $id)
    {
        $objective = $this->objectiveService->find($id);
        if (! $objective) return redirect()->to($this->objectivesLink)->with('error', 'Objective not found.');
        helper('form');

        return $this->render(
            $this->viewPrefix . '_edit_objective',
            array_merge($this->commonData, [
                'objective'    => $objective,
                'perspectives' => $this->objectiveService->perspectives(),
            ])
        );
    }

    public function updateObjective(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        $result = $this->objectiveService->validateAndUpdate(
            $id,
            $this->request->getPost(),
            auth()->id()
        );

        if (! $result['success']) {
            if (! empty($result['errors'])) {
                return $this->failResponse($isHtmx, $result['errors']);
            }
            return $this->failResponse($isHtmx, [$result['message'] ?? 'Objective could not be updated.']);
        }

        return $this->successResponse($isHtmx, 'Objective updated successfully.', 'Objective updated successfully.');
    }

    public function deleteObjective(int $id)
    {
        $objective = $this->objectiveService->findWithPerspective($id);
        if (! $objective) return redirect()->to($this->objectivesLink)->with('error', 'Objective not found.');
        helper('form');

        return $this->render(
            $this->viewPrefix . '_remove_objective',
            array_merge($this->commonData, ['objective' => $objective])
        );
    }

    public function removeObjective(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $ok     = $this->objectiveService->delete($id);

        return $this->booleanResponse(
            $ok,
            $isHtmx,
            'Objective removed successfully.',
            'Objective could not be removed.'
        );
    }

    public function toggleObjective(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $ok     = $this->objectiveService->toggleActive($id, auth()->id());

        return $this->booleanResponse(
            $ok,
            $isHtmx,
            'Objective status updated.',
            'Could not change objective status.'
        );
    }

    public function updateObjectiveOrder()
    {
        $data       = $this->request->getJSON(true);
        $orderedIds = $data['ids'] ?? [];

        if (! empty($orderedIds) && $this->objectiveService->reorder($orderedIds)) {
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