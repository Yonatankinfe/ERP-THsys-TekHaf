<?php

namespace App\Modules\Parts\Models;

use Bonfire\Core\Traits\Filterable;
use CodeIgniter\I18n\Time;

class PartsFilter extends PartsModel
{
    use Filterable;

    /**
     * The filters that can be applied to
     * lists of Parts
     *
     * @var array
     */
    protected $filters = [];

    function __construct()
    {
        parent::__construct();

        $this->filters = [
            
            'created_at' => [
                'title'   => lang('Parts.headingCreated'),
                'type'    => 'radio', //or 'checkbox'
                'options' => [
                    1   => '1 ' . lang('Parts.labelDay'),
                    2   => '2 ' . lang('Parts.labelDays'),
                    3   => '3 ' . lang('Parts.labelDays'),
                    7   => '1 ' . lang('Parts.labelWeek'),
                    14  => '2 ' . lang('Parts.labelWeeks'),
                    30  => '1 ' . lang('Parts.labelMonth'),
                    90  => '3 ' . lang('Parts.labelMonths'),
                    180 => '6 ' . lang('Parts.labelMonths'),
                    365 => '1 ' . lang('Parts.labelYear'),
                    'all' => lang('Parts.labelAnyTime'),
                ],
            ],
        ];
    }

    /**
     * Provides filtering functionality.
     *
     * @param array $params
     *
     * @return PartsFilter
     */
    public function filter(?array $params = null)
    {
        $this->select('parts.*');

        
        if (
            isset($params['created_at'])
            && !empty($params['created_at'])
            && $params['created_at'] != 'all'
        ) {
            $days = $params['created_at'];
            $this->where('created_at >=', Time::now()->subDays($days)->toDateTimeString());
        }

        return $this;
    }
}
