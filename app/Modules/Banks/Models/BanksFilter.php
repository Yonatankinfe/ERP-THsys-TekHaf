<?php

namespace App\Modules\Banks\Models;

use Bonfire\Core\Traits\Filterable;
use CodeIgniter\I18n\Time;

class BanksFilter extends BanksModel
{
    use Filterable;

    /**
     * The filters that can be applied to
     * lists of Banks
     *
     * @var array
     */
    protected $filters = [];

    function __construct()
    {
        parent::__construct();

        $this->filters = [
            
            'created_at' => [
                'title'   => lang('Banks.headingCreated'),
                'type'    => 'radio', //or 'checkbox'
                'options' => [
                    1   => '1 ' . lang('Banks.labelDay'),
                    2   => '2 ' . lang('Banks.labelDays'),
                    3   => '3 ' . lang('Banks.labelDays'),
                    7   => '1 ' . lang('Banks.labelWeek'),
                    14  => '2 ' . lang('Banks.labelWeeks'),
                    30  => '1 ' . lang('Banks.labelMonth'),
                    90  => '3 ' . lang('Banks.labelMonths'),
                    180 => '6 ' . lang('Banks.labelMonths'),
                    365 => '1 ' . lang('Banks.labelYear'),
                    'all' => lang('Banks.labelAnyTime'),
                ],
            ],
        ];
    }

    /**
     * Provides filtering functionality.
     *
     * @param array $params
     *
     * @return BanksFilter
     */
    public function filter(?array $params = null)
    {
        $this->select('banks.*');

        if (isset($params['swift_code']) && count($params['swift_code'])) {
            $this->whereIn('banks.swift_code', $params['swift_code']);
        }

        if (
            isset($params['created_at'])
            && !empty($params['created_at'])
            && $params['created_at'] != 'all'
        ) {
            $days = $params['created_at'];
            $this->where('created_at >=', Time::now()->subDays($days)->toDateTimeString());
        }
        $this->orderBy('name', 'asc');

        return $this;
    }
}
