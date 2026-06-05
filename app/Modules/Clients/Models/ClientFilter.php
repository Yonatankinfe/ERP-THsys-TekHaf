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

        if (!empty($params['region_id'])) {
            $regionId = (int) $params['region_id'];
            if ($regionId > 0) {
                $this->where('region_id', $regionId);
            }
        }

        if (!empty($params['agent_id'])) {
            $agentId = (int) $params['agent_id'];
            if ($agentId > 0) {
                $this->where('user_id', $agentId);
            }
        }

        if (!empty($params['search'])) {
            $search = trim((string) $params['search']);
            if ($search !== '') {
                $this->groupStart()
                    ->like('title', $search, 'both')
                    ->orLike('tin', $search, 'both')
                    ->orLike('contact_person', $search, 'both')
                    ->orLike('phone', $search, 'both')
                    ->orLike('phone2', $search, 'both')
                    ->orLike('phone3', $search, 'both')
                    ->orLike('position', $search, 'both')
                    ->orLike('primary_email', $search, 'both')
                    ->orLike('secondary_email', $search, 'both')
                    ->orLike('place', $search, 'both')
                    ->orLike('city', $search, 'both')
                    ->orLike('zone', $search, 'both')
                    ->orLike('wereda', $search, 'both')
                    ->orLike('kebele', $search, 'both')
                    ->orLike('address', $search, 'both')
                    ->orLike('web', $search, 'both')
                    ->orLike('notes', $search, 'both')
                ->groupEnd();
            }
        }

        if (!empty($params['location'])) {
            $location = trim((string) $params['location']);
            if ($location !== '') {
                $this->groupStart()
                    ->like('place', $location, 'both')
                    ->orLike('city', $location, 'both')
                    ->orLike('zone', $location, 'both')
                    ->orLike('wereda', $location, 'both')
                    ->orLike('kebele', $location, 'both')
                    ->orLike('address', $location, 'both')
                ->groupEnd();
            }
        }

        if (!empty($params['created_from']) || !empty($params['created_to'])) {
            $from = $params['created_from'] ?? null;
            $to = $params['created_to'] ?? null;

            if (!empty($from)) {
                $this->where('DATE(created_at) >=', $from);
            }

            if (!empty($to)) {
                $this->where('DATE(created_at) <=', $to);
            }
        }

        $this->orderBy('title', 'asc');
        return $this;
    }
}
