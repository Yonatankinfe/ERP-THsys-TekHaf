<?php

namespace App\Modules\SalesRepresentatives\Models;

use Bonfire\Core\Traits\Filterable;
use CodeIgniter\I18n\Time;

class SalesRepresentativeFilter extends SalesRepresentativeModel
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
            
            'created_at' => [
                'title'   => lang('SalesRepresentatives.headingCreated'),
                'type'    => 'radio', //or 'checkbox'
                'options' => [
                    1   => '1 ' . lang('SalesRepresentatives.labelDay'),
                    2   => '2 ' . lang('SalesRepresentatives.labelDays'),
                    3   => '3 ' . lang('SalesRepresentatives.labelDays'),
                    7   => '1 ' . lang('SalesRepresentatives.labelWeek'),
                    14  => '2 ' . lang('SalesRepresentatives.labelWeeks'),
                    30  => '1 ' . lang('SalesRepresentatives.labelMonth'),
                    90  => '3 ' . lang('SalesRepresentatives.labelMonths'),
                    180 => '6 ' . lang('SalesRepresentatives.labelMonths'),
                    365 => '1 ' . lang('SalesRepresentatives.labelYear'),
                    'all' => lang('SalesRepresentatives.labelAnyTime'),
                ],
            ],
        ];
    }

    /**
     * Provides filtering functionality.
     *
     * @param array $params
     *
     * @return ItemFilter
     */
    public function filter(?array $params = null)
    {
        $this->select('sales_representatives.*');

       

        if (
            isset($params['created_at'])
            && !empty($params['created_at'])
            && $params['created_at'] != 'all'
        ) {
            $days = $params['created_at'];
            $this->where('created_at >=', Time::now()->subDays($days)->toDateTimeString());
        }
        $this->orderBy('first_name', 'asc');
        return $this;
    }
}
