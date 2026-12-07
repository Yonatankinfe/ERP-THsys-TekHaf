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
        $records = $this->db->table('employees')
            ->select('id, employee_code, job_title, hire_date, created_at, terminated_date, employment_status, department_id, branch_id, grade, gender, marital_status, nationality, date_of_birth')
            ->where('deleted_at', null)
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

        $filters = $this->normalizeFilters($requestedFilters, $departments, $branches, $gradeOptions);
        $filterOptions = [
            'departments' => $this->lookupOptions($departments),
            'branches'    => $this->lookupOptions($branches),
            'grades'      => $gradeOptions,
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
        $records = array_values(array_filter(
            $records,
            fn (array $record): bool => $this->matchesFilters($record, $filters, $departments, $branches)
        ));

        $today       = new DateTimeImmutable('today');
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
                $band = match (true) {
                    $age < 20  => '<20',
                    $age < 30  => '20-29',
                    $age < 40  => '30-39',
                    $age < 50  => '40-49',
                    $age < 60  => '50-59',
                    default    => '60+',
                };
                $ageCounts[$band]++;

                if ($genderKey === lang('Reports.male') || $genderKey === lang('Reports.female')) {
                    $ageGender[$band][$genderColumn]++;
                }
            }
        }

        $trend = $this->buildHeadcountTrend($records, $today);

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
        ];
    }

    /**
     * @param array<int|string, string> $departments
     * @param array<int|string, string> $branches
     * @param array<int, string> $grades
     * @return array<string, string>
     */
    private function normalizeFilters(array $requested, array $departments, array $branches, array $grades): array
    {
        $departmentId = trim((string) ($requested['department_id'] ?? ''));
        if ($departmentId !== '' && $departmentId !== 'unassigned' && ! array_key_exists($departmentId, $departments)) {
            $departmentId = '';
        }

        $branchId = trim((string) ($requested['branch_id'] ?? ''));
        if ($branchId !== '' && $branchId !== 'unassigned' && ! array_key_exists($branchId, $branches)) {
            $branchId = '';
        }

        $status = strtolower(trim((string) ($requested['status'] ?? '')));
        if (! in_array($status, ['active', 'probation', 'suspended', 'terminated'], true)) {
            $status = '';
        }

        $gender = strtolower(trim((string) ($requested['gender'] ?? '')));
        if (! in_array($gender, ['male', 'female', 'unknown'], true)) {
            $gender = '';
        }

        $grade = trim((string) ($requested['grade'] ?? ''));
        if ($grade !== '' && ! in_array($grade, $grades, true)) {
            $grade = '';
        }

        $hireFrom = $this->normalizeDate($requested['hire_from'] ?? null);
        $hireTo   = $this->normalizeDate($requested['hire_to'] ?? null);
        if ($hireFrom !== '' && $hireTo !== '' && $hireFrom > $hireTo) {
            [$hireFrom, $hireTo] = [$hireTo, $hireFrom];
        }

        return [
            'search'        => mb_substr(trim((string) ($requested['search'] ?? '')), 0, 100),
            'department_id' => $departmentId,
            'branch_id'     => $branchId,
            'status'        => $status,
            'gender'        => $gender,
            'grade'         => $grade,
            'hire_from'     => $hireFrom,
            'hire_to'       => $hireTo,
        ];
    }

    /**
     * @param array<string, string> $filters
     * @param array<int|string, string> $departments
     * @param array<int|string, string> $branches
     */
    private function matchesFilters(array $record, array $filters, array $departments, array $branches): bool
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

        $grade = trim((string) ($record['grade'] ?? '')) ?: lang('Reports.unassigned');
        if ($filters['grade'] !== '' && $grade !== $filters['grade']) {
            return false;
        }

        if ($filters['search'] !== '') {
            $searchable = mb_strtolower(implode(' ', [
                (string) ($record['employee_code'] ?? ''),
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
        $value = trim((string) ($value ?? ''));
        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return '';
        }

        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value);

        return $date !== false && $date->format('Y-m-d') === $value ? $value : '';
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
