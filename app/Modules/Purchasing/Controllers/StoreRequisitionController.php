<?php

namespace App\Modules\Purchasing\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use App\Modules\Purchasing\Models\StoreRequisitionModel;
use App\Modules\Purchasing\Models\StoreRequisitionItemModel;
use Bonfire\Users\Models\UserModel;
use App\Modules\Hr\Models\EmployeesModel;
use App\Modules\Items\Models\ItemModel;
use App\Modules\Departments\Models\DepartmentsModel;
use App\Modules\Purchasing\Models\PurchaseRequisitionModel;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;
use CodeIgniter\HTTP\RedirectResponse;
use Config\Services;

use App\Modules\Purchasing\Entities\StoreRequisition;


class StoreRequisitionController extends AdminController
{
    protected $storeRequisitionModel;
    protected $storeRequisitionItemModel;
    protected $itemModel;
    protected $departmentModel;
    protected $userModel;
    protected $employeeModel;
    protected $purchaseRequisitionModel;
    public $now;
    public $today;
    protected $adminLink;
    protected $backLink;

    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\Purchasing\Views\\';
    protected $modelPrefix = 'App\Modules\Purchasing\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);

        $this->storeRequisitionModel = new StoreRequisitionModel();
        $this->storeRequisitionItemModel = new StoreRequisitionItemModel();
        $this->userModel = new UserModel();
        $this->employeeModel = new EmployeesModel();
        $this->itemModel = new ItemModel();
        $this->departmentModel = new DepartmentsModel();
        $this->purchaseRequisitionModel = new PurchaseRequisitionModel();

        $this->now = date('Y-m-d H:i:s');
        $this->today = date('Y-m-d');

