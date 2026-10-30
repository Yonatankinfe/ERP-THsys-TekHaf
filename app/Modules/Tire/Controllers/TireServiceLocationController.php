<?php

declare(strict_types=1);

namespace App\Modules\Tire\Controllers;

use App\Modules\Tire\Constants\TireServiceLocationPermissions;
use App\Modules\Tire\Services\TireServiceLocationService;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/** HTTP boundary for Tire Service Location settings. */
class TireServiceLocationController extends AdminController
{
    protected $theme = 'Admin';

    private TireServiceLocationService $locationService;

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);
        helper('form');
        $this->response->setHeader('X-CSRF-TOKEN', csrf_hash());
        $this->locationService = service('tireServiceLocationService');
    }

    public function table()
    {
        if (! $this->canView()) {
            return $this->forbidden();
        }

        return $this->render('App\\Modules\\Tire\\Views\\settings\\partials\\_service_locations_table', [
            'serviceLocations' => $this->locationService->all(),
            'canEdit'           => $this->canEdit(),
            'canDelete'         => $this->canDelete(),
        ]);
    }

    public function add()
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        return $this->render('App\\Modules\\Tire\\Views\\settings\\partials\\_service_location_form_modal', [
            'serviceLocation' => null,
        ]);
    }

    public function store()
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        $result = $this->locationService->create($this->request->getPost(), $this->currentUserId());
        if (! $result['success']) {
            return $this->failure($result);
        }

        return $this->success(lang('Tire.serviceLocationCreated'));
    }

    public function show(string $hashId)
    {
        if (! $this->canView()) {
            return $this->forbidden();
        }

        $serviceLocation = $this->locationService->findByHashId($hashId);
        if ($serviceLocation === null) {
            return $this->response->setStatusCode(404)->setBody('Tire service location not found.');
        }

        return $this->render('App\\Modules\\Tire\\Views\\settings\\partials\\_service_location_show_modal', [
            'serviceLocation' => $serviceLocation,
        ]);
    }

    public function edit(string $hashId)
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        $serviceLocation = $this->locationService->findByHashId($hashId);
        if ($serviceLocation === null) {
            return $this->response->setStatusCode(404)->setBody('Tire service location not found.');
        }

        return $this->render('App\\Modules\\Tire\\Views\\settings\\partials\\_service_location_form_modal', [
            'serviceLocation' => $serviceLocation,
        ]);
    }

    public function update(string $hashId)
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        $result = $this->locationService->update($hashId, $this->request->getPost(), $this->currentUserId());
        if (! $result['success']) {
            return $this->failure($result);
        }

        return $this->success(lang('Tire.serviceLocationUpdated'));
    }

    public function deleteModal(string $hashId)
    {
        if (! $this->canDelete()) {
            return $this->forbidden();
        }

        $serviceLocation = $this->locationService->findByHashId($hashId);
        if ($serviceLocation === null) {
            return $this->response->setStatusCode(404)->setBody('Tire service location not found.');
        }

        return $this->render('App\\Modules\\Tire\\Views\\settings\\partials\\_service_location_delete_modal', [
            'serviceLocation' => $serviceLocation,
        ]);
    }

    public function remove(string $hashId)
    {
        if (! $this->canDelete()) {
            return $this->forbidden();
        }

        if (! $this->locationService->delete($hashId)) {
            return $this->failure(['message' => lang('Tire.serviceLocationRemoveFailed')]);
        }

        return $this->success(lang('Tire.serviceLocationRemoved'));
    }

    private function canView(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(
            TireServiceLocationPermissions::VIEW,
            TireServiceLocationPermissions::EDIT,
            TireServiceLocationPermissions::DELETE
        );
    }

    private function canEdit(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(TireServiceLocationPermissions::EDIT);
    }

    private function canDelete(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(TireServiceLocationPermissions::DELETE);
    }

    private function currentUserId(): ?int
    {
        $userId = auth()->id();

        return $userId === null ? null : (int) $userId;
    }

    private function isHtmxRequest(): bool
    {
        return $this->request->getHeaderLine('HX-Request') === 'true';
    }

    private function failure(array $result)
    {
        $messages = $result['errors'] ?? [$result['message'] ?? lang('Tire.serviceLocationOperationFailed')];
        $message = implode(' ', array_map(static fn ($error): string => (string) $error, $messages));

        if ($this->isHtmxRequest()) {
            return $this->response->setStatusCode(422)->setBody(alert('danger', $message));
        }

        return redirect()->back()->withInput()->with('errors', $messages);
    }

    private function success(string $message)
    {
        if ($this->isHtmxRequest()) {
            $this->response->setHeader('HX-Trigger', json_encode([
                'closeModal'                 => null,
                'tireServiceLocationsChanged' => null,
            ], JSON_THROW_ON_ERROR));

            return $this->response->setBody(alert('success', $message));
        }

        return redirect()->to(url_to('tire-policy-settings'))->with('message', $message);
    }

    private function forbidden(): ResponseInterface
    {
        $message = lang('Bonfire.notAuthorized');

        if ($this->isHtmxRequest()) {
            session()->setFlashdata('error', $message);

            return $this->response
                ->setHeader('HX-Redirect', site_url(ADMIN_AREA))
                ->setStatusCode(200);
        }

        return redirect()->to(ADMIN_AREA)->with('error', $message);
    }
}
