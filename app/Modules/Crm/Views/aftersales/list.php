<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<style>
    /* ---------- Stat cards ---------- */
    .as-stat-card {
        border: 1px solid var(--bs-border-color);
        border-radius: .75rem;
        transition: box-shadow .15s ease, transform .15s ease;
    }
    .as-stat-card.is-clickable { cursor: pointer; }
    .as-stat-card.is-clickable:hover {
        box-shadow: 0 .5rem 1.25rem rgba(0,0,0,.06);
        transform: translateY(-2px);
    }
    .as-stat-icon {
        width: 48px; height: 48px; border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }

    /* ---------- Toolbar ---------- */
    #as-toolbar { border: 1px solid var(--bs-border-color); border-radius: .75rem; }
    .as-search-wrap { position: relative; min-width: 240px; flex: 1 1 240px; }
    .as-search-wrap i {
        position: absolute; left: .85rem; top: 50%; transform: translateY(-50%);
        color: var(--bs-secondary-color); font-size: .8rem; pointer-events: none;
    }
    .as-search-wrap input { padding-left: 2.1rem; }
    .htmx-indicator { display: none; }
    .htmx-request .htmx-indicator { display: inline-block; }
    .htmx-request.as-search-wrap i.fa-magnifying-glass { display: none; }

    /* Segmented status control */
    .as-segmented {
        display: inline-flex; border: 1px solid var(--bs-border-color);
        border-radius: 999px; padding: 3px; background: var(--bs-tertiary-bg);
    }
    .as-seg-btn {
        border: 0; background: transparent; padding: .4rem .9rem;
        border-radius: 999px; font-size: .825rem; font-weight: 500;
        color: var(--bs-secondary-color); display: flex; align-items: center; gap: .4rem;
        transition: background .15s ease, color .15s ease;
        white-space: nowrap;
    }
    .as-seg-btn .as-seg-count {
        font-size: .7rem; padding: .05rem .4rem; border-radius: 999px;
        background: rgba(0,0,0,.06); color: inherit;
    }
    .as-seg-btn.active {
        background: var(--bs-body-bg); color: var(--bs-emphasis-color);
        box-shadow: 0 1px 3px rgba(0,0,0,.08); font-weight: 600;
    }

    /* View toggle (Table / Board) */
    .as-view-toggle {
        display: inline-flex; border: 1px solid var(--bs-border-color); border-radius: .5rem; overflow: hidden;
    }
    .as-view-btn {
        border: 0; background: var(--bs-body-bg); padding: .5rem .65rem;
        color: var(--bs-secondary-color); display: flex; align-items: center;
    }
    .as-view-btn + .as-view-btn { border-left: 1px solid var(--bs-border-color); }
    .as-view-btn.active { background: var(--bs-primary-bg-subtle); color: var(--bs-primary); }
    .as-view-btn svg { width: 16px; height: 16px; }

    /* ---------- Table ---------- */
    .as-table-card { border: 1px solid var(--bs-border-color); border-radius: .75rem; overflow: hidden; }
    table.as-table thead th {
        font-size: .7rem; text-transform: uppercase; letter-spacing: .04em;
        color: var(--bs-secondary-color); background: var(--bs-tertiary-bg);
        border-bottom: 1px solid var(--bs-border-color); white-space: nowrap;
        padding: .8rem 1rem;
    }
    table.as-table tbody td { padding: .85rem 1rem; vertical-align: middle; }
    table.as-table tbody tr:hover { background: var(--bs-tertiary-bg); }
    .as-row-link { color: inherit; text-decoration: none; display: block; }
    .as-row-link:hover .as-cust { color: var(--bs-primary); }

    .as-type-icon {
        width: 36px; height: 36px; border-radius: 10px;
        display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .as-type-icon svg { width: 17px; height: 17px; }
    .as-case-id { font-family: var(--bs-font-monospace); font-size: .7rem; color: var(--bs-secondary-color); }
    .as-cust { font-weight: 600; }
    .as-sub { font-size: .78rem; color: var(--bs-secondary-color); }

    .as-avatar {
        width: 30px; height: 30px; border-radius: 50%; color: #fff; font-size: .68rem;
        font-weight: 700; display: inline-flex; align-items: center; justify-content: center;
        flex-shrink: 0; letter-spacing: .02em;
    }
    .as-staff { display: flex; align-items: center; gap: .5rem; }
    .as-unassigned { color: var(--bs-secondary-color); font-style: italic; font-size: .82rem; }

    .as-priority { display: inline-flex; align-items: center; gap: .4rem; font-size: .8rem; font-weight: 600; }
    .as-priority-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
    .as-priority-dot.pulse { animation: as-pulse 1.6s ease-in-out infinite; }
    @keyframes as-pulse {
        0%, 100% { box-shadow: 0 0 0 0 rgba(220,53,69,.45); }
        50% { box-shadow: 0 0 0 5px rgba(220,53,69,0); }
    }

    .as-action-btn {
        width: 32px; height: 32px; border-radius: 50%; display: inline-flex;
        align-items: center; justify-content: center; color: var(--bs-secondary-color);
    }
    .as-action-btn:hover { background: var(--bs-tertiary-bg); color: var(--bs-emphasis-color); }
    .as-action-btn svg { width: 16px; height: 16px; }

    .as-empty { padding: 64px 20px; text-align: center; color: var(--bs-secondary-color); }
    .as-empty svg { width: 40px; height: 40px; margin-bottom: .75rem; opacity: .5; }
    .as-empty p { margin-bottom: 1rem; }

    /* ---------- Board (kanban) ---------- */
    .as-board { display: grid; grid-template-columns: repeat(3, minmax(0,1fr)); gap: 16px; align-items: start; }
    .as-board-col { background: var(--bs-tertiary-bg); border-radius: .75rem; padding: 12px; }
    .as-board-col-head { display: flex; align-items: center; justify-content: space-between; padding: 4px 6px 12px; }
    .as-board-col-title { font-size: .8rem; font-weight: 700; text-transform: uppercase; letter-spacing: .03em; }
    .as-board-col-count { font-size: .72rem; background: var(--bs-body-bg); border-radius: 999px; padding: .1rem .55rem; color: var(--bs-secondary-color); }
    .as-board-card {
        background: var(--bs-body-bg); border: 1px solid var(--bs-border-color); border-radius: .6rem;
        padding: 12px; margin-bottom: 10px; text-decoration: none; color: inherit; display: block;
        transition: box-shadow .15s ease, transform .15s ease;
    }
    .as-board-card:hover { box-shadow: 0 .4rem 1rem rgba(0,0,0,.07); transform: translateY(-1px); }
    .as-board-card-top { display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px; }
    .as-board-empty { font-size: .78rem; color: var(--bs-secondary-color); text-align: center; padding: 18px 6px; }
    @media (max-width: 992px) { .as-board { grid-template-columns: 1fr; } }

    .as-view-panel.d-none { display: none !important; }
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

<!-- Stat cards -->
<div class="row mb-3">
    <div class="col-6 col-lg pb-3">
        <div class="card as-stat-card h-100">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="as-stat-icon bg-secondary-subtle text-secondary-emphasis"><i data-lucide="folder-open" style="width:20px;"></i></div>
                <div>
                    <h5 class="fs-3 mb-0"><?= $stats['total'] ?></h5>
                    <div class="text-muted small">Total cases</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg pb-3">
        <div class="card as-stat-card is-clickable h-100" data-stat-filter="status:Open">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="as-stat-icon bg-primary-subtle text-primary"><i data-lucide="circle-dot" style="width:20px;"></i></div>
                <div>
                    <h5 class="fs-3 mb-0"><?= $stats['open'] ?></h5>
                    <div class="text-muted small">Open</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg pb-3">
        <div class="card as-stat-card is-clickable h-100" data-stat-filter="status:In Progress">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="as-stat-icon bg-warning-subtle text-warning-emphasis"><i data-lucide="loader" style="width:20px;"></i></div>
                <div>
                    <h5 class="fs-3 mb-0"><?= $stats['in_progress'] ?></h5>
                    <div class="text-muted small">In progress</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg pb-3">
        <div class="card as-stat-card is-clickable h-100" data-stat-filter="status:Closed">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="as-stat-icon bg-success-subtle text-success"><i data-lucide="circle-check" style="width:20px;"></i></div>
                <div>
                    <h5 class="fs-3 mb-0"><?= $stats['closed'] ?></h5>
                    <div class="text-muted small">Closed</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg pb-3">
        <div class="card as-stat-card is-clickable h-100" data-stat-filter="priority:Urgent">
            <div class="card-body d-flex align-items-center gap-3">
                <div class="as-stat-icon bg-danger-subtle text-danger"><i data-lucide="zap" style="width:20px;"></i></div>
                <div>
                    <h5 class="fs-3 mb-0"><?= $stats['urgent'] ?></h5>
                    <div class="text-muted small">Urgent</div>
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
                   placeholder="Search by customer, plate, reference…"
                   value="<?= esc($filters['search'] ?? '') ?>"
                   hx-get="<?= $adminLink ?>list"
                   hx-trigger="keyup changed delay:450ms"
                   hx-target="#as-table-wrap"
                   hx-indicator="#as-spinner"
                   hx-include="#as-status,#as-priority,#as-type">
            <span id="as-spinner" class="htmx-indicator spinner-border spinner-border-sm text-secondary position-absolute" style="right:.85rem; top:50%; transform:translateY(-50%);"></span>
        </div>

        <!-- Hidden select keeps the existing query-param contract; the pills below drive it -->
        <select id="as-status" name="status" class="d-none"
                hx-get="<?= $adminLink ?>list" hx-trigger="change" hx-target="#as-table-wrap"
                hx-indicator="#as-spinner" hx-include="#as-search,#as-priority,#as-type">
            <option value="" <?= empty($filters['status']) ? 'selected' : '' ?>>All statuses</option>
            <option value="Open" <?= ($filters['status'] ?? '') === 'Open' ? 'selected' : '' ?>>Open</option>
            <option value="In Progress" <?= ($filters['status'] ?? '') === 'In Progress' ? 'selected' : '' ?>>In Progress</option>
            <option value="Closed" <?= ($filters['status'] ?? '') === 'Closed' ? 'selected' : '' ?>>Closed</option>
        </select>

        <div class="as-segmented" id="as-status-pills">
            <button type="button" class="as-seg-btn <?= empty($filters['status']) ? 'active' : '' ?>" data-value="">
                All <span class="as-seg-count"><?= $stats['total'] ?></span>
            </button>
            <button type="button" class="as-seg-btn <?= ($filters['status'] ?? '') === 'Open' ? 'active' : '' ?>" data-value="Open">
                Open <span class="as-seg-count"><?= $stats['open'] ?></span>
            </button>
            <button type="button" class="as-seg-btn <?= ($filters['status'] ?? '') === 'In Progress' ? 'active' : '' ?>" data-value="In Progress">
                In Progress <span class="as-seg-count"><?= $stats['in_progress'] ?></span>
            </button>
            <button type="button" class="as-seg-btn <?= ($filters['status'] ?? '') === 'Closed' ? 'active' : '' ?>" data-value="Closed">
                Closed <span class="as-seg-count"><?= $stats['closed'] ?></span>
            </button>
        </div>

        <select class="form-select form-select-sm" style="max-width:150px;" id="as-priority" name="priority"
                hx-get="<?= $adminLink ?>list" hx-trigger="change" hx-target="#as-table-wrap"
                hx-indicator="#as-spinner" hx-include="#as-search,#as-status,#as-type">
            <option value="">All priorities</option>
            <option value="Low" <?= ($filters['priority'] ?? '') === 'Low' ? 'selected' : '' ?>>Low</option>
            <option value="Medium" <?= ($filters['priority'] ?? '') === 'Medium' ? 'selected' : '' ?>>Medium</option>
            <option value="High" <?= ($filters['priority'] ?? '') === 'High' ? 'selected' : '' ?>>High</option>
            <option value="Urgent" <?= ($filters['priority'] ?? '') === 'Urgent' ? 'selected' : '' ?>>Urgent</option>
        </select>

        <select class="form-select form-select-sm" style="max-width:150px;" id="as-type" name="type"
                hx-get="<?= $adminLink ?>list" hx-trigger="change" hx-target="#as-table-wrap"
                hx-indicator="#as-spinner" hx-include="#as-search,#as-status,#as-priority">
            <option value="">All types</option>
            <option value="Warranty" <?= ($filters['type'] ?? '') === 'Warranty' ? 'selected' : '' ?>>Warranty</option>
            <option value="Service" <?= ($filters['type'] ?? '') === 'Service' ? 'selected' : '' ?>>Service</option>
            <option value="Complaint" <?= ($filters['type'] ?? '') === 'Complaint' ? 'selected' : '' ?>>Complaint</option>
        </select>

        <button type="button" id="as-clear-filters" class="btn btn-light btn-sm rounded-pill border">Clear</button>

        <div class="ms-auto d-flex align-items-center gap-2">
            <div class="as-view-toggle">
                <button type="button" class="as-view-btn active" id="as-view-table-btn" data-mode="table" title="Table view">
                    <i data-lucide="list"></i>
                </button>
                <button type="button" class="as-view-btn" id="as-view-board-btn" data-mode="board" title="Board view">
                    <i data-lucide="columns-3"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<div id="as-table-wrap">
    <?= view('App\Modules\Crm\Views\aftersales\_table', [
        'aftersales' => $aftersales,
        'adminLink'  => $adminLink,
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

    // Clickable stat cards jump straight to a filtered view
    document.querySelectorAll('.as-stat-card[data-stat-filter]').forEach(function (card) {
        card.addEventListener('click', function () {
            var parts = card.dataset.statFilter.split(':');
            var field = parts[0], value = parts[1];
            if (field === 'status') {
                var pill = document.querySelector('#as-status-pills .as-seg-btn[data-value="' + value + '"]');
                if (pill) pill.click();
            } else if (field === 'priority') {
                var sel = document.getElementById('as-priority');
                sel.value = value;
                sel.dispatchEvent(new Event('change'));
            }
        });
    });

    document.getElementById('as-clear-filters').addEventListener('click', function () {
        document.getElementById('as-search').value = '';
        document.getElementById('as-priority').value = '';
        document.getElementById('as-type').value = '';
        document.querySelector('#as-status-pills .as-seg-btn[data-value=""]').click();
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