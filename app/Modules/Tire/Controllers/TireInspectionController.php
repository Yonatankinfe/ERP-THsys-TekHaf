<?php

declare(strict_types=1);

namespace App\Modules\Tire\Controllers;

use App\Modules\Tire\Constants\TireInspectionPermissions as P;
use App\Modules\Tire\Constants\TireInspectionStatus as S;
use App\Modules\Tire\Services\TireAccessService;
use App\Modules\Tire\Services\TireInspectionService;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use Throwable;

/** Staff-only screens for measurements, review, and management authorization. */
final class TireInspectionController extends AdminController
{
    protected $theme = 'Admin';
    private TireAccessService $access;
    private TireInspectionService $inspections;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->access = new TireAccessService();
        $this->inspections = new TireInspectionService();
    }

    public function index()
    {
        if (! $this->allowed(P::VIEW)) return $this->denied();
        $filters = $this->request->getGet() ?? [];
        $filters['status'] = $filters['status'] ?? 'PENDING';
        return $this->render('App\\Modules\\Tire\\Views\\inspection\\queue', [
            'requests' => $this->inspections->queue($filters),
            'filters' => $filters,
            'vehicles' => db_connect()->table('vehicles')->select('id, plate_number')->where('deleted_at', null)->orderBy('plate_number', 'ASC')->get()->getResult(),
            'statuses' => ['PENDING', 'INSPECTED', 'SUBMITTED', 'VERIFIED', 'RETURNED_FOR_REWORK', 'APPROVED', 'REJECTED', 'COMPLETED', 'ALL'],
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

    public function edit(string $hash)
    {
        if (! $this->allowed(P::EDIT)) return $this->denied();
        $inspection = $this->inspections->findByHash($hash);
        if ($inspection === null) return $this->notFound();
        if (! in_array((string) $inspection->status, [S::DRAFT, S::RETURNED], true)) return redirect()->to(site_url(ADMIN_AREA . '/tires/inspections/' . rawurlencode($hash)))->with('error', 'Only draft or returned inspections can be edited.');
        if ((int) $inspection->inspector_user_id !== $this->userId()) return $this->denied();
        return $this->renderForm($inspection, true);
    }

    public function update(string $hash)
    {
        if (! $this->allowed(P::EDIT)) return $this->denied();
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
        if (! $this->allowed(P::SUBMIT)) return $this->denied();
        [$photos, $photoError] = $this->movePhotos();
        if ($photoError !== null) return redirect()->back()->withInput()->with('error', $photoError);
        $result = $this->inspections->submitInspection($hash, $this->userId(), $this->postData($photos));
        if (! $result['success']) {
            $this->cleanupPhotos($photos);
            return redirect()->back()->withInput()->with('error', implode(' ', $result['errors']));
        }
        return redirect()->to(site_url(ADMIN_AREA . '/tires/inspections/' . rawurlencode($hash)))->with('message', 'Inspection finding submitted for supervisor verification.');
    }

    public function show(string $hash)
    {
        if (! $this->allowed(P::VIEW)) return $this->denied();
        $inspection = $this->inspections->findByHash($hash);
        if ($inspection === null) return $this->notFound();
        $user = auth()->user();
        return $this->render('App\\Modules\\Tire\\Views\\inspection\\detail', [
            'inspection' => $inspection,
            'canEdit' => $this->allowed(P::EDIT) && in_array((string) $inspection->status, [S::DRAFT, S::RETURNED], true) && (int) $inspection->inspector_user_id === $this->userId(),
            'canVerify' => $this->allowed(P::VERIFY) && (string) $inspection->status === S::SUBMITTED && (int) $inspection->inspector_user_id !== $this->userId(),
            'canApprove' => $this->allowed(P::APPROVE) && (string) $inspection->status === S::VERIFIED && ! ((string) $inspection->inspector_finding === 'NO_FAULT_FOUND' && (string) $inspection->system_recommendation === 'SAFE_TO_RUN'),
            'actorName' => trim((string) ($user->first_name ?? '') . ' ' . (string) ($user->last_name ?? '')) ?: ($user->username ?? '—'),
        ]);
    }

    public function verifyForm(string $hash)
    {
        if (! $this->allowed(P::VERIFY)) return $this->denied();
        $inspection = $this->inspections->findByHash($hash);
        if ($inspection === null) return $this->notFound();
        if ((string) $inspection->status !== S::SUBMITTED) return redirect()->to(site_url(ADMIN_AREA . '/tires/inspections/' . rawurlencode($hash)))->with('error', 'Only submitted inspections can be verified.');
        if ((int) $inspection->inspector_user_id === $this->userId()) return redirect()->to(site_url(ADMIN_AREA . '/tires/inspections/' . rawurlencode($hash)))->with('error', 'You cannot verify your own inspection.');
        return $this->render('App\\Modules\\Tire\\Views\\inspection\\verify', ['inspection' => $inspection]);
    }

    public function verify(string $hash)
    {
        if (! $this->allowed(P::VERIFY)) return $this->denied();
        $result = $this->inspections->verifyInspection($hash, $this->userId(), trim((string) $this->request->getPost('verification_note')));
        if (! $result['success']) return redirect()->back()->withInput()->with('error', implode(' ', $result['errors']));
        return redirect()->to(site_url(ADMIN_AREA . '/tires/inspections/' . rawurlencode($hash) . '/approve'))->with('message', 'Inspection verified.');
    }

    public function returnForRework(string $hash)
    {
        if (! $this->allowed(P::VERIFY)) return $this->denied();
        $result = $this->inspections->returnForRework($hash, $this->userId(), trim((string) $this->request->getPost('verification_note')));
        if (! $result['success']) return redirect()->back()->withInput()->with('error', implode(' ', $result['errors']));
        return redirect()->to(site_url(ADMIN_AREA . '/tires/inspections'))->with('message', 'Inspection returned for rework.');
    }

    public function approveForm(string $hash)
    {
        if (! $this->allowed(P::APPROVE)) return $this->denied();
        $inspection = $this->inspections->findByHash($hash);
        if ($inspection === null) return $this->notFound();
        if ((string) $inspection->status !== S::VERIFIED) return redirect()->to(site_url(ADMIN_AREA . '/tires/inspections/' . rawurlencode($hash)))->with('error', 'Only verified inspections can be approved.');
        if ((string) $inspection->inspector_finding === 'NO_FAULT_FOUND' && (string) $inspection->system_recommendation === 'SAFE_TO_RUN') return redirect()->to(site_url(ADMIN_AREA . '/tires/inspections/' . rawurlencode($hash)))->with('message', 'This no-fault request was closed after supervisor verification.');
        $options = $this->inspections->approvalOptions();
        $options['inventory_tires'] = $this->inspections->availableForSource('INVENTORY', (string) $inspection->asset_type);
        return $this->render('App\\Modules\\Tire\\Views\\inspection\\approve', ['inspection' => $inspection] + $options);
    }

    public function approve(string $hash)
    {
        if (! $this->allowed(P::APPROVE)) return $this->denied();
        $result = $this->inspections->approveInspection($hash, $this->userId(), $this->request->getPost() ?? []);
        if (! $result['success']) return redirect()->back()->withInput()->with('error', implode(' ', $result['errors']));
        return redirect()->to(site_url(ADMIN_AREA . '/tires/inspections/' . rawurlencode($hash)))->with('message', 'Management decision approved and work order linked.');
    }

    public function reject(string $hash)
    {
        if (! $this->allowed(P::APPROVE)) return $this->denied();
        $result = $this->inspections->rejectInspection($hash, $this->userId(), trim((string) $this->request->getPost('decision_reason')));
        if (! $result['success']) return redirect()->back()->withInput()->with('error', implode(' ', $result['errors']));
        return redirect()->to(site_url(ADMIN_AREA . '/tires/inspections'))->with('message', 'Inspection rejected.');
    }

    public function previewVerdict()
    {
        if (! $this->allowed(P::VIEW)) return $this->denied();
        $hash = trim((string) $this->request->getGet('hash'));
        $result = $this->inspections->preview($hash, $this->request->getGet() ?? []);
        return $this->response->setJSON($result)->setStatusCode($result['success'] ? 200 : 422);
    }

    public function inspectionContext(int $requestId)
    {
        if (! $this->allowed(P::VIEW)) return $this->denied();
        $context = $this->inspections->requestContext($requestId);
        if ($context === []) return $this->response->setJSON(['success' => false, 'errors' => ['Request not found.']])->setStatusCode(404);
        return $this->response->setJSON(['success' => true] + $context);
    }

    public function availableForSource()
    {
        if (! $this->allowed(P::APPROVE)) return $this->denied();
        $source = strtoupper(trim((string) $this->request->getGet('source')));
        $assetType = strtolower(trim((string) $this->request->getGet('asset_type')));
        return $this->response->setJSON(['success' => true, 'tires' => $this->inspections->availableForSource($source, $assetType)]);
    }

    public function photo(int $photoId)
    {
        if (! $this->allowed(P::VIEW)) return $this->denied();
        $photo = db_connect()->table('tire_inspection_photos')->where('id', $photoId)->get(1)->getRow();
        if ($photo === null) return $this->notFound();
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
        return $this->access->hasPermission($this->userId(), $permission);
    }

    private function userId(): int
    {
        return (int) (auth()->id() ?? 0);
    }

    private function denied()
    {
        return redirect()->to(site_url(ADMIN_AREA))->with('error', 'You do not have permission to access tire inspections.');
    }

    private function notFound()
    {
        return $this->response->setStatusCode(404)->setBody('Inspection or tire request not found.');
    }
}
