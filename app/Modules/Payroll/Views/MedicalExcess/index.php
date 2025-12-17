<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row">
        <div class="col">
            <h2>Medical Excess Management</h2>
        </div>
        <?php if (auth()->user()->can('payroll.create')): ?>
            <div class="col-auto">
                <a href="<?= $adminLink . 'create' ?>" class="d-inline-flex align-items-center btn btn-primary px-4 py-2 rounded-pill">New Medical Excess</a>
            </div>
        <?php endif ?>
    </div>
</x-page-head>

<!-- Statistics Cards -->
<div class="row mb-4">
    <?php
    $stats = model('App\Models\MedicalExcessModel')->getMedicalExcessStatistics();
    ?>
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="card-title mb-0">Total Records</h6>
                        <h3 class="mb-0"><?= number_format($stats['total']) ?></h3>
                    </div>
                    <div class="ms-3">
                        <i class="fas fa-file-medical fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="card-title mb-0">Active Balances</h6>
                        <h3 class="mb-0"><?= number_format($stats['active']) ?></h3>
                    </div>
                    <div class="ms-3">
                        <i class="fas fa-check-circle fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="card-title mb-0">Depleted</h6>
                        <h3 class="mb-0"><?= number_format($stats['depleted']) ?></h3>
                    </div>
                    <div class="ms-3">
                        <i class="fas fa-exclamation-triangle fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="card-title mb-0">Total Balance</h6>
                        <h3 class="mb-0">$<?= number_format($stats['total_current_balance'], 2) ?></h3>
                    </div>
                    <div class="ms-3">
                        <i class="fas fa-dollar-sign fa-2x opacity-75"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<x-admin-box>
    <!-- Search and Filter Controls -->
    <div class="px-4 py-3 border-bottom">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="text" class="form-control border-start-0" id="customSearch" placeholder="Search medical excess records...">
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex justify-content-end">
                    <button class="btn btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#filterPanel">
                        <i class="fas fa-filter me-1"></i> Filters
                    </button>
                </div>
            </div>
        </div>

        <!-- Filter Panel -->
        <div class="collapse mt-3" id="filterPanel">
            <div class="row">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Balance Status</label>
                    <select class="form-select form-select-sm" id="statusFilter">
                        <option value="">All Statuses</option>
                        <option value="active">Active (Balance > 0)</option>
                        <option value="depleted">Depleted (Balance = 0)</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Last Updated</label>
                    <select class="form-select form-select-sm" id="dateFilter">
                        <option value="">All Dates</option>
                        <option value="today">Today</option>
                        <option value="week">This Week</option>
                        <option value="month">This Month</option>
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button class="btn btn-sm btn-outline-secondary" onclick="clearFilters()">
                        <i class="fas fa-times me-1"></i> Clear Filters
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-borderless table-hover align-middle" id="medicalExcessTable">
            <thead class="table-light">
                <tr>
                    <th class="px-4 py-3 fw-semibold">Employee</th>
                    <th class="px-4 py-3 fw-semibold">Opening Balance</th>
                    <th class="px-4 py-3 fw-semibold">Current Balance</th>
                    <th class="px-4 py-3 fw-semibold">Last Deduction</th>
                    <th class="px-4 py-3 fw-semibold">Last Updated</th>
                    <th class="px-4 py-3 fw-semibold">Status</th>
                    <th class="px-4 py-3 fw-semibold">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($medicalExcess)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">No medical excess records found</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($medicalExcess as $record): ?>
                        <tr>
                            <td class="px-4 py-2">
                                <strong><?= esc($record['first_name'] . ' ' . $record['last_name']) ?></strong>
                            </td>
                            <td class="px-4 py-2"><strong>$<?= number_format($record['opening_balance'], 2) ?></strong></td>
                            <td class="px-4 py-2">
                                <strong class="<?= $record['current_balance'] > 0 ? 'text-success' : 'text-danger' ?>">
                                    $<?= number_format($record['current_balance'], 2) ?>
                                </strong>
                            </td>
                            <td class="px-4 py-2">
                                <?= $record['last_deduction_date'] ? date('M d, Y', strtotime($record['last_deduction_date'])) : '<span class="text-muted">Never</span>' ?>
                            </td>
                            <td class="px-4 py-2"><?= date('M d, Y', strtotime($record['last_updated'])) ?></td>
                            <td class="px-4 py-2">
                                <?php if ($record['current_balance'] > 0): ?>
                                    <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success">Active</span>
                                <?php else: ?>
                                    <span class="badge rounded-pill bg-danger bg-opacity-10 text-danger border border-danger">Depleted</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-4 py-2">
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="<?= $adminLink . 'show/' . $record['hash_id'] ?>">
                                                <i class="fas fa-eye me-2"></i>View
                                            </a></li>
                                        <?php if (auth()->user()->can('payroll.edit')): ?>
                                            <li><a class="dropdown-item" href="<?= $adminLink . 'edit/' . $record['hash_id'] ?>">
                                                    <i class="fas fa-edit me-2"></i>Edit
                                                </a></li>
                                        <?php endif ?>
                                        <?php if (auth()->user()->can('payroll.delete')): ?>
                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>
                                            <li>
                                                <a class="dropdown-item text-danger" href="<?= $adminLink . 'delete/' . $record['hash_id'] ?>"
                                                    onclick="return confirm('Are you sure you want to delete this medical excess record?')">
                                                    <i class="fas fa-trash me-2"></i>Delete
                                                </a>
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

<!-- DataTable CSS -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

<!-- DataTable JS -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        // Initialize DataTable
        var table = $('#medicalExcessTable').DataTable({
            responsive: true,
            pageLength: 25,
            order: [
                [4, 'desc']
            ], // Sort by last updated date
            columnDefs: [{
                    orderable: false,
                    targets: [6]
                } // Disable sorting on actions column
            ],
            language: {
                search: "",
                searchPlaceholder: "Search records...",
                lengthMenu: "Show _MENU_ records per page",
                info: "Showing _START_ to _END_ of _TOTAL_ records",
                paginate: {
                    first: "First",
                    last: "Last",
                    next: "Next",
                    previous: "Previous"
                }
            },
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
                '<"row"<"col-sm-12"tr>>' +
                '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>'
        });

        // Custom search functionality
        $('#customSearch').on('keyup', function() {
            table.search(this.value).draw();
        });

        // Status filter
        $('#statusFilter').on('change', function() {
            var status = this.value;
            if (status === 'active') {
                table.column(5).search('Active').draw();
            } else if (status === 'depleted') {
                table.column(5).search('Depleted').draw();
            } else {
                table.column(5).search('').draw();
            }
        });

        // Date filter (simplified - you can enhance this)
        $('#dateFilter').on('change', function() {
            var dateFilter = this.value;
            // This is a basic implementation - you can enhance with actual date filtering
            table.draw();
        });

        // Clear filters function
        window.clearFilters = function() {
            $('#customSearch').val('');
            $('#statusFilter').val('');
            $('#dateFilter').val('');
            table.search('').columns().search('').draw();
        };

        // Hide default DataTable search
        $('.dataTables_filter').hide();
    });
</script>

<?php $this->endSection() ?>