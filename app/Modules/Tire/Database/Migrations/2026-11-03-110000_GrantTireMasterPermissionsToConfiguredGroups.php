<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use App\Modules\Tire\Constants\TireMasterPermissions;
use CodeIgniter\Database\Migration;

/** Keeps persisted Shield group permissions in sync with Tire Master defaults. */
final class GrantTireMasterPermissionsToConfiguredGroups extends Migration
{
    private const TIRE_PERMISSION_PREFIXES = [
        'tirepolicy.',
        'tireposition.',
        'tireservicelocation.',
        'tirebrand.',
        'tirebrandcategory.',
        'tirespecification.',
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

        $record = $builder->get()->getRow();
        if ($record === null || ! is_string($record->value)) {
            return;
        }

        $matrix = @unserialize($record->value, ['allowed_classes' => false]);
        if (! is_array($matrix)) {
            return;
        }

        $changed = false;
        foreach ($matrix as &$permissions) {
            if (! is_array($permissions)) {
                continue;
            }

            $view = $this->hasTirePermission($permissions, 'view');
            $edit = $this->hasTirePermission($permissions, 'edit');
            $delete = $this->hasTirePermission($permissions, 'delete');

            $grants = [];
            if ($view || $edit || $delete) {
                $grants[] = TireMasterPermissions::VIEW;
            }
            if ($edit || $delete) {
                $grants[] = TireMasterPermissions::CREATE;
                $grants[] = TireMasterPermissions::EDIT;
            }
            if ($delete) {
                $grants[] = TireMasterPermissions::DELETE;
            }

            foreach ($grants as $grant) {
                if (! in_array($grant, $permissions, true)) {
                    $permissions[] = $grant;
                    $changed = true;
                }
            }
        }
        unset($permissions);

        if (! $changed) {
            return;
        }

        $this->db->table('settings')->where('id', $record->id)->update([
            'value' => serialize($matrix),
            'type' => 'array',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function down(): void
    {
        // Permission grants are retained to avoid removing intentional access changes.
    }

    /** Whether a persisted group has the requested action on any Tire settings resource. */
    private function hasTirePermission(array $permissions, string $action): bool
    {
        foreach ($permissions as $permission) {
            if (! is_string($permission)) {
                continue;
            }

            foreach (self::TIRE_PERMISSION_PREFIXES as $prefix) {
                if (str_starts_with($permission, $prefix)
                    && (str_ends_with($permission, '.' . $action) || str_ends_with($permission, '.*'))) {
                    return true;
                }
            }
        }

        return false;
    }
}
