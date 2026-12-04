<?php

declare(strict_types=1);

namespace App\Commands;

use App\Modules\Tire\Constants\TireRequestPermissions as P;
use App\Modules\Tire\Constants\TireRequestStatus as S;
use App\Modules\Tire\Services\TireAccessService;
use App\Modules\Tire\Services\TireRequestService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Throwable;

/** Exercises driver-to-inspector queue and finding capture, rolling back fixtures. */
final class TireRequestInspectionAcceptanceTest extends BaseCommand
{
    protected $group = 'Tire';
    protected $name = 'tire:request-inspection-acceptance';
    protected $description = 'Checks the submitted request inspection queue and inspection form workflow.';

    /** @var list<array{label: string, passed: bool}> */
    private array $results = [];

    public function run(array $params): void
    {
        $db = db_connect();
        $transactionStarted = false;
        $requestId = 0;

        try {
            foreach (['requested_by_user_id', 'inspection_result', 'inspection_notes', 'inspected_pressure', 'inspected_tread'] as $field) {
                if (! $db->fieldExists($field, 'tire_requests')) throw new \RuntimeException('Request workflow migrations must be applied first.');
            }
            if (! $db->tableExists('tire_request_activity')) throw new \RuntimeException('The tire request activity table is missing.');

            $matrix = config('AuthGroups')->matrix ?? [];
            if (! is_array($matrix)) throw new \RuntimeException('Shield permission matrix could not be loaded.');
            $inspectorId = $this->firstUserForGroups($db, ['mechanic', 'transport_operation_officer', 'maintenance_team_leader', 'superadmin']);
            $driverId = $this->firstUserForGroups($db, ['employee_user']);
            if ($inspectorId === null || $driverId === null || $inspectorId === $driverId) throw new \RuntimeException('Inspector and driver test users are required.');
            $groupsByUser = [
                $inspectorId => $this->groupsForUser($db, $inspectorId),
                $driverId => $this->groupsForUser($db, $driverId),
            ];
            $permissionGranted = static function (string $permission, int $userId) use ($matrix, $groupsByUser): bool {
                foreach ($groupsByUser[$userId] ?? [] as $group) {
                    if (in_array($permission, $matrix[$group] ?? [], true)) return true;
                }
                return false;
            };
            if (! $permissionGranted(P::INSPECT, $inspectorId) || $permissionGranted(P::INSPECT, $driverId)) {
                throw new \RuntimeException('Inspector and employee_user permissions are not configured correctly.');
            }

            $vehicle = $db->table('vehicles')->select('id')->where('deleted_at', null)->orderBy('id')->get(1)->getRow();
            $position = $db->table('tire_positions')->select('id')->where('is_active', 1)->where('deleted_at', null)->orderBy('id')->get(1)->getRow();
            if ($vehicle === null || $position === null) throw new \RuntimeException('A vehicle and active tire position are required for the fixture.');

            $access = new TireAccessService($db, $permissionGranted);
            $service = new TireRequestService($db, $access);
            $db->transBegin();
            $transactionStarted = true;
            $now = date('Y-m-d H:i:s');
            $requestHash = bin2hex(random_bytes(10));
            $requestNumber = 'TR-TEST-' . strtoupper(bin2hex(random_bytes(3)));
            $db->table('tire_requests')->insert([
                'hash_id' => $requestHash,
                'request_number' => $requestNumber,
                'request_date' => date('Y-m-d'),
                'requested_by' => $driverId,
                'requested_by_user_id' => $driverId,
                'vehicle_id' => (int) $vehicle->id,
                'position_id' => (int) $position->id,
                'request_type' => 'REPAIR',
                'priority' => 'HIGH',
                'current_odometer' => null,
                'reason' => 'Acceptance test tire issue',
                'problem_description' => 'A test tire needs inspection before the next trip.',
                'reported_symptoms' => 'Low pressure',
                'status' => S::SUBMITTED,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            $requestId = (int) $db->insertID();
            if ($requestId < 1) throw new \RuntimeException('Could not create a rolled-back request fixture.');

            $queue = $service->inspectionQueue($inspectorId);
            $this->record('Inspector sees a newly submitted request', $this->containsRequest($queue, $requestHash));
            $summary = $service->inspectionQueueSummary();
            $this->record('Inspection queue counts the pending submission', (int) ($summary['pending'] ?? 0) > 0);
            $driverQueue = $service->inspectionQueue($driverId);
            $this->record('Driver cannot see the staff inspection queue', $driverQueue === []);

            $unauthorized = $service->inspectRequest($requestHash, $driverId, [
                'inspection_result' => 'SAFE_TO_RUN', 'inspection_notes' => 'Unauthorized test attempt',
            ]);
            $this->record('Server blocks inspection without permission', ! $unauthorized['success']);

            $missingNotes = $service->inspectRequest($requestHash, $inspectorId, [
                'inspection_result' => 'REPAIR_REQUIRED', 'inspection_notes' => '',
            ]);
            $this->record('Inspection notes are required', ! $missingNotes['success']);

            $inspected = $service->inspectRequest($requestHash, $inspectorId, [
                'inspection_result' => 'REPAIR_REQUIRED',
                'inspection_notes' => 'Confirmed a puncture near the outer shoulder.',
                'inspected_pressure' => '7.80',
                'inspected_tread' => '9.25',
            ]);
            $row = $db->table('tire_requests')->where('id', $requestId)->get(1)->getRow();
            $activity = $db->table('tire_request_activity')->where('request_id', $requestId)->where('action_type', 'INSPECTION_COMPLETED')->countAllResults();
            $this->record('Inspector finding and measurements are saved', $inspected['success']
                && $row !== null && $row->status === S::INSPECTED && $row->inspection_result === 'REPAIR_REQUIRED'
                && (float) $row->inspected_pressure === 7.8 && (float) $row->inspected_tread === 9.25
                && (int) $row->inspected_by === $inspectorId && $activity === 1);

            $inspectorQueue = $service->inspectionQueue($inspectorId);
            $this->record('Inspected request leaves the pending queue', ! $this->containsRequest($inspectorQueue, $requestHash));
        } catch (Throwable $exception) {
            CLI::error($exception->getMessage());
        } finally {
            if ($transactionStarted) $db->transRollback();
            if ($requestId > 0 && $db->tableExists('audit_logs')) {
                $db->table('audit_logs')->where('entity_type', 'TireRequest')->where('entity_id', $requestId)->delete();
            }
        }

        foreach ($this->results as $result) {
            CLI::write(($result['passed'] ? 'PASS ' : 'FAIL ') . $result['label'], $result['passed'] ? 'green' : 'red');
        }
        $passed = count(array_filter($this->results, static fn (array $result): bool => $result['passed']));
        CLI::write(sprintf('RESULT: %d/%d passed, %d failed', $passed, count($this->results), count($this->results) - $passed));
        if ($this->results === [] || $passed !== count($this->results)) CLI::write('No committed request or activity fixture remains; test rows were rolled back.', 'yellow');
    }

    private function firstUserForGroups($db, array $groups): ?int
    {
        $row = $db->table('auth_groups_users')->select('user_id')->whereIn('group', $groups)->orderBy('user_id')->get(1)->getRow();
        return $row === null ? null : (int) $row->user_id;
    }

    /** @return list<string> */
    private function groupsForUser($db, int $userId): array
    {
        return array_values(array_map('strval', array_column(
            $db->table('auth_groups_users')->select('group')->where('user_id', $userId)->get()->getResultArray(),
            'group'
        )));
    }

    private function containsRequest(array $requests, string $hash): bool
    {
        foreach ($requests as $request) if ((string) $request->hash_id === $hash) return true;
        return false;
    }

    private function record(string $label, bool $passed): void
    {
        $this->results[] = ['label' => $label, 'passed' => $passed];
    }
}
