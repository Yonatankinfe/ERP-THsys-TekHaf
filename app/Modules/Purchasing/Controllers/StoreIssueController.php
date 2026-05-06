<?php

namespace App\Modules\Purchasing\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Users\Models\UserModel;
use App\Modules\Purchasing\Models\StoreIssueModel;
use App\Modules\Purchasing\Models\StoreIssueItemModel;
use App\Modules\Purchasing\Models\StockLedgerModel;
use App\Modules\Items\Models\ItemModel;
use App\Modules\Departments\Models\DepartmentsModel;
use App\Modules\Purchasing\Models\StoreRequisitionModel;
use App\Modules\Production\Models\ProductionOrderModel;
use App\Modules\Inventory\Models\WarehouseLocationModel;
use App\Modules\Inventory\Models\RawMaterialLedgerModel;
use App\Modules\Clients\Models\ClientModel;

use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RedirectResponse;
use Config\Services;
use App\Modules\Purchasing\Entities\StoreIssue;

/**
 * Handles the logic for Store Issue Vouchers (SIV), including approval.
 */
class StoreIssueController extends AdminController
{
    protected $storeIssueVoucherModel;
    protected $storeIssueVoucherItemModel;
    protected $itemModel;
    protected $departmentModel;
    protected $productionOrderModel;
    protected $warehouseLocationModel;
    protected $rawMaterialLedgerModel;
    protected $clientModel;    
    protected $userModel;
    protected $srModel;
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
        LoggerInterface $logger
    ) {
        parent::initController($request, $response, $logger);

        $this->storeIssueVoucherModel = new StoreIssueModel();
        $this->storeIssueVoucherItemModel = new StoreIssueItemModel();
        $this->itemModel = new ItemModel();
        
        $this->departmentModel = new DepartmentsModel();
        $this->userModel = new UserModel();
        $this->srModel = new StoreRequisitionModel();
        $this->warehouseLocationModel = new WarehouseLocationModel();
        $this->clientModel = new ClientModel();
        
        $this->now = date('Y-m-d H:i:s');
        $this->today = date('Y-m-d');

        /** user code below */
        $this->adminLink = site_url(ADMIN_AREA . '/purchasing/store-issues/');
        $this->backLink = site_url(ADMIN_AREA . '/purchasing/store-issues');
        
    }

    /**
     * Display a list of all SIVs.
     */
    public function list(): string
    {

    	if (!auth()->user()->can('storeissuevouchers.list')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }
		
		$startDate =
		$this->request->getGet('start_date') ??
		date('Y-m-d', strtotime('-30 days'));

		$endDate = $this->request->getGet('end_date') ?? $this->today;

		$startDatePast7Days = date('Y-m-d', strtotime('-7 days'));
		$startDatePast30Days = date('Y-m-d', strtotime('-30 days'));
		$startDatePast90Days = date('Y-m-d', strtotime('-90 days'));


		/*$todayCount    = $this->goodsReceivingVoucherModel->getGRVsToday();
        $past7DaysCount    = $this->goodsReceivingVoucherModel->getGRVsLast7Days();
        $past30DaysCount   = $this->goodsReceivingVoucherModel->getGRVsLast30Days();

        $todaySum = $this->goodsReceivingVoucherModel->getTotalGRVAmountByPeriod($this->today, $endDate);
        $past7DaysSum = $this->goodsReceivingVoucherModel->getTotalGRVAmountByPeriod($startDatePast7Days, $endDate);
        $past30DaysSum = $this->goodsReceivingVoucherModel->getTotalGRVAmountByPeriod($startDate, $endDate);
        $suppliers = $this->goodsReceivingVoucherModel->getSuppliersForFilters();
        */

        $todayCount    = 0;
        $past7DaysCount    = 0;
        $past30DaysCount   = 0;

        $todaySum = 0;
        $past7DaysSum = 0;
        $past30DaysSum = 0;       


        $data = [
            'sivs' => $this->storeIssueVoucherModel->findAll(),
			'todayCount'    => $todayCount,
			'past7DaysCount'    => $past7DaysCount,
			'past30DaysCount'   => $past30DaysCount,

			'todaySum'    => $todaySum,
			'past7DaysSum'    => $past7DaysSum,
			'past30DaysSum'   => $past30DaysSum,
			'today'   => $this->today,
            'adminLink' => $this->adminLink,
        ];
        
        return $this->render($this->viewPrefix . 'store_issue_vouchers/list', $data);


    }



	/**
     * Fetches Store Issue Vouchers data for DataTables.
     * Returns JSON data. getStoreIssueVouchersTableData
     */
    public function getStoreIssueVouchersTableData()
    {
        $request = service('request');

        // Collect filters from DataTables or custom form
        $filters = [
            'start_date' => $request->getGet('start_date'),
            'end_date' => $request->getGet('end_date'),
            'approval_status' => $request->getGet('approval_status'),
            'dept_name' => $request->getGet('dept_name'),
            'item_search' => $request->getGet('item_search'),
        ];

        $sivRecords = $this->storeIssueVoucherModel->getSIVsByFilters(
            $filters,
        );

        $dataSet = [];
        foreach ($sivRecords as $record) {
            $id = $record->id;

            $hashId = $record->hash_id;
            $createdById = esc($record->issued_by);
            $user = $this->userModel->find($createdById);
            $totalAmount = 0;
            
            // Calculate the grand total
            //$grandTotal = $this->goodsReceivingVoucherModel->getGrandTotalAmount($id);
            $grandTotal = 0;


            if ($createdById > 0 && !empty($user)) {
               
                $createdByFullName = $user->first_name . ' ' . $user->last_name;
                $createdByFullName = standardize_name($createdByFullName);

            } else {
                
                $createdByFullName = 'Undefined';
            }


          	/*  $ordersTotalQuantity = $this->storeIssueVoucherItemModel->getTotalQuantityByOrderId(
                $id,
            );

            */

            $ordersTotalQuantity = 0;

            $supplierNameLink =
    "<a href='" . url_to('store-issue-voucher-show', $hashId) . "'>" . esc(mb_strtoupper($record->dept_name)) . '</a>';

     $referenceNumberLink =
    "<a href='" . url_to('store-issue-voucher-show', $hashId) . "'>" . esc($record->reference_number) . '</a>';



            // 'draft','submitted','approved','issued','cancelled'
			$statusClass = 'badge rounded-pill ';
			switch ($record->status) {
			    case 'draft':
			        $statusClass .= 'bg-secondary';
			        break;

			    case 'submitted':
			        $statusClass .= 'bg-info';
			        break;

			    case 'approved':
			        $statusClass .= 'bg-success';
			        break;

			    case 'issued':
			        $statusClass .= 'bg-primary';
			        break;

			    case 'cancelled':
			        $statusClass .= 'bg-danger';
			        break;

			    default:
			        $statusClass .= 'bg-secondary';
			}
            // Show link
            if (auth()->user()->can('storeissuevouchers.view')) {
                $showLink =
                    "<li><a class='dropdown-item' href='" .
                    url_to('store-issue-voucher-show', $hashId) .
                    "'>Show</a></li>";
            } else {
                $showLink = NULL;
            }

            // Edit link
            
            if (
                auth()->user()->can('storeissuevouchers.edit')
            ) {
                $editLink =
                    "<li><hr class='dropdown-divider'></li><li><a class='dropdown-item' href='" .
                    url_to('store-issue-voucher-edit', $hashId) .
                    "'>" .
                    lang('Bonfire.edit') .
                    '</a></li>';
            } else {
                $editLink = NULL;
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
                esc(ucfirst($record->status)) .
                '</span>';

            $dataSet[] = [
                
                $referenceNumberLink,
                esc($record->issue_date),
                $createdByFullName,
                esc(shorten_title($record->dept_name)),
                getApprovalBadge($record->status),
                $buttons,
            ];
        }

        return $this->response->setJSON(['data' => $dataSet]);
    }

    /**
     * Display the form to create a new SIV.
     */
    public function create(): string
    {
        // For now, we will assume you have a way to select a work order.
        // We will pass an empty object for a new form.
        if (!auth()->user()->can('storeissuevouchers.create')) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $userId = auth()->id();
        $siv = new StoreIssue();

        $requestor = $this->userModel->find($userId);
        $departments = $this->departmentModel
            ->orderBy('title', 'ASC')
            ->findAll();

        $lastReferenceNumber = $this->storeIssueVoucherModel->getLatestReferenceNumber();

        // Extract the number part from the reference number
        $referenceNumber = $this->storeIssueVoucherModel->generateNextReferenceNumber(
            $lastReferenceNumber,
        );        

        $approvedSRs = $this->srModel->getApprovedSRs();
        $locations = $this->warehouseLocationModel->getLocations();
        $currentUser = $this->userModel->find($userId);

        $view = $this->viewPrefix . 'store_issue_vouchers/form';
        $data = [
            'siv' => $siv,
            'requestor' => $requestor,
            'departments' => $departments,
            'requisitionNumber' => $referenceNumber,
            'currentUser' => $currentUser,
            'approvedSRs' => $approvedSRs,
            'locations' => $locations,
			'now' => $this->now,
			'today' => $this->today,
            'adminLink' => $this->adminLink,
            'backLink' => $this->backLink,
        ];
        
        return $this->render($view, $data);
    }
	

	/**
     * Display the Edit form for a single SIV.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit(string $hashId)
    {
        if (!auth()->user()->can('storeissuevouchers.edit')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $userId = auth()->id();

        $siv = $this->storeIssueVoucherModel->getSIVsByHashId(
            $hashId,
        );

        if ($siv === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Purchasing.storeIssueVoucher'),
                    ]),
                );
        }

        $departments = $this->departmentModel
            ->orderBy('title', 'ASC')
            ->findAll();

        $items = $this->storeIssueVoucherItemModel->getItemsForSIV(
            $siv->id,
        );

        // Assigned HashId
        if (!empty($siv->reference_number)) {
            $referenceNumber = $siv->reference_number;
        } else {
            // Generate a new reference_number
            $lastReferenceNumber = $this->storeIssueVoucherModel
                ->select('reference_number')
                ->orderBy('id', 'DESC') // Sort by id to get the latest
                ->first();

            // Extract the number part from the reference number
            $referenceNumber = $this->generateNextReferenceNumber(
                $lastReferenceNumber,
            );
        }

        // Requested by
        $requestedById = esc($siv->issued_by);

        if ($requestedById > 0) {
            $requestor = $this->userModel->find($requestedById);
        } else {
            $requestor = $this->userModel->find($userId);
        }

        $locations = $this->warehouseLocationModel->getLocations();


        $data = [
            'siv' => $siv,
            'requisitionNumber' => $referenceNumber,
            'requestor' => $requestor,
            'items' => $items,
            'departments' => $departments,
            'locations' => $locations,
			'now' => $this->now,
			'today' => $this->today,
            'adminLink' => $this->adminLink,
            'backLink' => $this->backLink,
        ];
        
        return $this->render($this->viewPrefix . 'store_issue_vouchers/form', $data);

    }



    /**
     * Display the Show form for a single SIV.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function show(string $hashId)
    {
        if (!auth()->user()->can('storeissuevouchers.view')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $userId = auth()->id();

        $siv = $this->storeIssueVoucherModel->getSIVsByHashId(
            $hashId,
        );

        $sivId = $siv->id;

        // Calculate the grand total using the new method
        $grandTotalQuantity = $this->storeIssueVoucherModel->getGrandTotalQuantity($sivId);


        if ($siv === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Purchasing.storeIssueVoucher')]));
        }

        // Issuer
        $issuedBy = $siv->issued_by;
        $issuer = $this->userModel->find($issuedBy);
          
        $items = $this->storeIssueVoucherItemModel->getItemsForSIV(
            $siv->id,
        );

         // Assigned HashId
        if (!empty($siv->reference_number)) {
            $referenceNumber = $siv->reference_number;
        } else {
            
            // Generate a new reference_number
            $lastReferenceNumber = $this->storeIssueVoucherModel
                ->select('reference_number')
                ->orderBy('id', 'DESC') // Sort by id to get the latest
                ->first();

            // Extract the number part from the reference number
            $referenceNumber = $this->generateNextReferenceNumber(
                $lastReferenceNumber,
            );
        }

        $department = $this->departmentModel->find($siv->department_id);

        $data = [
            'siv' => $siv,
            'items' => $items,
            'grandTotalQuantity' => $grandTotalQuantity,
            'referenceNumber' => $referenceNumber,
            'department' => $department,
            'issuer' => $issuer,
            'now' => $this->now,
            'today' => $this->today,
            'adminLink' => $this->adminLink,
            'backLink' => $this->backLink,
        ];

        return $this->render($this->viewPrefix . 'store_issue_vouchers/show', $data);                
       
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

	    // Fetch warehouse locations for dropdown
	    $locations = $this->warehouseLocationModel->getLocations();

        $view = $this->viewPrefix . 'store_issue_vouchers/_item_row';
        $data = [
                'index' => $currentIndex,
                'nextIndex' => $nextIndex,
                'locations' => $locations,
                ];

	    // Render the item row
	    $row = $this->render($view, $data);

	    // Send an "out of band" swap for hidden field (updates outside target)
	    $hidden = '<input type="hidden" id="next_item_index" name="next_item_index" value="' . $nextIndex . '" hx-swap-oob="true">';

	    return $row . $hidden;
	}


    /**
     * Handles the saving of a new SIV and its items.
     */
    public function save()
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $type = 'store_issue_vouchers';
        $validation = \Config\Services::validation();

        $sivId = $this->request->getPost('id');
        $hashId = $this->request->getPost('hash_id');

        $currentUrl = $this->adminLink . ($hashId ?: 'new');

        if (!auth()->user()->can('storeissuevouchers.edit')) {
            return redirect()
                ->to($currentUrl)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $siv =
            $sivId !== null
                ? $this->storeIssueVoucherModel->find($sivId)
                : new StoreIssueVoucher();

        /** @phpstan-ignore-next-line */
        if ($siv === null) {
            //$db->transRollback(); // Rollback transaction
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Purchasing.storeIssueVoucher'),
                    ]),
                );
        }

        $siv->fill($this->request->getPost());        
        $sivData = $this->request->getPost();

        try {
            // Validate the incoming data first
            
        $validationRules = [
            'department_id' => [
                'label' => 'Department ID',
                'rules' => 'required|integer',
            ],
            'work_order_id' => [
                'label' => 'Work order ID',
                'rules' => 'permit_empty|integer',
            ],

            'issue_date' => [
                'label' => 'Issue date',
                'rules' => 'required|valid_date',
            ],
            'reference_number' => [
                'label' => 'SIV number',
                'rules' => 'required',
            ],
            'itemid.*' => [
                'label' => 'Item ID',
                'rules' => 'required|integer',
            ],
            'itemcode.*' => [
                'label' => 'Item code',
                'rules' => 'required|string',
            ],
            'itemdescription.*' => [
                'label' => 'Item description',
                'rules' => 'required|string',
            ],
            'itemquantity.*' => [
                'label' => 'Quantity',
                'rules' => 'required|numeric|greater_than[0]',
            ],

            'warehouselocation.*' => [
                'label' => 'Warehouse Location',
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

            // Prepare main SIV data
            /*$sivData = [
                'issue_date' => $this->request->getPost('issue_date'),
                'issued_by' => auth()->id(),
                'department_id' => $this->request->getPost('department_id'),
                'work_order_id' => $this->request->getPost('work_order_id'),
            ];*/
            
            // Handle creation or update of the main SIV record
           /* if ($sivId) {
                $this->storeIssueVoucherModel->update($sivId, $sivData);
            } else {

				$hashId = $this->generateUniqueHashId();
				$referenceNumber = $this->generateReferenceNumber($type);


                $sivId = $this->storeIssueVoucherModel->insert($sivData, true);
            }*/


			if (!empty($sivData['id'])) {
                // Update existing siv
                $sivId = $sivData['id'];
                $hashId = $sivData['hash_id'];
                $siv->fill($this->request->getPost());

                if (
                    $siv->hasChanged('reference_number') ||
                    $siv->hasChanged('issue_date') ||
                    $siv->hasChanged('issued_by') ||
                    $siv->hasChanged('department_id') ||
                    $siv->hasChanged('item_type') ||
                    $siv->hasChanged('work_order_id') ||
                    $siv->hasChanged('status') ||
                    $siv->hasChanged('notes')
                ) {
                    $this->storeIssueVoucherModel->save($siv);
                }
            } else {
                
                $hashId = $this->generateUniqueHashId();
                $referenceNumber = $this->generateReferenceNumber($type);
                $status = 'draft';

            // Extract main SIV data
            $sivData = [
            	'hash_id' => $hashId,
				'reference_number' => $referenceNumber,            	
                'issue_date' => $this->request->getPost('issue_date'),
                'issued_by' => auth()->id(),
                'department_id' => $this->request->getPost('department_id'),
                'work_order_id' => $this->request->getPost('work_order_id'),
                'item_type' => $this->request->getPost('item_type'),
                'status' => $status,
                'created_at' => $this->now,
				'updated_at' => $this->now,

            ];                
                // Create new siv
                $sivId = $this->storeIssueVoucherModel->insert(
                    $sivData,
                    true,
                ); // Returns insert ID
            }


            if (!$sivId) {
                $db->transRollback();
                 return Services::response()
                    ->setStatusCode(500)
                    ->setBody(view($this->viewPrefix . 'store_issue_vouchers/_form_errors', [
                        'errors' => ['Failed to save main SIV record.']
                    ]));
            }
            
            // Loop through and save all the issued items
            $itemIds = $this->request->getPost('itemid');
            $itemCode = $this->request->getPost('itemcode');
            $itemDescription = $this->request->getPost('itemdescription');
            $quantitiesIssued = $this->request->getPost('itemquantity');
            $itemUnitOfMeasure = $this->request->getPost('itemunitofmeasure');
            $warehouseLocation = $this->request->getPost('warehouselocation');
            $itemType = $this->request->getPost('item_type');

            // Deleted the child
		    if ($sivId) {                
                $this->storeIssueVoucherItemModel->deleteItemsBySIVId($sivId);
            }                    
            
            foreach ($itemIds as $key => $itemId) {

                $itemData = [
                    'siv_id' => $sivId,
                    'item_type' => $itemType,
                    'item_id' => $itemId,
                    'item_code' => $itemCode[$key],
                    'item_description' => $itemDescription[$key],
                    'quantity_issued' => $quantitiesIssued[$key],
                    'unit_of_measure' => $itemUnitOfMeasure[$key],
                    'warehouse_location_id' => $warehouseLocation[$key],
                    'created_at' => $this->now,
                    'updated_at' => $this->now,
                ];
                
                $this->storeIssueVoucherItemModel->insert($itemData);
            }
            
            // All database operations completed, now commit the transaction
            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Transaction failed after committing.');
            }

            // Set a flash message for the next page
            session()->setFlashdata(
                'primary',
                lang('Bonfire.resourceSaved', [
                    lang('Purchasing.storeIssueVoucher'),
                ]),
            );            
            
            // Tell HTMX to redirect to the list page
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
     * Display the Print form for a single SIV.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function print(string $hashId)
    {
        if (!auth()->user()->can('storeissuevouchers.view')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }

        $userId = auth()->id();

        $siv = $this->storeIssueVoucherModel->getSIVsByHashId(
            $hashId,
        );

        $sivId = $siv->id;       

        if ($siv === null) {
            return redirect()->back()->with('error', lang('Bonfire.resourceNotFound', [lang('Purchasing.purchaseOrder')]));
        }

		 // Calculate the grand total using the new method
        $grandTotalQuantity = $this->storeIssueVoucherModel->getGrandTotalQuantity($sivId);


        // Issuer
        $issuedBy = $siv->issued_by;
        $issuer = $this->userModel->find($issuedBy);

        $items = $this->storeIssueVoucherItemModel->getItemsForSIV(
            $siv->id,
        );

         // Assigned HashId
        if (!empty($siv->reference_number)) {
            $referenceNumber = $siv->reference_number;
        } else {
            // Generate a new reference_number
            $lastReferenceNumber = $this->storeIssueVoucherModel
                ->select('reference_number')
                ->orderBy('id', 'DESC') // Sort by id to get the latest
                ->first();

            // Extract the number part from the reference number
            $referenceNumber = $this->generateNextReferenceNumber(
                $lastReferenceNumber,
            );
        }

        $department = $this->departmentModel->find($siv->department_id);        
        
        $data = [
            'siv' => $siv,
            'items' => $items,
            'grandTotalQuantity' => $grandTotalQuantity,
            'referenceNumber' => $referenceNumber,
            'department' => $department,
            'issuer' => $issuer,
            'now' => $this->now,
            'today' => $this->today,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($this->viewPrefix . 'store_issue_vouchers/print', $data);  
    }      


    /**
     * Updates the status of a Store Issue Voucher.
     */
    public function updateStatus(int $sivId): \CodeIgniter\HTTP\RedirectResponse
    {
        $postData = $this->request->getPost();
        $newStatus = $postData['status'] ?? '';
        $hashId = $postData['hash_id'] ?? '';
        
        // Ensure a valid status transition
        $currentStatus = $this->storeIssueVoucherModel->find($sivId)->status;
        $isValidTransition = false;
        
        // Define valid transitions
        $validTransitions = [
            'draft'     => ['submitted', 'cancelled'],
            'submitted' => ['approved', 'cancelled'],
            'approved'  => ['issued', 'cancelled'],
        ];

        if (
            isset($validTransitions[$currentStatus]) &&
            in_array($newStatus, $validTransitions[$currentStatus])
        ) {
            $isValidTransition = true;
        }

        if (!$isValidTransition) {
            return redirect()->back()->with('error', 'Invalid status transition.');
        }

        $this->storeIssueVoucherModel->update($sivId, ['status' => $newStatus]);

        /*return redirect()->to(site_url($this->adminLink . '/' . $sivId))
            ->with('message', 'Store Issue Voucher status updated successfully.');*/


        // Set a flash message for the next page
        session()->setFlashdata(
            'primary',
            lang('Purchasing.statusUpdated'),
        );            
        
        // Tell HTMX to redirect to the list page
        return $this->response
            ->setHeader('HX-Redirect', $this->adminLink . 'show/' . $hashId)
            ->setStatusCode(200);

    }   



    /**
     * Approves a DRAFT SIV, deducts raw material stock from the specified locations, 
     * updates the ledger, and starts the Production Order.
     * * @param int $sivId The ID of the SIV to approve.
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function approveSIV(int $sivId)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // 1. Fetch SIV details
            $siv = $this->storeIssueVoucherModel->find($sivId);

            if (!$siv) {
                throw new \Exception("SIV with ID {$sivId} not found.");
            }

            if ($siv->status !== 'draft') {
                throw new \Exception("SIV #{$sivId} cannot be approved. Current status is '{$siv->status}'.");
            }
            
            // 2. Get all required raw materials for this SIV
            // ASSUMPTION: getSIVItems now includes 'warehouse_location_id'
            $sivItems = $this->storeIssueVoucherModel->getSIVItems($sivId);

            if (empty($sivItems)) {
                throw new \Exception("SIV #{$sivId} has no items to issue.");
            }

            // 3. Loop through items, deduct stock from specific location, and create ledger entry
            foreach ($sivItems as $item) {
                $rawMaterialId = (int) $item->item_id;
                $quantityIssued = (float) $item->quantity_issued;
                $locationId = (int) $item->warehouse_location_id;

                if ($locationId <= 0) {
                    throw new \Exception("Item ID {$rawMaterialId} is missing a valid warehouse location ID.");
                }

                // --- NEW DEDUCTION LOGIC ---
                // This calls the location-aware function we defined earlier.
                $success = $this->rawMaterialModel->deductStockFromLocation(
                    $rawMaterialId, 
                    $locationId, 
                    $quantityIssued
                );
                
                if (!$success) {
                    // deductStockFromLocation handles stock check and returns false on failure.
                    throw new \Exception("Failed to deduct {$quantityIssued} units of Raw Material ID {$rawMaterialId} from Location ID {$locationId}. Check inventory balances.");
                }

                // 4. Update overall stock in the master table
                // This updates the total stock column in 'raw_materials' table.
                $this->rawMaterialModel->updateTotalStock($rawMaterialId, -$quantityIssued);

                // 5. Create Ledger Entry for Audit Trail
                $ledgerEntry = [
                    'raw_material_id' => $rawMaterialId,
                    'movement_type'   => 'Issue',
                    'quantity'        => -$quantityIssued, // Negative quantity for deduction
                    'source_document' => 'SIV-' . $sivId,
                    'reference_id'    => $sivId,
                    'warehouse_location_id' => $locationId,
                ];

                $this->rawMaterialLedgerModel->insert($ledgerEntry);
            }
            
            // 6. Update SIV status to 'issued'
            $sivData = ['status' => 'issued', 'issued_at' => date('Y-m-d H:i:s')];
            $this->storeIssueVoucherModel->update($sivId, $sivData);


            // 7. Commit Transaction if all steps succeeded
            $db->transCommit();

            session()->setFlashdata('primary', "SIV #{$sivId} successfully approved and stock deducted. PO #{$poId} is now IN PROGRESS.");

            return $this->response
                ->setHeader(
                    'HX-Redirect',
                    $this->adminLink . 'show/' . $siv->hash_id,
                )
                ->setStatusCode(200);

        } catch (\Exception $e) {
            // 9. Rollback transaction if any step failed
            $db->transRollback();

            $errorMessage = "<div style='padding-left: 15px;'>"
            . "<h5 style='margin: 0 0 10px 0;'><i class='fas fa-exclamation-triangle'></i> SIV approval failed</h5>"
            . "<p style='margin: 0 0 10px 0;'>The store issue voucher could not be processed due to inventory constraints:</p>"
            . $e->getMessage()
            . "<p style='margin: 10px 0 0 0;'>Please adjust quantities or restock materials and try again.</p>"
            . "</div>";

            //echo alert('danger', $errorMessage);         

            return $this->response->setStatusCode(500)
                                  ->setJSON(['status' => 'error', 'message' => "SIV approval failed: " . $e->getMessage()]);

            exit();                                  
        }
    }




    /**
     * Handles customer name autocomplete for AJAX requests.
     *
     * This method is used to provide dynamic customer suggestions based on a search term
     * entered by the user. It checks the user's role and limits the results accordingly:
     *
     * - Admin, Superadmin, and Procurement users can search all suppliers.
     * - Other users can only search suppliers associated with their own user ID.
     *
     * The search term is matched against the `name`, `tin`, and `phone` fields.
     * Results are limited to 10 and sorted alphabetically by name.
     *
     * The response is returned in JSON format, suitable for autocomplete inputs.
     *
     * Expected GET parameter:
     * - term: the search string input by the user.
     *
     * @return \CodeIgniter\HTTP\ResponseInterface JSON response containing matched customer data.
     *
     * @throws \CodeIgniter\Exceptions\PageNotFoundException If the request is not an AJAX call.
     */
    public function searchCustomer()
    {
        if ($this->request->isAJAX()) {
            $searchTerm = $this->request->getGet('term');

            // Search clients matching the term
            $clients = $this->clientModel->searchForAutocomplete($searchTerm);

            // Prepare response data
            $data = [];
            foreach ($clients as $client) {
                $data[] = [
                    'id' => $client->id,
                    'value' => strtoupper(strtolower($client->title)),
                    'title' =>
                        strtoupper(strtolower($client->title)) .
                        ' ' .
                        $client->phone,
                    'tin' => $client->tin,
                    'phone' => $client->phone,
                ];
            }

            return $this->response->setJSON($data);
        }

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

            // Search suppliers matching the term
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
    public function generateReferenceNumber($type = 'store_issue_vouchers')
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

        // Format the invoice number (e.g., "SIV-2024-0001" or "SIV-2024-0001")
        $prefix = $type === 'store_issue_vouchers' ? 'SIV' : 'SIV';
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
        $invoicePrefix = 'SIV'; // Prefix for Purchase Requisitions (e.g., "PR")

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
