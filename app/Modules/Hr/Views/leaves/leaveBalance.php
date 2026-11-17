<?php $this->extend('master') ?>
<?php $this->section('styles') ?>
<style>
<?= file_get_contents(APPPATH . 'Modules/Hr/Views/assets/leave-list.css') ?>
<?= file_get_contents(APPPATH . 'Modules/Hr/Views/assets/leave-admin.css') ?>
</style>
<?php $this->endSection() ?>
<?php $this->section('main') ?>
<?php
$balanceRows = [];
foreach (($employees ?? []) as $employee) {
    $balanceRows[] = [
        'employee_id' => $employee->id ?? $employee->hash_id ?? uniqid('employee-', false),
        'first_name' => $employee->first_name ?? '',
        'last_name' => $employee->last_name ?? '',
        'employee_code' => $employee->employee_code ?? '',
        'cell_phone' => $employee->cell_phone ?? '',
        'position_title' => $employee->position_title ?? '',
        'employment_status' => $employee->employment_status ?? 'N/A',
        'current_balance' => null,
        'balance_note' => '',
        'has_balance' => false,
        'employee_hash_id' => $employee->hash_id ?? '',
        'balance_hash_id' => '',
    ];
}
foreach (($existingBalances ?? []) as $balance) {
    $balanceRows[] = [
        'employee_id' => $balance->employee_id ?? $balance->id ?? uniqid('balance-', false),
        'first_name' => $balance->first_name ?? '',
        'last_name' => $balance->last_name ?? '',
        'employee_code' => $balance->employee_code ?? '',
        'cell_phone' => $balance->cell_phone ?? '',
        'position_title' => $balance->position_title ?? '',
        'employment_status' => $balance->employment_status ?? 'N/A',
        'current_balance' => $balance->current_balance ?? 0,
        'balance_note' => $balance->note ?? '',
        'has_balance' => true,
        'employee_hash_id' => '',
        'balance_hash_id' => $balance->hash_id ?? '',
    ];
}
usort($balanceRows, static function (array $left, array $right): int {
    return strnatcasecmp(trim($left['first_name'] . ' ' . $left['last_name']), trim($right['first_name'] . ' ' . $right['last_name']));
});
?>

