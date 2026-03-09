<?php

namespace App\Modules\Payroll\Controllers;

use App\Controllers\BaseController;

class PublicErcaAssetsController extends BaseController
{
    public function serve(string ...$segments)
    {
        $relativePath = trim(implode('/', $segments), '/');

        if ($relativePath === '') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if (str_contains($relativePath, '..')) {
            return $this->response->setStatusCode(400)->setBody('Invalid path');
        }

        $baseDir = realpath(rtrim(ROOTPATH, '\\/') . DIRECTORY_SEPARATOR . 'erca');
        if ($baseDir === false) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $candidate = realpath($baseDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath));
        if ($candidate === false || ! str_starts_with($candidate, $baseDir . DIRECTORY_SEPARATOR)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        if (! is_file($candidate) || ! is_readable($candidate)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $ext = strtolower(pathinfo($candidate, PATHINFO_EXTENSION));
        if ($ext === 'php') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $map = [
            'html' => 'text/html; charset=UTF-8',
            'css'  => 'text/css; charset=UTF-8',
            'js'   => 'application/javascript; charset=UTF-8',
            'png'  => 'image/png',
            'jpg'  => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'gif'  => 'image/gif',
            'svg'  => 'image/svg+xml',
            'ico'  => 'image/x-icon',
        ];

        // Prefer explicit extension-based types; Chrome may refuse to apply CSS/JS with wrong MIME.
        $mime = $map[$ext] ?? 'application/octet-stream';

        // If finfo exists, use it only as a fallback for unknown extensions.
        if (! isset($map[$ext])) {
            $finfo = function_exists('finfo_open') ? finfo_open(FILEINFO_MIME_TYPE) : false;
            if ($finfo) {
                $detected = finfo_file($finfo, $candidate);
                finfo_close($finfo);
                if (is_string($detected) && $detected !== '') {
                    $mime = $detected;
                }
            }
        }

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setBody((string) file_get_contents($candidate));
    }
}
