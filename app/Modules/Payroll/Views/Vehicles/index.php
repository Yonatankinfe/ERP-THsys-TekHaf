<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row">
        <div class="col">
            <h2><?= lang('Vehicles.vehicleTitle') ?></h2>
        </div>
        <?php if (auth()->user()->can('payroll.create')): ?>
            <div class="col-auto">
                <a href="<?= $adminLink . 'create' ?>" class="d-inline-flex align-items-center btn btn-primary px-4 py-2 rounded-pill"><?= lang('Vehicles.newVehicle') ?></a>
            </div>
        <?php endif ?>
    </div>    
</x-page-head>

<?php
$totalVehicles = count($vehicles);
$activeVehicles = count(array_filter($vehicles, fn($v) => $v->status === 'Active'));
$uniqueVehicleTypes = array_unique(array_column($vehicles, 'vehicle_type'));
$uniqueStatuses = array_unique(array_column($vehicles, 'status'));

$hasData = !empty($vehicles);
?>

<x-admin-box>
    <?php if ($hasData): ?>
    <div class="col-md-16 pt-3 pb-3">
        <div class="position-relative">
            <div class="d-flex justify-content-end">
                <div class="position-relative w-100 w-sm-50 w-lg-40">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="search" id="search-filter" class="form-control border-start-0" placeholder="Search vehicles...">
                        <button id="filter-toggle-button" class="btn btn-light border" type="button">
                            <i class="fas fa-sliders-h"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div id="filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
                <div class="card shadow-lg">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-3">Filter Options</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="vehicle-type-filter" class="form-label">Vehicle Type</label>
                                <select id="vehicle-type-filter" class="form-select">
                                    <option value="">All Types</option>
                                    <?php foreach ($uniqueVehicleTypes as $type) : ?>
                                        <option value="<?= esc($type) ?>"><?= esc($type) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="status-filter" class="form-label">Status</label>
                                <select id="status-filter" class="form-select">
                                    <option value="">All Statuses</option>
                                    <?php foreach ($uniqueStatuses as $status) : ?>
                                        <option value="<?= esc($status) ?>"><?= esc($status) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2 pt-4">
                            <button id="clear-filters-button" class="btn btn-light">Clear Filters</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-borderless table-hover align-middle" id="vehicles-table">
            <thead>
                <tr>
                    <th class="px-4 py-3"><?= lang('Vehicles.plateNumber') ?></th>
                    <th class="px-4 py-3"><?= lang('Vehicles.vehicleType') ?></th>
                    <th class="px-4 py-3"><?= lang('Vehicles.model') ?></th>
                    <th class="px-4 py-3"><?= lang('Vehicles.yearOfPurchase') ?></th>
                    <th class="px-4 py-3"><?= lang('Vehicles.purchaseCost') ?></th>
                    <th class="px-4 py-3"><?= lang('Vehicles.status') ?></th>
                    <th class="px-4 py-3"><?= lang('Vehicles.createdAt') ?></th>
                    <th class="px-4 py-3 text-end"><?= lang('Vehicles.actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$hasData): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4"><?= lang('Vehicles.noVehiclesFound') ?></td>
                    </tr>
                <?php else: ?>
                    <?php foreach($vehicles as $vehicle): ?>
                        <tr>
                            <td class="px-4 py-2"><strong><?= esc($vehicle->plate_number) ?></strong></td>
                            <td class="px-4 py-2">
                                <div class="fw-medium"><?= esc($vehicle->vehicle_type) ?></div>
                            </td>
                            <td class="px-4 py-2"><?= esc($vehicle->model) ?: 'N/A' ?></td>
                            <td class="px-4 py-2"><?= esc($vehicle->year_of_purchase) ?></td>
                            <td class="px-4 py-2">
                                <div class="fw-medium"><?= number_format($vehicle->purchase_cost, 2) ?> ETB</div>
                            </td>
                            <td class="px-4 py-2">
                                <?php if ($vehicle->status === 'Active'): ?>
                                    <span class="badge bg-success-subtle text-success-emphasis rounded-pill"><?= lang('Vehicles.active') ?></span>
                                <?php elseif ($vehicle->status === 'Sold'): ?>
                                    <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill"><?= lang('Vehicles.sold') ?></span>
                                <?php else: ?>
                                    <span class="badge bg-danger-subtle text-danger-emphasis rounded-pill"><?= lang('Vehicles.writtenOff') ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-2">
                                <div class="small text-muted"><?= $vehicle->created_at ? $vehicle->created_at->humanize() : 'N/A' ?></div>
                            </td>
                            <td class="text-end px-4 py-2">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-sm btn-light dropdown-toggle" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="<?= $adminLink . 'show/' . $vehicle->hash_id ?>"><?= lang('Vehicles.view') ?></a></li>
                                        <?php if (auth()->user()->can('payroll.edit')): ?>
                                            <li><a class="dropdown-item" href="<?= $adminLink . 'edit/' . $vehicle->hash_id ?>"><?= lang('Vehicles.edit') ?></a></li>
                                        <?php endif ?>
                                        <?php if (auth()->user()->can('payroll.delete')): ?>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <a class="dropdown-item text-danger" href="<?= $adminLink . 'delete/' . $vehicle->hash_id ?>" 
                                                   onclick="return confirm('<?= lang('Vehicles.confirmDelete') ?>')"><?= lang('Vehicles.delete') ?></a>
                                            </li>
                                        <?php endif ?>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</x-admin-box>

<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
    lucide.createIcons();

    $(document).ready(function() {
        const table = $('#vehicles-table');
        const hasData = table.find('tbody tr:not(:has(td[colspan]))').length > 0;
        
        if (hasData) {
            const vehiclesTable = table.DataTable({
                "searching": true,
                "dom": 'lrtip',
                "responsive": true,
                "autoWidth": false,
                "pageLength": 10,
                "language": {
                    "emptyTable": "<?= lang('Vehicles.noVehiclesFound') ?>",
                    "zeroRecords": "No matching vehicles found"
                },
                "columnDefs": [
                    {"orderable": false, "targets": 7} 
                ]
            });

            const filterToggleButton = $('#filter-toggle-button');
            const filterPanel = $('#filter-panel');
            const clearButton = $('#clear-filters-button');

            $('#search-filter').on('keyup', function() {
                vehiclesTable.search(this.value).draw();
            });

            $('#vehicle-type-filter').on('change', function() {
                vehiclesTable.column(1).search(this.value).draw();
            });

            $('#status-filter').on('change', function() {
                vehiclesTable.column(5).search(this.value).draw();
            });

            filterToggleButton.on('click', function(event) {
                event.stopPropagation();
                filterPanel.toggleClass('d-none');
            });

            clearButton.on('click', function() {
                $('#search-filter').val('');
                $('#vehicle-type-filter').val('');
                $('#status-filter').val('');
                vehiclesTable.search('').columns().search('').draw();
                filterPanel.addClass('d-none');
            });

            $(window).on('click', function(event) {
                const isClickInsidePanel = filterPanel.is(event.target) || filterPanel.has(event.target).length > 0;
                const isClickOnToggleButton = filterToggleButton.is(event.target) || filterToggleButton.has(event.target).length > 0;
                if (!filterPanel.hasClass('d-none') && !isClickInsidePanel && !isClickOnToggleButton) {
                    filterPanel.addClass('d-none');
                }
            });

        } else {
            table.addClass('no-datatables');
        }
    });
</script>

<style>

<?php $this->endSection() ?>