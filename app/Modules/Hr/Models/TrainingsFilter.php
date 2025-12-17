<?php

namespace App\Modules\Hr\Models;

use Bonfire\Core\Traits\Filterable;
use CodeIgniter\I18n\Time;

class TrainingsFilter extends TrainingsModel
{
    use Filterable;

    /**
     * The filters that can be applied to
     * lists of Trainings
     *
     * @var array
     */
    protected $filters = [];

    public function __construct()
    {
        parent::__construct();

        $this->filters = [
            'category' => [
                'title'   => lang('Trainings.headingCategory'),
                'type'    => 'checkbox',
                'options' => ['Article' => lang('Trainings.labelArticles'), 'Branch' => lang('Trainings.labelTrainings'), 'News' => lang('Trainings.labelNews')],
            ],
            'created_at' => [
                'title'   => lang('Trainings.headingCreated'),
                'type'    => 'radio', // or 'checkbox'
                'options' => [
                    1     => '1 ' . lang('Trainings.labelDay'),
                    2     => '2 ' . lang('Trainings.labelDays'),
                    3     => '3 ' . lang('Trainings.labelDays'),
                    7     => '1 ' . lang('Trainings.labelWeek'),
                    14    => '2 ' . lang('Trainings.labelWeeks'),
                    30    => '1 ' . lang('Trainings.labelMonth'),
                    90    => '3 ' . lang('Trainings.labelMonths'),
                    180   => '6 ' . lang('Trainings.labelMonths'),
                    365   => '1 ' . lang('Trainings.labelYear'),
                    'all' => lang('Trainings.labelAnyTime'),
                ],
            ],
        ];
    }

    /**
     * Provides filtering functionality.
     *
     * @return TrainingsFilter
     */
    public function filter(?array $params = null)
    {
        $this->select('training.*');

    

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
