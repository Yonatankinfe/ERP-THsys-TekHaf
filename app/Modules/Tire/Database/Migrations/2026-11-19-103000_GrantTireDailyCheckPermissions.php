<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use App\Modules\Tire\Constants\TireDailyCheckPermissions;
use CodeIgniter\Database\Migration;

/** Grants Driver Daily Check permissions in persisted Shield settings, when present. */
final class GrantTireDailyCheckPermissions extends Migration
{
    private const GROUP_GRANTS = [
        'superadmin'                    => true,
        'transport_operation_manager'   => true,
        'transport_operation_officer'   => false,
        'maintenance_manager'           => false,
        'maintenance_officer'           => false,
        'mechanic'                      => false,
        'auditor'                       => false,
    ];

    public function up(): void
    {
        if (! $this->db->tableExists('settings')) {
            return;
        }

        $builder = $this->db->table('settings')
            ->where('class', get_class(config('AuthGroups')))
            ->where('key', 'matrix');
        if ($this->db->fieldExists('context', 'settings')) {
            $builder->where('context', null);
        }

        $setting = $builder->get()->getRow();
        if ($setting === null || ! is_string($setting->value)) {
            // The project uses AuthGroups::$matrix directly; the config file is
            // already granted by this module's deployment change. Nothing to persist.
            return;
        }

        $matrix = @unserialize($setting->value, ['allowed_classes' => false]);
        if (! is_array($matrix)) {
            return;
        }

        $changed = false;
        foreach (self::GROUP_GRANTS as $group => $fullAccess) {
            if (! isset($matrix[$group]) || ! is_array($matrix[$group])) {
                continue;
            }

            $grants = $fullAccess
                ? TireDailyCheckPermissions::ALL
                : [TireDailyCheckPermissions::VIEW];

            foreach ($grants as $permission) {
                if (! in_array($permission, $matrix[$group], true)) {
                    $matrix[$group][] = $permission;
                    $changed = true;
                }
            }
        }

        if ($changed) {
            $this->db->table('settings')->where('id', $setting->id)->update([
                'value'      => serialize($matrix),
                'type'       => 'array',
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    public function down(): void
    {
        // Grants are intentionally kept.
    }
}
