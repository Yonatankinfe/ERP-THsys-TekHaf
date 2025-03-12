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
        'description',
        'parts_used',
        'labor_cost',
        'parts_cost',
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
                'rules' => 'permit_empty|numeric',
            ],
            'maintenance_request_id' => [
                'rules' => 'required|numeric',
            ],
            'activity_type' => [
                'label' => lang('Maintenance.activityType'),
                'rules' => 'required|in_list[' . $this->typesKeys . ']',
            ],
            'activity_date' => [
                'label' => lang('Maintenance.activityDate'),
                'rules' => 'required',
            ],
            'description' => [
                'label' => lang('Maintenance.description'),
                'rules' => 'required|min_length[10]|max_length[250]',
            ],
            'parts_cost' => [
                'label' => lang('Maintenance.partsCost'),
                'rules' => 'required',
            ],
        ];
    }
}
