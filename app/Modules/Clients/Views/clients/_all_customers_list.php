<?php 
use Bonfire\Users\Models\UserModel;
$userModel = new UserModel();
?>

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


<form id="clients-filter-form" method="get" hx-get="<?= $adminLink . 'all' ?>" hx-target="#allCustomers" hx-swap="innerHTML" autocomplete="off">

<div class="row g-4">

<div class="col-12 mb-1">
 <div class="erp-bom-search">
    <i class="fas fa-magnifying-glass" aria-hidden="true"></i>
<input type="search" class="erp-bom-search__input" id="filters_search" name="filters[search]" value="<?= esc($filters['search'] ?? '') ?>" placeholder="<?= lang('Clients.labelSearch') ?>">
</div>
</div>

<?php $showAgentFilter = auth()->user()->inGroup('admin', 'superadmin', 'manager', 'marketing', 'customersupport'); ?>

<div class="col-md-<?= $showAgentFilter ? '4' : '6' ?> mb-1">
<label for="filters_region_id" class="filter-label"><?= lang('Clients.labelClientRegion') ?></label>
<select id="filters_region_id" name="filters[region_id]" class="form-select">
    <option value=""><?= lang('Clients.labelAny') ?? 'Any' ?></option>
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
<div class="col-md-4 mb-1">
<label for="filters_agent_id" class="filter-label"><?= lang('Clients.labelClientSalesAgent') ?></label>
<select id="filters_agent_id" name="filters[agent_id]" class="form-select">
    <option value=""><?= lang('Clients.labelAny') ?? 'Any' ?></option>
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

<div class="col-md-<?= $showAgentFilter ? '4' : '6' ?> mb-1">
<label for="filters_location" class="filter-label"><?= lang('Clients.labelClientPlace') ?> / <?= lang('Clients.labelClientCity') ?></label>
<input type="text" id="filters_location" name="filters[location]" class="form-control form-control-sm" value="<?= esc($filters['location'] ?? '') ?>" placeholder="<?= lang('Clients.labelSearch') ?>">
</div>

<div class="col-md-6">
<label class="filter-label"><?= lang('Clients.headingCreated') ?></label>
<div class="row">

<div class="col-md-6"><input type="text" id="filters_created_from" name="filters[created_from]" class="form-control form-control-sm" value="<?= esc($filters['created_from'] ?? '') ?>" placeholder="From" autocomplete="off"></div>

<div class="col-md-6"><input type="text" id="filters_created_to" name="filters[created_to]" class="form-control form-control-sm" value="<?= esc($filters['created_to'] ?? '') ?>" placeholder="To" autocomplete="off"></div>

</div>
<div class="mt-2 pt-2 border-top">
<div class="btn-group btn-group-sm" role="group" aria-label="Quick date ranges">
<button type="button" class="btn btn-outline-secondary btn-sm" data-range-days="7">Last 7 days</button>
<button type="button" class="btn btn-outline-secondary btn-sm" data-range-days="30">Last 30 days</button>
<button type="button" class="btn btn-outline-secondary btn-sm" data-range-days="90">Last 3 months</button>
<button type="button" class="btn btn-outline-secondary btn-sm" data-range-days="365">Last year</button>
</div>
</div>
</div>

<div class="col-md-12 mb-2">
<button type="submit" class="btn btn-dark rounded-pill me-2">
    <i class="fas fa-search me-1"></i> <?= lang('Clients.labelApply') ?>
</button>
<button type="button" id="search-filter-clear" class="btn btn-outline-dark rounded-pill">
    <i class="fas fa-eraser me-1"></i> <?= lang('Clients.labelClear') ?></button>
</div>

</div>


</form>
                   
</div>
</div>



