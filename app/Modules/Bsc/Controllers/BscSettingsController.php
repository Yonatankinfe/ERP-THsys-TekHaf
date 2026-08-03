<?php

namespace App\Modules\Bsc\Controllers;

use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use Bonfire\Core\AdminController;
use App\Modules\Bsc\Models\BscPerspectivesModel;
use App\Modules\Bsc\Services\PerspectiveService;
use App\Modules\Bsc\Services\ObjectiveService;
use App\Modules\Bsc\Services\KpiService;

class BscSettingsController extends AdminController
{
    protected $theme      = 'Admin';
    protected $viewPrefix = 'App\Modules\Bsc\Views\setting\\'; // Updated to setting folder
    protected $adminLink;
    protected $perspectivesLink;
    protected $perspectiveModel;
    protected $perspectiveService;
    protected $objectiveService;
    protected $kpiService;

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        $this->adminLink           = site_url(ADMIN_AREA . '/settings/bsc/');
        $this->perspectivesLink    = site_url(ADMIN_AREA . '/settings/bsc/perspectives/');
        $this->perspectiveModel    = new BscPerspectivesModel();
        $this->perspectiveService  = new PerspectiveService();
        $this->objectiveService    = new ObjectiveService();
        $this->kpiService          = new KpiService();
    }

    public function list()
    {
        $perspectives = $this->perspectiveService->all();
        $totalWeight  = $this->perspectiveService->totalActiveWeight();

        $objectives         = $this->objectiveService->all();
        $activePerspectives = $this->perspectiveService->active();

        $kpis = $this->kpiService->all();

        // Group ALL perspectives so empty ones appear too
        $groupedObjectives = [];
        foreach ($perspectives as $p) {
            $groupedObjectives[$p->id] = [
                'perspective' => $p,
                'objectives'  => [],
            ];
        }

        // Attach objectives to their perspective
        foreach ($objectives as $obj) {
            $pid = $obj->perspective_id;
            if (isset($groupedObjectives[$pid])) {
                $groupedObjectives[$pid]['objectives'][$obj->id] = [
                    'data' => $obj,
                    'kpis' => []
                ];
            }
        }

        // Attach KPIs to their objective
        foreach ($kpis as $kpi) {
            $oid = $kpi->objective_id;
            foreach ($groupedObjectives as &$group) {
                if (isset($group['objectives'][$oid])) {
                    $group['objectives'][$oid]['kpis'][] = $kpi;
                    break;
                }
            }
        }

        $data = [
            'perspectives'       => $perspectives,
            'totalWeight'        => $totalWeight,
            'adminLink'          => $this->adminLink,
            'perspectivesLink'   => $this->perspectivesLink,
            'objectives'         => $objectives,
            'groupedObjectives'  => $groupedObjectives,
            'activePerspectives' => $activePerspectives,
            'objectivesLink'     => site_url(ADMIN_AREA . '/settings/bsc/objectives/'),
        ];

        return $this->render($this->viewPrefix . 'bsc_settings', $data);
    }
    public function addPerspective()
    {
        helper('form');

        $data = [
            'perspectivesLink' => $this->perspectivesLink,
            'nextSortOrder'    => $this->perspectiveModel->getNextSortOrder(),
        ];

        return $this->render($this->viewPrefix . '_add_perspective', $data);
    }

    public function storePerspective()
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $perspectives = $this->request->getPost('perspectives');

        if (empty($perspectives)) {
            if ($isHtmx) return $this->response->setBody(alert('danger', 'Please add at least one perspective.'));
            return redirect()->back()->with('errors', ['perspectives' => 'Please add at least one perspective']);
        }

        $errors = [];
        $count = 0;

        foreach ($perspectives as $p) {
            if (!$this->validateData($p, $this->perspectiveModel->validationRules)) {
                $errors = array_merge($errors, $this->validator->getErrors());
                continue;
            }

            $ok = $this->perspectiveService->store($p, auth()->id() ?? null);
            if ($ok) $count++;
        }

        if (!empty($errors)) {
            $uniqueErrors = array_unique($errors);
            if ($isHtmx) return $this->response->setBody(alert('danger', implode('<br>', $uniqueErrors)));
            return redirect()->back()->withInput()->with('errors', $uniqueErrors);
        }

        if ($isHtmx) {
            $msg = $count . ' perspective(s) saved successfully!';
            $script = '<script>setTimeout(() => { closeModal(); window.location.reload(); }, 1000);</script>';
            return $this->response->setBody(alert('primary', $msg) . $script);
        }

        return redirect()->to($this->adminLink)->with('message', 'Perspectives saved successfully');
    }

    public function updatePerspectiveOrder()
    {
        $data = $this->request->getJSON(true);
        $orderedIds = $data['ids'] ?? [];

        if (! empty($orderedIds)) {
            $this->perspectiveModel->reorder($orderedIds);
            return $this->response->setJSON(['success' => true]);
        }

        return $this->response->setJSON(['success' => false])->setStatusCode(400);
    }

    public function showPerspective(int $id)
    {
        $perspective = $this->perspectiveService->find($id);
        if (! $perspective) {
            return redirect()->to($this->perspectivesLink)->with('error', 'Perspective not found.');
        }

        helper('form');

        return $this->render($this->viewPrefix . '_show_perspective', [
            'perspective' => $perspective,
        ]);
    }

    public function editPerspective(int $id)
    {
        $perspective = $this->perspectiveService->find($id);
        if (! $perspective) {
            return redirect()->to($this->perspectivesLink)->with('error', 'Perspective not found.');
        }

        helper('form');

        return $this->render($this->viewPrefix . '_edit_perspective', [
            'perspective'       => $perspective,
            'perspectivesLink'  => $this->perspectivesLink,
        ]);
    }

    public function updatePerspective(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        $perspective = $this->perspectiveService->find($id);
        if (! $perspective) {
            return $this->respond(false, $isHtmx, '', 'Perspective not found.');
        }

        if (! $this->validate($this->perspectiveModel->validationRules)) {
            return $this->failValidation($isHtmx);
        }

        $ok = $this->perspectiveService->update(
            $id,
            $this->request->getPost(),
            auth()->id() ?? null
        );

        return $this->respond($ok, $isHtmx, 'Perspective updated successfully.', 'Perspective could not be updated.');
    }

    public function deletePerspective(int $id)
    {
        $perspective = $this->perspectiveService->find($id);
        if (! $perspective) {
            return redirect()->to($this->perspectivesLink)->with('error', 'Perspective not found.');
        }

        helper('form');

        return $this->render($this->viewPrefix . '_remove_perspective', [
            'perspective'       => $perspective,
            'perspectivesLink'  => $this->perspectivesLink,
        ]);
    }

    public function removePerspective(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $ok = $this->perspectiveService->delete($id);
        return $this->respond($ok, $isHtmx, 'Perspective removed successfully.', 'Perspective could not be removed.');
    }

    public function togglePerspective(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $ok = $this->perspectiveService->toggleActive($id, auth()->id() ?? null);
        return $this->respond($ok, $isHtmx, 'Perspective status updated.', 'Could not change perspective status.');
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