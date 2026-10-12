<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<?php $this->section('styles') ?>
<?= load_module_css('Inventory', 'inventory') ?>
<?php $this->endSection() ?>



<!-- ======================= Page header ======================= -->
<div class="st-head mt-3">
    <div class="st-head__main">
        <nav class="st-breadcrumb" aria-label="breadcrumb">
            <ol class="breadcrumb mb-1">
                <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA) ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA . '/inventory/stock-transfers') ?>">Inventory</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= lang('Inventory.stockTransfersTitle') ?></li>
            </ol>
        </nav>

        <div class="st-head__title-row">
            <h1 class="st-head__title"><?= lang('Inventory.stockTransfersTitle') ?></h1>
        </div>

        <p class="st-head__sub">
            Move stock between warehouses and track dispatch and receipt.
        </p>
    </div>

    <div class="st-head__actions">
        <a href="<?= $adminLink . 'create' ?>" class="st-btn st-btn--primary text-decoration-none">
            <i class="fas fa-plus" aria-hidden="true"></i><?= lang('Inventory.newStockTransferVoucher') ?>
        </a>
    </div>
</div>

<!-- ======================= Statistics strip ======================= -->
<div class="st-kpis">
    <div class="st-kpi">
        <span class="st-kpi__label">Stock Transfers</span>
        <span class="st-kpi__value"><?= (int) ($stats['totalCount'] ?? 0) ?></span>
        <span class="st-kpi__meta">all time</span>
    </div>

    <div class="st-kpi">
        <span class="st-kpi__label">Pending Approval</span>
        <span class="st-kpi__value"><?= (int) ($stats['pendingCount'] ?? 0) ?></span>
        <span class="st-kpi__meta<?= ($stats['pendingCount'] ?? 0) > 0 ? ' st-kpi__meta--warn' : '' ?>">awaiting review</span>
    </div>

    <div class="st-kpi">
        <span class="st-kpi__label">In Transit</span>
        <span class="st-kpi__value"><?= (int) ($stats['inTransitCount'] ?? 0) ?></span>
        <span class="st-kpi__meta">dispatched, not yet received</span>
    </div>

    <div class="st-kpi">
        <span class="st-kpi__label">Growth · Month over Month</span>
        <span class="st-kpi__value <?= ($stats['growth'] ?? 0) >= 0 ? 'text-success' : 'text-danger' ?>">
            <?php if (($stats['growth'] ?? 0) >= 0): ?>
                <i class="fas fa-arrow-up me-1" aria-hidden="true"></i>
            <?php else: ?>
                <i class="fas fa-arrow-down me-1" aria-hidden="true"></i>
            <?php endif ?>
            <?= abs($stats['growth'] ?? 0) ?>%
        </span>
        <span class="st-kpi__meta">
            avg <?= $stats['avgPerDay'] ?? 0 ?>/day · this month <?= $stats['currentMonth'] ?? 0 ?> · last <?= $stats['lastMonth'] ?? 0 ?>
        </span>
    </div>
</div>

<!-- ======================= Voucher list card ======================= -->

<div class="st-lines">

    <!-- Filter toolbar — lives OUTSIDE the htmx swap target so the search
         input keeps focus while typing. -->
    <div class="st-lines__head">
    <div class="po-bom-search">
        <i class="fas fa-search" aria-hidden="true"></i>
        <input type="text" name="search" class="po-bom-search__input"
               placeholder="Search transfer #, source, target…"
               value="<?= esc($search) ?>"
               aria-label="Search stock transfers"
               autocomplete="off"
               hx-get="<?= $adminLink ?>"
               hx-trigger="keyup changed delay:350ms, search"
               hx-target="#transfers-table-container"
               hx-swap="innerHTML"
               hx-include="[name='status']"
               hx-vals='{"target": "table"}'>
    </div>

    <select name="status" class="form-select w-auto rounded-pill"
            aria-label="Filter by status"
            hx-get="<?= $adminLink ?>"
            hx-trigger="change"
            hx-target="#transfers-table-container"
            hx-swap="innerHTML"
            hx-include="[name='search']"
            hx-vals='{"target": "table"}'>
        <option value="" <?= empty($status) ? 'selected' : '' ?>>All statuses</option>
        <option value="draft"      <?= ($status ?? '') === 'draft' ? 'selected' : '' ?>>Draft</option>
        <option value="requested"  <?= ($status ?? '') === 'requested' ? 'selected' : '' ?>>Requested</option>
        <option value="approved"   <?= ($status ?? '') === 'approved' ? 'selected' : '' ?>>Approved</option>
        <option value="dispatched" <?= ($status ?? '') === 'dispatched' ? 'selected' : '' ?>>Dispatched</option>
        <option value="received"   <?= ($status ?? '') === 'received' ? 'selected' : '' ?>>Received</option>
        <option value="rejected"   <?= ($status ?? '') === 'rejected' ? 'selected' : '' ?>>Rejected</option>
    </select>
</div>

    <!-- Table + pagination (HTMX dynamic replacement area) -->
    <div id="transfers-table-container">
        <?= view('App\Modules\Inventory\Views\stock_transfers\partials\table', [
            'transfers'   => $transfers,
            'total'       => $total,
            'perPage'     => $perPage,
            'currentPage' => $currentPage,
            'totalPages'  => $totalPages,
            'search'      => $search,
            'status'      => $status,
            'adminLink'   => $adminLink,
        ]) ?>
    </div>
</div>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Automatically inject CSRF header into all HTMX AJAX requests
    document.body.addEventListener('htmx:configRequest', function (evt) {
        const csrfTokenName = '<?= csrf_token() ?>';
        const csrfHeaderName = 'X-CSRF-TOKEN';

        const csrfInput = document.querySelector('input[name="' + csrfTokenName + '"]');
        if (csrfInput) {
            evt.detail.headers[csrfHeaderName] = csrfInput.value;
        }
    });

    // Close modal listener triggered by HTMX HX-Trigger
    document.body.addEventListener('closeModal', function () {
        if (typeof closeModal === 'function') {
            closeModal();
        }
    });
});
</script>
<?php $this->endSection() ?>