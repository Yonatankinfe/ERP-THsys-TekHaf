<?php
/**
 * THSys ERP — Reports Filter Bar (Date Range + Presets + Sales Engineers)
 *
 * @var \App\Modules\Reports\ValueObjects\ReportFilter $filter
 * @var array<int, array{id: int, full_name: string}>  $salesEngineers
 * @var bool                                           $canViewAll
 * @var string                                         $adminLink
 */
$selectedUsersMap = array_flip($filter->userIds);
?>
<form id="reportsFilterForm"
      class="reports-filter erp-card mb-4"
      hx-get="<?= esc($adminLink) . 'leadssnapshot' ?>"
      hx-target="#leadsReportSection"
      hx-swap="innerHTML"
      hx-indicator="#reportsFilterLoading"
      hx-trigger="reports:applyFilter">
    <div class="erp-card__body py-2 px-3">
        <div class="reports-filter__grid">
            <!-- Preset Selector -->
            <div class="reports-filter__field reports-filter__field--preset">
                <label for="reportsPresetSelect" class="reports-filter__label">
                    <?= lang('Reports.filterPreset') ?>
                </label>
                <select id="reportsPresetSelect" class="form-select form-select-sm">
                    <option value="last_7"><?= lang('Reports.presetLast7Days') ?></option>
                    <option value="last_30"><?= lang('Reports.presetLast30Days') ?></option>
                    <option value="last_90"><?= lang('Reports.presetLast90Days') ?></option>
                    <option value="this_month"><?= lang('Reports.presetThisMonth') ?></option>
                    <option value="last_month"><?= lang('Reports.presetLastMonth') ?></option>
                    <option value="this_year"><?= lang('Reports.presetThisYear') ?></option>
                    <option value="custom"><?= lang('Reports.presetCustom') ?></option>
                </select>
            </div>

            <!-- Flatpickr Date Range -->
            <div class="reports-filter__field reports-filter__field--date">
                <label for="reportsDateRangeInput" class="reports-filter__label">
                    <?= lang('Reports.filterDateRange') ?>
                </label>
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-transparent">
                        <i class="far fa-calendar text-secondary" aria-hidden="true"></i>
                    </span>
                    <input type="text"
                           id="reportsDateRangeInput"
                           class="form-control form-control-sm"
                           value="<?= esc($filter->dateFrom . lang('Reports.dateRangeConjunction') . $filter->dateTo) ?>"
                           readonly>
                </div>
                <input type="hidden" id="reportsDateFrom" name="date_from" value="<?= esc($filter->dateFrom) ?>">
                <input type="hidden" id="reportsDateTo" name="date_to" value="<?= esc($filter->dateTo) ?>">
            </div>

            <!-- Sales Engineer Multi-Select (or locked badge when !canViewAll) -->
            <?php if ($canViewAll): ?>
                <div class="reports-filter__field reports-filter__field--users">
                    <label for="reportsUsersSelect" class="reports-filter__label">
                        <?= lang('Reports.filterSalesEngineer') ?>
                    </label>
                    <select id="reportsUsersSelect"
                            name="users[]"
                            class="form-select form-select-sm"
                            multiple
                            placeholder="<?= esc(lang('Reports.allSalesEngineers')) ?>">
                        <?php foreach ($salesEngineers as $engineer): ?>
                            <?php $uid = (int) $engineer['id']; ?>
                            <option value="<?= $uid ?>" <?= isset($selectedUsersMap[$uid]) ? 'selected' : '' ?>>
                                <?= standardize_name(esc($engineer['full_name'])) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php else: ?>
                <div class="reports-filter__field reports-filter__field--users">
                    <span class="reports-filter__label"><?= lang('Reports.filterSalesEngineer') ?></span>
                    <div class="form-control form-control-sm bg-body-tertiary text-body-secondary">
                        <i class="fas fa-lock fa-xs me-1" aria-hidden="true"></i><?= lang('Reports.myDataOnly') ?>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Reset Action -->
            <div class="reports-filter__actions">
                <button type="button"
                        id="reportsFilterReset"
                        class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-rotate-left fa-xs me-1" aria-hidden="true"></i>
                    <span><?= lang('Reports.filterReset') ?></span>
                </button>
            </div>
        </div>

        <div id="reportsFilterLoading" class="reports-htmx-indicator mt-2">
            <div class="progress" style="height: 2px;">
                <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary w-100"></div>
            </div>
        </div>
    </div>
</form>
