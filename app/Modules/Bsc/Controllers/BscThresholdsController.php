<?php

namespace App\Modules\Bsc\Controllers;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use Bonfire\Core\AdminController;
use App\Modules\Bsc\Models\BscThresholdsModel;
use App\Modules\Bsc\Services\ThresholdService;

class BscThresholdsController extends AdminController
{
    protected $theme      = 'Admin';
    protected $viewPrefix = 'App\Modules\Bsc\Views\setting\\';

    protected $adminLink;
    protected $thresholdsLink;

    private ThresholdService $thresholdService;
    private $thresholdModel;

    protected $commonData = [];

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        $this->adminLink       = site_url(ADMIN_AREA . '/settings/bsc/');
        $this->thresholdsLink  = site_url(ADMIN_AREA . '/settings/bsc/thresholds/');

        $this->thresholdService = service('thresholdService');
        $this->thresholdModel   = new BscThresholdsModel();

        $this->commonData = [
            'adminLink'      => $this->adminLink,
            'thresholdsLink' => $this->thresholdsLink,
        ];
    }

    public function addThreshold()
    {
        helper('form');

        return $this->render(
            $this->viewPrefix . '_add_threshold',
            array_merge($this->commonData, [
                'nextSortOrder' => $this->thresholdModel->getNextSortOrder(),
            ])
        );
    }

    public function storeThreshold()
    {
        $isHtmx     = $this->request->getHeaderLine('HX-Request') === 'true';
        $thresholds = $this->request->getPost('thresholds');

        if (empty($thresholds)) {
            return $this->failResponse($isHtmx, ['thresholds' => 'Please add at least one threshold.']);
        }

        $result = $this->thresholdService->validateAndSaveBatch($thresholds, auth()->id());

        if (! $result['success']) {
            return $this->failResponse($isHtmx, $result['errors']);
        }

        return $this->successResponse(
            $isHtmx,
            $result['count'] . ' threshold(s) saved successfully!',
            'Thresholds saved successfully'
        );
    }

    public function showThreshold(int $id)
    {
        $threshold = $this->thresholdService->find($id);
        if (! $threshold) return redirect()->to($this->thresholdsLink)->with('error', 'Threshold not found.');
        helper('form');

        return $this->render(
            $this->viewPrefix . '_show_threshold',
            array_merge($this->commonData, ['threshold' => $threshold])
        );
    }

    public function editThreshold(int $id)
    {
        $threshold = $this->thresholdService->find($id);
        if (! $threshold) return redirect()->to($this->thresholdsLink)->with('error', 'Threshold not found.');
        helper('form');

        return $this->render(
            $this->viewPrefix . '_edit_threshold',
            array_merge($this->commonData, ['threshold' => $threshold])
        );
    }

    public function updateThreshold(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        $result = $this->thresholdService->validateAndUpdate(
            $id,
            $this->request->getPost(),
            auth()->id()
        );

        if (! $result['success']) {
            if (! empty($result['errors'])) {
                return $this->failResponse($isHtmx, $result['errors']);
            }
            return $this->failResponse($isHtmx, [$result['message'] ?? 'Threshold could not be updated.']);
        }

        return $this->successResponse($isHtmx, 'Threshold updated successfully.', 'Threshold updated successfully.');
    }

    public function deleteThreshold(int $id)
    {
        $threshold = $this->thresholdService->find($id);
        if (! $threshold) return redirect()->to($this->thresholdsLink)->with('error', 'Threshold not found.');
        helper('form');

        return $this->render(
            $this->viewPrefix . '_remove_threshold',
            array_merge($this->commonData, ['threshold' => $threshold])
        );
    }

    public function removeThreshold(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $ok     = $this->thresholdService->delete($id);

        return $this->booleanResponse(
            $ok,
            $isHtmx,
            'Threshold removed successfully.',
            'Threshold could not be removed.'
        );
    }

    public function updateThresholdOrder()
    {
        $data       = $this->request->getJSON(true);
        $orderedIds  = $data['ids'] ?? [];

        if (! empty($orderedIds) && $this->thresholdService->reorder($orderedIds)) {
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