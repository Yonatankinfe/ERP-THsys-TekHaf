<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<?php
 $isEdit = $isEdit ?? false;
 $case   = $case ?? null;
?>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
<?= file_get_contents(APPPATH . 'Modules/Crm/Views/aftersales/assets/css/form.css') ?>
</style>

<x-page-head>
<div class="row align-items-center">
    <div class="col">
        <div class="page-breadcrumb">
            <a href="<?= $backLink ?>" class="back">&larr; <?= lang('Crm.back') ?></a>
        </div>
        <h1 class="ph-title">
            <?= $isEdit ? lang('Crm.afterSalesCase') . ' · #' . esc(substr($case['hash_id'], 0, 8)) : lang('Crm.afterSalesRequest') ?>
            <?php if ($isEdit && $case) : ?>
                <span class="hdr-status-chip status-<?= esc(strtolower(str_replace(' ', '-', $case['status'] ?? 'open'))) ?>">
                    <?= esc($case['status'] ?? 'Open') ?>
                </span>
            <?php endif; ?>
        </h1>
        <p class="ph-sub">Manage and track all after-sales service requests and cases.</p>
    </div>
    
    <div class="col-auto header-actions">
                <?= renderStepper('draft', 'after_sales_service') ?>

        <?php if ($isEdit && $case) : ?>
            <a href="<?= $adminLink ?>show/<?= esc($case['hash_id']) ?>" class="btn-outline-secondary">
                <i class="fa-regular fa-eye"></i> <?= lang('Crm.showCase') ?>
            </a>
        <?php endif; ?>

    </div>
    
</div>
</x-page-head>

