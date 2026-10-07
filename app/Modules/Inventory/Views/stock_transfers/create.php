<?php $this->extend('master') ?>

<?php $this->section('main') ?>

<!-- Breadcrumbs Header -->
<div class="row align-items-center mb-4">
    <div class="col">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-1 text-muted small">
                <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA) ?>" class="text-decoration-none">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= $adminLink ?>" class="text-decoration-none">Stock Transfers</a></li>
                <li class="breadcrumb-item active" aria-current="page">New Requisition</li>
            </ol>
        </nav>
        <h2 class="h3 fw-bold text-dark mb-0">
            <i class="fas fa-file-invoice text-primary me-2"></i>New Stock Transfer Requisition
        </h2>
    </div>

    <div class="col-auto">
        <a href="<?= $adminLink ?>" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="fas fa-arrow-left me-1"></i>Back to Transfers
        </a>
    </div>
</div>

<!-- Main Form Card -->
<form
    id="stockTransferForm"
    action="<?= $adminLink . 'store' ?>"
    method="post"
    autocomplete="off"
    x-data="{
        sourceWarehouse: '<?= old('source_warehouse_id', '') ?>',
        targetWarehouse: '<?= old('target_warehouse_id', '') ?>',
        itemIndex: 1
    }"
>
    <?= csrf_field() ?>
    <input type="hidden" id="next_item_index" name="next_item_index" :value="itemIndex">

    <!-- Card 1: Header Information -->
    <div class="card shadow-sm border-0 rounded-3 mb-4">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="card-title fw-bold text-dark mb-0">
                <i class="fas fa-info-circle text-primary me-2"></i>Transfer Details
            </h5>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <!-- Source Warehouse -->
                <div class="col-md-4">
                    <label for="source_warehouse_id" class="form-label fw-semibold">
                        Source Warehouse <span class="text-danger">*</span>
                    </label>
                    <select
                        id="source_warehouse_id"
                        name="source_warehouse_id"
                        class="form-select"
                        x-model="sourceWarehouse"
                        required
                    >
                        <option value="">-- Select Source Location --</option>
                        <?php foreach ($warehouses as $wh): ?>
                            <option
                                value="<?= (int) $wh->id ?>"
                                :disabled="targetWarehouse == '<?= (int) $wh->id ?>'"
                            >
                                [<?= esc($wh->code) ?>] <?= esc($wh->name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text small">Warehouse dispatching the inventory</div>
                </div>

                <!-- Target Warehouse -->
                <div class="col-md-4">
                    <label for="target_warehouse_id" class="form-label fw-semibold">
                        Target Warehouse <span class="text-danger">*</span>
                    </label>
                    <select
                        id="target_warehouse_id"
                        name="target_warehouse_id"
                        class="form-select"
                        x-model="targetWarehouse"
                        required
                    >
                        <option value="">-- Select Destination Location --</option>
                        <?php foreach ($warehouses as $wh): ?>
                            <option
                                value="<?= (int) $wh->id ?>"
                                :disabled="sourceWarehouse == '<?= (int) $wh->id ?>'"
                            >
                                [<?= esc($wh->code) ?>] <?= esc($wh->name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="form-text small">Warehouse receiving the inventory</div>
                </div>

                <!-- Transfer Date -->
                <div class="col-md-4">
                    <label for="transfer_date" class="form-label fw-semibold">
                        Transfer Date <span class="text-danger">*</span>
                    </label>
                    <input
                        type="date"
                        id="transfer_date"
                        name="transfer_date"
                        class="form-control"
                        value="<?= old('transfer_date', date('Y-m-d')) ?>"
                        required
                    >
                </div>

                <!-- Notes / Transfer Purpose -->
                <div class="col-12">
                    <label for="transfer_notes" class="form-label fw-semibold">
                        Notes / Reason for Transfer
                    </label>
                    <textarea
                        id="transfer_notes"
                        name="notes"
                        class="form-control"
                        rows="2"
                        placeholder="Provide justification, requisition memo number, or relevant operational instructions..."
                    ><?= old('notes') ?></textarea>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 2: Dynamic Line Items -->
    <div class="card shadow-sm border-0 rounded-3 mb-4">
        <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title fw-bold text-dark mb-0">
                <i class="fas fa-boxes-stacked text-primary me-2"></i>Line Items
            </h5>

            <!-- Dynamic HTMX Line Addition Button -->
            <button
                type="button"
                class="btn btn-outline-primary btn-sm rounded-pill px-3"
                hx-get="<?= $adminLink . 'add-item-row' ?>"
                hx-target="#items-table-body"
                hx-swap="beforeend"
                hx-include="#next_item_index"
                @click="itemIndex++"
            >
                <i class="fas fa-plus me-1"></i>Add Item Row
            </button>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="transfer-items-table" class="table table-hover align-middle mb-0">
                    <thead class="table-light border-bottom">
                        <tr>
                            <th scope="col" class="py-3 px-3" style="width: 45%;">Material / Item <span class="text-danger">*</span></th>
                            <th scope="col" class="py-3" style="width: 25%;">Destination Bin</th>
                            <th scope="col" class="py-3 text-end" style="width: 20%;">Requested Qty <span class="text-danger">*</span></th>
                            <th scope="col" class="py-3 text-center" style="width: 10%;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="items-table-body" class="border-top-0">
                        <!-- Initial Row (Index 0) -->
                        <?= view('App\Modules\Inventory\Views\stock_transfers\partials\item_row', [
                            'index'          => 0,
                            'availableItems' => $availableItems,
                            'bins'           => $bins,
                            'item'           => null,
                        ]) ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Form Action Footer -->
        <div class="card-footer bg-light border-top p-3 d-flex justify-content-end gap-2">
            <a href="<?= $adminLink ?>" class="btn btn-outline-secondary rounded-pill px-4">
                Cancel
            </a>
            <button
                type="submit"
                class="btn btn-primary rounded-pill px-4 shadow-sm"
            >
                <i class="fas fa-save me-1"></i>Save Requisition as Draft
            </button>
        </div>
    </div>
</form>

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
});
</script>
<?php $this->endSection() ?>
