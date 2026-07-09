<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-dialog-centered">
        <form
            id="bulkBackToVerifyForm"
            method="post"
            action="<?= $adminLink ?>bulk-update-status/<?= esc($period->hash_id) ?>"
            hx-post="<?= $adminLink ?>bulk-update-status/<?= esc($period->hash_id) ?>"
            hx-swap="none"
            data-disable-buttons="true"
            onsubmit="var els=this.querySelectorAll('button,input[type=submit],input[type=button]');for(var i=0;i<els.length;i++){els[i].disabled=true;}"
        >
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title">Back to Verify</h5>
                    <button id="bulkBackToVerifyCloseBtn" type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <?php if ($onholdCount > 0): ?>
                        <p><?= str_replace([':count', ':status'], [esc($eligibleCount + $onholdCount) . ' (' . esc($onholdCount) . ' on hold)', lang('Payroll.verified')], lang('PayrollPeriods.bulkUpdateConfirm')) ?></p>
                    <?php else: ?>
                        <p><?= str_replace([':count', ':status'], [esc($eligibleCount), lang('Payroll.verified')], lang('PayrollPeriods.bulkUpdateConfirm')) ?></p>
                    <?php endif; ?>
                </div>
                <div class="modal-footer border-0">
                    <input type="hidden" name="status" value="Verified">
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                    <?php foreach ($sheetIds as $id): ?>
                        <input type="hidden" name="sheet_ids[]" value="<?= esc($id) ?>">
                    <?php endforeach; ?>
                    <button id="bulkBackToVerifySubmitBtn" type="submit" class="btn btn-primary rounded-pill">
                        <?= lang('PayrollPeriods.save') ?>
                        <span class="htmx-indicator ms-2" aria-hidden="true">
                            <span class="spinner-border spinner-border-sm" role="status"></span>
                        </span>
                    </button>
                    <button id="bulkBackToVerifyCancelBtn" type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Branches.cancel') ?></button>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    #bulkBackToVerifySubmitBtn[disabled],
    #bulkBackToVerifyCancelBtn[disabled],
    #bulkBackToVerifyCloseBtn[disabled] {
        opacity: .6;
        cursor: not-allowed;
        pointer-events: none;
    }

    #bulkBackToVerifySubmitBtn .htmx-indicator {
        display: none;
    }

    #bulkBackToVerifySubmitBtn[disabled] .htmx-indicator,
    #bulkBackToVerifySubmitBtn.htmx-request .htmx-indicator {
        display: inline-flex;
    }
</style>

<script>
document.addEventListener('htmx:beforeRequest', function (ev) {
    var form = ev.target && ev.target.closest ? ev.target.closest('form') : null;
    if (!form || form.id !== 'bulkBackToVerifyForm') {
        return;
    }

    var submitBtn = document.getElementById('bulkBackToVerifySubmitBtn');
    if (submitBtn) {
        submitBtn.disabled = true;
    }

    var cancelBtn = document.getElementById('bulkBackToVerifyCancelBtn');
    if (cancelBtn) {
        cancelBtn.disabled = true;
    }

    var closeBtn = document.getElementById('bulkBackToVerifyCloseBtn');
    if (closeBtn) {
        closeBtn.disabled = true;
    }
});

document.addEventListener('htmx:afterRequest', function (ev) {
    var form = ev.target && ev.target.closest ? ev.target.closest('form') : null;
    if (!form || form.id !== 'bulkBackToVerifyForm') {
        return;
    }

    if (ev.detail && ev.detail.xhr && ev.detail.xhr.getResponseHeader) {
        var redirectUrl = ev.detail.xhr.getResponseHeader('HX-Redirect');
        if (redirectUrl) {
            return;
        }
    }

    var submitBtn = document.getElementById('bulkBackToVerifySubmitBtn');
    if (submitBtn) {
        submitBtn.disabled = false;
    }

    var cancelBtn = document.getElementById('bulkBackToVerifyCancelBtn');
    if (cancelBtn) {
        cancelBtn.disabled = false;
    }

    var closeBtn = document.getElementById('bulkBackToVerifyCloseBtn');
    if (closeBtn) {
        closeBtn.disabled = false;
    }
});

document.addEventListener('htmx:responseError', function (ev) {
    var form = ev.target && ev.target.closest ? ev.target.closest('form') : null;
    if (!form || form.id !== 'bulkBackToVerifyForm') {
        return;
    }

    var submitBtn = document.getElementById('bulkBackToVerifySubmitBtn');
    if (submitBtn) {
        submitBtn.disabled = false;
    }

    var cancelBtn = document.getElementById('bulkBackToVerifyCancelBtn');
    if (cancelBtn) {
        cancelBtn.disabled = false;
    }

    var closeBtn = document.getElementById('bulkBackToVerifyCloseBtn');
    if (closeBtn) {
        closeBtn.disabled = false;
    }
});
</script>
