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

        return $this->render($this->viewPrefix . 'bsc_employee_assign', array_merge($data, [
            'saveUrl'              => $saveUrl,
            'createVersionUrl'     => $createVersionUrl,
            'publishVersionUrl'    => $publishVersionUrl,
            'versionSwitchBaseUrl' => $versionSwitchBaseUrl,
            'backUrl'              => $backUrl,
            'adminUrl'             => site_url(ADMIN_AREA . '/bsc/'),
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
