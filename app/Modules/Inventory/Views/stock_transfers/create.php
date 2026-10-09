<?php $this->extend('master') ?>

<?php $this->section('main') ?>

<!-- Breadcrumbs Header -->

<x-page-head>
    <div class="row align-items-center">
        <div class="col">
            <ol class="breadcrumb mb-1 fs-12">
                <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA) ?>">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="<?= $adminLink ?>"><?= lang('Inventory.stockTransfersTitle') ?></a></li>
                <li class="breadcrumb-item active"><?= lang('Inventory.newTransfer') ?></li>
            </ol>
            <h2 class="mb-0 fw-semibold">
                <?= lang('Inventory.newTransfer') ?>
            </h2>
            <small class="text-muted">
                <?= lang('Inventory.newStockTransferSubtitle') ?>
            </small>
        </div>
    </div>
</x-page-head>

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
        <div class="card-header bg-white border-bottom-0 py-3">
            <h5 class="card-title fw-semibold mb-0 text-dark">
                <i class="fas fa-info-circle text-primary me-2"></i>Transfer details
            </h5>
        </div>
        <div class="card-body p-4">
            <div class="row g-3">
                <!-- Source Warehouse -->
                <div class="col-md-4">
                    <label for="source_warehouse_id" class="form-label fw-semibold">
                        <?= lang('Inventory.sourceWarehouse') ?> <span class="text-danger">*</span>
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
                        <?= lang('Inventory.targetWarehouse') ?> <span class="text-danger">*</span>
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
                        <?= lang('Inventory.transferDate') ?> <span class="text-danger">*</span>
                    </label>
                    <input
                        type="text"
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
                        <?= lang('Inventory.transferNotes') ?>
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
        <div class="card-header bg-white border-bottom-0 py-3 d-flex justify-content-between align-items-center">
            <h5 class="card-title fw-semibold mb-0 text-dark">
                <i class="fas fa-boxes-stacked text-primary me-2"></i><?= lang('Inventory.labelLineItems') ?>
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
                <i class="fas fa-plus me-1"></i><?= lang('Inventory.labelAddLineItem') ?>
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
                            <th scope="col" class="py-3 text-center" style="width: 10%;"></th>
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
    </div>
<x-admin-stick-box>
     <button
                type="submit"
                class="btn btn-primary btn-lg rounded-pill px-4 me-2"
            >
                <?= lang('Inventory.labelSave') ?>
            </button>

            <a href="<?= $adminLink ?>" class="btn btn-outline-secondary btn-lg text-decoration-none px-4 rounded-pill">
                 <?= lang('Inventory.labelCancel') ?>
            </a>
            
    </x-admin-stick-box>

</form>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>

<?php
$startDate = date('Y-m-d', strtotime("-90 days"));
$endDate = date('Y-m-d', strtotime("today"));
?>


flatpickr("#transfer_date", {
    enableTime: false,    
    dateFormat: "Y-m-d",  
    minDate: "<?= $startDate ?>",
    maxDate: "<?= $endDate ?>", 
    disableMobile: "true",
    "locale": {
    "firstDayOfWeek": 1 
    },
});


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
