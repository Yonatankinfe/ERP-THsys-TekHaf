<?php

namespace App\Modules\VehiclesIdentification\Models;

use Bonfire\Core\Traits\Filterable;
use CodeIgniter\I18n\Time;

class VehiclesIdentificationFilter extends VehiclesIdentificationModel
{
    use Filterable;

    /**
     * The filters that can be applied to
     * lists of Pages
     *
     * @var array
     */
    protected $filters = [];

    function __construct()
    {
        parent::__construct();

        $this->filters = [
            'category' => [
                'title'   => lang('Vehicles.headingCategory'),
                'type'    => 'checkbox',
                'options' => ['Article' => lang('Vehicles.labelArticles'), 'Inventoryitem' => lang('Vehicles.labelVehicles'), 'News' => lang('Vehicles.labelNews')],
            ],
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
     * @return VehicleFilter
     */
    public function filter(?array $params = null)
    {
        $this->select('vehicle_identification.*');

        if (isset($params['bank_id']) && count($params['bank_id'])) {
            $this->whereIn('vehicle_identification.bank_id', $params['bank_id']);
        }

        if (
            isset($params['created_at'])
            && !empty($params['created_at'])
            && $params['created_at'] != 'all'
        ) {
            $days = $params['created_at'];
            $this->where('created_at >=', Time::now()->subDays($days)->toDateTimeString());
        }
        $this->orderBy('chassis_number', 'asc');
        return $this;
    }
}
