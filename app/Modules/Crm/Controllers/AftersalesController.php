<?php

namespace App\Modules\Crm\Controllers;

use Config\Services;
use CodeIgniter\HTTP\RedirectResponse;
use App\Modules\Crm\Entities\Aftersale;
use App\Modules\Company\Models\LeaveTypeModel;
use Bonfire\Core\AdminController;
use App\Modules\Crm\Models\LeaveBalanceModel;
use App\Modules\Crm\Models\AftersalesModel;
use App\Modules\Crm\Models\AftersalesActivityModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use App\Modules\Branches\Models\BranchesModel;
use App\Modules\Departments\Models\DepartmentsModel;
use App\Modules\Documents\Models\DocumentsModel;
use App\Modules\Hr\Models\DocumentTypeModel;
use App\Modules\Hr\Models\LeavePlanModel;
use App\Modules\Clients\Models\ClientModel;
use App\Modules\Hr\Models\LeaveBalanceYearlyModel;
use App\Modules\Hr\Models\LeavePlanDateModel;
use App\Modules\Hr\Models\PositionsModel;
use App\Modules\Vehicles\Models\VehiclesModel;
use Psr\Log\LoggerInterface;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use App\Modules\Company\Models\HolidaysModel;
use App\Modules\Company\Models\CompanyWorkSettingsModel;
use App\Modules\Hr\Models\EmployeesModel;
use CodeIgniter\I18n\Time;
use Bonfire\Users\Models\UserModel;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;


class AftersalesController extends AdminController
{
    /**
     * Client model instance
     *
     * @var ClientModel
     */
    protected $clientModel;

    /**
     * Vehicles model instance
     *
     * @var VehiclesModel
     */
    protected $VehiclesModel;

    /**
     * back link for aftersales
     */
    protected $backLink;

    /**
     * Filter object for leave listings
     *
     * @var object
     */
    protected $AftersalesFilter;

    /**
     * Aftersales model instance
     *
     * @var AftersalesModel
     */
    protected $AftersalesModel;

    /**
     * Aftersales activity (feed) model instance
     *
     * @var AftersalesActivityModel
     */
    protected $activityModel;

    /**
     * Leave balance model instance
     *
     * @var LeaveBalanceModel
     */
    protected $leaveBalanceModel;

    /**
     * Leave type model instance
     *
     * @var LeaveTypeModel
     */
    protected $leaveTypeModel;

    /**
     * Positions model instance
     *
     * @var PositionsModel
     */
    protected $positionsModel;

    /**
     * Employees model instance
     *
     * @var EmployeesModel
     */
    protected $employeesModel;

    /**
     * User model instance
     *
     * @var UserModel
     */
    protected $userModel;

    /**
     * Departments model instance
     *
     * @var DepartmentsModel
     */
    protected $departmentsModel;

    /**
     * Documents model instance
     *
     * @var DocumentsModel
     */
    protected $documentsModel;

    /**
     * Holidays model instance
     *
     * @var HolidaysModel
     */
    protected $holidaysModel;

    /**
     * Leave plan model instance
     *
     * @var LeavePlanModel
     */
    protected $leavePlanModel;

    /**
     * Leave plan date model instance
     *
     * @var LeavePlanDateModel
     */
    protected $leavePlanDateModel;

    /**
     * leave balance yearly modal
     *
     * @var string
     */
    protected $leaveBalanceYearlyModel;

    /**
     * Company work settings model instance
     *
     * @var CompanyWorkSettingsModel
     */
    protected $workSettingsModel;

    /**
     * Admin link for leave operations
     *
     * @var string
     */
    protected $adminLink;

    /**
     * Theme for rendering views
     *
     * @var string
     */
    protected $theme = 'Admin';

    /**
     * View path prefix
     *
     * @var string
     */
    protected $viewPrefix = 'App\Modules\Crm\Views\\';

    /**
     * Model path prefix
     *
     * @var string
     */
    protected $modelPrefix = 'App\Modules\Crm\Models\\';

