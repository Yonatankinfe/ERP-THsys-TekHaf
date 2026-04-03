<?php

namespace App\Modules\JobSettings\Controllers;

use App\Modules\JobSettings\Models\GradeModel;
use App\Modules\JobSettings\Models\LevelModel;
use App\Modules\JobSettings\Models\PositionsModel;
use App\Modules\Hr\Models\EmployeesModel;
use App\Modules\Departments\Models\DepartmentsModel;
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
        $positions     = $this->positions->withGradeLevel()->findAll();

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
        ];

        if (! $this->validate($rules)) {
            return redirect()->to($this->baseLink)->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'code'        => strtoupper($this->request->getPost('code')),
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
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
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'code'        => strtoupper($this->request->getPost('code')),
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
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
            'increment'   => 'permit_empty|decimal',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $gradeId    = (int) $this->request->getPost('grade_id');
        $startLevel = (int) $this->request->getPost('start_level');
        $endLevel   = (int) $this->request->getPost('end_level');
        $baseSalary = (float) $this->request->getPost('base_salary');

        $incrementInput = $this->request->getPost('increment');
        $increment      = $incrementInput !== null && $incrementInput !== ''
            ? (float) $incrementInput
            : 0.0;

        if ($endLevel < $startLevel) {
            return redirect()->back()->withInput()->with('errors', [
                'end_level' => 'End level must be greater than or equal to start level.',
            ]);
        }

        $levelNo = $startLevel;
        $index   = 0;

        while ($levelNo <= $endLevel) {
            $salary = $baseSalary + ($increment * $index);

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
        $templatePath = FCPATH . 'TEKHAF SALARY SCALE (2).docx';
        if (! is_file($templatePath)) {
            return redirect()->back()->with('error', 'Salary scale template not found.');
        }

        $positions = $this->positions->withGradeLevel()->findAll();
        $levels    = $this->levels->withGrades();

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

        $tmpDir = rtrim((string) WRITEPATH, '/\\') . DIRECTORY_SEPARATOR . 'cache' . DIRECTORY_SEPARATOR;
        if (! is_dir($tmpDir)) {
            @mkdir($tmpDir, 0775, true);
        }
        $tmpFile = $tmpDir . 'TEKHAF_SALARY_SCALE_' . date('Ymd_His') . '.docx';
        copy($templatePath, $tmpFile);

        $zip = new \ZipArchive();
        if ($zip->open($tmpFile) !== true) {
            return redirect()->back()->with('error', 'Failed to open salary scale template.');
        }

        $xml = $zip->getFromName('word/document.xml');
        if (! is_string($xml) || $xml === '') {
            $zip->close();
            return redirect()->back()->with('error', 'Template document.xml missing.');
        }

        $doc = new \DOMDocument();
        $doc->preserveWhiteSpace = false;
        $doc->formatOutput = false;
        $doc->loadXML($xml);
        $xpath = new \DOMXPath($doc);
        $xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');

        $getText = static function (\DOMNode $node) use ($xpath): string {
            $texts = $xpath->query('.//w:t', $node);
            $out = '';
            if ($texts) {
                foreach ($texts as $t) {
                    $out .= (string) $t->nodeValue;
                }
            }
            return $out;
        };

        $setCellText = static function (\DOMElement $tc, string $text) use ($xpath, $doc): void {
            $tNodes = $xpath->query('.//w:t', $tc);
            if ($tNodes && $tNodes->length > 0) {
                $first = $tNodes->item(0);
                if (! $first) {
                    return;
                }
                for ($i = $tNodes->length - 1; $i >= 1; $i--) {
                    $n = $tNodes->item($i);
                    if ($n && $n->parentNode) {
                        $n->parentNode->removeChild($n);
                    }
                }
                $first->nodeValue = $text;
                return;
            }

            $p = $xpath->query('./w:p', $tc)->item(0);
            if (! ($p instanceof \DOMElement)) {
                $p = $doc->createElementNS('http://schemas.openxmlformats.org/wordprocessingml/2006/main', 'w:p');
                $tc->appendChild($p);
            }

            $r = $xpath->query('./w:r', $p)->item(0);
            if (! ($r instanceof \DOMElement)) {
                $r = $doc->createElementNS('http://schemas.openxmlformats.org/wordprocessingml/2006/main', 'w:r');
                $p->appendChild($r);
            }

            $t = $doc->createElementNS('http://schemas.openxmlformats.org/wordprocessingml/2006/main', 'w:t');
            if (preg_match('/^\s|\s$/', $text)) {
                $t->setAttributeNS('http://www.w3.org/XML/1998/namespace', 'xml:space', 'preserve');
            }
            $t->nodeValue = $text;
            $r->appendChild($t);
        };

        $stripShading = static function (\DOMNode $node) use ($xpath): void {
            $shdNodes = $xpath->query('.//w:shd', $node);
            if (! $shdNodes || $shdNodes->length === 0) {
                return;
            }

            for ($i = $shdNodes->length - 1; $i >= 0; $i--) {
                $shd = $shdNodes->item($i);
                if ($shd && $shd->parentNode) {
                    $shd->parentNode->removeChild($shd);
                }
            }
        };

        $tables = $xpath->query('//w:tbl');
        $positionsTbl = null;
        $structureTbl = null;

        if ($tables) {
            foreach ($tables as $tbl) {
                $tblText = strtolower($getText($tbl));
                if (! $positionsTbl && str_contains($tblText, 's.no') && str_contains($tblText, 'position')) {
                    $positionsTbl = $tbl;
                    continue;
                }
                if (! $structureTbl && str_contains($tblText, 'step') && str_contains($tblText, 'increment')) {
                    $structureTbl = $tbl;
                    continue;
                }
            }
        }

        if ($positionsTbl instanceof \DOMElement) {
            $rows = $xpath->query('./w:tr', $positionsTbl);
            if ($rows && $rows->length >= 2) {
                $headerRow = $rows->item(0);
                $groupTpl  = $rows->item(1);
                $dataTpl   = $rows->length >= 3 ? $rows->item(2) : $rows->item(1);

                for ($i = $rows->length - 1; $i >= 1; $i--) {
                    $r = $rows->item($i);
                    if ($r) {
                        $positionsTbl->removeChild($r);
                    }
                }

                $serial = 1;
                foreach ($positionsGrouped as $gradeCode => $list) {
                    if ($groupTpl instanceof \DOMNode) {
                        $newGroup = $groupTpl->cloneNode(true);
                        $stripShading($newGroup);
                        $tcs = $xpath->query('./w:tc', $newGroup);
                        if ($tcs && $tcs->length >= 2) {
                            for ($i = 0; $i < $tcs->length; $i++) {
                                $tc = $tcs->item($i);
                                if ($tc instanceof \DOMElement) {
                                    $setCellText($tc, '');
                                }
                            }
                            $setCellText($tcs->item(1), (string) $gradeCode);
                        }
                        $positionsTbl->appendChild($newGroup);
                    }

                    foreach ($list as $p) {
                        if (! ($dataTpl instanceof \DOMNode)) {
                            continue;
                        }
                        $newRow = $dataTpl->cloneNode(true);
                        $stripShading($newRow);
                        $tcs = $xpath->query('./w:tc', $newRow);
                        if ($tcs) {
                            $salary = $p->salary ?? '';
                            $salaryText = is_numeric($salary) ? number_format((float) $salary, 2, '.', '') : (string) $salary;

                            if ($tcs->length >= 5) {
                                $setCellText($tcs->item(0), (string) $serial++);
                                $setCellText($tcs->item(1), (string) ($p->title ?? ''));
                                $setCellText($tcs->item(2), (string) ($p->grade_name ?? ''));
                                $setCellText($tcs->item(3), (string) ($p->grade_code ?? ''));
                                $setCellText($tcs->item(4), $salaryText);
                            } elseif ($tcs->length >= 4) {
                                $setCellText($tcs->item(0), (string) $serial++);
                                $setCellText($tcs->item(1), (string) ($p->title ?? ''));
                                $setCellText($tcs->item(2), (string) ($p->grade_code ?? ''));
                                $setCellText($tcs->item(3), $salaryText);
                            }
                        }
                        $positionsTbl->appendChild($newRow);
                    }
                }
            }
        }

        if ($structureTbl instanceof \DOMElement) {
            $rows = $xpath->query('./w:tr', $structureTbl);
            if ($rows && $rows->length >= 2) {
                $headerRow = $rows->item(0);
                $dataTpl   = $rows->item(1);

                $tplTcs = $xpath->query('./w:tc', $dataTpl);
                $cellCount = $tplTcs ? $tplTcs->length : 0;

                for ($i = $rows->length - 1; $i >= 1; $i--) {
                    $r = $rows->item($i);
                    if ($r) {
                        $structureTbl->removeChild($r);
                    }
                }

                foreach ($levelMap as $gradeCode => $row) {
                    $newRow = $dataTpl->cloneNode(true);
                    $stripShading($newRow);
                    $tcs = $xpath->query('./w:tc', $newRow);
                    if (! $tcs || $tcs->length < 2) {
                        continue;
                    }

                    $values = [];
                    $values[] = (string) $gradeCode;

                    $base = $row[1] ?? '';
                    $values[] = is_numeric($base) ? number_format((float) $base, 2, '.', '') : (string) $base;

                    if ($cellCount > 3) {
                        $incrementCells = $cellCount - 3;
                        for ($i = 0; $i < $incrementCells; $i++) {
                            $lvl = $i + 2;
                            $v = $row[$lvl] ?? '';
                            $values[] = is_numeric($v) ? number_format((float) $v, 2, '.', '') : (string) $v;
                        }
                    }

                    $ceiling = ! empty($row) ? max($row) : '';
                    $values[] = is_numeric($ceiling) ? number_format((float) $ceiling, 2, '.', '') : (string) $ceiling;

                    for ($i = 0; $i < $tcs->length && $i < count($values); $i++) {
                        $tc = $tcs->item($i);
                        if ($tc instanceof \DOMElement) {
                            $setCellText($tc, (string) $values[$i]);
                        }
                    }

                    $structureTbl->appendChild($newRow);
                }
            }
        }

        $zip->addFromString('word/document.xml', $doc->saveXML());
        $zip->close();

        return $this->response->download($tmpFile, null)->setFileName('TEKHAF_SALARY_SCALE_' . date('Ymd_His') . '.docx');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function storePosition(): RedirectResponse
    {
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

        // If validation fails, redisplay the form with error messages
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
