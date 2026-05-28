<?php

namespace App\Modules\Maintenance\Controllers;

use App\Controllers\BaseController;

class CronController extends BaseController
{
    public function checkOverdueRequests()
    {
        // Allow CLI only - no web access
        if (!$this->request->isCLI()) {
            http_response_code(403);
            die('Access denied. CLI only.');
        }
        
        $maintenanceRequestModel = model('MaintenanceRequestModel');
        $fortyFiveMinutesAgo = date('Y-m-d H:i:s', strtotime('-45 minutes'));
        
        $overdueRequests = $maintenanceRequestModel
            ->where('status', 'requested')
            ->where('requested_date <=', $fortyFiveMinutesAgo)
            ->findAll();
        
        foreach ($overdueRequests as $request) {
            $maintenanceRequestModel->update($request->id, [
                'status'     => 'in_progress',
                'start_date' => date('Y-m-d H:i:s'),
            ]);
        }
        
        // Use echo for CLI output
        echo "[" . date('Y-m-d H:i:s') . "] Cron job executed. Processed " . count($overdueRequests) . " requests.\n";
    }
}