<?php

namespace App\Modules\FinancialDocuments\Models;

use Bonfire\Core\Traits\Filterable;
use CodeIgniter\I18n\Time;

class FinancialDocumentFilter extends FinancialDocumentModel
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
                'title' => lang('FinancialDocuments.headingCreated'),
                'type' => 'radio', //or 'checkbox'
                'options' => [
                    1 => '1 ' . lang('FinancialDocuments.labelDay'),
                    2 => '2 ' . lang('FinancialDocuments.labelDays'),
                    3 => '3 ' . lang('FinancialDocuments.labelDays'),
                    7 => '1 ' . lang('FinancialDocuments.labelWeek'),
                    14 => '2 ' . lang('FinancialDocuments.labelWeeks'),
                    30 => '1 ' . lang('FinancialDocuments.labelMonth'),
                    90 => '3 ' . lang('FinancialDocuments.labelMonths'),
                    180 => '6 ' . lang('FinancialDocuments.labelMonths'),
                    365 => '1 ' . lang('FinancialDocuments.labelYear'),
                    'all' => lang('FinancialDocuments.labelAnyTime'),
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
        $this->select('financial_documents.*');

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
        $this->orderBy('reference_number', 'desc');
        return $this;
    }
}
