<?php
use Bonfire\Users\Models\UserModel;
use App\Modules\Regions\Models\RegionsModel;

// Regions: use the controller's value if passed, otherwise the shared 5-minute cache
$regions ??= cache()->remember('client_list_regions', 300, function () {
    return (new RegionsModel())->orderBy('title', 'asc')->findAll();
});

$loggedInUserId = (int) auth()->id();
$canEdit        = auth()->user()->can('clients.edit');
$displayEdit    = $canEdit ? '' : 'display:none;';
$followedList   = $customersFollowedUp ?? [];

// Sales-rep names for ALL rows in ONE query (was 2 queries per row)
$salesRepNames = [];
$userIds       = [];
foreach ($followedList as $r) {
    if (!empty($r->user_id)) {
        $userIds[(int) $r->user_id] = true;
    }
}
if ($userIds) {
    foreach ((new UserModel())->whereIn('id', array_keys($userIds))->findAll() as $u) {
        $salesRepNames[(int) $u->id] = standardize_name($u->first_name . ' ' . $u->last_name);
    }
}

// Build the table rows. created_at / next_follow_up_date / region_id now come
// from the list query itself (was 3 extra queries per row).
$followedRows = [];
foreach ($followedList as $followed) {
    $salesRepId       = (int) ($followed->user_id ?? 0);
    $fullNameSalesRep = 'Unassigned';
    if ($salesRepId) {
        $fullNameSalesRep = $salesRepId === $loggedInUserId
            ? 'Me'
            : ($salesRepNames[$salesRepId] ?? 'Unassigned');
    }

    $hashId = $followed->hash_id;

    $buttons =
        "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'><li style='$displayEdit'><a class='dropdown-item' href='" .
        url_to('customer-edit', $hashId) .
        "'>" .
        lang('Bonfire.edit') .
        '</a></li></ul></div>';

    $title     = esc(mb_strtoupper(shorten_title($followed->title)));
    $titleLink = "<a href='" . url_to('customer-show', $hashId) . "'>" . $title . '</a>';

    $nextFollowUpDate = $followed->next_follow_up_date ?? '';
    $createdAt        = $followed->created_at ?? '';

    $followedRows[] = [
        $titleLink,
        esc((string) $followed->phone),
        $nextFollowUpDate,
        esc($fullNameSalesRep),
        $createdAt,
        getFollowUpStatus($nextFollowUpDate),
        $buttons,
        $followed->region_id ?? '',
    ];
}
?>


<!-- XXX -->
<!-- Filters -->
<div x-data="{ filtersOpen: false }">
                <!-- Filter Toggle Button -->
                <div class="d-flex justify-content-end mb-3">
                    <button
                        @click="filtersOpen = !filtersOpen"
                        :class="{ 'collapsed': !filtersOpen }"
                        class="btn filter-toggle-btn btn-outline-dark d-flex align-items-center rounded-pill"
                        type="button"
                    >
                        <span x-text="filtersOpen ? 'Hide Filters' : 'Show Filters'"></span>
                        <span class="badge bg-primary ms-2 d-none" id="activeFilterCount">0</span>
                        <span class="ms-2">
                            <svg x-show="!filtersOpen" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-down" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"/>
                            </svg>
                            <svg x-show="filtersOpen" xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-chevron-up" viewBox="0 0 16 16">
                                <path fill-rule="evenodd" d="M7.646 4.646a.5.5 0 0 1 .708 0l6 6a.5.5 0 0 1-.708.708L8 5.707l-5.646 5.647a.5.5 0 0 1-.708-.708l6-6z"/>
                            </svg>
                        </span>
                    </button>
                </div>

<!-- Filter Section -->
<div x-show="filtersOpen" x-collapse.duration.300ms class="filter-container">


