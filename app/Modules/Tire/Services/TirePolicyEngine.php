<?php

declare(strict_types=1);

namespace App\Modules\Tire\Services;

/** One deterministic server-side implementation of the tire verdict policy. */
final class TirePolicyEngine
{
    /**
     * @param array<string, mixed>|object $inspection Measurements plus frozen history fields.
     * @param array<string, mixed>|object|null $tire
     * @param array<string, mixed>|object|null $assignment
     * @param array<string, mixed> $policy Frozen policy values used by this evaluation.
     * @return array{ safety_fail: bool, system_recommendation: string, recommendation_reason: string, severity: string, rotation_eligible: bool, driver_negligence_candidate: bool }
     */
    public function evaluate(array|object $inspection, array|object|null $tire, array|object|null $assignment, array $policy): array
    {
        $assetType = strtolower((string) $this->value($inspection, 'asset_type', 'truck'));
        $tread = $this->number($inspection, 'tread_depth_mm');
        $pressure = $this->number($inspection, 'pressure_bar');
        $segmentKm = $this->number($inspection, 'snapshot_segment_km') ?? $this->number($assignment, 'segment_km') ?? 0.0;
        $totalKm = $this->number($inspection, 'snapshot_total_km') ?? $this->number($tire, 'total_life_km') ?? 0.0;
        $truckLimit = (float) ($policy['truck_limit_km'] ?? 0.0);
        $totalLife = (float) ($policy['total_life_km'] ?? 0.0);
        $minimumTread = (float) ($policy['minimum_tread_mm'] ?? 0.0);
        $trailerMinimum = (float) ($policy['minimum_trailer_tread_mm'] ?? 0.0);
        $pressureLow = (float) ($policy['pressure_low_bar'] ?? 0.0);
        $pressureStandard = (float) ($policy['pressure_standard_bar'] ?? 0.0);
        $lowWarningPercent = (float) ($policy['low_pressure_warning_percent'] ?? 0.0);
        $deviation = $pressure !== null && $pressureStandard > 0 ? $this->pressureDeviationPercent($pressure, $pressureStandard) : 0.0;
        $negligenceCandidate = $pressure !== null && $deviation >= $lowWarningPercent;

        $emptyPosition = $this->value($inspection, 'tire_id') === null || (int) $this->value($inspection, 'tire_id', 0) === 0;
        if ($emptyPosition) {
            $replacement = in_array(strtoupper((string) $this->value($inspection, 'inspector_finding', '')), ['REPLACEMENT_REQUIRED', 'REPLACE'], true);

            return $this->result(false, $replacement ? 'REPLACE' : 'SAFE_TO_RUN', $replacement ? 'Inspector requires a replacement for the empty position' : 'No fault found at the empty position', 'LOW');
        }

        if ($this->flag($inspection, 'wire_exposed_flag') || $this->flag($inspection, 'bulge_flag') || $this->flag($inspection, 'sidewall_damage_flag')) {
            return $this->result(true, 'REPLACE', 'Wire exposed / bulge / sidewall damage — unsafe to run', 'CRITICAL', false, $negligenceCandidate);
        }

        if ($tread !== null && $tread < $minimumTread) {
            return $this->result(false, 'REPLACE', sprintf('Tread %.2f mm below %.2f mm limit', $tread, $minimumTread), 'HIGH', false, $negligenceCandidate);
        }

        if ($totalLife > 0 && $totalKm >= $totalLife) {
            return $this->result(false, 'REPLACE', sprintf('Total life %.0f km reached %.0f km', $totalKm, $totalLife), 'HIGH', false, $negligenceCandidate);
        }

        if ($this->isRotationEligible($inspection, $tire, $assignment, $policy)) {
            $category = (string) $this->value($inspection, 'snapshot_brand_category', 'Custom');
            $remaining = max(0.0, $totalLife - $totalKm);

            return $this->result(false, 'ROTATE_TO_TRAILER', sprintf('%s truck limit %.0f km reached; %.0f km trailer life remaining', $category, $truckLimit, $remaining), 'MEDIUM', true, $negligenceCandidate);
        }

        if ($this->flag($inspection, 'puncture_flag') || $this->flag($inspection, 'cut_flag') || $this->flag($inspection, 'crack_flag')) {
            return $this->result(false, 'REPAIR', 'Repairable puncture, cut, or crack found', 'MEDIUM', false, $negligenceCandidate);
        }

        if ($pressure !== null && $pressure < $pressureLow) {
            return $this->result(
                false,
                'MONITOR',
                sprintf('Pressure %.2f bar below %.2f bar (%.1f%% under standard)', $pressure, $pressureLow, max(0.0, $deviation)),
                'MEDIUM',
                false,
                $negligenceCandidate
            );
        }

        if ($this->flag($inspection, 'uneven_wear_flag')) {
            return $this->result(false, 'MONITOR', 'Uneven wear — check alignment and pressure habit', 'MEDIUM', false, $negligenceCandidate);
        }

        if ($assetType === 'truck' && $truckLimit > 0 && $segmentKm >= $truckLimit * 0.9) {
            return $this->result(false, 'MONITOR', sprintf('Approaching truck limit (%.0f/%.0f km)', $segmentKm, $truckLimit), 'LOW', false, $negligenceCandidate);
        }

        return $this->result(false, 'SAFE_TO_RUN', 'Measurements and condition are within policy limits', 'LOW', false, $negligenceCandidate);
    }

