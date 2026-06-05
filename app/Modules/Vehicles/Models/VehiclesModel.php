<?php

namespace App\Modules\Vehicles\Models;

use CodeIgniter\Model;

class VehiclesModel extends Model
{
    protected $table = 'vehicles';
    protected $primaryKey = 'id';

    protected $returnType = \App\Modules\Vehicles\Entities\Vehicle::class; // default array
    protected $useSoftDeletes = true;

    // should match the vehicle categories rule in_list
    public $vehicleCategories = [];
    public $categoriesKeys = [];

    // should match the vehicle type rule in_list
    public $vehicleTypes = [];
    public $vehicleTypesKeys = [];

    // should match the vehicle status rule in_list
    public $vehicleStatus = [];
    public $vehicleStatusKeys = [];


     // should match the vehicle owner type rule in_list
    public $vehicleOwnerType = [];
    public $vehicleOwnerTypeKeys = [];


    protected $allowedFields = [
        'hash_id',
        'slug',
        'plate_number',
        'brand',
        'model',
        'year',
        'vehicle_type',
        'owner_type',
        'owner_id',
        'chassis_number',
        'engine_number',
        'status',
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

        $this->vehicleCategories = [
            'News' => lang('Vehicles.labelNewsSingle'),
            'Article' => lang('Vehicles.labelArticle'),
            'Page' => lang('Vehicles.labelPage'),
        ];


        $this->vehicleTypes = [
            'power'    => lang('Vehicles.labelPower'),
            'trailer' => lang('Vehicles.labelTrailer'),
            'longbase_truck'    => lang('Vehicles.labelLongBaseTruck')];


        $this->vehicleStatus = [
            'active'    => lang('Vehicles.labelActive'),
            'inactive' => lang('Vehicles.labelInActive'),
            'under_maintenance'    => lang('Vehicles.labelUnderMaintenance')];  

        $this->vehicleOwnerType = [
            'self'    => lang('Vehicles.labelSelf'),
            'sister' => lang('Vehicles.labelSister'),
            'third_party'    => lang('Vehicles.labelThirdParty')];            

        $this->categoriesKeys = implode(',', array_keys($this->vehicleCategories));

        $this->vehicleTypesKeys = implode(',', array_keys($this->vehicleTypes));

        $this->vehicleStatusKeys = implode(',', array_keys($this->vehicleStatus));

        $this->vehicleOwnerTypeKeys = implode(',', array_keys($this->vehicleOwnerType));

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],
            'plate_number' => [
                'label' => lang('Vehicles.plateNumber'),
                'rules' => 'required|is_unique[vehicles.plate_number,id,{id}]|min_length[5]|max_length[100]',
            ],
            'brand' => [
                'label' => lang('Vehicles.brand'),
                'rules' => 'permit_empty|min_length[3]|max_length[100]',
            ],
            'model' => [
                'label' => lang('Vehicles.model'),
                'rules' => 'permit_empty|min_length[3]|max_length[100]',
            ],
            'slug' => [
                'label' => lang('Vehicles.urlSlug'),
                'rules' =>
                    'permit_empty|valid_url|is_unique[vehicles.slug,id,{id}]|min_length[3]|max_length[250]',
            ],
            'vehicle_type' => [
                'label' => lang('Vehicles.vehicleType'),
                'rules' => 'required|in_list[' . $this->vehicleTypesKeys . ']',
            ],
            'status' => [
                'label' => lang('Vehicles.status'),
                'rules' => 'required|in_list[' . $this->vehicleStatusKeys . ']',
            ],
            'owner_type' => [
                'label' => lang('Vehicles.ownerType'),
                'rules' => 'required|in_list[' . $this->vehicleOwnerTypeKeys . ']',
            ],
        ];
    }

    /**
     * Get all vehicles.
     *
     * @return array|null Returns the vehicles array or null if not found
     */
    public function getAllVehicles()
    {
        // Perform the query to retrieve all vehicles
        return $this->orderBy('plate_number ', 'ASC')->findAll();
    }


}
