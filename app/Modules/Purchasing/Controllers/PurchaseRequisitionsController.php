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
use App\Modules\Purchasing\Models\StoreRequisitionModel;
use App\Modules\Purchasing\Models\PurchaseRequisitionItemModel;
use App\Modules\Items\Models\ItemModel;
use App\Modules\Departments\Models\DepartmentsModel;
use App\Modules\Purchasing\Models\PurchaseOrderModel;
use App\Modules\Company\Models\CompanyModel;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;
use CodeIgniter\HTTP\RedirectResponse;
use Config\Services;

use App\Modules\Purchasing\Entities\PurchaseRequisition;

class PurchaseRequisitionsController extends AdminController
{
    protected $prModel;
    protected $prItemModel;
    protected $itemModel;
    protected $departmentModel;
    protected $userModel;
    protected $poModel;
    protected $companyModel;
    public $now;
    public $today;
    protected $adminLink;

    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\Purchasing\Views\\';
    protected $modelPrefix = 'App\Modules\Purchasing\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        $this->prModel = new PurchaseRequisitionModel();
        $this->prItemModel = new PurchaseRequisitionItemModel();
        $this->itemModel = new ItemModel();
        $this->departmentModel = new DepartmentsModel();
        $this->userModel = new UserModel();
        $this->poModel = new PurchaseOrderModel();
        $this->companyModel = new CompanyModel();