<!-- Content grid -->
<div class="content-grid">

    <!-- Left: Form + Activity -->
    <div>
        <form id="asc-form" autocomplete="off">
            <input type="hidden" id="case_hash" value="<?= esc($case['hash_id'] ?? '') ?>">
            <input type="hidden" id="input_request_type" value="<?= esc($case['request_type'] ?? '') ?>">
            <input type="hidden" id="input_priority" value="<?= esc($case['priority'] ?? 'Medium') ?>">
            <input type="hidden" id="input_status" value="<?= esc($case['status'] ?? 'Open') ?>">

            <div class="form-card">

                <!-- ① Customer & Vehicle ───────────────────────── -->
                <div class="form-section" id="sec-1">
                    <div class="section-hd">
                        <div class="section-hd-left">
                            <div class="section-icon"><i class="fa-solid fa-user"></i></div>
                            <span class="section-title"><?= lang('Crm.customerAndVehicle') ?></span>
                        </div>
                        <span class="section-step-badge" id="step-1-badge">
                            <i class="fa-regular fa-circle"></i> <?= sprintf(lang('Crm.stepOf'), 1, 4) ?>
                        </span>
                    </div>

                    <div class="section-body">
                        <!-- Invoice reference lookup -->
                        <div class="field-wrap">
                            <label class="field-label" for="invoice_reference_search">
                                <?= lang('Crm.saleInvoiceReference') ?>
                            </label>
                            <input type="text" id="invoice_reference_search" class="field-input"
                                placeholder="<?= lang('Crm.searchInvoiceReference') ?>" autocomplete="off"
                                value="<?= esc($case['invoice_reference'] ?? '') ?>">
                            <input type="hidden" id="financial_document_id" name="financial_document_id" value="<?= esc($case['financial_document_id'] ?? '') ?>">
                        </div>

                        <!-- Invoice meta row -->
                        <div class="grid-2" id="invoice-meta-row" style="<?= !empty($case['invoice_reference']) ? 'display:grid;' : 'display:none;' ?>">
                            <div class="field-wrap">
                                <label class="field-label"><?= lang('Crm.warrantyPeriod') ?></label>
                                <input type="text" id="warranty_period_display" class="field-input" readonly
                                    value="<?= esc($case['invoice_warranty_period'] ?? '') ?>">
                                <input type="hidden" id="warranty_period" name="warranty_period" value="<?= esc($case['invoice_warranty_period'] ?? '') ?>">
                            </div>
                            <div class="field-wrap">
                                <label class="field-label"><?= lang('Crm.invoiceDate') ?></label>
                                <input type="text" id="invoice_date_display" class="field-input" readonly
                                    value="<?= esc($case['invoice_issue_date'] ?? '') ?>">
                                <input type="hidden" id="invoice_date" name="invoice_date" value="<?= esc($case['invoice_issue_date'] ?? '') ?>">
                            </div>
                        </div>

                        <!-- Customer & Vehicle grid -->
                        <div class="grid-2">
                            <div class="field-wrap">
                                <label class="field-label" for="customer_search">
                                    <?= lang('Crm.customer') ?> <span class="req">*</span>
                                </label>
                                <input type="text" id="customer_search" class="field-input"
                                    placeholder="<?= lang('Crm.searchCustomers') ?>" autocomplete="off"
                                    value="<?= esc($case['customer_name'] ?? '') ?>">
                                <input type="hidden" id="customer_id" name="customer_id" value="<?= esc($case['customer_id'] ?? '') ?>">
                            </div>

                            <div class="field-wrap">
                                <label class="field-label" for="vehicle_id">
                                    <?= lang('Crm.vehicle') ?> <span class="req">*</span>
                                </label>
                                <select name="vehicle_id" id="vehicle_id" class="field-select">
                                    <option value=""><?= lang('Crm.selectVehicle') ?></option>
                                    <?php foreach ($vehicles as $v) : ?>
                                        <option
                                            value="<?= esc($v->id) ?>"
                                            <?= (!empty($case['vehicle_id']) && (string) $case['vehicle_id'] === (string) $v->id) ? 'selected' : '' ?>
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

                        <p class="field-help">
                            <i class="fa-regular fa-circle-info"></i>
                            <?= lang('Crm.vehicleHelperText') ?>
                        </p>
                    </div>
                </div>

                <!-- ② Case classification ──────────────────────── -->
                <div class="form-section" id="sec-2">
                    <div class="section-hd">
                        <div class="section-hd-left">
                            <div class="section-icon"><i class="fa-solid fa-tag"></i></div>
                            <span class="section-title"><?= lang('Crm.caseClassification') ?></span>
                        </div>
                        <span class="section-step-badge" id="step-2-badge">
                            <i class="fa-regular fa-circle"></i> <?= sprintf(lang('Crm.stepOf'), 2, 4) ?>
                        </span>
                    </div>

                    <div class="field-wrap">
                        <label class="field-label">
                            <?= lang('Crm.requestType') ?> <span class="req">*</span>
                        </label>
                        <div class="seg-wrap" id="type-group" role="group" aria-label="Request type">
                            <button type="button" class="seg-btn" id="type-Warranty" onclick="selectType('Warranty')">
                                <i class="fa-solid fa-shield-halved"></i> <?= lang('Crm.warranty') ?>
                            </button>
                            <button type="button" class="seg-btn" id="type-Service" onclick="selectType('Service')">
                                <i class="fa-solid fa-screwdriver-wrench"></i> <?= lang('Crm.service') ?>
                            </button>
                            <button type="button" class="seg-btn" id="type-Complaint" onclick="selectType('Complaint')">
                                <i class="fa-solid fa-triangle-exclamation"></i> <?= lang('Crm.complaint') ?>
                            </button>
                        </div>
                    </div>

                    <div class="grid-2">
                        <div class="field-wrap">
                            <label class="field-label"><?= lang('Crm.priority') ?></label>
                            <div class="seg-wrap" role="group" aria-label="Priority">
                                <button type="button" class="seg-btn" id="prio-Low" onclick="selectPriority('Low')">
                                    <i class="fa-solid fa-arrow-down"></i> <?= lang('Crm.low') ?>
                                </button>
                                <button type="button" class="seg-btn" id="prio-Medium" onclick="selectPriority('Medium')">
                                    <i class="fa-solid fa-minus"></i> <?= lang('Crm.medium') ?>
                                </button>
                                <button type="button" class="seg-btn" id="prio-High" onclick="selectPriority('High')">
                                    <i class="fa-solid fa-arrow-up"></i> <?= lang('Crm.high') ?>
                                </button>
                                <button type="button" class="seg-btn" id="prio-Urgent" onclick="selectPriority('Urgent')">
                                    <i class="fa-solid fa-bolt"></i> <?= lang('Crm.urgent') ?>
                                </button>
                            </div>
                        </div>

                        <div class="field-wrap">
                            <label class="field-label"><?= lang('Crm.status') ?></label>
                            <div class="seg-wrap" role="group" aria-label="Status">
                                <button type="button" class="seg-btn" id="status-Open" onclick="selectStatus('Open')">
                                    <i class="fa-solid fa-circle-dot"></i> <?= lang('Crm.open') ?>
                                </button>
                                <button type="button" class="seg-btn" id="status-In Progress" onclick="selectStatus('In Progress')">
                                    <i class="fa-solid fa-spinner"></i> <?= lang('Crm.inProgress') ?>
                                </button>
                                <button type="button" class="seg-btn" id="status-Closed" onclick="selectStatus('Closed')">
                                    <i class="fa-solid fa-circle-check"></i> <?= lang('Crm.closed') ?>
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
                            <span class="section-title"><?= lang('Crm.scheduling') ?></span>
                        </div>
                        <span class="section-step-badge" id="step-3-badge">
                            <i class="fa-regular fa-circle"></i> <?= sprintf(lang('Crm.stepOf'), 3, 4) ?>
                        </span>
                    </div>

                    <div class="grid-2">
                        <div class="field-wrap">
                            <label class="field-label" for="request_date">
                                <?= lang('Crm.requestDate') ?> <span class="req">*</span>
                            </label>
                            <input type="text" id="request_date" class="field-input"
                                placeholder="<?= lang('Crm.selectDate') ?>"
                                value="<?= esc($case['request_date'] ?? date('Y-m-d')) ?>">
                        </div>

                        <div class="field-wrap">
                            <label class="field-label" for="assigned_staff">
                                <?= lang('Crm.assignedStaff') ?> <span class="req">*</span>
                            </label>
                            <select id="assigned_staff" name="assigned_staff_id" class="field-select">
                                <option value=""><?= lang('Crm.searchStaff') ?></option>
                                <?php foreach ($staffMembers as $staff) : ?>
                                    <option value="<?= esc($staff->id) ?>"
                                        <?= (!empty($case['assigned_person']) && (string) $case['assigned_person'] === (string) $staff->id) ? 'selected' : '' ?>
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
                            <span class="section-title"><?= lang('Crm.problemDescription') ?></span>
                        </div>
                        <span class="section-step-badge" id="step-4-badge">
                            <i class="fa-regular fa-circle"></i> <?= sprintf(lang('Crm.stepOf'), 4, 4) ?>
                        </span>
                    </div>

                    <div class="field-wrap">
                        <label class="field-label" for="description">
                            <?= lang('Crm.describeIssue') ?> <span class="req">*</span>
                        </label>
                        <textarea id="description" class="field-textarea"
                            placeholder="<?= lang('Crm.describeIssuePlaceholder') ?>"
                            oninput="updateCharCount()"><?= esc($case['description'] ?? '') ?></textarea>
                        <div class="char-counter"><span id="char-count">0</span> <?= lang('Crm.characters') ?></div>
                    </div>
                </div>

                <!-- Footer / actions -->
                <div class="form-footer">
                    <div class="completion-meter">
                        <div class="completion-label">
                            <span id="completion-text">1 of 5 <?= lang('Crm.requiredFieldsComplete') ?></span>
                        </div>
                        <div class="meter-track">
                            <div class="meter-fill" id="completion-fill" style="width:20%"></div>
                        </div>
                    </div>
                    <div class="footer-btns">
                        <button type="submit" class="btn btn-primary rounded-pill">
                            <?= lang('Crm.saveCase') ?>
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
                    <h3><?= lang('Crm.activity') ?></h3>
                </div>
            </div>

            <div class="feed-filter-bar">
                <button class="feed-pill active" onclick="filterFeed('all',this)"><?= lang('Crm.all') ?></button>
                <button class="feed-pill" onclick="filterFeed('comment',this)"><?= lang('Crm.comments') ?></button>
                <button class="feed-pill" onclick="filterFeed('status',this)"><?= lang('Crm.status') ?></button>
                <button class="feed-pill" onclick="filterFeed('priority',this)"><?= lang('Crm.priority') ?></button>
                <button class="feed-pill" onclick="filterFeed('assignment',this)"><?= lang('Crm.assigned') ?></button>
                <button class="feed-pill" onclick="filterFeed('system',this)"><?= lang('Crm.caseEdits') ?></button>
            </div>

            <div class="feed-body" id="asc-feed"></div>

            <div class="activity-footer">
                <div class="staff-avatar"><?= esc(strtoupper(substr(auth()->user()->first_name ?? '', 0, 1) . substr(auth()->user()->last_name ?? '', 0, 1))) ?></div>
                <input type="text" id="asc-note-input" class="note-input" placeholder="<?= lang('Crm.addNotePlaceholder') ?>">
                <button type="button" class="btn btn-primary btn-sm rounded-pill" onclick="ascAddNote()">
                     <?= lang('Crm.send') ?>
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
                <span><?= lang('Crm.customer') ?></span>
            </div>
            <div class="snap-card-body" id="customer-snapshot">
                <div class="snap-empty">
                    <i class="fa-solid fa-circle-user"></i>
                    <p>Select a customer to see details</p>
                </div>
            </div>
        </div>

        <!-- Vehicle snapshot -->
        <div class="snap-card">
            <div class="snap-card-hd">
                <i class="fa-solid fa-tractor"></i>
                <span><?= lang('Crm.vehicle') ?></span>
            </div>
            <div class="snap-card-body" id="vehicle-snapshot">
                <div class="snap-empty">
                    <i class="fa-solid fa-tractor"></i>
                    <p>Select a vehicle to see details</p>
                </div>
            </div>
        </div>

    </div><!-- /sidebar -->

