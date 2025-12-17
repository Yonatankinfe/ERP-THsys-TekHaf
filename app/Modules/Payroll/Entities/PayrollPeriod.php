<?php

namespace App\Modules\Payroll\Entities;

use CodeIgniter\Entity\Entity;

class PayrollPeriod extends Entity
{
    protected $attributes = [
        'id'           => null,
        'hash_id'      => null,
        'period_name'  => null,
        'period_year'  => null,
        'period_month' => null,
        'start_date'   => null,
        'end_date'     => null,
        'status'       => 'Draft',
        'created_at'   => null,
    ];

    protected $datamap = [];

    protected $dates = [
        'start_date',
        'end_date',
        'created_at',
    ];

    protected $casts = [
        'id'           => 'integer',
        'period_year'  => 'integer',
        'period_month' => 'integer',
        'start_date'   => 'datetime',
        'end_date'     => 'datetime',
        'created_at'   => 'datetime',
    ];

    /**
     * Get formatted period name
     */
    public function getFormattedPeriodName(): string
    {
        return $this->period_name ?? 'Unknown Period';
    }

    /**
     * Get formatted date range
     */
    public function getDateRange(): string
    {
        if (!$this->start_date || !$this->end_date) {
            return 'No dates set';
        }

        $startDate = $this->start_date->format('M d, Y');
        $endDate = $this->end_date->format('M d, Y');
        
        return "{$startDate} - {$endDate}";
    }

    /**
     * Get short date range
     */
    public function getShortDateRange(): string
    {
        if (!$this->start_date || !$this->end_date) {
            return 'No dates';
        }

        $startDate = $this->start_date->format('m/d');
        $endDate = $this->end_date->format('m/d/Y');
        
        return "{$startDate} - {$endDate}";
    }

    /**
     * Get status badge class for UI
     */
    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'Draft' => 'bg-secondary',
            'Processing' => 'bg-warning',
            'Completed' => 'bg-success',
            'Locked' => 'bg-dark',
            default => 'bg-secondary'
        };
    }

    /**
     * Get status color for UI elements
     */
    public function getStatusColor(): string
    {
        return match($this->status) {
            'Draft' => 'secondary',
            'Processing' => 'warning',
            'Completed' => 'success',
            'Locked' => 'dark',
            default => 'secondary'
        };
    }

    /**
     * Check if period can be edited
     */
    public function canEdit(): bool
    {
        return in_array($this->status, ['Draft', 'Processing']);
    }

    /**
     * Check if period can be deleted
     */
    public function canDelete(): bool
    {
        return $this->status === 'Draft';
    }

    /**
     * Check if period can be processed
     */
    public function canProcess(): bool
    {
        return $this->status === 'Draft';
    }

    /**
     * Check if period can be completed
     */
    public function canComplete(): bool
    {
        return in_array($this->status, ['Draft', 'Processing']);
    }

    /**
     * Check if period can be locked
     */
    public function canLock(): bool
    {
        return $this->status === 'Completed';
    }

    /**
     * Check if period is current (this month)
     */
    public function isCurrent(): bool
    {
        $currentYear = (int) date('Y');
        $currentMonth = (int) date('n');
        
        return $this->period_year === $currentYear && $this->period_month === $currentMonth;
    }

    /**
     * Check if period is in the past
     */
    public function isPast(): bool
    {
        $currentYear = (int) date('Y');
        $currentMonth = (int) date('n');
        
        return $this->period_year < $currentYear || 
               ($this->period_year === $currentYear && $this->period_month < $currentMonth);
    }

    /**
     * Check if period is in the future
     */
    public function isFuture(): bool
    {
        $currentYear = (int) date('Y');
        $currentMonth = (int) date('n');
        
        return $this->period_year > $currentYear || 
               ($this->period_year === $currentYear && $this->period_month > $currentMonth);
    }

    /**
     * Get month name
     */
    public function getMonthName(): string
    {
        if (!$this->period_month) {
            return 'Unknown';
        }
        
        return date('F', mktime(0, 0, 0, $this->period_month, 1));
    }

    /**
     * Get short month name
     */
    public function getShortMonthName(): string
    {
        if (!$this->period_month) {
            return 'Unknown';
        }
        
        return date('M', mktime(0, 0, 0, $this->period_month, 1));
    }

    /**
     * Get days in period
     */
    public function getDaysInPeriod(): int
    {
        if (!$this->start_date || !$this->end_date) {
            return 0;
        }
        
        return $this->start_date->diff($this->end_date)->days + 1;
    }

    /**
     * Get working days in period (using company work settings)
     */
    public function getWorkingDaysInPeriod(): int
    {
        if (!$this->start_date || !$this->end_date) {
            return 0;
        }
        
        $workSettingsModel = model('App\Modules\Company\Models\CompanyWorkSettingsModel');
        $workingDaysArray = $workSettingsModel->getWorkingDaysArray();
        
        $dayMap = [
            'Sun' => 0, 'Mon' => 1, 'Tue' => 2, 'Wed' => 3, 
            'Thu' => 4, 'Fri' => 5, 'Sat' => 6
        ];
        
        $workingDayNumbers = [];
        foreach ($workingDaysArray as $day) {
            if (isset($dayMap[$day])) {
                $workingDayNumbers[] = $dayMap[$day];
            }
        }
        
        $workingDays = 0;
        $current = new \DateTime($this->start_date->format('Y-m-d'));
        $endDate = new \DateTime($this->end_date->format('Y-m-d'));
        
        while ($current <= $endDate) {
            $dayOfWeek = (int) $current->format('w');
            if (in_array($dayOfWeek, $workingDayNumbers)) {
                $workingDays++;
            }
            $current->add(new \DateInterval('P1D'));
        }
        
        return $workingDays;
    }
    /**
     * Get formatted creation date
     */
    public function getFormattedCreatedAt(): string
    {
        if (!$this->created_at) {
            return 'Unknown';
        }
        
        return $this->created_at->format('M d, Y \a\t g:i A');
    }

    /**
     * Get relative creation time
     */
    public function getRelativeCreatedAt(): string
    {
        if (!$this->created_at) {
            return 'Unknown';
        }
        
        return $this->created_at->humanize();
    }

    /**
     * Get next allowed statuses
     */
    public function getNextAllowedStatuses(): array
    {
        return match($this->status) {
            'Draft' => ['Processing', 'Completed'],
            'Processing' => ['Completed', 'Draft'],
            'Completed' => ['Locked'],
            'Locked' => [],
            default => []
        };
    }

    /**
     * Get status description
     */
    public function getStatusDescription(): string
    {
        return match($this->status) {
            'Draft' => 'Period is being prepared and can be edited',
            'Processing' => 'Payroll is being processed for this period',
            'Completed' => 'Payroll processing is complete, ready to lock',
            'Locked' => 'Period is locked and cannot be modified',
            default => 'Unknown status'
        };
    }
}