    /** @param array<string, mixed>|object $inspection @param array<string, mixed>|object|null $tire @param array<string, mixed>|object|null $assignment @param array<string, mixed> $policy */
    public function isRotationEligible(array|object $inspection, array|object|null $tire, array|object|null $assignment, array $policy): bool
    {
        if (strtolower((string) $this->value($inspection, 'asset_type', '')) !== 'truck') return false;
        if (strtoupper((string) $this->value($tire, 'condition_status', '')) === 'REPAIRABLE' || in_array(strtoupper((string) $this->value($tire, 'condition_status', '')), ['SCRAP', 'SCRAPPED'], true)) return false;
        if ($this->flag($inspection, 'wire_exposed_flag') || $this->flag($inspection, 'bulge_flag') || $this->flag($inspection, 'sidewall_damage_flag')) return false;

        $limit = (float) ($policy['truck_limit_km'] ?? 0.0);
        $life = (float) ($policy['total_life_km'] ?? 0.0);
        $tread = $this->number($inspection, 'tread_depth_mm');
        $segment = $this->number($inspection, 'snapshot_segment_km') ?? $this->number($assignment, 'segment_km') ?? 0.0;
        $total = $this->number($inspection, 'snapshot_total_km') ?? $this->number($tire, 'total_life_km') ?? 0.0;
        $trailerMinimum = (float) ($policy['minimum_trailer_tread_mm'] ?? 0.0);

        return $limit > 0
            && $life > 0
            && $segment >= $limit
            && $total < $life
            && $tread !== null
            && $tread >= $trailerMinimum;
    }

    public function pressureDeviationPercent(float $pressure, float $standard): float
    {
        return $standard <= 0 ? 0.0 : (($standard - $pressure) / $standard) * 100.0;
    }

    private function result(bool $safetyFail, string $recommendation, string $reason, string $severity, bool $rotation = false, bool $negligence = false): array
    {
        return [
            'safety_fail' => $safetyFail,
            'system_recommendation' => $recommendation,
            'recommendation_reason' => $reason,
            'severity' => $severity,
            'rotation_eligible' => $rotation,
            'driver_negligence_candidate' => $negligence,
        ];
    }

    private function value(array|object|null $source, string $key, mixed $default = null): mixed
    {
        if ($source === null) return $default;
        return is_array($source) ? ($source[$key] ?? $default) : ($source->{$key} ?? $default);
    }

    private function number(array|object|null $source, string $key): ?float
    {
        $value = $this->value($source, $key);
        return $value === null || $value === '' || ! is_numeric($value) ? null : (float) $value;
    }

    private function flag(array|object|null $source, string $key): bool
    {
        return in_array($this->value($source, $key, false), [true, 1, '1', 'true', 'yes', 'on'], true);
    }
}