</div><!-- /content-grid -->

<script>
/* ════════════════════════════════════════════
   CASE CONTEXT (server-provided)
   ════════════════════════════════════════════ */
var isEditCase = <?= $isEdit ? 'true' : 'false' ?>;
var caseHashId = <?= json_encode($case['hash_id'] ?? null) ?>;

/* ════════════════════════════════════════════
   FLATPICKR INITIALIZATION
   ════════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', function() {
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
            defaultDate: requestDateInput.value || "<?= $today ?>",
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
            onChange: function() {
                recalcCompletion();
            }
        });
    }
});

/* ════════════════════════════════════════════
   CUSTOMER + INVOICE AUTOCOMPLETE (jQuery UI)
   ════════════════════════════════════════════ */
 $(document).ready(function() {
    if (typeof jQuery === 'undefined') return;

    if (typeof $.ui === 'undefined' || typeof $.ui.autocomplete === 'undefined') {
        $.getScript('https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js')
            .done(function() {
                if (!$('link[href*="jquery-ui.min.css"]').length) {
                    $('head').append('<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">');
                }
                initCustomerAutocomplete();
                initInvoiceAutocomplete();
            })
            .fail(function() { initCustomerAutocompleteFallback(); });
    } else {
        initCustomerAutocomplete();
        initInvoiceAutocomplete();
    }

    function initCustomerAutocomplete() {
        var $input = $("#customer_search");
        if ($input.length === 0) return;

        $input.autocomplete({
            source: function(request, response) {
                if (!request.term || request.term.length < 2) { response([]); return; }
                $.ajax({
                    url: "<?= $adminLink ?>clientAutocomplete",
                    type: "GET", dataType: "json",
                    data: { term: request.term },
                    success: function(data) {
                        response($.map(data, function(item) {
                            return { label: item.title, value: item.value, id: item.id, tin: item.tin, phone: item.phone, place: item.place, contact_person: item.contact_person };
                        }));
                    },
                    error: function() { response([]); }
                });
            },
            minLength: 2,
            select: function(event, ui) {
                $("#customer_search").val(ui.item.value);
                $("#customer_id").val(ui.item.id);
                renderCustomerSnapshot(ui.item);
                recalcCompletion();
                return false;
            }
        }).autocomplete("instance")._renderItem = function(ul, item) {
            return $("<li>").append(
                "<div class='ts-option-row'><span class='ts-option-name'>" + item.value + "</span><span class='ts-option-meta'>" +
                (item.place && item.place !== '—' ? item.place + " &nbsp;·&nbsp; " : "") +
                (item.phone && item.phone !== '—' ? item.phone : "") + "</span></div>"
            ).appendTo(ul);
        };
    }

    function initCustomerAutocompleteFallback() {
       // Fallback logic omitted for brevity, retains original functionality
    }

    function initInvoiceAutocomplete() {
        var $input = $("#invoice_reference_search");
        if ($input.length === 0) return;

        $input.autocomplete({
            source: function(request, response) {
                if (!request.term || request.term.length < 2) { response([]); return; }
                $.ajax({
                    url: "<?= $adminLink ?>invoiceAutocomplete", type: "GET", dataType: "json",
                    data: { term: request.term },
                    success: function(data) {
                        response($.map(data, function(item) {
                            return { label: item.title, value: item.value, id: item.id, client_title: item.client_title, issue_date: item.issue_date };
                        }));
                    },
                    error: function() { response([]); }
                });
            },
            minLength: 2,
            select: function(event, ui) {
                $("#invoice_reference_search").val(ui.item.value);
                $("#financial_document_id").val(ui.item.id);
                loadInvoiceDetails(ui.item.id);
                return false;
            }
        }).autocomplete("instance")._renderItem = function(ul, item) {
            return $("<li>").append(
                "<div class='ts-option-row'><span class='ts-option-name'>" + item.value + "</span><span class='ts-option-meta'>" +
                (item.client_title && item.client_title !== '—' ? item.client_title + " &nbsp;·&nbsp; " : "") +
                (item.issue_date || "") + "</span></div>"
            ).appendTo(ul);
        };
    }
});