<form id="followed-filter-form" method="get" hx-get="<?= $adminLink . 'followedup' ?>" hx-target="#followedUp" hx-swap="innerHTML" autocomplete="off">
                <div class="row g-3">

        <div class="col-12 mb-1">
         <div class="erp-bom-search">
            <i class="fas fa-magnifying-glass" aria-hidden="true"></i>
        <input type="search" class="erp-bom-search__input" id="followed_filters_search" name="filters[search]" value="<?= esc($filters['search'] ?? '') ?>" placeholder="<?= lang('Clients.labelSearch') ?>">
        </div>
        </div>


<?php $showAgentFilter = auth()->user()->inGroup('admin', 'superadmin', 'manager', 'marketing', 'customersupport'); ?>

<div class="col-md-<?= $showAgentFilter ? '4' : '6' ?>">
                        <label for="followed_filters_region_id" class="filter-label"><?= lang('Clients.labelClientRegion') ?></label>
                        <select id="followed_filters_region_id" name="filters[region_id]" class="form-select">
                            <option value="">Any</option>
                            <?php if (isset($regions) && count($regions)): ?>
                                <?php foreach ($regions as $region): ?>
                                    <option value="<?= $region->id ?>" <?php if (!empty($filters['region_id']) && (int) $filters['region_id'] === (int) $region->id): ?>selected<?php endif; ?>>
                                        <?= standardize_name(esc($region->title)) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <?php if ($showAgentFilter): ?>

                    <div class="col-md-4">
                        <label for="followed_filters_agent_id" class="filter-label"><?= lang('Clients.labelClientSalesAgent') ?></label>
                        <select id="followed_filters_agent_id" name="filters[agent_id]" class="form-select">
                            <option value="">Any</option>
                            <?php if (isset($agents) && count($agents)): ?>
                                <?php foreach ($agents as $agent): ?>
                                    <?php
                                        $agentId = $agent->id ?? null;
                                        $agentNameParts = [];
                                        if (!empty($agent->first_name)) {
                                            $agentNameParts[] = $agent->first_name;
                                        }
                                        if (!empty($agent->last_name)) {
                                            $agentNameParts[] = $agent->last_name;
                                        }
                                        $agentName = implode(' ', $agentNameParts);
                                    ?>
                                    <?php if ($agentId): ?>
                                    <option value="<?= $agentId ?>" <?php if (!empty($filters['agent_id']) && (int) $filters['agent_id'] === (int) $agentId): ?>selected<?php endif; ?>>
                                        <?= standardize_name(esc($agentName)) ?>
                                    </option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <?php endif; ?>

                    <div class="col-md-<?= $showAgentFilter ? '4' : '6' ?>">
                            <label for="followed_filters_status" class="filter-label"><?= lang('Clients.labelClientStatus') ?></label>
                        <select id="followed_filters_status" name="filters[status]" class="form-select">
                            <option value="">Any</option>
                            <option value="in_progress" <?php if (($filters['status'] ?? '') === 'in_progress'): ?>selected<?php endif; ?>>In progress</option>
                            <option value="completed" <?php if (($filters['status'] ?? '') === 'completed'): ?>selected<?php endif; ?>>Completed</option>
                            <option value="on_hold" <?php if (($filters['status'] ?? '') === 'on_hold'): ?>selected<?php endif; ?>>On hold</option>
                            <option value="failed" <?php if (($filters['status'] ?? '') === 'failed'): ?>selected<?php endif; ?>>Failed</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="filter-label"><?= lang('Clients.labelClientNextFollowUpDate') ?></label>
                        <div class="input-group">
                            <input type="text" id="followed_filters_date_from" name="filters[date_from]" class="form-control" value="<?= esc($filters['date_from'] ?? '') ?>" placeholder="From" autocomplete="off">
                            <span class="input-group-text">to</span>
                            <input type="text" id="followed_filters_date_to" name="filters[date_to]" class="form-control" value="<?= esc($filters['date_to'] ?? '') ?>" placeholder="To" autocomplete="off">
                        </div>
                        <div class="mt-2 pt-2 border-top">
                            <div class="btn-group btn-group-sm" role="group" aria-label="Quick date ranges">
                                <button type="button" class="btn btn-outline-secondary" data-followed-range-days="7">Last 7 days</button>
                                <button type="button" class="btn btn-outline-secondary" data-followed-range-days="30">Last 30 days</button>
                                <button type="button" class="btn btn-outline-secondary" data-followed-range-days="90">Last 3 months</button>
                                <button type="button" class="btn btn-outline-secondary" data-followed-range-days="365">Last year</button>
                            </div>
                        </div>
                    </div>


        <div class="col-md-12 mb-2">
        <button type="submit" class="btn btn-dark rounded-pill me-2">
            <i class="fas fa-search me-1"></i> <?= lang('Clients.labelApply') ?>
        </button>
        <button type="button" id="followed-search-filter-clear" class="btn btn-outline-dark rounded-pill">
            <i class="fas fa-eraser me-1"></i> <?= lang('Clients.labelClear') ?></button>
        </div>


                </div>
            </form>
                   
