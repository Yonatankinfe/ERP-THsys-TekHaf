<?php

namespace App\Modules\Vehicles\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use Bonfire\Core\AdminController;
use CodeIgniter\I18n\Time;


use App\Modules\Vehicles\Models\VehicleLogModel;

class VehicleLogController extends AdminController
{
    public function logEntry($vehicleId)
    {
        $logModel = new VehicleLogModel();

        $data = [
            'vehicle_id' => $vehicleId,
            'log_type' => 'entry',
            'notes' => $this->request->getPost('notes'), // Optional notes
        ];

        if ($logModel->insert($data)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Vehicle entry logged.']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to log vehicle entry.']);
        }
    }

    public function logExit($vehicleId)
    {
        $logModel = new VehicleLogModel();

        $data = [
            'vehicle_id' => $vehicleId,
            'log_type' => 'exit',
            'notes' => $this->request->getPost('notes'), // Optional notes
        ];

        if ($logModel->insert($data)) {
            return $this->response->setJSON(['success' => true, 'message' => 'Vehicle exit logged.']);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to log vehicle exit.']);
        }
    }
}