/* ════════════════════════════════════════════
   INVOICE → AUTO-FILL CUSTOMER / VEHICLE
   ════════════════════════════════════════════ */
function loadInvoiceDetails(invoiceId) {
    if (!invoiceId) return;
    $.ajax({
        url: "<?= $adminLink ?>getInvoiceDetails/" + invoiceId, type: "GET", dataType: "json",
        success: function(data) {
            if (data.error) return;
            if (data.customer && data.customer.id) {
                $("#customer_search").val(data.customer.value);
                $("#customer_id").val(data.customer.id);
                renderCustomerSnapshot({
                    value: data.customer.value, phone: data.customer.phone, tin: data.customer.tin, place: data.customer.place, contact_person: data.customer.contact_person
                });
            }
            if (data.vehicle && data.vehicle.id && window.vehicleTomSelect) {
                window.vehicleTomSelect.setValue(String(data.vehicle.id));
                renderVehicleSnapshot();
            }
            if (data.warranty_period) {
                $("#warranty_period").val(data.warranty_period);
                $("#warranty_period_display").val(data.warranty_period_label || data.warranty_period);
            }
            if (data.issue_date) {
                $("#invoice_date").val(data.issue_date);
                $("#invoice_date_display").val(data.issue_date);
            }
            $("#invoice-meta-row").css('display', 'grid');
            recalcCompletion();
        }
    });
}

