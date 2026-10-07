<?php
/**
 * @var \App\Modules\Inventory\Entities\WarehouseEntity $warehouse
 * @var string $adminLink
 */
?>
<tr id="warehouse-row-<?= (int) $warehouse->id ?>" class="align-middle">
    <!-- Warehouse Code -->
    <td class="text-start">
        <span class="badge bg-light text-dark border font-monospace px-2 py-1">
            <?= esc($warehouse->code) ?>
        </span>
    </td>

    <!-- Warehouse Name -->
    <td class="text-start fw-semibold">
        <?= esc($warehouse->name) ?>
    </td>

    <!-- Location / Address -->
    <td class="text-start text-muted small">
        <?= esc($warehouse->location_address ?? '—') ?>
    </td>

    <!-- Storage Bins Count (Right-aligned numeric) -->
    <td class="text-end">
        <span class="badge bg-secondary-subtle text-dark border">
            <i class="fas fa-boxes-stacked me-1 text-primary"></i>
            <?= (int) ($warehouse->total_bins ?? 0) ?>
        </span>
    </td>

    <!-- Status Badge & Inline Toggle -->
    <td class="text-center">
        <?php if ($warehouse->isActive()): ?>
            <span class="badge bg-success">Active</span>
        <?php else: ?>
            <span class="badge bg-secondary">Inactive</span>
        <?php endif; ?>
    </td>

    <!-- Actions -->
    <td class="text-end text-nowrap">
        <div class="btn-group btn-group-sm" role="group">
            <!-- Edit Button (Loads into #modals-container) -->
            <button
                type="button"
                class="btn btn-outline-secondary"
                title="Edit Warehouse"
                hx-get="<?= $adminLink . 'edit/' . (int) $warehouse->id ?>"
                hx-target="#modals-container"
                hx-swap="innerHTML"
            >
                <i class="fas fa-edit"></i>
            </button>

            <!-- Toggle Active Status -->
            <button
                type="button"
                class="btn <?= $warehouse->isActive() ? 'btn-outline-warning' : 'btn-outline-success' ?>"
                title="<?= $warehouse->isActive() ? 'Deactivate Warehouse' : 'Activate Warehouse' ?>"
                hx-post="<?= $adminLink . 'toggle-status/' . (int) $warehouse->id ?>"
                hx-target="#warehouse-row-<?= (int) $warehouse->id ?>"
                hx-swap="outerHTML"
                hx-confirm="Are you sure you want to <?= $warehouse->isActive() ? 'deactivate' : 'activate' ?> '<?= esc($warehouse->name) ?>'?"
            >
                <i class="fas <?= $warehouse->isActive() ? 'fa-ban' : 'fa-check' ?>"></i>
            </button>

            <!-- Delete Button (Destructive Confirmation) -->
            <button
                type="button"
                class="btn btn-outline-danger"
                title="Delete Warehouse"
                hx-delete="<?= $adminLink . 'delete/' . (int) $warehouse->id ?>"
                hx-target="#warehouse-row-<?= (int) $warehouse->id ?>"
                hx-swap="outerHTML swap:400ms"
                hx-confirm="WARNING: Are you sure you want to delete '<?= esc($warehouse->name) ?>'? This action cannot be undone."
            >
                <i class="fas fa-trash-alt"></i>
            </button>
        </div>
    </td>
</tr>
