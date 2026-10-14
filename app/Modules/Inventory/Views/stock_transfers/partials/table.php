<?php
/**
 * Stock Transfers — table + pagination partial.
 * Swapped into #transfers-table-container by the toolbar's htmx filters.
 *
 * @var array  $transfers
 * @var int    $total
 * @var int    $perPage
 * @var int    $currentPage
 * @var int    $totalPages
 * @var string $search
 * @var string $status
 * @var string $adminLink
 */

// Pagination link builder — keeps the current filters in the query string.
 $pageUrl = function (int $p) use ($adminLink, $search, $status): string {
    $params = array_filter(['search' => $search, 'status' => $status]);
    $params['page'] = $p;
    return $adminLink . '?' . http_build_query($params);
};

 $from   = $total > 0 ? ($currentPage - 1) * $perPage + 1 : 0;
 $to     = min($currentPage * $perPage, $total);
 $window = 2;                                   // pages either side of current
 $start  = max(1, $currentPage - $window);
 $end    = min($totalPages, $currentPage + $window);
?>

<?php if (empty($transfers)): ?>

    <div class="st-empty">
        <i class="fas fa-truck-moving fa-2x d-block mb-3" aria-hidden="true"></i>
        <p class="mb-0">No stock transfers found.</p>
        <?php if ($search !== '' || ($status ?? '') !== ''): ?>
            <p class="mb-0 mt-1">Try clearing the search or status filter.</p>
        <?php else: ?>
            <a href="<?= $adminLink . 'create' ?>" class="st-btn st-btn--ghost mt-3">
                <i class="fas fa-plus" aria-hidden="true"></i>New Stock Transfer
            </a>
        <?php endif; ?>
    </div>

<?php else: ?>

    <div class="st-table-wrap">
        <table class="st-table">
            <thead>
                <tr>
                    <th scope="col">Transfer</th>
                    <th scope="col">Date</th>
                    <th scope="col">Route</th>
                    <th scope="col">Status</th>
                    <th scope="col">Requested By</th>
                    <th scope="col" class="text-end"><span class="visually-hidden">Actions</span></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($transfers as $transfer): ?>
                    <tr>
                        <td>
                            <a href="<?= $adminLink . 'show/' . $transfer->hash_id ?>" class="font-monospace fw-bold text-primary"><?= esc($transfer->transfer_number) ?></a>
                        </td>
                        <td><?= esc(date('Y-m-d', strtotime((string) $transfer->transfer_date))) ?></td>
                        <td>
                            <div class="st-route mb-0">
                                <span class="st-route__node" title="<?= esc($transfer->source_warehouse_name) ?>">
                                    <i class="fas fa-warehouse" aria-hidden="true"></i>
                                    <?= esc($transfer->source_warehouse_name) ?>
                                </span>
                                <i class="fas fa-arrow-right-long st-route__arrow" aria-hidden="true"></i>
                                <span class="st-route__node st-route__node--to" title="<?= esc($transfer->target_warehouse_name) ?>">
                                    <i class="fas fa-location-dot" aria-hidden="true"></i>
                                    <?= esc($transfer->target_warehouse_name) ?>
                                </span>
                            </div>
                        </td>
                        <td><?= $transfer->getStatusBadge() ?></td>
                        <td><?= esc($transfer->requester_name ?? '—') ?></td>
                    <td class="text-end">
                        <div class="dropdown">
                            <button type="button"
                                    class="btn btn-default btn-sm dropdown-toggle btn-3-dots"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false"
                                    aria-label="Actions for <?= esc($transfer->transfer_number, 'attr') ?>"></button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a href="<?= $adminLink . 'show/' . $transfer->hash_id ?>" class="dropdown-item">
                                        <i class="fas fa-eye me-2" aria-hidden="true"></i>View
                                    </a>
                                </li>
                                <?php if ($transfer->isEditable()): ?>
                                <li><hr class="dropdown-divider"></li>                                    
                                <li>
                                    <a href="<?= $adminLink . 'edit/' . $transfer->hash_id ?>" class="dropdown-item">
                                        <i class="fas fa-pencil me-2" aria-hidden="true"></i>Edit
                                    </a>
                                </li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Footer: result count + pagination (plain links — full page reload,
         so the browser URL and filters stay in sync). -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3 border-top">
        <p class="mb-0 small text-secondary">
            Showing <?= $from ?>&ndash;<?= $to ?> of <?= number_format($total) ?> transfers
        </p>

        <?php if ($totalPages > 1): ?>
            <nav aria-label="Stock transfers pagination">
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item <?= $currentPage <= 1 ? 'disabled' : '' ?>">
                        <a class="page-link" href="<?= $pageUrl(max(1, $currentPage - 1)) ?>" aria-label="Previous">
                            <i class="fas fa-chevron-left" aria-hidden="true"></i>
                        </a>
                    </li>

                    <?php if ($start > 1): ?>
                        <li class="page-item"><a class="page-link" href="<?= $pageUrl(1) ?>">1</a></li>
                        <?php if ($start > 2): ?><li class="page-item disabled"><span class="page-link">&hellip;</span></li><?php endif; ?>
                    <?php endif; ?>

                    <?php for ($p = $start; $p <= $end; $p++): ?>
                        <li class="page-item <?= $p === $currentPage ? 'active' : '' ?>">
                            <a class="page-link" href="<?= $pageUrl($p) ?>"><?= $p ?></a>
                        </li>
                    <?php endfor; ?>

                    <?php if ($end < $totalPages): ?>
                        <?php if ($end < $totalPages - 1): ?><li class="page-item disabled"><span class="page-link">&hellip;</span></li><?php endif; ?>
                        <li class="page-item"><a class="page-link" href="<?= $pageUrl($totalPages) ?>"><?= $totalPages ?></a></li>
                    <?php endif; ?>

                    <li class="page-item <?= $currentPage >= $totalPages ? 'disabled' : '' ?>">
                        <a class="page-link" href="<?= $pageUrl(min($totalPages, $currentPage + 1)) ?>" aria-label="Next">
                            <i class="fas fa-chevron-right" aria-hidden="true"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        <?php endif; ?>
    </div>

<?php endif; ?>