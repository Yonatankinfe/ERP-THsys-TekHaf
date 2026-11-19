<?php

declare(strict_types=1);

namespace App\Modules\Tire\Controllers;

use App\Modules\Tire\Constants\TireDailyCheckPermissions;
use App\Modules\Tire\Constants\TireDailyCheckValues;
use App\Modules\Tire\Constants\TireViews;
use App\Modules\Tire\Services\TireDailyCheckService;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/** Driver Daily Check: list, create/edit, detail, submit and create-requests. */
class TireDailyCheckController extends AdminController
{
    protected $theme = 'Admin';

    private TireDailyCheckService $service;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger): void
    {
        parent::initController($request, $response, $logger);
        helper('form');
        $this->response->setHeader('X-CSRF-TOKEN', csrf_hash());
        $this->service = service('tireDailyCheckService');
    }

    public function listing()
    {
        if (! $this->canView()) {
            return $this->forbidden();
        }

        $filters = $this->request->getGet();
        $result = $this->service->listChecks($filters);

        return $this->render(TireViews::TIRE_DAILY_CHECK_LIST, [
            'records'  => $result['records'],
            'total'    => $result['total'],
            'filters'  => $filters,
            'vehicles' => $this->service->vehicleOptions(),
            'drivers'  => $this->service->driverOptions(),
            'statuses' => TireDailyCheckValues::STATUSES,
            'overallStatuses' => TireDailyCheckValues::OVERALL_STATUSES,
            'canCreate' => $this->canCreate(),
            'canEdit'   => $this->canEdit(),
        ]);
    }

    public function create()
    {
        if (! $this->canCreate()) {
            return $this->forbidden();
        }

        $vehicleId = (int) $this->request->getGet('vehicle_id');
        $grid = $this->service->formData($vehicleId > 0 ? $vehicleId : null);
        $vehicle = $grid['vehicle'] ?? null;

        return $this->render(TireViews::TIRE_DAILY_CHECK_FORM, [
            'grid'       => $grid,
            'vehicles'   => $this->service->vehicleOptions(),
            'trailers'   => $this->service->trailerOptions(),
            'drivers'    => $this->service->driverOptions(),
            'form'       => [
                'hash_id'            => null,
                'check_number'       => null,
                'vehicle_id'         => $vehicleId > 0 ? $vehicleId : null,
                'trailer_id'         => null,
                'driver_employee_id' => $grid['driver']['employee_id'] ?? null,
                'check_date'         => date('Y-m-d'),
                'odometer'           => $vehicle->current_odometer ?? null,
                'location'           => '',
                'remarks'            => '',
                'override_duplicate' => false,
                'override_reason'    => '',
                'status'             => TireDailyCheckValues::STATUS_DRAFT,
            ],
            'editing'    => false,
            'canSubmit'  => $this->canSubmit(),
        ]);
    }

    public function store()
    {
        if (! $this->canCreate()) {
            return $this->forbidden();
        }

        $input  = $this->request->getPost();
        $submit = (string) ($input['action'] ?? 'draft') === 'submit';
        if ($submit && ! $this->canSubmit()) {
            return $this->forbidden();
        }

        $result = $this->service->create(is_array($input) ? $input : [], $this->currentUserId(), $submit);
        if (! $result['success']) {
            return redirect()->back()->withInput()->with('errors', $result['errors'] ?? ['The daily check could not be saved.']);
        }

        return redirect()->to(url_to('tire-daily-check-show', $result['hash_id']))
            ->with('message', $result['message'] ?? 'Daily check saved.');
    }

    public function show(string $hashId)
    {
        if (! $this->canView()) {
            return $this->forbidden();
        }

        $header = $this->service->findByHashId($hashId);
        if ($header === null) {
            return $this->response->setStatusCode(404)->setBody('Daily check not found.');
        }

        $items = $this->service->itemsForCheck((int) $header->id);
        $requests = $this->service->requestsForCheck((int) $header->id);
        $requestsByItem = [];
        foreach ($requests as $request) {
            $requestsByItem[(int) $request->daily_check_item_id] = $request;
        }

        return $this->render(TireViews::TIRE_DAILY_CHECK_SHOW, [
            'header'   => $header,
            'items'    => $items,
            'requests' => $requests,
            'requestsByItem' => $requestsByItem,
            'audit'    => $this->service->auditTrail((int) $header->id),
            'canEdit'  => $this->canEdit() && $header->status === TireDailyCheckValues::STATUS_DRAFT,
            'canSubmit'=> $this->canSubmit() && $header->status === TireDailyCheckValues::STATUS_DRAFT,
            'canRequest' => $this->canRequest() && $header->status === TireDailyCheckValues::STATUS_SUBMITTED && (int) $header->flagged_count > 0,
        ]);
    }

    public function edit(string $hashId)
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        $header = $this->service->findByHashId($hashId);
        if ($header === null) {
            return $this->response->setStatusCode(404)->setBody('Daily check not found.');
        }
        if ($header->status !== TireDailyCheckValues::STATUS_DRAFT) {
            return redirect()->to(url_to('tire-daily-check-show', $hashId))->with('error', 'Only draft checks can be edited.');
        }

        $savedLines = $this->service->itemsForCheck((int) $header->id);
        $grid = $this->service->formData((int) $header->vehicle_id, $header, $savedLines);

        return $this->render(TireViews::TIRE_DAILY_CHECK_FORM, [
            'grid'       => $grid,
            'vehicles'   => $this->service->vehicleOptions(),
            'trailers'   => $this->service->trailerOptions(),
            'drivers'    => $this->service->driverOptions(),
            'form'       => [
                'hash_id'            => $header->hash_id,
                'check_number'       => $header->check_number,
                'vehicle_id'         => (int) $header->vehicle_id,
                'trailer_id'         => $header->trailer_id === null ? null : (int) $header->trailer_id,
                'driver_employee_id' => $header->driver_employee_id === null ? null : (int) $header->driver_employee_id,
                'check_date'         => $header->check_date,
                'odometer'           => $header->odometer,
                'location'           => $header->location,
                'remarks'            => $header->remarks,
                'override_duplicate' => (int) $header->override_duplicate === 1,
                'override_reason'    => $header->override_reason,
                'status'             => $header->status,
            ],
            'editing'    => true,
            'canSubmit'  => $this->canSubmit(),
        ]);
    }

    public function update(string $hashId)
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        $input  = $this->request->getPost();
        $submit = (string) ($input['action'] ?? 'draft') === 'submit';
        if ($submit && ! $this->canSubmit()) {
            return $this->forbidden();
        }

        $result = $this->service->update($hashId, is_array($input) ? $input : [], $this->currentUserId(), $submit);
        if (! $result['success']) {
            return redirect()->back()->withInput()->with('errors', $result['errors'] ?? ['The daily check could not be saved.']);
        }

        return redirect()->to(url_to('tire-daily-check-show', $hashId))
            ->with('message', $result['message'] ?? 'Daily check saved.');
    }

    public function submitCheck(string $hashId)
    {
        if (! $this->canSubmit()) {
            return $this->forbidden();
        }

        $result = $this->service->submit($hashId, $this->currentUserId(), [
            'override_duplicate' => $this->request->getPost('override_duplicate'),
            'override_reason'    => $this->request->getPost('override_reason'),
        ]);
        if (! $result['success']) {
            return redirect()->to(url_to('tire-daily-check-show', $hashId))
                ->with('errors', $result['errors'] ?? ['The daily check could not be submitted.']);
        }

        return redirect()->to(url_to('tire-daily-check-show', $hashId))->with('message', 'Daily check submitted.');
    }

    public function createRequests(string $hashId)
    {
        if (! $this->canRequest()) {
            return $this->forbidden();
        }

        $lineIds = $this->request->getPost('line_ids');
        $lineIds = is_array($lineIds) ? array_map('intval', $lineIds) : [];
        $all = (string) $this->request->getPost('all') === '1';

        $result = $this->service->createRequests($hashId, $lineIds, $all, $this->currentUserId());
        $redirect = redirect()->to(url_to('tire-daily-check-show', $hashId));

        if (! $result['success']) {
            return $redirect->with('errors', $result['errors'] ?? ['The tire request could not be created.']);
        }

        $message = sprintf('%d tire request(s) created.', (int) ($result['created'] ?? 0));
        if (! empty($result['errors'])) {
            return $redirect->with('message', $message)->with('errors', $result['errors']);
        }

        return $redirect->with('message', $message);
    }

    /** GET api/vehicles/{id}/daily-check-grid */
    public function grid(int $vehicleId)
    {
        if (! ($this->canView() || $this->canCreate() || $this->canEdit())) {
            return $this->response->setStatusCode(403)->setJSON(['error' => lang('Bonfire.notAuthorized')]);
        }

        $grid = $this->service->gridForVehicle($vehicleId);
        if (isset($grid['error'])) {
            return $this->response->setStatusCode(422)->setJSON([
                'error'  => $grid['error'],
                'policy' => $this->service->policy(),
            ]);
        }

        return $this->response->setJSON([
            'vehicle'    => [
                'id'               => (int) $grid['vehicle']->id,
                'hash_id'          => $grid['vehicle']->hash_id,
                'plate_number'     => $grid['vehicle']->plate_number,
                'brand'            => $grid['vehicle']->brand,
                'model'            => $grid['vehicle']->model,
                'vehicle_type'     => $grid['vehicle']->vehicle_type,
                'current_odometer' => $grid['vehicle']->current_odometer,
            ],
            'asset_type' => $grid['asset_type'],
            'driver'     => $grid['driver'],
            'policy'     => $grid['policy'],
            'lines'      => $grid['lines'],
        ]);
    }

    private function canView(): bool
    {
        $user = auth()->user();

        return $user !== null && (
            $user->can(TireDailyCheckPermissions::VIEW)
            || $user->can(TireDailyCheckPermissions::CREATE)
            || $user->can(TireDailyCheckPermissions::EDIT)
            || $user->can(TireDailyCheckPermissions::SUBMIT)
            || $user->can(TireDailyCheckPermissions::REQUEST)
        );
    }

    private function canCreate(): bool { return auth()->user()?->can(TireDailyCheckPermissions::CREATE) ?? false; }
    private function canEdit(): bool { return auth()->user()?->can(TireDailyCheckPermissions::EDIT) ?? false; }
    private function canSubmit(): bool { return auth()->user()?->can(TireDailyCheckPermissions::SUBMIT) ?? false; }
    private function canRequest(): bool { return auth()->user()?->can(TireDailyCheckPermissions::REQUEST) ?? false; }

    private function currentUserId(): ?int
    {
        $id = auth()->id();

        return $id === null ? null : (int) $id;
    }

    private function forbidden(): ResponseInterface
    {
        $message = lang('Bonfire.notAuthorized');
        session()->setFlashdata('error', $message);

        return redirect()->to(ADMIN_AREA)->with('error', $message);
    }
}
