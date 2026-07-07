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
<div class="row">
    <div class="col">
        <a href="<?= $backLink ?>" class="back">&larr; Back</a>
        <h3>
            <?= $isEdit ? 'After Sales Case · #' . esc(substr($case['hash_id'], 0, 8)) : 'After Sales Request' ?>
            <?php if ($isEdit && $case) : ?>
                <span class="hdr-status-chip status-<?= esc(strtolower(str_replace(' ', '-', $case['status'] ?? 'open'))) ?>">
                    <?= esc($case['status'] ?? 'Open') ?>
                </span>
            <?php endif; ?>
        </h3>
    </div>
    <div class="col-auto header-actions">
        <?php if ($isEdit && $case) : ?>
            <a href="<?= $adminLink ?>view/<?= esc($case['hash_id']) ?>" class="btn-outline">
                <i class="fa-regular fa-eye"></i> Show case
            </a>
        <?php endif; ?>
        <?= renderStepper('draft', 'after_sales_service') ?>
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
                        <span class="section-title">Customer &amp; Vehicle</span>
                    </div>
                    <span class="section-step-badge" id="step-1-badge">
                        <i class="fa-regular fa-circle"></i> Step 1 of 4
                    </span>
                </div>

                <!-- Add padding wrapper for consistent spacing -->
                <div class="section-body">

                    <!-- Invoice reference lookup -->
                    <div class="field-wrap" style="margin-bottom: 18px;">
                        <label class="field-label" for="invoice_reference_search" style="margin-bottom: 6px; display: block;">
                            Sale Invoice Reference
                        </label>
                        <input type="text" id="invoice_reference_search" class="field-input"
                            placeholder="Search invoice reference number…" autocomplete="off"
                            value="<?= esc($case['invoice_reference'] ?? '') ?>"
                            style="padding: 8px 12px; border-radius: 6px; border: 1px solid #d1d5db; width: 100%; font-size: 14px; box-sizing: border-box;">
                        <input type="hidden" id="financial_document_id" name="financial_document_id" value="<?= esc($case['financial_document_id'] ?? '') ?>">
                    </div>

                    <!-- Invoice meta row (warranty & date) -->
                    <div class="grid-2" id="invoice-meta-row" style="<?= !empty($case['invoice_reference']) ? 'display:flex;' : 'display:none;' ?> gap: 16px; margin-bottom: 18px;">
                        <div class="field-wrap">
                            <label class="field-label" style="margin-bottom: 6px; display: block;">Warranty Period</label>
                            <input type="text" id="warranty_period_display" class="field-input" readonly
                                value="<?= esc($case['invoice_warranty_period'] ?? '') ?>"
                                style="padding: 8px 12px; border-radius: 6px; border: 1px solid #d1d5db; width: 100%; background: #f9fafb; font-size: 14px; box-sizing: border-box;">
                            <input type="hidden" id="warranty_period" name="warranty_period" value="<?= esc($case['invoice_warranty_period'] ?? '') ?>">
                        </div>
                        <div class="field-wrap">
                            <label class="field-label" style="margin-bottom: 6px; display: block;">Invoice Date</label>
                            <input type="text" id="invoice_date_display" class="field-input" readonly
                                value="<?= esc($case['invoice_issue_date'] ?? '') ?>"
                                style="padding: 8px 12px; border-radius: 6px; border: 1px solid #d1d5db; width: 100%; background: #f9fafb; font-size: 14px; box-sizing: border-box;">
                            <input type="hidden" id="invoice_date" name="invoice_date" value="<?= esc($case['invoice_issue_date'] ?? '') ?>">
                        </div>
                    </div>

                    <!-- Customer & Vehicle grid -->
                    <div class="grid-2" style="gap: 16px; margin-bottom: 14px;">
                        <div class="field-wrap">
                            <label class="field-label" for="customer_search" style="margin-bottom: 6px; display: block;">
                                Customer <span class="req" title="Required" style="color: #ef4444;">*</span>
                            </label>
                            <input type="text" id="customer_search" class="field-input"
                                placeholder="Search customers…" autocomplete="off"
                                value="<?= esc($case['customer_name'] ?? '') ?>"
                                style="padding: 8px 12px; border-radius: 6px; border: 1px solid #d1d5db; width: 100%; font-size: 14px; box-sizing: border-box;">
                            <input type="hidden" id="customer_id" name="customer_id" value="<?= esc($case['customer_id'] ?? '') ?>">
                        </div>

                        <div class="field-wrap">
                            <label class="field-label" for="vehicle_id" style="margin-bottom: 6px; display: block;">
                                Vehicle <span class="req" title="Required" style="color: #ef4444;">*</span>
                            </label>
                            <select name="vehicle_id"
                                    id="vehicle_id"
                                    class="field-select"
                                    style="padding: 8px 12px; border-radius: 6px; border: 1px solid #d1d5db; width: 100%; font-size: 14px; background: #fff; box-sizing: border-box;">
                                <option value="">Select vehicle…</option>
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

                    <!-- Helper text -->
                    <p class="field-help" style="margin: 0; padding: 8px 0 4px 0; font-size: 13px; color: #6b7280;">
                        <i class="fa-regular fa-circle-info" style="margin-right: 6px;"></i>
                        Select the vehicle — warranty and service history will appear in the sidebar once selected.
                    </p>

                </div><!-- /section-body -->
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
                                <button type="button" class="seg-btn" id="prio-Medium" onclick="selectPriority('Medium')">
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
                                <button type="button" class="seg-btn" id="status-Open" onclick="selectStatus('Open')">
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
                                    value="<?= esc($case['request_date'] ?? date('Y-m-d')) ?>">
                          </div>

                          <div class="field-wrap">
                              <label class="field-label" for="assigned_staff">
                                  Assigned staff <span class="req" title="Required"></span>
                              </label>
                              <select id="assigned_staff" name="assigned_staff_id" class="field-select">
                                  <option value="">Search for staff…</option>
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
                              oninput="updateCharCount()"><?= esc($case['description'] ?? '') ?></textarea>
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
                            <i class="fa-solid <?= $isEdit ? 'fa-check' : 'fa-floppy-disk' ?>"></i>
                            <?= $isEdit ? 'Update case' : 'Save case' ?>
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
                <button class="feed-pill" onclick="filterFeed('status',this)">Status</button>
                <button class="feed-pill" onclick="filterFeed('priority',this)">Priority</button>
                <button class="feed-pill" onclick="filterFeed('assignment',this)">Assigned</button>
                <button class="feed-pill" onclick="filterFeed('system',this)">Case Edits</button>
            </div>

            <div class="feed-body" id="asc-feed"></div>

            <div class="activity-footer">
                <div class="staff-avatar" style="width:28px;height:28px;font-size:10px;flex-shrink:0;"><?= esc(strtoupper(substr(auth()->user()->first_name ?? '', 0, 1) . substr(auth()->user()->last_name ?? '', 0, 1))) ?></div>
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
   CUSTOMER + INVOICE AUTOCOMPLETE  (using jQuery UI)
   ════════════════════════════════════════════ */