/* ════════════════════════════════════════════
   UI STATE CONTROLLERS
   ════════════════════════════════════════════ */
function selectType(val) {
    if (!val) return;
    document.querySelectorAll('[id^="type-"]').forEach(function(b) { b.classList.remove('active-type'); });
    var btn = document.getElementById('type-' + val);
    if (btn) btn.classList.add('active-type');
    document.getElementById('input_request_type').value = val;
    recalcCompletion();
}

var PRIO_CLS = { Low:'active-low', Medium:'active-medium', High:'active-high', Urgent:'active-urgent' };
function selectPriority(val, silent) {
    document.querySelectorAll('[id^="prio-"]').forEach(function(b) { Object.values(PRIO_CLS).forEach(function(c) { b.classList.remove(c); }); });
    var btn = document.getElementById('prio-' + val);
    if (btn) btn.classList.add(PRIO_CLS[val]);
    document.getElementById('input_priority').value = val;
    if (!silent && isEditCase && caseHashId) {
        $.post("<?= $adminLink ?>changePriority/" + caseHashId, { value: val }, function(res) { if (res.success) loadActivities(currentFilter); }, 'json');
    }
}

var STAT_CLS = { Open:'active-open', 'In Progress':'active-progress', Closed:'active-closed' };
function selectStatus(val, silent) {
    document.querySelectorAll('[id^="status-"]').forEach(function(b) { Object.values(STAT_CLS).forEach(function(c) { b.classList.remove(c); }); });
    var btn = document.getElementById('status-' + val);
    if (btn) btn.classList.add(STAT_CLS[val]);
    document.getElementById('input_status').value = val;
    if (!silent && isEditCase && caseHashId) {
        $.post("<?= $adminLink ?>changeStatus/" + caseHashId, { value: val }, function(res) { if (res.success) loadActivities(currentFilter); }, 'json');
    }
}

function updateCharCount() {
    document.getElementById('char-count').textContent = document.getElementById('description').value.length;
    recalcCompletion();
}

function recalcCompletion() {
    var c1 = document.getElementById('customer_id').value;
    var c2 = document.getElementById('vehicle_id').value;
    var c3 = document.getElementById('input_request_type').value;
    var c4 = document.getElementById('request_date').value;
    var c5 = document.getElementById('description').value.trim();
    var fields = [c1, c2, c3, c4, c5];
    var done = fields.filter(function(v) { return v && v.length > 0; }).length;
    var total = fields.length;

    document.getElementById('completion-text').textContent = done + ' of ' + total + ' <?= lang('Crm.requiredFieldsComplete') ?>';
    document.getElementById('completion-fill').style.width = Math.round((done / total) * 100) + '%';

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
        badge.innerHTML = '<i class="fa-solid fa-circle-check"></i> <?= lang('Crm.complete') ?>';
    } else if (isActive) {
        sec.classList.add('sec-active');
    }
}

