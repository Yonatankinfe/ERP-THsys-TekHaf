<?php

declare(strict_types=1);

namespace App\Modules\Tire\Controllers;

use App\Modules\Tire\Constants\TirePositionPermissions;
use App\Modules\Tire\Services\TirePositionService;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/** HTTP boundary for Tire Position settings. */
class TirePositionController extends AdminController
{
    protected $theme = 'Admin';

    private TirePositionService $positionService;

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);
        helper('form');
        $this->response->setHeader('X-CSRF-TOKEN', csrf_hash());
        $this->positionService = service('tirePositionService');
    }

    public function table()
    {
        if (! $this->canView()) {
            return $this->forbidden();
        }

        return $this->render('App\Modules\Tire\Views\settings\partials\_position_table', [
            'positions' => $this->positionService->all(),
            'canEdit'   => $this->canEdit(),
            'canDelete' => $this->canDelete(),
        ]);
    }

    public function add()
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        return $this->render('App\Modules\Tire\Views\settings\partials\_position_form_modal', [
            'position' => null,
        ]);
    }

    public function store()
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        $result = $this->positionService->create($this->request->getPost(), $this->currentUserId());
        if (! $result['success']) {
            return $this->failure($result);
        }

        return $this->success('Tire position created successfully.');
    }

    public function show(string $hashId)
    {
        if (! $this->canView()) {
            return $this->forbidden();
        }

        $position = $this->positionService->findByHashId($hashId);
        if ($position === null) {
            return $this->response->setStatusCode(404)->setBody('Tire position not found.');
        }

        return $this->render('App\Modules\Tire\Views\settings\partials\_position_show_modal', [
            'position' => $position,
        ]);
    }

    public function edit(string $hashId)
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        $position = $this->positionService->findByHashId($hashId);
        if ($position === null) {
            return $this->response->setStatusCode(404)->setBody('Tire position not found.');
        }

        return $this->render('App\Modules\Tire\Views\settings\partials\_position_form_modal', [
            'position' => $position,
        ]);
    }

    public function update(string $hashId)
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        $result = $this->positionService->update($hashId, $this->request->getPost(), $this->currentUserId());
        if (! $result['success']) {
            return $this->failure($result);
        }

        return $this->success('Tire position updated successfully.');
    }

    public function deleteModal(string $hashId)
    {
        if (! $this->canDelete()) {
            return $this->forbidden();
        }

        $position = $this->positionService->findByHashId($hashId);
        if ($position === null) {
            return $this->response->setStatusCode(404)->setBody('Tire position not found.');
        }

        return $this->render('App\Modules\Tire\Views\settings\partials\_position_delete_modal', [
            'position' => $position,
        ]);
    }

    public function remove(string $hashId)
    {
        if (! $this->canDelete()) {
            return $this->forbidden();
        }

        if (! $this->positionService->delete($hashId)) {
            return $this->failure(['message' => 'Tire position could not be removed.']);
        }

        return $this->success('Tire position removed successfully.');
    }

    public function toggleStatus(string $hashId)
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        $status = $this->request->getPost('is_active');
        if (! in_array($status, ['0', '1', 0, 1], true)) {
            return $this->failure(['errors' => ['Choose a valid active or inactive status.']]);
        }

        $result = $this->positionService->setActive($hashId, (int) $status, $this->currentUserId());
        if (! $result['success']) {
            return $this->failure($result);
        }

        if ($this->isHtmxRequest()) {
            $this->response->setHeader('HX-Trigger', json_encode([
                'tirePositionsChanged' => null,
            ], JSON_THROW_ON_ERROR));

            return $this->response->setBody(alert('success', lang('Tire.positionStatusUpdated')));
        }

        return redirect()->to(url_to('tire-policy-settings'))->with('message', lang('Tire.positionStatusUpdated'));
    }

    private function canView(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(
            TirePositionPermissions::VIEW,
            TirePositionPermissions::EDIT,
            TirePositionPermissions::DELETE
        );
    }

    private function canEdit(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(TirePositionPermissions::EDIT);
    }

    private function canDelete(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(TirePositionPermissions::DELETE);
    }

    private function currentUserId(): ?int
    {
        $userId = auth()->id();

        return $userId === null ? null : (int) $userId;
    }

    private function failure(array $result)
    {
        $messages = $result['errors'] ?? [$result['message'] ?? 'The request could not be completed.'];
        $message  = implode(' ', array_map(static fn ($error): string => (string) $error, $messages));

        if ($this->isHtmxRequest()) {
            return $this->response->setStatusCode(422)->setBody(alert('danger', $message));
        }

        return redirect()->back()->withInput()->with('errors', $messages);
    }

    private function success(string $message)
    {
        if ($this->isHtmxRequest()) {
            $this->response->setHeader('HX-Trigger', json_encode([
                'closeModal'           => null,
                'tirePositionsChanged' => null,
            ], JSON_THROW_ON_ERROR));

            return $this->response->setBody(alert('success', $message));
        }

        return redirect()->to(url_to('tire-policy-settings'))->with('message', $message);
    }

    private function isHtmxRequest(): bool
    {
        return $this->request->getHeaderLine('HX-Request') === 'true';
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
