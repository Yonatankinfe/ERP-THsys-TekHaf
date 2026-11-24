<?php

declare(strict_types=1);

namespace App\Modules\Tire;

use App\Modules\Tire\Constants\TireBrandCategoryPermissions;
use App\Modules\Tire\Constants\TireBrandPermissions;
use App\Modules\Tire\Constants\TirePolicyPermissions;
use App\Modules\Tire\Constants\TirePositionPermissions;
use App\Modules\Tire\Constants\TireServiceLocationPermissions;
use App\Modules\Tire\Constants\TireSpecificationPermissions;
use App\Modules\Tire\Constants\TireMasterPermissions as TireMasterPermission;
use App\Modules\Tire\Constants\TireAssignmentPermissions as TireAssignmentPermission;
use App\Modules\Tire\Constants\TireDailyCheckPermissions as TireDailyCheckPermission;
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
        $canViewTireMaster = $user->can(TireMasterPermission::VIEW);
        $canViewAssignments = $user->can(TireAssignmentPermission::VIEW)
            || $user->can(TireAssignmentPermission::CREATE)
            || $user->can(TireAssignmentPermission::REMOVE)
            || $user->can(TireAssignmentPermission::REASSIGN)
            || $user->can(TireAssignmentPermission::CHANGE_DRIVER)
            || $user->can(TireAssignmentPermission::OVERRIDE_DRIVER);
        $canViewVehicleCard = $user->can(TireAssignmentPermission::VEHICLE_CARD_VIEW)
            || $user->can(TireRequestPermission::VEHICLE_CARD_VIEW);
        $canViewTireActivity = $user->can(TireAssignmentPermission::ACTIVITY_VIEW);
        $canViewDailyChecks = $user->can(TireDailyCheckPermission::VIEW)
            || $user->can(TireDailyCheckPermission::CREATE)
            || $user->can(TireDailyCheckPermission::EDIT)
            || $user->can(TireDailyCheckPermission::SUBMIT)
            || $user->can(TireDailyCheckPermission::REQUEST);
        $canViewTireWorkspace = $canViewTireMaster || $canViewAssignments || $canViewVehicleCard
            || $canViewTireActivity || $canViewDailyChecks || $canInspectRequests
            || ($canUseDriverPortal && $access->canViewAll($userId));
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
        $canSeeTireManagement = $canViewTireMaster
            || $user->can(
                TireAssignmentPermission::VIEW,
                TireAssignmentPermission::CREATE,
                TireAssignmentPermission::REMOVE,
                TireAssignmentPermission::REASSIGN
            )
            || $canViewTireActivity
            || $canViewSettings
            || $canInspectRequests
            || ($canUseDriverPortal && $access->canViewAll($userId));

        $canSeeDriverTire = ! $canSeeTireManagement
            && ($hasActiveTireAssignment || $canUseDriverPortal || $user->can(TireRequestPermission::VIEW, TireRequestPermission::CREATE, TireAssignmentPermission::VEHICLE_CARD_VIEW, TireRequestPermission::VEHICLE_CARD_VIEW, TireDailyCheckPermission::VIEW));

        if ($canSeeDriverTire) {
            $sidebar = service('menus')->menu('sidebar');
            $content = $sidebar->collection('content')
                ?? $sidebar->createCollection('content', 'Content');
            $content->addItem(new MenuItem([
                'title' => 'Tires',
                'namedRoute' => 'tire-my-requests',
                'fontAwesomeIcon' => 'fas fa-dot-circle',
                'permission' => '',
            ]));
        } elseif ($canSeeTireManagement) {
            $sidebar = service('menus')->menu('sidebar');
            $tireMenu = $sidebar->collection('tires')
                ?? $sidebar->createCollection('tires', 'Tires');
            $tireMenu->setFontAwesomeIcon('fas fa-dot-circle')->setCollapsible();

            if ($canViewTireMaster) {
                $tireMenu->addItem(new MenuItem([
                    'title' => 'Tire Master',
                    'namedRoute' => 'tire-master-list',
                    'fontAwesomeIcon' => 'fas fa-dot-circle',
                    'permission' => '',
                ]));
            }

            if ($canViewAssignments) {
                $tireMenu->addItem(new MenuItem([
                    'title' => 'Tire Assignments',
                    'namedRoute' => 'tire-assignment-list',
                    'fontAwesomeIcon' => 'fas fa-exchange-alt',
                    'permission' => '',
                ]));
            }

            if ($canViewVehicleCard) {
                $tireMenu->addItem(new MenuItem([
                    'title' => 'Vehicle Tire Card',
                    'namedRoute' => 'tire-vehicle-card',
                    'fontAwesomeIcon' => 'fas fa-truck',
                    'permission' => '',
                ]));
            }

            if ($canViewTireActivity) {
                $tireMenu->addItem(new MenuItem([
                    'title' => 'Tire Activity',
                    'namedRoute' => 'tire-activity-list',
                    'fontAwesomeIcon' => 'fas fa-history',
                    'permission' => '',
                ]));
            }

            if ($canViewDailyChecks) {
                $tireMenu->addItem(new MenuItem([
                    'title' => 'Daily Tire Checks',
                    'namedRoute' => 'tire-daily-check-list',
                    'fontAwesomeIcon' => 'fas fa-clipboard-check',
                    'permission' => '',
                ]));
            }

            if ($canUseDriverPortal) {
                $myRequests = new MenuItem([
                    'title' => $access->canViewAll($userId) ? 'Tire Requests' : 'My Tire Requests',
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

            }

            if ($canInspectRequests) {
                $inspectionQueue = new MenuItem([
                    'title' => 'Inspection Queue',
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
