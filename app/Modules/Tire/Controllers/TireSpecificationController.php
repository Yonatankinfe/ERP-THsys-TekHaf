<?php

declare(strict_types=1);

namespace App\Modules\Tire\Controllers;

use App\Modules\Tire\Constants\TireSpecificationPermissions;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/** HTTP boundary for reusable Tire Specification CRUD. */
class TireSpecificationController extends AdminController
{
    protected $theme = 'Admin';

    private \App\Modules\Tire\Services\TireSpecificationService $specificationService;
    private \App\Modules\Tire\Services\TireBrandService $brandService;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger): void
    {
        parent::initController($request, $response, $logger);
        helper('form');
        $this->response->setHeader('X-CSRF-TOKEN', csrf_hash());
        $this->specificationService = service('tireSpecificationService');
        $this->brandService = service('tireBrandService');
    }

    public function table()
    {
        if (! $this->canView()) {
            return $this->forbidden();
        }

        return $this->render('App\\Modules\\Tire\\Views\\settings\\partials\\_specifications_table', [
            'specifications' => $this->specificationService->all(),
            'canEdit'   => $this->canEdit(),
            'canDelete' => $this->canDelete(),
        ]);
    }

    public function add()
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        return $this->render('App\\Modules\\Tire\\Views\\settings\\partials\\_specification_form_modal', [
            'specification'  => null,
            'brands'         => $this->brandService->forSelect(),
            'items'          => $this->specificationService->itemOptions(),
            'policyDefaults' => $this->specificationService->policyDefaults(),
        ]);
    }

    public function store()
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        $result = $this->specificationService->create($this->request->getPost(), $this->currentUserId());

        return $result['success'] ? $this->success(lang('Tire.specificationCreated')) : $this->failure($result);
    }

    public function show(string $hashId)
    {
        if (! $this->canView()) {
            return $this->forbidden();
        }

        $specification = $this->specificationService->findByHashId($hashId);
        if ($specification === null) {
            return $this->response->setStatusCode(404)->setBody('Tire specification not found.');
        }

        return $this->render('App\\Modules\\Tire\\Views\\settings\\partials\\_specification_show_modal', ['specification' => $specification]);
    }

    public function edit(string $hashId)
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        $specification = $this->specificationService->findByHashId($hashId);
        if ($specification === null) {
            return $this->response->setStatusCode(404)->setBody('Tire specification not found.');
        }

        return $this->render('App\\Modules\\Tire\\Views\\settings\\partials\\_specification_form_modal', [
            'specification'  => $specification,
            'brands'         => $this->brandService->forSelect($specification->brand_hash_id),
            'items'          => $this->specificationService->itemOptions(),
            'policyDefaults' => $this->specificationService->policyDefaults(),
        ]);
    }

    public function update(string $hashId)
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        $result = $this->specificationService->update($hashId, $this->request->getPost(), $this->currentUserId());

        return $result['success'] ? $this->success(lang('Tire.specificationUpdated')) : $this->failure($result);
    }

    public function deleteModal(string $hashId)
    {
        if (! $this->canDelete()) {
            return $this->forbidden();
        }

        $specification = $this->specificationService->findByHashId($hashId);
        if ($specification === null) {
            return $this->response->setStatusCode(404)->setBody('Tire specification not found.');
        }

        return $this->render('App\\Modules\\Tire\\Views\\settings\\partials\\_specification_delete_modal', ['specification' => $specification]);
    }

    public function remove(string $hashId)
    {
        if (! $this->canDelete()) {
            return $this->forbidden();
        }

        return $this->specificationService->delete($hashId)
            ? $this->success(lang('Tire.specificationRemoved'))
            : $this->failure(['message' => lang('Tire.specificationRemoveFailed')]);
    }

    private function canView(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(
            TireSpecificationPermissions::VIEW,
            TireSpecificationPermissions::EDIT,
            TireSpecificationPermissions::DELETE
        );
    }

    private function canEdit(): bool
    {
        return auth()->user()?->can(TireSpecificationPermissions::EDIT) ?? false;
    }

    private function canDelete(): bool
    {
        return auth()->user()?->can(TireSpecificationPermissions::DELETE) ?? false;
    }

    private function currentUserId(): ?int
    {
        $userId = auth()->id();

        return $userId === null ? null : (int) $userId;
    }

    private function failure(array $result)
    {
        $messages = $result['errors'] ?? [$result['message'] ?? lang('Tire.specificationOperationFailed')];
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
                'tireSpecificationsChanged' => null,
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
