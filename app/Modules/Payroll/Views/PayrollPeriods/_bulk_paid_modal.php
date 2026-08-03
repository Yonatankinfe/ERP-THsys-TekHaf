<div id="modal-backdrop" class="modal-backdrop fade" style="display:block;"></div>
<div class="modal fade" id="modal" style="display:block;">
    <div class="modal-dialog modal-dialog-centered">
        <form
            id="bulkPaidForm"
            method="post"
            action="<?= $adminLink ?>bulk-update-status/<?= esc($period->hash_id) ?>"
            hx-post="<?= $adminLink ?>bulk-update-status/<?= esc($period->hash_id) ?>"
            hx-swap="none"
            data-disable-buttons="true"
            onsubmit="var els=this.querySelectorAll('button,input[type=submit],input[type=button]');for(var i=0;i<els.length;i++){els[i].disabled=true;}"
        >
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title"><?= lang('PayrollPeriods.bulkPaidTitle') ?></h5>
                    <button id="bulkPaidCloseBtn" type="button" class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill" data-bs-dismiss="modal" aria-label="<?= lang('Branches.close') ?>" onclick="closeModal()"></button>
                </div>
                <div class="modal-body">
                    <?php if ($onholdCount > 0): ?>
                        <p><?= str_replace([':count', ':status'], [esc($eligibleCount + $onholdCount) . ' (' . esc($onholdCount) . ' on hold)', lang('PayrollPeriods.paid')], lang('PayrollPeriods.bulkUpdateConfirm')) ?></p>
                    <?php else: ?>
                        <p><?= str_replace([':count', ':status'], [esc($eligibleCount), lang('PayrollPeriods.paid')], lang('PayrollPeriods.bulkUpdateConfirm')) ?></p>
                    <?php endif; ?>
                </div>
                <div class="modal-footer border-0">
                    <input type="hidden" name="status" value="Paid">
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                    <?php foreach ($sheetIds as $id): ?>
                        <input type="hidden" name="sheet_ids[]" value="<?= esc($id) ?>">
                    <?php endforeach; ?>
                    <button id="bulkPaidSubmitBtn" type="submit" class="btn btn-success rounded-pill">
                        <?= lang('PayrollPeriods.yesMarkPaid') ?>
                        <span class="htmx-indicator ms-2" aria-hidden="true">
                            <span class="spinner-border spinner-border-sm" role="status"></span>
                        </span>
                    </button>
                    <button id="bulkPaidCancelBtn" type="button" class="btn btn-light rounded-pill" data-bs-dismiss="modal" onclick="closeModal()"><?= lang('Branches.cancel') ?></button>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    #bulkPaidSubmitBtn[disabled],
    #bulkPaidCancelBtn[disabled],
    #bulkPaidCloseBtn[disabled] {
        opacity: .6;
        cursor: not-allowed;
        pointer-events: none;
    }

    #bulkPaidSubmitBtn .htmx-indicator {
        display: none;
    }

    #bulkPaidSubmitBtn[disabled] .htmx-indicator,
    #bulkPaidSubmitBtn.htmx-request .htmx-indicator {
        display: inline-flex;
    }
</style>

<script>
document.addEventListener('htmx:beforeRequest', function (ev) {
    var form = ev.target && ev.target.closest ? ev.target.closest('form') : null;
    if (!form || form.id !== 'bulkPaidForm') {
        return;
    }

    var submitBtn = document.getElementById('bulkPaidSubmitBtn');
    if (submitBtn) {
        submitBtn.disabled = true;
    }

    var cancelBtn = document.getElementById('bulkPaidCancelBtn');
    if (cancelBtn) {
        cancelBtn.disabled = true;
    }

    var closeBtn = document.getElementById('bulkPaidCloseBtn');
    if (closeBtn) {
        closeBtn.disabled = true;
    }
});

document.addEventListener('htmx:afterRequest', function (ev) {
    var form = ev.target && ev.target.closest ? ev.target.closest('form') : null;
    if (!form || form.id !== 'bulkPaidForm') {
        return;
    }

    if (ev.detail && ev.detail.xhr && ev.detail.xhr.getResponseHeader) {
        var redirectUrl = ev.detail.xhr.getResponseHeader('HX-Redirect');
        if (redirectUrl) {
            return;
        }
    }

    var submitBtn = document.getElementById('bulkPaidSubmitBtn');
    if (submitBtn) {
        submitBtn.disabled = false;
    }

    var cancelBtn = document.getElementById('bulkPaidCancelBtn');
    if (cancelBtn) {
        cancelBtn.disabled = false;
    }

    var closeBtn = document.getElementById('bulkPaidCloseBtn');
    if (closeBtn) {
        closeBtn.disabled = false;
    }
});

document.addEventListener('htmx:responseError', function (ev) {
    var form = ev.target && ev.target.closest ? ev.target.closest('form') : null;
    if (!form || form.id !== 'bulkPaidForm') {
        return;
    }

    var submitBtn = document.getElementById('bulkPaidSubmitBtn');
    if (submitBtn) {
        submitBtn.disabled = false;
    }

    var cancelBtn = document.getElementById('bulkPaidCancelBtn');
    if (cancelBtn) {
        cancelBtn.disabled = false;
    }

    var closeBtn = document.getElementById('bulkPaidCloseBtn');
    if (closeBtn) {
        closeBtn.disabled = false;
    }
});
</script>