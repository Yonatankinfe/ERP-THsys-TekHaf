<?php

declare(strict_types=1);

namespace App\Modules\Reports\Models;

use CodeIgniter\Model;
use DateTimeImmutable;
use Throwable;

/**
 * Builds the current workforce and demographic datasets for the employee report.
 */
class EmployeeReportModel extends Model
{
    protected $table = 'employees';

    /**
     * @return array<string, mixed>
     */
    public function getDashboardData(array $requestedFilters = []): array
    {
        $employeeFields = [
            'employees.id', 'employees.employee_code', 'employees.job_title',
            'users.first_name', 'users.last_name', 'employees.hire_date',
            'employees.created_at', 'employees.terminated_date', 'employees.employment_status',
            'employees.department_id', 'employees.branch_id', 'employees.grade',
            'employees.gender', 'employees.marital_status', 'employees.nationality',
            'employees.date_of_birth',
        ];
        $availableEmployeeFields = array_flip($this->db->getFieldNames('employees'));
        foreach (['terminated_reason', 'probation_end_date', 'supervisor'] as $optionalField) {
            if (isset($availableEmployeeFields[$optionalField])) {
                $employeeFields[] = 'employees.' . $optionalField;
            }
        }

        $records = $this->db->table('employees')
            ->select(implode(', ', $employeeFields))
            ->join('users', 'users.id = employees.user_id', 'left')
            ->where('employees.deleted_at', null)
            ->get()
            ->getResultArray();

        $departments = $this->lookupMap('departments', 'title');
        $branches    = $this->lookupMap('branches', 'branch_name');
        $gradeOptions = [];
        foreach ($records as $record) {
            $gradeOptions[] = trim((string) ($record['grade'] ?? '')) ?: lang('Reports.unassigned');
        }
        $gradeOptions = array_values(array_unique($gradeOptions));
        sort($gradeOptions, SORT_NATURAL | SORT_FLAG_CASE);

        $nationalityOptions = array_values(array_unique(array_filter(array_map(
            static fn (array $record): string => trim((string) ($record['nationality'] ?? '')),
            $records
        ), static fn (string $value): bool => $value !== '')));
        sort($nationalityOptions, SORT_NATURAL | SORT_FLAG_CASE);

        $filters = $this->normalizeFilters($requestedFilters, $departments, $branches, $gradeOptions, $nationalityOptions);
        $filterOptions = [
            'departments' => $this->lookupOptions($departments),
            'branches'    => $this->lookupOptions($branches),
            'grades'      => $gradeOptions,
            'maritalStatuses' => [
                ['value' => 'single', 'label' => lang('Reports.singleStatus')],
                ['value' => 'married', 'label' => lang('Reports.marriedStatus')],
                ['value' => 'divorced', 'label' => lang('Reports.divorcedStatus')],
                ['value' => 'widowed', 'label' => lang('Reports.widowedStatus')],
                ['value' => 'unknown', 'label' => lang('Reports.unknown')],
            ],
            'nationalities' => array_merge(
                [['value' => 'unassigned', 'label' => lang('Reports.unknown')]],
                array_map(static fn (string $value): array => ['value' => $value, 'label' => $value], $nationalityOptions)
            ),
            'ageBands' => array_map(static fn (string $band): array => ['value' => $band, 'label' => $band], ['<20', '20-29', '30-39', '40-49', '50-59', '60+']),
            'statuses'    => [
                ['value' => 'active', 'label' => lang('Reports.activeStatus')],
                ['value' => 'probation', 'label' => lang('Reports.probationStatus')],
                ['value' => 'suspended', 'label' => lang('Reports.suspendedStatus')],
                ['value' => 'terminated', 'label' => lang('Reports.terminatedStatus')],
            ],
            'genders'     => [
                ['value' => 'male', 'label' => lang('Reports.male')],
                ['value' => 'female', 'label' => lang('Reports.female')],
                ['value' => 'unknown', 'label' => lang('Reports.unknown')],
            ],
        ];
        $today = new DateTimeImmutable('today');
        $eventFilters = $filters;
        $eventFilters['hire_from'] = '';
        $eventFilters['hire_to'] = '';
        $eventRecords = array_values(array_filter(
            $records,
            fn (array $record): bool => $this->matchesFilters($record, $eventFilters, $departments, $branches, $today)
        ));
        $records = array_values(array_filter(
            $records,
            fn (array $record): bool => $this->matchesFilters($record, $filters, $departments, $branches, $today)
        ));

        $workforce   = [];
        $statusCounts = [
            'active'     => 0,
            'probation'  => 0,
            'suspended'  => 0,
            'terminated' => 0,
        ];

        foreach ($records as $record) {
            $status = strtolower(trim((string) ($record['employment_status'] ?? '')));
            if (array_key_exists($status, $statusCounts)) {
                $statusCounts[$status]++;
            }

            if ($this->isInWorkforceOn($record, $today)) {
                $workforce[] = $record;
            }
        }

        $departmentCounts = [];
        $branchCounts    = [];
        $gradeCounts     = [];
        $genderCounts    = [
            lang('Reports.male')    => 0,
            lang('Reports.female')  => 0,
            lang('Reports.unknown') => 0,
        ];
        $genderByDepartment = [];
        $maritalCounts      = [
            lang('Reports.singleStatus')   => 0,
            lang('Reports.marriedStatus')  => 0,
            lang('Reports.divorcedStatus') => 0,
            lang('Reports.widowedStatus')  => 0,
            lang('Reports.unknown')        => 0,
        ];
        $nationalityCounts = [];
        $ages              = [];
        $ageCounts         = [];
        $ageGender         = [];
        $activeCount       = 0;
        $probationCount    = 0;

        $ageBands = [
            '<20', '20-29', '30-39', '40-49', '50-59', '60+',
        ];
        foreach ($ageBands as $band) {
            $ageCounts[$band] = 0;
            $ageGender[$band] = ['label' => $band, 'male' => 0, 'female' => 0];
        }

        foreach ($workforce as $record) {
            $status = strtolower(trim((string) ($record['employment_status'] ?? '')));
            $activeCount    += $status === 'active' ? 1 : 0;
            $probationCount += $status === 'probation' ? 1 : 0;

            $department = $this->resolveName($record['department_id'] ?? null, $departments);
            $branch     = $this->resolveName($record['branch_id'] ?? null, $branches);
            $grade      = trim((string) ($record['grade'] ?? '')) ?: lang('Reports.unassigned');
            $genderKey  = match (strtolower(trim((string) ($record['gender'] ?? '')))) {
                'male'   => lang('Reports.male'),
                'female' => lang('Reports.female'),
                default  => lang('Reports.unknown'),
            };
            $maritalKey = match (strtolower(trim((string) ($record['marital_status'] ?? '')))) {
                'single'   => lang('Reports.singleStatus'),
                'married'  => lang('Reports.marriedStatus'),
                'divorced' => lang('Reports.divorcedStatus'),
                'widowed'  => lang('Reports.widowedStatus'),
                default    => lang('Reports.unknown'),
            };
            $nationality = trim((string) ($record['nationality'] ?? '')) ?: lang('Reports.unknown');

            $this->increment($departmentCounts, $department);
            $this->increment($branchCounts, $branch);
            $this->increment($gradeCounts, $grade);
            $genderCounts[$genderKey]++;
            $maritalCounts[$maritalKey]++;
            $this->increment($nationalityCounts, $nationality);

            if (!isset($genderByDepartment[$department])) {
                $genderByDepartment[$department] = [
                    'label'   => $department,
                    'male'    => 0,
                    'female'  => 0,
                    'unknown' => 0,
                ];
            }
            $genderColumn = match ($genderKey) {
                lang('Reports.male')   => 'male',
                lang('Reports.female') => 'female',
                default                => 'unknown',
            };
            $genderByDepartment[$department][$genderColumn]++;

            $age = $this->ageOn($record['date_of_birth'] ?? null, $today);
            if ($age !== null) {
                $ages[] = $age;
                $band = $this->ageBand($age);
                if ($band === null) {
                    continue;
                }
                $ageCounts[$band]++;

                if ($genderKey === lang('Reports.male') || $genderKey === lang('Reports.female')) {
                    $ageGender[$band][$genderColumn]++;
                }
            }
        }

        $trend = $this->buildHeadcountTrend($records, $today);
        $hiringData = $this->buildHiringAndOnboardingData($eventRecords, $records, $filters, $departments, $branches, $today);

        return [
            'headcount'          => count($workforce),
            'activeCount'        => $activeCount,
            'probationCount'     => $probationCount,
            'departmentCount'    => count(array_diff(array_keys($departmentCounts), [lang('Reports.unassigned')])),
            'branchCount'        => count(array_diff(array_keys($branchCounts), [lang('Reports.unassigned')])),
            'headcountTrend'     => $trend,
            'filters'            => $filters,
            'filterOptions'      => $filterOptions,
            'activeFilterCount'  => count(array_filter($filters, static fn ($value): bool => $value !== '')),
            'departmentData'     => $this->toChartRows($departmentCounts),
            'branchData'         => $this->toChartRows($branchCounts),
            'statusData'         => $this->toChartRows([
                lang('Reports.activeStatus')     => $statusCounts['active'],
                lang('Reports.probationStatus')  => $statusCounts['probation'],
                lang('Reports.suspendedStatus')  => $statusCounts['suspended'],
                lang('Reports.terminatedStatus') => $statusCounts['terminated'],
            ]),
            'gradeData'          => $this->toChartRows($gradeCounts),
            'genderData'         => $this->toChartRows($genderCounts),
            'genderDepartmentData' => array_values($genderByDepartment),
            'maritalData'        => $this->toChartRows($maritalCounts),
            'nationalityData'    => $this->toChartRows($nationalityCounts),
            'ageData'            => $ages,
            'ageDistributionData' => $this->toChartRows($ageCounts),
            'ageGenderData'      => array_values($ageGender),
            'hireRateMonthlyData' => $hiringData['hireRateMonthlyData'],
            'hireTerminationData' => $hiringData['hireTerminationData'],
            'hiresDepartmentBranchData' => $hiringData['hiresDepartmentBranchData'],
            'probationPipelineData' => $hiringData['probationPipelineData'],
            'probationOutcomeData' => $hiringData['probationOutcomeData'],
            'probationDaysRemainingData' => $hiringData['probationDaysRemainingData'],
        ];
    }

