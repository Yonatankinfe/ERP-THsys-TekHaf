<?php

namespace App\Modules\JobSettings\Controllers;

use App\Modules\JobSettings\Models\GradeModel;
use App\Modules\JobSettings\Models\LevelModel;
use App\Modules\JobSettings\Models\PositionsModel;
use App\Modules\Hr\Models\EmployeesModel;
use App\Modules\Departments\Models\DepartmentsModel;
use App\Modules\CompanyInformation\Models\CompanyInformationModel;
use Bonfire\Core\AdminController;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class JobSettingsController extends AdminController
{
    protected $theme      = 'Admin';
    protected string $viewPrefix = 'App\Modules\JobSettings\Views\\';

    protected GradeModel $grades;
    protected LevelModel $levels;
    protected PositionsModel $positions;
    protected DepartmentsModel $departments;

    protected string $baseLink;
    protected string $gradesLink;
    protected string $levelsLink;
    protected string $positionsLink;

    public function initController(
        RequestInterface $request,
        ResponseInterface $response,
        LoggerInterface $logger
    ): void {
        parent::initController($request, $response, $logger);

        $this->grades      = new GradeModel();
        $this->levels      = new LevelModel();
        $this->positions   = new PositionsModel();
        $this->departments = new DepartmentsModel();

        $this->baseLink      = site_url(ADMIN_AREA . '/settings/job-settings/');
        $this->gradesLink    = $this->baseLink . 'grades/';
        $this->levelsLink    = $this->baseLink . 'levels/';
        $this->positionsLink = $this->baseLink . 'positions/';
    }

    public function index()
    {
        $grades      = $this->grades->withLevelCounts();
        $gradeOptions = $this->grades->orderBy('code', 'ASC')->findAll();
        $gradeMap    = [];

        foreach ($gradeOptions as $grade) {
            $gradeMap[$grade->id] = $grade;
        }

        $levels        = $this->levels->withGrades();
        $levelOptions  = $levels;
        $positions     = [];
        if (auth()->user()->can('positions.list')) {
            $positions = $this->positions->withGradeLevel()->findAll();
        }

        return $this->render($this->viewPrefix . 'job_settings', [
            'grades'        => $grades,
            'levels'        => $levels,
            'positions'     => $positions,
            'gradeOptions'  => $gradeOptions,
            'gradeMap'      => $gradeMap,
            'levelOptions'  => $levelOptions,
            'links'         => [
                'base'      => $this->baseLink,
                'grades'    => $this->gradesLink,
                'levels'    => $this->levelsLink,
                'positions' => $this->positionsLink,
            ],
        ]);
    }

    /**
     * Grades
     */
    public function addGrade()
    {
        helper('form');

        return $this->render($this->viewPrefix . '_add_grade', [
            'gradesLink' => $this->gradesLink,
        ]);
    }

    public function storeGrade(): RedirectResponse
    {
        $rules = [
            'code'        => 'required|string|max_length[10]|is_unique[grades.code]',
            'name'        => 'required|string|min_length[2]|max_length[100]',
            'description' => 'permit_empty|string|max_length[255]',
            'base_salary' => 'permit_empty|decimal',
            'ceiling_salary' => 'permit_empty|decimal',
        ];

        if (! $this->validate($rules)) {
            return redirect()->to($this->baseLink)->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'code'        => strtoupper($this->request->getPost('code')),
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'base_salary' => $this->request->getPost('base_salary') !== '' ? $this->request->getPost('base_salary') : null,
            'ceiling_salary' => $this->request->getPost('ceiling_salary') !== '' ? $this->request->getPost('ceiling_salary') : null,
        ];

        $this->grades->insert($data);

        return redirect()->to($this->baseLink)->with('success', 'Grade created successfully.');
    }

    public function showGrade(string $hashId)
    {
        $grade = $this->grades->findByHash($hashId);

        if (! $grade) {
            return redirect()->back()->with('error', 'Grade not found.');
        }

        $levels = $this->levels->where('grade_id', $grade->id)->findAll();

        return $this->render($this->viewPrefix . '_show_grade', [
            'grade'  => $grade,
            'levels' => $levels,
        ]);
    }

    public function editGrade(string $hashId)
    {
        helper('form');

        $grade = $this->grades->findByHash($hashId);

        if (! $grade) {
            return redirect()->back()->with('error', 'Grade not found.');
        }

        return $this->render($this->viewPrefix . '_edit_grade', [
            'grade'      => $grade,
            'gradesLink' => $this->gradesLink,
        ]);
    }

    public function updateGrade(string $hashId): RedirectResponse
    {
        $grade = $this->grades->findByHash($hashId);

        if (! $grade) {
            return redirect()->back()->with('error', 'Grade not found.');
        }

        $rules = [
            'code'        => "required|string|max_length[10]|is_unique[grades.code,id,{$grade->id}]",
            'name'        => 'required|string|min_length[2]|max_length[100]',
            'description' => 'permit_empty|string|max_length[255]',
            'base_salary' => 'permit_empty|decimal',
            'ceiling_salary' => 'permit_empty|decimal',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'code'        => strtoupper($this->request->getPost('code')),
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'base_salary' => $this->request->getPost('base_salary') !== '' ? $this->request->getPost('base_salary') : null,
            'ceiling_salary' => $this->request->getPost('ceiling_salary') !== '' ? $this->request->getPost('ceiling_salary') : null,
        ];

        $this->grades->update($grade->id, $data);

        return redirect()->to($this->baseLink)->with('success', 'Grade updated successfully.');
    }

    public function deleteGrade(string $hashId)
    {
        $grade = $this->grades->findByHash($hashId);

        if (! $grade) {
            return redirect()->back()->with('error', 'Grade not found.');
        }

        return $this->render($this->viewPrefix . '_remove_grade', [
            'grade'      => $grade,
            'gradesLink' => $this->gradesLink,
        ]);
    }

    public function removeGrade(string $hashId): RedirectResponse
    {
        $grade = $this->grades->findByHash($hashId);

        if (! $grade) {
            return redirect()->back()->with('error', 'Grade not found.');
        }

        $hasPositions = $this->positions
            ->where('grade_id', $grade->id)
            ->where('deleted_at', null)
            ->countAllResults();

        if ($hasPositions > 0) {
            return redirect()->to($this->baseLink)->with('error', 'Cannot delete a grade that still has positions linked.');
        }

        $this->grades->delete($grade->id);

        return redirect()->to($this->baseLink)->with('success', 'Grade deleted successfully.');
    }

    /**
     * Levels
     */
    public function addLevel()
    {
        helper('form');

        $gradeOptions = $this->grades->orderBy('code', 'ASC')->findAll();

        return $this->render($this->viewPrefix . '_add_level', [
            'levelsLink'   => $this->levelsLink,
            'gradeOptions' => $gradeOptions,
        ]);
    }

    public function bulkLevels()
    {
        helper('form');

        $gradeOptions = $this->grades->orderBy('code', 'ASC')->findAll();

        return $this->render($this->viewPrefix . '_bulk_levels', [
            'levelsLink'   => $this->levelsLink,
            'gradeOptions' => $gradeOptions,
        ]);
    }

    public function adjustSalaryLevels()
    {
        helper('form');

        $gradeOptions = $this->grades->orderBy('code', 'ASC')->findAll();

        return $this->render($this->viewPrefix . '_adjust_salary_levels', [
            'levelsLink'   => $this->levelsLink,
            'gradeOptions' => $gradeOptions,
        ]);
    }

    public function syncEmployeeSalariesModal()
    {
        helper('form');

        return $this->render($this->viewPrefix . '_sync_employee_salaries', [
            'levelsLink' => $this->levelsLink,
        ]);
    }

    public function storeLevel(): RedirectResponse
    {
        $rules = [
            'grade_id'     => 'required|integer|is_not_unique[grades.id]',
            'level_number' => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[50]',
            'salary'       => 'required|decimal',
            'description'  => 'permit_empty|string|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $gradeId = (int) $this->request->getPost('grade_id');
        $level   = (int) $this->request->getPost('level_number');

        $existing = $this->levels
            ->where('grade_id', $gradeId)
            ->where('level_number', $level)
            ->first();

        if ($existing) {
            return redirect()->to($this->baseLink)->withInput()->with('errors', ['level_number' => 'Level already exists for this grade.']);
        }

        $data = [
            'grade_id'     => $gradeId,
            'level_number' => $level,
            'salary'       => $this->request->getPost('salary'),
            'description'  => $this->request->getPost('description'),
        ];

        $this->levels->insert($data);

        return redirect()->to($this->baseLink)->with('success', 'Level created successfully.');
    }

    public function storeBulkLevels(): RedirectResponse
    {
        $rules = [
            'grade_id'    => 'required|integer|is_not_unique[grades.id]',
            'start_level' => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[50]',
            'end_level'   => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[50]',
            'base_salary' => 'required|decimal',
            'ceiling_salary' => 'required|decimal',
            'increment'   => 'permit_empty|decimal',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $gradeId    = (int) $this->request->getPost('grade_id');
        $startLevel = (int) $this->request->getPost('start_level');
        $endLevel   = (int) $this->request->getPost('end_level');
        $baseSalary = (float) $this->request->getPost('base_salary');
        $ceilingSalary = (float) $this->request->getPost('ceiling_salary');

        $incrementInput = $this->request->getPost('increment');
        $incrementIsBlank = $incrementInput === null || $incrementInput === '';
        $increment      = ! $incrementIsBlank
            ? (float) $incrementInput
            : 0.0;

        if ($endLevel < $startLevel) {
            return redirect()->back()->withInput()->with('errors', [
                'end_level' => 'End level must be greater than or equal to start level.',
            ]);
        }

        $levelCount = ($endLevel - $startLevel) + 1;
        if ($levelCount <= 0) {
            return redirect()->back()->withInput()->with('errors', [
                'end_level' => 'Invalid level range.',
            ]);
        }

        if ($incrementIsBlank) {
            if ($levelCount === 1) {
                $increment = 0.0;
            } else {
                $increment = ($ceilingSalary - $baseSalary) / ($levelCount - 1);
            }
        }

        $levelNo = $startLevel;
        $index   = 0;

        while ($levelNo <= $endLevel) {
            $salary = $baseSalary + ($increment * $index);

            if ($levelCount === 1) {
                $salary = $baseSalary;
            }

            $existing = $this->levels
                ->where('grade_id', $gradeId)
                ->where('level_number', $levelNo)
                ->first();

            if ($existing) {
                $this->levels->update($existing->id, [
                    'salary' => $salary,
                ]);
            } else {
                $this->levels->insert([
                    'grade_id'     => $gradeId,
                    'level_number' => $levelNo,
                    'salary'       => $salary,
                ]);
            }

            $levelNo++;
            $index++;
        }

        return redirect()->to($this->baseLink)->with('success', 'Levels created/updated successfully.');
    }

    public function applySalaryAdjustments(): RedirectResponse
    {
        $rules = [
            'grade_id'         => 'required|integer|is_not_unique[grades.id]',
            'adjustment_direction' => 'required|in_list[increase,decrease]',
            'adjustment_type'  => 'required|in_list[percentage,fixed]',
            'adjustment_value' => 'required|decimal',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $gradeId   = (int) $this->request->getPost('grade_id');
        $type      = $this->request->getPost('adjustment_type');
        $direction = $this->request->getPost('adjustment_direction');
        $value     = (float) $this->request->getPost('adjustment_value');

        // Always work with a positive magnitude and apply sign based on direction
        $value = abs($value);

        if ($direction === 'decrease') {
            $value = -$value;
        }

        if ($type === 'percentage' && $value <= -100.0) {
            return redirect()->back()->withInput()->with('errors', [
                'adjustment_value' => 'Percentage adjustment cannot be less than or equal to -100%.',
            ]);
        }

        $levels = $this->levels
            ->where('grade_id', $gradeId)
            ->findAll();

        if (empty($levels)) {
            return redirect()->to($this->baseLink)->with('error', 'No levels found for the selected grade.');
        }

        foreach ($levels as $level) {
            $currentSalary = (float) $level->salary;

            if ($type === 'percentage') {
                $factor    = 1 + ($value / 100.0);
                $newSalary = $currentSalary * $factor;
            } else {
                // fixed amount
                $newSalary = $currentSalary + $value;
            }

            if ($newSalary < 0) {
                $newSalary = 0;
            }

            $this->levels->update($level->id, [
                'salary' => $newSalary,
            ]);
        }

        return redirect()->to($this->baseLink)->with('success', 'Salaries adjusted successfully.');
    }

    public function syncEmployeeSalaries(): RedirectResponse
    {
        $rules = [
            'min_years_of_service' => 'permit_empty|integer|greater_than_equal_to[0]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $minYears = (int) ($this->request->getPost('min_years_of_service') ?? 0);

        $employeesModel = new EmployeesModel();
        $db             = \Config\Database::connect();

        $today = date('Y-m-d');
        $minHireDate = null;

        if ($minYears > 0) {
            $cutoff       = new \DateTimeImmutable($today);
            $minHireDate  = $cutoff->modify('-' . $minYears . ' years')->format('Y-m-d');
        }

        $totalEmployeesUpdated = 0;

        $builder = $db->table('employees');
        $builder->select('employees.id, levels.salary as level_salary');
        $builder->join('employee_positions', 'employee_positions.employee_id = employees.id', 'inner');
        $builder->join('levels', 'levels.id = employee_positions.level_id', 'inner');

        $builder->groupStart()
            ->where('employee_positions.end_date', null)
            ->orWhere('employee_positions.end_date >=', $today)
            ->groupEnd();

        if ($minHireDate !== null) {
            $builder->where('employees.hire_date IS NOT NULL', null, false);
            $builder->where('employees.hire_date >=', '1900-01-01');
            $builder->where('employees.hire_date <=', $minHireDate);
        }

        $rows = $builder->get()->getResultArray();

        foreach ($rows as $row) {
            $employeeId  = (int) $row['id'];
            $levelSalary = (float) $row['level_salary'];

            $employeesModel->update($employeeId, [
                'basic_salary' => $levelSalary,
            ]);
            $totalEmployeesUpdated++;
        }

        if ($totalEmployeesUpdated > 0) {
            $message = 'Updated basic salary for ' . $totalEmployeesUpdated . ' employees based on current level salaries.';
            return redirect()->to($this->baseLink)->with('success', $message);
        }

        return redirect()->to($this->baseLink)->with('success', 'No employees met the criteria for salary update.');
    }

    public function showLevel(string $hashId)
    {
        $level = $this->levels->findByHash($hashId);

        if (! $level) {
            return redirect()->back()->with('error', 'Level not found.');
        }

        $grade = $this->grades->find($level->grade_id);

        return $this->render($this->viewPrefix . '_show_level', [
            'level' => $level,
            'grade' => $grade,
        ]);
    }

    public function editLevel(string $hashId)
    {
        helper('form');

        $level = $this->levels->findByHash($hashId);

        if (! $level) {
            return redirect()->back()->with('error', 'Level not found.');
        }

        $gradeOptions = $this->grades->orderBy('code', 'ASC')->findAll();

        return $this->render($this->viewPrefix . '_edit_level', [
            'level'        => $level,
            'gradeOptions' => $gradeOptions,
            'levelsLink'   => $this->levelsLink,
        ]);
    }

    public function updateLevel(string $hashId): RedirectResponse
    {
        $level = $this->levels->findByHash($hashId);

        if (! $level) {
            return redirect()->back()->with('error', 'Level not found.');
        }

        $rules = [
            'grade_id'     => 'required|integer|is_not_unique[grades.id]',
            'level_number' => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[50]',
            'salary'       => 'required|decimal',
            'description'  => 'permit_empty|string|max_length[255]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $gradeId = (int) $this->request->getPost('grade_id');
        $levelNo = (int) $this->request->getPost('level_number');

        $duplicate = $this->levels
            ->where('grade_id', $gradeId)
            ->where('level_number', $levelNo)
            ->where('id !=', $level->id)
            ->first();

        if ($duplicate) {
            return redirect()->to($this->baseLink)->withInput()->with('errors', ['level_number' => 'Level already exists for this grade.']);
        }

        $data = [
            'grade_id'     => $gradeId,
            'level_number' => $levelNo,
            'salary'       => $this->request->getPost('salary'),
            'description'  => $this->request->getPost('description'),
        ];

        $this->levels->update($level->id, $data);

        return redirect()->to($this->baseLink)->with('success', 'Level updated successfully.');
    }

    public function deleteLevel(string $hashId)
    {
        $level = $this->levels->findByHash($hashId);

        if (! $level) {
            return redirect()->back()->with('error', 'Level not found.');
        }

        return $this->render($this->viewPrefix . '_remove_level', [
            'level'      => $level,
            'grade'      => $this->grades->find($level->grade_id),
            'levelsLink' => $this->levelsLink,
        ]);
    }

    public function removeLevel(string $hashId): RedirectResponse
    {
        $level = $this->levels->findByHash($hashId);

        if (! $level) {
            return redirect()->back()->with('error', 'Level not found.');
        }

        $hasPositions = $this->positions
            ->where('level_id', $level->id)
            ->where('deleted_at', null)
            ->countAllResults();

        if ($hasPositions > 0) {
            return redirect()->to($this->baseLink)->with('error', 'Cannot delete a level that is linked to positions.');
        }

        $this->levels->delete($level->id);

        return redirect()->to($this->baseLink)->with('success', 'Level deleted successfully.');
    }

    /**
     * Positions
     */
    public function addPosition()
    {
        if (! auth()->user()->can('positions.create')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        helper('form');

        $gradeOptions      = $this->grades->orderBy('code', 'ASC')->findAll();
        $levelOptions      = $this->levels->withGrades();
        $departmentOptions = $this->departments->where('status', 1)->orderBy('title', 'ASC')->findAll();

        return $this->render($this->viewPrefix . '_add_position', [
            'positionsLink'     => $this->positionsLink,
            'gradeOptions'      => $gradeOptions,
            'levelOptions'      => $levelOptions,
            'departmentOptions' => $departmentOptions,
        ]);
    }

    public function exportPositions()
    {
        if (! auth()->user()->can('positions.export')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $positions = $this->positions->withGradeLevel()->findAll();
        $grades    = $this->grades->orderBy('code', 'ASC')->findAll();
        $levels    = $this->levels->withGrades();

        $filename = 'positions_export_' . date('Ymd_His') . '.xls';

        $html = view($this->viewPrefix . 'export_positions', [
            'positions' => $positions,
            'grades'    => $grades,
            'levels'    => $levels,
        ]);

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($html);
    }

    public function exportPositionsDocx()
    {
        if (! auth()->user()->can('positions.export')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $positions = $this->positions->withGradeLevel()->findAll();
        $levels    = $this->levels->withGrades();

        $companyRow = (new CompanyInformationModel())->first();
        $companyName = trim((string) ($companyRow->company_name ?? ''));
        if ($companyName === '') {
            $companyName = trim((string) ($companyRow->company_trade_name ?? ''));
        }
        if ($companyName === '') {
            $companyName = 'Company';
        }

        $positionsGrouped = [];
        foreach ($positions as $p) {
            $gc = trim((string) ($p->grade_code ?? ''));
            if ($gc === '') {
                $gc = 'N/A';
            }
            $positionsGrouped[$gc] ??= [];
            $positionsGrouped[$gc][] = $p;
        }
        uksort($positionsGrouped, static fn ($a, $b) => strcmp((string) $a, (string) $b));

        $levelMap = [];
        foreach ($levels as $lvl) {
            $gradeCode = (string) ($lvl->grade_code ?? '');
            $ln        = (int) ($lvl->level_number ?? 0);
            if ($gradeCode === '' || $ln <= 0) {
                continue;
            }
            $levelMap[$gradeCode] ??= [];
            $levelMap[$gradeCode][$ln] = (float) ($lvl->salary ?? 0);
        }
        ksort($levelMap);

        if (! class_exists('PhpOffice\\PhpWord\\PhpWord')) {
            return redirect()->back()->with('error', 'PhpWord is not installed.');
        }

        $phpWord = new \PhpOffice\PhpWord\PhpWord();
        $phpWord->setDefaultFontName('Calibri');
        $phpWord->setDefaultFontSize(11);

        $section = $phpWord->addSection([
            'marginTop'    => 720,
            'marginBottom' => 720,
            'marginLeft'   => 720,
            'marginRight'  => 720,
        ]);

        $section->addText($companyName . ' SALARY SCALE', ['bold' => true, 'size' => 14], ['alignment' => 'center']);
        $section->addTextBreak(1);

        $tableStyle = [
            'borderSize' => 6,
            'borderColor' => '000000',
            'cellMargin' => 80,
        ];
        $firstRowStyle = ['tblHeader' => true];
        $cellStyle = ['valign' => 'center'];

        $positionsTable = $section->addTable($tableStyle);
        $positionsTable->addRow(450, $firstRowStyle);
        $positionsTable->addCell(900, $cellStyle)->addText('S.No', ['bold' => true]);
        $positionsTable->addCell(5200, $cellStyle)->addText('Position', ['bold' => true]);
        $positionsTable->addCell(1800, $cellStyle)->addText('Grade', ['bold' => true]);
        $positionsTable->addCell(1400, $cellStyle)->addText('Grade Code', ['bold' => true]);
        $positionsTable->addCell(1800, $cellStyle)->addText('Salary', ['bold' => true]);

        $serial = 1;
        foreach ($positionsGrouped as $gradeCode => $list) {
            $positionsTable->addRow(380);
            $positionsTable->addCell(900, $cellStyle)->addText('');
            $positionsTable->addCell(5200, $cellStyle)->addText((string) $gradeCode, ['bold' => true]);
            $positionsTable->addCell(1800, $cellStyle)->addText('');
            $positionsTable->addCell(1400, $cellStyle)->addText('');
            $positionsTable->addCell(1800, $cellStyle)->addText('');

            foreach ($list as $p) {
                $salary = $p->salary ?? '';
                $salaryText = is_numeric($salary) ? number_format((float) $salary, 2, '.', '') : (string) $salary;

                $positionsTable->addRow(380);
                $positionsTable->addCell(900, $cellStyle)->addText((string) $serial++);
                $positionsTable->addCell(5200, $cellStyle)->addText((string) ($p->title ?? ''));
                $positionsTable->addCell(1800, $cellStyle)->addText((string) ($p->grade_name ?? ''));
                $positionsTable->addCell(1400, $cellStyle)->addText((string) ($p->grade_code ?? ''));
                $positionsTable->addCell(1800, $cellStyle)->addText($salaryText);
            }
        }

        $section->addTextBreak(2);
        $section->addText('Salary Structure', ['bold' => true, 'size' => 12]);
        $section->addTextBreak(1);

        $maxStep = 1;
        foreach ($levelMap as $gradeCode => $row) {
            if (empty($row)) {
                continue;
            }
            $keys = array_keys($row);
            $max = ! empty($keys) ? max($keys) : 1;
            $maxStep = max($maxStep, (int) $max);
        }

        $structureTable = $section->addTable($tableStyle);
        $structureTable->addRow(450, $firstRowStyle);
        $structureTable->addCell(1600, $cellStyle)->addText('Grade Code', ['bold' => true]);
        $structureTable->addCell(1600, $cellStyle)->addText('Base', ['bold' => true]);
        for ($s = 2; $s <= $maxStep; $s++) {
            $structureTable->addCell(1600, $cellStyle)->addText('Step ' . $s, ['bold' => true]);
        }
        $structureTable->addCell(1600, $cellStyle)->addText('Ceiling', ['bold' => true]);

        foreach ($levelMap as $gradeCode => $row) {
            $structureTable->addRow(380);

            $structureTable->addCell(1600, $cellStyle)->addText((string) $gradeCode);

            $base = $row[1] ?? '';
            $baseText = is_numeric($base) ? number_format((float) $base, 2, '.', '') : (string) $base;
            $structureTable->addCell(1600, $cellStyle)->addText($baseText);

            for ($s = 2; $s <= $maxStep; $s++) {
                $v = $row[$s] ?? '';
                $vText = is_numeric($v) ? number_format((float) $v, 2, '.', '') : (string) $v;
                $structureTable->addCell(1600, $cellStyle)->addText($vText);
            }

            $ceiling = ! empty($row) ? max($row) : '';
            $ceilingText = is_numeric($ceiling) ? number_format((float) $ceiling, 2, '.', '') : (string) $ceiling;
            $structureTable->addCell(1600, $cellStyle)->addText($ceilingText);
        }

        $tmpDir = rtrim((string) WRITEPATH, '/\\') . DIRECTORY_SEPARATOR . 'cache' . DIRECTORY_SEPARATOR;
        if (! is_dir($tmpDir)) {
            @mkdir($tmpDir, 0775, true);
        }

        $safeCompany = preg_replace('/[^A-Za-z0-9_\-]+/', '_', $companyName);
        $safeCompany = trim((string) $safeCompany, '_');
        if ($safeCompany === '') {
            $safeCompany = 'Company';
        }

        $tmpFile = $tmpDir . $safeCompany . '_SALARY_SCALE_' . date('Ymd_His') . '.docx';
        $writer = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($tmpFile);

        return $this->response->download($tmpFile, null)->setFileName($safeCompany . '_SALARY_SCALE_' . date('Ymd_His') . '.docx');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function storePosition(): RedirectResponse
    {
        if (! auth()->user()->can('positions.create')) {
            if (strtolower($this->request->getHeaderLine('HX-Request')) === 'true') {
                echo alert('danger', lang('Bonfire.notAuthorized'));
                exit();
            }

            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $validation = \Config\Services::validation();        

        $rules = [
            'title' => [
                'label' => 'Title',
                'rules' => 'required|string|min_length[2]|max_length[255]',
            ],
            'grade_id' => [
                'label' => 'Grade',
                'rules' => 'required|integer|is_not_unique[grades.id]',
            ],
            'level_id' => [
                'label' => 'Level',
                'rules' => 'permit_empty|integer|is_not_unique[levels.id]',
            ],
            'department' => [
                'label' => 'Department',
                'rules' => 'permit_empty|string|max_length[100]',
            ],

            'description' => [
                'label' => 'Description',
                'rules' => 'permit_empty|string|max_length[1000]',
            ],
        ];        

        if (!$this->validate($rules)) {
            
            foreach ($validation->getErrors() as $message) {
                echo alert('danger', "$message");
            }
            exit();
        }        



        $gradeId = (int) $this->request->getPost('grade_id');
        $levelId = $this->request->getPost('level_id') ? (int) $this->request->getPost('level_id') : null;

        if ($levelId && ! $this->levelBelongsToGrade($levelId, $gradeId)) {

            return redirect()->to($this->baseLink)->withInput()->with('errors', ['level_id' => 'Selected level is not part of the chosen grade.']);
        }

        $data = [
            'title'       => $this->request->getPost('title'),
            'grade_id'    => $gradeId,
            'level_id'    => $levelId,
            'department'  => $this->request->getPost('department'),
            'description' => $this->request->getPost('description'),
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
        ];

        $this->positions->insert($data);

        $positions = $this->positions->withGradeLevel()->findAll();

        echo view($this->viewPrefix . '_positions_tbody_oob', [
            'positions'     => $positions,
            'positionsLink' => $this->positionsLink,
        ]);
        echo alert('primary', 'Position created successfully.');
        exit();
        //return redirect()->to($this->baseLink)->with('success', 'Position created successfully.');
    }

    public function showPosition(string $hashId)
    {
        if (! auth()->user()->can('positions.view')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $position = $this->positions->findByHash($hashId);

        if (! $position) {
            return redirect()->back()->with('error', 'Position not found.');
        }

        return $this->render($this->viewPrefix . '_show_position', [
            'position' => $position,
        ]);
    }

    public function editPosition(string $hashId)
    {
        if (! auth()->user()->can('positions.edit')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        helper('form');

        $position = $this->positions->findByHash($hashId);

        if (! $position) {
            return redirect()->back()->with('error', 'Position not found.');
        }

        $gradeOptions = $this->grades->orderBy('code', 'ASC')->findAll();
        $levelOptions = $this->levels->withGrades();
        $departmentOptions = $this->departments->where('status', 1)->orderBy('title', 'ASC')->findAll();

        return $this->render($this->viewPrefix . '_edit_position', [
            'position'      => $position,
            'gradeOptions'  => $gradeOptions,
            'levelOptions'  => $levelOptions,
            'departmentOptions' => $departmentOptions,
            'positionsLink' => $this->positionsLink,
        ]);
    }

    public function updatePosition(string $hashId): RedirectResponse
    {
        if (! auth()->user()->can('positions.edit')) {
            if (strtolower($this->request->getHeaderLine('HX-Request')) === 'true') {
                echo alert('danger', lang('Bonfire.notAuthorized'));
                exit();
            }

            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $position = $this->positions->findByHash($hashId);

        $isHtmx = strtolower($this->request->getHeaderLine('HX-Request')) === 'true';

        if (! $position) {
            return redirect()->back()->with('error', 'Position not found.');
        }

        $rules = [
            'title'       => 'required|string|min_length[2]|max_length[255]',
            'grade_id'    => 'required|integer|is_not_unique[grades.id]',
            'level_id'    => 'permit_empty|integer|is_not_unique[levels.id]',
            'department'  => 'permit_empty|string|max_length[100]',
            'description' => 'permit_empty|string|max_length[1000]',
        ];

        if (! $this->validate($rules)) {
            if ($isHtmx) {
                foreach (($this->validator ? $this->validator->getErrors() : []) as $message) {
                    echo alert('danger', (string) $message);
                }
                exit();
            }

            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $gradeId = (int) $this->request->getPost('grade_id');
        $levelId = $this->request->getPost('level_id') ? (int) $this->request->getPost('level_id') : null;

        if ($levelId && ! $this->levelBelongsToGrade($levelId, $gradeId)) {
            if ($isHtmx) {
                echo alert('danger', 'Selected level is not part of the chosen grade.');
                exit();
            }

            return redirect()->back()->withInput()->with('errors', ['level_id' => 'Selected level is not part of the chosen grade.']);
        }

        $data = [
            'title'       => $this->request->getPost('title'),
            'grade_id'    => $gradeId,
            'level_id'    => $levelId,
            'department'  => $this->request->getPost('department'),
            'description' => $this->request->getPost('description'),
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
        ];

        $this->positions->update($position->id, $data);

        if ($isHtmx) {
            $positions = $this->positions->withGradeLevel()->findAll();
            echo view($this->viewPrefix . '_positions_tbody_oob', [
                'positions'     => $positions,
                'positionsLink' => $this->positionsLink,
            ]);
            echo alert('primary', 'Position updated successfully.');
            exit();
        }

        return redirect()->to($this->baseLink)->with('success', 'Position updated successfully.');
    }

    public function deletePosition(string $hashId)
    {
        if (! auth()->user()->can('positions.delete')) {
            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $position = $this->positions->findByHash($hashId);

        if (! $position) {
            return redirect()->back()->with('error', 'Position not found.');
        }

        return $this->render($this->viewPrefix . '_remove_position', [
            'position'      => $position,
            'positionsLink' => $this->positionsLink,
        ]);
    }

    public function removePosition(string $hashId): RedirectResponse
    {
        if (! auth()->user()->can('positions.delete')) {
            if (strtolower($this->request->getHeaderLine('HX-Request')) === 'true') {
                echo alert('danger', lang('Bonfire.notAuthorized'));
                exit();
            }

            return redirect()->to(ADMIN_AREA)->with('error', lang('Bonfire.notAuthorized'));
        }

        $position = $this->positions->findByHash($hashId);

        $isHtmx = strtolower($this->request->getHeaderLine('HX-Request')) === 'true';

        if (! $position) {
            return redirect()->back()->with('error', 'Position not found.');
        }

        $this->positions->delete($position->id);

        if ($isHtmx) {
            $positions = $this->positions->withGradeLevel()->findAll();
            echo view($this->viewPrefix . '_positions_tbody_oob', [
                'positions'     => $positions,
                'positionsLink' => $this->positionsLink,
            ]);
            echo alert('primary', 'Position deleted successfully.');
            exit();
        }

        return redirect()->to($this->baseLink)->with('success', 'Position deleted successfully.');
    }

    protected function levelBelongsToGrade(int $levelId, int $gradeId): bool
    {
        $level = $this->levels->find($levelId);

        if (! $level) {
            return false;
        }

        return (int) $level->grade_id === $gradeId;
    }
}
