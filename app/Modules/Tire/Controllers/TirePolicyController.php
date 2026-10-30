<?php

declare(strict_types=1);

namespace App\Modules\Tire\Controllers;

use App\Modules\Tire\Constants\TirePolicyPermissions;
use App\Modules\Tire\Constants\TirePositionPermissions;
use App\Modules\Tire\Constants\TireServiceLocationPermissions;
use App\Modules\Tire\Constants\TireBrandPermissions;
use App\Modules\Tire\Constants\TireBrandCategoryPermissions;
use App\Modules\Tire\Constants\TireTypePermissions;
use App\Modules\Tire\Services\TireBrandService;
use App\Modules\Tire\Services\TireBrandCategoryService;
use App\Modules\Tire\Services\TirePolicyService;
use App\Modules\Tire\Services\TirePositionService;
use App\Modules\Tire\Services\TireServiceLocationService;
use App\Modules\Tire\Services\TireTypeService;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/** HTTP boundary for Tire Policy parameter settings. */
class TirePolicyController extends AdminController
{
    protected $theme = 'Admin';

    private TirePolicyService $policyService;
    private TirePositionService $positionService;
    private TireServiceLocationService $serviceLocationService;
    private TireBrandService $brandService;
    private TireBrandCategoryService $brandCategoryService;
    private TireTypeService $typeService;

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);
        helper('form');
        $this->response->setHeader('X-CSRF-TOKEN', csrf_hash());
        $this->policyService   = service('tirePolicyService');
        $this->positionService = service('tirePositionService');
        $this->serviceLocationService = service('tireServiceLocationService');
        $this->brandService = service('tireBrandService');
        $this->brandCategoryService = service('tireBrandCategoryService');
        $this->typeService = service('tireTypeService');
    }

    public function index()
    {
        $canViewPolicy    = $this->canView();
        $canViewPositions = $this->canViewPositions();
        $canViewServiceLocations = $this->canViewServiceLocations();
        $canViewBrands = $this->canViewBrands();
        $canViewBrandCategories = $this->canViewBrandCategories();
        $canViewTypes = $this->canViewTypes();
        if (! $canViewPolicy && ! $canViewPositions && ! $canViewServiceLocations && ! $canViewBrands && ! $canViewBrandCategories && ! $canViewTypes) {
            return $this->forbidden();
        }

        return $this->render('App\Modules\Tire\Views\settings\tire_settings', [
            'parameters'         => $canViewPolicy ? $this->policyService->all() : [],
            'positions'          => $canViewPositions ? $this->positionService->all() : [],
            'serviceLocations'   => $canViewServiceLocations ? $this->serviceLocationService->all() : [],
            'canViewPolicy'      => $canViewPolicy,
            'canViewPositions'   => $canViewPositions,
            'canViewServiceLocations' => $canViewServiceLocations,
            'brands'             => $canViewBrands ? $this->brandService->all() : [],
            'brandCategories'    => $canViewBrandCategories ? $this->brandCategoryService->all() : [],
            'types'              => $canViewTypes ? $this->typeService->all() : [],
            'canViewBrands'      => $canViewBrands,
            'canViewBrandCategories' => $canViewBrandCategories,
            'canViewTypes'       => $canViewTypes,
            'canEdit'            => $this->canEdit(),
            'canDelete'          => $this->canDelete(),
            'canEditPositions'   => $this->canEditPositions(),
            'canDeletePositions' => $this->canDeletePositions(),
            'canEditServiceLocations' => $this->canEditServiceLocations(),
            'canDeleteServiceLocations' => $this->canDeleteServiceLocations(),
            'canEditBrands'      => $this->canEditBrands(),
            'canDeleteBrands'   => $this->canDeleteBrands(),
            'canEditBrandCategories' => $this->canEditBrandCategories(),
            'canDeleteBrandCategories' => $this->canDeleteBrandCategories(),
            'canEditTypes'       => $this->canEditTypes(),
            'canDeleteTypes'     => $this->canDeleteTypes(),
        ]);
    }

    public function table()
    {
        if (! $this->canView()) {
            return $this->forbidden();
        }

        return $this->render('App\Modules\Tire\Views\settings\partials\_table', [
            'parameters' => $this->policyService->all(),
            'canEdit'   => $this->canEdit(),
            'canDelete' => $this->canDelete(),
        ]);
    }

    public function add()
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        return $this->render('App\Modules\Tire\Views\settings\partials\_form_modal', [
            'parameter' => null,
            'units'     => $this->policyService->unitsForSelect(),
        ]);
    }

    public function show(string $hashId)
    {
        if (! $this->canView()) {
            return $this->forbidden();
        }

        $parameter = $this->policyService->findByHashId($hashId);
        if ($parameter === null) {
            return $this->response->setStatusCode(404)->setBody('Tire policy parameter not found.');
        }

        return $this->render('App\\Modules\\Tire\\Views\\settings\\partials\\_show_modal', [
            'parameter' => $parameter,
        ]);
    }

    public function store()
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        $result = $this->policyService->create($this->request->getPost(), $this->currentUserId());
        if (! $result['success']) {
            return $this->failure($result);
        }

        return $this->success('Tire policy parameter created successfully.');
    }

    public function edit(string $hashId)
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        $parameter = $this->policyService->findByHashId($hashId);
        if ($parameter === null) {
            return $this->response->setStatusCode(404)->setBody('Tire policy parameter not found.');
        }

        return $this->render('App\Modules\Tire\Views\settings\partials\_form_modal', [
            'parameter' => $parameter,
            'units'     => $this->policyService->unitsForSelect((int) ($parameter->unit_id ?? 0) ?: null),
        ]);
    }

    public function update(string $hashId)
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        $result = $this->policyService->update($hashId, $this->request->getPost(), $this->currentUserId());
        if (! $result['success']) {
            return $this->failure($result);
        }

        return $this->success('Tire policy parameter updated successfully.');
    }

    public function deleteModal(string $hashId)
    {
        if (! $this->canDelete()) {
            return $this->forbidden();
        }

        $parameter = $this->policyService->findByHashId($hashId);
        if ($parameter === null) {
            return $this->response->setStatusCode(404)->setBody('Tire policy parameter not found.');
        }

        return $this->render('App\Modules\Tire\Views\settings\partials\_delete_modal', [
            'parameter' => $parameter,
        ]);
    }

    public function remove(string $hashId)
    {
        if (! $this->canDelete()) {
            return $this->forbidden();
        }

        if (! $this->policyService->delete($hashId)) {
            return $this->failure(['message' => 'Tire policy parameter could not be removed.']);
        }

        return $this->success('Tire policy parameter removed successfully.');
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

        $result = $this->policyService->setActive($hashId, (int) $status, $this->currentUserId());
        if (! $result['success']) {
            return $this->failure($result);
        }

        if ($this->isHtmxRequest()) {
            $this->response->setHeader('HX-Trigger', json_encode([
                'tirePolicyChanged'           => null,
                'tireBrandCategoriesChanged' => null,
                'tireBrandsChanged'          => null,
                'tireTypesChanged'           => null,
            ], JSON_THROW_ON_ERROR));

            return $this->response->setBody(alert('success', lang('Tire.statusUpdated')));
        }

        return redirect()->to(url_to('tire-policy-settings'))->with('message', lang('Tire.statusUpdated'));
    }

    private function canView(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(
            TirePolicyPermissions::VIEW,
            TirePolicyPermissions::EDIT,
            TirePolicyPermissions::DELETE
        );
    }

    private function canEdit(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(TirePolicyPermissions::EDIT);
    }

    private function canDelete(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(TirePolicyPermissions::DELETE);
    }

    private function canViewPositions(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(
            TirePositionPermissions::VIEW,
            TirePositionPermissions::EDIT,
            TirePositionPermissions::DELETE
        );
    }

    private function canEditPositions(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(TirePositionPermissions::EDIT);
    }

    private function canDeletePositions(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(TirePositionPermissions::DELETE);
    }

    private function canViewServiceLocations(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(
            TireServiceLocationPermissions::VIEW,
            TireServiceLocationPermissions::EDIT,
            TireServiceLocationPermissions::DELETE
        );
    }

    private function canEditServiceLocations(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(TireServiceLocationPermissions::EDIT);
    }

    private function canDeleteServiceLocations(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(TireServiceLocationPermissions::DELETE);
    }

    private function canViewBrands(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(
            TireBrandPermissions::VIEW,
            TireBrandPermissions::EDIT,
            TireBrandPermissions::DELETE
        );
    }

    private function canEditBrands(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(TireBrandPermissions::EDIT);
    }

    private function canDeleteBrands(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(TireBrandPermissions::DELETE);
    }

    private function canViewBrandCategories(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(
            TireBrandCategoryPermissions::VIEW,
            TireBrandCategoryPermissions::EDIT,
            TireBrandCategoryPermissions::DELETE
        );
    }

    private function canEditBrandCategories(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(TireBrandCategoryPermissions::EDIT);
    }

    private function canDeleteBrandCategories(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(TireBrandCategoryPermissions::DELETE);
    }

    private function canViewTypes(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(
            TireTypePermissions::VIEW,
            TireTypePermissions::EDIT,
            TireTypePermissions::DELETE
        );
    }

    private function canEditTypes(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(TireTypePermissions::EDIT);
    }

    private function canDeleteTypes(): bool
    {
        $user = auth()->user();

        return $user !== null && $user->can(TireTypePermissions::DELETE);
    }

    private function currentUserId(): ?int
    {
        $userId = auth()->id();

        return $userId === null ? null : (int) $userId;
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
                'closeModal'        => null,
                'tirePolicyChanged'           => null,
                'tireBrandCategoriesChanged' => null,
                'tireBrandsChanged'          => null,
                'tireTypesChanged'           => null,
            ], JSON_THROW_ON_ERROR));

            return $this->response->setBody(alert('success', $message));
        }

        return redirect()->to(url_to('tire-policy-settings'))->with('message', $message);
    }

    private function isHtmxRequest(): bool
    {
        return $this->request->getHeaderLine('HX-Request') === 'true';
    }
}
