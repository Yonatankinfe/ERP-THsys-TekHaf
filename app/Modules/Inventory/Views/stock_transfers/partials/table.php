<?php
/**
 * @var list<\App\Modules\Inventory\Entities\StockTransferEntity> $transfers
 * @var int $total
 * @var int $perPage
 * @var int $currentPage
 * @var int $totalPages
 * @var string $search
 * @var string|null $status
 * @var string $adminLink
 */
?>
<div class="table-responsive">
    <table id="transfers-table" class="table table-hover align-middle mb-0">
        <thead class="table-light border-bottom">
            <tr>
                <th scope="col" class="text-start py-3" style="width: 14%;">Transfer #</th>
                <th scope="col" class="text-start py-3" style="width: 11%;">Date</th>
                <th scope="col" class="text-start py-3" style="width: 25%;">Route</th>
                <th scope="col" class="text-start py-3" style="width: 15%;">Users</th>
                <th scope="col" class="text-end py-3" style="width: 12%;">Quantities</th>
                <th scope="col" class="text-center py-3" style="width: 11%;">Status</th>
                <th scope="col" class="text-end py-3" style="width: 12%;">Actions</th>
            </tr>
        </thead>
        <tbody id="transfers-table-body">
            <?php if (! empty($transfers)): ?>
                <?php foreach ($transfers as $transfer): ?>
                    <?= view('App\Modules\Inventory\Views\stock_transfers\partials\table_row', [
                        'transfer'  => $transfer,
                        'adminLink' => $adminLink,
                    ]) ?>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <div class="py-4">
                            <i class="fas fa-truck-moving fa-3x text-secondary mb-3 opacity-50"></i>
                            <h5 class="fw-normal">No Stock Transfers Found</h5>
                            <p class="small text-muted mb-3">
                                <?= $search !== '' || ! empty($status) ? 'No records match the selected filter criteria.' : 'No stock transfers have been initiated yet.' ?>
                            </p>
                            <a href="<?= $adminLink . 'create' ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                                <i class="fas fa-plus me-1"></i> Create Transfer Requisition
                            </a>
                        </div>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Pagination & Summary Footer -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-center p-3 border-top bg-light">
    <div class="small text-muted mb-2 mb-md-0">
        Showing <strong><?= count($transfers) ?></strong> of <strong><?= $total ?></strong> total vouchers
    </div>

    <?php if ($totalPages > 1): ?>
        <nav aria-label="Stock transfers pagination">
            <ul class="pagination pagination-sm mb-0">
                <!-- Previous Page -->
                <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                    <button
                        class="page-link"
                        hx-get="<?= $adminLink ?>?page=<?= max(1, $currentPage - 1) ?>&search=<?= urlencode($search) ?>&status=<?= urlencode((string)$status) ?>&target=table"
                        hx-target="#transfers-table-container"
                        hx-swap="innerHTML"
                        aria-label="Previous"
                    >
                        <i class="fas fa-chevron-left"></i>
                    </button>
                </li>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <?php if ($i === 1 || $i === $totalPages || abs($i - $currentPage) <= 2): ?>
                        <li class="page-item <?= $i === $currentPage ? 'active' : '' ?>">
                            <button
                                class="page-link"
                                hx-get="<?= $adminLink ?>?page=<?= $i ?>&search=<?= urlencode($search) ?>&status=<?= urlencode((string)$status) ?>&target=table"
                                hx-target="#transfers-table-container"
                                hx-swap="innerHTML"
                            >
                                <?= $i ?>
                            </button>
                        </li>
                    <?php elseif ($i === 2 || $i === $totalPages - 1): ?>
                        <li class="page-item disabled"><span class="page-link">…</span></li>
                    <?php endif; ?>
                <?php endfor; ?>

                <!-- Next Page -->
                <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                    <button
                        class="page-link"
                        hx-get="<?= $adminLink ?>?page=<?= min($totalPages, $currentPage + 1) ?>&search=<?= urlencode($search) ?>&status=<?= urlencode((string)$status) ?>&target=table"
                        hx-target="#transfers-table-container"
                        hx-swap="innerHTML"
                        aria-label="Next"
                    >
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </li>
            </ul>
        </nav>
    <?php endif; ?>
</div>
