<?php

if (!function_exists('load_module_css')) {
    function load_module_css($module, $file = null)
    {
        $file = $file ?? $module;
        $path = APPPATH . "Modules/{$module}/Views/static/css/{$file}.css";

        if (file_exists($path)) {
            return "<style>\n" . file_get_contents($path) . "\n</style>";
        }
        return '';
    }
}

if (!function_exists('load_module_js')) {
    function load_module_js($module, $file = null)
    {
        $file = $file ?? $module;
        $path = APPPATH . "Modules/{$module}/Views/static/js/{$file}.js";

        if (file_exists($path)) {
            return "<script>\n" . file_get_contents($path) . "\n</script>";
        }
        return '';
    }
}

if (!function_exists('load_module_partial')) {
    function load_module_partial($module, $partial)
    {
        $path = APPPATH . "Modules/{$module}/Views/partials/{$partial}.php";

        if (file_exists($path)) {
            return file_get_contents($path);
        }
        return '';
    }
}
