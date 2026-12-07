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
    public function getDashboardData(): array
    {
        $records = $this->db->table('employees')
            ->select('id, hire_date, created_at, terminated_date, employment_status, department_id, branch_id, grade, gender, marital_status, nationality, date_of_birth')
            ->where('deleted_at', null)
            ->get()
            ->getResultArray();

        $departments = $this->lookupMap('departments', 'title');
        $branches    = $this->lookupMap('branches', 'branch_name');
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
        $ageGender         = [];
        $activeCount       = 0;
        $probationCount    = 0;

        $ageBands = [
            '<20', '20-29', '30-39', '40-49', '50-59', '60+',
        ];
        foreach ($ageBands as $band) {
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
            'ageGenderData'      => array_values($ageGender),
        ];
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
