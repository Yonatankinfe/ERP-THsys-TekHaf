<?php

namespace App\Modules\Payroll\Models;

use CodeIgniter\Model;

class VehicleAssignmentModel extends Model
{
    protected $table = 'vehicle_assignments';
    protected $primaryKey = 'id';
    protected $useSoftDeletes = true;
    protected $allowedFields = [
        'hash_id', 
        'employee_id', 
        'vehicle_id', 
        'assigned_date', 
        'return_date', 
        'purpose', 
        'mileage_start', 
        'mileage_end', 
        'fuel_allowance', 
        'maintenance_responsibility', 
        'insurance_covered', 
        'status', 
        'notes', 
        'assigned_by', 
        'returned_by'
    ];

    public $validationRules = [];
    protected $allowCallbacks = true;
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    public function __construct()
    {
        parent::__construct();

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],
            'hash_id' => [
                'label' => 'Hash ID',
                'rules' => 'permit_empty',
            ],
            'employee_id' => [
                'label' => 'Employee',
                'rules' => 'required|numeric',
            ],
            'vehicle_id' => [
                'label' => 'Vehicle',
                'rules' => 'required|numeric',
            ],
            'assigned_date' => [
                'label' => 'Assignment Date',
                'rules' => 'required|valid_date',
            ],
            'return_date' => [
                'label' => 'Return Date',
                'rules' => 'permit_empty|valid_date',
            ],
            'purpose' => [
                'label' => 'Purpose',
                'rules' => 'permit_empty|max_length[255]',
            ],
            'mileage_start' => [
                'label' => 'Starting Mileage',
                'rules' => 'permit_empty|numeric',
            ],
            'mileage_end' => [
                'label' => 'Ending Mileage',
                'rules' => 'permit_empty|numeric',
            ],
            'fuel_allowance' => [
                'label' => 'Fuel Allowance',
                'rules' => 'permit_empty|decimal',
            ],
            'maintenance_responsibility' => [
                'label' => 'Maintenance Responsibility',
                'rules' => 'permit_empty|in_list[Company,Employee,Shared]',
            ],
            'insurance_covered' => [
                'label' => 'Insurance Covered',
                'rules' => 'permit_empty|in_list[0,1]',
            ],
            'status' => [
                'label' => 'Status',
                'rules' => 'permit_empty|in_list[Active,Returned,Terminated]',
            ],
            'notes' => [
                'label' => 'Notes',
                'rules' => 'permit_empty|max_length[1000]',
            ],
            'assigned_by' => [
                'label' => 'Assigned By',
                'rules' => 'permit_empty|numeric',
            ],
            'returned_by' => [
                'label' => 'Returned By',
                'rules' => 'permit_empty|numeric',
            ],
        ];
    }

    public function getAssignmentsWithDetails($employeeId = null)
    {
        $this->select('vehicle_assignments.*, employees.first_name, employees.last_name, vehicles.plate_number, vehicles.vehicle_type, vehicles.model');
        $this->join('employees', 'employees.id = vehicle_assignments.employee_id', 'left');
        $this->join('vehicles', 'vehicles.id = vehicle_assignments.vehicle_id', 'left');
        
        if ($employeeId) {
            $this->where('vehicle_assignments.employee_id', $employeeId);
        }
        
        return $this->findAll();
    }

    public function getActiveAssignments($employeeId = null)
    {
        $this->where('status', 'Active');
        
        if ($employeeId) {
            return $this->getAssignmentsWithDetails($employeeId);
        }
        
        return $this->getAssignmentsWithDetails();
    }

    public function isVehicleAvailable($vehicleId, $assignmentId = null)
    {
        $this->where('vehicle_id', $vehicleId);
        $this->where('status', 'Active');
        
        if ($assignmentId) {
            $this->where('id !=', $assignmentId);
        }
        
        return $this->countAllResults() === 0;
    }

    public function returnVehicle($assignmentId, $returnData)
    {
        $data = [
            'return_date' => $returnData['return_date'],
            'mileage_end' => $returnData['mileage_end'] ?? null,
            'status' => 'Returned',
            'returned_by' => $returnData['returned_by'] ?? null,
            'notes' => $returnData['notes'] ?? null
        ];
        
        return $this->update($assignmentId, $data);
    }

    protected function beforeInsert(array $data): array
    {
        if (!isset($data['data']['hash_id']) || empty($data['data']['hash_id'])) {
            $data['data']['hash_id'] = bin2hex(random_bytes(16));
        }
        
        return $data;
    }

    public function getAvailableVehicles()
    {
        $vehicleModel = new \App\Modules\Payroll\Models\VehiclesModel();
        
        $allVehicles = $vehicleModel->where('status', 'Active')->findAll();
        
        $assignedVehicleIds = $this->where('status', 'Active')
                                  ->where('return_date IS NULL')
                                  ->findColumn('vehicle_id');
        
        $availableVehicles = [];
        foreach ($allVehicles as $vehicle) {
            if (!in_array($vehicle->id, $assignedVehicleIds)) {
                $availableVehicles[] = $vehicle;
            }
        }
        
        return $availableVehicles;
    }

    public function getEmployeeVehiclesWithDetails($employeeId)
    {
        return $this->select('vehicle_assignments.*, vehicles.vehicle_type, vehicles.plate_number, vehicles.model')
                   ->join('vehicles', 'vehicles.id = vehicle_assignments.vehicle_id')
                   ->where('employee_id', $employeeId)
                   ->findAll();
    }

    public function getActiveVehicleAssignments($employeeId)
    {
        return $this->where('employee_id', $employeeId)
                   ->where('status', 'Active')
                   ->where('assigned_date <=', date('Y-m-d'))
                   ->groupStart()
                   ->where('return_date >=', date('Y-m-d'))
                   ->orWhere('return_date IS NULL')
                   ->groupEnd()
                   ->findAll();
    }
}
