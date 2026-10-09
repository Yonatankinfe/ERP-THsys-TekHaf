<?php $this->extend('master') ?>

<?php $this->section('main') ?>

<!-- Breadcrumbs Header -->
<div class="row align-items-center mb-4">
    <div class="col">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 text-muted small">
                <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA) ?>" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA . '/inventory/warehouses') ?>" class="text-decoration-none">Inventory</a></li>
                <li class="breadcrumb-item active" aria-current="page">Stock Transfers</li>
            </ol>
        </nav>
        <h2 class="h3 fw-bold text-dark mb-0">
            <i class="fas fa-truck-moving text-primary me-2"></i><?= lang('Inventory.stockTransfers') ?>
        </h2>
    </div>

    <!-- Primary Action Button (Single primary action per section) -->
    <div class="col-auto">
        <a
            href="<?= $adminLink . 'create' ?>"
            class="btn btn-primary rounded-pill px-4 shadow-sm d-inline-flex align-items-center"
        >
            <i class="fas fa-plus me-2"></i>New Stock Transfer
        </a>
    </div>
</div>

<!-- Main Content Card -->
<div class="card shadow-sm border-0 rounded-3 mb-4" x-data="{ search: '<?= esc($search) ?>', status: '<?= esc($status ?? '') ?>' }">
    <!-- Filter Toolbar -->
    <div class="card-header bg-white border-bottom py-3">
        <div class="row g-3 align-items-center justify-content-between">
            <!-- Search by transfer # or warehouse -->
            <div class="col-12 col-md-5 col-lg-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input
                        type="text"
                        name="search"
                        class="form-control border-start-0 ps-0"
                        placeholder="Search transfer #, source, or target..."
                        value="<?= esc($search) ?>"
                        hx-get="<?= $adminLink ?>"
                        hx-trigger="keyup changed delay:350ms, search"
                        hx-target="#transfers-table-container"
                        hx-swap="innerHTML"
                        hx-include="[name='status']"
                        hx-vals='{"target": "table"}'
                        autocomplete="off"
                    >
                </div>
            </div>

            <!-- Status Filter -->
            <div class="col-12 col-md-4 col-lg-3">
                <div class="input-group">
                    <label class="input-group-text bg-light" for="transferStatusFilter">
                        <i class="fas fa-filter text-muted me-1"></i>Status
                    </label>
                    <select
                        id="transferStatusFilter"
                        name="status"
                        class="form-select"
                        hx-get="<?= $adminLink ?>"
                        hx-trigger="change"
                        hx-target="#transfers-table-container"
                        hx-swap="innerHTML"
                        hx-include="[name='search']"
                        hx-vals='{"target": "table"}'
                    >
                        <option value="" <?= empty($status) ? 'selected' : '' ?>>All Statuses</option>
                        <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Draft</option>
                        <option value="requested" <?= $status === 'requested' ? 'selected' : '' ?>>Requested</option>
                        <option value="approved" <?= $status === 'approved' ? 'selected' : '' ?>>Approved</option>
                        <option value="dispatched" <?= $status === 'dispatched' ? 'selected' : '' ?>>Dispatched</option>
                        <option value="received" <?= $status === 'received' ? 'selected' : '' ?>>Received</option>
                        <option value="rejected" <?= $status === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Container (HTMX Dynamic Replacement Area) -->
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
