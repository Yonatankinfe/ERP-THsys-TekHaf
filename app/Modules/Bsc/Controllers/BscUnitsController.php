<?php

namespace App\Modules\Bsc\Controllers;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use Bonfire\Core\AdminController;
use App\Modules\Bsc\Models\BscUnitsModel;
use App\Modules\Bsc\Services\UnitService;

class BscUnitsController extends AdminController
{
    protected $theme      = 'Admin';
    protected $viewPrefix = 'App\Modules\Bsc\Views\setting\\';

    protected $adminLink;
    protected $unitsLink;

    private UnitService $unitService;

    protected $commonData = [];

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        $this->adminLink   = site_url(ADMIN_AREA . '/settings/bsc/');
        $this->unitsLink   = site_url(ADMIN_AREA . '/settings/bsc/units/');

        $this->unitService = service('unitService');

        $this->commonData = [
            'adminLink' => $this->adminLink,
            'unitsLink' => $this->unitsLink,
        ];
    }

    public function addUnit()
    {
        helper('form');

        return $this->render($this->viewPrefix . '_add_unit', $this->commonData);
    }

    public function storeUnit()
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        $result = $this->unitService->validateAndSave($this->request->getPost());

        if (! $result['success']) {
            return $this->failResponse($isHtmx, $result['errors'] ?? [$result['message'] ?? 'Unit could not be saved.']);
        }

        return $this->successResponse($isHtmx, 'Unit saved successfully.', 'Unit saved successfully.');
    }

    public function showUnit(int $id)
    {
        $unit = $this->unitService->find($id);
        if (! $unit) return redirect()->to($this->unitsLink)->with('error', 'Unit not found.');
        helper('form');

        return $this->render(
            $this->viewPrefix . '_show_unit',
            array_merge($this->commonData, ['unit' => $unit])
        );
    }

    public function editUnit(int $id)
    {
        $unit = $this->unitService->find($id);
        if (! $unit) return redirect()->to($this->unitsLink)->with('error', 'Unit not found.');
        helper('form');

        return $this->render(
            $this->viewPrefix . '_edit_unit',
            array_merge($this->commonData, ['unit' => $unit])
        );
    }

    public function updateUnit(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        $result = $this->unitService->validateAndUpdate($id, $this->request->getPost());

        if (! $result['success']) {
            if (! empty($result['errors'])) {
                return $this->failResponse($isHtmx, $result['errors']);
            }
            return $this->failResponse($isHtmx, [$result['message'] ?? 'Unit could not be updated.']);
        }

        return $this->successResponse($isHtmx, 'Unit updated successfully.', 'Unit updated successfully.');
    }

    public function deleteUnit(int $id)
    {
        $unit = $this->unitService->find($id);
        if (! $unit) return redirect()->to($this->unitsLink)->with('error', 'Unit not found.');
        helper('form');

        return $this->render(
            $this->viewPrefix . '_remove_unit',
            array_merge($this->commonData, ['unit' => $unit])
        );
    }

    public function removeUnit(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $ok     = $this->unitService->delete($id);

        return $this->booleanResponse($isHtmx, $ok, 'Unit removed successfully.', 'Unit could not be removed.');
    }

    public function toggleUnit(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $ok     = $this->unitService->toggle($id);

        return $this->booleanResponse($isHtmx, $ok, 'Unit status updated successfully.', 'Unit status could not be updated.');
    }

    public function updateUnitOrder()
    {
        $data       = $this->request->getJSON(true);
        $orderedIds = $data['ids'] ?? [];

        if (! empty($orderedIds) && $this->unitService->reorder($orderedIds)) {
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

    private function booleanResponse(bool $isHtmx, bool $ok, string $successMsg, string $failMsg)
    {
        if ($ok) {
            return $this->successResponse($isHtmx, $successMsg, $successMsg);
        }
        return $this->failResponse($isHtmx, [$failMsg]);
    }
}