<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use App\Modules\Tire\Constants\TireRequestPermissions as P;
use CodeIgniter\Database\Migration;

/** Adds driver request permissions to existing Shield group settings without replacing grants. */
final class GrantTireRequestPermissions extends Migration
{
    private const GROUP_GRANTS = [
        'employee_user' => P::SELF_SERVICE,
        'transport_operation_manager' => P::STAFF,
        'transport_operation_officer' => [P::INSPECT],
        'maintenance_manager' => [P::INSPECT],
        'maintenance_team_manager' => [P::INSPECT],
        'maintenance_team_leader' => [P::INSPECT],
        'mechanic' => [P::INSPECT],
        'superadmin' => P::STAFF,
    ];

    public function up(): void
    {
        if (! $this->db->tableExists('settings')) return;

        $builder = $this->db->table('settings')
            ->where('class', get_class(config('AuthGroups')))
            ->where('key', 'matrix');
        if ($this->db->fieldExists('context', 'settings')) $builder->where('context', null);
        $setting = $builder->get()->getRow();
        if ($setting === null || ! is_string($setting->value)) return;

        $matrix = @unserialize($setting->value, ['allowed_classes' => false]);
        if (! is_array($matrix)) return;

        $changed = false;
        foreach (self::GROUP_GRANTS as $group => $permissions) {
            if (! isset($matrix[$group]) || ! is_array($matrix[$group])) continue;
            foreach ($permissions as $permission) {
                if (! in_array($permission, $matrix[$group], true)) {
                    $matrix[$group][] = $permission;
                    $changed = true;
                }
            }
        }

        if ($changed) {
            $this->db->table('settings')->where('id', $setting->id)->update([
                'value' => serialize($matrix),
                'type' => 'array',
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    public function down(): void
    {
        // Existing permission grants are retained during rollback.
    }
}
