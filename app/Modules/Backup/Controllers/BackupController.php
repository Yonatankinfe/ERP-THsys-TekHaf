<?php
namespace App\Modules\Backup\Controllers;

use CodeIgniter\Controller;
use App\Modules\Backup\Services\DatabaseBackupService;

class BackupController extends Controller
{
    public function trigger()
    {
        // Optional: Add security token validation
        $token = $this->request->getGet('token');
        $expectedToken = env('backup.cron_token', '');
        
        if (!empty($expectedToken) && $token !== $expectedToken) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid security token'
            ])->setStatusCode(403);
        }

        // Check if it's a cron-job.org request (optional)
        // cron-job.org sends a specific user agent
        // $userAgent = $this->request->getUserAgent();
        
        $result = (new DatabaseBackupService())->run();

        // Log the result
        log_message('info', 'Cron backup triggered from ' . $this->request->getIPAddress());

        if ($result['success']) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Backup created successfully',
                'file' => $result['file'],
                'deleted' => $result['deleted'] ?? []
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => $result['message']
            ])->setStatusCode(500);
        }
    }
}