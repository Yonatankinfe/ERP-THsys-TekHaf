<?php $this->extend('master') ?>

<?php $this->section('main') ?>

<!-- Breadcrumbs Header -->
<div class="row align-items-center mb-4">
    <div class="col">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 text-muted small">
                <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA) ?>" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA . '/inventory') ?>" class="text-decoration-none">Inventory</a></li>
                <li class="breadcrumb-item active" aria-current="page">Warehouses</li>
            </ol>
        </nav>
        <h2 class="h3 fw-bold text-dark mb-0">
            <i class="fas fa-warehouse text-primary me-2"></i>Warehouses Management
        </h2>
    </div>

    <!-- Primary Action Button (Single primary action per section) -->
    <div class="col-auto">
        <button
            type="button"
            class="btn btn-primary rounded-pill px-4 shadow-sm d-inline-flex align-items-center"
            hx-get="<?= $adminLink . 'new' ?>"
            hx-target="#modals-container"
            hx-swap="innerHTML"
        >
            <i class="fas fa-plus me-2"></i>New Warehouse
        </button>
    </div>
</div>

<!-- Main Content Card -->
<div class="card shadow-sm border-0 rounded-3 mb-4" x-data="{ search: '<?= esc($search) ?>', status: '<?= $status !== null ? (string)$status : '' ?>' }">
    <!-- Filter Toolbar -->
    <div class="card-header bg-white border-bottom py-3">
        <div class="row g-3 align-items-center justify-content-between">
            <!-- Search Filter -->
            <div class="col-12 col-md-5 col-lg-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input
                        type="text"
                        name="search"
                        class="form-control border-start-0 ps-0"
                        placeholder="Search by code, name, or location..."
                        value="<?= esc($search) ?>"
                        hx-get="<?= $adminLink ?>"
                        hx-trigger="keyup changed delay:350ms, search"
                        hx-target="#warehouses-table-container"
                        hx-swap="innerHTML"
                        hx-include="[name='status']"
                        hx-vals='{"target": "table"}'
                        autocomplete="off"
                    >
                </div>
            </div>

            <!-- Status Filter & Quick Controls -->
            <div class="col-12 col-md-4 col-lg-3">
                <div class="input-group">
                    <label class="input-group-text bg-light" for="statusFilter">
                        <i class="fas fa-filter text-muted me-1"></i>Status
                    </label>
                    <select
                        id="statusFilter"
                        name="status"
                        class="form-select"
                        hx-get="<?= $adminLink ?>"
                        hx-trigger="change"
                        hx-target="#warehouses-table-container"
                        hx-swap="innerHTML"
                        hx-include="[name='search']"
                        hx-vals='{"target": "table"}'
                    >
                        <option value="" <?= $status === null ? 'selected' : '' ?>>All Statuses</option>
                        <option value="1" <?= $status === 1 ? 'selected' : '' ?>>Active Only</option>
                        <option value="0" <?= $status === 0 ? 'selected' : '' ?>>Inactive Only</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Container (HTMX Dynamic Replacement Area) -->
    <div id="warehouses-table-container">

        <?php
                $data = [
                'warehouses'  => $warehouses,
                'total'       => $total,
                'perPage'     => $perPage,
                'currentPage' => $currentPage,
                'totalPages'  => $totalPages,
                'search'      => $search,
                'status'      => $status,
                'adminLink'   => $adminLink,
            ];
        ?>        

    <?= load_module_partial('Inventory', 'warehouses.partials.table', $data) ?>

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
        
        // Grab current CSRF hash from form or meta if exists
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