<?php

namespace App\Modules\Hr\Models;

use CodeIgniter\Model;

class PositionsModel extends Model
{
    protected $table          = 'positions';
    protected $primaryKey     = 'id';
    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'hash_id',
        'title',
        'description',
        'grade_id',
        'level_id',
        'department',
        'is_active',
        'created_by',
        'updated_by',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $beforeInsert = ['ensureHash'];

    protected function ensureHash(array $data)
    {
        if (! isset($data['data']['hash_id']) || empty($data['data']['hash_id'])) {
            $data['data']['hash_id'] = bin2hex(random_bytes(10));
        }

        return $data;
    }

    public function getActivePositions(): array
    {
        return $this->withGradeLevel()->where('positions.is_active', 1)->findAll();
    }

    /**
     * Get active positions + employee counts for the filter dropdown
     * (including "Not Assigned")
     */
    public function getPositionsWithEmployeeCounts(): array
    {
        // Current assignments count (only active employees)
        $counts = $this->db->table('employee_positions ep')
            ->select('ep.position_id, COUNT(DISTINCT ep.employee_id) as emp_count')
            ->join('employees e', 'e.id = ep.employee_id AND e.deleted_at IS NULL', 'inner')
            ->where('ep.end_date IS NULL OR ep.end_date = "0000-00-00"')
            ->groupBy('ep.position_id')
            ->get()->getResultArray();

        $countMap = [];
        foreach ($counts as $row) {
            $countMap[$row['position_id']] = (int)$row['emp_count'];
        }

        // Active positions
        $activePositions = $this->getActivePositions();

        $list = [];
        foreach ($activePositions as $pos) {
            $count = $countMap[$pos->id] ?? 0;
            $list[] = [
                'id'      => $pos->id,
                'display' => trim($pos->title) . ' (' . $count . ')'
            ];
        }

        // Not Assigned
        $totalEmployees = $this->db->table('employees')
            ->where('deleted_at', null)
            ->countAllResults();

        $assignedCount = array_sum($countMap);
        $unassignedCount = $totalEmployees - $assignedCount;

        $list[] = [
            'id'      => 'unassigned',
            'display' => 'Not Assigned (' . $unassignedCount . ')'
        ];

        return $list;
    }

    /**
     * Get all the postision that are active
     * 
     * @param Array
     */
    public function getAllPosition()
    {
        return $this->where('is_active','1')->findAll();
    }

    /**
     * Get position details by title
     * @return object|null
     */
    public function getPositionDetailsByTitle(string $title)
    {
        return $this->where('positions.title', $title)
                            ->orderBy('positions.is_active', 'DESC')
                            ->orderBy('positions.id', 'ASC')
                            ->first();
    }

    public function findByHash(string $hashId): ?object
    {
        return $this->withGradeLevel()->where('positions.hash_id', $hashId)->first();
    }

    public function withGradeLevel()
    {
        return $this->select('positions.*, grades.code as grade_code, grades.name as grade_name, levels.level_number, levels.salary')
            ->join('grades', 'grades.id = positions.grade_id', 'left')
            ->join('levels', 'levels.id = positions.level_id', 'left')
            ->orderBy('grades.code', 'ASC')
            ->orderBy('positions.title', 'ASC');
    }
}