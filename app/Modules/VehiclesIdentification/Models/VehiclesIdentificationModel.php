<?php

namespace App\Modules\VehiclesIdentification\Models;

use CodeIgniter\Model;

class VehiclesIdentificationModel extends Model
{
    protected $table = 'vehicle_identification';
    protected $primaryKey = 'id';

    protected $returnType = \App\Modules\VehiclesIdentification\Entities\Vehicle::class; // default array
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'hash_id',
        'item_id',
        'bank_id',
        'under_merchandise',
        'merchandise_amount',
        'merchandise_date',
        'maturity_date',
        'chassis_number',
        'engine_number',
        'vehicle_type',
        'make',
        'model',
        'year_of_manufacture',
        'purchase_date',
        'registration_number',
        'color',
        'status',
        'notes',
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

            'item_id' => [
                'label' => lang('VehiclesIdentification.item_id'),
                'rules' => 'required',
                'errors' => [
                    'required' =>
                        'The item name is required and cannot be empty.',
                ],
            ],

            'under_merchandise' => [
                'label' => lang('VehiclesIdentification.under_merchandise'),
                'rules' => 'required',
            ],
            'chassis_number' => [
                'label' => lang('VehiclesIdentification.chassis_number'),
                'rules' =>
                    'required|is_unique[vehicle_identification.chassis_number,id,{id}]',
                'errors' => [
                    'is_unique' =>
                        'The chassis number "{value}" already exists. Please use another.',
                    'required' =>
                        'The chassis number is required and cannot be empty.',
                ],
            ],
            'engine_number' => [
                'label' => lang('VehiclesIdentification.engine_number'),
                'rules' =>
                    'required|is_unique[vehicle_identification.engine_number,id,{id}]',
                'errors' => [
                    'is_unique' =>
                        'The engine number "{value}" already exists. Please use another.',
                    'required' =>
                        'The engine number is required and cannot be empty.',
                ],
            ],
            'make' => [
                'label' => lang('VehiclesIdentification.make'),
                'rules' => 'permit_empty|min_length[4]',
            ],
            'model' => [
                'label' => lang('VehiclesIdentification.model'),
                'rules' => 'permit_empty|min_length[4]',
            ],
            'year_of_manufacture' => [
                'label' => lang('VehiclesIdentification.year_of_manufacture'),
                'rules' => 'permit_empty|numeric',
            ],

            'purchase_date' => [
                'label' => lang('VehiclesIdentification.purchase_date'),
                'rules' => 'permit_empty',
            ],
        ];
    }

    /**
     * @param false|integer $id
     *
     * @return array|null
     */
    public function getVehicles()
    {
        $query = $this->db->query(
            "(
        SELECT *
        FROM
        vehicle_identification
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

    // Get under merchandise lable
    public function getUnderMerchandiseLabel($underMerchandise)
    {
        switch ($underMerchandise) {
            case 0:
                return 'No';
            case 1:
                return 'Yes';

            default:
                return 'Undefined';
        }
    }

    /**
     * Updates the status of a vehicle identification to 'sold'.
     *
     * @param int $vehicleId
     * @return bool
     */
    public function updateVehicleStatusToSold(int $vehicleId): bool
    {
        // Find the vehicle
        $vehicle = $this->find($vehicleId);

        // Check if the vehicle exists and is in 'active' status
        if ($vehicle === null || $vehicle->status !== 'active') {
            return false; // Vehicle not found or not in 'active' status
        }

        // Update the status to 'sold'
        $vehicle->status = 'sold';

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
    
}
