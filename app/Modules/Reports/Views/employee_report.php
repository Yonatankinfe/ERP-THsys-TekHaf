<?php $this->extend('master'); ?>

<?php $this->section('styles'); ?>
<link rel="stylesheet" href="<?= base_url('assets/erp/css/erp-tokens.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/erp/css/erp-components.css') ?>">
<?= load_module_css('Reports', 'reports') ?>
<?php $this->endSection(); ?>

<?php $this->section('main'); ?>
<?php
$employeeFilters = $filters ?? [];
$filterOptions = $filterOptions ?? ['departments' => [], 'branches' => [], 'statuses' => [], 'genders' => [], 'grades' => [], 'maritalStatuses' => [], 'nationalities' => [], 'ageBands' => []];
$activeFilterCount = (int) ($activeFilterCount ?? 0);
$employeeTable = static function (string $caption, array $headers, array $rows): string {
    ob_start(); ?>
    <div class="employee-report-table-wrap">
        <table class="table table-sm table-hover align-middle mb-0 employee-report-table">
            <caption class="visually-hidden"><?= esc($caption) ?></caption>
            <thead><tr>
                <?php foreach ($headers as $header): ?><th scope="col"><?= esc($header) ?></th><?php endforeach; ?>
            </tr></thead>
            <tbody>
                <?php if ($rows === []): ?>
                    <tr><td colspan="<?= count($headers) ?>" class="text-center text-body-secondary py-4"><?= esc(lang('Reports.noChartData')) ?></td></tr>
                <?php else: ?>
                    <?php foreach ($rows as $row): ?><tr>
                        <?php foreach ($row as $cell): ?><td><?= esc((string) $cell) ?></td><?php endforeach; ?>
                    </tr><?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php
    return (string) ob_get_clean();
};
$countTable = static function (string $caption, array $items) use ($employeeTable): string {
    $rows = array_map(
        static fn (array $item): array => [(string) ($item['label'] ?? ''), number_format((int) ($item['count'] ?? 0))],
        $items
    );

    return $employeeTable($caption, [lang('Reports.category'), lang('Reports.employees')], $rows);
};
?>
<div class="reports-page employee-report-page is-initial-loading" data-employee-report-page aria-busy="true">
    <x-page-head>
        <div class="employee-report-head">
            <div>
                <h2><?= lang('Reports.employeeReportTitle') ?></h2>
                <p><?= lang('Reports.employeeReportSubtitle') ?></p>
                <small><span data-employee-updated-label><?= lang('Reports.lastUpdated') ?></span>: <span data-employee-updated><?= date('M j, Y H:i') ?></span></small>
            </div>
            <div class="employee-report-head-actions">
                <button type="button"
                        class="employee-report-filter-toggle"
                        data-employee-filter-toggle
                        aria-expanded="<?= $activeFilterCount > 0 ? 'true' : 'false' ?>"
                        aria-controls="employeeReportFilterPanel">
                    <i class="fas fa-sliders-h" aria-hidden="true"></i>
                    <span><?= lang('Reports.filterEmployees') ?></span>
                    <span class="employee-report-filter-count" data-employee-filter-count <?= $activeFilterCount === 0 ? 'hidden' : '' ?>><?= $activeFilterCount ?></span>
                </button>
            </div>
        </div>
    </x-page-head>

    <section class="employee-report-filter-area reports-section-mb" aria-label="<?= esc(lang('Reports.filterEmployees')) ?>">
        <div id="employeeReportFilterPanel" class="employee-report-filter-panel" data-employee-filter-panel <?= $activeFilterCount === 0 ? 'hidden' : '' ?>>
            <form method="get" action="<?= esc(site_url(ADMIN_AREA . '/reports/employees')) ?>" class="employee-report-filter-form" data-employee-filter-form>
                <label class="employee-report-search">
                    <?= lang('Reports.employeeSearchLabel') ?>
                    <span class="employee-report-search-control">
                        <i class="fas fa-search" aria-hidden="true"></i>
                        <input type="search" name="search" class="form-control" value="<?= esc($employeeFilters['search'] ?? '') ?>" placeholder="<?= esc(lang('Reports.searchEmployeesPlaceholder')) ?>" autocomplete="off">
                    </span>
                </label>
                <label>
                    <?= lang('Reports.departmentFilterLabel') ?>
                    <select name="department_id" class="form-select">
                        <option value=""><?= lang('Reports.allDepartments') ?></option>
                        <?php foreach ($filterOptions['departments'] as $option): ?>
                            <option value="<?= esc((string) $option['id']) ?>" <?= (string) ($employeeFilters['department_id'] ?? '') === (string) $option['id'] ? 'selected' : '' ?>><?= esc($option['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    <?= lang('Reports.branchFilterLabel') ?>
                    <select name="branch_id" class="form-select">
                        <option value=""><?= lang('Reports.allBranches') ?></option>
                        <?php foreach ($filterOptions['branches'] as $option): ?>
                            <option value="<?= esc((string) $option['id']) ?>" <?= (string) ($employeeFilters['branch_id'] ?? '') === (string) $option['id'] ? 'selected' : '' ?>><?= esc($option['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    <?= lang('Reports.statusFilterLabel') ?>
                    <select name="status" class="form-select">
                        <option value=""><?= lang('Reports.allEmploymentStatuses') ?></option>
                        <?php foreach ($filterOptions['statuses'] as $option): ?>
                            <option value="<?= esc($option['value']) ?>" <?= ($employeeFilters['status'] ?? '') === $option['value'] ? 'selected' : '' ?>><?= esc($option['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    <?= lang('Reports.genderFilterLabel') ?>
                    <select name="gender" class="form-select">
                        <option value=""><?= lang('Reports.allGenders') ?></option>
                        <?php foreach ($filterOptions['genders'] as $option): ?>
                            <option value="<?= esc($option['value']) ?>" <?= ($employeeFilters['gender'] ?? '') === $option['value'] ? 'selected' : '' ?>><?= esc($option['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    <?= lang('Reports.gradeFilterLabel') ?>
                    <select name="grade" class="form-select">
                        <option value=""><?= lang('Reports.allGrades') ?></option>
                        <?php foreach ($filterOptions['grades'] as $grade): ?>
                            <option value="<?= esc($grade) ?>" <?= ($employeeFilters['grade'] ?? '') === $grade ? 'selected' : '' ?>><?= esc($grade) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    <?= lang('Reports.maritalStatusFilterLabel') ?>
                    <select name="marital_status" class="form-select">
                        <option value=""><?= lang('Reports.allMaritalStatuses') ?></option>
                        <?php foreach ($filterOptions['maritalStatuses'] as $option): ?>
                            <option value="<?= esc($option['value']) ?>" <?= ($employeeFilters['marital_status'] ?? '') === $option['value'] ? 'selected' : '' ?>><?= esc($option['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    <?= lang('Reports.nationalityFilterLabel') ?>
                    <select name="nationality" class="form-select">
                        <option value=""><?= lang('Reports.allNationalities') ?></option>
                        <?php foreach ($filterOptions['nationalities'] as $option): ?>
                            <option value="<?= esc($option['value']) ?>" <?= ($employeeFilters['nationality'] ?? '') === $option['value'] ? 'selected' : '' ?>><?= esc($option['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    <?= lang('Reports.ageBandFilterLabel') ?>
                    <select name="age_band" class="form-select">
                        <option value=""><?= lang('Reports.allAgeBands') ?></option>
                        <?php foreach ($filterOptions['ageBands'] as $option): ?>
                            <option value="<?= esc($option['value']) ?>" <?= ($employeeFilters['age_band'] ?? '') === $option['value'] ? 'selected' : '' ?>><?= esc($option['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <div class="employee-report-hire-range">
                    <label><?= lang('Reports.hireDateFrom') ?><input type="text" name="hire_from" class="form-control employee-report-global-date-input" data-employee-global-date autocomplete="off" readonly placeholder="<?= esc(lang('Reports.selectDate'), 'attr') ?>" value="<?= esc($employeeFilters['hire_from'] ?? '') ?>"></label>
                    <label><?= lang('Reports.hireDateTo') ?><input type="text" name="hire_to" class="form-control employee-report-global-date-input" data-employee-global-date autocomplete="off" readonly placeholder="<?= esc(lang('Reports.selectDate'), 'attr') ?>" value="<?= esc($employeeFilters['hire_to'] ?? '') ?>"></label>
                </div>
                <div class="employee-report-filter-actions">
                    <button type="submit"><i class="fas fa-check" aria-hidden="true"></i><?= lang('Reports.applyFilters') ?></button>
                    <a href="<?= esc(site_url(ADMIN_AREA . '/reports/employees')) ?>" data-employee-reset><?= lang('Reports.resetFilters') ?></a>
                </div>
            </form>
            <div class="employee-report-quick-ranges" aria-label="<?= esc(lang('Reports.quickHireDateRange')) ?>">
                <span><?= lang('Reports.quickHireDateRange') ?></span>
                <button type="button" data-employee-range="30">30 days</button>
                <button type="button" data-employee-range="90">90 days</button>
                <button type="button" data-employee-range="365">12 months</button>
                <span data-employee-range-label><?= lang('Reports.hireRangeHint') ?></span>
            </div>
        </div>
        <div class="employee-report-error" data-employee-report-error role="alert" hidden></div>
    </section>

    <?php
    $renderEmployeeChartSkeleton = static function (string $columnClass): void { ?>
        <div class="<?= esc($columnClass) ?>">
            <div class="employee-report-skeleton-card">
                <div class="employee-report-skeleton-heading"></div>
                <div class="employee-report-skeleton-subheading"></div>
                <div class="employee-report-skeleton-chart">
                    <?php for ($bar = 0; $bar < 8; $bar++): ?><i></i><?php endfor; ?>
                </div>
            </div>
        </div>
    <?php };
    ?>
    <div class="employee-report-skeleton" data-employee-report-skeleton aria-hidden="true">
        <div class="employee-report-skeleton-kpis">
            <?php for ($kpi = 0; $kpi < 4; $kpi++): ?>
                <div class="employee-report-skeleton-kpi">
                    <span></span><strong></strong><small></small>
                </div>
            <?php endfor; ?>
        </div>
        <div class="row g-3">
            <?php $renderEmployeeChartSkeleton('col-12'); ?>
            <?php for ($chart = 0; $chart < 16; $chart++): ?>
                <?php $renderEmployeeChartSkeleton('col-12 col-xl-6'); ?>
            <?php endfor; ?>
        </div>
    </div>

    <div class="employee-report-results" data-employee-report-results>
    <section class="reports-section-mb" aria-label="<?= esc(lang('Reports.totalHeadcount')) ?>">
        <div class="row g-3">
            <?php
            $employeeKpis = [
                ['key' => 'headcount', 'title' => lang('Reports.totalHeadcount'), 'value' => $headcount ?? 0, 'icon' => 'fas fa-users'],
                ['key' => 'activeCount', 'title' => lang('Reports.activeEmployees'), 'value' => $activeCount ?? 0, 'icon' => 'fas fa-user-check'],
                ['key' => 'departmentCount', 'title' => lang('Reports.departments'), 'value' => $departmentCount ?? 0, 'icon' => 'fas fa-sitemap'],
                ['key' => 'branchCount', 'title' => lang('Reports.branches'), 'value' => $branchCount ?? 0, 'icon' => 'fas fa-code-branch'],
            ];
            foreach ($employeeKpis as $kpi): ?>
                <div class="col-12 col-sm-6 col-xl-3 employee-report-kpi" data-employee-kpi="<?= esc($kpi['key']) ?>">
                    <?= view('App\\Modules\\Reports\\Views\\partials\\_kpi_card', [
                        'title'       => $kpi['title'],
                        'value'       => $kpi['value'],
                        'isCurrency'  => false,
                        'showExact'   => false,
                        'icon'        => $kpi['icon'],
                        'subtitle'    => lang('Reports.currentWorkforceNote'),
                    ], ['saveData' => false]) ?>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <?php
    $trendRows = array_map(
        static fn (array $row): array => [(string) ($row['label'] ?? ''), number_format((int) ($row['count'] ?? 0))],
        $headcountTrend ?? []
    );
    $genderDepartmentRows = array_map(
        static fn (array $row): array => [
            (string) ($row['label'] ?? ''),
            number_format((int) ($row['male'] ?? 0)),
            number_format((int) ($row['female'] ?? 0)),
            number_format((int) ($row['unknown'] ?? 0)),
        ],
        $genderDepartmentData ?? []
    );
    $ageGenderRows = array_map(
        static fn (array $row): array => [
            (string) ($row['label'] ?? ''),
            number_format((int) ($row['female'] ?? 0)),
            number_format((int) ($row['male'] ?? 0)),
        ],
        $ageGenderData ?? []
    );
    $hireRateRows = array_map(
        static fn (array $row): array => [(string) ($row['label'] ?? ''), number_format((int) ($row['count'] ?? 0))],
        $hireRateMonthlyData ?? []
    );
    $hireTerminationRows = array_map(
        static fn (array $row): array => [
            (string) ($row['label'] ?? ''),
            number_format((int) ($row['hires'] ?? 0)),
            number_format((int) ($row['terminations'] ?? 0)),
            number_format((int) ($row['net'] ?? 0)),
        ],
        $hireTerminationData ?? []
    );
    $hireBranchLabels = [];
    foreach ($filterOptions['branches'] ?? [] as $branchOption) {
        $branchLabel = (string) ($branchOption['label'] ?? '');
        if ($branchLabel !== '') {
            $hireBranchLabels[$branchLabel] = $branchLabel;
        }
    }
    foreach ($hiresDepartmentBranchData ?? [] as $row) {
        foreach (array_keys($row['branches'] ?? []) as $branchLabel) {
            $hireBranchLabels[(string) $branchLabel] = (string) $branchLabel;
        }
    }
    ksort($hireBranchLabels, SORT_NATURAL | SORT_FLAG_CASE);
    $hireDepartmentBranchHeaders = array_merge([lang('Reports.departmentFilterLabel')], array_values($hireBranchLabels));
    $hireDepartmentBranchRows = array_map(
        static function (array $row) use ($hireBranchLabels): array {
            $values = [(string) ($row['label'] ?? '')];
            foreach ($hireBranchLabels as $branchLabel) {
                $values[] = number_format((int) (($row['branches'][$branchLabel] ?? 0)));
            }
            return $values;
        },
        $hiresDepartmentBranchData ?? []
    );
    $probationDaysRows = array_map(
        static fn (array $row): array => [
            (string) ($row['label'] ?? ''),
            number_format((float) ($row['averageDays'] ?? 0), 1),
            number_format((int) ($row['employees'] ?? 0)),
        ],
        $probationDaysRemainingData ?? []
    );
    $employeeCharts = [
        [
            'chartId' => 'employee_headcount_trend',
            'title' => lang('Reports.headcountTrend'),
            'subtitle' => lang('Reports.headcountTrendNote'),
            'heightClass' => 'erp-chart-h-lg',
            'columnClass' => 'col-12',
            'filterField' => 'hire_month',
            'tableContent' => $employeeTable(lang('Reports.headcountTrend'), [lang('Reports.month'), lang('Reports.employees')], $trendRows),
        ],
        ['chartId' => 'employee_headcount_department', 'title' => lang('Reports.headcountByDepartment'), 'subtitle' => lang('Reports.currentWorkforceNote'), 'heightClass' => 'erp-chart-h-md', 'columnClass' => 'col-12 col-xl-6', 'filterField' => 'department_id', 'tableContent' => $countTable(lang('Reports.headcountByDepartment'), $departmentData ?? [])],
        ['chartId' => 'employee_headcount_branch', 'title' => lang('Reports.headcountByBranch'), 'subtitle' => lang('Reports.currentWorkforceNote'), 'heightClass' => 'erp-chart-h-md', 'columnClass' => 'col-12 col-xl-6', 'filterField' => 'branch_id', 'tableContent' => $countTable(lang('Reports.headcountByBranch'), $branchData ?? [])],
        ['chartId' => 'employee_headcount_status', 'title' => lang('Reports.headcountByStatus'), 'subtitle' => null, 'heightClass' => 'erp-chart-h-md', 'columnClass' => 'col-12 col-xl-6', 'filterField' => 'status', 'tableContent' => $countTable(lang('Reports.headcountByStatus'), $statusData ?? [])],
        ['chartId' => 'employee_headcount_grade', 'title' => lang('Reports.headcountByGrade'), 'subtitle' => lang('Reports.currentWorkforceNote'), 'heightClass' => 'erp-chart-h-md', 'columnClass' => 'col-12 col-xl-6', 'filterField' => 'grade', 'tableContent' => $countTable(lang('Reports.headcountByGrade'), $gradeData ?? [])],
        ['chartId' => 'employee_gender_distribution', 'title' => lang('Reports.genderDistribution'), 'subtitle' => lang('Reports.currentWorkforceNote'), 'heightClass' => 'erp-chart-h-md', 'columnClass' => 'col-12 col-xl-6', 'filterField' => 'gender', 'tableContent' => $countTable(lang('Reports.genderDistribution'), $genderData ?? [])],
        [
            'chartId' => 'employee_gender_department',
            'title' => lang('Reports.genderByDepartment'),
            'subtitle' => lang('Reports.currentWorkforceNote'),
            'heightClass' => 'erp-chart-h-md',
            'columnClass' => 'col-12 col-xl-6',
            'filterField' => 'department_id',
            'tableContent' => $employeeTable(lang('Reports.genderByDepartment'), [lang('Reports.departmentFilterLabel'), lang('Reports.male'), lang('Reports.female'), lang('Reports.unknown')], $genderDepartmentRows),
        ],
        ['chartId' => 'employee_marital_status', 'title' => lang('Reports.maritalStatusBreakdown'), 'subtitle' => lang('Reports.currentWorkforceNote'), 'heightClass' => 'erp-chart-h-md', 'columnClass' => 'col-12 col-xl-6', 'filterField' => 'marital_status', 'tableContent' => $countTable(lang('Reports.maritalStatusBreakdown'), $maritalData ?? [])],
        ['chartId' => 'employee_nationality', 'title' => lang('Reports.nationalityBreakdown'), 'subtitle' => lang('Reports.currentWorkforceNote'), 'heightClass' => 'erp-chart-h-md', 'columnClass' => 'col-12 col-xl-6', 'filterField' => 'nationality', 'tableContent' => $countTable(lang('Reports.nationalityBreakdown'), $nationalityData ?? [])],
        ['chartId' => 'employee_age_distribution', 'title' => lang('Reports.ageDistribution'), 'subtitle' => lang('Reports.currentWorkforceNote'), 'heightClass' => 'erp-chart-h-md', 'columnClass' => 'col-12 col-xl-6', 'filterField' => 'age_band', 'filterHint' => lang('Reports.selectAgeBandTableToFilter'), 'tableContent' => $countTable(lang('Reports.ageDistribution'), $ageDistributionData ?? [])],
        [
            'chartId' => 'employee_age_gender_pyramid',
            'title' => lang('Reports.ageGenderPyramid'),
            'subtitle' => lang('Reports.currentWorkforceNote'),
            'heightClass' => 'erp-chart-h-md',
            'columnClass' => 'col-12 col-xl-6',
            'filterField' => 'age_band',
            'tableContent' => $employeeTable(lang('Reports.ageGenderPyramid'), [lang('Reports.ageDistribution'), lang('Reports.female'), lang('Reports.male')], $ageGenderRows),
        ],
        [
            'chartId' => 'employee_hire_rate_month',
            'title' => lang('Reports.hireRateByMonth'),
            'subtitle' => lang('Reports.hiringEventsNote'),
            'heightClass' => 'erp-chart-h-md',
            'columnClass' => 'col-12 col-xl-6',
            'filterField' => '',
            'dateFilterLabel' => lang('Reports.eventDateRange'),
            'tableContent' => $employeeTable(lang('Reports.hireRateByMonth'), [lang('Reports.month'), lang('Reports.newHires')], $hireRateRows),
        ],
        [
            'chartId' => 'employee_hire_termination_net',
            'title' => lang('Reports.newHiresVsTerminations'),
            'subtitle' => lang('Reports.netHeadcountChange'),
            'heightClass' => 'erp-chart-h-md',
            'columnClass' => 'col-12 col-xl-6',
            'filterField' => '',
            'dateFilterLabel' => lang('Reports.eventDateRange'),
            'tableContent' => $employeeTable(lang('Reports.newHiresVsTerminations'), [lang('Reports.month'), lang('Reports.newHires'), lang('Reports.terminatedStatus'), lang('Reports.netHeadcountChange')], $hireTerminationRows),
        ],
        [
            'chartId' => 'employee_hires_department_branch',
            'title' => lang('Reports.hiresByDepartmentBranch'),
            'subtitle' => lang('Reports.hiringEventsNote'),
            'heightClass' => 'erp-chart-h-md',
            'columnClass' => 'col-12 col-xl-6',
            'filterField' => '',
            'dateFilterLabel' => lang('Reports.eventDateRange'),
            'tableContent' => $employeeTable(lang('Reports.hiresByDepartmentBranch'), $hireDepartmentBranchHeaders, $hireDepartmentBranchRows),
        ],
        [
            'chartId' => 'employee_probation_pipeline',
            'title' => lang('Reports.probationPipeline'),
            'subtitle' => lang('Reports.currentWorkforceNote'),
            'heightClass' => 'erp-chart-h-md',
            'columnClass' => 'col-12 col-xl-6',
            'filterField' => '',
            'tableContent' => $countTable(lang('Reports.probationPipeline'), $probationPipelineData ?? []),
        ],
        [
            'chartId' => 'employee_probation_outcome',
            'title' => lang('Reports.probationOutcomes'),
            'subtitle' => lang('Reports.probationOutcomeEstimateNote'),
            'heightClass' => 'erp-chart-h-md',
            'columnClass' => 'col-12 col-xl-6',
            'filterField' => '',
            'tableContent' => $countTable(lang('Reports.probationOutcomes'), $probationOutcomeData ?? []),
        ],
        [
            'chartId' => 'employee_probation_days_remaining',
            'title' => lang('Reports.probationTimeRemaining'),
            'subtitle' => lang('Reports.probationDaysNote'),
            'heightClass' => 'erp-chart-h-md',
            'columnClass' => 'col-12 col-xl-6',
            'filterField' => '',
            'tableContent' => $employeeTable(lang('Reports.probationTimeRemaining'), [lang('Reports.departmentFilterLabel'), lang('Reports.averageDaysRemaining'), lang('Reports.employees')], $probationDaysRows),
        ],
    ];
    ?>
    <div class="row g-3 reports-section-mb">
        <?php $activeChartSection = ''; ?>
        <?php foreach ($employeeCharts as $chart): ?>
            <?php
            $chartSection = str_starts_with($chart['chartId'], 'employee_probation_')
                || str_starts_with($chart['chartId'], 'employee_hire_')
                || str_starts_with($chart['chartId'], 'employee_hires_')
                ? lang('Reports.hiringOnboarding')
                : lang('Reports.workforceDemographics');
            if ($chartSection !== $activeChartSection):
                $activeChartSection = $chartSection;
            ?>
                <div class="col-12 employee-report-section-title-wrap">
                    <h3 class="employee-report-section-title"><?= esc($chartSection) ?></h3>
                </div>
            <?php endif; ?>
            <div class="<?= esc($chart['columnClass']) ?> employee-report-chart-column" data-employee-filter-field="<?= esc($chart['filterField'] ?? '') ?>">
                <?php
                $chartSubtitle = $chart['subtitle'];
                if (! empty($chart['filterField'])) {
                    $baseSubtitle = trim((string) $chartSubtitle);
                    $filterHint = $chart['filterHint'] ?? lang('Reports.selectTableValueToFilter');
                    $chartSubtitle = $baseSubtitle !== ''
                        ? $baseSubtitle . ' · ' . $filterHint
                        : $filterHint;
                }
                ?>
                <?php
                $chartIdAttr = esc($chart['chartId'], 'attr');
                $dateRangeAction = '<div class="employee-report-card-date-filter" data-employee-chart-filter="' . $chartIdAttr . '">'
                    . '<select class="employee-report-card-date-preset" data-employee-chart-preset="' . $chartIdAttr . '" aria-label="' . esc(($chart['dateFilterLabel'] ?? lang('Reports.chartDateRange')) . ': ' . $chart['title'], 'attr') . '">'
                    . '<option value="all">' . esc(lang('Reports.allDates')) . '</option>'
                    . '<option value="last_7">' . esc(lang('Reports.last7Days')) . '</option>'
                    . '<option value="last_30">' . esc(lang('Reports.last30Days')) . '</option>'
                    . '<option value="last_90">' . esc(lang('Reports.last90Days')) . '</option>'
                    . '<option value="this_month">' . esc(lang('Reports.thisMonth')) . '</option>'
                    . '<option value="last_month">' . esc(lang('Reports.lastMonth')) . '</option>'
                    . '<option value="this_year">' . esc(lang('Reports.thisYear')) . '</option>'
                    . '<option value="custom">' . esc(lang('Reports.customRange')) . '</option>'
                    . '</select>'
                    . '<label class="employee-report-card-date-field"><span>' . esc(lang('Reports.chartDateFrom')) . '</span><input type="text" class="employee-report-card-range-input" data-employee-chart-from="' . $chartIdAttr . '" aria-label="' . esc(lang('Reports.chartDateFrom') . ': ' . $chart['title'], 'attr') . '" placeholder="' . esc(lang('Reports.selectDate'), 'attr') . '" autocomplete="off" readonly></label>'
                    . '<label class="employee-report-card-date-field"><span>' . esc(lang('Reports.chartDateTo')) . '</span><input type="text" class="employee-report-card-range-input" data-employee-chart-to="' . $chartIdAttr . '" aria-label="' . esc(lang('Reports.chartDateTo') . ': ' . $chart['title'], 'attr') . '" placeholder="' . esc(lang('Reports.selectDate'), 'attr') . '" autocomplete="off" readonly></label>'
                    . '<button type="button" class="employee-report-card-date-apply" data-employee-chart-apply="' . $chartIdAttr . '"><i class="fas fa-check" aria-hidden="true"></i><span>' . esc(lang('Reports.applyChartDateRange')) . '</span></button>'
                    . '<span class="employee-report-card-range-status" data-employee-chart-status aria-live="polite"></span>'
                    . '</div>';
                $exportAction = '<button type="button" class="employee-report-export-button" data-employee-export="' . $chartIdAttr . '" aria-label="' . esc(lang('Reports.exportCsv') . ': ' . $chart['title'], 'attr') . '" title="' . esc(lang('Reports.exportCsv'), 'attr') . '"><i class="fas fa-download" aria-hidden="true"></i><span>' . esc(lang('Reports.exportCsv')) . '</span></button>';
                ?>
                <?= view('App\\Modules\\Reports\\Views\\partials\\_chart_card', [
                    'chartId'     => $chart['chartId'],
                    'title'       => $chart['title'],
                    'subtitle'    => $chartSubtitle,
                    'heightClass' => $chart['heightClass'],
                    'icon'        => 'fas fa-chart-column',
                    'hasToggle'   => true,
                    'tableContent' => $chart['tableContent'],
                    'actions'     => $dateRangeAction . $exportAction,
                    'employeeReportSkeleton' => true,
                    'class'       => 'employee-report-tire-card',
                ], ['saveData' => false]) ?>
            </div>
        <?php endforeach; ?>
    </div>
    </div>
</div>
<?php $this->endSection(); ?>

<?php $this->section('scripts'); ?>
<script src="https://www.gstatic.com/charts/loader.js"></script>
<?= load_module_js('Reports', 'reports') ?>
<script>
window.employeeReportData = <?= json_encode($employeeReportData ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
window.employeeReportLabels = {
    male: <?= json_encode(lang('Reports.male')) ?>,
    female: <?= json_encode(lang('Reports.female')) ?>,
    unknown: <?= json_encode(lang('Reports.unknown')) ?>,
    employees: <?= json_encode(lang('Reports.totalHeadcount')) ?>,
    month: <?= json_encode(lang('Reports.month')) ?>,
    newHires: <?= json_encode(lang('Reports.newHires')) ?>,
    terminations: <?= json_encode(lang('Reports.terminatedStatus')) ?>,
    netChange: <?= json_encode(lang('Reports.netHeadcountChange')) ?>,
    averageDaysRemaining: <?= json_encode(lang('Reports.averageDaysRemaining')) ?>,
    probationActive: <?= json_encode(lang('Reports.probationActive')) ?>,
    probationEndingSoon: <?= json_encode(lang('Reports.probationEndingSoon')) ?>,
    probationConverted: <?= json_encode(lang('Reports.probationConverted')) ?>,
    requestFailed: <?= json_encode(lang('Reports.requestFailed')) ?>,
    hireRangeHint: <?= json_encode(lang('Reports.hireRangeHint')) ?>,
    updatingChart: <?= json_encode(lang('Reports.updatingChart')) ?>,
    chartRequestFailed: <?= json_encode(lang('Reports.chartRequestFailed')) ?>
};
window.employeeReportLabels.lastUpdated = <?= json_encode(lang('Reports.lastUpdated')) ?>;
window.reportI18n = Object.assign(window.reportI18n || {}, {
    noData: <?= json_encode(lang('Reports.noChartData')) ?>,
    noDataDescription: <?= json_encode(lang('Reports.noChartDataDescription')) ?>,
    other: <?= json_encode(lang('Reports.other')) ?>
});
window.jQuery(function () {
    const reportPage = document.querySelector('[data-employee-report-page]');
    const filterForm = document.querySelector('[data-employee-filter-form]');
    const filterToggle = document.querySelector('[data-employee-filter-toggle]');
    const filterPanel = document.querySelector('[data-employee-filter-panel]');
    const filterBadge = document.querySelector('[data-employee-filter-count]');
    const reportError = document.querySelector('[data-employee-report-error]');
    const numberFormat = new Intl.NumberFormat();
    let activeEmployeeRequest = null;
    const employeeChartRequests = new Map();

    function selectedFilterCount() {
        if (!filterForm) return 0;
        return ['search', 'department_id', 'branch_id', 'status', 'gender', 'grade', 'marital_status', 'nationality', 'age_band', 'hire_from', 'hire_to']
            .filter(function (name) {
                const field = filterForm.elements.namedItem(name);
                return field && String(field.value || '').trim() !== '';
            }).length;
    }

    function updateFilterBadge(count) {
        if (!filterBadge) return;
        const activeCount = Number.isFinite(count) ? count : selectedFilterCount();
        filterBadge.textContent = String(activeCount);
        filterBadge.hidden = activeCount === 0;
    }

    function formatEmployeeDate(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return year + '-' + month + '-' + day;
    }

    function updateHireRangeLabel() {
        const label = document.querySelector('[data-employee-range-label]');
        if (!label || !filterForm) return;
        const from = filterForm.elements.namedItem('hire_from').value;
        const to = filterForm.elements.namedItem('hire_to').value;
        label.textContent = from || to
            ? 'Hire date: ' + (from || 'Any') + ' – ' + (to || 'Any')
            : (window.employeeReportLabels || {}).hireRangeHint || '';
    }

    function countRows(items) {
        return (items || []).map(function (row) {
            return [String(row.label || ''), numberFormat.format(Number(row.count || 0))];
        });
    }

    function refreshEmployeeTables(data, onlyChartId) {
        const hireBranchColumn = document.getElementById('card_employee_hires_department_branch');
        const hireBranchHeaders = hireBranchColumn
            ? Array.from(hireBranchColumn.querySelectorAll('.employee-report-table thead th')).slice(1).map(function (cell) { return cell.textContent.trim(); })
            : [];
        const tableRows = {
            employee_headcount_trend: (data.headcountTrend || []).map(function (row) {
                return [String(row.label || ''), numberFormat.format(Number(row.count || 0))];
            }),
            employee_headcount_department: countRows(data.departmentData),
            employee_headcount_branch: countRows(data.branchData),
            employee_headcount_status: countRows(data.statusData),
            employee_headcount_grade: countRows(data.gradeData),
            employee_gender_distribution: countRows(data.genderData),
            employee_gender_department: (data.genderDepartmentData || []).map(function (row) {
                return [
                    String(row.label || ''),
                    numberFormat.format(Number(row.male || 0)),
                    numberFormat.format(Number(row.female || 0)),
                    numberFormat.format(Number(row.unknown || 0))
                ];
            }),
            employee_marital_status: countRows(data.maritalData),
            employee_nationality: countRows(data.nationalityData),
            employee_age_distribution: countRows(data.ageDistributionData),
            employee_age_gender_pyramid: (data.ageGenderData || []).map(function (row) {
                return [
                    String(row.label || ''),
                    numberFormat.format(Number(row.female || 0)),
                    numberFormat.format(Number(row.male || 0))
                ];
            }),
            employee_hire_rate_month: (data.hireRateMonthlyData || []).map(function (row) {
                return [String(row.label || ''), numberFormat.format(Number(row.count || 0))];
            }),
            employee_hire_termination_net: (data.hireTerminationData || []).map(function (row) {
                return [
                    String(row.label || ''),
                    numberFormat.format(Number(row.hires || 0)),
                    numberFormat.format(Number(row.terminations || 0)),
                    numberFormat.format(Number(row.net || 0))
                ];
            }),
            employee_hires_department_branch: (data.hiresDepartmentBranchData || []).map(function (row) {
                const branchCounts = row.branches || {};
                return [String(row.label || '')].concat(hireBranchHeaders.map(function (branch) {
                    return numberFormat.format(Number(branchCounts[branch] || 0));
                }));
            }),
            employee_probation_pipeline: countRows(data.probationPipelineData),
            employee_probation_outcome: countRows(data.probationOutcomeData),
            employee_probation_days_remaining: (data.probationDaysRemainingData || []).map(function (row) {
                return [
                    String(row.label || ''),
                    new Intl.NumberFormat(undefined, { minimumFractionDigits: 1, maximumFractionDigits: 1 }).format(Number(row.averageDays || 0)),
                    numberFormat.format(Number(row.employees || 0))
                ];
            })
        };

        const chartIds = onlyChartId ? [onlyChartId] : Object.keys(tableRows);
        chartIds.forEach(function (chartId) {
            if (!Object.prototype.hasOwnProperty.call(tableRows, chartId)) return;
            const card = document.getElementById('card_' + chartId);
            const table = card && card.querySelector('.employee-report-table');
            const body = table && table.tBodies[0];
            if (!body) return;
            body.replaceChildren();

            if (tableRows[chartId].length === 0) {
                const row = document.createElement('tr');
                const cell = document.createElement('td');
                cell.colSpan = table.tHead.rows[0].cells.length;
                cell.className = 'employee-report-empty-cell';
                cell.textContent = (window.reportI18n || {}).noData || 'No chart data available';
                row.appendChild(cell);
                body.appendChild(row);
                return;
            }

            tableRows[chartId].forEach(function (values) {
                const row = document.createElement('tr');
                values.forEach(function (value) {
                    const cell = document.createElement('td');
                    cell.textContent = String(value);
                    row.appendChild(cell);
                });
                body.appendChild(row);
            });
        });
        decorateFilterableTables();
    }

    function decorateFilterableTables() {
        document.querySelectorAll('.employee-report-chart-column[data-employee-filter-field]:not([data-employee-filter-field=""])')
            .forEach(function (column) {
                column.querySelectorAll('.employee-report-table tbody tr').forEach(function (row) {
                    const cell = row.cells[0];
                    if (!cell || cell.colSpan > 1 || cell.querySelector('button')) return;
                    const value = cell.textContent.trim();
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'employee-report-table-filter';
                    button.textContent = value;
                    button.setAttribute('aria-label', 'Filter report by ' + value);
                    cell.replaceChildren(button);
                });
            });
    }

    function refreshEmployeeKpis(data) {
        ['headcount', 'activeCount', 'departmentCount', 'branchCount'].forEach(function (key) {
            const wrapper = document.querySelector('[data-employee-kpi="' + key + '"]');
            const value = wrapper && wrapper.querySelector('.erp-kpi__value');
            if (value) value.textContent = numberFormat.format(Number(data[key] || 0));
        });
    }

    function employeePresetRange(preset) {
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        let from = new Date(today);
        let to = new Date(today);
        switch (preset) {
            case 'last_7': from.setDate(today.getDate() - 6); break;
            case 'last_30': from.setDate(today.getDate() - 29); break;
            case 'last_90': from.setDate(today.getDate() - 89); break;
            case 'this_month': from = new Date(today.getFullYear(), today.getMonth(), 1); break;
            case 'last_month':
                from = new Date(today.getFullYear(), today.getMonth() - 1, 1);
                to = new Date(today.getFullYear(), today.getMonth(), 0);
                break;
            case 'this_year': from = new Date(today.getFullYear(), 0, 1); break;
            default: return null;
        }
        return { from: formatEmployeeDate(from), to: formatEmployeeDate(to) };
    }

    function detectEmployeePreset(from, to) {
        if (!from && !to) return 'all';
        const presets = ['last_7', 'last_30', 'last_90', 'this_month', 'last_month', 'this_year'];
        for (let index = 0; index < presets.length; index++) {
            const range = employeePresetRange(presets[index]);
            if (range && range.from === from && range.to === to) return presets[index];
        }
        return 'custom';
    }

    function setEmployeeDatePickerValue(input, value) {
        if (!input) return;
        if (input._flatpickr) input._flatpickr.setDate(value || '', false);
        else input.value = value || '';
    }

    function initEmployeeDatePicker(input, onChange) {
        if (!input) return null;
        if (typeof window.flatpickr !== 'function') {
            input.type = 'date';
            input.readOnly = false;
            return null;
        }

        return window.flatpickr(input, {
            dateFormat: 'Y-m-d',
            altInput: true,
            altFormat: 'M j, Y',
            disableMobile: true,
            allowInput: false,
            defaultDate: input.value || undefined,
            onChange: function (_selectedDates, dateValue) {
                if (typeof onChange === 'function') onChange(dateValue || '');
            }
        });
    }

    function syncEmployeeGlobalDatePickers(filters) {
        if (!filterForm) return;
        ['hire_from', 'hire_to'].forEach(function (name) {
            setEmployeeDatePickerValue(filterForm.elements.namedItem(name), (filters || {})[name] || '');
        });
    }

    function setEmployeeChartRange(chartId, from, to) {
        const fromInput = document.querySelector('[data-employee-chart-from="' + chartId + '"]');
        const toInput = document.querySelector('[data-employee-chart-to="' + chartId + '"]');
        const preset = document.querySelector('[data-employee-chart-preset="' + chartId + '"]');
        if (!fromInput || !toInput || !preset) return;
        setEmployeeDatePickerValue(fromInput, from);
        setEmployeeDatePickerValue(toInput, to);
        preset.value = detectEmployeePreset(from || '', to || '');
    }

    function syncEmployeeChartRanges(filters) {
        const from = String((filters || {}).hire_from || '');
        const to = String((filters || {}).hire_to || '');
        document.querySelectorAll('[data-employee-chart-from]').forEach(function (input) {
            setEmployeeChartRange(input.dataset.employeeChartFrom, from, to);
        });
    }

    function cancelEmployeeChartRequests() {
        employeeChartRequests.forEach(function (controller, chartId) {
            controller.abort();
            const card = document.getElementById('card_' + chartId);
            const skeleton = card && card.querySelector('[data-employee-card-skeleton]');
            const cardColumn = document.querySelector('[data-employee-chart-filter="' + chartId + '"]');
            const status = cardColumn && cardColumn.querySelector('[data-employee-chart-status]');
            if (card) {
                card.classList.remove('is-chart-loading');
                card.setAttribute('aria-busy', 'false');
            }
            if (skeleton) skeleton.hidden = true;
            if (status) status.textContent = '';
        });
        employeeChartRequests.clear();
    }

    async function loadEmployeeChartData(chartId, from, to) {
        if (!filterForm) return;
        const card = document.getElementById('card_' + chartId);
        const cardColumn = document.querySelector('[data-employee-chart-filter="' + chartId + '"]');
        const status = cardColumn && cardColumn.querySelector('[data-employee-chart-status]');
        const skeleton = card && card.querySelector('[data-employee-card-skeleton]');
        const previousRequest = employeeChartRequests.get(chartId);
        if (previousRequest) previousRequest.abort();

        const controller = new AbortController();
        employeeChartRequests.set(chartId, controller);
        if (card) {
            card.classList.add('is-chart-loading');
            card.setAttribute('aria-busy', 'true');
        }
        if (skeleton) skeleton.hidden = false;
        if (status) status.textContent = (window.employeeReportLabels || {}).updatingChart || 'Updating…';

        const params = new URLSearchParams();
        new FormData(filterForm).forEach(function (value, name) {
            const text = String(value || '').trim();
            if (text !== '') params.set(name, text);
        });
        params.set('chart', chartId);
        params.set('date_from', from || '');
        params.set('date_to', to || '');

        try {
            const response = await fetch(filterForm.action + '?' + params.toString(), {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
                signal: controller.signal
            });
            const result = await response.json();
            if (!response.ok) throw new Error(result.message || 'Chart could not be updated');
            if (employeeChartRequests.get(chartId) !== controller) return;
            if (result.chart !== chartId || !result.data) throw new Error('Invalid chart response');

            Object.assign(window.employeeReportData, result.data);
            refreshEmployeeTables(window.employeeReportData, chartId);
            if (window.ReportManager) {
                window.ReportManager.renderEmployeeReport(window.employeeReportData);
                window.dispatchEvent(new CustomEvent('reports:redraw'));
            }
            if (status) status.textContent = '';
        } catch (error) {
            if (error.name !== 'AbortError' && employeeChartRequests.get(chartId) === controller && status) {
                status.textContent = (window.employeeReportLabels || {}).chartRequestFailed || error.message;
            }
        } finally {
            if (employeeChartRequests.get(chartId) === controller) {
                employeeChartRequests.delete(chartId);
                if (card) {
                    card.classList.remove('is-chart-loading');
                    card.setAttribute('aria-busy', 'false');
                }
                if (skeleton) skeleton.hidden = true;
            }
        }
    }

    function initEmployeeChartDateFilters() {
        const globalFrom = filterForm && filterForm.elements.namedItem('hire_from').value;
        const globalTo = filterForm && filterForm.elements.namedItem('hire_to').value;
        document.querySelectorAll('[data-employee-chart-preset]').forEach(function (preset) {
            const chartId = preset.dataset.employeeChartPreset;
            const fromInput = document.querySelector('[data-employee-chart-from="' + chartId + '"]');
            const toInput = document.querySelector('[data-employee-chart-to="' + chartId + '"]');
            const applyButton = document.querySelector('[data-employee-chart-apply="' + chartId + '"]');
            if (!fromInput || !toInput) return;

            fromInput.value = globalFrom || '';
            toInput.value = globalTo || '';
            initEmployeeDatePicker(fromInput, function () { preset.value = 'custom'; });
            initEmployeeDatePicker(toInput, function () { preset.value = 'custom'; });
            setEmployeeChartRange(chartId, globalFrom || '', globalTo || '');
            [fromInput, toInput].forEach(function (input) {
                input.addEventListener('change', function () {
                    preset.value = 'custom';
                });
            });

            preset.addEventListener('change', function () {
                if (preset.value === 'custom') {
                    if (fromInput._flatpickr) fromInput._flatpickr.open();
                    else fromInput.focus();
                    return;
                }
                if (preset.value === 'all') {
                    setEmployeeChartRange(chartId, '', '');
                    loadEmployeeChartData(chartId, '', '');
                    return;
                }
                const range = employeePresetRange(preset.value);
                if (!range) return;
                setEmployeeChartRange(chartId, range.from, range.to);
                loadEmployeeChartData(chartId, range.from, range.to);
            });

            if (applyButton) {
                applyButton.addEventListener('click', function () {
                    let from = fromInput.value || '';
                    let to = toInput.value || '';
                    if (from && to && from > to) {
                        [from, to] = [to, from];
                    }
                    setEmployeeChartRange(chartId, from, to);
                    loadEmployeeChartData(chartId, from, to);
                });
            }
        });
    }

    function initEmployeeGlobalDateFilters() {
        if (!filterForm) return;
        filterForm.querySelectorAll('[data-employee-global-date]').forEach(function (input) {
            initEmployeeDatePicker(input, function () {
                updateFilterBadge();
                updateHireRangeLabel();
            });
        });
    }

    function filterByLabel(fieldName, label) {
        if (!filterForm) return;
        if (fieldName === 'hire_month') {
            const monthMatch = String(label || '').match(/^([A-Za-z]{3})\s+(\d{4})$/);
            const monthIndex = monthMatch && ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'].indexOf(monthMatch[1]);
            if (!monthMatch || monthIndex < 0) return;
            const year = Number(monthMatch[2]);
            const fromDate = formatEmployeeDate(new Date(year, monthIndex, 1));
            const toDate = formatEmployeeDate(new Date(year, monthIndex + 1, 0));
            const from = filterForm.elements.namedItem('hire_from');
            const to = filterForm.elements.namedItem('hire_to');
            const isSameMonth = from.value === fromDate && to.value === toDate;
            from.value = isSameMonth ? '' : fromDate;
            to.value = isSameMonth ? '' : toDate;
            syncEmployeeGlobalDatePickers({ hire_from: from.value, hire_to: to.value });
            updateFilterBadge();
            updateHireRangeLabel();
            if (filterPanel && filterPanel.hidden) {
                filterPanel.hidden = false;
                if (filterToggle) filterToggle.setAttribute('aria-expanded', 'true');
            }
            loadEmployeeReport(true);
            return;
        }

        const field = filterForm.elements.namedItem(fieldName);
        if (!field || !field.options) return;
        const option = Array.from(field.options).find(function (item) {
            return item.textContent.trim() === String(label || '').trim();
        });
        if (!option) return;
        field.value = field.value === option.value ? '' : option.value;
        updateFilterBadge();
        updateHireRangeLabel();
        if (filterPanel && filterPanel.hidden) {
            filterPanel.hidden = false;
            if (filterToggle) filterToggle.setAttribute('aria-expanded', 'true');
        }
        loadEmployeeReport(true);
    }

    window.employeeReportActions = { filterByLabel: filterByLabel };

    async function loadEmployeeReport(pushUrl) {
        if (!filterForm || !reportPage) return;
        const params = new URLSearchParams();
        new FormData(filterForm).forEach(function (value, name) {
            const text = String(value || '').trim();
            if (text !== '') params.set(name, text);
        });
        const query = params.toString();
        const url = filterForm.action + (query ? '?' + query : '');
        const applyButton = filterForm.querySelector('[type="submit"]');
        if (activeEmployeeRequest) activeEmployeeRequest.abort();
        cancelEmployeeChartRequests();
        const requestController = new AbortController();
        activeEmployeeRequest = requestController;
        if (applyButton) applyButton.disabled = true;
        reportPage.classList.add('is-loading');
        reportPage.setAttribute('aria-busy', 'true');
        if (reportError) reportError.hidden = true;

        try {
            const response = await fetch(url, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
                signal: requestController.signal
            });
            if (!response.ok) throw new Error('Request failed');
            const result = await response.json();
            if (!result.employeeReportData) throw new Error('Invalid report response');

            Object.keys(result.filters || {}).forEach(function (name) {
                const field = filterForm.elements.namedItem(name);
                if (field) field.value = result.filters[name] || '';
            });
            syncEmployeeGlobalDatePickers(result.filters || {});
            window.employeeReportData = result.employeeReportData;
            refreshEmployeeKpis(result);
            refreshEmployeeTables(result.employeeReportData);
            updateFilterBadge(Number(result.activeFilterCount || 0));
            updateHireRangeLabel();
            syncEmployeeChartRanges(result.filters || {});
            if (window.ReportManager) {
                window.ReportManager.renderEmployeeReport(window.employeeReportData);
                window.dispatchEvent(new CustomEvent('reports:redraw'));
            }
            const updatedLabel = document.querySelector('[data-employee-updated]');
            if (updatedLabel) {
                updatedLabel.textContent = new Date().toLocaleString(undefined, {
                    month: 'short', day: 'numeric', year: 'numeric', hour: '2-digit', minute: '2-digit'
                });
            }
            if (pushUrl) {
                const acceptedParams = new URLSearchParams();
                new FormData(filterForm).forEach(function (value, name) {
                    const text = String(value || '').trim();
                    if (text !== '') acceptedParams.set(name, text);
                });
                const acceptedQuery = acceptedParams.toString();
                window.history.pushState({}, '', filterForm.action + (acceptedQuery ? '?' + acceptedQuery : ''));
            }
        } catch (error) {
            if (error.name !== 'AbortError' && activeEmployeeRequest === requestController && reportError) {
                reportError.textContent = (window.employeeReportLabels || {}).requestFailed || 'Could not refresh report data. Please try again.';
                reportError.hidden = false;
            }
        } finally {
            if (activeEmployeeRequest === requestController) {
                activeEmployeeRequest = null;
                reportPage.classList.remove('is-loading');
                reportPage.setAttribute('aria-busy', 'false');
                if (applyButton) applyButton.disabled = false;
            }
        }
    }

    if (filterToggle && filterPanel) {
        filterToggle.addEventListener('click', function () {
            const isOpen = filterToggle.getAttribute('aria-expanded') === 'true';
            filterToggle.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
            filterPanel.hidden = isOpen;
            if (!isOpen) {
                const search = filterForm && filterForm.elements.namedItem('search');
                if (search) search.focus({ preventScroll: true });
            }
        });
    }

    if (filterForm) {
        filterForm.addEventListener('submit', function (event) {
            event.preventDefault();
            loadEmployeeReport(true);
        });
        filterForm.querySelectorAll('input, select').forEach(function (field) {
            field.addEventListener(field.type === 'search' ? 'input' : 'change', function () {
                updateFilterBadge();
                updateHireRangeLabel();
            });
        });
    }

    initEmployeeGlobalDateFilters();
    initEmployeeChartDateFilters();

    document.addEventListener('click', function (event) {
        const button = event.target.closest('.employee-report-table-filter');
        if (!button) return;
        const column = button.closest('.employee-report-chart-column[data-employee-filter-field]');
        const fieldName = column && column.dataset.employeeFilterField;
        if (fieldName) filterByLabel(fieldName, button.textContent);
    });

    document.querySelectorAll('[data-employee-range]').forEach(function (button) {
        button.addEventListener('click', function () {
            if (!filterForm) return;
            const days = Number(button.dataset.employeeRange || 0);
            const to = new Date();
            const from = new Date(to);
            from.setDate(from.getDate() - Math.max(1, days) + 1);
            filterForm.elements.namedItem('hire_from').value = formatEmployeeDate(from);
            filterForm.elements.namedItem('hire_to').value = formatEmployeeDate(to);
            syncEmployeeGlobalDatePickers({
                hire_from: filterForm.elements.namedItem('hire_from').value,
                hire_to: filterForm.elements.namedItem('hire_to').value
            });
            updateFilterBadge();
            updateHireRangeLabel();
            loadEmployeeReport(true);
        });
    });

    const resetLink = document.querySelector('[data-employee-reset]');
    if (resetLink && filterForm) {
        resetLink.addEventListener('click', function (event) {
            event.preventDefault();
            ['search', 'department_id', 'branch_id', 'status', 'gender', 'grade', 'marital_status', 'nationality', 'age_band', 'hire_from', 'hire_to']
                .forEach(function (name) {
                    const field = filterForm.elements.namedItem(name);
                    if (field) field.value = '';
                });
            syncEmployeeGlobalDatePickers({});
            updateFilterBadge(0);
            updateHireRangeLabel();
            loadEmployeeReport(true);
        });
    }

    document.querySelectorAll('[data-employee-export]').forEach(function (button) {
        button.addEventListener('click', function () {
            const card = button.closest('.employee-report-tire-card');
            const table = card && card.querySelector('.employee-report-table');
            if (!table) return;
            const csv = Array.from(table.rows).map(function (row) {
                return Array.from(row.cells).map(function (cell) {
                    let value = String(cell.textContent || '').trim();
                    if (/^[=+\-@]/.test(value)) value = "'" + value;
                    return '"' + value.replace(/"/g, '""') + '"';
                }).join(',');
            }).join('\r\n');
            const objectUrl = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8' }));
            const link = document.createElement('a');
            link.href = objectUrl;
            link.download = 'employee-' + button.dataset.employeeExport + '-report.csv';
            link.click();
            window.setTimeout(function () { URL.revokeObjectURL(objectUrl); }, 1000);
        });
    });

    window.addEventListener('popstate', function () {
        if (!filterForm) return;
        const currentUrl = new URL(window.location.href);
        Array.from(filterForm.elements).forEach(function (field) {
            if (!field.name) return;
            field.value = currentUrl.searchParams.get(field.name) || '';
        });
        syncEmployeeGlobalDatePickers({
            hire_from: currentUrl.searchParams.get('hire_from') || '',
            hire_to: currentUrl.searchParams.get('hire_to') || ''
        });
        updateFilterBadge();
        updateHireRangeLabel();
        loadEmployeeReport(false);
    });

    updateFilterBadge();
    updateHireRangeLabel();
    decorateFilterableTables();

    if (window.ReportManager) {
        window.ReportManager.renderEmployeeReport(window.employeeReportData);
    }

    let initialSkeletonTimer = null;
    function finishEmployeeInitialLoad() {
        if (!reportPage || !reportPage.classList.contains('is-initial-loading')) return;
        reportPage.classList.remove('is-initial-loading');
        if (!reportPage.classList.contains('is-loading')) reportPage.setAttribute('aria-busy', 'false');
        if (initialSkeletonTimer) window.clearTimeout(initialSkeletonTimer);
    }

    initialSkeletonTimer = window.setTimeout(finishEmployeeInitialLoad, 12000);
    if (window.ReportManager && window.ReportManager.isChartsLoaded) {
        finishEmployeeInitialLoad();
    } else if (window.google && window.google.charts && typeof window.google.charts.setOnLoadCallback === 'function') {
        window.google.charts.setOnLoadCallback(finishEmployeeInitialLoad);
    } else {
        window.addEventListener('load', finishEmployeeInitialLoad, { once: true });
    }
});
</script>
<?php $this->endSection(); ?>
