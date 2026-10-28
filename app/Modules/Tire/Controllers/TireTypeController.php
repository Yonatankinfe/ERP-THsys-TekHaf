<?php

declare(strict_types=1);

namespace App\Modules\Tire\Controllers;

use App\Modules\Tire\Constants\TireTypePermissions;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/** HTTP boundary for reusable Tire Type specification CRUD. */
class TireTypeController extends AdminController
{
    protected $theme = 'Admin';

    private \App\Modules\Tire\Services\TireTypeService $typeService;
    private \App\Modules\Tire\Services\TireBrandService $brandService;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger): void
    {
        parent::initController($request, $response, $logger);
        helper('form');
        $this->response->setHeader('X-CSRF-TOKEN', csrf_hash());
        $this->typeService = service('tireTypeService');
        $this->brandService = service('tireBrandService');
    }

    public function table()
    {
        if (! $this->canView()) {
            return $this->forbidden();
        }

        return $this->render('App\\Modules\\Tire\\Views\\settings\\partials\\_types_table', [
            'types'     => $this->typeService->all(),
            'canEdit'   => $this->canEdit(),
            'canDelete' => $this->canDelete(),
        ]);
    }

    public function add()
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        return $this->render('App\\Modules\\Tire\\Views\\settings\\partials\\_type_form_modal', [
            'type'          => null,
            'brands'        => $this->brandService->forSelect(),
            'policyDefaults' => $this->typeService->policyDefaults(),
        ]);
    }

    public function store()
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        $result = $this->typeService->create($this->request->getPost(), $this->currentUserId());

        return $result['success'] ? $this->success(lang('Tire.typeCreated')) : $this->failure($result);
    }

    public function show(string $hashId)
    {
        if (! $this->canView()) {
            return $this->forbidden();
        }

        $type = $this->typeService->findByHashId($hashId);
        if ($type === null) {
            return $this->response->setStatusCode(404)->setBody('Tire type not found.');
        }

        return $this->render('App\\Modules\\Tire\\Views\\settings\\partials\\_type_show_modal', ['type' => $type]);
    }

    public function edit(string $hashId)
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        $type = $this->typeService->findByHashId($hashId);
        if ($type === null) {
            return $this->response->setStatusCode(404)->setBody('Tire type not found.');
        }

        return $this->render('App\\Modules\\Tire\\Views\\settings\\partials\\_type_form_modal', [
            'type'           => $type,
            'brands'         => $this->brandService->forSelect($type->brand_hash_id),
            'policyDefaults' => $this->typeService->policyDefaults(),
        ]);
    }

    public function update(string $hashId)
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        $result = $this->typeService->update($hashId, $this->request->getPost(), $this->currentUserId());

        return $result['success'] ? $this->success(lang('Tire.typeUpdated')) : $this->failure($result);
    }

    public function deleteModal(string $hashId)
    {
        if (! $this->canDelete()) {
            return $this->forbidden();
        }

        $type = $this->typeService->findByHashId($hashId);
        if ($type === null) {
            return $this->response->setStatusCode(404)->setBody('Tire type not found.');
        }

        return $this->render('App\\Modules\\Tire\\Views\\settings\\partials\\_type_delete_modal', ['type' => $type]);
    }

    public function remove(string $hashId)
    {
        if (! $this->canDelete()) {
            return $this->forbidden();
        }

        return $this->typeService->delete($hashId)
            ? $this->success(lang('Tire.typeRemoved'))
            : $this->failure(['message' => lang('Tire.typeRemoveFailed')]);
    }

    private function canView(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(
            TireTypePermissions::VIEW,
            TireTypePermissions::EDIT,
            TireTypePermissions::DELETE
        );
    }

    private function canEdit(): bool
    {
        return auth()->user()?->can(TireTypePermissions::EDIT) ?? false;
    }

    private function canDelete(): bool
    {
        return auth()->user()?->can(TireTypePermissions::DELETE) ?? false;
    }

    private function currentUserId(): ?int
    {
        $userId = auth()->id();

        return $userId === null ? null : (int) $userId;
    }

    private function failure(array $result)
    {
        $messages = $result['errors'] ?? [$result['message'] ?? lang('Tire.typeOperationFailed')];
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
                'closeModal'       => null,
                'tireTypesChanged' => null,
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
