<?php

namespace App\Modules\Company\Models;

use CodeIgniter\Model;

class CompanyWorkSettingsModel extends Model
{
    protected $table          = 'company_work_settings';
    protected $primaryKey     = 'id';
    protected $returnType     = 'object';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'id',
        'working_days',
        'work_start_time',
        'work_end_time',
        'break_start_time',
        'break_end_time',
        'half_day_settings',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';

    protected $validationRules = [
        'working_days' => 'required|string',
        'work_start_time' => 'required',
        'work_end_time' => 'required',
        'break_start_time' => 'permit_empty',
        'break_end_time' => 'permit_empty',
        'half_day_settings' => 'permit_empty|string'
    ];

    protected $validationMessages = [
        'working_days' => [
            'required' => 'Working days are required'
        ],
        'work_start_time' => [
            'required' => 'Work start time is required'
        ],
        'work_end_time' => [
            'required' => 'Work end time is required'
        ]
    ];

    /**
     * Get the current work settings (there should only be one record)
     */
    public function getWorkSettings()
    {
        return $this->first();
    }

    /**
     * Update or create work settings
     */
    public function saveWorkSettings($data)
    {
        $existing = $this->first();

        if ($existing) {
            return $this->update($existing->id, $data);
        } else {
            return $this->insert($data);
        }
    }

    /**
     * Get working days as an array
     */
    public function getWorkingDaysArray()
    {
        $settings = $this->getWorkSettings();
        if ($settings && $settings->working_days) {
            return explode(',', $settings->working_days);
        }
        return ['Mon', 'Tue', 'Wed', 'Thu', 'Fri']; // Default
    }

    /**
     * Check if a specific day is a working day
     */
    public function isWorkingDay($day)
    {
        $workingDays = $this->getWorkingDaysArray();
        return in_array($day, $workingDays);
    }

    /**
     * Get work hours duration in minutes
     */
    public function getWorkDurationMinutes($day = null)
    {
        $settings = $this->getWorkSettings();
        if (!$settings) {
            return 480; // Default 8 hours
        }

        // Check if this day is configured as half-day
        if ($day && $this->isHalfDay($day)) {
            return $this->getHalfDayDurationMinutes($day);
        }

        $startTime = strtotime($settings->work_start_time);
        $endTime = strtotime($settings->work_end_time);
        $breakDuration = 0;

        if ($settings->break_start_time && $settings->break_end_time) {
            $breakStart = strtotime($settings->break_start_time);
            $breakEnd = strtotime($settings->break_end_time);
            $breakDuration = ($breakEnd - $breakStart) / 60;
        }

        $totalMinutes = ($endTime - $startTime) / 60;
        return $totalMinutes - $breakDuration;
    }

    /**
     * Get half-day settings as an array
     */
    public function getHalfDaySettings()
    {
        $settings = $this->getWorkSettings();
        if ($settings && $settings->half_day_settings) {
            return json_decode($settings->half_day_settings, true);
        }
        return [];
    }

    /**
     * Check if a specific day is configured as half-day
     */
    public function isHalfDay($day)
    {
        $halfDaySettings = $this->getHalfDaySettings();
        return isset($halfDaySettings[$day]) && $halfDaySettings[$day]['is_half_day'] === true;
    }

    /**
     * Get half-day duration in minutes for a specific day
     */
    public function getHalfDayDurationMinutes($day)
    {
        $halfDaySettings = $this->getHalfDaySettings();
        if (!isset($halfDaySettings[$day])) {
            return $this->getWorkDurationMinutes(); // Return full day if not configured
        }

        $dayConfig = $halfDaySettings[$day];
        $startTime = strtotime($dayConfig['start_time']);
        $endTime = strtotime($dayConfig['end_time']);
        $breakDuration = 0;

        if (isset($dayConfig['break_start_time']) && isset($dayConfig['break_end_time']) && 
            $dayConfig['break_start_time'] && $dayConfig['break_end_time']) {
            $breakStart = strtotime($dayConfig['break_start_time']);
            $breakEnd = strtotime($dayConfig['break_end_time']);
            $breakDuration = ($breakEnd - $breakStart) / 60;
        }

        $totalMinutes = ($endTime - $startTime) / 60;
        return $totalMinutes - $breakDuration;
    }

    /**
     * Get work times for a specific day (considering half-day settings)
     */
    public function getWorkTimesForDay($day)
    {
        $settings = $this->getWorkSettings();
        if (!$settings) {
            return [
                'start_time' => '08:00',
                'end_time' => '17:00',
                'break_start_time' => '12:00',
                'break_end_time' => '13:00'
            ];
        }

        // Check if this day has half-day configuration
        if ($this->isHalfDay($day)) {
            $halfDaySettings = $this->getHalfDaySettings();
            $dayConfig = $halfDaySettings[$day];
            return [
                'start_time' => $dayConfig['start_time'],
                'end_time' => $dayConfig['end_time'],
                'break_start_time' => $dayConfig['break_start_time'] ?? null,
                'break_end_time' => $dayConfig['break_end_time'] ?? null
            ];
        }

        // Return regular work times
        return [
            'start_time' => $settings->work_start_time,
            'end_time' => $settings->work_end_time,
            'break_start_time' => $settings->break_start_time,
            'break_end_time' => $settings->break_end_time
        ];
    }

    /**
     * Get all configured half-days as a summary
     */
    public function getHalfDaysSummary()
    {
        $halfDaySettings = $this->getHalfDaySettings();
        $summary = [];
        
        $dayNames = [
            'Mon' => 'Monday',
            'Tue' => 'Tuesday', 
            'Wed' => 'Wednesday',
            'Thu' => 'Thursday',
            'Fri' => 'Friday',
            'Sat' => 'Saturday',
            'Sun' => 'Sunday'
        ];
        
        foreach ($halfDaySettings as $day => $config) {
            if ($config['is_half_day']) {
                $summary[] = [
                    'day' => $day,
                    'day_name' => $dayNames[$day] ?? $day,
                    'start_time' => $config['start_time'],
                    'end_time' => $config['end_time'],
                    'duration_hours' => $this->getHalfDayDurationMinutes($day) / 60
                ];
            }
        }
        
        return $summary;
    }
}
