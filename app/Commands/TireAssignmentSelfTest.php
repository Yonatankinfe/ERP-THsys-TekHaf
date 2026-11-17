<?php

declare(strict_types=1);

namespace App\Commands;

use App\Modules\Tire\Services\TireAssignmentService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Throwable;

/**
 * Runs the tire-assignment test cases against the real service inside ONE
 * database transaction that is always rolled back. The only table that is not
 * transactional is audit_logs (MyISAM); rows added to it are deleted at the end.
 */
class TireAssignmentSelfTest extends BaseCommand
{
    protected $group = 'Tire';
    protected $name = 'tire:assignment-selftest';
    protected $description = 'Runs tire assignment test cases T1-T16 in a rolled-back transaction.';

    private int $passed = 0;
    private int $failed = 0;

    public function run(array $params): void
    {
        if (in_array('--atomic', $params, true) || CLI::getOption('atomic') !== null) {
            $this->atomic();

            return;
        }

        $db = db_connect();
        $svc = new TireAssignmentService();
        $uid = (int) $db->table('users')->orderBy('id')->get(1)->getRow()->id;
        $today = date('Y-m-d');

        $auditBefore = (int) ($db->query('SELECT COALESCE(MAX(id),0) AS m FROM audit_logs')->getRow()->m ?? 0);
        $tiresBefore = $db->query('SELECT id, lifecycle_status, condition_status, total_life_km, current_assignment_id FROM tires ORDER BY id')->getResultArray();
        $assignBefore = (int) $db->table('tire_assignments')->countAllResults();
        $vehOdoBefore = $db->query('SELECT id, current_odometer FROM vehicles ORDER BY id')->getResultArray();

        $db->transBegin();
        try {
            $this->scenarios($db, $svc, $uid, $today);
        } catch (Throwable $e) {
            $this->failed++;
            CLI::error('EXCEPTION: ' . $e->getMessage() . ' @ ' . basename($e->getFile()) . ':' . $e->getLine());
        }
        $db->transRollback();
        $db->query('DELETE FROM audit_logs WHERE id > ?', [$auditBefore]);

        $tiresAfter = $db->query('SELECT id, lifecycle_status, condition_status, total_life_km, current_assignment_id FROM tires ORDER BY id')->getResultArray();
        $this->check('T16 existing tire rows untouched after rollback', $tiresBefore === $tiresAfter, count($tiresAfter) . ' rows');
        $this->check('T16 no leftover assignments', (int) $db->table('tire_assignments')->countAllResults() === $assignBefore);
        $this->check('T16 vehicle odometers untouched', $vehOdoBefore === $db->query('SELECT id, current_odometer FROM vehicles ORDER BY id')->getResultArray());
        $leftAudit = (int) $db->query('SELECT COUNT(*) AS c FROM audit_logs WHERE id > ?', [$auditBefore])->getRow()->c;
        $this->check('audit_logs test rows cleaned', $leftAudit === 0);

        CLI::newLine();
        CLI::write(sprintf('RESULT: %d passed, %d failed', $this->passed, $this->failed), $this->failed === 0 ? 'green' : 'red');
    }

