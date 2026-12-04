<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Renames the persisted Tire Master group grants to the scoped permission IDs. */
final class RenameTireMasterPermissionIds extends Migration
{
    private const PERMISSION_MAP = [
        'tiremaster.view' => 'tire.master.view',
        'tiremaster.create' => 'tire.master.create',
        'tiremaster.edit' => 'tire.master.edit',
        'tiremaster.delete' => 'tire.master.delete',
    ];

    public function up(): void
    {
        $this->renamePermissions(self::PERMISSION_MAP);
    }

    public function down(): void
    {
        $this->renamePermissions(array_flip(self::PERMISSION_MAP));
    }

    /** Replace legacy IDs in the persisted AuthGroups permission matrix. */
    private function renamePermissions(array $permissionMap): void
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
            return;
        }

        $matrix = @unserialize($setting->value, ['allowed_classes' => false]);
        if (! is_array($matrix)) {
            return;
        }

        $changed = false;
        foreach ($matrix as &$permissions) {
            if (! is_array($permissions)) {
                continue;
            }

            foreach ($permissionMap as $oldPermission => $newPermission) {
                if (! in_array($oldPermission, $permissions, true)) {
                    continue;
                }

                $permissions = array_values(array_filter(
                    $permissions,
                    static fn ($permission): bool => $permission !== $oldPermission
                ));
                if (! in_array($newPermission, $permissions, true)) {
                    $permissions[] = $newPermission;
                }
                $changed = true;
            }
        }
        unset($permissions);

        if ($changed) {
            $this->db->table('settings')->where('id', $setting->id)->update([
                'value' => serialize($matrix),
                'type' => 'array',
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }
}
