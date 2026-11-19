<?php

declare(strict_types=1);

namespace App\Commands;

use App\Modules\Tire\Constants\TireDailyCheckValues as V;
use App\Modules\Tire\Services\TireDailyCheckService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Throwable;

/**
 * Driver Daily Check acceptance tests T1-T15.
 *
 * Everything runs inside ONE outer transaction that is always rolled back, so
 * live checks, items, requests, tire snapshots and vehicle odometers are left
 * untouched. audit_logs is MyISAM and therefore not transactional; the rows
 * created by this command are deleted afterwards.
 */
class TireDailyCheckSelfTest extends BaseCommand
{
    protected $group = 'Tire';
    protected $name = 'tire:daily-check-selftest';
    protected $description = 'Runs Driver Daily Check test cases T1-T15 in a rolled-back transaction.';

    private int $passed = 0;
    private int $failed = 0;

    /** @var list<int> */
    private array $checkIds = [];

    public function run(array $params): void
    {
        $db  = db_connect();
        $svc = service('tireDailyCheckService');
        $uid = (int) ($db->table('users')->orderBy('id')->get(1)->getRow()->id ?? 0);

        $active = $db->table('tire_assignments ta')
            ->select('ta.id, ta.vehicle_id, ta.position_id, ta.tire_id, tp.position_code, t.serial_no, t.latest_pressure_bar, t.latest_tread_depth')
            ->join('tire_positions tp', 'tp.id = ta.position_id', 'inner')
            ->join('tires t', 't.id = ta.tire_id', 'inner')
            ->where('ta.status', 'ACTIVE')
            ->where('ta.deleted_at', null)
            ->orderBy('ta.id', 'ASC')
            ->get()->getRow();

        if ($active === null) {
            CLI::error('No ACTIVE tire assignment exists; the daily check self-test needs one mounted tire.');

            return;
        }

        $truckId   = (int) $active->vehicle_id;
        $posId     = (int) $active->position_id;
        $tireId    = (int) $active->tire_id;
        $trailer   = $db->table('vehicles')->where('vehicle_type', 'trailer')->where('status', 'active')->where('deleted_at', null)->orderBy('id', 'ASC')->get()->getRow();
        $truck     = $db->table('vehicles')->where('id', $truckId)->get()->getRow();
        $tireStart = $db->table('tires')->where('id', $tireId)->get()->getRow();
        $odoStart  = $truck->current_odometer === null ? 0.0 : (float) $truck->current_odometer;

        $auditBefore = (int) ($db->query('SELECT COALESCE(MAX(id),0) AS m FROM audit_logs')->getRow()->m ?? 0);
        $tireBefore  = $db->table('tires')->where('id', $tireId)->get()->getRow();
        $vehBefore   = $db->table('vehicles')->where('id', $truckId)->get()->getRow();

        $today = date('Y-m-d');
        $d1    = date('Y-m-d', strtotime('-1 day'));
        $d2    = date('Y-m-d', strtotime('-2 days'));
        $d3    = date('Y-m-d', strtotime('-3 days'));
        $d4    = date('Y-m-d', strtotime('-4 days'));
        $d5    = date('Y-m-d', strtotime('-5 days'));

        $line = static fn (array $over = []): array => array_merge([
            'pressure_bar'    => 8.00,
            'tread_depth_mm'  => 5.00,
            'crack_flag'      => 0,
            'wire_exposed_flag' => 0,
            'puncture_flag'   => 0,
            'bulge_flag'      => 0,
            'uneven_wear_flag'=> 0,
            'is_missing'      => 0,
            'remarks'         => '',
        ], $over);

        $payload = static function (string $date, float $odometer, array $positionLine, array $over = []) use ($truckId, $posId): array {
            return array_merge([
                'vehicle_id'         => $truckId,
                'check_date'         => $date,
                'trailer_id'         => null,
                'driver_employee_id' => null,
                'odometer'           => $odometer,
                'location'           => 'Self-test yard',
                'remarks'            => 'tire:daily-check-selftest',
                'lines'              => [$posId => $positionLine],
            ], $over);
        };

        $db->transBegin();

        try {
            // ----------------------------------------------------------------
            // T1 - grid is built from TireAssignmentService::vehicleCard()
            // ----------------------------------------------------------------
            $grid = $svc->gridForVehicle($truckId);
            $expectedTruckPositions = (int) $db->table('tire_positions')
                ->where('asset_type', 'truck')->where('is_active', 1)->where('deleted_at', null)->countAllResults();
            $this->check('T1 truck grid built from the vehicle card', ! isset($grid['error']) && count($grid['lines']) === $expectedTruckPositions, count($grid['lines']) . ' lines');

            $gridLine = null;
            foreach ($grid['lines'] as $candidate) {
                if ((int) $candidate['position_id'] === $posId) {
                    $gridLine = $candidate;
                    break;
                }
            }
            $this->check(
                'T1 occupied position carries the real tire / assignment / serial',
                $gridLine !== null
                    && (int) $gridLine['tire_id'] === $tireId
                    && (int) $gridLine['assignment_id'] === (int) $active->id
                    && (string) $gridLine['serial_no'] === (string) $active->serial_no,
                $gridLine === null ? 'position missing' : (string) $gridLine['position_code']
            );
            $this->check(
                'T1 prefill uses latest measurement + specification pressure',
                $gridLine !== null
                    && (float) $gridLine['pressure_bar'] === (float) $active->latest_pressure_bar
                    && (float) $gridLine['standard_pressure'] === 8.50,
                $gridLine === null ? 'position missing' : $gridLine['pressure_bar'] . ' / ' . $gridLine['standard_pressure']
            );

            // ----------------------------------------------------------------
            // T2 - trailer grid gets the trailer position set
            // ----------------------------------------------------------------
            $trailerGrid = $trailer === null ? ['error' => 'no trailer'] : $svc->gridForVehicle((int) $trailer->id);
            $expectedTrailerPositions = (int) $db->table('tire_positions')
                ->where('asset_type', 'trailer')->where('is_active', 1)->where('deleted_at', null)->countAllResults();
            $trailerOccupied = $trailerGrid['lines'] === [] ? [] : array_filter($trailerGrid['lines'], static fn (array $l): bool => $l['tire_id'] !== null);
            $this->check(
                'T2 trailer grid has the trailer positions and asset type',
                ! isset($trailerGrid['error'])
                    && ($trailerGrid['asset_type'] ?? null) === 'trailer'
                    && count($trailerGrid['lines'] ?? []) === $expectedTrailerPositions
                    && $trailerOccupied === [],
                $trailer === null ? 'no trailer fixture' : count($trailerGrid['lines'] ?? []) . ' lines'
            );

            // ----------------------------------------------------------------
            // T3 - invalid vehicle is rejected cleanly
            // ----------------------------------------------------------------
            $badGrid = $svc->gridForVehicle(99999999);
            $empty   = $svc->formData(null);
            $this->check('T3 unknown vehicle returns a grid error', isset($badGrid['error']) && $badGrid['error'] !== '');
            $this->check('T3 no vehicle returns an empty form, not an exception', ($empty['lines'] ?? null) === [] && ($empty['error'] ?? null) === null);

            // ----------------------------------------------------------------
            // T4 - draft save: server flags/summaries/snapshots, no side effect
            // ----------------------------------------------------------------
            $draft = $svc->create($payload($today, $odoStart + 50, $line()), $uid, false);
            $this->check('T4 draft save succeeds', ($draft['success'] ?? false) === true, json_encode($draft['errors'] ?? []));
            $draftId = (int) ($draft['id'] ?? 0);
            if ($draftId > 0) {
                $this->checkIds[] = $draftId;
            }
            $draftHeader = $db->table('tire_daily_checks')->where('id', $draftId)->get()->getRow();
            $draftItem   = $db->table('tire_daily_check_items')->where('daily_check_id', $draftId)->where('position_id', $posId)->get()->getRow();
            $this->check(
                'T4 draft header is DRAFT / OK / one position checked',
                $draftHeader !== null && $draftHeader->status === V::STATUS_DRAFT
                    && $draftHeader->overall_status === V::OVERALL_OK
                    && (int) $draftHeader->positions_checked === 1
                    && (int) $draftHeader->flagged_count === 0,
                $draftHeader === null ? 'header missing' : $draftHeader->status . '/' . $draftHeader->overall_status
            );
            $this->check(
                'T4 line snapshots all three policy values and the serial',
                $draftItem !== null
                    && (float) $draftItem->policy_pressure_used === 8.50
                    && (float) $draftItem->policy_low_pressure_used === 7.65
                    && (float) $draftItem->policy_min_tread_used === 3.00
                    && (string) $draftItem->serial_no === (string) $active->serial_no,
                $draftItem === null ? 'item missing' : (string) $draftItem->serial_no
            );
            $tireAfterDraft = $db->table('tires')->where('id', $tireId)->get()->getRow();
            $vehAfterDraft  = $db->table('vehicles')->where('id', $truckId)->get()->getRow();
            $this->check(
                'T4 draft does not touch tires.latest_*',
                (string) $tireAfterDraft->latest_pressure_bar === (string) $tireStart->latest_pressure_bar
                    && (string) $tireAfterDraft->latest_tread_depth === (string) $tireStart->latest_tread_depth
            );
            $this->check(
                'T4 draft does not touch vehicles.current_odometer',
                (string) $vehAfterDraft->current_odometer === (string) $vehBefore->current_odometer,
                (string) $vehAfterDraft->current_odometer
            );
            $editGrid = $draftId > 0 ? $svc->formData($truckId, $draftHeader, $svc->itemsForCheck($draftId)) : ['lines' => []];
            $editLine = null;
            foreach ($editGrid['lines'] ?? [] as $candidate) {
                if ((int) $candidate['position_id'] === $posId) {
                    $editLine = $candidate;
                    break;
                }
            }
            $this->check(
                'T4 edit prefill merges saved draft measurements',
                $editLine !== null && $editLine['saved'] === true
                    && (float) $editLine['pressure_bar'] === 8.0
                    && (float) $editLine['tread_depth_mm'] === 5.0
            );

            // ----------------------------------------------------------------
            // T5 - submitting a draft writes tire + odometer side effects
            // ----------------------------------------------------------------
            $submitted = $svc->submit((string) $draft['hash_id'], $uid);
            $this->check('T5 draft submit succeeds', ($submitted['success'] ?? false) === true, json_encode($submitted['errors'] ?? []));
            $subHeader = $db->table('tire_daily_checks')->where('id', $draftId)->get()->getRow();
            $this->check(
                'T5 header becomes SUBMITTED with a TDC number and timestamps',
                $subHeader !== null && $subHeader->status === V::STATUS_SUBMITTED
                    && preg_match('/^TDC-\d{4}-\d{5}$/', (string) $subHeader->check_number) === 1
                    && $subHeader->submitted_at !== null && $subHeader->checked_at !== null,
                $subHeader->check_number ?? ''
            );
            $tireNow = $db->table('tires')->where('id', $tireId)->get()->getRow();
            $this->check(
                'T5 submit updates tires.latest_pressure_bar / tread / measurement date',
                (float) $tireNow->latest_pressure_bar === 8.0
                    && (float) $tireNow->latest_tread_depth === 5.0
                    && (string) $tireNow->latest_measurement_date === $today,
                $tireNow->latest_pressure_bar . ' / ' . $tireNow->latest_tread_depth . ' / ' . $tireNow->latest_measurement_date
            );
            $vehNow = $db->table('vehicles')->where('id', $truckId)->get()->getRow();
            $this->check('T5 submit raises vehicles.current_odometer', (float) $vehNow->current_odometer === $odoStart + 50, (string) $vehNow->current_odometer);

            // ----------------------------------------------------------------
            // T6 - low pressure => WARNING with the low-pressure snapshot
            // ----------------------------------------------------------------
            $low = $svc->create($payload($d4, $odoStart + 60, $line(['pressure_bar' => 7.00])), $uid, true);
            $this->check('T6 low-pressure check submits', ($low['success'] ?? false) === true, json_encode($low['errors'] ?? []));
            $lowId = (int) ($low['id'] ?? 0);
            if ($lowId > 0) {
                $this->checkIds[] = $lowId;
            }
            $lowHeader = $db->table('tire_daily_checks')->where('id', $lowId)->get()->getRow();
            $lowItem   = $db->table('tire_daily_check_items')->where('daily_check_id', $lowId)->where('position_id', $posId)->get()->getRow();
            $this->check(
                'T6 low pressure is WARNING and the header rolls up to WARNING',
                $lowItem !== null && $lowItem->flag_status === V::OVERALL_WARNING
                    && str_contains((string) $lowItem->flag_reason, 'Pressure')
                    && $lowHeader->overall_status === V::OVERALL_WARNING,
                $lowItem === null ? 'item missing' : (string) $lowItem->flag_reason
            );
            $this->check(
                'T6 low-pressure line snapshots 8.50 / 7.65 bar',
                $lowItem !== null && (float) $lowItem->policy_pressure_used === 8.50 && (float) $lowItem->policy_low_pressure_used === 7.65
            );

            // ----------------------------------------------------------------
            // T7 - truck vs trailer minimum tread
            // ----------------------------------------------------------------
            $policy = $svc->policy();
            $treadLine = ['position_code' => 'X-1L', 'tire_id' => 999999, 'pressure_bar' => 8.5, 'tread_depth_mm' => 2.0];
            $truckEval   = $svc->evaluateLine($treadLine, 'truck', $policy);
            $trailerEval = $svc->evaluateLine($treadLine, 'trailer', $policy);
            $this->check(
                'T7 2.00 mm fails on a truck (3.00) but passes on a trailer (1.60)',
                $truckEval['status'] === V::OVERALL_SAFETY_FAIL && $trailerEval['status'] === V::OVERALL_OK,
                $truckEval['status'] . ' / ' . $trailerEval['status']
            );
            $treadCheck = $svc->create($payload($d2, $odoStart + 70, $line(['tread_depth_mm' => 2.50])), $uid, true);
            if (($treadCheck['success'] ?? false) === true) {
                $this->checkIds[] = (int) $treadCheck['id'];
            }
            $treadHeader = $db->table('tire_daily_checks')->where('id', (int) ($treadCheck['id'] ?? 0))->get()->getRow();
            $treadItem   = $db->table('tire_daily_check_items')->where('daily_check_id', (int) ($treadCheck['id'] ?? 0))->where('position_id', $posId)->get()->getRow();
            $this->check(
                'T7 low tread submits as SAFETY_FAIL and records the 3.00 mm snapshot',
                ($treadCheck['success'] ?? false) === true
                    && $treadItem !== null && $treadItem->flag_status === V::OVERALL_SAFETY_FAIL
                    && str_contains((string) $treadItem->flag_reason, 'Tread')
                    && (float) $treadItem->policy_min_tread_used === 3.00
                    && $treadHeader->overall_status === V::OVERALL_SAFETY_FAIL,
                $treadItem === null ? 'item missing' : (string) $treadItem->flag_reason
            );

            // ----------------------------------------------------------------
            // T8 - damage mapping: wire / bulge fail, crack / puncture / uneven warn
            // ----------------------------------------------------------------
            $wire   = $svc->evaluateLine(['position_code' => 'X-1L', 'tire_id' => 1, 'pressure_bar' => 8.5, 'tread_depth_mm' => 5.0, 'wire_exposed_flag' => 1], 'truck', $policy);
            $bulge  = $svc->evaluateLine(['position_code' => 'X-1L', 'tire_id' => 1, 'pressure_bar' => 8.5, 'tread_depth_mm' => 5.0, 'bulge_flag' => 1], 'truck', $policy);
            $crack  = $svc->evaluateLine(['position_code' => 'X-1L', 'tire_id' => 1, 'pressure_bar' => 8.5, 'tread_depth_mm' => 5.0, 'crack_flag' => 1], 'truck', $policy);
            $punct  = $svc->evaluateLine(['position_code' => 'X-1L', 'tire_id' => 1, 'pressure_bar' => 8.5, 'tread_depth_mm' => 5.0, 'puncture_flag' => 1], 'truck', $policy);
            $uneven = $svc->evaluateLine(['position_code' => 'X-1L', 'tire_id' => 1, 'pressure_bar' => 8.5, 'tread_depth_mm' => 5.0, 'uneven_wear_flag' => 1], 'truck', $policy);
            $this->check(
                'T8 wire exposed and bulge are SAFETY_FAIL',
                $wire['status'] === V::OVERALL_SAFETY_FAIL && $bulge['status'] === V::OVERALL_SAFETY_FAIL
            );
            $this->check(
                'T8 crack, puncture and uneven wear are WARNING',
                $crack['status'] === V::OVERALL_WARNING && $punct['status'] === V::OVERALL_WARNING && $uneven['status'] === V::OVERALL_WARNING
            );

            // ----------------------------------------------------------------
            // T9 - missing tire => SAFETY_FAIL and no tire snapshot
            // ----------------------------------------------------------------
            $missing = $svc->create($payload($d3, $odoStart + 80, $line(['is_missing' => 1])), $uid, true);
            $this->check('T9 missing-tire check submits', ($missing['success'] ?? false) === true, json_encode($missing['errors'] ?? []));
            $missId = (int) ($missing['id'] ?? 0);
            if ($missId > 0) {
                $this->checkIds[] = $missId;
            }
            $missItem = $db->table('tire_daily_check_items')->where('daily_check_id', $missId)->where('position_id', $posId)->get()->getRow();
            $missHeader = $db->table('tire_daily_checks')->where('id', $missId)->get()->getRow();
            $this->check(
                'T9 missing line is SAFETY_FAIL with null tire and no measurements',
                $missItem !== null && (int) $missItem->is_missing === 1
                    && $missItem->tire_id === null && $missItem->pressure_bar === null && $missItem->tread_depth_mm === null
                    && $missItem->flag_status === V::OVERALL_SAFETY_FAIL
                    && str_contains((string) $missItem->flag_reason, 'missing')
                    && $missHeader->overall_status === V::OVERALL_SAFETY_FAIL,
                $missItem === null ? 'item missing' : (string) $missItem->flag_reason
            );

            // ----------------------------------------------------------------
            // T10 - one submitted check per vehicle/day unless overridden
            // ----------------------------------------------------------------
            $dupDraft = $svc->create($payload($today, $odoStart + 90, $line(['pressure_bar' => 8.10, 'tread_depth_mm' => 5.10])), $uid, false);
            $this->check('T10 second draft for the same day saves', ($dupDraft['success'] ?? false) === true, json_encode($dupDraft['errors'] ?? []));
            $dupId = (int) ($dupDraft['id'] ?? 0);
            if ($dupId > 0) {
                $this->checkIds[] = $dupId;
            }
            $dupSubmit = $svc->submit((string) $dupDraft['hash_id'], $uid);
            $this->check(
                'T10 duplicate submit is blocked without an override',
                ($dupSubmit['success'] ?? true) === false && $this->hasError($dupSubmit, 'already exists'),
                json_encode($dupSubmit['errors'] ?? [])
            );

            // ----------------------------------------------------------------
            // T11 - override + reason allows the duplicate and is recorded
            // ----------------------------------------------------------------
            $override = $svc->submit((string) $dupDraft['hash_id'], $uid, [
                'override_duplicate' => '1',
                'override_reason'    => 'Second shift re-check',
            ]);
            $dupHeader = $db->table('tire_daily_checks')->where('id', $dupId)->get()->getRow();
            $this->check(
                'T11 override + reason allows the duplicate submit',
                ($override['success'] ?? false) === true && $dupHeader->status === V::STATUS_SUBMITTED,
                json_encode($override['errors'] ?? [])
            );
            $this->check(
                'T11 override flag and reason are stored on the header',
                $dupHeader !== null && (int) $dupHeader->override_duplicate === 1
                    && (string) $dupHeader->override_reason === 'Second shift re-check'
            );

            // ----------------------------------------------------------------
            // T12 - client flag_status / tire_id / assignment_id are ignored
            // ----------------------------------------------------------------
            $tampered = $svc->create($payload($d1, $odoStart + 100, $line([
                'pressure_bar'   => 8.20,
                'tread_depth_mm' => 2.60,
                'flag_status'    => V::OVERALL_OK,
                'status'         => V::OVERALL_OK,
                'tire_id'        => 999999,
                'assignment_id'  => 999999,
            ])), $uid, true);
            $tamperId = (int) ($tampered['id'] ?? 0);
            if ($tamperId > 0) {
                $this->checkIds[] = $tamperId;
            }
            $tamperItem = $db->table('tire_daily_check_items')->where('daily_check_id', $tamperId)->where('position_id', $posId)->get()->getRow();
            $this->check(
                'T12 server ignores client flag_status and recomputes SAFETY_FAIL',
                ($tampered['success'] ?? false) === true && $tamperItem !== null && $tamperItem->flag_status === V::OVERALL_SAFETY_FAIL,
                $tamperItem->flag_status ?? 'item missing'
            );
            $this->check(
                'T12 server keeps the real fitment, not the posted tire / assignment',
                $tamperItem !== null && (int) $tamperItem->tire_id === $tireId && (int) $tamperItem->assignment_id === (int) $active->id,
                $tamperItem === null ? 'item missing' : $tamperItem->tire_id . '/' . $tamperItem->assignment_id
            );

            // ----------------------------------------------------------------
            // T13 - submitted checks are immutable
            // ----------------------------------------------------------------
            $editSubmitted = $svc->update((string) $draft['hash_id'], $payload($today, $odoStart + 120, $line()), $uid, false);
            $this->check(
                'T13 a submitted check cannot be edited',
                ($editSubmitted['success'] ?? true) === false && $this->hasError($editSubmitted, 'Only draft checks'),
                json_encode($editSubmitted['errors'] ?? [])
            );
            $resubmit = $svc->submit((string) $draft['hash_id'], $uid);
            $this->check(
                'T13 a submitted check cannot be submitted again',
                ($resubmit['success'] ?? true) === false && $this->hasError($resubmit, 'Only draft checks'),
                json_encode($resubmit['errors'] ?? [])
            );

            // ----------------------------------------------------------------
            // T14 - create requests: mapping, links, idempotence
            // ----------------------------------------------------------------
            $requestResult = $svc->createRequests((string) $treadCheck['hash_id'], [], true, $uid);
            $request = $db->table('tire_requests')->where('daily_check_id', (int) $treadCheck['id'])->where('deleted_at', null)->get()->getRow();
            $linkedItem = $db->table('tire_daily_check_items')->where('daily_check_id', (int) $treadCheck['id'])->where('position_id', $posId)->get()->getRow();
            $requestHeader = $db->table('tire_daily_checks')->where('id', (int) $treadCheck['id'])->get()->getRow();
            $this->check(
                'T14 safety fail creates a HIGH REPLACE request with a TRQ number',
                ($requestResult['success'] ?? false) === true
                    && (int) ($requestResult['created'] ?? 0) === 1
                    && $request !== null
                    && $request->request_type === V::REQUEST_TYPE_REPLACE
                    && $request->priority === V::PRIORITY_HIGH
                    && $request->status === V::REQUEST_STATUS_REQUESTED
                    && preg_match('/^TRQ-\d{4}-\d{5}$/', (string) $request->request_number) === 1,
                $request === null ? 'request missing' : $request->request_number
            );
            $this->check(
                'T14 request is linked to the check, item and fitment',
                $request !== null && (int) $request->daily_check_item_id === (int) $linkedItem->id
                    && (int) $request->position_id === $posId
                    && (int) $request->tire_id === $tireId
                    && (int) $linkedItem->request_needed === 1
                    && (int) $linkedItem->tire_request_id === (int) $request->id
                    && (int) $requestHeader->request_created === 1
            );
            $requestAgain = $svc->createRequests((string) $treadCheck['hash_id'], [], true, $uid);
            $this->check(
                'T14 a position cannot be requested twice',
                ($requestAgain['success'] ?? false) === true
                    && (int) ($requestAgain['created'] ?? -1) === 0
                    && $this->hasError($requestAgain, 'already has a tire request'),
                json_encode($requestAgain['errors'] ?? [])
            );
            $lowRequest = $svc->createRequests((string) $low['hash_id'], [], true, $uid);
            $lowRequestRow = $db->table('tire_requests')->where('daily_check_id', $lowId)->where('deleted_at', null)->get()->getRow();
            $this->check(
                'T14 warning maps to a MEDIUM INSPECTION request',
                ($lowRequest['success'] ?? false) === true
                    && $lowRequestRow !== null
                    && $lowRequestRow->request_type === V::REQUEST_TYPE_INSPECTION
                    && $lowRequestRow->priority === V::PRIORITY_MEDIUM
            );

            // ----------------------------------------------------------------
            // T15 - odometer guard + audit trail written after commit
            // ----------------------------------------------------------------
            $backwards = $svc->create($payload($d5, $odoStart + 1, $line()), $uid, true);
            $this->check(
                'T15 a lower odometer is rejected',
                ($backwards['success'] ?? true) === false && $this->hasError($backwards, 'cannot be less'),
                json_encode($backwards['errors'] ?? [])
            );
            $vehFinal = $db->table('vehicles')->where('id', $truckId)->get()->getRow();
            $this->check('T15 rejected odometer does not change the vehicle', (float) $vehFinal->current_odometer === $odoStart + 100, (string) $vehFinal->current_odometer);

            $auditActions = $db->table('audit_logs')
                ->select('action')->where('entity_type', 'TireDailyCheck')->where('entity_id', $draftId)
                ->get()->getResultArray();
            $actions = array_column($auditActions, 'action');
            $this->check(
                'T15 CREATE and SUBMIT audits are written after commit',
                in_array('CREATE', $actions, true) && in_array('SUBMIT', $actions, true),
                implode(',', $actions)
            );
            $requestAudit = $db->table('audit_logs')
                ->where('entity_type', 'TireDailyCheck')->where('entity_id', (int) $treadCheck['id'])
                ->where('action', 'CREATE_REQUEST')->countAllResults();
            $this->check('T15 request creation is audited', $requestAudit === 1, (string) $requestAudit);
        } catch (Throwable $exception) {
            $this->failed++;
            CLI::error('EXCEPTION: ' . $exception->getMessage() . ' @ ' . basename($exception->getFile()) . ':' . $exception->getLine());
        }

        $db->transRollback();

        // audit_logs is MyISAM: clean only the test rows.
        $db->query('DELETE FROM audit_logs WHERE id > ?', [$auditBefore]);

        $tiresAfter = $db->table('tires')->where('id', $tireId)->get()->getRow();
        $vehAfter   = $db->table('vehicles')->where('id', $truckId)->get()->getRow();
        $this->check(
            'Rollback leaves tires.latest_* untouched',
            (string) $tiresAfter->latest_pressure_bar === (string) $tireBefore->latest_pressure_bar
                && (string) $tiresAfter->latest_tread_depth === (string) $tireBefore->latest_tread_depth
                && (string) $tiresAfter->latest_measurement_date === (string) $tireBefore->latest_measurement_date
        );
        $this->check(
            'Rollback leaves vehicles.current_odometer untouched',
            (string) $vehAfter->current_odometer === (string) $vehBefore->current_odometer,
            (string) $vehAfter->current_odometer
        );
        $leftChecks = $this->checkIds === [] ? 0 : (int) $db->table('tire_daily_checks')->whereIn('id', $this->checkIds)->countAllResults();
        $leftAudit  = (int) ($db->query('SELECT COUNT(*) AS c FROM audit_logs WHERE id > ?', [$auditBefore])->getRow()->c ?? 0);
        $this->check('Rollback leaves no daily checks behind', $leftChecks === 0, (string) $leftChecks);
        $this->check('audit_logs test rows cleaned', $leftAudit === 0, (string) $leftAudit);

        CLI::newLine();
        CLI::write(sprintf('RESULT: %d passed, %d failed', $this->passed, $this->failed), $this->failed === 0 ? 'green' : 'red');
    }

    /** @param array<string, mixed> $result */
    private function hasError(array $result, string $needle): bool
    {
        foreach ((array) ($result['errors'] ?? []) as $error) {
            if (str_contains((string) $error, $needle)) {
                return true;
            }
        }

        return false;
    }

    private function check(string $label, bool $ok, string $detail = ''): void
    {
        if ($ok) {
            $this->passed++;
            CLI::write('  PASS  ' . $label, 'green');

            return;
        }

        $this->failed++;
        CLI::write('  FAIL  ' . $label . ($detail === '' ? '' : '  [' . $detail . ']'), 'red');
    }
}
