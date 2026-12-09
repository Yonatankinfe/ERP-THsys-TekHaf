<?php

declare(strict_types=1);

namespace App\Modules\Reports\Controllers;

use App\Modules\Reports\Config\ReportConstants;
use App\Modules\Reports\Models\EmployeeReportModel;
use App\Modules\Reports\Services\ReportExportService;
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
        protected ?ReportExportService $reportExportService = null,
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

        $this->reportService       ??= new ReportService();
        $this->reportExportService ??= new ReportExportService($this->reportService);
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
     * Displays the current employee headcount and demographic report.
     */
    public function employeeReport(): ResponseInterface|string
    {
        if ($redirect = $this->authorize()) {
            return $redirect;
        }

        try {
            $filters = [];
            foreach (['search', 'department_id', 'branch_id', 'status', 'gender', 'grade', 'marital_status', 'nationality', 'age_band', 'hire_from', 'hire_to'] as $key) {
                $filters[$key] = $this->request->getGet($key) ?? '';
            }

            $chartDataKeys = [
                'employee_headcount_trend'       => 'headcountTrend',
                'employee_headcount_department'  => 'departmentData',
                'employee_headcount_branch'      => 'branchData',
                'employee_headcount_status'      => 'statusData',
                'employee_headcount_grade'       => 'gradeData',
                'employee_gender_distribution'   => 'genderData',
                'employee_gender_department'     => 'genderDepartmentData',
                'employee_marital_status'        => 'maritalData',
                'employee_nationality'           => 'nationalityData',
                'employee_age_distribution'      => 'ageDistributionData',
                'employee_age_gender_pyramid'    => 'ageGenderData',
                'employee_hire_rate_month'       => 'hireRateMonthlyData',
                'employee_hire_termination_net'  => 'hireTerminationData',
                'employee_hires_department_branch' => 'hiresDepartmentBranchData',
                'employee_probation_pipeline'    => 'probationPipelineData',
                'employee_probation_outcome'     => 'probationOutcomeData',
                'employee_probation_days_remaining' => 'probationDaysRemainingData',
                'employee_terminations_department' => 'terminationDepartmentData',
                'employee_turnover_rate_month'   => 'turnoverRateMonthlyData',
                'employee_average_tenure_exit'   => 'averageTenureAtExitData',
                'employee_tenure_department'    => 'averageTenureDepartmentData',
                'employee_tenure_distribution'  => 'tenureDistributionData',
                'employee_retention_rate_trend' => 'retentionRateMonthlyData',
                'employee_span_control'        => 'spanControlData',
                'employee_filled_vacant_positions' => 'filledVacantPositionData',
                'employee_organization_chart'   => 'organizationChartData',
                'employee_grade_salary_band_map' => 'gradeSalaryBandData',
            ];
            $chart = strtolower(trim((string) ($this->request->getGet('chart') ?? '')));
            if ($this->request->isAJAX() && $chart !== '') {
                if (! array_key_exists($chart, $chartDataKeys)) {
                    return $this->response->setStatusCode(400)->setJSON([
                        'message' => lang('Reports.invalidEmployeeChart'),
                    ]);
                }

                $filters['hire_from'] = $this->request->getGet('date_from') ?? '';
                $filters['hire_to'] = $this->request->getGet('date_to') ?? '';
            }

            $data = (new EmployeeReportModel())->getDashboardData($filters);
            $employeeReportData = [
                'headcountTrend'       => $data['headcountTrend'],
                'departmentData'       => $data['departmentData'],
                'branchData'           => $data['branchData'],
                'statusData'           => $data['statusData'],
                'gradeData'            => $data['gradeData'],
                'genderData'           => $data['genderData'],
                'genderDepartmentData' => $data['genderDepartmentData'],
                'maritalData'          => $data['maritalData'],
                'nationalityData'      => $data['nationalityData'],
                'ageData'              => $data['ageData'],
                'ageDistributionData'  => $data['ageDistributionData'],
                'ageGenderData'        => $data['ageGenderData'],
                'hireRateMonthlyData'  => $data['hireRateMonthlyData'],
                'hireTerminationData' => $data['hireTerminationData'],
                'hiresDepartmentBranchData' => $data['hiresDepartmentBranchData'],
                'probationPipelineData' => $data['probationPipelineData'],
                'probationOutcomeData' => $data['probationOutcomeData'],
                'probationDaysRemainingData' => $data['probationDaysRemainingData'],
                'terminationDepartmentData' => $data['terminationDepartmentData'],
                'turnoverRateMonthlyData' => $data['turnoverRateMonthlyData'],
                'averageTenureAtExitData' => $data['averageTenureAtExitData'],
                'averageTenureDepartmentData' => $data['averageTenureDepartmentData'],
                'tenureDistributionData' => $data['tenureDistributionData'],
                'retentionRateMonthlyData' => $data['retentionRateMonthlyData'],
                'spanControlData' => $data['spanControlData'],
                'filledVacantPositionData' => $data['filledVacantPositionData'],
                'organizationChartData' => $data['organizationChartData'],
                'gradeSalaryBandData' => $data['gradeSalaryBandData'],
            ];

            if ($this->request->isAJAX()) {
                if ($chart !== '') {
                    $dataKey = $chartDataKeys[$chart];

                    return $this->response->setJSON([
                        'chart' => $chart,
                        'filters' => [
                            'date_from' => $data['filters']['hire_from'],
                            'date_to'   => $data['filters']['hire_to'],
                        ],
                        'data' => [$dataKey => $employeeReportData[$dataKey]],
                    ]);
                }

                return $this->response->setJSON([
                    'headcount'          => $data['headcount'],
                    'activeCount'        => $data['activeCount'],
                    'turnoverRate'       => $data['turnoverRate'],
                    'filters'            => $data['filters'],
                    'activeFilterCount'  => $data['activeFilterCount'],
                    'employeeReportData' => $employeeReportData,
                ]);
            }
            

            $data['employeeReportData'] = $employeeReportData;

            return $this->renderView(ReportConstants::VIEW_EMPLOYEE_REPORT, $data);
        } catch (Throwable $e) {
            log_message('error', '[ReportsController::employeeReport] Failed to load employee report: {message}', [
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
     * Dedicated CRM Leads report page hosting the full DataTable with filter support.
     */
    public function leadsPage(): ResponseInterface|string
    {
        if ($redirect = $this->authorize()) {
            return $redirect;
        }

        try {
            [$filter, $canViewAll, $currentUserId] = $this->resolveFilterScope();
            $data           = $this->reportService->getLeadsData($filter, $canViewAll, $currentUserId, $this->isNoCache());
            $salesEngineers = $this->reportService->getSalesEngineers();

            $data['salesEngineers']     = $salesEngineers;
            $data['canViewAll']         = $canViewAll;
            $data['filterSummaryLabel'] = $this->reportService->buildFilterSummaryLabel(
                $filter,
                $salesEngineers,
                $canViewAll,
                $currentUserId
            );

            return $this->render($this->viewPrefix . ReportConstants::VIEW_LEADS_PAGE, $data);
        } catch (Throwable $e) {
            log_message('error', '[ReportsController::leadsPage] Failed: {message}', ['message' => $e->getMessage()]);

            return redirect()->to(ADMIN_AREA)->with('error', lang('Reports.loadFailed'));
        }
    }

    /**
     * HTMX fragment: Headline KPI strip.
     */
    public function headlineStrip(): ResponseInterface|string
    {
        if ($redirect = $this->authorize()) {
            return $redirect;
        }

        [$filter, $canViewAll, $currentUserId] = $this->resolveFilterScope();
        $data = $this->reportService->getHeadlineStripData($filter, $canViewAll, $currentUserId, $this->isNoCache());

        return $this->render($this->viewPrefix . 'partials/_headline_strip', $data);
    }

    /**
     * HTMX fragment: 12-month (+ current month) trend widget.
     */
    public function trend12(): ResponseInterface|string
    {
        if ($redirect = $this->authorize()) {
            return $redirect;
        }

        [$filter, $canViewAll, $currentUserId] = $this->resolveFilterScope();
        $data = $this->reportService->get12MonthTrendData($filter, $canViewAll, $currentUserId, $this->isNoCache());
        $data['adminLink'] = site_url(ADMIN_AREA . '/reports/');
        $data['filter']    = $filter;
        $data['canExport'] = (bool) auth()->user()?->can(ReportConstants::PERMISSION_EXPORT);

        return $this->render($this->viewPrefix . 'partials/_trend_12m', $data);
    }

    /**
     * HTMX fragment: Attention strip + Inventory health.
     */
    public function attentionHealth(): ResponseInterface|string
    {
        if ($redirect = $this->authorize()) {
            return $redirect;
        }

        [$filter, $canViewAll, $currentUserId] = $this->resolveFilterScope();
        $data = $this->reportService->getAttentionAndHealthData($filter, $canViewAll, $currentUserId, $this->isNoCache());

        return $this->render($this->viewPrefix . 'partials/_attention_health', $data);
    }

    /**
     * HTMX fragment: Sales mix (category, items by region matrix, revenue by region).
     */
    public function salesMix(): ResponseInterface|string
    {
        if ($redirect = $this->authorize()) {
            return $redirect;
        }

        [$filter, $canViewAll, $currentUserId] = $this->resolveFilterScope();
        $data = $this->reportService->getSalesMixData($filter, $canViewAll, $currentUserId, $this->isNoCache());

        return $this->render($this->viewPrefix . 'partials/_sales_mix', $data);
    }

    /**
     * HTMX fragment: Top 5 customers, Top 5 items, and Engineer leaderboard.
     */
    public function topPerformers(): ResponseInterface|string
    {
        if ($redirect = $this->authorize()) {
            return $redirect;
        }

        [$filter, $canViewAll, $currentUserId] = $this->resolveFilterScope();
        $data = $this->reportService->getTopPerformersData($filter, $canViewAll, $currentUserId, $this->isNoCache());

        return $this->render($this->viewPrefix . 'partials/_top_performers', $data);
    }

    /**
     * HTMX fragment: Compact leads summary.
     */
    public function compactLeads(): ResponseInterface|string
    {
        if ($redirect = $this->authorize()) {
            return $redirect;
        }

        [$filter, $canViewAll, $currentUserId] = $this->resolveFilterScope();
        $data = $this->reportService->getCompactLeadsData($filter, $canViewAll, $currentUserId, $this->isNoCache());

        return $this->render($this->viewPrefix . 'partials/_compact_leads', $data);
    }

    /**
     * Streams the full multi-sheet Excel snapshot workbook.
     */
    public function exportSnapshot(): ResponseInterface
    {
        if ($redirect = $this->authorizeExport()) {
            return $redirect;
        }

        $filterQuery = $this->request->getUri()->getQuery();
        try {
            [$filter, $canViewAll, $currentUserId] = $this->resolveFilterScope();
            $user        = auth()->user();
            $generatedBy = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? '')) ?: ($user->username ?? 'User #' . $currentUserId);

            log_message('info', '[ReportsController::exportSnapshot] Export by user={uid} filter={query}', [
                'uid'   => $currentUserId,
                'query' => $filter->queryString(),
            ]);

            return $this->buildAndDownloadExcel(
                fn () => $this->reportExportService->buildSnapshotSpreadsheet(
                    $filter,
                    $canViewAll,
                    $currentUserId,
                    $generatedBy,
                    $this->isNoCache()
                ),
                $this->reportExportService->buildFilename($filter)
            );
        } catch (Throwable $e) {
            log_message('error', '[ReportsController::exportSnapshot] Export failed (filter={query}): {message}', [
                'query'   => $filterQuery,
                'message' => $e->getMessage(),
            ]);

            if ($this->request->isAJAX() || $this->request->hasHeader('HX-Request')) {
                return $this->response->setStatusCode(500)->setJSON(['error' => lang('Reports.exportFailed')]);
            }

            return redirect()->back()->with('error', lang('Reports.exportFailed'));
        }
    }

    /**
     * Streams a single-widget Excel workbook.
     */
    public function exportWidget(string $widget): ResponseInterface
    {
        if ($redirect = $this->authorizeExport()) {
            return $redirect;
        }

        $filterQuery = $this->request->getUri()->getQuery();
        try {
            [$filter, $canViewAll, $currentUserId] = $this->resolveFilterScope();

            log_message('info', '[ReportsController::exportWidget] Export widget={widget} user={uid} filter={query}', [
                'widget' => $widget,
                'uid'    => $currentUserId,
                'query'  => $filter->queryString(),
            ]);

            return $this->buildAndDownloadExcel(
                fn () => $this->reportExportService->buildWidgetSpreadsheet(
                    $widget,
                    $filter,
                    $canViewAll,
                    $currentUserId,
                    $this->isNoCache()
                ),
                $this->reportExportService->buildFilename($filter, $widget)
            );
        } catch (Throwable $e) {
            log_message('error', '[ReportsController::exportWidget] Export failed (widget={widget}, filter={query}): {message}', [
                'widget'  => $widget,
                'query'   => $filterQuery,
                'message' => $e->getMessage(),
            ]);

            if ($this->request->isAJAX() || $this->request->hasHeader('HX-Request')) {
                return $this->response->setStatusCode(500)->setJSON(['error' => lang('Reports.exportFailed')]);
            }

            return redirect()->back()->with('error', lang('Reports.exportFailed'));
        }
    }

    /**
     * Builds a Spreadsheet into a temp file with clean buffers and display_errors disabled,
     * then returns a DownloadResponse.
     *
     * @param callable(): \PhpOffice\PhpSpreadsheet\Spreadsheet $builder
     */
    protected function buildAndDownloadExcel(callable $builder, string $filename): ResponseInterface
    {
        if (ENVIRONMENT !== 'testing') {
            while (ob_get_level() > 0) {
                ob_end_clean();
            }
        }

        $prevDisplayErrors = ini_set('display_errors', '0');
        set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
            log_message('warning', '[ReportsExcel] PHP notice/deprecation ({severity}): {msg} in {file}:{line}', [
                'severity' => $severity,
                'msg'      => $message,
                'file'     => $file,
                'line'     => $line,
            ]);

            return true;
        });

        $tmpPath = null;
        try {
            $spreadsheet = $builder();
            $tmpPath     = $this->reportExportService->saveToTempFile($spreadsheet);
        } catch (Throwable $e) {
            if ($tmpPath !== null && is_file($tmpPath)) {
                @unlink($tmpPath);
            }
            throw $e;
        } finally {
            restore_error_handler();
            if ($prevDisplayErrors !== false) {
                ini_set('display_errors', $prevDisplayErrors);
            }
        }

        register_shutdown_function(static function () use ($tmpPath): void {
            if (is_file($tmpPath)) {
                @unlink($tmpPath);
            }
        });

        $download = $this->response->download($tmpPath, null, true);
        if ($download === null) {
            throw new \RuntimeException('Failed to create DownloadResponse for Excel export.');
        }

        $download
            ->setFileName($filename)
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Length', (string) filesize($tmpPath))
            ->setHeader('Cache-Control', 'max-age=0, no-cache')
            ->removeHeader('Content-Encoding');

        return $download;
    }

    /**
     * Validates export authorization (reports.list + reports.export).
     */
    protected function authorizeExport(): ?ResponseInterface
    {
        if ($redirect = $this->authorize()) {
            return $redirect;
        }

        if (!auth()->user()?->can(ReportConstants::PERMISSION_EXPORT)) {
            if ($this->request->isAJAX() || $this->request->hasHeader('HX-Request')) {
                return $this->response->setStatusCode(403)->setBody(esc(lang('Reports.exportNotAuthorized')));
            }

            return redirect()
                ->to(ADMIN_AREA)
                ->with('error', lang('Reports.exportNotAuthorized'));
        }

        return null;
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
