<script>
(function () {
    'use strict';

    /* Toast — prefers the app-wide showToast(), falls back to the on-page toast. */
    var toastEl    = document.getElementById('qt-toast');
    var toastTimer = null;

    function notify(message, type) {
        if (typeof showToast === 'function') {
            showToast(message, type || 'success');
            return;
        }
        if (! toastEl) { return; }
        toastEl.classList.toggle('qt-toast--danger', type === 'danger');
        var icon = toastEl.querySelector('.qt-toast__icon i');
        if (icon) { icon.className = type === 'danger' ? 'fas fa-exclamation' : 'fas fa-check'; }
        toastEl.querySelector('.qt-toast__text').textContent = message;
        toastEl.classList.add('is-visible');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () { toastEl.classList.remove('is-visible'); }, 2400);
    }

    /* Clipboard — async API with execCommand fallback for http:// hosts. */
    function fallbackCopyText(text) {
        var ta = document.createElement('textarea');
        ta.value = text;
        ta.setAttribute('readonly', '');
        ta.style.position = 'fixed';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.select();
        var ok = false;
        try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
        document.body.removeChild(ta);
        return ok;
    }

    function qtCopyText(text, message) {
        var done = function () { notify(message || 'Copied to clipboard', 'success'); };
        var fail = function () {
            if (fallbackCopyText(text)) { done(); }
            else { notify('Copy failed. Select and copy manually.', 'danger'); }
        };
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(text).then(done, fail);
        } else {
            fail();
        }
    }

    window.qtCopyText = qtCopyText;
    /* Legacy entry points kept for any markup still calling them. */
    window.copyAttachmentLink = function (url) { qtCopyText(url, 'Link copied'); };
    window.showCopyToast = function () { notify('Link copied', 'success'); };

    document.addEventListener('click', function (e) {
        var trigger = e.target && e.target.closest ? e.target.closest('[data-qt-copy], [data-qt-copy-link]') : null;
        if (! trigger) { return; }
        e.preventDefault();
        if (trigger.hasAttribute('data-qt-copy')) {
            qtCopyText(trigger.getAttribute('data-qt-copy'), trigger.getAttribute('data-qt-copy-msg') || 'Reference copied');
        } else {
            qtCopyText(trigger.getAttribute('data-qt-copy-link'), 'Link copied');
        }
    });

    /* Tabs: deep-link via #items / #terms / #files and remember the choice on reload. */
    (function () {
        var buttons = document.querySelectorAll('[data-qt-tab]');
        if (! buttons.length) { return; }

        var wanted = (window.location.hash || '').replace('#', '');
        if (/^[a-z]+$/.test(wanted) && window.bootstrap && window.bootstrap.Tab) {
            var target = document.querySelector('[data-qt-tab="' + wanted + '"]');
            if (target) { window.bootstrap.Tab.getOrCreateInstance(target).show(); }
        }

        buttons.forEach(function (btn) {
            btn.addEventListener('shown.bs.tab', function () {
                try { history.replaceState(null, '', '#' + btn.getAttribute('data-qt-tab')); } catch (e) { /* ignore */ }
            });
        });
    })();

    /* Duplicate-quote confirmation: confirmCopy(event, url) → confirm navigates to the duplicate route. */
    var copyModal      = document.getElementById('qt-copy-modal');
    var copyBackdrop   = document.getElementById('qt-copy-backdrop');
    var copyConfirmBtn = document.getElementById('qt-copy-confirm');
    var pendingCopyUrl = null;
    var lastFocused    = null;
    var copyModalOpen  = false;

    function onCopyModalKeydown(e) {
        if (e.key === 'Escape') {
            e.preventDefault();
            closeCopyModal();
            return;
        }
        if (e.key === 'Tab' && copyModal) {
            var focusables = copyModal.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
            if (! focusables.length) { return; }
            var first = focusables[0];
            var last  = focusables[focusables.length - 1];
            if (e.shiftKey && document.activeElement === first) {
                e.preventDefault();
                last.focus();
            } else if (! e.shiftKey && document.activeElement === last) {
                e.preventDefault();
                first.focus();
            }
        }
    }

    function openCopyModal() {
        if (! copyModal || ! copyBackdrop) {
            if (pendingCopyUrl) { window.location.href = pendingCopyUrl; }
            return;
        }
        lastFocused   = document.activeElement;
        copyModalOpen = true;
        copyBackdrop.style.display = 'block';
        copyModal.style.display = 'block';
        copyModal.removeAttribute('aria-hidden');
        copyModal.setAttribute('aria-modal', 'true');
        document.body.classList.add('modal-open');
        requestAnimationFrame(function () {
            copyBackdrop.classList.add('show');
            copyModal.classList.add('show');
        });
        var cancel = copyModal.querySelector('[data-qt-dismiss]');
        if (cancel) { cancel.focus(); }
        document.addEventListener('keydown', onCopyModalKeydown);
    }

    function closeCopyModal() {
        if (! copyModalOpen) { return; }
        copyModalOpen = false;
        copyModal.classList.remove('show');
        copyBackdrop.classList.remove('show');
        document.body.classList.remove('modal-open');
        document.removeEventListener('keydown', onCopyModalKeydown);
        setTimeout(function () {
            copyModal.style.display = 'none';
            copyBackdrop.style.display = 'none';
            copyModal.setAttribute('aria-hidden', 'true');
            copyModal.removeAttribute('aria-modal');
        }, 160);
        if (lastFocused && typeof lastFocused.focus === 'function') { lastFocused.focus(); }
    }

    window.confirmCopy = function (event, url) {
        if (event) { event.preventDefault(); }
        pendingCopyUrl = url;
        openCopyModal();
    };

    if (copyConfirmBtn) {
        copyConfirmBtn.addEventListener('click', function () {
            if (pendingCopyUrl) { window.location.href = pendingCopyUrl; }
        });
    }
    if (copyModal) {
        copyModal.addEventListener('click', function (e) {
            if (e.target === copyModal) { closeCopyModal(); }
        });
        copyModal.querySelectorAll('[data-qt-dismiss]').forEach(function (btn) {
            btn.addEventListener('click', closeCopyModal);
        });
    }

    /* HTMX form guards: lock the form while a request is in flight, unlock on finish/error. */
    function setFormDisabled(form, disabled) {
        form.querySelectorAll('input, textarea, select, button').forEach(function (el) { el.disabled = disabled; });
    }
    document.addEventListener('htmx:beforeRequest', function (event) {
        if (event.target.tagName === 'FORM') { setFormDisabled(event.target, true); }
    });
    document.addEventListener('htmx:afterRequest', function (event) {
        if (event.target.tagName === 'FORM') { setFormDisabled(event.target, false); }
    });
    document.addEventListener('htmx:responseError', function (event) {
        if (event.target.tagName === 'FORM') { setFormDisabled(event.target, false); }
        notify('An error occurred: ' + event.detail.xhr.statusText, 'danger');
    });

    /* HTMX JSON responses: same behaviour as before, but server messages are inserted as text, not HTML. */
    function showAlert(box, kind, message) {
        if (! box) { return false; }
        var el = document.createElement('div');
        el.className = 'alert alert-' + kind;
        el.textContent = message;
        box.replaceChildren(el);
        return true;
    }

    document.addEventListener('htmx:afterRequest', function (event) {
        var xhr = event.detail && event.detail.xhr;
        if (! xhr) { return; }
        var response    = xhr.response;
        var contentType = xhr.getResponseHeader('Content-Type');
        var box         = document.querySelector('#response-container');

        if (! response) {
            showAlert(box, 'danger', 'No response received from server.');
            return;
        }
        if (contentType && contentType.indexOf('application/json') !== -1) {
            try {
                var data = JSON.parse(response);
                if (data.status === 'success' && data.redirect) {
                    if (! showAlert(box, 'success', data.message || 'Saved')) { notify(data.message || 'Saved', 'success'); }
                    setTimeout(function () { window.location.href = data.redirect; }, 1000);
                } else if (data.status === 'error') {
                    if (! showAlert(box, 'danger', data.message || 'Something went wrong')) { notify(data.message || 'Something went wrong', 'danger'); }
                }
            } catch (e) {
                showAlert(box, 'danger', 'Invalid JSON response from server.');
            }
        }
    });
})();
</script>