<?php

declare(strict_types=1);

namespace Tests\Modules\Tire\Services;

use App\Modules\Tire\Constants\TireRequestStatus;
use App\Modules\Tire\Constants\TireRequestPermissions;
use App\Modules\Tire\Models\TireAccessModel;
use App\Modules\Tire\Models\TireRequestsModel;
use App\Modules\Tire\Services\TireAccessService;
use App\Modules\Tire\Services\TireAssignmentService;
use App\Modules\Tire\Services\TireRequestService;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Test\CIUnitTestCase;
use Closure;
use ReflectionClass;

class TireRequestServiceTest extends CIUnitTestCase
{
    public function testSummaryGroupsOpenApprovedCompletedAndRejectedRequests(): void
    {
        $db = $this->createMock(BaseConnection::class);
        $db->method('tableExists')->willReturn(false);
        $scope = ['user_id' => 11, 'unrestricted' => false, 'employee_id' => null];

        $accessModel = $this->createMock(TireAccessModel::class);
        $accessModel->expects($this->once())
            ->method('getRequestScope')
            ->with(11, false, null)
            ->willReturn($scope);
        $access = $this->makeAccessService($db, $accessModel);

        $rows = [];
        foreach (TireRequestStatus::SUMMARY_OPEN as $status) {
            $rows[] = (object) ['status' => strtolower($status), 'total' => '1'];
        }
        $rows[] = (object) ['status' => TireRequestStatus::APPROVED, 'total' => '2'];
        $rows[] = (object) ['status' => TireRequestStatus::COMPLETED, 'total' => '3'];
        $rows[] = (object) ['status' => TireRequestStatus::REJECTED, 'total' => '4'];
        $rows[] = (object) ['status' => TireRequestStatus::CANCELLED, 'total' => '5'];

        $requestModel = $this->createMock(TireRequestsModel::class);
        $requestModel->expects($this->once())->method('useConnection')->with($db);
        $requestModel->expects($this->once())->method('getSummaryRows')->with($scope)->willReturn($rows);
        $service = new TireRequestService(
            $db,
            $access,
            $this->createMock(TireAssignmentService::class),
            $requestModel
        );

        $summary = $service->summary(11);

        $this->assertSame([
            'total' => count(TireRequestStatus::SUMMARY_OPEN) + 14,
            'open' => count(TireRequestStatus::SUMMARY_OPEN),
            'approved' => 2,
            'completed' => 3,
            'rejected' => 9,
        ], $summary);
    }

    public function testInspectionQueueReturnsNoRowsWithoutInspectorPermission(): void
    {
        $db = $this->createMock(BaseConnection::class);
        $access = $this->makeAccessService($db, $this->createMock(TireAccessModel::class));
        $requestModel = $this->createMock(TireRequestsModel::class);
        $requestModel->expects($this->once())->method('useConnection')->with($db);
        $requestModel->expects($this->never())->method('getListRows');
        $service = new TireRequestService(
            $db,
            $access,
            $this->createMock(TireAssignmentService::class),
            $requestModel
        );

        $this->assertSame([], $service->inspectionQueue(19, ['status' => 'ALL']));
    }

    public function testInspectionQueueSummaryUsesPendingAndInspectedStatusGroups(): void
    {
        $db = $this->createMock(BaseConnection::class);
        $scope = ['pending' => 4, 'urgent' => 1, 'inspected' => 2, 'total' => 6];
        $requestModel = $this->createMock(TireRequestsModel::class);
        $requestModel->expects($this->once())->method('useConnection')->with($db);
        $requestModel->expects($this->once())
            ->method('getInspectionQueueSummary')
            ->with([TireRequestStatus::PENDING, TireRequestStatus::SUBMITTED, 'REQUESTED'], TireRequestStatus::INSPECTED, TireRequestStatus::DRAFT)
            ->willReturn($scope);
        $access = $this->makeAccessService($db, $this->createMock(TireAccessModel::class));
        $service = new TireRequestService(
            $db,
            $access,
            $this->createMock(TireAssignmentService::class),
            $requestModel
        );

        $this->assertSame($scope, $service->inspectionQueueSummary());
    }

