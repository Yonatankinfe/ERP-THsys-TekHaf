<?php

declare(strict_types=1);

namespace App\Modules\Hr\Services;

use App\Modules\Company\Models\LeaveTypeModel;
use App\Modules\Documents\Models\DocumentsModel;
use App\Modules\Hr\Constants\LeaveConstants;
use App\Modules\Hr\Models\LeaveActivitiesModel;
use App\Modules\Hr\Models\LeaveBalanceModel;
use App\Modules\Hr\Models\LeaveBalanceYearlyModel;
use App\Modules\Hr\Models\LeavesModel;
use Bonfire\Users\Models\UserModel;
use RuntimeException;
use Throwable;

/**
 * Coordinates leave workflow transitions and related balance updates.
 *
 * This service has no HTTP dependencies. Controllers supply the leave record
 * and actor ID, then translate the result into an HTTP response.
 */
class LeaveService
{
    public function __construct(
        private LeavesModel $leavesModel,
        private LeaveBalanceModel $leaveBalanceModel,
        private LeaveBalanceYearlyModel $leaveBalanceYearlyModel,
        private LeaveTypeModel $leaveTypeModel,
        private DocumentsModel $documentsModel,
        private LeaveActivitiesModel $leaveActivitiesModel,
        private UserModel $userModel
    ) {
    }

    /**
     * Submit a draft leave request for approval.
     */
    public function submit(object $leave, int $userId): bool
    {
        if (($leave->status ?? null) !== LeaveConstants::STATUS_DRAFT) {
            return false;
        }

        $now = date('Y-m-d H:i:s');
        $updated = $this->leavesModel->update((int) $leave->id, [
            'status' => LeaveConstants::STATUS_PENDING,
            'submitted_at' => $now,
            'updated_at' => $now,
        ]);

        if ($updated) {
            $this->recordActivity(
                $leave,
                LeaveConstants::ACTIVITY_SUBMITTED,
                LeaveConstants::STATUS_DRAFT,
                LeaveConstants::STATUS_PENDING,
                null,
                $userId
            );
        }

        return (bool) $updated;
    }

    /**
     * Approve a pending request and apply annual leave balance deductions.
     *
     * @return array{success: bool, message: string}
     */
    public function approve(object $leave, int $userId): array
    {
        if (($leave->status ?? null) !== LeaveConstants::STATUS_PENDING) {
            return [
                'success' => false,
                'message' => 'Only pending leave requests can be approved.',
            ];
        }

        $db = \Config\Database::connect();
        $now = date('Y-m-d');
        $db->transBegin();

        try {
            if (! $this->leavesModel->update((int) $leave->id, [
                'status' => LeaveConstants::STATUS_APPROVED,
                'approver_id' => $userId,
                'approved_at' => $now,
                'updated_at' => $now,
            ])) {
                throw new RuntimeException('Failed to update the leave request.');
            }

            $this->documentsModel
                ->where('document_types', 'leaves')
                ->where('type_id', $leave->id)
                ->where('deleted_at', null)
                ->set(['status' => LeaveConstants::STATUS_APPROVED])
                ->update();

            $leaveType = $this->leaveTypeModel->find($leave->leave_type_id);
            if (strtolower((string) ($leaveType->name ?? '')) === LeaveConstants::TYPE_ANNUAL) {
                $this->deductAnnualBalance($leave, $now);
            }

            if ($db->transStatus() === false) {
                throw new RuntimeException('The leave approval transaction failed.');
            }

            $db->transCommit();
            $this->recordActivity(
                $leave,
                LeaveConstants::ACTIVITY_APPROVED,
                LeaveConstants::STATUS_PENDING,
                LeaveConstants::STATUS_APPROVED,
                null,
                $userId
            );

            return [
                'success' => true,
                'message' => 'Leave approved successfully.',
            ];
        } catch (Throwable $exception) {
            $db->transRollback();
            log_message('error', 'Error approving leave: ' . $exception->getMessage());

            return [
                'success' => false,
                'message' => 'Failed to approve leave: ' . $exception->getMessage(),
            ];
        }
    }

