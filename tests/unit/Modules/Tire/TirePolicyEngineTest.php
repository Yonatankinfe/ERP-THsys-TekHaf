<?php

declare(strict_types=1);

require_once dirname(__DIR__, 4) . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'Modules' . DIRECTORY_SEPARATOR . 'Tire' . DIRECTORY_SEPARATOR . 'Services' . DIRECTORY_SEPARATOR . 'TirePolicyEngine.php';

use App\Modules\Tire\Services\TirePolicyEngine;
use PHPUnit\Framework\TestCase;

/** @internal */
final class TirePolicyEngineTest extends TestCase
{
    private TirePolicyEngine $engine;

    protected function setUp(): void
    {
        $this->engine = new TirePolicyEngine();
    }

    public function testTruckTreadBelowThreeMillimetresRequiresReplacement(): void
    {
        $result = $this->evaluate(['asset_type' => 'truck', 'tread_depth_mm' => 2.8]);

        $this->assertSame('REPLACE', $result['system_recommendation']);
        $this->assertStringContainsString('3.00 mm', $result['recommendation_reason']);
    }

    public function testTrailerTreadBelowOnePointSixMillimetresRequiresReplacement(): void
    {
        $result = $this->evaluate(['asset_type' => 'trailer', 'tread_depth_mm' => 1.5]);

        $this->assertSame('REPLACE', $result['system_recommendation']);
    }

    public function testTrailerTreadAboveLimitIsSafe(): void
    {
        $result = $this->evaluate(['asset_type' => 'trailer', 'tread_depth_mm' => 2.0]);

        $this->assertSame('SAFE_TO_RUN', $result['system_recommendation']);
    }

    public function testExposedWireIsCriticalSafetyFailure(): void
    {
        $result = $this->evaluate(['asset_type' => 'trailer', 'tread_depth_mm' => 18, 'wire_exposed_flag' => 1]);

        $this->assertTrue($result['safety_fail']);
        $this->assertSame('REPLACE', $result['system_recommendation']);
        $this->assertSame('CRITICAL', $result['severity']);
    }

    public function testRotationWinsWhenPremiumTruckLimitReachedAndTreadAllowsIt(): void
    {
        $result = $this->evaluate(
            ['asset_type' => 'truck', 'tread_depth_mm' => 4.0, 'snapshot_segment_km' => 70000, 'snapshot_total_km' => 70000],
            ['condition_status' => 'SERVICEABLE', 'total_life_km' => 70000],
            ['segment_km' => 70000],
            ['truck_limit_km' => 70000, 'total_life_km' => 100000]
        );

        $this->assertSame('ROTATE_TO_TRAILER', $result['system_recommendation']);
        $this->assertTrue($result['rotation_eligible']);
    }

    public function testLowTreadTakesPrecedenceOverRotation(): void
    {
        $result = $this->evaluate(
            ['asset_type' => 'truck', 'tread_depth_mm' => 2.8, 'snapshot_segment_km' => 70000, 'snapshot_total_km' => 70000],
            ['condition_status' => 'SERVICEABLE'],
            ['segment_km' => 70000],
            ['truck_limit_km' => 70000, 'total_life_km' => 100000]
        );

        $this->assertSame('REPLACE', $result['system_recommendation']);
        $this->assertFalse($result['rotation_eligible']);
    }

    public function testChinaTruckLimitAllowsRotationAtSixtyThousandKilometres(): void
    {
        $result = $this->evaluate(
            ['asset_type' => 'truck', 'tread_depth_mm' => 4.0, 'snapshot_segment_km' => 60000, 'snapshot_total_km' => 60000],
            ['condition_status' => 'SERVICEABLE'],
            ['segment_km' => 60000],
            ['truck_limit_km' => 60000, 'total_life_km' => 80000]
        );

        $this->assertSame('ROTATE_TO_TRAILER', $result['system_recommendation']);
    }

    public function testPremiumTireBelowTruckLimitRemainsSafe(): void
    {
        $result = $this->evaluate(
            ['asset_type' => 'truck', 'tread_depth_mm' => 4.0, 'snapshot_segment_km' => 60000, 'snapshot_total_km' => 60000],
            ['condition_status' => 'SERVICEABLE'],
            ['segment_km' => 60000],
            ['truck_limit_km' => 70000, 'total_life_km' => 100000]
        );

        $this->assertSame('SAFE_TO_RUN', $result['system_recommendation']);
    }

    public function testTotalLifeLimitRequiresReplacement(): void
    {
        $result = $this->evaluate(
            ['asset_type' => 'truck', 'tread_depth_mm' => 4.0, 'snapshot_segment_km' => 70000, 'snapshot_total_km' => 100000],
            ['condition_status' => 'SERVICEABLE'],
            ['segment_km' => 70000],
            ['truck_limit_km' => 70000, 'total_life_km' => 100000]
        );

        $this->assertSame('REPLACE', $result['system_recommendation']);
    }

    public function testLowPressureCreatesMonitorAndNegligenceCandidate(): void
    {
        $result = $this->evaluate(['asset_type' => 'truck', 'tread_depth_mm' => 8.0, 'pressure_bar' => 7.4]);

        $this->assertSame('MONITOR', $result['system_recommendation']);
        $this->assertTrue($result['driver_negligence_candidate']);
        $this->assertEqualsWithDelta(12.94, $this->engine->pressureDeviationPercent(7.4, 8.5), 0.01);
    }

    public function testClientSuppliedRecommendationDoesNotOverrideServerVerdict(): void
    {
        $result = $this->evaluate(['asset_type' => 'truck', 'tread_depth_mm' => 2.8, 'system_recommendation' => 'SAFE_TO_RUN']);

        $this->assertSame('REPLACE', $result['system_recommendation']);
    }

    public function testEmptyPositionSkipsMeasurementRulesAndUsesInspectorFinding(): void
    {
        $result = $this->evaluate(['asset_type' => 'truck', 'tire_id' => null, 'pressure_bar' => null, 'tread_depth_mm' => null, 'inspector_finding' => 'REPLACEMENT_REQUIRED']);

        $this->assertSame('REPLACE', $result['system_recommendation']);
        $this->assertFalse($result['safety_fail']);
    }

    /** @param array<string,mixed> $inspection @param array<string,mixed>|null $tire @param array<string,mixed>|null $assignment @param array<string,mixed>|null $policy */
    private function evaluate(array $inspection, ?array $tire = null, ?array $assignment = null, ?array $policy = null): array
    {
        $inspection += [
            'tire_id' => 1,
            'pressure_bar' => 8.5,
            'snapshot_segment_km' => 0,
            'snapshot_total_km' => 0,
            'snapshot_brand_category' => 'Premium',
        ];
        $defaults = [
            'pressure_standard_bar' => 8.5,
            'pressure_low_bar' => 7.65,
            'low_pressure_warning_percent' => 10,
            'minimum_tread_mm' => 3,
            'minimum_trailer_tread_mm' => 1.6,
            'truck_limit_km' => 70000,
            'total_life_km' => 100000,
        ];
        if (strtolower((string) ($inspection['asset_type'] ?? 'truck')) === 'trailer') $defaults['minimum_tread_mm'] = 1.6;
        return $this->engine->evaluate($inspection, $tire ?? ['condition_status' => 'SERVICEABLE'], $assignment, array_replace($defaults, $policy ?? []));
    }
}
