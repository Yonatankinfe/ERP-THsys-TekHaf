<?php

namespace App\Modules\Clients\Models;

use Bonfire\Core\Traits\Filterable;
use CodeIgniter\I18n\Time;

class ClientFilter extends ClientModel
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
                'title'   => lang('Clients.headingCreated'),
                'type'    => 'radio', //or 'checkbox'
                'options' => [
                    1   => '1 ' . lang('Clients.labelDay'),
                    2   => '2 ' . lang('Clients.labelDays'),
                    3   => '3 ' . lang('Clients.labelDays'),
                    7   => '1 ' . lang('Clients.labelWeek'),
                    14  => '2 ' . lang('Clients.labelWeeks'),
                    30  => '1 ' . lang('Clients.labelMonth'),
                    90  => '3 ' . lang('Clients.labelMonths'),
                    180 => '6 ' . lang('Clients.labelMonths'),
                    365 => '1 ' . lang('Clients.labelYear'),
                    'all' => lang('Clients.labelAnyTime'),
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
        $this->select('clients.*');

       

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