    /**
     * Initialize the controller
     *
     * @param RequestInterface $request
     * @param ResponseInterface $response
     * @param LoggerInterface $logger
     */
    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        // Initialize models
        $this->AftersalesFilter = model($this->modelPrefix . 'AftersalesFilter');
        $this->AftersalesModel = model($this->modelPrefix . 'AftersalesModel');
        $this->activityModel = model($this->modelPrefix . 'AftersalesActivityModel');
        $this->clientModel = new ClientModel();
        $this->VehiclesModel = new VehiclesModel();
        $this->adminLink = site_url(ADMIN_AREA . '/crm/aftersales/');
        $this->backLink = site_url(ADMIN_AREA . '/crm/aftersales');
    }

    /**
     * Displays a list of aftersales requests with filtering, search and live stats.
     *
     * @return RedirectResponse|string
     */
    public function list()
    {
        if (!auth()->user()->can("aftersales.list")) {
            return redirect()->to(ADMIN_AREA)->with("error", lang("Bonfire.notAuthorized"));
        }

        $search         = trim((string) $this->request->getGet('search'));
        $statusFilter   = $this->request->getGet('status');
        $priorityFilter = $this->request->getGet('priority');
        $typeFilter     = $this->request->getGet('type');

        // Stats reflect ALL cases regardless of the filters above, so the
        // header cards stay a stable overview while the table below filters.
        $allCases = $this->AftersalesModel->select('status, priority')->findAll();
        $stats = [
            'total'       => count($allCases),
            'open'        => count(array_filter($allCases, fn($r) => $r->status === 'Open')),
            'in_progress' => count(array_filter($allCases, fn($r) => $r->status === 'In Progress')),
            'closed'      => count(array_filter($allCases, fn($r) => $r->status === 'Closed')),
            'urgent'      => count(array_filter($allCases, fn($r) => $r->priority === 'Urgent')),
        ];

        $builder = $this->AftersalesModel->builder()
            ->select('aftersales_request.id, aftersales_request.hash_id, aftersales_request.request_type,
                      aftersales_request.priority, aftersales_request.status, aftersales_request.created_at,
                      clients.title as customer_name, clients.phone as customer_phone,
                      vehicles.brand as vehicle_brand, vehicles.model as vehicle_model, vehicles.plate_number,
                      users.first_name as staff_first_name, users.last_name as staff_last_name')
            ->join('clients', 'clients.id = aftersales_request.customer_id', 'left')
            ->join('vehicles', 'vehicles.id = aftersales_request.vehicle_id', 'left')
            ->join('users', 'users.id = aftersales_request.assigned_person', 'left')
            ->where('aftersales_request.deleted_at', null);

        if ($search !== '') {
            $builder->groupStart()
                ->like('clients.title', $search)
                ->orLike('vehicles.plate_number', $search)
                ->orLike('aftersales_request.hash_id', $search)
                ->orLike('aftersales_request.description', $search)
                ->groupEnd();
        }
        if ($statusFilter)   $builder->where('aftersales_request.status', $statusFilter);
        if ($priorityFilter) $builder->where('aftersales_request.priority', $priorityFilter);
        if ($typeFilter)     $builder->where('aftersales_request.request_type', $typeFilter);

        $aftersales = $builder->orderBy('aftersales_request.created_at', 'DESC')->get()->getResultArray();

        if (!empty($aftersales)) {
            $latestMap = $this->activityModel->getLatestActivityMap(array_column($aftersales, 'request_id'));
            foreach ($aftersales as &$row) {
                $row['last_activity_at'] = $latestMap[$row['id']] ?? $row['created_at'];
            }
            unset($row);
        }

        $data = [
            "aftersales" => $aftersales,
            "stats"      => $stats,
            "adminLink"  => $this->adminLink,
            "filters"    => [
                'search'   => $search,
                'status'   => $statusFilter,
                'priority' => $priorityFilter,
                'type'     => $typeFilter,
            ],
        ];

        $view = $this->request->hasHeader("HX-Request")
            ? $this->viewPrefix . "aftersales/_table"
            : $this->viewPrefix . "aftersales/list";

        return $this->render($view, $data);
    }

    /**
     * Rows for export: selected hash_ids win if present, otherwise falls back
     * to whatever search/status/priority/type filters are currently active.
     */
    private function getExportRows(): array
    {
        $hashIds = $this->request->getGet('hash_ids') ?? [];
        $hashIds = is_array($hashIds) ? array_filter($hashIds) : [];

        $builder = $this->AftersalesModel->builder()
            ->select('aftersales_request.hash_id, aftersales_request.request_type,
                    aftersales_request.priority, aftersales_request.status, aftersales_request.created_at,
                    clients.title as customer_name, clients.phone as customer_phone,
                    vehicles.brand as vehicle_brand, vehicles.model as vehicle_model, vehicles.plate_number,
                    users.first_name as staff_first_name, users.last_name as staff_last_name')
            ->join('clients', 'clients.id = aftersales_request.customer_id', 'left')
            ->join('vehicles', 'vehicles.id = aftersales_request.vehicle_id', 'left')
            ->join('users', 'users.id = aftersales_request.assigned_person', 'left')
            ->where('aftersales_request.deleted_at', null);

        if (!empty($hashIds)) {
            $builder->whereIn('aftersales_request.hash_id', $hashIds);
        } else {
            $search         = trim((string) $this->request->getGet('search'));
            $statusFilter   = $this->request->getGet('status');
            $priorityFilter = $this->request->getGet('priority');
            $typeFilter     = $this->request->getGet('type');

            if ($search !== '') {
                $builder->groupStart()
                    ->like('clients.title', $search)
                    ->orLike('vehicles.plate_number', $search)
                    ->orLike('aftersales_request.hash_id', $search)
                    ->orLike('aftersales_request.description', $search)
                    ->groupEnd();
            }
            if ($statusFilter)   $builder->where('aftersales_request.status', $statusFilter);
            if ($priorityFilter) $builder->where('aftersales_request.priority', $priorityFilter);
            if ($typeFilter)     $builder->where('aftersales_request.request_type', $typeFilter);
        }

        return $builder->orderBy('aftersales_request.created_at', 'DESC')->get()->getResultArray();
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

    /**
     * JSON feed used by the "Copy" export option (formatted client-side as TSV
     * for the clipboard).
     */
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
        fwrite($output, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows accented names correctly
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
    /**
     * Displays the form for creating a new case.
     *
     * @return string
     */
    public function create()
    {
        if (!auth()->user()->can("aftersales.create")) {
            return redirect()
                ->to($this->adminLink)
                ->with("error", lang("Bonfire.notAuthorized"));
        }

        $vehicles = $this->VehiclesModel->getAllVehicles();
        $staffMembers = $this->getStaffMembers();

        $this->getHugeRTE();
        helper("form");

        $data = [
            "adminLink"     => $this->adminLink,
            "backLink"      => $this->backLink,
            "vehicles"      => $vehicles,
            "staffMembers"  => $staffMembers,
            "case"          => null,
            "isEdit"        => false,
        ];

        return $this->render($this->viewPrefix . "aftersales/form", $data);
    }

    /**
     * Shared case lookup (with customer / vehicle / invoice / staff joins) used
     * by both view() and edit() so the query stays in one place.
     *
     * @param string|null $hash
     * @return array|null
     */
    private function findCaseByHash($hash)
    {
        return $this->AftersalesModel->builder()
            ->select('aftersales_request.*,
                      clients.title as customer_name, clients.tin, clients.phone as customer_phone,
                      clients.place as customer_place, clients.contact_person,
                      vehicles.brand as vehicle_brand, vehicles.model as vehicle_model, vehicles.year as vehicle_year,
                      vehicles.plate_number, vehicles.chassis_number, vehicles.engine_number,
                      vehicles.vehicle_type, vehicles.status as vehicle_status,
                      financial_documents.reference_number as invoice_reference,
                      financial_documents.issue_date as invoice_issue_date,
                      financial_documents.warranty_period as invoice_warranty_period,
                      users.id as staff_user_id, users.first_name as staff_first_name, users.last_name as staff_last_name')
            ->join('clients', 'clients.id = aftersales_request.customer_id', 'left')
            ->join('vehicles', 'vehicles.id = aftersales_request.vehicle_id', 'left')
            ->join('financial_documents', 'financial_documents.id = aftersales_request.financial_document_id', 'left')
            ->join('users', 'users.id = aftersales_request.assigned_person', 'left')
            ->where('aftersales_request.hash_id', $hash)
            ->where('aftersales_request.deleted_at', null)
            ->get()
            ->getRowArray();
    }

    /**
     * Displays the read-only case detail page: status/priority quick actions,
     * customer & vehicle snapshot, and the live activity feed.
     *
     * @param string|null $hash
     * @return RedirectResponse|string
     */
    public function view($hash = null)
    {
        if (!auth()->user()->can("aftersales.list")) {
            return redirect()->to($this->adminLink)->with("error", lang("Bonfire.notAuthorized"));
        }

        $case = $this->findCaseByHash($hash);

        if (!$case) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.resourceNotFound', [lang('Hr.leave')]));
        }

        $data = [
            'adminLink'    => $this->adminLink,
            'backLink'     => $this->backLink,
            'staffMembers' => $this->getStaffMembers(),
            'case'         => $case,
        ];

        return $this->render($this->viewPrefix . 'aftersales/show', $data);
    }

    /**
     * Displays the full edit form for an existing case (same template used by
     * create(), pre-filled, with the rich text editor attached).
     *
     * @param string|null $hash
     * @return RedirectResponse|string
     */
    public function edit($hash = null)
    {
        if (!auth()->user()->can('aftersales.create')) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.notAuthorized'));
        }

        $case = $this->findCaseByHash($hash);

        if (!$case) {
            return redirect()->to($this->adminLink)->with('error', lang('Bonfire.resourceNotFound', [lang('Hr.leave')]));
        }

        $vehicles = $this->VehiclesModel->getAllVehicles();
        $staffMembers = $this->getStaffMembers();

        $this->getHugeRTE();
        helper('form');

        $data = [
            'adminLink'    => $this->adminLink,
            'backLink'     => $this->backLink,
            'vehicles'     => $vehicles,
            'staffMembers' => $staffMembers,
            'case'         => $case,
            'isEdit'       => true,
        ];

        return $this->render($this->viewPrefix . 'aftersales/form', $data);
    }

    /**
     * Shared staff lookup used by create() and edit().
     */
    private function getStaffMembers(): array
    {
        $userModel = model(UserModel::class);

        return $userModel
            ->select('users.id, users.first_name, users.last_name, employees.id as employee_id, employees.employee_code, employees.job_title')
            ->join('employees', 'employees.user_id = users.id', 'inner')
            ->where('users.deleted_at', null)
            ->where('employees.deleted_at', null)
            ->whereIn('employees.employment_status', ['active', 'probation'])
            ->orderBy('users.first_name', 'ASC')
            ->findAll();
    }

    /**
     * Autocomplete source for sale invoice reference numbers.
     */
    public function invoiceAutocomplete()
    {
        $term = $this->request->getGet('term');
        if (empty($term) || strlen($term) < 2) {
            return $this->response->setJSON([]);
        }

        $financialDocumentModel = model(\App\Modules\FinancialDocuments\Models\FinancialDocumentModel::class);

        $rows = $financialDocumentModel->builder()
            ->select('financial_documents.id, financial_documents.reference_number, financial_documents.issue_date, clients.title as client_title')
            ->join('clients', 'clients.id = financial_documents.client_id', 'left')
            ->whereIn('financial_documents.type', ['cash_sales_invoice', 'credit_sales_invoice', 'sales_invoice'])
            ->like('financial_documents.reference_number', $term)
            ->where('financial_documents.deleted_at', null)
            ->orderBy('financial_documents.issue_date', 'DESC')
            ->limit(15)
            ->get()
            ->getResult();

        $results = [];
        foreach ($rows as $row) {
            $results[] = [
                'id'           => $row->id,
                'value'        => $row->reference_number,
                'title'        => $row->reference_number,
                'client_title' => $row->client_title ?? '—',
                'issue_date'   => $row->issue_date,
            ];
        }

        return $this->response->setJSON($results);
    }

    /**
     * Returns customer, tractor, warranty_period and date for a given invoice id.
     */
    public function getInvoiceDetails($id = null)
    {
        if (empty($id)) {
            return $this->response->setJSON(['error' => 'Missing invoice id']);
        }

        $financialDocumentModel = model(\App\Modules\FinancialDocuments\Models\FinancialDocumentModel::class);
        $itemModel = model(\App\Modules\FinancialDocuments\Models\FinancialDocumentItemModel::class);

        $doc = $financialDocumentModel->builder()
            ->select('financial_documents.*, clients.title as client_title, clients.tin, clients.phone, clients.place, clients.contact_person')
            ->join('clients', 'clients.id = financial_documents.client_id', 'left')
            ->where('financial_documents.id', $id)
            ->get()
            ->getRow();

        if (!$doc) {
            return $this->response->setJSON(['error' => 'Invoice not found']);
        }

        $item = $itemModel->builder()
            ->select('financial_document_items.vehicle_identification_id, vehicles.brand, vehicles.model, vehicles.year, vehicles.plate_number, vehicles.chassis_number, vehicles.engine_number, vehicles.vehicle_type, vehicles.status as vehicle_status')
            ->join('vehicles', 'vehicles.id = financial_document_items.vehicle_identification_id', 'left')
            ->where('financial_document_items.financial_document_id', $id)
            ->where('financial_document_items.vehicle_identification_id IS NOT NULL')
            ->get()
            ->getRow();

        return $this->response->setJSON([
            'id'                    => $doc->id,
            'reference_number'      => $doc->reference_number,
            'issue_date'            => $doc->issue_date,
            'warranty_period'       => $doc->warranty_period,
            'warranty_period_label' => $financialDocumentModel->getWarrantyPeriodLabel($doc->warranty_period),
            'customer' => [
                'id'             => $doc->client_id,
                'value'          => $doc->client_title,
                'tin'            => $doc->tin,
                'phone'          => $doc->phone,
                'place'          => $doc->place,
                'contact_person' => $doc->contact_person,
            ],
            'vehicle' => $item ? [
                'id'             => $item->vehicle_identification_id,
                'brand'          => $item->brand,
                'model'          => $item->model,
                'year'           => $item->year,
                'plate_number'   => $item->plate_number,
                'chassis_number' => $item->chassis_number,
                'engine_number'  => $item->engine_number,
                'vehicle_type'   => $item->vehicle_type,
                'status'         => $item->vehicle_status,
            ] : null,
        ]);
    }

    /**
     * Handles AJAX requests for staff autocomplete functionality.
     */
    public function staffAutocomplete()
    {
        if ($this->request->isAJAX()) {
            $searchTerm = $this->request->getGet('term');

            if (empty($searchTerm) || strlen($searchTerm) < 2) {
                return $this->response->setJSON([]);
            }

            $userModel = model(UserModel::class);

            $users = $userModel
                ->select('users.id, users.first_name, users.last_name, employees.id as employee_id, employees.employee_code, employees.job_title, employees.employment_status')
                ->join('employees', 'employees.user_id = users.id', 'inner')
                ->where('users.deleted_at', null)
                ->where('employees.deleted_at', null)
                ->whereIn('employees.employment_status', ['active', 'probation'])
                ->groupStart()
                    ->like('users.first_name', $searchTerm, 'both', true)
                    ->orLike('users.last_name', $searchTerm, 'both', true)
                    ->orLike('CONCAT(users.first_name, " ", users.last_name)', $searchTerm, 'both', true)
                    ->orLike('employees.employee_code', $searchTerm, 'both', true)
                ->groupEnd()
                ->limit(20)
                ->findAll();

            $data = [];
            foreach ($users as $user) {
                $fullName = trim($user->first_name . ' ' . $user->last_name);
                $data[] = [
                    'id'              => $user->id,
                    'user_id'         => $user->id,
                    'employee_id'     => $user->employee_id ?? null,
                    'value'           => $fullName,
                    'label'           => $fullName,
                    'title'           => $fullName,
                    'first_name'      => $user->first_name,
                    'last_name'       => $user->last_name,
                    'employee_code'   => $user->employee_code ?? '',
                    'job_title'       => $user->job_title ?? '',
                    'employment_status' => $user->employment_status ?? '',
                    'display_name'    => $fullName . ($user->employee_code ? ' (' . $user->employee_code . ')' : ''),
                    'initials'        => strtoupper(substr($user->first_name ?? '', 0, 1) . substr($user->last_name ?? '', 0, 1)),
                ];
            }

            return $this->response->setJSON($data);
        }

        throw new \CodeIgniter\Exceptions\PageNotFoundException();
    }

    /**
     * Handles AJAX requests for client autocomplete functionality.
     */
    public function clientAutocomplete()
    {
        if ($this->request->isAJAX()) {
            $searchTerm = $this->request->getGet('term');

            if (empty($searchTerm) || strlen($searchTerm) < 2) {
                return $this->response->setJSON([]);
            }

            $clients = $this->clientModel->searchClients($searchTerm);

            $data = [];
            foreach ($clients as $client) {
                $data[] = [
                    'id'             => $client->id,
                    'value'          => mb_strtoupper(strtolower($client->title)),
                    'title'          => mb_strtoupper(strtolower($client->title)) . ' ' . $client->phone,
                    'tin'            => $client->tin,
                    'phone'          => $client->phone,
                    'place'          => $client->place ?? '—',
                    'contact_person' => $client->contact_person ?? '—',
                ];
            }

            return $this->response->setJSON($data);
        }

        throw new \CodeIgniter\Exceptions\PageNotFoundException();
    }

    /**
     * Create a new Aftersales case. Responds with JSON when called via AJAX
     * (the form now submits asynchronously), or redirects otherwise.
     *
     * @return RedirectResponse|\CodeIgniter\HTTP\ResponseInterface
     */
    public function save()
    {
        if (!auth()->user()->can('aftersales.create')) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(403)->setJSON([
                    'success' => false,
                    'message' => lang('Bonfire.notAuthorized'),
                ]);
            }
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $hashId = $this->generateUniqueHashId();

        $data = [
            'hash_id'                => $hashId,
            'customer_id'            => $this->request->getPost('customer_id'),
            'vehicle_id'             => $this->request->getPost('vehicle_id'),
            'request_type'           => $this->request->getPost('request_type'),
            // NOTE: the create form posts the invoice's warranty period under
            // `warranty_period`, not `warranty_id` — mapped here so it actually saves.
            // If `warranty_id` is meant to reference a separate warranty plans table,
            // adjust this mapping to match your schema.
            'warranty_id'            => $this->request->getPost('warranty_period') ?: null,
            'description'            => $this->request->getPost('description'),
            'priority'               => $this->request->getPost('priority') ?: 'Medium',
            'status'                 => $this->request->getPost('status') ?: 'Open',
            'request_date'           => $this->request->getPost('request_date'),
            'assigned_person'        => $this->request->getPost('assigned_staff_id'),
            'created_by'             => auth()->user()->employee_id,
            'financial_document_id'  => $this->request->getPost('financial_document_id') ?: null,
        ];

        if (!$this->AftersalesModel->insert($data)) {
            $errors = $this->AftersalesModel->errors();

            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'errors' => $errors]);
            }
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        $newId = (int) $this->AftersalesModel->getInsertID();
        [$actorId, $actorName] = $this->currentActor();

        $this->activityModel->log($newId, 'system', 'created the case', $actorId, $actorName);

        if (!empty($data['assigned_person'])) {
            $assignee = model(UserModel::class)->find($data['assigned_person']);
            $assigneeName = $assignee ? trim($assignee->first_name . ' ' . $assignee->last_name) : null;
            $this->activityModel->log($newId, 'assignment', 'assigned to', $actorId, $actorName, $assigneeName, 'fb-blue');
        }

        $this->activityModel->log($newId, 'priority', 'set priority to', $actorId, $actorName, $data['priority'], $this->tagClassFor('priority', $data['priority']));
        $this->activityModel->log($newId, 'status', 'set status to', $actorId, $actorName, $data['status'], $this->tagClassFor('status', $data['status']));

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success'  => true,
                'message'  => 'After-sales request created successfully.',
                'hash_id'  => $hashId,
                'redirect' => $this->adminLink . 'view/' . $hashId,
            ]);
        }

        return redirect()->to($this->adminLink . 'view/' . $hashId)
            ->with('message', 'After-sales request created successfully.');
    }

    /**
     * Update the core details of an existing case (customer, vehicle, description,
     * request type, date, invoice link, and re-assignment).
     * Status and priority are handled by their own dedicated endpoints below so
     * that toggling them from the segmented buttons logs immediately.
     *
     * @param string|null $hash
     */
    public function update($hash = null)
    {
        if (!auth()->user()->can('aftersales.create')) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(403)->setJSON([
                    'success' => false,
                    'message' => lang('Bonfire.notAuthorized'),
                ]);
            }
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $case = $this->AftersalesModel->where('hash_id', $hash)->first();
        if (!$case) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(404)->setJSON(['success' => false, 'message' => 'Case not found']);
            }
            return redirect()->to($this->adminLink)->with('error', 'Case not found');
        }

        $data = [
            'customer_id'            => $this->request->getPost('customer_id'),
            'vehicle_id'             => $this->request->getPost('vehicle_id'),
            'request_type'           => $this->request->getPost('request_type'),
            'warranty_id'            => $this->request->getPost('warranty_period') ?: null,
            'description'            => $this->request->getPost('description'),
            'request_date'           => $this->request->getPost('request_date'),
            'financial_document_id'  => $this->request->getPost('financial_document_id') ?: null,
        ];

        $newAssignee = $this->request->getPost('assigned_staff_id');
        $assignmentChanged = $newAssignee && (string) $newAssignee !== (string) $case->assigned_person;
        if ($newAssignee) {
            $data['assigned_person'] = $newAssignee;
        }

        if (!$this->AftersalesModel->update($case->request_id, $data)) {
            $errors = $this->AftersalesModel->errors();
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['success' => false, 'errors' => $errors]);
            }
            return redirect()->back()->withInput()->with('errors', $errors);
        }

        [$actorId, $actorName] = $this->currentActor();
        $this->activityModel->log($case->request_id, 'system', 'updated case details', $actorId, $actorName);

        if ($assignmentChanged) {
            $assignee = model(UserModel::class)->find($newAssignee);
            $assigneeName = $assignee ? trim($assignee->first_name . ' ' . $assignee->last_name) : null;
            $this->activityModel->log($case->request_id, 'assignment', 'reassigned to', $actorId, $actorName, $assigneeName, 'fb-blue');
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'success'  => true,
                'message'  => 'After-sales request updated successfully.',
                'redirect' => $this->adminLink . 'view/' . $hash,
            ]);
        }

        return redirect()->to($this->adminLink . 'view/' . $hash)
            ->with('message', 'After-sales request updated successfully.');
    }

    /**
     * Persist a status change on an existing case and log it.
     */
    public function changeStatus($hash = null)
    {
        return $this->updateSimpleField($hash, 'status', 'status', ['Open', 'In Progress', 'Closed'], 'changed status to');
    }

    /**
     * Persist a priority change on an existing case and log it.
     */
    public function changePriority($hash = null)
    {
        return $this->updateSimpleField($hash, 'priority', 'priority', ['Low', 'Medium', 'High', 'Urgent'], 'changed priority to');
    }

    private function updateSimpleField($hash, string $field, string $activityType, array $allowed, string $actionLabel)
    {
        if (!auth()->user()->can('aftersales.create')) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => lang('Bonfire.notAuthorized')]);
        }

        $value = $this->request->getPost('value');
        if (!in_array($value, $allowed, true)) {
            return $this->response->setStatusCode(422)->setJSON(['success' => false, 'message' => 'Invalid value']);
        }

        $case = $this->AftersalesModel->where('hash_id', $hash)->first();
        if (!$case) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false, 'message' => 'Case not found']);
        }

        // No-op guard so re-clicking the already-active button doesn't spam the feed.
        if ($case->{$field} === $value) {
            return $this->response->setJSON(['success' => true]);
        }

        $this->AftersalesModel->update($case->request_id, [$field => $value]);

        [$actorId, $actorName] = $this->currentActor();
        $this->activityModel->log($case->request_id, $activityType, $actionLabel, $actorId, $actorName, $value, $this->tagClassFor($activityType, $value));

        return $this->response->setJSON(['success' => true]);
    }

    /**
     * Re-assign an existing case to a different staff member and log it.
     */
    public function assign($hash = null)
    {
        if (!auth()->user()->can('aftersales.create')) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => lang('Bonfire.notAuthorized')]);
        }

        $staffId = $this->request->getPost('staff_id');
        $case = $this->AftersalesModel->where('hash_id', $hash)->first();

        if (!$case || !$staffId) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false, 'message' => 'Case or staff not found']);
        }

        if ((string) $case->assigned_person === (string) $staffId) {
            return $this->response->setJSON(['success' => true]);
        }

        $this->AftersalesModel->update($case->request_id, ['assigned_person' => $staffId]);

        $staff = model(UserModel::class)->find($staffId);
        $staffName = $staff ? trim($staff->first_name . ' ' . $staff->last_name) : 'Unknown';

        [$actorId, $actorName] = $this->currentActor();
        $this->activityModel->log($case->request_id, 'assignment', 'reassigned to', $actorId, $actorName, $staffName, 'fb-blue');

        return $this->response->setJSON(['success' => true]);
    }

    /**
     * Add a free-text note/comment to a case's activity feed.
     */
    public function addNote($hash = null)
    {
        if (!auth()->user()->can('aftersales.list')) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => lang('Bonfire.notAuthorized')]);
        }

        $note = trim((string) $this->request->getPost('note'));
        if ($note === '') {
            return $this->response->setStatusCode(422)->setJSON(['success' => false, 'message' => 'Note cannot be empty']);
        }

        $case = $this->AftersalesModel->where('hash_id', $hash)->first();
        if (!$case) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false, 'message' => 'Case not found']);
        }

        [$actorId, $actorName] = $this->currentActor();
        $this->activityModel->log($case->request_id, 'comment', 'added a comment', $actorId, $actorName, null, null, esc($note));

        return $this->response->setJSON(['success' => true, 'feed' => $this->buildFeed($case->request_id)]);
    }

    /**
     * Returns the activity feed for a case as JSON, optionally filtered by type.
     */
    public function getActivities($hash = null)
    {
        $case = $this->AftersalesModel->where('hash_id', $hash)->first();
        if (!$case) {
            return $this->response->setStatusCode(404)->setJSON(['success' => false]);
        }

        $type = $this->request->getGet('type') ?: 'all';

        return $this->response->setJSON([
            'success' => true,
            'feed'    => $this->buildFeed($case->request_id, $type),
        ]);
    }

    private function buildFeed(int $aftersalesId, string $type = 'all'): array
    {
        $rows = $this->activityModel->getFeed($aftersalesId, $type);

        return array_map(function ($row) {
            return [
                'type'   => $row['type'],
                'actor'  => $row['actor_name'] ?: 'System',
                'action' => $row['action'],
                'tag'    => $row['tag_label'] ? ['label' => $row['tag_label'], 'class' => $row['tag_class'] ?: 'fb-gray'] : null,
                'detail' => $row['detail'],
                'time'   => date('M j, g:i A', strtotime($row['created_at'])),
                'date'   => $this->humanDate($row['created_at']),
            ];
        }, $rows);
    }

    private function humanDate(string $datetime): string
    {
        $date = date('Y-m-d', strtotime($datetime));
        $today = date('Y-m-d');
        $yesterday = date('Y-m-d', strtotime('-1 day'));

        if ($date === $today) return 'Today';
        if ($date === $yesterday) return 'Yesterday';

        return date('M j, Y', strtotime($datetime));
    }

    /**
     * @return array{0:int|null,1:string} [actorId, actorName] for the logged in user
     */
    private function currentActor(): array
    {
        $actor = auth()->user();
        $actorName = trim(($actor->first_name ?? '') . ' ' . ($actor->last_name ?? ''));
        $actorName = $actorName !== '' ? $actorName : ($actor->username ?? 'User');

        return [$actor->id ?? null, $actorName];
    }

    private function tagClassFor(string $category, ?string $value): string
    {
        $map = [
            'priority' => ['Low' => 'fb-gray', 'Medium' => 'fb-blue', 'High' => 'fb-amber', 'Urgent' => 'fb-red'],
            'status'   => ['Open' => 'fb-blue', 'In Progress' => 'fb-amber', 'Closed' => 'fb-green'],
        ];

        return $map[$category][$value] ?? 'fb-gray';
    }

    /**
     * display import modal
     *
     * @return \CodeIgniter\HTTP\Response
     */
    public function request()
    {
        helper('form');

        $view = $this->viewPrefix . 'aftersales/_new_case';

        $data = [
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Delete a single leave request
     *
     * @param int $leaveId Leave ID
     * @return RedirectResponse
     */
    public function delete(int $leaveId)
    {
        if (!auth()->user()->can('Aftersales.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $leave = $this->AftersalesModel->find($leaveId);

        if ($leave === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Hr.leave')]));
        }

        if (!$this->AftersalesModel->delete($leave->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourceDeleted', [lang('Hr.leave')]));
    }

    /**
     * Delete multiple leave requests in batch
     *
     * @return RedirectResponse
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can('Aftersales.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.resourcesNotSelected', [lang('Hr.Aftersales')]));
        }

        $ids = array_keys($ids);

        if (!$this->AftersalesModel->delete($ids)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->back()->with('message', lang('Bonfire.resourcesDeleted', [lang('Hr.Aftersales')]));
    }

    /**
     * Validate a specific field
     *
     * @param string $fieldName Field name to validate
     * @return string Validation error message
     */
    public function validateField(string $fieldName): string
    {
        $validation = Services::validation();
        $validation->setRules($this->AftersalesModel->getValidationRules(['only' => [$fieldName, 'id']]));
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    /**
     * Initialize rich text editor for the view
     */
    private function getHugeRTE()
    {
        $viewMeta = service('viewMeta');
        $viewMeta->addScript([
            'src' => 'https://cdn.jsdelivr.net/npm/hugerte@1/hugerte.min.js',
            'referrerpolicy' => 'origin',
        ]);

        $script = view('\App\Modules\Crm\Views\aftersales\_hugerte', [
            'locale' => $this->request->getLocale(),
            'url' => $this->adminLink . 'validateField/content',
        ]);

        $viewMeta->addRawScript($script);
    }

    /**
     * Generate unique hash ID for leave-related records
     *
     * @return string Generated hash ID
     */
    private function generateUniqueHashId(): string
    {
        $randomBytes = random_bytes(9);
        $hashId = bin2hex($randomBytes);

        return $hashId;
    }
}