<?php

namespace App\Modules\Maintenance\Controllers;

use App\Controllers\BaseController;

class CronController extends BaseController
{
    public function checkOverdueRequests()
    {
        // Allow access with valid secret key
        $secretKey = $this->request->getGet("key");

        if ($secretKey !== "TEKHAF_SECRET_KEY_2026") {
            // Only allow CLI as fallback
            if (!$this->request->isCLI()) {
                http_response_code(403);
                die("Access denied. Invalid key.");
            }
        }

        $maintenanceRequestModel = model("MaintenanceRequestModel");
        $fortyFiveMinutesAgo = date("Y-m-d H:i:s", strtotime("-45 minutes"));

        $overdueRequests = $maintenanceRequestModel
            ->where("status", "requested")
            ->where("requested_date <=", $fortyFiveMinutesAgo)
            ->findAll();

        foreach ($overdueRequests as $request) {
            $maintenanceRequestModel->update($request->id, [
                "status" => "in_progress",
                "start_date" => date("Y-m-d H:i:s")
            ]);

            // Optional: Send email notification
            $email = \Config\Services::email();
            $email->setTo("se@tekhaftrading.com");
            $email->setSubject("Maintenance Request Auto-Started");
            $email->setMessage(
                "Request #{$request->id} auto-started due to timeout."
            );
            $email->send();
        }

        echo "[" .
            date("Y-m-d H:i:s") .
            "] Cron job executed. Processed " .
            count($overdueRequests) .
            " requests.\n";
    }
}
