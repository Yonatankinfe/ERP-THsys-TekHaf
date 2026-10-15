<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Controllers;

use App\Modules\Bsc\Services\DepartmentKpiService;
use App\Modules\Bsc\Services\ScorecardService;
use Bonfire\Core\AdminController;
use CodeIgniter\Exceptions\PageForbiddenException;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BscDepartmentKpisController — "Set department KPI" and Department Versioning.
 *
 * Allows a department head to cascade allocated corporate scorecard KPIs into
 * specific department measurements and quarterly targets.
 *
 * Measurement create (batch) / edit / delete run through htmx modals:
 * nothing reloads — the list is swapped back in place (hx-swap-oob).
 */
class BscDepartmentKpisController extends AdminController
{
    protected $theme      = 'Admin';
    protected $viewPrefix = 'App\Modules\Bsc\Views\\';

    protected string $adminLink;

    private DepartmentKpiService $departmentKpiService;
    private ScorecardService $scorecardService;

    /** @var array<string, mixed> */
    protected array $commonData = [];

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);

        $this->adminLink = site_url(ADMIN_AREA . '/bsc/');

        $this->departmentKpiService = service('departmentKpiService');
        $this->scorecardService     = service('scorecardService');

        $this->commonData = [
            'adminLink' => $this->adminLink,
        ];
    }

    /**
     * The cascade screen for one scorecard version and department version.
     */
    public function index(string $hashId, ?string $deptVersionHash = null)
    {
        $departmentIds = $this->requireHeadDepartments();

        $data = $this->departmentKpiService->getBoardData(
            $hashId,
            $departmentIds,
            $deptVersionHash,
            $this->currentUserId()
        );

        // Locked scoreboard shows the full picture: KPIs → measurements → assigned employees.
        if (! empty($data['isLocked'])) {
            $empBoard = service('employeeKpiService')->getAssignmentBoardData(
                $hashId,
                $departmentIds,
                $data['deptVersion']['hashId'] ?? null,
                null
            );
            $data['employeeBoard'] = ($empBoard['found'] ?? false) ? $empBoard : null;
        }

        if (($data['found'] ?? false) !== true) {
            return redirect()->to($this->adminLink)
                ->with('error', ($data['reason'] ?? '') === 'forbidden'
                    ? 'That scorecard is not assigned to your department.'
                    : 'That scorecard could not be found.');
        }

        $activeHash = (string) ($data['deptVersion']['hashId'] ?? '');
        $saveUrl    = $activeHash !== ''
            ? site_url(ADMIN_AREA . '/bsc/department-kpi/' . $hashId . '/version/' . $activeHash . '/save')
            : site_url(ADMIN_AREA . '/bsc/department-kpi/' . $hashId . '/save');

        $assignUrl = $activeHash !== ''
            ? site_url(ADMIN_AREA . '/bsc/department-kpi/' . $hashId . '/version/' . $activeHash . '/assign-employees')
            : site_url(ADMIN_AREA . '/bsc/department-kpi/' . $hashId . '/assign-employees');

        return $this->render($this->viewPrefix . 'bsc_department_kpi', array_merge($this->commonData, $data, [
            'showLink'              => site_url(ADMIN_AREA . '/bsc/show/' . $hashId),
            'saveLink'              => $saveUrl,
            'assignEmployeesUrl'    => $assignUrl,
            'createVersionModalUrl' => site_url(ADMIN_AREA . '/bsc/department-kpi/' . $hashId . '/create-version-modal'),
            'createVersionUrl'      => site_url(ADMIN_AREA . '/bsc/department-kpi/' . $hashId . '/create-version'),
            'baseDeptKpiUrl'        => site_url(ADMIN_AREA . '/bsc/department-kpi/' . $hashId),
            'departmentLink'        => $this->adminLink,
            // New: modal CRUD + publish endpoints for this board.
            'publishUrl'            => $this->dkUrl($hashId, $activeHash, '/publish'),
        ]));
    }

    /**
     * Saves as draft or publishes the caller's department KPIs.
     *
     * Kept for compatibility: the modal UI no longer posts here — each modal
     * saves immediately and `publish()` locks the version.
     */
    public function save(string $hashId, ?string $deptVersionHash = null)
    {
        $departmentIds = $this->requireHeadDepartments();

        $result = $this->departmentKpiService->save(
            $hashId,
            $departmentIds,
            (array) $this->request->getPost(),
            $this->currentUserId(),
            $deptVersionHash
        );

        $targetHash = (string) ($result['deptVersionHash'] ?? $deptVersionHash ?? '');
        $backUrl    = $targetHash !== ''
            ? site_url(ADMIN_AREA . '/bsc/department-kpi/' . $hashId . '/version/' . $targetHash)
            : site_url(ADMIN_AREA . '/bsc/department-kpi/' . $hashId);

        if (! $result['success']) {
            return redirect()->to($backUrl)->withInput()
                ->with('error', implode(' ', $result['errors']));
        }

        $message = ($result['action'] ?? '') === 'publish'
            ? sprintf('Department KPIs (%s) published and locked successfully (%d measurements).', (string) $result['label'], (int) $result['saved'])
            : sprintf('Department KPIs (%s) saved as draft (%d measurements).', (string) $result['label'], (int) $result['saved']);

        return redirect()->to($backUrl)->with('message', $message);
    }

    // ═══════════════════ MEASUREMENT MODALS (htmx, no refresh) ═══════════════════

    /**
     * GET — batch "Add measurements" modal for one corporate KPI.
     *
     * Swapped into #modals-container. Nothing is persisted here; the form
     * POSTs every filled row at once to storeMeasurements().
     */
    public function measurementsModal(string $hashId, ?string $deptVersionHash = null)
    {
        $departmentIds = $this->requireHeadDepartments();

        $kpiId = (int) ($this->request->getGet('kpi_id') ?: 0);

        $data = $this->departmentKpiService->getMeasurementModalData(
            $hashId,
            $departmentIds,
            $deptVersionHash,
            $kpiId
        );

        if (($data['found'] ?? false) !== true) {
            $message = ($data['reason'] ?? '') === 'locked'
                ? 'This department version is published and locked. Create a new version to keep editing.'
                : 'That KPI could not be found for your department.';

            return $this->response->setBody($this->dkToastScript($message));
        }

        $data['storeUrl'] = $this->dkUrl($hashId, (string) ($data['deptVersionHash'] ?? ''), '/measurements');

        return $this->response->setBody(
            view('App\Modules\Bsc\Views\partials\_dept_measurements_modal', $data)
        );
    }

    /**
     * POST — saves MANY measurements for one KPI in a single transaction.
     *
     * Error   → alert fragment into #dkModalResponse (modal stays open, values kept).
     * Success → OOB swap of #dk-measurements-{kpiId} + dkAfterSave() script.
     */
    public function storeMeasurements(string $hashId, ?string $deptVersionHash = null)
    {
        $departmentIds = $this->requireHeadDepartments();

        $kpiId = (int) ($this->request->getPost('kpi_id') ?: 0);
        $rows  = (array) ($this->request->getPost('measurements') ?: []);

        $result = $this->departmentKpiService->saveMeasurementsBatch(
            $hashId,
            $departmentIds,
            $deptVersionHash,
            $kpiId,
            $rows,
            $this->currentUserId()
        );

        if (($result['success'] ?? false) === true) {
            $result['kpiId'] = $kpiId;
        }

        return $this->dkMutationResponse($hashId, $departmentIds, $result);
    }

    /**
     * GET — edit modal for ONE measurement.
     */
    public function measurementEditModal(string $hashId, string $deptVersionHash = '0', int $measurementId = 0)
    {
        $departmentIds = $this->requireHeadDepartments();

        $data = $this->departmentKpiService->getMeasurementForEdit(
            $hashId,
            $departmentIds,
            $this->dkNormVersion($deptVersionHash),
            (int) $measurementId
        );

        if (($data['found'] ?? false) !== true) {
            return $this->response->setBody(
                $this->dkToastScript('That measurement could not be found, or its version is locked.')
            );
        }

        $data['updateUrl'] = $this->dkUrl(
            $hashId,
            (string) ($data['deptVersionHash'] ?? ''),
            '/measurement-update/' . (int) $measurementId
        );

        return $this->response->setBody(
            view('App\Modules\Bsc\Views\partials\_dept_measurement_edit_modal', $data)
        );
    }

    /**
     * POST — updates one measurement and its targets, swaps the list back.
     */
    public function updateMeasurement(string $hashId, string $deptVersionHash = '0', int $measurementId = 0)
    {
        $departmentIds = $this->requireHeadDepartments();

        $result = $this->departmentKpiService->updateMeasurement(
            $hashId,
            $departmentIds,
            $this->dkNormVersion($deptVersionHash),
            (int) $measurementId,
            (array) $this->request->getPost(),
            $this->currentUserId()
        );

        return $this->dkMutationResponse($hashId, $departmentIds, $result);
    }

    /**
     * GET — delete confirmation modal for ONE measurement.
     */
    public function measurementDeleteModal(string $hashId, string $deptVersionHash = '0', int $measurementId = 0)
    {
        $departmentIds = $this->requireHeadDepartments();

        $data = $this->departmentKpiService->getMeasurementForEdit(
            $hashId,
            $departmentIds,
            $this->dkNormVersion($deptVersionHash),
            (int) $measurementId
        );

        if (($data['found'] ?? false) !== true) {
            return $this->response->setBody(
                $this->dkToastScript('That measurement could not be found, or its version is locked.')
            );
        }

        $data['destroyUrl'] = $this->dkUrl(
            $hashId,
            (string) ($data['deptVersionHash'] ?? ''),
            '/measurement-destroy/' . (int) $measurementId
        );

        return $this->response->setBody(
            view('App\Modules\Bsc\Views\partials\_dept_measurement_delete_modal', $data)
        );
    }

    /**
     * POST — deletes one measurement (and its targets), swaps the list back.
     */
    public function destroyMeasurement(string $hashId, string $deptVersionHash = '0', int $measurementId = 0)
    {
        $departmentIds = $this->requireHeadDepartments();

        $result = $this->departmentKpiService->deleteMeasurement(
            $hashId,
            $departmentIds,
            $this->dkNormVersion($deptVersionHash),
            (int) $measurementId,
            $this->currentUserId()
        );

        return $this->dkMutationResponse($hashId, $departmentIds, $result);
    }

    /**
     * POST — publishes (locks) the caller's department version.
     *
     * On success the board is reloaded (it becomes read-only), matching the
     * createVersion() behaviour. Errors toast in place.
     */
    public function publish(string $hashId, ?string $deptVersionHash = null)
    {
        $departmentIds = $this->requireHeadDepartments();

        $result = $this->departmentKpiService->publishDepartmentVersion(
            $hashId,
            $departmentIds,
            $deptVersionHash,
            $this->currentUserId()
        );

        $isHtmx   = $this->request->getHeaderLine('HX-Request') === 'true';
        $boardUrl = $this->dkBoardUrl($hashId, (string) ($result['deptVersionHash'] ?? ''));

        if (! ($result['success'] ?? false)) {
            $errors = implode(' ', (array) ($result['errors'] ?? ['Could not publish.']));

            if ($isHtmx) {
                return $this->response->setBody($this->dkToastScript($errors));
            }

            return redirect()->to($boardUrl)->with('error', $errors);
        }

        $message = (string) ($result['message'] ?? 'Published.');

        if ($isHtmx) {
            // For HTMX, show a toast and then redirect after a short delay
            return $this->response->setBody(
                '<script>window.dkToast && window.dkToast(' . json_encode($message) . ', "success");</script>'
                . '<script>setTimeout(function () { window.location.href = "' . $boardUrl . '"; }, 1500);</script>'
            );
        }

        return redirect()->to($boardUrl)->with('message', $message);
    }

    // ═══════════════════ SHARED htmx HELPERS ═══════════════════

    /**
     * '0' from the version-less routes means "no department version hash".
     */
    private function dkNormVersion(string $value): ?string
    {
        return ($value === '' || $value === '0') ? null : $value;
    }

    private function dkBoardUrl(string $hashId, string $deptVersionHash): string
    {
        $url = site_url(ADMIN_AREA . '/bsc/department-kpi/' . $hashId);

        return ($deptVersionHash !== '' && $deptVersionHash !== '0')
            ? $url . '/version/' . $deptVersionHash
            : $url;
    }

    private function dkUrl(string $hashId, string $deptVersionHash, string $suffix): string
    {
        return $this->dkBoardUrl($hashId, $deptVersionHash) . $suffix;
    }

    /**
     * A <script> fragment that shows a toast in the current page — used when
     * a modal request fails before a modal could even open.
     */
    private function dkToastScript(string $message, string $kind = 'error'): string
    {
        return '<script>window.dkToast && window.dkToast(' . json_encode($message) . ', ' . json_encode($kind) . ');</script>';
    }

    /**
     * Shapes the htmx answer for any measurement mutation.
     */
    private function dkMutationResponse(string $hashId, array $departmentIds, array $result): ResponseInterface
    {
        $isHtmx   = $this->request->getHeaderLine('HX-Request') === 'true';
        $boardUrl = $this->dkBoardUrl($hashId, (string) ($result['deptVersionHash'] ?? ''));

        if (! ($result['success'] ?? false)) {
            $errors = (array) ($result['errors'] ?? []);
            $alert  = '<div class="alert alert-danger mb-0"><i class="fas fa-circle-exclamation me-2"></i>'
                . esc(implode(' ', $errors !== [] ? $errors : ['Could not save.'])) . '</div>';

            if ($isHtmx) {
                return $this->response->setBody($alert);
            }

            return redirect()->to($boardUrl)->with('error', implode(' ', $errors));
        }

        if ($isHtmx) {
            return $this->dkMeasurementsFragment(
                $hashId,
                $departmentIds,
                (string) ($result['deptVersionHash'] ?? ''),
                (int) ($result['kpiId'] ?? 0),
                (string) ($result['message'] ?? 'Saved.')
            );
        }

        return redirect()->to($boardUrl)->with('message', (string) ($result['message'] ?? 'Saved.'));
    }

    /**
     * The success body: the refreshed list as an out-of-band swap + the
     * dkAfterSave() script (toast + modal close). Normal target content is
     * the script; the OOB div replaces #dk-measurements-{kpiId} in place.
     */
    private function dkMeasurementsFragment(
        string $hashId,
        array $departmentIds,
        string $deptVersionHash,
        int $kpiId,
        string $message
    ): ResponseInterface {
        $data = $this->departmentKpiService->getMeasurementsForKpi(
            $hashId,
            $departmentIds,
            $deptVersionHash !== '' ? $deptVersionHash : null,
            $kpiId
        );

        if (($data['found'] ?? false) !== true || $kpiId <= 0) {
            return $this->response->setBody(
                '<script>window.dkToast && window.dkToast(' . json_encode('Saved — reload the page to refresh the list.') . ', "error");'
                . 'window.dkCloseModal && window.dkCloseModal();</script>'
            );
        }

        $dv = (string) ($data['deptVersionHash'] ?? $deptVersionHash);

        $list = view('App\Modules\Bsc\Views\partials\_dept_measurements_list', [
            'kpiId'         => $kpiId,
            'kpiName'       => (string) ($data['kpiName'] ?? ''),
            'measurements'  => (array) ($data['measurements'] ?? []),
            'periods'       => (array) ($data['periods'] ?? []),
            'isLocked'      => (bool) ($data['isLocked'] ?? false),
            'modalUrl'      => $this->dkUrl($hashId, $dv, '/measurements-modal?kpi_id=' . $kpiId),
            'editBaseUrl'   => $this->dkUrl($hashId, $dv, '/measurement-edit'),
            'deleteBaseUrl' => $this->dkUrl($hashId, $dv, '/measurement-delete'),
        ]);

        return $this->response->setBody(
            '<div id="dk-measurements-' . $kpiId . '" hx-swap-oob="outerHTML">' . $list . '</div>'
            . '<script>window.dkAfterSave && window.dkAfterSave(' . json_encode($message) . ');</script>'
        );
    }

    // ═══════════════════ DEPARTMENT VERSIONING ═══════════════════

    /**
     * Renders modal dialog fragment for creating a new department version.
     */
    public function createVersionModal(string $hashId)
    {
        $departmentIds = $this->requireHeadDepartments();
        $primaryDeptId = (int) $departmentIds[0];

        $version = model(\App\Modules\Bsc\Models\BscVersionsModel::class)->findByHashId($hashId);
        if ($version === null) {
            throw PageForbiddenException::forPageNotFound();
        }

        $latest = model(\App\Modules\Bsc\Models\BscDepartmentVersionsModel::class)->findLatestForDepartment((int) $version['id'], $primaryDeptId);
        if ($latest !== null && (string) ($latest['status'] ?? 'draft') === 'published') {
            throw PageForbiddenException::forPageNotFound();
        }

        if ($latest !== null && (string) ($latest['status'] ?? 'draft') === 'draft') {
            throw PageForbiddenException::forPageNotFound();
        }

        $nextLabel = model(\App\Modules\Bsc\Models\BscDepartmentVersionsModel::class)->getNextLabel((int) $version['id'], $primaryDeptId);

        return $this->render('App\Modules\Bsc\Views\partials\_dept_version_create_modal', [
            'createUrl' => site_url(ADMIN_AREA . '/bsc/department-kpi/' . $hashId . '/create-version'),
            'nextLabel' => $nextLabel,
        ]);
    }

    /**
     * Creates a new department version by cloning forward the latest version.
     */
    public function createVersion(string $hashId)
    {
        $departmentIds = $this->requireHeadDepartments();
        $primaryDeptId = (int) $departmentIds[0];

        $version = model(\App\Modules\Bsc\Models\BscVersionsModel::class)->findByHashId($hashId);
        if ($version === null) {
            throw PageForbiddenException::forPageNotFound();
        }

        $latest = model(\App\Modules\Bsc\Models\BscDepartmentVersionsModel::class)->findLatestForDepartment((int) $version['id'], $primaryDeptId);
        if ($latest !== null && (string) ($latest['status'] ?? '') === 'published') {
            $assignUrl = site_url(ADMIN_AREA . '/bsc/department-kpi/' . $hashId . '/version/' . (string) ($latest['hash_id'] ?? '') . '/assign-employees');
            if ($this->request->getHeaderLine('HX-Request') === 'true') {
                session()->setFlashdata('message', 'This department version is published. Please proceed to assigning employees.');
                return $this->response->setHeader('HX-Redirect', $assignUrl);
            }

            return redirect()->to($assignUrl)->with('message', 'This department version is published. Please proceed to assigning employees.');
        }

        $reason = trim((string) $this->request->getPost('change_reason'));

        $result = $this->departmentKpiService->createDepartmentVersion(
            $hashId,
            $departmentIds,
            $reason,
            $this->currentUserId()
        );

        $isHtmx = $this->request->getHeaderLine('HX-Request') === 'true';

        if (! $result['success']) {
            if ($isHtmx) {
                return $this->response->setStatusCode(422)
                    ->setBody('<div class="alert alert-danger mb-0"><i class="fas fa-circle-exclamation me-2"></i>' . esc(implode(' ', $result['errors'])) . '</div>');
            }

            return redirect()->to(site_url(ADMIN_AREA . '/bsc/department-kpi/' . $hashId))
                ->with('error', implode(' ', $result['errors']));
        }

        $message   = sprintf('Created new draft version %s. You can now edit measurements.', (string) $result['label']);
        $newHash   = (string) $result['hashId'];
        $targetUrl = site_url(ADMIN_AREA . '/bsc/department-kpi/' . $hashId . '/version/' . $newHash);

        if ($isHtmx) {
            // For HTMX, show a toast and then redirect after a short delay
            return $this->response->setBody(
                '<script>window.dkToast && window.dkToast(' . json_encode($message) . ', "success");</script>'
                . '<script>setTimeout(function () { window.location.href = "' . $targetUrl . '"; }, 1500);</script>'
            );
        }

        return redirect()->to($targetUrl)->with('message', $message);
    }

    // ═══════════════════ AUTHORISATION ═══════════════════

    /**
     * The departments this login heads, or a 403.
     *
     * @return list<int>
     */
    private function requireHeadDepartments(): array
    {
        $ids = $this->scorecardService->getHeadDepartmentIds($this->currentUserId());

        if ($ids === []) {
            throw PageForbiddenException::forPageNotFound();
        }

        return $ids;
    }

    private function currentUserId(): ?int
    {
        if (! function_exists('auth')) {
            return null;
        }

        try {
            $id = auth()->id();

            return $id !== null ? (int) $id : null;
        } catch (\Throwable) {
            return null;
        }
    }
}