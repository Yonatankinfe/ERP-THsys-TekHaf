<?php

declare(strict_types=1);

namespace App\Modules\Tire\Controllers;

use App\Modules\Tire\Constants\TireMasterPermissions;
use App\Modules\Tire\Constants\TireDashboardPermissions;
use App\Modules\Tire\Constants\TireMasterValues;
use App\Modules\Tire\Constants\TireAssignmentPermissions;
use App\Modules\Tire\Constants\TireViews;
use App\Modules\Tire\Services\TireMasterService;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/** Web screens and authorization boundary for individual tire records. */
class TireMasterController extends AdminController
{
    protected $theme = 'Admin';

    private TireMasterService $tireService;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger): void
    {
        parent::initController($request, $response, $logger);
        helper('form');
        $this->response->setHeader(config('Security')->headerName, csrf_hash());
        $this->tireService = service('tireMasterService');
    }

    public function listing()
    {
        if (! $this->canView()) {
            return $this->forbidden();
        }

        $filters = $this->request->getGet();
        $options = $this->tireService->listFilterOptions();

        $viewData = [
            'records' => [],
            'total' => 0,
            'filters' => $filters,
            'brands' => $options['brands'],
            'tireTypes' => $options['tireTypes'],
            'suppliers' => $options['suppliers'],
            'locations' => $options['locations'],
            'vehicles' => $options['vehicles'],
            'statuses' => [...TireMasterValues::LIFECYCLE_STATUSES, ...TireMasterValues::LEGACY_LIFECYCLE_STATUSES],
            'conditions' => TireMasterValues::CONDITION_STATUSES,
            'sourceTypes' => TireMasterValues::SOURCE_TYPES,
            'summary' => $this->tireService->dashboardSummary(),
            'canCreate' => $this->canCreate(),
            'canViewDashboard' => TireDashboardPermissions::allows(auth()->user()),
            'canEdit' => $this->canEdit(),
            'longStorageDays' => $this->tireService->longStorageDays(),
        ];

        return $this->render(TireViews::TIRE_MASTER_LIST, $viewData);
    }

    /** Return the filtered Tire Master rows for the list DataTable. */
    public function listData()
    {
        if (! $this->canView()) {
            return $this->response->setJSON(['data' => [], 'total' => 0])->setStatusCode(403);
        }

        $result = $this->tireService->listTires($this->request->getGet());
        $rows = array_map(static function (object $tire): array {
            $condition = (string) ($tire->condition_status ?? '');
            $conditionLabelKey = TireMasterValues::CONDITION_LABEL_KEYS[$condition] ?? null;
            $hashId = (string) ($tire->hash_id ?? '');
            $isDeleted = ($tire->deleted_at ?? null) !== null;

            return [
                'hashId' => $hashId,
                'serialNo' => (string) ($tire->serial_no ?? ''),
                'barcode' => (string) ($tire->barcode ?? ''),
                'isDeleted' => $isDeleted,
                'brandName' => (string) ($tire->brand_name ?? ''),
                'tireSize' => (string) ($tire->tire_size ?? ''),
                'plyRating' => (string) ($tire->ply_rating ?? ''),
                'pattern' => (string) ($tire->pattern ?? ''),
                'itemCode' => (string) ($tire->item_code ?? ''),
                'itemTitle' => (string) ($tire->item_title ?? ''),
                'conditionStatus' => $condition,
                'conditionLabel' => $conditionLabelKey === null ? ucwords(strtolower(str_replace('_', ' ', $condition))) : lang('Tire.' . $conditionLabelKey),
                'isActive' => (bool) ($tire->is_active ?? false),
                'vehiclePlate' => $tire->current_vehicle_plate_number ?? null,
                'positionCode' => $tire->current_position_position_code ?? null,
                'totalLifeKm' => (float) ($tire->display_total_life_km ?? $tire->total_life_km ?? 0),
                'warehouseName' => (string) ($tire->warehouse_name ?? ''),
                'locationName' => (string) ($tire->warehouse_location_name ?? ''),
                'receivedDate' => (string) ($tire->received_date ?? ''),
                'longStorage' => (bool) ($tire->long_storage_flag ?? false),
                'showUrl' => $isDeleted ? '#' : url_to('tire-master-show', $hashId),
                'quickViewUrl' => $isDeleted ? null : url_to('tire-master-quick-view', $hashId),
                'editUrl' => $isDeleted ? null : url_to('tire-master-edit', $hashId),
            ];
        }, $result['records']);

        return $this->response
            ->setHeader('Cache-Control', 'no-store')
            ->setJSON(['data' => $rows, 'total' => (int) $result['total'], 'canEdit' => $this->canEdit()]);
    }

    public function create()
    {
        if (! $this->canCreate()) {
            return $this->forbidden();
        }

        return $this->renderForm(null);
    }

    public function store()
    {
        if (! $this->canCreate()) {
            return $this->forbidden();
        }

        $result = $this->tireService->createTire($this->tireFormInput(), $this->currentUserId());
        if (! $result['success']) {
            if ($this->isHtmxRequest()) {
                return $this->validationAlert($result);
            }

            return redirect()->back()->withInput()->with('errors', $result['errors'] ?? [$result['message'] ?? 'The tire could not be saved.']);
        }

        $redirectUrl = url_to('tire-master-show', $result['hash_id']);
        if ($this->isHtmxRequest()) {
            session()->setFlashdata('message', 'Tire registered successfully.');

            return $this->response->setHeader('HX-Redirect', $redirectUrl)->setBody('');
        }

        return redirect()->to($redirectUrl)->with('message', 'Tire registered successfully.');
    }

    public function show(string $hashId)
    {
        if (! $this->canView()) {
            return $this->forbidden();
        }

        $tire = $this->tireService->findTireByHashId($hashId);
        if ($tire === null) {
            return $this->response->setStatusCode(404)->setBody('Tire record not found.');
        }

        return $this->render(TireViews::TIRE_MASTER_SHOW, [
            'tire' => $tire,
            'currentAssignment' => service('tireAssignmentService')->currentAssignment((int) $tire->id),
            'assignmentHistory' => service('tireAssignmentService')->assignmentHistory((int) $tire->id),
            'statusHistory' => $this->tireService->statusHistory((int) $tire->id),
            'activityHistory' => $this->tireService->activityHistory((int) $tire->id),
            'activityTireHashId' => $tire->hash_id,
            'canViewAssignments' => auth()->user()?->can(TireAssignmentPermissions::VIEW) ?? false,
            'canViewTireActivity' => auth()->user()?->can(TireAssignmentPermissions::ACTIVITY_VIEW) ?? false,
            'canCommentActivity' => auth()->user()?->can(TireAssignmentPermissions::ACTIVITY_COMMENT) ?? false,
            'canAssignTire' => auth()->user()?->can(TireAssignmentPermissions::CREATE) ?? false,
            'canRemoveAssignment' => auth()->user()?->can(TireAssignmentPermissions::REMOVE) ?? false,
            'canReassignTire' => auth()->user()?->can(TireAssignmentPermissions::REASSIGN) ?? false,
            'canEdit' => $this->canEdit(),
            'canDelete' => $this->canDelete(),
            'longStorageDays' => $this->tireService->longStorageDays(),
        ]);
    }

    public function quickView(string $hashId)
    {
        if (! $this->canView()) {
            return $this->forbidden();
        }

        $tire = $this->tireService->findTireByHashId($hashId);
        if ($tire === null || $tire->deleted_at !== null) {
            return $this->response->setStatusCode(404)->setBody('Tire record not found.');
        }

        return $this->render(TireViews::TIRE_MASTER_QUICK_VIEW, [
            'tire' => $tire,
            'canEdit' => $this->canEdit(),
        ]);
    }

    public function edit(string $hashId)
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        $tire = $this->tireService->findTireByHashId($hashId);
        if ($tire === null) {
            return $this->response->setStatusCode(404)->setBody('Tire record not found.');
        }

        return $this->renderForm($tire);
    }

    public function update(string $hashId)
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        $result = $this->tireService->updateTire($hashId, $this->tireFormInput(), $this->currentUserId(), $this->canCorrectSerial());
        if (! $result['success']) {
            if ($this->isHtmxRequest()) {
                return $this->validationAlert($result);
            }

            return redirect()->back()->withInput()->with('errors', $result['errors'] ?? [$result['message'] ?? 'The tire could not be updated.']);
        }

        $redirectUrl = url_to('tire-master-show', $hashId);
        if ($this->isHtmxRequest()) {
            session()->setFlashdata('message', 'Tire updated successfully.');

            return $this->response->setHeader('HX-Redirect', $redirectUrl)->setBody('');
        }

        return redirect()->to($redirectUrl)->with('message', 'Tire updated successfully.');
    }

    public function addActivityComment(string $hashId)
    {
        if (! (auth()->user()?->can(TireAssignmentPermissions::ACTIVITY_COMMENT) ?? false)) {
            return $this->forbidden();
        }

        $result = $this->tireService->addActivityComment(
            $hashId,
            (string) $this->request->getPost('comment'),
            $this->currentUserId()
        );
        $tire = $this->tireService->findTireByHashId($hashId);
        if ($tire === null) {
            return $this->response->setStatusCode(404)->setBody('Tire record not found.');
        }

        $fragment = view('App\\Modules\\Tire\\Views\\tire_master\\_activity_log', [
            'activityHistory' => $this->tireService->activityHistory((int) $tire->id),
            'activityTireHashId' => $tire->hash_id,
            'canCommentActivity' => true,
        ]);

        if (! $result['success']) {
            if ($this->isHtmxRequest()) {
                return $this->response->setStatusCode(422)->setBody($fragment . alert('danger', $result['message'] ?? lang('Tire.activityCommentFailed')));
            }

            return redirect()->back()->withInput()->with('error', $result['message'] ?? lang('Tire.activityCommentFailed'));
        }

        if ($this->isHtmxRequest()) {
            return $this->response->setBody($fragment . alert('success', lang('Tire.activityCommentSaved')));
        }

        return redirect()->back()->with('message', lang('Tire.activityCommentSaved'));
    }

    public function deactivate(string $hashId)
    {
        if (! $this->canEdit()) {
            return $this->forbidden();
        }

        $success = $this->tireService->deactivateTire($hashId, $this->currentUserId());
        if ($this->isHtmxRequest()) {
            $tire = $this->tireService->findTireByHashId($hashId);
            $event = $success ? 'tireDeactivated' : 'tireDeactivationFailed';
            $payload = [
                $event => [
                    'hashId' => $hashId,
                    'lifecycleStatus' => $tire->lifecycle_status ?? '',
                    'message' => lang($success ? 'Tire.tireDeactivated' : 'Tire.tireDeactivationFailed'),
                ],
            ];

            return $this->response
                ->setHeader('HX-Trigger', json_encode($payload, JSON_THROW_ON_ERROR))
                ->setStatusCode(204)
                ->setBody('');
        }

        return $success
            ? redirect()->to(url_to('tire-master-list'))->with('message', lang('Tire.tireDeactivated'))
            : redirect()->back()->with('error', lang('Tire.tireDeactivationFailed'));
    }

    public function delete(string $hashId)
    {
        if (! $this->canDelete()) {
            return $this->forbidden();
        }

        return $this->tireService->deleteTire($hashId, $this->currentUserId())
            ? redirect()->to(url_to('tire-master-list'))->with('message', 'Tire was removed from active records.')
            : redirect()->back()->with('error', 'Tire could not be removed.');
    }

    private function renderForm(?object $tire)
    {
        $options = $this->tireService->formOptions($tire);
        $assignmentService = service('tireAssignmentService');
        $selectedType = null;
        foreach ($options['tireTypes'] as $type) {
            if ($tire !== null && (int) $type->id === (int) $tire->tire_type_id) {
                $selectedType = $type;
                break;
            }
        }

        return $this->render(TireViews::TIRE_MASTER_FORM, [
            'tire' => $tire,
            'activityHistory' => $tire === null ? [] : $this->tireService->activityHistory((int) $tire->id),
            'activityTireHashId' => $tire?->hash_id,
            'canCommentActivity' => $tire !== null && (auth()->user()?->can(TireAssignmentPermissions::ACTIVITY_COMMENT) ?? false),
            'currentAssignment' => $tire === null ? null : $assignmentService->currentAssignment((int) $tire->id),
            'employees' => $assignmentService->activeEmployeeOptions(),
            'tireTypes' => $options['tireTypes'],
            'suppliers' => $options['suppliers'],
            'locations' => $options['locations'],
            'vehicles' => $options['vehicles'],
            'positions' => $options['positions'],
            'selectedType' => $selectedType,
            'selectedTireId' => (string) $this->request->getGet('tire_id'),
            'statuses' => TireMasterValues::LIFECYCLE_STATUSES,
            'conditions' => TireMasterValues::CONDITION_STATUSES,
            'sourceTypes' => TireMasterValues::SOURCE_TYPES,
            'isLocked' => $tire !== null && $this->tireService->isLocked((int) $tire->id),
            'canCorrectSerial' => $this->canCorrectSerial(),
            'longStorageDays' => $this->tireService->longStorageDays(),
        ]);
    }

    private function isHtmxRequest(): bool
    {
        return strtolower($this->request->getHeaderLine('HX-Request')) === 'true';
    }

    /** @return array<string, mixed> */
    private function tireFormInput(): array
    {
        $input = $this->request->getPost();

        return is_array($input) ? $input : [];
    }

    private function validationAlert(array $result)
    {
        $messages = array_values(array_filter(array_map(
            static fn ($message): string => trim((string) $message),
            (array) ($result['errors'] ?? [])
        )));
        if ($messages === []) {
            $messages[] = trim((string) ($result['message'] ?? '')) ?: lang('Tire.checkTireDetails');
        }

        return $this->response
            ->setStatusCode(200)
            ->setContentType('text/html')
            ->setBody(alert('danger', implode(' ', $messages)));
    }

    private function canView(): bool
    {
        return auth()->user()?->can(TireMasterPermissions::VIEW) ?? false;
    }

    private function canCreate(): bool
    {
        return auth()->user()?->can(TireMasterPermissions::CREATE) ?? false;
    }

    private function canEdit(): bool
    {
        return auth()->user()?->can(TireMasterPermissions::EDIT) ?? false;
    }

    private function canDelete(): bool
    {
        return auth()->user()?->can(TireMasterPermissions::DELETE) ?? false;
    }

    private function canCorrectSerial(): bool
    {
        return auth()->user()?->inGroup('admin', 'superadmin') ?? false;
    }

    private function currentUserId(): ?int
    {
        $userId = auth()->id();

        return $userId === null ? null : (int) $userId;
    }

    private function forbidden(): ResponseInterface
    {
        $message = lang('Bonfire.notAuthorized');
        session()->setFlashdata('error', $message);

        return redirect()->to(ADMIN_AREA)->with('error', $message);
    }
}
