<?php

namespace App\Modules\Hr\Models;

use Bonfire\Core\Traits\Filterable;
use CodeIgniter\I18n\Time;

class TransfersFilter extends TransfersModel
{
    use Filterable;

    /**
     * The filters that can be applied to
     * lists of Transfers
     *
     * @var array
     */
    protected $filters = [];

    public function __construct()
    {
        parent::__construct();

        $this->filters = [
            'category' => [
                'title'   => lang('Transfers.headingCategory'),
                'type'    => 'checkbox',
                'options' => ['Article' => lang('Transfers.labelArticles'), 'Transfer' => lang('Transfers.labelTransfers'), 'News' => lang('Transfers.labelNews')],
            ],
            'created_at' => [
                'title'   => lang('Transfers.headingCreated'),
                'type'    => 'radio', // or 'checkbox'
                'options' => [
                    1     => '1 ' . lang('Transfers.labelDay'),
                    2     => '2 ' . lang('Transfers.labelDays'),
                    3     => '3 ' . lang('Transfers.labelDays'),
                    7     => '1 ' . lang('Transfers.labelWeek'),
                    14    => '2 ' . lang('Transfers.labelWeeks'),
                    30    => '1 ' . lang('Transfers.labelMonth'),
                    90    => '3 ' . lang('Transfers.labelMonths'),
                    180   => '6 ' . lang('Transfers.labelMonths'),
                    365   => '1 ' . lang('Transfers.labelYear'),
                    'all' => lang('Transfers.labelAnyTime'),
                ],
            ],
        ];
    }

    /**
     * Provides filtering functionality.
     *
     * @return TransfersFilter
     */
    public function filter(?array $params = null)
    {
        $this->select('transfer.*');

    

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
