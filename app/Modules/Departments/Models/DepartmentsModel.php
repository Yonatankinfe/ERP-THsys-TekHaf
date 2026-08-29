<?php

namespace App\Modules\Departments\Models;

use App\Modules\Departments\Entities\Department;
use CodeIgniter\Model;

class DepartmentsModel extends Model
{
    protected $table = "departments";
    protected $primaryKey = "id";
    protected $returnType = Department::class; // default array
    protected $useSoftDeletes = true;

    // should match the categories rule in_list
    public $departmentCategories = [];
    public $categoriesKeys = [];
    protected $allowedFields = [
        "id",
        "hash_id",
        "title",
        "employee_id",
        "description",
        "status",
        "approval_status",
        "approved_by",
        "approved_at",
        "approval_comment",
        "rejected_by",
        "rejected_at",
        "rejected_comment",
        "revert_by",
        "revert_at",
        "revert_comment",
        "created_by",
        "updated_by"
    ];

    public $validationRules = [];
    protected $allowCallbacks = true;
    protected $beforeDelete = ["deleteMeta"];
    protected $useTimestamps = true;
    protected $createdField = "created_at";
    protected $updatedField = "updated_at";
    protected $deleted_at = "deleted_at";

    public function __construct()
    {
        parent::__construct();

        $this->departmentCategories = [
            "News" => lang("Departments.labelNewsSingle"),
            "Article" => lang("Departments.labelArticle"),
            "Department" => lang("Departments.labelDepartment")
        ];

        $this->categoriesKeys = implode(
            ",",
            array_keys($this->departmentCategories)
        );

        $this->validationRules = [
            "id" => [
                "rules" => "permit_empty|numeric"
            ],
            "title" => [
                "label" => "Title",
                "rules" => "required|is_unique[departments.title,id,{id}]" //if i need to setup lenght limit
            ]
        ];
    }

    /**
     * get department by employee id
     */
    public function getEmployeeDepartment($employeeId)
    {
        return $this->where("employee_id", $employeeId)
            ->where("deleted_at", null)
            ->first();
    }

    /**
     * Get active departments + employee counts for the filter dropdown
     * (including "No Assigned" for department_id IS NULL)
     */
    public function getDepartmentsWithEmployeeCounts()
    {
        $activeDepts = $this->getActiveDepartmentsForDropdown();

        $counts = $this->db
            ->table("employees")
            ->select("department_id, COUNT(*) as employee_count")
            ->where("deleted_at", null)
            ->groupBy("department_id")
            ->get()
            ->getResultArray();

        $countMap = [];
        foreach ($counts as $row) {
            $key =
                $row["department_id"] === null ? "null" : $row["department_id"];
            $countMap[$key] = (int) $row["employee_count"];
        }

        $noAssignedCount = $countMap["null"] ?? 0;

        $departmentsList = [];
        foreach ($activeDepts as $dept) {
            $count = $countMap[$dept["id"]] ?? 0;
            $departmentsList[] = [
                "id" => $dept["id"],
                "display" => $dept["title"] . " (" . $count . ")"
            ];
        }

        // "No Assigned" always at the end
        $departmentsList[] = [
            "id" => "unassigned",
            "display" => "No Assigned (" . $noAssignedCount . ")"
        ];

        return $departmentsList;
    }

    /**
     * get department by head employee id
     * @return Department|null
     */
    public function getDepartmentByHeadEmployeeId($employeeId)
    {
        return $this->where("employee_id", $employeeId)
            ->where("deleted_at", null)
            ->first();
    }

    public function getDepartmentsByHeadEmployeeId(int $employeeId): array
    {
        return $this->where("employee_id", $employeeId)->findAll();
    }

    /**
     * get department by hash id
     */
    public function getDepartmentByHashId($hashId)
    {
        return $this->where("hash_id", $hashId)->first();
    }

    /**
     * get department by id
     * @return Department|null
     */
    public function getDepartmentById($departmentId)
    {
        return $this->where("id", $departmentId)
            ->where("deleted_at", null)
            ->first();
    }

    /**
     * get all department by id
     *
     * @return Array
     * @param int
     */
    public function getDepartmentByIdFindAll($departmentIds)
    {
        return $this->whereIn("id", $departmentIds)->findAll();
    }

    /**
     * get departments with given status
     * @return array
     */
    public function getDepartmentsWithStatus($status = "active")
    {
        return $this->where("status", $status)
            ->where("deleted_at", null)
            ->orderBy("title", "ASC")
            ->findAll();
    }

    /**
     * Get all active departments (convenience wrapper).
     *
     * @return array|Department[]
     */
    public function getActiveDepartments()
    {
        return $this->getDepartmentsWithStatus("active");
    }

    /**
     * get department heads with their department names
     * and only active not soft deleted
     * @return array
     */
    public function getEmployeeDepartmentHeads()
    {
        return $this->select(
            '
            departments.employee_id as id,
            departments.title as department_name
        '
        )
            ->where("departments.deleted_at", null)
            ->where("departments.status", "active")
            ->where("departments.employee_id IS NOT NULL")
            ->where("departments.employee_id !=", 0)
            ->findAll();
    }