<div class="lv-balance-page lv-list-page">
    <x-page-head>
        <div class="lv-page-header">
            <div class="lv-balance-heading">
                <a href="<?= $adminLink ?>" class="lv-back-link"><i class="fas fa-arrow-left" aria-hidden="true"></i><?= lang('Hr.leaveTitle') ?></a>
                <h2><?= lang('Hr.manageBalance') ?></h2>
                <p>Review every employee’s leave balance and make updates from one list.</p>
            </div>
            <div class="lv-page-actions">
                <?php if (auth()->user()->can('employees.create')
                    || auth()->user()->inGroup(\App\Modules\Hr\Constants\LeaveConstants::GROUP_SUPERADMIN)
                    || auth()->user()->inGroup(\App\Modules\Hr\Constants\LeaveConstants::GROUP_ADMIN)
                    || auth()->user()->inGroup(\App\Modules\Hr\Constants\LeaveConstants::GROUP_CEO)): ?>
                    <div class="dropdown lv-balance-header-menu">
                        <button class="btn btn-light dropdown-toggle btn-3-dots lv-balance-options-toggle" type="button"
                            id="leaveOptions" data-bs-toggle="dropdown" data-bs-strategy="fixed" data-bs-boundary="viewport"
                            aria-expanded="false" aria-haspopup="true" aria-label="Leave balance options"><i class="fas fa-ellipsis-h" aria-hidden="true"></i></button>
                        <ul class="dropdown-menu dropdown-menu-end lv-balance-options-menu" aria-labelledby="leaveOptions">
                            <li><button class="dropdown-item" type="button"
                                hx-get="<?= url_to('leave-import') ?>"
                                hx-target="#modals-container"
                                hx-trigger="click"
                                hx-swap="innerHTML"
                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                <i class="fas fa-file-import" aria-hidden="true"></i><?= lang('Hr.import') ?>
                            </button></li>
                        </ul>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </x-page-head>

    <section class="lv-balance-summary" aria-label="Leave balance summary">
        <article class="lv-balance-stat">
            <div><span class="lv-balance-stat-label">Employees without a balance</span><strong><?= number_format(count($employees ?? [])) ?></strong></div>
        </article>
        <article class="lv-balance-stat">
            <div><span class="lv-balance-stat-label">Balances on record</span><strong><?= number_format(count($existingBalances ?? [])) ?></strong></div>
        </article>
        <article class="lv-balance-stat">
            <div><span class="lv-balance-stat-label">Positions available</span><strong><?= number_format(count($listOfPosition ?? [])) ?></strong></div>
        </article>
    </section>

    <section class="lv-balance-surface" aria-labelledby="leave-balance-list-title">
        <div class="lv-balance-surface-head">
            <div>
                <h3 id="leave-balance-list-title">Employee balances</h3>
                <p>Add a balance for a new employee or edit an existing record.</p>
            </div>
        </div>

        <div class="lv-toolbar">
            <div class="lv-toolbar-controls">
                <label class="lv-search" for="balance-search-filter">
                    <i class="fas fa-search" aria-hidden="true"></i>
                    <input type="search" id="balance-search-filter" placeholder="Search by name, employee code, or position..." autocomplete="off">
                </label>
                <button id="balance-filter-toggle" class="btn btn-light border rounded-pill lv-filter-toggle" type="button"
                    aria-expanded="false" aria-controls="balance-filter-panel">
                    <i class="fas fa-sliders-h" aria-hidden="true"></i><span><?= lang('Hr.filters') ?></span>
                </button>
            </div>
            <div id="balance-filter-panel" class="lv-filter-panel d-none" hidden>
                <div class="card lv-filter-card">
                    <div class="card-body">
                        <h5 class="card-title"><?= lang('Hr.filterOptions') ?></h5>
                        <div class="lv-filter-grid">
                            <label class="lv-filter-field" for="balance-position-filter">
                                <span><?= lang('Hr.position') ?></span>
                                <select id="balance-position-filter" class="form-select">
                                    <option value="">All positions</option>
                                    <?php foreach (($listOfPosition ?? []) as $position): ?>
                                        <?php $positionLabel = ucwords(str_replace('_', ' ', $position->title ?? '')); ?>
                                        <option value="<?= esc($positionLabel) ?>"><?= esc($positionLabel) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </label>
                            <label class="lv-filter-field" for="balance-setup-filter">
                                <span>Balance status</span>
                                <select id="balance-setup-filter" class="form-select">
                                    <option value="">All records</option>
                                    <option value="Needs setup">Needs setup</option>
                                    <option value="Set up">Set up</option>
                                </select>
                            </label>
                        </div>
                        <div class="lv-filter-actions">
                            <button id="balance-clear-filters" class="btn btn-light rounded-pill" type="button"><?= lang('Hr.clearFilters') ?></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="lv-table-wrap is-loading" id="leave-balance-table-container" aria-busy="true">
            <div class="lv-table-skeleton lv-balance-table-skeleton" role="status" aria-label="Loading employee leave balances">
                <div class="lv-balance-skeleton-head" aria-hidden="true">
                    <span class="lv-skeleton"></span><span class="lv-skeleton"></span><span class="lv-skeleton"></span><span class="lv-skeleton"></span><span class="lv-skeleton"></span><span class="lv-skeleton"></span>
                </div>
                <?php for ($skeletonRow = 0; $skeletonRow < 5; $skeletonRow++): ?>
                    <div class="lv-balance-skeleton-row" aria-hidden="true">
                        <div class="lv-balance-skeleton-employee"><span class="lv-skeleton"></span><span class="lv-skeleton"></span></div>
                        <span class="lv-skeleton"></span>
                        <span class="lv-skeleton is-balance"></span>
                        <span class="lv-skeleton is-status"></span>
                        <span class="lv-skeleton is-setup"></span>
                        <span class="lv-skeleton is-action"></span>
                    </div>
                <?php endfor; ?>
            </div>
            <table class="table align-middle lv-table" id="leave-balance-table">
                <thead>
                    <tr>
                        <th><?= lang('Hr.employee') ?></th>
                        <th><?= lang('Hr.position') ?></th>
                        <th><?= lang('Hr.currentBalance') ?></th>
                        <th><?= lang('Hr.status') ?></th>
                        <th>Balance setup</th>
                        <th class="text-end"><?= lang('Hr.actions') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($balanceRows as $row): ?>
                        <?php
                            $fullName = trim($row['first_name'] . ' ' . $row['last_name']);
                            $positionLabel = ucwords(str_replace('_', ' ', $row['position_title'] ?: '—'));
                            $employmentStatus = trim((string) $row['employment_status']);
                            $employmentTone = match (strtolower($employmentStatus)) {
                                'active' => 'is-green',
                                'terminated' => 'is-red',
                                'probation', 'probationary' => 'is-blue',
                                default => 'is-gray',
                            };
                        ?>
                        <tr>
                            <td data-label="<?= esc(lang('Hr.employee')) ?>">
                                <div class="lv-balance-person">
                                    <span class="lv-balance-person-name"><?= esc($fullName ?: 'N/A') ?></span>
                                    <span class="lv-cell-sub"><?php if ($row['employee_code'] !== ''): ?><?= esc($row['employee_code']) ?><?php endif; ?><?php if ($row['cell_phone'] !== ''): ?><?= $row['employee_code'] !== '' ? ' · ' : '' ?>+251 <?= esc($row['cell_phone']) ?><?php endif; ?></span>
                                    <?php if ($row['balance_note'] !== ''): ?><span class="lv-cell-sub lv-balance-note"><?= esc($row['balance_note']) ?></span><?php endif; ?>
                                </div>
                            </td>
                            <td data-label="<?= esc(lang('Hr.position')) ?>" data-position="<?= esc($positionLabel) ?>"><?= esc($positionLabel) ?></td>
                            <td data-label="<?= esc(lang('Hr.currentBalance')) ?>">
                                <?php if ($row['has_balance']): ?>
                                    <strong class="lv-balance-value"><?= esc(number_format((float) $row['current_balance'], 1)) ?></strong><span class="lv-balance-days">days</span>
                                <?php else: ?>
                                    <span class="lv-balance-unset">—</span>
                                <?php endif; ?>
                            </td>
                            <td data-label="<?= esc(lang('Hr.status')) ?>"><span class="lv-status-badge lv-employment-badge <?= $employmentTone ?>"><?= esc($employmentStatus !== '' ? ucwords(strtolower($employmentStatus)) : 'N/A') ?></span></td>
                            <td data-label="Balance setup" data-setup="<?= $row['has_balance'] ? 'Set up' : 'Needs setup' ?>">
                                <span class="lv-status-badge lv-setup-badge <?= $row['has_balance'] ? 'is-green' : 'is-gray' ?>"><?= $row['has_balance'] ? 'Set up' : 'Needs setup' ?></span>
                            </td>
                            <td class="text-end" data-label="<?= esc(lang('Hr.actions')) ?>">
                                <?php $actionMenuId = 'balance-actions-' . preg_replace('/[^A-Za-z0-9_-]/', '-', (string) $row['employee_id']); ?>
                                <div class="dropdown">
                                    <button class="btn btn-default btn-sm dropdown-toggle btn-3-dots lv-balance-menu-toggle" type="button"
                                        id="<?= esc($actionMenuId) ?>"
                                        data-bs-toggle="dropdown" data-bs-strategy="fixed" data-bs-boundary="viewport"
                                        aria-expanded="false" aria-haspopup="true"
                                        aria-label="<?= esc(lang('Hr.actions') . ' — ' . ($fullName ?: 'employee')) ?>"></button>
                                    <ul class="dropdown-menu dropdown-menu-end lv-balance-action-menu" aria-labelledby="<?= esc($actionMenuId) ?>">
                                        <?php if ($row['has_balance']): ?>
                                            <li><button class="dropdown-item" type="button"
                                                hx-get="<?= $adminLink . 'edit-Balance-From/' . esc($row['balance_hash_id']) ?>"
                                                hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <i class="fas fa-pen" aria-hidden="true"></i><?= lang('Hr.edit') ?> balance
                                            </button></li>
                                        <?php else: ?>
                                            <li><button class="dropdown-item" type="button"
                                                hx-get="<?= $adminLink . 'addbalance/' . esc($row['employee_hash_id']) ?>"
                                                hx-target="#modals-container" hx-trigger="click" hx-swap="innerHTML"
                                                _="on htmx:afterOnLoad wait 5ms then add .show to #modal then add .show to #modal-backdrop">
                                                <i class="fas fa-plus" aria-hidden="true"></i><?= lang('Hr.add') ?> balance
                                            </button></li>
                                        <?php endif; ?>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>
