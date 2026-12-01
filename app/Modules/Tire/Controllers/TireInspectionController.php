<?php

declare(strict_types=1);

namespace App\Modules\Tire\Controllers;

use App\Modules\Tire\Constants\InspectionRequestPermissions as P;
use App\Modules\Tire\Constants\TireDashboardPermissions;
use App\Modules\Tire\Constants\TireInspectionPermissions as TireInspectionP;
use App\Modules\Tire\Constants\TireInspectionStatus as S;
use App\Modules\Tire\Constants\FinalApprovalPermissions as FinalP;
use App\Modules\Tire\Services\TireInspectionService;
use App\Modules\Tire\Services\TireFinalWorkflowService;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use Throwable;

/** Staff-only screens for measurements, review, and management authorization. */
final class TireInspectionController extends AdminController
{
    protected $theme = 'Admin';
    private TireInspectionService $inspections;
    private TireFinalWorkflowService $finalWorkflow;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->inspections = new TireInspectionService();
        $this->finalWorkflow = new TireFinalWorkflowService();
    }

    public function index()
    {
        $canViewInspected = $this->allowed(TireInspectionP::VIEW_INSPECTED);
        $canViewAllInspections = $canViewInspected || $this->allowed(TireInspectionP::APPROVE);
        if (! $this->allowed(P::CREATE) && ! $this->allowed(P::VIEW) && ! $canViewInspected) return $this->denied();
        $filters = $this->request->getGet() ?? [];
        // Keep completed and submitted rows visible after they leave the
        // inspector's pending work queue. Users can still filter to PENDING.
        $filters['status'] = $filters['status'] ?? 'ALL';
        return $this->render('App\\Modules\\Tire\\Views\\inspection\\queue', [
            'requests' => $this->inspections->queue($filters, $canViewAllInspections ? null : $this->userId()),
            'filters' => $filters,
            'vehicles' => db_connect()->table('vehicles')->select('id, plate_number')->where('deleted_at', null)->orderBy('plate_number', 'ASC')->get()->getResult(),
            'statuses' => ['PENDING', 'INSPECTED', 'SUBMITTED', 'VERIFIED', 'PENDING_APPROVAL', 'PENDING_FINAL_APPROVAL', 'RETURNED_FOR_REWORK', 'APPROVED', 'AWAITING_PROCUREMENT', 'REJECTED', 'COMPLETED', 'ALL'],
            'canSubmitForApproval' => $this->allowed(FinalP::GARAGE_FORWARD),
            'canRejectInspected' => false,
            'canViewDashboard' => TireDashboardPermissions::allows(auth()->user()),
        ]);
    }

    public function quickView(string $requestHash)
    {
        $canViewInspected = $this->allowed(TireInspectionP::VIEW_INSPECTED);
        if (! $this->allowed(P::CREATE) && ! $this->allowed(P::VIEW) && ! $canViewInspected) return $this->denied();

        $request = $this->inspections->findRequestByHash($requestHash);
        if ($request === null) return $this->notFound();

        $inspection = $this->inspections->findLatestForRequest((int) $request->id);
        $canViewAllInspections = $canViewInspected || $this->allowed(TireInspectionP::APPROVE);
        if ($inspection !== null && ! $canViewAllInspections && (int) $inspection->inspector_user_id !== $this->userId()) return $this->denied();

        $showUrl = null;
        $showLabel = 'Show';
        $canViewDetail = $this->allowed(P::VIEW) || $this->allowed(TireInspectionP::VIEW) || $canViewInspected;
        if ($inspection !== null && $canViewDetail) {
            $showUrl = site_url(ADMIN_AREA . '/tires/inspections/' . rawurlencode((string) $inspection->hash_id));
        } elseif ($inspection !== null && $this->allowed(P::CREATE)
            && (int) $inspection->inspector_user_id === $this->userId()
            && in_array((string) $inspection->status, [S::DRAFT, S::RETURNED], true)) {
            $showUrl = site_url(ADMIN_AREA . '/tires/inspections/' . rawurlencode((string) $inspection->hash_id) . '/edit');
            $showLabel = 'Continue inspection';
        } elseif ($inspection === null && $this->allowed(P::CREATE)
            && in_array(strtoupper((string) $request->status), ['PENDING', 'SUBMITTED', 'REQUESTED'], true)) {
            $showUrl = site_url(ADMIN_AREA . '/tires/inspections/' . rawurlencode((string) $request->hash_id) . '/create');
            $showLabel = 'Record inspection';
        }

        return $this->render('App\\Modules\\Tire\\Views\\inspection\\quick_view', [
            'request' => $request,
            'inspection' => $inspection,
            'showUrl' => $showUrl,
            'showLabel' => $showLabel,
        ]);
    }

    /** Garage Head's submitted inspection queue. */
    public function reviewQueue()
    {
        if (! $this->allowed(P::VIEW) && ! $this->allowed(TireInspectionP::VIEW) && ! $this->allowed(TireInspectionP::VIEW_INSPECTED)) return $this->denied();
        $filters = $this->request->getGet() ?? [];
        $filters['status'] = $filters['status'] ?? S::SUBMITTED;
        $inspections = $this->inspections->reviewQueue($filters);
        $inspectors = db_connect()->table('tire_inspections ti')->distinct()->select('ti.inspector_user_id AS id, u.first_name, u.last_name, u.username')
            ->join('users u', 'u.id = ti.inspector_user_id', 'left')->where('ti.submitted_at IS NOT NULL', null, false)->where('ti.deleted_at', null)
            ->orderBy('u.first_name', 'ASC')->get()->getResult();
        return $this->render('App\\Modules\\Tire\\Views\\inspection\\review-queue', [
            'inspections' => $inspections,
            'filters' => $filters,
            'inspectors' => $inspectors,
            'vehicles' => db_connect()->table('vehicles')->select('id, plate_number')->where('deleted_at', null)->orderBy('plate_number', 'ASC')->get()->getResult(),
            'canSubmitForApproval' => $this->allowed(FinalP::GARAGE_FORWARD),
            'canRejectInspected' => false,
            'canViewDashboard' => TireDashboardPermissions::allows(auth()->user()),
        ]);
    }

    public function create(string $requestHash)
    {
        if (! $this->allowed(P::CREATE)) return $this->denied();
        $request = $this->inspections->findRequestByHash($requestHash);
        if ($request === null) return $this->notFound();
        try {
            $inspection = $this->inspections->startInspection((int) $request->id, $this->userId());
            return $this->renderForm($inspection, false);
        } catch (Throwable $exception) {
            return redirect()->to(site_url(ADMIN_AREA . '/tires/inspections'))->with('error', $exception->getMessage());
        }
    }

    public function store()
    {
        if (! $this->allowed(P::CREATE)) return $this->denied();
        $requestHash = trim((string) $this->request->getPost('request_hash'));
        $request = $this->inspections->findRequestByHash($requestHash);
        if ($request === null) return $this->notFound();
        try {
            $inspection = $this->inspections->startInspection((int) $request->id, $this->userId());
            [$photos, $photoError] = $this->movePhotos();
            if ($photoError !== null) return redirect()->back()->withInput()->with('error', $photoError);
            $result = $this->inspections->saveDraft((string) $inspection->hash_id, $this->userId(), $this->postData($photos));
            if (! $result['success']) {
                $this->cleanupPhotos($photos);
                return redirect()->back()->withInput()->with('error', implode(' ', $result['errors']));
            }
            return redirect()->to(site_url(ADMIN_AREA . '/tires/inspections/' . rawurlencode((string) $inspection->hash_id) . '/edit'))->with('message', 'Inspection draft saved.');
        } catch (Throwable $exception) {
            return redirect()->back()->withInput()->with('error', $exception->getMessage());
        }
    }

    public function saveDraft()
    {
        if (! $this->allowed(P::CREATE)) return $this->denied();
        $hash = trim((string) $this->request->getPost('inspection_hash'));
        $inspection = $this->inspections->findByHash($hash);
        if ($inspection === null) return $this->notFound();
        if ((int) $inspection->inspector_user_id !== $this->userId() && ! $this->allowed(P::APPROVE)) return $this->denied();
        [$photos, $photoError] = $this->movePhotos();
        if ($photoError !== null) return redirect()->back()->withInput()->with('error', $photoError);
        $result = $this->inspections->saveDraft($hash, $this->userId(), $this->postData($photos));
        if (! $result['success']) {
            $this->cleanupPhotos($photos);
            return redirect()->back()->withInput()->with('error', implode(' ', $result['errors']));
        }
        return redirect()->to(site_url(ADMIN_AREA . '/tires/inspections/' . rawurlencode($hash) . '/edit'))->with('message', 'Draft saved.');
    }

    public function edit(string $hash)
    {
        if (! $this->allowed(P::CREATE)) return $this->denied();
        $inspection = $this->inspections->findByHash($hash);
        if ($inspection === null) return $this->notFound();
        if (! in_array((string) $inspection->status, [S::DRAFT, S::RETURNED], true)) return redirect()->to(site_url(ADMIN_AREA . '/tires/inspections/' . rawurlencode($hash)))->with('error', 'Only draft or returned inspections can be edited.');
        if ((int) $inspection->inspector_user_id !== $this->userId() && ! $this->allowed(P::APPROVE)) return $this->denied();
        return $this->renderForm($inspection, true);
    }

    public function update(string $hash)
    {
        if (! $this->allowed(P::CREATE)) return $this->denied();
        [$photos, $photoError] = $this->movePhotos();
        if ($photoError !== null) return redirect()->back()->withInput()->with('error', $photoError);
        $result = $this->inspections->saveDraft($hash, $this->userId(), $this->postData($photos));
        if (! $result['success']) {
            $this->cleanupPhotos($photos);
            return redirect()->back()->withInput()->with('error', implode(' ', $result['errors']));
        }
        return redirect()->to(site_url(ADMIN_AREA . '/tires/inspections/' . rawurlencode($hash) . '/edit'))->with('message', 'Inspection draft saved.');
    }

    public function submit(string $hash)
    {
        // Both permission namespaces are in use during the workflow migration.
        // Accept the canonical tire-inspection grant as well as the Garage Head
        // workflow alias so inspectors with either valid grant can submit.
        if (! $this->allowed(P::SUBMIT) && ! $this->allowed(TireInspectionP::SUBMIT)) return $this->denied();
        $inspection = $this->inspections->findByHash($hash);
        if ($inspection === null) return $this->notFound();
        $requestHash = trim((string) ($inspection->request->hash_id ?? ''));
        if ($requestHash === '') return $this->notFound();

        [$photos, $photoError] = $this->movePhotos();
        if ($photoError !== null) return redirect()->back()->withInput()->with('error', $photoError);
        $result = $this->inspections->submitInspection($hash, $this->userId(), $this->postData($photos));
        if (! $result['success']) {
            $this->cleanupPhotos($photos);
            return redirect()->back()->withInput()->with('error', implode(' ', $result['errors']));
        }
        return redirect()->to(site_url(ADMIN_AREA . '/tires/my-requests/' . rawurlencode($requestHash)))->with('message', 'Inspection submitted to Garage Head.');
    }

    public function show(string $hash)
    {
        // Inspection creators can open the detail page for their own rows from
        // the inspection queue, just as they can open the quick view.
        $hasInspectionAccess = $this->allowed(P::CREATE) || $this->allowed(P::VIEW) || $this->allowed(TireInspectionP::VIEW) || $this->allowed(TireInspectionP::VIEW_INSPECTED);
        $hasFinalDecisionAccess = $this->allowed(FinalP::FINAL_APPROVAL) || $this->allowed(FinalP::FINAL_REJECTION);
        if (! $hasInspectionAccess && ! $hasFinalDecisionAccess) return $this->denied();
        $inspection = $this->inspections->findByHash($hash);
        if ($inspection === null) return $this->notFound();
        if (! $hasInspectionAccess && strtoupper((string) ($inspection->request->status ?? '')) !== 'PENDING_FINAL_APPROVAL') return $this->denied();
        if ((string) $inspection->status === S::DRAFT && (int) $inspection->inspector_user_id !== $this->userId() && ! $this->allowed(P::APPROVE)) return $this->denied();
        $ownerOnly = $this->allowed(P::CREATE) && ! $this->allowed(P::APPROVE) && ! $this->allowed(P::REJECT) && ! $this->allowed(FinalP::FINAL_APPROVAL) && ! $this->allowed(FinalP::FINAL_REJECTION);
        if ($ownerOnly && (int) $inspection->inspector_user_id !== $this->userId()) return $this->denied();
        $user = auth()->user();
        $requestHash = trim((string) ($inspection->request->hash_id ?? ''));
        $finalPending = strtoupper((string) ($inspection->request->status ?? '')) === 'PENDING_FINAL_APPROVAL';
        $canFinalApprove = $this->allowed(FinalP::FINAL_APPROVAL) && $finalPending;
        $canFinalReject = ($this->allowed(FinalP::FINAL_APPROVAL) || $this->allowed(FinalP::FINAL_REJECTION)) && $finalPending;
        $finalApprovalOptions = [
            'availableTires' => [],
            'cannibalizableTires' => [],
            'trailers' => [],
            'trailerPositions' => [],
            'mechanics' => [],
            'canCannibalize' => auth()->user()?->inGroup('transport_head') ?? false,
        ];
        if ($canFinalApprove) {
            $finalApprovalOptions = [
                'availableTires' => $this->finalWorkflow->availableTires(),
                'cannibalizableTires' => $this->finalWorkflow->cannibalizableTires(),
                'trailers' => $this->finalWorkflow->trailerOptions(),
                'trailerPositions' => $this->finalWorkflow->activeTrailerPositions(),
                'mechanics' => $this->finalWorkflow->activeMechanics(),
                'canCannibalize' => auth()->user()?->inGroup('transport_head') ?? false,
            ];
        }
        $reviewOptions = ($this->allowed(TireInspectionP::APPROVE) && (string) $inspection->status === S::VERIFIED)
            ? $this->inspections->rotationTargetOptions()
            : [];
        return $this->render('App\\Modules\\Tire\\Views\\inspection\\detail', [
            'inspection' => $inspection,
            'reviewOptions' => $reviewOptions,
            'canEdit' => $this->allowed(P::CREATE) && in_array((string) $inspection->status, [S::DRAFT, S::RETURNED], true)
                && ((int) $inspection->inspector_user_id === $this->userId() || $this->allowed(P::APPROVE)),
            'canSubmitForApproval' => $this->allowed(FinalP::GARAGE_FORWARD) && (string) $inspection->status === S::SUBMITTED,
            'canFinalApprove' => $canFinalApprove,
            'canFinalReject' => $canFinalReject,
            'finalApprovalOptions' => $finalApprovalOptions,
            'finalApprovalUrl' => $requestHash === '' ? null : site_url(ADMIN_AREA . '/tires/final-approvals/' . rawurlencode($requestHash)),
            'finalRequestHash' => rawurlencode($requestHash),
            'canApprove' => false,
            'canReject' => false,
            'canReturnForRework' => $this->allowed(P::REJECT) && (string) $inspection->status === S::SUBMITTED,
            'actorName' => trim((string) ($user->first_name ?? '') . ' ' . (string) ($user->last_name ?? '')) ?: ($user->username ?? '—'),
        ]);
    }

    public function submitForApproval(string $hash)
    {
        if (! $this->allowed(FinalP::GARAGE_FORWARD)) return $this->denied();
        $result = $this->inspections->submitForApproval($hash, $this->userId(), $this->request->getPost() ?? []);
        if (! $result['success']) return redirect()->back()->withInput()->with('error', implode(' ', $result['errors']));
        return redirect()->to(site_url(ADMIN_AREA . '/tires/inspection-requests/' . rawurlencode($hash)))->with('message', 'Inspection submitted for approval.');
    }

    public function approve(string $hash)
    {
        if (! $this->allowed(FinalP::FINAL_APPROVAL)) return $this->denied();
        $inspection = $this->inspections->findByHash($hash);
        if ($inspection === null) return $this->notFound();
        $requestHash = trim((string) ($inspection->request->hash_id ?? ''));
        if ($requestHash === '') return $this->notFound();
        $result = $this->finalWorkflow->approve($requestHash, $this->userId(), $this->request->getPost() ?? []);
        if (! $result['success']) return redirect()->back()->withInput()->with('error', implode(' ', $result['errors']));
        return redirect()->to(site_url(ADMIN_AREA . '/tires/executions/' . rawurlencode($requestHash)))->with('message', 'Final decision saved.');
    }

    public function reject(string $hash)
    {
        if (! $this->allowed(FinalP::FINAL_APPROVAL) && ! $this->allowed(FinalP::FINAL_REJECTION)) return $this->denied();
        $inspection = $this->inspections->findByHash($hash);
        if ($inspection === null) return $this->notFound();
        $requestHash = trim((string) ($inspection->request->hash_id ?? ''));
        if ($requestHash === '') return $this->notFound();
        $result = $this->finalWorkflow->reject($requestHash, $this->userId(), trim((string) $this->request->getPost('decision_reason')));
        if (! $result['success']) return redirect()->back()->withInput()->with('error', implode(' ', $result['errors']));
        return redirect()->to(site_url(ADMIN_AREA . '/tires/final-approvals'))->with('message', 'Final rejection saved.');
    }

    public function returnForReworkDecision(string $hash)
    {
        if (! $this->allowed(P::REJECT)) return $this->denied();
        $result = $this->inspections->returnForRework($hash, $this->userId(), trim((string) $this->request->getPost('rework_note')));
        if (! $result['success']) return redirect()->back()->withInput()->with('error', implode(' ', $result['errors']));
        return redirect()->to(site_url(ADMIN_AREA . '/tires/inspection-requests/' . rawurlencode($hash)))->with('message', 'Inspection returned for rework.');
    }

    public function previewVerdict()
    {
        if (! $this->allowed(P::CREATE)) return $this->denied();
        $hash = trim((string) $this->request->getGet('hash'));
        $inspection = $this->inspections->findByHash($hash);
        if ($inspection === null || ((int) $inspection->inspector_user_id !== $this->userId() && ! $this->allowed(P::APPROVE) && ! $this->allowed(P::REJECT))) return $this->denied();
        $result = $this->inspections->preview($hash, $this->request->getGet() ?? []);
        return $this->response->setJSON($result)->setStatusCode($result['success'] ? 200 : 422);
    }

    public function inspectionContext(int $requestId)
    {
        if (! $this->allowed(P::CREATE)) return $this->denied();
        $context = $this->inspections->requestContext($requestId);
        if ($context === []) return $this->response->setJSON(['success' => false, 'errors' => ['Request not found.']])->setStatusCode(404);
        return $this->response->setJSON(['success' => true] + $context);
    }

    public function photo(int $photoId)
    {
        if (! $this->allowed(P::VIEW)) return $this->denied();
        $photo = db_connect()->table('tire_inspection_photos')->where('id', $photoId)->get(1)->getRow();
        if ($photo === null) return $this->notFound();
        $photoInspection = $this->inspections->findById((int) $photo->inspection_id);
        if ($photoInspection === null) return $this->notFound();
        if ((string) $photoInspection->status === S::DRAFT && (int) $photoInspection->inspector_user_id !== $this->userId() && ! $this->allowed(P::APPROVE)) return $this->denied();
        if ($this->allowed(P::CREATE) && ! $this->allowed(P::APPROVE) && ! $this->allowed(P::REJECT)) {
            if ((int) $photoInspection->inspector_user_id !== $this->userId()) return $this->denied();
        }
        $base = realpath(WRITEPATH . 'uploads/tire_inspections');
        $path = realpath(WRITEPATH . ltrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, (string) $photo->file_path), DIRECTORY_SEPARATOR));
        if ($base === false || $path === false || ! str_starts_with($path, $base . DIRECTORY_SEPARATOR) || ! is_file($path)) return $this->notFound();
        return $this->response->setHeader('Content-Type', mime_content_type($path) ?: 'application/octet-stream')->setHeader('X-Content-Type-Options', 'nosniff')->setBody((string) file_get_contents($path));
    }

    private function renderForm(object $inspection, bool $editing)
    {
        return $this->render('App\\Modules\\Tire\\Views\\inspection\\form', [
            'inspection' => $inspection,
            'editing' => $editing,
            'readOnly' => false,
            'previewUrl' => site_url(ADMIN_AREA . '/api/tires/inspections/preview-verdict'),
            'queueUrl' => site_url(ADMIN_AREA . '/tires/inspections'),
        ]);
    }

    private function postData(array $photos): array
    {
        $data = $this->request->getPost() ?? [];
        $data['_uploaded_photos'] = $photos;
        return $data;
    }

    /** @return array{0: list<array{path:string,caption:?string,full_path:string}>,1:?string} */
    private function movePhotos(): array
    {
        $files = $this->request->getFiles()['photos'] ?? [];
        if ($files instanceof \CodeIgniter\HTTP\Files\UploadedFile) $files = [$files];
        if (! is_array($files)) return [[], null];
        $directory = WRITEPATH . 'uploads/tire_inspections';
        if (! is_dir($directory) && ! mkdir($directory, 0750, true) && ! is_dir($directory)) return [[], 'Unable to create the tire inspection photo directory.'];
        $saved = [];
        foreach ($files as $file) {
            if (! $file instanceof \CodeIgniter\HTTP\Files\UploadedFile || $file->getError() === UPLOAD_ERR_NO_FILE) continue;
            if (! $file->isValid() || $file->hasMoved()) { $this->cleanupPhotos($saved); return [[], 'One of the inspection photos could not be uploaded.']; }
            $extension = strtolower($file->getClientExtension());
            $mimeTypes = ['jpg' => ['image/jpeg'], 'jpeg' => ['image/jpeg'], 'png' => ['image/png'], 'webp' => ['image/webp']];
            $mimeType = strtolower((string) $file->getMimeType());
            if (! isset($mimeTypes[$extension]) || ! in_array($mimeType, $mimeTypes[$extension], true) || $file->getSize() > 8 * 1024 * 1024) { $this->cleanupPhotos($saved); return [[], 'Inspection photos must be JPG, PNG, or WEBP images under 8 MB.']; }
            $name = $file->getRandomName();
            $file->move($directory, $name);
            $saved[] = ['path' => 'uploads/tire_inspections/' . $name, 'caption' => trim((string) ($this->request->getPost('photo_caption') ?? '')) ?: null, 'full_path' => $directory . DIRECTORY_SEPARATOR . $name];
        }
        return [$saved, null];
    }

    private function cleanupPhotos(array $photos): void
    {
        foreach ($photos as $photo) if (! empty($photo['full_path']) && is_file($photo['full_path'])) @unlink($photo['full_path']);
    }

    private function allowed(string $permission): bool
    {
        $user = auth()->user();
        return $user !== null && (int) $user->id === $this->userId() && $user->can($permission);
    }

    private function userId(): int
    {
        return (int) (auth()->id() ?? 0);
    }

    private function denied()
    {
        return redirect()->to(site_url(ADMIN_AREA))->with('error', 'You do not have the correct permissions.');
    }

    private function notFound()
    {
        return $this->response->setStatusCode(404)->setBody('Inspection or tire request not found.');
    }
}
