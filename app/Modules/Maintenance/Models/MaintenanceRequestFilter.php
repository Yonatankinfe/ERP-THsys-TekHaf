<?php

namespace App\Modules\Maintenance\Models;

use Bonfire\Core\Traits\Filterable;
use CodeIgniter\I18n\Time;

class MaintenanceRequestFilter extends MaintenanceRequestModel
{
    use Filterable;

    /**
     * The filters that can be applied to
     * lists of MaintenanceRequest
     *
     * @var array
     */
    protected $filters = [];

    function __construct()
    {
        parent::__construct();

        $this->filters = [
            
            'created_at' => [
                'title'   => lang('Maintenance.headingCreated'),
                'type'    => 'radio', //or 'checkbox'
                'options' => [
                    1   => '1 ' . lang('Maintenance.labelDay'),
                    2   => '2 ' . lang('Maintenance.labelDays'),
                    3   => '3 ' . lang('Maintenance.labelDays'),
                    7   => '1 ' . lang('Maintenance.labelWeek'),
                    14  => '2 ' . lang('Maintenance.labelWeeks'),
                    30  => '1 ' . lang('Maintenance.labelMonth'),
                    90  => '3 ' . lang('Maintenance.labelMonths'),
                    180 => '6 ' . lang('Maintenance.labelMonths'),
                    365 => '1 ' . lang('Maintenance.labelYear'),
                    'all' => lang('Maintenance.labelAnyTime'),
                ],
            ],
        ];
    }

    /**
     * Provides filtering functionality.
     *
     * @param array $params
     *
     * @return VehicleFilter
     */
    public function filter(?array $params = null)
    {
        $this->select('maintenance_requests.*');

        if (isset($params['vehicle_id']) && count($params['vehicle_id'])) {
            $this->whereIn('maintenance_requests.vehicle_id', $params['vehicle_id']);
        }

        if (
            isset($params['created_at'])
            && !empty($params['created_at'])
            && $params['created_at'] != 'all'
        ) {
            $days = $params['created_at'];
            $this->where('created_at >=', Time::now()->subDays($days)->toDateTimeString());
        }
        $this->orderBy('id', 'desc');
        return $this;
    }
}
