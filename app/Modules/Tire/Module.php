<?php

declare(strict_types=1);

namespace App\Modules\Tire;

use App\Modules\Tire\Constants\TireBrandCategoryPermissions;
use App\Modules\Tire\Constants\TireBrandPermissions;
use App\Modules\Tire\Constants\TirePolicyPermissions;
use App\Modules\Tire\Constants\TirePositionPermissions;
use App\Modules\Tire\Constants\TireServiceLocationPermissions;
use App\Modules\Tire\Constants\TireSpecificationPermissions;
use Bonfire\Core\BaseModule;
use Bonfire\Menus\MenuItem;

/** Registers tire settings in the shared admin sidebar. */
final class Module extends BaseModule
{
    public function initAdmin(): void
    {
        $user = auth()->user();
        if ($user === null) {
            return;
        }

        $canViewSettings = $user->can(
            TirePolicyPermissions::VIEW,
            TirePolicyPermissions::EDIT,
            TirePolicyPermissions::DELETE,
            TirePositionPermissions::VIEW,
            TirePositionPermissions::EDIT,
            TirePositionPermissions::DELETE,
            TireServiceLocationPermissions::VIEW,
            TireServiceLocationPermissions::EDIT,
            TireServiceLocationPermissions::DELETE,
            TireBrandPermissions::VIEW,
            TireBrandPermissions::EDIT,
            TireBrandPermissions::DELETE,
            TireBrandCategoryPermissions::VIEW,
            TireBrandCategoryPermissions::EDIT,
            TireBrandCategoryPermissions::DELETE,
            TireSpecificationPermissions::VIEW,
            TireSpecificationPermissions::EDIT,
            TireSpecificationPermissions::DELETE
        );

        if (! $canViewSettings) {
            return;
        }

        $item = new MenuItem([
            'title' => 'Tire Settings',
            'namedRoute' => 'tire-policy-settings',
            'fontAwesomeIcon' => 'fas fa-tire',
            'permission' => '',
        ]);

        service('menus')->menu('sidebar')->collection('settings')->addItem($item);
    }
}
