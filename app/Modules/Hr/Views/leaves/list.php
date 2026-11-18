<?php
$leaveConstantsClass = \App\Modules\Hr\Constants\LeaveConstants::class;
$leaveConstant = static function (string $name) use ($leaveConstantsClass) {
    return constant($leaveConstantsClass . '::' . $name);
};
$leaveViewConstantsClass = \App\Modules\Hr\Constants\LeaveViewConstants::class;
$leaveViewConstant = static function (string $name) use ($leaveViewConstantsClass) {
    return constant($leaveViewConstantsClass . '::' . $name);
};
$leaveViewMethod = static function (string $name) use ($leaveViewConstantsClass) {
    return call_user_func([$leaveViewConstantsClass, $name]);
};
$this->extend('master');
?>
<?php $this->section('styles') ?>
<style><?= file_get_contents(APPPATH . 'Modules/Hr/Views/assets/leave-list.css') ?></style>
<?php $this->endSection() ?>
<?php $this->section('main') ?>
<div class="lv-list-page">
    <x-page-head>
        <div class="erp-page-head lv-page-header mb-0">
            <div class="erp-page-head__main">
                <h2 class="erp-page-head__title mb-0"><?= lang('Hr.leaveTitle') ?></h2>

            </div>
            <div class="erp-page-head__actions lv-page-actions">
                <button type="button" class="erp-btn erp-btn--primary"
                    hx-get="<?= url_to('leave-requestLeave', $employee->hash_id) ?>"
                    hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                    _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                    <?= lang('Hr.applicationForm') ?>
                </button>

                <?php if (auth()->user()->inGroup($leaveConstant('GROUP_SUPERADMIN')) ||
                          auth()->user()->inGroup($leaveConstant('GROUP_ADMIN')) ||
                          auth()->user()->inGroup($leaveConstant('GROUP_CEO')) ||
                          auth()->user()->inGroup($leaveConstant('GROUP_HR_MANAGER')) ||
                          auth()->user()->inGroup($leaveConstant('GROUP_GENERAL_MANAGER')) ||
                          auth()->user()->inGroup($leaveConstant('GROUP_HR_OFFICER'))): ?>
                    <a href="<?= $adminLink . 'addLeaveBalance/' ?>" class="erp-btn erp-btn--ghost"><?= lang('Hr.manageBalance') ?></a>
                    <a href="<?= $adminLink . 'show/' ?>" class="erp-btn erp-btn--ghost"><?= lang('Hr.overview') ?></a>
                    <a href="<?= $adminLink . 'requestLeaveBalance' ?>" class="erp-btn erp-btn--ghost"><?= lang('Hr.renewal') ?></a>
                <?php elseif (auth()->user()->can($leaveConstant('PERMISSION_ALL_ACCESS'))): ?>
                    <a href="<?= $adminLink . 'show/' ?>" class="erp-btn erp-btn--ghost"><?= lang('Hr.overview') ?></a>
                <?php endif; ?>
            </div>
        </div>
    </x-page-head>

<?php
    if (empty($leaveBalance) || empty($leaveBalance->current_balance)) {
        $currentBalance = 'N/B';
    } else {
        $currentBalance = $leaveBalance->current_balance;
    }
?>

<section class="row g-2 lv-metrics" aria-label="<?= esc(lang('Hr.leaveTitle')) ?>">
    <!-- Annual Leave Balance Card -->
    <div class="col-12 col-md-4">
        <article class="erp-kpi lv-metric">
            <div class="erp-kpi__label"><?= lang('Hr.annualLeaveBalance') ?></div>
            <div class="erp-kpi__value"><?= esc($currentBalance) ?></div>
        </article>
    </div>

    <!-- Total Leave Requested This Year Card -->
    <div class="col-12 col-md-4">
        <article class="erp-kpi lv-metric">
            <div class="erp-kpi__label"><?= lang('Hr.totalRequested') ?></div>
            <div class="erp-kpi__value"><?= number_format((int) $totalRequest) ?></div>
        </article>
    </div>

    <!-- Pending Requests Card -->
    <div class="col-12 col-md-4">
        <article class="erp-kpi lv-metric">
            <div class="erp-kpi__label"><?= lang('Hr.pendingRequests') ?></div>
            <div class="erp-kpi__value"><?= number_format((int) $totalPendingRequest) ?></div>
        </article>
    </div>
</section>