    /**
     * Builds hiring event charts and current probation snapshots.
     *
     * @param array<int, array<string, mixed>> $eventRecords
     * @param array<int, array<string, mixed>> $cohortRecords
     * @param array<string, string> $filters
     * @param array<int|string, string> $departments
     * @param array<int|string, string> $branches
     * @return array<string, array<int, array<string, mixed>>>
     */
    private function buildHiringAndOnboardingData(
        array $eventRecords,
        array $cohortRecords,
        array $filters,
        array $departments,
        array $branches,
        DateTimeImmutable $today
    ): array {
        $monthly = $this->buildHiringMonths($eventRecords, $filters, $today);
        $departmentBranchCounts = [];
        foreach ($eventRecords as $record) {
            $hireDate = $this->parseDate($record['hire_date'] ?? null)
                ?? $this->parseDate($record['created_at'] ?? null);
            if ($hireDate === null || $hireDate > $today || ! $this->dateIsInRange($hireDate, $filters['hire_from'], $filters['hire_to'])) {
                continue;
            }

            $department = $this->resolveName($record['department_id'] ?? null, $departments);
            $branch = $this->resolveName($record['branch_id'] ?? null, $branches);
            $departmentBranchCounts[$department][$branch] = ($departmentBranchCounts[$department][$branch] ?? 0) + 1;
        }
        ksort($departmentBranchCounts, SORT_NATURAL | SORT_FLAG_CASE);
        $hiresDepartmentBranch = [];
        foreach ($departmentBranchCounts as $department => $branchCounts) {
            $hiresDepartmentBranch[] = ['label' => (string) $department, 'branches' => $branchCounts];
        }

        $pipelineCounts = [
            lang('Reports.probationActive') => 0,
            lang('Reports.probationEndingSoon') => 0,
            lang('Reports.probationConverted') => 0,
        ];
        $outcomeCounts = [
            lang('Reports.probationPassed') => 0,
            lang('Reports.probationExtended') => 0,
            lang('Reports.probationFailed') => 0,
        ];
        $daysByDepartment = [];

        foreach ($cohortRecords as $record) {
            $status = strtolower(trim((string) ($record['employment_status'] ?? '')));
            $hireDate = $this->parseDate($record['hire_date'] ?? null)
                ?? $this->parseDate($record['created_at'] ?? null);
            $probationEnd = $this->parseDate($record['probation_end_date'] ?? null);
            $terminationDate = $this->parseDate($record['terminated_date'] ?? null);

            if ($status === 'probation' && $this->isInWorkforceOn($record, $today)) {
                if ($probationEnd !== null && $probationEnd >= $today && $probationEnd <= $today->modify('+30 days')) {
                    $pipelineCounts[lang('Reports.probationEndingSoon')]++;
                } else {
                    $pipelineCounts[lang('Reports.probationActive')]++;
                }

                $standardProbationDays = trim((string) ($record['supervisor'] ?? '')) === 'Yes' ? 125 : 90;
                if ($probationEnd !== null && $hireDate !== null && $probationEnd > $today && $hireDate <= $today->modify('-' . $standardProbationDays . ' days')) {
                    $outcomeCounts[lang('Reports.probationExtended')]++;
                }

                if ($probationEnd !== null) {
                    $department = $this->resolveName($record['department_id'] ?? null, $departments);
                    $remainingDays = (int) $today->diff($probationEnd)->format('%r%a');
                    $daysByDepartment[$department]['days'][] = max(0, $remainingDays);
                }
            }

            if ($status === 'active' && $probationEnd !== null && $probationEnd <= $today) {
                $pipelineCounts[lang('Reports.probationConverted')]++;
                $outcomeCounts[lang('Reports.probationPassed')]++;
            }

            $terminationReason = mb_strtolower(trim((string) ($record['terminated_reason'] ?? '')));
            if ($status === 'terminated'
                && $terminationDate !== null
                && $probationEnd !== null
                && $terminationDate <= $probationEnd
                && preg_match('/probation|fail|unsuccessful/', $terminationReason) === 1) {
                $outcomeCounts[lang('Reports.probationFailed')]++;
            }
        }

        $probationDays = [];
        foreach ($daysByDepartment as $department => $values) {
            $days = $values['days'] ?? [];
            if ($days === []) {
                continue;
            }
            $probationDays[] = [
                'label' => (string) $department,
                'averageDays' => round(array_sum($days) / count($days), 1),
                'employees' => count($days),
            ];
        }
        usort($probationDays, static fn (array $left, array $right): int => ($right['averageDays'] <=> $left['averageDays']));

        return [
            'hireRateMonthlyData' => array_map(static fn (array $row): array => ['label' => $row['label'], 'count' => $row['hires']], $monthly),
            'hireTerminationData' => $monthly,
            'hiresDepartmentBranchData' => $hiresDepartmentBranch,
            'probationPipelineData' => $this->toChartRows($pipelineCounts),
            'probationOutcomeData' => $this->toChartRows($outcomeCounts),
            'probationDaysRemainingData' => $probationDays,
        ];
    }