<?php $this->endSection() ?>

<?php $this->section('scripts') ?>
<script>
    (() => {
        const tableSelector = '#leave-balance-table';
        const initLeaveBalanceTable = () => {
            const container = document.getElementById('leave-balance-table-container');
            if (!window.jQuery || !$.fn.DataTable) {
                container?.classList.remove('is-loading');
                container?.setAttribute('aria-busy', 'false');
                return;
            }
            if ($.fn.DataTable.isDataTable(tableSelector)) $(tableSelector).DataTable().destroy();

            const positionFilter = document.getElementById('balance-position-filter');
            if (positionFilter && window.TomSelect && !positionFilter.tomselect) {
                new TomSelect(positionFilter, {
                    create: false,
                    allowEmptyOption: true,
                    placeholder: 'All positions',
                    dropdownParent: 'body',
                    maxOptions: 500,
                });
            }

            const table = $(tableSelector).DataTable({
                searching: true,
                dom: 'lrtip',
                responsive: false,
                autoWidth: false,
                pageLength: 10,
                order: [[0, 'asc']],
                columnDefs: [{ orderable: false, targets: 5 }],
            });

            $('#balance-search-filter').off('input.leaveBalance').on('input.leaveBalance', function () {
                table.search(this.value).draw();
            });
            $('#balance-position-filter').off('change.leaveBalance').on('change.leaveBalance', function () {
                const value = this.value;
                const exact = value ? '^' + $.fn.dataTable.util.escapeRegex(value) + '$' : '';
                table.column(1).search(exact, true, false).draw();
            });
            $('#balance-setup-filter').off('change.leaveBalance').on('change.leaveBalance', function () {
                const value = this.value;
                const exact = value ? '^' + $.fn.dataTable.util.escapeRegex(value) + '$' : '';
                table.column(4).search(exact, true, false).draw();
            });
            $('#balance-clear-filters').off('click.leaveBalance').on('click.leaveBalance', function () {
                $('#balance-search-filter').val('');
                if (positionFilter?.tomselect) positionFilter.tomselect.clear(true);
                else $('#balance-position-filter').val('');
                $('#balance-setup-filter').val('');
                table.search('').columns().search('').draw();
                $('#balance-filter-toggle').attr('aria-expanded', 'false');
                $('#balance-filter-panel').addClass('d-none').attr('hidden', true);
            });
            container?.classList.remove('is-loading');
            container?.setAttribute('aria-busy', 'false');
        };

        const refreshLeaveBalanceTable = () => {
            if (!window.jQuery) return;
            const container = $('#leave-balance-table-container');
            container.addClass('is-loading');
            container.attr('aria-busy', 'true');
            $.ajax({ url: window.location.href, type: 'GET', dataType: 'html' }).done((html) => {
                const parsed = new DOMParser().parseFromString(html, 'text/html');
                const freshContainer = parsed.querySelector('#leave-balance-table-container');
                if (freshContainer) {
                    if ($.fn.DataTable.isDataTable(tableSelector)) $(tableSelector).DataTable().destroy();
                    container.html(freshContainer.innerHTML);
                    if (window.htmx) htmx.process(container[0]);
                    initLeaveBalanceTable();
                }
            }).always(() => {
                container.removeClass('is-loading');
                container.attr('aria-busy', 'false');
            });
        };

        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initLeaveBalanceTable);
        else initLeaveBalanceTable();
        document.body.addEventListener('leaveBalanceUpdated', refreshLeaveBalanceTable);
        document.body.addEventListener('leaveBalanceUpdateTable:refresh', refreshLeaveBalanceTable);

        document.body.addEventListener('click', (event) => {
            const toggle = event.target.closest('#balance-filter-toggle');
            const panel = document.getElementById('balance-filter-panel');
            if (toggle && panel) {
                event.preventDefault();
                const opening = panel.classList.contains('d-none');
                panel.classList.toggle('d-none', !opening);
                panel.hidden = !opening;
                toggle.setAttribute('aria-expanded', opening ? 'true' : 'false');
            } else if (panel && !panel.classList.contains('d-none') && !panel.contains(event.target)) {
                panel.classList.add('d-none');
                panel.hidden = true;
                document.getElementById('balance-filter-toggle')?.setAttribute('aria-expanded', 'false');
            }
        });
    })();
</script>
<?php $this->endSection() ?>
