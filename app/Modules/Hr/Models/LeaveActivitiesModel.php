<?php

namespace App\Modules\Hr\Models;

use App\Modules\Hr\Constants\LeaveConstants;
use CodeIgniter\Model;

/**
 * Audit trail for leave requests.
 *
 * Records every status transition (created, edited, submitted, approved,
 * rejected, back to draft) with the acting user and an optional comment,
 * and joins the users table so performer names can be displayed directly.
 */
class LeaveActivitiesModel extends Model
{
    protected $table      = 'leave_activities';
    protected $primaryKey = 'id';
    protected $returnType = 'object';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'id',
        'hash_id',
        'leave_id',
        'action',
        'from_status',
        'to_status',
        'performed_by',
        'performed_by_name',
        'comment',
        'created_at',
    ];

    /**
     * Get the full activity trail for a single leave, newest first.
     *
     * The users table is LEFT JOINed so names are resolved even when
     * performed_by_name was not snapshotted at record time.
     *
     * @param int $leaveId
     * @return array
     */
    public function getForLeave(int $leaveId): array
    {
        return $this->db->table('leave_activities la')
            ->select('la.*, u.first_name AS performer_first_name, u.last_name AS performer_last_name')
            ->join('users u', 'u.id = la.performed_by', 'left')
            ->where('la.leave_id', $leaveId)
            ->orderBy('la.created_at', 'DESC')
            ->orderBy('la.id', 'DESC')
            ->get()
            ->getResult();
    }

    /**
     * Append an activity entry for a leave.
     *
     * @param int   $leaveId
     * @param array $data action, from_status, to_status, performed_by, performed_by_name, comment
     * @return bool
     */
    public function recordActivity(int $leaveId, array $data): bool
    {
        $now = date('Y-m-d H:i:s');

        $payload = [
            'hash_id'           => bin2hex(random_bytes(9)),
            'leave_id'          => $leaveId,
            'action'            => $data['action'] ?? LeaveConstants::ACTIVITY_UPDATED,
            'from_status'       => $data['from_status'] ?? null,
            'to_status'         => $data['to_status'] ?? null,
            'performed_by'      => $data['performed_by'] ?? null,
            'performed_by_name' => $data['performed_by_name'] ?? null,
            'comment'           => $data['comment'] ?? null,
            'created_at'        => $data['created_at'] ?? $now,
        ];

        return (bool) $this->insert($payload);
    }
}
