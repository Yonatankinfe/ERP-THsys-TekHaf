<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
<?= file_get_contents(APPPATH . 'Modules/Crm/Views/aftersales/assets/css/form.css') ?>
</style>


<x-page-head>
<div class="row">
    <div class="col">
        <a href="<?= $backLink ?>" class="back">&larr; Back</a>
        <h3>After Sales Request</h3>
    </div>
    <div class="col-auto">
        <?= renderStepper('draft', 'after_sales_service') ?>
    </div>
</div>
</x-page-head>

<!-- Content grid -->
<div class="content-grid">

    <!-- Left: Form + Activity -->
    <div>
        <form id="asc-form" autocomplete="off">
            <input type="hidden" id="input_request_type" value="">
            <input type="hidden" id="input_priority" value="Medium">
            <input type="hidden" id="input_status" value="Open">

            <div class="form-card">

                <!-- ① Customer & Vehicle ───────────────────────── -->
                <div class="form-section" id="sec-1">
                    <div class="section-hd">
                        <div class="section-hd-left">
                            <div class="section-icon"><i class="fa-solid fa-user"></i></div>
                            <span class="section-title">Customer &amp; Vehicle</span>
                        </div>
                        <span class="section-step-badge" id="step-1-badge">
                            <i class="fa-regular fa-circle"></i> Step 1 of 4
                        </span>
                    </div>

                    <div class="grid-2">
                        <div class="field-wrap">
                            <label class="field-label" for="customer_search">
                                Customer <span class="req" title="Required"></span>
                            </label>
                            <input type="text" id="customer_search" class="field-input"
                                   placeholder="Search customers…" autocomplete="off">
                            <input type="hidden" id="customer_id" name="customer_id" value="">
                        </div>

                        <div class="field-wrap">
                            <label class="field-label" for="vehicle_id">
                                Vehicle <span class="req" title="Required"></span>
                            </label>
                            <select name="vehicle_id"
                                    id="vehicle_id"
                                    class="field-select">
                                <option value="">Select vehicle…</option>
                                <?php foreach ($vehicles as $v) : ?>
                                    <option
                                        value="<?= esc($v->id) ?>"
                                        data-make="<?= esc($v->brand ?? '') ?>"
                                        data-model="<?= esc($v->model ?? '') ?>"
                                        data-year="<?= esc($v->year ?? '') ?>"
                                        data-plate="<?= esc($v->plate_number ?? '—') ?>"
                                        data-chassis="<?= esc($v->chassis_number ?? '—') ?>"
                                        data-engine="<?= esc($v->engine_number ?? '—') ?>"
                                        data-vtype="<?= esc($v->vehicle_type ?? '') ?>"
                                        data-vstatus="<?= esc($v->status ?? '') ?>">
                                        <?= esc(trim(($v->brand ?? '') . ' ' . ($v->model ?? '') . ' — ' . ($v->plate_number ?? ''))) ?>
                                    </option>
                                <?php endforeach ?>
                            </select>
                        </div>
                    </div>

                    <p class="field-help mt-14">
                        Select the vehicle — warranty and service history will appear in the sidebar once selected.
                    </p>
                </div>

                <!-- ② Case classification ──────────────────────── -->
                <div class="form-section" id="sec-2">
                    <div class="section-hd">
                        <div class="section-hd-left">
                            <div class="section-icon"><i class="fa-solid fa-tag"></i></div>
                            <span class="section-title">Case Classification</span>
                        </div>
                        <span class="section-step-badge" id="step-2-badge">
                            <i class="fa-regular fa-circle"></i> Step 2 of 4
                        </span>
                    </div>

                    <label class="field-label" style="margin-bottom:8px;">
                        Request type <span class="req" title="Required"></span>
                    </label>
                    <div class="seg-wrap" id="type-group" role="group" aria-label="Request type">
                        <button type="button" class="seg-btn" id="type-Warranty" onclick="selectType('Warranty')">
                            <i class="fa-solid fa-shield-halved"></i> Warranty
                        </button>
                        <button type="button" class="seg-btn" id="type-Service" onclick="selectType('Service')">
                            <i class="fa-solid fa-screwdriver-wrench"></i> Service
                        </button>
                        <button type="button" class="seg-btn" id="type-Complaint" onclick="selectType('Complaint')">
                            <i class="fa-solid fa-triangle-exclamation"></i> Complaint
                        </button>
                    </div>

                    <div class="grid-2 mt-18">
                        <div>
                            <label class="field-label" style="margin-bottom:8px;">Priority</label>
                            <div class="seg-wrap" role="group" aria-label="Priority">
                                <button type="button" class="seg-btn" id="prio-Low" onclick="selectPriority('Low')">
                                    <i class="fa-solid fa-arrow-down"></i> Low
                                </button>
                                <button type="button" class="seg-btn active-medium" id="prio-Medium" onclick="selectPriority('Medium')">
                                    <i class="fa-solid fa-minus"></i> Medium
                                </button>
                                <button type="button" class="seg-btn" id="prio-High" onclick="selectPriority('High')">
                                    <i class="fa-solid fa-arrow-up"></i> High
                                </button>
                                <button type="button" class="seg-btn" id="prio-Urgent" onclick="selectPriority('Urgent')">
                                    <i class="fa-solid fa-bolt"></i> Urgent
                                </button>
                            </div>
                        </div>

                        <div>
                            <label class="field-label" style="margin-bottom:8px;">Status</label>
                            <div class="seg-wrap" role="group" aria-label="Status">
                                <button type="button" class="seg-btn active-open" id="status-Open" onclick="selectStatus('Open')">
                                    <i class="fa-solid fa-circle-dot"></i> Open
                                </button>
                                <button type="button" class="seg-btn" id="status-In Progress" onclick="selectStatus('In Progress')">
                                    <i class="fa-solid fa-spinner"></i> In Progress
                                </button>
                                <button type="button" class="seg-btn" id="status-Closed" onclick="selectStatus('Closed')">
                                    <i class="fa-solid fa-circle-check"></i> Closed
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ③ Scheduling ───────────────────────────────── -->
                  <div class="form-section" id="sec-3">
                      <div class="section-hd">
                          <div class="section-hd-left">
                              <div class="section-icon"><i class="fa-solid fa-calendar-days"></i></div>
                              <span class="section-title">Scheduling</span>
                          </div>
                          <span class="section-step-badge" id="step-3-badge">
                              <i class="fa-regular fa-circle"></i> Step 3 of 4
                          </span>
                      </div>

                      <div class="grid-2">
                          <div class="field-wrap">
                              <label class="field-label" for="request_date">
                                  Request date <span class="req" title="Required"></span>
                              </label>
                              <input type="text" id="request_date" class="field-input"
                                    placeholder="Select date…"
                                    value="<?= date('Y-m-d') ?>">
                          </div>

                          <div class="field-wrap">
                              <label class="field-label" for="assigned_staff">
                                  Assigned staff <span class="req" title="Required"></span>
                              </label>
                              <select id="assigned_staff" name="assigned_staff_id" class="field-select">
                                  <option value="">Search for staff…</option>
                                  <?php foreach ($staffMembers as $staff) : ?>
                                      <option value="<?= esc($staff->id) ?>"
                                              data-employee-id="<?= esc($staff->employee_id ?? '') ?>"
                                              data-employee-code="<?= esc($staff->employee_code ?? '') ?>"
                                              data-job-title="<?= esc($staff->job_title ?? '') ?>"
                                              data-first-name="<?= esc($staff->first_name ?? '') ?>"
                                              data-last-name="<?= esc($staff->last_name ?? '') ?>">
                                          <?= esc(trim($staff->first_name . ' ' . $staff->last_name)) ?>
                                          <?= $staff->employee_code ? ' (' . esc($staff->employee_code) . ')' : '' ?>
                                      </option>
                                  <?php endforeach ?>
                              </select>
                          </div>
                      </div>
                  </div>

                <!-- ④ Problem description ──────────────────────── -->
                <div class="form-section" id="sec-4">
                    <div class="section-hd">
                        <div class="section-hd-left">
                            <div class="section-icon"><i class="fa-solid fa-file-lines"></i></div>
                            <span class="section-title">Problem Description</span>
                        </div>
                        <span class="section-step-badge" id="step-4-badge">
                            <i class="fa-regular fa-circle"></i> Step 4 of 4
                        </span>
                    </div>

                    <label class="field-label" for="description">
                        Describe the issue <span class="req" title="Required"></span>
                    </label>
                    <textarea id="description" class="field-textarea"
                              placeholder="Describe the customer issue, tractor problem, service request, or complaint in detail…"
                              oninput="updateCharCount()"></textarea>
                    <div class="char-counter"><span id="char-count">0</span> characters</div>
                </div>

                <!-- Footer / actions -->
                <div class="form-footer">
                    <div class="completion-meter">
                        <div class="completion-label">
                            <span id="completion-text">1 of 5 required fields complete</span>
                        </div>
                        <div class="meter-track">
                            <div class="meter-fill" id="completion-fill" style="width:20%"></div>
                        </div>
                    </div>
                    <div class="footer-btns">
                        <button type="submit" class="rounded-pill btn-primary">
                             Save case
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <!-- ══ Activity Feed ═════════════════════════════════ -->
        <div class="activity-card">
            <div class="activity-card-hd">
                <div class="activity-card-hd-left">
                    <div class="section-icon"><i class="fa-solid fa-timeline"></i></div>
                    <h3>Activity</h3>
                </div>
            </div>

            <div class="feed-filter-bar">
                <button class="feed-pill active" onclick="filterFeed('all',this)">All</button>
                <button class="feed-pill" onclick="filterFeed('comment',this)">Comments</button>
                <button class="feed-pill" onclick="filterFeed('status',this)">Status Changes</button>
                <button class="feed-pill" onclick="filterFeed('system',this)">System</button>
            </div>

            <div class="feed-body" id="asc-feed"></div>

            <div class="activity-footer">
                <div class="staff-avatar" style="width:28px;height:28px;font-size:10px;flex-shrink:0;">YA</div>
                <input type="text" id="asc-note-input" class="note-input" placeholder="Add a note or comment…">
                <button type="button" class="btn-primary" style="padding:8px 15px; font-size:12.5px;"
                        onclick="ascAddNote()">
                    <i class="fa-solid fa-paper-plane"></i> Send
                </button>
            </div>
        </div>

    </div><!-- /left col -->

    <!-- ══ Sidebar ════════════════════════════════════════ -->
    <div class="right-col">

        <!-- Customer snapshot -->
        <div class="snap-card">
            <div class="snap-card-hd">
                <i class="fa-solid fa-id-badge"></i>
                <span>Customer</span>
            </div>
            <div class="snap-card-body" id="customer-snapshot">
                <div class="snap-empty">
                    <i class="fa-solid fa-circle-user"></i>
                    <p>Select a customer to see their contact and account details here.</p>
                </div>
            </div>
        </div>

        <!-- Vehicle snapshot -->
        <div class="snap-card">
            <div class="snap-card-hd">
                <i class="fa-solid fa-tractor"></i>
                <span>Vehicle</span>
            </div>
            <div class="snap-card-body" id="vehicle-snapshot">
                <div class="snap-empty">
                    <i class="fa-solid fa-tractor"></i>
                    <p>Select a tractor to see its chassis, engine, and condition here.</p>
                </div>
            </div>
        </div>

    </div><!-- /sidebar -->

