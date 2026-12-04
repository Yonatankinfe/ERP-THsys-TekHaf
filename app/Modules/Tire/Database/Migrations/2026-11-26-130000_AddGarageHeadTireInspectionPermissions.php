<?php

declare(strict_types=1);

namespace App\Modules\Tire\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Adds granular Garage Head review permissions to persisted Shield settings. */
final class AddGarageHeadTireInspectionPermissions extends Migration
{
    private const PERMISSIONS = [
        'tire.inspection.view_inspected' => 'Can view inspected tires and inspection findings',
        'tire.inspection.submit_for_approval' => 'Can submit inspected tires for approval',
        'tire.inspection.reject' => 'Can reject inspected tires',
    ];

    private const GROUP_GRANTS = [
        'garage_head' => [
            'tire.inspection.view_inspected',
            'tire.inspection.submit_for_approval',
            'tire.inspection.reject',
        ],
        'superadmin' => [
            'tire.inspection.view_inspected',
            'tire.inspection.submit_for_approval',
            'tire.inspection.reject',
        ],
    ];

    private const GROUP_REVOKES = [
        'garage_head' => [
            'inspection_requests.approve',
            'inspection_requests.reject',
        ],
    ];

    public function up(): void
    {
        if (! $this->db->tableExists('settings')) return;

        $class = get_class(config('AuthGroups'));
        $this->addPermissions($class);
        $this->addGroupGrants($class);
    }

    public function down(): void
    {
        // Keep review permissions and grants so existing review activity stays accessible.
    }

    private function addPermissions(string $class): void
    {
        $setting = $this->setting($class, 'permissions');
        if ($setting === null || ! is_string($setting->value)) return;
        $permissions = @unserialize($setting->value, ['allowed_classes' => false]);
        if (! is_array($permissions)) return;

        $changed = false;
        foreach (self::PERMISSIONS as $name => $description) {
            if (! array_key_exists($name, $permissions)) {
                $permissions[$name] = $description;
                $changed = true;
            }
        }
        if ($changed) $this->save($setting->id, $permissions);
    }

    private function addGroupGrants(string $class): void
    {
        $setting = $this->setting($class, 'matrix');
        if ($setting === null || ! is_string($setting->value)) return;
        $matrix = @unserialize($setting->value, ['allowed_classes' => false]);
        if (! is_array($matrix)) return;

        $changed = false;
        foreach (self::GROUP_REVOKES as $group => $permissions) {
            if (! isset($matrix[$group]) || ! is_array($matrix[$group])) continue;
            $remaining = array_values(array_diff($matrix[$group], $permissions));
            if (count($remaining) !== count($matrix[$group])) {
                $matrix[$group] = $remaining;
                $changed = true;
            }
        }
        foreach (self::GROUP_GRANTS as $group => $permissions) {
            if (! isset($matrix[$group]) || ! is_array($matrix[$group])) continue;
            foreach ($permissions as $permission) {
                if (! in_array($permission, $matrix[$group], true)) {
                    $matrix[$group][] = $permission;
                    $changed = true;
                }
            }
        }
        if ($changed) $this->save($setting->id, $matrix);
    }

    private function setting(string $class, string $key): ?object
    {
        $builder = $this->db->table('settings')->where('class', $class)->where('key', $key);
        if ($this->db->fieldExists('context', 'settings')) $builder->where('context', null);
        return $builder->get()->getRow();
    }

    private function save(int|string $id, array $value): void
    {
        $this->db->table('settings')->where('id', $id)->update([
            'value' => serialize($value),
            'type' => 'array',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
