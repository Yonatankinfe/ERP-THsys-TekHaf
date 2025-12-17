<?php

namespace App\Modules\Payroll\Models;

use App\Modules\Payroll\Entities\Vehicle;
use CodeIgniter\Model;

class VehiclesModel extends Model
{
    protected $table          = 'vehicles';
    protected $primaryKey     = 'id';
    protected $returnType     = Vehicle::class;
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'id', 'hash_id', 'plate_number', 'vehicle_type', 'model', 
        'year_of_purchase', 'purchase_cost', 'status', 'created_at', 'updated_at'
    ];

    public $validationRules   = [];
    protected $allowCallbacks = true;
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';

    public function __construct()
    {
        parent::__construct();

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],
            'hash_id' => [
                'label' => 'Hash ID',
                'rules' => 'permit_empty|is_unique[banks.hash_id,id,{id}]',
            ],
            'plate_number' => [
                'label' => 'Plate number',
                'rules' => 'required|is_unique[vehicles.plate_number,id,{id}]|max_length[50]',
            ],
            'vehicle_type' => [
                'label' => 'Vehicle type',
                'rules' => 'required|max_length[100]',
            ],
            'model' => [
                'label' => 'Model',
                'rules' => 'permit_empty|max_length[100]',
            ],
            'year_of_purchase' => [
                'label' => 'Year of purchase',
                'rules' => 'required|integer|greater_than[1900]|less_than_equal_to[' . date('Y') . ']',
            ],
            'purchase_cost' => [
                'label' => 'Purchase cost',
                'rules' => 'required|decimal|greater_than[0]',
            ],
            'status' => [
                'label' => 'Status',
                'rules' => 'required|in_list[Active,Sold,Written Off]',
            ],
        ];
    }

    /**
     * Get all active vehicles
     *
     * @return array|Vehicle[]
     */
    public function getActiveVehicles()
    {
        return $this->where('status', 'Active')->findAll();
    }

    /**
     * Get vehicle by plate number
     *
     * @param string $plateNumber
     * @return Vehicle|null
     */
    public function findByPlateNumber(string $plateNumber)
    {
        return $this->where('plate_number', strtoupper($plateNumber))->first();
    }

    /**
     * Get vehicles by status
     *
     * @param string $status
     * @return array|Vehicle[]
     */
    public function getVehiclesByStatus(string $status)
    {
        return $this->where('status', $status)->findAll();
    }

    /**
     * Get vehicles by type
     *
     * @param string $vehicleType
     * @return array|Vehicle[]
     */
    public function getVehiclesByType(string $vehicleType)
    {
        return $this->where('vehicle_type', $vehicleType)->findAll();
    }

    /**
     * Get vehicles purchased in a specific year
     *
     * @param int $year
     * @return array|Vehicle[]
     */
    public function getVehiclesByYear(int $year)
    {
        return $this->where('year_of_purchase', $year)->findAll();
    }

    /**
     * Get total purchase cost of all vehicles
     *
     * @return float
     */
    public function getTotalPurchaseCost()
    {
        $result = $this->selectSum('purchase_cost')->first();
        return $result ? (float)$result->purchase_cost : 0.0;
    }

    /**
     * Get vehicle statistics
     *
     * @return array
     */
    public function getVehicleStats()
    {
        return [
            'total' => $this->countAllResults(),
            'active' => $this->where('status', 'Active')->countAllResults(false),
            'sold' => $this->where('status', 'Sold')->countAllResults(false),
            'written_off' => $this->where('status', 'Written Off')->countAllResults(false),
        ];
    }
}
