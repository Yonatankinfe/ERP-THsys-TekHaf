<?php

namespace App\Modules\Hr\Models;

use Bonfire\Core\Traits\Filterable;
use CodeIgniter\I18n\Time;

class PerformancesFilter extends PerformancesModel
{
    use Filterable;

    /**
     * The filters that can be applied to
     * lists of Performances
     *
     * @var array
     */
    protected $filters = [];

    public function __construct()
    {
        parent::__construct();

        $this->filters = [
            'category' => [
                'title'   => lang('Performances.headingCategory'),
                'type'    => 'checkbox',
                'options' => ['Article' => lang('Performances.labelArticles'), 'Performance' => lang('Performances.labelPerformances'), 'News' => lang('Performances.labelNews')],
            ],
            'created_at' => [
                'title'   => lang('Performances.headingCreated'),
                'type'    => 'radio', // or 'checkbox'
                'options' => [
                    1     => '1 ' . lang('Performances.labelDay'),
                    2     => '2 ' . lang('Performances.labelDays'),
                    3     => '3 ' . lang('Performances.labelDays'),
                    7     => '1 ' . lang('Performances.labelWeek'),
                    14    => '2 ' . lang('Performances.labelWeeks'),
                    30    => '1 ' . lang('Performances.labelMonth'),
                    90    => '3 ' . lang('Performances.labelMonths'),
                    180   => '6 ' . lang('Performances.labelMonths'),
                    365   => '1 ' . lang('Performances.labelYear'),
                    'all' => lang('Performances.labelAnyTime'),
                ],
            ],
        ];
    }

    /**
     * Provides filtering functionality.
     *
     * @return PerformancesFilter
     */
    public function filter(?array $params = null)
    {
        $this->select('performances.*');

    

        if (
            isset($params['created_at'])
            && ! empty($params['created_at'])
            && $params['created_at'] !== 'all'
        ) {
            $days = $params['created_at'];
            $this->where('created_at >=', Time::now()->subDays($days)->toDateTimeString());
        }

        return $this;
    }
}
