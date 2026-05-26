<?php

namespace App\Modules\Maintenance\Controllers;

use App\Controllers\BaseController;

class CronController extends BaseController
{
    public function checkOverdueRequests()
    {
        $maintenanceRequestModel = model('MaintenanceRequestModel');

        // Find requests still in 'requested' status after 45 minutes
        //* * * * * curl https://hub.tekhaftrading.com/cron/check-overdue-requests
        $fortyFiveMinutesAgo = date('Y-m-d H:i:s', strtotime('-45 minutes'));

        $overdueRequests = $maintenanceRequestModel
            ->where('status', 'requested')
            ->where('requested_date <=', $fortyFiveMinutesAgo)
            ->findAll();

        foreach ($overdueRequests as $request) {
            $maintenanceRequestModel->update($request->id, [
                'status'     => 'in_progress',
                'start_date' => date('Y-m-d H:i:s'), // Downtime clock starts now automatically!
            ]);
        }

        return "Cron job executed successfully. Processed " . count($overdueRequests) . " requests.";
    }
}