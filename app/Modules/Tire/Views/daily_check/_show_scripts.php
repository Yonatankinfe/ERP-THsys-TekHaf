<script>
(function () {
    'use strict';

    var override = document.getElementById('tdcd-override-duplicate');
    var wrap = document.getElementById('tdcd-override-wrap');
    var reason = document.getElementById('tdcd-override-reason');

    if (!override || !wrap) {
        return;
    }

    function sync() {
        wrap.hidden = !override.checked;
        if (reason) {
            reason.required = override.checked;
        }
    }

    override.addEventListener('change', sync);
    sync();
})();
</script>
