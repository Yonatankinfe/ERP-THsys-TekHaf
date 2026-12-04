<?php

declare(strict_types=1);

namespace App\Modules\Tire\Constants;

/** Permission identifiers accepted for the tire management dashboard. */
final class TireDashboardPermissions
{
    public const VIEW = 'tire_dashboard_view';
    public const REPORT = 'tire.report';

    /**
     * Keep the legacy underscore permission working alongside the dotted
     * tire.report permission used by the tire module.
     */
    public static function allows(?object $user): bool
    {
        if ($user === null) {
            return false;
        }

        if (method_exists($user, 'hasPermission')
            && ($user->hasPermission(self::REPORT) || $user->hasPermission(self::VIEW))) {
            return true;
        }

        if (method_exists($user, 'can') && $user->can(self::REPORT)) {
            return true;
        }

        $matrix = function_exists('setting') ? setting('AuthGroups.matrix') : null;
        if (! is_array($matrix)) {
            $matrix = config('AuthGroups')->matrix ?? [];
        }

        foreach ($matrix as $group => $permissions) {
            if (! is_array($permissions)
                || (! in_array(self::REPORT, $permissions, true) && ! in_array(self::VIEW, $permissions, true))) {
                continue;
            }

            if (method_exists($user, 'inGroup') && $user->inGroup((string) $group)) {
                return true;
            }
        }

        return false;
    }
}
