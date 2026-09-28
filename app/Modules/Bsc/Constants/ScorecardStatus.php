<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Constants;

/**
 * Scorecard lifecycle states (standards §9 — no magic strings).
 */
final class ScorecardStatus
{
    public const DRAFT     = 'draft';
    public const PUBLISHED = 'published';

    /**
     * @return list<string>
     */
    public static function all(): array
    {
        return [
            self::DRAFT,
            self::PUBLISHED,
        ];
    }
}