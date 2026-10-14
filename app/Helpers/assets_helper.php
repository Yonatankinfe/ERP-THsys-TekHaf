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
     *
     * The $partial path is relative to the module's Views/ folder and may
     * include sub-folders — matching how the modules are actually organised:
     *
     *   app/Modules/Inventory/Views/warehouses/partials/table.php
     *       -> load_module_partial('Inventory', 'warehouses/partials/table')
     *       -> load_module_partial('Inventory', 'warehouses.partials.table')
     *
     * Backwards compatible: a bare name still resolves against the legacy
     * flat folder, if that's where the file lives:
     *
     *   app/Modules/Inventory/Views/partials/foo.php
     *       -> load_module_partial('Inventory', 'foo')
     *
     * @param string $module  Module folder name, e.g. 'Inventory'
     * @param string $partial Slash- or dot-separated path, no extension
     * @param array  $data    Variables passed to the partial
     */
    function load_module_partial(string $module, string $partial, array $data = []): string
    {
        $module = basename($module);

        // Normalise separators (slash or dot) and strip traversal segments.
        $segments = preg_split('/[\/\.]+/', $partial);
        $segments = is_array($segments) ? $segments : [];
        $segments = array_values(array_filter($segments, function ($s) {
            return $s !== '' && $s !== '.' && $s !== '..';
        }));

        if ($segments === []) {
            return '';
        }

        $rel = implode('/', $segments);

        // 1) Exact path under Views/   2) legacy Views/partials/ fallback
        $candidates = [
            $rel,
            'partials/' . $rel,
        ];

        foreach ($candidates as $candidate) {
            $path = APPPATH . "Modules/{$module}/Views/{$candidate}.php";

            if (is_file($path)) {
                // Mirror the namespaced form your views already use:
                // view('App\Modules\Inventory\Views\warehouses\partials\table')
                $viewName = "App\\Modules\\{$module}\\Views\\"
                    . str_replace('/', '\\', $candidate);

                return view($viewName, $data);
            }
        }

        log_message('warning', "Module partial not found: {$module} :: {$partial}");

        return '';
    }
}