    /**
     * @param array<int, array<string, mixed>> $records
     * @param array<string, string> $filters
     * @return array<int, array{label: string, hires: int, terminations: int, net: int}>
     */
    private function buildHiringMonths(array $records, array $filters, DateTimeImmutable $today): array
    {
        $from = $filters['hire_from'] !== '' ? $this->parseDate($filters['hire_from']) : null;
        $to = $filters['hire_to'] !== '' ? $this->parseDate($filters['hire_to']) : $today;
        if ($from === null) {
            $dates = [];
            foreach ($records as $record) {
                $dates[] = $this->parseDate($record['hire_date'] ?? null)
                    ?? $this->parseDate($record['created_at'] ?? null);
                $dates[] = $this->parseDate($record['terminated_date'] ?? null);
            }
            $dates = array_values(array_filter($dates));
            $from = $dates === [] ? $today->modify('-11 months') : min($dates);
        }
        if ($to === null) {
            $to = $today;
        }
        if ($from > $to) {
            if ($filters['hire_from'] === '') {
                $from = $to;
            } else {
                [$from, $to] = [$to, $from];
            }
        }

        $cursor = $from->modify('first day of this month');
        $lastMonth = $to->modify('first day of this month');
        $months = [];
        while ($cursor <= $lastMonth && count($months) < 600) {
            $key = $cursor->format('Y-m');
            $months[$key] = ['label' => $cursor->format('M Y'), 'hires' => 0, 'terminations' => 0, 'net' => 0];
            $cursor = $cursor->modify('+1 month');
        }

        foreach ($records as $record) {
            $hireDate = $this->parseDate($record['hire_date'] ?? null)
                ?? $this->parseDate($record['created_at'] ?? null);
            if ($hireDate !== null && $this->dateIsInRange($hireDate, $filters['hire_from'], $filters['hire_to'])) {
                $key = $hireDate->format('Y-m');
                if (isset($months[$key])) {
                    $months[$key]['hires']++;
                }
            }

            $terminationDate = $this->parseDate($record['terminated_date'] ?? null);
            if ($terminationDate !== null && $this->dateIsInRange($terminationDate, $filters['hire_from'], $filters['hire_to'])) {
                $key = $terminationDate->format('Y-m');
                if (isset($months[$key])) {
                    $months[$key]['terminations']++;
                }
            }
        }

        foreach ($months as &$month) {
            $month['net'] = $month['hires'] - $month['terminations'];
        }
        unset($month);

        return array_values($months);
    }

