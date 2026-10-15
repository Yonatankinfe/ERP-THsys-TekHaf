<?php 
use App\Modules\StatusTracker\Models\StatusTrackerModel;
use Bonfire\Users\Models\UserModel;
use App\Modules\Clients\Models\ClientModel;
use App\Modules\Regions\Models\RegionsModel;

$userModel = new UserModel();
$statusTrackerModel = new StatusTrackerModel();
$clientModel = new ClientModel();
$regionsModel = new RegionsModel();
$regions = $regionsModel->orderBy('title', 'asc')->findAll();

?>


<div class="row mb-3 position-relative">
<div class="col-12 d-flex justify-content-end pt-3 pb-3">
    <button id="followed-filter-toggle-button" class="btn filter-toggle-btn btn-outline-dark d-flex align-items-center rounded-pill" type="button" aria-label="Additional Filters">
        <i class="fas fa-sliders-h me-2"></i> Show filters
    </button>
</div>

<div id="followed-filter-panel" class="d-none position-absolute top-100 end-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
    <div class="card shadow-lg">
        <div class="card-body p-4">
            <h5 class="card-title mb-3"><?= lang('Clients.labelAdvancedSearch') ?> - Followed up</h5>
            <form id="followed-filter-form" method="get" hx-get="<?= $adminLink . 'followedup' ?>" hx-target="#followedUp" hx-swap="innerHTML" autocomplete="off">
                <div class="row g-3">

                    <div class="col-12">
                        <label for="followed_filters_search" class="form-label"><?= lang('Clients.labelSearch') ?></label>
                        <input type="text" id="followed_filters_search" name="filters[search]" class="form-control" value="<?= esc($filters['search'] ?? '') ?>" placeholder="<?= lang('Clients.labelSearch') ?>">
                    </div>
<?php $showAgentFilter = auth()->user()->inGroup('admin', 'superadmin', 'manager', 'marketing', 'customersupport'); ?>

<div class="col-md-<?= $showAgentFilter ? '4' : '6' ?>">
                        <label for="followed_filters_region_id" class="form-label"><?= lang('Clients.labelClientRegion') ?></label>
                        <select id="followed_filters_region_id" name="filters[region_id]" class="form-select">
                            <option value="">Any</option>
                            <?php if (isset($regions) && count($regions)): ?>
                                <?php foreach ($regions as $region): ?>
                                    <option value="<?= $region->id ?>" <?php if (!empty($filters['region_id']) && (int) $filters['region_id'] === (int) $region->id): ?>selected<?php endif; ?>>
                                        <?= mb_strtoupper(mb_strtolower($region->title)) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <?php if ($showAgentFilter): ?>

                    <div class="col-md-4">
                        <label for="followed_filters_agent_id" class="form-label"><?= lang('Clients.labelClientSalesAgent') ?></label>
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
                            <label for="followed_filters_status" class="form-label"><?= lang('Clients.labelClientStatus') ?></label>
                        <select id="followed_filters_status" name="filters[status]" class="form-select">
                            <option value="">Any</option>
                            <option value="in_progress" <?php if (($filters['status'] ?? '') === 'in_progress'): ?>selected<?php endif; ?>>In progress</option>
                            <option value="completed" <?php if (($filters['status'] ?? '') === 'completed'): ?>selected<?php endif; ?>>Completed</option>
                            <option value="on_hold" <?php if (($filters['status'] ?? '') === 'on_hold'): ?>selected<?php endif; ?>>On hold</option>
                            <option value="failed" <?php if (($filters['status'] ?? '') === 'failed'): ?>selected<?php endif; ?>>Failed</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label"><?= lang('Clients.labelClientNextFollowUpDate') ?></label>
                        <div class="input-group">
                            <input type="text" id="followed_filters_date_from" name="filters[date_from]" class="form-control" value="<?= esc($filters['date_from'] ?? '') ?>" placeholder="From" autocomplete="off">
                            <span class="input-group-text">to</span>
                            <input type="text" id="followed_filters_date_to" name="filters[date_to]" class="form-control" value="<?= esc($filters['date_to'] ?? '') ?>" placeholder="To" autocomplete="off">
                        </div>
                        <div class="mt-2">
                            <div class="btn-group btn-group-sm" role="group" aria-label="Quick date ranges">
                                <button type="button" class="btn btn-outline-secondary" data-followed-range-days="7">Last 7 days</button>
                                <button type="button" class="btn btn-outline-secondary" data-followed-range-days="30">Last 30 days</button>
                                <button type="button" class="btn btn-outline-secondary" data-followed-range-days="90">Last 3 months</button>
                                <button type="button" class="btn btn-outline-secondary" data-followed-range-days="365">Last year</button>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 d-flex justify-content-end gap-2 pt-2">
                        <button type="submit" class="btn btn-primary px-4 rounded-pill"><?= lang('Clients.labelSearch') ?></button>
                        <button type="button" id="followed-search-filter-clear" class="btn btn-light px-4 rounded-pill"><?= lang('Clients.labelClear') ?></button>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>
