<?php

declare(strict_types=1);

namespace App\Modules\Tire\Controllers;

use App\Modules\Tire\Constants\TireRequestPermissions as P;
use App\Modules\Tire\Constants\TireDashboardPermissions;
use App\Modules\Tire\Constants\TireInspectionPermissions as InspectionP;
use App\Modules\Tire\Constants\FinalApprovalPermissions as FinalP;
use App\Modules\Tire\Services\TireAccessService;
use App\Modules\Tire\Services\TireInspectionService;
use App\Modules\Tire\Services\TireFinalApprovalService;
use App\Modules\Tire\Services\TireRequestService;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use Throwable;

/** Driver self-service screens and the small workflow foundation for tire requests. */
final class TireRequestController extends AdminController
{
    private TireAccessService $access;
    private TireRequestService $requests;
    protected $theme = 'Admin';

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->access = new TireAccessService();
        $this->requests = new TireRequestService(null, $this->access);
    }

    public function index()
    {
        $userId = $this->currentUserId();
        if (! $this->canUsePortal($userId, P::VIEW)) return $this->denied();

        $vehicles = $this->access->getMyVehicles($userId);
        return $this->render('App\\Modules\\Tire\\Views\\driver_requests\\list', [
            'requests' => $this->requests->listForUser($userId, $this->request->getGet() ?? []),
            'summary' => $this->requests->summary($userId),
            'vehicles' => $vehicles,
            'isDriverPortal' => $this->access->employeeIdForUser($userId) !== null
                && $this->access->hasPermission($userId, P::CREATE),
            'canCreateRequest' => $this->access->hasPermission($userId, P::CREATE),
            'canViewDashboard' => TireDashboardPermissions::allows(auth()->user()),
            'filters' => $this->request->getGet() ?? [],
            'requestTypes' => ['CHANGE_TIRE' => 'Change Tire', 'NEW_TIRE' => 'New Tire', 'REPAIR' => 'Repair', 'ROTATE' => 'Rotate'],
            'statuses' => ['DRAFT', 'PENDING', 'INSPECTED', 'VERIFIED', 'PENDING_APPROVAL', 'PENDING_FINAL_APPROVAL', 'APPROVED', 'AWAITING_PROCUREMENT', 'IN_PROGRESS', 'COMPLETED', 'REJECTED', 'CANCELLED'],
        ]);
    }

    public function inspectionQueue()
    {
        $userId = $this->currentUserId();
        if (! $this->access->canInspectRequests($userId)) return $this->denied();
        return redirect()->to(site_url(ADMIN_AREA . '/tires/inspections'));
    }

    public function create()
    {
        $userId = $this->currentUserId();
        if (! $this->canUsePortal($userId, P::CREATE)) return $this->denied();
        $vehicles = $this->access->getMyVehicles($userId);
        $selectedId = count($vehicles) === 1 ? (int) $vehicles[0]->id : (int) ($this->request->getGet('vehicle_id') ?? 0);

        return $this->renderForm($userId, $vehicles, null, $selectedId);
    }

    public function edit(string $hashId)
    {
        $userId = $this->currentUserId();
        if (! $this->canUsePortal($userId, P::CREATE)) return $this->denied();
        $request = $this->requests->findForUser($hashId, $userId);
        if ($request === null) return $this->notFound();
        if (strtoupper((string) $request->status) !== 'DRAFT') {
            return redirect()->to(site_url(ADMIN_AREA . '/tires/my-requests'))->with('error', 'Only draft requests can be edited.');
        }

        return $this->renderForm($userId, $this->access->getMyVehicles($userId), $request, (int) $request->vehicle_id);
    }

    public function store()
    {
        $userId = $this->currentUserId();
        if (! $this->canUsePortal($userId, P::CREATE)) return $this->denied();
        [$photoPath, $photoError] = $this->storePhoto();
        if ($photoError !== null) return redirect()->back()->withInput()->with('error', $photoError);
        $result = $this->requests->create($this->request->getPost() ?? [], $userId, $photoPath);
        if (! $result['success']) {
            $this->discardPhoto($photoPath);
            return redirect()->back()->withInput()->with('error', implode(' ', $result['errors'] ?? ['The request could not be saved.']));
        }

        $message = 'Tire draft saved. You can edit it or submit it for inspection when ready.';
        return redirect()->to(site_url(ADMIN_AREA . '/tires/my-requests/' . $result['hash_id']))->with('message', $message);
    }

    public function update(string $hashId)
    {
        $userId = $this->currentUserId();
        if (! $this->canUsePortal($userId, P::CREATE)) return $this->denied();
        [$photoPath, $photoError] = $this->storePhoto();
        if ($photoError !== null) return redirect()->back()->withInput()->with('error', $photoError);
        $result = $this->requests->updateDraft($hashId, $this->request->getPost() ?? [], $userId, $photoPath);
        if (! $result['success']) {
            $this->discardPhoto($photoPath);
            return redirect()->back()->withInput()->with('error', implode(' ', $result['errors'] ?? ['The request could not be saved.']));
        }

        $message = 'Tire draft updated.';
        return redirect()->to(site_url(ADMIN_AREA . '/tires/my-requests/' . $hashId))->with('message', $message);
    }

    public function submitDraft(string $hashId)
    {
        $userId = $this->currentUserId();
        if (! $this->canUsePortal($userId, P::CREATE)) return $this->denied();

        $result = $this->requests->submitDraft($hashId, $userId);
        if (! $result['success']) {
            return redirect()->back()->withInput()->with('error', implode(' ', $result['errors'] ?? ['The draft could not be submitted.']));
        }

        return redirect()->to(site_url(ADMIN_AREA . '/tires/my-requests/' . rawurlencode($hashId)))
            ->with('message', 'Tire request submitted and is now pending inspection.');
    }

    public function deleteDraft(string $hashId)
    {
        $userId = $this->currentUserId();
        if (! $this->canUsePortal($userId, P::CREATE)) return $this->denied();

        $result = $this->requests->deleteDraft($hashId, $userId);
        if (! $result['success']) {
            return redirect()->to(site_url(ADMIN_AREA . '/tires/my-requests'))
                ->with('error', implode(' ', $result['errors'] ?? ['The draft could not be deleted.']));
        }

        return redirect()->to(site_url(ADMIN_AREA . '/tires/my-requests'))->with('message', 'Draft deleted.');
    }

    public function show(string $hashId)
    {
        $userId = $this->currentUserId();
        $canInspect = $this->access->canInspectRequests($userId);
        $canFinalApprove = $this->access->hasPermission($userId, FinalP::FINAL_APPROVAL);
        $canFinalReject = $canFinalApprove || $this->access->hasPermission($userId, FinalP::FINAL_REJECTION);
        $isFinalReviewer = $canFinalApprove || $canFinalReject;
        if (! $this->canUsePortal($userId, P::VIEW) && ! $canInspect && ! $isFinalReviewer) return $this->denied();
        $request = $this->requests->findForUser($hashId, $userId);
        if ($request === null && $isFinalReviewer) {
            $request = $this->requests->findForFinalReview($hashId);
        }
        if ($request === null) return $this->notFound();
        $requestStatus = strtoupper((string) $request->status);
        $canStartInspection = $this->access->hasPermission($userId, InspectionP::CREATE)
            && in_array($requestStatus, ['PENDING', 'SUBMITTED', 'REQUESTED'], true);
        $inspection = ($this->access->hasPermission($userId, InspectionP::VIEW) || $isFinalReviewer)
            ? (new TireInspectionService())->findForRequest((int) $request->id)
            : null;
        $canSubmitForApproval = $inspection !== null
            && (string) $inspection->status === 'SUBMITTED'
            && $this->access->hasPermission($userId, InspectionP::SUBMIT_FOR_APPROVAL);
        $finalApprovalOptions = [
            'availableTires' => [],
            'cannibalizableTires' => [],
            'trailers' => [],
            'trailerPositions' => [],
            'mechanics' => [],
            'canCannibalize' => auth()->user()?->inGroup('transport_head') ?? false,
        ];
        if ($canFinalApprove && $requestStatus === 'PENDING_FINAL_APPROVAL') {
            $approvalService = new TireFinalApprovalService();
            $finalApprovalOptions = [
                'availableTires' => $approvalService->availableTires(),
                'cannibalizableTires' => $approvalService->cannibalizableTires(),
                'trailers' => $approvalService->trailerOptions(),
                'trailerPositions' => $approvalService->activeTrailerPositions(),
                'mechanics' => $approvalService->activeMechanics(),
                'canCannibalize' => auth()->user()?->inGroup('transport_head') ?? false,
            ];
        }

        return $this->render('App\\Modules\\Tire\\Views\\driver_requests\\show', [
            'request' => $request,
            'timeline' => $this->requests->timeline((int) $request->id),
            'canCancel' => in_array(strtoupper((string) $request->status), ['PENDING', 'SUBMITTED', 'REQUESTED'], true) && ($this->access->hasPermission($userId, P::CANCEL) || $this->access->canViewAll($userId)),
            'canComment' => ! in_array(strtoupper((string) $request->status), ['COMPLETED', 'REJECTED', 'CANCELLED'], true) && ($this->access->hasPermission($userId, P::COMMENT) || $this->access->canViewAll($userId)),
            'canEdit' => strtoupper((string) $request->status) === 'DRAFT' && $this->access->hasPermission($userId, P::CREATE),
            'canSubmit' => strtoupper((string) $request->status) === 'DRAFT' && $this->access->hasPermission($userId, P::CREATE),
            'canDelete' => strtoupper((string) $request->status) === 'DRAFT' && $this->access->hasPermission($userId, P::CREATE),
            'canInspect' => $canInspect && $this->access->hasPermission($userId, InspectionP::CREATE)
                && in_array($requestStatus, ['PENDING', 'SUBMITTED', 'REQUESTED'], true),
            'canStartInspection' => $canStartInspection,
            'inspection' => $inspection,
            'canSubmitForApproval' => $canSubmitForApproval,
            'isFinalReviewer' => $isFinalReviewer,
            'canFinalApprove' => $canFinalApprove && $requestStatus === 'PENDING_FINAL_APPROVAL',
            'canFinalReject' => $canFinalReject && $requestStatus === 'PENDING_FINAL_APPROVAL',
            'finalApprovalOptions' => $finalApprovalOptions,
            'finalApprovalUrl' => site_url(ADMIN_AREA . '/tires/final-approvals/' . rawurlencode((string) $request->hash_id)),
            'inspectionDetailsUrl' => $inspection === null ? null : site_url(ADMIN_AREA . '/tires/inspections/' . rawurlencode((string) $inspection->hash_id)),
            'startInspectionUrl' => $canStartInspection ? site_url(ADMIN_AREA . '/tires/inspections/' . rawurlencode((string) $request->hash_id) . '/create') : null,
            'isInspector' => $canInspect,
            'inspectionResults' => [
                'SAFE_TO_RUN' => 'Safe to run',
                'REPAIR_REQUIRED' => 'Repair required',
                'REPLACEMENT_REQUIRED' => 'Replacement required',
                'NO_FAULT_FOUND' => 'No fault found',
                'MONITOR' => 'Monitor condition',
            ],
            'backUrl' => $isFinalReviewer
                ? site_url(ADMIN_AREA . '/tires/final-approvals')
                : ($canInspect ? site_url(ADMIN_AREA . '/tires/inspections') : site_url(ADMIN_AREA . '/tires/my-requests')),
        ]);
    }

    public function quickView(string $hashId)
    {
        $userId = $this->currentUserId();
        $canInspect = $this->access->canInspectRequests($userId);
        if (! $this->canUsePortal($userId, P::VIEW) && ! $canInspect) return $this->denied();

        $request = $this->requests->findForUser($hashId, $userId);
        if ($request === null) return $this->response->setStatusCode(404)->setBody('Tire request not found.');
        $status = strtoupper((string) $request->status);

        return $this->render('App\\Modules\\Tire\\Views\\driver_requests\\quick_view', [
            'request' => $request,
            'activities' => array_slice($this->requests->timeline((int) $request->id), 0, 1),
            'canEdit' => $status === 'DRAFT' && $this->access->hasPermission($userId, P::CREATE),
            'canSubmit' => $status === 'DRAFT' && $this->access->hasPermission($userId, P::CREATE),
            'canDelete' => $status === 'DRAFT' && $this->access->hasPermission($userId, P::CREATE),
            'canInspect' => $canInspect && $this->access->hasPermission($userId, InspectionP::CREATE)
                && in_array($status, ['PENDING', 'SUBMITTED', 'REQUESTED'], true),
        ]);
    }

    public function photo(string $hashId)
    {
        $userId = $this->currentUserId();
        if (! $this->canUsePortal($userId, P::VIEW) && ! $this->access->canInspectRequests($userId)) return $this->denied();
        $request = $this->requests->findForUser($hashId, $userId);
        if ($request === null) return $this->response->setStatusCode(404)->setBody('Tire request not found.');
        $path = (string) ($request->photo_path ?? '');
        if ($path === '' || ! str_starts_with($path, 'uploads/tire_requests/')) return $this->response->setStatusCode(404)->setBody('Photo not found.');
        $absolute = WRITEPATH . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path);
        if (! is_file($absolute)) return $this->response->setStatusCode(404)->setBody('Photo not found.');
        $mime = (new \finfo(FILEINFO_MIME_TYPE))->file($absolute) ?: 'application/octet-stream';
        if (! in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) return $this->response->setStatusCode(404)->setBody('Photo not found.');
        return $this->response->setHeader('Content-Type', $mime)->setHeader('X-Content-Type-Options', 'nosniff')->setBody((string) file_get_contents($absolute));
    }

    public function cancel(string $hashId)
    {
        $userId = $this->currentUserId();
        if (! $this->canUsePortal($userId, P::CANCEL) && ! $this->access->canViewAll($userId)) return $this->denied();
        $result = $this->requests->cancel($hashId, $userId, (string) $this->request->getPost('cancel_reason'));
        if (! $result['success']) return redirect()->back()->withInput()->with('error', implode(' ', $result['errors'] ?? ['Request could not be cancelled.']));
        return redirect()->to(site_url(ADMIN_AREA . '/tires/my-requests/' . $hashId))->with('message', 'Tire request cancelled.');
    }

    public function comment(string $hashId)
    {
        $userId = $this->currentUserId();
        if (! $this->canUsePortal($userId, P::COMMENT) && ! $this->access->canViewAll($userId)) return $this->denied();
        $result = $this->requests->addComment($hashId, $userId, (string) $this->request->getPost('comment'));
        if (! $result['success']) return redirect()->back()->withInput()->with('error', implode(' ', $result['errors'] ?? ['Comment could not be saved.']));
        return redirect()->to(site_url(ADMIN_AREA . '/tires/my-requests/' . $hashId . '#comments'))->with('message', 'Comment added.');
    }

    public function advance(string $hashId)
    {
        $userId = $this->currentUserId();
        if (! $this->access->canViewAll($userId)) return $this->denied();
        $result = $this->requests->advanceStatus($hashId, $userId, (string) $this->request->getPost('status'), (string) $this->request->getPost('reason'));
        if (! $result['success']) return redirect()->back()->withInput()->with('error', implode(' ', $result['errors'] ?? ['Status could not be advanced.']));
        return redirect()->to(site_url(ADMIN_AREA . '/tires/my-requests/' . $hashId))->with('message', 'Request status updated.');
    }

    public function inspect(string $hashId)
    {
        $userId = $this->currentUserId();
        if (! $this->access->canInspectRequests($userId)) return $this->denied();
        $request = (new TireInspectionService())->findRequestByHash($hashId);
        if ($request === null) return $this->notFound();
        return redirect()->to(site_url(ADMIN_AREA . '/tires/inspections/' . rawurlencode($hashId) . '/create'));
    }

    public function myVehicles()
    {
        $userId = $this->currentUserId();
        if (! $this->canUsePortal($userId, P::VIEW)) return $this->jsonDenied();
        $vehicles = array_map(static fn (object $v): array => [
            'id' => (int) $v->id, 'hash_id' => $v->hash_id, 'plate_number' => $v->plate_number,
            'brand' => $v->brand, 'model' => $v->model, 'vehicle_type' => $v->vehicle_type,
            'status' => $v->status, 'current_odometer' => $v->current_odometer,
        ], $this->access->getMyVehicles($userId));
        return $this->response->setJSON(['vehicles' => $vehicles]);
    }

    public function positions(int $vehicleId)
    {
        $userId = $this->currentUserId();
        if (! $this->canUsePortal($userId, P::VIEW)) return $this->jsonDenied();
        $type = strtoupper((string) $this->request->getGet('type'));
        $exceptRequestId = null;
        $excludeHash = trim((string) $this->request->getGet('exclude_hash'));
        if ($excludeHash !== '') {
            $draft = $this->requests->findForUser($excludeHash, $userId);
            if ($draft !== null && strtoupper((string) $draft->status) === 'DRAFT') $exceptRequestId = (int) $draft->id;
        }
        return $this->response->setJSON(['positions' => $this->requests->positionsForVehicle($vehicleId, $type, $userId, $exceptRequestId)]);
    }

    public function positionHistory(int $positionId)
    {
        $userId = $this->currentUserId();
        if (! $this->canUsePortal($userId, P::VIEW)) return $this->jsonDenied();
        $vehicleId = filter_var($this->request->getGet('vehicle_id'), FILTER_VALIDATE_INT) ?: 0;
        $preview = null;
        if ($vehicleId > 0) {
            $preview = $this->requests->historyPreview($vehicleId, $positionId, $this->request->getGet('odometer'), $userId);
        } else {
            foreach ($this->access->getMyVehicles($userId) as $vehicle) {
                $preview = $this->requests->historyPreview((int) $vehicle->id, $positionId, $this->request->getGet('odometer'), $userId);
                if ($preview !== null) break;
            }
        }
        if ($preview === null) return $this->response->setStatusCode(404)->setJSON(['error' => 'Position not found for your vehicle.']);
        return $this->response->setJSON(['history' => $preview]);
    }

    public function checkOpenRequest()
    {
        $userId = $this->currentUserId();
        if (! $this->canUsePortal($userId, P::VIEW)) return $this->jsonDenied();
        $vehicleId = filter_var($this->request->getGet('vehicle_id'), FILTER_VALIDATE_INT) ?: 0;
        $positionId = filter_var($this->request->getGet('position_id'), FILTER_VALIDATE_INT) ?: 0;
        if ($vehicleId < 1 || $positionId < 1 || ! $this->access->canSelectVehicle($userId, $vehicleId)) return $this->response->setStatusCode(403)->setJSON(['error' => lang('Bonfire.notAuthorized')]);
        $exceptRequestId = null;
        $excludeHash = trim((string) $this->request->getGet('exclude_hash'));
        if ($excludeHash !== '') {
            $draft = $this->requests->findForUser($excludeHash, $userId);
            if ($draft !== null && strtoupper((string) $draft->status) === 'DRAFT') $exceptRequestId = (int) $draft->id;
        }
        return $this->response->setJSON($this->requests->checkOpenRequest($vehicleId, $positionId, $userId, $exceptRequestId));
    }

    private function renderForm(int $userId, array $vehicles, ?object $request, int $selectedVehicleId)
    {
        return $this->render('App\\Modules\\Tire\\Views\\driver_requests\\form', [
            'vehicles' => $vehicles,
            'trailers' => $this->requests->activeTrailers($userId),
            'serviceLocations' => $this->requests->serviceLocations(),
            'request' => $request,
            'selectedVehicleId' => $selectedVehicleId,
            'isEdit' => $request !== null,
            'excludeHash' => $request === null ? '' : (string) $request->hash_id,
            'myVehiclesUrl' => site_url(ADMIN_AREA . '/api/tires/my-vehicles'),
            'positionsUrl' => site_url(ADMIN_AREA . '/api/tires/vehicle'),
            'historyUrl' => site_url(ADMIN_AREA . '/api/tires/position'),
            'openUrl' => site_url(ADMIN_AREA . '/api/tires/check-open-request'),
            'backUrl' => site_url(ADMIN_AREA . '/tires/my-requests'),
            'userId' => $userId,
        ]);
    }

    private function canUsePortal(int $userId, string $permission): bool
    {
        return $userId > 0 && $this->access->canAccessTireModule($userId)
            && ($this->access->canViewAll($userId) || $this->access->hasPermission($userId, $permission));
    }

    private function currentUserId(): int
    {
        return (int) (auth()->user()?->id ?? 0);
    }

    private function denied(): ResponseInterface
    {
        $message = lang('Bonfire.notAuthorized');
        if (strtolower($this->request->getHeaderLine('HX-Request')) === 'true') {
            session()->setFlashdata('error', $message);

            return $this->response
                ->setHeader('HX-Redirect', site_url(ADMIN_AREA))
                ->setStatusCode(200);
        }

        session()->setFlashdata('error', $message);

        return redirect()->to(ADMIN_AREA)->with('error', $message);
    }

    private function jsonDenied(): ResponseInterface
    {
        return $this->response->setStatusCode(403)->setJSON(['error' => lang('Bonfire.notAuthorized')]);
    }

    private function notFound(): ResponseInterface
    {
        return redirect()->to(site_url(ADMIN_AREA . '/tires/my-requests'))->with('error', 'Tire request not found.');
    }

    /** @return array{?string, ?string} */
    private function storePhoto(): array
    {
        try {
            $file = $this->request->getFile('photo');
            if ($file === null || $file->getError() === UPLOAD_ERR_NO_FILE) return [null, null];
            if (! $file->isValid() || $file->hasMoved() || $file->getSize() > 5 * 1024 * 1024 || ! $file->isImage()) {
                return [null, 'Choose a valid image file up to 5 MB.'];
            }
            $mime = strtolower((string) $file->getMimeType());
            if (! in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) return [null, 'Use a JPG, PNG, or WebP photo.'];
            $directory = WRITEPATH . 'uploads' . DIRECTORY_SEPARATOR . 'tire_requests';
            if (! is_dir($directory) && ! mkdir($directory, 0770, true) && ! is_dir($directory)) return [null, 'Photo storage is unavailable.'];
            $name = $file->getRandomName();
            $file->move($directory, $name);
            return ['uploads/tire_requests/' . $name, null];
        } catch (Throwable $exception) {
            log_message('error', 'Tire request photo upload failed: {message}', ['message' => $exception->getMessage()]);
            return [null, 'The photo could not be uploaded.'];
        }
    }

    private function discardPhoto(?string $path): void
    {
        if ($path === null || ! str_starts_with($path, 'uploads/tire_requests/')) return;
        $absolute = WRITEPATH . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $path);
        if (is_file($absolute)) @unlink($absolute);
    }
}