    public function testListForUserDropsInvalidVehicleAndDateFilters(): void
    {
        $db = $this->createMock(BaseConnection::class);
        $db->method('tableExists')->willReturn(false);
        $scope = ['user_id' => 25, 'unrestricted' => false, 'employee_id' => null];
        $accessModel = $this->createMock(TireAccessModel::class);
        $accessModel->expects($this->once())->method('getRequestScope')->with(25, false, null)->willReturn($scope);
        $access = $this->makeAccessService($db, $accessModel);
        $filters = [
            'status' => TireRequestStatus::APPROVED,
            'vehicle_id' => 'not-a-number',
            'date_from' => 'not-a-date',
            'date_to' => '2026-02-30',
            'search' => ' serial ',
        ];
        $expectedFilters = [
            'status' => TireRequestStatus::APPROVED,
            'date_from' => null,
            'date_to' => null,
            'search' => ' serial ',
        ];
        $requestModel = $this->createMock(TireRequestsModel::class);
        $requestModel->expects($this->once())->method('useConnection')->with($db);
        $requestModel->expects($this->once())
            ->method('getListRows')
            ->with(
                $scope,
                $expectedFilters,
                ['CHANGE_TIRE', 'NEW_TIRE', 'REPAIR', 'ROTATE'],
                [TireRequestStatus::PENDING, TireRequestStatus::SUBMITTED, 'REQUESTED'],
                TireRequestStatus::OPEN,
                TireRequestStatus::TERMINAL,
                TireRequestStatus::DRAFT
            )
            ->willReturn([]);
        $service = new TireRequestService($db, $access, $this->createMock(TireAssignmentService::class), $requestModel);

        $this->assertSame([], $service->listForUser(25, $filters));
    }

    public function testInspectionQueueMapsLegacySubmittedStatusToPending(): void
    {
        $db = $this->createMock(BaseConnection::class);
        $db->method('tableExists')->willReturn(false);
        $scope = ['user_id' => 26, 'unrestricted' => true, 'employee_id' => null];
        $accessModel = $this->createMock(TireAccessModel::class);
        $accessModel->expects($this->once())->method('getRequestScope')->with(26, true, null)->willReturn($scope);
        $access = $this->makeAccessService($db, $accessModel, [TireRequestPermissions::INSPECT]);
        $requestModel = $this->createMock(TireRequestsModel::class);
        $requestModel->expects($this->once())->method('useConnection')->with($db);
        $requestModel->expects($this->once())
            ->method('getListRows')
            ->with(
                $scope,
                ['status' => TireRequestStatus::PENDING, 'date_from' => null, 'date_to' => null],
                ['CHANGE_TIRE', 'NEW_TIRE', 'REPAIR', 'ROTATE'],
                [TireRequestStatus::PENDING, TireRequestStatus::SUBMITTED, 'REQUESTED'],
                TireRequestStatus::OPEN,
                TireRequestStatus::TERMINAL,
                TireRequestStatus::DRAFT
            )
            ->willReturn([(object) ['status' => TireRequestStatus::PENDING]]);
        $service = new TireRequestService($db, $access, $this->createMock(TireAssignmentService::class), $requestModel);

        $this->assertCount(1, $service->inspectionQueue(26, ['status' => ' submitted ']));
    }

    public function testFindForFinalReviewOnlyAllowsFinalWorkflowStatuses(): void
    {
        $db = $this->createMock(BaseConnection::class);
        $request = (object) ['id' => 30, 'status' => TireRequestStatus::PENDING_FINAL_APPROVAL];
        $requestModel = $this->createMock(TireRequestsModel::class);
        $requestModel->expects($this->once())->method('useConnection')->with($db);
        $requestModel->expects($this->once())
            ->method('findForFinalReview')
            ->with('request-hash', [
                TireRequestStatus::PENDING_FINAL_APPROVAL,
                TireRequestStatus::AWAITING_PROCUREMENT,
                TireRequestStatus::APPROVED,
                TireRequestStatus::IN_PROGRESS,
                TireRequestStatus::COMPLETED,
                TireRequestStatus::REJECTED,
            ])
            ->willReturn($request);
        $service = new TireRequestService(
            $db,
            $this->makeAccessService($db, $this->createMock(TireAccessModel::class)),
            $this->createMock(TireAssignmentService::class),
            $requestModel
        );

        $this->assertSame($request, $service->findForFinalReview('request-hash'));
    }

    public function testVehicleCardIsNotReturnedWhenVehicleLookupIsUnavailable(): void
    {
        $db = $this->createMock(BaseConnection::class);
        $db->expects($this->once())->method('tableExists')->with('vehicles')->willReturn(false);
        $access = $this->makeAccessService($db, $this->createMock(TireAccessModel::class));
        $assignments = $this->createMock(TireAssignmentService::class);
        $assignments->expects($this->never())->method('vehicleCard');
        $requestModel = $this->createMock(TireRequestsModel::class);
        $requestModel->expects($this->once())->method('useConnection')->with($db);
        $service = new TireRequestService($db, $access, $assignments, $requestModel);

        $this->assertNull($service->vehicleCard(44, 19));
    }

    private function makeAccessService(BaseConnection $db, TireAccessModel $model, array $grantedPermissions = []): TireAccessService
    {
        $reflection = new ReflectionClass(TireAccessService::class);
        $access = $reflection->newInstanceWithoutConstructor();
        $reflection->getProperty('db')->setValue($access, $db);
        $reflection->getProperty('permissionChecker')->setValue($access, Closure::fromCallable(
            static fn (string $permission, int $userId): bool => in_array($permission, $grantedPermissions, true)
        ));
        $reflection->getProperty('model')->setValue($access, $model);

        return $access;
    }
}
