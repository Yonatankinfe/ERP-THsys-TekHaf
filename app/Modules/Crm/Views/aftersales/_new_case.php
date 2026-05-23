<?php $this->extend('master') ?>
<?php $this->section('main') ?>

<?php
/**
 * After-Sales Case — Create View
 * Redesigned UI: toggle buttons for type/priority/status,
 * section-based card layout, DM Sans + Syne typography.
 */
?>

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Syne:wght@500;600;700&display=swap" rel="stylesheet">

<style>
/* ── Root ─────────────────────────────────────────────────────── */
.asc-root {
    font-family: 'DM Sans', var(--tblr-font-sans-serif, sans-serif);
    max-width: 860px;
}

/* ── Page header ──────────────────────────────────────────────── */
.asc-page-header {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    margin-bottom: 2rem;
    padding-bottom: 1.5rem;
    border-bottom: 1px solid var(--tblr-border-color, #e6e7e9);
}

.asc-header-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: #E6F1FB;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.asc-header-icon i { font-size: 22px; color: #185FA5; }

.asc-page-header h1 {
    font-family: 'Syne', sans-serif;
    font-size: 1.35rem;
    font-weight: 700;
    margin: 0 0 4px;
    letter-spacing: -0.3px;
    color: var(--tblr-body-color);
}
.asc-page-header p {
    font-size: 0.8125rem;
    color: var(--tblr-secondary, #6c757d);
    margin: 0;
}

/* ── Card ─────────────────────────────────────────────────────── */
.asc-card {
    background: var(--tblr-card-bg, #fff);
    border: 1px solid var(--tblr-border-color, #e6e7e9);
    border-radius: 12px;
    overflow: hidden;
}

/* ── Sections ─────────────────────────────────────────────────── */
.asc-section {
    padding: 1.5rem 1.75rem;
    border-bottom: 1px solid var(--tblr-border-color, #e6e7e9);
}
.asc-section:last-child { border-bottom: none; }

.asc-section-label {
    display: flex;
    align-items: center;
    gap: 7px;
    margin-bottom: 1.1rem;
}
.asc-section-label i {
    font-size: 15px;
    color: var(--tblr-secondary, #6c757d);
}
.asc-section-label span {
    font-size: 0.6875rem;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--tblr-secondary, #6c757d);
}

/* ── Form fields ──────────────────────────────────────────────── */
.asc-label {
    display: block;
    font-size: 0.75rem;
    font-weight: 500;
    color: var(--tblr-secondary, #6c757d);
    margin-bottom: 6px;
    letter-spacing: 0.02em;
}
.asc-label .req-dot {
    display: inline-block;
    width: 5px;
    height: 5px;
    border-radius: 50%;
    background: #E24B4A;
    margin-left: 3px;
    vertical-align: middle;
}

.asc-select,
.asc-input,
.asc-textarea {
    font-family: 'DM Sans', sans-serif;
    font-size: 0.875rem;
    padding: 9px 12px;
    background: var(--tblr-light, #f8f9fa);
    border: 1px solid var(--tblr-border-color, #e6e7e9);
    border-radius: 8px;
    color: var(--tblr-body-color);
    width: 100%;
    box-sizing: border-box;
    transition: border-color 0.15s, background 0.15s, box-shadow 0.15s;
    outline: none;
}
.asc-select:hover,
.asc-input:hover,
.asc-textarea:hover {
    border-color: #adb5bd;
}
.asc-select:focus,
.asc-input:focus,
.asc-textarea:focus {
    border-color: #378ADD;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(55,138,221,0.12);
}
.asc-input[readonly] {
    color: var(--tblr-secondary, #6c757d);
    cursor: default;
}
.asc-textarea {
    resize: vertical;
    min-height: 130px;
    line-height: 1.65;
}

/* ── Toggle buttons — shared ─────────────────────────────────── */
.asc-toggle-group {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.asc-toggle-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    border-radius: 8px;
    border: 1px solid var(--tblr-border-color, #e6e7e9);
    background: var(--tblr-light, #f8f9fa);
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.8125rem;
    font-weight: 500;
    color: var(--tblr-secondary, #6c757d);
    transition: all 0.15s;
    white-space: nowrap;
    user-select: none;
}
.asc-toggle-btn i { font-size: 15px; }
.asc-toggle-btn:hover {
    border-color: #adb5bd;
    color: var(--tblr-body-color);
}

/* Request Type */
.asc-toggle-btn.active-type {
    background: #E6F1FB;
    border-color: #185FA5;
    color: #185FA5;
}

/* Priority */
.asc-toggle-btn.active-low      { background: #EAF3DE; border-color: #639922; color: #3B6D11; }
.asc-toggle-btn.active-medium   { background: #FAEEDA; border-color: #BA7517; color: #854F0B; }
.asc-toggle-btn.active-high     { background: #FAECE7; border-color: #993C1D; color: #993C1D; }
.asc-toggle-btn.active-urgent   { background: #FCEBEB; border-color: #A32D2D; color: #791F1F; }

/* Status */
.asc-toggle-btn.active-open     { background: #E6F1FB; border-color: #185FA5; color: #185FA5; }
.asc-toggle-btn.active-progress { background: #FAEEDA; border-color: #BA7517; color: #854F0B; }
.asc-toggle-btn.active-closed   { background: #EAF3DE; border-color: #3B6D11; color: #3B6D11; }

/* ── Staff field row ──────────────────────────────────────────── */
.asc-staff-row {
    display: flex;
    align-items: center;
    gap: 10px;
}
.asc-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #E6F1FB;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.6875rem;
    font-weight: 600;
    color: #185FA5;
    flex-shrink: 0;
    letter-spacing: 0.5px;
}

/* ── Char counter ─────────────────────────────────────────────── */
.asc-char-counter {
    font-size: 0.6875rem;
    color: var(--tblr-secondary, #6c757d);
    text-align: right;
    margin-top: 5px;
}

/* ── Footer ───────────────────────────────────────────────────── */
.asc-footer {
    padding: 1.25rem 1.75rem;
    background: var(--tblr-light, #f8f9fa);
    border-top: 1px solid var(--tblr-border-color, #e6e7e9);
    display: flex;
    align-items: center;
    gap: 10px;
}

.btn-asc-primary {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 9px 22px;
    border-radius: 8px;
    background: #185FA5;
    border: none;
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.875rem;
    font-weight: 500;
    color: #fff;
    transition: background 0.15s, transform 0.1s;
    text-decoration: none;
}
.btn-asc-primary:hover  { background: #0C447C; color: #fff; }
.btn-asc-primary:active { transform: scale(0.98); }
.btn-asc-primary i      { font-size: 16px; }

.btn-asc-secondary {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 9px 18px;
    border-radius: 8px;
    background: transparent;
    border: 1px solid var(--tblr-border-color, #e6e7e9);
    cursor: pointer;
    font-family: 'DM Sans', sans-serif;
    font-size: 0.875rem;
    font-weight: 400;
    color: var(--tblr-secondary, #6c757d);
    text-decoration: none;
    transition: background 0.15s, color 0.15s;
}
.btn-asc-secondary:hover {
    background: var(--tblr-light, #f8f9fa);
    color: var(--tblr-body-color);
}

/* ── Deleted-page alert ───────────────────────────────────────── */
.asc-alert-danger {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 1.25rem;
    padding: 12px 16px;
    background: #FCEBEB;
    border: 1px solid #F09595;
    border-radius: 8px;
    font-size: 0.875rem;
    color: #791F1F;
}
.asc-alert-danger a { color: #A32D2D; font-weight: 500; }
</style>

<x-page-head>
    <div class="asc-root">
        <div class="asc-page-header">
            <div class="asc-header-icon">
                <i class="ti ti-tools"></i>
            </div>
            <div>
                <h1>New After-Sales Case</h1>
                <p>Create and manage customer after-sales service requests</p>
            </div>
        </div>
    </div>
</x-page-head>

<div class="asc-root">

<form action="<?= $adminLink . 'save' ?>" method="post" autocomplete="off">
    <?= csrf_field() ?>

    <!-- Hidden fields synced by JS toggle buttons -->
    <input type="hidden" name="request_type" id="input_request_type" value="">
    <input type="hidden" name="priority"     id="input_priority"     value="Medium">
    <input type="hidden" name="status"       id="input_status"       value="Open">

    <div class="asc-card">

        <!-- ① Customer Information ──────────────────────────────── -->
        <div class="asc-section">
            <div class="asc-section-label">
                <i class="ti ti-user"></i>
                <span>Customer information</span>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="asc-label" for="customer_id">
                        Customer <span class="req-dot" title="required"></span>
                    </label>
                    <select name="customer_id" id="customer_id" class="asc-select" required>
                        <option value="">Select customer...</option>
                        <?php if (isset($customers)) : ?>
                            <?php foreach ($customers as $customer) : ?>
                                <option value="<?= $customer->id ?>">
                                    <?= esc($customer->name) ?>
                                </option>
                            <?php endforeach ?>
                        <?php endif ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="asc-label" for="tractor_id">
                        Tractor <span class="req-dot" title="required"></span>
                    </label>
                    <select name="tractor_id" id="tractor_id" class="asc-select" required>
                        <option value="">Select tractor...</option>
                        <?php if (isset($tractors)) : ?>
                            <?php foreach ($tractors as $tractor) : ?>
                                <option value="<?= $tractor->id ?>">
                                    <?= esc($tractor->model_name ?? $tractor->name) ?>
                                </option>
                            <?php endforeach ?>
                        <?php endif ?>
                    </select>
                </div>
            </div>
        </div>

        <!-- ② Request Type ──────────────────────────────────────── -->
        <div class="asc-section">
            <div class="asc-section-label">
                <i class="ti ti-tag"></i>
                <span>Request type <span style="color:#E24B4A">*</span></span>
            </div>

            <div class="asc-toggle-group" role="group" aria-label="Select request type">
                <button type="button" class="asc-toggle-btn" id="type-Warranty"
                        onclick="selectType('Warranty')">
                    <i class="ti ti-shield-check"></i> Warranty
                </button>
                <button type="button" class="asc-toggle-btn" id="type-Service"
                        onclick="selectType('Service')">
                    <i class="ti ti-settings"></i> Service
                </button>
                <button type="button" class="asc-toggle-btn" id="type-Complaint"
                        onclick="selectType('Complaint')">
                    <i class="ti ti-message-exclamation"></i> Complaint
                </button>
            </div>
        </div>

        <!-- ③ Priority & Status ─────────────────────────────────── -->
        <div class="asc-section">
            <div class="asc-section-label">
                <i class="ti ti-adjustments-horizontal"></i>
                <span>Priority &amp; status</span>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="asc-label">Priority</label>
                    <div class="asc-toggle-group" role="group" aria-label="Select priority">
                        <button type="button" class="asc-toggle-btn" id="prio-Low"
                                onclick="selectPriority('Low')">
                            <i class="ti ti-circle-dot"></i> Low
                        </button>
                        <button type="button" class="asc-toggle-btn active-medium" id="prio-Medium"
                                onclick="selectPriority('Medium')">
                            <i class="ti ti-alert-circle"></i> Medium
                        </button>
                        <button type="button" class="asc-toggle-btn" id="prio-High"
                                onclick="selectPriority('High')">
                            <i class="ti ti-alert-triangle"></i> High
                        </button>
                        <button type="button" class="asc-toggle-btn" id="prio-Urgent"
                                onclick="selectPriority('Urgent')">
                            <i class="ti ti-urgent"></i> Urgent
                        </button>
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="asc-label">Status</label>
                    <div class="asc-toggle-group" role="group" aria-label="Select status">
                        <button type="button" class="asc-toggle-btn active-open" id="status-Open"
                                onclick="selectStatus('Open')">
                            <i class="ti ti-circle"></i> Open
                        </button>
                        <button type="button" class="asc-toggle-btn" id="status-In Progress"
                                onclick="selectStatus('In Progress')">
                            <i class="ti ti-loader"></i> In Progress
                        </button>
                        <button type="button" class="asc-toggle-btn" id="status-Closed"
                                onclick="selectStatus('Closed')">
                            <i class="ti ti-circle-check"></i> Closed
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ④ Scheduling ─────────────────────────────────────────── -->
        <div class="asc-section">
            <div class="asc-section-label">
                <i class="ti ti-calendar-event"></i>
                <span>Scheduling</span>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="asc-label" for="request_date">
                        Request date <span class="req-dot" title="required"></span>
                    </label>
                    <input
                        type="date"
                        name="request_date"
                        id="request_date"
                        class="asc-input"
                        value="<?= date('Y-m-d') ?>"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label class="asc-label">Assigned staff</label>
                    <div class="asc-staff-row">
                        <?php
                            // Build initials from the logged-in user's name
                            $staffName   = auth()->user()->name ?? 'Current User';
                            $nameParts   = explode(' ', trim($staffName));
                            $initials    = strtoupper(
                                substr($nameParts[0], 0, 1) .
                                (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : '')
                            );
                        ?>
                        <div class="asc-avatar" aria-hidden="true"><?= esc($initials) ?></div>
                        <input
                            type="text"
                            class="asc-input"
                            style="padding: 8px 10px;"
                            value="<?= esc($staffName) ?>"
                            readonly
                        >
                    </div>
                </div>
            </div>
        </div>

        <!-- ⑤ Problem Description ───────────────────────────────── -->
        <div class="asc-section">
            <div class="asc-section-label">
                <i class="ti ti-file-description"></i>
                <span>Problem description</span>
            </div>

            <label class="asc-label" for="description">
                Describe the issue <span class="req-dot" title="required"></span>
            </label>
            <textarea
                name="description"
                id="description"
                class="asc-textarea"
                placeholder="Describe the customer issue, tractor problem, service request, or complaint in detail..."
                oninput="updateCharCount()"
                required
            ></textarea>
            <div class="asc-char-counter">
                <span id="char-count">0</span> characters
            </div>
        </div>

        <!-- ⑥ Footer / Actions ──────────────────────────────────── -->
        <div class="asc-footer">
            <button type="submit" class="btn-asc-primary">
                <i class="ti ti-device-floppy"></i>
                Save case
            </button>
            <a href="<?= $adminLink ?>" class="btn-asc-secondary">
                <i class="ti ti-x" style="font-size:14px"></i>
                Cancel
            </a>
        </div>

    </div><!-- /.asc-card -->

</form>

<?php if (isset($page) && $page->deleted_at !== null) : ?>
<div class="asc-alert-danger">
    <i class="ti ti-alert-circle" style="font-size:18px; flex-shrink:0"></i>
    <div>
        <?= lang('Pages.pageWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($page->deleted_at)->humanize() ?>.
        <a href="<?= url_to('recycler-restore', 'pages', $page->id) ?>">
            <?= lang('Pages.restorePage') ?>
        </a>
    </div>
</div>
<?php endif; ?>

</div><!-- /.asc-root -->

<script>
/* ── Request Type ───────────────────────────────────────────── */
function selectType(val) {
    document.querySelectorAll('[id^="type-"]').forEach(function(btn) {
        btn.classList.remove('active-type');
    });
    var btn = document.getElementById('type-' + val);
    if (btn) btn.classList.add('active-type');
    document.getElementById('input_request_type').value = val;
}

/* ── Priority ───────────────────────────────────────────────── */
var priorityClasses = {
    'Low': 'active-low',
    'Medium': 'active-medium',
    'High': 'active-high',
    'Urgent': 'active-urgent'
};

function selectPriority(val) {
    document.querySelectorAll('[id^="prio-"]').forEach(function(btn) {
        Object.values(priorityClasses).forEach(function(cls) {
            btn.classList.remove(cls);
        });
    });
    var btn = document.getElementById('prio-' + val);
    if (btn && priorityClasses[val]) btn.classList.add(priorityClasses[val]);
    document.getElementById('input_priority').value = val;
}

/* ── Status ─────────────────────────────────────────────────── */
var statusClasses = {
    'Open': 'active-open',
    'In Progress': 'active-progress',
    'Closed': 'active-closed'
};

function selectStatus(val) {
    document.querySelectorAll('[id^="status-"]').forEach(function(btn) {
        Object.values(statusClasses).forEach(function(cls) {
            btn.classList.remove(cls);
        });
    });
    var btn = document.getElementById('status-' + val);
    if (btn && statusClasses[val]) btn.classList.add(statusClasses[val]);
    document.getElementById('input_status').value = val;
}

/* ── Character counter ──────────────────────────────────────── */
function updateCharCount() {
    var len = document.getElementById('description').value.length;
    document.getElementById('char-count').textContent = len;
}

/* ── Require request_type before submit ─────────────────────── */
document.querySelector('form').addEventListener('submit', function(e) {
    if (!document.getElementById('input_request_type').value) {
        e.preventDefault();
        var section = document.querySelector('[id^="type-"]').closest('.asc-section');
        section.style.boxShadow = 'inset 0 0 0 2px #E24B4A';
        setTimeout(function() { section.style.boxShadow = ''; }, 2000);
        document.querySelector('[id^="type-"]').focus();
    }
});
</script>

<?php $this->endSection() ?>