<?php

function alert(string $type, string $message) {
   
   /* return sprintf('<div hx-swap-oob="beforeend:#alerts-wrapper">
        <div _="on load wait 15 seconds then transition opacity to 0 then remove me">
            <div role="alert" class="alert alert-%s alert-dismissible fade show">
%s
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
        </div>
    </div>', $type, $message);*/
    


        $bgClass = match ($type) {
            'success'         => 'alert-success',
            'danger', 'error' => 'alert-danger',
            'warning'         => 'alert-warning',
            default           => 'alert-info',
        };

        $icon = match ($type) {
            'success'         => 'fa-check-circle',
            'danger', 'error' => 'fa-exclamation-triangle',
            'warning'         => 'fa-exclamation-circle',
            default           => 'fa-info-circle',
        };

        $escapedMsg = esc($message);

        return <<<HTML
        <div hx-swap-oob="beforeend:#alerts-wrapper">
            <div _="on load wait 15 seconds then transition opacity to 0 then remove me">
            <div class="alert {$bgClass} alert-dismissible fade show shadow-sm w-100" style="text-align: left; display: block;" role="alert">
                <i class="fas {$icon} me-2"></i>
                <span>{$escapedMsg}</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            </div>
        </div>
        HTML;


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