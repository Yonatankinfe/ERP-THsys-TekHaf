<?php $this->extend('master'); ?>

<?php $this->section('styles'); ?>
<link rel="stylesheet" href="<?= base_url('assets/erp/css/erp-tokens.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/erp/css/erp-components.css') ?>">
<?= load_module_css('Reports', 'reports') ?>
<?php $this->endSection(); ?>

<?php $this->section('main'); ?>
<div class="reports-page employee-report-page">
    <x-page-head>
        <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 erp-page-header">
            <div>
                <h2 class="erp-page-header__title"><?= lang('Reports.employeeReportTitle') ?></h2>
                <div class="erp-page-header__meta">
                    <span><?= lang('Reports.employeeReportSubtitle') ?></span>
                    <span class="mx-1">•</span>
                    <span><?= lang('Reports.lastUpdated') ?>: <?= date('M j, Y H:i') ?></span>
                </div>
            </div>
            <div class="erp-page-header__actions">
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.location.reload()">
                    <i class="fas fa-rotate-right fa-xs me-1" aria-hidden="true"></i><?= lang('Reports.refresh') ?>
                </button>
                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print()">
                    <i class="fas fa-print fa-xs me-1" aria-hidden="true"></i><?= lang('Reports.print') ?>
                </button>
            </div>
        </div>
    </x-page-head>

    <section class="reports-section-mb" aria-label="<?= esc(lang('Reports.totalHeadcount')) ?>">
        <div class="row g-3">
            <?php
            $employeeKpis = [
                ['title' => lang('Reports.totalHeadcount'), 'value' => $headcount ?? 0, 'icon' => 'fas fa-users'],
                ['title' => lang('Reports.activeEmployees'), 'value' => $activeCount ?? 0, 'icon' => 'fas fa-user-check'],
                ['title' => lang('Reports.departments'), 'value' => $departmentCount ?? 0, 'icon' => 'fas fa-sitemap'],
                ['title' => lang('Reports.branches'), 'value' => $branchCount ?? 0, 'icon' => 'fas fa-code-branch'],
            ];
            foreach ($employeeKpis as $kpi): ?>
                <div class="col-12 col-sm-6 col-xl-3">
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
    $employeeCharts = [
        ['employee_headcount_trend', lang('Reports.headcountTrend'), lang('Reports.headcountTrendNote'), 'erp-chart-h-lg', 'col-12'],
        ['employee_headcount_department', lang('Reports.headcountByDepartment'), lang('Reports.currentWorkforceNote'), 'erp-chart-h-md', 'col-12 col-xl-6'],
        ['employee_headcount_branch', lang('Reports.headcountByBranch'), lang('Reports.currentWorkforceNote'), 'erp-chart-h-md', 'col-12 col-xl-6'],
        ['employee_headcount_status', lang('Reports.headcountByStatus'), null, 'erp-chart-h-md', 'col-12 col-xl-6'],
        ['employee_headcount_grade', lang('Reports.headcountByGrade'), lang('Reports.currentWorkforceNote'), 'erp-chart-h-md', 'col-12 col-xl-6'],
        ['employee_gender_distribution', lang('Reports.genderDistribution'), lang('Reports.currentWorkforceNote'), 'erp-chart-h-md', 'col-12 col-xl-6'],
        ['employee_gender_department', lang('Reports.genderByDepartment'), lang('Reports.currentWorkforceNote'), 'erp-chart-h-md', 'col-12 col-xl-6'],
        ['employee_marital_status', lang('Reports.maritalStatusBreakdown'), lang('Reports.currentWorkforceNote'), 'erp-chart-h-md', 'col-12 col-xl-6'],
        ['employee_nationality', lang('Reports.nationalityBreakdown'), lang('Reports.currentWorkforceNote'), 'erp-chart-h-md', 'col-12 col-xl-6'],
        ['employee_age_distribution', lang('Reports.ageDistribution'), lang('Reports.currentWorkforceNote'), 'erp-chart-h-md', 'col-12 col-xl-6'],
        ['employee_age_gender_pyramid', lang('Reports.ageGenderPyramid'), lang('Reports.currentWorkforceNote'), 'erp-chart-h-md', 'col-12 col-xl-6'],
    ];
    ?>
    <div class="row g-3 reports-section-mb">
        <?php foreach ($employeeCharts as [$chartId, $title, $subtitle, $heightClass, $columnClass]): ?>
            <div class="<?= esc($columnClass) ?>">
                <?= view('App\\Modules\\Reports\\Views\\partials\\_chart_card', [
                    'chartId'     => $chartId,
                    'title'       => $title,
                    'subtitle'    => $subtitle,
                    'heightClass' => $heightClass,
                    'icon'        => 'fas fa-chart-column',
                ], ['saveData' => false]) ?>
            </div>
        <?php endforeach; ?>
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
    month: <?= json_encode(lang('Reports.month')) ?>
};
window.reportI18n = Object.assign(window.reportI18n || {}, {
    noData: <?= json_encode(lang('Reports.noChartData')) ?>,
    noDataDescription: <?= json_encode(lang('Reports.noChartDataDescription')) ?>,
    other: <?= json_encode(lang('Reports.other')) ?>
});
window.jQuery(function () {
    if (window.ReportManager) {
        window.ReportManager.renderEmployeeReport(window.employeeReportData);
    }
});
</script>
<?php $this->endSection(); ?>
