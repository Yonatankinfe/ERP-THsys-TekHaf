<?php

declare(strict_types=1);

namespace App\Modules\Reports\Controllers;

use App\Modules\Reports\Config\ReportConstants;
use App\Modules\Reports\Services\ReportService;
use App\Modules\Reports\ValueObjects\ReportFilter;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use Throwable;

/**
 * Reports controller providing executive dashboards, financial summaries,
 * and client interest breakdowns.
 */
class ReportsController extends AdminController
{
    protected $theme      = 'Admin';
    protected $viewPrefix = 'App\Modules\Reports\Views\\';

    public function __construct(
        protected ?ReportService $reportService = null,
    ) {
    }

    /**
     * Initializes controller and lazy-loads dependencies.
     */
    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger,
    ): void {
        parent::initController($request, $response, $logger);

        $this->reportService ??= new ReportService();
    }

    /**
     * Delegates to snapshot report to preserve both GET and POST routes.
     */
    public function list(): ResponseInterface|string
    {
        return $this->snapshot();
    }

    /**
     * Displays main report snapshot containing regional, agent, item, and quote summaries.
     */
    public function snapshot(): ResponseInterface|string
    {
        if ($redirect = $this->authorize()) {
            return $redirect;
        }

        try {
            [$filter, $canViewAll, $currentUserId] = $this->resolveFilterScope();
            $data = $this->reportService->getSnapshotData($filter, $canViewAll, $currentUserId, $this->isNoCache());

            return $this->renderView(ReportConstants::VIEW_SNAPSHOT, $data);
        } catch (Throwable $e) {
            log_message('error', '[ReportsController::snapshot] Failed to load snapshot: {message}', [
                'message'   => $e->getMessage(),
                'exception' => $e,
            ]);

            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Reports.loadFailed'));
        }
    }

    /**
     * HTMX fragment endpoint for filtered Customer Leads & Pipeline + DataTable.
     */
    public function leadsSnapshot(): ResponseInterface|string
    {
        if ($redirect = $this->authorize()) {
            return $redirect;
        }

        try {
            [$filter, $canViewAll, $currentUserId] = $this->resolveFilterScope();
            $data           = $this->reportService->getLeadsData($filter, $canViewAll, $currentUserId, $this->isNoCache());
            $salesEngineers = $this->reportService->getSalesEngineers();

            $data['filterSummaryLabel'] = $this->reportService->buildFilterSummaryLabel(
                $filter,
                $salesEngineers,
                $canViewAll,
                $currentUserId
            );
            $data['isHtmxOob'] = true;

            $pushUrl = site_url(ADMIN_AREA . '/reports/snapshot') . '?' . $filter->queryString();
            $this->response->setHeader('HX-Push-Url', $pushUrl);

            return $this->render($this->viewPrefix . ReportConstants::VIEW_LEADS, $data);
        } catch (Throwable $e) {
            log_message('error', '[ReportsController::leadsSnapshot] Failed to load leads fragment: {message}', [
                'message'   => $e->getMessage(),
                'exception' => $e,
            ]);

            return $this->response
                ->setStatusCode(500)
                ->setBody('<div class="alert alert-danger mb-0">' . esc(lang('Reports.loadFailed')) . '</div>');
        }
    }

    /**
     * Displays proforma quote summary metrics and trend chart.
     */
    public function proformaReport(): ResponseInterface|string
    {
        if ($redirect = $this->authorize()) {
            return $redirect;
        }

        try {
            [$filter, $canViewAll, $currentUserId] = $this->resolveFilterScope();
            $data = $this->reportService->getProformaData($filter, $canViewAll, $currentUserId, $this->isNoCache());

            return $this->renderView(ReportConstants::VIEW_PROFORMA, $data);
        } catch (Throwable $e) {
            log_message('error', '[ReportsController::proformaReport] Failed to load proforma report: {message}', [
                'message'   => $e->getMessage(),
                'exception' => $e,
            ]);

            return $this->response
                ->setStatusCode(500)
                ->setBody('<div class="alert alert-danger mb-0">' . esc(lang('Reports.loadFailed')) . '</div>');
        }
    }

    /**
     * Displays sales invoice summary metrics and trend chart.
     */
    public function salesSnapshot(): ResponseInterface|string
    {
        if ($redirect = $this->authorize()) {
            return $redirect;
        }

        try {
            [$filter, $canViewAll, $currentUserId] = $this->resolveFilterScope();
            $data = $this->reportService->getSalesData($filter, $canViewAll, $currentUserId, $this->isNoCache());

            return $this->renderView(ReportConstants::VIEW_SALES, $data);
        } catch (Throwable $e) {
            log_message('error', '[ReportsController::salesSnapshot] Failed to load sales snapshot: {message}', [
                'message'   => $e->getMessage(),
                'exception' => $e,
            ]);

            return $this->response
                ->setStatusCode(500)
                ->setBody('<div class="alert alert-danger mb-0">' . esc(lang('Reports.loadFailed')) . '</div>');
        }
    }

    /**
     * Renders summary widget view.
     */
    public function widget(): ResponseInterface|string
    {
        if ($redirect = $this->authorize()) {
            return $redirect;
        }

        try {
            $data = $this->reportService->getWidgetData();

            return $this->renderView(ReportConstants::VIEW_WIDGET, $data);
        } catch (Throwable $e) {
            log_message('error', '[ReportsController::widget] Failed to load widget data: {message}', [
                'message'   => $e->getMessage(),
                'exception' => $e,
            ]);

            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Reports.loadFailed'));
        }
    }

    /**
     * Displays clients grouped by region.
     */
    public function clientsByRegion(): ResponseInterface|string
    {
        if ($redirect = $this->authorize()) {
            return $redirect;
        }

        try {
            [$filter] = $this->resolveFilterScope();
            $data     = $this->reportService->getClientsByRegion($filter);

            return $this->renderView(ReportConstants::VIEW_CLIENTS_BY_REGION, $data);
        } catch (Throwable $e) {
            log_message('error', '[ReportsController::clientsByRegion] Failed to load clients by region: {message}', [
                'message'   => $e->getMessage(),
                'exception' => $e,
            ]);

            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Reports.loadFailed'));
        }
    }

    /**
     * Displays detailed client records with regional metadata.
     */
    public function detailedClientsByRegion(): ResponseInterface|string
    {
        if ($redirect = $this->authorize()) {
            return $redirect;
        }

        try {
            [$filter] = $this->resolveFilterScope();
            $data     = $this->reportService->getDetailedClientsByRegion($filter);

            return $this->renderView(ReportConstants::VIEW_DETAILED_CLIENTS_BY_REGION, $data);
        } catch (Throwable $e) {
            log_message('error', '[ReportsController::detailedClientsByRegion] Failed to load detailed clients by region: {message}', [
                'message'   => $e->getMessage(),
                'exception' => $e,
            ]);

            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Reports.loadFailed'));
        }
    }

    /**
     * Dev-only superadmin reconciliation endpoint returning SQL, counts, totals, and cache keys.
     */
    public function debugTotals(): ResponseInterface
    {
        if (ENVIRONMENT === 'production' || !auth()->user()?->inGroup('superadmin')) {
            return $this->response->setStatusCode(403)->setJSON(['error' => 'Forbidden']);
        }

        [$filter, $canViewAll, $currentUserId] = $this->resolveFilterScope();
        $payload = $this->reportService->getDebugTotals($filter, $canViewAll, $currentUserId);

        return $this->response->setJSON($payload);
    }

    /**
     * Whether dev-only cache bypass (?nocache=1) was requested.
     */
    protected function isNoCache(): bool
    {
        return ENVIRONMENT !== 'production' && (string) $this->request->getGet('nocache') === '1';
    }

    /**
     * Resolves validated ReportFilter and user permission scope from the current request.
     *
     * @return array{0: ReportFilter, 1: bool, 2: int|null}
     */
    protected function resolveFilterScope(): array
    {
        $user          = auth()->user();
        $canViewAll    = (bool) ($user?->can(ReportConstants::PERMISSION_VIEW_ALL) || $user?->can('reports.all_access'));
        $currentUserId = $user?->id !== null ? (int) $user->id : null;
        $allowedIds    = $canViewAll ? $this->reportService->getAllowedSalesEngineerIds() : [];

        $filter = ReportFilter::fromRequest(
            $this->request,
            $canViewAll,
            $currentUserId,
            $allowedIds
        );

        return [$filter, $canViewAll, $currentUserId];
    }

    /**
     * Validates user authorization for reports access.
     */
    protected function authorize(): ?ResponseInterface
    {
        if (!auth()->user()?->can(ReportConstants::PERMISSION_LIST)) {
            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Reports.notAuthorized'));
        }

        return null;
    }

    /**
     * Renders view using Bonfire admin layout or partial table for AJAX POST.
     *
     * @param array<string, mixed> $data
     */
    protected function renderView(string $viewName, array $data = []): string
    {
        return $this->render($this->resolveView($viewName), $data);
    }

    /**
     * Resolves view path based on HTTP method (partial table on POST).
     */
    protected function resolveView(string $defaultView): string
    {
        $view = $this->request->is('post')
            ? ReportConstants::VIEW_TABLE
            : $defaultView;

        return $this->viewPrefix . $view;
    }
}
