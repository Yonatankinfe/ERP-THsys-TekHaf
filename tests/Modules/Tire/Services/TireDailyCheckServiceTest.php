<?php

declare(strict_types=1);

namespace Tests\Modules\Tire\Services;

use App\Modules\Tire\Constants\TireDailyCheckValues as Values;
use App\Modules\Tire\Services\TireDailyCheckService;
use CodeIgniter\Test\CIUnitTestCase;
use ReflectionClass;

class TireDailyCheckServiceTest extends CIUnitTestCase
{
    private TireDailyCheckService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = (new ReflectionClass(TireDailyCheckService::class))->newInstanceWithoutConstructor();
    }

    public function testEvaluateLineMarksBelowMinimumTreadAsSafetyFailure(): void
    {
        $policy = Values::POLICY_DEFAULTS;
        $result = $this->service->evaluateLine([
            'position_code' => '1L',
            'tire_id' => 24,
            'tread_depth_mm' => 2.5,
            'pressure_bar' => 8.5,
        ], 'truck', $policy);

        $this->assertSame(Values::OVERALL_SAFETY_FAIL, $result['status']);
        $this->assertStringContainsString('below', $result['reason']);
    }

    public function testSummariseCountsCheckedFlaggedAndFailedPositions(): void
    {
        $result = $this->service->summarise([
            ['tire_id' => 1, 'flag_status' => Values::OVERALL_OK],
            ['tire_id' => null, 'is_missing' => 1, 'flag_status' => Values::OVERALL_SAFETY_FAIL],
            ['tire_id' => null, 'flag_status' => Values::OVERALL_WARNING],
        ]);

        $this->assertSame([
            'overall_status' => Values::OVERALL_SAFETY_FAIL,
            'positions_checked' => 2,
            'flagged_count' => 2,
            'safety_fail_count' => 1,
        ], $result);
    }

    public function testTreadThresholdAndDriverNameFallbacks(): void
    {
        $this->assertSame(1.6, $this->service->minTreadFor('trailer', Values::POLICY_DEFAULTS));
        $this->assertSame('Ada Driver', $this->service->driverName((object) [
            'first_name' => ' Ada',
            'last_name' => 'Driver ',
            'username' => 'ada',
        ]));
        $this->assertSame('fleet.user', $this->service->driverName((object) [
            'first_name' => '',
            'last_name' => '',
            'username' => 'fleet.user',
            'employee_number' => 'EMP-7',
        ]));
        $this->assertSame('Employee #19', $this->service->driverName((object) ['id' => 19]));
    }

    public function testDamageFlagsProduceWarningWhenMeasurementsAreSafe(): void
    {
        $result = $this->service->evaluateLine([
            'position_code' => '2-R',
            'tire_id' => 7,
            'tread_depth_mm' => 8.0,
            'pressure_bar' => 8.5,
            'crack_flag' => 1,
            'puncture_flag' => 1,
        ], 'truck', Values::POLICY_DEFAULTS);

        $this->assertSame(Values::OVERALL_WARNING, $result['status']);
        $this->assertSame('Damage reported: Crack, Puncture', $result['reason']);
    }

    public function testMissingPositionAndUnsafeBulgeTakePriorityOverMeasurements(): void
    {
        $missing = $this->service->evaluateLine([
            'position_code' => '3-L',
            'tire_id' => null,
            'is_missing' => 1,
            'tread_depth_mm' => 8,
            'pressure_bar' => 8.5,
        ], 'truck', Values::POLICY_DEFAULTS);
        $bulge = $this->service->evaluateLine([
            'position_code' => '3-R',
            'tire_id' => 3,
            'bulge_flag' => 1,
            'tread_depth_mm' => 8,
            'pressure_bar' => 8.5,
        ], 'truck', Values::POLICY_DEFAULTS);

        $this->assertSame(Values::OVERALL_SAFETY_FAIL, $missing['status']);
        $this->assertStringContainsString('Tire missing', $missing['reason']);
        $this->assertSame(Values::OVERALL_SAFETY_FAIL, $bulge['status']);
        $this->assertSame('Wire exposed / bulge - unsafe', $bulge['reason']);
    }

    public function testSummariseReturnsWarningWhenThereAreNoSafetyFailures(): void
    {
        $result = $this->service->summarise([
            ['tire_id' => 4, 'flag_status' => Values::OVERALL_WARNING],
            ['tire_id' => null, 'flag_status' => Values::OVERALL_OK],
        ]);

        $this->assertSame(Values::OVERALL_WARNING, $result['overall_status']);
        $this->assertSame(1, $result['positions_checked']);
        $this->assertSame(1, $result['flagged_count']);
        $this->assertSame(0, $result['safety_fail_count']);
    }
}