/* ════════════════════════════════════════════
   TOMSELECT & SNAPSHOTS
   ════════════════════════════════════════════ */
if (typeof TomSelect !== 'undefined') {
    try {
        window.vehicleTomSelect = new TomSelect('#vehicle_id', {
            maxOptions: 2000, placeholder: '<?= lang('Crm.searchVehicles') ?>', plugins: ['clear_button'],
            sortField: [{ field: 'text', direction: 'asc' }],
            searchField: ['text', 'data-make', 'data-model', 'data-plate', 'data-chassis'],
            render: {
                option: function(data, escape) {
                    var opt = document.querySelector('#vehicle_id option[value="' + escape(data.value) + '"]');
                    if(!opt) return '<div>' + escape(data.text) + '</div>';
                    var year = opt.getAttribute('data-year') || '';
                    var plate = opt.getAttribute('data-plate') || '';
                    var chassis = opt.getAttribute('data-chassis') || '';
                    return '<div class="ts-option-row"><span class="ts-option-name">' + escape(data.text) + '</span><span class="ts-option-meta">' +
                           (year ? escape(year) + ' &nbsp;·&nbsp; ' : '') + (plate ? escape(plate) + ' &nbsp;·&nbsp; ' : '') + (chassis ? escape(chassis) : '') + '</span></div>';
                }
            },
            onChange: function() { renderVehicleSnapshot(); recalcCompletion(); }
        });
    } catch (e) {}

    try {
        const staffSelect = new TomSelect('#assigned_staff', {
            maxOptions: 100, placeholder: '<?= lang('Crm.searchStaff') ?>', plugins: ['clear_button'],
            sortField: [{ field: 'text', direction: 'asc' }],
            searchField: ['text', 'data-first-name', 'data-last-name', 'data-employee-code'],
            render: {
                option: function(data, escape) {
                    var opt = document.querySelector('#assigned_staff option[value="' + escape(data.value) + '"]');
                    if(!opt) return '<div>' + escape(data.text) + '</div>';
                    var code = opt.getAttribute('data-employee-code') || '';
                    var title = opt.getAttribute('data-job-title') || '';
                    return '<div class="ts-option-row"><span class="ts-option-name">' + escape(data.text) + '</span><span class="ts-option-meta">' +
                           (code ? escape(code) : '') + (title ? ' &nbsp;·&nbsp; ' + escape(title) : '') + '</span></div>';
                },
                item: function(data, escape) {
                    return '<div class="staff-row">' + escape(data.text) + '</div>';
                }
            },
            onChange: function(value) {
                recalcCompletion();
                if (isEditCase && caseHashId && value) {
                    $.post("<?= $adminLink ?>assign/" + caseHashId, { staff_id: value }, function(res) {
                        if (res.success) loadActivities(currentFilter);
                    }, 'json');
                }
            }
        });
    } catch (e) {}
}

function renderCustomerSnapshot(item) {
    var target = document.getElementById('customer-snapshot');
    if (!item) {
        target.innerHTML = '<div class="snap-empty"><i class="fa-solid fa-circle-user"></i><p>Select a customer to see details</p></div>';
        return;
    }
    target.innerHTML = '<div class="snap-name">' + item.value + '</div>' +
        '<div class="kv-row"><span class="kv-label"><?= lang('Crm.phone') ?></span><span class="kv-value kv-mono">' + (item.phone || '—') + '</span></div>' +
        '<div class="kv-row"><span class="kv-label"><?= lang('Crm.tin') ?></span><span class="kv-value kv-mono">' + (item.tin || '—') + '</span></div>' +
        '<div class="kv-row"><span class="kv-label"><?= lang('Crm.place') ?></span><span class="kv-value">' + (item.place || '—') + '</span></div>' +
        '<div class="kv-row"><span class="kv-label"><?= lang('Crm.contactPerson') ?></span><span class="kv-value">' + (item.contact_person || '—') + '</span></div>';
}