    private function dateIsInRange(DateTimeImmutable $date, string $from, string $to): bool
    {
        $formatted = $date->format('Y-m-d');
        return ($from === '' || $formatted >= $from) && ($to === '' || $formatted <= $to);
    }

    /**
     * @param array<int|string, string> $departments
     * @param array<int|string, string> $branches
     * @param array<int, string> $grades
     * @return array<string, string>
     */
    private function normalizeFilters(array $requested, array $departments, array $branches, array $grades, array $nationalities): array
    {
        $departmentId = $this->filterText($requested['department_id'] ?? '');
        if ($departmentId !== '' && $departmentId !== 'unassigned' && ! array_key_exists($departmentId, $departments)) {
            $departmentId = '';
        }

        $branchId = $this->filterText($requested['branch_id'] ?? '');
        if ($branchId !== '' && $branchId !== 'unassigned' && ! array_key_exists($branchId, $branches)) {
            $branchId = '';
        }

        $status = strtolower($this->filterText($requested['status'] ?? ''));
        if (! in_array($status, ['active', 'probation', 'suspended', 'terminated'], true)) {
            $status = '';
        }

        $gender = strtolower($this->filterText($requested['gender'] ?? ''));
        if (! in_array($gender, ['male', 'female', 'unknown'], true)) {
            $gender = '';
        }

        $grade = $this->filterText($requested['grade'] ?? '');
        if ($grade !== '' && ! in_array($grade, $grades, true)) {
            $grade = '';
        }

        $maritalStatus = strtolower($this->filterText($requested['marital_status'] ?? ''));
        if (! in_array($maritalStatus, ['single', 'married', 'divorced', 'widowed', 'unknown'], true)) {
            $maritalStatus = '';
        }

        $nationality = $this->filterText($requested['nationality'] ?? '');
        if ($nationality !== 'unassigned' && $nationality !== '' && ! in_array($nationality, $nationalities, true)) {
            $nationality = '';
        }

        $ageBand = $this->filterText($requested['age_band'] ?? '');
        if (! in_array($ageBand, ['<20', '20-29', '30-39', '40-49', '50-59', '60+'], true)) {
            $ageBand = '';
        }

        $hireFrom = $this->normalizeDate($requested['hire_from'] ?? null);
        $hireTo   = $this->normalizeDate($requested['hire_to'] ?? null);
        if ($hireFrom !== '' && $hireTo !== '' && $hireFrom > $hireTo) {
            [$hireFrom, $hireTo] = [$hireTo, $hireFrom];
        }

        return [
            'search'        => mb_substr($this->filterText($requested['search'] ?? ''), 0, 100),
            'department_id' => $departmentId,
            'branch_id'     => $branchId,
            'status'        => $status,
            'gender'        => $gender,
            'grade'         => $grade,
            'marital_status' => $maritalStatus,
            'nationality'   => $nationality,
            'age_band'      => $ageBand,
            'hire_from'     => $hireFrom,
            'hire_to'       => $hireTo,
        ];
    }

