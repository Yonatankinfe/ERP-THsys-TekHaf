<?php

namespace App\Modules\Hr\Models;

use Bonfire\Core\Traits\Filterable;
use CodeIgniter\I18n\Time;

class LeavesFilter extends LeavesModel
{
    use Filterable;

    /**
     * The filters that can be applied to
     * lists of Leaves
     *
     * @var array
     */
    protected $filters = [];

    public function __construct()
    {
        parent::__construct();

        $this->filters = [
            'category' => [
                'title'   => lang('Leaves.headingCategory'),
                'type'    => 'checkbox',
                'options' => ['Article' => lang('Leaves.labelArticles'), 'Department' => lang('Leaves.labelLeaves'), 'News' => lang('Leaves.labelNews')],
            ],
            'created_at' => [
                'title'   => lang('Leaves.headingCreated'),
                'type'    => 'radio', // or 'checkbox'
                'options' => [
                    1     => '1 ' . lang('Leaves.labelDay'),
                    2     => '2 ' . lang('Leaves.labelDays'),
                    3     => '3 ' . lang('Leaves.labelDays'),
                    7     => '1 ' . lang('Leaves.labelWeek'),
                    14    => '2 ' . lang('Leaves.labelWeeks'),
                    30    => '1 ' . lang('Leaves.labelMonth'),
                    90    => '3 ' . lang('Leaves.labelMonths'),
                    180   => '6 ' . lang('Leaves.labelMonths'),
                    365   => '1 ' . lang('Leaves.labelYear'),
                    'all' => lang('Leaves.labelAnyTime'),
                ],
            ],
        ];
    }

    /**
     * Provides filtering functionality.
     *
     * @return LeavesFilter
     */
    public function filter(?array $params = null)
    {
        $this->select('leaves.*');

    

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
