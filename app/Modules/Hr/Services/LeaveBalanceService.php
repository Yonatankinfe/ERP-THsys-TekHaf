<?php

declare(strict_types=1);

namespace App\Modules\Hr\Services;

use App\Modules\Company\Models\LeaveTypeModel;
use App\Modules\Hr\Constants\LeaveConstants;
use App\Modules\Hr\Models\EmployeesModel;
use App\Modules\Hr\Models\LeaveBalanceModel;
use App\Modules\Hr\Models\LeaveBalanceYearlyModel;
use RuntimeException;
use Throwable;

/**
 * Handles leave balance transactions, renewal workflows and eligibility summaries.
 */
class LeaveBalanceService
{
    public function __construct(
        private LeaveBalanceModel $leaveBalanceModel,
        private LeaveBalanceYearlyModel $leaveBalanceYearlyModel,
        private LeaveTypeModel $leaveTypeModel,
        private EmployeesModel $employeesModel
    ) {
    }

    /**
     * Add an employee's opening annual leave balance with its yearly breakdown.
     *
     * @return array{success: bool, message: string}
     */
    public function addOpeningBalance(object $employee, array $postData, int $userId): array
    {
        $dataDate = $postData['data_date'] ?? null;
        if ($dataDate && ! preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $dataDate)) {
            return ['success' => false, 'message' => lang('Hr.invalidDateFormat')];
        }

