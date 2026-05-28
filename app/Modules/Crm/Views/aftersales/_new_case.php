<?php
    /**
     * After-Sales Case — Modal View
     * Compact modal layout preserving the toggle-button UX.
     */
    
    $staffName = auth()->user()->name ?? 'Current User';
    $nameParts = explode(' ', trim($staffName));
    $initials  = strtoupper(
        substr($nameParts[0], 0, 1) .
        (isset($nameParts[1]) ? substr($nameParts[1], 0, 1) : '')
    );
    ?>
    
    

<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<style>
    /* ── Modal sizing ────────────────────────────────────────────── */
    #asc-modal .modal-dialog {
        max-width: 680px;
    }
    #asc-modal .modal-content {
        border: none;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        font-family: 'DM Sans', var(--tblr-font-sans-serif, sans-serif);
    }
    
    /* ── Header ──────────────────────────────────────────────────── */
    #asc-modal .modal-header {
        padding: 1.1rem 1.5rem;
        border-bottom: 1px solid var(--tblr-border-color, #e6e7e9);
        background: var(--tblr-card-bg, #fff);
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .asc-modal-icon {
        width: 36px;
        height: 36px;
        border-radius: 9px;
        background: #E6F1FB;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .asc-modal-icon i { font-size: 18px; color: #185FA5; }
    
    #asc-modal .modal-title {
        font-size: 0.9375rem;
        font-weight: 600;
        color: var(--tblr-body-color);
        flex: 1;
        margin: 0;
    }
    #asc-modal .modal-title small {
        display: block;
        font-size: 0.75rem;
        font-weight: 400;
        color: var(--tblr-secondary, #6c757d);
        margin-top: 1px;
    }
    .asc-close-btn {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        border: 1px solid var(--tblr-border-color, #e6e7e9);
        background: transparent;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        color: var(--tblr-secondary, #6c757d);
        transition: background 0.15s, color 0.15s;
        flex-shrink: 0;
    }
    .asc-close-btn:hover {
        background: var(--tblr-light, #f8f9fa);
        color: var(--tblr-body-color);
    }
    .asc-close-btn i { font-size: 16px; }
    
    /* ── Body ────────────────────────────────────────────────────── */
    #asc-modal .modal-body {
        padding: 0;
        background: var(--tblr-light, #f8f9fa);
        max-height: 72vh;
        overflow-y: auto;
    }
    
    /* ── Sections ────────────────────────────────────────────────── */
    .asc-ms {
        background: var(--tblr-card-bg, #fff);
        border-bottom: 1px solid var(--tblr-border-color, #e6e7e9);
        padding: 1.1rem 1.5rem;
    }
    .asc-ms:last-child { border-bottom: none; }
    
    .asc-ms-label {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 0.85rem;
    }
    .asc-ms-label i {
        font-size: 13px;
        color: var(--tblr-secondary, #6c757d);
    }
    .asc-ms-label span {
        font-size: 0.625rem;
        font-weight: 600;
        letter-spacing: 0.09em;
        text-transform: uppercase;
        color: var(--tblr-secondary, #6c757d);
    }
    
    /* ── Fields ──────────────────────────────────────────────────── */
    .asc-lbl {
        display: block;
        font-size: 0.6875rem;
        font-weight: 500;
        color: var(--tblr-secondary, #6c757d);
        margin-bottom: 5px;
        letter-spacing: 0.02em;
    }
    .asc-lbl .req { color: #E24B4A; margin-left: 2px; }
    
    .asc-ctrl {
        font-family: 'DM Sans', sans-serif;
        font-size: 0.8125rem;
        padding: 8px 11px;
        background: var(--tblr-light, #f8f9fa);
        border: 1px solid var(--tblr-border-color, #e6e7e9);
        border-radius: 8px;
        color: var(--tblr-body-color);
        width: 100%;
        box-sizing: border-box;
        outline: none;
        transition: border-color 0.15s, background 0.15s, box-shadow 0.15s;
    }
    .asc-ctrl:hover   { border-color: #adb5bd; }
    .asc-ctrl:focus   { border-color: #378ADD; background: #fff; box-shadow: 0 0 0 3px rgba(55,138,221,0.12); }
    .asc-ctrl[readonly] { color: var(--tblr-secondary, #6c757d); cursor: default; }
    .asc-ctrl.asc-textarea { resize: vertical; min-height: 90px; line-height: 1.6; }
    
    /* ── Toggle buttons ──────────────────────────────────────────── */
    .asc-tg { display: flex; gap: 6px; flex-wrap: wrap; }
    
    .asc-tb {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 11px;
        border-radius: 7px;
        border: 1px solid var(--tblr-border-color, #e6e7e9);
        background: var(--tblr-light, #f8f9fa);
        cursor: pointer;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.75rem;
        font-weight: 500;
        color: var(--tblr-secondary, #6c757d);
        transition: all 0.15s;
        user-select: none;
        white-space: nowrap;
    }
    .asc-tb i { font-size: 13px; }
    .asc-tb:hover { border-color: #adb5bd; color: var(--tblr-body-color); }
    
    .asc-tb.at-type     { background:#E6F1FB; border-color:#185FA5; color:#185FA5; }
    .asc-tb.at-low      { background:#EAF3DE; border-color:#639922; color:#3B6D11; }
    .asc-tb.at-medium   { background:#FAEEDA; border-color:#BA7517; color:#854F0B; }
    .asc-tb.at-high     { background:#FAECE7; border-color:#993C1D; color:#993C1D; }
    .asc-tb.at-urgent   { background:#FCEBEB; border-color:#A32D2D; color:#791F1F; }
    .asc-tb.at-open     { background:#E6F1FB; border-color:#185FA5; color:#185FA5; }
    .asc-tb.at-progress { background:#FAEEDA; border-color:#BA7517; color:#854F0B; }
    .asc-tb.at-closed   { background:#EAF3DE; border-color:#3B6D11; color:#3B6D11; }
    
    /* ── Staff row ───────────────────────────────────────────────── */
    .asc-staff-row { display: flex; align-items: center; gap: 8px; }
    .asc-avatar {
        width: 28px; height: 28px; border-radius: 50%;
        background: #E6F1FB; flex-shrink: 0;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.625rem; font-weight: 600; color: #185FA5;
        letter-spacing: 0.5px;
    }
    
    /* ── Char counter ────────────────────────────────────────────── */
    .asc-cc {
        font-size: 0.625rem;
        color: var(--tblr-secondary, #6c757d);
        text-align: right;
        margin-top: 4px;
    }
    
    /* ── Footer ──────────────────────────────────────────────────── */
    #asc-modal .modal-footer {
        padding: 0.9rem 1.5rem;
        border-top: 1px solid var(--tblr-border-color, #e6e7e9);
        background: var(--tblr-card-bg, #fff);
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
    }
    .btn-asc-save {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 8px 20px; border-radius: 8px;
        background: #185FA5; border: none; cursor: pointer;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.8125rem; font-weight: 500; color: #fff;
        transition: background 0.15s, transform 0.1s;
    }
    .btn-asc-save:hover  { background: #0C447C; color: #fff; }
    .btn-asc-save:active { transform: scale(0.98); }
    .btn-asc-save i      { font-size: 15px; }
    
    .btn-asc-cancel {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 8px 16px; border-radius: 8px;
        background: transparent;
        border: 1px solid var(--tblr-border-color, #e6e7e9);
        cursor: pointer;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.8125rem; font-weight: 400;
        color: var(--tblr-secondary, #6c757d);
        text-decoration: none;
        transition: background 0.15s, color 0.15s;
    }
    .btn-asc-cancel:hover {
        background: var(--tblr-light, #f8f9fa);
        color: var(--tblr-body-color);
    }
    </style>
  <div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog">
    
        <form id="asc-form"
              action="<?= $adminLink . 'save' ?>"
              method="post"
              autocomplete="off">
 
            <?= csrf_field() ?>
 
            <!-- Hidden inputs synced by toggle buttons -->
            <input type="hidden" name="request_type" id="input_request_type" value="">
            <input type="hidden" name="priority"     id="input_priority"     value="Medium">
            <input type="hidden" name="status"       id="input_status"       value="Open">
 
            <div class="modal-content">
 
                <!-- Header -->
                <div class="modal-header">
                    <div class="asc-modal-icon">
                        <i class="ti ti-tools"></i>
                    </div>
                    <div class="modal-title" id="asc-modal-title">
                        New After-Sales Case
                        <small>Create a customer after-sales service request</small>
                    </div>
                    <button type="button" class="asc-close-btn"
                            onclick="closeModal()" aria-label="Close">
                        <i class="ti ti-x"></i>
                    </button>
                </div>
 
                <!-- Body -->
                <div class="modal-body">
 
                    <!-- ① Customer Information -->
                    <div class="asc-ms">
                        <div class="asc-ms-label">
                            <i class="ti ti-user"></i>
                            <span>Customer information</span>
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="asc-lbl" for="customer_id">
                                    Customer <span class="req">*</span>
                                </label>
                                <select name="customer_id" id="customer_id"
                                        class="asc-ctrl" required>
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
                            <div class="col-6">
                                <label class="asc-lbl" for="tractor_id">
                                    Tractor <span class="req">*</span>
                                </label>
                                <select name="tractor_id" id="tractor_id"
                                        class="asc-ctrl" required>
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
 
                    <!-- ② Request Type -->
                    <div class="asc-ms" id="section-type">
                        <div class="asc-ms-label">
                            <i class="ti ti-tag"></i>
                            <span>Request type <span style="color:#E24B4A">*</span></span>
                        </div>
                        <div class="asc-tg" role="group" aria-label="Select request type">
                            <button type="button" class="asc-tb" id="type-Warranty"
                                    onclick="selectType('Warranty')">
                                <i class="ti ti-shield-check"></i> Warranty
                            </button>
                            <button type="button" class="asc-tb" id="type-Service"
                                    onclick="selectType('Service')">
                                <i class="ti ti-settings"></i> Service
                            </button>
                            <button type="button" class="asc-tb" id="type-Complaint"
                                    onclick="selectType('Complaint')">
                                <i class="ti ti-message-exclamation"></i> Complaint
                            </button>
                        </div>
                    </div>
 
                    <!-- ③ Priority & Status -->
                    <div class="asc-ms">
                        <div class="asc-ms-label">
                            <i class="ti ti-adjustments-horizontal"></i>
                            <span>Priority &amp; status</span>
                        </div>
                        <div class="row g-2">
                            <div class="col-12 col-sm-6">
                                <label class="asc-lbl">Priority</label>
                                <div class="asc-tg" role="group" aria-label="Select priority">
                                    <button type="button" class="asc-tb" id="prio-Low"
                                            onclick="selectPriority('Low')">
                                        <i class="ti ti-circle-dot"></i> Low
                                    </button>
                                    <button type="button" class="asc-tb at-medium" id="prio-Medium"
                                            onclick="selectPriority('Medium')">
                                        <i class="ti ti-alert-circle"></i> Medium
                                    </button>
                                    <button type="button" class="asc-tb" id="prio-High"
                                            onclick="selectPriority('High')">
                                        <i class="ti ti-alert-triangle"></i> High
                                    </button>
                                    <button type="button" class="asc-tb" id="prio-Urgent"
                                            onclick="selectPriority('Urgent')">
                                        <i class="ti ti-urgent"></i> Urgent
                                    </button>
                                </div>
                            </div>
                            <div class="col-12 col-sm-6">
                                <label class="asc-lbl">Status</label>
                                <div class="asc-tg" role="group" aria-label="Select status">
                                    <button type="button" class="asc-tb at-open" id="status-Open"
                                            onclick="selectStatus('Open')">
                                        <i class="ti ti-circle"></i> Open
                                    </button>
                                    <button type="button" class="asc-tb" id="status-In Progress"
                                            onclick="selectStatus('In Progress')">
                                        <i class="ti ti-loader"></i> In Progress
                                    </button>
                                    <button type="button" class="asc-tb" id="status-Closed"
                                            onclick="selectStatus('Closed')">
                                        <i class="ti ti-circle-check"></i> Closed
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
 
                    <!-- ④ Scheduling -->
                    <div class="asc-ms">
                        <div class="asc-ms-label">
                            <i class="ti ti-calendar-event"></i>
                            <span>Scheduling</span>
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="asc-lbl" for="request_date">
                                    Request date <span class="req">*</span>
                                </label>
                                <input type="date"
                                       name="request_date"
                                       id="request_date"
                                       class="asc-ctrl"
                                       value="<?= date('Y-m-d') ?>"
                                       required>
                            </div>
                            <div class="col-6">
                                <label class="asc-lbl">Assigned staff</label>
                                <div class="asc-staff-row">
                                    <div class="asc-avatar" aria-hidden="true">
                                        <?= esc($initials) ?>
                                    </div>
                                    <input type="text"
                                           class="asc-ctrl"
                                           value="<?= esc($staffName) ?>"
                                           readonly>
                                </div>
                            </div>
                        </div>
                    </div>
 
                    <!-- ⑤ Description -->
                    <div class="asc-ms">
                        <div class="asc-ms-label">
                            <i class="ti ti-file-description"></i>
                            <span>Problem description</span>
                        </div>
                        <label class="asc-lbl" for="description">
                            Describe the issue <span class="req">*</span>
                        </label>
                        <textarea name="description"
                                  id="description"
                                  class="asc-ctrl asc-textarea"
                                  placeholder="Describe the issue, tractor problem, or complaint in detail..."
                                  oninput="updateCharCount()"
                                  required></textarea>
                        <div class="asc-cc">
                            <span id="char-count">0</span> characters
                        </div>
                    </div>
 
                </div><!-- /.modal-body -->
 
                <!-- Footer -->
                <div class="modal-footer">
                    <a href="<?= $adminLink ?>" class="btn-asc-cancel"
                       onclick="closeModal(); return false;">
                        <i class="ti ti-x" style="font-size:13px"></i> Cancel
                    </a>
                    <button type="submit" class="btn-asc-save">
                        <i class="ti ti-device-floppy"></i> Save case
                    </button>
                </div>
 
            </div><!-- /.modal-content -->
        </form>
    </div>
</div>
    
 
<?php if (isset($page) && $page->deleted_at !== null) : ?>
<div style="
    display:flex; align-items:center; gap:10px;
    margin-top:1rem; padding:10px 14px;
    background:#FCEBEB; border:1px solid #F09595;
    border-radius:8px; font-size:0.875rem; color:#791F1F;
">
    <i class="ti ti-alert-circle" style="font-size:17px; flex-shrink:0"></i>
    <div>
        <?= lang('Pages.pageWasDeleted') . ' ' . CodeIgniter\I18n\Time::parse($page->deleted_at)->humanize() ?>.
        <a href="<?= url_to('recycler-restore', 'pages', $page->id) ?>"
           style="color:#A32D2D; font-weight:500;">
            <?= lang('Pages.restorePage') ?>
        </a>
    </div>
</div>
<?php endif; ?>
 
<script>
/* ── Type ──────────────────────────────────────────────────── */
function selectType(val) {
    document.querySelectorAll('[id^="type-"]').forEach(function(b) {
        b.classList.remove('at-type');
    });
    var b = document.getElementById('type-' + val);
    if (b) b.classList.add('at-type');
    document.getElementById('input_request_type').value = val;
    document.getElementById('section-type').style.boxShadow = '';
}
 
/* ── Priority ──────────────────────────────────────────────── */
var prioMap = { Low:'at-low', Medium:'at-medium', High:'at-high', Urgent:'at-urgent' };
function selectPriority(val) {
    document.querySelectorAll('[id^="prio-"]').forEach(function(b) {
        Object.values(prioMap).forEach(function(c) { b.classList.remove(c); });
    });
    var b = document.getElementById('prio-' + val);
    if (b) b.classList.add(prioMap[val]);
    document.getElementById('input_priority').value = val;
}
 
/* ── Status ────────────────────────────────────────────────── */
var stMap = { 'Open':'at-open', 'In Progress':'at-progress', 'Closed':'at-closed' };
function selectStatus(val) {
    document.querySelectorAll('[id^="status-"]').forEach(function(b) {
        Object.values(stMap).forEach(function(c) { b.classList.remove(c); });
    });
    var b = document.getElementById('status-' + val);
    if (b) b.classList.add(stMap[val]);
    document.getElementById('input_status').value = val;
}
 
/* ── Char counter ──────────────────────────────────────────── */
function updateCharCount() {
    document.getElementById('char-count').textContent =
        document.getElementById('description').value.length;
}
 
/* ── Submit guard: require request_type ───────────────────── */
document.getElementById('asc-form').addEventListener('submit', function(e) {
    if (!document.getElementById('input_request_type').value) {
        e.preventDefault();
        var sec = document.getElementById('section-type');
        sec.style.boxShadow = 'inset 0 0 0 2px #E24B4A';
        sec.scrollIntoView({ behavior: 'smooth', block: 'center' });
        setTimeout(function() { sec.style.boxShadow = ''; }, 2500);
    }
});
 
/* ── Close helper (used by parent page's closeModal()) ────── */
function closeModal() {
    document.getElementById('asc-modal').style.display = 'none';
    var bd = document.getElementById('modal-backdrop');
    if (bd) bd.style.display = 'none';
}
</script>
 