    /**
     * @param array<string, string> $filters
     * @param array<int|string, string> $departments
     * @param array<int|string, string> $branches
     */
    private function matchesFilters(array $record, array $filters, array $departments, array $branches, DateTimeImmutable $today): bool
    {
        if ($filters['department_id'] !== '') {
            if ($filters['department_id'] === 'unassigned') {
                if ($this->resolveName($record['department_id'] ?? null, $departments) !== lang('Reports.unassigned')) {
                    return false;
                }
            } elseif ((string) ($record['department_id'] ?? '') !== $filters['department_id']) {
                return false;
            }
        }

        if ($filters['branch_id'] !== '') {
            if ($filters['branch_id'] === 'unassigned') {
                if ($this->resolveName($record['branch_id'] ?? null, $branches) !== lang('Reports.unassigned')) {
                    return false;
                }
            } elseif ((string) ($record['branch_id'] ?? '') !== $filters['branch_id']) {
                return false;
            }
        }

        if ($filters['status'] !== '' && strtolower(trim((string) ($record['employment_status'] ?? ''))) !== $filters['status']) {
            return false;
        }

        if ($filters['gender'] !== '' && $this->genderValue($record['gender'] ?? null) !== $filters['gender']) {
            return false;
        }

        $maritalStatus = match (strtolower(trim((string) ($record['marital_status'] ?? '')))) {
            'single', 'married', 'divorced', 'widowed' => strtolower(trim((string) $record['marital_status'])),
            default => 'unknown',
        };
        if ($filters['marital_status'] !== '' && $maritalStatus !== $filters['marital_status']) {
            return false;
        }

        $nationality = trim((string) ($record['nationality'] ?? ''));
        if ($filters['nationality'] !== '' && ($nationality === '' ? 'unassigned' : $nationality) !== $filters['nationality']) {
            return false;
        }

        if ($filters['age_band'] !== '') {
            $age = $this->ageOn($record['date_of_birth'] ?? null, $today);
            if ($this->ageBand($age) !== $filters['age_band']) {
                return false;
            }
        }

        $grade = trim((string) ($record['grade'] ?? '')) ?: lang('Reports.unassigned');
        if ($filters['grade'] !== '' && $grade !== $filters['grade']) {
            return false;
        }

        if ($filters['search'] !== '') {
            $searchable = mb_strtolower(implode(' ', [
                (string) ($record['employee_code'] ?? ''),
                (string) ($record['first_name'] ?? ''),
                (string) ($record['last_name'] ?? ''),
                (string) ($record['job_title'] ?? ''),
                $this->resolveName($record['department_id'] ?? null, $departments),
                $this->resolveName($record['branch_id'] ?? null, $branches),
            ]));
            if (! str_contains($searchable, mb_strtolower($filters['search']))) {
                return false;
            }
        }

        $hireDate = $this->parseDate($record['hire_date'] ?? null)
            ?? $this->parseDate($record['created_at'] ?? null);
        if ($filters['hire_from'] !== '' && ($hireDate === null || $hireDate->format('Y-m-d') < $filters['hire_from'])) {
            return false;
        }
        if ($filters['hire_to'] !== '' && ($hireDate === null || $hireDate->format('Y-m-d') > $filters['hire_to'])) {
            return false;
        }

        return true;
    }

