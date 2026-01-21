<?php

namespace App\Modules\Hr\Models;

use Bonfire\Core\Traits\Filterable;
use CodeIgniter\I18n\Time;

class RecruitmentsFilter extends RecruitmentsModel
{
    use Filterable;



    /**
     * The filters that can be applied to
     * lists of Recruitments
     *
     * @var array
     */
    protected $filters = [];

    public function __construct()
    {
        parent::__construct();

        $this->filters = [
            'category' => [
                'title'   => lang('Recruitments.headingCategory'),
                'type'    => 'checkbox',
                'options' => ['Article' => lang('Recruitments.labelArticles'), 'Branch' => lang('Recruitments.labelRecruitments'), 'News' => lang('Recruitments.labelNews')],
            ],
            'created_at' => [
                'title'   => lang('Recruitments.headingCreated'),
                'type'    => 'radio', // or 'checkbox'
                'options' => [
                    1     => '1 ' . lang('Recruitments.labelDay'),
                    2     => '2 ' . lang('Recruitments.labelDays'),
                    3     => '3 ' . lang('Recruitments.labelDays'),
                    7     => '1 ' . lang('Recruitments.labelWeek'),
                    14    => '2 ' . lang('Recruitments.labelWeeks'),
                    30    => '1 ' . lang('Recruitments.labelMonth'),
                    90    => '3 ' . lang('Recruitments.labelMonths'),
                    180   => '6 ' . lang('Recruitments.labelMonths'),
                    365   => '1 ' . lang('Recruitments.labelYear'),
                    'all' => lang('Recruitments.labelAnyTime'),
                ],
            ],
        ];
    }

    /**
     * Provides filtering functionality.
     *
     * @return RecruitmentsFilter
     */
    public function filter(?array $params = null)
    {
        $this->select('recruitments.*');

    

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
