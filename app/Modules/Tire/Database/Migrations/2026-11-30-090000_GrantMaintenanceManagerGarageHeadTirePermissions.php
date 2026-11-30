<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Gives Maintenance Managers the Garage Head permissions in the tire workflow. */
final class GrantMaintenanceManagerGarageHeadTirePermissions extends Migration
{
    private const GROUP = 'maintenance_manager';

    private const GRANTS = [
        'tire.inspection.view_inspected',
        'tire.inspection.submit_for_approval',
        'tire.inspection.reject',
    ];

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
        if (! is_array($grants)) return;

        $changed = false;
        foreach (self::GRANTS as $permission) {
            if (! in_array($permission, $grants, true)) {
                $grants[] = $permission;
                $changed = true;
            }
        }

        if (! $changed) return;
        $matrix[self::GROUP] = $grants;
        $this->db->table('settings')->where('id', $setting->id)->update([
            'value' => serialize($matrix),
            'type' => 'array',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function down(): void
    {
        // Keep additive tire workflow permissions on rollback.
    }
}