<div class="row">
<div class="col-12">
<div class="table-responsive">
<div class="erp-table-wrap border-0">
<table id="allCustomersDatatable" class="table erp-table erp-table--compact nowrap" width="100%" style="width:100%">
    <thead>
        <tr>
            <th scope="col"><?= lang('Clients.labelClientNameOrPerson') ?></th>
            <th scope="col"><?= lang('Clients.labelClientTIN') ?></th>
            <th scope="col"><?= lang('Clients.labelClientContactPerson') ?></th>
            <th scope="col"><?= lang('Clients.phone') ?></th>
            <th scope="col"><?= lang('Clients.labelClientSalesAgent') ?></th>
            <th scope="col"><?= lang('Clients.headingCreated') ?></th>
            <th scope="col" class="text-end"><span class="visually-hidden"><?= lang('Clients.labelAction') ?></span></th>
        </tr>
    </thead>
</table>
</div>
</div>
</div>
</div>



<script>

<?php
// --- Resolve sales-rep names in ONE query instead of one-or-two per row ---
$agentIds = [];
if (isset($client) && count($client)) {
    $agentIds = array_filter(array_unique(array_map(function ($c) {
        return $c->user_id;
    }, $client)));
}

$agentsById = [];
if (!empty($agentIds)) {
    $foundAgents = $userModel->whereIn('id', $agentIds)->findAll();
    $agentsById  = array_column($foundAgents, null, 'id');
}

$loggedInUserId  = auth()->id();
$canEditClients  = auth()->user()->can('clients.edit');
$displayEditStyle = $canEditClients ? '' : 'display:none;';

$rows = [];

if (isset($client) && count($client)) {
    foreach ($client as $c) {
        $salesRepId       = $c->user_id;
        $fullNameSalesRep = 'Unassigned';

        if ($salesRepId) {
            if ($salesRepId == $loggedInUserId) {
                $fullNameSalesRep = 'Me';
            } elseif (isset($agentsById[$salesRepId])) {
                $agent            = $agentsById[$salesRepId];
                $fullNameSalesRep = standardize_name($agent->first_name . ' ' . $agent->last_name);
            }
        }

        $hashId  = $c->hash_id;
        $buttons =
            "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'><li style='$displayEditStyle'><a class='dropdown-item' href='" .
            url_to('customer-edit', $hashId) .
            "'>" .
            lang('Bonfire.edit') .
            '</a></li></ul></div>';

        $title     = esc(mb_strtoupper(shorten_title($c->title)));
        $titleLink = "<a href='" . url_to('customer-show', $hashId) . "'>" . $title . '</a>';

        $locationParts = [];
        if (!empty($c->place)) {
            $locationParts[] = standardize_name(esc($c->place));
        }
        if (!empty($c->city)) {
            $locationParts[] = standardize_name(esc($c->city));
        }
        if (!empty($c->zone)) {
            $locationParts[] = standardize_name(esc($c->zone));
        }
        if (!empty($c->wereda)) {
            $locationParts[] = standardize_name(esc($c->wereda));
        }
        if (!empty($c->address)) {
            $locationParts[] = esc($c->address);
        }
        $location   = trim(implode(' ', $locationParts));
        $createdRaw = date('Y-m-d', strtotime($c->created_at));

        $rows[] = [
            $titleLink,
            $c->tin,
            standardize_name(esc($c->contact_person)),
            $c->phone,
            $fullNameSalesRep,
            date('H:i - d-M-y', strtotime($c->created_at)),
            $buttons,
            $location,
            $createdRaw,
        ];
    }
}
?>

var dataSet = <?= json_encode($rows) ?>;

