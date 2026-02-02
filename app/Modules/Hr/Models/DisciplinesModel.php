<?php

namespace App\Modules\Hr\Models;

use App\Modules\Hr\Entities\Discipline;
use CodeIgniter\Model;

class DisciplinesModel extends Model
{
    protected $table = 'discipline_cases';
    protected $primaryKey = 'id';
    protected $returnType = Discipline::class; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $disciplineCategories = [];
    public $categoriesKeys = [];
    protected $allowedFields = [
        'id',
        'hash_id',
        'case_id',
        'employee_id',
        'date_of_incident',
        'date_reported',
        'offence_type',
        'description',
        'severity',
        'policy_violated',
        'action_taken',
        'action_details',
        'action_date',
        'status',
        'investigated_by',
        'handled_by',
        'findings_summary',
        'resolution_date',
        'remarks',
        'created_at',
        'updated_at',
        'deleted_at'
    ];


    public $validationRules = [];
    protected $allowCallbacks = true;
    protected $beforeDelete = ['deleteMeta'];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    protected $deleted_at = 'deleted_at';

    public function __construct()
    {
        parent::__construct();

        $this->disciplineCategories = [
            'News' => lang('Hr.labelNewsSingle'),
            'Article' => lang('Hr.labelArticle'),
            'Discipline' => lang('Hr.labelDiscipline')
        ];

        $this->categoriesKeys = implode(',', array_keys($this->disciplineCategories));

        $this->validationRules = [
            'id' => [
                'rules' => 'permit_empty|numeric',
            ],

        ];
    }

    /**
     * Event-triggered method to delete discipline meta info if the discipline is being purged
     * from the system
     */

    /**
     * Get all disciplines with approval_status = 'approved'
     *
     * @return array|Discipline[]
     */
    public function getApprovedDisciplines()
    {
        return $this->where('approval_status', 'approved')
            ->findAll();
    }

    /**
     * Get the name (title) of a discipline by its ID
     *
     * @param int $id
     * @return string|null
     */
    public function getDisciplinesName($id)
    {
        $discipline = $this->find($id);

        if ($discipline === null) {
            return null;
        }

        // Handle both entity and array cases
        return is_array($discipline) ? ($discipline['title'] ?? null) : ($discipline->title ?? null);
    }

    /**
     * Get recent discipline cases for employee
     * @param int $employeeId
     * @param string $cutoffDate
     * @return array
     */
    public function getRecentDisciplineCases($employeeId, $cutoffDate)
    {
        return $this->where('employee_id', $employeeId)
            ->where('date_of_incident >=', $cutoffDate)
            ->where('deleted_at', null)
            ->findAll();
    }

    /**
     * Get discipline by hash ID
     *
     * @param string $hashId Discipline hash ID
     * @return object|null Discipline object or null if not found
     */
    public function getDisciplineByHashId($hashId)
    {
        return $this->where('hash_id', $hashId)->first();
    }

    /**
     * Get discipline statistics
     *
     * @return array Discipline statistics
     */
    public function getDisciplineStatistics()
    {
        $currentMonthStart = date('Y-m-01 00:00:00');
        $currentMonthEnd = date('Y-m-t 23:59:59');

        return [
            'pendingCases' => $this->where('status', 'pending')->countAllResults(),
            'thisMonthCases' => $this->where('created_at >=', $currentMonthStart)
                ->where('created_at <=', $currentMonthEnd)
                ->countAllResults(),
        ];
    }

    /**
     * Approve a discipline case
     *
     * @param object $discipline Discipline object
     * @param string $comment Approval comment
     * @param int $userId User ID who approved
     * @param string $now Current date
     * @return bool Save result
     */
    public function approveDiscipline($discipline, $comment, $userId, $now)
    {
        $discipline->approval_status = 'approved';
        $discipline->approval_comment = $comment;
        $discipline->approved_by = $userId;
        $discipline->approved_at = $now;

        return $this->save($discipline);
    }

    /**
     * Reject a discipline case
     *
     * @param object $discipline Discipline object
     * @param string $comment Rejection comment
     * @param int $userId User ID who rejected
     * @param string $now Current date
     * @return bool Save result
     */
    public function rejectDiscipline($discipline, $comment, $userId, $now)
    {
        $discipline->approval_status = 'rejected';
        $discipline->rejected_comment = $comment;
        $discipline->rejected_by = $userId;
        $discipline->rejected_at = $now;

        return $this->save($discipline);
    }

    /**
     * Revert a discipline case to draft status
     *
     * @param object $discipline Discipline object
     * @param string $comment Revert comment
     * @param int $userId User ID who reverted
     * @param string $now Current date
     * @return bool Save result
     */
    public function revertToDraft($discipline, $comment, $userId, $now)
    {
        $discipline->approval_status = 'draft';
        $discipline->revert_comment = $comment;
        $discipline->revert_by = $userId;
        $discipline->revert_at = $now;

        return $this->save($discipline);
    }

    /**
     * Request approval for a discipline case
     *
     * @param object $discipline Discipline object
     * @return bool Save result
     */
    public function requestApproval($discipline)
    {
        $discipline->approval_status = 'pending';
        return $this->save($discipline);
    }
    public function deleteMeta(array $data): array
    {
        // if it is a soft delete, return at once
        if (!$data['purge']) {
            return $data;
        }

        $discipline = $this->withDeleted()->find($data['id'][0]); // Retrieve the entity

        if (!$discipline) {
            return $data;
        }

        if (!empty($discipline->allMeta())) {
            $discipline->deleteResourceMeta();
        }

        return $data;
    }

}







