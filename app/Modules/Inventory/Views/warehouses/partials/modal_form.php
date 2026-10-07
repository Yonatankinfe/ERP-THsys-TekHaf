<?php
/**
 * @var \App\Modules\Inventory\Entities\WarehouseEntity $warehouse
 * @var string $adminLink
 * @var bool $isNew
 * @var list<string> $errors
 */
?>
<div id="modal-backdrop" class="modal-backdrop fade show" style="display:block;"></div>
<div class="modal fade show" id="modal" tabindex="-1" style="display:block;" aria-modal="true" role="dialog">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0 rounded-3">
            <!-- Modal Header -->
            <div class="modal-header border-bottom bg-light">
                <h5 class="modal-title fw-bold text-dark">
                    <i class="fas fa-warehouse text-primary me-2"></i>
                    <?= $isNew ? 'New Warehouse' : 'Edit Warehouse: ' . esc($warehouse->name) ?>
                </h5>
                <button
                    type="button"
                    class="btn-close"
                    aria-label="Close"
                    onclick="closeModal()"
                ></button>
            </div>

            <!-- Modal Form -->
            <form
                id="warehouseModalForm"
                method="post"
                autocomplete="off"
                hx-post="<?= $adminLink . 'save' ?>"
                <?= $isNew
                    ? 'hx-target="#warehouses-table-container" hx-swap="innerHTML"'
                    : 'hx-target="#warehouse-row-' . (int) $warehouse->id . '" hx-swap="outerHTML"'
                ?>
                hx-indicator="#warehouse-submit-spinner"
            >
                <?= csrf_field() ?>

                <?php if (! $isNew && ! empty($warehouse->id)): ?>
                    <input type="hidden" name="id" value="<?= (int) $warehouse->id ?>">
                <?php endif; ?>

                <div class="modal-body p-4">
                    <!-- Validation Errors Alert -->
                    <?php if (! empty($errors)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <ul class="mb-0 ps-3">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= esc($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Warehouse Code & Name Row -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-5">
                            <label for="warehouse_code" class="form-label fw-semibold">
                                Code <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                class="form-control text-uppercase font-monospace"
                                id="warehouse_code"
                                name="code"
                                value="<?= esc(old('code', $warehouse->code ?? '')) ?>"
                                placeholder="e.g. WH-MAIN"
                                maxlength="50"
                                required
                                autofocus
                            >
                            <div class="form-text small">Unique identifier code</div>
                        </div>

                        <div class="col-md-7">
                            <label for="warehouse_name" class="form-label fw-semibold">
                                Warehouse Name <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                class="form-control"
                                id="warehouse_name"
                                name="name"
                                value="<?= esc(old('name', $warehouse->name ?? '')) ?>"
                                placeholder="e.g. Central Distribution Hub"
                                maxlength="190"
                                required
                            >
                        </div>
                    </div>

                    <!-- Location / Address -->
                    <div class="mb-3">
                        <label for="warehouse_address" class="form-label fw-semibold">
                            Location / Address
                        </label>
                        <textarea
                            class="form-control"
                            id="warehouse_address"
                            name="location_address"
                            rows="3"
                            placeholder="Street, City, Building, or GPS coordinates..."
                        ><?= esc(old('location_address', $warehouse->location_address ?? '')) ?></textarea>
                    </div>

                    <!-- Active Status Checkbox -->
                    <div class="form-check form-switch mt-3">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            role="switch"
                            id="warehouse_is_active"
                            name="is_active"
                            value="1"
                            <?= ($warehouse->is_active ?? 1) ? 'checked' : '' ?>
                        >
                        <label class="form-check-label fw-semibold" for="warehouse_is_active">
                            Active Status
                        </label>
                        <div class="form-text small text-muted">
                            Inactive warehouses cannot receive new stock transfers or bin allocations.
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer border-top bg-light px-4 py-3">
                    <button
                        type="button"
                        class="btn btn-outline-secondary rounded-pill px-4"
                        onclick="closeModal()"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="btn btn-primary rounded-pill px-4 d-inline-flex align-items-center"
                    >
                        <span id="warehouse-submit-spinner" class="spinner-border spinner-border-sm me-2 htmx-indicator" role="status" aria-hidden="true"></span>
                        <i class="fas fa-save me-2"></i>
                        <?= $isNew ? 'Create Warehouse' : 'Save Changes' ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
