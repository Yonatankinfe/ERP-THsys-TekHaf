<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

class ModuleAssetController extends BaseController
{
    private const ALLOWED = [
        'css' => 'text/css',
        'js'  => 'application/javascript',
    ];

    private const CACHE_TTL = 604800; // 7 days

    public function serve(string $module, string $type, string $file): ResponseInterface
    {
        // Validate type
        if (!isset(self::ALLOWED[$type])) {
            return $this->response->setStatusCode(404, 'Invalid asset type');
        }

        // Validate extension
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        if ($ext !== $type) {
            return $this->response->setStatusCode(404, 'Invalid file extension');
        }

        // Prevent directory traversal
        $module = basename($module);
        $file   = basename($file);

        // Build path to the module's static asset
        $path = APPPATH . "Modules/{$module}/Views/static/{$type}/{$file}";

        if (!file_exists($path) || !is_readable($path)) {
            return $this->response->setStatusCode(404, 'Asset not found');
        }

        $content = file_get_contents($path);
        $mtime   = filemtime($path);
        $etag    = '"' . md5($content) . '"';

        // Return 304 if browser already has it
        if ($this->request->getHeaderLine('If-None-Match') === $etag) {
            return $this->response
                ->setStatusCode(304)
                ->setHeader('Cache-Control', 'public, max-age=' . self::CACHE_TTL);
        }

        return $this->response
            ->setContentType(self::ALLOWED[$type])
            ->setHeader('ETag', $etag)
            ->setHeader('Last-Modified', gmdate('D, d M Y H:i:s', $mtime) . ' GMT')
            ->setHeader('Cache-Control', 'public, max-age=' . self::CACHE_TTL)
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setBody($content);
    }
}