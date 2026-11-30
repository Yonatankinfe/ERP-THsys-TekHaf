<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Allows Maintenance Managers to forward reviewed inspections to final approval. */
final class GrantMaintenanceManagerTireInspectionForward extends Migration
{
    private const GROUP = 'maintenance_manager';
    private const PERMISSION = 'tire.inspection.submit_for_approval';

    public function up(): void
    {
        if (! $this->db->tableExists('settings')) return;

        $class = get_class(config('AuthGroups'));
        $builder = $this->db->table('settings')->where('class', $class)->where('key', 'matrix');
        if ($this->db->fieldExists('context', 'settings')) $builder->where('context', null);
        $setting = $builder->get()->getRow();
        if ($setting === null || ! is_string($setting->value)) return;

        $matrix = @unserialize($setting->value, ['allowed_classes' => false]);
        if (! is_array($matrix)) return;

        $grants = $matrix[self::GROUP] ?? [];
        if (! is_array($grants) || in_array(self::PERMISSION, $grants, true)) return;

        $grants[] = self::PERMISSION;
        $matrix[self::GROUP] = $grants;
        $this->db->table('settings')->where('id', $setting->id)->update([
            'value' => serialize($matrix),
            'type' => 'array',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function down(): void
    {
        // Keep the Garage Head forwarding grant on rollback.
    }
}
