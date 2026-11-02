<?php

declare(strict_types=1);

namespace App\Modules\Tire\Controllers;

use App\Modules\Tire\Constants\TireBrandCategoryPermissions;
use App\Modules\Tire\Constants\TirePolicyBases;
use App\Modules\Tire\Constants\TireViews;
use App\Modules\Tire\Services\TireBrandCategoryService;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/** HTTP boundary for Tire Brand Category CRUD. */
class TireBrandCategoryController extends AdminController
{
    protected $theme = 'Admin';

    private TireBrandCategoryService $categoryService;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger): void
    {
        parent::initController($request, $response, $logger);
        helper('form');
        $this->response->setHeader('X-CSRF-TOKEN', csrf_hash());
        $this->categoryService = service('tireBrandCategoryService');
    }

    public function table()
    {
        if (! $this->canView()) {
            return $this->forbidden();
        }

        return $this->render(TireViews::PARTIALS . '_brand_categories_table', [
            'categories' => $this->categoryService->all(),
            'canEdit'    => $this->canEdit(),
            'canDelete'  => $this->canDelete(),
        ]);
    }

    public function add()
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        return $this->render(TireViews::PARTIALS . '_brand_category_form_modal', [
            'category'       => null,
            'policyDefaults' => [
                TirePolicyBases::PREMIUM => $this->categoryService->policyDefaultsForBasis(TirePolicyBases::PREMIUM),
                TirePolicyBases::CHINA   => $this->categoryService->policyDefaultsForBasis(TirePolicyBases::CHINA),
            ],
        ]);
    }

    public function store()
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        $result = $this->categoryService->create($this->request->getPost(), $this->currentUserId());

        return $result['success'] ? $this->success(lang('Tire.categoryCreated')) : $this->failure($result);
    }

    public function show(string $hashId)
    {
        if (! $this->canView()) {
            return $this->forbidden();
        }

        $category = $this->categoryService->findByHashId($hashId);
        if ($category === null) {
            return $this->response->setStatusCode(404)->setBody('Tire brand category not found.');
        }

        return $this->render(TireViews::PARTIALS . '_brand_category_show_modal', [
            'category' => $category,
        ]);
    }

    public function edit(string $hashId)
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        $category = $this->categoryService->findByHashId($hashId);
        if ($category === null) {
            return $this->response->setStatusCode(404)->setBody('Tire brand category not found.');
        }

        return $this->render(TireViews::PARTIALS . '_brand_category_form_modal', [
            'category'       => $category,
            'policyDefaults' => [
                TirePolicyBases::PREMIUM => $this->categoryService->policyDefaultsForBasis(TirePolicyBases::PREMIUM),
                TirePolicyBases::CHINA   => $this->categoryService->policyDefaultsForBasis(TirePolicyBases::CHINA),
            ],
        ]);
    }

    public function update(string $hashId)
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        $result = $this->categoryService->update($hashId, $this->request->getPost(), $this->currentUserId());

        return $result['success'] ? $this->success(lang('Tire.categoryUpdated')) : $this->failure($result);
    }

    public function deleteModal(string $hashId)
    {
        if (! $this->canDelete()) {
            return $this->forbidden();
        }

        $category = $this->categoryService->findByHashId($hashId);
        if ($category === null) {
            return $this->response->setStatusCode(404)->setBody('Tire brand category not found.');
        }

        return $this->render(TireViews::PARTIALS . '_brand_category_delete_modal', [
            'category' => $category,
        ]);
    }

    public function remove(string $hashId)
    {
        if (! $this->canDelete()) {
            return $this->forbidden();
        }

        $result = $this->categoryService->delete($hashId);

        return $result['success'] ? $this->success(lang('Tire.categoryRemoved')) : $this->failure($result);
    }

    public function toggleStatus(string $hashId)
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        $status = $this->request->getPost('is_active');
        if (! in_array($status, ['0', '1', 0, 1], true)) {
            return $this->failure(['errors' => [lang('Tire.invalidStatus')]]);
        }

        $result = $this->categoryService->setActive($hashId, (int) $status, $this->currentUserId());
        if (! $result['success']) {
            return $this->failure($result);
        }

        if ($this->isHtmxRequest()) {
            $this->response->setHeader('HX-Trigger', json_encode([
                'tireBrandCategoriesChanged' => null,
                'tireBrandsChanged'          => null,
            ], JSON_THROW_ON_ERROR));

            return $this->response->setBody(alert('success', lang('Tire.categoryStatusUpdated')));
        }

        return redirect()->to(url_to('tire-policy-settings'))->with('message', lang('Tire.categoryStatusUpdated'));
    }

    private function canView(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(
            TireBrandCategoryPermissions::VIEW,
            TireBrandCategoryPermissions::EDIT,
            TireBrandCategoryPermissions::DELETE
        );
    }

    private function canEdit(): bool
    {
        return auth()->user()?->can(TireBrandCategoryPermissions::EDIT) ?? false;
    }

    private function canDelete(): bool
    {
        return auth()->user()?->can(TireBrandCategoryPermissions::DELETE) ?? false;
    }

    private function currentUserId(): ?int
    {
        $userId = auth()->id();

        return $userId === null ? null : (int) $userId;
    }

    private function failure(array $result)
    {
        $messages = $result['errors'] ?? [$result['message'] ?? lang('Tire.categoryOperationFailed')];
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
                'closeModal'               => null,
                'tireBrandCategoriesChanged' => null,
                'tireBrandsChanged'          => null,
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
