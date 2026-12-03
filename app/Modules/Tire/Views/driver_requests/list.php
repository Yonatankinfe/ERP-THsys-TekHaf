<?php $this->extend('master'); ?>

<?php $this->section('styles') ?>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/tire-master.css') ?></style>
<style><?= file_get_contents(APPPATH . 'Modules/Tire/Views/assets/driver-tire-requests.css') ?></style>
<?php $this->endSection() ?>

<?php $this->section('main') ?>
<?php
$filters = $filters ?? [];
$filterKeys = ['status', 'request_type', 'vehicle_id', 'date_from', 'date_to'];
$activeFilterCount = count(array_filter($filterKeys, static fn (string $key): bool => trim((string) ($filters[$key] ?? '')) !== ''));
$filterPanelOpen = $activeFilterCount > 0;
$requestUrl = url_to('tire-my-requests');
?>

<div class="tm-master tm-list-page">
    <div class="erp-page-head mt-3 mb-2">
        <div class="erp-page-head__main">
            <nav class="erp-breadcrumb" aria-label="Breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA) ?>">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="<?= site_url(ADMIN_AREA . '/tires') ?>">Tire</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Tire Requests</li>
                </ol>
            </nav>
            <h1 class="erp-page-head__title mb-0">Tire Requests</h1>
            <p class="erp-page-head__sub"><?= ! empty($isDriverPortal) ? 'Submit and track requests for inspections or tire changes for your assigned vehicle.' : 'Track tire requests from inspection through approval and completion.' ?></p>
        </div>
        <?php if (! empty($canCreateRequest) || ! empty($canViewDashboard)): ?>
            <div class="erp-page-head__actions tm-page-actions">
                <?php if (! empty($canCreateRequest)): ?><a class="btn btn-primary px-4" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/create')) ?>"><i class="fas fa-plus" aria-hidden="true"></i> Request Tire Inspection</a><?php endif; ?>
                <?php if (! empty($canViewDashboard)): ?><a class="btn btn-outline-primary px-4" href="<?= url_to('tire-dashboard') ?>"><i class="fas fa-chart-line" aria-hidden="true"></i> Dashboard</a><?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($message = session()->getFlashdata('message')): ?><div class="tm-flash" role="status"><i class="fas fa-check-circle me-2" aria-hidden="true"></i><?= esc($message) ?></div><?php endif; ?>
    <?php if ($error = session()->getFlashdata('error')): ?><div class="tm-flash error" role="alert"><i class="fas fa-exclamation-circle me-2" aria-hidden="true"></i><?= esc($error) ?></div><?php endif; ?>

    <section class="row g-3 tm-metrics" aria-label="Tire request totals">
        <?php foreach ([['Total Requests', 'total'], ['Open', 'open'], ['Approved', 'approved'], ['Completed', 'completed']] as [$label, $key]): ?>
            <div class="col-6 col-xl-3"><article class="tm-metric"><div><div class="tm-metric-label"><?= esc($label) ?></div><div class="tm-metric-value"><?= number_format((int) ($summary[$key] ?? 0)) ?></div></div></article></div>
        <?php endforeach; ?>
    </section>

    <div class="tm-results-grid">
        <section class="tm-surface" aria-labelledby="tire-request-list-title">
            <div class="tm-list-head">
                <span class="tm-list-title" id="tire-request-list-title">Tire requests</span>
                <span class="tm-list-count"><span id="tire-request-record-count"><?= number_format(count($requests)) ?></span> matching requests</span>
            </div>

            <form method="get" action="<?= esc($requestUrl) ?>" class="tm-toolbar" id="tire-request-filters">
                <div class="tm-toolbar-main">
                    <label class="tm-search" for="tr-request-search"><i class="fas fa-search" aria-hidden="true"></i><input type="search" id="tr-request-search" name="search" placeholder="Search request number or tire serial" value="<?= esc($filters['search'] ?? '') ?>" autocomplete="off" aria-label="Search tire requests"></label>
                    <button class="tm-filter-toggle" id="tire-request-filter-toggle" type="button" aria-expanded="<?= $filterPanelOpen ? 'true' : 'false' ?>" aria-controls="tire-request-filter-panel"><i class="fas fa-sliders-h" aria-hidden="true"></i><span>Filter</span><span class="tm-filter-count" id="tire-request-filter-count" aria-live="polite" <?= $activeFilterCount > 0 ? '' : 'hidden' ?>><?= $activeFilterCount ?></span></button>
                </div>
                <div class="tm-filter-panel" id="tire-request-filter-panel" <?= $filterPanelOpen ? '' : 'hidden' ?>>
                    <div class="tm-filter-panel-head"><strong>Filter tire requests</strong><span>Choose a status, request type, vehicle or date range.</span></div>
                    <div class="tm-advanced-grid tm-advanced-grid--compact">
                        <label class="tm-filter-label">Status
                            <select class="form-select" name="status" aria-label="Request status">
                                <option value="">All statuses</option>
                                <?php foreach ($statuses as $status): ?>
                                    <option value="<?= esc($status) ?>" <?= strtoupper((string) ($filters['status'] ?? '')) === $status ? 'selected' : '' ?>><?= esc(ucwords(strtolower(str_replace('_', ' ', $status)))) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <label class="tm-filter-label">Request type
                            <select class="form-select" name="request_type" aria-label="Request type">
                                <option value="">All request types</option>
                                <?php foreach ($requestTypes as $value => $label): ?>
                                    <option value="<?= esc($value) ?>" <?= strtoupper((string) ($filters['request_type'] ?? '')) === $value ? 'selected' : '' ?>><?= esc($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </label>
                        <?php if (count($vehicles) > 1): ?>
                            <label class="tm-filter-label">Vehicle
                                <select class="form-select" name="vehicle_id" id="tire-request-filter-vehicle">
                                    <option value="">All my vehicles</option>
                                    <?php foreach ($vehicles as $vehicle): ?>
                                        <option value="<?= (int) $vehicle->id ?>" <?= (string) ($filters['vehicle_id'] ?? '') === (string) $vehicle->id ? 'selected' : '' ?>><?= esc($vehicle->plate_number) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                        <?php endif; ?>
                        <label class="tm-filter-label">Date from<input class="form-control tr-request-filter-date" type="text" name="date_from" value="<?= esc($filters['date_from'] ?? '') ?>" autocomplete="off"></label>
                        <label class="tm-filter-label">Date to<input class="form-control tr-request-filter-date" type="text" name="date_to" value="<?= esc($filters['date_to'] ?? '') ?>" autocomplete="off"></label>
                    </div>
                    <div class="tm-toolbar-actions">
                        <a class="btn btn-light" href="<?= esc($requestUrl) ?>" data-tire-request-clear>Clear filters</a>
                    </div>
                </div>
            </form>

            <div id="tire-request-results">
                <div class="tm-table-skeleton" id="tire-request-table-skeleton" aria-hidden="true" hidden><?php for ($skeletonRow = 0; $skeletonRow < 6; $skeletonRow++): ?><div class="tm-skeleton-row"><?php for ($skeletonCell = 0; $skeletonCell < 7; $skeletonCell++): ?><span></span><?php endfor; ?></div><?php endfor; ?></div>
                <div id="tire-request-results-content" data-request-total="<?= count($requests) ?>" aria-live="polite">
            <?php if ($requests === []): ?>
                <div class="tm-surface-empty"><i class="fas fa-dot-circle" aria-hidden="true"></i><strong>You have no tire requests yet.</strong><div>Tell the tire team what you noticed. They will inspect the tire and update this request.</div>
                    <?php if (empty($isDriverPortal) && ! empty($canCreateRequest)): ?><a class="btn btn-primary mt-3" href="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/create')) ?>">Request Tire Inspection</a><?php endif; ?>
                </div>
            <?php else: ?>
                <div class="tm-table-wrap">
                    <table class="table align-middle tm-table" id="my-tire-requests-table" dir="ltr">
                        <thead><tr><th class="text-start">Request No</th><th>Vehicle</th><th>Tire / Request Type</th><th>Priority</th><th>Status</th><th>Last Updated</th><th class="text-end">Actions</th></tr></thead>
                        <tbody>
                        <?php foreach ($requests as $item): ?>
                            <?php
                            $status = strtoupper((string) ($item->status ?? 'DRAFT'));
                            $priority = strtoupper((string) ($item->priority ?? 'MEDIUM'));
                            $hash = rawurlencode((string) $item->hash_id);
                            $statusTone = match ($status) {
                                'PENDING', 'SUBMITTED', 'REQUESTED', 'IN_PROGRESS' => 'blue',
                                'INSPECTED', 'VERIFIED', 'PENDING_APPROVAL', 'PENDING_FINAL_APPROVAL', 'AWAITING_PROCUREMENT' => 'amber',
                                'APPROVED', 'COMPLETED' => 'green',
                                'REJECTED' => 'red',
                                default => 'gray',
                            };
                            $priorityTone = match ($priority) {
                                'EMERGENCY', 'HIGH' => 'red',
                                'MEDIUM' => 'amber',
                                'LOW' => 'blue',
                                default => 'gray',
                            };
                            $requestTypeLabel = $requestTypes[strtoupper((string) $item->request_type)] ?? ucwords(strtolower(str_replace('_', ' ', (string) $item->request_type)));
                            $requestNumber = $item->request_number ?: 'Draft';
                            $tirePositionSummary = (($item->serial_no ?? '') ?: 'New tire request') . ' · ' . (($item->position_code ?? '') ?: '—');
                            $detailUrl = site_url(ADMIN_AREA . '/tires/my-requests/' . $hash);
                            ?>
                            <tr>
                                <td class="text-start"><a href="<?= esc($detailUrl) ?>"><?= esc($requestNumber) ?></a><span class="tm-cell-sub"><?= esc($item->request_date ?? '—') ?></span></td>
                                <td><?= esc($item->plate_number ?? '—') ?><span class="tm-cell-sub"><?= esc($item->position_code ?? 'Position not recorded') ?></span><?php if (($item->vehicle_status ?? '') === 'under_maintenance'): ?><span class="tm-cell-sub"><span class="tm-status-badge amber">Under maintenance</span></span><?php endif; ?></td>
                                <td><?= esc($item->serial_no ?? '—') ?><span class="tm-cell-sub"><?= esc($requestTypeLabel) ?></span></td>
                                <td><span class="tm-status-badge <?= $priorityTone ?>"><?= esc(ucfirst(strtolower($priority))) ?></span></td>
                                <td><span class="tm-status-badge <?= $statusTone ?>"><?= esc(ucwords(strtolower(str_replace('_', ' ', \App\Modules\Tire\Constants\TireRequestStatus::label($status))))) ?></span></td>
                                <td><?= esc($item->updated_at ?? $item->created_at ?? '—') ?></td>
                                <td class="text-end text-nowrap align-middle">
                                    <div class="dropdown tr-action-menu">
                                        <button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots" data-bs-toggle="dropdown" data-bs-strategy="fixed" data-bs-boundary="viewport" data-bs-popper-config='{"strategy":"fixed"}' aria-haspopup="true" aria-expanded="false" title="Request actions" aria-label="Actions for <?= esc($requestNumber) ?>"></button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                            <li><button class="dropdown-item" type="button" hx-get="<?= esc(site_url(ADMIN_AREA . '/tires/my-requests/' . $hash . '/quick-view')) ?>" hx-target="#modals-container" hx-swap="innerHTML"><i class="fas fa-eye" aria-hidden="true"></i>Quick view</button></li>
                                            <li><hr class="dropdown-divider mx-2"></li>
                                            <li><a class="dropdown-item" href="<?= esc($detailUrl) ?>"><i class="fas fa-external-link-alt" aria-hidden="true"></i>Show</a></li>
                                            <?php if ($status === 'DRAFT' && ! empty($canCreateRequest)): ?>
                                                <li><hr class="dropdown-divider mx-2"></li>
                                                <li><a class="dropdown-item" href="<?= esc($detailUrl . '/edit') ?>"><i class="fas fa-pen" aria-hidden="true"></i> Edit draft</a></li>
                                                <li><hr class="dropdown-divider mx-2"></li>
                                                <li><button class="dropdown-item" type="button" data-bs-toggle="modal" data-bs-target="#submit-tire-request-modal" data-submit-request-url="<?= esc($detailUrl . '/submit') ?>" data-submit-request-number="<?= esc($requestNumber) ?>" data-submit-vehicle="<?= esc(($item->plate_number ?? '') ?: 'Vehicle not recorded') ?>" data-submit-tire-position="<?= esc($tirePositionSummary) ?>" data-submit-priority="<?= esc(ucfirst(strtolower($priority))) ?>"><i class="fas fa-paper-plane" aria-hidden="true"></i> Submit request</button></li>
                                                <li><hr class="dropdown-divider mx-2"></li>
                                                <li><form method="post" action="<?= esc($detailUrl . '/delete') ?>" onsubmit="return confirm('Delete this draft? It will no longer appear in your requests.')"><?= csrf_field() ?><button class="dropdown-item text-danger" type="submit"><i class="fas fa-trash-alt" aria-hidden="true"></i> Delete draft</button></form></li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
                </div>
            </div>
        </section>
    </div>
</div>

<?php if (! empty($canCreateRequest)): ?>
<?= view('App\\Modules\\Tire\\Views\\driver_requests\\_submit_request_modal') ?>
<?php include __DIR__ . '/_list_scripts.php'; ?>
<?php endif ?>

<?php include __DIR__ . '/_list_scripts_2.php'; ?>
<?php include __DIR__ . '/_list_scripts_3.php'; ?>
<div id="modals-container"></div>
<?php $this->endSection() ?>
