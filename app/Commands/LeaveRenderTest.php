<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Bonfire\View\Theme;

/**
 * TEMPORARY render test for the leave show page. Deleted after verification.
 */
class LeaveRenderTest extends BaseCommand
{
    protected $group       = 'Tests';
    protected $name        = 'leave:render-test';
    protected $description = 'Renders the leave show page template with fake data (temp).';

    public function run(array $params)
    {
        $leave = (object) [
            'id'             => 47,
            'hash_id'        => 'a1b2c3d4e5f6071829',
            'employee_id'    => 1,
            'leave_type_id'  => 1,
            'start_date'     => '2025-09-24',
            'end_date'       => '2025-09-26',
            'return_date'    => '2025-09-27',
            'days_needed'    => 3.0,
            'phone_number'   => '0912345678',
            'city'           => 'Addis Ababa',
            'kebele_wereda'  => 'Kebele 09',
            'house_number'   => '24',
            'reason'         => 'Family visit up country.',
            'status'         => 'approved',
            'comment'        => 'Family visit up country.',
            'commented_at'   => '2025-09-20 10:30:00',
            'approver_id'    => 12,
            'submitted_at'   => '2025-09-21 09:02:05',
            'approved_at'    => '2025-09-24 21:00:00',
            'rejected_at'    => null,
            'created_at'     => '2025-09-20 08:00:00',
            'updated_at'     => '2025-09-24 21:00:00',
        ];

        $leaveType  = (object) ['id' => 1, 'name' => 'Annual Leave', 'leave_code' => 'AL'];
        $employee   = (object) [
            'id' => 1, 'hash_id' => 'emp1234567890123456', 'user_id' => 1,
            'employee_code' => 'AC-001', 'employee_number' => 'AC-001',
            'department_id' => 2, 'cell_phone' => '0912345678',
        ];
        $department = (object) ['id' => 2, 'name' => 'Finance'];
        $document   = (object) [
            'document_number' => 1,
            'document_name'   => 'court-letter.pdf',
            'path'            => 'public/uploads/leaves/court-letter.pdf',
        ];

        $activity = static fn (array $attrs) => (object) array_merge([
            'action'               => 'submitted',
            'from_status'          => 'draft',
            'to_status'            => 'pending',
            'performed_by'         => 12,
            'performed_by_name'    => null,
            'performer_first_name' => 'ABEBE',
            'performer_last_name'  => 'GEBRETSADIK',
            'comment'              => null,
            'created_at'           => '2025-09-21 09:02:05',
        ], $attrs);

        $activities = [
            $activity(['action' => 'approved', 'to_status' => 'approved', 'created_at' => '2025-09-24 21:00:00']),
            $activity(['action' => 'submitted', 'comment' => 'Please review soon, thank you.']),
            $activity(['action' => 'created', 'to_status' => 'draft', 'performer_first_name' => 'BINIAM', 'performer_last_name' => 'DEBESSAY', 'created_at' => '2025-09-20 08:00:00']),
        ];

        $data = [
            'leave'            => $leave,
            'leaveType'        => $leaveType,
            'employee'         => $employee,
            'employeeName'     => 'BINIAM DEBESSAY',
            'department'       => $department,
            'approver'         => 'ABEBE GEBRETSADIK',
            'documents'        => [$document],
            'leaveBalance'     => (object) ['current_balance' => 18.5],
            'activities'       => $activities,
            'status'           => 'approved',
            'isOwn'            => false,
            'isApprover'       => true,
            'canApproveReject' => false,
            'canBackToDraft'   => false,
            'canRequest'       => false,
            'canEdit'          => false,
            'adminLink'        => '/admin/hr/leaves/',
        ];

        try {
            helper('assets');
            Theme::setTheme('Admin');
            $path     = Theme::path();
            $renderer = single_service('renderer', $path);
            $data['viewMeta'] = service('viewMeta');

            $html = $renderer->setData($data)->render('App\Modules\Hr\Views\leaves\leave_show', null, true);
            CLI::write('leave_show rendered: ' . strlen($html) . ' bytes', 'green');

            $frag = $renderer->setData(['activities' => $activities, 'compact' => true])->render('App\Modules\Hr\Views\leaves\_leave_activity', null, true);
            CLI::write('_leave_activity rendered: ' . strlen($frag) . ' bytes', 'green');

            file_put_contents(WRITEPATH . 'render_leave_show.html', $html);
            CLI::write('Saved: writable/render_leave_show.html', 'green');
        } catch (\Throwable $e) {
            CLI::error($e->getMessage());
            CLI::write('File: ' . $e->getFile() . ':' . $e->getLine());
        }
    }
}
