<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;
use RuntimeException;

/** Stores BSC unit references and historical unit labels for tire policy values. */
final class AddBscUnitsToTirePolicyParameters extends Migration
{
    public function up(): void
    {
        if (! $this->db->tableExists('bsc_units')) {
            throw new RuntimeException('The BSC units table must exist before adding Tire Policy units.');
        }

        $unitFields = [
            'unit_id' => [
                'type'       => 'BIGINT',
                'constraint' => 20,
                'unsigned'   => true,
                'null'       => true,
            ],
            'unit_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 120,
                'null'       => true,
            ],
            'unit_symbol' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
            ],
        ];

        foreach (['tire_policy_parameters', 'tire_policy_parameter_history'] as $table) {
            if (! $this->db->tableExists($table)) {
                continue;
            }

            $missingFields = array_filter(
                $unitFields,
                fn (array $field, string $name): bool => ! $this->db->fieldExists($name, $table),
                ARRAY_FILTER_USE_BOTH
            );

            if ($missingFields !== []) {
                $this->forge->addColumn($table, $missingFields);
            }
        }

        if ($this->db->tableExists('tire_policy_parameters')
            && $this->db->fieldExists('unit_id', 'tire_policy_parameters')) {
            $this->forge->addForeignKey(
                'unit_id',
                'bsc_units',
                'id',
                'CASCADE',
                'SET NULL',
                'fk_tire_policy_parameters_bsc_unit'
            );
            $this->forge->processIndexes('tire_policy_parameters');

            // Attach an existing BSC unit to legacy seeded numeric policies
            // when their names already end with that unit's name or symbol.
            $parameters = $this->db->table('tire_policy_parameters')
                ->select('id, parameter_name')
                ->where('value_number IS NOT NULL', null, false)
                ->where('unit_id', null)
                ->get()
                ->getResultArray();

            foreach ($parameters as $parameter) {
                if (preg_match('/\(([^)]+)\)\s*$/u', (string) $parameter['parameter_name'], $matches) !== 1) {
                    continue;
                }

                $unitNameOrSymbol = trim($matches[1]);
                $unit = $this->db->query(
                    'SELECT id, name, symbol
                     FROM bsc_units
                     WHERE deleted_at IS NULL
                       AND (LOWER(symbol) = LOWER(?) OR LOWER(name) = LOWER(?))
                     ORDER BY is_active DESC, sort_order ASC
                     LIMIT 1',
                    [$unitNameOrSymbol, $unitNameOrSymbol]
                )->getRowArray();

                if ($unit !== null) {
                    $this->db->table('tire_policy_parameters')
                        ->where('id', $parameter['id'])
                        ->update([
                            'unit_id'     => $unit['id'],
                            'unit_name'   => $unit['name'],
                            'unit_symbol' => $unit['symbol'],
                        ]);
                }
            }
        }
    }

    public function down(): void
    {
        if ($this->db->tableExists('tire_policy_parameters')
            && $this->db->fieldExists('unit_id', 'tire_policy_parameters')) {
            $this->forge->dropForeignKey(
                'tire_policy_parameters',
                'fk_tire_policy_parameters_bsc_unit'
            );
        }

        foreach (['tire_policy_parameter_history', 'tire_policy_parameters'] as $table) {
            if (! $this->db->tableExists($table)) {
                continue;
            }

            foreach (['unit_symbol', 'unit_name', 'unit_id'] as $field) {
                if ($this->db->fieldExists($field, $table)) {
                    $this->forge->dropColumn($table, $field);
                }
            }
        }
    }
}