$(document).ready(function() {
    if (typeof jQuery === 'undefined') {
        return;
    }

    if (typeof $.ui === 'undefined' || typeof $.ui.autocomplete === 'undefined') {
        $.getScript('https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js')
            .done(function() {
                if (!$('link[href*="jquery-ui.min.css"]').length) {
                    $('head').append(
                        '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">'
                    );
                }
                initCustomerAutocomplete();
                initInvoiceAutocomplete();
            })
            .fail(function() {
                initCustomerAutocompleteFallback();
            });
    } else {
        initCustomerAutocomplete();
        initInvoiceAutocomplete();
    }

    function initCustomerAutocomplete() {
        var $input = $("#customer_search");
        if ($input.length === 0) return;

        $input.autocomplete({
            source: function(request, response) {
                if (!request.term || request.term.length < 2) {
                    response([]);
                    return;
                }

                $.ajax({
                    url: "<?= $adminLink ?>clientAutocomplete",
                    type: "GET",
                    dataType: "json",
                    data: { term: request.term },
                    success: function(data) {
                        if (Array.isArray(data) && data.length > 0) {
                            response($.map(data, function(item) {
                                return {
                                    label: item.title,
                                    value: item.value,
                                    id: item.id,
                                    tin: item.tin,
                                    phone: item.phone,
                                    place: item.place,
                                    contact_person: item.contact_person
                                };
                            }));
                        } else {
                            response([]);
                        }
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
        })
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
    }

    function initCustomerAutocompleteFallback() {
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
                    $('#customer-autocomplete-results').remove();
                    if (!data || data.length === 0) return;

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
                            .on('mouseenter', function() { $(this).css('background', '#f0f0f0'); })
                            .on('mouseleave', function() { $(this).css('background', 'white'); });
                        $results.append($item);
                    });

                    var offset = $input.offset();
                    $results.css({ top: offset.top + $input.outerHeight(), left: offset.left });
                    $('body').append($results);
                }
            });
        });

        $(document).on('click', function() {
            setTimeout(function() { $('#customer-autocomplete-results').remove(); }, 200);
        });
    }

    function initInvoiceAutocomplete() {
        var $input = $("#invoice_reference_search");
        if ($input.length === 0) return;

        $input.autocomplete({
            source: function(request, response) {
                if (!request.term || request.term.length < 2) {
                    response([]);
                    return;
                }
                $.ajax({
                    url: "<?= $adminLink ?>invoiceAutocomplete",
                    type: "GET",
                    dataType: "json",
                    data: { term: request.term },
                    success: function(data) {
                        if (Array.isArray(data) && data.length > 0) {
                            response($.map(data, function(item) {
                                return {
                                    label: item.title,
                                    value: item.value,
                                    id: item.id,
                                    client_title: item.client_title,
                                    issue_date: item.issue_date
                                };
                            }));
                        } else {
                            response([]);
                        }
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
        })
        .autocomplete("instance")._renderItem = function(ul, item) {
            return $("<li>")
                .append(
                    "<div class='ts-option-row'>"
                    + "<span class='ts-option-name'>" + item.value + "</span>"
                    + "<span class='ts-option-meta'>"
                    + (item.client_title && item.client_title !== '—' ? item.client_title + " &nbsp;·&nbsp; " : "")
                    + (item.issue_date || "")
                    + "</span></div>"
                )
                .appendTo(ul);
        };
    }
});

/* ════════════════════════════════════════════
   INVOICE → AUTO-FILL CUSTOMER / VEHICLE / WARRANTY / DATE
   ════════════════════════════════════════════ */
function loadInvoiceDetails(invoiceId) {
    if (!invoiceId) return;

    $.ajax({
        url: "<?= $adminLink ?>getInvoiceDetails/" + invoiceId,
        type: "GET",
        dataType: "json",
        success: function(data) {
            if (data.error) return;

            if (data.customer && data.customer.id) {
                $("#customer_search").val(data.customer.value);
                $("#customer_id").val(data.customer.id);
                renderCustomerSnapshot({
                    value: data.customer.value,
                    phone: data.customer.phone,
                    tin: data.customer.tin,
                    place: data.customer.place,
                    contact_person: data.customer.contact_person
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
            $("#invoice-meta-row").css('display', 'flex');

            recalcCompletion();
        }
    });
}

/* ════════════════════════════════════════════
   REQUEST TYPE
   ════════════════════════════════════════════ */
function selectType(val) {
    if (!val) return;
    document.querySelectorAll('[id^="type-"]').forEach(function(b) {
        b.classList.remove('active-type', 'seg-invalid');
    });
    var btn = document.getElementById('type-' + val);
    if (btn) btn.classList.add('active-type');
    document.getElementById('input_request_type').value = val;
    recalcCompletion();
}

/* ════════════════════════════════════════════
   PRIORITY  (persists immediately when editing an existing case)
   ════════════════════════════════════════════ */
var PRIO_CLS = { Low:'active-low', Medium:'active-medium', High:'active-high', Urgent:'active-urgent' };

function selectPriority(val, silent) {
    document.querySelectorAll('[id^="prio-"]').forEach(function(b) {
        Object.values(PRIO_CLS).forEach(function(c) { b.classList.remove(c); });
    });
    var btn = document.getElementById('prio-' + val);
    if (btn) btn.classList.add(PRIO_CLS[val]);
    document.getElementById('input_priority').value = val;

    if (!silent && isEditCase && caseHashId) {
        $.post("<?= $adminLink ?>changePriority/" + caseHashId, { value: val }, function(res) {
            if (res.success) loadActivities(currentFilter);
        }, 'json');
    }
}

/* ════════════════════════════════════════════
   STATUS  (persists immediately when editing an existing case)
   ════════════════════════════════════════════ */
var STAT_CLS = { Open:'active-open', 'In Progress':'active-progress', Closed:'active-closed' };

function selectStatus(val, silent) {
    document.querySelectorAll('[id^="status-"]').forEach(function(b) {
        Object.values(STAT_CLS).forEach(function(c) { b.classList.remove(c); });
    });
    var btn = document.getElementById('status-' + val);
    if (btn) btn.classList.add(STAT_CLS[val]);
    document.getElementById('input_status').value = val;

    if (!silent && isEditCase && caseHashId) {
        $.post("<?= $adminLink ?>changeStatus/" + caseHashId, { value: val }, function(res) {
            if (res.success) loadActivities(currentFilter);
        }, 'json');
    }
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
if (typeof TomSelect !== 'undefined') {
    try {
        window.vehicleTomSelect = new TomSelect('#vehicle_id', {
            maxOptions: 2000,
            placeholder: 'Search vehicles…',
            plugins: ['clear_button'],
            sortField: [{ field: 'text', direction: 'asc' }],
            searchField: ['text', 'data-make', 'data-model', 'data-plate', 'data-chassis'],
            render: {
                option: function(data, escape) {
                    var opt = document.querySelector('#vehicle_id option[value="' + escape(data.value) + '"]');
                    var make = opt ? opt.getAttribute('data-make') : '';
                    var model = opt ? opt.getAttribute('data-model') : '';
                    var plate = opt ? opt.getAttribute('data-plate') : '';
                    var chassis = opt ? opt.getAttribute('data-chassis') : '';
                    var vstatus = opt ? opt.getAttribute('data-vstatus') : '';
                    var year = opt ? opt.getAttribute('data-year') : '';

                    var chipMap = { 'active': 'ts-chip-active', 'sold': 'ts-chip-sold', 'in_repair': 'ts-chip-in_repair', 'retired': 'ts-chip-retired' };
                    var chipCls = chipMap[vstatus] || 'ts-chip-sold';
                    var chipLbl = vstatus ? vstatus.replace('_', ' ') : '';

                    return '<div class="ts-option-row">'
                        + '<span class="ts-option-name">' + escape(data.text) + '</span>'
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
    } catch (e) {}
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
    var chipHtml = vstatus ? '<span class="chip ' + chipCls + '">' + chipLbl + '</span>' : '—';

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
   ACTIVITY FEED — now backed by the server
   ════════════════════════════════════════════ */
var currentActivities = [];
var currentFilter = 'all';

function loadActivities(type) {
    if (!isEditCase || !caseHashId) {
        renderEmptyFeed();
        return;
    }
    $.ajax({
        url: "<?= $adminLink ?>getActivities/" + caseHashId,
        type: 'GET',
        dataType: 'json',
        data: { type: type || 'all' },
        success: function(res) {
            if (res.success) {
                currentActivities = res.feed;
                renderFeed();
            } else {
                renderEmptyFeed();
            }
        },
        error: function() { renderEmptyFeed(); }
    });
}

function renderEmptyFeed() {
    var feed = document.getElementById('asc-feed');
    if (!feed) return;
    feed.innerHTML = '<div class="snap-empty"><i class="fa-regular fa-clock"></i><p>'
        + (isEditCase ? 'No activity for this filter yet.' : 'Activity will appear here once the case is saved.')
        + '</p></div>';
}

function filterFeed(f, btn) {
    currentFilter = f;
    document.querySelectorAll('.feed-pill').forEach(function(b) { b.classList.remove('active'); });
    btn.classList.add('active');
    loadActivities(f);
}

/**
 * Pick a dot color + icon for a feed entry. Comments/status/priority/
 * assignment map 1:1, but "system" covers everything logged from update()
 * (customer, vehicle, request type, date, invoice, description, the
 * original "opened a new case" line) — those are told apart by keywords in
 * the action text so the feed doesn't render the exact same icon for every
 * kind of edit.
 */
function iconForActivity(e) {
    if (e.type === 'comment')    return { cls: 'd-gray',   icon: 'fa-comment' };
    if (e.type === 'status')     return { cls: 'd-amber',  icon: 'fa-sliders' };
    if (e.type === 'priority')   return { cls: 'd-amber',  icon: 'fa-gauge-high' };
    if (e.type === 'assignment') return { cls: 'd-blue',   icon: 'fa-user-check' };

    var a = (e.action || '').toLowerCase();
    if (a.indexOf('opened') !== -1)        return { cls: 'd-blue',   icon: 'fa-circle-plus' };
    if (a.indexOf('customer') !== -1)      return { cls: 'd-purple', icon: 'fa-user' };
    if (a.indexOf('vehicle') !== -1)       return { cls: 'd-green',  icon: 'fa-tractor' };
    if (a.indexOf('request type') !== -1)  return { cls: 'd-blue',   icon: 'fa-tag' };
    if (a.indexOf('date') !== -1)          return { cls: 'd-amber',  icon: 'fa-calendar-days' };
    if (a.indexOf('invoice') !== -1)       return { cls: 'd-purple', icon: 'fa-file-invoice' };
    if (a.indexOf('description') !== -1)   return { cls: 'd-gray',   icon: 'fa-file-lines' };
    if (a.indexOf('no changes') !== -1)    return { cls: 'd-gray',   icon: 'fa-circle-check' };
    return { cls: 'd-gray', icon: 'fa-circle-info' };
}

function renderFeed() {
    var feed = document.getElementById('asc-feed');
    if (!feed) return;

    if (!currentActivities.length) {
        renderEmptyFeed();
        return;
    }

    var html = '';
    var lastDate = null;

    currentActivities.forEach(function(e, i) {
        if (e.date !== lastDate) {
            html += '<div class="feed-divider">'
                + '<div class="feed-divider-line"></div>'
                + '<span>' + e.date + '</span>'
                + '<div class="feed-divider-line"></div></div>';
            lastDate = e.date;
        }

        var dot = iconForActivity(e);
        var tagHtml = e.tag ? '<span class="feed-badge ' + e.tag.class + '">' + e.tag.label + '</span>' : '';
        var detailHtml = e.detail ? '<div class="feed-detail">' + e.detail + '</div>' : '';
        var isLast = i === currentActivities.length - 1;

        html += '<div class="feed-item">'
            + (!isLast ? '<div class="feed-line"></div>' : '')
            + '<div class="feed-dot ' + dot.cls + '"><i class="fa-solid ' + dot.icon + '"></i></div>'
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

    if (!isEditCase || !caseHashId) {
        alert('Save the case first, then you can add notes to its activity feed.');
        return;
    }

    $.ajax({
        url: "<?= $adminLink ?>addNote/" + caseHashId,
        type: 'POST',
        dataType: 'json',
        data: { note: val },
        success: function(res) {
            if (res.success) {
                inp.value = '';
                currentActivities = res.feed;
                renderFeed();
            } else {
                alert(res.message || 'Could not add note.');
            }
        },
        error: function() { alert('Could not add note.'); }
    });
}

/* ════════════════════════════════════════════
   FORM SUBMIT — create or update, via AJAX
   ════════════════════════════════════════════ */
document.getElementById('asc-form').addEventListener('submit', function(e) {
    e.preventDefault();

    var url = isEditCase
        ? "<?= $adminLink ?>update/" + caseHashId
        : "<?= $adminLink ?>save";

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
    $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> Saving…');

    $.ajax({
        url: url,
        type: 'POST',
        dataType: 'json',
        data: payload,
        success: function(res) {
            if (res.success) {
                window.location.href = res.redirect;
            } else {
                $btn.prop('disabled', false).html(originalLabel);
                var msg = res.errors ? Object.values(res.errors).join('\n') : (res.message || 'Something went wrong.');
                alert(msg);
            }
        },
        error: function() {
            $btn.prop('disabled', false).html(originalLabel);
            alert('Failed to save the case. Please try again.');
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
    // Prefill UI state from the loaded case without re-triggering server writes.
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

    setTimeout(function() { renderVehicleSnapshot(); }, 150); // after TomSelect finishes init
    <?php endif; ?>
});

/* ════════════════════════════════════════════
   STAFF TOMSELECT
   ════════════════════════════════════════════ */
if (typeof TomSelect !== 'undefined') {
    try {
        const staffSelect = new TomSelect('#assigned_staff', {
            maxOptions: 100,
            placeholder: 'Search for staff…',
            plugins: ['clear_button'],
            sortField: [{ field: 'text', direction: 'asc' }],
            searchField: ['text', 'data-first-name', 'data-last-name', 'data-employee-code'],
            render: {
                option: function(data, escape) {
                    var opt = document.querySelector('#assigned_staff option[value="' + escape(data.value) + '"]');
                    var firstName = opt ? opt.getAttribute('data-first-name') : '';
                    var lastName = opt ? opt.getAttribute('data-last-name') : '';
                    var employeeCode = opt ? opt.getAttribute('data-employee-code') : '';
                    var jobTitle = opt ? opt.getAttribute('data-job-title') : '';

                    var initials = (firstName ? firstName.charAt(0) : '') + (lastName ? lastName.charAt(0) : '');
                    initials = initials.toUpperCase() || '?';

                    var isCurrentUser = data.value && data.value == <?= auth()->id() ?>;
                    var statusBadge = isCurrentUser ? '<span class="ts-chip ts-chip-active" style="font-size:9px;padding:1px 6px;">You</span>' : '';

                    return '<div class="ts-option-row">'
                        + '<span class="ts-option-name" style="display:flex;align-items:center;gap:8px;">'
                        + '<span style="display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:50%;background:linear-gradient(135deg, var(--blue), #4B9CE0);color:#fff;font-size:11px;font-weight:600;flex-shrink:0;">'
                        + initials
                        + '</span>'
                        + '<span>' + escape(data.text) + '</span>'
                        + (statusBadge ? ' ' + statusBadge : '')
                        + '</span>'
                        + '<span class="ts-option-meta">'
                        + (employeeCode ? '<span style="font-family:monospace;font-size:11px;color:var(--subtle);">' + escape(employeeCode) + '</span>' : '')
                        + (jobTitle ? ' &nbsp;·&nbsp; ' + escape(jobTitle) : '')
                        + '</span>'
                        + '</div>';
                },
                item: function(data, escape) {
                    var opt = document.querySelector('#assigned_staff option[value="' + escape(data.value) + '"]');
                    var firstName = opt ? opt.getAttribute('data-first-name') : '';
                    var lastName = opt ? opt.getAttribute('data-last-name') : '';
                    var initials = (firstName ? firstName.charAt(0) : '') + (lastName ? lastName.charAt(0) : '');
                    initials = initials.toUpperCase() || '?';

                    return '<div class="staff-row" style="display:flex;align-items:center;gap:6px;padding:2px 0;">'
                        + '<div class="staff-avatar" style="width:24px;height:24px;font-size:9px;flex-shrink:0;">' + initials + '</div>'
                        + '<span>' + escape(data.text) + '</span>'
                        + '</div>';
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
</script>

<?php $this->endSection() ?>