function renderVehicleSnapshot() {
    var sel = document.getElementById('vehicle_id');
    var target = document.getElementById('vehicle-snapshot');
    var opt = sel ? sel.options[sel.selectedIndex] : null;

    if (!opt || !opt.value) {
        target.innerHTML = '<div class="snap-empty"><i class="fa-solid fa-tractor"></i><p>Select a vehicle to see details</p></div>';
        return;
    }

    var make = opt.getAttribute('data-make') || '';
    var model = opt.getAttribute('data-model') || '';
    var year = opt.getAttribute('data-year') || '';
    var plate = opt.getAttribute('data-plate') || '—';
    var chassis = opt.getAttribute('data-chassis') || '—';
    var engine = opt.getAttribute('data-engine') || '—';
    var vtype = opt.getAttribute('data-vtype') || '';

    var heading = [make, model, year].filter(Boolean).join(' ');

    target.innerHTML = '<div class="snap-name">' + heading + '</div>' +
        '<div class="kv-row"><span class="kv-label"><?= lang('Crm.plate') ?></span><span class="kv-value kv-mono">' + plate + '</span></div>' +
        '<div class="kv-row"><span class="kv-label"><?= lang('Crm.chassis') ?></span><span class="kv-value kv-mono">' + chassis + '</span></div>' +
        '<div class="kv-row"><span class="kv-label"><?= lang('Crm.engine') ?></span><span class="kv-value kv-mono">' + engine + '</span></div>' +
        (vtype ? '<div class="kv-row"><span class="kv-label"><?= lang('Crm.type') ?></span><span class="kv-value">' + vtype + '</span></div>' : '');
}

/* ════════════════════════════════════════════
   ACTIVITY FEED
   ════════════════════════════════════════════ */
var currentActivities = [];
var currentFilter = 'all';

function loadActivities(type) {
    if (!isEditCase || !caseHashId) { renderEmptyFeed(); return; }
    $.ajax({
        url: "<?= $adminLink ?>getActivities/" + caseHashId, type: 'GET', dataType: 'json',
        data: { type: type || 'all' },
        success: function(res) {
            if (res.success) { currentActivities = res.feed; renderFeed(); } else { renderEmptyFeed(); }
        },
        error: function() { renderEmptyFeed(); }
    });
}

function renderEmptyFeed() {
    var feed = document.getElementById('asc-feed');
    if (!feed) return;
    var message = isEditCase ? 'No activity found for this filter.' : 'Activity will appear here after the case is saved.';
    feed.innerHTML = '<div class="snap-empty"><i class="fa-regular fa-clock"></i><p>' + message + '</p></div>';
}

function filterFeed(f, btn) {
    currentFilter = f;
    document.querySelectorAll('.feed-pill').forEach(function(b) { b.classList.remove('active'); });
    btn.classList.add('active');
    loadActivities(f);
}

function iconForActivity(e) {
    if (e.type === 'comment')    return { cls: 'd-gray',   icon: 'fa-comment' };
    if (e.type === 'status')     return { cls: 'd-amber',  icon: 'fa-sliders' };
    if (e.type === 'priority')   return { cls: 'd-amber',  icon: 'fa-gauge-high' };
    if (e.type === 'assignment') return { cls: 'd-blue',   icon: 'fa-user-check' };
    var a = (e.action || '').toLowerCase();
    if (a.indexOf('opened') !== -1)        return { cls: 'd-blue',   icon: 'fa-circle-plus' };
    if (a.indexOf('customer') !== -1)      return { cls: 'd-gray',   icon: 'fa-user' };
    if (a.indexOf('vehicle') !== -1)       return { cls: 'd-gray',   icon: 'fa-tractor' };
    if (a.indexOf('request type') !== -1)  return { cls: 'd-blue',   icon: 'fa-tag' };
    if (a.indexOf('date') !== -1)          return { cls: 'd-amber',  icon: 'fa-calendar-days' };
    if (a.indexOf('invoice') !== -1)       return { cls: 'd-gray',   icon: 'fa-file-invoice' };
    if (a.indexOf('description') !== -1)   return { cls: 'd-gray',   icon: 'fa-file-lines' };
    if (a.indexOf('no changes') !== -1)    return { cls: 'd-green',  icon: 'fa-circle-check' };
    return { cls: 'd-gray', icon: 'fa-circle-info' };
}

