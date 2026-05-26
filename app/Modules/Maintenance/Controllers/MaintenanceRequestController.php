<?php

namespace App\Modules\Maintenance\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;

use App\Modules\Maintenance\Models\MaintenanceRequestModel;
use App\Modules\Maintenance\Entities\MaintenanceRequest;
use App\Modules\Maintenance\Entities\MaintenanceActivity;
use App\Modules\Maintenance\Models\MaintenanceActivityModel;
use App\Modules\Vehicles\Models\VehiclesModel;
use App\Modules\Vehicles\Models\VehicleLogModel;
use App\Modules\Parts\Models\PartsModel;
use Bonfire\Users\Models\UserModel;

class MaintenanceRequestController extends AdminController
{
    protected $maintenanceRequestFilter;
    protected $maintenanceRequestModel;
    protected $adminLink;

    public $activityTypes = [];
    public $typesKeys = [];

    protected $theme = 'Admin';
    protected $viewPrefix = 'App\Modules\Maintenance\Views\\';
    protected $modelPrefix = 'App\Modules\Maintenance\Models\\';

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ) {
        parent::initController($request, $response, $logger);
        /** user code below */
        $this->maintenanceRequestFilter = model(
            $this->modelPrefix . 'MaintenanceRequestFilter',
        );

        $this->adminLink = site_url(ADMIN_AREA . '/maintenance/requests/');

        $this->activityTypes = [
            'adjusted' => 'Adjusted',
            'align' => 'Align',
            'change' => 'Change',
            'check' => 'Check',
            'clean' => 'Clean',
            'exchange' => 'Exchange',
            'fixed' => 'Fixed',
            'incomplete_work' => 'Incomplete work',
            'machined' => 'Machined',
            'modify' => 'Modify',
            'mount_dismount' => 'Mount/dismount',
            'nopart' => 'No part',
            'notdone' => 'Not done',
            'outside_garage' => 'Outside garage',
            'overhaul' => 'Overhaul',
            'reinforce' => 'Reinforce',
            'repair' => 'Repair',
            'retrade' => 'Retrade',
            'service' => 'Service',
            'straighten' => 'Straighten',
            'tighten' => 'Tighten',
            'topup' => 'Top up',
            'weld' => 'Weld',
        ];

        $this->typesKeys = implode(',', array_keys($this->activityTypes));
    }

    /**
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function list()
    {
        if (!auth()->user()->can('maintenancerequest.list')) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $maintenanceRequestModel = model(
            $this->modelPrefix . 'MaintenanceRequestModel',
        );

        $requests = $maintenanceRequestModel->getAllMaintenanceRequests();
        $todayCount = $maintenanceRequestModel->countMaintenanceRequestsToday();
        $past7DaysCount = $maintenanceRequestModel->countMaintenanceRequestsPast7Days();
        $past30DaysCount = $maintenanceRequestModel->countMaintenanceRequestsPast30Days();

        // will need to replace next with
        $this->maintenanceRequestFilter->filter(
            $this->request->getPost('filters'),
        );

        $view = $this->request->is('post')
            ? $this->viewPrefix . '_table'
            : $this->viewPrefix . 'list';

        return $this->render($view, [
            'requests' => $requests,
            'todayCount' => $todayCount,
            'past7DaysCount' => $past7DaysCount,
            'past30DaysCount' => $past30DaysCount,
        ]);
    }

    /**
     * Display the show form for a single maintenance.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function show($hashId)
    {
        if (!auth()->user()->can('maintenancerequest.view')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $loggedIn = auth()->id();

        $maintenanceRequestModel = model(
            $this->modelPrefix . 'MaintenanceRequestModel',
        );

        $userModel = new UserModel();
        $vehiclesModel = new VehiclesModel();
        $activityModel = new MaintenanceActivityModel();

        $user = $userModel->find($loggedIn);
        $groups = setting('AuthGroups.groups');
        asort($groups);

        helper('form');

        $request = $maintenanceRequestModel->getMaintenanceRequestByHashId(
            $hashId,
        );

        $id = $request->id;

        $mechanic = $userModel
            ->orderBy('first_name', 'asc')
            ->find($request->assigned_mechanic);
        $vehicle = $vehiclesModel->find($request->vehicle_id);

        $activities = $activityModel->getMaintenanceActivitiesByMaintenanceRequestId(
            $id,
        );

        $maintenanceTotalAmount = $activityModel->getTotalAmountByRequestId(
            $id,
        );

        if (
            $maintenanceTotalAmount &&
            isset($maintenanceTotalAmount['total_amount'])
        ) {
            $totalAmount = number_format(
                $maintenanceTotalAmount['total_amount'],
                2,
            );
        } else {
            $totalAmount = 0;
        }

        if ($mechanic === null) {
            $mechanic = (object) [
                'first_name' => 'Not assigned',
                'last_name' => '',
            ];
        }

        if ($request === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Maintenance.maintenance'),
                    ]),
                );
        }

         // Check if the user is a super admin
        $isSuperAdmin = $user->inGroup('superadmin'); 

        return $this->render($this->viewPrefix . 'show', [
            'request' => $request,
            'vehicle' => $vehicle,
            'mechanic' => $mechanic,
            'activities' => $activities,
            'maintenanceTotalAmount' => $maintenanceTotalAmount,
            'isSuperAdmin' => $isSuperAdmin,
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Display the Create form for a single maintenance.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function create()
    {
        if (!auth()->user()->can('maintenancerequest.create')) {
            return redirect()
                ->to($this->adminLink)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $maintenanceRequestModel = model(
            $this->modelPrefix . 'MaintenanceRequestModel',
        );
        helper('form');

        $request = new MaintenanceRequest();

        $userModel = new UserModel();
        $vehiclesModel = new VehiclesModel();

        $user = $userModel->orderBy('first_name', 'asc')->findAll();
        $vehicles = $vehiclesModel->getAllVehicles();

        $orderNumber = $this->generateOrderNumber();

        return $this->render($this->viewPrefix . 'form', [
            'request' => $request,
            'orderNumber' => $orderNumber,
            'vehicles' => $vehicles,
            'adminLink' => $this->adminLink,
            'requestTypes' => $maintenanceRequestModel->requestTypes,
            'requestSeverity' => $maintenanceRequestModel->requestSeverity,
        ]);
    }

    /**
     * Display the Edit form for a single maintenance.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function edit($hashId)
    {
        if (!auth()->user()->can('maintenancerequest.edit')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $maintenanceRequestModel = model(
            $this->modelPrefix . 'MaintenanceRequestModel',
        );
        helper('form');

        $request = $maintenanceRequestModel->where('hash_id', $hashId)->first();

        $userModel = new UserModel();
        $vehiclesModel = new VehiclesModel();

        $user = $userModel->orderBy('first_name', 'asc')->findAll();
        $vehicles = $vehiclesModel->orderBy('vehicle_type', 'asc')->findAll();
        $orderNumber = $this->generateOrderNumber();


        
        if ($request === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Maintenance.maintenanceRequest'),
                    ]),
                );
        }

        return $this->render($this->viewPrefix . 'form', [
            'request' => $request,
            'orderNumber' => $orderNumber,
            'vehicles' => $vehicles,
            'adminLink' => $this->adminLink,
            'requestTypes' => $maintenanceRequestModel->requestTypes,
            'requestSeverity' => $maintenanceRequestModel->requestSeverity,
        ]);
    }

    /**
     * Creates new or saves an edited a maintenance.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|void
     *
     * @throws ReflectionException
     */

    public function save()
    {
        $requestId = $this->request->getPost('id');
        $hashId = $this->request->getPost('hash_id');
        $currentUrl = $this->adminLink . ($hashId ?: 'new');

        if (!auth()->user()->can('maintenancerequest.edit')) {
            return redirect()
                ->to($currentUrl)
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $requestModel = model($this->modelPrefix . 'MaintenanceRequestModel');
        
        $db = \Config\Database::connect();
        $db->transBegin(); // Start transaction

        try {
            $maintenanceRequest =
                $requestId !== null
                    ? $requestModel->find($requestId)
                    : new MaintenanceRequest();

            if ($maintenanceRequest === null) {
                return redirect()
                    ->to($currentUrl)
                    ->withInput()
                    ->with(
                        'error',
                        lang('Bonfire.resourceNotFound', [
                            lang('Maintenance.maintenanceRequest'),
                        ]),
                    );
            }

            $maintenanceRequest->fill($this->request->getPost());

            if (empty($maintenanceRequest->hash_id)) {
                $maintenanceRequest->hash_id = $this->generateUniqueHashId();
            }


            if (empty($maintenanceRequest->order_number)) {
                $maintenanceRequest->order_number = $this->generateOrderNumber();
            }

            $maintenanceRequest->status =
                $this->request->getPost('status') ?: 'requested';
            $maintenanceRequest->client_id =
                $this->request->getPost('client_id') ?: null;
            $maintenanceRequest->reported_by =
                $this->request->getPost('reported_by') ?: null;
            $maintenanceRequest->requested_date =
                $this->request->getPost('requested_date') ?: null;
            $maintenanceRequest->assigned_mechanic =
                $this->request->getPost('assigned_mechanic') ?: null;
            $maintenanceRequest->start_date =
                $this->request->getPost('start_date') ?: null;
            $maintenanceRequest->end_date =
                $this->request->getPost('end_date') ?: null;
            $maintenanceRequest->problem_description =
                $this->request->getPost('problem_description') ?: null;

            $validation = \Config\Services::validation();
            $validation->setRules(
                array_merge(
                    $requestModel->validationRules,
                    $maintenanceRequest->validationRules('meta'),
                ),
            );

            if (!$validation->run($maintenanceRequest->toArray())) {
                foreach ($validation->getErrors() as $message) {
                    echo alert('danger', "$message");
                }
                exit();
            }

            $vehicleId = $this->request->getPost('vehicle_id');
            $existingRequest = $this->checkExistingRequest(
                $vehicleId,
                $requestId,
            );

            if ($existingRequest) {
                $db->transRollback(); // Rollback transaction
                session()->setFlashdata(
                    'error',
                    "A maintenance request (Order #{$existingRequest->order_number}) is already " .
                        strtolower($existingRequest->status) .
                        ' for this vehicle.',
                );
                return $this->response
                    ->setHeader('HX-Redirect', $this->adminLink)
                    ->setStatusCode(200);
            }



            if ($maintenanceRequest->hasChanged()) {
                $requestModel->save($maintenanceRequest);
            }

            if (!isset($maintenanceRequest->id)) {
                $maintenanceRequest->id = $requestModel->getInsertID();
                $hashId = $this->generateUniqueHashId();
                $requestModel->update($maintenanceRequest->id, [
                    'hash_id' => $hashId,
                ]);
            } else {
                $hashId = $this->request->getPost('hash_id');
            }

            $db->transCommit(); // Commit transaction

            session()->setFlashdata(
                'primary',
                lang('Bonfire.resourceSaved', [
                    lang('Maintenance.maintenanceRequest'),
                ]),
            );
            
            return $this->response
                ->setHeader('HX-Redirect', $this->adminLink . 'edit/' . $hashId)
                ->setStatusCode(200);

        } catch (\Exception $e) {

            $db->transRollback(); 

            session()->setFlashdata(
                'error',
                'You have made no changes to save.',
            );
            return $this->response
                ->setHeader('HX-Redirect', $this->adminLink . 'edit/' . $hashId)
                ->setStatusCode(200);
        }
    }

    /**
     * Delete the specified maintenance request.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function delete(int $maintenanceRequestId)
    {
        if (!auth()->user()->can('maintenancerequest.delete')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $maintenanceRequestModel = model(
            $this->modelPrefix . 'MaintenanceRequestModel',
        );
        /** @var User|null $user */
        $maintenanceRequest = $maintenanceRequestModel->find(
            $maintenanceRequestId,
        );

        if ($maintenanceRequest === null) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourceNotFound', [
                        lang('Maintenance.maintenance'),
                    ]),
                );
        }

        if (!$maintenanceRequestModel->delete($maintenanceRequest->id)) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()
            ->back()
            ->with(
                'message',
                lang('Bonfire.resourceDeleted', [
                    lang('Maintenance.maintenance'),
                ]),
            );
    }

    /**
     * Deletes multiple maintenance requests from the database.
     * Called via the checked() records in the table.
     */
    public function deleteBatch()
    {
        if (!auth()->user()->can('maintenancerequest.delete')) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.notAuthorized'));
        }

        $ids = $this->request->getPost('selects');

        if (empty($ids)) {
            return redirect()
                ->back()
                ->with(
                    'error',
                    lang('Bonfire.resourcesNotSelected', [
                        lang('Maintenance.maintenanceRequests'),
                    ]),
                );
        }
        $ids = array_keys($ids);

        $maintenanceRequestModel = model(
            $this->modelPrefix . 'MaintenanceRequestModel',
        );

        if (!$maintenanceRequestModel->delete($ids)) {
            return redirect()
                ->back()
                ->with('error', lang('Bonfire.unknownError'));
        }

        return redirect()
            ->back()
            ->with(
                'message',
                lang('Bonfire.resourcesDeleted', [
                    lang('Maintenance.maintenanceRequests'),
                ]),
            );
    }

    /**
     * Load modal for start maintenance request form modal
     */
    public function showStartMaintenanceRequestModal($hashId)
    {
        $maintenanceRequestModel = model(
            $this->modelPrefix . 'MaintenanceRequestModel',
        );

        $userModel = new UserModel();
        $vehiclesModel = new VehiclesModel();

        helper('form');

        $request = $maintenanceRequestModel->getMaintenanceRequestByHashId(
            $hashId,
        );

        // Check if assigned_mechanic is not null before querying
        $mechanic = [];
        if (!empty($request->assigned_mechanic)) {
            $mechanic = $userModel
                ->orderBy('first_name', 'asc')
                ->find($request->assigned_mechanic);
        } else {
            $mechanic = $maintenanceRequestModel->getUsersForDropdown();
        }

        $vehicle = $vehiclesModel->find($request->vehicle_id);
        
        return $this->render(
            $this->viewPrefix . 'form_start_maintenance_modal',
            [
                'hash_id' => $hashId,
                'request' => $request,
                'vehicle' => $vehicle,
                'mechanic' => $mechanic,
                'adminLink' => $this->adminLink,
            ],
        );
    }

    /**
     * Start maintenance request by hashId
     */
    public function startMaintenanceRequest()
    {
        $hashId = $this->request->getPost('hash_id');
        $mechanicId = $this->request->getPost('mechanic_id');

        $maintenanceRequestModel = model(
            $this->modelPrefix . 'MaintenanceRequestModel',
        );

        $vehiclesModel = new VehiclesModel();
        $vehicleLogModel = new VehicleLogModel();

        // Get the maintenance request
        $request = $maintenanceRequestModel->getMaintenanceRequestByHashId(
            $hashId,
        );

        if (!$request) {
            return $this->response->setJSON([
                'error' => 'Maintenance request not found.',
            ]);
        }

        $orderNumber = $request->order_number;

        $validation = \Config\Services::validation();

        $rules = [
            'mechanic_id' => [
                'label' => 'Assigned team leader',
                'rules' => 'required',
            ],
        ];

        // If validation fails, redisplay the form with error messages
        if (!$this->validate($rules)) {
            foreach ($validation->getErrors() as $message) {
                echo alert('danger', "$message");
            }
            exit();
        }

        // Start maintenance request
        if (
            $maintenanceRequestModel->startMaintenanceRequestByHashId(
                $hashId,
                $mechanicId,
                'in_progress',
            )
        ) {
            // Update vehicle status
            $vehiclesModel->update($request->vehicle_id, [
                'status' => 'under_maintenance',
            ]);

            // Log vehicle entry
            $vehicleLogModel->insert([
                'vehicle_id' => $request->vehicle_id,
                'log_type' => 'entry',
                'notes' => 'Maintenance started.',
            ]);

            session()->setFlashdata(
                'primary',
                'Order number ' .
                    $orderNumber .
                    ' maintenance started successfully.',
            );

            return $this->response
                ->setHeader('HX-Redirect', $this->adminLink)
                ->setStatusCode(200);
        } else {
            return 'Error updating status.';
        }
    }
        
    /**
     * Completes a maintenance request by updating the relevant records.
     *
     * This method performs the following actions within a database transaction:
     * 1. Retrieves the maintenance request by hash ID.
     * 2. Logs the vehicle exit after maintenance completion.
     * 3. Updates the vehicle's status to 'active'.
     * 4. Updates the maintenance request status to 'completed'.
     *
     * If any of these steps fail, the transaction is rolled back to maintain data integrity.
     *
     * @param string $hashId The hash ID of the maintenance request.
     * @return \CodeIgniter\HTTP\Response JSON response indicating success or failure.
     */
    public function completeMaintenanceRequest($hashId)
    {
            $today = date('Y-m-d');
            $now   = date('Y-m-d H:i:s');
            $currentUserId = auth()->id(); // Or however you get the logged-in user ID

            $db = \Config\Database::connect();
            $db->transStart(); 

            $maintenanceRequestModel = model($this->modelPrefix . 'MaintenanceRequestModel');
            $vehiclesModel = new VehiclesModel();
            $vehicleLogModel = new VehicleLogModel();

            $request = $maintenanceRequestModel->getMaintenanceRequestByHashId($hashId);

            if (!$request) {
                $db->transRollback();
                return $this->response->setJSON(['error' => 'Request not found.']);
            }

            try {
                // 1. Log vehicle exit (Transport is taking the truck)
                $vehicleLogModel->insert([
                    'vehicle_id' => $request->vehicle_id,
                    'log_type'   => 'exit',
                    'notes'      => 'Maintenance approved and completed by Transport.',
                ]);

                // 2. Update vehicle status back to active
                $vehiclesModel->update($request->vehicle_id, [
                    'status' => 'active',
                ]);

                // 3. Update maintenance request with Final Approval details
                $maintenanceRequestModel->update($request->id, [
                    'status'                  => 'completed',
                    'end_date'                => $now,
                    'inspection_date'         => $now,
                    'completion_confirmed_by' => $currentUserId,
                    'inspected_by'            => $currentUserId
                ]);

                $db->transComplete(); 

                session()->setFlashdata('primary', 'Vehicle approved and returned to service.');
                return $this->response
                    ->setHeader('HX-Redirect', $this->adminLink)
                    ->setStatusCode(200);

            } catch (\Exception $e) {
                $db->transRollback();
                return $this->response->setJSON(['error' => 'Transaction failed.']);
            }
    }

    /**
     * Display the Create form for a single maintenance activity.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function activityCreate($hashId)
    {
        $maintenanceRequestModel = model(
            $this->modelPrefix . 'MaintenanceRequestModel',
        );

        $maintenanceActivityModel = model(
            $this->modelPrefix . 'MaintenanceActivityModel',
        );

        $vehiclesModel = new VehiclesModel();
        $partModel = new PartsModel();
        $userModel = new UserModel();

        helper('form');

        $request = $maintenanceRequestModel->getMaintenanceRequestByHashId(
            $hashId,
        );

        $maintenanceRequestId = $request->id;

        $activity = $maintenanceActivityModel
            ->where('maintenance_request_id', $maintenanceRequestId)
            ->first();

        $vehicle = $vehiclesModel->find($request->vehicle_id);

        $parts = $partModel->orderBy('part_name', 'asc')->findAll();

        return $this->render($this->viewPrefix . 'add_activity_modal', [
            'hash_id' => $hashId,
            'request' => $request,
            'activity' => $activity,
            'vehicle' => $vehicle,
            'parts' => $parts,
            'adminLink' => $this->adminLink,
            'activityTypes' => $maintenanceActivityModel->activityTypes,
        ]);
    }

    /**
     * Display the Edit form for a single maintenance activity.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse|string
     */
    public function activityEdit(int $id): string
    {
        $maintenanceRequestModel = model(
            $this->modelPrefix . 'MaintenanceRequestModel',
        );

        $maintenanceActivityModel = model(
            $this->modelPrefix . 'MaintenanceActivityModel',
        );

        $vehiclesModel = new VehiclesModel();
        $partModel = new PartsModel();
        $userModel = new UserModel();

        helper('form');

        $activity = $maintenanceActivityModel->getMaintenanceActivityById($id);

        $maintenanceRequestId = $activity['maintenance_request_id'];

        $request = $maintenanceRequestModel->getMaintenanceRequestById(
            $maintenanceRequestId,
        );
        $hashId = $request->hashId;

        $vehicle = $vehiclesModel->find($request->vehicle_id);

        $parts = $partModel->orderBy('part_name', 'asc')->findAll();

        return $this->render($this->viewPrefix . 'edit_activity_modal', [
            'id' => $id,
            'hash_id' => $hashId,
            'request' => $request,
            'activity' => $activity,
            'vehicle' => $vehicle,
            'parts' => $parts,
            'adminLink' => $this->adminLink,
            'activityTypes' => $maintenanceActivityModel->activityTypes,
        ]);
    }

    /**
     * Creates a new or saves an edited maintenance activity.
     *
     * @return \CodeIgniter\HTTP\Response
     *
     * @throws ReflectionException
     */
    public function saveActivity()
    {
        $activityId = $this->request->getPost('id');
        $requestId = $this->request->getPost('maintenance_request_id');

        // 1. Get the data from the form
        $data = [
            'maintenance_request_id' => $this->request->getPost(
                'maintenance_request_id',
            ),
            'activity_type' => $this->request->getPost('activity_type'),
            'activity_date' => $this->request->getPost('activity_date'),
            'item_id' => $this->request->getPost('item_id'),
            'description' => $this->request->getPost('description'),
            'quantity' => $this->request->getPost('quantity'),
            'unit_cost' => $this->request->getPost('unit_cost'),
        ];

        // 2. Validate the data
        $validation = \Config\Services::validation();

        $rules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],
            'maintenance_request_id' => [
                'label' => lang('Maintenance.maintenanceRequest'),
                'rules' => 'required|integer',
            ],
            'activity_type' => [
                'label' => lang('Maintenance.activityType'),
                'rules' => 'required|in_list[' . $this->typesKeys . ']',
            ],
            'activity_date' => [
                'label' => lang('Maintenance.activityDate'),
                'rules' => 'required',
            ],
            'item_id' => [
                'label' => lang('Maintenance.itemId'),
                'rules' => 'required|numeric',
            ],

            'quantity' => [
                'label' => lang('Maintenance.quantity'),
                'rules' => 'required|integer',
            ],
            'unit_cost' => [
                'label' => lang('Maintenance.unitCost'),
                'rules' => 'required|greater_than[0]',
            ],
            'description' => [
                'label' => lang('Maintenance.description'),
                'rules' => 'permit_empty|min_length[3]|max_length[100]',
            ],
        ];

        if (!$this->validate($rules)) {
            foreach ($validation->getErrors() as $message) {
                echo alert('danger', "$message");
            }
            exit();
        }

        // 3. Create a new MaintenanceActivityModel instance
        $activityModel = new MaintenanceActivityModel();

        // **Initialize Variables**
        $insertStatus = false;
        $updateStatus = false;
        $message = 'No action taken';

        // 4. Insert or Update
        if ($activityId) {
            // Update the existing record
            $updateStatus = $activityModel->update($activityId, $data);
            $message = $updateStatus
                ? 'Activity updated successfully'
                : 'Failed to update activity';
        } else {
            // Insert new record
            $insertStatus = $activityModel->insert($data);
            $message = $insertStatus
                ? 'Activity saved successfully'
                : 'Failed to save activity';
        }

        // 5. Handle errors
        if (!$insertStatus && !$updateStatus) {
            return $this->response->setJSON([
                'success' => false,
                'errors' => $activityModel->errors(), // Debugging database errors
            ]);
        }

        if($insertStatus) {

        echo '<input hx-swap-oob="true" type="number" name="unit_cost" id="unit_cost" class="form-control" value="0.00">';
        echo '<textarea hx-swap-oob="true" name="description" id="description" class="form-control"></textarea>';
        }

        echo alert('primary', "$message");
    }

    /**
     * Delete the specified maintenance activity.
     *
     * @return \CodeIgniter\HTTP\RedirectResponse
     */
    public function activityDelete($id)
    {
        $model = new MaintenanceActivityModel();
        $activity = $model->find($id);

        if ($activity) {
            $model->delete($id);

            return $this->response->setBody('');
            return $this->response
                ->setStatusCode(500)
                ->setJSON(['error' => 'Failed to delete']);
        }
    }

    /**
     * 
     */
    public function rejectMaintenanceRequest($hashId) {
        $reason = $this->request->getPost('rejection_reason');
        $currentUserId = auth()->id();

        if (empty($reason)) {
            return $this->response->setJSON(['error' => 'Reason is required.'])->setStatusCode(400);
        }

        $maintenanceRequestModel = model($this->modelPrefix . 'MaintenanceRequestModel');
        $request = $maintenanceRequestModel->getMaintenanceRequestByHashId($hashId);

        if ($request) {
            // Use the method we defined in the Model earlier
            $maintenanceRequestModel->sendToRework($request->id, $reason, $currentUserId);
            
            session()->setFlashdata('warning', 'Request sent back to garage for rework.');
            
            // Return HX-Redirect to refresh the dashboard
            return $this->response->setHeader('HX-Redirect', $this->adminLink);
        }

        return $this->response->setJSON(['error' => 'Request not found.']);
    }

    /**
     * 
     */
    public function startRework($hashId) {
        $maintenanceRequestModel = model('MaintenanceRequestModel');
        $request = $maintenanceRequestModel->getMaintenanceRequestByHashId($hashId);
        
        if ($request) {
            $maintenanceRequestModel->update($request->id, [
                'status' => 'in_progress',
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            return $this->response->setHeader('HX-Redirect', $this->adminLink);
        }
    }



    /**
     * Check existing request
     */
    private function checkExistingRequest($vehicleId, $requestId = null)
    {
        $requestModel = model($this->modelPrefix . 'MaintenanceRequestModel');

        $query = $requestModel
            ->where('vehicle_id', $vehicleId)
            ->whereIn('status', ['requested', 'in_progress']);

        if ($requestId) {
            $query->where('id !=', $requestId); // Exclude the current request
        }

        return $query->get()->getRow();
    }

    /**
     * 
    */
    public function receiveVehicle($hashId)
    {
        $satisfaction = $this->request->getPost('transport_satisfaction');
        $comment      = $this->request->getPost('received_comment');
        $status      = 'received';

        $maintenanceRequestModel = model('MaintenanceRequestModel');
        $request = $maintenanceRequestModel->getMaintenanceRequestByHashId($hashId);

        if ($request) {
            $maintenanceRequestModel->update($request->id, [
                'transport_satisfaction'     => $satisfaction,
                'transport_received_comment' => $comment,
                'status'                     => MaintenanceRequestModel::STATUS_RECEIVED,
                'updated_at'                 => date('Y-m-d H:i:s'),
            ]);

            session()->setFlashdata('primary', 'Vehicle receipt acknowledged successfully.');
            return $this->response->setHeader('HX-Redirect', $this->adminLink);
        }

        return $this->response->setJSON(['error' => 'Request not found.']);
    }     


    

    /**
     * Validation for any field
     */
    public function validateField(string $fieldName): string
    {
        $maintenanceRequestModel = model(
            $this->modelPrefix . 'MaintenanceRequestModel',
        );
        $validation = \Config\Services::validation();
        $validation->setRules(
            $maintenanceRequestModel->getValidationRules([
                'only' => [$fieldName, 'id'],
            ]),
        );
        $validation->withRequest($this->request)->run();

        return $validation->getError($fieldName);
    }

    // deal with maintenance slug; geterate unique if needed; if it is supplied, do nothing
    private function updateSlug($inputSlug, $inputTitle, $inputId)
    {
        $sep = '-';
        if (is_null($inputSlug) || empty(trim($inputSlug))) {
            $maintenanceRequestModel = model(
                $this->modelPrefix . 'MaintenanceRequestModel',
            );
            $pgId = $inputId ?? 0;
            $i = 0;
            $slug = mb_url_title($inputTitle, $sep, true);
            $list = $maintenanceRequestModel
                ->asArray()
                ->select('slug')
                ->like('slug', $slug, 'after')
                ->where('id !=', $pgId)
                ->findAll();
            $flatList = $this->flattenArray($list, 'slug');
            // TODO: rewrite with text helper increment_string('file-4') function ?
            if (in_array($slug, $flatList)) {
                $i++;
                while (in_array($slug . $sep . $i, $flatList)) {
                    $i++;
                }
            }

            return $i > 0 ? $slug . $sep . $i : $slug;
        }
        return $inputSlug;
    }

    /**
     *  flatter array of objects to array of strings
     */
    private function flattenArray($array, $key)
    {
        $result = [];
        foreach ($array as $subarray) {
            $result[] = $subarray[$key];
        }
        return $result;
    }

    /**
     * Get TinyMCE script
     */
    private function getTinyMCE()
    {
        $viewMeta = service('viewMeta');
        $viewMeta->addScript([
            'src' =>
                'https://cdn.tiny.cloud/1/' .
                config('Maintenance')->tinymceApiKey .
                '/tinymce/6/tinymce.min.js',
            'referrerpolicy' => 'origin',
        ]);
        $script = view('\App\Modules\Maintenance\Views\_tinymce', [
            'locale' => $this->request->getLocale(),
            'url' => $this->adminLink . 'validateField/content',
        ]);
        $viewMeta->addRawScript($script);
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
     * Generate order number
     */
    private function generateOrderNumber()
    {
        // Example: Sequential number with prefix
        $db = \Config\Database::connect();
        $prefix = 'MR-' . date('Y') . '-';
        $lastOrder = $db
            ->table('maintenance_requests')
            ->selectMax('order_number')
            ->like('order_number', $prefix, 'after')
            ->get()
            ->getRow();

        if ($lastOrder && $lastOrder->order_number) {
            $lastNumber = intval(
                substr($lastOrder->order_number, strlen($prefix)),
            );
            $nextNumber = $lastNumber + 1;
        } else {
            $nextNumber = 1;
        }

        return $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
    }

}