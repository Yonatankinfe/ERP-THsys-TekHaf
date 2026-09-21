<?php

namespace App\Modules\Bsc\Controllers;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use Bonfire\Core\AdminController;
use App\Modules\Bsc\Models\BscPerspectivesModel;
use App\Modules\Bsc\Models\BscPeriodsModel;
use App\Modules\Bsc\Services\PerspectiveService;
use App\Modules\Bsc\Services\PeriodService;
use App\Modules\Bsc\Services\ThresholdService;

class BscSettingsController extends AdminController
{
    protected $theme      = 'Admin';
    protected $viewPrefix = 'App\Modules\Bsc\Views\setting\\';

    protected $adminLink;
    protected $perspectivesLink;
    protected $objectivesLink;
    protected $kpisLink;
    protected $thresholdsLink;

    private PerspectiveService $perspectiveService;
    private ThresholdService   $thresholdService;
    private PeriodService      $periodService;

    /** @var BscPerspectivesModel direct access (legacy support) */
    private $perspectiveModel;

    protected $commonData = [];

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        $this->adminLink        = site_url(ADMIN_AREA . '/settings/bsc/');
        $this->perspectivesLink = site_url(ADMIN_AREA . '/settings/bsc/perspectives/');
        $this->objectivesLink   = site_url(ADMIN_AREA . '/settings/bsc/objectives/');
        $this->kpisLink         = site_url(ADMIN_AREA . '/settings/bsc/kpis/');
        $this->thresholdsLink   = site_url(ADMIN_AREA . '/settings/bsc/thresholds/');

        $this->thresholdService   = service('thresholdService');
        $this->periodService      = service('periodService');
        $this->perspectiveService = service('perspectiveService');

        // Load models for direct access
        $this->perspectiveModel = new BscPerspectivesModel();

        $this->commonData = [
            'adminLink'        => $this->adminLink,
            'perspectivesLink' => $this->perspectivesLink,
            'objectivesLink'   => $this->objectivesLink,
            'kpisLink'         => $this->kpisLink,
            'thresholdsLink'   => $this->thresholdsLink,
        ];
    }

    public function list()
    {
        // Hierarchy building moved to service
        $data = $this->perspectiveService->getBscHierarchy();
        $data['thresholds'] = $this->thresholdService->all();
        $data['periods']    = $this->periodService->all();
        $data['units']    = service('unitService')->all();
        $data['formulas'] = service('formulaService')->all();

        return $this->render(
            $this->viewPrefix . 'bsc_settings',
            array_merge($this->commonData, $data)
        );
    }

    public function addPerspective()
    {
        helper('form');

        return $this->render(
            $this->viewPrefix . '_add_perspective',
            array_merge($this->commonData, [
                'nextSortOrder' => $this->perspectiveModel->getNextSortOrder(),
            ])
        );
    }

    public function storePerspective()
    {
        $isHtmx       = $this->request->getHeaderLine('HX-Request') === 'true';
        $perspectives = $this->request->getPost('perspectives');

        if (empty($perspectives)) {
            return $this->failResponse($isHtmx, ['perspectives' => 'Please add at least one perspective.']);
        }

        $result = $this->perspectiveService->validateAndSaveBatch($perspectives, auth()->id());

        if (! $result['success']) {
            return $this->failResponse($isHtmx, $result['errors']);
        }

        return $this->successResponse(
            $isHtmx,
            $result['count'] . ' perspective(s) saved successfully!',
            'Perspectives saved successfully'
        );
    }

    public function showPerspective(int $id)
    {
        $perspective = $this->perspectiveService->find($id);
        if (! $perspective) return redirect()->to($this->perspectivesLink)->with('error', 'Perspective not found.');
        helper('form');

        return $this->render(
            $this->viewPrefix . '_show_perspective',
            array_merge($this->commonData, ['perspective' => $perspective])
        );
    }

    public function editPerspective(int $id)
    {
        $perspective = $this->perspectiveService->find($id);
        if (! $perspective) return redirect()->to($this->perspectivesLink)->with('error', 'Perspective not found.');
        helper('form');

        return $this->render(
            $this->viewPrefix . '_edit_perspective',
            array_merge($this->commonData, ['perspective' => $perspective])
        );
    }

    public function updatePerspective(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        $result = $this->perspectiveService->validateAndUpdate(
            $id,
            $this->request->getPost(),
            auth()->id()
        );

        if (! $result['success']) {
            if (! empty($result['errors'])) {
                return $this->failResponse($isHtmx, $result['errors']);
            }
            return $this->failResponse($isHtmx, [$result['message'] ?? 'Perspective could not be updated.']);
        }

        return $this->successResponse($isHtmx, 'Perspective updated successfully.', 'Perspective updated successfully.');
    }

    public function deletePerspective(int $id)
    {
        $perspective = $this->perspectiveService->find($id);
        if (! $perspective) return redirect()->to($this->perspectivesLink)->with('error', 'Perspective not found.');
        helper('form');

        return $this->render(
            $this->viewPrefix . '_remove_perspective',
            array_merge($this->commonData, ['perspective' => $perspective])
        );
    }

    public function removePerspective(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $ok     = $this->perspectiveService->delete($id);

        return $this->booleanResponse(
            $ok,
            $isHtmx,
            'Perspective removed successfully.',
            'Perspective could not be removed.'
        );
    }

    public function togglePerspective(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $ok     = $this->perspectiveService->toggleActive($id, auth()->id());

        return $this->booleanResponse(
            $ok,
            $isHtmx,
            'Perspective status updated.',
            'Could not change perspective status.'
        );
    }

    public function updatePerspectiveOrder()
    {
        $data       = $this->request->getJSON(true);
        $orderedIds = $data['ids'] ?? [];

        if (! empty($orderedIds) && $this->perspectiveService->reorder($orderedIds)) {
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