    private function scenarios($db, TireAssignmentService $svc, int $uid, string $today): void
    {
        $pos = static fn (string $asset, string $code): int => (int) $db->table('tire_positions')->where('asset_type', $asset)->where('position_code', $code)->get()->getRow()->id;
        $vehicle = $db->table('vehicles')->where('plate_number', '3-78495')->get()->getRow();
        $v2 = $db->table('vehicles')->where('vehicle_type', 'power')->where('status', 'active')->where('deleted_at', null)->where('id !=', $vehicle->id)->get(1)->getRow();
        $trailer = $db->table('vehicles')->where('vehicle_type', 'trailer')->where('status', 'active')->where('deleted_at', null)->get(1)->getRow();
        $maint = $db->table('vehicles')->where('status', 'under_maintenance')->where('deleted_at', null)->get(1)->getRow();

        // --- test data (rolled back) -------------------------------------------------------------
        $db->table('tire_specifications')->whereIn('id', [1, 2, 4])->update(['suitable_axle_types' => 'steering,drive,trailer', 'item_id' => 1618]);
        $mkSpec = function (array $over) use ($db): int {
            $row = $db->table('tire_specifications')->where('id', 1)->get()->getRowArray();
            unset($row['id']);
            if (array_key_exists('hash_id', $row)) $row['hash_id'] = substr(bin2hex(random_bytes(10)), 0, 20);
            $db->table('tire_specifications')->insert([...$row, ...$over]);

            return (int) $db->insertID();
        };
        $specSize = $mkSpec(['tire_size' => '11.00 x R20']);
        $specPattern = $mkSpec(['pattern' => 'Lug']);
        $mkTire = function (string $serial, int $spec, array $over = []) use ($db): int {
            $row = $db->table('tires')->where('id', 5)->get()->getRowArray();
            unset($row['id']);
            $brand = (int) $db->table('tire_specifications')->where('id', $spec)->get()->getRow()->brand_id;
            $row = [...$row, 'hash_id' => substr(bin2hex(random_bytes(10)), 0, 20), 'serial_no' => $serial, 'barcode' => null, 'qr_code' => null, 'qr_code_image' => null,
                'tire_type_id' => $spec, 'tire_specification_id' => $spec, 'tire_brand_id' => $brand, 'lifecycle_status' => 'AVAILABLE', 'condition_status' => 'NEW', 'is_active' => 1,
                'total_life_km' => 0, 'long_storage_flag' => 0, 'received_date' => date('Y-m-d'), 'current_assignment_id' => null, 'current_vehicle_id' => null, 'current_position_id' => null,
                'current_installed_date' => null, 'current_installed_odometer' => null, 'installed_date' => null, 'installed_odometer_km' => null, 'deleted_at' => null, ...$over];
            $db->table('tires')->insert($row);

            return (int) $db->insertID();
        };
        $A = $mkTire('ST-A', 1);
        $B = $mkTire('ST-B', 1);
        $C = $mkTire('ST-C-SIZE', $specSize);
        $D = $mkTire('ST-D-PLY', 2);
        $E = $mkTire('ST-E-PATTERN', $specPattern);
        $G = $mkTire('ST-G-BRAND', 4);
        $F = $mkTire('ST-F-LONG', 1, ['received_date' => '2020-01-01']);
        $has = static fn (array $r, string $needle): bool => (bool) array_filter($r['errors'] ?? [], static fn ($e): bool => str_contains((string) $e, $needle));
        $tire = static fn (int $id) => $db->table('tires')->where('id', $id)->get()->getRow();
        $acts = static fn (int $tireId, string $type): int => (int) $db->table('tire_activity_logs')->where('tire_id', $tireId)->where('action_type', $type)->countAllResults();
        $base = ['installed_date' => $today, 'assignment_reason' => 'selftest'];

        // T1
        $r1 = $svc->assignTire([...$base, 'tire_id' => $A, 'vehicle_id' => $vehicle->id, 'position_id' => $pos('truck', '1-2R'), 'installed_odometer' => 1000], $uid);
        $ta = $tire($A);
        $a1 = $db->table('tire_assignments')->where('tire_id', $A)->get()->getRow();
        $this->check('T1 assign succeeds', $r1['success'] === true, json_encode($r1['errors'] ?? []));
        $this->check('T1 assignment ACTIVE + number', $a1 !== null && $a1->status === 'ACTIVE' && preg_match('/^TA-\d{4}-\d{5}$/', (string) $a1->assignment_number) === 1, (string) ($a1->assignment_number ?? ''));
        $this->check('T1 tire status mounted + snapshot filled', $ta->lifecycle_status === 'IN_USE' && (int) $ta->current_assignment_id === (int) $a1->id && (int) $ta->current_vehicle_id === (int) $vehicle->id && (int) $ta->current_position_id === $pos('truck', '1-2R') && (float) $ta->current_installed_odometer === 1000.0);
        $this->check('T1 vehicle odometer updated', (float) $db->table('vehicles')->where('id', $vehicle->id)->get()->getRow()->current_odometer === 1000.0);
        $this->check('T1 TIRE_ASSIGNED activity written', $acts($A, 'TIRE_ASSIGNED') === 1);
        $audit = (int) $db->query("SELECT COUNT(*) c FROM audit_logs WHERE entity_type='Tire' AND entity_id=? AND action='ASSIGN'", [$A])->getRow()->c;
        $this->check('T1 audit_logs ASSIGN written after commit', $audit === 1);

        // T2 / T3
        $r2 = $svc->assignTire([...$base, 'tire_id' => $B, 'vehicle_id' => $vehicle->id, 'position_id' => $pos('truck', '1-2R'), 'installed_odometer' => 1000], $uid);
        $this->check('T2 occupied position blocked (R2) with spec message', ! $r2['success'] && $has($r2, 'Position 1-2R on 3-78495 already has tire ST-A.'), json_encode($r2['errors'] ?? []));
        $r3 = $svc->assignTire([...$base, 'tire_id' => $A, 'vehicle_id' => $v2->id, 'position_id' => $pos('truck', '2-1L'), 'installed_odometer' => 5], $uid);
        $this->check('T3 same tire on another vehicle blocked (R1)', ! $r3['success'] && $has($r3, 'This tire is already mounted on 3-78495 / position 1-2R. Remove or reassign it first.'), json_encode($r3['errors'] ?? []));

        // T4 / T5
        $trailerPos = $svc->positionsForVehicle((int) $trailer->id);
        $codes = array_map(static fn ($p) => $p->position_code, $trailerPos);
        $this->check('T4 trailer sees only the 12 trailer positions', count($trailerPos) === 12 && array_unique(array_map(static fn ($p) => $p->asset_type, $trailerPos)) === ['trailer'] && in_array('6-1L', $codes, true) && in_array('11-2R', $codes, true));
        $truckPos = $svc->positionsForVehicle((int) $vehicle->id);
        $truckCodes = array_map(static fn ($p) => $p->position_code, $truckPos);
        $this->check('T5 truck sees only 10 truck positions incl. restored 1-1L', count($truckPos) === 10 && array_unique(array_map(static fn ($p) => $p->asset_type, $truckPos)) === ['truck'] && in_array('1-1L', $truckCodes, true));
        $r5 = $svc->assignTire([...$base, 'tire_id' => $B, 'vehicle_id' => $vehicle->id, 'position_id' => $pos('trailer', '6-1L'), 'installed_odometer' => 1000], $uid);
        $this->check('R5 trailer position on a truck blocked', ! $r5['success'] && $has($r5, 'Position 6-1L does not belong to a truck.'), json_encode($r5['errors'] ?? []));
        $r4b = $svc->assignTire([...$base, 'tire_id' => $B, 'vehicle_id' => $maint?->id, 'position_id' => $pos('truck', '2-1L'), 'installed_odometer' => 1000], $uid);
        $this->check('R4 under-maintenance vehicle blocked', $maint === null || (! $r4b['success'] && $has($r4b, 'Selected vehicle is not active.')), json_encode($r4b['errors'] ?? []));

        // R6 odometer
        $r6 = $svc->assignTire([...$base, 'tire_id' => $B, 'vehicle_id' => $vehicle->id, 'position_id' => $pos('truck', '2-1L'), 'installed_odometer' => 900], $uid);
        $this->check('R6 odometer below vehicle current blocked', ! $r6['success'] && $has($r6, 'Installed odometer cannot be less than the vehicle current odometer (1,000.00).'), json_encode($r6['errors'] ?? []));
        $r6b = $svc->assignTire(['tire_id' => $B, 'vehicle_id' => $vehicle->id, 'position_id' => $pos('truck', '2-1L'), 'installed_date' => date('Y-m-d', strtotime('+3 day')), 'installed_odometer' => 1000], $uid);
        $this->check('R6 future installed date blocked', ! $r6b['success'] && $has($r6b, 'Installed date cannot be in the future.'));

        // T6 same-axle (A sits on 1-2R = axle 1)
        $axle = fn (int $t, array $extra = []) => $svc->assignTire([...$base, 'tire_id' => $t, 'vehicle_id' => $vehicle->id, 'position_id' => $pos('truck', '1-1L'), 'installed_odometer' => 1000, ...$extra], $uid);
        $r6c = $axle($C);
        $this->check('T6 size mismatch BLOCKED', ! $r6c['success'] && $has($r6c, 'Tire size does not match the other tires on axle 1.'), json_encode($r6c['errors'] ?? []));
        $r6d = $axle($D);
        $this->check('T6 ply mismatch BLOCKED', ! $r6d['success'] && $has($r6d, 'Ply rating does not match the other tires on axle 1.'), json_encode($r6d['errors'] ?? []));
        $r6e = $axle($E);
        $this->check('R7 pattern mismatch needs confirmation', ! $r6e['success'] && ($r6e['requires_ack'] ?? false) === true && $has($r6e, 'Pattern differs from the other tires on axle 1. Confirm to continue.'), json_encode($r6e['errors'] ?? []));
        $pv = $svc->previewAssignment([...$base, 'tire_id' => $G, 'vehicle_id' => $vehicle->id, 'position_id' => $pos('truck', '1-1L'), 'installed_odometer' => 1000]);
        $this->check('preview matches assign (brand needs ack, nothing written)', $pv['ready'] === false && $pv['requires_ack'] === true && $pv['axle'] === 1 && $pv['neighbours'] === ['ST-A'] && $tire($G)->lifecycle_status === 'AVAILABLE', json_encode($pv));
        $pv2 = $svc->previewAssignment([...$base, 'tire_id' => $G, 'vehicle_id' => $vehicle->id, 'position_id' => $pos('truck', '1-1L'), 'installed_odometer' => 1000, 'axle_mismatch_ack' => '1']);
        $this->check('preview with ack is ready + keeps the warning', $pv2['ready'] === true && count($pv2['warnings']) === 1, json_encode($pv2));
        $r6g = $axle($G, ['axle_mismatch_ack' => '1']);
        $this->check('R7 acknowledged brand mismatch succeeds', $r6g['success'] === true && $acts($G, 'FIELD_EDITED') >= 1, json_encode($r6g['errors'] ?? []));
        $ackLog = $db->table('tire_activity_logs')->where('tire_id', $G)->where('field_changed', 'axle_compatibility_ack')->countAllResults();
        $this->check('R7 acknowledgement logged in tire_activity_logs', $ackLog === 1);

        // T7 long-stored
        $r7 = $svc->assignTire([...$base, 'tire_id' => $F, 'vehicle_id' => $vehicle->id, 'position_id' => $pos('truck', '2-1L'), 'installed_odometer' => 1000], $uid);
        $this->check('T7 long-stored NEW tire BLOCKED on truck', ! $r7['success'] && $has($r7, 'This new tire is long-stored and must not be installed on a truck. It may be assigned to a trailer with approval.'), json_encode($r7['errors'] ?? []));
        $r7b = $svc->assignTire([...$base, 'tire_id' => $F, 'vehicle_id' => $trailer->id, 'position_id' => $pos('trailer', '6-1L'), 'installed_odometer' => 10], $uid);
        $this->check('T7 same tire allowed on trailer with warning + LONG_STORAGE_FLAGGED log', $r7b['success'] === true && ($r7b['warnings'] ?? []) !== [] && $acts($F, 'LONG_STORAGE_FLAGGED') === 1, json_encode($r7b));

        // T8 / T9
        $hashA = (string) $a1->hash_id;
        $r8 = $svc->removeTire($hashA, ['removed_date' => $today, 'removed_odometer' => 500, 'removal_reason' => 'worn', 'condition_after_removal' => 'USED_USABLE'], $uid);
        $this->check('T8 removed odometer < installed BLOCKED', ! $r8['success'] && $has($r8, 'Removed odometer cannot be less than the installed odometer.'), json_encode($r8['errors'] ?? []));
        $r8b = $svc->removeTire($hashA, ['removed_date' => $today, 'removed_odometer' => 1500, 'condition_after_removal' => 'USED_USABLE'], $uid);
        $this->check('R10 removal reason required', ! $r8b['success'] && $has($r8b, 'Removal reason is required.'));
        $r9 = $svc->removeTire($hashA, ['removed_date' => $today, 'removed_odometer' => 1500, 'removal_reason' => 'Worn out', 'condition_after_removal' => 'USED_USABLE', 'tread_at_removal' => 6.5], $uid);
        $a1c = $db->table('tire_assignments')->where('id', $a1->id)->get()->getRow();
        $tc = $tire($A);
        $this->check('T9 remove succeeds, assignment CLOSED, segment_km = 500', $r9['success'] === true && $a1c->status === 'CLOSED' && (float) $a1c->segment_km === 500.0 && (int) $a1c->removed_by === $uid, json_encode($r9['errors'] ?? []));
        $this->check('T9 total_life_km increased, snapshot cleared, status AVAILABLE', (float) $tc->total_life_km === 500.0 && $tc->current_assignment_id === null && $tc->current_vehicle_id === null && $tc->current_position_id === null && $tc->current_installed_date === null && $tc->current_installed_odometer === null && $tc->lifecycle_status === 'AVAILABLE');
        $this->check('T9 tread update + TIRE_REMOVED activity', (float) $tc->latest_tread_depth === 6.5 && $acts($A, 'TIRE_REMOVED') === 1);
        $this->check('T9 vehicle odometer = max(current, removed) = 1500', (float) $db->table('vehicles')->where('id', $vehicle->id)->get()->getRow()->current_odometer === 1500.0);
        $r9b = $svc->removeTire($hashA, ['removed_date' => $today, 'removed_odometer' => 1500, 'removal_reason' => 'again', 'condition_after_removal' => 'USED_USABLE'], $uid);
        $this->check('closed assignment cannot be removed again', ! $r9b['success']);
        $r9c = $svc->removeTire((string) $db->table('tire_assignments')->where('tire_id', $G)->get()->getRow()->hash_id, ['removed_date' => $today, 'removed_odometer' => 1600, 'removal_reason' => 'scrap', 'condition_after_removal' => 'SCRAP'], $uid);
        $this->check('SCRAP condition -> tire status SCRAP', $r9c['success'] === true && $tire($G)->lifecycle_status === 'SCRAP');
        $r9d = $svc->assignTire([...$base, 'tire_id' => $G, 'vehicle_id' => $vehicle->id, 'position_id' => $pos('truck', '1-1L'), 'installed_odometer' => 1600], $uid);
        $this->check('R3 scrapped tire cannot be assigned', ! $r9d['success'] && $has($r9d, 'This tire is not available for assignment.'));

        // T10 reassign (B: 1-2R -> 2-1L)
        $rb = $svc->assignTire([...$base, 'tire_id' => $B, 'vehicle_id' => $vehicle->id, 'position_id' => $pos('truck', '1-2R'), 'installed_odometer' => 1600], $uid);
        $hashB = (string) $db->table('tire_assignments')->where('tire_id', $B)->where('status', 'ACTIVE')->get()->getRow()->hash_id;
        $r10 = $svc->reassignTire($hashB, ['removed_date' => $today, 'removed_odometer' => 1700, 'removal_reason' => 'Rotation', 'condition_after_removal' => 'USED_USABLE', 'vehicle_id' => $vehicle->id, 'position_id' => $pos('truck', '2-1L'), 'installed_date' => $today, 'installed_odometer' => 1700, 'assignment_reason' => 'ROTATION'], $uid);
        $rows = $db->table('tire_assignments')->where('tire_id', $B)->orderBy('id')->get()->getResult();
        $this->check('T10 reassign succeeds in one call', $rb['success'] === true && $r10['success'] === true, json_encode([$rb['errors'] ?? [], $r10['errors'] ?? []]));
        $this->check('T10 old CLOSED + new ACTIVE, history intact (2 rows)', count($rows) === 2 && $rows[0]->status === 'CLOSED' && (float) $rows[0]->segment_km === 100.0 && $rows[1]->status === 'ACTIVE' && (int) $rows[1]->position_id === $pos('truck', '2-1L'));
        $this->check('T10 TIRE_REMOVED + TIRE_ASSIGNED(x2 incl. first) + TIRE_REASSIGNED logged', $acts($B, 'TIRE_REMOVED') === 1 && $acts($B, 'TIRE_ASSIGNED') === 2 && $acts($B, 'TIRE_REASSIGNED') === 1);
        // T13 vehicle card + odometer + T14 comment
        $svc->updateVehicleCurrentOdometer((int) $vehicle->id, 2000, $uid);
        $card = $svc->vehicleCard((int) $vehicle->id);
        $occupied = array_values(array_filter($card['positions'], static fn ($p) => $p->is_occupied));
        $this->check('T13 card lists all 10 truck positions (occupied + EMPTY)', count($card['positions']) === 10 && $card['occupied_count'] + $card['empty_count'] === 10 && $card['occupied_count'] === count($occupied), 'occupied=' . $card['occupied_count']);
        $bPos = array_values(array_filter($occupied, static fn ($p) => $p->tire_serial_no === 'ST-B'))[0] ?? null;
        $this->check('T13 segment + total KM (2000-1700 = 300; life 100+300 = 400)', $bPos !== null && (float) $bPos->segment_km === 300.0 && (float) $bPos->total_life_km === 400.0, $bPos === null ? 'ST-B missing' : $bPos->segment_km . '/' . $bPos->total_life_km);
        $this->check('ODOMETER_UPDATED logged for mounted tire', $acts($B, 'ODOMETER_UPDATED') === 1);
        $lowOdo = $svc->updateVehicleCurrentOdometer((int) $vehicle->id, 1000, $uid);
        $this->check('odometer cannot go backwards', ! $lowOdo['success']);

        $master = service('tireMasterService') ?? null;
        $cm = $master !== null ? $master->addActivityComment((string) $tire($B)->hash_id, 'Looks good', $uid) : ['success' => false];
        $this->check('T14 comment stored as COMMENT_ADDED', ($cm['success'] ?? false) === true && $acts($B, 'COMMENT_ADDED') === 1, json_encode($cm));

        // Failed reassign must report the install error. (Inside this harness the surrounding transaction is
        // nested, so the real atomic rollback is exercised separately by tire:assignment-selftest --atomic.)
        $beforeFail = $db->table('tire_assignments')->where('tire_id', $B)->countAllResults();
        $r10f = $svc->reassignTire((string) $rows[1]->hash_id, ['removed_date' => $today, 'removed_odometer' => 1800, 'removal_reason' => 'x', 'condition_after_removal' => 'USED_USABLE', 'vehicle_id' => $vehicle->id, 'position_id' => $pos('truck', '2-2L'), 'installed_date' => $today, 'installed_odometer' => 100], $uid);
        $this->check('T10 reassign with bad install data fails with message', ! $r10f['success'] && $has($r10f, 'Installed odometer cannot be less than the vehicle current odometer'), json_encode($r10f['errors'] ?? []));

        // T15 DB-level guard (true parallel requests are covered by lock order; the unique index is the backstop).
        // Runs last because a rejected query marks the surrounding transaction as failed.
        $tryInsert = function (int $tireId, int $vehicleId, int $positionId, string $asset) use ($db, $today): bool {
            try {
                $res = $db->query('INSERT INTO tire_assignments (hash_id, tire_id, vehicle_id, position_id, asset_type, status, installed_date, created_at, updated_at) VALUES (?,?,?,?,?,?,?,?,?)', [bin2hex(random_bytes(8)), $tireId, $vehicleId, $positionId, $asset, 'ACTIVE', $today, date('Y-m-d H:i:s'), date('Y-m-d H:i:s')]);

                return $res !== false;
            } catch (Throwable) {
                return false;
            }
        };
        $guard = $svc->assignTire([...$base, 'tire_id' => $B, 'vehicle_id' => $vehicle->id, 'position_id' => $pos('truck', '3-1R'), 'installed_odometer' => 2000], $uid);
        $this->check('T15 setup: fresh ACTIVE assignment created', $guard['success'] === true, json_encode($guard['errors'] ?? []));
        $occupiedPos = $pos('truck', '3-1R');
        $activeTireRow = $db->table('tire_assignments')->where('tire_id', $B)->where('status', 'ACTIVE')->get(1)->getRow();
        $this->check('T15 DB guard rejects a 2nd ACTIVE row for the same vehicle+position', $tryInsert($A, (int) $vehicle->id, $occupiedPos, 'truck') === false);
        $this->check('T15 DB guard rejects a 2nd ACTIVE row for the same tire', $tryInsert((int) $activeTireRow->tire_id, (int) $v2->id, $pos('truck', '5-1R'), 'truck') === false);
    }
    /**
     * R11 / T10 with REAL commits (no surrounding harness transaction), using one throwaway
     * tire. Everything created is deleted and the vehicle odometer is restored afterwards.
     */
    private function atomic(): void
    {
        $db = db_connect();
        $svc = new TireAssignmentService();
        $uid = (int) $db->table('users')->orderBy('id')->get(1)->getRow()->id;
        $today = date('Y-m-d');
        $vehicle = $db->table('vehicles')->where('plate_number', '3-78495')->get()->getRow();
        $odoBefore = $vehicle->current_odometer;
        $auditBefore = (int) ($db->query('SELECT COALESCE(MAX(id),0) AS m FROM audit_logs')->getRow()->m ?? 0);
        $row = $db->table('tires')->where('id', 5)->get()->getRowArray();
        unset($row['id']);
        $row = [...$row, 'hash_id' => substr(bin2hex(random_bytes(10)), 0, 20), 'serial_no' => 'ZZ-ATOMIC-' . random_int(1000, 9999), 'barcode' => null, 'qr_code' => null, 'qr_code_image' => null,
            'lifecycle_status' => 'AVAILABLE', 'condition_status' => 'NEW', 'is_active' => 1, 'total_life_km' => 0, 'received_date' => $today];
        $db->table('tires')->insert($row);
        $tireId = (int) $db->insertID();
        $pos = static fn (string $code): int => (int) $db->table('tire_positions')->where('asset_type', 'truck')->where('position_code', $code)->get()->getRow()->id;
        $count = static fn (string $t, array $w) => (int) $db->table($t)->where($w)->countAllResults();

        try {
            $svc->assignTire(['tire_id' => $tireId, 'vehicle_id' => $vehicle->id, 'position_id' => $pos('1-2R'), 'installed_date' => $today, 'installed_odometer' => 100, 'assignment_reason' => 'atomic'], $uid);
            $hash = (string) $db->table('tire_assignments')->where('tire_id', $tireId)->where('status', 'ACTIVE')->get()->getRow()->hash_id;

            $bad = $svc->reassignTire($hash, ['removed_date' => $today, 'removed_odometer' => 150, 'removal_reason' => 'x', 'condition_after_removal' => 'USED_USABLE',
                'vehicle_id' => $vehicle->id, 'position_id' => $pos('1-1L'), 'installed_date' => $today, 'installed_odometer' => 120], $uid);
            $a = $db->table('tire_assignments')->where('tire_id', $tireId)->get()->getResult();
            $t = $db->table('tires')->where('id', $tireId)->get()->getRow();
            $this->check('ATOMIC failed reassign reports an error', $bad['success'] === false);
            $this->check('ATOMIC failed reassign left the old assignment ACTIVE (nothing closed)', count($a) === 1 && $a[0]->status === 'ACTIVE' && (int) $a[0]->position_id === $pos('1-2R'));
            $this->check('ATOMIC tire still mounted, snapshot intact, life km unchanged', $t->lifecycle_status === 'IN_USE' && (int) $t->current_assignment_id === (int) $a[0]->id && (float) $t->total_life_km === 0.0);
            $this->check('ATOMIC vehicle odometer not advanced by the rolled-back removal', (float) $db->table('vehicles')->where('id', $vehicle->id)->get()->getRow()->current_odometer === 100.0);
            $this->check('ATOMIC no TIRE_REMOVED activity / no REMOVE audit row survived', $count('tire_activity_logs', ['tire_id' => $tireId, 'action_type' => 'TIRE_REMOVED']) === 0 && $count('audit_logs', ['entity_type' => 'Tire', 'entity_id' => $tireId, 'action' => 'REMOVE']) === 0);

            $good = $svc->reassignTire($hash, ['removed_date' => $today, 'removed_odometer' => 150, 'removal_reason' => 'Rotation', 'condition_after_removal' => 'USED_USABLE',
                'vehicle_id' => $vehicle->id, 'position_id' => $pos('1-1L'), 'installed_date' => $today, 'installed_odometer' => 150, 'assignment_reason' => 'ROTATION'], $uid);
            $a = $db->table('tire_assignments')->where('tire_id', $tireId)->orderBy('id')->get()->getResult();
            $this->check('ATOMIC valid reassign: old CLOSED (50 km) + new ACTIVE', $good['success'] === true && count($a) === 2 && $a[0]->status === 'CLOSED' && (float) $a[0]->segment_km === 50.0 && $a[1]->status === 'ACTIVE' && (int) $a[1]->position_id === $pos('1-1L'), json_encode($good['errors'] ?? []));
            $this->check('ATOMIC REASSIGN audit row written after commit', $count('audit_logs', ['entity_type' => 'Tire', 'entity_id' => $tireId, 'action' => 'REASSIGN']) === 1);
        } finally {
            $db->query('DELETE FROM audit_logs WHERE id > ?', [$auditBefore]);
            $db->table('tire_activity_logs')->where('tire_id', $tireId)->delete();
            $db->table('tire_status_history')->where('tire_id', $tireId)->delete();
            $db->table('tire_assignments')->where('tire_id', $tireId)->delete();
            $db->table('tires')->where('id', $tireId)->delete();
            $db->table('vehicles')->where('id', $vehicle->id)->update(['current_odometer' => $odoBefore]);
            $this->check('ATOMIC cleanup: vehicle odometer restored, temp rows removed', $db->table('tires')->where('id', $tireId)->countAllResults() === 0 && ($db->table('vehicles')->where('id', $vehicle->id)->get()->getRow()->current_odometer === $odoBefore));
        }

        CLI::newLine();
        CLI::write(sprintf('RESULT: %d passed, %d failed', $this->passed, $this->failed), $this->failed === 0 ? 'green' : 'red');
    }

    private function check(string $name, bool $ok, string $detail = ''): void
    {
        if ($ok) {
            $this->passed++;
            CLI::write('  PASS  ' . $name, 'green');
        } else {
            $this->failed++;
            CLI::write('  FAIL  ' . $name . ($detail !== '' ? '  -> ' . $detail : ''), 'red');
        }
    }
}
