<?php $this->extend('master') ?>
<?php $this->section('main') ?>



<style>
<?= file_get_contents(APPPATH . 'Modules/Crm/Views/aftersales/assets/css/list.css') ?>
</style>

<x-page-head>
    <div class="row align-items-center">
        <div class="col">
            <h2 class="mb-0"><?= lang('Crm.afterSales') ?></h2>
        </div>
        <div class="col-auto">
            <a class="d-inline-flex align-items-center btn btn-primary px-4 py-2 text-decoration-none rounded-pill"
               href="<?= url_to('newcase-new') ?>">
                <i class="fas fa-plus me-2"></i><?= lang('Crm.newCase') ?>
            </a>
        </div>
    </div>
</x-page-head>

<!-- Stats Cards -->
<div class="row g-3 mb-3">
    <div class="col-6 col-lg pb-3">
        <div class="card as-stat-card is-clickable h-100" data-stat-filter="all">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="as-stat-icon bg-primary-subtle text-primary"><i data-lucide="clipboard-list" style="width:20px;"></i></div>
                <div>
                    <h5 class="fs-3 mb-0"><?= $stats['total'] ?? 0 ?></h5>
                    <div class="text-muted small"><?= lang('Crm.totalCases') ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg pb-3">
        <div class="card as-stat-card is-clickable h-100" data-stat-filter="status:Open">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="as-stat-icon bg-primary-subtle text-primary"><i data-lucide="circle-dot" style="width:20px;"></i></div>
                <div>
                    <h5 class="fs-3 mb-0"><?= $stats['open'] ?? 0 ?></h5>
                    <div class="text-muted small"><?= lang('Crm.open') ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg pb-3">
        <div class="card as-stat-card is-clickable h-100" data-stat-filter="status:In Progress">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="as-stat-icon bg-warning-subtle text-warning-emphasis"><i data-lucide="loader" style="width:20px;"></i></div>
                <div>
                    <h5 class="fs-3 mb-0"><?= $stats['in_progress'] ?? 0 ?></h5>
                    <div class="text-muted small"><?= lang('Crm.inProgress') ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg pb-3">
        <div class="card as-stat-card is-clickable h-100" data-stat-filter="status:Closed">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="as-stat-icon bg-success-subtle text-success"><i data-lucide="circle-check" style="width:20px;"></i></div>
                <div>
                    <h5 class="fs-3 mb-0"><?= $stats['closed'] ?? 0 ?></h5>
                    <div class="text-muted small"><?= lang('Crm.closed') ?></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg pb-3">
        <div class="card as-stat-card is-clickable h-100" data-stat-filter="priority:Urgent">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="as-stat-icon bg-danger-subtle text-danger"><i data-lucide="zap" style="width:20px;"></i></div>
                <div>
                    <h5 class="fs-3 mb-0"><?= $stats['urgent'] ?? 0 ?></h5>
                    <div class="text-muted small"><?= lang('Crm.urgent') ?></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toolbar -->
<div id="as-toolbar" class="card mb-3">
    <div class="card-body d-flex flex-wrap align-items-center gap-2 p-3">

        <div class="as-search-wrap">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="search" id="as-search" class="form-control"
                   placeholder="<?= lang('Crm.searchPlaceholder') ?>"
                   value="<?= esc($filters['search'] ?? '') ?>"
                   hx-get="<?= $adminLink ?>"
                   hx-trigger="keyup changed delay:450ms"
                   hx-target="#as-table-wrap"
                   hx-indicator="#as-spinner"
                   hx-include="#as-status,#as-priority,#as-type">
            <span id="as-spinner" class="htmx-indicator spinner-border spinner-border-sm text-secondary position-absolute" style="right:.85rem; top:50%; transform:translateY(-50%);"></span>
        </div>

        <!-- Hidden select keeps the existing query-param contract; the pills below drive it -->
        <select id="as-status" name="status" class="d-none"
                hx-get="<?= $adminLink ?>"
                hx-trigger="change" hx-target="#as-table-wrap"
                hx-indicator="#as-spinner" hx-include="#as-search,#as-priority,#as-type">
            <option value="" <?= empty($filters['status']) ? 'selected' : '' ?>><?= lang('Crm.allStatuses') ?></option>
            <option value="Open" <?= ($filters['status'] ?? '') === 'Open' ? 'selected' : '' ?>><?= lang('Crm.open') ?></option>
            <option value="In Progress" <?= ($filters['status'] ?? '') === 'In Progress' ? 'selected' : '' ?>><?= lang('Crm.inProgress') ?></option>
            <option value="Closed" <?= ($filters['status'] ?? '') === 'Closed' ? 'selected' : '' ?>><?= lang('Crm.closed') ?></option>
        </select>

        <div class="as-segmented" id="as-status-pills">
            <button type="button" class="as-seg-btn <?= empty($filters['status']) ? 'active' : '' ?>" data-value=""><?= lang('Crm.all') ?></button>
            <button type="button" class="as-seg-btn <?= ($filters['status'] ?? '') === 'Open' ? 'active' : '' ?>" data-value="Open"><?= lang('Crm.open') ?></button>
            <button type="button" class="as-seg-btn <?= ($filters['status'] ?? '') === 'In Progress' ? 'active' : '' ?>" data-value="In Progress"><?= lang('Crm.inProgress') ?></button>
            <button type="button" class="as-seg-btn <?= ($filters['status'] ?? '') === 'Closed' ? 'active' : '' ?>" data-value="Closed"><?= lang('Crm.closed') ?></button>
        </div>

        <select class="form-select form-select-sm as-filter-select" id="as-priority" name="priority"
                hx-get="<?= $adminLink ?>"
                hx-trigger="change" hx-target="#as-table-wrap"
                hx-indicator="#as-spinner" hx-include="#as-search,#as-status,#as-type">
            <option value=""><?= lang('Crm.allPriorities') ?></option>
            <option value="Low" <?= ($filters['priority'] ?? '') === 'Low' ? 'selected' : '' ?>><?= lang('Crm.low') ?></option>
            <option value="Medium" <?= ($filters['priority'] ?? '') === 'Medium' ? 'selected' : '' ?>><?= lang('Crm.medium') ?></option>
            <option value="High" <?= ($filters['priority'] ?? '') === 'High' ? 'selected' : '' ?>><?= lang('Crm.high') ?></option>
            <option value="Urgent" <?= ($filters['priority'] ?? '') === 'Urgent' ? 'selected' : '' ?>><?= lang('Crm.urgent') ?></option>
        </select>

        <select class="form-select form-select-sm as-filter-select" id="as-type" name="type"
                hx-get="<?= $adminLink ?>"
                hx-trigger="change" hx-target="#as-table-wrap"
                hx-indicator="#as-spinner" hx-include="#as-search,#as-status,#as-priority">
            <option value=""><?= lang('Crm.allTypes') ?></option>
            <option value="Warranty" <?= ($filters['type'] ?? '') === 'Warranty' ? 'selected' : '' ?>><?= lang('Crm.warranty') ?></option>
            <option value="Service" <?= ($filters['type'] ?? '') === 'Service' ? 'selected' : '' ?>><?= lang('Crm.service') ?></option>
            <option value="Complaint" <?= ($filters['type'] ?? '') === 'Complaint' ? 'selected' : '' ?>><?= lang('Crm.complaint') ?></option>
        </select>

        <button type="button" id="as-clear-filters" class="btn btn-outline-secondary rounded-pill"><?= lang('Crm.clear') ?></button>

        <div class="ms-auto d-flex align-items-center gap-2">
            <div class="as-view-toggle">
                <button type="button" class="as-view-btn active" id="as-view-table-btn" data-mode="table" title="<?= lang('Crm.tableView') ?>">
                    <i data-lucide="list"></i>
                </button>
                <button type="button" class="as-view-btn" id="as-view-board-btn" data-mode="board" title="<?= lang('Crm.boardView') ?>">
                    <i data-lucide="columns-3"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<div id="as-table-wrap">
    <?= view('App\Modules\Crm\Views\aftersales\_table', [
        'aftersales' => $aftersales ?? [],
        'adminLink'  => $adminLink ?? '',
    ]) ?>
