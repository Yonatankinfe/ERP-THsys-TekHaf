<?php

namespace App\Modules\Maintenance\Models;

use CodeIgniter\Model;

class MaintenanceRequestModel extends Model
{
    protected $table = 'maintenance_requests';
    protected $primaryKey = 'id';

    protected $returnType = \App\Modules\Maintenance\Entities\MaintenanceRequest::class; // default array
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'hash_id',
        'order_number',
        'vehicle_id',
        'client_id',
        'reported_by',
        'requested_date',
        'problem_description',
        'status',
        'assigned_mechanic',
        'start_date',
        'end_date',
        'deleted_at',
    ];

    public $validationRules = [];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deleted_at = 'deleted_at';

    public function __construct()
    {
        parent::__construct();

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],

            'vehicle_id' => [
                'label' => lang('Maintenance.vehicle_id'),
                'rules' => 'required',
                'errors' => [
                    'required' =>
                        'The Vehicle plate number is required and cannot be empty.',
                ],
            ],

            'problem_description' => [
                'label' => lang('Maintenance.problemDescription'),
                'rules' => 'required|min_length[10]',
            ],
        ];
    }

    /**
     * @param false|integer $id
     *
     * @return array|null
     */
    public function getMaintenanceRequests()
    {
        $query = $this->db->query(
            "(
        SELECT *
        FROM
        maintenance_requests
        )",
        );

        return $query->getResultArray();
    }

    public function countCode(string $value, int $id = 0)
    {
        $builder = $this->db->table($this->table);

        if ($id > 0) {
            $builder->where('id !=', $id);
        }

        $builder->where('code', trim($value), 'like');

        return $builder->countAllResults();
    }

    public function checkDuplicate($column, $value, int $id = 0)
    {
        $builder = $this->db->table($this->table);
        if ($id > 0) {
            $builder->where('id !=', $id);
        }
        $builder->where($column, trim($value), 'like');
        $result = $builder->countAllResults();
        return intval($result);
    }

    /**
     * Updates the status of a vehicles to 'under_maintenance'.
     *
     * @param int $vehicleId
     * @return bool
     */
    public function updateVehicleStatusToUnderMaintenance(int $vehicleId): bool
    {
        // Find the vehicleId
        $vehicle = $this->find($vehicleId);

        // Check if the vehicle exists and is in 'active' status
        if ($vehicle === null || $vehicle->status !== 'active') {
            return false; // Vehicle not found or not in 'active' status
        }

        // Update the status to 'sold'
        $vehicle->status = 'under_maintenance';

        // Save the updated vehicle record
        return $this->save($vehicle);
    }

    /**
     * Get a vehicle by its ID.
     *
     * @param int $id The ID of the vehicle
     * @return object|null Returns the vehicle object or null if not found
     */
    public function getVehicleById($id)
    {
        // Ensure the ID is valid and not empty
        if (empty($id)) {
            return null;
        }

        // Perform the query to retrieve the vehicle by its ID
        return $this->where('id', $id)->first();
    }


    /**
     * Count maintenance requests for today
     *
     * @return int
     */
    public function countMaintenanceRequestsToday(): int
    {
        // Define date range: today
        $today = date('Y-m-d');

        $builder = $this->where('DATE(requested_date) =', $today);                               

        $result = $builder->selectCount('id')->get()->getRow();

        // Return the count or 0 if no results found
        return $result->id ?? 0;
    }


    /**
     * Count maintenance requests for the past 7 days
     *
     * @return int
     */
    public function countMaintenanceRequestsPast7Days(): int
    {
        // Define date range: past 7 days and today
        $sevenDaysAgo = date('Y-m-d', strtotime('-7 days'));
        $today = date('Y-m-d');

        $builder = $this->where('DATE(requested_date) >=', $sevenDaysAgo)
                        ->where('DATE(requested_date) <=', $today);        

        $result = $builder->selectCount('id')->get()->getRow();

        // Return the count or 0 if no results found
        return $result->id ?? 0;
    }


    /**
     * Count maintenance requests for the past 30 days
     *
     * @return int
     */
    public function countMaintenanceRequestsPast30Days(): int
    {
        // Define date range: past 30 days and today
        $thirtyDaysAgo = date('Y-m-d', strtotime('-30 days'));
        $today = date('Y-m-d');

        $builder = $this->where('DATE(requested_date) >=', $thirtyDaysAgo)
                        ->where('DATE(requested_date) <=', $today);        

        $result = $builder->selectCount('id')->get()->getRow();

        // Return the count or 0 if no results found
        return $result->id ?? 0;
    }
}
