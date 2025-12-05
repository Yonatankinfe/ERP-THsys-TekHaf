<?php

namespace App\Modules\RawMaterials\Models;

use CodeIgniter\Model;

class WarehouseLocationModel extends Model
{
    protected $table = 'warehouse_locations';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = \App\Modules\RawMaterials\Entities\WarehouseLocation::class;
    protected $useSoftDeletes = false;
    protected $protectFields = true;

    protected $allowedFields = [
        'hash_id',
        'warehouse_id',
        'name',
        'zone_identifier',
        'location_type',
        'is_active',        
        'capacity',
        'current_occupancy',
    ];


    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [];
    protected $validationMessages = [];
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $afterInsert = [];
    protected $beforeUpdate = [];
    protected $afterUpdate = [];
    protected $beforeFind = [];
    protected $afterFind = [];
    protected $beforeDelete = [];
    protected $afterDelete = [];

    public function __construct()
    {
        parent::__construct();

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],
            'name' => [
                'label' => lang('RawMaterials.labelCategoryCode'),
                'rules' =>
                    'required|min_length[4]|max_length[50]|is_unique[warehouse_locations.name,id,{id}]',
                'errors' => [
                    'is_unique' =>
                        'The location name "{value}" already exists. Please use another location name.',
                    'required' => 'The location name is required and cannot be empty.',
                ],
            ],

        ];
    }

    /**
     * @param false|integer $id
     *
     * @return array|null
     */
    public function getLocations()
    {
        $query = $this->db->query(
            "(
        SELECT *
        FROM
        warehouse_locations
        ORDER BY name ASC
        )",
        );

        return $query->getResult();
        
    }


    /**
     * Display a list of all locations in the system.
     *
     * @return array An array of all location records.
     */
    public function findAllLocations()
    {
        return $this->orderBy('name', 'ASC')->findAll();
    }



    /**
     * Fetches raw material records with an optional search filter.
     *
     * @param string|null $search A string to search by name or description.
     * @return array Of objects representing raw material records.
     */
    public function getWarehouseLocations(string $search = null)
    {
        $builder = $this->db->table($this->table);

        // Apply search filter to multiple fields
        if (!empty($search)) {
            $builder
                ->groupStart()
                ->like('name', $search)
                ->orLike('capacity', $search)
                ->orLike('current_occupancy', $search)
                ->orLike('zone_identifier', $search)
                ->orLike('location_type', $search)
                ->groupEnd();
        }

        // Exclude soft-deleted records
        $builder->where($this->deletedField, null);

        // Order by creation date descending
        $builder->orderBy('name', 'ASC');

        return $builder->get()->getResult();
    }


    /**
     * 
     *
     * 
     * 
     */
    public function getLocationsForSelect()
    {
        $locations = $this->getLocations();
        $locationsForSelect = [];
        foreach ($locations as $location) {
            $locationsForSelect[$location->id] = $location->name;
        }
        return $locationsForSelect;
    }

    /**
     * Retrieves a single raw material record by ID.
     * Since $returnType is 'object', this will return an object or null.
     *
     * @param int $id The ID of the raw material.
     * @return object|null The raw material object or null if not found.
     */
    public function getLocationById(int $id): ?object
    {
        return $this->find($id);
    }

    /**
     * Retrieves a single database record using its unique hash ID.
     *
     * This method queries the current model's table, searching for an entry
     * where the 'hash_id' column matches the provided value. It is typically
     * used to fetch a record by a non-sequential, externally exposed identifier.
     *
     * @param string $hashId The unique hash identifier of the record to find.
     * @return object|null The found database record object (usually a single row from the table),
     * or null if no record matches the given $hashId.
     */
    public function getLocationByHashId($hashId)
    {
        return $this->where('hash_id', $hashId)->first();
    }


    // In WarehouseLocationModel
    public function getLocationName($locationId)
    {
        if (empty($locationId)) {
            return 'N/A';
        }
        
        $location = $this->find($locationId);
        
        if (empty($location)) {
            return 'N/A';
        }
        
        if (is_array($location)) {
            return $location['name'] ?? 'N/A';
        }
        
        return $location->name ?? 'N/A';
    }



    /**
     * Generate a Unique Hash ID
     *
     * This method generates a unique hash ID using random bytes.
     * It ensures uniqueness by generating 9 random bytes and
     * converting them to a hexadecimal string.
     *
     * @return string A 18-character hexadecimal unique identifier.
     */
    public function generateUniqueHashId()
    {
        // Generate 9 random bytes
        $randomBytes = random_bytes(9);

        // Convert the bytes to a hexadecimal string
        $hashId = bin2hex($randomBytes);

        return $hashId;
    }
}
