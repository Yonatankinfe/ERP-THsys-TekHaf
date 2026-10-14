<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Controllers;

use App\Modules\Bsc\Models\BscDepartmentVersionsModel;
use App\Modules\Bsc\Models\BscEmployeeVersionsModel;
use App\Modules\Bsc\Services\EmployeeKpiService;
use App\Modules\Bsc\Services\ScorecardService;
use Bonfire\Core\AdminController;
use CodeIgniter\Exceptions\PageForbiddenException;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BscEmployeeKpisController
 *
 * Thin HTTP orchestration for assigning employees to locked department KPIs,
 * managing Work Breakdown Structure (WBS) performance tracking, and employee versioning.
 *
 * Standards:
 * - 7.1 Thin controller: HTTP request/response orchestration only
 * - 10. Authorization enforced server-side
 */
class BscEmployeeKpisController extends AdminController
{
    protected $theme      = 'Admin';
    protected $viewPrefix = 'App\Modules\Bsc\Views\\';

    private EmployeeKpiService $employeeKpiService;
    private ScorecardService $scorecardService;

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);

        $this->employeeKpiService = new EmployeeKpiService();
        $this->scorecardService   = service('scorecardService');
    }

    /**
     * Renders the employee assignment and WBS workspace for a locked department KPI.
     */
    public function index(string $hashId, ?string $deptVersionHash = null, ?string $empVersionHash = null)
    {
        $departmentIds = $this->requireHeadDepartments();

        $data = $this->employeeKpiService->getAssignmentBoardData(
            $hashId,
            $departmentIds,
            $deptVersionHash,
            $empVersionHash
        );

        if (! $data['found']) {
            if ($data['reason'] === 'not_locked') {
                return redirect()->to($data['backUrl'] ?? site_url(ADMIN_AREA . '/bsc/department-kpi/' . $hashId))
                    ->with('error', $data['error'] ?? 'Department KPIs must be published and locked before assigning employees.');
            }

            return redirect()->to(site_url(ADMIN_AREA . '/bsc/department-kpi/' . $hashId))
                ->with('error', $data['error'] ?? 'Could not load employee assignment workspace.');
        }

        $activeDeptHash = (string) ($data['deptVersion']['hashId'] ?? '');
        $activeEmpHash  = (string) ($data['empVersion']['hashId'] ?? '');

        $baseUrl = site_url(ADMIN_AREA . '/bsc/department-kpi/' . $hashId . '/version/' . $activeDeptHash . '/assign-employees');

        $saveUrl = $baseUrl . '/emp-version/' . $activeEmpHash . '/save';
        $createVersionUrl = $baseUrl . '/create-version';
        $publishVersionUrl = $baseUrl . '/emp-version/' . $activeEmpHash . '/publish';
        $versionSwitchBaseUrl = $baseUrl . '/emp-version/';

        $backUrl = site_url(ADMIN_AREA . '/bsc/department-kpi/' . $hashId . '/version/' . $activeDeptHash);
        $empBaseUrl = $this->eaBaseUrl($hashId, $activeDeptHash, $activeEmpHash);

        return $this->render($this->viewPrefix . 'bsc_employee_assign', array_merge($data, [
            'saveUrl'              => $saveUrl,
            'createVersionUrl'     => $createVersionUrl,
            'publishVersionUrl'    => $publishVersionUrl,
            'versionSwitchBaseUrl' => $versionSwitchBaseUrl,
            'backUrl'              => $backUrl,
            'adminUrl'             => site_url(ADMIN_AREA . '/bsc/'),
            'taskModalBaseUrl'     => $empBaseUrl . '/task-modal',
            'taskStoreUrl'         => $empBaseUrl . '/task-store',
            'taskEditBaseUrl'      => $empBaseUrl . '/task-edit',
            'taskDeleteBaseUrl'    => $empBaseUrl . '/task-delete',
        ]));
    }

    /**
     * Saves employee assignments with change detection and automatic versioning.
     */
    public function save(string $hashId, ?string $deptVersionHash = null, ?string $empVersionHash = null)
    {
        $departmentIds = $this->requireHeadDepartments();

        $result = $this->employeeKpiService->saveAssignments(
            $hashId,
            $departmentIds,
            (array) $this->request->getPost(),
            $this->currentUserId(),
            $deptVersionHash,
            $empVersionHash
        );

        $activeDeptHash = $deptVersionHash ?? '';
        $targetUrl = $activeDeptHash !== ''
            ? site_url(ADMIN_AREA . '/bsc/department-kpi/' . $hashId . '/version/' . $activeDeptHash . '/assign-employees')
            : site_url(ADMIN_AREA . '/bsc/department-kpi/' . $hashId . '/assign-employees');

        if ($empVersionHash !== null && $empVersionHash !== '') {
            $targetUrl .= '/emp-version/' . $empVersionHash;
        }

        if (! $result['success']) {
            if ($result['no_changes'] ?? false) {
                return redirect()->to($targetUrl)
                    ->with('error', 'No changes detected. A new employee KPI version is only created when changes exist.');
            }

            return redirect()->to($targetUrl)->withInput()
                ->with('error', implode(' ', $result['errors']));
        }

        if (($result['new_version'] ?? false) && isset($result['empVersion']['hash_id'])) {
            $newTargetUrl = site_url(ADMIN_AREA . '/bsc/department-kpi/' . $hashId . '/version/' . $activeDeptHash . '/assign-employees/emp-version/' . (string) $result['empVersion']['hash_id']);

            return redirect()->to($newTargetUrl)->with('message', $result['message']);
        }

        return redirect()->to($targetUrl)->with('message', $result['message'] ?? 'Assignments saved successfully.');
    }

    /**
     * Explicitly creates a new employee version draft from the latest published version.
     */
    public function createVersion(string $hashId, ?string $deptVersionHash = null)
    {
        $departmentIds = $this->requireHeadDepartments();

        $deptVer = model(BscDepartmentVersionsModel::class)->findByHashId($deptVersionHash ?? '');
        if ($deptVer === null) {
            return redirect()->to(site_url(ADMIN_AREA . '/bsc/department-kpi/' . $hashId))
                ->with('error', 'Department version not found.');
        }

        if (! in_array((int) $deptVer['department_id'], $departmentIds, true)) {
            throw PageForbiddenException::forPageNotFound();
        }

        $changeReason = (string) $this->request->getPost('change_reason');

        $result = $this->employeeKpiService->createEmployeeVersion(
            (int) $deptVer['id'],
            $changeReason,
            $this->currentUserId()
        );

        $baseUrl = site_url(ADMIN_AREA . '/bsc/department-kpi/' . $hashId . '/version/' . (string) $deptVer['hash_id'] . '/assign-employees');

        if (! $result['success']) {
            return redirect()->to($baseUrl)->with('error', implode(' ', $result['errors']));
        }

        $newEmpHash = (string) ($result['version']['hash_id'] ?? '');

        return redirect()->to($baseUrl . '/emp-version/' . $newEmpHash)
            ->with('message', sprintf('New draft revision %s created successfully.', $result['version']['label'] ?? ''));
    }

    /**
     * Publishes and locks the specified employee KPI version.
     */
    public function publishVersion(string $hashId, ?string $deptVersionHash = null, ?string $empVersionHash = null)
    {
        $departmentIds = $this->requireHeadDepartments();

        $empVer = model(BscEmployeeVersionsModel::class)->findByHashId($empVersionHash ?? '');
        if ($empVer === null) {
            return redirect()->to(site_url(ADMIN_AREA . '/bsc/department-kpi/' . $hashId))
                ->with('error', 'Employee version not found.');
        }

        if (! in_array((int) $empVer['department_id'], $departmentIds, true)) {
            throw PageForbiddenException::forPageNotFound();
        }

        $result = $this->employeeKpiService->publishEmployeeVersion((int) $empVer['id'], $this->currentUserId());

        $baseUrl = site_url(ADMIN_AREA . '/bsc/department-kpi/' . $hashId . '/version/' . (string) ($deptVersionHash ?? '') . '/assign-employees/emp-version/' . (string) $empVer['hash_id']);

        if (! $result['success']) {
            return redirect()->to($baseUrl)->with('error', implode(' ', $result['errors']));
        }

        return redirect()->to($baseUrl)
            ->with('message', sprintf('Employee KPI version %s published and locked successfully.', $result['version']['label'] ?? ''));
    }

    // ═══════════════════ WBS TASK MODALS (HTMX, ZERO REFRESH) ═══════════════════

    /**
     * GET — render modal for creating a new WBS task under a department measurement.
     */
    public function taskModal(string $hashId, ?string $deptVersionHash = null, ?string $empVersionHash = null)
    {
        $departmentIds = $this->requireHeadDepartments();
        $deptKpiId     = (int) $this->request->getGet('dept_kpi_id');

        $deptNorm = $this->eaNormVersion($deptVersionHash);
        $empNorm  = $this->eaNormVersion($empVersionHash);

        $data = $this->employeeKpiService->getTaskModalData(
            $hashId,
            $departmentIds,
            $deptNorm,
            $empNorm,
            $deptKpiId
        );

        if (! ($data['found'] ?? false)) {
            return $this->response->setBody(
                $this->eaToastScript($data['error'] ?? 'Department measurement not found.')
            );
        }

        $activeDeptHash = (string) ($data['deptVersion']['hashId'] ?? '');
        $activeEmpHash  = (string) ($data['empVersion']['hashId'] ?? '');

        $data['storeUrl'] = $this->eaBaseUrl($hashId, $activeDeptHash, $activeEmpHash) . '/task-store';

        return $this->response->setBody(
            view($this->viewPrefix . 'partials\_emp_task_modal', $data)
        );
    }

    /**
     * POST — stores one or more WBS tasks and swaps back the updated task list.
     */
    public function storeTask(string $hashId, ?string $deptVersionHash = null, ?string $empVersionHash = null)
    {
        $departmentIds = $this->requireHeadDepartments();
        $deptNorm      = $this->eaNormVersion($deptVersionHash);
        $empNorm       = $this->eaNormVersion($empVersionHash);

        $deptKpiId = (int) $this->request->getPost('department_kpi_id');
        $post = (array) $this->request->getPost();
        $storeMethod = isset($post['tasks']) && is_array($post['tasks'])
            ? 'storeMultipleTasks'
            : 'storeSingleTask';
        $result = $this->employeeKpiService->{$storeMethod}(
            $hashId,
            $departmentIds,
            $deptNorm,
            $empNorm,
            $deptKpiId,
            $post,
            $this->currentUserId()
        );

        return $this->eaMutationResponse($hashId, $departmentIds, $deptNorm, $empNorm, $result);
    }

    /**
     * GET — edit modal for an existing WBS task.
     */
    public function taskEditModal(string $hashId, string $deptVersionHash = '0', string $empVersionHash = '0', int $taskId = 0)
    {
        $departmentIds = $this->requireHeadDepartments();
        $deptNorm      = $this->eaNormVersion($deptVersionHash);
        $empNorm       = $this->eaNormVersion($empVersionHash);

        $data = $this->employeeKpiService->getTaskForEdit(
            $hashId,
            $departmentIds,
            $deptNorm,
            $empNorm,
            (int) $taskId
        );

        if (! ($data['found'] ?? false)) {
            return $this->response->setBody(
                $this->eaToastScript($data['error'] ?? 'Task could not be found, or its version is locked.')
            );
        }

        $activeDeptHash = (string) ($data['deptVersion']['hashId'] ?? '');
        $activeEmpHash  = (string) ($data['empVersion']['hashId'] ?? '');

        $data['updateUrl'] = $this->eaBaseUrl($hashId, $activeDeptHash, $activeEmpHash) . '/task-update/' . (int) $taskId;

        return $this->response->setBody(
            view($this->viewPrefix . 'partials\_emp_task_edit_modal', $data)
        );
    }

    /**
     * POST — updates an existing WBS task and swaps back the updated measurement task list.
     */
    public function updateTask(string $hashId, string $deptVersionHash = '0', string $empVersionHash = '0', int $taskId = 0)
    {
        $departmentIds = $this->requireHeadDepartments();
        $deptNorm      = $this->eaNormVersion($deptVersionHash);
        $empNorm       = $this->eaNormVersion($empVersionHash);

        $result = $this->employeeKpiService->updateSingleTask(
            $hashId,
            $departmentIds,
            $deptNorm,
            $empNorm,
            (int) $taskId,
            (array) $this->request->getPost(),
            $this->currentUserId()
        );

        return $this->eaMutationResponse($hashId, $departmentIds, $deptNorm, $empNorm, $result);
    }

    /**
     * GET — confirmation modal for deleting a WBS task.
     */
    public function taskDeleteModal(string $hashId, string $deptVersionHash = '0', string $empVersionHash = '0', int $taskId = 0)
    {
        $departmentIds = $this->requireHeadDepartments();
        $deptNorm      = $this->eaNormVersion($deptVersionHash);
        $empNorm       = $this->eaNormVersion($empVersionHash);

        $data = $this->employeeKpiService->getTaskForEdit(
            $hashId,
            $departmentIds,
            $deptNorm,
            $empNorm,
            (int) $taskId
        );

        if (! ($data['found'] ?? false)) {
            return $this->response->setBody(
                $this->eaToastScript($data['error'] ?? 'Task could not be found, or its version is locked.')
            );
        }

        $activeDeptHash = (string) ($data['deptVersion']['hashId'] ?? '');
        $activeEmpHash  = (string) ($data['empVersion']['hashId'] ?? '');

        $data['destroyUrl'] = $this->eaBaseUrl($hashId, $activeDeptHash, $activeEmpHash) . '/task-destroy/' . (int) $taskId;

        return $this->response->setBody(
            view($this->viewPrefix . 'partials\_emp_task_delete_modal', $data)
        );
    }

    /**
     * POST — deletes a WBS task and swaps back the updated measurement task list.
     */
    public function destroyTask(string $hashId, string $deptVersionHash = '0', string $empVersionHash = '0', int $taskId = 0)
    {
        $departmentIds = $this->requireHeadDepartments();
        $deptNorm      = $this->eaNormVersion($deptVersionHash);
        $empNorm       = $this->eaNormVersion($empVersionHash);

        $result = $this->employeeKpiService->deleteSingleTask(
            $hashId,
            $departmentIds,
            $deptNorm,
            $empNorm,
            (int) $taskId,
            $this->currentUserId()
        );

        return $this->eaMutationResponse($hashId, $departmentIds, $deptNorm, $empNorm, $result);
    }

    // ═══════════════════ HTMX RESPONSE HELPERS ═══════════════════

    private function eaNormVersion(?string $value): ?string
    {
        return ($value === null || $value === '' || $value === '0') ? null : $value;
    }

    private function eaBaseUrl(string $hashId, ?string $deptVersionHash, ?string $empVersionHash): string
    {
        $dept = $this->eaNormVersion($deptVersionHash);
        $emp  = $this->eaNormVersion($empVersionHash);

        if ($dept !== null && $emp !== null) {
            return site_url(ADMIN_AREA . "/bsc/department-kpi/{$hashId}/version/{$dept}/assign-employees/emp-version/{$emp}");
        }
        if ($dept !== null) {
            return site_url(ADMIN_AREA . "/bsc/department-kpi/{$hashId}/version/{$dept}/assign-employees");
        }

        return site_url(ADMIN_AREA . "/bsc/department-kpi/{$hashId}/assign-employees");
    }

    private function eaToastScript(string $message, string $kind = 'error'): string
    {
        return '<script>window.eaToast && window.eaToast(' . json_encode($message) . ', ' . json_encode($kind) . ');</script>';
    }

    private function eaMutationResponse(
        string $hashId,
        array $departmentIds,
        ?string $deptVersionHash,
        ?string $empVersionHash,
        array $result
    ): ResponseInterface {
        $isHtmx   = $this->request->getHeaderLine('HX-Request') === 'true';
        $boardUrl = $this->eaBaseUrl($hashId, $deptVersionHash, $empVersionHash);

        if (! ($result['success'] ?? false)) {
            $errors = (array) ($result['errors'] ?? []);
            $alert  = '<div class="alert alert-danger mb-0"><i class="fas fa-circle-exclamation me-2"></i>'
                . esc(implode(' ', $errors !== [] ? $errors : ['Could not save task.'])) . '</div>';

            if ($isHtmx) {
                return $this->response->setBody($alert);
            }

            return redirect()->to($boardUrl)->with('error', implode(' ', $errors));
        }

        if ($isHtmx) {
            return $this->eaTasksFragment(
                $hashId,
                $departmentIds,
                $deptVersionHash,
                $empVersionHash,
                (int) ($result['deptKpiId'] ?? 0),
                (string) ($result['message'] ?? 'WBS task saved successfully.')
            );
        }

        return redirect()->to($boardUrl)->with('message', (string) ($result['message'] ?? 'WBS task saved successfully.'));
    }

    private function eaTasksFragment(
        string $hashId,
        array $departmentIds,
        ?string $deptVersionHash,
        ?string $empVersionHash,
        int $deptKpiId,
        string $message
    ): ResponseInterface {
        $data = $this->employeeKpiService->getTasksForMeasurement(
            $hashId,
            $departmentIds,
            $deptVersionHash,
            $empVersionHash,
            $deptKpiId
        );

        if (! ($data['found'] ?? false) || $deptKpiId <= 0) {
            return $this->response->setBody(
                '<script>window.eaToast && window.eaToast(' . json_encode('Saved — reload page to see updates.') . ', "error");'
                . 'window.eaCloseModal && window.eaCloseModal();</script>'
            );
        }

        $activeDeptHash = (string) ($data['deptVersionHash'] ?? '');
        $activeEmpHash  = (string) ($data['empVersionHash'] ?? '');
        $baseUrl        = $this->eaBaseUrl($hashId, $activeDeptHash, $activeEmpHash);

        $listHtml = view($this->viewPrefix . 'partials\_emp_tasks_list', [
            'deptKpiId'     => $deptKpiId,
            'measurement'   => $data['measurement'],
            'assignments'   => (array) ($data['assignments'] ?? []),
            'periods'       => (array) ($data['periods'] ?? []),
            'isPublished'   => (bool) ($data['isPublished'] ?? false),
            'modalUrl'      => $baseUrl . '/task-modal?dept_kpi_id=' . $deptKpiId,
            'editBaseUrl'   => $baseUrl . '/task-edit',
            'deleteBaseUrl' => $baseUrl . '/task-delete',
        ]);

        $oobDiv = '<div id="ea-tasks-' . $deptKpiId . '" hx-swap-oob="outerHTML">' . $listHtml . '</div>';

        $script = '<script>window.eaAfterSave && window.eaAfterSave('
            . json_encode($message) . ', '
            . json_encode((int) $data['totalTasks']) . ', '
            . json_encode((float) $data['totalStaffWeight'])
            . ');</script>';

        return $this->response->setBody($oobDiv . $script);
    }

    // ═══════════════════ AUTHORISATION ═══════════════════

    /**
     * The departments this login heads, or throws 403.
     *
     * @return list<int>
     */
    private function requireHeadDepartments(): array
    {
        $ids = $this->scorecardService->getHeadDepartmentIds($this->currentUserId());

        if ($ids !== []) {
            return $ids;
        }

        try {
            $user = auth()->user();
            if ($user !== null && $user->inGroup('superadmin')) {
                $db = \Config\Database::connect();
                $allDeptRows = $db->table('departments')->select('id')->where('deleted_at', null)->get()->getResultArray();
                $allIds = array_map(static fn (array $r): int => (int) $r['id'], $allDeptRows);
                if ($allIds !== []) {
                    return $allIds;
                }
            }
        } catch (\Throwable) {
        }

        throw PageForbiddenException::forPageNotFound();
    }

    private function currentUserId(): ?int
    {
        try {
            return auth()->id();
        } catch (\Throwable) {
            return null;
        }
    }
}
