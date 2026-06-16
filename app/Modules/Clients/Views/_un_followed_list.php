<?php 
use Bonfire\Users\Models\UserModel;
$userModel = new UserModel();
?>

<div class="row mb-3 position-relative">
<div class="col-12 d-flex justify-content-end ">
    <button id="unfollowed-filter-toggle-button" class="btn filter-toggle-btn btn-outline-dark d-flex align-items-center rounded-pill" type="button" aria-label="Additional Filters">
        <i class="fas fa-sliders-h me-2"></i> Show filters
    </button>
</div>

<div id="unfollowed-filter-panel" class="d-none position-absolute top-100 start-0 w-100 w-md-75 w-lg-50 mt-2" style="z-index: 10;">
    <div class="card shadow-lg">
        <div class="card-body p-4">
            <h5 class="card-title mb-3"><?= lang('Clients.labelAdvancedSearch') ?> - Not followed up</h5>
            <form id="unfollowed-filter-form" method="get" hx-get="<?= $adminLink . 'unfollowed' ?>" hx-target="#unFollowed" hx-swap="innerHTML" autocomplete="off">
                <div class="row g-3">

                    <div class="col-12">
                        <label for="unfollowed_filters_search" class="form-label"><?= lang('Clients.labelSearch') ?></label>
                        <input type="text" id="unfollowed_filters_search" name="filters[search]" class="form-control" value="<?= esc($filters['search'] ?? '') ?>" placeholder="<?= lang('Clients.labelSearch') ?>">
                    </div>
<?php $showAgentFilter = auth()->user()->inGroup('admin', 'superadmin', 'manager', 'marketing', 'customersupport'); ?>

<div class="col-md-<?= $showAgentFilter ? '4' : '6' ?>">
                        <label for="unfollowed_filters_region_id" class="form-label"><?= lang('Clients.labelClientRegion') ?></label>
                        <select id="unfollowed_filters_region_id" name="filters[region_id]" class="form-select">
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
                        <label for="unfollowed_filters_agent_id" class="form-label"><?= lang('Clients.labelClientSalesAgent') ?></label>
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
                        <label for="unfollowed_filters_location" class="form-label"><?= lang('Clients.labelClientPlace') ?>/<?= lang('Clients.labelClientCity') ?></label>
                        <input type="text" id="unfollowed_filters_location" name="filters[location]" class="form-control" value="<?= esc($filters['location'] ?? '') ?>" placeholder="<?= lang('Clients.labelSearch') ?>">
                    </div>

                    <div class="col-12">
                        <label class="form-label"><?= lang('Clients.headingCreated') ?></label>
                        <div class="input-group">
                            <input type="text" id="unfollowed_filters_created_from" name="filters[created_from]" class="form-control" value="<?= esc($filters['created_from'] ?? '') ?>" placeholder="From" autocomplete="off">
                            <span class="input-group-text">to</span>
                            <input type="text" id="unfollowed_filters_created_to" name="filters[created_to]" class="form-control" value="<?= esc($filters['created_to'] ?? '') ?>" placeholder="To" autocomplete="off">
                        </div>
                        <div class="mt-2">
                            <div class="btn-group btn-group-sm" role="group" aria-label="Quick date ranges">
                                <button type="button" class="btn btn-outline-secondary" data-unfollowed-range-days="7">Last 7 days</button>
                                <button type="button" class="btn btn-outline-secondary" data-unfollowed-range-days="30">Last 30 days</button>
                                <button type="button" class="btn btn-outline-secondary" data-unfollowed-range-days="90">Last 3 months</button>
                                <button type="button" class="btn btn-outline-secondary" data-unfollowed-range-days="365">Last year</button>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 d-flex justify-content-end gap-2 pt-2">
                        <button type="submit" class="btn btn-primary px-4 rounded-pill"><?= lang('Clients.labelSearch') ?></button>
                        <button type="button" id="unfollowed-search-filter-clear" class="btn btn-light px-4 rounded-pill"><?= lang('Clients.labelClear') ?></button>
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
<table id="unFollowedListDatatable" class="table table-hover align-middle" width="100%" style="width:100%;"></table>
</div>
</div>
</div>


<script>

// Customers not followed-up
var dataSetCustomersNotFollowedUp = [
<?php if (isset($customersNotFollowedUp) && count($customersNotFollowedUp)): ?>


<?php foreach ($customersNotFollowedUp as $notFollowed): ?>

<?php
$user = $userModel->find($notFollowed['user_id']);

$loggedInUserId = auth()->id();

$salesRepId = $notFollowed['user_id'];

$fullNameSalesRep = ($loggedInUserId === $notFollowed['user_id']) ? 'Me' : 'Unassigned';


$fullNameSalesRep = 'Unassigned';

 if ($salesRepId) {
            if ($salesRepId == $loggedInUserId) {
                $fullNameSalesRep = 'Me';
            } else {
                
                $salesRep = $userModel->find($notFollowed['user_id']);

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

$id = $notFollowed['id']; // Original ID
$hashId = $notFollowed['hash_id']; // Original ID
$buttons =
    "<div class='dropdown'><button class='btn btn-default btn-sm dropdown-toggle btn-3-dots' type='button' data-bs-toggle='dropdown' aria-expanded='false'></button><ul class='dropdown-menu'><li style='$displayEdit'><a class='dropdown-item' href='" .
    url_to('customer-edit', $hashId) .
    "'>" .
    lang('Bonfire.edit') .
    '</a></li></ul></div>';
$title = esc(mb_strtoupper(shorten_title($notFollowed['title'])));
$titleLink = $title;
$titleLink =
    "<a href='" . url_to('customer-show', $hashId) . "'>" . $title . '</a>';
?>

<?php
echo 
' 
[ 
"' . $titleLink . '", 
"' . $notFollowed['tin'] . '",
"' . standardize_name(esc($notFollowed['contact_person'])) . '", 
"' . $notFollowed['phone'] . '", 
"' . $fullNameSalesRep . '",
"' . $buttons . '"],
'; 
?> 

<?php endforeach; ?>
<?php endif; ?>

];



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

if (unfollowedAgentSelect && typeof TomSelect !== 'undefined' && !unfollowedAgentSelect.tomselect) {
    new TomSelect(unfollowedAgentSelect, {
        controlClass: 'ts-control form-control',
        copyClassesToDropdown: false,
        allowEmptyOption: true,
    });
}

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
new DataTable('#unFollowedListDatatable', {
    columns: [
        { title: '<?= lang('Clients.labelClientNameOrPerson') ?>' },
        { title: '<?= lang('Clients.labelClientTIN') ?>' },
        { title: '<?= lang('Clients.labelClientContactPerson') ?>' },
        { title: '<?= lang('Clients.phone') ?>' },
        { title: '<?= lang('Clients.labelClientSalesAgent') ?>' },
        { title: 'Action' }
    ],
    pageLength: 25,
    layout: {
        topEnd: 'pageLength',
        topStart: {
            search: {
                placeholder: 'Search'
            }
        },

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
            if (unfollowedAgentSelect.tomselect) {
                unfollowedAgentSelect.tomselect.setValue('', true);
            } else {
                unfollowedAgentSelect.value = '';
            }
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

            var toStr = toDate.toISOString().slice(0, 10);
            var fromStr = fromDate.toISOString().slice(0, 10);

            unfollowedCreatedFromInput.value = fromStr;
            unfollowedCreatedToInput.value = toStr;

            if (unfollowedFilterForm) {
                unfollowedFilterForm.requestSubmit();
            }
        });
    });
}

});

</script>



