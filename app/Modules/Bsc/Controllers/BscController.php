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
            'adminLink'    => $this->adminLink,
            'newLink'      => $this->newLink,
            'settingsLink' => $this->settingsLink,
            'kpisLink'     => $this->kpisLink,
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

        return redirect()->to($this->adminLink)->with('message', $message);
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