    /**
     * @param array<int|string, string> $lookup
     * @return array<int, array{id: int|string, label: string}>
     */
    private function lookupOptions(array $lookup): array
    {
        $options = [];
        foreach ($lookup as $id => $label) {
            $options[] = ['id' => $id, 'label' => $label];
        }
        $options[] = ['id' => 'unassigned', 'label' => lang('Reports.unassigned')];

        return $options;
    }

    private function genderValue(mixed $gender): string
    {
        $gender = strtolower(trim((string) ($gender ?? '')));

        return in_array($gender, ['male', 'female'], true) ? $gender : 'unknown';
    }

    private function normalizeDate(mixed $value): string
    {
        $value = $this->filterText($value);
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return '';
        }

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

        return $date !== false && $date->format('Y-m-d') === $value ? $value : '';
    }

    private function filterText(mixed $value): string
    {
        return is_scalar($value) ? trim((string) $value) : '';
    }

    /**
     * @return array<int|string, string>
     */
    private function lookupMap(string $table, string $labelColumn): array
    {
        $rows = $this->db->table($table)
            ->select('id, ' . $labelColumn)
            ->where('deleted_at', null)
            ->get()
            ->getResultArray();

        $map = [];
        foreach ($rows as $row) {
            $map[$row['id']] = trim((string) ($row[$labelColumn] ?? '')) ?: lang('Reports.unassigned');
        }

        return $map;
    }

    /**
     * @param array<string, mixed> $record
     */
    private function isInWorkforceOn(array $record, DateTimeImmutable $asOf): bool
    {
        $status = strtolower(trim((string) ($record['employment_status'] ?? '')));
        $terminationDate = $this->parseDate($record['terminated_date'] ?? null);

        if ($terminationDate !== null && $terminationDate <= $asOf) {
            return false;
        }

        if ($status === 'terminated' && $terminationDate === null) {
            return false;
        }

        if (!in_array($status, ['active', 'probation', 'suspended'], true)
            && !($status === 'terminated' && $terminationDate !== null && $terminationDate > $asOf)) {
            return false;
        }

        $hireDate = $this->parseDate($record['hire_date'] ?? null)
            ?? $this->parseDate($record['created_at'] ?? null);

        return $hireDate === null || $hireDate <= $asOf;
    }

    /**
     * @param array<int, array<string, mixed>> $records
     * @return array<int, array{label: string, count: int}>
     */
    private function buildHeadcountTrend(array $records, DateTimeImmutable $today): array
    {
        $currentMonth = $today->modify('first day of this month');
        $trend        = [];

        for ($offset = 11; $offset >= 0; $offset--) {
            $monthStart = $currentMonth->modify('-' . $offset . ' months');
            $monthEnd   = $monthStart->modify('last day of this month');
            $asOf       = $monthStart->format('Y-m') === $today->format('Y-m') ? $today : $monthEnd;
            $count      = 0;

            foreach ($records as $record) {
                if ($this->isInWorkforceOn($record, $asOf)) {
                    $count++;
                }
            }

            $trend[] = ['label' => $monthStart->format('M Y'), 'count' => $count];
        }

        return $trend;
    }

    private function ageOn(mixed $dateOfBirth, DateTimeImmutable $asOf): ?int
    {
        $birthDate = $this->parseDate($dateOfBirth);
        if ($birthDate === null || $birthDate > $asOf) {
            return null;
        }

        return $birthDate->diff($asOf)->y;
    }

    private function ageBand(?int $age): ?string
    {
        if ($age === null) {
            return null;
        }

        return match (true) {
            $age < 20 => '<20',
            $age < 30 => '20-29',
            $age < 40 => '30-39',
            $age < 50 => '40-49',
            $age < 60 => '50-59',
            default => '60+',
        };
    }

    private function parseDate(mixed $value): ?DateTimeImmutable
    {
        $value = trim((string) ($value ?? ''));
        if ($value === '' || $value === '0000-00-00') {
            return null;
        }

        try {
            return new DateTimeImmutable(substr($value, 0, 10));
        } catch (Throwable) {
            return null;
        }
    }

    /** @param array<string, int> $counts */
    private function increment(array &$counts, string $label): void
    {
        $counts[$label] = ($counts[$label] ?? 0) + 1;
    }

    /**
     * @param array<int|string, int> $counts
     * @return array<int, array{label: string, count: int}>
     */
    private function toChartRows(array $counts): array
    {
        arsort($counts);
        $rows = [];
        foreach ($counts as $label => $count) {
            $rows[] = ['label' => (string) $label, 'count' => (int) $count];
        }

        return $rows;
    }

    /** @param array<int|string, string> $lookup */
    private function resolveName(mixed $id, array $lookup): string
    {
        if ($id === null || $id === '' || (int) $id === 0) {
            return lang('Reports.unassigned');
        }

        return $lookup[$id] ?? lang('Reports.unassigned');
    }
}
