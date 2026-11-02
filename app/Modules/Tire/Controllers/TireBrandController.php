<?php

declare(strict_types=1);

namespace App\Modules\Tire\Controllers;

use App\Modules\Tire\Constants\TireBrandPermissions;
use App\Modules\Tire\Constants\TireViews;
use App\Modules\Tire\Entities\TireBrand;
use App\Modules\Tire\Services\TireBrandCategoryService;
use App\Modules\Tire\Services\TireBrandService;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/** HTTP boundary for Tire Brand CRUD. */
class TireBrandController extends AdminController
{
    protected $theme = 'Admin';

    private TireBrandService $brandService;
    private TireBrandCategoryService $categoryService;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger): void
    {
        parent::initController($request, $response, $logger);
        helper('form');
        $this->response->setHeader('X-CSRF-TOKEN', csrf_hash());
        $this->brandService    = service('tireBrandService');
        $this->categoryService = service('tireBrandCategoryService');
    }

    public function table()
    {
        if (! $this->canView()) {
            return $this->forbidden();
        }

        return $this->render(TireViews::PARTIALS . '_brands_table', [
            'brands'    => $this->brandService->all(),
            'canEdit'   => $this->canEdit(),
            'canDelete' => $this->canDelete(),
        ]);
    }

    public function add()
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        return $this->renderBrandForm(null);
    }

    public function store()
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        $result = $this->brandService->create($this->request->getPost(), $this->currentUserId());

        return $result['success']
            ? $this->success(lang('Tire.brandCreated'))
            : $this->failure($result, url_to('tire-policy-settings') . '?tab=brands');
    }

    public function show(string $hashId)
    {
        if (! $this->canView()) {
            return $this->forbidden();
        }

        $brand = $this->brandService->findByHashId($hashId);
        if ($brand === null) {
            return $this->response->setStatusCode(404)->setBody('Tire brand not found.');
        }

        return $this->render(TireViews::PARTIALS . '_brand_show_modal', ['brand' => $brand]);
    }

    public function edit(string $hashId)
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        $brand = $this->brandService->findByHashId($hashId);
        if ($brand === null) {
            return $this->response->setStatusCode(404)->setBody('Tire brand not found.');
        }

        $category = $this->categoryService->findById((int) $brand->category_id);

        return $this->renderBrandForm($brand, $category?->hash_id);
    }

    public function update(string $hashId)
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        $result = $this->brandService->update($hashId, $this->request->getPost(), $this->currentUserId());

        return $result['success']
            ? $this->success(lang('Tire.brandUpdated'))
            : $this->failure($result, url_to('tire-policy-settings') . '?tab=brands');
    }

    public function deleteModal(string $hashId)
    {
        if (! $this->canDelete()) {
            return $this->forbidden();
        }

        $brand = $this->brandService->findByHashId($hashId);
        if ($brand === null) {
            return $this->response->setStatusCode(404)->setBody('Tire brand not found.');
        }

        return $this->render(TireViews::PARTIALS . '_brand_delete_modal', ['brand' => $brand]);
    }

    public function remove(string $hashId)
    {
        if (! $this->canDelete()) {
            return $this->forbidden();
        }

        return $this->brandService->delete($hashId)
            ? $this->success(lang('Tire.brandRemoved'))
            : $this->failure(['message' => lang('Tire.brandRemoveFailed')]);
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

        $result = $this->brandService->setActive($hashId, (int) $status, $this->currentUserId());
        if (! $result['success']) {
            return $this->failure($result);
        }

        if ($this->isHtmxRequest()) {
            $this->response->setHeader('HX-Trigger', json_encode([
                'tireBrandsChanged' => null,
                'tireSpecificationsChanged'  => null,
            ], JSON_THROW_ON_ERROR));

            return $this->response->setBody(alert('success', lang('Tire.brandStatusUpdated')));
        }

        return redirect()->to(url_to('tire-policy-settings') . '?tab=brands')->with('message', lang('Tire.brandStatusUpdated'));
    }

    private function canView(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(TireBrandPermissions::VIEW, TireBrandPermissions::EDIT, TireBrandPermissions::DELETE);
    }

    private function canEdit(): bool
    {
        return auth()->user()?->can(TireBrandPermissions::EDIT) ?? false;
    }

    private function canDelete(): bool
    {
        return auth()->user()?->can(TireBrandPermissions::DELETE) ?? false;
    }

    private function currentUserId(): ?int
    {
        $userId = auth()->id();

        return $userId === null ? null : (int) $userId;
    }

    private function failure(array $result, ?string $redirectUrl = null)
    {
        $messages = $result['errors'] ?? [$result['message'] ?? lang('Tire.brandOperationFailed')];
        $message  = implode(' ', array_map(static fn ($error): string => (string) $error, $messages));

        if ($this->isHtmxRequest()) {
            return $this->response->setStatusCode(422)->setBody(alert('danger', $message));
        }

        return redirect()->to($redirectUrl ?? previous_url())->withInput()->with('errors', $messages);
    }

    private function success(string $message)
    {
        if ($this->isHtmxRequest()) {
            $this->response->setHeader('HX-Trigger', json_encode([
                'closeModal'       => null,
                'tireBrandsChanged' => null,
                'tireSpecificationsChanged' => null,
            ], JSON_THROW_ON_ERROR));

            return $this->response->setBody(alert('success', $message));
        }

        return redirect()->to(url_to('tire-policy-settings') . '?tab=brands')->with('message', $message);
    }

    private function renderBrandForm(?TireBrand $brand, ?string $selectedCategoryHash = null)
    {
        $view = TireViews::BRAND_FORM_MODAL;

        return $this->render($view, [
            'brand'                => $brand,
            'categories'           => $this->categoryService->forSelect($selectedCategoryHash),
            'selectedCategoryHash' => $selectedCategoryHash,
        ]);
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
