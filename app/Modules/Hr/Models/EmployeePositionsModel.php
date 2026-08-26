<?php

namespace App\Modules\Hr\Models;

use CodeIgniter\Model;

class EmployeePositionsModel extends Model
{
    protected $table = "employee_positions";
    protected $primaryKey = "id";
    protected $returnType = "object";
    protected $useSoftDeletes = false;
    protected $allowedFields = [
        "employee_id",
        "position_id",
        "grade_id",
        "level_id",
        "salary",
        "start_date",
        "end_date",
        "is_current",
        "reason",
        "changed_by",
        "changed_at"
    ];
    protected $useTimestamps = true;
    protected $createdField = "created_at";
    protected $updatedField = "updated_at";

    /**
     * Fetch the most recent position assignment for an employee.
     * * ->orWhere("CAST(employee_positions.end_date AS CHAR)", "0000-00-00")
     */
    public function getCurrentAssignment(int $employeeId): ?object
    {
        return $this->select(
            "employee_positions.*, " .
                "positions.title as position_title, " .
                "grades.code as grade_code, grades.name as grade_name, " .
                "levels.level_number, levels.salary as level_salary"
        )
            ->join(
                "positions",
                "positions.id = employee_positions.position_id",
                "left"
            )
            ->join("grades", "grades.id = employee_positions.grade_id", "left")
            ->join("levels", "levels.id = employee_positions.level_id", "left")
            ->where("employee_positions.employee_id", $employeeId)
            ->groupStart()
            ->where("employee_positions.end_date", null)
            ->orWhere("YEAR(employee_positions.end_date) = 0")
            ->groupEnd()
            ->orderBy("employee_positions.id", "DESC")
            ->first();
    }

    public function getHistory(int $employeeId): array
    {
        return $this->select(
            "employee_positions.*, " .
                "positions.title as position_title, " .
                "grades.code as grade_code, grades.name as grade_name, " .
                "levels.level_number, levels.salary as level_salary"
        )
            ->join(
                "positions",
                "positions.id = employee_positions.position_id",
                "left"
            )
            ->join("grades", "grades.id = employee_positions.grade_id", "left")
            ->join("levels", "levels.id = employee_positions.level_id", "left")
            ->where("employee_positions.employee_id", $employeeId)
            ->orderBy("employee_positions.start_date", "ASC")
            ->orderBy("employee_positions.id", "ASC")
            ->findAll();
    }

    public function getLatestByEmployeeId(int $employeeId): ?object
    {
        return $this->where("employee_id", $employeeId)
            ->orderBy("start_date", "DESC")
            ->first();
    }
}
