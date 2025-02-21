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
                'title'   => lang('VehiclesIdentification.headingCategory'),
                'type'    => 'checkbox',
                'options' => ['Article' => lang('VehiclesIdentification.labelArticles'), 'Inventoryitem' => lang('VehiclesIdentification.labelVehicles'), 'News' => lang('VehiclesIdentification.labelNews')],
            ],
            'created_at' => [
                'title'   => lang('VehiclesIdentification.headingCreated'),
                'type'    => 'radio', //or 'checkbox'
                'options' => [
                    1   => '1 ' . lang('VehiclesIdentification.labelDay'),
                    2   => '2 ' . lang('VehiclesIdentification.labelDays'),
                    3   => '3 ' . lang('VehiclesIdentification.labelDays'),
                    7   => '1 ' . lang('VehiclesIdentification.labelWeek'),
                    14  => '2 ' . lang('VehiclesIdentification.labelWeeks'),
                    30  => '1 ' . lang('VehiclesIdentification.labelMonth'),
                    90  => '3 ' . lang('VehiclesIdentification.labelMonths'),
                    180 => '6 ' . lang('VehiclesIdentification.labelMonths'),
                    365 => '1 ' . lang('VehiclesIdentification.labelYear'),
                    'all' => lang('VehiclesIdentification.labelAnyTime'),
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
