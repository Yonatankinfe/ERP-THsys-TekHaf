<?php

namespace App\Modules\Hr\Models;

use App\Modules\Hr\Entities\Grievance;
use CodeIgniter\Model;

class GrievancesModel extends Model
{
    protected $table          = 'grievances';
    protected $primaryKey     = 'id';
    protected $returnType     = Grievance::class; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $grievanceCategories   = [];
    public $categoriesKeys   = [];
    protected $allowedFields = [
        'id',
        'hash_id',
        'employee_id',
        'subject',
        'category',
        'description',
        'status',
        'hr_comment',
        'action_taken',
        'resolution_date',
        'appeal_date',
        'appeal_by',
        'appeal_reason',
        'final_decision',
        'reviewed_by',
        'final_reviewed_by',
        'attachment_id',
        'created_at',
        'updated_at',
        'deleted_at'
    ];


    public $validationRules   = [];
    protected $allowCallbacks = true;
    protected $beforeDelete   = ['deleteMeta'];
    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deleted_at     = 'deleted_at';

    public function __construct()
    {
        parent::__construct();

        $this->grievanceCategories = [
            'News'    => lang('Grievances.labelNewsSingle'),
            'Article' => lang('Grievances.labelArticle'),
            'Grievance'    => lang('Grievances.labelGrievance')];

        $this->categoriesKeys = implode(',', array_keys($this->grievanceCategories));

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ]
        ];
    }

    /**
     * Event-triggered method to delete grievance meta info if the grievance is being purged
     * from the system
     */

     /**
     * Get all grievances with approval_status = 'approved'
     *
     * @return array|Grievance[]
     */
    public function getApprovedGrievances()
    {
        return $this->where('approval_status', 'approved')
                    ->findAll();
    }

    /**
     * Get the name (title) of a grievance by its ID
     *
     * @param int $id
     * @return string|null
     */
    public function getGrievancesName($id)
    {
        $grievance = $this->find($id);

        if ($grievance === null) {
            return null;
        }

        // Handle both entity and array cases
        return is_array($grievance) ? ($grievance['title'] ?? null) : ($grievance->title ?? null);
    }

    /**
     * get count number 
     * @param string $status
     * @return int
     */
    public function getCountAllResults($status,$employeeId)
    {
        return $this->where('employee_id', $employeeId)
                    ->where('status', $status)
                    ->countAllResults();
    }

    /**
     * get grievance details by hash id
     * @param string $hashId
     * @return Grievance|null
     */
    public function getGrievanceDetailsByHashId($hashId){
        return $this->where('hash_id', $hashId)
                    ->first();
    }

    /**
     * get count number by status
     * @param string $status
     * @return int
     */
    public function getCountByStatus($status){
        return $this->where('status', $status)
                    ->countAllResults();
    }

    /**
     * get grievances by status
     * @param string $status
     * @return array
     */
    public function getStatusWithGrievances($status){
        return $this->where('status', $status)
                    ->findAll();
    }

    /**
     * get count number for this month
     * @param string $status
     * @return int
     */
    public function getCountThisMonth($status){
        return $this->where('status', $status)
                    ->where('MONTH(created_at)', date('m'))
                    ->where('YEAR(created_at)', date('Y'))
                    ->countAllResults();
    }

    /**
     * get employee grievances by status
     * @param string $status
     * @return array
     */
    public function getEmployeeGrievancesByStatus($employeeId, $status){
        return $this->where('employee_id', $employeeId)
                    ->where('status', $status)
                    ->findAll();
    }

    /**
     * get grievances by employee id
     */
    public function getGrievancesByEmployeeID($employeeId){
        return $this->where('employee_id', $employeeId)
                    ->findAll();
    }

    /**
     * get total count number
     * @return int
     */
    public function getTotalCount($employeeId)
    {
        return $this->where('employee_id', $employeeId)
                    ->countAllResults();
    }




    public function deleteMeta(array $data): array
    {
        // if it is a soft delete, return at once
        if (! $data['purge']) {
            return $data;
        }

        $grievance = $this->withDeleted()->find($data['id'][0]); // Retrieve the entity

        if (! $grievance) {
            return $data;
        }

        if (! empty($grievance->allMeta())) {
            $grievance->deleteResourceMeta();
        }

        return $data;
    }
    
}







