<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<x-page-head>
    <div class="row">
        <div class="col">
            <h2><?= lang('Loans.title') ?></h2>
        </div>
        <?php if (auth()->user()->can('payroll.create')): ?>
            <div class="col-auto">
                <a href="<?= $adminLink . 'create' ?>" class="d-inline-flex align-items-center btn btn-primary px-4 py-2 rounded-pill"><?= lang('Loans.newLoan') ?></a>
            </div>
        <?php endif ?>
    </div>
</x-page-head>

<!-- Statistics Cards -->
<div class="row mb-4">
    <?php
    // Calculate statistics
    $totalLoans = count($loans);
    $activeLoans = count(array_filter($loans, fn($l) => $l['status'] === 'Active'));
    $paidLoans = count(array_filter($loans, fn($l) => $l['status'] === 'Paid'));
    $defaultedLoans = count(array_filter($loans, fn($l) => $l['status'] === 'Defaulted'));
    $totalPrincipal = array_sum(array_column($loans, 'principal_amount'));
    ?>

    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <h6 class="card-title mb-0"><?= lang('Loans.totalLoans') ?></h6>
                        <h3 class="mb-0"><?= number_format($totalLoans) ?></h3>
                    </div>
                    <div class="ms-3">
                        <i class="fas fa-file-invoice-dollar fa-2x opacity-75"></i>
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
                        <h6 class="card-title mb-0"><?= lang('Loans.activeLoans') ?></h6>
                        <h3 class="mb-0"><?= number_format($activeLoans) ?></h3>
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
                        <h6 class="card-title mb-0"><?= lang('Loans.paidLoans') ?></h6>
                        <h3 class="mb-0"><?= number_format($paidLoans) ?></h3>
                    </div>
                    <div class="ms-3">
                        <i class="fas fa-flag-checkered fa-2x opacity-75"></i>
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
                        <h6 class="card-title mb-0"><?= lang('Loans.totalPrincipal') ?></h6>
                        <h3 class="mb-0">$<?= number_format($totalPrincipal, 2) ?></h3>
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
                    <input type="text" class="form-control border-start-0" id="customSearch" placeholder="<?= lang('Loans.searchLoans') ?>">
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex justify-content-end">
                    <button class="btn btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#filterPanel">
                        <i class="fas fa-filter me-1"></i> <?= lang('Loans.filters') ?>
                    </button>
                </div>
            </div>
        </div>

        <!-- Filter Panel -->
        <div class="collapse mt-3" id="filterPanel">
            <div class="row">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold"><?= lang('Loans.loanStatus') ?></label>
                    <select class="form-select form-select-sm" id="statusFilter">
                        <option value=""><?= lang('Loans.allStatuses') ?></option>
                        <option value="Active"><?= lang('Loans.active') ?></option>
                        <option value="Paid"><?= lang('Loans.paid') ?></option>
                        <option value="Defaulted"><?= lang('Loans.defaulted') ?></option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold"><?= lang('Loans.loanType') ?></label>
                    <select class="form-select form-select-sm" id="typeFilter">
                        <option value=""><?= lang('Loans.allTypes') ?></option>
                        <?php
                        $uniqueTypes = array_unique(array_column($loans, 'loan_type'));
                        foreach ($uniqueTypes as $type) : ?>
                            <option value="<?= esc($type) ?>"><?= esc($type) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button class="btn btn-sm btn-outline-secondary" onclick="clearFilters()">
                        <i class="fas fa-times me-1"></i> <?= lang('Loans.clearFilters') ?>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-borderless table-hover align-middle" id="loansTable">
            <thead class="table-light">
                <tr>
                    <th class="px-4 py-3 fw-semibold"><?= lang('Loans.employee') ?></th>
                    <th class="px-4 py-3 fw-semibold"><?= lang('Loans.loanType') ?></th>
                    <th class="px-4 py-3 fw-semibold"><?= lang('Loans.principalAmount') ?></th>
                    <th class="px-4 py-3 fw-semibold"><?= lang('Loans.monthlyPayment') ?></th>
                    <th class="px-4 py-3 fw-semibold"><?= lang('Loans.startDate') ?></th>
                    <th class="px-4 py-3 fw-semibold"><?= lang('Loans.status') ?></th>
                    <th class="px-4 py-3 fw-semibold"><?= lang('Loans.createdAt') ?></th>
                    <th class="px-4 py-3 fw-semibold"><?= lang('Loans.actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($loans)): ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted py-5"><?= lang('Loans.noLoansFound') ?></td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($loans as $loan): ?>
                        <tr>
                            <td class="px-4 py-2">
                                <strong><?= esc($loan['first_name'] . ' ' . $loan['last_name']) ?></strong>
                            </td>
                            <td class="px-4 py-2">
                                <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary rounded-pill">
                                    <?= esc($loan['loan_type']) ?>
                                </span>
                            </td>
                            <td class="px-4 py-2">
                                <strong class="text-success">$<?= number_format($loan['principal_amount'], 2) ?></strong>
                            </td>
                            <td class="px-4 py-2">
                                <strong>$<?= number_format($loan['monthly_payment'], 2) ?></strong>
                            </td>
                            <td class="px-4 py-2">
                                <?= date('M d, Y', strtotime($loan['start_date'])) ?>
                            </td>
                            <td class="px-4 py-2">
                                <?php
                                $statusBadgeClass = match ($loan['status']) {
                                    'Active' => 'bg-success bg-opacity-10 text-success border border-success',
                                    'Paid' => 'bg-info bg-opacity-10 text-info border border-info',
                                    'Defaulted' => 'bg-danger bg-opacity-10 text-danger border border-danger',
                                    default => 'bg-secondary bg-opacity-10 text-secondary border border-secondary'
                                };
                                ?>
                                <span class="badge rounded-pill <?= $statusBadgeClass ?>">
                                    <?= $loan['status'] ?>
                                </span>
                            </td>
                            <td class="px-4 py-2">
                                <?= isset($loan['created_at']) ? date('M d, Y', strtotime($loan['created_at'])) : lang('App.notAvailable') ?>
                            </td>
                            <td class="px-4 py-2">
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li>
                                            <a class="dropdown-item" href="<?= $adminLink . 'show/' . $loan['hash_id'] ?>">
                                                <i class="fas fa-eye me-2"></i><?= lang('Loans.view') ?>
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="<?= $adminLink . 'transactions/' . $loan['hash_id'] ?>">
                                                <i class="fas fa-list me-2"></i><?= lang('Loans.transactions') ?>
                                            </a>
                                        </li>
                                        <?php if (auth()->user()->can('payroll.edit')): ?>
                                            <li>
                                                <a class="dropdown-item" href="<?= $adminLink . 'edit/' . $loan['hash_id'] ?>">
                                                    <i class="fas fa-edit me-2"></i><?= lang('Loans.edit') ?>
                                                </a>
                                            </li>
                                        <?php endif ?>
                                        <?php if (auth()->user()->can('payroll.delete')): ?>
                                            <li>
                                                <hr class="dropdown-divider">
                                            </li>
                                            <li>
                                                <a class="dropdown-item text-danger" href="<?= $adminLink . 'delete/' . $loan['hash_id'] ?>"
                                                    onclick="return confirm('<?= lang('Loans.confirmDelete') ?>')">
                                                    <i class="fas fa-trash me-2"></i><?= lang('Loans.delete') ?>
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
        var table = $('#loansTable').DataTable({
            responsive: true,
            pageLength: 25,
            order: [
                [6, 'desc']
            ], // Sort by created date
            columnDefs: [{
                orderable: false,
                targets: [7] // Disable sorting on actions column
            }],
            language: {
                search: "",
                searchPlaceholder: "<?= lang('Loans.searchPlaceholder') ?>",
                lengthMenu: "<?= lang('Loans.showRecordsPerPage') ?>",
                info: "<?= lang('Loans.showingRecords') ?>",
                paginate: {
                    first: "<?= lang('Loans.first') ?>",
                    last: "<?= lang('Loans.last') ?>",
                    next: "<?= lang('Loans.next') ?>",
                    previous: "<?= lang('Loans.previous') ?>"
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
            if (status) {
                table.column(5).search(status).draw();
            } else {
                table.column(5).search('').draw();
            }
        });

        // Type filter
        $('#typeFilter').on('change', function() {
            var type = this.value;
            if (type) {
                table.column(1).search(type).draw();
            } else {
                table.column(1).search('').draw();
            }
        });

        // Clear filters function
        window.clearFilters = function() {
            $('#customSearch').val('');
            $('#statusFilter').val('');
            $('#typeFilter').val('');
            table.search('').columns().search('').draw();

            // Close filter panel
            var filterPanel = new bootstrap.Collapse(document.getElementById('filterPanel'));
            filterPanel.hide();
        };

        // Hide default DataTable search
        $('.dataTables_filter').hide();
    });
</script>

<?php $this->endSection() ?>