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
use App\Modules\Maintenance\Entities\MaintenanceRequest;
use App\Modules\Vehicles\Models\VehiclesModel;
use Bonfire\Users\Models\UserModel;

class MaintenanceRequestController extends AdminController
{
    protected $maintenanceRequestFilter;
    protected $maintenanceRequestModel;
    protected $adminLink;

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
    }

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
        $requests = $maintenanceRequestModel->findAll();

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
     * Display the Edit form for a single maintenance.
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

        $maintenanceRequestModel = model(
            $this->modelPrefix . 'MaintenanceRequestModel',
        );

        $userModel = new UserModel();
        $vehiclesModel = new VehiclesModel();

        helper('form');

        $maintenanceRequestModel = model(
            $this->modelPrefix . 'MaintenanceRequestModel',
        );
        $request = $maintenanceRequestModel->where('hash_id', $hashId)->first();

        $mechanic = $userModel->find($request->assigned_mechanic);
        $vehicle = $vehiclesModel->find($request->vehicle_id);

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

        helper('form');
        return $this->render($this->viewPrefix . 'show', [
            'request' => $request,
            'vehicle' => $vehicle,
            'mechanic' => $mechanic,
            'adminLink' => $this->adminLink,
        ]);
    }

    /**
     * Display the "new maintenance" form.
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
        $vehicles = $vehiclesModel->orderBy('vehicle_type', 'asc')->findAll();

        $orderNumber = $this->generateOrderNumber();

        return $this->render($this->viewPrefix . 'form', [
            'request' => $request,
            'orderNumber' => $orderNumber,
            'vehicles' => $vehicles,
            'adminLink' => $this->adminLink,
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
            $db->transRollback(); // Rollback transaction on failure
            //log_message('error', 'Maintenance Request Save Error: ' . $e->getMessage());
            //return redirect()->to($currentUrl)->with('error', 'An error occurred while saving the maintenance request.');
            session()->setFlashdata(
                'error',
                'No changes were made. Nothing was saved.',
            );
            return $this->response
                ->setHeader('HX-Redirect', $this->adminLink . 'edit/' . $hashId)
                ->setStatusCode(200);
        }
    }

    /**
     * Delete the specified user.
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
     * Deletes multiple maintenanceRequests from the database.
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

    private function flattenArray($array, $key)
    {
        $result = [];
        foreach ($array as $subarray) {
            $result[] = $subarray[$key];
        }
        return $result;
    }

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

    // Generate unique hash id
    public function generateUniqueHashId()
    {
        // Generate 16 random bytes of binary data
        $randomBytes = random_bytes(9);

        // Convert the binary data to a hexadecimal string
        $hashId = bin2hex($randomBytes);

        return $hashId;
    }

    // Generate unique order number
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

    // Check existing request by vehicle id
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
}
