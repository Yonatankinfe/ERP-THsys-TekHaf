<?php

declare(strict_types=1);

namespace App\Modules\Bsc\Entities;

use Andegna\DateTime as EthiopianDateTime;
use CodeIgniter\Entity\Entity;

class Period extends Entity
{
    protected $dates = ['start_date', 'end_date', 'created_at', 'updated_at', 'deleted_at'];

    protected $casts = [
        'id'         => 'integer',
        'year'       => 'integer', // Ethiopian year (E.C.) — derived by the service
        'sort_order' => 'integer',
        'is_active'  => 'boolean',
    ];

    /**
     * Gregorian Y-m-d → Ethiopian date, e.g. "12 መጋቢት 2016 ዓ.ም."
     * Uses andegna/calendar — the same pattern as the HR module.
     */
    public static function toEthiopian(?string $gregorianDate): string
    {
        if (empty($gregorianDate)) {
            return '';
        }

        try {
            $eth = new EthiopianDateTime(new \DateTime($gregorianDate));

            return $eth->format('j F Y') . ' ዓ.ም.';
        } catch (\Throwable $e) {
            return '';
        }
    }

    public function ethiopianStart(): string
    {
        return self::toEthiopian($this->start_date->toDateString());
    }

    public function ethiopianEnd(): string
    {
        return self::toEthiopian($this->end_date->toDateString());
    }

    /** e.g. "2018 E.C." */
    public function yearLabel(): string
    {
        return $this->year ? sprintf('%d E.C.', $this->year) : '';
    }

    /** Inclusive duration in days. */
    public function durationDays(): int
    {
        return (int) $this->start_date->diff($this->end_date)->days + 1;
    }

    public function isCurrent(): bool
    {
        $today = date('Y-m-d');

        return $this->start_date->toDateString() <= $today
            && $this->end_date->toDateString()   >= $today;
    }
}