</div>
</div>
<!-- xxx -->

<div class="row">
<div class="col-12">
<div class="table-responsive">
<div class="erp-table-wrap border-0">
<table id="customersFollowedUpDatatable" class="table erp-table erp-table--compact nowrap" style="width:100%">
    <thead>
        <tr>
            <th scope="col"><?= lang('Clients.labelClientNameOrPerson') ?></th>
            <th scope="col"><?= lang('Clients.phone') ?></th>
            <th scope="col"><?= lang('Clients.labelClientNextFollowUpDate') ?></th>
            <th scope="col"><?= lang('Clients.labelClientSalesAgent') ?></th>
            <th scope="col"><?= lang('Clients.headingCreated') ?></th>
            <th scope="col"><?= lang('Clients.labelClientStatus') ?></th>
            <th scope="col" class="text-end"><span class="visually-hidden"><?= lang('Clients.labelAction') ?></span></th>
        </tr>
    </thead>
</table>
</div>
</div>
</div>
</div>



<script>

// Customers followed-up
var dataSetCustomersFollowedUp = <?= json_encode($followedRows, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;



$(document).ready(function() {

var followedFilterToggleButton = document.getElementById('followed-filter-toggle-button');
var followedFilterPanel = document.getElementById('followed-filter-panel');
var followedFilterForm = document.getElementById('followed-filter-form');
var followedSearchInput = document.getElementById('followed_filters_search');
var followedSearchClearButton = document.getElementById('followed-search-filter-clear');
var followedRegionSelect = document.getElementById('followed_filters_region_id');
var followedAgentSelect = document.getElementById('followed_filters_agent_id');
var followedStatusSelect = document.getElementById('followed_filters_status');
var followedDateFromInput = document.getElementById('followed_filters_date_from');
var followedDateToInput = document.getElementById('followed_filters_date_to');

if (followedFilterToggleButton && followedFilterPanel) {
    followedFilterToggleButton.addEventListener('click', function() {
        if (followedFilterPanel.classList.contains('d-none')) {
            followedFilterPanel.classList.remove('d-none');
        } else {
            followedFilterPanel.classList.add('d-none');
        }
    });
}

// Customers followed up
var followedUpTable = new DataTable('#customersFollowedUpDatatable', {
    columns: [
        { title: '<?= lang('Clients.labelClientNameOrPerson') ?>' },
        { title: '<?= lang('Clients.phone') ?>' },             
        { title: '<?= lang('Clients.labelClientNextFollowUpDate') ?>' },
        { title: '<?= lang('Clients.labelClientSalesAgent') ?>' },   
        { title: '<?= lang('Clients.headingCreated') ?>' },
        { title: '<?= lang('Clients.labelClientStatus') ?>' },
        { title: '<?= lang('Clients.labelAction') ?>', orderable: false, className: 'text-end' },
        { visible: false, searchable: false } 
    ],
    pageLength: 25,
    layout: {
            topEnd: 'pageLength',
        topStart: {
            div: {
                html: '<div class="erp-bom-search">'
                    + '<i class="fas fa-magnifying-glass" aria-hidden="true"></i>'
                    + '<input type="text" id="followedUp_search" class="erp-bom-search__input" '
                    + 'placeholder="Search customers…" autocomplete="off" '
                    + 'aria-label="Search customers">'
                    + '</div>'
            }
        },
        topEnd: ['pageLength'],
        bottomStart: 'info',
        bottomEnd: 'paging'
    },
    autoWidth: false,
    data: dataSetCustomersFollowedUp
});

if (typeof flatpickr !== 'undefined') {
    flatpickr('#followed_filters_date_from', {
        enableTime: false,
        dateFormat: 'Y-m-d',
        disableMobile: 'true',
        locale: {
            firstDayOfWeek: 1,
        },
    });

    flatpickr('#followed_filters_date_to', {
        enableTime: false,
        dateFormat: 'Y-m-d',
        disableMobile: 'true',
        locale: {
            firstDayOfWeek: 1,
        },
    });
}
// Quick date range buttons for Followed Up (backend via HTMX)
var followedQuickRangeButtons = document.querySelectorAll('[data-followed-range-days]');
if (followedQuickRangeButtons && followedDateFromInput && followedDateToInput) {
    followedQuickRangeButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            var days = parseInt(this.getAttribute('data-followed-range-days'), 10);
            if (!days || days <= 0) {
                return;
            }

            var today = new Date();
            var toDate = new Date(today.getFullYear(), today.getMonth(), today.getDate());
            var fromDate = new Date(toDate.getFullYear(), toDate.getMonth(), toDate.getDate() - (days - 1));

            var pad = function(n) { return String(n).padStart(2, '0'); };
            // Local date (toISOString() converts to UTC and shifts the day for UTC+3)
            var toStr = toDate.getFullYear() + '-' + pad(toDate.getMonth() + 1) + '-' + pad(toDate.getDate());
            var fromStr = fromDate.getFullYear() + '-' + pad(fromDate.getMonth() + 1) + '-' + pad(fromDate.getDate());

            followedDateFromInput.value = fromStr;
            followedDateToInput.value = toStr;

            if (followedFilterForm) {
                followedFilterForm.requestSubmit();
            }
        });
    });
}

