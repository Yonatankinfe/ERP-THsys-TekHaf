<?php

namespace App\Modules\Crm\Controllers;

use Config\Services;
use Bonfire\Core\AdminController;
use App\Modules\Crm\Services\AftersalesService;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class AftersalesController extends AdminController
{
    protected AftersalesService $aftersalesService;
    protected $backLink;
    protected $AftersalesFilter;
    protected $adminLink;
    protected $theme = 'Admin';
    protected $viewPrefix  = 'App\Modules\Crm\Views\\';
    protected $modelPrefix = 'App\Modules\Crm\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        $this->AftersalesFilter  = model($this->modelPrefix . 'AftersalesFilter');
        $this->aftersalesService = new AftersalesService();
        $this->adminLink         = site_url(ADMIN_AREA . '/crm/aftersales/');
        $this->backLink          = site_url(ADMIN_AREA . '/crm/aftersales');
    }

    /**
     * 
     */
    public function list()
    {
        if (!auth()->user()->can('aftersales.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $filters = [
            'search'   => trim((string) $this->request->getGet('search')),
            'status'   => $this->request->getGet('status'),
            'priority' => $this->request->getGet('priority'),
            'type'     => $this->request->getGet('type'),
        ];

        $listData = $this->aftersalesService->getListData($filters);

        $data = [
            'aftersales' => $listData['cases'],
            'stats'      => $listData['stats'],
            'adminLink'  => $this->adminLink,
            'filters'    => $filters,
        ];

        $view = $this->request->hasHeader('HX-Request')
            ? $this->viewPrefix . 'aftersales/_table'
            : $this->viewPrefix . 'aftersales/list';

        return $this->render($view, $data);
    }

    /**
     * 
     */
    public function show($hash = null)
    {
        if (!auth()->user()->can('aftersales.list')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $case = $this->aftersalesService->getCaseByHash($hash);
        if (!$case) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.resourceNotFound', [lang('Hr.leave')]));
        }

        $data = [
            'adminLink'    => $this->adminLink,
            'backLink'     => $this->backLink,
            'staffMembers' => $this->aftersalesService->getStaffMembers(),
            'case'         => $case,
        ];

        return $this->render($this->viewPrefix . 'aftersales/show', $data);
    }

    public function create()
    {
        if (!auth()->user()->can('aftersales.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $this->getHugeRTE();
        helper('form');

        $data = [
            'adminLink'    => $this->adminLink,
            'backLink'     => $this->backLink,
            'vehicles'     => $this->aftersalesService->getVehiclesModel()->getAllVehicles(),
            'staffMembers' => $this->aftersalesService->getStaffMembers(),
            'case'         => null,
            'isEdit'       => false,
        ];

        return $this->render($this->viewPrefix . 'aftersales/form', $data);
    }

    public function edit($hash = null)
    {
        if (!auth()->user()->can('aftersales.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $case = $this->aftersalesService->getCaseByHash($hash);
        if (!$case) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.resourceNotFound', [lang('Hr.leave')]));
        }

        $this->getHugeRTE();
        helper('form');

        $data = [
            'adminLink'    => $this->adminLink,
            'backLink'     => $this->backLink,
            'vehicles'     => $this->aftersalesService->getVehiclesModel()->getAllVehicles(),
            'staffMembers' => $this->aftersalesService->getStaffMembers(),
            'case'         => $case,
            'isEdit'       => true,
        ];

        return $this->render($this->viewPrefix . 'aftersales/form', $data);
    }

    // ----- Write actions -----

    public function save()
    {
        if (!auth()->user()->can('aftersales.create')) {
            return $this->deny('aftersales.create');
        }

        $data = [
            'customer_id'           => $this->request->getPost('customer_id'),
            'vehicle_id'            => $this->request->getPost('vehicle_id'),
            'request_type'          => $this->request->getPost('request_type'),
            'warranty_id'           => $this->request->getPost('warranty_period') ?: null,
            'description'           => $this->request->getPost('description'),
            'priority'              => $this->request->getPost('priority') ?: 'Medium',
            'status'                => $this->request->getPost('status') ?: 'Open',
            'request_date'          => $this->request->getPost('request_date'),
            'assigned_person'       => $this->request->getPost('assigned_staff_id'),
            'financial_document_id' => $this->request->getPost('financial_document_id') ?: null,
        ];

        $result = $this->aftersalesService->createCase($data);

        if (!$result['success']) {
            return $this->failureRedirect($result['errors'] ?? []);
        }

        $redirect = $this->adminLink . 'edit/' . $result['hash_id'];

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success'  => true,
                'message'  => $result['message'],
                'hash_id'  => $result['hash_id'],
                'redirect' => $redirect,
            ]);
        }

        return redirect()->to($redirect)->with('message', $result['message']);
    }

    // ============================================================
    // FOLLOW-UPS  (HTMX modal pattern — mirrors addEmployeeEducation)
    // ============================================================

    public function addFollowup(string $caseHash)
    {
        if (!auth()->user()->can('aftersales.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $case = $this->aftersalesService->getCaseByHash($caseHash);
        if (!$case) {
            return redirect()->to($this->adminLink)->with('error', 'Case not found.');
        }


        helper('form');

        return $this->render($this->viewPrefix . 'aftersales/_add_followup', [
            'adminLink'    => $this->adminLink,
            'case'         => $case,
            'staffMembers' => $this->aftersalesService->getStaffMembers(),
        ]);
    }



    public function storeFollowup(string $caseHash)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        if (!auth()->user()->can('aftersales.create')) {
            return $this->jsonDeny();
        }

        $case = $this->aftersalesService->getCaseByHash($caseHash);
        if (!$case) {
            if ($isHtmx) return $this->response->setBody(alert('danger', 'Case not found.'));
            return redirect()->back()->with('error', 'Case not found.');
        }

        $model = model('App\Modules\Crm\Models\AftersalesFollowupModel');

        $data = [
            'hash_id'             => $model->generateUniqueHashId(),
            'request_id'          => $case['id'],
            'followup_date'       => $this->request->getPost('followup_date'),
            'followup_time'       => $this->request->getPost('followup_time') ?: null,
            'followup_by'         => $this->request->getPost('followup_by'),
            'method'              => $this->request->getPost('method'),
            'status'              => $this->request->getPost('status') ?: 'Pending',
            'notes'               => $this->request->getPost('notes'),
            'duration'            => $this->request->getPost('duration') ?: null,
            'satisfaction_rating' => $this->request->getPost('satisfaction_rating') ?: null,
            'next_action'         => $this->request->getPost('next_action') ?: null,
            'next_followup_date'  => $this->request->getPost('next_followup_date')
                ? date('Y-m-d H:i:s', strtotime($this->request->getPost('next_followup_date')))
                : null,
            'created_by'          => auth()->user()->employee_id ?? auth()->id(),
        ];

        if (!$model->insert($data)) {
            $errors = $model->errors();
            if ($isHtmx) {
                return $this->response->setStatusCode(422)->setBody(
                    alert('danger', implode(' | ', $errors ?: ['Could not save follow-up.']))
                );
            }
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        if ($isHtmx) {
            // Return an empty div that closes the modal, and trigger the timeline refresh via header
            return $this->response
                ->setHeader('HX-Trigger', 'followup:changed')
                ->setBody('<div _="on load call closeModal()"></div>');
        }

        return redirect()->to($this->adminLink . 'show/' . $caseHash)
            ->with('message', 'Follow-up added successfully.');
    }

    public function showFollowup(string $followupHash)
    {
        if (!auth()->user()->can('aftersales.list')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $model    = model('App\Modules\Crm\Models\AftersalesFollowupModel');
        $followup = $model->getByHash($followupHash);

        if (!$followup) {
            return $this->response->setBody(alert('danger', 'Follow-up not found.'));
        }

        return $this->render($this->viewPrefix . 'aftersales/_show_followup', [
            'adminLink' => $this->adminLink,
            'followup'  => $followup,
        ]);
    }

    public function editFollowup(string $followupHash)
    {
        if (!auth()->user()->can('aftersales.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $model    = model('App\Modules\Crm\Models\AftersalesFollowupModel');
        $followup = $model->getByHash($followupHash);

        if (!$followup) {
            return $this->response->setBody(alert('danger', 'Follow-up not found.'));
        }

        helper('form');

        return $this->render($this->viewPrefix . 'aftersales/_edit_followup', [
            'adminLink'    => $this->adminLink,
            'followup'     => $followup,
            'staffMembers' => $this->aftersalesService->getStaffMembers(),
        ]);
    }


    public function deleteFollowup(string $followupHash)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        if (!auth()->user()->can('aftersales.create')) {
            return $this->jsonDeny();
        }

        $model    = model('App\Modules\Crm\Models\AftersalesFollowupModel');
        $existing = $model->getByHash($followupHash);

        if (!$existing) {
            return $this->jsonDeny();
        }

        $model->delete($existing->followup_id);

        if ($isHtmx) {
            $case = $this->aftersalesService->getCaseById((int) $existing->request_id);
            if ($case) {
                return $this->response->setBody($this->renderFollowupListFragment($case['hash_id']));
            }
        }

        return redirect()->back()->with('message', 'Follow-up deleted.');
    }

    public function confirmDeleteFollowup(string $followupHash)
{
    if (!auth()->user()->can('aftersales.create')) {
        return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
    }

    $model    = model('App\Modules\Crm\Models\AftersalesFollowupModel');
    $followup = $model->getByHash($followupHash);

    if (!$followup) {
        return $this->response->setBody(alert('danger', 'Follow-up not found.'));
    }

    helper('form');

    return $this->render($this->viewPrefix . 'aftersales/_delete_followup', [
        'adminLink' => $this->adminLink,
        'followup'  => $followup,
    ]);
}
 public function updateFollowup(string $followupHash)
    {
        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        if (!auth()->user()->can('aftersales.create')) {
            return $this->jsonDeny();
        }

        $model    = model('App\Modules\Crm\Models\AftersalesFollowupModel');
        $existing = $model->getByHash($followupHash);

        if (!$existing) {
            if ($isHtmx) return $this->response->setBody(alert('danger', 'Follow-up not found.'));
            return redirect()->back()->with('error', 'Follow-up not found.');
        }

        $data = [
            'followup_date'       => $this->request->getPost('followup_date'),
            'followup_time'       => $this->request->getPost('followup_time') ?: null,
            'followup_by'         => $this->request->getPost('followup_by'),
            'method'              => $this->request->getPost('method'),
            'status'              => $this->request->getPost('status'),
            'notes'               => $this->request->getPost('notes'),
            'duration'            => $this->request->getPost('duration') ?: null,
            'satisfaction_rating' => $this->request->getPost('satisfaction_rating') ?: null,
            'next_action'         => $this->request->getPost('next_action') ?: null,
            'next_followup_date'  => $this->request->getPost('next_followup_date')
                ? date('Y-m-d H:i:s', strtotime($this->request->getPost('next_followup_date')))
                : null,
        ];

        if (!$model->update($existing->followup_id, $data)) {
            $errors = $model->errors();
            if ($isHtmx) {
                return $this->response->setStatusCode(422)->setBody(
                    alert('danger', implode(' | ', $errors ?: ['Could not update follow-up.']))
                );
            }
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        if ($isHtmx) {
            return $this->response
                ->setHeader('HX-Trigger', 'followup:changed')
                ->setBody('<div _="on load call closeModal()"></div>');
        }

        return redirect()->back()->with('message', 'Follow-up updated successfully.');
    }

    public function followupList(string $caseHash)
    {
        return $this->response->setBody($this->renderFollowupListFragment($caseHash));
    }

    /**
     * Renders the follow-up list fragment (used for OOB swaps).
     */
    private function renderFollowupListFragment(string $caseHash): string
    {
        $case = $this->aftersalesService->getCaseByHash($caseHash);
        if (!$case) {
            return '';
        }

        $model     = model('App\Modules\Crm\Models\AftersalesFollowupModel');
        $followUps = $model->listForRequest((int) $case['id']);

        return view($this->viewPrefix . 'aftersales/_followup_list', [
            'adminLink' => $this->adminLink,
            'caseHash'  => $caseHash,
            'followUps' => $followUps,
        ]);
    }

    public function update($hash = null)
    {
        if (!auth()->user()->can('aftersales.create')) {
            return $this->deny('aftersales.create');
        }

        $data = [
            'customer_id'           => $this->request->getPost('customer_id'),
            'vehicle_id'            => $this->request->getPost('vehicle_id'),
            'request_type'          => $this->request->getPost('request_type'),
            'warranty_id'           => $this->request->getPost('warranty_period') ?: null,
            'description'           => $this->request->getPost('description'),
            'request_date'          => $this->request->getPost('request_date'),
            'financial_document_id' => $this->request->getPost('financial_document_id') ?: null,
        ];

        if ($newAssignee = $this->request->getPost('assigned_staff_id')) {
            $data['assigned_person'] = $newAssignee;
        }

        $result = $this->aftersalesService->updateCase($hash, $data);

        if (!$result['success']) {
            if (($result['code'] ?? 0) === 404) {
                if ($this->request->isAJAX()) {
                    return $this->response->setStatusCode(404)->setJSON($result);
                }
                return redirect()->to($this->adminLink)->with('error', $result['message']);
            }
            return $this->failureRedirect($result['errors'] ?? []);
        }

        $redirect = $this->adminLink . 'edit/' . $hash;

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success'  => true,
                'message'  => $result['message'],
                'redirect' => $redirect,
            ]);
        }

        return redirect()->to($redirect)->with('message', $result['message']);
    }

    public function changeStatus($hash = null)
    {
        if (!auth()->user()->can('aftersales.create')) {
            return $this->jsonDeny();
        }

        $result = $this->aftersalesService->changeSimpleField(
            $hash, 'status', 'status',
            ['Open', 'In Progress', 'Closed'],
            'changed status to',
            (string) $this->request->getPost('value')
        );

        return $this->respondSimple($result);
    }

    public function changePriority($hash = null)
    {
        if (!auth()->user()->can('aftersales.create')) {
            return $this->jsonDeny();
        }

        $result = $this->aftersalesService->changeSimpleField(
            $hash, 'priority', 'priority',
            ['Low', 'Medium', 'High', 'Urgent'],
            'changed priority to',
            (string) $this->request->getPost('value')
        );

        return $this->respondSimple($result);
    }

    public function assign($hash = null)
    {
        if (!auth()->user()->can('aftersales.create')) {
            return $this->jsonDeny();
        }

        $result = $this->aftersalesService->assignStaff(
            $hash,
            (int) $this->request->getPost('staff_id')
        );

        return $this->respondSimple($result);
    }

    public function addNote($hash = null)
    {
        if (!auth()->user()->can('aftersales.list')) {
            return $this->jsonDeny();
        }

        $result = $this->aftersalesService->addNote(
            $hash,
            (string) $this->request->getPost('note')
        );

        return $this->respondSimple($result);
    }

    public function getActivities($hash = null)
    {
        $result = $this->aftersalesService->getActivities(
            $hash,
            $this->request->getGet('type') ?: 'all'
        );

        if (!$result['success']) {
            return $this->response->setStatusCode($result['code'] ?? 404)->setJSON($result);
        }

        return $this->response->setJSON($result);
    }

    // ----- Autocomplete endpoints -----

    public function invoiceAutocomplete()
    {
        return $this->response->setJSON(
            $this->aftersalesService->searchInvoices((string) $this->request->getGet('term'))
        );
    }

    public function getInvoiceDetails($id = null)
    {
        if (empty($id)) {
            return $this->response->setJSON(['error' => 'Missing invoice id']);
        }

        $details = $this->aftersalesService->getInvoiceDetails((int) $id);
        if (!$details) {
            return $this->response->setJSON(['error' => 'Invoice not found']);
        }

        return $this->response->setJSON($details);
    }

    public function staffAutocomplete()
    {
        if (!$this->request->isAJAX()) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
        }
        return $this->response->setJSON(
            $this->aftersalesService->searchStaff((string) $this->request->getGet('term'))
        );
    }

    public function clientAutocomplete()
    {
        if (!$this->request->isAJAX()) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
        }
        return $this->response->setJSON(
            $this->aftersalesService->searchClients((string) $this->request->getGet('term'))
        );
    }

    // ----- Delete -----

    public function delete(int $leaveId)
    {
        if (!auth()->user()->can('Aftersales.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $model = $this->aftersalesService->getAftersalesModel();
        $leave = $model->find($leaveId);
        if ($leave === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Hr.leave')]));
        }
        if (!$model->delete($leave->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', [lang('Hr.leave')]));
    }

    public function deleteBatch()
    {
        if (!auth()->user()->can('Aftersales.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');
        if (empty($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.resourcesNotSelected', [lang('Hr.Aftersales')]));
        }

        if (!$this->aftersalesService->getAftersalesModel()->delete(array_keys($ids))) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourcesDeleted', [lang('Hr.Aftersales')]));
    }

    // ----- Exports -----

    public function exportData()
    {
        if (!auth()->user()->can('aftersales.list')) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => lang('Bonfire.notAuthorized')]);
        }

        $rows = $this->getExportRows();

        return $this->response->setJSON([
            'success' => true,
            'headers' => $this->exportHeaders(),
            'rows'    => array_map([$this, 'exportRowValues'], $rows),
        ]);
    }

    public function exportCsv()
    {
        if (!auth()->user()->can('aftersales.list')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $rows     = $this->getExportRows();
        $filename = 'aftersales-' . date('Y-m-d-His') . '.csv';

        $output = fopen('php://temp', 'w+');
        fwrite($output, "\xEF\xBB\xBF");
        fputcsv($output, $this->exportHeaders());
        foreach ($rows as $row) {
            fputcsv($output, $this->exportRowValues($row));
        }
        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($csv);
    }

    public function exportExcel()
    {
        if (!auth()->user()->can('aftersales.list')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $rows    = $this->getExportRows();
        $headers = $this->exportHeaders();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('After-sales');
        $sheet->fromArray($headers, null, 'A1');

        $lastCol = Coordinate::stringFromColumnIndex(count($headers));
        $sheet->getStyle('A1:' . $lastCol . '1')->getFont()->setBold(true);
        $sheet->getStyle('A1:' . $lastCol . '1')->getFill()
            ->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('EFEFEF');

        $rowIndex = 2;
        foreach ($rows as $row) {
            $sheet->fromArray($this->exportRowValues($row), null, 'A' . $rowIndex);
            $rowIndex++;
        }

        foreach (range('A', $lastCol) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = 'aftersales-' . date('Y-m-d-His') . '.xlsx';

        $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'max-age=0');

        $writer = new Xlsx($spreadsheet);
        ob_start();
        $writer->save('php://output');
        $excelOutput = ob_get_clean();

        return $this->response->setBody($excelOutput);
    }

    public function request()
    {
        helper('form');
        return $this->render($this->viewPrefix . 'aftersales/_new_case', [
            'adminLink' => $this->adminLink,
        ]);
    }

    public function validateField(string $fieldName): string
    {
        $validation = Services::validation();
        $validation->setRules(
            $this->aftersalesService->getAftersalesModel()->getValidationRules(['only' => [$fieldName, 'id']])
        );
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    // ----- Private helpers (response formatting only) -----

    private function getExportRows(): array
    {
        $hashIds = $this->request->getGet('hash_ids') ?? [];
        $hashIds = is_array($hashIds) ? array_filter($hashIds) : [];

        $filters = [
            'search'   => trim((string) $this->request->getGet('search')),
            'status'   => $this->request->getGet('status'),
            'priority' => $this->request->getGet('priority'),
            'type'     => $this->request->getGet('type'),
        ];

        return $this->aftersalesService->getExportRows($hashIds, $filters);
    }

    private function exportHeaders(): array
    {
        return ['Case ID', 'Type', 'Customer', 'Phone', 'Vehicle', 'Plate Number', 'Priority', 'Status', 'Assigned To', 'Created At'];
    }

    private function exportRowValues(array $row): array
    {
        $vehicleText = trim(($row['vehicle_brand'] ?? '') . ' ' . ($row['vehicle_model'] ?? ''));
        $staffName   = trim(($row['staff_first_name'] ?? '') . ' ' . ($row['staff_last_name'] ?? ''));

        return [
            substr($row['hash_id'], 0, 8),
            $row['request_type'],
            $row['customer_name'] ?? '',
            $row['customer_phone'] ?? '',
            $vehicleText,
            $row['plate_number'] ?? '',
            $row['priority'],
            $row['status'],
            $staffName ?: 'Unassigned',
            $row['created_at'],
        ];
    }

    private function getHugeRTE(): void
    {
        $viewMeta = service('viewMeta');
        $viewMeta->addScript([
            'src'             => 'https://cdn.jsdelivr.net/npm/hugerte@1/hugerte.min.js',
            'referrerpolicy'  => 'origin',
        ]);

        $script = view('\App\Modules\Crm\Views\aftersales\_hugerte', [
            'locale' => $this->request->getLocale(),
            'url'    => $this->adminLink . 'validateField/content',
        ]);

        $viewMeta->addRawScript($script);
    }

    private function deny(string $permission)
    {
        if ($this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => lang('Bonfire.notAuthorized'),
            ]);
        }
        return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
    }

    private function jsonDeny()
    {
        return $this->response->setStatusCode(403)->setJSON([
            'success' => false,
            'message' => lang('Bonfire.notAuthorized'),
        ]);
    }

    private function failureRedirect(array $errors)
    {
        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'errors' => $errors]);
        }
        return redirect()->back()->withInput()->with('errors', $errors);
    }

    private function respondSimple(array $result)
    {
        if (isset($result['code'])) {
            return $this->response->setStatusCode($result['code'])->setJSON($result);
        }
        return $this->response->setJSON($result);
    }
}