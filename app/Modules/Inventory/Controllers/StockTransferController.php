<?php

namespace App\Modules\Inventory\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\HTTP\RedirectResponse;
use Psr\Log\LoggerInterface;

use App\Modules\Inventory\Models\StockTransferModel;
use App\Modules\Inventory\Models\StockTransferItemModel;
use App\Modules\RawMaterials\Models\RawMaterialModel;
use App\Modules\RawMaterials\Models\WarehouseLocationModel;
use App\Modules\Departments\Models\DepartmentsModel;
use Bonfire\Users\Models\UserModel;

use Bonfire\Core\AdminController;
use Config\Services;
use App\Modules\Inventory\Entities\StockTransfer;

/**
 * Handles the logic for Stock Transfer Voucher (STV), including approval.
 */
class StockTransferController extends AdminController
{
    protected $transferModel;
    protected $transferItemModel;
    protected $rawMaterialModel;
    protected $warehouseLocationModel;
    protected $departmentModel;
    protected $userModel;
    protected $db; // Database connection instance

    public $now;
    public $today;
    protected $adminLink;
    protected $backLink;

    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\Inventory\Views\\';
    protected $modelPrefix = 'App\Modules\Inventory\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);

        $this->transferModel = new StockTransferModel();
        $this->transferItemModel = new StockTransferItemModel();
        $this->rawMaterialModel = new RawMaterialModel();
        $this->warehouseLocationModel = new WarehouseLocationModel();
        $this->departmentModel = new DepartmentsModel();
        $this->userModel = new UserModel();

        $this->now = date('Y-m-d H:i:s');
        $this->today = date('Y-m-d');

        /** user code below */
        $this->adminLink = site_url(ADMIN_AREA . '/inventory/stock-transfer/');
        $this->backLink = site_url(ADMIN_AREA . '/inventory/stock-transfer');

