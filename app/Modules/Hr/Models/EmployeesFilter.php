<?php

namespace App\Modules\Employees\Models;

use Bonfire\Core\Traits\Filterable;
use CodeIgniter\I18n\Time;

class EmployeesFilter extends EmployeesModel
{
    use Filterable;

    /**
     * The filters that can be applied to
     * lists of Employees
     *
     * @var array
     */
    protected $filters = [];

    public function __construct()
    {
        parent::__construct();

        $this->filters = [
            'category' => [
                'title'   => lang('Employees.headingCategory'),
                'type'    => 'checkbox',
                'options' => ['Article' => lang('Employees.labelArticles'), 'Employee' => lang('Employees.labelEmployees'), 'News' => lang('Employees.labelNews')],
            ],
            'created_at' => [
                'title'   => lang('Employees.headingCreated'),
                'type'    => 'radio', // or 'checkbox'
                'options' => [
                    1     => '1 ' . lang('Employees.labelDay'),
                    2     => '2 ' . lang('Employees.labelDays'),
                    3     => '3 ' . lang('Employees.labelDays'),
                    7     => '1 ' . lang('Employees.labelWeek'),
                    14    => '2 ' . lang('Employees.labelWeeks'),
                    30    => '1 ' . lang('Employees.labelMonth'),
                    90    => '3 ' . lang('Employees.labelMonths'),
                    180   => '6 ' . lang('Employees.labelMonths'),
                    365   => '1 ' . lang('Employees.labelYear'),
                    'all' => lang('Employees.labelAnyTime'),
                ],
            ],
        ];
    }

    /**
     * Provides filtering functionality.
     *
     * @return EmployeesFilter
     */
    public function filter(?array $params = null)
    {
        $this->select('employees.*');

    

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
