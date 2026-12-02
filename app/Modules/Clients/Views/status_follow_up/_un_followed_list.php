<?php
use Bonfire\Users\Models\UserModel;

$loggedInUserId = (int) auth()->id();
$canEdit        = auth()->user()->can('clients.edit');
$displayEdit    = $canEdit ? '' : 'display:none;';
$notFollowedList = $customersNotFollowedUp ?? [];

// Sales-rep names for ALL rows in ONE query (was 2 queries per row)
$salesRepNames = [];
$userIds       = [];
foreach ($notFollowedList as $r) {
    if (!empty($r['user_id'])) {
        $userIds[(int) $r['user_id']] = true;
    }
}
if ($userIds) {
    foreach ((new UserModel())->whereIn('id', array_keys($userIds))->findAll() as $u) {
        $salesRepNames[(int) $u->id] = standardize_name($u->first_name . ' ' . $u->last_name);
    }
}

$notFollowedRows = [];
foreach ($notFollowedList as $notFollowed) {
    $salesRepId       = (int) ($notFollowed['user_id'] ?? 0);
    $fullNameSalesRep = 'Unassigned';
    if ($salesRepId) {
        $fullNameSalesRep = $salesRepId === $loggedInUserId
            ? 'Me'
            : ($salesRepNames[$salesRepId] ?? 'Unassigned');
    }

    $hashId = $notFollowed['hash_id'];

    $buttons =
        "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'><li style='$displayEdit'><a class='dropdown-item' href='" .
        url_to('customer-edit', $hashId) .
        "'>" .
        lang('Bonfire.edit') .
        '</a></li></ul></div>';

    $title     = esc(mb_strtoupper(shorten_title($notFollowed['title'])));
    $titleLink = "<a href='" . url_to('customer-show', $hashId) . "'>" . $title . '</a>';

    $notFollowedRows[] = [
        $titleLink,
        esc((string) $notFollowed['tin']),
        standardize_name(esc((string) $notFollowed['contact_person'])),
        esc((string) $notFollowed['phone']),
        esc($fullNameSalesRep),
        $buttons,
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


<form id="unfollowed-filter-form" method="get" hx-get="<?= $adminLink . 'unfollowed' ?>" hx-target="#unFollowed" hx-swap="innerHTML" autocomplete="off">
                
                <div class="row g-3">

                    <div class="col-12 mb-1">
                     <div class="erp-bom-search">
                        <i class="fas fa-magnifying-glass" aria-hidden="true"></i>
                    <input type="text" id="unfollowed_filters_search" name="filters[search]" class="erp-bom-search__input" value="<?= esc($filters['search'] ?? '') ?>" placeholder="<?= lang('Clients.labelSearch') ?>">
                    </div>
                    </div>

            <?php $showAgentFilter = auth()->user()->inGroup('admin', 'superadmin', 'manager', 'marketing', 'customersupport'); ?>

        <div class="col-md-<?= $showAgentFilter ? '4' : '6' ?>">
                        <label for="unfollowed_filters_region_id" class="filter-label"><?= lang('Clients.labelClientRegion') ?></label>
                        <select id="unfollowed_filters_region_id" name="filters[region_id]" class="form-select">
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
                        <label for="unfollowed_filters_agent_id" class="filter-label"><?= lang('Clients.labelClientSalesAgent') ?></label>
                        <select id="unfollowed_filters_agent_id" name="filters[agent_id]" class="form-select">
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
                        <label for="unfollowed_filters_location" class="filter-label"><?= lang('Clients.labelClientPlace') ?>/<?= lang('Clients.labelClientCity') ?></label>
                        <input type="text" id="unfollowed_filters_location" name="filters[location]" class="form-control" value="<?= esc($filters['location'] ?? '') ?>" placeholder="<?= lang('Clients.labelSearch') ?>">
                    </div>

                    <div class="col-md-6">
                        <label class="filter-label"><?= lang('Clients.headingCreated') ?></label>
                        <div class="input-group">
                            <input type="text" id="unfollowed_filters_created_from" name="filters[created_from]" class="form-control" value="<?= esc($filters['created_from'] ?? '') ?>" placeholder="From" autocomplete="off">
                            <span class="input-group-text">to</span>
                            <input type="text" id="unfollowed_filters_created_to" name="filters[created_to]" class="form-control" value="<?= esc($filters['created_to'] ?? '') ?>" placeholder="To" autocomplete="off">
                        </div>
                        <div class="mt-2 pt-2 border-top">
                            <div class="btn-group btn-group-sm" role="group" aria-label="Quick date ranges">
                                <button type="button" class="btn btn-outline-secondary" data-unfollowed-range-days="7">Last 7 days</button>
                                <button type="button" class="btn btn-outline-secondary" data-unfollowed-range-days="30">Last 30 days</button>
                                <button type="button" class="btn btn-outline-secondary" data-unfollowed-range-days="90">Last 3 months</button>
                                <button type="button" class="btn btn-outline-secondary" data-unfollowed-range-days="365">Last year</button>
                            </div>
                        </div>
                    </div>


                    <div class="col-md-12 mb-2">
                    <button type="submit" class="btn btn-dark rounded-pill me-2">
                        <i class="fas fa-search me-1"></i> <?= lang('Clients.labelApply') ?>
                    </button>
                    <button type="button" id="unfollowed-search-filter-clear" class="btn btn-outline-dark rounded-pill">
                        <i class="fas fa-eraser me-1"></i> <?= lang('Clients.labelClear') ?></button>
                    </div>

                </div>
            </form>
                   
</div>
</div>
<!-- xxx -->


<!-- unFollowedListDatatable Table -->
<div class="row">
<div class="col-12">
<div class="table-responsive">
<div class="erp-table-wrap border-0">
<table id="unFollowedListDatatable" class="table erp-table erp-table--compact nowrap" style="width:100%">
    <thead>
        <tr>
            <th scope="col"><?= lang('Clients.labelClientNameOrPerson') ?></th>
            <th scope="col"><?= lang('Clients.labelClientTIN') ?></th>
            <th scope="col"><?= lang('Clients.labelClientContactPerson') ?></th>
            <th scope="col"><?= lang('Clients.phone') ?></th>
            <th scope="col"><?= lang('Clients.labelClientSalesAgent') ?></th>
            <th scope="col" class="text-end"><span class="visually-hidden"><?= lang('Clients.labelAction') ?></span></th>
        </tr>
    </thead>
</table>
</div>
</div>
</div>
</div>



<script>

// Customers not followed-up
var dataSetCustomersNotFollowedUp = <?= json_encode($notFollowedRows, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;



$(document).ready(function() {

var unfollowedFilterToggleButton = document.getElementById('unfollowed-filter-toggle-button');
var unfollowedFilterPanel = document.getElementById('unfollowed-filter-panel');
var unfollowedFilterForm = document.getElementById('unfollowed-filter-form');
var unfollowedSearchInput = document.getElementById('unfollowed_filters_search');
var unfollowedSearchClearButton = document.getElementById('unfollowed-search-filter-clear');
var unfollowedRegionSelect = document.getElementById('unfollowed_filters_region_id');
var unfollowedAgentSelect = document.getElementById('unfollowed_filters_agent_id');
var unfollowedLocationInput = document.getElementById('unfollowed_filters_location');
var unfollowedCreatedFromInput = document.getElementById('unfollowed_filters_created_from');
var unfollowedCreatedToInput = document.getElementById('unfollowed_filters_created_to');

if (unfollowedFilterToggleButton && unfollowedFilterPanel) {
    unfollowedFilterToggleButton.addEventListener('click', function() {
        if (unfollowedFilterPanel.classList.contains('d-none')) {
            unfollowedFilterPanel.classList.remove('d-none');
        } else {
            unfollowedFilterPanel.classList.add('d-none');
        }
    });
}

// Unfollowed table
var unfollowedTable = new DataTable('#unFollowedListDatatable', {
    columns: [
        { title: '<?= lang('Clients.labelClientNameOrPerson') ?>' },
        { title: '<?= lang('Clients.labelClientTIN') ?>' },
        { title: '<?= lang('Clients.labelClientContactPerson') ?>' },
        { title: '<?= lang('Clients.phone') ?>' },
        { title: '<?= lang('Clients.labelClientSalesAgent') ?>' },
        { title: '<?= lang('Clients.labelAction') ?>', orderable: false, className: 'text-end' }
    ],
    pageLength: 25,    
    layout: {
            topEnd: 'pageLength',
        topStart: {
            div: {
                html: '<div class="erp-bom-search">'
                    + '<i class="fas fa-magnifying-glass" aria-hidden="true"></i>'
                    + '<input type="text" id="unfollowed_search" class="erp-bom-search__input" '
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
    data: dataSetCustomersNotFollowedUp
});

// flatpickr-style pickers
if (typeof flatpickr !== 'undefined') {
    flatpickr('#unfollowed_filters_created_from', {
        enableTime: false,
        dateFormat: 'Y-m-d',
        disableMobile: 'true',
        locale: {
            firstDayOfWeek: 1,
        },
    });

    flatpickr('#unfollowed_filters_created_to', {
        enableTime: false,
        dateFormat: 'Y-m-d',
        disableMobile: 'true',
        locale: {
            firstDayOfWeek: 1,
        },
    });
}

// Clear button
if (unfollowedSearchClearButton) {
    unfollowedSearchClearButton.addEventListener('click', function() {
        if (unfollowedSearchInput) {
            unfollowedSearchInput.value = '';
        }
        if (unfollowedRegionSelect) {
            unfollowedRegionSelect.value = '';
        }
        if (unfollowedAgentSelect) {
            unfollowedAgentSelect.value = '';
        }
        if (unfollowedLocationInput) {
            unfollowedLocationInput.value = '';
        }
        if (unfollowedCreatedFromInput) {
            unfollowedCreatedFromInput.value = '';
        }
        if (unfollowedCreatedToInput) {
            unfollowedCreatedToInput.value = '';
        }
        if (unfollowedFilterForm) {
            unfollowedFilterForm.requestSubmit();
        }

        if (unfollowedFilterPanel && !unfollowedFilterPanel.classList.contains('d-none')) {
            unfollowedFilterPanel.classList.add('d-none');
        }
    });
}

// date range buttons for Unfollowed 
var unfollowedQuickRangeButtons = document.querySelectorAll('[data-unfollowed-range-days]');
if (unfollowedQuickRangeButtons && unfollowedCreatedFromInput && unfollowedCreatedToInput) {
    unfollowedQuickRangeButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            var days = parseInt(this.getAttribute('data-unfollowed-range-days'), 10);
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

            unfollowedCreatedFromInput.value = fromStr;
            unfollowedCreatedToInput.value = toStr;

            if (unfollowedFilterForm) {
                unfollowedFilterForm.requestSubmit();
            }
        });
    });
}

});

// Export to Excel
$('#exportUnfollowedCustomers').on('click', function() {
    if ($.fn.dataTable.ext.buttons.excelHtml5) {
        unfollowedTable.button('.buttons-excel').trigger();
    } else {
        var csv = [];
        var headers = [];
        unfollowedTable.settings()[0].aoColumns.forEach(function(col) {
            headers.push(col.sTitle);
        });
        csv.push(headers.join(','));
        unfollowedTable.rows({ search: 'applied' }).every(function(rowIdx) {
            var data = unfollowedTable.row(rowIdx).data();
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
        a.download = 'Unfollowed_Customers_list_' + new Date().toISOString().slice(0, 13).replace(/:/g, '-') + '.csv';
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    }
});

</script> 