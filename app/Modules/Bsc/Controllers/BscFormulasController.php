<?php

namespace App\Modules\Bsc\Controllers;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use Bonfire\Core\AdminController;
use App\Modules\Bsc\Models\BscFormulasModel;
use App\Modules\Bsc\Services\FormulaService;

class BscFormulasController extends AdminController
{
    protected $theme      = 'Admin';
    protected $viewPrefix = 'App\Modules\Bsc\Views\setting\\';

    protected $adminLink;
    protected $formulasLink;

    private FormulaService $formulaService;

    protected $commonData = [];

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        $this->adminLink      = site_url(ADMIN_AREA . '/settings/bsc/');
        $this->formulasLink   = site_url(ADMIN_AREA . '/settings/bsc/formulas/');

        $this->formulaService = service('formulaService');

        $this->commonData = [
            'adminLink'    => $this->adminLink,
            'formulasLink' => $this->formulasLink,
        ];
    }

    public function addFormula()
    {
        helper('form');

        return $this->render($this->viewPrefix . '_add_formula', $this->commonData);
    }

    public function storeFormula()
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        $result = $this->formulaService->validateAndSave($this->request->getPost());

        if (! $result['success']) {
            return $this->failResponse($isHtmx, $result['errors'] ?? [$result['message'] ?? 'Formula could not be saved.']);
        }

        return $this->successResponse($isHtmx, 'Formula saved successfully.', 'Formula saved successfully.');
    }

    public function showFormula(int $id)
    {
        $formula = $this->formulaService->find($id);
        if (! $formula) return redirect()->to($this->formulasLink)->with('error', 'Formula not found.');
        helper('form');

        return $this->render(
            $this->viewPrefix . '_show_formula',
            array_merge($this->commonData, ['formula' => $formula])
        );
    }

    public function editFormula(int $id)
    {
        $formula = $this->formulaService->find($id);
        if (! $formula) return redirect()->to($this->formulasLink)->with('error', 'Formula not found.');
        helper('form');

        return $this->render(
            $this->viewPrefix . '_edit_formula',
            array_merge($this->commonData, ['formula' => $formula])
        );
    }

    public function updateFormula(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        $result = $this->formulaService->validateAndUpdate($id, $this->request->getPost());

        if (! $result['success']) {
            if (! empty($result['errors'])) {
                return $this->failResponse($isHtmx, $result['errors']);
            }
            return $this->failResponse($isHtmx, [$result['message'] ?? 'Formula could not be updated.']);
        }

        return $this->successResponse($isHtmx, 'Formula updated successfully.', 'Formula updated successfully.');
    }

    public function deleteFormula(int $id)
    {
        $formula = $this->formulaService->find($id);
        if (! $formula) return redirect()->to($this->formulasLink)->with('error', 'Formula not found.');
        helper('form');

        return $this->render(
            $this->viewPrefix . '_remove_formula',
            array_merge($this->commonData, ['formula' => $formula])
        );
    }

    public function removeFormula(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $ok     = $this->formulaService->delete($id);

        return $this->booleanResponse(
            $ok,
            $isHtmx,
            'Formula removed successfully.',
            'Formula could not be removed.'
        );
    }

    public function toggleFormula(int $id)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';
        $ok     = $this->formulaService->toggle($id);

        return $this->booleanResponse(
            $ok,
            $isHtmx,
            'Formula status updated successfully.',
            'Formula status could not be updated.'
        );
    }

    public function updateFormulaOrder()
    {
        $data       = $this->request->getJSON(true);
        $orderedIds = $data['ids'] ?? [];

        if (! empty($orderedIds) && $this->formulaService->reorder($orderedIds)) {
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