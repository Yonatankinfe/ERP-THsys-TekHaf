<div class="employee-org-chart-controls" data-employee-org-controls x-show="viewMode === 'chart'" x-cloak>
    <div class="employee-org-chart-control-group" role="group" aria-label="<?= esc(lang('Reports.organizationChart'), 'attr') ?>">
        <button type="button" data-employee-org-control="zoom-out" title="<?= esc(lang('Reports.zoomOut'), 'attr') ?>" aria-label="<?= esc(lang('Reports.zoomOut'), 'attr') ?>" disabled>
            <i class="fas fa-minus" aria-hidden="true"></i>
        </button>
        <span class="employee-org-chart-zoom-level" data-employee-org-zoom-level aria-live="polite">100%</span>
        <button type="button" data-employee-org-control="zoom-in" title="<?= esc(lang('Reports.zoomIn'), 'attr') ?>" aria-label="<?= esc(lang('Reports.zoomIn'), 'attr') ?>" disabled>
            <i class="fas fa-plus" aria-hidden="true"></i>
        </button>
        <button type="button" data-employee-org-control="reset-zoom" title="<?= esc(lang('Reports.resetZoom'), 'attr') ?>" aria-label="<?= esc(lang('Reports.resetZoom'), 'attr') ?>" disabled>
            <i class="fas fa-undo" aria-hidden="true"></i>
            <span><?= esc(lang('Reports.resetZoom')) ?></span>
        </button>
    </div>

    <div class="employee-org-chart-control-group" role="group" aria-label="<?= esc(lang('Reports.organizationChart'), 'attr') ?>">
        <button type="button" data-employee-org-control="expand-all" title="<?= esc(lang('Reports.expandAll'), 'attr') ?>" aria-label="<?= esc(lang('Reports.expandAll'), 'attr') ?>" disabled>
            <i class="fas fa-sitemap" aria-hidden="true"></i>
            <span><?= esc(lang('Reports.expandAll')) ?></span>
        </button>
        <button type="button" data-employee-org-control="collapse-all" title="<?= esc(lang('Reports.collapseAll'), 'attr') ?>" aria-label="<?= esc(lang('Reports.collapseAll'), 'attr') ?>" disabled>
            <i class="fas fa-compress-arrows-alt" aria-hidden="true"></i>
            <span><?= esc(lang('Reports.collapseAll')) ?></span>
        </button>
        <button type="button" data-employee-org-control="expand-view" aria-pressed="false" title="<?= esc(lang('Reports.expandView'), 'attr') ?>" aria-label="<?= esc(lang('Reports.expandView'), 'attr') ?>" disabled>
            <i class="fas fa-expand" data-employee-org-view-icon aria-hidden="true"></i>
            <span data-employee-org-view-label><?= esc(lang('Reports.expandView')) ?></span>
        </button>
    </div>
</div>
