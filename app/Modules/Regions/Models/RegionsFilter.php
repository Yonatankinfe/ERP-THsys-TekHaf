<?php

namespace App\Modules\Regions\Models;

use Bonfire\Core\Traits\Filterable;
use CodeIgniter\I18n\Time;

class RegionsFilter extends RegionsModel
{
    use Filterable;

    /**
     * The filters that can be applied to
     * lists of Regions
     *
     * @var array
     */
    protected $filters = [];

    function __construct()
    {
        parent::__construct();

        $this->filters = [
            /*'category' => [
                'title'   => lang('Regions.headingCategory'),
                'type'    => 'checkbox',
                'options' => ['Article' => lang('Regions.labelArticles'), 'Department' => lang('Regions.labelRegions'), 'News' => lang('Regions.labelNews')],
            ],*/
            'created_at' => [
                'title'   => lang('Regions.headingCreated'),
                'type'    => 'radio', //or 'checkbox'
                'options' => [
                    1   => '1 ' . lang('Regions.labelDay'),
                    2   => '2 ' . lang('Regions.labelDays'),
                    3   => '3 ' . lang('Regions.labelDays'),
                    7   => '1 ' . lang('Regions.labelWeek'),
                    14  => '2 ' . lang('Regions.labelWeeks'),
                    30  => '1 ' . lang('Regions.labelMonth'),
                    90  => '3 ' . lang('Regions.labelMonths'),
                    180 => '6 ' . lang('Regions.labelMonths'),
                    365 => '1 ' . lang('Regions.labelYear'),
                    'all' => lang('Regions.labelAnyTime'),
                ],
            ],
        ];
    }

    /**
     * Provides filtering functionality.
     *
     * @param array $params
     *
     * @return RegionsFilter
     */
    public function filter(?array $params = null)
    {
        $this->select('regions.*');       

        if (
            isset($params['created_at'])
            && !empty($params['created_at'])
            && $params['created_at'] != 'all'
        ) {
            $days = $params['created_at'];
            $this->where('created_at >=', Time::now()->subDays($days)->toDateTimeString());
        }
        $this->orderBy('title', 'asc');

        return $this;
    }
}
