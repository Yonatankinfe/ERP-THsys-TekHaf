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
use App\Modules\Tire\Constants\TireDashboardPermissions as TireDashboardPermission;
use App\Modules\Tire\Constants\TireAssignmentPermissions as TireAssignmentPermission;
use App\Modules\Tire\Constants\TireDailyCheckPermissions as TireDailyCheckPermission;
use App\Modules\Tire\Constants\TireRequestPermissions as TireRequestPermission;
use App\Modules\Tire\Constants\InspectionRequestPermissions as InspectionRequestPermission;
use App\Modules\Tire\Constants\TireInspectionPermissions as TireInspectionPermission;
use App\Modules\Tire\Constants\FinalApprovalPermissions as TireFinalPermission;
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
        $canViewTireMaster = $user->can(TireMasterPermission::VIEW);
        $canViewTireDashboard = TireDashboardPermission::allows($user);
        $canViewAssignments = $user->can(TireAssignmentPermission::VIEW)
            || $user->can(TireAssignmentPermission::CREATE)
            || $user->can(TireAssignmentPermission::REMOVE)
            || $user->can(TireAssignmentPermission::REASSIGN)
            || $user->can(TireAssignmentPermission::CHANGE_DRIVER)
            || $user->can(TireAssignmentPermission::OVERRIDE_DRIVER);
        $canViewDailyChecks = $user->can(TireDailyCheckPermission::VIEW)
            || $user->can(TireDailyCheckPermission::CREATE)
            || $user->can(TireDailyCheckPermission::EDIT)
            || $user->can(TireDailyCheckPermission::SUBMIT)
            || $user->can(TireDailyCheckPermission::REQUEST);
        $canViewInspections = $user->can(InspectionRequestPermission::VIEW)
            || $user->can(InspectionRequestPermission::CREATE)
            || $user->can(TireInspectionPermission::VIEW_INSPECTED);
        $canViewFinalApprovals = $user->can(TireFinalPermission::FINAL_APPROVAL, TireFinalPermission::FINAL_REJECTION);
        $canExecuteTireChanges = $user->can(TireFinalPermission::EXECUTE);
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
            || $canViewTireDashboard
            || $canViewInspections
            || $canViewFinalApprovals
            || $canExecuteTireChanges
            || $user->can(
                TireAssignmentPermission::VIEW,
                TireAssignmentPermission::CREATE,
                TireAssignmentPermission::REMOVE,
                TireAssignmentPermission::REASSIGN
            )
            || $canViewSettings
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

            if ($canViewTireDashboard) {
                $tireMenu->addItem(new MenuItem([
                    'title' => 'Tire Report',
                    'namedRoute' => 'tire-dashboard',
                    'fontAwesomeIcon' => 'fas fa-chart-line',
                    'permission' => '',
                ]));
            }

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

            if ($canViewDailyChecks) {
                $tireMenu->addItem(new MenuItem([
                    'title' => 'Daily Tire Checks',
                    'namedRoute' => 'tire-daily-check-list',
                    'fontAwesomeIcon' => 'fas fa-clipboard-check',
                    'permission' => '',
                ]));
            }

            if ($canViewInspections) {
                $tireMenu->addItem(new MenuItem([
                    'title' => 'Tire Inspection',
                    'namedRoute' => 'tire-inspection-list',
                    'fontAwesomeIcon' => 'fas fa-clipboard-check',
                    'permission' => '',
                ]));
            }

            if ($canViewFinalApprovals) {
                $tireMenu->addItem(new MenuItem([
                    'title' => 'Final Tire Approval',
                    'namedRoute' => 'tire-final-approval-queue',
                    'fontAwesomeIcon' => 'fas fa-stamp',
                    'permission' => '',
                ]));
            }

            if ($canExecuteTireChanges) {
                $tireMenu->addItem(new MenuItem([
                    'title' => 'Tire Execution',
                    'namedRoute' => 'tire-execution-queue',
                    'fontAwesomeIcon' => 'fas fa-screwdriver-wrench',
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