if (followedSearchClearButton) {
    followedSearchClearButton.addEventListener('click', function() {
        if (followedSearchInput) {
            followedSearchInput.value = '';
        }
        if (followedRegionSelect) {
            followedRegionSelect.value = '';
        }
        if (followedAgentSelect) {
            followedAgentSelect.value = '';
        }
        if (followedStatusSelect) {
            followedStatusSelect.value = '';
        }
        if (followedDateFromInput) {
            followedDateFromInput.value = '';
        }
        if (followedDateToInput) {
            followedDateToInput.value = '';
        }
        if (followedFilterForm) {
            followedFilterForm.requestSubmit();
        }

        if (followedFilterPanel && !followedFilterPanel.classList.contains('d-none')) {
            followedFilterPanel.classList.add('d-none');
        }
    });
}

});

// Export to Excel
$('#exportFollowedUpCustomers').on('click', function() {
    if ($.fn.dataTable.ext.buttons.excelHtml5) {
        followedUpTable.button('.buttons-excel').trigger();
    } else {
        var csv = [];
        var headers = [];
        followedUpTable.settings()[0].aoColumns.forEach(function(col) {
            headers.push(col.sTitle);
        });
        csv.push(headers.join(','));
        followedUpTable.rows({ search: 'applied' }).every(function(rowIdx) {
            var data = followedUpTable.row(rowIdx).data();
            var row = [];
            data.forEach(function(cell) {
                var text = String(cell).replace(/<[^>]*>/g, '');
                row.push('"' + text.replace(/"/g, '""') + '"');
            });
            csv.push(row.join(','));
        });
        var blob = new Blob([csv.join('\n')], { type: 'text/csv' });
        var url = URL.createObjectURL(blob);
        var a = document.createElement('a');
        a.href = url;
        a.download = 'Followed_Up_Customers_list_' + new Date().toISOString().slice(0, 13).replace(/:/g, '-') + '.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    }
});

</script>