        // Get database connection instance
        $this->db = \Config\Database::connect();
    }

    /**
     * Display a list of all SIVs.
     */
    public function list()
    {
        if (!auth()->user()->can('stocktransfer.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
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
        */
        $sourceDepartments = $this->transferModel->getSourceDepartmentsForFilters();
        $destinationDepartments = $this->transferModel->getDestinationDepartmentsForFilters();

        $todayCount = 0;
        $past7DaysCount = 0;
        $past30DaysCount = 0;

        $todaySum = 0;
        $past7DaysSum = 0;
        $past30DaysSum = 0;

        //$stvs = $this->transferModel->findAll();

        $view = $this->viewPrefix . 'stock_transfer/list';
        $data = [
            //'sivs' => $stvs,
            'sourceDepartments' => $sourceDepartments,
            'destinationDepartments' => $destinationDepartments,
            'todayCount' => $todayCount,
            'past7DaysCount' => $past7DaysCount,
            'past30DaysCount' => $past30DaysCount,

            'todaySum' => $todaySum,
            'past7DaysSum' => $past7DaysSum,
            'past30DaysSum' => $past30DaysSum,
            'today' => $this->today,
            'adminLink' => $this->adminLink,
            'backLink' => $this->backLink,
        ];

        return $this->render($view, $data);
    }

    /**
     * Fetches Store Issue Vouchers data for DataTables.
     * Returns JSON data. getStockTransferData
     */
    public function getStockTransferData()
    {
        $request = service('request');

        // Collect filters from DataTables or custom form
        $filters = [
            'start_date' => $request->getGet('start_date'),
            'end_date' => $request->getGet('end_date'),
            'approval_status' => $request->getGet('approval_status'),
            'source_department_name' => $request->getGet('source_department_name'),
            'destination_department_name' => $request->getGet('destination_department_name'),
            'item_search' => $request->getGet('item_search'),
        ];

        $stvRecords = $this->transferModel->getSTVsByFilters($filters);

        $dataSet = [];
        foreach ($stvRecords as $record) {
            $id = $record->id;

            $hashId = $record->hash_id;
            $createdById = esc($record->raised_by_user_id);
            $user = $this->userModel->find($createdById);
            $totalAmount = 0;

            // Destination department
            $destinationEntityId = esc($record->destination_entity_id);
            $destinationDepartments = $this->departmentModel->find($destinationEntityId);

            if ($destinationEntityId > 0 && !empty($destinationDepartments)) {
                $destinationDepartmentTitle = $destinationDepartments->title;
                $destinationDepartmentTitle = standardize_name($destinationDepartmentTitle);
            } else {
                $destinationDepartmentTitle = 'Undefined';
            }


            // Calculate the grand total
            
            $grandTotal = 0;

            if ($createdById > 0 && !empty($user)) {
                $createdByFullName = $user->first_name . ' ' . $user->last_name;
                $createdByFullName = standardize_name($createdByFullName);
            } else {
                $createdByFullName = 'Undefined';
            }





            $transfersTotalQuantity = $this->transferItemModel->getTotalQuantityByTransferId($id);

            $supplierNameLink =
                "<a href='" .
                url_to('stocktransfer-show', $hashId) .
                "'>" .
                esc(mb_strtoupper($record->dept_name)) .
                '</a>';

            $referenceNumberLink =
                "<a href='" .
                url_to('stocktransfer-show', $hashId) .
                "'>" .
                esc($record->reference_number) .
                '</a>';

            
            // Show link
            if (auth()->user()->can('stocktransfer.view')) {
                $showLink =
                    "<li><a class='dropdown-item' href='" .
                    url_to('stocktransfer-show', $hashId) .
                    "'>Show</a></li>";
            } else {
                $showLink = null;
            }

            // Edit link

            if (auth()->user()->can('stocktransfer.edit')) {
                $editLink =
                    "<li><hr class='dropdown-divider'></li><li><a class='dropdown-item' href='" .
                    url_to('stocktransfer-edit', $hashId) .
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
                esc($record->transfer_date),                
                number_format($transfersTotalQuantity, 0),
                esc(shorten_title($record->dept_name)),
                esc(shorten_title($destinationDepartmentTitle)),
                ucfirst(esc($record->priority)),
                $createdByFullName,
                getApprovalBadge($record->status),
                $buttons,
            ];
        }

        return $this->response->setJSON(['data' => $dataSet]);
    }

    /**
     * Shows the form to create a new Stock Transfer Voucher.
     */
    public function create()
    {
        if (!auth()->user()->can('stocktransfer.create')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        // For now, we will assume you have a way to select a work order.
        // We will pass an empty object for a new form.
        $userId = auth()->id();
        $raisedByUserId = auth()->id();

        $stv = new StockTransfer();

        // Get the latest Stock Transfer Voucher number
        $lastReferenceNumber = $this->transferModel->getLastReferenceNumber();

        // Extract the number part from the reference number
        $referenceNumber = $this->transferModel->generateNextReferenceNumber(
            $lastReferenceNumber,
        );

        $materials = $this->rawMaterialModel->findAllMaterials();
        $departments = $this->departmentModel->findAllDepartments();
        $locations = $this->warehouseLocationModel->findAllLocations();

        $transferer = $this->userModel->find($raisedByUserId);

        $raisedByFullName =
            esc($transferer->first_name) . ' ' . esc($transferer->last_name);

        $view = $this->viewPrefix . 'stock_transfer/form';
        $data = [
            'stv' => $stv,
            'referenceNumber' => $referenceNumber,
            'materials' => $materials,
            'departments' => $departments,
            'locations' => $locations,
            'raisedByUserId' => $raisedByUserId,
            'raisedByFullName' => $raisedByFullName,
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
        if (!auth()->user()->can('stocktransfer.edit')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $userId = auth()->id();

        $stv = $this->transferModel->getSTVsByHashId($hashId);

        if ($stv === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Inventory.stockTransferVoucher'),
                    ]),
                );
        }

        $materials = $this->rawMaterialModel->findAllMaterials();
        $departments = $this->departmentModel->findAllDepartments();
        $locations = $this->warehouseLocationModel->findAllLocations();        

        $items = $this->transferItemModel->getItemsForSTV($stv->id);

        // Assigned HashId
        if (!empty($stv->reference_number)) {
            $referenceNumber = $stv->reference_number;
        } else {
            // Generate a new reference_number
            $lastReferenceNumber = $this->transferModel->getLastReferenceNumber();

            // Extract the number part from the reference number
            $referenceNumber = $this->transferModel->generateNextReferenceNumber(
                $lastReferenceNumber,
            );
        }

        // Requested by
        $raisedByUserId = esc($stv->raised_by_user_id);

        if ($raisedByUserId > 0) {
            $transferer = $this->userModel->find($raisedByUserId);
            $raisedByFullName =
                esc($transferer->first_name) .
                ' ' .
                esc($transferer->last_name);
        } else {
            $transferer = $this->userModel->find($userId);
            $raisedByFullName =
                esc($transferer->first_name) .
                ' ' .
                esc($transferer->last_name);
        }

        $locations = $this->warehouseLocationModel->getLocations();

        $data = [
            'stv' => $stv,
            'items' => $items,
            'requisitionNumber' => $referenceNumber,
            'raisedByUserId' => $raisedByUserId,
            'raisedByFullName' => $raisedByFullName,
            'materials' => $materials,
            'departments' => $departments,
            'locations' => $locations,
            'now' => $this->now,
            'today' => $this->today,
            'adminLink' => $this->adminLink,
            'backLink' => $this->backLink,
        ];

        return $this->render($this->viewPrefix . 'stock_transfer/form', $data);
    }

    /**
     * Display the Show form for a single SIV.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function show(string $hashId)
    {
        if (!auth()->user()->can('stocktransfer.view')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $userId = auth()->id();

        $voucher = $this->transferModel->getSTVsByHashId($hashId);

        $stvId = $voucher->id;

        // Calculate the grand total using the new method
        $grandTotalQuantity = $this->transferModel->getGrandTotalQuantity(
            $stvId,
        );

        if ($voucher === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Inventory.storeIssueVoucher'),
                    ]),
                );
        }

        
        // Requested by
        $raisedByUserId = esc($voucher->raised_by_user_id);

        if ($raisedByUserId > 0) {
            $transferer = $this->userModel->find($raisedByUserId);
            $raisedByFullName =
                esc($transferer->first_name) .
                ' ' .
                esc($transferer->last_name);
        } else {
            $transferer = $this->userModel->find($userId);
            $raisedByFullName =
                esc($transferer->first_name) .
                ' ' .
                esc($transferer->last_name);
        }


        $items = $this->transferItemModel->getItemsForSTV($voucher->id);

        // Assigned HashId
        if (!empty($voucher->reference_number)) {
            $referenceNumber = $voucher->reference_number;
        } else {
            // Generate a new reference_number
            $lastReferenceNumber = $this->transferModel->getLastReferenceNumber();

            // Extract the number part from the reference number
            $referenceNumber = $this->transferModel->generateNextReferenceNumber($lastReferenceNumber);
        }

        $sourceEntity = $this->departmentModel->find($voucher->source_entity_id);

        $view = $this->viewPrefix . 'stock_transfer/show';

        $data = [
            'voucher' => $voucher,
            'items' => $items,
            'transferer' => $transferer,
            'grandTotalQuantity' => $grandTotalQuantity,
            'referenceNumber' => $referenceNumber,
            'sourceEntity' => $sourceEntity,
            'raisedByFullName' => $raisedByFullName,
            'now' => $this->now,
            'today' => $this->today,
            'adminLink' => $this->adminLink,
            'backLink' => $this->backLink,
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
        $materials = $this->rawMaterialModel->findAllMaterials();
        $locations = $this->warehouseLocationModel->findAllLocations();

        $view = $this->viewPrefix . 'stock_transfer/_item_row';
        $data = [
            'index' => $currentIndex,
            'materials' => $materials,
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
     * Executes the critical stock movement: Deduct from Source, Add to Destination.
     * This is the core logic.
     *
     * @param int $stvId The ID of the Stock Transfer Voucher to complete.
     */
    public function completeTransfer(int $stvId)
    {
        $stv = $this->transferModel->find($stvId);

        if (!$stv || $stv->status !== 'Draft') {
            return $this->response
                ->setJSON([
                    'status' => 'error',
                    'message' =>
                        'STV not found or already completed/cancelled.',
                ])
                ->setStatusCode(404);
        }

        $items = $this->transferModel->getTransferItems($stvId);

        if (empty($items)) {
            return $this->response
                ->setJSON([
                    'status' => 'error',
                    'message' => 'STV contains no items to transfer.',
                ])
                ->setStatusCode(400);
        }

        // --- START CRITICAL TRANSACTION ---
        $this->db->transBegin();

        try {
            // 1. Process all items
            foreach ($items as $item) {
                // Check for sufficient stock at the Source Location (must be implemented in RawMaterialModel)
                // If not enough stock, deductStockFromLocation should return false, triggering a rollback below.

                // Step A: Deduct from Source Location
                $deductionSuccess = $this->materialModel->deductStockFromLocation(
                    $item['raw_material_id'],
                    $item['source_location_id'],
                    $item['quantity'],
                );

                if (!$deductionSuccess) {
                    throw new \Exception(
                        "Insufficient stock for Material ID {$item['raw_material_id']} at Source Location {$item['source_location_id']}.",
                    );
                }

                // Step B: Add to Destination Location
                $additionSuccess = $this->materialModel->addStockToLocation(
                    $item['raw_material_id'],
                    $item['destination_location_id'],
                    $item['quantity'],
                );

                if (!$additionSuccess) {
                    throw new \Exception(
                        "Failed to add stock for Material ID {$item['raw_material_id']} to Destination Location {$item['destination_location_id']}.",
                    );
                }
            }

            // 2. Update Header Status
            $this->transferModel->update($stvId, [
                'status' => 'Completed',
                'completed_at' => date('Y-m-d H:i:s'),
            ]);

            // 3. Commit the transaction (all changes are saved simultaneously)
            $this->db->transCommit();
            return $this->response->setJSON([
                'status' => 'success',
                'message' =>
                    'Stock Transfer Voucher ' .
                    $stv->voucher_number .
                    ' completed successfully. Stock balances updated.',
            ]);
        } catch (\Exception $e) {
            // Rollback the transaction (all changes are discarded if any step failed)
            $this->db->transRollback();
            return $this->response
                ->setJSON([
                    'status' => 'error',
                    'message' =>
                        'Transfer failed. Transaction rolled back: ' .
                        $e->getMessage(),
                ])
                ->setStatusCode(500);
        }
    }

    /**
     * Handles the saving of a new STV and its items.
     */
    public function save()
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $type = 'stock_transfer_vouchers';
        $transferType = 'raw_material';
        $validation = \Config\Services::validation();

        $stvId = $this->request->getPost('id');
        $hashId = $this->request->getPost('hash_id');

        $currentUrl = $this->adminLink . ($hashId ?: 'new');

        if (!auth()->user()->can('stocktransfer.edit')) {
            return redirect()
                ->to($currentUrl)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $stv =
            $stvId !== null
                ? $this->transferModel->find($stvId)
                : new StockTransfer();

        /** @phpstan-ignore-next-line */
        if ($stv === null) {
            //$db->transRollback(); // Rollback transaction
            return redirect()
                ->to($currentUrl)
                ->withInput()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Inventory.stockTransferVoucher'),
                    ]),
                );
        }

        $stv->fill($this->request->getPost());
        $stvData = $this->request->getPost();

        try {
            // Validate the incoming data first

            $validationRules = [
                'reference_number' => [
                    'label' => 'STV number',
                    'rules' => 'required|string',
                ],
                'transfer_date' => [
                    'label' => 'Transfer date',
                    'rules' => 'required|valid_date',
                ],
                'source_entity_id' => [
                    'label' => 'Source department',
                    'rules' => 'required|string',
                ],
                'destination_entity_id' => [
                    'label' => 'Destination department',
                    'rules' => 'required|string',
                ],
                'itemid.*' => [
                    'label' => 'Item ID',
                    'rules' => 'required|integer',
                ],
                'sourcelocationid.*' => [
                    'label' => 'Source location ID',
                    'rules' => 'required|integer',
                ],
                'destinationlocationid.*' => [
                    'label' => 'Destination location ID',
                    'rules' => 'required|integer',
                ],
                'quantity.*' => [
                    'label' => 'Quantity',
                    'rules' => 'required|numeric|greater_than[0]',
                ],
            ];

            if (!$this->validate($validationRules)) {
                $db->transRollback();
                $errors = $validation->getErrors();

                foreach ($errors as $field => $message) {
                    //echo alert('danger', "$field: $message");
                    echo alert('danger', "$message");
                }
                exit();
            }

            $stvId = $this->request->getPost('id');
            $hashId = $this->request->getPost('hash_id');

            if (!empty($stvData['id'])) {
                // Update existing siv
                $stvId = $stvData['id'];
                $hashId = $stvData['hash_id'];
                $stv->fill($this->request->getPost());

                if (
                    $stv->hasChanged('reference_number') ||
                    $stv->hasChanged('transfer_type') ||
                    $stv->hasChanged('transfer_date') ||
                    $stv->hasChanged('status') ||
                    $stv->hasChanged('priority') ||
                    $stv->hasChanged('source_entity_type') ||
                    $stv->hasChanged('source_entity_id') ||
                    $stv->hasChanged('destination_entity_type') ||
                    $stv->hasChanged('destination_entity_id') ||
                    $stv->hasChanged('purpose')
                ) {
                    $this->transferModel->save($stv);
                }
            } else {
                $hashId = $this->transferModel->generateUniqueHashId();
                $referenceNumber = $this->transferModel->generateReferenceNumber(
                    $type,
                );
                $status = 'draft';
                $priority = 'normal';

                // Extract main SIV data
                $stvData = [
                    'hash_id' => $hashId,
                    'reference_number' => $referenceNumber,
                    'transfer_date' => $this->request->getPost('transfer_date'),
                    'raised_by_user_id' => auth()->id(),
                    'source_entity_id' => $this->request->getPost(
                        'source_entity_id',
                    ),
                    'destination_entity_id' => $this->request->getPost(
                        'destination_entity_id',
                    ),
                    'transfer_type' => $transferType,
                    'status' => $status,
                    'created_at' => $this->now,
                    'updated_at' => $this->now,
                ];
                // Create new siv
                $stvId = $this->transferModel->insert($stvData, true); // Returns insert ID
            }

            if (!$stvId) {

                $db->transRollback();
                throw new \RuntimeException('Failed to save main STV record.');
            }

            // Loop through and save all the issued items
            $itemIds = $this->request->getPost('itemid');
            $quantity = $this->request->getPost('quantity');
            $sourceLocationId = $this->request->getPost('sourcelocationid');
            $destinationLocationId = $this->request->getPost(
                'destinationlocationid',
            );
            //$itemType = $this->request->getPost('item_type');
            $itemType = 'raw_material';

            // Deleted the child
            if ($stvId) {
                $this->transferItemModel->deleteItemsBySTVId($stvId);
            }

            foreach ($itemIds as $key => $itemId) {

            // Assigne for Raw Material name and description                
            if (isset($itemId)) {
                
                $itemCode = $this->rawMaterialModel->getNameById($itemId);
                $itemDescription = $this->rawMaterialModel->getdescriptionById($itemId);

            } else {

                // Handle cases where item_code might be missing (optional)
                $itemCode = null;
                $itemDescription = null;
            } 

                $itemData = [
                    'stv_id' => $stvId,
                    'item_type' => $itemType,
                    'item_id' => $itemId,
                    'item_code' => $itemCode,
                    'item_description' => $itemDescription,
                    'quantity' => $quantity[$key],
                    //'unit_of_measure' => $itemUnitOfMeasure[$key],
                    'source_location_id' => $sourceLocationId[$key],
                    'destination_location_id' => $destinationLocationId[$key],
                    'created_at' => $this->now,
                    'updated_at' => $this->now,
                ];

                $this->transferItemModel->insert($itemData);
            }

            // All database operations completed, now commit the transaction
            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \RuntimeException(
                    'Transaction failed after committing.',
                );
            }

            // Set a flash message for the next page
            session()->setFlashdata(
                'primary', 'Stock Transfer Voucher saved successfully as Draft.');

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
     * Shows the Finished Products Receiving Voucher specifically for a reviewer
     * to perform an approval or rejection action.
     *
     * @param int $id The ID of the voucher.
     * @return \CodeIgniter\HTTP\RedirectResponse|\CodeIgniter\API\ResponseTrait
     */

    public function review(string $hashId)
    {
        
        if (!auth()->user()->can('stocktransfer.view')) {
            return redirect()->back()->with('error', lang('Bonfire.notAuthorized'));
        }           

        // Fetch Stock Transfer
        $voucher = $this->transferModel->getSTVsByHashId($hashId);

        if (!$voucher) {
            return redirect()
                ->back()
                ->with('error', 'Stock Transfer not found.');
        }

        $creator = $this->userModel->find($voucher->raised_by_user_id);
        $creatorFullName = $creator->first_name . ' ' . $creator->last_name;

        $referenceNumber = $voucher->reference_number;
        $items = $this->transferItemModel->getItemsForSTV($voucher->id);
        $grandTotalQuantity = $this->transferModel->getGrandTotalQuantity($voucher->id);
        $sourceEntity = $this->departmentModel->getDepartmentById($voucher->source_entity_id);
        $destinationEntity = $this->departmentModel->getDepartmentById($voucher->destination_entity_id);

        $view = $this->viewPrefix . 'stock_transfer/review_form';

        $data = [
            'title'      => "STV reference number: {$voucher->reference_number}",
            'voucher' => $voucher,
            'items' => $items,
            'sourceEntity' => $sourceEntity,
            'destinationEntity' => $destinationEntity,
            'creator' => $creator,
            'grandTotalQuantity' => $grandTotalQuantity,  
            'creatorFullName' => $creatorFullName,
            'today' => $this->today,  
            'adminLink' => $this->adminLink,
        ];

        return $this->render($view, $data);
    }    





    /**
     * Display the Print form for a single SIV.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function print(string $hashId)
    {
        if (!auth()->user()->can('stocktransfer.edit')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $userId = auth()->id();

        $stv = $this->stockTransferModel->getSIVsByHashId($hashId);

        $stvId = $stv->id;

        if ($stv === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Inventory.purchaseOrder'),
                    ]),
                );
        }

        // Calculate the grand total using the new method
        $grandTotalQuantity = $this->stockTransferModel->getGrandTotalQuantity(
            $stvId,
        );

        // Issuer
        $issuedBy = $stv->issued_by;
        $issuer = $this->userModel->find($issuedBy);

        $items = $this->storeIssueVoucherItemModel->getItemsForSIV($stv->id);

        // Assigned HashId
        if (!empty($stv->reference_number)) {
            $referenceNumber = $stv->reference_number;
        } else {
            // Generate a new reference_number
            $lastReferenceNumber = $this->stockTransferModel
                ->select('reference_number')
                ->orderBy('id', 'DESC') // Sort by id to get the latest
                ->first();

            // Extract the number part from the reference number
            $referenceNumber = $this->generateNextReferenceNumber(
                $lastReferenceNumber,
            );
        }

        $department = $this->departmentModel->find($stv->department_id);

        $data = [
            'siv' => $stv,
            'items' => $items,
            'grandTotalQuantity' => $grandTotalQuantity,
            'referenceNumber' => $referenceNumber,
            'department' => $department,
            'issuer' => $issuer,
            'now' => $this->now,
            'today' => $this->today,
            'adminLink' => $this->adminLink,
        ];

        return $this->render($this->viewPrefix . 'stock_transfer/print', $data);
    }

    /**
     * Updates the status of a Store Issue Voucher.
     */
    public function updateStatus(int $stvId): \CodeIgniter\HTTP\RedirectResponse
    {
        $postData = $this->request->getPost();
        $newStatus = $postData['status'] ?? '';
        $hashId = $postData['hash_id'] ?? '';

        // Ensure a valid status transition
        $currentStatus = $this->stockTransferModel->find($stvId)->status;
        $isValidTransition = false;

        // Define valid transitions
        $validTransitions = [
            'draft' => ['submitted', 'cancelled'],
            'submitted' => ['approved', 'cancelled'],
            'approved' => ['issued', 'cancelled'],
        ];

        if (
            isset($validTransitions[$currentStatus]) &&
            in_array($newStatus, $validTransitions[$currentStatus])
        ) {
            $isValidTransition = true;
        }

        if (!$isValidTransition) {
            return redirect()
                ->back()
                ->with('error', 'Invalid status transition.');
        }

        $this->stockTransferModel->update($stvId, ['status' => $newStatus]);

        /*return redirect()->to(site_url($this->adminLink . '/' . $stvId))
         ->with('message', 'Store Issue Voucher status updated successfully.');*/

        // Set a flash message for the next page
        session()->setFlashdata('primary', lang('Inventory.statusUpdated'));

        // Tell HTMX to redirect to the list page
        return $this->response
            ->setHeader('HX-Redirect', $this->adminLink . 'show/' . $hashId)
            ->setStatusCode(200);
    }

    /**
     * Approves a DRAFT SIV, deducts raw material stock from the specified locations,
     * updates the ledger, and starts the Production Order.
     * * @param int $stvId The ID of the SIV to approve.
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function approveSTV(int $stvId)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // 1. Fetch SIV details
            $stv = $this->stockTransferModel->find($stvId);

            if (!$stv) {
                throw new \Exception("SIV with ID {$stvId} not found.");
            }

            if ($stv->status !== 'draft') {
                throw new \Exception(
                    "SIV #{$stvId} cannot be approved. Current status is '{$stv->status}'.",
                );
            }

            // 2. Get all required raw materials for this SIV
            // ASSUMPTION: getSIVItems now includes 'warehouse_location_id'
            $stvItems = $this->stockTransferModel->getSIVItems($stvId);

            if (empty($stvItems)) {
                throw new \Exception("SIV #{$stvId} has no items to issue.");
            }

            // 3. Loop through items, deduct stock from specific location, and create ledger entry
            foreach ($stvItems as $item) {
                $rawMaterialId = (int) $item->item_id;
                $quantityIssued = (float) $item->quantity_issued;
                $locationId = (int) $item->warehouse_location_id;

                if ($locationId <= 0) {
                    throw new \Exception(
                        "Item ID {$rawMaterialId} is missing a valid warehouse location ID.",
                    );
                }

                // --- NEW DEDUCTION LOGIC ---
                // This calls the location-aware function we defined earlier.
                $success = $this->rawMaterialModel->deductStockFromLocation(
                    $rawMaterialId,
                    $locationId,
                    $quantityIssued,
                );

                if (!$success) {
                    // deductStockFromLocation handles stock check and returns false on failure.
                    throw new \Exception(
                        "Failed to deduct {$quantityIssued} units of Raw Material ID {$rawMaterialId} from Location ID {$locationId}. Check inventory balances.",
                    );
                }

                // 4. Update overall stock in the master table
                // This updates the total stock column in 'raw_materials' table.
                $this->rawMaterialModel->updateTotalStock(
                    $rawMaterialId,
                    -$quantityIssued,
                );

                // 5. Create Ledger Entry for Audit Trail
                $ledgerEntry = [
                    'raw_material_id' => $rawMaterialId,
                    'movement_type' => 'Issue',
                    'quantity' => -$quantityIssued, // Negative quantity for deduction
                    'source_document' => 'SIV-' . $stvId,
                    'reference_id' => $stvId,
                    'warehouse_location_id' => $locationId,
                ];

                $this->rawMaterialLedgerModel->insert($ledgerEntry);
            }

            // 6. Update SIV status to 'issued'
            $stvData = [
                'status' => 'issued',
                'issued_at' => date('Y-m-d H:i:s'),
            ];
            $this->stockTransferModel->update($stvId, $stvData);

            // 7. Update associated Production Order status to 'in_progress'
            $poId = $stv->work_order_id;
            // Assuming this is implemented in your ProductionOrderModel
            $this->productionOrderModel->updateStatus($poId, 'in_progress');

            // 8. Commit Transaction if all steps succeeded
            $db->transCommit();

            session()->setFlashdata(
                'primary',
                "SIV #{$stvId} successfully approved and stock deducted. PO #{$poId} is now IN PROGRESS.",
            );

            return $this->response
                ->setHeader(
                    'HX-Redirect',
                    $this->adminLink . 'show/' . $stv->hash_id,
                )
                ->setStatusCode(200);
        } catch (\Exception $e) {
            // 9. Rollback transaction if any step failed
            $db->transRollback();

            $errorMessage =
                "<div style='padding-left: 15px;'>" .
                "<h5 style='margin: 0 0 10px 0;'><i class='fas fa-exclamation-triangle'></i> SIV approval failed</h5>" .
                "<p style='margin: 0 0 10px 0;'>The store issue voucher could not be processed due to inventory constraints:</p>" .
                $e->getMessage() .
                "<p style='margin: 10px 0 0 0;'>Please adjust quantities or restock materials and try again.</p>" .
                '</div>';

            //echo alert('danger', $errorMessage);

            return $this->response
                ->setStatusCode(500)
                ->setJSON([
                    'status' => 'error',
                    'message' => 'SIV approval failed: ' . $e->getMessage(),
                ]);

            exit();
        }
    }

    public function dispatchTransfer($transferId)
    {
        $transfer = $this->transferModel->find($transferId);
        $items = $this->transferItemModel->getItemsForTransfer($transferId);
        
        $inventoryService = new \App\Modules\InventoryTransactions\Services\InventoryTransactionService();
        $result = $inventoryService->processStockTransfer(
            $transferId,
            $items,
            'TRF-' . $transfer->reference_number,
            $transfer->source_location_id,
            $transfer->destination_location_id
        );
        
        if ($result['success']) {
            $this->transferModel->update($transferId, ['status' => 'dispatched']);
            return redirect()->back()->with('success', $result['message']);
        }
        
        return redirect()->back()->with('error', $result['message']);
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
}
