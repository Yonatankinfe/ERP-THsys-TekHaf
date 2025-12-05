<?php

namespace App\Modules\Purchasing\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Users\Models\UserModel;
use App\Modules\Purchasing\Models\PurchaseRequisitionModel;
use App\Modules\Purchasing\Models\PurchaseRequisitionItemModel;
use App\Modules\RawMaterials\Models\RawMaterialModel;
use App\Modules\Departments\Models\DepartmentsModel;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;
use App\Modules\Purchasing\Entities\PurchaseRequisition;

class PurchaseRequisitionsController extends AdminController
{
    protected $purchaseRequisitionModel;
    protected $purchaseRequisitionItemModel;
    protected $rawMaterialModel;
    protected $departmentModel;
    protected $userModel;
    public $now;
    public $today;
    protected $adminLink;

    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\Purchasing\Views\\';
    protected $modelPrefix = 'App\Modules\Purchasing\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);

        $this->purchaseRequisitionModel = new PurchaseRequisitionModel();
        $this->purchaseRequisitionItemModel = new PurchaseRequisitionItemModel();
        $this->rawMaterialModel = new RawMaterialModel();
        $this->departmentModel = new DepartmentsModel();
        $this->userModel = new UserModel();

        $this->now = date('Y-m-d H:i:s');
        $this->today = date('Y-m-d');

