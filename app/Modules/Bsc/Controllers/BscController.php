<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Controllers;

use App\Modules\Bsc\Constants\ScorecardStatus;
use App\Modules\Bsc\Services\ScorecardService;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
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
        ];
    }

    /**
     * BSC list — scorecards datatable, performance side-panel, distribution.
     */
    public function list()
    {
        $listData = $this->scorecardService->getScorecardListData();

        return $this->render($this->viewPrefix . 'bsc_list', array_merge($this->commonData, $listData));
    }

    /**
     * New scorecard builder — reads live BSC Settings (hierarchy, periods,
     * thresholds, units) plus departments through the service.
     */
    public function new()
    {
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

        return $this->render($this->viewPrefix . 'bsc_show', array_merge($this->commonData, $data, [
            'showLink'     => site_url(ADMIN_AREA . '/bsc/show/' . $hashId),
            'editLink'     => site_url(ADMIN_AREA . '/bsc/edit/' . $hashId),
            'versionsLink' => site_url(ADMIN_AREA . '/bsc/versions/' . $hashId),
            'fileLink' => site_url(ADMIN_AREA . '/bsc/file/'),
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
        $data = $this->scorecardService->getScorecardEditData($hashId);

        if (($data['found'] ?? false) !== true) {
            return redirect()->to($this->adminLink)
                ->with('error', 'That scorecard could not be found.');
        }

        return $this->render($this->viewPrefix . 'bsc_new', array_merge($this->commonData, $data, [
            'formMode'     => 'edit',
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

        $message = $result['status'] === ScorecardStatus::DRAFT
            ? sprintf('Scorecard updated and kept as draft (%d KPIs with targets).', $result['kpiCount'])
            : sprintf('Scorecard updated successfully (%d KPIs with targets).', $result['kpiCount']);

        return redirect()->to(site_url(ADMIN_AREA . '/bsc/show/' . $hashId))->with('message', $message);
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
        $version = $this->resolveScorecard($hashId);

        if ($version === null) {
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
        $current = $this->resolveScorecard($hashId);
        $target  = $this->scorecardService->findVersionByHashId($targetHashId);

        if ($current === null || $target === null) {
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
        $reason = trim((string) $this->request->getPost('change_reason'));

        $result = $this->scorecardService->createVersionFrom($hashId, $reason, $this->currentUserId());

        if (! $result['success']) {
            return redirect()->to(site_url(ADMIN_AREA . '/bsc/versions/' . $hashId))
                ->with('error', implode(' ', $result['errors']));
        }

        $message = sprintf('Created %s from this scorecard.', (string) $result['label']);

        // $result['hashId'] is always a freshly generated public id.
        $newHash = (string) $result['hashId'];

        return redirect()->to(site_url(ADMIN_AREA . '/bsc/edit/' . $newHash))->with('message', $message);
    }

    /**
     * "Go back" to an earlier version by copying it forward as the new current
     * version. Nothing is overwritten, so the history stays intact.
     */
    public function restoreVersion(string $hashId)
    {
        $targetHash = trim((string) $this->request->getPost('target_hash'));

        $result = $this->scorecardService->restoreVersion($hashId, $targetHash, $this->currentUserId());

        if (! $result['success']) {
            return redirect()->to(site_url(ADMIN_AREA . '/bsc/versions/' . $hashId))
                ->with('error', implode(' ', $result['errors']));
        }

        $message = sprintf('Restored that version as %s.', (string) $result['label']);

        $newHash = (string) $result['hashId'];

        return redirect()->to(site_url(ADMIN_AREA . '/bsc/show/' . $newHash))->with('message', $message);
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