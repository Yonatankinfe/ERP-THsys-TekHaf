<?php

namespace App\Modules\Bsc\Controllers;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use Bonfire\Core\AdminController;
use App\Modules\Bsc\Models\BscPeriodsModel;
use App\Modules\Bsc\Services\PeriodService;

class BscPeriodsController extends AdminController
{
    protected $theme      = 'Admin';
    protected $viewPrefix = 'App\Modules\Bsc\Views\setting\\';

    protected $adminLink;
    protected $periodsLink;

    private PeriodService $periodService;
    private $periodModel;

    protected $commonData = [];

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        $this->adminLink     = site_url(ADMIN_AREA . '/settings/bsc/');
        $this->periodsLink   = site_url(ADMIN_AREA . '/settings/bsc/periods/');

        $this->periodService = service('periodService');
        $this->periodModel   = new BscPeriodsModel();

        $this->commonData = [
            'adminLink'   => $this->adminLink,
            'periodsLink' => $this->periodsLink,
        ];
    }

    public function addPeriod()
    {
        helper('form');

        return $this->render($this->viewPrefix . '_add_period', $this->commonData);
    }

    public function storePeriod()
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        $result = $this->periodService->validateAndSave($this->request->getPost());

        if (! $result['success']) {
            return $this->failResponse($isHtmx, $result['errors'] ?? [$result['message'] ?? 'Period could not be saved.']);
        }

        return $this->successResponse($isHtmx, 'Period saved successfully.', 'Period saved successfully.');
    }

    public function showPeriod(int $id)
    {
        $period = $this->periodService->find($id);
        if (! $period) return redirect()->to($this->periodsLink)->with('error', 'Period not found.');
        helper('form');

        return $this->render(
            $this->viewPrefix . '_show_period',
            array_merge($this->commonData, ['period' => $period])
        );
    }

    public function editPeriod(int $id)
    {
        $period = $this->periodService->find($id);
        if (! $period) return redirect()->to($this->periodsLink)->with('error', 'Period not found.');
        helper('form');

        return $this->render(
            $this->viewPrefix . '_edit_period',
            array_merge($this->commonData, ['period' => $period])
        );
    }

    public function updatePeriod(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        $result = $this->periodService->validateAndUpdate($id, $this->request->getPost());

        if (! $result['success']) {
            if (! empty($result['errors'])) {
                return $this->failResponse($isHtmx, $result['errors']);
            }
            return $this->failResponse($isHtmx, [$result['message'] ?? 'Period could not be updated.']);
        }

        return $this->successResponse($isHtmx, 'Period updated successfully.', 'Period updated successfully.');
    }

    public function deletePeriod(int $id)
    {
        $period = $this->periodService->find($id);
        if (! $period) return redirect()->to($this->periodsLink)->with('error', 'Period not found.');
        helper('form');

        return $this->render(
            $this->viewPrefix . '_remove_period',
            array_merge($this->commonData, ['period' => $period])
        );
    }

    public function removePeriod(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $ok     = $this->periodService->delete($id);

        return $this->booleanResponse(
            $ok,
            $isHtmx,
            'Period removed successfully.',
            'Period could not be removed.'
        );
    }

    public function togglePeriod(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $ok     = $this->periodService->toggle($id);

        return $this->booleanResponse(
            $ok,
            $isHtmx,
            'Period status updated successfully.',
            'Period status could not be updated.'
        );
    }

    public function updatePeriodOrder()
    {
        $data       = $this->request->getJSON(true);
        $orderedIds = $data['ids'] ?? [];

        if (! empty($orderedIds) && $this->periodService->reorder($orderedIds)) {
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