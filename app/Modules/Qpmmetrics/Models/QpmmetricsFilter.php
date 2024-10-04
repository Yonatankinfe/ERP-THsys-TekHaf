<?php

namespace App\Modules\Qpmmetrics\Models;

use Bonfire\Core\Traits\Filterable;
use CodeIgniter\I18n\Time;

class QpmmetricsFilter extends QpmmetricsModel
{
    use Filterable;

    /**
     * The filters that can be applied to
     * lists of Qpmmetrics
     *
     * @var array
     */
    protected $filters = [];

    function __construct()
    {
        parent::__construct();

        $this->filters = [
            
            'created_at' => [
                'title'   => lang('Qpmmetrics.headingCreated'),
                'type'    => 'radio', //or 'checkbox'
                'options' => [
                    1   => '1 ' . lang('Qpmmetrics.labelDay'),
                    2   => '2 ' . lang('Qpmmetrics.labelDays'),
                    3   => '3 ' . lang('Qpmmetrics.labelDays'),
                    7   => '1 ' . lang('Qpmmetrics.labelWeek'),
                    14  => '2 ' . lang('Qpmmetrics.labelWeeks'),
                    30  => '1 ' . lang('Qpmmetrics.labelMonth'),
                    90  => '3 ' . lang('Qpmmetrics.labelMonths'),
                    180 => '6 ' . lang('Qpmmetrics.labelMonths'),
                    365 => '1 ' . lang('Qpmmetrics.labelYear'),
                    'all' => lang('Qpmmetrics.labelAnyTime'),
                ],
            ],
        ];
    }

    /**
     * Provides filtering functionality.
     *
     * @param array $params
     *
     * @return QpmmetricsFilter
     */
    public function filter(?array $params = null)
    {
        $this->select('qpm_metrics.*');       

        if (
            isset($params['created_at'])
            && !empty($params['created_at'])
            && $params['created_at'] != 'all'
        ) {
            $days = $params['created_at'];
            $this->where('created_at >=', Time::now()->subDays($days)->toDateTimeString());
        }
        $this->orderBy('period', 'desc');

        return $this;
    }

     
}
