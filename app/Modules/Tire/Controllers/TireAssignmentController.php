<?php

declare(strict_types=1);

namespace App\Modules\Tire\Controllers;

use App\Modules\Tire\Constants\TireAssignmentPermissions;
use App\Modules\Tire\Constants\TireViews;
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

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger): void
    {
        parent::initController($request, $response, $logger);
        helper('form');
        $this->response->setHeader('X-CSRF-TOKEN', csrf_hash());
        $this->assignmentService = service('tireAssignmentService');
    }

    public function listing()
    {
        if (! $this->canViewAssignments()) return $this->forbidden();
        $filters = $this->request->getGet();
        $result = $this->assignmentService->listAssignments($filters);

        $viewData = [
            'records' => $result['records'],
            'total' => $result['total'],
            'filters' => $filters,
            'vehicles' => $this->assignmentService->vehicleOptions(),
            'positions' => $this->assignmentService->activePositionOptions(),
            'canAssign' => $this->canAssign(),
            'canRemove' => $this->canRemove(),
            'canViewTires' => auth()->user()?->can('tiremaster.view') ?? false,
            'canViewVehicleCard' => auth()->user()?->can(TireAssignmentPermissions::VEHICLE_CARD_VIEW) ?? false,
        ];

        if ($this->request->isAJAX()) {
            return $this->response
                ->setContentType('text/html')
                ->setHeader('Cache-Control', 'no-store')
                ->setBody(view(TireViews::TIRE_ASSIGNMENT_RESULTS, $viewData));
        }

        return $this->render(TireViews::TIRE_ASSIGNMENT_LIST, $viewData);
    }

    public function assignModal()
    {
        if (! $this->canAssign()) return $this->forbidden();

        return $this->render(TireViews::TIRE_ASSIGNMENT_MODAL, [
            'tires' => $this->assignmentService->availableTires(),
            'vehicles' => $this->assignmentService->vehicleOptions(),
            'selectedTireId' => (string) $this->request->getGet('tire_id'),
            'selectedVehicleId' => (string) $this->request->getGet('vehicle_id'),
            'selectedPositionId' => (string) $this->request->getGet('position_id'),
            'positions' => $this->assignmentService->positionsForVehicle((int) $this->request->getGet('vehicle_id')),
            'returnUrl' => (string) ($this->request->getGet('return') ?: url_to('tire-assignment-list')),
        ]);
    }

    public function store()
    {
        if (! $this->canAssign()) return $this->forbidden();
        $input = $this->request->getPost();
        $result = $this->assignmentService->assignTire(is_array($input) ? $input : [], $this->currentUserId());
        if (! $result['success']) return $this->failure($result);

        $redirectUrl = (string) ($input['return_url'] ?? url_to('tire-assignment-list'));
        if (! $this->isSafeLocalUrl($redirectUrl)) $redirectUrl = url_to('tire-assignment-list');
        session()->setFlashdata('message', lang('Tire.assignmentSaved'));
        if ($this->isHtmxRequest()) return $this->response->setHeader('HX-Redirect', $redirectUrl)->setBody('');

        return redirect()->to($redirectUrl)->with('message', lang('Tire.assignmentSaved'));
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
            'canViewTire' => auth()->user()?->can('tiremaster.view') ?? false,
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
            'canViewTire' => auth()->user()?->can('tiremaster.view') ?? false,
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
        if (! $this->canViewVehicleCard()) return $this->forbidden();
        $vehicleHash = trim((string) $this->request->getGet('vehicle'));
        $vehicle = $vehicleHash === '' ? null : $this->assignmentService->vehicleByHashId($vehicleHash);
        $card = $vehicle === null ? null : $this->assignmentService->vehicleCard((int) $vehicle->id);

        return $this->render(TireViews::TIRE_VEHICLE_CARD, [
            'vehicles' => $this->assignmentService->vehicleOptions(),
            'card' => $card,
            'canAssign' => $this->canAssign(),
            'canRemove' => $this->canRemove(),
            'canReassign' => $this->canReassign(),
            'canUpdateOdometer' => $this->canAssign() || $this->canRemove(),
            'canViewTires' => auth()->user()?->can('tiremaster.view') ?? false,
            'canViewAssignments' => $this->canViewAssignments(),
        ]);
    }

    public function vehicleCardQuickView(string $hashId)
    {
        if (! $this->canViewVehicleCard()) return $this->forbidden();
        $vehicle = $this->assignmentService->vehicleByHashId($hashId);
        if ($vehicle === null) return $this->response->setStatusCode(404)->setBody('Vehicle not found.');
        $card = $this->assignmentService->vehicleCard((int) $vehicle->id);
        if ($card === null) return $this->response->setStatusCode(404)->setBody('Vehicle tire card not found.');

        return $this->render(TireViews::TIRE_VEHICLE_CARD_QUICK_VIEW, [
            'card' => $card,
            'canAssign' => false,
            'canRemove' => false,
            'canReassign' => false,
            'canViewTires' => auth()->user()?->can('tiremaster.view') ?? false,
            'canViewAssignments' => $this->canViewAssignments(),
        ]);
    }

    public function vehicleCardByHash(string $hashId)
    {
        if (! $this->canViewVehicleCard()) return $this->forbidden();
        $vehicle = $this->assignmentService->vehicleByHashId($hashId);
        if ($vehicle === null) return $this->response->setStatusCode(404)->setBody('Vehicle not found.');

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
        if (! $this->canViewAssignments() && ! $this->canViewVehicleCard()) return $this->forbidden();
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
        if ($this->isHtmxRequest()) return $this->response->setStatusCode(422)->setBody(alert('danger', implode(' ', $messages)) . $marker);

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
}
