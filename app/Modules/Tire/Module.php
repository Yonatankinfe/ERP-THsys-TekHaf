<?php

declare(strict_types=1);

namespace App\Modules\Tire;

use App\Modules\Tire\Constants\TireBrandCategoryPermissions;
use App\Modules\Tire\Constants\TireBrandPermissions;
use App\Modules\Tire\Constants\TirePolicyPermissions;
use App\Modules\Tire\Constants\TirePositionPermissions;
use App\Modules\Tire\Constants\TireServiceLocationPermissions;
use App\Modules\Tire\Constants\TireSpecificationPermissions;
use App\Modules\Tire\Constants\TireRequestPermissions as TireRequestPermission;
use App\Modules\Tire\Services\TireAccessService;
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

        $access = new TireAccessService();
        $userId = (int) ($user->id ?? 0);
        $canUseDriverPortal = $access->canAccessTireModule($userId)
            && ($access->canViewAll($userId) || $access->hasPermission($userId, TireRequestPermission::VIEW));
        $canInspectRequests = $access->canInspectRequests($userId);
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

        $hasActiveTireAssignment = $access->hasActiveTireAssignmentForUser($userId);
        $useFlatTireLinks = ($canUseDriverPortal || $canInspectRequests)
            && (! $canViewSettings || $hasActiveTireAssignment);

        if ($useFlatTireLinks) {
            $sidebar = service('menus')->menu('sidebar');
            $content = $sidebar->collection('content')
                ?? $sidebar->createCollection('content', 'Content');
            if ($canUseDriverPortal) {
                $content->addItem(new MenuItem([
                    'title' => 'Tires',
                    'namedRoute' => 'tire-my-requests',
                    'fontAwesomeIcon' => 'fas fa-dot-circle',
                    'permission' => '',
                ]));
            }
            if ($canInspectRequests) {
                $content->addItem(new MenuItem([
                    'title' => 'Inspection Queue (' . $access->pendingInspectionCount() . ')',
                    'namedRoute' => 'tire-inspection-queue',
                    'fontAwesomeIcon' => 'fas fa-clipboard-check',
                    'permission' => '',
                ]));
            }
        } elseif ($canUseDriverPortal || $canInspectRequests) {
            $sidebar = service('menus')->menu('sidebar');
            $tireMenu = $sidebar->collection('tires')
                ?? $sidebar->createCollection('tires', 'Tires');
            $tireMenu->setFontAwesomeIcon('fas fa-dot-circle')->setCollapsible();

            if ($canUseDriverPortal) {
                $myRequests = new MenuItem([
                    'title' => ($access->canViewAll($userId) ? 'Tire Requests (' : 'My Tire Requests (') . $access->openRequestCount($userId) . ')',
                    'namedRoute' => 'tire-my-requests',
                    'fontAwesomeIcon' => 'fas fa-clipboard-list',
                    'permission' => '',
                ]);
                $tireMenu->addItem($myRequests);

                if ($access->hasPermission($userId, TireRequestPermission::CREATE)) {
                    $newRequest = new MenuItem([
                        'title' => 'Request Tire Inspection',
                        'namedRoute' => 'tire-my-request-create',
                        'fontAwesomeIcon' => 'fas fa-plus-circle',
                        'permission' => '',
                    ]);
                    $tireMenu->addItem($newRequest);
                }

                $vehicleCard = new MenuItem([
                    'title' => 'Vehicle Tire Card',
                    'namedRoute' => 'tire-vehicle-card',
                    'fontAwesomeIcon' => 'fas fa-truck',
                    'permission' => '',
                ]);
                $tireMenu->addItem($vehicleCard);
            }

            if ($canInspectRequests) {
                $inspectionQueue = new MenuItem([
                    'title' => 'Inspection Queue (' . $access->pendingInspectionCount() . ')',
                    'namedRoute' => 'tire-inspection-queue',
                    'fontAwesomeIcon' => 'fas fa-clipboard-check',
                    'permission' => '',
                ]);
                $tireMenu->addItem($inspectionQueue);
            }
        }

        if (! $canViewSettings) {
            return;
        }

        $item = new MenuItem([
            'title' => 'Tire Settings',
            'namedRoute' => 'tire-policy-settings',
            'fontAwesomeIcon' => 'fas fa-dot-circle',
            'permission' => '',
        ]);

        service('menus')->menu('sidebar')->collection('settings')->addItem($item);
    }
}
