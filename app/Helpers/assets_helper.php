<?php

/**
 * Module Asset Helpers — self-publishing edition.
 *
 * Assets stay co-located with their module:
 *     app/Modules/{Module}/Views/static/{css|js}/{file}.{ext}
 *
 * Because app/ is not web-reachable, the helper publishes (copies) each
 * asset into public/assets/module/{module}/{type}/ on first use, and
 * re-publishes automatically whenever the source file is newer.
 *
 * Zero per-project configuration: this single helper file is the only
 * thing you copy between projects.
 */

if (! function_exists('erp_publish_asset')) {
    /**
     * Ensure a web-reachable copy of a module asset exists.
     *
     * @return string|null Absolute path of the published file, or null if
     *                     the source doesn't exist or public/ is not writable.
     */
    function erp_publish_asset(string $module, string $type, string $file): ?string
    {
        if (! in_array($type, ['css', 'js'], true)) {
            return null;
        }

        // Never trust caller input for filesystem paths.
        $module = basename($module);
        $file   = basename($file, '.' . $type);

        $source = APPPATH . "Modules/{$module}/Views/static/{$type}/{$file}.{$type}";
        if (! is_file($source)) {
            return null;
        }

        $targetDir = FCPATH . 'assets/module/' . strtolower($module) . '/' . $type;
        $target    = $targetDir . "/{$file}.{$type}";

        // Publish on miss; re-publish when the source changed.
        if (! is_file($target) || filemtime($target) < filemtime($source)) {
            if (! is_dir($targetDir) && ! @mkdir($targetDir, 0775, true)) {
                return null; // public/ not writable
            }
            @copy($source, $target);
            if (is_file($target)) {
                @touch($target, filemtime($source)); // keep staleness check honest
            }
        }

        return is_file($target) ? $target : null;
    }
}

if (! function_exists('load_module_css')) {
    /**
     * <link> tag for a module stylesheet (auto-published to public/).
     */
    function load_module_css(string $module, ?string $file = null): string
    {
        $module = basename($module);
        $file   = basename($file ?? $module, '.css');

        $target = erp_publish_asset($module, 'css', $file);

        if ($target !== null) {
            $url = base_url('assets/module/' . strtolower($module) . '/css/' . $file . '.css');
            return '<link rel="stylesheet" href="' . $url . '?v=' . filemtime($target) . '">' . PHP_EOL;
        }

        // Safety net: if public/ is not writable, fall back to inline so the
        // page never renders unstyled (dev only; fix permissions in prod).
        $source = APPPATH . "Modules/{$module}/Views/static/css/{$file}.css";
        return is_file($source) ? "<style>\n" . file_get_contents($source) . "\n</style>\n" : '';
    }
}

if (! function_exists('load_module_js')) {
    /**
     * <script src> tag for a module script (auto-published to public/).
     */
    function load_module_js(string $module, ?string $file = null, bool $defer = false): string
    {
        $module = basename($module);
        $file   = basename($file ?? $module, '.js');

        $target = erp_publish_asset($module, 'js', $file);

        if ($target !== null) {
            $url   = base_url('assets/module/' . strtolower($module) . '/js/' . $file . '.js');
            $attr  = $defer ? ' defer' : '';
            return '<script src="' . $url . '?v=' . filemtime($target) . '"' . $attr . '></script>' . PHP_EOL;
        }

        $source = APPPATH . "Modules/{$module}/Views/static/js/{$file}.js";
        return is_file($source) ? "<script>\n" . file_get_contents($source) . "\n</script>\n" : '';
    }
}

if (! function_exists('load_module_partial')) {
    /**
     * Render a module partial through the view engine (PHP executes).
     */
    function load_module_partial(string $module, string $partial, array $data = []): string
    {
        $path = APPPATH . "Modules/{$module}/Views/partials/{$partial}.php";

        if (! file_exists($path)) {
            return '';
        }

        return view("App\\Modules\\{$module}\\Views\\partials\\{$partial}", $data);
    }
}