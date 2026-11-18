<?php
$file = 'vendor/lonnieezell/bonfire/src/Users/Models/UserModel.php';
$content = file_get_contents($file);

// Replace getEmployeesWithDetails
$oldFunc1 = '    public function getEmployeesWithDetails(){
        return $this->select(\'
            users.id AS user_id,
            users.first_name,
            users.last_name,
            employees.id AS employee_id,
            employees.employee_code,
            employees.cell_phone AS phone,
            departments.id AS department_id,
            departments.title AS department_name
        \')
        ->join(\'employees\', \'employees.user_id = users.id\', \'left\')
        ->join(\'departments\', \'departments.id = employees.department_id\', \'left\')
        ->where(\'users.deleted_at\', null)
        ->where(\'employees.deleted_at\', null)
        ->limit(15)
        ->orderBy(\'users.first_name\', \'ASC\')
        ->findAll();
    }';

$newFunc1 = '    public function getEmployeesWithDetails(?int $limit = null){
        $builder = $this->select(\'
            users.id AS user_id,
            users.first_name,
            users.last_name,
            employees.id AS employee_id,
            employees.employee_code,
            employees.cell_phone AS phone,
            departments.id AS department_id,
            departments.title AS department_name
        \')
        ->join(\'employees\', \'employees.user_id = users.id\', \'left\')
        ->join(\'departments\', \'departments.id = employees.department_id\', \'left\')
        ->where(\'users.deleted_at\', null)
        ->where(\'employees.deleted_at\', null)
        ->orderBy(\'users.first_name\', \'ASC\');

        if ($limit !== null) {
            $builder->limit($limit);
        }

        return $builder->findAll();
    }';

// Replace getActiveEmployees
$oldFunc2 = '    public function getActiveEmployees()
    {
        return $this->select(\'users.id, users.first_name, users.last_name, employees.id as employee_id, employees.employee_code, employees.employment_status\')
                    ->join(\'employees\', \'employees.user_id = users.id\', \'inner\')
                    ->where(\'users.deleted_at\', null)
                    ->whereIn(\'employees.employment_status\', [\'active\', \'probation\'])
                    ->where(\'employees.deleted_at\', null)
                    ->orderBy(\'users.first_name\', \'ASC\')
                    ->limit(15)
                    ->findAll();
    }';

$newFunc2 = '    public function getActiveEmployees(?int $limit = null)
    {
        $builder = $this->select(\'users.id, users.first_name, users.last_name, employees.id as employee_id, employees.employee_code, employees.employment_status\')
                    ->join(\'employees\', \'employees.user_id = users.id\', \'inner\')
                    ->where(\'users.deleted_at\', null)
                    ->whereIn(\'employees.employment_status\', [\'active\', \'probation\'])
                    ->where(\'employees.deleted_at\', null)
                    ->orderBy(\'users.first_name\', \'ASC\');

        if ($limit !== null) {
            $builder->limit($limit);
        }

        return $builder->findAll();
    }';

$content = str_replace(
    [str_replace("\r\n", "\n", $oldFunc1), str_replace("\n", "\r\n", $oldFunc1)],
    $newFunc1,
    $content
);

$content = str_replace(
    [str_replace("\r\n", "\n", $oldFunc2), str_replace("\n", "\r\n", $oldFunc2)],
    $newFunc2,
    $content
);

file_put_contents($file, $content);
echo "SUCCESS\n";

