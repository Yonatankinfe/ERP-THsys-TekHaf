<?php

namespace App\Modules\Payroll\Entities;

use CodeIgniter\Entity\Entity;

class WorkEntry extends Entity
{
    protected $attributes = [
        'id'                        => null,
        'hash_id'                   => null,
        'employee_id'               => null,
        'date'                      => null,
        'timetable'                 => null,
        'on_duty'                   => null,
        'off_duty'                  => null,
        'clock_in'                  => null,
        'clock_out'                 => null,
        'normal'                    => null,
        'real_time'                 => null,
        'late_minutes'              => null,
        'early_minutes'             => null,
        'absent'                    => false,
        'absent_type'               => null,
        'work_time'                 => null,
        'exception'                 => null,
        'overtime_time'             => null,
        'normal_days_overtime'      => null,
        'weekend_overtime'          => null,
        'holiday_overtime'          => null,
        'night_overtime'            => null,
        'is_weekend'                => false,
        'is_holiday'                => false,
        'normal_days'               => null,
        'calculated_hours'          => null,
        'calculated_overtime_hours' => null,
        'status'                    => 'Logged',
        'employment_status'         => 'Active',
        'approved_by'               => null,
        'approved_at'               => null,
        'created_at'                => null,
        'updated_at'                => null,
    ];

    protected $datamap = [];

    protected $dates = [
        'date',
        'approved_at',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'id'                        => 'integer',
        'employee_id'               => 'integer',
        'normal'                    => 'float',
        'real_time'                 => 'float',
        'late_minutes'              => 'float',
        'early_minutes'             => 'float',
        'absent'                    => 'boolean',
        'work_time'                 => 'float',
        'overtime_time'             => 'float',
        'normal_days_overtime'      => 'float',
        'night_overtime'            => 'float',
        'weekend_overtime'          => 'float',
        'holiday_overtime'          => 'float',
        'is_weekend'                => 'boolean',
        'is_holiday'                => 'boolean',
        'normal_days'               => 'float',
        'calculated_hours'          => 'float',
        'calculated_overtime_hours' => 'float',
        'employment_status'         => 'string',
        'approved_by'               => '?integer',
    ];

    /**
     * Get formatted date
     */
    public function getFormattedDate(): string
    {
        return $this->date ? date('M d, Y', strtotime($this->date)) : '';
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeClass(): string
    {
        switch ($this->status) {
            case 'Approved':
                return 'bg-success';
            case 'Rejected':
                return 'bg-danger';
            case 'Onhold':
                return 'bg-secondary';
            case 'Logged':
            default:
                return 'bg-warning';
        }
    }

    /**
     * Get day of week
     */
    public function getDayOfWeek(): string
    {
        return $this->date ? date('D', strtotime($this->date)) : '';
    }

    /**
     * Check if this is a working day entry
     */
    public function isWorkingDay(): bool
    {
        return !$this->is_weekend && !$this->is_holiday;
    }

    /**
     * Get total work hours including overtime
     */
    public function getTotalHours(): float
    {
        return ($this->calculated_hours ?? 0) + ($this->calculated_overtime_hours ?? 0);
    }

    /**
     * Get attendance status
     */
    public function getAttendanceStatus(): string
    {
        if ($this->absent) {
            $type = strtolower(trim((string) ($this->absent_type ?? '')));
            if ($type === 'legal') {
                return 'Legal Absent';
            }
            if ($type === 'illegal') {
                return 'Illegal Absent';
            }

            return 'Absent';
        }
        
        if ($this->clock_in && $this->clock_out) {
            return 'Present';
        }
        
        if ($this->clock_in && !$this->clock_out) {
            return 'Clocked In';
        }
        
        return 'Not Clocked';
    }

    /**
     * Get attendance status badge class
     */
    public function getAttendanceStatusBadgeClass(): string
    {
        switch ($this->getAttendanceStatus()) {
            case 'Present':
                return 'bg-success';
            case 'Clocked In':
                return 'bg-info';
            case 'Legal Absent':
                return 'bg-warning';
            case 'Illegal Absent':
                return 'bg-danger';
            case 'Absent':
                return 'bg-danger';
            case 'Not Clocked':
            default:
                return 'bg-secondary';
        }
    }
    public function getStatusColor(): string
{
    return match($this->status) {
        'Approved' => '#198754', 
        'Rejected' => '#dc3545', 
        'Logged'   => '#0d6efd', 
        'Onhold'   => '#6c757d',
        'Pending'  => '#ffc107',
        default    => '#6c757d', 
    };
}

public function getStatusIcon(): string
{
    return match($this->status) {
        'Approved' => 'check-circle',
        'Rejected' => 'x-circle',
        'Logged'   => 'clock',
        'Onhold'   => 'pause-circle',
        'Pending'  => 'alert-circle',
        default    => 'help-circle',
    };
}

public function getStatusAlertClass(): string
{
    return match($this->status) {
        'Approved' => 'success',
        'Rejected' => 'danger',
        'Logged'   => 'primary',
        'Onhold'   => 'secondary',
        'Pending'  => 'warning',
        default    => 'secondary',
    };
}
}
