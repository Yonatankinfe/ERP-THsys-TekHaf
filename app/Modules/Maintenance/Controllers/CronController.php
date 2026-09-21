<?php
namespace App\Modules\Maintenance\Controllers;

use App\Controllers\BaseController;
use App\Modules\Maintenance\Services\MaintenanceEscalationService;

class CronController extends BaseController
{
    public function checkOverdueRequests()
    {
        $result = (new MaintenanceEscalationService())->escalateOverdueRequests();

        return $this->response->setStatusCode(200)->setBody(
            '[' . date('Y-m-d H:i:s') . '] Processed ' . $result['count'] . ' request(s): '
            . implode(',', $result['ids']) . "\n"
        );
    }
}