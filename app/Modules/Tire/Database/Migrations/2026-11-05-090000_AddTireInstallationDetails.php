<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Stores the current installation snapshot on an installed tire record. */
final class AddTireInstallationDetails extends Migration
{
    public function up(): void
    {
        if (! $this->db->tableExists('tires')) {
            return;
        }

        $fields = [];
        if (! $this->db->fieldExists('current_vehicle_id', 'tires')) {
            $fields['current_vehicle_id'] = ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true];
        }
        if (! $this->db->fieldExists('current_position_id', 'tires')) {
            $fields['current_position_id'] = ['type' => 'INT', 'constraint' => 9, 'unsigned' => true, 'null' => true];
        }
        if (! $this->db->fieldExists('installed_date', 'tires')) {
            $fields['installed_date'] = ['type' => 'DATE', 'null' => true];
        }
        if (! $this->db->fieldExists('installed_odometer_km', 'tires')) {
            $fields['installed_odometer_km'] = ['type' => 'DECIMAL', 'constraint' => '14,2', 'unsigned' => true, 'null' => true];
        }

        if ($fields !== []) {
            $this->forge->addColumn('tires', $fields);
        }
    }

    public function down(): void
    {
        if (! $this->db->tableExists('tires')) {
            return;
        }

        foreach (['installed_odometer_km', 'installed_date', 'current_position_id', 'current_vehicle_id'] as $field) {
            if ($this->db->fieldExists($field, 'tires')) {
                $this->forge->dropColumn('tires', $field);
            }
        }
    }
}
