<?php
/**
 * THSys ERP — Reusable Chart Card Component
 * Calm, compact, token-driven chart container with optional Chart/Table toggle.
 *
 * @var string      $chartId      DOM ID for Google Charts target element
 * @var string      $title        Card headline (font-weight: 500)
 * @var string|null $subtitle     Secondary context label
 * @var string|null $icon         Optional small muted icon
 * @var string|null $cardId       Optional wrapper DOM ID
 * @var string      $heightClass  Height utility: 'erp-chart-h-sm' (260px), 'erp-chart-h-md' (300px), 'erp-chart-h-lg' (360px)
 * @var bool        $hasToggle    Whether to enable Chart/Table toggle
 * @var string|null $tableContent HTML table markup when table toggle is active
 * @var string|null $actions      Custom extra header actions slot
 * @var bool        $isEmpty      Whether dataset is empty
 * @var bool        $employeeReportSkeleton Whether to show a chart skeleton while an Employee Report chart refreshes
 * @var string      $class        Additional wrapper CSS classes
 */

$chartId      = $chartId ?? 'chart_' . uniqid();
$cardId       = $cardId ?? 'card_' . $chartId;
$title        = $title ?? '';
$subtitle     = $subtitle ?? null;
$icon         = $icon ?? null;
$heightClass  = $heightClass ?? 'erp-chart-h-md';
$hasToggle    = $hasToggle ?? false;
$tableContent = $tableContent ?? null;
$actions      = $actions ?? null;
$isEmpty      = $isEmpty ?? false;
$employeeReportSkeleton = $employeeReportSkeleton ?? false;
$class        = $class ?? '';
?>
<div id="<?= esc($cardId) ?>"
     class="erp-chart-card <?= esc($class) ?>"
     <?php if ($hasToggle): ?>x-data="{ viewMode: 'chart' }"<?php endif; ?>>
    <div class="erp-card__header">
        <div>
            <div class="d-flex align-items-center gap-2">
                <?php if (!empty($icon)): ?>
                    <i class="<?= esc($icon) ?> text-secondary small" aria-hidden="true"></i>
                <?php endif; ?>
                <h6 class="erp-card__title"><?= esc($title) ?></h6>
            </div>
            <?php if (!empty($subtitle)): ?>
                <div class="erp-card__subtitle mt-1"><?= esc($subtitle) ?></div>
            <?php endif; ?>
        </div>

        <div class="d-flex align-items-center gap-2">
            <?php if ($hasToggle): ?>
                <div class="btn-group btn-group-sm erp-toggle-btn-group" role="group" aria-label="<?= lang('Reports.toggleViewMode') ?>">
                    <button type="button"
                            class="btn btn-sm"
                            :class="viewMode === 'chart' ? 'btn-secondary text-white' : 'btn-outline-secondary'"
                            @click="viewMode = 'chart'; $nextTick(() => window.dispatchEvent(new CustomEvent('reports:redraw')))"
                            title="<?= lang('Reports.viewAsChart') ?>"
                            :aria-pressed="viewMode === 'chart'">
                        <i class="fas fa-chart-simple fa-xs me-1"></i><?= lang('Reports.chart') ?>
                    </button>
                    <button type="button"
                            class="btn btn-sm"
                            :class="viewMode === 'table' ? 'btn-secondary text-white' : 'btn-outline-secondary'"
                            @click="viewMode = 'table'"
                            title="<?= lang('Reports.viewAsTable') ?>"
                            :aria-pressed="viewMode === 'table'">
                        <i class="fas fa-table fa-xs me-1"></i><?= lang('Reports.table') ?>
                    </button>
                </div>
            <?php endif; ?>

            <?= $actions ?? '' ?>
        </div>
    </div>

    <div class="erp-card__body pt-2">
        <?php if ($isEmpty): ?>
            <div class="<?= esc($heightClass) ?> d-flex align-items-center justify-content-center">
                <?= view('App\Modules\Reports\Views\partials\_empty_state', [
                    'title'   => lang('Reports.noChartData'),
                    'message' => lang('Reports.noChartDataDescription'),
                ], ['saveData' => false]) ?>
            </div>
        <?php else: ?>
            <div class="erp-chart-viewport">
                <!-- Chart View Pane -->
                <div id="<?= esc($chartId) ?>"
                     class="w-100 <?= esc($heightClass) ?>"
                     role="img"
                     aria-label="<?= esc($title) ?>"
                     <?php if ($hasToggle): ?>x-show="viewMode === 'chart'" x-cloak<?php endif; ?>>
                </div>

                <!-- Table View Pane -->
                <?php if ($hasToggle && !empty($tableContent)): ?>
                    <div class="reports-chart-table-pane"
                         x-show="viewMode === 'table'"
                         x-cloak>
                        <?= $tableContent ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php if ($employeeReportSkeleton): ?>
                <div class="employee-report-card-skeleton <?= esc($heightClass) ?>" data-employee-card-skeleton aria-hidden="true" hidden>
                    <div class="employee-report-card-skeleton-title"></div>
                    <div class="employee-report-card-skeleton-chart">
                        <?php for ($bar = 0; $bar < 8; $bar++): ?><i></i><?php endfor; ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>
