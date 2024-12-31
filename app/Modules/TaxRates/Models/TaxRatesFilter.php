<?php

namespace App\Modules\TaxRates\Models;

use Bonfire\Core\Traits\Filterable;
use CodeIgniter\I18n\Time;

class TaxRatesFilter extends TaxRatesModel
{
    use Filterable;

    /**
     * The filters that can be applied to
     * lists of TaxRates
     *
     * @var array
     */
    protected $filters = [];

    function __construct()
    {
        parent::__construct();

        $this->filters = [
            'created_at' => [
                'title' => lang('TaxRates.headingCreated'),
                'type' => 'radio', //or 'checkbox'
                'options' => [
                    1 => '1 ' . lang('TaxRates.labelDay'),
                    2 => '2 ' . lang('TaxRates.labelDays'),
                    3 => '3 ' . lang('TaxRates.labelDays'),
                    7 => '1 ' . lang('TaxRates.labelWeek'),
                    14 => '2 ' . lang('TaxRates.labelWeeks'),
                    30 => '1 ' . lang('TaxRates.labelMonth'),
                    90 => '3 ' . lang('TaxRates.labelMonths'),
                    180 => '6 ' . lang('TaxRates.labelMonths'),
                    365 => '1 ' . lang('TaxRates.labelYear'),
                    'all' => lang('TaxRates.labelAnyTime'),
                ],
            ],
        ];
    }

    /**
     * Provides filtering functionality.
     *
     * @param array $params
     *
     * @return PagesFilter
     */
    public function filter(?array $params = null)
    {
        $this->select('tax_rates.*');

        if (
            isset($params['created_at']) &&
            !empty($params['created_at']) &&
            $params['created_at'] != 'all'
        ) {
            $days = $params['created_at'];
            $this->where(
                'created_at >=',
                Time::now()->subDays($days)->toDateTimeString(),
            );
        }

        return $this;
    }
}