        $this->adminLink = site_url(
            ADMIN_AREA . '/purchasing/purchase-requisitions/',
        );
    }

    /**
     * Displays the main page for all purchase requisitions.
     * This will load the initial HTML, and an HTMX request will then populate the list.
     */
    public function list()
    {

        return $this->render(
            $this->viewPrefix . 'purchase_requisitions/' . 'list',
            [
                
                'requisitionsToday'    => $this->purchaseRequisitionModel->getRequisitionsToday(),
                'requisitions7Days'    => $this->purchaseRequisitionModel->getRequisitionsLast7Days(),
                'requisitions30Days'   => $this->purchaseRequisitionModel->getRequisitionsLast30Days(),
                'adminLink' => $this->adminLink,
            ],
        );
    }

    /**
     * Fetches and displays a list of all purchase requisitions.
     * This method is designed to be called by HTMX to update a specific part of the page.
     */
    public function showAll()
    {
        //$requisitions = $this->purchaseRequisitionModel->findAll();
        $requisitions = $this->purchaseRequisitionModel->getRequisitionsByFilters();

        return $this->render(
            $this->viewPrefix . 'purchase_requisitions/' . '_list',
            [
                'requisitions' => $requisitions,
                'adminLink' => $this->adminLink,
            ],
        );
    }

    /**
     * Display the Show form for a single customer.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function show($hashId)
    {
        $currentUserId = intval(auth()->id());

        if (!auth()->user()->can('purchaserequisitions.view')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $requisition = $this->purchaseRequisitionModel->getRequisitionsByHashId(
            $hashId,
        );

        if ($requisition === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Purchasing.purchaseRequisition'),
                    ]),
                );
        }

        $items = $this->purchaseRequisitionItemModel->getItemsForRequisition(
            $requisition->id,
        );

        // Requested by fullname
        $requestor = $this->userModel->find($requisition->requested_by);

        // Get approved by information
        $approver = $this->userModel->find($requisition->approved_by);

        //  Get department details
        $department = $this->departmentModel->find($requisition->department_id);

        //  Get user details
        $user = $this->userModel->find($currentUserId);

        return $this->render(
            $this->viewPrefix . 'purchase_requisitions/' . 'show',
            [
                'hashId' => $hashId,
                'requisition' => $requisition,
                'items' => $items,
                'requestor' => $requestor,
                'approver' => $approver,
                'department' => $department,
                'user' => $user,
                'adminLink' => $this->adminLink,
            ],
        );
    }



    /**
     * Displays the form for creating a new purchase requisition.
     * The form will likely use Alpine.js for dynamic line items.
     */
    public function create()
    {
        if (!auth()->user()->can('purchaserequisitions.edit')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $userId = auth()->id();

        $requisition = new PurchaseRequisition();
        $departments = $this->departmentModel
            ->orderBy('title', 'ASC')
            ->findAll();

        $requestor = $this->userModel->find($userId);

        // Get the latest requisition reference number (for the current year)
        $lastReferenceNumber = $this->purchaseRequisitionModel
            ->select('reference_number')
            ->orderBy('id', 'DESC') // Sort by id to get the latest
            ->first();

        // Extract the number part from the reference number
        $referenceNumber = $this->generateNextReferenceNumber(
            $lastReferenceNumber,
        );


        $view = $this->viewPrefix . 'purchase_requisitions/form';

        $data = [
                'requisition' => $requisition,
                'requisitionNumber' => $referenceNumber,
                'departments' => $departments,
                'requestor' => $requestor,
                'now' => $this->now,
                'today' => $this->today,
                'adminLink' => $this->adminLink,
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
        if (!auth()->user()->can('purchaserequisitions.edit')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $userId = auth()->id();

        $requisition = $this->purchaseRequisitionModel->getRequisitionsByHashId(
            $hashId,
        );

        if ($requisition === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Purchasing.purchaseRequisition'),
                    ]),
                );
        }

        $departments = $this->departmentModel
            ->orderBy('title', 'ASC')
            ->findAll();

        $items = $this->purchaseRequisitionItemModel->getItemsForRequisition(
            $requisition->id,
        );

        // Assigned HashId
        if (!empty($requisition->reference_number)) {
            $referenceNumber = $requisition->reference_number;
        } else {
            // Generate a new reference_number
            $lastReferenceNumber = $this->purchaseRequisitionModel
                ->select('reference_number')
                ->orderBy('id', 'DESC') // Sort by id to get the latest
                ->first();

            // Extract the number part from the reference number
            $referenceNumber = $this->generateNextReferenceNumber(
                $lastReferenceNumber,
            );
        }

        // Requested by
        $requestedById = esc($requisition->requested_by);

        if ($requestedById > 0) {
            $requestor = $this->userModel->find($requestedById);
        } else {
            $requestor = $this->userModel->find($userId);
        }


        $view = $this->viewPrefix . 'purchase_requisitions/form';
        
        $data = [
                'requisition' => $requisition,
                'requisitionNumber' => $referenceNumber,
                'items' => $items,
                'departments' => $departments,
                'requestor' => $requestor,
                'now' => $this->now,
                'today' => $this->today,
                'adminLink' => $this->adminLink,
            ];
        
        return $this->render($view, $data);

    }

    /**
     * Handles the saving of a new purchase requisition and its items.
     */
    public function save()
    {
        $requisitionId = $this->request->getPost('id');
        $hashId = $this->request->getPost('hash_id');

        $currentUrl = $this->adminLink . ($hashId ?: 'new');

        if (!auth()->user()->can('purchaserequisitions.edit')) {
            return redirect()
                ->to($currentUrl)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $requisition =
            $requisitionId !== null
                ? $this->purchaseRequisitionModel->find($requisitionId)
                : new PurchaseRequisition();

        /** @phpstan-ignore-next-line */
        if ($requisition === null) {
            //$db->transRollback(); // Rollback transaction
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Purchasing.purchaseRequisition'),
                    ]),
                );
        }

        $requisition->fill($this->request->getPost());

        $purchaseRequisitionData = $this->request->getPost();

        $requisitionDate = $this->request->getPost('request_date');
        $requestedBy = auth()->id();
        $departmentId = $this->request->getPost('department_id');
        $itemType = $this->request->getPost('item_type');
        $priority = $this->request->getPost('priority');
        $status = 'draft';
        $purpose = $this->request->getPost('purpose');
        $notes = $this->request->getPost('notes');

        $itemIdArray = $this->request->getPost('itemid');

        // 'raw_material','finished_goods','consumable','equipment'
        
        $type = 'purchase_requisitions';

        $validation = \Config\Services::validation();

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
                'label' => 'item id',
                'rules' => 'required|integer',
            ],
            'itemcode.*' => [
                'label' => 'item code',
                'rules' => 'required',
            ],
            'itemdescription.*' => [
                'label' => 'item description',
                'rules' => 'required',
            ],
            'itemquantity.*' => [
                'label' => 'quantity',
                'rules' => 'required|integer|greater_than[0]',
            ],
            
        ];

        if (!$this->validate($validationRules)) {
            foreach ($validation->getErrors() as $message) {
                echo alert('danger', "$message");
            }
            exit();
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Existing code remains the same until the database operations start

            if (!empty($purchaseRequisitionData['id'])) {
                // Update existing requisition
                $purchaseRequisitionId = $purchaseRequisitionData['id'];
                $hashId = $purchaseRequisitionData['hash_id'];
                $requisition->fill($this->request->getPost());

                if (
                    $requisition->hasChanged('reference_number') ||
                    $requisition->hasChanged('request_date') ||
                    $requisition->hasChanged('requested_by') ||
                    $requisition->hasChanged('department_id') ||
                    $requisition->hasChanged('item_type') ||
                    $requisition->hasChanged('priority') ||
                    $requisition->hasChanged('status') ||
                    $requisition->hasChanged('purpose') ||
                    $requisition->hasChanged('notes')
                ) {
                    $this->purchaseRequisitionModel->save($requisition);
                }
            } else {
                $hashId = $this->generateUniqueHashId();
                $referenceNumber = $this->generateReferenceNumber($type);

                // Extract main requisition data
                $requisitionsData = [
                    'hash_id' => $hashId,
                    'reference_number' => $referenceNumber,
                    'request_date' => $requisitionDate,
                    'requested_by' => $requestedBy,
                    'department_id' => $departmentId,
                    'item_type' => $itemType,
                    'priority' => $priority,
                    'approval_status' => $status,
                    'purpose' => $purpose,
                    'notes' => $notes,
                    'created_at' => $this->now,
                    'updated_at' => $this->now,
                ];
                // Create new requisition
                $requisitionId = $this->purchaseRequisitionModel->insert(
                    $requisitionsData,
                    true,
                ); // Returns insert ID
            }

            // Handle item rows

            if (!empty($purchaseRequisitionData['itemdescription'])) {
                $this->purchaseRequisitionItemModel
                    ->where('purchase_requisition_id', $requisitionId)
                    ->delete();

                $itemData = [];
                foreach (
                    $purchaseRequisitionData['itemdescription']
                    as $index => $description
                ) {
                    $itemData = [
                        'purchase_requisition_id' => $requisitionId,
                        'item_type' => $itemType,
                        'item_id' => null,
                        'raw_material_id' =>
                            $purchaseRequisitionData['itemid'][$index],
                        'description' => $description,
                        'code' => $purchaseRequisitionData['itemcode'][$index],
                        'quantity' =>
                            $purchaseRequisitionData['itemquantity'][$index],
                        'unit_of_measure' =>
                            $purchaseRequisitionData['itemunitofmeasure'][
                                $index
                            ],
                        'notes' =>
                            $purchaseRequisitionData['itemremark'][$index],
                    ];

                    $this->purchaseRequisitionItemModel->insert($itemData);
                }
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaction failed.');
            }

            session()->setFlashdata(
                'primary',
                lang('Bonfire.resourceSaved', [
                    lang('Purchasing.purchaseRequisition'),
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
     * Load modal for draft requisition to pending for approval
     */
    public function showRequisitionFormSubmitForApproval($hashId)
    {
        $currentUserId = intval(auth()->id());

        $requisition = $this->purchaseRequisitionModel->getRequisitionsByHashId(
            $hashId,
        );

        if ($requisition === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Purchasing.purchaseRequisition'),
                    ]),
                );
        }

        $items = $this->purchaseRequisitionItemModel->getItemsForRequisition(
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
                'purchase_requisitions/' .
                'form_approval_request',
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
     * From Draft to Pending
     * This method handles the initial request for approval.
     * Method Name: submitForApproval
     * Purpose: Changes the requisition's status from 'draft' to 'pending'. This name clearly shows what the user is doing.
     */

    public function submitForApproval()
    {
        // Your code to change the status to 'pending'

        $hashId = $this->request->getPost('hash_id');

        $requisition = $this->purchaseRequisitionModel->getRequisitionsByHashId(
            $hashId,
        );

        if (!$requisition) {
            return redirect()
                ->back()
                ->with('error', 'Purchase requisition not found.');
        }

        if ($requisition->approval_status === 'pending') {
            return alert(
                'danger',
                'This purchase requisition is already requested for approval.',
            );
            exit();
        }

        $id = $requisition->id;
        $referenceNumber = $requisition->reference_number;

        $data = [
            'approval_status' => 'pending',
        ];

        if ($this->purchaseRequisitionModel->update($id, $data)) {
            session()->setFlashdata(
                'primary',
                'Purchase requisition ' .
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
    public function showRequisitionFormForApproveRequisition($hashId)
    {
        $currentUserId = intval(auth()->id());

        $requisition = $this->purchaseRequisitionModel->getRequisitionsByHashId(
            $hashId,
        );

        if ($requisition === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Purchasing.purchaseRequisition'),
                    ]),
                );
        }

        $items = $this->purchaseRequisitionItemModel->getItemsForRequisition(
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
                'purchase_requisitions/' .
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

    /**
     * Load modal for pending to approve for approval
     */
    public function showReturnToDraftForm($hashId)
    {
        $currentUserId = intval(auth()->id());

        $requisition = $this->purchaseRequisitionModel->getRequisitionsByHashId(
            $hashId,
        );

        if ($requisition === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Purchasing.purchaseRequisition'),
                    ]),
                );
        }

        $items = $this->purchaseRequisitionItemModel->getItemsForRequisition(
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
                'purchase_requisitions/' .
                'form_return_to_draft',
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

    public function approveRequisition()
    {
        // Your code to change the status to 'approved'

        $hashId = $this->request->getPost('hash_id');
        $requisition = $this->purchaseRequisitionModel->getRequisitionsByHashId(
            $hashId,
        );

        if (!$requisition) {
            return redirect()
                ->back()
                ->with('error', 'Purchase requisition not found.');
        }

        if ($requisition->approval_status === 'approved') {
            return alert(
                'danger',
                'This purchase requisition is already approved.',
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

        if ($this->purchaseRequisitionModel->update($id, $data)) {
            session()->setFlashdata(
                'primary',
                'Purchase requisition ' .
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
     * Change pending purchase requisition to draft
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

        $requisition = $this->purchaseRequisitionModel->getRequisitionsByHashId(
            $hashId,
        );

        // Check if the document exists
        if (!$requisition) {
            log_message(
                'error',
                'Purchase requisition not found for hash_id: ' . $hashId,
            );
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 'error',
                'message' => 'Purchase requisition not found.',
            ]);
        }

        // Check if already in draft status
        if ($requisition->approval_status === 'draft') {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'message' =>
                    'This purchase requisition is already in draft status.',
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
            if ($this->purchaseRequisitionModel->update($id, $data)) {
                // Set success flashdata
                session()->setFlashdata(
                    'primary',
                    "Purchase requisition {$referenceNumber} returned to draft successfully.",
                );

                // Return HTMX-compatible response
                return $this->response->setStatusCode(200)->setJSON([
                    'status' => 'success',
                    'message' => "Purchase requisition number {$referenceNumber} returned to draft successfully.",
                    'redirect' => $this->adminLink,
                ]);
            } else {
                log_message(
                    'error',
                    'Failed to update purchase requisition ID: ' . $id,
                );
                return $this->response->setStatusCode(500)->setJSON([
                    'status' => 'error',
                    'message' => 'Failed to update purchase requisition.',
                ]);
            }
        } catch (\Exception $e) {
            log_message(
                'error',
                'Exception updating purchase requisition ID: ' .
                    $id .
                    ' - ' .
                    $e->getMessage(),
            );
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' =>
                    'An error occurred while updating the purchase requisition.',
            ]);
        }
    }

    

    /**
     * Fetches Purchase Requisitions data for DataTables.
     * Returns JSON data.
     */
    public function getRequisitionsTableData()
    {
        $request = service('request');

        // Collect filters from DataTables or custom form
        $filters = [
            'start_date' => $request->getGet('start_date'),
            'end_date' => $request->getGet('end_date'),
            'priority' => $request->getGet('priority'),
            'approval_status' => $request->getGet('approvalStatus'),
            'item_search' => $request->getGet('item_search'),
        ];

        $requisitionRecords = $this->purchaseRequisitionModel->getRequisitionsByFilters(
            $filters,
        );

        $dataSet = [];
        foreach ($requisitionRecords as $record) {
            $id = $record->id;
            $hashId = $record->hash_id;

            $requisitionTotalQuantity = $this->purchaseRequisitionItemModel->getTotalQuantityByRequisitionId(
                $id,
            );

            $referenceNumberLink =
    "<a href='" . url_to('purchaserequisition-show', $hashId) . "'>" . esc($record->reference_number) . '</a>';


            $statusClass = 'badge rounded-pill ';
            switch ($record->approval_status) {
                case 'pending':
                    $statusClass .= 'bg-warning text-dark';
                    break;
                case 'approved':
                    $statusClass .= 'bg-success';
                    break;
                case 'rejected':
                    $statusClass .= 'bg-danger';
                    break;
                default:
                    $statusClass .= 'bg-secondary';
            }

            // Show link
            if (auth()->user()->can('purchaserequisitions.view')) {
                $showLink =
                    "<li><a class='dropdown-item' href='" .
                    url_to('purchaserequisition-show', $hashId) .
                    "'>Show</a></li>";
            } else {
                $showLink = null;
            }

            // Edit link
            if (
                auth()->user()->can('purchaserequisitions.edit') &&
                $record->approval_status === 'draft'
            ) {
                $editLink =
                    "<li><hr class='dropdown-divider'></li><li><a class='dropdown-item' href='" .
                    url_to('purchaserequisition-edit', $hashId) .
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
                esc(standardize_name($record->full_name)),
                esc(shorten_title($record->dept_name, 30)),
                esc(ucfirst($record->priority)),
                $approvalStatus,
                $buttons,
            ];
        }

        return $this->response->setJSON(['data' => $dataSet]);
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
     * Intended for frontend autocomplete dropdowns in Purchase requisitions, Purchase orders, or Goods Receiving Voucher forms.
     */
    public function searchItems()
    {
        // Ensure the request is an AJAX call
        if ($this->request->isAJAX()) {
            $searchTerm = $this->request->getGet('term'); // Get the search term from the request

            // Search items matching the input term in code, name, description, or unit_of_measure
            $items = $this->rawMaterialModel
                ->like('code', $searchTerm)
                ->orLike('name', $searchTerm)
                ->orLike('description', $searchTerm)
                ->orLike('unit_of_measure', $searchTerm)
                ->orderBy('code', 'ASC')
                ->findAll(10); // Limit to 10 results for performance and relevance

            // Prepare the response data for the frontend autocomplete
            $data = [];
            foreach ($items as $i) {
                // Construct a friendly item label (could be used for display later)
                $itemDescription = $i->code . ' | ' . $i->name;
                $itemValue = strtoupper(strtolower($i->name));
                $itemValueNew =
                    $i->code . ' - ' . strtoupper(strtolower($i->name));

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
            $items = $this->rawMaterialModel
                ->where('code', $searchTerm)
                ->orderBy('name', 'ASC')
                ->findAll(10); // Limit to 10 results

            // Prepare response data
            $data = [];
            foreach ($items as $item) {
                $value = strtoupper(strtolower($item->name));
                $unitOfMeasure = mb_strtoupper($item->unit_of_measure);
                $itemName = $item->name;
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

    /**
     * Generate unique hash id
     */
    public function generateUniqueHashId()
    {
        // Generate 16 random bytes of binary data
        $randomBytes = random_bytes(9);

        // Convert the binary data to a hexadecimal string
        $hashId = bin2hex($randomBytes);

        return $hashId;
    }

    /**
     * Generates a unique and sequential reference number for financial documents such as requisitions.
     *
     * The generated reference number follows the format: PREFIX-YYYY-XXXX
     * - PREFIX: "PR" for Purchase requisitions (Purchase Orders), "PR".
     * - YYYY: The current year.
     * - XXXX: A 4-digit incrementing number that resets every year per document type.
     *
     * The method:
     * - Checks if there is already a number tracker entry for the given type and year.
     * - If found, it increments the last used number and updates the tracker.
     * - If not found, it initializes a new entry starting with 0001.
     * - Uses a database transaction to ensure atomicity and consistency.
     *
     * @param string $type The document type, either 'purchase_requisition' or 'purchase_orders'. Defaults to 'purchase_requisition'.
     * @return string The generated reference number, e.g., "PR-2025-0003" or "PO-2025-0001".
     * @throws \RuntimeException If the database transaction fails.
     */
    public function generateReferenceNumber($type = 'purchase_requisitions')
    {
        $db = \Config\Database::connect();
        $currentYear = date('Y');
        $invoiceNumber = '';

        $db->transStart();

        // Check if an entry exists for the type and year
        $query = $db
            ->table('purchasing_number_tracker')
            ->where(['type' => $type, 'year' => $currentYear])
            ->get();

        if ($query->getNumRows() > 0) {
            // Increment the last number
            $row = $query->getRow();
            $newNumber = $row->last_number + 1;

            // Update the last number
            $db->table('purchasing_number_tracker')
                ->where(['type' => $type, 'year' => $currentYear])
                ->update(['last_number' => $newNumber]);
        } else {
            // Create an entry for the new type and year
            $newNumber = 1;
            $db->table('purchasing_number_tracker')->insert([
                'type' => $type,
                'year' => $currentYear,
                'last_number' => $newNumber,
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            throw new \RuntimeException('Failed to generate invoice number.');
        }

        // Format the invoice number (e.g., "PR-2024-0001" or "PO-2024-0001")
        $prefix = $type === 'purchase_requisitions' ? 'PR' : 'PO';
        $invoiceNumber = sprintf(
            '%s-%d-%04d',
            $prefix,
            $currentYear,
            $newNumber,
        );

        return $invoiceNumber;
    }

    /**
     * Generate the next sequential reference number for a Purchase Requisition (PR) for the current year.
     *
     * The reference number follows the format: PR-YYYY-XXXX
     * - PI: A fixed prefix indicating Purchase Requisition.
     * - YYYY: The current year.
     * - XXXX: A 4-digit incrementing number starting from 0001 each year.
     *
     * If a last reference number exists and is from the current year, this method increments its numeric part.
     * If no reference exists or the last reference is from a different year, numbering starts from 0001.
     *
     * @param object|null $lastReference The last reference object containing `reference_number` (e.g., "PR-2025-0032").
     * @return string The next formatted reference number (e.g., "PR-2025-0033").
     */

    private function generateNextReferenceNumber($lastReference)
    {
        $currentYear = date('Y');
        $invoicePrefix = 'PR'; // Prefix for Purchase Requisitions (e.g., "PR")

        // If there is a last invoice, extract its number
        if ($lastReference) {
            $lastReferenceNumber = $lastReference->reference_number;
            // Extract the numeric part after the year prefix
            $lastParts = explode('-', $lastReferenceNumber);

            // Check if last number is valid and in the same year
            if (count($lastParts) === 3 && $lastParts[1] == $currentYear) {
                $lastNumber = (int) $lastParts[2];
            } else {
                $lastNumber = 0; // If it's the first invoice of the year
            }
        } else {
            $lastNumber = 0; // No invoices yet, start from 0
        }

        // Increment the last number by 1
        $newNumber = $lastNumber + 1;

        // Generate the new invoice number
        return sprintf('%s-%d-%04d', $invoicePrefix, $currentYear, $newNumber);
    }


}
