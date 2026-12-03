<?php

declare(strict_types=1);

namespace App\Modules\Tire\Controllers;

use App\Modules\Tire\Constants\TireAssignmentPermissions;
use App\Modules\Tire\Constants\TireMasterPermissions;
use App\Modules\Tire\Constants\TireViews;
use App\Modules\Tire\Constants\TireRequestPermissions;
use App\Modules\Tire\Services\TireAccessService;
use App\Modules\Tire\Services\TireAssignmentService;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/** Tire assignment, fleet card, and tire activity screens. */
class TireAssignmentController extends AdminController
{
    protected $theme = 'Admin';

    private TireAssignmentService $assignmentService;
    private TireAccessService $portalAccess;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger): void
    {
        parent::initController($request, $response, $logger);
        helper('form');
        $this->response->setHeader('X-CSRF-TOKEN', csrf_hash());
        $this->assignmentService = service('tireAssignmentService');
        $this->portalAccess = new TireAccessService();
    }

    public function listing()
    {
        if (! $this->canViewAssignments()) return $this->forbidden();
        $filters = $this->request->getGet();

        $viewData = [
            'records' => [],
            'total' => 0,
            'filters' => $filters,
            'vehicles' => $this->assignmentService->vehicleOptions(),
            'positions' => $this->assignmentService->activePositionOptions(),
            'employees' => $this->assignmentService->assignmentEmployeeOptions(),
            'canAssign' => $this->canAssign(),
            'canRemove' => $this->canRemove(),
            'canViewVehicleCard' => auth()->user()?->can(TireAssignmentPermissions::VEHICLE_CARD_VIEW) ?? false,
        ];

        return $this->render(TireViews::TIRE_ASSIGNMENT_LIST, $viewData);
    }

    /** Return filtered Tire Assignment rows for the list DataTable. */
    public function listData()
    {
        if (! $this->canViewAssignments()) {
            return $this->response->setJSON(['data' => [], 'total' => 0])->setStatusCode(403);
        }

        $result = $this->assignmentService->listAssignments($this->request->getGet());
        $activeRecords = array_values(array_filter($result['records'], static fn (object $record): bool => $record->status === 'ACTIVE'));
        $activeVehicleIds = array_unique(array_filter(array_map(static fn (object $record): int => (int) ($record->vehicle_id ?? 0), $activeRecords), static fn (int $vehicleId): bool => $vehicleId > 0));
        $rows = array_map(static function (object $record): array {
            $hashId = (string) ($record->hash_id ?? '');
            $vehicleHashId = (string) ($record->vehicle_hash_id ?? '');

            return [
                'hashId' => $hashId,
                'assignmentNumber' => (string) ($record->assignment_number ?: 'TA-' . $record->id),
                'assetType' => (string) ($record->asset_type ?? ''),
                'serialNo' => (string) ($record->serial_no ?? ''),
                'brandName' => (string) ($record->brand_name ?? ''),
                'tireSize' => (string) ($record->tire_size ?? ''),
                'plyRating' => (string) ($record->ply_rating ?? ''),
                'plateNumber' => (string) ($record->plate_number ?? ''),
                'vehicleBrand' => (string) ($record->vehicle_brand ?? ''),
                'vehicleModel' => (string) ($record->vehicle_model ?? ''),
                'positionCode' => (string) ($record->position_code ?? ''),
                'axleType' => (string) ($record->axle_type ?? ''),
                'side' => (string) ($record->side ?? ''),
                'employeeName' => (string) ($record->responsible_employee_name ?? ''),
                'employeeCode' => (string) ($record->responsible_employee_code ?? ''),
                'installedDate' => (string) ($record->installed_date ?? ''),
                'installedOdometer' => $record->installed_odometer ?? null,
                'removedDate' => (string) ($record->removed_date ?? ''),
                'removedOdometer' => $record->removed_odometer ?? null,
                'segmentKm' => $record->active_segment_km ?? $record->segment_km ?? null,
                'assignedByName' => (string) ($record->assigned_by_name ?? ''),
                'removedByName' => (string) ($record->removed_by_name ?? ''),
                'status' => (string) ($record->status ?? ''),
                'showUrl' => url_to('tire-assignment-show', $hashId),
                'quickViewUrl' => url_to('tire-assignment-quick-view', $hashId),
                'removeUrl' => url_to('tire-assignment-remove-modal', $hashId),
                'vehicleCardUrl' => $vehicleHashId !== '' ? url_to('tire-vehicle-card-show', $vehicleHashId) : null,
            ];
        }, $result['records']);

        return $this->response
            ->setHeader('Cache-Control', 'no-store')
            ->setJSON([
                'data' => $rows,
                'total' => (int) $result['total'],
                'activeCount' => count($activeRecords),
                'closedCount' => (int) $result['total'] - count($activeRecords),
                'activeVehicleCount' => count($activeVehicleIds),
                'canRemove' => $this->canRemove(),
                'canViewVehicleCard' => auth()->user()?->can(TireAssignmentPermissions::VEHICLE_CARD_VIEW) ?? false,
            ]);
    }

    public function assignModal()
    {
        if (! $this->canAssign()) return $this->forbidden();
        $selectedVehicleId = (int) $this->request->getGet('vehicle_id');
        $driverResolution = $selectedVehicleId > 0 ? $this->assignmentService->resolveDriverForVehicle($selectedVehicleId) : null;

        return $this->render(TireViews::TIRE_ASSIGNMENT_MODAL, [
            'tires' => $this->assignmentService->availableTires(),
            'vehicles' => $this->assignmentService->vehicleOptions(),
            'selectedTireId' => (string) $this->request->getGet('tire_id'),
            'selectedVehicleId' => (string) $selectedVehicleId,
            'selectedPositionId' => (string) $this->request->getGet('position_id'),
            'positions' => $this->assignmentService->assignmentPositionOptions($selectedVehicleId),
            'driverResolution' => $driverResolution,
            'employees' => $this->assignmentService->searchAssignableEmployees('', 'transport'),
            'canOverrideDriver' => auth()->user()?->can(TireAssignmentPermissions::OVERRIDE_DRIVER) ?? false,
            'assignedDriverUrl' => url_to('tire-assigned-driver', 0),
            'employeeSearchUrl' => url_to('tire-employee-search'),
            'returnUrl' => (string) ($this->request->getGet('return') ?: url_to('tire-assignment-list')),
        ]);
    }

    public function store()
    {
        if (! $this->canAssign()) return $this->forbidden();
        $input = $this->request->getPost();
        $result = $this->assignmentService->assignTire(
            is_array($input) ? $input : [],
            $this->currentUserId(),
            allowUnassignedDriver: true
        );
        if (! $result['success']) return $this->failure($result);

        $redirectUrl = (string) ($input['return_url'] ?? url_to('tire-assignment-list'));
        if (! $this->isSafeLocalUrl($redirectUrl)) $redirectUrl = url_to('tire-assignment-list');
        $message = lang('Tire.assignmentSaved');
        if ($this->isHtmxRequest()) {
            session()->setFlashdata('message', $message);
            return $this->response->setHeader('HX-Redirect', $redirectUrl)->setBody('');
        }

        return redirect()->to($redirectUrl)->with('message', $message);
    }

    public function show(string $hashId)
    {
        if (! $this->canViewAssignments()) return $this->forbidden();
        $assignment = $this->assignmentService->assignmentByHashId($hashId);
        if ($assignment === null) return $this->response->setStatusCode(404)->setBody('Tire assignment not found.');

        return $this->render(TireViews::TIRE_ASSIGNMENT_SHOW, [
            'assignment' => $assignment,
            'canRemove' => $this->canRemove() && $assignment->status === 'ACTIVE',
            'canReassign' => $this->canReassign() && $assignment->status === 'ACTIVE',
            'canChangeDriver' => $this->canChangeDriver() && $assignment->status === 'ACTIVE',
            'canViewTire' => auth()->user()?->can(TireMasterPermissions::VIEW) ?? false,
            'canViewVehicleCard' => auth()->user()?->can(TireAssignmentPermissions::VEHICLE_CARD_VIEW) ?? false,
        ]);
    }

    public function quickView(string $hashId)
    {
        if (! $this->canViewAssignments() && ! $this->canViewVehicleCard()) return $this->forbidden();
        $assignment = $this->assignmentService->assignmentByHashId($hashId);
        if ($assignment === null) return $this->response->setStatusCode(404)->setBody('Tire assignment not found.');

        return $this->render(TireViews::TIRE_ASSIGNMENT_QUICK_VIEW, [
            'assignment' => $assignment,
            'canViewAssignment' => $this->canViewAssignments(),
            'canViewTire' => auth()->user()?->can(TireMasterPermissions::VIEW) ?? false,
            'canViewVehicleCard' => auth()->user()?->can(TireAssignmentPermissions::VEHICLE_CARD_VIEW) ?? false,
        ]);
    }

    public function removeModal(string $hashId)
    {
        if (! $this->canRemove()) return $this->forbidden();
        $assignment = $this->assignmentService->assignmentByHashId($hashId);
        if ($assignment === null || $assignment->status !== 'ACTIVE') return $this->response->setStatusCode(404)->setBody('Active tire assignment not found.');

        return $this->render(TireViews::TIRE_ASSIGNMENT_REMOVE_MODAL, ['assignment' => $assignment, 'reassign' => false]);
    }

    public function remove(string $hashId)
    {
        if (! $this->canRemove()) return $this->forbidden();
        $result = $this->assignmentService->removeTire($hashId, $this->request->getPost(), $this->currentUserId());
        if (! $result['success']) return $this->failure($result);

        $assignment = $this->assignmentService->assignmentByHashId($hashId);
        $redirectUrl = $assignment !== null && ! empty($assignment->tire_hash_id)
            ? url_to('tire-master-show', $assignment->tire_hash_id)
            : url_to('tire-assignment-list');
        session()->setFlashdata('message', lang('Tire.assignmentRemoved'));
        if ($this->isHtmxRequest()) return $this->response->setHeader('HX-Redirect', $redirectUrl)->setBody('');

        return redirect()->to($redirectUrl)->with('message', lang('Tire.assignmentRemoved'));
    }

    public function reassignModal(string $hashId)
    {
        if (! $this->canReassign()) return $this->forbidden();
        $assignment = $this->assignmentService->assignmentByHashId($hashId);
        if ($assignment === null || $assignment->status !== 'ACTIVE') return $this->response->setStatusCode(404)->setBody('Active tire assignment not found.');

        return $this->render(TireViews::TIRE_ASSIGNMENT_REMOVE_MODAL, [
            'assignment' => $assignment,
            'reassign' => true,
            'vehicles' => $this->assignmentService->vehicleOptions(),
            'positions' => $this->assignmentService->positionsForVehicle(0),
            'tires' => [],
            'employeeSearchUrl' => url_to('tire-employee-search'),
        ]);
    }

    public function reassign(string $hashId)
    {
        if (! $this->canReassign()) return $this->forbidden();
        $result = $this->assignmentService->reassignTire($hashId, $this->request->getPost(), $this->currentUserId());
        if (! $result['success']) return $this->failure($result);
        session()->setFlashdata('message', lang('Tire.assignmentReassigned'));
        $redirectUrl = ! empty($result['hash_id'])
            ? url_to('tire-assignment-show', $result['hash_id'])
            : url_to('tire-master-list');
        if ($this->isHtmxRequest()) return $this->response->setHeader('HX-Redirect', $redirectUrl)->setBody('');

        return redirect()->to($redirectUrl)->with('message', lang('Tire.assignmentReassigned'));
    }

    public function vehicleCard()
    {
        $userId = (int) ($this->currentUserId() ?? 0);
        $portalAccess = $this->portalAccess->canAccessTireModule($userId);
        if (! $portalAccess && (auth()->user()?->can(TireRequestPermissions::VEHICLE_CARD_VIEW) ?? false)) return $this->ownVehicleDenied();
        if (! $this->canViewVehicleCard() && ! $portalAccess) return $this->forbidden();
        $isSelfService = $portalAccess && ! $this->portalAccess->canViewAll($userId);
        $vehicles = $isSelfService ? $this->portalAccess->getMyVehicles($userId) : $this->assignmentService->vehicleOptions();
        $vehicleHash = trim((string) $this->request->getGet('vehicle'));
        if ($vehicleHash === '' && $isSelfService && count($vehicles) === 1) $vehicleHash = (string) $vehicles[0]->hash_id;
        $vehicle = $vehicleHash === '' ? null : $this->assignmentService->vehicleByHashId($vehicleHash);
        if ($vehicle !== null && $isSelfService && ! $this->portalAccess->canSelectVehicle($userId, (int) $vehicle->id)) return $this->ownVehicleDenied();
        $card = $vehicle === null ? null : $this->assignmentService->vehicleCard((int) $vehicle->id);

        return $this->render(TireViews::TIRE_VEHICLE_CARD, [
            'vehicles' => $vehicles,
            'card' => $card,
            'canAssign' => $this->canAssign(),
            'canRemove' => $this->canRemove(),
            'canReassign' => $this->canReassign(),
            'canUpdateOdometer' => $this->canAssign() || $this->canRemove(),
            'canViewTires' => $portalAccess || (auth()->user()?->can(TireMasterPermissions::VIEW) ?? false),
            'canViewAssignments' => $this->canViewAssignments(),
        ]);
    }

    public function vehicleCardQuickView(string $hashId)
    {
        $userId = (int) ($this->currentUserId() ?? 0);
        $portalAccess = $this->portalAccess->canAccessTireModule($userId);
        if (! $portalAccess && (auth()->user()?->can(TireRequestPermissions::VEHICLE_CARD_VIEW) ?? false)) return $this->ownVehicleDenied();
        if (! $this->canViewVehicleCard() && ! $portalAccess) return $this->forbidden();
        $vehicle = $this->assignmentService->vehicleByHashId($hashId);
        if ($vehicle === null) return $this->response->setStatusCode(404)->setBody('Vehicle not found.');
        if ($portalAccess && ! $this->portalAccess->canViewAll($userId) && ! $this->portalAccess->canSelectVehicle($userId, (int) $vehicle->id)) return $this->ownVehicleDenied();
        $card = $this->assignmentService->vehicleCard((int) $vehicle->id);
        if ($card === null) return $this->response->setStatusCode(404)->setBody('Vehicle tire card not found.');

        return $this->render(TireViews::TIRE_VEHICLE_CARD_QUICK_VIEW, [
            'card' => $card,
            'canAssign' => false,
            'canRemove' => false,
            'canReassign' => false,
            'canViewTires' => $portalAccess || (auth()->user()?->can(TireMasterPermissions::VIEW) ?? false),
            'canViewAssignments' => $this->canViewAssignments(),
        ]);
    }

    public function vehicleCardByHash(string $hashId)
    {
        $userId = (int) ($this->currentUserId() ?? 0);
        $portalAccess = $this->portalAccess->canAccessTireModule($userId);
        if (! $portalAccess && (auth()->user()?->can(TireRequestPermissions::VEHICLE_CARD_VIEW) ?? false)) return $this->ownVehicleDenied();
        if (! $this->canViewVehicleCard() && ! $portalAccess) return $this->forbidden();
        $vehicle = $this->assignmentService->vehicleByHashId($hashId);
        if ($vehicle === null) return $this->response->setStatusCode(404)->setBody('Vehicle not found.');
        if ($portalAccess && ! $this->portalAccess->canViewAll($userId) && ! $this->portalAccess->canSelectVehicle($userId, (int) $vehicle->id)) return $this->ownVehicleDenied();

        return redirect()->to(url_to('tire-vehicle-card') . '?vehicle=' . rawurlencode($hashId));
    }

    public function updateOdometer(string $hashId)
    {
        // Changing an odometer moves every mounted tire's segment km, so view-only users must not do it.
        if (! $this->canViewVehicleCard() || ! ($this->canAssign() || $this->canRemove())) return $this->forbidden();
        $vehicle = $this->assignmentService->vehicleByHashId($hashId);
        if ($vehicle === null) return $this->response->setStatusCode(404)->setBody('Vehicle not found.');
        $result = $this->assignmentService->updateVehicleCurrentOdometer((int) $vehicle->id, $this->request->getPost('current_odometer'), $this->currentUserId());
        if (! $result['success']) return $this->failure($result);

        return redirect()->to(url_to('tire-vehicle-card') . '?vehicle=' . rawurlencode($hashId))->with('message', lang('Tire.vehicleOdometerSaved'));
    }

    public function vehiclePositions(int $vehicleId)
    {
        $userId = (int) ($this->currentUserId() ?? 0);
        $portalAccess = $this->portalAccess->canAccessTireModule($userId);
        if (! $this->canViewAssignments() && ! $this->canViewVehicleCard() && ! $portalAccess) return $this->jsonForbidden();
        if ($portalAccess && ! $this->portalAccess->canViewAll($userId) && ! $this->portalAccess->canSelectVehicle($userId, $vehicleId)) return $this->jsonForbidden();
        $positions = array_map(static fn (object $position): array => [
            'id' => (int) $position->id,
            'code' => (string) $position->position_code,
            'asset' => (string) $position->asset_type,
            'axle' => (string) $position->axle_type,
            'occupied' => (bool) $position->is_occupied,
            'serial' => $position->tire_serial_no,
        ], $this->assignmentService->positionsForVehicle($vehicleId));

        return $this->response->setJSON(['positions' => $positions]);
    }

    public function assignmentPositions(int $vehicleId)
    {
        if (! $this->canAssign()) return $this->jsonForbidden();
        $positions = array_map(static fn (object $position): array => [
            'id' => (int) $position->id,
            'code' => (string) $position->position_code,
            'asset' => (string) $position->asset_type,
            'axle' => (string) $position->axle_type,
            'occupied' => (bool) $position->is_occupied,
            'serial' => $position->tire_serial_no,
            'compatible' => (bool) $position->is_compatible,
            'active' => (bool) $position->is_active,
        ], $this->assignmentService->assignmentPositionOptions($vehicleId));

        return $this->response->setJSON(['positions' => $positions]);
    }

    /** GET tires/api/assignable?q= — tires that can still be mounted (searchable). */
    public function assignableTires()
    {
        if (! $this->canAssign() && ! $this->canReassign()) return $this->jsonForbidden();
        $tires = $this->assignmentService->availableTires((string) $this->request->getGet('q'), 30);

        return $this->response->setJSON(['tires' => array_map(static fn (object $tire): array => [
            'id' => (int) $tire->id,
            'serial' => (string) $tire->serial_no,
            'brand' => (string) ($tire->brand_name ?? ''),
            'size' => (string) ($tire->tire_size ?? ''),
            'ply' => (string) ($tire->ply_rating ?? ''),
            'pattern' => (string) ($tire->pattern ?? ''),
            'condition' => (string) $tire->condition_status,
            'long_stored' => (int) $tire->long_storage_flag === 1,
        ], $tires)]);
    }

    /** GET tires/api/assignment-validate — same rules as assign, nothing is written. */
    public function validateAssignment()
    {
        if (! $this->canAssign() && ! $this->canReassign()) return $this->jsonForbidden();

        return $this->response->setJSON($this->assignmentService->previewAssignment($this->request->getGet()));
    }

    /** GET tires/{hash}/assignments — JSON history for integrations and lazy tabs. */
    public function tireAssignments(string $hashId)
    {
        if (! $this->canViewAssignments()) return $this->jsonForbidden();
        $tire = $this->assignmentService->tireByHashId($hashId);
        if ($tire === null) return $this->response->setStatusCode(404)->setJSON(['errors' => ['Tire not found.']]);

        return $this->response->setJSON(['tire' => ['hash_id' => $tire->hash_id, 'serial_no' => $tire->serial_no], 'assignments' => $this->assignmentService->assignmentHistory((int) $tire->id)]);
    }

    /** GET tires/{hash}/activity — JSON activity timeline for the given tire. */
    public function tireActivity(string $hashId)
    {
        if (! auth()->user()?->can(TireAssignmentPermissions::ACTIVITY_VIEW)) return $this->jsonForbidden();
        $tire = $this->assignmentService->tireByHashId($hashId);
        if ($tire === null) return $this->response->setStatusCode(404)->setJSON(['errors' => ['Tire not found.']]);

        return $this->response->setJSON(['tire' => ['hash_id' => $tire->hash_id, 'serial_no' => $tire->serial_no], 'activity' => $this->assignmentService->activityLogs(['tire_id' => (int) $tire->id])]);
    }

    /** JSON vehicle-to-driver resolution for assignment forms. */
    public function assignedDriver(int $vehicleId)
    {
        if (! $this->canAssign() && ! $this->canChangeDriver()) return $this->jsonForbidden();
        if ($vehicleId < 1) return $this->response->setJSON(['source' => 'MANUAL', 'selected' => null, 'employees' => []]);

        return $this->response->setJSON($this->assignmentService->resolveDriverForVehicle($vehicleId));
    }

    /** Search active employees; department=all is restricted by the service permission check. */
    public function employeeSearch()
    {
        if ((string) $this->request->getGet('scope') === 'reassign') {
            if (! $this->canReassign()) return $this->jsonForbidden();
            return $this->response->setJSON([
                'employees' => $this->assignmentService->searchReassignmentEmployees((string) $this->request->getGet('q')),
            ]);
        }
        if (! $this->canAssign() && ! $this->canChangeDriver() && ! $this->canReassign()) return $this->jsonForbidden();
        $employees = $this->assignmentService->searchAssignableEmployees(
            (string) $this->request->getGet('q'),
            (string) ($this->request->getGet('department') ?? 'transport'),
            (int) ($this->request->getGet('vehicle_id') ?? 0) ?: null
        );

        return $this->response->setJSON(['employees' => $employees]);
    }

    public function changeDriverModal(string $hashId)
    {
        if (! $this->canChangeDriver()) return $this->forbidden();
        $assignment = $this->assignmentService->assignmentByHashId($hashId);
        if ($assignment === null || $assignment->status !== 'ACTIVE') return $this->response->setStatusCode(404)->setBody('Active tire assignment not found.');
        $canOverrideDriver = auth()->user()?->can(TireAssignmentPermissions::OVERRIDE_DRIVER) ?? false;
        $assignedEmployees = $assignment->vehicle_id === null
            ? []
            : $this->assignmentService->resolveDriverForVehicle((int) $assignment->vehicle_id)['employees'];
        $employees = $canOverrideDriver
            ? $this->assignmentService->searchAssignableEmployees('', 'all')
            : ($assignment->vehicle_id === null
                ? $this->assignmentService->searchAssignableEmployees('', 'transport')
                : $assignedEmployees);

        return $this->render('App\\Modules\\Tire\\Views\\tire_assignment\\_change_driver_modal', [
            'assignment' => $assignment,
            'employees' => $employees,
            'assignedEmployeeIds' => array_values(array_map(static fn (array $employee): int => (int) ($employee['id'] ?? $employee['employee_id'] ?? 0), $assignedEmployees)),
            'canOverrideDriver' => $canOverrideDriver,
            'employeeSearchUrl' => url_to('tire-employee-search'),
            'changeDriverUrl' => url_to('tire-assignment-change-driver', $hashId),
        ]);
    }

    public function changeDriver(string $hashId)
    {
        if (! $this->canChangeDriver()) return $this->forbidden();
        $assignment = $this->assignmentService->assignmentByHashId($hashId);
        if ($assignment === null || $assignment->status !== 'ACTIVE') return $this->response->setStatusCode(404)->setBody('Active tire assignment not found.');
        $result = $this->assignmentService->changeAssignmentDriver(
            (int) $assignment->id,
            (int) $this->request->getPost('employee_id'),
            (string) $this->request->getPost('handover_reason')
        );
        if (! $result['success']) return $this->failure($result);

        $redirectUrl = url_to('tire-assignment-show', $hashId);
        if ($this->isHtmxRequest()) return $this->response->setHeader('HX-Redirect', $redirectUrl)->setBody('');

        return redirect()->to($redirectUrl)->with('message', 'Responsible employee updated.');
    }

    public function activity()
    {
        if (! (auth()->user()?->can(TireAssignmentPermissions::ACTIVITY_VIEW) ?? false)) return $this->forbidden();

        return $this->render(TireViews::TIRE_ACTIVITY_LIST, [
            'records' => $this->assignmentService->activityLogs($this->request->getGet()),
            'filters' => $this->request->getGet(),
        ]);
    }

    private function canViewAssignments(): bool
    {
        $user = auth()->user();

        return $user !== null && (
            $user->can(TireAssignmentPermissions::VIEW)
            || $user->can(TireAssignmentPermissions::CREATE)
            || $user->can(TireAssignmentPermissions::REMOVE)
            || $user->can(TireAssignmentPermissions::REASSIGN)
        );
    }
    private function canAssign(): bool { return auth()->user()?->can(TireAssignmentPermissions::CREATE) ?? false; }
    private function canRemove(): bool { return auth()->user()?->can(TireAssignmentPermissions::REMOVE) ?? false; }
    private function canReassign(): bool { return auth()->user()?->can(TireAssignmentPermissions::REASSIGN) ?? false; }
    private function canChangeDriver(): bool { return auth()->user()?->can(TireAssignmentPermissions::CHANGE_DRIVER) ?? false; }
    private function canViewVehicleCard(): bool { return auth()->user()?->can(TireAssignmentPermissions::VEHICLE_CARD_VIEW) ?? false; }
    private function currentUserId(): ?int { $id = auth()->id(); return $id === null ? null : (int) $id; }
    private function isHtmxRequest(): bool { return strtolower($this->request->getHeaderLine('HX-Request')) === 'true'; }

    private function isSafeLocalUrl(string $url): bool
    {
        return str_starts_with($url, site_url(ADMIN_AREA)) || str_starts_with($url, '/' . ADMIN_AREA);
    }

    private function failure(array $result)
    {
        $messages = array_values(array_filter(array_map(static fn ($message): string => trim((string) $message), (array) ($result['errors'] ?? ['The request could not be completed.']))));
        // data-requires-ack tells the modal to reveal its "confirm axle mismatch" checkbox.
        $marker = ! empty($result['requires_ack']) ? '<span data-requires-ack hidden></span>' : '';
        if ($this->isHtmxRequest()) return $this->response->setStatusCode(422)->setBody(inline_alert('danger', esc(implode(' ', $messages))) . $marker);

        return redirect()->back()->withInput()->with('errors', $messages);
    }

    private function jsonForbidden(): ResponseInterface
    {
        return $this->response->setStatusCode(403)->setJSON(['errors' => [lang('Bonfire.notAuthorized')]]);
    }

    private function forbidden(): ResponseInterface
    {
        $message = lang('Bonfire.notAuthorized');
        if ($this->isHtmxRequest()) {
            session()->setFlashdata('error', $message);

            return $this->response->setHeader('HX-Redirect', site_url(ADMIN_AREA))->setStatusCode(200);
        }

        return redirect()->to(ADMIN_AREA)->with('error', $message);
    }

    private function ownVehicleDenied(): ResponseInterface
    {
        return $this->forbidden();
    }
}