    /**
     * Get active departments for dropdown selection
     *
     * @return array Departments list with id and title
     */
    public function getActiveDepartmentsForDropdown()
    {
        $departments = $this->select("id, title")
            ->where("status", "Active")
            ->orderBy("title", "ASC")
            ->findAll();

        $departmentsList = [];
        foreach ($departments as $department) {
            $departmentsList[] = [
                "id" => $department->id,
                "title" => $department->title
            ];
        }

        return $departmentsList;
    }

    /**
     * Approve a department
     *
     * @param object $department Department object
     * @param string $comment Approval comment
     * @param int $userId User ID who approved
     * @param string $now Current date
     * @return bool Save result
     */
    public function approveDepartment($department, $comment, $userId, $now)
    {
        $department->approval_status = "approved";
        $department->approval_comment = $comment;
        $department->approved_by = $userId;
        $department->approved_at = $now;

        return $this->save($department);
    }

    /**
     * Reject a department
     *
     * @param object $department Department object
     * @param string $comment Rejection comment
     * @param int $userId User ID who rejected
     * @param string $now Current date
     * @return bool Save result
     */
    public function rejectDepartment($department, $comment, $userId, $now)
    {
        $department->approval_status = "rejected";
        $department->rejected_comment = $comment;
        $department->rejected_by = $userId;
        $department->rejected_at = $now;

        return $this->save($department);
    }

    /**
     * Revert a department to draft status
     *
     * @param object $department Department object
     * @param string $comment Revert comment
     * @param int $userId User ID who reverted
     * @param string $now Current date
     * @return bool Save result
     */
    public function revertToDraft($department, $comment, $userId, $now)
    {
        $department->approval_status = "draft";
        $department->revert_comment = $comment;
        $department->revert_by = $userId;
        $department->revert_at = $now;

        return $this->save($department);
    }

    /**
     * Request approval for a department
     *
     * @param object $department Department object
     * @return bool Save result
     */
    public function requestApproval($department)
    {
        $department->approval_status = "pending";
        return $this->save($department);
    }

    /**
     * get employees by department id
     * @return array
     */
    public function getEmployeeByDepartmentId($departmentId)
    {
        return $this->where("department_id", $departmentId)
            ->where("status", "active")
            ->where("deleted_at", null)
            ->findAll();
    }

    /**
     * Get all departments with approval_status = 'approved'
     *
     * @return array|Department[]
     */
    public function getApprovedDepartments()
    {
        return $this->where("approval_status", "approved")->findAll();
    }

    /*
     * get the department head that are
     * active not 0 or null
     * and not soft deleted
     *
     * Get all active department heads with user and employee details
     * @return array
     */
    public function getDepartmentHeadsWithDetails()
    {
        return $this->select(
            '
            departments.id AS department_id,
            departments.title AS department_name,
            employees.id AS employee_id,
            employees.employee_code,
            employees.cell_phone AS phone,
            users.first_name,
            users.last_name,
            users.id AS user_id
        '
        )
            ->join(
                "employees",
                "employees.id = departments.employee_id",
                "left"
            )
            ->join("users", "users.id = employees.user_id", "left")
            ->where("departments.deleted_at", null)
            ->where("departments.status", "active")
            ->where("departments.approval_status", "approved")
            ->where("departments.employee_id IS NOT NULL")
            ->where("departments.employee_id !=", 0)
            ->where("employees.user_id IS NOT NULL") // safety
            ->findAll();
    }

    /**
     * Get the name (title) of a department by its ID
     *
     * @param int $id
     * @return string|null
     */
    public function getDepartmentsName($id)
    {
        $department = $this->find($id);

        if ($department === null) {
            return null;
        }

        // Handle both entity and array cases
        return is_array($department)
            ? $department["title"] ?? null
            : $department->title ?? null;
    }

    public function deleteMeta(array $data): array
    {
        // if it is a soft delete, return at once
        if (!$data["purge"]) {
            return $data;
        }

        $department = $this->withDeleted()->find($data["id"][0]); // Retrieve the entity

        if (!$department) {
            return $data;
        }

        if (!empty($department->allMeta())) {
            $department->deleteResourceMeta();
        }

        return $data;
    }

    /**
     * Display a list of all departments in the system.
     *
     * @return array An array of all department records.
     */
    public function findAllDepartments()
    {
        // Create a unique cache key based on the parameters
        $cacheKey = "Fp]HbTLZq48xvyld";

        // Try to get data from cache
        $cachedResult = cache()->get($cacheKey);

        if ($cachedResult !== null) {
            return $cachedResult;
        }

        // If not in cache, query the database
        $result = $this->orderBy("title", "ASC")->findAll();

        // Cache for 24 hours * 3600 (3600 seconds)
        cache()->save($cacheKey, $result, 86400);

        return $result;
    }
}