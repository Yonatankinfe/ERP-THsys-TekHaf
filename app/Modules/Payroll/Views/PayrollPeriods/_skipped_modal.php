<div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 shadow-sm">
        <div class="modal-header border-0 pb-0 px-4 pt-4 align-items-start">
            <div>
                <h5 class="modal-title d-flex align-items-center">
                    <span class="rounded-circle bg-warning bg-opacity-10 d-inline-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                        <i data-lucide="alert-triangle" class="text-warning" style="width: 18px; height: 18px;"></i>
                    </span>
                    <span>Skipped employees</span>
                </h5>
            </div>
            <button type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" aria-label="Close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body px-4 py-3">
            <?php if (empty($skipped)): ?>
                <div class="alert alert-info border-0 rounded-3">
                    <i data-lucide="info" class="me-2" style="width: 18px; height: 18px;"></i>
                    No employees were skipped during generation for this month.
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="border-0 rounded-start-3 text-muted fw-semibold">Employee Name</th>
                                <th class="border-0 text-muted fw-semibold">Reason Skipped</th>
                                <th class="border-0 rounded-end-3 text-muted fw-semibold">Date Skipped</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($skipped as $log): ?>
                                <tr>
                                    <td class="border-bottom-0 py-3">
                                        <a href="<?= site_url(ADMIN_AREA . '/hr/employees/show/' . esc($log->employee_hash_id)) ?>" class="fw-medium text-primary text-decoration-none d-inline-flex align-items-center" target="_blank" title="View Employee Profile">
                                            <?= esc($log->first_name . ' ' . $log->last_name) ?>
                                            <i data-lucide="external-link" class="ms-1" style="width: 14px; height: 14px;"></i>
                                        </a>
                                    </td>
                                    <td class="border-bottom-0 py-3">
                                        <span class="badge bg-warning text-dark bg-opacity-25 rounded-pill px-3 py-2 fw-medium border border-warning border-opacity-50">
                                            <?= esc($log->reason) ?>
                                        </span>
                                    </td>
                                    <td class="border-bottom-0 py-3 text-muted">
                                        <?= date('M d, Y H:i', strtotime((string)$log->created_at)) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <div class="modal-footer border-0 pt-0 px-4 pb-4">
            <button type="button" class="btn btn-light rounded-pill px-4 fw-medium" data-bs-dismiss="modal">Close</button>
        </div>
    </div>
</div>
