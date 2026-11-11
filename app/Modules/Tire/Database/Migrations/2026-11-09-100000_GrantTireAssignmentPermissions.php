<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use App\Modules\Tire\Constants\TireAssignmentPermissions;
use CodeIgniter\Database\Migration;

/** Adds tire assignment permissions to existing Shield group settings without replacing grants. */
final class GrantTireAssignmentPermissions extends Migration
{
    private const GROUP_GRANTS = [
        'superadmin' => ['all'],
        'admin' => ['all'],
        'developer' => ['all'],
        'transport_operation_manager' => ['all'],
        'transport_operation_officer' => ['operate'],
        'maintenance_team_manager' => ['all'],
        'mechanic' => ['operate'],
        'maintenance_officer' => ['operate'],
        'maintenance_team_leader' => ['operate'],
        'store_keeper' => ['read'],
        'store_controller' => ['read'],
        'auditor' => ['read'],
    ];

    private const ALL = [
        TireAssignmentPermissions::VIEW,
        TireAssignmentPermissions::CREATE,
        TireAssignmentPermissions::REMOVE,
        TireAssignmentPermissions::REASSIGN,
        TireAssignmentPermissions::ACTIVITY_VIEW,
        TireAssignmentPermissions::ACTIVITY_COMMENT,
        TireAssignmentPermissions::VEHICLE_CARD_VIEW,
    ];

    private const OPERATE = [
        TireAssignmentPermissions::VIEW,
        TireAssignmentPermissions::CREATE,
        TireAssignmentPermissions::REMOVE,
        TireAssignmentPermissions::ACTIVITY_VIEW,
        TireAssignmentPermissions::ACTIVITY_COMMENT,
        TireAssignmentPermissions::VEHICLE_CARD_VIEW,
    ];

    private const READ = [
        TireAssignmentPermissions::VIEW,
        TireAssignmentPermissions::ACTIVITY_VIEW,
        TireAssignmentPermissions::VEHICLE_CARD_VIEW,
    ];

    public function up(): void
    {
        if (! $this->db->tableExists('settings')) return;
        $builder = $this->db->table('settings')->where('class', get_class(config('AuthGroups')))->where('key', 'matrix');
        if ($this->db->fieldExists('context', 'settings')) $builder->where('context', null);
        $setting = $builder->get()->getRow();
        if ($setting === null || ! is_string($setting->value)) return;
        $matrix = @unserialize($setting->value, ['allowed_classes' => false]);
        if (! is_array($matrix)) return;

        $changed = false;
        foreach (self::GROUP_GRANTS as $group => $grantType) {
            if (! isset($matrix[$group]) || ! is_array($matrix[$group])) continue;
            $permissions = match ($grantType[0]) {
                'all' => self::ALL,
                'operate' => self::OPERATE,
                default => self::READ,
            };
            foreach ($permissions as $permission) {
                if (! in_array($permission, $matrix[$group], true)) {
                    $matrix[$group][] = $permission;
                    $changed = true;
                }
            }
        }
        if ($changed) $this->db->table('settings')->where('id', $setting->id)->update(['value' => serialize($matrix), 'type' => 'array', 'updated_at' => date('Y-m-d H:i:s')]);
    }

    public function down(): void
    {
        // Existing group grants are kept in place so permission migrations never revoke access.
    }
}
