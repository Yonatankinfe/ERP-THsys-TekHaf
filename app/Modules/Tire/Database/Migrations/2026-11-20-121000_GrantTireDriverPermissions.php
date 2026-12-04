<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use App\Modules\Tire\Constants\TireAssignmentPermissions as P;
use CodeIgniter\Database\Migration;

/** Add driver assignment grants to existing groups without replacing permission matrices. */
final class GrantTireDriverPermissions extends Migration
{
    private const GROUP_GRANTS = [
        'superadmin' => [P::OVERRIDE_DRIVER, P::CHANGE_DRIVER],
        'transport_operation_manager' => [P::OVERRIDE_DRIVER, P::CHANGE_DRIVER],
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
        // Leave grants in place during rollback to avoid revoking user access.
    }
}