    /**
     * Reject a pending request.
     */
    public function reject(object $leave, int $userId): bool
    {
        if (($leave->status ?? null) !== LeaveConstants::STATUS_PENDING) {
            return false;
        }

        $updated = $this->leavesModel->update((int) $leave->id, [
            'status' => LeaveConstants::STATUS_REJECTED,
            'approver_id' => $userId,
            'rejected_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d'),
        ]);

        if ($updated) {
            $this->recordActivity(
                $leave,
                LeaveConstants::ACTIVITY_REJECTED,
                LeaveConstants::STATUS_PENDING,
                LeaveConstants::STATUS_REJECTED,
                null,
                $userId
            );
        }

        return (bool) $updated;
    }

    /**
     * Return a pending request to draft with the approver's comment.
     */
    public function returnToDraft(object $leave, ?string $comment, int $userId): bool
    {
        if (($leave->status ?? null) !== LeaveConstants::STATUS_PENDING) {
            return false;
        }

        $now = date('Y-m-d');
        $updated = $this->leavesModel->update((int) $leave->id, [
            'status' => LeaveConstants::STATUS_DRAFT,
            'comment' => $comment,
            'commented_at' => $now,
            'updated_at' => $now,
        ]);

        if ($updated) {
            $this->recordActivity(
                $leave,
                LeaveConstants::ACTIVITY_BACK_TO_DRAFT,
                LeaveConstants::STATUS_PENDING,
                LeaveConstants::STATUS_DRAFT,
                $comment,
                $userId
            );
        }

        return (bool) $updated;
    }

    /**
     * Record a leave activity. Audit failures are logged but do not interrupt
     * the main leave workflow, matching the existing best-effort behavior.
     *
     * @param object|int $leave Leave entity or database ID
     */
    public function recordActivity(
        object|int $leave,
        string $action,
        ?string $fromStatus = null,
        ?string $toStatus = null,
        ?string $comment = null,
        ?int $userId = null
    ): void {
        $leaveId = is_object($leave) ? (int) ($leave->id ?? 0) : $leave;
        if ($leaveId <= 0) {
            return;
        }

        try {
            $userName = $userId !== null ? $this->userModel->getUserFullName($userId) : null;
            $this->leaveActivitiesModel->recordActivity($leaveId, [
                'action' => $action,
                'from_status' => $fromStatus,
                'to_status' => $toStatus,
                'performed_by' => $userId,
                'performed_by_name' => $userName ?: null,
                'comment' => ($comment !== null && $comment !== '') ? $comment : null,
            ]);
        } catch (Throwable $exception) {
            log_message('error', 'Failed to record leave activity: ' . $exception->getMessage());
        }
    }

    private function deductAnnualBalance(object $leave, string $now): void
    {
        $latestBalance = $this->leaveBalanceModel
            ->where('employee_id', $leave->employee_id)
            ->where('leave_type_id', $leave->leave_type_id)
            ->orderBy('updated_at', 'DESC')
            ->first();

        if ($latestBalance === null) {
            return;
        }

        $oldBalanceId = (int) $latestBalance->id;
        $previousBalance = (float) $latestBalance->current_balance;
        $daysRequested = (float) ($leave->days_needed ?? 0);
        $newBalance = max(0, $previousBalance - $daysRequested);
        $actualDeducted = $previousBalance - $newBalance;

        if (! $this->leaveBalanceModel->insert([
            'hash_id' => bin2hex(random_bytes(9)),
            'employee_id' => $leave->employee_id,
            'leave_type_id' => $leave->leave_type_id,
            'current_balance' => $newBalance,
            'created_at' => $now,
            'updated_at' => $now,
        ])) {
            throw new RuntimeException('Failed to create the updated leave balance.');
        }

        $newBalanceId = (int) $this->leaveBalanceModel->getInsertID();
        if ($actualDeducted <= 0) {
            return;
        }

        $this->leaveBalanceYearlyModel->deductFromYearlyBalances($oldBalanceId, $actualDeducted);
        $yearlyBalances = $this->leaveBalanceYearlyModel
            ->where('leave_balance_id', $oldBalanceId)
            ->findAll();

        foreach ($yearlyBalances as $yearlyBalance) {
            $this->leaveBalanceYearlyModel->createYearlyBalance(
                $newBalanceId,
                (int) $yearlyBalance->year,
                (float) $yearlyBalance->balance,
                $yearlyBalance->note ?? null
            );
        }
    }
}
