<?php

namespace App\Modules\Bsc\Entities;

use CodeIgniter\Entity\Entity;

class Threshold extends Entity
{
    protected $datamap = [];
    protected $dates   = ['created_at', 'updated_at', 'deleted_at'];
    protected $casts   = [
        'id'         => 'integer',
        'min_value'  => 'float',
        'max_value'  => 'float',
        'sort_order' => 'integer',
    ];

    /**
     * Human-readable condition string.
     * Examples: "< 60", "60 - 75", "> 100"
     */
    public function conditionText(): string
    {
        switch ($this->operator) {
            case '<':
                return '< ' . $this->fmt($this->max_value);
            case '<=':
                return '≤ ' . $this->fmt($this->max_value);
            case '>':
                return '> ' . $this->fmt($this->min_value);
            case '>=':
                return '≥ ' . $this->fmt($this->min_value);
            case '=':
                return '= ' . $this->fmt($this->min_value);
            case 'between':
                return $this->fmt($this->min_value) . ' - ' . $this->fmt($this->max_value);
            default:
                return '';
        }
    }

    /**
     * The comparison value for single-operator thresholds.
     */
    public function comparisonValue(): ?float
    {
        return match ($this->operator) {
            '<', '<=' => $this->max_value,
            '>', '>=', '=' => $this->min_value,
            default => null,
        };
    }

    private function fmt($val): string
    {
        if ($val === null) return 'NULL';
        return rtrim(rtrim(number_format((float) $val, 2), '0'), '.');
    }
}