<section class="erp-card lv-plan-card mb-3">
    <div class="lv-plan-copy">
        <h3><?= lang('Hr.viewYearlyPlan') ?></h3>
        <p><?= lang('Hr.viewAllRequests') ?></p>
    </div>
    <?php if ($leavePlan && $leaveType->renewed_date != date('m')): ?>
        <button type="button" class="erp-btn erp-btn--primary"
            hx-get="<?= $adminLink . 'showPlan/' . $employee->hash_id ?>"
            hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
            <?= lang('Hr.view') ?>
        </button>
    <?php elseif ($employee->supervisor == 'Yes' && $leaveType->renewed_date == date('m')): ?>
        <button type="button" class="erp-btn erp-btn--primary"
            hx-get="<?= $adminLink . 'createPlan/' . $employee->hash_id ?>"
            hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
            _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
            <?= lang('Hr.createPlan') ?>
        </button>
    <?php else: ?>
        <span class="lv-plan-empty"><?= lang('Hr.noYearlyLeavePlanAvailable') ?></span>
    <?php endif; ?>
</section>

<!-- Tabs sit above the card, matching the Tire Master form navigation. -->
<ul class="nav nav-underline lv-list-tabs" id="myTab" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="requests-tab"
                data-bs-toggle="tab" data-bs-target="#requests-tab-pane"
                type="button" role="tab" aria-controls="requests-tab-pane" aria-selected="true">
            <?= lang('Hr.requests') ?>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="balance-tab"
                data-bs-toggle="tab" data-bs-target="#balance-tab-pane"
                type="button" role="tab" aria-controls="balance-tab-pane" aria-selected="false">
            <?= lang('Hr.myBalance') ?>
        </button>
    </li>
</ul>

