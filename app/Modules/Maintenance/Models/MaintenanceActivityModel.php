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
}
