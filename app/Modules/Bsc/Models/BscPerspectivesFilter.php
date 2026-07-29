<?php

namespace App\Modules\Bsc\Models;

use Bonfire\Core\Traits\Filterable;
use CodeIgniter\I18n\Time;

class BscPerspectivesFilter extends BscPerpectivesModel
{
    use Filterable;

    /**
     * The filters that can be applied to
     * lists of BscPerspectives
     *
     * @var array
     */
    protected $filters = [];

    public function __construct()
    {
        parent::__construct();

        $this->filters = [
            'category' => [
                'title'   => lang('Hr.headingCategory'),
                'type'    => 'checkbox',
                'options' => ['Article' => lang('Hr.labelArticles'), 'Discipline' => lang('Hr.labelDisciplines'), 'News' => lang('Hr.labelNews')],
            ],
            'created_at' => [
                'title'   => lang('Hr.headingCreated'),
                'type'    => 'radio', // or 'checkbox'
                'options' => [
                    1     => '1 ' . lang('Hr.labelDay'),
                    2     => '2 ' . lang('Hr.labelDays'),
                    3     => '3 ' . lang('Hr.labelDays'),
                    7     => '1 ' . lang('Hr.labelWeek'),
                    14    => '2 ' . lang('Hr.labelWeeks'),
                    30    => '1 ' . lang('Hr.labelMonth'),
                    90    => '3 ' . lang('Hr.labelMonths'),
                    180   => '6 ' . lang('Hr.labelMonths'),
                    365   => '1 ' . lang('Hr.labelYear'),
                    'all' => lang('Hr.labelAnyTime'),
                ],
            ],
        ];
    }

    /**
     * Provides filtering functionality.
     *
     * @return DisciplinesFilter
     */
    public function filter(?array $params = null)
    {
        $this->select('discipline_cases.*');

    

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