</div><!-- /content-grid -->

<script>
/* ════════════════════════════════════════════
   FLATPICKR INITIALIZATION
   ════════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', function() {
    // Initialize Flatpickr on the request date field
    const requestDateInput = document.getElementById('request_date');
    
    if (requestDateInput) {
        <?php
        $today = date('Y-m-d');
        $startDate = date('Y-m-d', strtotime("-5 years"));
        $endDate = date('Y-m-d', strtotime("+1 year"));
        ?>
        
        flatpickr(requestDateInput, {
            enableTime: false,
            dateFormat: "Y-m-d",
            minDate: "<?= $startDate ?>",
            maxDate: "<?= $endDate ?>",
            defaultDate: "<?= $today ?>",
            disableMobile: true,
            locale: {
                firstDayOfWeek: 1,
                weekdays: {
                    shorthand: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
                    longhand: ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday']
                },
                months: {
                    shorthand: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                    longhand: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December']
                }
            },
            onChange: function(selectedDates, dateStr, instance) {
                // Trigger completion recalculation when date changes
                recalcCompletion();
            },
            onReady: function(selectedDates, dateStr, instance) {
                console.log('Flatpickr initialized successfully');
            }
        });
        
        console.log('Flatpickr attached to request_date field');
    } else {
        console.error('Request date input not found!');
    }
});

/* ════════════════════════════════════════════
   DEBUG INFO
   ════════════════════════════════════════════ */