<section class="erp-card lv-list-surface">
    <!-- Tab Panes -->
    <div class="tab-content" id="myTabContent">

        <!-- Balance Tab -->
        <div class="tab-pane fade" id="balance-tab-pane" role="tabpanel" aria-labelledby="balance-tab" tabindex="0">
            <div class="card-body p-4">
                <?php if (!empty($Allleavebalance)): ?>
                    <ul class="list-group list-group-flush">
                        <?php
                        for ($i = 0; $i < count($Allleavebalance); $i++):
                            $transaction      = $Allleavebalance[$i];
                            $previousBalance  = isset($Allleavebalance[$i + 1]) ? $Allleavebalance[$i + 1]->current_balance : 0;
                            $change           = $transaction->current_balance - $previousBalance;
                            $transactionData  = json_decode($transaction->data);
                            $isCredit         = $change > 0;
                            $reason           = $isCredit ? 'Added' : 'Subtracted';
                            $color            = $isCredit ? 'text-success' : 'text-warning';
                            $sign             = $isCredit ? '+' : '';
                        ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                                <div class="d-flex align-items-center">
                                    <div>
                                        <p class="fw-bold mb-0"><?= esc($reason) ?></p>
                                        <small class="text-muted"><?= esc(date('F d, Y', strtotime($transaction->created_at))) ?></small>
                                    </div>
                                </div>
                                <span class="fw-bold fs-5 <?= $color ?>">
                                    <?= $sign . esc(number_format($change, 1)) ?>
                                </span>
                            </li>
                        <?php endfor; ?>
                    </ul>
                <?php else: ?>
                    <div class="text-center p-3">
                        <h5 class="mt-3"><?= lang('Hr.noHistoryYet') ?></h5>
                        <p class="text-muted">When you take leave or earn new days, your transaction history will appear here.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>


        <!-- Leave Requests Tab -->
        <div class="tab-pane fade show active" id="requests-tab-pane" role="tabpanel" aria-labelledby="requests-tab" tabindex="0">
            <div class="lv-list-surface-head">
                <span class="lv-list-count"><strong id="leave-request-count">—</strong> <?= lang('Hr.matchingRequests') ?></span>
            </div>

            <div class="lv-toolbar" x-data="{ open: false }">
                <div class="lv-toolbar-controls">
                <label class="lv-search" for="search-filter">
                    <i class="fas fa-search" aria-hidden="true"></i>
                    <input type="search" id="search-filter" placeholder="<?= esc(lang('Hr.searchLeaveRequests')) ?>" autocomplete="off">
                </label>
                    <button id="filter-toggle-button" class="erp-btn erp-btn--ghost lv-filter-toggle" type="button"
                        @click="open = !open" :aria-expanded="open" aria-controls="filter-panel">
                        <i class="fas fa-sliders-h" aria-hidden="true"></i><span><?= lang('Hr.filters') ?></span>
                    </button>
                </div>
                <div id="filter-panel" class="lv-filter-panel" x-show="open" x-cloak>
                    <div class="card lv-filter-card">
                        <div class="card-body p-3 p-md-4">
                            <h5 class="card-title"><?= lang('Hr.filterOptions') ?></h5>
                            <div class="lv-filter-grid">
                                <label class="lv-filter-field" for="start-date-filter">
                                    <span class="erp-field__label"><?= lang('Hr.leaveStartDate') ?></span>
                                    <input type="text" id="start-date-filter" class="form-control lv-date-filter" placeholder="YYYY-MM-DD" autocomplete="off">
                                </label>
                                <label class="lv-filter-field" for="end-date-filter">
                                    <span class="erp-field__label"><?= lang('Hr.leaveEndDate') ?></span>
                                    <input type="text" id="end-date-filter" class="form-control lv-date-filter" placeholder="YYYY-MM-DD" autocomplete="off">
                                </label>
                                <label class="lv-filter-field" for="requested-date-filter">
                                    <span class="erp-field__label"><?= lang('Hr.requestedDate') ?></span>
                                    <input type="text" id="requested-date-filter" class="form-control lv-date-filter" placeholder="YYYY-MM-DD" autocomplete="off">
                                </label>
                                <label class="lv-filter-field" for="leave-type-filter">
                                    <span class="erp-field__label"><?= lang('Hr.leaveType') ?></span>
                                    <select id="leave-type-filter" class="form-select">
                                        <option value=""><?= lang('Hr.allLeaveTypes') ?></option>
                                        <?php foreach (($leaveTypes ?? []) as $type): ?>
                                            <option value="<?= (int) $type->id ?>"><?= esc($type->name) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </label>
                                <label class="lv-filter-field" for="status-filter">
                                    <span class="erp-field__label"><?= lang('Hr.approvalStatus') ?></span>
                                    <select id="status-filter" class="form-select">
                                        <option value=""><?= lang('Hr.anyStatus') ?></option>
                                        <option value="draft"><?= lang('Hr.draft') ?></option>
                                        <option value="<?= esc($leaveConstant('STATUS_PENDING')) ?>"><?= lang('Hr.pending') ?></option>
                                        <option value="<?= esc($leaveConstant('STATUS_APPROVED')) ?>"><?= lang('Hr.approved') ?></option>
                                        <option value="<?= esc($leaveConstant('STATUS_REJECTED')) ?>"><?= lang('Hr.rejected') ?></option>
                                    </select>
                                </label>
                            </div>
                            <div class="lv-filter-actions">
                                <button id="clear-filters-button" class="btn btn-light rounded-pill" type="button"><?= lang('Hr.clearFilters') ?></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lv-table-wrap is-loading" id="leave-table-wrap" aria-busy="true">
                <div class="lv-table-skeleton" role="status" aria-live="polite" aria-label="<?= esc(lang('Hr.loading')) ?>">
                    <div class="lv-skeleton-table-head">
                        <span class="lv-skeleton lv-skeleton-label"></span><span class="lv-skeleton lv-skeleton-label"></span>
                        <span class="lv-skeleton lv-skeleton-label"></span><span class="lv-skeleton lv-skeleton-label"></span>
                        <span class="lv-skeleton lv-skeleton-label"></span><span class="lv-skeleton lv-skeleton-label"></span>
                        <span class="lv-skeleton lv-skeleton-label"></span><span class="lv-skeleton lv-skeleton-label"></span>
                    </div>
                    <?php for ($skeletonRow = 0; $skeletonRow < 5; $skeletonRow++): ?>
                        <div class="lv-skeleton-row">
                            <div class="lv-skeleton-employee">
                                <span class="lv-skeleton lv-skeleton-cell is-employee"></span>
                                <span class="lv-skeleton lv-skeleton-cell is-employee-sub"></span>
                            </div>
                            <span class="lv-skeleton lv-skeleton-cell"></span>
                            <span class="lv-skeleton lv-skeleton-cell"></span>
                            <span class="lv-skeleton lv-skeleton-cell is-period"></span>
                            <span class="lv-skeleton lv-skeleton-cell"></span>
                            <span class="lv-skeleton lv-skeleton-cell is-short"></span>
                            <span class="lv-skeleton lv-skeleton-pill"></span>
                            <span class="lv-skeleton lv-skeleton-action"></span>
                        </div>
                    <?php endfor; ?>
                </div>
                <table class="table align-middle erp-table lv-table" id="leaves-table">
                    <thead>
                        <tr>
                            <th><?= lang('Hr.name') ?></th>
                            <th><?= lang('Hr.type') ?></th>
                            <th><?= lang('Hr.requestedAt') ?></th>
                            <th><?= lang('Hr.leavePeriod') ?></th>
                            <th><?= lang('Hr.returningDate') ?></th>
                            <th><?= lang('Hr.totalDaysNeeded') ?></th>
                            <th><?= lang('Hr.status') ?></th>
                            <th class="text-end"><?= lang('Hr.actions') ?></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div><!-- /Leave Requests Tab -->

    </div><!-- /tab-content -->