        $this->today = date('Y-m-d');
        $this->now = date('Y-m-d H:i:s');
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
            $this->viewPrefix . 'purchase_requisitions/list',
            [                
                'requisitionsToday'    => $this->prModel->getRequisitionsToday(),
                'requisitions7Days'    => $this->prModel->getRequisitionsLast7Days(),
                'requisitions30Days'   => $this->prModel->getRequisitionsLast30Days(),
                'adminLink' => $this->adminLink,
            ],
        );
    }

    /**
     * Fetches Purchase Requisitions data for DataTables.
     * Returns JSON data.
     */
    public function getRequisitionsTableData()
    {
        $request = service('request');

        $currentUser = auth()->user();
        $currentUserId = intval(auth()->id());

        $hasListPermission = $currentUser->can('purchaserequisitions.list');
        $hasViewPermission = $currentUser->can('purchaserequisitions.view');
        $hasEditPermission = $currentUser->can('purchaserequisitions.edit');
        $hasAllAccess      = $currentUser->can('purchaserequisitions.all_access');

        // Collect filters from DataTables or custom form
        $filters = [
            'start_date' => $request->getGet('start_date'),
            'end_date' => $request->getGet('end_date'),
            'priority' => $request->getGet('priority'),
            'approval_status' => $request->getGet('approvalStatus'),
            'item_search' => $request->getGet('item_search'),
        ];

        $requisitionRecords = $this->prModel->getRequisitionsByFilters(
            $filters,
        );

        $dataSet = [];
        foreach ($requisitionRecords as $record) {
            $id = $record->id;
            $hashId = $record->hash_id;

            $requisitionTotalQuantity = $this->prItemModel->getTotalQuantityByRequisitionId(
                $id,
            );

            $referenceNumber = 'PR-' . esc($record->reference_number);
            $referenceNumberLink =
    "<a href='" . url_to('purchaserequisition-show', $hashId) . "'>" . $referenceNumber . '</a>';


            // Show link
            if ($hasViewPermission) {
                $showLink =
                    "<li><a class='dropdown-item' href='" .
                    url_to('purchaserequisition-show', $hashId) .
                    "'>Show</a></li>";
            } else {
                $showLink = null;
            }

            // Edit link
            if ($hasEditPermission &&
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

            $dataSet[] = [
                $referenceNumberLink,
                esc($record->request_date),
                esc($requisitionTotalQuantity),
                esc(standardize_name($record->requester_full_name)),
                esc(shorten_title($record->dept_name, 30)),
                esc(remove_underscore($record->priority)),
                getApprovalBadge(esc($record->approval_status)),
                $buttons,
            ];
        }
        return $this->response->setJSON(['data' => $dataSet]);
    }

    /**
     * Fetches and displays a list of all purchase requisitions.
     * This method is designed to be called by HTMX to update a specific part of the page.
     */
    public function showAll()
    {
        //$requisitions = $this->prModel->findAll();
        $requisitions = $this->prModel->getRequisitionsByFilters();

        $view = $this->viewPrefix . 'purchase_requisitions/' . '_list';
        $data = [
                'requisitions' => $requisitions,
                'adminLink' => $this->adminLink,
        ];
        return $this->render($view, $data);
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

        $requisition = $this->prModel->getRequisitionWithRelations($hashId);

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

        $items = $this->prItemModel->getItemsForRequisition(
            $requisition->id,
        );

        // Requested by fullname
        $requestor = $this->userModel->find($requisition->requested_by);

        //  Get user details
        $user = $this->userModel->find($currentUserId);

        // THE PURCHASE ORDER information
        $purchaseOrder = $this->poModel->find($requisition->converted_to_po_id);

        // THE CONVERTER information
        $converter = $this->userModel->find($requisition->converted_by);

        return $this->render(
            $this->viewPrefix . 'purchase_requisitions/show',
            [
                'hashId' => $hashId,
                'requisition' => $requisition,
                'items' => $items,
                'purchaseOrder' => $purchaseOrder,              
                'converter' => $converter,                
                'user' => $user,
                'adminLink' => $this->adminLink,
            ],
        );
    }    


  /**
     * Display the Show form for a single customer.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function print($hashId)
    {
        $currentUserId = intval(auth()->id());

        if (!auth()->user()->can('purchaserequisitions.view')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $record = $this->prModel->getRequisitionWithRelations($hashId);

        if ($record === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Purchasing.purchaseRequisition'),
                    ]),
                );
        }

        $items = $this->prItemModel->getItemsForRequisition(
            $record->id,
        );     

        $company = $this->companyModel->first();

        $view = $this->viewPrefix . 'purchase_requisitions/print';
        $data = [
                'hashId' => $hashId,
                'record' => $record,
                'items' => $items,
                'company' => $company,
            ];

        return $this->render($view, $data);
    }   


    /**
     * Displays all purchase requisitions items that have item_id IS NULL.
     * 
     */
    public function getFreeTextItems()
    {
        $freeTextItems = $this->prItemModel->getItemsWithoutValidId();
        $view = $this->viewPrefix . 'purchase_requisitions/free_text_items_list';
        $data = [
                'items' => $freeTextItems,
                'adminLink' => $this->adminLink,
                ];            
        
        return $this->render($view, $data);
    }

    /**
     * 
     */
    public function showItemConversionModal($prItemId)
    {
        $item = $this->prItemModel->getPRItemWithDetails($prItemId);
        
        if (!$item) {
            return $this->response->setStatusCode(404)->setBody('Item not found');
        }

        $view = $this->viewPrefix . 'purchase_requisitions/conversion_modal';
        
        $data = [
                    'pr_item' => $item,
                ];
        
        return $this->render($view, $data);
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

        // Get the latest requisition reference number
        $lastReferenceNumber = $this->prModel->getLatestReferenceNumber();            

        // Extract the number part from the reference number
        $referenceNumber = $this->prModel->generateNextReferenceNumber(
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

        $requisition = $this->prModel->getRequisitionWithRelations(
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

        if ($requisition->is_converted_to_po == 1) {

            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Purchasing.prAlreadyConverted'),
                );
        }

        $departments = $this->departmentModel
            ->orderBy('title', 'ASC')
            ->findAll();

        $items = $this->prItemModel->getItemsForRequisition(
            $requisition->id,
        );

        // Assigned HashId
        if (!empty($requisition->reference_number)) {
            $referenceNumber = $requisition->reference_number;
        } else {
            // Generate a new reference_number
            $lastReferenceNumber = $this->prModel
                ->select('reference_number')
                ->orderBy('id', 'DESC') // Sort by id to get the latest
                ->first();

            // Extract the number part from the reference number
            $referenceNumber = $this->generateNextReferenceNumber(
                $lastReferenceNumber,
            );
        }

        $view = $this->viewPrefix . 'purchase_requisitions/form';        
        $data = [
                'requisition' => $requisition,
                'requisitionNumber' => $referenceNumber,
                'items' => $items,
                'departments' => $departments,
                'now' => $this->now,
                'today' => $this->today,
                'adminLink' => $this->adminLink,
            ];
        
        return $this->render($view, $data);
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
        $rawMaterials = NULL;
        $locations = NULL;

        $view = $this->viewPrefix . 'purchase_requisitions/_item_row';
        $data = [
                'index' => $currentIndex,
                'rawMaterials' => $rawMaterials,
                'locations' => $locations,
                ];

        // Render the item row
        $row = $this->render($view, $data);

        // Send an "out of band" swap for hidden field (updates outside target)
        $hidden = '<input type="hidden" id="next_item_index" name="next_item_index" value="' . $nextIndex . '" hx-swap-oob="true">';

        return $row . $hidden;
    }

    /**
     * Handles the saving of a new purchase requisition and its items.
     */
    public function save()
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $type = 'purchase_requisitions';
        $validation = \Config\Services::validation();

        $prId = $this->request->getPost('id');
        $hashId = $this->request->getPost('hash_id');

        $currentUrl = $this->adminLink . ($hashId ?: 'new');

        if (!auth()->user()->can('purchaserequisitions.edit')) {
            return redirect()
                ->to($currentUrl)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $requisition =
            $prId !== null
                ? $this->prModel->find($prId)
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
        //$storeRequisitionId = $this->request->getPost('store_requisition_id');
        $storeRequisitionId = 1;
        $itemType = $this->request->getPost('item_type');
        $sourcingType = $this->request->getPost('sourcing_type');
        $priority = $this->request->getPost('priority');
        $status = 'draft';
        $purpose = $this->request->getPost('purpose');
        $notes = $this->request->getPost('notes');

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

            $sivId = $this->request->getPost('id');
            $hashId = $this->request->getPost('hash_id');
      
            // Existing code remains the same until the database operations start
            if (!empty($purchaseRequisitionData['id'])) {
                // Update existing requisition
                $prId = $purchaseRequisitionData['id'];
                $hashId = $purchaseRequisitionData['hash_id'];
                $requisition->fill($this->request->getPost());

                if (
                    $requisition->hasChanged('reference_number') ||
                    $requisition->hasChanged('request_date') ||
                    $requisition->hasChanged('requested_by') ||
                    $requisition->hasChanged('department_id') ||
                    $requisition->hasChanged('store_requisition_id') ||
                    $requisition->hasChanged('item_type') ||
                    $requisition->hasChanged('sourcing_type') ||
                    $requisition->hasChanged('priority') ||
                    $requisition->hasChanged('approval_status') ||
                    $requisition->hasChanged('purpose') ||
                    $requisition->hasChanged('notes') ||
                    $requisition->hasChanged('approved_by')
                ) {
                    if (!$this->prModel->save($requisition)) {
                        $db->transRollback();
                         foreach ($this->prModel->errors() as $error) {
                            echo alert('danger', $error);
                        }
                        exit();
                    }
                }
            } else {

                $hashId = $this->prModel->generateUniqueHashId();
                $referenceNumber = $this->generateReferenceNumber($type);
                $status = 'draft';

                // Extract main requisition data
                $requisitionsData = [
                    'hash_id' => $hashId,
                    'reference_number' => $referenceNumber,
                    'request_date' => $this->request->getPost('request_date'),
                    'requested_by' => auth()->id(),
                    'department_id' => $this->request->getPost('department_id'),
                    'store_requisition_id' => 1,
                    'item_type' => $this->request->getPost('item_type'),
                    'sourcing_type' => $this->request->getPost('sourcing_type'),
                    'priority' => $this->request->getPost('priority'),
                    'approval_status' => $status,
                    'purpose' => $this->request->getPost('purpose'),
                    'notes' => $this->request->getPost('notes'),
                    'created_at' => $this->now,
                    'updated_at' => $this->now,
                ];
                // Create new requisition
                $prId = $this->prModel->protect(false)->insert(
                    $requisitionsData,
                    true,
                ); // Returns insert ID
                
                if (!$prId) {
                     $db->transRollback();
                     foreach ($this->prModel->errors() as $error) {
                        echo alert('danger', $error);
                    }
                    exit();
                }
            }

            if (!$prId) {
                $db->transRollback();

                    throw new \RuntimeException('Failed to save main purchase requisition record.');
            }

            // Handle item rows
            // Deleted the child
            if ($prId) {                
                $this->prItemModel->deleteItemsByRequisitionId($prId);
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
                    'purchase_requisition_id' => $prId,
                    'item_type' => $itemType,
                    'item_id' => $itemId,
                    'code' => $itemCode[$key],
                    'description' => $itemDescription[$key],
                    'quantity' => $itemQuantity[$key],
                    'unit_of_measure' => $itemUnitOfMeasure[$key],
                    'notes' => $itemNoted,
                    'created_at' => $this->now,
                    'updated_at' => $this->now,
                ];
                
                $this->prItemModel->insert($itemData);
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
    public function showPRFormSubmitForApproval($hashId)
    {
        $currentUserId = intval(auth()->id());
        $requisition = $this->prModel->getRequisitionWithRelations(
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

        $items = $this->prItemModel->getItemsForRequisition(
            $requisition->id,
        );

        $view = $this->viewPrefix . 'purchase_requisitions/form_approval_request';
        $data =  [
                'hashId' => $hashId,
                'requisition' => $requisition,
                'items' => $items,
                'adminLink' => $this->adminLink,
                ];

        return $this->render($view, $data);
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

        $requisition = $this->prModel->getRequisitionsByHashId(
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

        if ($this->prModel->protect(false)->update($id, $data)) {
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

        $requisition = $this->prModel->getRequisitionWithRelations(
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

        $items = $this->prItemModel->getItemsForRequisition(
            $requisition->id,
        );

        return $this->render(
            $this->viewPrefix .
                'purchase_requisitions/' .
                'form_approve_requisition',
            [
                'hashId' => $hashId,
                'requisition' => $requisition,
                'items' => $items,
                                             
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

        $requisition = $this->prModel->getRequisitionWithRelations(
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

        $items = $this->prItemModel->getItemsForRequisition(
            $requisition->id,
        );
        
        return $this->render(
            $this->viewPrefix .
                'purchase_requisitions/' .
                'form_return_to_draft',
            [
                'hashId' => $hashId,
                'requisition' => $requisition,
                'items' => $items,
                'adminLink' => $this->adminLink,
            ],
        );
    }

    /**
     * Approve requisition
     */
    public function approveRequisition()
    {
        // Your code to change the status to 'approved'
        $hashId = $this->request->getPost('hash_id');
        $requisition = $this->prModel->getRequisitionsByHashId(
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

        if ($this->prModel->protect(false)->update($id, $data)) {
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
     * 
     */
    public function approve()
    {
      
        $hashId = $this->request->getPost('hash_id');

        if (!$hashId) {
            return $this->response->setJSON([
                'error' => 'No hash ID provided'
            ])->setStatusCode(400);
        }

        $pr = $this->prModel->getRequisitionsByHashId($hashId);


        if (!$pr) {
            return $this->response->setJSON([
                'error' => 'Requisition not found.'
            ])->setStatusCode(404);
        }        

        $id = $pr->id;
        $currentStatus = $pr->approval_status;
        $newStatus = $currentStatus; // Default to current
        $userId = auth()->id(); // Get current user ID
        $now = date('Y-m-d H:i:s');

        $updateData = [];

        switch ($currentStatus) {
            case 'draft':
                // Step 1: Storekeeper submits to Procurement
                if (auth()->user()->inGroup('store_keeper')) {
                    $newStatus = 'pending_procurement';
                    $updateData['requested_by_user_at'] = $this->now;
                } else {
                    //return redirect()->back()->with('error', 'Only the Storekeeper can submit a new request.');
                    return alert('danger', 'Only the Storekeeper can submit a new request.');
                }
                break;

            case 'pending_procurement':
                // Step 2: Procurement Manager verifies and sends to GM
                if (auth()->user()->inGroup('procurement_manager')) {
                    $newStatus = 'pending_gm';
                    // You might want to save who checked it here
                    $updateData['notes'] = $pr->notes . " | Verified by Procurement at " . $this->now;
                } else {
                    //return redirect()->back()->with('error', 'Only the Procurement Manager can verify this step.');
                    return alert('danger', 'Only the Procurement Manager can verify this step.');
                }
                break;

            case 'pending_gm':
                // Step 3: General Manager gives final approval
                if (auth()->user()->inGroup('general_manager')) {
                    $newStatus = 'approved';
                    $updateData['approved_by'] = $userId;
                    $updateData['approved_at'] = $this->now;
                } else {
                    //return redirect()->back()->with('error', 'Only the General Manager can provide final approval.');
                    return alert('danger', 'Only the General Manager can provide final approval.');
                }
                break;

            default:
                //return redirect()->back()->with('error', 'This requisition is already approved or in an invalid state.');
                return alert('danger', 'This requisition is already approved or in an invalid state.');
        }

        // Perform the update
        $updateData['approval_status'] = $newStatus;
        
        if ($this->prModel->protect(false)->update($id, $updateData)) {

            $message = str_replace('_', ' ', $newStatus);
           /* return redirect()->to(site_url('admin/purchasing/purchase-requisitions'))
                             ->with('message', 'Status updated successfully to: ' . str_replace('_', ' ', $newStatus));*/

            session()->setFlashdata('primary', 'Status updated successfully to: ' . $message);

            return $this->response
                ->setHeader('HX-Redirect', $this->adminLink)
                ->setStatusCode(200);
        }

        //return redirect()->back()->with('error', 'Failed to update status.');
        return alert('danger', 'Failed to update status.');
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

        $requisition = $this->prModel->getRequisitionsByHashId(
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
            if ($this->prModel->protect(false)->update($id, $data)) {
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
     * Converts a Purchase Requisition to a Purchase Order
     * 
     * This method automates the conversion process when a Procurement Officer initiates
     * the conversion from the user interface. It handles the core business logic
     * of transforming a purchase requisition (internal inventory request) into a 
     * purchase order (external procurement request).
     * 
     * Workflow:
     * 1. Accepts a Purchase Requisition ID as input
     * 2. Delegates the conversion logic to the PurchaseRequisitionModel
     * 3. Handles success/error responses with appropriate user feedback
     * 4. Redirects to the appropriate views based on outcome
     * 
     * @param int $prId The ID of the Purchase Requisition to be converted
     * @return \CodeIgniter\HTTP\RedirectResponse Redirects to appropriate page with flash message
     * 
     * @throws \Exception If the model operation fails (handled by error redirect)
     * 
     * Usage Scenario:
     * - Procurement Officer reviews a Purchase Requisition and determines items need to be purchased
     * - Procurement Officer clicks "Convert to Purchase Order" button
     * - This method is invoked via the corresponding route
     * - System creates a new Purchase Order with items from the Purchase Requisition
     * - User is redirected to edit the new PO for final review and submission
     */
    public function convertPo(int $prId)
    {
        
        $prId = intval($prId);
        // 1. Load the models
        $prModel = model($this->modelPrefix . 'PurchaseRequisitionModel');
        $poModel = model($this->modelPrefix . 'PurchaseOrderModel');
        $srModel = model($this->modelPrefix . 'StoreRequisitionModel');


        // 2. Security Check: Make sure the PR exists and is Approved
        $pr = $prModel->find($prId);
        if (!$pr || $pr->approval_status !== 'approved') {
            return redirect()->back()->with('error', 'Only approved purchase requisitions can be converted to purchase orders.');
        }

        // 3. Logic Check: Don't convert if it was already converted
        if ($pr->is_converted_to_po == 1) {
            return redirect()->back()->with('error', 'This purchase requisition has already been converted to a purchase order.');
        }

        // 4. Run the conversion
        $newPoHashId = $poModel->createFromPurchaseRequisition($prId);

        if ($newPoHashId) {
            // Redirect the procurement_officer to the new PO so they can check it
            return redirect()->to(site_url("admin/purchasing/purchase-orders/edit/$newPoHashId"))
                             ->with('message', 'PR successfully converted to PO Draft.');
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
     * Intended for frontend autocomplete dropdowns in Purchase requisitions, Purchase orders, or Goods Receiving Voucher forms.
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
                    $i->code . ' - ' . strtoupper(strtolower($i->title)) . ' - Qty: ' . $i->current_quantity;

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
                $unitOfMeasure = mb_strtoupper($item->stocking_unit_measurement);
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

    /**
     * Show conversion modal for a PR item
     * GET /item-conversion/show-modal/{pr_item_id}
     */
    public function itemConversionShowModal($prItemId)
    {
        // Get PR item details
        $prItem = $this->prItemsModel->find($prItemId);

        if (!$prItem) {
            return $this->response->setStatusCode(404)->setBody('Item not found');
        }

        // Find similar items in master
        $similarItems = $this->itemsMasterModel->findSimilarItems(
            $prItem->description, 
            60 // 60% similarity threshold
        );

        $data = [
            'pr_item' => $prItem,
            'similar_items' => $similarItems
        ];

        return view('procurement/modals/item_conversion_modal', $data);
    }

    /**
     * Search items via HTMX
     * GET /item-conversion/search?q=query
     */
    public function itemConversionSearchItems()
    {
        $query = $this->request->getGet('q');

        if (strlen($query) < 2) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Query too short',
                'data' => []
            ]);
        }

        $results = $this->itemsMasterModel->searchItems($query, null, 20);

        return view('procurement/partials/item_search_results', [
            'items' => $results
        ]);
    }

    /**
     * Link PR item to existing master item
     * POST /item-conversion/link-existing
     */
    public function itemConversionLinkExisting()
    {
        $prItemId = $this->request->getPost('pr_item_id');
        $itemId = $this->request->getPost('item_id');

        // Validate
        $prItem = $this->prItemsModel->find($prItemId);
        $masterItem = $this->itemsMasterModel->find($itemId);

        if (!$prItem || !$masterItem) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid item selection'
            ]);
        }

        // Update PR item
        $updateData = [
            'item_id' => $itemId,
            'code' => $masterItem->item_code,
            'description' => $masterItem->item_name,
            'unit_of_measure' => $masterItem->uom,
            'is_matched' => 1,
            'matched_by' => auth()->id(),
            'matched_date' => date('Y-m-d H:i:s')
        ];

        $this->prItemsModel->update($prItemId, $updateData);

        // Create alias for future matching (learning system)
        if ($prItem->description !== $masterItem->item_name) {
            $this->createItemAlias($itemId, $prItem->description);
        }

        // Update item usage stats
        $this->itemsMasterModel->updateUsageStats($itemId);

        // Return updated row HTML
        $updatedItem = $this->prItemsModel->find($prItemId);
        
        return view('procurement/partials/pr_item_row', [
            'pr_item' => $updatedItem,
            'serialNumber' => $this->request->getPost('row_number') ?? 1
        ]);
    }

    /**
     * Create new master item and link
     * POST /item-conversion/create-new
     */
    public function itemConversionCreateNew()
    {
        $prItemId = $this->request->getPost('pr_item_id');
        $itemName = $this->request->getPost('item_name');
        $itemCode = $this->request->getPost('item_code');
        $uom = $this->request->getPost('uom');
        $categoryId = $this->request->getPost('category_id');
        $specifications = $this->request->getPost('specifications');

        // Validate
        if (empty($itemName) || empty($uom)) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Item name and UOM are required'
            ]);
        }

        $prItem = $this->prItemsModel->find($prItemId);
        if (!$prItem) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'PR item not found'
            ]);
        }

        // Generate item code if not provided
        if (empty($itemCode)) {
            $itemCode = $this->itemsMasterModel->generateItemCode();
        }

        // Create new master item
        $newItemData = [
            'item_code' => $itemCode,
            'item_name' => $itemName,
            'uom' => $uom,
            'category_id' => $categoryId ?? null,
            'specifications' => $specifications,
            'is_active' => 1,
            'created_by' => auth()->id(),
            'usage_count' => 1,
            'last_used_date' => date('Y-m-d H:i:s')
        ];

        $newItemId = $this->itemsMasterModel->insert($newItemData);

        // Link to PR item
        $updateData = [
            'item_id' => $newItemId,
            'code' => $itemCode,
            'description' => $itemName,
            'unit_of_measure' => $uom,
            'is_matched' => 1,
            'matched_by' => auth()->id(),
            'matched_date' => date('Y-m-d H:i:s')
        ];

        $this->prItemsModel->update($prItemId, $updateData);

        // Create alias if different
        if ($prItem->description !== $itemName) {
            $this->createItemAlias($newItemId, $prItem->description);
        }

        // Return updated row HTML
        $updatedItem = $this->prItemsModel->find($prItemId);
        
        return view('procurement/partials/pr_item_row', [
            'pr_item' => $updatedItem,
            'serialNumber' => $this->request->getPost('row_number') ?? 1
        ]);
    }

    /**
     * Helper: Create item alias
     */
    private function createItemAlias($itemId, $aliasName)
    {
        if (empty($aliasName)) return;

        $db = \Config\Database::connect();
        
        // Check if alias exists
        $exists = $db->table('item_aliases')
            ->where('item_id', $itemId)
            ->where('alias_name', $aliasName)
            ->countAllResults();

        if ($exists === 0) {
            $db->table('item_aliases')->insert([
                'item_id' => $itemId,
                'alias_name' => $aliasName,
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }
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



    /**
     * Delete the specified Purchase Requisition.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete(string $hashId)
    {
        if (!auth()->user()->can('purchaserequisitions.delete')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $requisition = $this->prModel->getRequisitionsByHashId($hashId);

        if ($requisition === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Purchasing.purchaseRequisition')]));
        }

        if ($requisition->approval_status !== 'draft') {
            return redirect()->back()->with('error', lang('Purchasing.cannotDeleteNonDraftRequisition'));
        }

        // Handle Store Requisition Unlinking
        if (!empty($requisition->is_converted_from_sr) && !empty($requisition->store_requisition_id)) {
            $srModel = model(StoreRequisitionModel::class);
            $sr = $srModel->find($requisition->store_requisition_id);
            if ($sr) {
                // Unlink and allow re-conversion
                $srModel->update($sr->id, [
                    'is_converted_to_pr' => 0,
                    'converted_at' => null,
                    'converted_to_pr_id' => null
                ]);
            }
        }

        // Delete items first (optional if cascade is set, but good for safety)
        $this->prItemModel->deleteItemsByRequisitionId($requisition->id);

        if (!$this->prModel->delete($requisition->id)) {
            return redirect()->back()->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()->to($this->adminLink)->with('message', lang('Bonfire.resourceDeleted', [lang('Purchasing.purchaseRequisition')]));
    }
}