console.log('=== After Sales Form Debug ===');
console.log('Admin Link: <?= $adminLink ?>');
console.log('Client Autocomplete URL: <?= $adminLink ?>clientAutocomplete');
console.log('jQuery version:', $.fn.jquery);

/* ════════════════════════════════════════════
   CUSTOMER AUTOCOMPLETE  (using jQuery UI)
   ════════════════════════════════════════════ */
$(document).ready(function() {
    // First, check if jQuery is loaded
    if (typeof jQuery === 'undefined') {
        console.error('jQuery is not loaded!');
        return;
    }
    
    // Check if jQuery UI is loaded, if not load it
    if (typeof $.ui === 'undefined' || typeof $.ui.autocomplete === 'undefined') {
        console.log('Loading jQuery UI...');
        $.getScript('https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js')
            .done(function() {
                console.log('jQuery UI loaded successfully');
                // Add CSS after script loads
                if (!$('link[href*="jquery-ui.min.css"]').length) {
                    $('head').append(
                        '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">'
                    );
                }
                // Initialize autocomplete after loading
                initCustomerAutocomplete();
            })
            .fail(function() {
                console.error('Failed to load jQuery UI');
                // Try alternative approach
                initCustomerAutocompleteFallback();
            });
    } else {
        // jQuery UI is already loaded
        console.log('jQuery UI already loaded');
        initCustomerAutocomplete();
    }

    function initCustomerAutocomplete() {
        console.log('Initializing customer autocomplete...');
        
        // Check if the input exists
        var $input = $("#customer_search");
        if ($input.length === 0) {
            console.error('Customer search input not found!');
            return;
        }
        
        // Initialize autocomplete
        $input.autocomplete({
            source: function(request, response) {
                console.log('Autocomplete source called with term:', request.term);
                
                // Don't search if term is too short
                if (!request.term || request.term.length < 2) {
                    response([]);
                    return;
                }
                
                var ajaxUrl = "<?= $adminLink ?>clientAutocomplete";
                console.log('AJAX URL:', ajaxUrl);
                
                $.ajax({
                    url: ajaxUrl,
                    type: "GET",
                    dataType: "json",
                    data: { term: request.term },
                    success: function(data) {
                        console.log('AJAX success, received data:', data);
                        if (Array.isArray(data) && data.length > 0) {
                            var mappedData = $.map(data, function(item) {
                                return {
                                    label: item.title,
                                    value: item.value,
                                    id: item.id,
                                    tin: item.tin,
                                    phone: item.phone,
                                    place: item.place,
                                    contact_person: item.contact_person
                                };
                            });
                            console.log('Mapped data:', mappedData);
                            response(mappedData);
                        } else {
                            console.log('No data received or empty array');
                            response([]);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX error:', status, error);
                        console.error('Response:', xhr.responseText);
                        response([]);
                    }
                });
            },
            minLength: 2,
            select: function(event, ui) {
                console.log('Item selected:', ui.item);
                $("#customer_search").val(ui.item.value);
                $("#customer_id").val(ui.item.id);
                renderCustomerSnapshot(ui.item);
                recalcCompletion();
                return false;
            }
        })
        // Custom render for autocomplete items
        .autocomplete("instance")._renderItem = function(ul, item) {
            return $("<li>")
                .append(
                    "<div class='ts-option-row'>"
                    + "<span class='ts-option-name'>" + item.value + "</span>"
                    + "<span class='ts-option-meta'>"
                    + (item.place && item.place !== '—' ? item.place + " &nbsp;·&nbsp; " : "")
                    + (item.phone && item.phone !== '—' ? item.phone : "")
                    + "</span></div>"
                )
                .appendTo(ul);
        };
        
        console.log('Autocomplete initialized successfully');
    }
    
    // Fallback if jQuery UI fails to load
    function initCustomerAutocompleteFallback() {
        console.log('Using fallback autocomplete...');
        var $input = $("#customer_search");
        if ($input.length === 0) return;
        
        $input.on('keyup', function() {
            var term = $(this).val();
            if (term.length < 2) {
                $('#customer-autocomplete-results').remove();
                return;
            }
            
            $.ajax({
                url: "<?= $adminLink ?>clientAutocomplete",
                type: "GET",
                dataType: "json",
                data: { term: term },
                success: function(data) {
                    // Remove old results
                    $('#customer-autocomplete-results').remove();
                    
                    if (!data || data.length === 0) return;
                    
                    // Create results container
                    var $results = $('<div id="customer-autocomplete-results" style="position:absolute;z-index:1000;background:white;border:1px solid #ddd;max-height:200px;overflow-y:auto;width:' + $input.outerWidth() + 'px;"></div>');
                    
                    $.each(data, function(i, item) {
                        var $item = $('<div style="padding:8px 12px;cursor:pointer;border-bottom:1px solid #f0f0f0;"></div>')
                            .text(item.title)
                            .data('item', item)
                            .on('click', function() {
                                var selectedItem = $(this).data('item');
                                $input.val(selectedItem.value);
                                $("#customer_id").val(selectedItem.id);
                                renderCustomerSnapshot(selectedItem);
                                recalcCompletion();
                                $('#customer-autocomplete-results').remove();
                            })
                            .on('mouseenter', function() {
                                $(this).css('background', '#f0f0f0');
                            })
                            .on('mouseleave', function() {
                                $(this).css('background', 'white');
                            });
                        $results.append($item);
                    });
                    
                    // Position and show results
                    var offset = $input.offset();
                    $results.css({
                        top: offset.top + $input.outerHeight(),
                        left: offset.left
                    });
                    $('body').append($results);
                }
            });
        });
        
        // Close results on blur
        $(document).on('click', function() {
            setTimeout(function() {
                $('#customer-autocomplete-results').remove();
            }, 200);
        });
    }
});

/* ════════════════════════════════════════════
   REQUEST TYPE
   ════════════════════════════════════════════ */
function selectType(val) {
    document.querySelectorAll('[id^="type-"]').forEach(function(b) {
        b.classList.remove('active-type', 'seg-invalid');
    });
    var btn = document.getElementById('type-' + val);
    if (btn) btn.classList.add('active-type');
    document.getElementById('input_request_type').value = val;
    recalcCompletion();
}

/* ════════════════════════════════════════════
   PRIORITY
   ════════════════════════════════════════════ */
var PRIO_CLS = { Low:'active-low', Medium:'active-medium', High:'active-high', Urgent:'active-urgent' };

function selectPriority(val) {
    document.querySelectorAll('[id^="prio-"]').forEach(function(b) {
        Object.values(PRIO_CLS).forEach(function(c) { b.classList.remove(c); });
    });
    var btn = document.getElementById('prio-' + val);
    if (btn) btn.classList.add(PRIO_CLS[val]);
    document.getElementById('input_priority').value = val;
}

/* ════════════════════════════════════════════
   STATUS
   ════════════════════════════════════════════ */
var STAT_CLS = { Open:'active-open', 'In Progress':'active-progress', Closed:'active-closed' };

function selectStatus(val) {
    document.querySelectorAll('[id^="status-"]').forEach(function(b) {
        Object.values(STAT_CLS).forEach(function(c) { b.classList.remove(c); });
    });
    var id = 'status-' + val;
    var btn = document.getElementById(id);
    if (btn) btn.classList.add(STAT_CLS[val]);
    document.getElementById('input_status').value = val;
}

/* ════════════════════════════════════════════
   CHAR COUNTER
   ════════════════════════════════════════════ */
function updateCharCount() {
    document.getElementById('char-count').textContent =
        document.getElementById('description').value.length;
    recalcCompletion();
}

/* ════════════════════════════════════════════
   COMPLETION METER
   ════════════════════════════════════════════ */
function recalcCompletion() {
    var c1 = document.getElementById('customer_id').value;
    var c2 = document.getElementById('vehicle_id').value;
    var c3 = document.getElementById('input_request_type').value;
    var c4 = document.getElementById('request_date').value;
    var c5 = document.getElementById('description').value.trim();

    var fields = [c1, c2, c3, c4, c5];
    var done = fields.filter(function(v) { return v && v.length > 0; }).length;
    var total = fields.length;

    document.getElementById('completion-text').textContent =
        done + ' of ' + total + ' required fields complete';
    document.getElementById('completion-fill').style.width =
        Math.round((done / total) * 100) + '%';

    /* Section states */
    setSectionState('sec-1', 'step-1-badge', (c1 || c2), (c1 && c2));
    setSectionState('sec-2', 'step-2-badge', c3, c3);
    setSectionState('sec-3', 'step-3-badge', c4, c4);
    setSectionState('sec-4', 'step-4-badge', c5.length > 0, c5.length >= 20);
}

function setSectionState(secId, badgeId, isActive, isDone) {
    var sec = document.getElementById(secId);
    var badge = document.getElementById(badgeId);
    if (!sec || !badge) return;

    sec.classList.remove('sec-active', 'sec-done');
    if (isDone) {
        sec.classList.add('sec-done');
        badge.innerHTML = '<i class="fa-solid fa-circle-check"></i> Complete';
    } else if (isActive) {
        sec.classList.add('sec-active');
    }
}

/* ════════════════════════════════════════════
   VEHICLE TOMSELECT
   ════════════════════════════════════════════ */
// Initialize TomSelect for vehicles
if (typeof TomSelect !== 'undefined') {
    try {
        new TomSelect('#vehicle_id', {
            maxOptions: 2000,
            placeholder: 'Search vehicles…',
            plugins: ['clear_button'],
            sortField: [{ field: 'text', direction: 'asc' }],
            searchField: ['text', 'data-make', 'data-model', 'data-plate', 'data-chassis'],
            render: {
                option: function(data, escape) {
                    var opt = document.querySelector(
                        '#vehicle_id option[value="' + escape(data.value) + '"]'
                    );
                    var make = opt ? opt.getAttribute('data-make') : '';
                    var model = opt ? opt.getAttribute('data-model') : '';
                    var plate = opt ? opt.getAttribute('data-plate') : '';
                    var chassis = opt ? opt.getAttribute('data-chassis') : '';
                    var vstatus = opt ? opt.getAttribute('data-vstatus') : '';
                    var year = opt ? opt.getAttribute('data-year') : '';

                    var chipMap = {
                        'active': 'ts-chip-active',
                        'sold': 'ts-chip-sold',
                        'in_repair': 'ts-chip-in_repair',
                        'retired': 'ts-chip-retired'
                    };
                    var chipCls = chipMap[vstatus] || 'ts-chip-sold';
                    var chipLbl = vstatus ? vstatus.replace('_', ' ') : '';

                    var displayText = escape(data.text);

                    return '<div class="ts-option-row">'
                        + '<span class="ts-option-name">' + displayText + '</span>'
                        + '<span class="ts-option-meta">'
                        + (year ? escape(year) + ' &nbsp;·&nbsp; ' : '')
                        + (plate ? escape(plate) + ' &nbsp;·&nbsp; ' : '')
                        + (chassis ? escape(chassis) + ' &nbsp;·&nbsp; ' : '')
                        + (chipLbl ? '<span class="ts-chip ' + chipCls + '">' + chipLbl + '</span>' : '')
                        + '</span>'
                        + '</div>';
                }
            },
            onChange: function() {
                renderVehicleSnapshot();
                recalcCompletion();
            }
        });
        console.log('Vehicle TomSelect initialized successfully');
    } catch(e) {
        console.error('Vehicle TomSelect error:', e);
    }
} else {
    console.error('TomSelect library not loaded!');
}

/* ════════════════════════════════════════════
   SIDEBAR SNAPSHOTS
   ════════════════════════════════════════════ */
function renderCustomerSnapshot(item) {
    var target = document.getElementById('customer-snapshot');
    if (!item) {
        target.innerHTML =
            '<div class="snap-empty"><i class="fa-solid fa-circle-user"></i>'
            + '<p>Select a customer to see their contact and account details here.</p></div>';
        return;
    }

    target.innerHTML =
        '<div class="snap-name">' + item.value + '</div>'
        + '<div class="kv-row"><span class="kv-label">Phone</span><span class="kv-value kv-mono">' + (item.phone || '—') + '</span></div>'
        + '<div class="kv-row"><span class="kv-label">TIN</span><span class="kv-value kv-mono">' + (item.tin || '—') + '</span></div>'
        + '<div class="kv-row"><span class="kv-label">Place</span><span class="kv-value">' + (item.place || '—') + '</span></div>'
        + '<div class="kv-row"><span class="kv-label">Contact Person</span><span class="kv-value">' + (item.contact_person || '—') + '</span></div>';
}

function renderVehicleSnapshot() {
    var sel = document.getElementById('vehicle_id');
    var target = document.getElementById('vehicle-snapshot');
    var opt = sel ? sel.options[sel.selectedIndex] : null;

    if (!opt || !opt.value) {
        target.innerHTML =
            '<div class="snap-empty"><i class="fa-solid fa-tractor"></i>'
            + '<p>Select a vehicle to see its plate, chassis, engine and condition here.</p></div>';
        return;
    }

    var make = opt.getAttribute('data-make') || '';
    var model = opt.getAttribute('data-model') || '';
    var year = opt.getAttribute('data-year') || '';
    var plate = opt.getAttribute('data-plate') || '—';
    var chassis = opt.getAttribute('data-chassis') || '—';
    var engine = opt.getAttribute('data-engine') || '—';
    var vtype = opt.getAttribute('data-vtype') || '';
    var vstatus = opt.getAttribute('data-vstatus') || '';

    var chipMap = { active:'chip-active', sold:'chip-sold', in_repair:'chip-repair', retired:'chip-retired' };
    var chipCls = chipMap[vstatus] || 'chip-sold';
    var chipLbl = vstatus ? vstatus.replace('_', ' ') : '—';
    var chipHtml = vstatus
        ? '<span class="chip ' + chipCls + '">' + chipLbl + '</span>'
        : '—';

    var heading = [make, model, year].filter(Boolean).join(' ');

    target.innerHTML =
        '<div class="snap-name">' + heading + '</div>'
        + '<div class="kv-row"><span class="kv-label">Plate</span><span class="kv-value kv-mono">' + plate + '</span></div>'
        + '<div class="kv-row"><span class="kv-label">Chassis</span><span class="kv-value kv-mono">' + chassis + '</span></div>'
        + '<div class="kv-row"><span class="kv-label">Engine</span><span class="kv-value kv-mono">' + engine + '</span></div>'
        + (vtype ? '<div class="kv-row"><span class="kv-label">Type</span><span class="kv-value">' + vtype + '</span></div>' : '')
        + '<div class="kv-row"><span class="kv-label">Status</span><span class="kv-value">' + chipHtml + '</span></div>';
}

/* ════════════════════════════════════════════
   ACTIVITY FEED
   ════════════════════════════════════════════ */
var ascEvents = [
    { type:'system',  dot:'d-blue',   icon:'fa-circle-plus',   actor:'System', action:'case created', tag:null, time:'Today, 09:14 AM', detail:null, date:'Today' },
    { type:'system',  dot:'d-blue',   icon:'fa-user-check',    actor:'System', action:'assigned to', tag:{l:'Yonas Alemu', c:'fb-blue'}, time:'Today, 09:14 AM', detail:null, date:'Today' },
    { type:'status',  dot:'d-amber',  icon:'fa-sliders',       actor:'Yonas Alemu', action:'changed priority to', tag:{l:'High', c:'fb-red'}, time:'Today, 09:22 AM', detail:null, date:'Today' },
    { type:'comment', dot:'d-gray',   icon:'fa-comment',       actor:'Yonas Alemu', action:'added a comment', tag:null, time:'Today, 09:35 AM', detail:'Customer called — confirming tractor model and chassis number. Will send technician for initial inspection by end of day.', date:'Today' },
    { type:'status',  dot:'d-amber',  icon:'fa-spinner',       actor:'Sara Tesfaye', action:'changed status to', tag:{l:'In Progress', c:'fb-amber'}, time:'Today, 10:08 AM', detail:null, date:'Today' },
    { type:'comment', dot:'d-purple', icon:'fa-file-lines',    actor:'Sara Tesfaye', action:'attached a service note', tag:null, time:'Today, 10:20 AM', detail:'Initial inspection complete. Hydraulic seal appears worn — replacement part ordered from regional warehouse (ETA 2–3 days).', date:'Today' },
    { type:'comment', dot:'d-gray',   icon:'fa-comment',       actor:'Dawit Bekele', action:'added a comment', tag:null, time:'Yesterday, 3:45 PM', detail:'Checked warranty status — unit is within the 24-month coverage window. Parts replacement is covered under warranty terms.', date:'Yesterday' },
    { type:'status',  dot:'d-green',  icon:'fa-circle-check',  actor:'Sara Tesfaye', action:'changed status to', tag:{l:'Closed', c:'fb-green'}, time:'Yesterday, 4:10 PM', detail:null, date:'Yesterday' }
];

var currentFilter = 'all';

function filterFeed(f, btn) {
    currentFilter = f;
    document.querySelectorAll('.feed-pill').forEach(function(b) { b.classList.remove('active'); });
    btn.classList.add('active');
    renderFeed();
}

function renderFeed() {
    var feed = document.getElementById('asc-feed');
    if (!feed) return;

    var items = currentFilter === 'all'
        ? ascEvents
        : ascEvents.filter(function(e) { return e.type === currentFilter; });

    if (!items.length) {
        feed.innerHTML = '<div class="snap-empty"><i class="fa-regular fa-clock"></i><p>No activity for this filter.</p></div>';
        return;
    }

    var html = '';
    var lastDate = null;

    items.forEach(function(e, i) {
        if (e.date !== lastDate) {
            html += '<div class="feed-divider">'
                + '<div class="feed-divider-line"></div>'
                + '<span>' + e.date + '</span>'
                + '<div class="feed-divider-line"></div></div>';
            lastDate = e.date;
        }

        var tagHtml = e.tag
            ? '<span class="feed-badge ' + e.tag.c + '">' + e.tag.l + '</span>'
            : '';
        var detailHtml = e.detail
            ? '<div class="feed-detail">' + e.detail + '</div>'
            : '';
        var isLast = i === items.length - 1;

        html += '<div class="feed-item">'
            + (!isLast ? '<div class="feed-line"></div>' : '')
            + '<div class="feed-dot ' + e.dot + '"><i class="fa-solid ' + e.icon + '"></i></div>'
            + '<div class="feed-content">'
            +   '<div class="feed-row">'
            +     '<span class="feed-actor">' + e.actor + '</span>'
            +     '<span class="feed-action">' + e.action + '</span>'
            +     tagHtml
            +     '<span class="feed-time">' + e.time + '</span>'
            +   '</div>'
            +   detailHtml
            + '</div></div>';
    });

    feed.innerHTML = html;
}

function ascAddNote() {
    var inp = document.getElementById('asc-note-input');
    var val = inp ? inp.value.trim() : '';
    if (!val) return;
    ascEvents.unshift({
        type:'comment', dot:'d-gray', icon:'fa-comment',
        actor:'You', action:'added a comment',
        tag:null, time:'Just now',
        detail:val, date:'Today'
    });
    inp.value = '';
    renderFeed();
}

/* ════════════════════════════════════════════
   INIT
   ════════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM fully loaded and parsed');
    renderFeed();
    recalcCompletion();
});

/* ════════════════════════════════════════════
   STAFF TOMSELECT
   ════════════════════════════════════════════ */
// Initialize TomSelect for staff
if (typeof TomSelect !== 'undefined') {
    try {
        const staffSelect = new TomSelect('#assigned_staff', {
            maxOptions: 100,
            placeholder: 'Search for staff…',
            plugins: ['clear_button'],
            sortField: [{ field: 'text', direction: 'asc' }],
            searchField: ['text', 'data-first-name', 'data-last-name', 'data-employee-code'],
            
            // Custom option rendering with avatar
            render: {
                option: function(data, escape) {
                    var opt = document.querySelector(
                        '#assigned_staff option[value="' + escape(data.value) + '"]'
                    );
                    
                    var firstName = opt ? opt.getAttribute('data-first-name') : '';
                    var lastName = opt ? opt.getAttribute('data-last-name') : '';
                    var employeeCode = opt ? opt.getAttribute('data-employee-code') : '';
                    var jobTitle = opt ? opt.getAttribute('data-job-title') : '';
                    
                    var initials = (firstName ? firstName.charAt(0) : '') + (lastName ? lastName.charAt(0) : '');
                    initials = initials.toUpperCase() || '?';
                    
                    var displayName = escape(data.text);
                    var statusBadge = '';
                    
                    // Check if this is the current user
                    var isCurrentUser = data.value && data.value == <?= auth()->id() ?>;
                    if (isCurrentUser) {
                        statusBadge = '<span class="ts-chip ts-chip-active" style="font-size:9px;padding:1px 6px;">You</span>';
                    }
                    
                    return '<div class="ts-option-row">'
                        + '<span class="ts-option-name" style="display:flex;align-items:center;gap:8px;">'
                        + '<span style="display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg, var(--blue), #4B9CE0);color:#fff;font-size:11px;font-weight:600;flex-shrink:0;">'
                        + initials
                        + '</span>'
                        + '<span>' + displayName + '</span>'
                        + (statusBadge ? ' ' + statusBadge : '')
                        + '</span>'
                        + '<span class="ts-option-meta">'
                        + (employeeCode ? '<span style="font-family:monospace;font-size:11px;color:var(--subtle);">' + escape(employeeCode) + '</span>' : '')
                        + (jobTitle ? ' &nbsp;·&nbsp; ' + escape(jobTitle) : '')
                        + '</span>'
                        + '</div>';
                },
                // Selected item display
                item: function(data, escape) {
                    var opt = document.querySelector(
                        '#assigned_staff option[value="' + escape(data.value) + '"]'
                    );
                    var firstName = opt ? opt.getAttribute('data-first-name') : '';
                    var lastName = opt ? opt.getAttribute('data-last-name') : '';
                    
                    var initials = (firstName ? firstName.charAt(0) : '') + (lastName ? lastName.charAt(0) : '');
                    initials = initials.toUpperCase() || '?';
                    
                    return '<div class="staff-row" style="display:flex;align-items:center;gap:6px;padding:2px 0;">'
                        + '<div class="staff-avatar" style="width:24px;height:24px;font-size:9px;flex-shrink:0;">'
                        + initials
                        + '</div>'
                        + '<span>' + escape(data.text) + '</span>'
                        + '</div>';
                }
            },
            
            // When staff is selected
            onChange: function(value) {
                console.log('Staff selected:', value);
                if (value) {
                    // Get the selected option
                    var opt = document.querySelector('#assigned_staff option[value="' + value + '"]');
                    if (opt) {
                        var firstName = opt.getAttribute('data-first-name') || '';
                        var lastName = opt.getAttribute('data-last-name') || '';
                        var employeeCode = opt.getAttribute('data-employee-code') || '';
                        var jobTitle = opt.getAttribute('data-job-title') || '';
                        
                        console.log('Selected staff:', firstName, lastName, employeeCode, jobTitle);
                        
                        // You can update other fields or perform actions here
                        // For example, update the avatar in the staff row
                    }
                }
                recalcCompletion();
            },
            
            // When dropdown opens
            onDropdownOpen: function(dropdown) {
                console.log('Staff dropdown opened');
            }
        });
        console.log('Staff TomSelect initialized successfully');
    } catch(e) {
        console.error('Staff TomSelect error:', e);
    }
} else {
    console.error('TomSelect library not loaded!');
}
</script>

<?php $this->endSection() ?>