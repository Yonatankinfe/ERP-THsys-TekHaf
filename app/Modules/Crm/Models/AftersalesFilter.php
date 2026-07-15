<?php

namespace App\Modules\Crm\Models;

use Bonfire\Core\Traits\Filterable;
use CodeIgniter\I18n\Time;

class AftersalesFilter extends AftersalesModel
{
    use Filterable;

    /**
     * The filters that can be applied to
     * lists of Aftersales
     *
     * @var array
     */
    protected $filters = [];

    public function __construct()
    {
        parent::__construct();

        $this->filters = [
            'category' => [
                'title'   => lang('Aftersales.headingCategory'),
                'type'    => 'checkbox',
                'options' => ['Article' => lang('Aftersales.labelArticles'), 'Department' => lang('Aftersales.labelAftersales'), 'News' => lang('Aftersales.labelNews')],
            ],
            'created_at' => [
                'title'   => lang('Aftersales.headingCreated'),
                'type'    => 'radio', // or 'checkbox'
                'options' => [
                    1     => '1 ' . lang('Aftersales.labelDay'),
                    2     => '2 ' . lang('Aftersales.labelDays'),
                    3     => '3 ' . lang('Aftersales.labelDays'),
                    7     => '1 ' . lang('Aftersales.labelWeek'),
                    14    => '2 ' . lang('Aftersales.labelWeeks'),
                    30    => '1 ' . lang('Aftersales.labelMonth'),
                    90    => '3 ' . lang('Aftersales.labelMonths'),
                    180   => '6 ' . lang('Aftersales.labelMonths'),
                    365   => '1 ' . lang('Aftersales.labelYear'),
                    'all' => lang('Aftersales.labelAnyTime'),
                ],
            ],
        ];
    }

    /**
     * Provides filtering functionality.
     *
     * @return AftersalesFilter
     */
    public function filter(?array $params = null)
    {
        $this->select('Aftersales.*');

    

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
