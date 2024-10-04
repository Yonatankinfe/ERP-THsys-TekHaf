<?php

namespace App\Modules\Departments\Models;

use Bonfire\Core\Traits\Filterable;
use CodeIgniter\I18n\Time;

class DepartmentsFilter extends DepartmentsModel
{
    use Filterable;

    /**
     * The filters that can be applied to
     * lists of Departments
     *
     * @var array
     */
    protected $filters = [];

    function __construct()
    {
        parent::__construct();

        $this->filters = [
            /*'category' => [
                'title'   => lang('Departments.headingCategory'),
                'type'    => 'checkbox',
                'options' => ['Article' => lang('Departments.labelArticles'), 'Department' => lang('Departments.labelDepartments'), 'News' => lang('Departments.labelNews')],
            ],*/
            'created_at' => [
                'title'   => lang('Departments.headingCreated'),
                'type'    => 'radio', //or 'checkbox'
                'options' => [
                    1   => '1 ' . lang('Departments.labelDay'),
                    2   => '2 ' . lang('Departments.labelDays'),
                    3   => '3 ' . lang('Departments.labelDays'),
                    7   => '1 ' . lang('Departments.labelWeek'),
                    14  => '2 ' . lang('Departments.labelWeeks'),
                    30  => '1 ' . lang('Departments.labelMonth'),
                    90  => '3 ' . lang('Departments.labelMonths'),
                    180 => '6 ' . lang('Departments.labelMonths'),
                    365 => '1 ' . lang('Departments.labelYear'),
                    'all' => lang('Departments.labelAnyTime'),
                ],
            ],
        ];
    }

    /**
     * Provides filtering functionality.
     *
     * @param array $params
     *
     * @return DepartmentsFilter
     */
    public function filter(?array $params = null)
    {
        $this->select('departments.*');

        if (isset($params['category']) && count($params['category'])) {
            $this->whereIn('departments.category', $params['category']);
        }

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
