<?php

namespace App\Modules\Maintenance\Models;

use CodeIgniter\Model;

class MaintenanceActivityModel extends Model
{
    protected $table = 'maintenance_activities';
    protected $primaryKey = 'id';

    // protected $returnType = \App\Modules\Maintenance\Entities\Page::class; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $activityTypes = [];
    public $typesKeys = [];

    protected $allowedFields = [
        'maintenance_request_id',
        'activity_type',
        'activity_date',
        'item_id',
        'description',
        'quantity',
        'unit_cost',
        'total_amount',
        'status',
        'completed_by',
        'assigned_to',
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

        $this->activityTypes = [
            'service' => 'Service',
            'adjusted' => 'Adjusted',
            'repair' => 'Repair',
            'change' => 'Change',
            'exchange' => 'Exchange',
            'check' => 'Check',
            'weld' => 'Weld',
            'straighten' => 'Straighten',
            'retrade' => 'Retrade',
            'modify' => 'Modify',
            'overhaul' => 'Overhaul',
            'clean' => 'Clean',
            'align' => 'Align',
            'machined' => 'Machined',
            'mount_dismount' => 'Mount/dismount',
            'reinforce' => 'Reinforce',
            'outside_garage' => 'Outside garage',
            'incomplete_work' => 'Incomplete work',
            'tighten' => 'Tighten',
            'topup' => 'Top up',
            'nopart' => 'No part',
            'notdone' => 'Not done',
            'fixed' => 'Fixed',
        ];

        // Sort the activity types in ascending order
        //asort($this->activityTypes);

        $this->typesKeys = implode(',', array_keys($this->activityTypes));

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|integer',
            ],
            'maintenance_request_id' => [
                'label' => lang('Maintenance.maintenanceRequest'),
                'rules' => 'required|integer',
            ],
            'activity_type' => [
                'label' => lang('Maintenance.activityType'),
                'rules' => 'required|in_list[' . $this->typesKeys . ']',
            ],
            'activity_date' => [
                'label' => lang('Maintenance.activityDate'),
                'rules' => 'required',
            ],
            'item_id' => [
                'label' => lang('Maintenance.itemId'),
                'rules' => 'required|integer',
            ],
            'description' => [
                'label' => lang('Maintenance.description'),
                'rules' => 'permit_empty|min_length[10]|max_length[250]',
            ],
            'quantity' => [
                'label' => lang('Maintenance.quantity'),
                'rules' => 'required|integer',
            ],            
            'unit_cost' => [
                'label' => lang('Maintenance.unitCost'),
                'rules' => 'required',
            ],
        ];
    }


    /**
     * Get maintenance activities by maintenance request id.
     *
     * @param int $maintenanceRequestId The maintenance request id
     * @return array|null Returns the maintenance activities array or null if not found
     */
    public function getMaintenanceActivitiesByMaintenanceRequestId(int $maintenanceRequestId)
    {
        // Ensure the maintenance request id is valid and not empty
        if (empty($maintenanceRequestId)) {
            return null;
        }

        // Perform the query to retrieve the maintenance activities by its maintenance request id
        return $this->where('maintenance_request_id', $maintenanceRequestId)->findAll();
    }


    /**
     * Get maintenance activity by its ID.
     *
     * @param int $id The ID of the maintenance activity
     * @return object|null Returns the maintenance activity object or null if not found
     */
    public function getMaintenanceActivityById($id)
    {
        // Ensure the ID is valid and not empty
        if (empty($id)) {
            return null;
        }

        // Perform the query to retrieve the maintenance activity by its ID
        return $this->where('id', $id)->first();
    }


    /**
     * Get all maintenance activities.
     *
     * @return array|null Returns the maintenance activities array or null if not found
     */
    public function getAllMaintenanceActivities()
    {
        // Perform the query to retrieve all maintenance activities
        return $this->findAll();
    }


    /**
     * Count maintenance activities for today
     *
     * @return int
     */
    public function countMaintenanceActivitiesToday(): int
    {
        // Define date range: today
        $today = date('Y-m-d');

        $builder = $this->where('DATE(activity_date) =', $today);

        $result = $builder->selectCount('id')->get()->getRow();

        // Return the count or 0 if no results found
        return $result->id ?? 0;
    }

    /**
     * Count maintenance activities for the past 7 days
     *
     * @return int
     */
    public function countMaintenanceActivitiesPast7Days(): int
    {
        // Define date range: past 7 days and today
        $sevenDaysAgo = date('Y-m-d', strtotime('-7 days'));
        $today = date('Y-m-d');

        $builder = $this->where(
            'DATE(activity_date) >=',
            $sevenDaysAgo,
        )->where('DATE(activity_date) <=', $today);

        $result = $builder->selectCount('id')->get()->getRow();

        // Return the count or 0 if no results found
        return $result->id ?? 0;
    }

    /**
     * Count maintenance activities for the past 30 days
     *
     * @return int
     */
    public function countMaintenanceActivitiesPast30Days(): int
    {
        // Define date range: past 30 days and today
        $thirtyDaysAgo = date('Y-m-d', strtotime('-30 days'));
        $today = date('Y-m-d');

        $builder = $this->where(
            'DATE(activity_date) >=',
            $thirtyDaysAgo,
        )->where('DATE(activity_date) <=', $today);

        $result = $builder->selectCount('id')->get()->getRow();

        // Return the count or 0 if no results found
        return $result->id ?? 0;
    }
    
    
    
    

}
