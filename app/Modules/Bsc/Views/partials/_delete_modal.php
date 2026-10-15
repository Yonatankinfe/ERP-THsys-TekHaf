<?php
/**
 * Delete scorecard dialog.
 *
 * Follows the project modal standard: Bootstrap 5 markup swapped into
 * #modals-container by htmx, posted back with hx-post, and closed with
 * the theme's global closeModal().
 *
 * Submit lifecycle is handled in JS below (works with any htmx version):
 *   • button + cancel + close are disabled and a spinner shows while the
 *     delete request is in flight (no double submits);
 *   • 4xx/5xx responses are swapped into #modal-response manually (htmx
 *     does not swap non-2xx by default) and the button re-enables;
 *   • on success the modal closes and the browser redirects to the list
 *     (HX-Redirect header is honoured first if the htmx build supports it).
 *
 * Expected variables:
 *   $deleteUrl       string  POST endpoint
 *   $scorecardName   string  scorecard title for display
 *   $versions        array   all versions in the lineage (hashId, label, status, createdAt)
 *   $isSingleVersion bool    true when the lineage has only one version
 */
?>
<div class="modal-backdrop fade show" id="modal-backdrop" style="display:block;"></div>
<div class="modal fade show d-block" id="modal" tabindex="-1" style="display:block;">
    <div class="modal-dialog modal-dialog-centered">
        <form id="deleteForm"
              hx-post="<?= esc($deleteUrl ?? '#') ?>"
              hx-target="#modal-response"
              hx-swap="innerHTML">
            <?= csrf_field() ?>
            <div class="modal-content rounded-4 shadow-lg border-0">
                <div id="modal-response" class="px-4 pt-3"></div>
                <div class="modal-header border-0 px-4 pt-4 pb-2">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center"
                             style="width:48px;height:48px;background:#dc35451a;color:#dc3545;">
                            <i class="fas fa-trash-alt" style="font-size:22px;"></i>
                        </div>
                        <div>
                            <h5 class="modal-title fw-bold mb-0"><?= lang('Bsc.deleteScorecardTitle') ?></h5>
                            <small class="text-muted"><?= esc($scorecardName ?? '') ?></small>
                        </div>
                    </div>
                    <button type="button"
                            class="position-absolute top-0 end-0 p-3 m-3 btn-close bg-secondary bg-opacity-10 rounded-pill"
                            onclick="closeModal()"></button>
                </div>

                <div class="modal-body px-4">
                    <?php if ($isSingleVersion ?? true): ?>
                        <!-- ── Single version: simple confirmation ── -->
                        <p class="text-muted mb-0">
                            <?= lang('Bsc.deleteScorecardConfirmSingle') ?>
                        </p>
                        <?php
                            $singleHash = (string) ($versions[0]['hashId'] ?? '');
                        ?>
                        <input type="hidden" name="version_hashes[]" value="<?= esc($singleHash) ?>">
                    <?php else: ?>
                        <!-- ── Multiple versions: checkboxes ── -->
                        <p class="text-muted mb-2">
                            <?= lang('Bsc.deleteScorecardConfirmMulti') ?>
                        </p>
                        <div class="card border-0 shadow-sm rounded-4 mb-0 bg-white">
                            <div class="card-body p-3">
                                <!-- Select all toggle -->
                                <div class="form-check mb-2 pb-2 border-bottom">
                                    <input class="form-check-input" type="checkbox" id="deleteSelectAll">
                                    <label class="form-check-label fw-semibold" for="deleteSelectAll">
                                        <?= lang('Bsc.selectAll') ?>
                                    </label>
                                </div>
                                <!-- Individual version checkboxes -->
                                <?php foreach ($versions as $i => $ver): ?>
                                    <?php
                                        $isDraft   = ((string) ($ver['status'] ?? '')) === 'draft';
                                        $verHash   = (string) ($ver['hashId'] ?? '');
                                        $verLabel  = esc((string) ($ver['label'] ?? 'v1.0'));
                                        $verDate   = esc((string) ($ver['createdAt'] ?? ''));
                                    ?>
                                    <div class="form-check mb-1 d-flex align-items-center gap-2">
                                        <input class="form-check-input delete-version-check"
                                               type="checkbox"
                                               name="version_hashes[]"
                                               value="<?= esc($verHash) ?>"
                                               id="deleteVer<?= $i ?>"
                                               <?= $isDraft ? '' : 'disabled' ?>>
                                        <label class="form-check-label d-flex align-items-center gap-2 <?= $isDraft ? '' : 'text-muted' ?>"
                                               for="deleteVer<?= $i ?>">
                                            <span class="fw-medium"><?= $verLabel ?></span>
                                            <?php if ($isDraft): ?>
                                                <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill" style="font-size:.7rem;">Draft</span>
                                            <?php else: ?>
                                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill" style="font-size:.7rem;">Published</span>
                                            <?php endif; ?>
                                            <span class="text-muted small"><?= $verDate ?></span>
                                        </label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="modal-footer border-0 px-4 pb-4 pt-2">
                    <button type="submit" id="deleteScorecardBtn" class="btn btn-danger rounded-pill px-4 py-2 fw-semibold">
                        <span class="spinner-border spinner-border-sm me-2 d-none" id="deleteScorecardSpin"
                              role="status" aria-hidden="true"></span>
                        <span id="deleteScorecardLabel"><?= lang('Bsc.delete') ?></span>
                    </button>
                    <button type="button" id="deleteCancelBtn"
                            class="btn btn-light rounded-pill px-4 py-2 fw-semibold text-secondary"
                            onclick="closeModal()"><?= lang('Bsc.cancel') ?></button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    // ── "Select all" toggle ──
    (function () {
        const selectAll = document.getElementById('deleteSelectAll');
        if (!selectAll) return;

        const checks = document.querySelectorAll('.delete-version-check:not(:disabled)');

        selectAll.addEventListener('change', function () {
            checks.forEach(cb => cb.checked = selectAll.checked);
        });

        checks.forEach(cb => cb.addEventListener('change', function () {
            selectAll.checked = [...checks].every(c => c.checked);
        }));
    })();

    // ── Submit lifecycle: disable while processing, redirect when finished ──
    (function () {
        var form = document.getElementById('deleteForm');
        if (!form) { return; }

        var btn    = document.getElementById('deleteScorecardBtn');
        var spin   = document.getElementById('deleteScorecardSpin');
        var label  = document.getElementById('deleteScorecardLabel');
        var cancel = document.getElementById('deleteCancelBtn');
        var closeX = form.querySelector('.btn-close');
        var out    = document.getElementById('modal-response');

        var idleText = label ? label.textContent : '';
        var busy     = false;

        function setBusy(on) {
            busy = on;
            if (btn)    { btn.disabled = on; btn.classList.toggle('disabled', on); }
            if (cancel) { cancel.disabled = on; }
            if (closeX) { closeX.disabled = on; }
            if (spin)   { spin.classList.toggle('d-none', !on); }
            if (label)  { label.textContent = on ? 'Deleting…' : idleText; } // localize if you add a lang key
        }

        function showError(html) {
            if (out) {
                out.innerHTML = html || '<div class="alert alert-danger mb-0"><i class="fas fa-circle-exclamation me-2"></i>Something went wrong. Please try again.</div>';
            }
        }

        function hasSelection() {
            var checks = form.querySelectorAll('.delete-version-check:not(:disabled)');
            if (checks.length === 0) { return true; } // single-version flow
            for (var i = 0; i < checks.length; i++) {
                if (checks[i].checked) { return true; }
            }
            return false;
        }

        // Guard: no double submit, and multi-version flow needs ≥1 checkbox
        form.addEventListener('submit', function (e) {
            if (busy) { e.preventDefault(); return; }
            if (!hasSelection()) {
                e.preventDefault();
                showError('<div class="alert alert-danger mb-0"><i class="fas fa-circle-exclamation me-2"></i>Select at least one version to delete.</div>');
                return;
            }
            if (!window.htmx) { setBusy(true); } // plain-POST fallback (non-htmx branch redirects server-side)
        });

        // Request started → lock the UI
        form.addEventListener('htmx:beforeRequest', function () { setBusy(true); });

        // 4xx/5xx: htmx does NOT swap by default — surface the error fragment ourselves
        form.addEventListener('htmx:responseError', function (evt) {
            var xhr = evt.detail && evt.detail.xhr;
            showError(xhr ? xhr.responseText : '');
            setBusy(false);
        });

        // Network failure
        form.addEventListener('htmx:sendError', function () {
            showError('');
            setBusy(false);
        });

        // Success → close the modal and redirect when finished
        form.addEventListener('htmx:afterOnLoad', function (evt) {
            var xhr = evt.detail && evt.detail.xhr;

            // If this htmx build honours HX-Redirect it navigates on its own.
            if (xhr && xhr.getResponseHeader('HX-Redirect')) { return; }

            // Otherwise the swapped success fragment carries the target URL.
            var target = out && out.querySelector('[data-bsc-redirect]');
            if (target) {
                if (typeof window.closeModal === 'function') { window.closeModal(); }
                window.location.href = target.getAttribute('data-bsc-redirect');
                return;
            }

            setBusy(false); // unexpected empty success — unlock so the user is never stuck
        });
    })();
</script>