</div>

<div class="row">
<div class="col-12">
<div class="table-responsive">
<table id="customersFollowedUpDatatable" class="table table-hover align-middle" width="100%" style="width:100%;"></table>
</div>
</div>
</div>


<script>


// Customers followed-up
var dataSetCustomersFollowedUp = [
<?php if (isset($customersFollowedUp) && count($customersFollowedUp)): ?>
<?php $clientResults = []; ?>

<?php foreach ($customersFollowedUp as $followed): ?>

<?php
$user = $userModel->find($followed->user_id);

$loggedInUserId = auth()->id();

$salesRepId = $followed->user_id;

$fullNameSalesRep = ($loggedInUserId === $followed->user_id) ? 'Me' : 'Unassigned';


$fullNameSalesRep = 'Unassigned';

 if ($salesRepId) {
            if ($salesRepId == $loggedInUserId) {
                $fullNameSalesRep = 'Me';
            } else {
                
                $salesRep = $userModel->find($followed->user_id);

                if ($salesRep) {
                    $fullNameSalesRep = $user->first_name . ' ' . $user->last_name;
                    $fullNameSalesRep = standardize_name($fullNameSalesRep);
                }
            }
        }


if (auth()->user()->can('clients.edit')) {
    $displayEdit = '';
} else {
    $displayEdit = 'display:none;';
}

$id = $followed->id; // Original ID
$hashId = $followed->hash_id; // Original ID
$buttons =
    "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'><li style='$displayEdit'><a class='dropdown-item' href='" .
    url_to('customer-edit', $hashId) .
    "'>" .
    lang('Bonfire.edit') .
    '</a></li></ul></div>';
$title = esc(mb_strtoupper(shorten_title($followed->title)));
$titleLink = $title;
$titleLink =
    "<a href='" . url_to('customer-show', $hashId) . "'>" . $title . '</a>';

$createdAt = $statusTrackerModel->getLatestCreatedAt('client', $id);
$nextFollowUpDate = $statusTrackerModel->getLatestNextFollowUpDate('client', $id, $createdAt);
$status = getFollowUpStatus($nextFollowUpDate);
?>

<?php
echo 
' 
[ 
"' . $titleLink . '", 
"' . $followed->phone . '",
"' . $nextFollowUpDate . '", 
"' . $fullNameSalesRep . '",
"' . $createdAt . '", 
"' . $status . '",
"' . $buttons . '",
"' . ($clientModel->find($id)->region_id ?? '') . '"],
'; 
?> 

<?php endforeach; ?>
<?php endif; ?>

];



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

if (followedAgentSelect && typeof TomSelect !== 'undefined' && !followedAgentSelect.tomselect) {
    new TomSelect(followedAgentSelect, {
        controlClass: 'ts-control form-control',
        copyClassesToDropdown: false,
        allowEmptyOption: true,
    });
}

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
var customersFollowedUpTable = new DataTable('#customersFollowedUpDatatable', {
    columns: [
        { title: '<?= lang('Clients.labelClientNameOrPerson') ?>' },
        { title: '<?= lang('Clients.phone') ?>' },
             
        { title: '<?= lang('Clients.labelClientNextFollowUpDate') ?>' },
        { title: '<?= lang('Clients.labelClientSalesAgent') ?>' },   
        { title: '<?= lang('Clients.headingCreated') ?>' },
        { title: '<?= lang('Clients.labelClientStatus') ?>' },
        { title: 'Action' },
        { visible: false, searchable: false } 
    ],
    pageLength: 25,
    layout: {
        topStart: {
            search: {
                placeholder: 'Search'
            }
        },
        topEnd: 'pageLength',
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

            var toStr = toDate.toISOString().slice(0, 10);
            var fromStr = fromDate.toISOString().slice(0, 10);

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
            if (followedAgentSelect.tomselect) {
                followedAgentSelect.tomselect.setValue('', true);
            } else {
                followedAgentSelect.value = '';
            }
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

</script>



