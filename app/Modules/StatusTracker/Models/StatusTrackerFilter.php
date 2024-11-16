<?php

namespace App\Modules\StatusTracker\Models;

use Bonfire\Core\Traits\Filterable;
use CodeIgniter\I18n\Time;

class StatusTrackerFilter extends StatusTrackerModel
{
    use Filterable;

    /**
     * The filters that can be applied to
     * lists of StatusTracker
     *
     * @var array
     */
    protected $filters = [];

    function __construct()
    {
        parent::__construct();

        $this->filters = [
            'category' => [
                'title'   => lang('StatusTracker.headingCategory'),
                'type'    => 'checkbox',
                'options' => ['Article' => lang('StatusTracker.labelArticles'), 'Page' => lang('StatusTracker.labelStatusTracker'), 'News' => lang('StatusTracker.labelNews')],
            ],
            'created_at' => [
                'title'   => lang('StatusTracker.headingCreated'),
                'type'    => 'radio', //or 'checkbox'
                'options' => [
                    1   => '1 ' . lang('StatusTracker.labelDay'),
                    2   => '2 ' . lang('StatusTracker.labelDays'),
                    3   => '3 ' . lang('StatusTracker.labelDays'),
                    7   => '1 ' . lang('StatusTracker.labelWeek'),
                    14  => '2 ' . lang('StatusTracker.labelWeeks'),
                    30  => '1 ' . lang('StatusTracker.labelMonth'),
                    90  => '3 ' . lang('StatusTracker.labelMonths'),
                    180 => '6 ' . lang('StatusTracker.labelMonths'),
                    365 => '1 ' . lang('StatusTracker.labelYear'),
                    'all' => lang('StatusTracker.labelAnyTime'),
                ],
            ],
        ];
    }

    /**
     * Provides filtering functionality.
     *
     * @param array $params
     *
     * @return StatusTrackerFilter
     */
    public function filter(?array $params = null)
    {
        $this->select('pages.*');

        if (isset($params['category']) && count($params['category'])) {
            $this->whereIn('pages.category', $params['category']);
        }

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
