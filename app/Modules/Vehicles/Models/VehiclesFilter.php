<?php

namespace App\Modules\Vehicles\Models;

use Bonfire\Core\Traits\Filterable;
use CodeIgniter\I18n\Time;

class VehiclesFilter extends VehiclesModel
{
    use Filterable;

    /**
     * The filters that can be applied to
     * lists of Vehicles
     *
     * @var array
     */
    protected $filters = [];

    function __construct()
    {
        parent::__construct();

        $this->filters = [
        /*    'category' => [
                'title'   => lang('Vehicles.headingCategory'),
                'type'    => 'checkbox',
                'options' => ['Article' => lang('Vehicles.labelArticles'), 'Page' => lang('Vehicles.labelVehicles'), 'News' => lang('Vehicles.labelNews')],
            ],*/
            'created_at' => [
                'title'   => lang('Vehicles.headingCreated'),
                'type'    => 'radio', //or 'checkbox'
                'options' => [
                    1   => '1 ' . lang('Vehicles.labelDay'),
                    2   => '2 ' . lang('Vehicles.labelDays'),
                    3   => '3 ' . lang('Vehicles.labelDays'),
                    7   => '1 ' . lang('Vehicles.labelWeek'),
                    14  => '2 ' . lang('Vehicles.labelWeeks'),
                    30  => '1 ' . lang('Vehicles.labelMonth'),
                    90  => '3 ' . lang('Vehicles.labelMonths'),
                    180 => '6 ' . lang('Vehicles.labelMonths'),
                    365 => '1 ' . lang('Vehicles.labelYear'),
                    'all' => lang('Vehicles.labelAnyTime'),
                ],
            ],
        ];
    }

    /**
     * Provides filtering functionality.
     *
     * @param array $params
     *
     * @return VehiclesFilter
     */
    public function filter(?array $params = null)
    {
        $this->select('vehicles.*');

        if (isset($params['vehicle_type']) && count($params['vehicle_type'])) {
            $this->whereIn('vehicles.vehicle_type', $params['vehicle_type']);
        }

        if (
            isset($params['created_at'])
            && !empty($params['created_at'])
            && $params['created_at'] != 'all'
        ) {
            $days = $params['created_at'];
            $this->where('vehicles.created_at >=', Time::now()->subDays($days)->toDateTimeString());
        }
         $this->orderBy('vehicles.plate_number', 'asc');
        return $this;
    }
}
