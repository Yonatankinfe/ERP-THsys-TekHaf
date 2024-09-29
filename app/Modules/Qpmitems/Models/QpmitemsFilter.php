<?php

namespace App\Modules\Qpmitems\Models;

use Bonfire\Core\Traits\Filterable;
use CodeIgniter\I18n\Time;

class QpmitemsFilter extends QpmitemsModel
{
    use Filterable;

    /**
     * The filters that can be applied to
     * lists of Qpmitems
     *
     * @var array
     */
    protected $filters = [];

    function __construct()
    {
        parent::__construct();

        $this->filters = [
            /*'category' => [
                'title'   => lang('Qpmitems.headingCategory'),
                'type'    => 'checkbox',
                'options' => ['Article' => lang('Qpmitems.labelArticles'), 'Qpmitem' => lang('Qpmitems.labelQpmitems'), 'News' => lang('Qpmitems.labelNews')],
            ],*/
            'created_at' => [
                'title'   => lang('Qpmitems.headingCreated'),
                'type'    => 'radio', //or 'checkbox'
                'options' => [
                    1   => '1 ' . lang('Qpmitems.labelDay'),
                    2   => '2 ' . lang('Qpmitems.labelDays'),
                    3   => '3 ' . lang('Qpmitems.labelDays'),
                    7   => '1 ' . lang('Qpmitems.labelWeek'),
                    14  => '2 ' . lang('Qpmitems.labelWeeks'),
                    30  => '1 ' . lang('Qpmitems.labelMonth'),
                    90  => '3 ' . lang('Qpmitems.labelMonths'),
                    180 => '6 ' . lang('Qpmitems.labelMonths'),
                    365 => '1 ' . lang('Qpmitems.labelYear'),
                    'all' => lang('Qpmitems.labelAnyTime'),
                ],
            ],
        ];
    }

    /**
     * Provides filtering functionality.
     *
     * @param array $params
     *
     * @return QpmitemsFilter
     */
    public function filter(?array $params = null)
    {
        $this->select('qpm_items.*');       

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
