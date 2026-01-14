<?php

namespace App\Modules\Hr\Models;

use Bonfire\Core\Traits\Filterable;
use CodeIgniter\I18n\Time;

class GrievancesFilter extends GrievancesModel
{
    use Filterable;

    /**
     * The filters that can be applied to
     * lists of Grievances
     *
     * @var array
     */
    protected $filters = [];

    public function __construct()
    {
        parent::__construct();

        $this->filters = [
            'category' => [
                'title'   => lang('Grievances.headingCategory'),
                'type'    => 'checkbox',
                'options' => ['Article' => lang('Grievances.labelArticles'), 'Grievance' => lang('Grievances.labelGrievances'), 'News' => lang('Grievances.labelNews')],
            ],
            'created_at' => [
                'title'   => lang('Grievances.headingCreated'),
                'type'    => 'radio', // or 'checkbox'
                'options' => [
                    1     => '1 ' . lang('Grievances.labelDay'),
                    2     => '2 ' . lang('Grievances.labelDays'),
                    3     => '3 ' . lang('Grievances.labelDays'),
                    7     => '1 ' . lang('Grievances.labelWeek'),
                    14    => '2 ' . lang('Grievances.labelWeeks'),
                    30    => '1 ' . lang('Grievances.labelMonth'),
                    90    => '3 ' . lang('Grievances.labelMonths'),
                    180   => '6 ' . lang('Grievances.labelMonths'),
                    365   => '1 ' . lang('Grievances.labelYear'),
                    'all' => lang('Grievances.labelAnyTime'),
                ],
            ],
        ];
    }

    /**
     * Provides filtering functionality.
     *
     * @return GrievancesFilter
     */
    public function filter(?array $params = null)
    {
        $this->select('grievances.*');

    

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
