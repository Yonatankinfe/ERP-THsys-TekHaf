<?php

namespace App\Modules\Invoices\Models;

use Bonfire\Core\Traits\Filterable;
use CodeIgniter\I18n\Time;

class InvoiceFilter extends InvoiceModel
{
    use Filterable;

    /**
     * The filters that can be applied to
     * lists of Pages
     *
     * @var array
     */
    protected $filters = [];

    function __construct()
    {
        parent::__construct();

        $this->filters = [
            'created_at' => [
                'title' => lang('Invoices.headingCreated'),
                'type' => 'radio', //or 'checkbox'
                'options' => [
                    1 => '1 ' . lang('Invoices.labelDay'),
                    2 => '2 ' . lang('Invoices.labelDays'),
                    3 => '3 ' . lang('Invoices.labelDays'),
                    7 => '1 ' . lang('Invoices.labelWeek'),
                    14 => '2 ' . lang('Invoices.labelWeeks'),
                    30 => '1 ' . lang('Invoices.labelMonth'),
                    90 => '3 ' . lang('Invoices.labelMonths'),
                    180 => '6 ' . lang('Invoices.labelMonths'),
                    365 => '1 ' . lang('Invoices.labelYear'),
                    'all' => lang('Invoices.labelAnyTime'),
                ],
            ],
        ];
    }

    /**
     * Provides filtering functionality.
     *
     * @param array $params
     *
     * @return ItemFilter
     */
    public function filter(?array $params = null)
    {
        $this->select('invoices.*');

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
        $this->orderBy('invoice_number', 'desc');
        return $this;
    }
}
