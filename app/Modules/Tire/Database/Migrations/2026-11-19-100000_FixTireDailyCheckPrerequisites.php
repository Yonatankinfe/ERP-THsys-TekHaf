<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use App\Modules\Tire\Database\Seeds\TirePositionSeeder;
use CodeIgniter\Database\Migration;
use Throwable;

/**
 * Idempotent prerequisites for the Driver Daily Check module.
 *
 *  - restores the standard truck 1-1L position and seeds trailer / spare positions;
 *  - adds vehicles.current_odometer when a fresh database does not have it yet;
 *  - repairs the corrupt policy rows (km values with currency / hours units);
 *  - adds a unique key on inventory_number_tracker(type, year) so concurrent
 *    TDC / TRQ numbering can use SELECT ... FOR UPDATE safely.
 *
 * Every policy change is archived in tire_policy_parameter_history first.
 */
final class FixTireDailyCheckPrerequisites extends Migration
{
    public function up(): void
    {
        $this->restoreAndSeedPositions();
        $this->addVehicleOdometer();
        $this->repairPolicyParameters();
        $this->addNumberTrackerUniqueKey();
    }

    public function down(): void
    {
        // Operational fixes and seeded positions are intentionally kept.
    }

    private function restoreAndSeedPositions(): void
    {
        if (! $this->db->tableExists('tire_positions')) {
            return;
        }

        (new TirePositionSeeder(config('Database'), $this->db))->run();

        $active = $this->db->table('tire_positions')
            ->where('asset_type', 'truck')
            ->where('position_code', '1-1L')
            ->where('is_active', 1)
            ->where('deleted_at', null)
            ->countAllResults();

        if ($active === 0) {
            $row = $this->db->table('tire_positions')
                ->where('asset_type', 'truck')
                ->where('position_code', '1-1L')
                ->get()->getRow();

            if ($row !== null) {
                $this->db->table('tire_positions')->where('id', $row->id)->update([
                    'deleted_at' => null,
                    'is_active'  => 1,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }
        }
    }

    private function addVehicleOdometer(): void
    {
        if (! $this->db->tableExists('vehicles') || $this->db->fieldExists('current_odometer', 'vehicles')) {
            return;
        }

        $this->db->query('ALTER TABLE `vehicles` ADD COLUMN `current_odometer` DECIMAL(12,2) NULL AFTER `engine_number`');
    }

    private function repairPolicyParameters(): void
    {
        if (! $this->db->tableExists('tire_policy_parameters')) {
            return;
        }

        $kmUnit = $this->ensureKilometreUnit();

        // id 8: premium brand total life was 900000 birr, must be a km value.
        $row = $this->db->table('tire_policy_parameters')->where('id', 8)->get()->getRow();
        if ($row !== null) {
            $needsValue = (float) $row->value_number !== 100000.0;
            $needsUnit  = (int) ($row->unit_id ?? 0) !== (int) ($kmUnit->id ?? 0)
                || (string) ($row->unit_name ?? '') !== 'kilometer';

            if ($needsValue || $needsUnit) {
                $this->archivePolicy($row);
                $this->db->table('tire_policy_parameters')->where('id', 8)->update([
                    'value_number' => 100000,
                    'unit_id'      => $kmUnit->id ?? null,
                    'unit_name'    => 'kilometer',
                    'unit_symbol'  => 'km',
                    'updated_at'   => date('Y-m-d H:i:s'),
                ]);
            }
        }

        // id 9: china brand truck limit is a distance, not hours.
        $row = $this->db->table('tire_policy_parameters')->where('id', 9)->get()->getRow();
        if ($row !== null && ((int) ($row->unit_id ?? 0) !== (int) ($kmUnit->id ?? 0) || (string) ($row->unit_name ?? '') !== 'kilometer')) {
            $this->archivePolicy($row);
            $this->db->table('tire_policy_parameters')->where('id', 9)->update([
                'unit_id'     => $kmUnit->id ?? null,
                'unit_name'   => 'kilometer',
                'unit_symbol' => 'km',
                'updated_at'  => date('Y-m-d H:i:s'),
            ]);
        }

        // id 12: allowed tire service locations was accidentally soft deleted.
        $row = $this->db->table('tire_policy_parameters')->where('id', 12)->get()->getRow();
        if ($row !== null && $row->deleted_at !== null) {
            $this->archivePolicy($row);
            $this->db->table('tire_policy_parameters')->where('id', 12)->update([
                'deleted_at' => null,
                'is_active'  => 1,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }

        // id 1: parameter_code '34' / name 'test' is soft deleted but still active.
        $row = $this->db->table('tire_policy_parameters')->where('id', 1)->get()->getRow();
        if ($row !== null && (int) $row->is_active === 1) {
            $this->archivePolicy($row);
            $this->db->table('tire_policy_parameters')->where('id', 1)->update([
                'is_active'  => 0,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    private function ensureKilometreUnit(): ?object
    {
        if (! $this->db->tableExists('bsc_units')) {
            return null;
        }

        $unit = $this->db->table('bsc_units')
            ->groupStart()
                ->where('name', 'kilometer')
                ->orWhere('symbol', 'km')
            ->groupEnd()
            ->where('deleted_at', null)
            ->get()->getRow();

        if ($unit !== null) {
            return $unit;
        }

        $this->db->table('bsc_units')->insert([
            'name'        => 'kilometer',
            'symbol'      => 'km',
            'description' => 'Distance in kilometres',
            'sort_order'  => 0,
            'is_active'   => 1,
            'created_at'  => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);

        return $this->db->table('bsc_units')->where('id', $this->db->insertID())->get()->getRow();
    }

    private function archivePolicy(object $row): void
    {
        if (! $this->db->tableExists('tire_policy_parameter_history')) {
            return;
        }

        try {
            $this->db->table('tire_policy_parameter_history')->insert([
                'source_parameter_id' => $row->id,
                'parameter_code'      => $row->parameter_code,
                'parameter_name'      => $row->parameter_name,
                'value_number'        => $row->value_number,
                'value_text'          => $row->value_text,
                'unit_id'             => $row->unit_id,
                'unit_name'           => $row->unit_name,
                'unit_symbol'         => $row->unit_symbol,
                'effective_date'      => $row->effective_date,
                'description'         => $row->description,
                'is_active'           => (int) $row->is_active,
                'changed_by'          => null,
                'changed_at'          => date('Y-m-d H:i:s'),
            ]);
        } catch (Throwable $exception) {
            log_message('error', 'Tire policy archive during prerequisite fix failed: {message}', ['message' => $exception->getMessage()]);
        }
    }

    private function addNumberTrackerUniqueKey(): void
    {
        if (! $this->db->tableExists('inventory_number_tracker')) {
            return;
        }

        $duplicates = $this->db->query(
            'SELECT type, year, COUNT(*) AS total FROM `inventory_number_tracker` GROUP BY type, year HAVING total > 1'
        )->getResult();

        if ($duplicates !== []) {
            log_message('warning', 'inventory_number_tracker has duplicate (type, year) rows; unique key was not added.');

            return;
        }

        $index = $this->db->query("SHOW INDEX FROM `inventory_number_tracker` WHERE Key_name = 'uq_number_tracker_type_year'")->getRow();
        if ($index === null) {
            $this->db->query('ALTER TABLE `inventory_number_tracker` ADD UNIQUE KEY `uq_number_tracker_type_year` (`type`, `year`)');
        }
    }
}