</section>
</div>

<div class="modal fade" id="leave-quickview-modal" tabindex="-1" aria-labelledby="leaveQuickViewTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-fullscreen-sm-down lv-modal-matched-height">
        <div class="modal-content" id="leave-quickview-modal-content"></div>
    </div>
</div>
<div id="leave-modal-response" class="d-none" aria-hidden="true"></div>


<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
    const leaveListLabels = <?= json_encode(
        $leaveViewMethod('listLabels'),
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;
    const leaveStatusCodes = <?= json_encode(
        $leaveViewMethod('statusCodes'),
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;
    const defaultLeaveStatus = <?= json_encode(
        $leaveViewConstant('DEFAULT_STATUS'),
        JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
    ) ?>;

    const escapeLeaveHtml = (value) => String(value ?? '').replace(/[&<>"']/g, (char) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
    }[char]));
    const displayLeaveValue = (value) => {
        const text = String(value ?? '').trim();
        return escapeLeaveHtml(text || leaveListLabels.notAvailable);
    };

    const renderLeaveName = (row) => {
        const name = escapeLeaveHtml(row.employeeName || leaveListLabels.notAvailable);
        const phone = row.phone ? `<span class="lv-cell-sub">${escapeLeaveHtml(row.phone)}</span>` : '';
        return `<a class="lv-employee-link" href="${escapeLeaveHtml(row.urls.show)}">${name}</a>${phone}`;
    };

    const renderLeavePeriod = (row) => {
        const start = String(row.startDate || '').trim();
        const end = String(row.endDate || '').trim();
        if (!start && !end) return escapeLeaveHtml(leaveListLabels.notAvailable);
        if (!start || !end) return escapeLeaveHtml(start || end);
        return `<span class="lv-period">${escapeLeaveHtml(start)} <span aria-hidden="true">→</span> ${escapeLeaveHtml(end)}</span>`;
    };

    const renderLeaveStatus = (row) => {
        const status = String(row.status || defaultLeaveStatus).toLowerCase();
        const label = leaveListLabels[status] || status.charAt(0).toUpperCase() + status.slice(1);
        const badgeStatus = leaveStatusCodes.includes(status) ? status : defaultLeaveStatus;
        return `<span class="status-badge ${badgeStatus} lv-status-badge">${escapeLeaveHtml(label)}</span>`;
    };

    const renderLeaveActions = (row) => {
        const modalAction = (label, url, isDanger = false) => `<button class="dropdown-item${isDanger ? ' text-danger' : ''}" type="button" data-leave-modal-url="${escapeLeaveHtml(url)}">${escapeLeaveHtml(label)}</button>`;
        const quickViewAction = `<button class="dropdown-item lv-quick-view-btn" type="button" data-leave-quickview-url="${escapeLeaveHtml(row.urls.quickView)}">${escapeLeaveHtml(leaveListLabels.quickView)}</button>`;
        const items = [
            quickViewAction,
            `<a class="dropdown-item" href="${escapeLeaveHtml(row.urls.show)}">${escapeLeaveHtml(leaveListLabels.showRequest)}</a>`,
        ];

        if (row.canEditDraft) {
            items.push(modalAction(leaveListLabels.request, row.urls.request));
            items.push(modalAction(leaveListLabels.edit, row.urls.edit));
        }
        if (row.canApproveReject) {
            items.push(modalAction(leaveListLabels.approve, row.urls.approve));
            if (row.canBackToDraft) items.push(modalAction(leaveListLabels.backToDraft, row.urls.backToDraft));
            items.push(modalAction(leaveListLabels.reject, row.urls.reject, true));
        }

        const accessibleName = `${leaveListLabels.moreActions}: ${row.employeeName || ''}`;
        const separators = '<li><hr class="dropdown-divider mx-2 my-1"></li>';
        const menuItems = items.map((item) => `<li>${item}</li>`).join(separators);
        return `<div class="dropdown"><button type="button" class="btn btn-default btn-sm dropdown-toggle btn-3-dots" data-bs-toggle="dropdown" data-bs-strategy="fixed" data-bs-boundary="viewport" aria-expanded="false" aria-haspopup="true" title="${escapeLeaveHtml(leaveListLabels.moreActions)}" aria-label="${escapeLeaveHtml(accessibleName)}"></button><ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">${menuItems}</ul></div>`;
    };

    $(document).ready(function() {
        const leavesTableElement = $('#leaves-table');
        const leaveTableWrap = document.getElementById('leave-table-wrap');
        const setLeaveTableLoading = (loading) => {
            leaveTableWrap?.classList.toggle('is-loading', loading);
            leaveTableWrap?.setAttribute('aria-busy', loading ? 'true' : 'false');
        };
        setLeaveTableLoading(true);
        leavesTableElement
            .on('preXhr.dt', () => setLeaveTableLoading(true))
            .on('draw.dt', () => setLeaveTableLoading(false))
            .on('error.dt', () => setLeaveTableLoading(false));

        const leavesTable = leavesTableElement.DataTable({
            processing: false,
            serverSide: false,
            searching: false,
            "dom": 'lrtip',
            "responsive": false,
            "autoWidth": false,
            "pageLength": 10,
            ajax: {
                url: '<?= $adminLink ?>get-leave-requests-data',
                dataSrc: function(response) {
                    const rows = Array.isArray(response.data) ? response.data : [];
                    $('#leave-request-count').text(rows.length.toLocaleString());
                    return rows;
                },
                data: function(request) {
                    request.search = $('#search-filter').val() || '';
                    request.status = $('#status-filter').val() || '';
                    request.leave_type = $('#leave-type-filter').val() || '';
                    request.start_date = $('#start-date-filter').val() || '';
                    request.end_date = $('#end-date-filter').val() || '';
                    request.requested_date = $('#requested-date-filter').val() || '';
                },
            },
            columns: [
                { data: null, render: (_value, _type, row) => renderLeaveName(row), createdCell: (td) => td.dataset.label = leaveListLabels.employee },
                { data: 'leaveType', render: (value) => displayLeaveValue(value), createdCell: (td) => td.dataset.label = leaveListLabels.type },
                { data: 'requestedAt', render: (value) => displayLeaveValue(value), createdCell: (td) => td.dataset.label = leaveListLabels.requested },
                { data: null, render: (_value, _type, row) => renderLeavePeriod(row), createdCell: (td) => td.dataset.label = leaveListLabels.period },
                { data: 'returnDate', render: (value) => displayLeaveValue(value), createdCell: (td) => td.dataset.label = leaveListLabels.returnDate },
                { data: 'daysNeeded', render: (value) => displayLeaveValue(value), createdCell: (td) => td.dataset.label = leaveListLabels.days },
                { data: null, render: (_value, _type, row) => renderLeaveStatus(row), createdCell: (td) => td.dataset.label = leaveListLabels.status },
                { data: null, render: (_value, _type, row) => renderLeaveActions(row), createdCell: (td) => { td.dataset.label = leaveListLabels.actions; td.classList.add('text-end'); } },
            ],
            "columnDefs": [{
                "orderable": false,
                "searchable": false,
                "targets": [7]
            }],
            order: [[2, 'desc']],
            drawCallback: function() {
                const tableBody = this.api().table().body();
                if (window.htmx) htmx.process(tableBody);
                if (window._hyperscript?.processNode) window._hyperscript.processNode(tableBody);
            },
        });

        const quickViewModal = document.getElementById('leave-quickview-modal');
        const responseContainer = document.getElementById('leave-modal-response');
        const initialQuickViewDialog = quickViewModal?.querySelector('.modal-dialog')?.cloneNode(true);
        let leaveModalRequestMode = null;
        let pendingActionModalContent = null;
        let actionModalReady = false;

        const actionContainer = document.getElementById('modals-container');
        const transitionLoaderMarkup = `<div id="leave-transition-backdrop" class="modal-backdrop fade" style="display:none;"></div>
            <div id="leave-transition-modal" class="modal fade" style="display:none;" tabindex="-1" aria-modal="true" role="dialog">
                <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header border-0 pb-0">
                            <h5 class="modal-title fw-semibold">${escapeLeaveHtml(leaveListLabels.loading)}</h5>
                            <button type="button" class="btn-close" aria-label="Close" onclick="cancelLeaveActionModalLoading()"></button>
                        </div>
                        <div class="modal-body">
                            <div class="lv-modal-transition-loader" role="status" aria-live="polite">
                                <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>
                                <span class="lv-modal-transition-message">${escapeLeaveHtml(leaveListLabels.loading)}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>`;

        const showActionContainerModal = (container) => {
            if (!container) return;
            if (window.htmx) window.htmx.process(container);
            if (window._hyperscript?.processNode) window._hyperscript.processNode(container);
            if (window.lucide?.createIcons) window.lucide.createIcons();

            const modal = container.querySelector('#modal, #leave-transition-modal');
            const backdrop = container.querySelector('#modal-backdrop, #leave-transition-backdrop');
            if (!modal) return;

            document.body.classList.add('modal-open');
            document.body.style.overflow = 'hidden';
            document.body.style.paddingRight = '15px';

            requestAnimationFrame(() => {
                modal.style.display = 'block';
                modal.classList.add('show');
                if (backdrop) {
                    backdrop.style.display = 'block';
                    backdrop.classList.add('show');
                }
            });
        };

        const showPendingActionModal = () => {
            if (leaveModalRequestMode !== 'action' || !actionModalReady || !pendingActionModalContent || !actionContainer) return;
            actionContainer.replaceChildren(pendingActionModalContent);
            pendingActionModalContent = null;
            leaveModalRequestMode = null;
            showActionContainerModal(actionContainer);
        };

        window.cancelLeaveActionModalLoading = function() {
            leaveModalRequestMode = null;
            pendingActionModalContent = null;
            actionModalReady = false;
            if (responseContainer && window.htmx) window.htmx.trigger(responseContainer, 'htmx:abort');
            if (typeof window.closeModal === 'function') window.closeModal();
        };

        window.openLeaveModalFromQuickView = function(url) {
            if (!url || !window.htmx) return;

            const modalApi = window.bootstrap?.Modal;
            if (quickViewModal && quickViewModal.classList.contains('show') && modalApi && actionContainer) {
                leaveModalRequestMode = 'action';
                pendingActionModalContent = null;
                actionModalReady = false;
                actionContainer.innerHTML = transitionLoaderMarkup;

                quickViewModal.addEventListener('hidden.bs.modal', () => {
                    actionModalReady = true;
                    showActionContainerModal(actionContainer);
                    showPendingActionModal();
                }, { once: true });

                window.htmx.ajax('GET', url, {
                    target: '#leave-modal-response',
                    swap: 'innerHTML',
                });
                modalApi.getOrCreateInstance(quickViewModal).hide();
                return;
            }

            window.htmx.ajax('GET', url, {
                target: '#modals-container',
                swap: 'innerHTML',
            });
        };

        $(document).on('click', '.lv-quick-view-btn', function(event) {
            event.preventDefault();
            event.stopPropagation();

            const url = this.getAttribute('data-leave-quickview-url');
            if (!url || !window.htmx) return;

            leaveModalRequestMode = 'quick-view';
            window.htmx.ajax('GET', url, {
                target: '#leave-modal-response',
                swap: 'innerHTML',
            });
        });

        document.body.addEventListener('click', (event) => {
            const clickTarget = event.target instanceof Element ? event.target : null;
            const trigger = clickTarget?.closest('[data-leave-modal-url]');
            if (!trigger) return;

            event.preventDefault();
            const url = trigger.getAttribute('data-leave-modal-url');
            if (!url || !window.htmx) return;

            window.openLeaveModalFromQuickView(url);
        });

        document.body.addEventListener('htmx:afterSwap', (event) => {
            const target = event.detail?.target || event.target;
            if (target?.id === 'leave-modal-response') {
                if (!leaveModalRequestMode || !quickViewModal || !responseContainer) {
                    responseContainer?.replaceChildren();
                    return;
                }

                if (leaveModalRequestMode === 'action') {
                    pendingActionModalContent = document.createDocumentFragment();
                    while (responseContainer.firstChild) {
                        pendingActionModalContent.appendChild(responseContainer.firstChild);
                    }
                    showPendingActionModal();
                    return;
                }

                const incomingModal = responseContainer.querySelector('#modal');
                const incomingDialog = incomingModal?.querySelector('.modal-dialog');
                const currentDialog = quickViewModal.querySelector('.modal-dialog');

                if (incomingDialog && currentDialog) {
                    incomingDialog.classList.add('lv-modal-matched-height');
                    currentDialog.replaceWith(incomingDialog);
                    const labelledBy = incomingModal.getAttribute('aria-labelledby');
                    if (labelledBy) quickViewModal.setAttribute('aria-labelledby', labelledBy);
                } else {
                    const content = quickViewModal.querySelector('.modal-content');
                    if (content) content.innerHTML = responseContainer.innerHTML;
                }

                responseContainer.replaceChildren();
                leaveModalRequestMode = null;
                if (window.htmx) window.htmx.process(quickViewModal);
                if (window._hyperscript?.processNode) window._hyperscript.processNode(quickViewModal);
                if (window.lucide?.createIcons) window.lucide.createIcons();

                const modalApi = window.bootstrap?.Modal;
                if (modalApi && quickViewModal) modalApi.getOrCreateInstance(quickViewModal).show();
                return;
            }

            if (target?.id === 'modals-container') showActionContainerModal(target);
        });

        ['htmx:responseError', 'htmx:sendError', 'htmx:timeout'].forEach((eventName) => {
            document.body.addEventListener(eventName, (event) => {
                const target = event.detail?.target;
                if (target?.id === 'leave-modal-response') {
                    responseContainer?.replaceChildren();
                    if (leaveModalRequestMode === 'action') {
                        leaveModalRequestMode = null;
                        pendingActionModalContent = null;
                        if (actionModalReady && actionContainer) {
                            const message = actionContainer.querySelector('.lv-modal-transition-message');
                            const spinner = actionContainer.querySelector('.lv-modal-transition-loader .spinner-border');
                            if (spinner) spinner.remove();
                            if (message) message.textContent = 'Unable to load this leave action. Close this window and try again.';
                        } else if (actionContainer) {
                            actionContainer.replaceChildren();
                        }
                    } else {
                        leaveModalRequestMode = null;
                    }
                }
            });
        });

        if (quickViewModal && initialQuickViewDialog) {
            quickViewModal.addEventListener('hidden.bs.modal', () => {
                if (leaveModalRequestMode === 'quick-view') leaveModalRequestMode = null;
                const currentDialog = quickViewModal.querySelector('.modal-dialog');
                if (currentDialog) currentDialog.replaceWith(initialQuickViewDialog.cloneNode(true));
                quickViewModal.setAttribute('aria-labelledby', 'leaveQuickViewTitle');
                responseContainer?.replaceChildren();
            });
        }

        let leaveSearchTimer;
        let isClearingFilters = false;
        $('#search-filter').on('input', function() {
            window.clearTimeout(leaveSearchTimer);
            leaveSearchTimer = window.setTimeout(() => {
                if (!isClearingFilters) leavesTable.ajax.reload();
            }, 250);
        });
        $('#status-filter, #leave-type-filter').on('change', function() {
            if (!isClearingFilters) leavesTable.ajax.reload();
        });

        $('.lv-date-filter').on('change', function() {
            if (!isClearingFilters) leavesTable.ajax.reload();
        });

        if (window.flatpickr) {
            document.querySelectorAll('.lv-date-filter').forEach((input) => {
                window.flatpickr(input, { dateFormat: 'Y-m-d', allowInput: true, disableMobile: true });
            });
        }

        $('#clear-filters-button').on('click', function() {
            isClearingFilters = true;
            window.clearTimeout(leaveSearchTimer);
            $('.lv-date-filter').each(function() {
                if (this._flatpickr) this._flatpickr.clear();
                else $(this).val('');
            });
            $('#search-filter').val('');
            $('#status-filter').val('');
            $('#leave-type-filter').val('');
            isClearingFilters = false;
            leavesTable.ajax.reload();
            const panel = document.getElementById('filter-panel');
            const alpineData = panel && window.Alpine?.$data(panel);
            if (alpineData) alpineData.open = false;
        });
    });
</script>
<?php $this->endSection() ?>