</div>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
(function () {
    function applyViewMode(mode) {
        document.querySelectorAll('.as-view-panel').forEach(function (el) {
            el.classList.toggle('d-none', el.dataset.mode !== mode);
        });
        document.querySelectorAll('.as-view-btn').forEach(function (btn) {
            btn.classList.toggle('active', btn.dataset.mode === mode);
        });
    }

    function currentMode() {
        return localStorage.getItem('as_view_mode') || 'table';
    }

    document.getElementById('as-view-table-btn').addEventListener('click', function () {
        localStorage.setItem('as_view_mode', 'table');
        applyViewMode('table');
    });
    document.getElementById('as-view-board-btn').addEventListener('click', function () {
        localStorage.setItem('as_view_mode', 'board');
        applyViewMode('board');
    });

    // Status pills drive the hidden <select id="as-status"> so the existing htmx contract is untouched
    document.querySelectorAll('#as-status-pills .as-seg-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('#as-status-pills .as-seg-btn').forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            var select = document.getElementById('as-status');
            select.value = btn.dataset.value;
            select.dispatchEvent(new Event('change'));
        });
    });

    // Stat cards click handler
    document.querySelectorAll('.as-stat-card.is-clickable').forEach(function (card) {
        card.addEventListener('click', function () {
            var filter = this.dataset.statFilter;
            if (!filter) return;
            
            // Parse the filter
            var parts = filter.split(':');
            if (parts.length === 2) {
                var key = parts[0];
                var value = parts[1];
                
                // Clear all filters first
                document.getElementById('as-search').value = '';
                document.getElementById('as-priority').value = '';
                document.getElementById('as-type').value = '';
                
                if (key === 'status') {
                    // Click the corresponding status pill
                    document.querySelectorAll('#as-status-pills .as-seg-btn').forEach(function (btn) {
                        if (btn.dataset.value === value) {
                            btn.click();
                        }
                    });
                } else if (key === 'priority') {
                    document.getElementById('as-priority').value = value;
                    document.getElementById('as-priority').dispatchEvent(new Event('change'));
                }
            } else if (filter === 'all') {
                document.getElementById('as-clear-filters').click();
            }
        });
    });

    document.getElementById('as-clear-filters').addEventListener('click', function () {
        document.getElementById('as-search').value = '';
        document.getElementById('as-priority').value = '';
        document.getElementById('as-type').value = '';
        document.querySelector('#as-status-pills .as-seg-btn[data-value=""]').click();
    });

    // Select-all checkbox — delegated so it survives htmx swaps of #as-table-wrap
    document.body.addEventListener('change', function (evt) {
        if (evt.target && evt.target.id === 'as-select-all') {
            document.querySelectorAll('.as-row-checkbox').forEach(function (cb) {
                cb.checked = evt.target.checked;
            });
        }
    });

    document.body.addEventListener('htmx:afterSwap', function (evt) {
        if (evt.target && evt.target.id === 'as-table-wrap') {
            applyViewMode(currentMode());
            if (window.lucide) lucide.createIcons();
        }
    });

    applyViewMode(currentMode());
    if (window.lucide) lucide.createIcons();
})();
</script>
<?php $this->endSection() ?>