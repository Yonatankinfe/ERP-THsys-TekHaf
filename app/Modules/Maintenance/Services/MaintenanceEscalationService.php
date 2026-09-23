<?php
namespace App\Modules\Maintenance\Services;

use App\Modules\Maintenance\Constants\MaintenanceStatus;

class MaintenanceEscalationService
{
    protected $model;

    public function __construct()
    {
        $this->model = model('MaintenanceRequestModel');
    }

    /**
     * Escalate any request still "requested" after the SLA window.
     * @return array ['count' => int, 'ids' => int[]]
     */
    public function escalateOverdueRequests(int $slaMinutes = 45): array
    {
        $cutoff = date('Y-m-d H:i:s', strtotime("-{$slaMinutes} minutes"));

        $overdue = $this->model
            ->where('status', MaintenanceStatus::REQUESTED)
            ->where('requested_date <=', $cutoff)
            ->findAll();

        $escalatedIds = [];

        foreach ($overdue as $maintenanceRequest) {
            $this->model->update($maintenanceRequest->id, [
                'status'     => MaintenanceStatus::IN_PROGRESS,
                'start_date' => date('Y-m-d H:i:s'),
            ]);

            $escalatedIds[] = $maintenanceRequest->id;

            try {
                $this->notify($maintenanceRequest);
            } catch (\Throwable $e) {
                // A failed email should never stop the rest of the sweep
                log_message('error', 'Escalation email failed for request #' . $maintenanceRequest->id . ': ' . $e->getMessage());
            }
        }

        return ['count' => count($escalatedIds), 'ids' => $escalatedIds];
    }

    protected function notify($maintenanceRequest): void
    {
        $email = \Config\Services::email();
        $email->setTo('se@tekhaftrading.com');
        $email->setSubject('Maintenance Request Auto-Started');
        $email->setMessage("Request #{$maintenanceRequest->id} auto-started due to timeout.");
        $email->send();
    }
}