        $this->adminLink = site_url(
            ADMIN_AREA . '/purchasing/store-requisitions/',
        );
        $this->backLink = site_url(
            ADMIN_AREA . '/purchasing/store-requisitions',
        );
    }

    /**
     * Displays the main page for all store requisitions.
     * This will load the initial HTML, and an HTMX request will then populate the list.
     */
    public function list()
    {

        $departments = $this->storeRequisitionModel->getDepartmentsForFilters();
        $requisitionsToday = $this->storeRequisitionModel->getRequisitionsToday();
        $requisitions7Days = $this->storeRequisitionModel->getRequisitionsLast7Days();
        $requisitions30Days = $this->storeRequisitionModel->getRequisitionsLast30Days();


        $view = $this->viewPrefix . 'store_requisitions/' . 'list';

        $data = [                
                'requisitionsToday' => $requisitionsToday,
                'requisitions7Days' => $requisitions7Days,
                'requisitions30Days' => $requisitions30Days,
                'departments' => $departments,
                'adminLink' => $this->adminLink,
                'backLink' => $this->backLink,
            ]; 
        
        return $this->render($view, $data);                       

    }



    /**
     * Displays the main page for pending store requisitions.
     * This will load the initial HTML, and an HTMX request will then populate the list.
     */
    public function pending()
    {        
        
        // Get the filtered pending results
        $requisitions = $this->storeRequisitionModel->getPendingSRsByFilters($this->request->getGet());
        $departments = $this->storeRequisitionModel->getDepartmentsForFilters();
        
        $view = $this->viewPrefix . 'store_requisitions/' . 'pending_list';

        $data = [                
                'requisitions' => $requisitions,
                'departments' => $departments,
                'adminLink' => $this->adminLink,
                'backLink' => $this->backLink,
            ]; 
        
        return $this->render($view, $data);

    }


    /**
     * Gets total count of pending requisitions based on user role
     * This will load the initial HTML, and an HTMX request will then populate the list.
     */
    public function getPendingCount()
    {
        $userId = auth()->id();
        $user = auth()->user();

        $count = $this->storeRequisitionModel->countPendingForUser($userId, $user);

        // Return just the number. HTMX will swap it into the badge span.
        return $count > 0 ? (string)$count : '0';
    }




    /**
     * Fetches and displays a list of all store requisitions.
     * This method is designed to be called by HTMX to update a specific part of the page.
     */
    public function showAll()
    {
        $requisitions = $this->storeRequisitionModel->getRequisitionsByFilters();

        return $this->render(
            $this->viewPrefix . 'store_requisitions/' . '_list',
            [
                'requisitions' => $requisitions,
                'adminLink' => $this->adminLink,
                'backLink' => $this->backLink,
            ],
        );
    }



    /**
     * Fetches Store Requisitions data for DataTables.
     * Returns JSON data.
     */
    public function getRequisitionsTableData()
    {
        $itsMe = auth()->user()->can('storerequisitions.list') && auth()->id() > 0;
        $currentUserId = intval(auth()->id());

        $user = $this->userModel->find($currentUserId);

        $groups = setting('AuthGroups.groups');
        asort($groups);

        if (
            !$user->inGroup('admin', 'superadmin', 'general_manager', 'manager', 'procurement', 'procurement_manager', 'procurement_officer') &&
            !$itsMe
        ) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $request = service('request');

        // Collect filters from DataTables or custom form
        $filters = [
            'start_date' => $request->getGet('start_date'),
            'end_date' => $request->getGet('end_date'),
            'department_name' => $request->getGet('department_name'),
            'requested_by_user_id' => $request->getGet('requested_by_user_id'),
            'approval_status' => $request->getGet('approvalStatus'),
            'item_search' => $request->getGet('item_search'),
        ];

        $requisitionRecords = $this->storeRequisitionModel->getSRsByFilters(
            $filters,
        );

        $dataSet = [];
        foreach ($requisitionRecords as $record) {

            $id = $record->id;
            $hashId = $record->hash_id;
            $referenceNumber = 'SR-' . esc($record->reference_number);
            $createdById = esc($record->requested_by);
            $user = $this->userModel->find($createdById);

            $requisitionTotalQuantity = $this->storeRequisitionItemModel->getTotalQuantityByRequisitionId(
                $id,
            );

            if ($createdById > 0 && !empty($user)) {
                $createdByFullName = $user->first_name . ' ' . $user->last_name;
                $createdByFullName = standardize_name($createdByFullName);
            } else {
                $createdByFullName = 'Undefined';
            }

            $referenceNumberLink =
                "<a href='" .
                url_to('storerequisition-show', $hashId) .
                "'>" .
                $referenceNumber .
                '</a>';

            // 'draft','pending_supervisor','approved_by_supervisor','pending_procurement','approved_by_procurement','rejected','issued'
            $statusClass = 'badge rounded-pill ';
            switch ($record->approval_status) {
                case 'pending':
                    $statusClass .= 'bg-warning text-dark';
                    break;
                case 'pending_supervisor':
                    $statusClass .= 'bg-warning text-dark';
                    break;   
                case 'pending_procurement':
                    $statusClass .= 'bg-warning text-dark';
                    break;                         
                case 'approved_by_procurement':
                    $statusClass .= 'bg-success';
                    break;                                  
                case 'approved':
                    $statusClass .= 'bg-success';
                    break;
                case 'rejected':
                    $statusClass .= 'bg-danger';
                    break;
                case 'issued':
                    $statusClass .= 'bg-primary';
                    break;                    
                default:
                    $statusClass .= 'bg-secondary';
            }


            // Show link
            if (auth()->user()->can('storerequisitions.view')) {
                $showLink =
                    "<li><a class='dropdown-item' href='" .
                    url_to('storerequisition-show', $hashId) .
                    "'>Show</a></li>";
            } else {
                $showLink = null;
            }

            // Edit link
            if (
                auth()->user()->can('storerequisitions.edit') &&
                $record->approval_status === 'draft'
            ) {
                $editLink =
                    "<li><hr class='dropdown-divider'></li><li><a class='dropdown-item' href='" .
                    url_to('storerequisition-edit', $hashId) .
                    "'>" .
                    lang('Bonfire.edit') .
                    '</a></li>';
            } else {
                $editLink = null;
            }

            $buttons =
                "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'>" .
                $showLink .
                $editLink .
                '</ul></div>';

            $approvalStatus =
                '<span class="' .
                $statusClass .
                '"> ' .
                esc(ucfirst($record->approval_status)) .
                '</span>';

            $dataSet[] = [
                $referenceNumberLink,
                esc($record->request_date),
                esc($requisitionTotalQuantity),
                esc($createdByFullName),
                esc(shorten_title($record->dept_name, 30)),
                getApprovalBadge(esc($record->approval_status)),
                $buttons,
            ];
        }

        return $this->response->setJSON(['data' => $dataSet]);
    }



    

    /**
     * Fetches Store Requisitions data for DataTables.
     * Returns JSON data.
     */
    public function getPendingRequisitionsTableData()
    {
        $itsMe = auth()->user()->can('storerequisitions.list') && auth()->id() > 0;
        $currentUserId = intval(auth()->id());

        $user = $this->userModel->find($currentUserId);

        $groups = setting('AuthGroups.groups');
        asort($groups);

        if (
            !$user->inGroup('admin', 'superadmin', 'general_manager', 'manager', 'procurement', 'procurement_manager', 'procurement_officer') &&
            !$itsMe
        ) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $request = service('request');

        // Collect filters from DataTables or custom form
        $filters = [
            'start_date' => $request->getGet('start_date'),
            'end_date' => $request->getGet('end_date'),
            'department_name' => $request->getGet('department_name'),
            'requested_by_user_id' => $request->getGet('requested_by_user_id'),
            'approval_status' => $request->getGet('approvalStatus'),
            'item_search' => $request->getGet('item_search'),
        ];

        $requisitionRecords = $this->storeRequisitionModel->getPendingSRsByFilters(
            $filters,
        );

        $dataSet = [];
        foreach ($requisitionRecords as $record) {

            $id = $record->id;
            $hashId = $record->hash_id;
            $referenceNumber = 'SR-' . esc($record->reference_number);
            $createdById = esc($record->requested_by);
            $user = $this->userModel->find($createdById);

            $requisitionTotalQuantity = $this->storeRequisitionItemModel->getTotalQuantityByRequisitionId(
                $id,
            );

            if ($createdById > 0 && !empty($user)) {
                $createdByFullName = $user->first_name . ' ' . $user->last_name;
                $createdByFullName = standardize_name($createdByFullName);
            } else {
                $createdByFullName = 'Undefined';
            }

            $referenceNumberLink =
                "<a href='" .
                url_to('storerequisition-show', $hashId) .
                "'>" .
                $referenceNumber .
                '</a>';

            // 'draft','pending_supervisor','approved_by_supervisor','pending_procurement','approved_by_procurement','rejected','issued'
            $statusClass = 'badge rounded-pill ';
            switch ($record->approval_status) {
                case 'pending':
                    $statusClass .= 'bg-warning text-dark';
                    break;
                case 'pending_supervisor':
                    $statusClass .= 'bg-warning text-dark';
                    break;   
                case 'pending_procurement':
                    $statusClass .= 'bg-warning text-dark';
                    break;                         
                case 'approved_by_procurement':
                    $statusClass .= 'bg-success';
                    break;                                  
                case 'approved':
                    $statusClass .= 'bg-success';
                    break;
                case 'rejected':
                    $statusClass .= 'bg-danger';
                    break;
                case 'issued':
                    $statusClass .= 'bg-primary';
                    break;                    
                default:
                    $statusClass .= 'bg-secondary';
            }


            // Show link
            if (auth()->user()->can('storerequisitions.view')) {
                $showLink =
                    "<li><a class='dropdown-item' href='" .
                    url_to('storerequisition-show', $hashId) .
                    "'>Show</a></li>";
            } else {
                $showLink = null;
            }

            // Edit link
            if (
                auth()->user()->can('storerequisitions.edit') &&
                $record->approval_status === 'draft'
            ) {
                $editLink =
                    "<li><hr class='dropdown-divider'></li><li><a class='dropdown-item' href='" .
                    url_to('storerequisition-edit', $hashId) .
                    "'>" .
                    lang('Bonfire.edit') .
                    '</a></li>';
            } else {
                $editLink = null;
            }

            $buttons =
                "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'>" .
                $showLink .
                $editLink .
                '</ul></div>';

            $approvalStatus =
                '<span class="' .
                $statusClass .
                '"> ' .
                esc(ucfirst($record->approval_status)) .
                '</span>';

            $dataSet[] = [
                $referenceNumberLink,
                esc($record->request_date),
                esc($requisitionTotalQuantity),
                esc($createdByFullName),
                esc(shorten_title($record->dept_name, 30)),
                getApprovalBadge(esc($record->approval_status)),
                $buttons,
            ];
        }

        return $this->response->setJSON(['data' => $dataSet]);
    }



 

    /**
     * Displays all store requisitions items that have item_id IS NULL.
     *
     */
    public function getFreeTextItems()
    {
        $freeTextItems = $this->storeRequisitionItemModel->getItemsWithoutValidId();

        $view = $this->viewPrefix . 'store_requisitions/free_text_items_list';

        $data = [
            'items' => $freeTextItems,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }



    public function showItemConversionModal($prItemId)
    {
        $item = $this->storeRequisitionItemModel->getSRItemWithDetails(
            $prItemId,
        );

        if (!$item) {
            return $this->response
                ->setStatusCode(404)
                ->setBody('Item not found');
        }

        $view = $this->viewPrefix . 'store_requisitions/conversion_modal';

        $data = [
            'pr_item' => $item,
        ];

        return $this->render($view, $data);
    }


    /**
     * Displays the form for creating a new store requisition.
     * The form will likely use Alpine.js for dynamic line items.
    */
    public function create()
    {
        if (!auth()->user()->can('storerequisitions.create')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $currentUserId = auth()->id();
        $requisition = new StoreRequisition();

        //$departments = $this->departmentModel->getSortedDepartments();
        $requestor = $this->userModel->find($currentUserId);
        $employee = $this->employeeModel->getEmployeeByUserId($currentUserId);

        if ($employee) {
            $departmentId = $employee->department_id;
            $departmentName = $this->departmentModel->getDepartmentsName($departmentId);

        } else {
            $departmentId = 0;
            $departmentName = 'N/A';
        }        

        // Get the latest requisition reference number
        $lastReferenceNumber = $this->storeRequisitionModel->getLatestReferenceNumber();

        // Extract the number part from the reference number
        $referenceNumber = $this->storeRequisitionModel->generateNextReferenceNumber(
            $lastReferenceNumber,
        );

        $view = $this->viewPrefix . 'store_requisitions/form';

        $data = [
            'requisition' => $requisition,
            'requisitionNumber' => $referenceNumber,
            'departmentId' => $departmentId,
            'departmentName' => $departmentName,
            'requestor' => $requestor,
            'now' => $this->now,
            'today' => $this->today,
            'adminLink' => $this->adminLink,
            'backLink' => $this->backLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Display the Edit form for a single item.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit($hashId)
    {
        if (!auth()->user()->can('storerequisitions.edit')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $currentUserId = intval(auth()->id());

        $user = $this->userModel->find($currentUserId);
        $groups = setting('AuthGroups.groups');
        asort($groups);        

        $requisition = $this->storeRequisitionModel->getSRsByHashId($hashId);

        if ($requisition === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Purchasing.storeRequisition'),
                    ]),
                );
        }

        
        // Requested by
        $requestedByUserId = intval($requisition->requested_by_user_id);

        // 
        $requisitionId = $requisition->id;
        
        // Check if the login person is itself or not
        $itsMe = (auth()->user()->can('storerequisitions.edit')) && 
                $currentUserId === $requestedByUserId && 
                $requisition->approval_status === 'draft';

        if (!$user->inGroup('superadmin') && !$itsMe) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }


        $departments = $this->departmentModel->getSortedDepartments();

        $items = $this->storeRequisitionItemModel->getItemsForSR($requisitionId);

        // Assigned HashId
        if (!empty($requisition->reference_number)) {
            $referenceNumber = $requisition->reference_number;
        } else {
            // Generate a new reference_number
            $lastReferenceNumber = $this->storeRequisitionModel->getLatestReferenceNumber();

            // Extract the number part from the reference number
            $referenceNumber = $this->storeRequisitionModel->generateNextReferenceNumber(
                $lastReferenceNumber,
            );
        }
    
        if ($requestedByUserId > 0) {
            $requestor = $this->userModel->find($requestedByUserId);
        } else {
            $requestor = $this->userModel->find($currentUserId);
        }
    
        
        $employee = $this->employeeModel->getEmployeeByUserId($requestedByUserId);

        if ($employee) {
            $departmentId = $employee->department_id;
            $departmentName = $this->departmentModel->getDepartmentsName($departmentId);

        } else {
            $departmentId = 0;
            $departmentName = 'N/A';
        }
    
        
        $employee = $this->employeeModel->getEmployeeByUserId($requestedByUserId);

        if ($employee) {
            $departmentId = $employee->department_id;
            $departmentName = $this->departmentModel->getDepartmentsName($departmentId);

        } else {
            $departmentId = 0;
            $departmentName = 'N/A';
        }        




        $view = $this->viewPrefix . 'store_requisitions/form';

        $data = [
            'requisition' => $requisition,
            'requisitionNumber' => $referenceNumber,
            'items' => $items,
            'departmentId' => $departmentId,
            'departmentName' => $departmentName,
            'requestor' => $requestor,
            'now' => $this->now,
            'today' => $this->today,
            'adminLink' => $this->adminLink,
            'backLink' => $this->backLink,
        ];

        return $this->render($view, $data);
    }



   /**
     * Display the Show form for a single store requisition.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function show($hashId)
    {
        
        if (!auth()->user()->can('storerequisitions.view')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $requisition = $this->storeRequisitionModel->getSRsByHashId($hashId);

        if ($requisition === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Purchasing.storeRequisition'),
                    ]),
                );
        }

        $currentUserId = intval(auth()->id());
        $user = $this->userModel->find($currentUserId);
        $groups = setting('AuthGroups.groups');
        asort($groups);

        // 1. Check if the logged-in user is the one who created the request
        $itsMe =
            auth()->user()->can('storerequisitions.edit') &&
            intval($requisition->requested_by_user_id) === $currentUserId;

        // 2. Check if the logged-in user is the assigned supervisor for this request
        // (Assuming your requisition object has the field 'approver_supervisor_id')
        $isSupervisor = intval($requisition->approver_supervisor_id) === $currentUserId;            

        // 3. Update the condition to allow Admin, Superadmin, the Requester, OR the Supervisor
        if (!$user->inGroup('superadmin', 'general_manager', 'procurement_manager', 'procurement_officer', 'store_keeper') && !$itsMe && !$isSupervisor) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }


        // 
        $items = $this->storeRequisitionItemModel->getItemsForSR(
            $requisition->id,
        );

        // REQUESTED BY FULLNAME INFORMATION
        $requestor = $this->userModel->find($requisition->requested_by);

        // THE APPROVER information
        $approver = $this->userModel->find($requisition->approved_by);

        // THE STOREKEEPER information
        $storekeeper = $this->userModel->find($requisition->converted_by);

        //  THE DEPARTMENT department information
        $department = $this->departmentModel->find($requisition->department_id);

        // THE PURCHASE REQUISITION information
        $purchaseRequisition = null;
        if (!empty($requisition->converted_to_pr_id)) {
            $purchaseRequisition = $this->purchaseRequisitionModel->find($requisition->converted_to_pr_id);
            if (!$purchaseRequisition) {
                 // Dangling reference found. The PR was deleted.
                 // Treat this SR as not converted to prevent view errors.
                 $requisition->is_converted_to_pr = 0;
                 $requisition->converted_to_pr_id = null;
            }
        }

        //  THE USER information
        $user = $this->userModel->find($currentUserId);

        return $this->render(
            $this->viewPrefix . 'store_requisitions/' . 'show',
            [
                'hashId' => $hashId,
                'requisition' => $requisition,
                'items' => $items,
                'requestor' => $requestor,
                'approver' => $approver,
                'storekeeper' => $storekeeper,
                'department' => $department,
                'purchaseRequisition' => $purchaseRequisition,
                'user' => $user,
                'isSupervisor' => $isSupervisor,
                'adminLink' => $this->adminLink,
                'backLink' => $this->backLink,
            ],
        );
    }    

    /**
     * Handles the HTMX request to add a new item row to the form.
     */
    public function addItemRow(): string
    {
        $index = (int) ($this->request->getPost('next_item_index') ?? 0);

        // Use the current index for this row
        $currentIndex = $index;

        // Calculate the next index
        $nextIndex = $index + 1;

        // Fetch raw materials for dropdown
        $rawMaterials = null;
        $locations = null;

        $view = $this->viewPrefix . 'store_requisitions/_item_row';
        $data = [
            'index' => $currentIndex,
            'rawMaterials' => $rawMaterials,
            'locations' => $locations,
        ];

        // Render the item row
        $row = $this->render($view, $data);

        // Send an "out of band" swap for hidden field (updates outside target)
        $hidden =
            '<input type="hidden" id="next_item_index" name="next_item_index" value="' .
            $nextIndex .
            '" hx-swap-oob="true">';

        return $row . $hidden;
    }


    /**
     * Handles the saving of a new store requisition and its items.
     */
    public function save()
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $type = 'store_requisitions';
        $validation = \Config\Services::validation();

        
        $srId = $this->request->getPost('id');
        $hashId = $this->request->getPost('hash_id');


        $currentUrl = $this->adminLink . ($hashId ?: 'new');

        if (!auth()->user()->can('storerequisitions.edit')) {
            return redirect()
                ->to($currentUrl)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $requisition =
            $srId !== null
                ? $this->storeRequisitionModel->find($srId)
                : new StoreRequisition();

        /** @phpstan-ignore-next-line */
        if ($requisition === null) {
            //$db->transRollback(); // Rollback transaction
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Purchasing.storeRequisition'),
                    ]),
                );
        }

        $requisition->fill($this->request->getPost());
        $storeRequisitionData = $this->request->getPost();

        $requisitionDate = $this->request->getPost('request_date');
        $requestedBy = auth()->id();
        $departmentId = $this->request->getPost('department_id');
        $status = 'draft';

        try {
            /** add validation rules of meta to the model */

            $validationRules = [
                'department_id' => [
                    'label' => 'department id',
                    'rules' => 'required|integer',
                ],

                'request_date' => [
                    'label' => 'Request date',
                    'rules' => 'required|valid_date',
                ],
                'reference_number' => [
                    'label' => 'Requisition number',
                    'rules' => 'required',
                ],

                'itemid.*' => [
                    'label' => 'Item ID',
                    'rules' => 'permit_empty|integer',
                ],

                'itemcode.*' => [
                    'label' => 'Item code',
                    'rules' => 'permit_empty|string',
                ],

                'itemdescription.*' => [
                    'label' => 'item description',
                    'rules' => 'required',
                ],

                'itemunitofmeasure.*' => [
                    'label' => 'UOM',
                    'rules' => 'required|string',
                ],

                'itemquantity.*' => [
                    'label' => 'quantity',
                    'rules' => 'required|integer|greater_than[0]',
                ],
            ];

            if (!$this->validate($validationRules)) {
                $db->transRollback();
                $errors = $validation->getErrors();

                foreach ($errors as $field => $message) {
                    echo alert('danger', "$field: $message");
                }
                exit();
            }

            $srId = $this->request->getPost('id');
            $hashId = $this->request->getPost('hash_id');

            // Existing code remains the same until the database operations start
            if (!empty($storeRequisitionData['id'])) {
                // Update existing requisition
                $srId = $storeRequisitionData['id'];
                $hashId = $storeRequisitionData['hash_id'];
                $requisition->fill($this->request->getPost());

                if (
                    $requisition->hasChanged('reference_number') ||
                    $requisition->hasChanged('request_date') ||
                    $requisition->hasChanged('requested_by') ||
                    $requisition->hasChanged('department_id') ||
                    $requisition->hasChanged('technician_id') ||
                    $requisition->hasChanged('requesting_dept_head_id') ||
                    $requisition->hasChanged('store_chief_id') ||
                    $requisition->hasChanged('item_type') ||
                    $requisition->hasChanged('approval_status') ||
                    $requisition->hasChanged('approved_by')
                ) {
                    if (!$this->storeRequisitionModel->save($requisition)) {
                        $db->transRollback();
                        foreach ($this->storeRequisitionModel->errors() as $error) {
                            echo alert('danger', $error);
                        }
                        exit();
                    }
                }
            } else {
                $hashId = $this->storeRequisitionModel->generateUniqueHashId();
                $referenceNumber = $this->storeRequisitionModel->generateReferenceNumber(
                    $type,
                );
                $status = 'draft';

                // Extract main requisition data
                $requisitionsData = [
                    'hash_id' => $hashId,
                    'reference_number' => $referenceNumber,
                    'request_date' => $this->request->getPost('request_date'),
                    'requested_by' => auth()->id(),
                    'department_id' => $this->request->getPost('department_id'),
                    'requested_by_user_id' => auth()->id(),
                    'item_type' => 'consumable',
                    'approval_status' => $status,
                    'created_by' => auth()->id(),
                    'created_at' => $this->now,
                    'updated_at' => $this->now,
                ];
                // Create new requisition
                $srId = $this->storeRequisitionModel->protect(false)->insert(
                    $requisitionsData,
                    true,
                ); // Returns insert ID
                
                if (!$srId) {
                     $db->transRollback();
                     foreach ($this->storeRequisitionModel->errors() as $error) {
                        echo alert('danger', $error);
                    }
                    exit();
                }
            }

            if (!$srId) {
                $db->transRollback();

                throw new \RuntimeException(
                    'Failed to save main store requisition record.',
                );
            }

            // Handle item rows
            // Deleted the child
            if ($srId) {
                $this->storeRequisitionItemModel->deleteItemsBySRId($srId);
            }

            $itemIds = $this->request->getPost('itemid');
            $itemCode = $this->request->getPost('itemcode');
            $itemDescription = $this->request->getPost('itemdescription');
            $itemQuantity = $this->request->getPost('itemquantity');
            $itemUnitOfMeasure = $this->request->getPost('itemunitofmeasure');
            $itemRemark = $this->request->getPost('itemremark');

            $itemData = [];

            foreach ($itemIds as $key => $itemId) {
                $itemNoted = $itemRemark[$key] ?? '';

                $itemData = [
                    'store_requisition_id' => $srId,
                    //'item_type' => $itemType,
                    'item_id' => $itemId,
                    'code' => $itemCode[$key],
                    'description' => $itemDescription[$key],
                    'quantity' => $itemQuantity[$key],
                    'unit_of_measure' => $itemUnitOfMeasure[$key],
                    'notes' => $itemNoted,
                    'created_at' => $this->now,
                    'updated_at' => $this->now,
                ];

                $this->storeRequisitionItemModel->insert($itemData);
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaction failed.');
            }

            session()->setFlashdata(
                'primary',
                lang('Bonfire.resourceSaved', [
                    lang('Purchasing.storeRequisition'),
                ]),
            );

            return $this->response
                ->setHeader('HX-Redirect', $this->adminLink . 'edit/' . $hashId)
                ->setStatusCode(200);
        } catch (\Exception $e) {
            $db->transRollback();
            echo alert('danger', $e->getMessage());
            exit();
        }
    }

    /**
     * Load modal for draft requisition to pending_supervisor for supervisor pending
     */
    public function showRequisitionFormSubmitForPendingSupervisor($hashId)
    {
        $currentUserId = intval(auth()->id());

        $requisition = $this->storeRequisitionModel->getSRsByHashId($hashId);

        if ($requisition === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Purchasing.storeRequisition'),
                    ]),
                );
        }

        $items = $this->storeRequisitionItemModel->getItemsForSR(
            $requisition->id,
        );

        // Requested by user by full_name
        $requested_by_user = $this->userModel->find($requisition->requested_by_user_id);

        // Get approved by information
        $approver_supervisor = $this->userModel->find($requisition->approved_by);

        //  Get department details
        $department = $this->departmentModel->find($requisition->department_id);

        return $this->render(
            $this->viewPrefix . 'store_requisitions/' . 'form_pending_supervisor',
            [
                'hashId' => $hashId,
                'requisition' => $requisition,
                'items' => $items,
                'requestor' => $requested_by_user,
                'approver_supervisor' => $approver_supervisor,
                'department' => $department,
                'adminLink' => $this->adminLink,
            ],
        );
    }


    /**
     * From draft to pending_supervisor
     * This method handles the initial request for pending supervisor.
     * Method Name: submitForPendingSupervisor
     * Purpose: Changes the store requisition's status from 'draft' to 'pending_supervisor'. This name clearly shows what the user is doing.
     * 
     */
    public function submitForPendingSupervisor()
    {
        // Your code to change the status to 'pending_supervisor'

        // Get the current user's ID (Technician)
        $currentUserId = auth()->id();
        
        // Find the employee record and get the supervisor's ID (reports_to_id)
        $employee = $this->employeeModel->getEmployeeByUserId($currentUserId);

        if ($employee) {
            $supervisorId = $employee->supervisor_id;
        } else {
            echo alert('danger', "Supervisor record not found. Please contact to HR or System admin.");
            exit();
        }        


        $hashId = $this->request->getPost('hash_id');

        $requisition = $this->storeRequisitionModel->getSRsByHashId($hashId);

        if (!$requisition) {
            return redirect()
                ->back()
                ->with('error', 'Store requisition not found.');
        }

        if ($requisition->approval_status === 'pending_supervisor') {
            return alert(
                'danger',
                'This store requisition is already requested for approval.',
            );
            exit();
        }

        $id = $requisition->id;
        $referenceNumber = $requisition->reference_number;

        $data = [
            'approver_supervisor_id' => $supervisorId,
            'approval_status' => 'pending_supervisor',
            'requested_by_user_id' => $currentUserId,
            'requested_by' => $currentUserId,
        ];

        if ($this->storeRequisitionModel->protect(false)->update($id, $data)) {
            session()->setFlashdata(
                'primary',
                'Store requisition ' .
                    $referenceNumber .
                    ' requested for approval successfully.',
            );

            return $this->response
                ->setHeader('HX-Redirect', $this->adminLink)
                ->setStatusCode(200);
        }

        return $this->response
            ->setHeader('HX-Redirect', $this->adminLink)
            ->setStatusCode(200);
    }

    /**
     * Load modal for pending to approve for approval
     */
    public function showRequisitionFormSubmitForPendingProcurement($hashId)
    {
        $currentUserId = intval(auth()->id());

        $requisition = $this->storeRequisitionModel->getSRsByHashId($hashId);

        if ($requisition === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Purchasing.storeRequisition'),
                    ]),
                );
        }

        $items = $this->storeRequisitionItemModel->getItemsForSR(
            $requisition->id,
        );

        // Requested by fullname
        $requestor = $this->userModel->find($requisition->requested_by);

        // Get approved by information
        $approver = $this->userModel->find($requisition->approved_by);

        //  Get department details
        $department = $this->departmentModel->find($requisition->department_id);

        return $this->render(
            $this->viewPrefix .
                'store_requisitions/' .
                'form_pending_procurement',
            [
                'hashId' => $hashId,
                'requisition' => $requisition,
                'items' => $items,
                'requestor' => $requestor,
                'approver' => $approver,
                'department' => $department,
                'adminLink' => $this->adminLink,
            ],
        );
    }


    //    
    public function forwardToProcurement(): ResponseInterface
    {
        // Change the status from 'pending_supervisor' to 'pending_procurement'
        // Submitted by supervisor
        
        $hashId = $this->request->getPost('hash_id');
        $requisition = $this->storeRequisitionModel->getSRsByHashId($hashId);

        if (!$requisition) {
            return redirect()
                ->back()
                ->with('error', 'Store requisition not found.');
        }

        if ($requisition->approval_status === 'pending_procurement') {
            return alert(
                'danger',
                'This store requisition is already approved.',
            );
            exit();
        }

        $id = $requisition->id;
        $referenceNumber = $requisition->reference_number;

        $data = [
            'approval_status' => 'pending_procurement',
            'approver_supervisor_at' => $this->now,
        ];

        if ($this->storeRequisitionModel->protect(false)->update($id, $data)) {
            session()->setFlashdata(
                'primary',
                'Store requisition ' .
                    $referenceNumber .
                    ' approved successfully.',
            );

            return $this->response
                ->setHeader('HX-Redirect', $this->adminLink)
                ->setStatusCode(200);
        }

        return $this->response
            ->setHeader('HX-Redirect', $this->adminLink)
            ->setStatusCode(200);
    }   



    /**
     * Load modal for pending to approve for approval
     */
    public function showRequisitionFormForApproveProcurement($hashId)
    {
        $currentUserId = intval(auth()->id());

        $requisition = $this->storeRequisitionModel->getSRsByHashId($hashId);

        if ($requisition === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Purchasing.storeRequisition'),
                    ]),
                );
        }

        $items = $this->storeRequisitionItemModel->getItemsForSR(
            $requisition->id,
        );

        // Requested by fullname
        $requestor = $this->userModel->find($requisition->requested_by);

        // Get approved by information
        $approver = $this->userModel->find($requisition->approved_by);

        //  Get department details
        $department = $this->departmentModel->find($requisition->department_id);

        return $this->render(
            $this->viewPrefix .
                'store_requisitions/' .
                'form_approve_requisition',
            [
                'hashId' => $hashId,
                'requisition' => $requisition,
                'items' => $items,
                'requestor' => $requestor,
                'approver' => $approver,
                'department' => $department,
                'adminLink' => $this->adminLink,
            ],
        );
    }
    
 






    // 
    public function approveProcurementRequisition()
    {
        // Your code to change the status to 'approved'
        // 'draft','pending_supervisor','approved_by_supervisor','pending_procurement','approved_by_procurement','approved','rejected','issued'

        $hashId = $this->request->getPost('hash_id');
        $requisition = $this->storeRequisitionModel->getSRsByHashId($hashId);

        if (!$requisition) {
            return redirect()
                ->back()
                ->with('error', 'Store requisition not found.');
        }

        if ($requisition->approval_status === 'approved') {
            return alert(
                'danger',
                'This store requisition is already approved.',
            );
            exit();
        }

        $id = $requisition->id;
        $referenceNumber = $requisition->reference_number;

        $data = [
            'approval_status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => $this->now,
        ];

        if ($this->storeRequisitionModel->protect(false)->update($id, $data)) {
            session()->setFlashdata(
                'primary',
                'Store requisition ' .
                    $referenceNumber .
                    ' approved successfully.',
            );

            return $this->response
                ->setHeader('HX-Redirect', $this->adminLink)
                ->setStatusCode(200);
        }

        return $this->response
            ->setHeader('HX-Redirect', $this->adminLink)
            ->setStatusCode(200);
    }     



    /**
     * Load modal for pending to approve for approval
     */
    public function showReturnToDraftForm($hashId)
    {
        $currentUserId = intval(auth()->id());

        $requisition = $this->storeRequisitionModel->getSRsByHashId($hashId);

        if ($requisition === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Purchasing.storeRequisition'),
                    ]),
                );
        }

        $items = $this->storeRequisitionItemModel->getItemsForSR(
            $requisition->id,
        );

        // Requested by fullname
        $requestor = $this->userModel->find($requisition->requested_by);

        // Get approved by information
        $approver = $this->userModel->find($requisition->approved_by);

        //  Get department details
        $department = $this->departmentModel->find($requisition->department_id);

        return $this->render(
            $this->viewPrefix . 'store_requisitions/' . 'form_return_to_draft',
            [
                'hashId' => $hashId,
                'requisition' => $requisition,
                'items' => $items,
                'requestor' => $requestor,
                'approver' => $approver,
                'department' => $department,
                'adminLink' => $this->adminLink,
            ],
        );
    }
    
 



    /**
     * Change pending store requisition to draft
     */
    public function returnToDraft(): ResponseInterface
    {
        // Get the hash_id from POST
        $hashId = $this->request->getPost('hash_id');

        // Validate input
        if (empty($hashId)) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'message' => 'Invalid or missing hash_id.',
            ]);
        }

        $requisition = $this->storeRequisitionModel->getSRsByHashId($hashId);

        // Check if the document exists
        if (!$requisition) {
            log_message(
                'error',
                'Store requisition not found for hash_id: ' . $hashId,
            );
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 'error',
                'message' => 'Store requisition not found.',
            ]);
        }

        // Check if already in draft status
        if ($requisition->approval_status === 'draft') {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'message' =>
                    'This store requisition is already in draft status.',
                'redirect' => $this->adminLink,
            ]);
        }

        // Prepare data for update
        $id = $requisition->id;
        $referenceNumber = $requisition->reference_number;
        $data = [
            'approval_status' => 'draft',
            'updated_at' => $this->now,
        ];

        // Attempt to update the document
        try {
            if ($this->storeRequisitionModel->protect(false)->update($id, $data)) {
                // Set success flashdata
                session()->setFlashdata(
                    'primary',
                    "Store requisition {$referenceNumber} returned to draft successfully.",
                );

                // Return HTMX-compatible response
                return $this->response->setStatusCode(200)->setJSON([
                    'status' => 'success',
                    'message' => "Store requisition number {$referenceNumber} returned to draft successfully.",
                    'redirect' => $this->adminLink,
                ]);
                
            } else {
                log_message(
                    'error',
                    'Failed to update store requisition ID: ' . $id,
                );
                return $this->response->setStatusCode(500)->setJSON([
                    'status' => 'error',
                    'message' => 'Failed to update store requisition.',
                ]);
            }
        } catch (\Exception $e) {
            log_message(
                'error',
                'Exception updating store requisition ID: ' .
                    $id .
                    ' - ' .
                    $e->getMessage(),
            );
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' =>
                    'An error occurred while updating the store requisition.',
            ]);
        }
    }

    /**
     * Converts a Store Requisition to a Purchase Requisition
     * 
     * This method automates the conversion process when a Storekeeper initiates
     * the conversion from the user interface. It handles the core business logic
     * of transforming a store requisition (internal inventory request) into a 
     * purchase requisition (external procurement request).
     * 
     * Workflow:
     * 1. Accepts a Store Requisition ID as input
     * 2. Delegates the conversion logic to the PurchaseRequisitionModel
     * 3. Handles success/error responses with appropriate user feedback
     * 4. Redirects to the appropriate views based on outcome
     * 
     * @param int $srId The ID of the Store Requisition to be converted
     * @return \CodeIgniter\HTTP\RedirectResponse Redirects to appropriate page with flash message
     * 
     * @throws \Exception If the model operation fails (handled by error redirect)
     * 
     * Usage Scenario:
     * - Storekeeper reviews a Store Requisition and determines items need to be purchased
     * - Storekeeper clicks "Convert to Purchase Requisition" button
     * - This method is invoked via the corresponding route
     * - System creates a new Purchase Requisition with items from the Store Requisition
     * - User is redirected to edit the new PR for final review and submission
     */

    public function convertPr(int $srId)
    {
        
        $srId = intval($srId);
        // 1. Load the models
        $prModel = model($this->modelPrefix . 'PurchaseRequisitionModel');
        $srModel = model($this->modelPrefix . 'StoreRequisitionModel');;


        // 2. Security Check: Make sure the SR exists and is Approved
        $sr = $srModel->find($srId);
        if (!$sr || $sr->approval_status !== 'approved') {
            return redirect()->back()->with('error', 'Only approved requisitions can be converted.');
        }

        // 3. Logic Check: Don't convert if it was already converted
        if ($sr->is_converted_to_pr == 1) {
            return redirect()->back()->with('error', 'This requisition has already been converted to a PR.');
        }

        // 4. Run the conversion (using the model function we created earlier)
        $newPrHashId = $prModel->createFromStoreRequisition($srId);

        if ($newPrHashId) {
            // Redirect the Storekeeper to the new PR so they can check it
            return redirect()->to(site_url("admin/purchasing/purchase-requisitions/edit/$newPrHashId"))
                             ->with('message', 'SR successfully converted to PR Draft.');
        }

        return redirect()->back()->with('error', 'Unable to convert. Please try again.');
    }    





    /**
     * Autocomplete item search for use in dynamic form fields.
     *
     * This method is triggered via an AJAX request. It searches the item database
     * based on the user's input term (partial match across several fields).
     *
     * It returns a JSON response with a list of up to 10 matching items,
     * including basic item info like ID, title, code, unit price, and tax rate.
     *
     * Intended for frontend autocomplete dropdowns in Store requisitions, Store orders, or Goods Receiving Voucher forms.
     */
    public function searchItems()
    {
        // Ensure the request is an AJAX call
        if ($this->request->isAJAX()) {
            $searchTerm = $this->request->getGet('term'); // Get the search term from the request

            // Search items matching the input term in code, name, description, or unit_of_measure
            $items = $this->itemModel
                ->like('code', $searchTerm)
                ->orLike('title', $searchTerm)
                ->orLike('description', $searchTerm)
                ->orLike('category_type', $searchTerm)
                ->orLike('stocking_unit_measurement', $searchTerm)
                ->orderBy('code', 'ASC')
                ->findAll(10); // Limit to 10 results for performance and relevance

            // Prepare the response data for the frontend autocomplete
            $data = [];
            foreach ($items as $i) {
                // Construct a friendly item label (could be used for display later)
                $itemDescription = $i->code . ' | ' . $i->title;
                $itemValue = strtoupper(strtolower($i->title));
                $itemValueNew =
                    $i->code .
                    ' - ' .
                    strtoupper(strtolower($i->title)) .
                    ' - Qty: ' .
                    $i->current_quantity;

                $data[] = [
                    'id' => $i->id,
                    'value' => $itemValueNew, // Text shown in autocomplete box
                    'title' => $itemValue,
                    'code' => $i->code,
                    'unit_of_measure' => $i->unit_of_measure,
                ];
            }

            // Return the JSON-formatted response
            return $this->response->setJSON($data);
        }

        // If the request is not AJAX, show 404 error
        throw new \CodeIgniter\Exceptions\PageNotFoundException();
    }

    /**
     * Autocomplete item search for use in dynamic form fields.
     *
     * This method is triggered via an AJAX request. It searches the item database
     * based on the user's input term (partial match across several fields).
     *
     * It returns a JSON response with a list of up to 10 matching items,
     * including basic item info like ID, title, code, unit price, and tax rate.
     *
     * Intended for frontend autocomplete dropdowns in requisition, or order forms.
     */
    public function getItemDetails()
    {
        if ($this->request->isAJAX()) {
            $searchTerm = $this->request->getGet('searchTerm');

            // Search clients matching the term
            $items = $this->itemModel
                ->where('code', $searchTerm)
                ->orderBy('title', 'ASC')
                ->findAll(10); // Limit to 10 results

            // Prepare response data
            $data = [];
            foreach ($items as $item) {
                $value = strtoupper(strtolower($item->title));
                $unitOfMeasure = mb_strtoupper(
                    $item->stocking_unit_measurement,
                );
                $itemName = $item->title;
                $itemDescription = $item->description;

                $data[] = [
                    'id' => $item->id,
                    'value' => $value,
                    'title' => $itemName,
                    'itemid' => $item->id,
                    'itemcode' => $item->code,
                    'itemdescription' => $itemName,
                    'itemunitofmeasure' => $unitOfMeasure,
                ];
            }

            return $this->response->setJSON($data);
        }

        throw new \CodeIgniter\Exceptions\PageNotFoundException();
    }
}
