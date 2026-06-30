<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    :root {
        --as-blue:#2F6FED;  --as-blue-soft:#EAF1FE;
        --as-green:#1AA053; --as-green-soft:#E7F8EE;
        --as-amber:#D98A00; --as-amber-soft:#FFF4E0;
        --as-red:#E0383B;   --as-red-soft:#FDEAEA;
        --as-gray:#6B7280;  --as-gray-soft:#F1F2F4;
        --as-border:#E6E8EC; --as-ink:#1F2430; --as-subtle:#8A8F9A;
    }
    .as-wrap { font-family:'Inter',sans-serif; color:var(--as-ink); }

    .as-stats { display:grid; grid-template-columns:repeat(5,1fr); gap:14px; margin-bottom:20px; }
    .as-stat-card { background:#fff; border:1px solid var(--as-border); border-radius:12px; padding:16px 18px; display:flex; align-items:center; gap:12px; }
    .as-stat-icon { width:38px; height:38px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:15px; flex-shrink:0; }
    .as-stat-value { font-size:21px; font-weight:700; line-height:1.1; }
    .as-stat-label { font-size:12px; color:var(--as-subtle); margin-top:2px; }

    .as-toolbar { background:#fff; border:1px solid var(--as-border); border-radius:12px; padding:14px 16px; display:flex; flex-wrap:wrap; gap:10px; align-items:center; margin-bottom:16px; }
    .as-search { flex:1; min-width:220px; position:relative; }
    .as-search input { width:100%; padding:9px 12px 9px 34px; border:1px solid var(--as-border); border-radius:8px; font-size:13.5px; box-sizing:border-box; font-family:inherit; }
    .as-search i { position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--as-subtle); font-size:13px; }
    .as-select { padding:9px 12px; border:1px solid var(--as-border); border-radius:8px; font-size:13.5px; background:#fff; font-family:inherit; }

    .as-table-card { background:#fff; border:1px solid var(--as-border); border-radius:12px; overflow:hidden; }
    table.as-table { width:100%; border-collapse:collapse; font-size:13.5px; }
    table.as-table thead th { text-align:left; font-size:11px; text-transform:uppercase; letter-spacing:.04em; color:var(--as-subtle); padding:12px 16px; background:#FAFAFB; border-bottom:1px solid var(--as-border); white-space:nowrap; }
    table.as-table tbody td { padding:13px 16px; border-bottom:1px solid var(--as-border); vertical-align:middle; }
    table.as-table tbody tr:last-child td { border-bottom:none; }
    table.as-table tbody tr:hover { background:#FAFBFF; }

    .as-badge { display:inline-flex; align-items:center; gap:5px; padding:3px 10px; border-radius:999px; font-size:11.5px; font-weight:600; white-space:nowrap; }
    .as-badge.b-blue  { background:var(--as-blue-soft);  color:var(--as-blue); }
    .as-badge.b-green { background:var(--as-green-soft); color:var(--as-green); }
    .as-badge.b-amber { background:var(--as-amber-soft); color:var(--as-amber); }
    .as-badge.b-red   { background:var(--as-red-soft);   color:var(--as-red); }
    .as-badge.b-gray  { background:var(--as-gray-soft);  color:var(--as-gray); }

    .as-case-id { font-family:monospace; font-size:11.5px; color:var(--as-subtle); }
    .as-cust { font-weight:600; }
    .as-sub { font-size:12px; color:var(--as-subtle); }
    .as-avatar { width:26px; height:26px; border-radius:50%; background:linear-gradient(135deg,var(--as-blue),#6CA6F2); color:#fff; font-size:10.5px; font-weight:700; display:inline-flex; align-items:center; justify-content:center; margin-right:7px; vertical-align:middle; flex-shrink:0; }
    .as-staff { display:flex; align-items:center; }
    .as-row-link { color:inherit; text-decoration:none; display:block; }
    .as-row-link:hover .as-cust { color:var(--as-blue); }
    .as-empty { padding:60px 20px; text-align:center; color:var(--as-subtle); }
    .as-empty i { font-size:28px; margin-bottom:10px; display:block; }
    .as-action { color:var(--as-subtle); padding:6px 8px; border-radius:6px; text-decoration:none; }
    .as-action:hover { background:var(--as-gray-soft); color:var(--as-ink); }

    @media (max-width: 992px){ .as-stats{ grid-template-columns:repeat(2,1fr); } }
</style>

<x-page-head>
    <div class="row align-items-center mb-4">
        <div class="col">
            <h2 class="mb-0"><?= lang('Crm.afterSales') ?></h2>
        </div>
        <div class="col-auto">
            <div class="d-flex align-items-center gap-2">
                <a class="d-inline-flex align-items-center btn btn-primary px-4 py-2 text-decoration-none rounded-pill"
                   href="<?= url_to('newcase-new') ?>">
                    <i class="fas fa-plus me-2"></i>
                    <?= lang('Crm.newCase') ?>
                </a>
            </div>
        </div>
    </div>
</x-page-head>

<div class="as-wrap">

    <!-- Live stats -->
    <div class="as-stats">
        <div class="as-stat-card">
            <div class="as-stat-icon" style="background:var(--as-blue-soft); color:var(--as-blue);"><i class="fa-solid fa-folder-open"></i></div>
            <div><div class="as-stat-value"><?= $stats['total'] ?></div><div class="as-stat-label">Total cases</div></div>
        </div>
        <div class="as-stat-card">
            <div class="as-stat-icon" style="background:var(--as-blue-soft); color:var(--as-blue);"><i class="fa-solid fa-circle-dot"></i></div>
            <div><div class="as-stat-value"><?= $stats['open'] ?></div><div class="as-stat-label">Open</div></div>
        </div>
        <div class="as-stat-card">
            <div class="as-stat-icon" style="background:var(--as-amber-soft); color:var(--as-amber);"><i class="fa-solid fa-spinner"></i></div>
            <div><div class="as-stat-value"><?= $stats['in_progress'] ?></div><div class="as-stat-label">In progress</div></div>
        </div>
        <div class="as-stat-card">
            <div class="as-stat-icon" style="background:var(--as-green-soft); color:var(--as-green);"><i class="fa-solid fa-circle-check"></i></div>
            <div><div class="as-stat-value"><?= $stats['closed'] ?></div><div class="as-stat-label">Closed</div></div>
        </div>
        <div class="as-stat-card">
            <div class="as-stat-icon" style="background:var(--as-red-soft); color:var(--as-red);"><i class="fa-solid fa-bolt"></i></div>
            <div><div class="as-stat-value"><?= $stats['urgent'] ?></div><div class="as-stat-label">Urgent</div></div>
        </div>
    </div>

    <!-- Search & filters -->
    <div class="as-toolbar">
        <div class="as-search">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="search" id="as-search" placeholder="Search by customer, plate, reference…"
                   value="<?= esc($filters['search'] ?? '') ?>"
                   hx-get="<?= $adminLink ?>list"
                   hx-trigger="keyup changed delay:450ms"
                   hx-target="#as-table-wrap"
                   hx-include="#as-status,#as-priority,#as-type">
        </div>
        <select class="as-select" id="as-status" name="status"
                hx-get="<?= $adminLink ?>list" hx-trigger="change" hx-target="#as-table-wrap"
                hx-include="#as-search,#as-priority,#as-type">
            <option value="">All statuses</option>
            <option value="Open" <?= ($filters['status'] ?? '') === 'Open' ? 'selected' : '' ?>>Open</option>
            <option value="In Progress" <?= ($filters['status'] ?? '') === 'In Progress' ? 'selected' : '' ?>>In Progress</option>
            <option value="Closed" <?= ($filters['status'] ?? '') === 'Closed' ? 'selected' : '' ?>>Closed</option>
        </select>
        <select class="as-select" id="as-priority" name="priority"
                hx-get="<?= $adminLink ?>list" hx-trigger="change" hx-target="#as-table-wrap"
                hx-include="#as-search,#as-status,#as-type">
            <option value="">All priorities</option>
            <option value="Low" <?= ($filters['priority'] ?? '') === 'Low' ? 'selected' : '' ?>>Low</option>
            <option value="Medium" <?= ($filters['priority'] ?? '') === 'Medium' ? 'selected' : '' ?>>Medium</option>
            <option value="High" <?= ($filters['priority'] ?? '') === 'High' ? 'selected' : '' ?>>High</option>
            <option value="Urgent" <?= ($filters['priority'] ?? '') === 'Urgent' ? 'selected' : '' ?>>Urgent</option>
        </select>
        <select class="as-select" id="as-type" name="type"
                hx-get="<?= $adminLink ?>list" hx-trigger="change" hx-target="#as-table-wrap"
                hx-include="#as-search,#as-status,#as-priority">
            <option value="">All types</option>
            <option value="Warranty" <?= ($filters['type'] ?? '') === 'Warranty' ? 'selected' : '' ?>>Warranty</option>
            <option value="Service" <?= ($filters['type'] ?? '') === 'Service' ? 'selected' : '' ?>>Service</option>
            <option value="Complaint" <?= ($filters['type'] ?? '') === 'Complaint' ? 'selected' : '' ?>>Complaint</option>
        </select>
    </div>

    <div id="as-table-wrap">
        <?= view('App\Modules\Crm\Views\aftersales\_table', [
            'aftersales' => $aftersales,
            'adminLink'  => $adminLink,
        ]) ?>
    </div>

</div>

<?php $this->endSection() ?>