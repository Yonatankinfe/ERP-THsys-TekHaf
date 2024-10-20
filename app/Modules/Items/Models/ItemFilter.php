<?php

namespace App\Modules\Items\Models;

use Bonfire\Core\Traits\Filterable;
use CodeIgniter\I18n\Time;

class ItemFilter extends ItemModel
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
            'category' => [
                'title'   => lang('Items.headingCategory'),
                'type'    => 'checkbox',
                'options' => ['Article' => lang('Items.labelArticles'), 'Inventoryitem' => lang('Items.labelItems'), 'News' => lang('Items.labelNews')],
            ],
            'created_at' => [
                'title'   => lang('Items.headingCreated'),
                'type'    => 'radio', //or 'checkbox'
                'options' => [
                    1   => '1 ' . lang('Items.labelDay'),
                    2   => '2 ' . lang('Items.labelDays'),
                    3   => '3 ' . lang('Items.labelDays'),
                    7   => '1 ' . lang('Items.labelWeek'),
                    14  => '2 ' . lang('Items.labelWeeks'),
                    30  => '1 ' . lang('Items.labelMonth'),
                    90  => '3 ' . lang('Items.labelMonths'),
                    180 => '6 ' . lang('Items.labelMonths'),
                    365 => '1 ' . lang('Items.labelYear'),
                    'all' => lang('Items.labelAnyTime'),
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
        $this->select('items.*');

        if (isset($params['category_id']) && count($params['category_id'])) {
            $this->whereIn('items.category_id', $params['category_id']);
        }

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
