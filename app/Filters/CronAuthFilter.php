<?php
namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class CronAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if ($request->isCLI()) {
            return; // CLI (php spark ...) is trusted by default
        }

        $secretKey = $request->getGet('key');

        if (!hash_equals(env('cron.secretKey'), (string) $secretKey)) {
            return service('response')
                ->setStatusCode(403)
                ->setJSON(['error' => 'Invalid key']);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}