$(document).ready(function() {

var locationInput = document.getElementById('filters_location');
var searchInput = document.getElementById('filters_search');
var createdFromInput = document.getElementById('filters_created_from');
var createdToInput = document.getElementById('filters_created_to');
var regionSelect = document.getElementById('filters_region_id');
var filterForm = document.getElementById('clients-filter-form');
var agentSelect = document.getElementById('filters_agent_id');
var searchClearButton = document.getElementById('search-filter-clear');
var searchClearButtonMobile = document.getElementById('search-filter-clear-mobile');

if (agentSelect && typeof TomSelect !== 'undefined' && !agentSelect.tomselect) {
    new TomSelect(agentSelect, {
        controlClass: 'ts-control form-control form-control-sm',
        copyClassesToDropdown: false,
        allowEmptyOption: true,
    });
}

// Destroy any prior DataTable instance on this node before re-initializing.
// Matters because this whole partial gets re-swapped in via HTMX on every
// filter change — without this, listeners/instances can pile up over a session.
if ($.fn.DataTable.isDataTable('#allCustomersDatatable')) {
    $('#allCustomersDatatable').DataTable().destroy();
    $('#allCustomersDatatable').empty();
}

var allCustomersTable = new DataTable('#allCustomersDatatable', {

    columns: [
        { title: '<?= lang('Clients.labelClientNameOrPerson') ?>' },
        { title: '<?= lang('Clients.labelClientTIN') ?>' },
        { title: '<?= lang('Clients.labelClientContactPerson') ?>' },
        { title: '<?= lang('Clients.phone') ?>' },
        { title: '<?= lang('Clients.labelClientSalesAgent') ?>' },
        { title: '<?= lang('Clients.headingCreated') ?>' },
        { title: '<?= lang('Clients.labelAction') ?>', orderable: false, className: 'text-end' },
        { visible: false, searchable: false },
        { visible: false, searchable: false }
    ],
    pageLength: 25,
    layout: {
        topStart: {
            div: {
                html: '<div class="erp-bom-search">'
                    + '<i class="fas fa-magnifying-glass" aria-hidden="true"></i>'
                    + '<input type="text" id="customers_search" class="erp-bom-search__input" '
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
    data: dataSet
});

window.allCustomersTable = allCustomersTable;

// Client-side search (debounced) over the inline data set
var searchTimer;
$('#customers_search').on('input', function() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(function() {
        allCustomersTable.search($('#customers_search').val()).draw();
    }, 350);
});

// Enhance created date range with flatpickr-style pickers (similar to store requisitions filter)
if (typeof flatpickr !== 'undefined') {
    flatpickr('#filters_created_from', {
        enableTime: false,
        dateFormat: 'Y-m-d',
        disableMobile: 'true',
        locale: {
            firstDayOfWeek: 1,
        },
    });

    flatpickr('#filters_created_to', {
        enableTime: false,
        dateFormat: 'Y-m-d',
        disableMobile: 'true',
        locale: {
            firstDayOfWeek: 1,
        },
    });
}

function clearAllFilters() {
    if (window.allCustomersTable) {
        allCustomersTable.search('').draw();
    }
    if (searchInput) {
        searchInput.value = '';
    }
    if (regionSelect) {
        regionSelect.value = '';
    }
    if (agentSelect) {
        if (agentSelect.tomselect) {
            agentSelect.tomselect.setValue('', true);
        } else {
            agentSelect.value = '';
        }
    }
    if (locationInput) {
        locationInput.value = '';
    }
    if (createdFromInput) {
        createdFromInput.value = '';
    }
    if (createdToInput) {
        createdToInput.value = '';
    }

    if (filterForm) {
        filterForm.requestSubmit();
    }
}

if (searchClearButton) {
    searchClearButton.addEventListener('click', function() {
        clearAllFilters();
    });
}

if (searchClearButtonMobile) {
    searchClearButtonMobile.addEventListener('click', function() {
        clearAllFilters();
    });
}

var quickRangeButtons = document.querySelectorAll('[data-range-days]');
if (quickRangeButtons && filterForm && createdFromInput && createdToInput) {
    quickRangeButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            var days = parseInt(this.getAttribute('data-range-days'), 10);
            if (!days || days <= 0) {
                return;
            }

            var today = new Date();
            var toDate = new Date(today.getFullYear(), today.getMonth(), today.getDate());
            var fromDate = new Date(toDate.getFullYear(), toDate.getMonth(), toDate.getDate() - (days - 1));

            var toStr = toDate.toISOString().slice(0, 10);
            var fromStr = fromDate.toISOString().slice(0, 10);

            createdFromInput.value = fromStr;
            createdToInput.value = toStr;

            filterForm.requestSubmit();
        });
    });
}

});

</script>
