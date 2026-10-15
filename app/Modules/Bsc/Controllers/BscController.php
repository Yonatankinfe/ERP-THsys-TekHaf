<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Controllers;

use App\Modules\Bsc\Constants\ScorecardStatus;
use App\Modules\Bsc\Services\ScorecardService;
use App\Modules\Bsc\Services\BscEmployeeTaskService;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;
use Psr\Log\LoggerInterface;

/**
 * BscController
 *
 * Thin HTTP orchestration for Balanced Scorecards — every business rule and
 * data preparation call lives in ScorecardService (standards §7.1).
 */
class BscController extends AdminController
{
    protected $theme      = 'Admin';
    protected $viewPrefix = 'App\Modules\Bsc\Views\\';

    protected string $adminLink;
    protected string $newLink;
    protected string $settingsLink;
    protected string $kpisLink;

    private ScorecardService $scorecardService;

    /** @var array<string, mixed> */
    protected array $commonData = [];

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);

        $this->adminLink    = site_url(ADMIN_AREA . '/bsc/');
        $this->newLink      = site_url(ADMIN_AREA . '/bsc/new');
        $this->settingsLink = site_url(ADMIN_AREA . '/settings/bsc/');
        $this->kpisLink     = site_url(ADMIN_AREA . '/settings/bsc/kpis/');

        $this->scorecardService = service('scorecardService');

        $this->commonData = [
            'adminLink'            => $this->adminLink,
            'newLink'              => $this->newLink,
            'settingsLink'         => $this->settingsLink,
            'kpisLink'             => $this->kpisLink,
            // The limit PHP will actually accept, so the upload hint never
            // promises more than the server can store.
            'attachmentLimitLabel' => $this->scorecardService->getAttachmentLimitLabel(),
            // Versioning UI is superadmin-only; every BSC view reads this.
            'canManageVersions'    => $this->canManageVersions(),
            // Editing the corporate scorecard is NOT a department head's job —
            // they get "Set department KPI" instead. Both flags are needed:
            // one decides which action the view offers, the other guards the
            // endpoint behind it.
            'canEditScorecards'    => $this->canEditScorecards(),
            'isDepartmentHead'     => $this->isDepartmentHead(),
            // The cascade screen for a given version, built by the views.
            'departmentKpiBaseUrl' => site_url(ADMIN_AREA . '/bsc/department-kpi/'),
        ];
    }

    /**
     * Versioning is a superadmin-only capability.
     *
     * Department heads read the published scorecards assigned to their
     * department, so the version machinery — the history page, the inline
     * version expander, cloning a new version and restoring an old one — is
     * hidden from them in the UI and refused in the controller, so hiding the
     * button is not the only thing standing between them and it.
     *
     * @return bool
     */
    public function canManageVersions(): bool
    {
        try {
            $user = auth()->user();

            return $user !== null && $user->inGroup('superadmin');
        } catch (\Throwable) {
            // Outside a web context there is no user; treat it as "no".
            return false;
        }
    }

    /**
     * Stops a non-superadmin before any versioning action runs.
     */
    private function requireVersionAccess()
    {
        if (! $this->canManageVersions()) {
            throw \CodeIgniter\Exceptions\PageForbiddenException::forPageNotFound();
        }
    }

    /**
     * Whether this login may create and edit the corporate scorecard itself.
     *
     * A department head is a REVIEWER of the scorecard, not its author: they
     * read the published scorecards their department was allocated and answer
     * for their own share of them through "Set department KPI" — writing the
     * corporate targets, weights or accountability would let a department
     * rewrite the plan it is being measured against.
     *
     * A superadmin who happens to head a department is NOT demoted by that
     * fact, so the head check only ever removes rights from a plain head.
     *
     * @return bool
     */
    public function canEditScorecards(): bool
    {
        try {
            $user = auth()->user();

            if ($user === null) {
                return false;
            }

            if ($user->inGroup('superadmin')) {
                return true;
            }

            return ! $this->scorecardService->isDepartmentHead($this->currentUserId());
        } catch (\Throwable) {
            // Outside a web context there is no user; treat it as "no".
            return false;
        }
    }

    /**
     * The head's own entry point into the cascade, when they have one.
     *
     * @return bool
     */
    public function isDepartmentHead(): bool
    {
        try {
            return $this->scorecardService->isDepartmentHead($this->currentUserId());
        } catch (\Throwable) {
            return false;
        }
    }

    /**
     * Stops a department head before any write to the corporate scorecard.
     *
     * The UI hides the Edit/New actions from them, but hiding a button is not
     * a permission: every mutating entry point calls this, so a pasted URL or
     * a hand-crafted POST meets the same refusal (standards §12).
     */
    private function requireScorecardWriteAccess()
    {
        if (! $this->canEditScorecards()) {
            throw \CodeIgniter\Exceptions\PageForbiddenException::forPageNotFound();
        }
    }

    /**
     * BSC list — scorecards datatable, performance side-panel, distribution.
     *
     * A department head sees only their own department's scorecards, and only
     * the published ones. Everyone else keeps the full list.
     */
    public function list()
    {
        $userId = $this->currentUserId();
        if ($userId !== null && ! $this->isDepartmentHead() && ! $this->canManageVersions()) {
            $taskService = new BscEmployeeTaskService();
            $myTasks = $taskService->getDashboardData($userId);
            if (($myTasks['isEmployee'] ?? false) && ($myTasks['tasks'] ?? []) !== []) {
                return $this->render($this->viewPrefix . 'bsc_employee_tasks', array_merge($this->commonData, $myTasks, [
                    'taskPlanSaveUrl' => site_url(ADMIN_AREA . '/bsc/my-tasks/plan/save'),
                    'taskPlanUseVersionUrl' => site_url(ADMIN_AREA . '/bsc/my-tasks/plan/use-version'),
                    'taskPlanSubmitUrl' => site_url(ADMIN_AREA . '/bsc/my-tasks/plan/submit'),
                    'supervisorInboxUrl' => site_url(ADMIN_AREA . '/bsc/my-tasks/supervisor-inbox'),
                    'bscHomeUrl' => site_url(ADMIN_AREA . '/bsc/'),
                ]));
            }

            $supervisorInbox = $taskService->getSupervisorInboxData($userId);
            if (($supervisorInbox['plans'] ?? []) !== []) {
                return $this->render($this->viewPrefix . 'bsc_employee_task_inbox', array_merge($this->commonData, $supervisorInbox, [
                    'supervisorInboxUrl' => site_url(ADMIN_AREA . '/bsc/my-tasks/supervisor-inbox'),
                    'bscHomeUrl' => site_url(ADMIN_AREA . '/bsc/'),
                ]));
            }
        }

        // There is no "department head" role to test against, so the heads are
        // resolved from the users -> employees -> departments chain. A null
        // scope means "no restriction" and preserves the existing behaviour.
        $departmentIds = $this->scorecardService->getHeadDepartmentIds($this->currentUserId());

        $listData = $this->scorecardService->getScorecardListData(
            $departmentIds === [] ? null : $departmentIds
        );

        $listData['headDepartments'] = $departmentIds === []
            ? []
            : $this->departmentNames($departmentIds);

        if ($departmentIds !== []) {
            $deptVersionsModel = model(\App\Modules\Bsc\Models\BscDepartmentVersionsModel::class);
            $primaryDeptId     = (int) $departmentIds[0];
            foreach ($listData['rows'] as &$rowItem) {
                $vId = (int) ($rowItem['id'] ?? 0);
                $latestDeptVer = $deptVersionsModel->findLatestForDepartment($vId, $primaryDeptId);
                $rowItem['deptKpiPublished']     = $latestDeptVer !== null && (string) ($latestDeptVer['status'] ?? '') === 'published';
                $rowItem['publishedDeptVerHash'] = $latestDeptVer !== null ? (string) ($latestDeptVer['hash_id'] ?? '') : null;
            }
            unset($rowItem);
        }

        return $this->render($this->viewPrefix . 'bsc_list', array_merge($this->commonData, $listData));
    }

    /** Save a new immutable draft snapshot for an employee's assigned KPI. */
    public function saveTaskPlan(): ResponseInterface
    {
        $userId = $this->currentUserId();
        if ($userId === null) {
            return $this->taskPlanJsonResponse(['success' => false, 'errors' => ['Please sign in again.']], 401);
        }

        $input = (array) $this->request->getPost();
        $tasks = json_decode((string) ($input['tasks'] ?? ''), true);
        if (! is_array($tasks)) {
            $result = ['success' => false, 'httpStatus' => 422, 'errors' => ['The task list is not valid. Please review it and try again.']];
        } else {
            $input['tasks'] = $tasks;
            $result = (new BscEmployeeTaskService())->saveDraft($userId, $input);
        }

        $httpStatus = (int) ($result['httpStatus'] ?? (($result['success'] ?? false) ? 200 : 422));
        unset($result['httpStatus']);
        $message = ! empty($result['changed'])
            ? 'Draft ' . (string) ($result['version']['label'] ?? '') . ' saved.'
            : 'Your draft is already up to date.';
        return $this->taskPlanJsonResponse($result, $httpStatus, $message);
    }

    /** Start a new draft using the tasks from a historical plan version. */
    public function useTaskPlanVersion(): ResponseInterface
    {
        $userId = $this->currentUserId();
        if ($userId === null) {
            return $this->taskPlanJsonResponse(['success' => false, 'errors' => ['Please sign in again.']], 401);
        }

        $result = (new BscEmployeeTaskService())->useVersion($userId, (array) $this->request->getPost());
        $httpStatus = (int) ($result['httpStatus'] ?? (($result['success'] ?? false) ? 200 : 422));
        unset($result['httpStatus']);
        $message = 'Draft ' . (string) ($result['version']['label'] ?? '') . ' is now your current version.';
        return $this->taskPlanJsonResponse($result, $httpStatus, $message);
    }

    /** Submit the latest employee task plan to the supervisor and lock it. */
    public function submitTaskPlan(): ResponseInterface
    {
        $userId = $this->currentUserId();
        if ($userId === null) {
            return $this->taskPlanJsonResponse(['success' => false, 'errors' => ['Please sign in again.']], 401);
        }

        $result = (new BscEmployeeTaskService())->submitDraft($userId, (array) $this->request->getPost());
        $httpStatus = (int) ($result['httpStatus'] ?? (($result['success'] ?? false) ? 200 : 422));
        unset($result['httpStatus']);
        $message = ! empty($result['version']['label'])
            ? (string) $result['version']['label'] . ' submitted and locked.'
            : 'Task plan submitted and locked.';
        return $this->taskPlanJsonResponse($result, $httpStatus, $message);
    }

    /** Return a JSON task-plan response with alerts rendered by the shared helper. */
    private function taskPlanJsonResponse(array $result, int $httpStatus, string $successMessage = ''): ResponseInterface
    {
        $success = (bool) ($result['success'] ?? false);
        $message = $success
            ? $successMessage
            : (string) (($result['errors'][0] ?? '') ?: 'The task plan could not be saved. Please try again.');
        $result['alertHtml'] = inline_alert($success ? 'success' : 'danger', esc($message));
        $result['csrfName'] = csrf_token();
        $result['csrfHash'] = csrf_hash();

        return $this->response->setStatusCode($httpStatus)->setJSON($result);
    }

    /** Show submitted plans assigned to the signed-in user's supervisor inbox. */
    public function supervisorTaskInbox()
    {
        $userId = $this->currentUserId();
        if ($userId === null) {
            return redirect()->to(site_url('login'))->with('error', 'Please sign in to view supervisor submissions.');
        }

        $inbox = (new BscEmployeeTaskService())->getSupervisorInboxData($userId);
        return $this->render($this->viewPrefix . 'bsc_employee_task_inbox', array_merge($this->commonData, $inbox, [
            'supervisorInboxUrl' => site_url(ADMIN_AREA . '/bsc/my-tasks/supervisor-inbox'),
            'bscHomeUrl' => site_url(ADMIN_AREA . '/bsc/'),
        ]));
    }

    /**
     * Names for the given department ids, used for the scope banner.
     *
     * @param  list<int> $ids
     * @return list<string>
     */
    private function departmentNames(array $ids): array
    {
        if ($ids === []) {
            return [];
        }

        $rows = Database::connect()->table('departments')
            ->select('title')
            ->whereIn('id', $ids)
            ->where('deleted_at', null)
            ->get()
            ->getResultArray();

        return array_values(array_filter(array_map(
            static fn (array $r): string => trim((string) ($r['title'] ?? '')),
            $rows
        )));
    }

    /**
     * New scorecard builder — reads live BSC Settings (hierarchy, periods,
     * thresholds, units) plus departments through the service.
     */
    public function new()
    {
        $this->requireScorecardWriteAccess();

        $periodId = $this->request->getGet('period_id');

        $builderData = $this->scorecardService->getScorecardBuilderData(
            is_numeric($periodId) ? (int) $periodId : null
        );

        return $this->render($this->viewPrefix . 'bsc_new', array_merge($this->commonData, $builderData, [
            'backUrl' => $this->adminLink,
        ]));
    }

    public function store()
    {
        $this->requireScorecardWriteAccess();

        $action = (string) ($this->request->getPost('action') ?: 'publish');

        $result = $this->scorecardService->createScorecard([
            'title'        => trim((string) $this->request->getPost('title')),
            'description'  => trim((string) $this->request->getPost('description')),
            'departmentId' => (int) ($this->request->getPost('department_id') ?: 0),
            'scopeYear'    => (int) ($this->request->getPost('scope_year') ?: date('Y')),
            'status'       => $action === ScorecardStatus::DRAFT ? ScorecardStatus::DRAFT : ScorecardStatus::PUBLISHED,
            'kpis'         => (array) ($this->request->getPost('kpis') ?: []),
            'userId'       => $this->currentUserId(),
            'files'        => [
                'strategicMap' => $this->request->getFile('strategic_map'),
                'attachments'  => $this->request->getFileMultiple('attachments') ?: [],
            ],
        ]);

        if (! $result['success']) {
            return redirect()->back()->withInput()->with('error', implode(' ', $result['errors']));
        }

        if ($result['notice'] !== null) {
            return redirect()->to($this->adminLink)->with('message', $result['notice']);
        }

        $message = $result['status'] === ScorecardStatus::DRAFT
            ? sprintf('Scorecard saved as draft with %d configured KPIs.', $result['kpiCount'])
            : sprintf('Scorecard created successfully with %d configured KPIs.', $result['kpiCount']);

        // Land on the new scorecard's own page so the user sees the result.
        $hashId = (string) ($result['hashId'] ?? '');

        return redirect()->to($hashId !== '' ? site_url(ADMIN_AREA . '/bsc/show/' . $hashId) : $this->adminLink)
            ->with('message', $message);
    }

    // ═══════════════════ SHOW / EDIT / UPDATE ═══════════════════

    /**
     * Resolves the public hash_id from the URL to the internal record id.
     *
     * @return array<string, mixed>|null
     */
    private function resolveScorecard(string $hashId): ?array
    {
        return $this->scorecardService->findVersionByHashId($hashId);
    }

    /** Read-only scorecard detail. */
    public function show(string $hashId)
    {
        $version = $this->resolveScorecard($hashId);

        if ($version === null) {
            return redirect()->to($this->adminLink)
                ->with('error', 'That scorecard could not be found.');
        }

        $data = $this->scorecardService->getScorecardDetailData((int) $version['id']);

        $isDeptKpiPublished   = false;
        $publishedDeptVerHash = null;
        $headDepartmentIds    = $this->scorecardService->getHeadDepartmentIds($this->currentUserId());

        if ($headDepartmentIds !== []) {
            $primaryDeptId     = (int) $headDepartmentIds[0];
            $deptVersionsModel = model(\App\Modules\Bsc\Models\BscDepartmentVersionsModel::class);
            $latestDeptVer     = $deptVersionsModel->findLatestForDepartment((int) $version['id'], $primaryDeptId);

            if ($latestDeptVer !== null && (string) ($latestDeptVer['status'] ?? '') === 'published') {
                $isDeptKpiPublished   = true;
                $publishedDeptVerHash = (string) ($latestDeptVer['hash_id'] ?? '');
            }
        }

        return $this->render($this->viewPrefix . 'bsc_show', array_merge($this->commonData, $data, [
            'showLink'             => site_url(ADMIN_AREA . '/bsc/show/' . $hashId),
            'editLink'             => site_url(ADMIN_AREA . '/bsc/edit/' . $hashId),
            'versionsLink'         => site_url(ADMIN_AREA . '/bsc/versions/' . $hashId),
            'fileLink'             => site_url(ADMIN_AREA . '/bsc/file/'),
            'headDepartmentIds'    => $headDepartmentIds,
            'isDeptKpiPublished'   => $isDeptKpiPublished,
            'publishedDeptVerHash' => $publishedDeptVerHash,
        ]));
    }

    /**
     * Editable copy of the scorecard.
     *
     * Renders the SAME builder as `new()`, pre-filled with the stored values,
     * so the edit screen can never drift out of sync with the create screen
     * and keeps the full tree/table experience.
     */
    public function edit(string $hashId)
    {
        $this->requireScorecardWriteAccess();

        $version = $this->resolveScorecard($hashId);

        if ($version === null) {
            return redirect()->to($this->adminLink)
                ->with('error', 'That scorecard could not be found.');
        }

        $isRevision = (string) ($version['status'] ?? '') === ScorecardStatus::PUBLISHED;

        $data = $this->scorecardService->getScorecardEditData($hashId);

        if (($data['found'] ?? false) !== true) {
            return redirect()->to($this->adminLink)
                ->with('error', 'That scorecard could not be found.');
        }

        return $this->render($this->viewPrefix . 'bsc_new', array_merge($this->commonData, $data, [
            'formMode'     => 'edit',
            'isRevision'   => $isRevision,
            'backUrl'      => site_url(ADMIN_AREA . '/bsc/show/' . $hashId),
            'showLink'     => site_url(ADMIN_AREA . '/bsc/show/' . $hashId),
            'editLink'     => site_url(ADMIN_AREA . '/bsc/edit/' . $hashId),
            'updateLink'   => site_url(ADMIN_AREA . '/bsc/update/' . $hashId),
            'versionsLink' => site_url(ADMIN_AREA . '/bsc/versions/' . $hashId),
            'fileLink'     => site_url(ADMIN_AREA . '/bsc/file/'),
        ]));
    }

    public function update(string $hashId)
    {
        $this->requireScorecardWriteAccess();

        $version = $this->resolveScorecard($hashId);
        $id      = $version === null ? 0 : (int) $version['id'];

        if ($id === 0) {
            return redirect()->to($this->adminLink)
                ->with('error', 'That scorecard could not be found.');
        }

        $action = (string) ($this->request->getPost('action') ?: ScorecardStatus::PUBLISHED);

        $result = $this->scorecardService->updateScorecard($id, [
            'description' => trim((string) $this->request->getPost('description')),
            'scopeYear'   => (int) ($this->request->getPost('scope_year') ?: date('Y')),
            'status'      => $action === ScorecardStatus::DRAFT ? ScorecardStatus::DRAFT : ScorecardStatus::PUBLISHED,
            'kpis'        => (array) ($this->request->getPost('kpis') ?: []),
            'userId'      => $this->currentUserId(),
            'removeMap'   => (bool) $this->request->getPost('remove_strategic_map'),
            'removeFiles' => array_map('intval', (array) ($this->request->getPost('remove_attachments') ?: [])),
            'files'       => [
                'strategicMap' => $this->request->getFile('strategic_map'),
                'attachments'  => $this->request->getFileMultiple('attachments') ?: [],
            ],
        ]);

        $editUrl = site_url(ADMIN_AREA . '/bsc/edit/' . $hashId);

        if (! $result['success']) {
            return redirect()->to($editUrl)->withInput()
                ->with('error', implode(' ', $result['errors']));
        }

        $targetHash = ! empty($result['hashId']) ? (string) $result['hashId'] : $hashId;

        if (! empty($result['isNewVersion'])) {
            $message = sprintf('New scorecard version %s created successfully with your changes (%d KPIs with targets).', (string) $result['label'], (int) $result['kpiCount']);
        } else {
            $message = $result['status'] === ScorecardStatus::DRAFT
                ? sprintf('Scorecard updated and kept as draft (%d KPIs with targets).', $result['kpiCount'])
                : sprintf('Scorecard updated successfully (%d KPIs with targets).', $result['kpiCount']);
        }

        return redirect()->to(site_url(ADMIN_AREA . '/bsc/show/' . $targetHash))->with('message', $message);
    }

    // ═══════════════════ VERSIONING ═══════════════════

    /**
     * Version history for a scorecard, newest first.
     *
     * A lineage is one scorecard's family of versions: the current one is
     * edited in place, and every other version can be inspected, cloned
     * forward or restored without ever being overwritten.
     */
    public function versions(string $hashId)
    {
        $this->requireVersionAccess();

        $history = $this->scorecardService->getVersionHistory($hashId);

        if (($history['found'] ?? false) !== true) {
            return redirect()->to($this->adminLink)
                ->with('error', 'That scorecard could not be found.');
        }

        return $this->render($this->viewPrefix . 'bsc_versions', array_merge($this->commonData, $history, [
            'scorecard'   => $this->scorecardService->getScorecardDetailData(
                (int) ($this->scorecardService->findVersionByHashId($hashId)['id'] ?? 0)
            )['scorecard'] ?? [],
            'currentHash' => $hashId,
            'listUrl'     => site_url(ADMIN_AREA . '/bsc/'),
            'showLink'    => site_url(ADMIN_AREA . '/bsc/show/' . $hashId),
            'editLink'    => site_url(ADMIN_AREA . '/bsc/edit/' . $hashId),
            'createUrl'   => site_url(ADMIN_AREA . '/bsc/versions/' . $hashId . '/create'),
            'restoreUrl'  => site_url(ADMIN_AREA . '/bsc/versions/' . $hashId . '/restore'),
        ]));
    }

    /**
     * Serves the "save as new version" dialog.
     *
     * Returned as a fragment for the project's htmx modal standard: the caller
     * swaps it into #modals-container and it closes through the theme's
     * global closeModal(), exactly like the BSC Settings dialogs.
     */
    public function createVersionModal(string $hashId)
    {
        $this->requireVersionAccess();

        $version = $this->resolveScorecard($hashId);

        if ($version === null || (string) ($version['status'] ?? '') === ScorecardStatus::PUBLISHED) {
            throw \CodeIgniter\Exceptions\PageForbiddenException::forPageNotFound();
        }

        return $this->render('App\Modules\Bsc\Views\partials\_version_create_modal', [
            'createUrl' => site_url(ADMIN_AREA . '/bsc/versions/' . $hashId . '/create'),
            'nextLabel' => $this->scorecardService->nextVersionLabel((int) $version['id']),
        ]);
    }

    /**
     * Serves the "go back to this version" confirmation for one target version.
     */
    public function restoreVersionModal(string $hashId, string $targetHashId)
    {
        $this->requireVersionAccess();

        $current = $this->resolveScorecard($hashId);
        $target  = $this->scorecardService->findVersionByHashId($targetHashId);

        if ($current === null || $target === null || (string) ($current['status'] ?? '') === ScorecardStatus::PUBLISHED) {
            throw \CodeIgniter\Exceptions\PageForbiddenException::forPageNotFound();
        }

        return $this->render('App\Modules\Bsc\Views\partials\_version_restore_modal', [
            'restoreUrl'  => site_url(ADMIN_AREA . '/bsc/versions/' . $hashId . '/restore'),
            'targetHash'  => $targetHashId,
            'sourceLabel' => (string) ($target['label'] ?? 'v1.0'),
            'nextLabel'   => $this->scorecardService->nextVersionLabel((int) $current['id']),
        ]);
    }

    /**
     * Clones the current version into a new v(N+1) of the same lineage.
     *
     * The new version becomes the one to work in, so the user lands on the
     * edit screen of the freshly created version.
     */
    public function createVersion(string $hashId)
    {
        $this->requireVersionAccess();

        $reason = trim((string) $this->request->getPost('change_reason'));

        $result = $this->scorecardService->createVersionFrom($hashId, $reason, $this->currentUserId());

        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        if (! $result['success']) {
            if ($isHtmx) {
                return $this->response->setStatusCode(422)
                    ->setBody('<div class="alert alert-danger mb-0"><i class="fas fa-circle-exclamation me-2"></i>' . esc(implode(' ', $result['errors'])) . '</div>');
            }

            return redirect()->to(site_url(ADMIN_AREA . '/bsc/versions/' . $hashId))
                ->with('error', implode(' ', $result['errors']));
        }

        $message = sprintf('Created %s from this scorecard.', (string) $result['label']);

        // $result['hashId'] is always a freshly generated public id.
        $newHash = (string) $result['hashId'];
        $targetUrl = site_url(ADMIN_AREA . '/bsc/edit/' . $newHash);

        if ($isHtmx) {
            session()->setFlashdata('message', $message);
            return $this->response->setHeader('HX-Redirect', $targetUrl);
        }

        return redirect()->to($targetUrl)->with('message', $message);
    }

    /**
     * "Go back" to an earlier version by copying it forward as the new current
     * version. Nothing is overwritten, so the history stays intact.
     */
    public function restoreVersion(string $hashId)
    {
        $this->requireVersionAccess();

        $targetHash = trim((string) $this->request->getPost('target_hash'));

        $result = $this->scorecardService->restoreVersion($hashId, $targetHash, $this->currentUserId());

        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        if (! $result['success']) {
            if ($isHtmx) {
                return $this->response->setStatusCode(422)
                    ->setBody('<div class="alert alert-danger mb-0"><i class="fas fa-circle-exclamation me-2"></i>' . esc(implode(' ', $result['errors'])) . '</div>');
            }

            return redirect()->to(site_url(ADMIN_AREA . '/bsc/versions/' . $hashId))
                ->with('error', implode(' ', $result['errors']));
        }

        $message = sprintf('Restored that version as %s.', (string) $result['label']);

        $newHash = (string) $result['hashId'];
        $targetUrl = site_url(ADMIN_AREA . '/bsc/show/' . $newHash);

        if ($isHtmx) {
            session()->setFlashdata('message', $message);
            return $this->response->setHeader('HX-Redirect', $targetUrl);
        }

        return redirect()->to($targetUrl)->with('message', $message);
    }

    /**
     * Streams a stored upload (strategic map or attachment).
     *
     * Uploads live outside the public document root, so they are served here
     * instead of being linked directly (standards §19, §20.4).
     */
    public function file(string $hashId, string $kind, int $attachmentId = 0)
    {
        $version = $this->resolveScorecard($hashId);

        if ($version === null) {
            throw \CodeIgniter\Exceptions\PageForbiddenException::forPageNotFound();
        }

        $file = $this->scorecardService->resolveStoredFile((int) $version['id'], $kind, $attachmentId);

        if ($file === null) {
            throw \CodeIgniter\Exceptions\PageForbiddenException::forPageNotFound();
        }

        return $this->response
            ->setHeader('Content-Type', $file['mime'])
            ->setHeader('Content-Length', (string) filesize($file['path']))
            ->setHeader('Content-Disposition', 'inline; filename="' . $file['name'] . '"')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setBody(file_get_contents($file['path']));
    }

    // ═══════════════════ DELETE ═══════════════════

    /**
     * Serves the delete-confirmation modal fragment (htmx GET → #modals-container).
     *
     * If the scorecard has multiple versions, all are listed with checkboxes so
     * the user can pick which drafts to remove. Published versions are shown
     * but disabled.
     */
    public function deleteModal(string $hashId)
    {
        $this->requireScorecardWriteAccess();

        $lineage = $this->scorecardService->getLineageVersions($hashId);

        if (! $lineage['found']) {
            return $this->response->setStatusCode(404)->setBody('');
        }

        $current = $lineage['current'];

        // Only draft scorecards may be deleted.
        if (((string) ($current['status'] ?? '')) !== ScorecardStatus::DRAFT) {
            return $this->response->setStatusCode(403)->setBody('');
        }

        $versions        = $lineage['versions'];
        $isSingleVersion = count($versions) === 1;
        $scorecardName   = (string) ($current['title'] ?? '');

        return $this->response->setBody(
            view('App\Modules\Bsc\Views\partials\_delete_modal', [
                'deleteUrl'       => site_url(ADMIN_AREA . '/bsc/delete/' . esc($hashId)),
                'scorecardName'   => $scorecardName,
                'versions'        => $versions,
                'isSingleVersion' => $isSingleVersion,
            ])
        );
    }

    /**
     * Processes the delete POST (htmx).
     *
     * Reads `version_hashes[]` from the request body, delegates to the
     * service, and returns either an HX-Redirect on success or a 422
     * error fragment rendered inside #modal-response.
     */
     public function deleteScorecard(string $hashId)
    {
        $this->requireScorecardWriteAccess();

        $versionHashes = $this->request->getPost('version_hashes') ?? [];

        if (! is_array($versionHashes)) {
            $versionHashes = [(string) $versionHashes];
        }

        $result = $this->scorecardService->deleteVersions($hashId, $versionHashes);

        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        if (! $result['success']) {
            if ($isHtmx) {
                return $this->response->setStatusCode(422)
                    ->setBody('<div class="alert alert-danger mb-0"><i class="fas fa-circle-exclamation me-2"></i>' . esc(implode(' ', $result['errors'])) . '</div>');
            }

            return redirect()->to($this->adminLink)
                ->with('error', implode(' ', $result['errors']));
        }

        $message   = lang('Bsc.deleteSuccess');
        $targetUrl = site_url(ADMIN_AREA . '/bsc/');

        if ($isHtmx) {
            session()->setFlashdata('message', $message);

            return $this->response
                ->setHeader('HX-Redirect', $targetUrl)
                ->setBody('<div data-bsc-redirect="' . esc($targetUrl) . '"></div>');
        }

        return redirect()->to($targetUrl)->with('message', $message);
    }

    private function currentUserId(): ?int
    {
        if (! function_exists('auth')) {
            return null;
        }

        try {
            $id = auth()->id();

            return $id !== null ? (int) $id : null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