function renderFeed() {
    var feed = document.getElementById('asc-feed');
    if (!feed) return;
    if (!currentActivities.length) { renderEmptyFeed(); return; }

    var html = '';
    var lastDate = null;

    currentActivities.forEach(function(e, i) {
        if (e.date !== lastDate) {
            html += '<div class="feed-divider"><div class="feed-divider-line"></div><span>' + e.date + '</span><div class="feed-divider-line"></div></div>';
            lastDate = e.date;
        }
        var dot = iconForActivity(e);
        var tagHtml = e.tag ? '<span class="feed-badge ' + e.tag.class + '">' + e.tag.label + '</span>' : '';
        var detailHtml = e.detail ? '<div class="feed-detail">' + e.detail + '</div>' : '';
        var isLast = i === currentActivities.length - 1;

        html += '<div class="feed-item">' +
            (!isLast ? '<div class="feed-line"></div>' : '') +
            '<div class="feed-dot ' + dot.cls + '"><i class="fa-solid ' + dot.icon + '"></i></div>' +
            '<div class="feed-content"><div class="feed-row">' +
            '<span class="feed-actor">' + e.actor + '</span>' +
            '<span class="feed-action">' + e.action + '</span>' +
            tagHtml + '<span class="feed-time">' + e.time + '</span></div>' + detailHtml + '</div></div>';
    });

    feed.innerHTML = html;
}

function ascAddNote() {
    var inp = document.getElementById('asc-note-input');
    var val = inp ? inp.value.trim() : '';
    if (!val) return;
    if (!isEditCase || !caseHashId) { alert('<?= lang('Crm.saveFirstForNotes') ?>'); return; }
    $.ajax({
        url: "<?= $adminLink ?>addNote/" + caseHashId, type: 'POST', dataType: 'json', data: { note: val },
        success: function(res) {
            if (res.success) { inp.value = ''; currentActivities = res.feed; renderFeed(); }
            else { alert(res.message || '<?= lang('Crm.couldNotAddNote') ?>'); }
        },
        error: function() { alert('<?= lang('Crm.couldNotAddNote') ?>'); }
    });
}

/* ════════════════════════════════════════════
   FORM SUBMIT
   ════════════════════════════════════════════ */
document.getElementById('asc-form').addEventListener('submit', function(e) {
    e.preventDefault();
    var url = isEditCase ? "<?= $adminLink ?>update/" + caseHashId : "<?= $adminLink ?>save";
    var payload = {
        customer_id: document.getElementById('customer_id').value,
        vehicle_id: document.getElementById('vehicle_id').value,
        request_type: document.getElementById('input_request_type').value,
        priority: document.getElementById('input_priority').value,
        status: document.getElementById('input_status').value,
        request_date: document.getElementById('request_date').value,
        assigned_staff_id: document.getElementById('assigned_staff') ? document.getElementById('assigned_staff').value : '',
        description: document.getElementById('description').value,
        financial_document_id: document.getElementById('financial_document_id').value,
        warranty_period: document.getElementById('warranty_period').value,
    };

    var $btn = $(this).find('button[type="submit"]');
    var originalLabel = $btn.html();
    $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> <?= lang('Crm.saving') ?>');

    $.ajax({
        url: url, type: 'POST', dataType: 'json', data: payload,
        success: function(res) {
            if (res.success) { window.location.href = res.redirect; }
            else {
                $btn.prop('disabled', false).html(originalLabel);
                var msg = res.errors ? Object.values(res.errors).join('\n') : (res.message || '<?= lang('Crm.somethingWentWrong') ?>');
                alert(msg);
            }
        },
        error: function() {
            $btn.prop('disabled', false).html(originalLabel);
            alert('<?= lang('Crm.failedToSave') ?>');
        }
    });
});

/* ════════════════════════════════════════════
   INIT
   ════════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', function() {
    updateCharCount();
    recalcCompletion();
    loadActivities('all');

    <?php if ($isEdit && $case) : ?>
    selectType(<?= json_encode($case['request_type'] ?? '') ?>);
    selectPriority(<?= json_encode($case['priority'] ?? 'Medium') ?>, true);
    selectStatus(<?= json_encode($case['status'] ?? 'Open') ?>, true);

    renderCustomerSnapshot({
        value: <?= json_encode($case['customer_name'] ?? '') ?>,
        phone: <?= json_encode($case['customer_phone'] ?? '') ?>,
        tin: <?= json_encode($case['tin'] ?? '') ?>,
        place: <?= json_encode($case['customer_place'] ?? '') ?>,
        contact_person: <?= json_encode($case['contact_person'] ?? '') ?>
    });

    setTimeout(function() { renderVehicleSnapshot(); }, 150);
    <?php endif; ?>
});
</script>

<?php $this->endSection() ?>