<?php

namespace App\Modules\Hr\Models;

use Bonfire\Core\Traits\Filterable;
use CodeIgniter\I18n\Time;

class JobsFilter extends JobsModel
{
    use Filterable;



    /**
     * The filters that can be applied to
     * lists of Jobs
     *
     * @var array
     */
    protected $filters = [];

    public function __construct()
    {
        parent::__construct();

        $this->filters = [
            'category' => [
                'title'   => lang('Jobs.headingCategory'),
                'type'    => 'checkbox',
                'options' => ['Article' => lang('Jobs.labelArticles'), 'Branch' => lang('Jobs.labelJobs'), 'News' => lang('Jobs.labelNews')],
            ],
            'created_at' => [
                'title'   => lang('Jobs.headingCreated'),
                'type'    => 'radio', // or 'checkbox'
                'options' => [
                    1     => '1 ' . lang('Jobs.labelDay'),
                    2     => '2 ' . lang('Jobs.labelDays'),
                    3     => '3 ' . lang('Jobs.labelDays'),
                    7     => '1 ' . lang('Jobs.labelWeek'),
                    14    => '2 ' . lang('Jobs.labelWeeks'),
                    30    => '1 ' . lang('Jobs.labelMonth'),
                    90    => '3 ' . lang('Jobs.labelMonths'),
                    180   => '6 ' . lang('Jobs.labelMonths'),
                    365   => '1 ' . lang('Jobs.labelYear'),
                    'all' => lang('Jobs.labelAnyTime'),
                ],
            ],
        ];
    }

    /**
     * Provides filtering functionality.
     *
     * @return JobsFilter
     */
    public function filter(?array $params = null)
    {
        $this->select('jobs.*');

    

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
