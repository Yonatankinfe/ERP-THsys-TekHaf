<?php

function alert(string $type, string $message) {
    return sprintf('<div hx-swap-oob="beforeend:#alerts-wrapper">
        <div _="on load wait 15 seconds then transition opacity to 0 then remove me">
            <div role="alert" class="alert alert-%s alert-dismissible fade show">
%s
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
        </div>
    </div>', $type, $message);
}



if (!function_exists('inline_alert')) {
    function inline_alert(string $type, string $message) {
        return sprintf(
            '<div class="alert alert-%s alert-dismissible fade show" role="alert">
                %s
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>',
            $type,
            $message
        );
    }
}