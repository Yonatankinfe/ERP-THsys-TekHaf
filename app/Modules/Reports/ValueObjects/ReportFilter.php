<?php

declare(strict_types=1);

namespace App\Modules\Reports\ValueObjects;

use App\Modules\Reports\Config\ReportConstants;
use CodeIgniter\HTTP\RequestInterface;
use DateInterval;
use DateTimeImmutable;
use DateTimeZone;

/**
 * Immutable, validated filter criteria for Reports queries.
 */
final readonly class ReportFilter
{
    public string $dateFrom;
    public string $dateTo;

    /** @var int[] */
    public array $userIds;

    /**
     * @param int[] $userIds
     */
    public function __construct(
        string $dateFrom,
        string $dateTo,
        array $userIds = [],
    ) {
        $this->dateFrom = $dateFrom;
        $this->dateTo   = $dateTo;
        $this->userIds  = array_values(array_unique(array_filter(array_map('intval', $userIds), static fn (int $id): bool => $id > 0)));
    }

    /**
     * Builds and normalizes a ReportFilter from an HTTP request.
     *
     * @param int[] $allowedUserIds Valid Sales Engineer user IDs; empty skips whitelist intersection.
     */
    public static function fromRequest(
        RequestInterface $request,
        bool $canViewAll,
        ?int $currentUserId,
        array $allowedUserIds = [],
    ): self {
        $tz    = new DateTimeZone(ReportConstants::TIMEZONE);
        $today = new DateTimeImmutable('today', $tz);

        $defaultTo   = $today;
        $defaultFrom = $today->sub(new DateInterval('P' . (ReportConstants::DEFAULT_RANGE_DAYS - 1) . 'D'));

        $rawFrom = $request->getGet('date_from');
        $rawTo   = $request->getGet('date_to');

        $parsedFrom = self::parseStrictDate(is_string($rawFrom) ? $rawFrom : null, $tz);
        $parsedTo   = self::parseStrictDate(is_string($rawTo) ? $rawTo : null, $tz);

        if ($parsedFrom === null || $parsedTo === null) {
            log_message('debug', '[ReportFilter::fromRequest] Falling back to default date range (date_from={from}, date_to={to})', [
                'from' => is_string($rawFrom) ? $rawFrom : '(missing)',
                'to'   => is_string($rawTo) ? $rawTo : '(missing)',
            ]);
        }

        $from = $parsedFrom ?? $defaultFrom;
        $to   = $parsedTo ?? $defaultTo;

        // Swap if reversed
        if ($from > $to) {
            log_message('debug', '[ReportFilter::fromRequest] Swapping reversed dates ({from} > {to})', [
                'from' => $from->format('Y-m-d'),
                'to'   => $to->format('Y-m-d'),
            ]);
            [$from, $to] = [$to, $from];
        }

        // Prevent future end date
        if ($to > $today) {
            $to = $today;
        }
        if ($from > $to) {
            $from = $to;
        }

        // Clamp maximum inclusive range to 366 days
        $inclusiveDays = (int) $from->diff($to)->days + 1;
        if ($inclusiveDays > ReportConstants::MAX_RANGE_DAYS) {
            log_message('debug', '[ReportFilter::fromRequest] Clamping range from {days} days to {max}', [
                'days' => $inclusiveDays,
                'max'  => ReportConstants::MAX_RANGE_DAYS,
            ]);
            $from = $to->sub(new DateInterval('P' . (ReportConstants::MAX_RANGE_DAYS - 1) . 'D'));
        }

        // Enforce server-side user scope
        $userIds = [];
        if (!$canViewAll) {
            if ($currentUserId !== null && $currentUserId > 0) {
                $userIds = [$currentUserId];
            }
        } else {
            $rawUsers = $request->getGet('users');
            if (is_array($rawUsers)) {
                $parsed = array_values(array_unique(array_filter(
                    array_map('intval', $rawUsers),
                    static fn (int $id): bool => $id > 0
                )));

                if ($allowedUserIds !== []) {
                    $allowedMap = array_flip(array_map('intval', $allowedUserIds));
                    $parsed     = array_values(array_filter(
                        $parsed,
                        static fn (int $id): bool => isset($allowedMap[$id])
                    ));
                }

                $userIds = $parsed;
            }
        }

        return new self(
            $from->format('Y-m-d'),
            $to->format('Y-m-d'),
            $userIds,
        );
    }

    /**
     * Returns the default 90-day filter for a given user scope.
     */
    public static function default(bool $canViewAll = true, ?int $currentUserId = null): self
    {
        $tz    = new DateTimeZone(ReportConstants::TIMEZONE);
        $today = new DateTimeImmutable('today', $tz);
        $from  = $today->sub(new DateInterval('P' . (ReportConstants::DEFAULT_RANGE_DAYS - 1) . 'D'));

        $userIds = (!$canViewAll && $currentUserId !== null && $currentUserId > 0)
            ? [$currentUserId]
            : [];

        return new self($from->format('Y-m-d'), $today->format('Y-m-d'), $userIds);
    }

    /**
     * Exclusive upper bound (dateTo + 1 day) for index-friendly `< ?` comparisons.
     */
    public function exclusiveEndDate(): string
    {
        $tz = new DateTimeZone(ReportConstants::TIMEZONE);
        $to = DateTimeImmutable::createFromFormat('!Y-m-d', $this->dateTo, $tz);

        return $to
            ? $to->add(new DateInterval('P1D'))->format('Y-m-d')
            : $this->dateTo;
    }

    /**
     * Total inclusive days in the selected range.
     */
    public function rangeDays(): int
    {
        $tz   = new DateTimeZone(ReportConstants::TIMEZONE);
        $from = DateTimeImmutable::createFromFormat('!Y-m-d', $this->dateFrom, $tz);
        $to   = DateTimeImmutable::createFromFormat('!Y-m-d', $this->dateTo, $tz);

        if (!$from || !$to) {
            return ReportConstants::DEFAULT_RANGE_DAYS;
        }

        return max(1, (int) $from->diff($to)->days + 1);
    }

    /**
     * Returns the immediately preceding period of identical inclusive length.
     *
     * @return array{from: string, to: string, exclusiveEnd: string}
     */
    public function previousPeriod(): array
    {
        $tz   = new DateTimeZone(ReportConstants::TIMEZONE);
        $from = DateTimeImmutable::createFromFormat('!Y-m-d', $this->dateFrom, $tz);
        $days = $this->rangeDays();

        $prevTo   = $from->sub(new DateInterval('P1D'));
        $prevFrom = $prevTo->sub(new DateInterval('P' . ($days - 1) . 'D'));

        return [
            'from'         => $prevFrom->format('Y-m-d'),
            'to'           => $prevTo->format('Y-m-d'),
            'exclusiveEnd' => $from->format('Y-m-d'),
        ];
    }

    /**
     * Whether the selected range includes today in Africa/Addis_Ababa.
     */
    public function includesToday(): bool
    {
        $tz    = new DateTimeZone(ReportConstants::TIMEZONE);
        $today = (new DateTimeImmutable('today', $tz))->format('Y-m-d');

        return $this->dateFrom <= $today && $today <= $this->dateTo;
    }

    /**
     * Determines trend chart grouping granularity based on range length.
     *
     * @return 'day'|'week'|'month'
     */
    public function grouping(): string
    {
        $days = $this->rangeDays();
        if ($days > ReportConstants::GROUP_MONTH_THRESHOLD) {
            return 'month';
        }
        if ($days > ReportConstants::GROUP_WEEK_THRESHOLD) {
            return 'week';
        }

        return 'day';
    }

    /**
     * Builds a permission-isolated cache key for this filter.
     */
    public function cacheKey(string $prefix, bool $canViewAll, ?int $currentUserId): string
    {
        $scope = $canViewAll ? 'all' : 'u' . (int) $currentUserId;
        $users = $this->userIds;
        sort($users, SORT_NUMERIC);
        $hash  = md5($this->dateFrom . '|' . $this->dateTo . '|' . implode(',', $users) . '|' . $scope);

        return "reports_{$prefix}_{$scope}_{$hash}";
    }

    /**
     * Human-readable range label (e.g. "Jun 1 – Sep 30, 2026 · 122 days").
     */
    public function rangeLabel(): string
    {
        $tz   = new DateTimeZone(ReportConstants::TIMEZONE);
        $from = DateTimeImmutable::createFromFormat('!Y-m-d', $this->dateFrom, $tz);
        $to   = DateTimeImmutable::createFromFormat('!Y-m-d', $this->dateTo, $tz);

        $dates = ($from && $to)
            ? $from->format('M j, Y') . ' – ' . $to->format('M j, Y')
            : $this->dateFrom . ' – ' . $this->dateTo;

        return $dates . ' · ' . sprintf(lang('Reports.daysCountShort'), $this->rangeDays());
    }

    /**
     * Returns query parameters array suitable for http_build_query().
     *
     * @return array<string, mixed>
     */
    public function toQueryArray(): array
    {
        $params = [
            'date_from' => $this->dateFrom,
            'date_to'   => $this->dateTo,
        ];

        if ($this->userIds !== []) {
            $params['users'] = $this->userIds;
        }

        return $params;
    }

    public function queryString(): string
    {
        return http_build_query($this->toQueryArray());
    }

    private static function parseStrictDate(?string $value, DateTimeZone $tz): ?DateTimeImmutable
    {
        if ($value === null || $value === '') {
            return null;
        }

        $trimmed = trim($value);
        $dt      = DateTimeImmutable::createFromFormat('!Y-m-d', $trimmed, $tz);
        if ($dt === false || $dt->format('Y-m-d') !== $trimmed) {
            return null;
        }

        return $dt;
    }
}