        $annualLeaveType = $this->leaveTypeModel->getAnnualLeaveType();
        if ($annualLeaveType === null) {
            return ['success' => false, 'message' => 'Annual leave type is not configured.'];
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $balanceData = [
                'hash_id' => bin2hex(random_bytes(9)),
                'employee_id' => (int) $employee->id,
                'leave_type_id' => (int) $annualLeaveType->id,
                'current_balance' => (float) ($postData['amount'] ?? 0),
                'data' => $dataDate,
                'note' => $postData['reason'] ?? null,
                'status' => LeaveConstants::BALANCE_STATUS_ACTIVE,
            ];

            if ($db->fieldExists('created_by', 'leave_balances')) {
                $balanceData['created_by'] = $userId;
            }

            if (! $this->leaveBalanceModel->insert($balanceData)) {
                $errorMessage = implode(', ', $this->leaveBalanceModel->errors());
                throw new RuntimeException($errorMessage ?: 'Database error while adding the leave balance.');
            }

            $balanceId = (int) $this->leaveBalanceModel->getInsertID();
            $this->saveYearlyBreakdown($balanceId, $postData);

            if ($db->transStatus() === false) {
                throw new RuntimeException(lang('Hr.somethingWentWrong'));
            }

            $db->transCommit();
            return [
                'success' => true,
                'message' => lang('Hr.balanceAddedSuccessfully')
                    ?? 'Leave balance and yearly breakdown saved successfully.',
            ];
        } catch (Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Error adding opening leave balance: ' . $exception->getMessage());

            return [
                'success' => false,
                'message' => lang('Hr.addBalanceFailed') . ': ' . $exception->getMessage(),
            ];
        }
    }

    /**
     * Update a balance and replace its yearly breakdown atomically.
     *
     * @return array{success: bool, message: string}
     */
    public function updateBalance(object $leaveBalance, array $postData, int $userId): array
    {
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $balanceData = [
                'current_balance' => (float) ($postData['currentBalance'] ?? $leaveBalance->current_balance),
                'note' => trim((string) ($postData['updateNote'] ?? '')),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            if ($db->fieldExists('updated_by', 'leave_balances')) {
                $balanceData['updated_by'] = $userId;
            }

            if (! $this->leaveBalanceModel->update((int) $leaveBalance->id, $balanceData)) {
                throw new RuntimeException(lang('Hr.updateFailed') ?? 'Failed to update balance.');
            }

            $this->leaveBalanceYearlyModel
                ->where('leave_balance_id', (int) $leaveBalance->id)
                ->delete();
            $this->saveYearlyBreakdown((int) $leaveBalance->id, $postData, 2100);

            if ($db->transStatus() === false) {
                throw new RuntimeException(lang('Hr.somethingWentWrong'));
            }

            $db->transCommit();
            return [
                'success' => true,
                'message' => lang('Hr.balanceUpdatedSuccessfully')
                    ?? 'Leave balance and yearly breakdown updated successfully.',
            ];
        } catch (Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Error updating leave balance: ' . $exception->getMessage());

            return [
                'success' => false,
                'message' => lang('Hr.updateFailed') . ': ' . $exception->getMessage(),
            ];
        }
    }

    /**
     * Build leave balance dashboard data and its renewal eligibility summaries.
     */
    public function getBalanceDashboardData(array $users): array
    {
        $pendingBalances = $this->leaveBalanceModel
            ->where('status', LeaveConstants::STATUS_PENDING)
            ->findAll();
        $employees = $this->employeesModel->findAll();
        $userMap = [];

        foreach ($users as $user) {
            $userMap[$user->id] = $user;
        }

        $employeeMap = [];
        $employeeNames = [];
        foreach ($employees as $employee) {
            $name = 'N/A';
            if (isset($userMap[$employee->user_id])) {
                $user = $userMap[$employee->user_id];
                $name = trim(($user->first_name ?? '') . ' ' . ($user->last_name ?? ''));
            } elseif (! empty($employee->fullname)) {
                $name = $employee->fullname;
            } elseif (! empty($employee->name)) {
                $name = $employee->name;
            }

            $employeeNames[$employee->id] = $name;
            $employeeMap[$employee->id] = $employee;
        }

        $leaveTypes = $this->leaveTypeModel->findAll();
        $leaveTypesById = [];
        foreach ($leaveTypes as $leaveType) {
            $leaveTypesById[$leaveType->id] = $leaveType;
        }

        $rejectedCount = $this->leaveBalanceModel
            ->where('status', LeaveConstants::STATUS_REJECTED)
            ->countAllResults();
        $latestBalances = $this->leaveBalanceModel->getLatestBalancesPerEmployee();
        $eligible = $this->getEligibleForRenewal($latestBalances, $leaveTypesById, $employeeNames, $employeeMap);
        $notRequested = $this->getNotRequestedCarryForward(
            $latestBalances,
            $pendingBalances,
            $leaveTypesById,
            $employeeNames,
            $employeeMap
        );

        return [
            'countActiveEmployee' => $this->employeesModel->countActiveEmployee(),
            'leaveBalance' => $pendingBalances,
            'eligible' => $eligible,
            'notRequested' => $notRequested,
            'empMap' => $employeeNames,
            'pendingCount' => count($pendingBalances),
            'rejectedCount' => $rejectedCount,
            'eligibleCount' => count($eligible),
            'notRequestedCount' => count($notRequested),
        ];
    }

    /**
     * Approve a pending balance renewal.
     */
    public function approveRenewal(object $leaveBalance): bool
    {
        if (($leaveBalance->status ?? null) !== LeaveConstants::STATUS_PENDING) {
            return false;
        }

        return (bool) $this->leaveBalanceModel->update((int) $leaveBalance->id, [
            'status' => LeaveConstants::STATUS_APPROVED,
            'updated_at' => date('Y-m-d'),
        ]);
    }

    /**
     * Submit a balance for renewal review.
     */
    public function submitBalanceRenewal(string $hashId): bool
    {
        return $this->leaveBalanceModel->updateBalanceStatus($hashId, LeaveConstants::STATUS_PENDING);
    }

    /**
     * Reject a pending balance renewal and append its zero-balance snapshot.
     */
    public function rejectRenewal(object $leaveBalance): bool
    {
        if (($leaveBalance->status ?? null) !== LeaveConstants::STATUS_PENDING) {
            return false;
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            if (! $this->leaveBalanceModel->update((int) $leaveBalance->id, [
                'status' => LeaveConstants::STATUS_REJECTED,
            ])) {
                throw new RuntimeException('Failed to reject the renewal request.');
            }

            if (! $this->leaveBalanceModel->insertNewBalance(
                (int) $leaveBalance->employee_id,
                (int) $leaveBalance->leave_type_id,
                0,
                date('Y-m-d')
            )) {
                throw new RuntimeException('Failed to save the replacement balance record.');
            }

            if ($db->transStatus() === false) {
                throw new RuntimeException('The renewal rejection transaction failed.');
            }

            $db->transCommit();
            return true;
        } catch (Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Error rejecting renewal: ' . $exception->getMessage());
            return false;
        }
    }

    /**
     * Insert a batch of approved renewal balances.
     *
     * @return array{success: bool, message: string}
     */
    public function processBulkRenewal(array $rows): array
    {
        $inserted = 0;
        $errors = [];
        $now = date('Y-m-d H:i:s');

        foreach ($rows as $row) {
            $employeeId = (int) ($row['employee_id'] ?? 0);
            $leaveTypeId = (int) ($row['leave_type_id'] ?? 0);
            $currentBalance = (float) ($row['current_balance'] ?? 0);

            if ($employeeId <= 0 || $leaveTypeId <= 0 || $currentBalance < 0) {
                $errors[] = "Invalid data for employee ID {$employeeId}";
                continue;
            }

            $insertedRecord = $this->leaveBalanceModel->insert([
                'hash_id' => bin2hex(random_bytes(8)),
                'employee_id' => $employeeId,
                'leave_type_id' => $leaveTypeId,
                'current_balance' => $currentBalance,
                'status' => LeaveConstants::STATUS_APPROVED,
                'data' => $now,
                'note' => 'Bulk Renewal',
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            if ($insertedRecord) {
                $inserted++;
            } else {
                $errors[] = implode(', ', $this->leaveBalanceModel->errors());
            }
        }

        if ($inserted > 0) {
            return [
                'success' => true,
                'message' => "Successfully inserted {$inserted} renewal requests.",
            ];
        }

        return [
            'success' => false,
            'message' => 'No records inserted. ' . implode('; ', $errors),
        ];
    }

    private function saveYearlyBreakdown(int $balanceId, array $postData, ?int $maximumYear = null): void
    {
        $years = $postData['breakdown_year'] ?? [];
        $amounts = $postData['breakdown_amount'] ?? [];

        if (! is_array($years) || ! is_array($amounts)) {
            return;
        }

        foreach ($years as $index => $year) {
            $year = (int) ($year ?? 0);
            $amount = (float) ($amounts[$index] ?? 0);

            if ($year >= 2000 && ($maximumYear === null || $year <= $maximumYear) && $amount >= 0) {
                $this->leaveBalanceYearlyModel->createYearlyBalance($balanceId, $year, $amount);
            }
        }
    }

    /**
     * Calculate which employees qualify for a balance renewal.
     */
    private function getEligibleForRenewal(
        array $latestBalances,
        array $leaveTypesById,
        array $employeeNames,
        array $employeesById
    ): array {
        $eligible = [];

        foreach ($latestBalances as $balance) {
            $firstEntry = $this->leaveBalanceModel->getFirstEntryForEmployee((int) $balance->employee_id);
            if ($firstEntry === null) {
                continue;
            }

            $employee = $employeesById[$balance->employee_id] ?? null;
            if ($employee === null || $employee->employment_status === LeaveConstants::EMPLOYMENT_STATUS_TERMINATED) {
                continue;
            }

            $leaveType = $leaveTypesById[$balance->leave_type_id] ?? null;
            if ($leaveType === null || (float) ($leaveType->incremental_gap ?? 0) <= 0) {
                continue;
            }

            $firstDate = $this->firstValidDate([
                $firstEntry->data ?? null,
                $employee->hire_date ?? null,
                $firstEntry->created_at ?? null,
            ]);
            if ($firstDate === null) {
                continue;
            }

            $firstDateTimestamp = strtotime($firstDate);
            $yearsWorked = max(0, (time() - $firstDateTimestamp) / (365.25 * 24 * 3600));
            $gap = (float) $leaveType->incremental_gap;
            $quantity = (float) $leaveType->quantity;
            $renewalAmount = $yearsWorked < $gap ? $quantity : $quantity + floor($yearsWorked / $gap);
            $employeeHireDate = $employee->hire_date ?? null;

            $eligible[] = (object) [
                'lb' => $balance,
                'employee_name' => $employeeNames[$balance->employee_id] ?? 'N/A',
                'hired_date' => $employeeHireDate ?: $firstDate,
                'renewal_amount' => $renewalAmount + (float) $balance->current_balance,
            ];
        }

        return $eligible;
    }

    /**
     * Find employees with expired carry-forward balances who have not requested renewal.
     */
    private function getNotRequestedCarryForward(
        array $latestBalances,
        array $pendingBalances,
        array $leaveTypesById,
        array $employeeNames,
        array $employeesById
    ): array {
        $annualLeaveType = null;
        foreach ($leaveTypesById as $leaveType) {
            if (strcasecmp((string) $leaveType->name, LeaveConstants::TYPE_NAME_ANNUAL) === 0) {
                $annualLeaveType = $leaveType;
                break;
            }
        }

        if ($annualLeaveType === null) {
            return [];
        }

        $expiryMonths = (int) ($annualLeaveType->carry_forward_expiry_months ?? 0);
        $renewalMonth = (int) ($annualLeaveType->renewed_date ?? 0);
        if ($expiryMonths <= 0 || $renewalMonth <= 0 || (int) date('n') !== $renewalMonth) {
            return [];
        }

        $notRequested = [];
        foreach ($latestBalances as $balance) {
            if ((int) $balance->leave_type_id !== (int) $annualLeaveType->id) {
                continue;
            }

            if (in_array(
                $balance->status ?? null,
                [LeaveConstants::STATUS_PENDING, LeaveConstants::STATUS_APPROVED],
                true
            )) {
                continue;
            }

            if (! is_numeric($balance->current_balance) || (float) $balance->current_balance <= 0) {
                continue;
            }

            $employeeBalances = $this->leaveBalanceModel
                ->where('employee_id', $balance->employee_id)
                ->where('leave_type_id', $annualLeaveType->id)
                ->orderBy('data', 'ASC')
                ->findAll();

            if ($employeeBalances === []) {
                continue;
            }

            $employee = $employeesById[$balance->employee_id] ?? null;
            $earliestBalanceDate = $this->firstValidDate([
                $employeeBalances[0]->data ?? null,
                $employee->hire_date ?? null,
                $employeeBalances[0]->created_at ?? null,
            ]);
            if ($earliestBalanceDate === null) {
                continue;
            }

            $earliestBalanceTimestamp = strtotime($earliestBalanceDate);
            $monthsEmployed = (time() - $earliestBalanceTimestamp) / (30.44 * 24 * 60 * 60);
            $divisionResult = $monthsEmployed / $expiryMonths;
            $fractional = $divisionResult - floor($divisionResult);
            $isDecimalResult = $fractional > 0 && $fractional < 0.8;
            $hasPendingRequest = false;

            foreach ($pendingBalances as $pendingBalance) {
                if (
                    (int) $pendingBalance->employee_id === (int) $balance->employee_id
                    && (int) $pendingBalance->leave_type_id === (int) $annualLeaveType->id
                ) {
                    $hasPendingRequest = true;
                    break;
                }
            }

            if ($monthsEmployed >= $expiryMonths && ! $isDecimalResult && ! $hasPendingRequest) {
                $employeeHireDate = $employee->hire_date ?? null;
                $notRequested[] = (object) [
                    'lb' => $balance,
                    'employee_name' => $employeeNames[$balance->employee_id] ?? 'N/A',
                    'hired_date' => $employeeHireDate ?: date('Y-m-d', $earliestBalanceTimestamp),
                    'leave_amount' => (float) $balance->current_balance,
                ];
            }
        }

        return $notRequested;
    }

    /** Return the first parseable date from stored balance and employee date values. */
    private function firstValidDate(array $dates): ?string
    {
        foreach ($dates as $date) {
            if (! is_string($date) && ! is_numeric($date)) {
                continue;
            }

            $date = trim((string) $date);
            if ($date === '') {
                continue;
            }

            $timestamp = strtotime($date);
            if ($timestamp !== false) {
                return date('Y-m-d', $timestamp);
            }
        }

        return null;
    }
}
